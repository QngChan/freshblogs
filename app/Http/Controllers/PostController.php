<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\ActivityLog;
use App\Models\Bookmark;
use App\Models\Category;
use App\Models\PollVote;
use App\Models\Post;
use App\Models\PostImage;
use App\Models\PostReaction;
use App\Models\ReadingHistory;
use App\Models\Tag;
use App\Services\PostFiles;
use App\Services\PostPublisher;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function __construct(private PostPublisher $publisher, private PostFiles $files) {}

    public function show(Post $post): View
    {
        $user = auth()->user();
        abort_unless($post->isPublished() || $user?->can('view', $post), 404);
        $isPreview = ! $post->isPublished() || request()->boolean('preview');

        $commentDetails = fn ($query) => $query->where('status', 'visible')
            ->with(['user:id,name', 'quotedComment.user:id,name', 'reactions' => fn ($reactions) => $reactions->where('user_id', $user?->id)])
            ->withCount([
                'reactions as up_count' => fn ($reactions) => $reactions->where('reaction', 'up'),
                'reactions as down_count' => fn ($reactions) => $reactions->where('reaction', 'down'),
            ]);

        $post->load([
            'author:id,name',
            'categories:id,name,slug',
            'tags:id,name,slug',
            'images',
            'poll.options',
            'comments' => fn ($query) => $commentDetails($query)->whereNull('parent_id')->with(['replies' => $commentDetails])->orderByDesc('is_best')->latest(),
        ])->loadCount([
            'reactions as up_count' => fn ($reactions) => $reactions->where('reaction', 'up'),
            'reactions as down_count' => fn ($reactions) => $reactions->where('reaction', 'down'),
        ]);

        // Aynı oturumda sayfa yenilendiğinde görüntülenme tekrar sayılmaz.
        if (! $isPreview && ! session()->has("viewed_posts.{$post->id}")) {
            Post::withoutTimestamps(fn () => $post->increment('views'));
            session()->put("viewed_posts.{$post->id}", true);
        }

        $savedProgress = 0;
        if ($user === null) {
            // Ziyaretçi giriş yaparsa okuduğu yazıya geri dönsün.
            redirect()->setIntendedUrl(route('posts.show', $post));
        } elseif (! $isPreview) {
            $history = ReadingHistory::query()->firstOrCreate(
                ['user_id' => $user->id, 'post_id' => $post->id],
                ['progress' => 0, 'last_read_at' => now()],
            );
            $savedProgress = $history->progress;
            $history->update(['last_read_at' => now()]);
        }

        return view('posts.show', [
            'post' => $post,
            'body' => $post->renderedBody(),
            'isPreview' => $isPreview,
            'savedProgress' => $savedProgress,
            'commentCount' => $post->comments->count() + $post->comments->sum(fn ($comment) => $comment->replies->count()),
            'isBookmarked' => $user !== null && Bookmark::query()->whereBelongsTo($user, 'user')->whereBelongsTo($post)->exists(),
            'isFollowing' => $user !== null && $user->follows()->where('followed_user_id', $post->user_id)->exists(),
            'currentReaction' => $user === null ? null : PostReaction::query()->whereBelongsTo($user, 'user')->whereBelongsTo($post)->value('reaction'),
            'pollVoteOptionId' => $user === null || $post->poll === null ? null : PollVote::query()->where('poll_id', $post->poll->id)->where('user_id', $user->id)->value('poll_option_id'),
        ]);
    }

    public function create(): View
    {
        return $this->form(null);
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $post = new Post(['user_id' => $request->user()->id, 'slug' => $this->uniqueSlug($request->validated('title'))]);
        $this->save($request, $post);
        ActivityLog::record($request->user(), 'post.created', 'Yeni yazı oluşturuldu.', $post, [], $request->ip());

        return redirect()->route('posts.show', $post)->with('success', $this->savedMessage($post));
    }

    public function edit(Post $post): View
    {
        Gate::authorize('update', $post);

        return $this->form($post->load(['categories', 'tags', 'images', 'poll.options']));
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $this->save($request, $post);
        ActivityLog::record($request->user(), 'post.updated', 'Yazı güncellendi.', $post, [], $request->ip());

        return redirect()->route('posts.show', $post)->with('success', $this->savedMessage($post));
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);
        $this->files->deleteAll($post);
        $post->delete();
        ActivityLog::record($request->user(), 'post.deleted', 'Yazı silindi.', $post, ['title' => $post->title], $request->ip());

        return redirect()->route('dashboard')->with('success', 'Yazın silindi.');
    }

    /**
     * Editördeki canlı önizleme; yazı sayfasıyla aynı Markdown dönüştürücüsünü kullanır.
     */
    public function preview(Request $request): JsonResponse
    {
        $data = $request->validate(['body' => ['nullable', 'string', 'max:100000']]);

        return response()->json([
            'html' => Post::renderMarkdown($data['body'] ?? ''),
            'read_time' => $this->readTime($data['body'] ?? ''),
        ]);
    }

    /**
     * Editör araç çubuğundan metnin içine eklenen görsel.
     */
    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate(
            ['image' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120']],
            attributes: ['image' => 'görsel'],
        );
        $path = $request->file('image')->store('posts/inline', 'public');

        return response()->json(['url' => parse_url(Storage::disk('public')->url($path), PHP_URL_PATH)]);
    }

    private function form(?Post $post): View
    {
        return view('posts.form', [
            'post' => $post,
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
            'popularTags' => Tag::query()->withCount('posts')->orderByDesc('posts_count')->limit(12)->pluck('name'),
            'maxUploadBytes' => min(5 * 1024 * 1024, UploadedFile::getMaxFilesize()),
            'maxPostBytes' => ini_parse_quantity(ini_get('post_max_size')) ?: PHP_INT_MAX,
            'lastSavedAt' => ActivityLog::query()->whereBelongsTo(auth()->user())->whereIn('action', ['post.created', 'post.updated'])->latest('id')->first()?->created_at->getTimestampMs() ?? 0,
        ]);
    }

    /**
     * Yeni ve mevcut yazıların ortak kayıt adımları.
     */
    private function save(StorePostRequest $request, Post $post): void
    {
        $data = $request->validated();
        $oldBody = $post->body ?? '';

        if ($request->hasFile('cover_image') || $request->boolean('remove_cover')) {
            $this->files->deleteCover($post);
            $post->cover_image = $request->file('cover_image')?->store('posts', 'public');
        }

        $post->fill(Arr::only($data, ['title', 'excerpt', 'body', 'meta_title', 'meta_description']));
        $post->read_time_minutes = $this->readTime($data['body']);
        $this->publisher->applyStatus($post, $data['status'], $data['published_at'] ?? null);

        DB::transaction(function () use ($request, $post, $data): void {
            $post->save();
            $post->categories()->sync($this->categoryIds($data));
            $post->tags()->sync($this->tagIds($request->tagNames()));
            $this->syncPoll($post, $data['poll_question'] ?? null, $data['poll_options'] ?? []);
        });

        $this->files->deleteInlineImages($post, $oldBody, $post->body);
        $post->images()->whereKey($data['remove_images'] ?? [])->get()->each($this->files->deleteImage(...));
        $this->storeImages($post, $request->file('images', []), $request->user()->id);
        $this->publisher->notifyIfPublic($post);
    }

    private function savedMessage(Post $post): string
    {
        return match (true) {
            $post->isScheduled() => 'Yazın '.$post->published_at->format('d.m.Y H:i').' için planlandı.',
            $post->isPublished() => 'Yazın yayında.',
            $post->status === 'archived' => 'Yazın arşivlendi.',
            default => 'Taslağın kaydedildi.',
        };
    }

    /**
     * str_word_count Türkçe harflerde kelimeyi böldüğü için kelimeler boşluklara göre sayılır.
     */
    private function readTime(string $body): int
    {
        return max(1, (int) ceil(count(preg_split('/\s+/u', $body, -1, PREG_SPLIT_NO_EMPTY)) / 200));
    }

    private function uniqueSlug(string $title): string
    {
        $baseSlug = Str::slug($title) ?: 'fresh-yazi';
        $slug = $baseSlug;
        $counter = 2;

        while (Post::query()->where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * @param  array{category_ids?: array<int, int>|null, new_category?: string|null}  $data
     * @return array<int, int>
     */
    private function categoryIds(array $data): array
    {
        $ids = $data['category_ids'] ?? [];

        if (filled($data['new_category'] ?? null)) {
            $name = $data['new_category'];
            $ids[] = Category::query()->firstOrCreate(['slug' => Str::slug($name)], ['name' => $name])->id;
        }

        return $ids;
    }

    /**
     * @param  array<string, string>  $names
     * @return array<int, int>
     */
    private function tagIds(array $names): array
    {
        return collect($names)
            ->map(fn (string $name, string $slug): int => Tag::query()->firstOrCreate(['slug' => $slug], ['name' => $name])->id)
            ->values()
            ->all();
    }

    /**
     * Metni değişmeyen seçenekler oylarıyla birlikte korunur; form boş bırakılırsa anket kaldırılır.
     *
     * @param  array<int, string>  $labels
     */
    private function syncPoll(Post $post, ?string $question, array $labels): void
    {
        if ($question === null || $labels === []) {
            $post->poll()->delete();

            return;
        }

        $poll = $post->poll()->updateOrCreate([], ['question' => $question]);
        $poll->options()->whereNotIn('label', $labels)->delete();

        foreach ($labels as $label) {
            $poll->options()->firstOrCreate(['label' => $label]);
        }
    }

    /**
     * @param  array<int, UploadedFile>  $images
     */
    private function storeImages(Post $post, array $images, int $userId): void
    {
        $position = (int) $post->images()->max('position') + 1;

        foreach ($images as $image) {
            PostImage::query()->create([
                'post_id' => $post->id,
                'user_id' => $userId,
                'path' => $image->store('posts/content', 'public'),
                'position' => $position++,
            ]);
        }
    }
}

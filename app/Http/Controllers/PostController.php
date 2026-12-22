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
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function show(Post $post): View
    {
        $isPreview = request()->boolean('preview');
        abort_unless($post->isPublished() || auth()->user()?->can('view', $post), 404);

        $post->load([
            'author:id,name',
            'categories:id,name,slug',
            'images',
            'poll.options',
            'comments' => fn ($query) => $query->whereNull('parent_id')->where('status', 'visible')->with(['user:id,name', 'replies' => fn ($replies) => $replies->where('status', 'visible')->with('user:id,name')])->orderByDesc('is_best')->latest(),
        ]);

        if (! $isPreview) {
            $post->increment('views');
        }

        $isBookmarked = auth()->check()
            && Bookmark::query()->whereBelongsTo(auth()->user(), 'user')->whereBelongsTo($post)->exists();
        $currentReaction = auth()->check()
            ? PostReaction::query()->whereBelongsTo(auth()->user(), 'user')->whereBelongsTo($post)->value('reaction')
            : null;
        $pollVoteOptionId = auth()->check() && $post->poll !== null
            ? PollVote::query()->where('poll_id', $post->poll->id)->where('user_id', auth()->id())->value('poll_option_id')
            : null;

        if (auth()->check() && ! $isPreview) {
            ReadingHistory::query()->updateOrCreate(
                ['user_id' => auth()->id(), 'post_id' => $post->id],
                ['progress' => 100, 'last_read_at' => now()],
            );
        }

        return view('posts.show', compact('post', 'isBookmarked', 'currentReaction', 'pollVoteOptionId', 'isPreview'));
    }

    public function create(): View
    {
        Gate::authorize('create', Post::class);

        return view('posts.form', [
            'post' => null,
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $images = $request->file('images', []);
        unset($data['images']);
        $categoryId = $data['category_id'];
        unset($data['category_id']);
        $pollQuestion = $data['poll_question'] ?? null;
        $pollOptions = $data['poll_options'] ?? [];
        unset($data['poll_question'], $data['poll_options']);
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('posts', 'public');
        }
        $data['user_id'] = $request->user()->id;
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['published_at'] = $data['status'] === 'published' ? now() : null;
        $data['read_time_minutes'] = max(1, (int) ceil(str_word_count(strip_tags($data['body'])) / 200));

        $post = DB::transaction(function () use ($data, $categoryId, $pollQuestion, $pollOptions): Post {
            $post = Post::create($data);
            $post->categories()->sync([$categoryId]);
            $this->syncPoll($post, $pollQuestion, $pollOptions);

            return $post;
        });
        ActivityLog::record($request->user(), 'post.created', 'Yeni yazı oluşturuldu.', $post, [], $request->ip());
        $this->storeImages($post, $images, $request->user()->id);

        return redirect()->route('posts.show', $post)->with('success', 'Yazın kaydedildi.');
    }

    public function edit(Post $post): View
    {
        Gate::authorize('update', $post);

        return view('posts.form', [
            'post' => $post->load('categories'),
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->validated();
        $images = $request->file('images', []);
        unset($data['images']);
        $categoryId = $data['category_id'];
        unset($data['category_id']);
        $pollQuestion = $data['poll_question'] ?? null;
        $pollOptions = $data['poll_options'] ?? [];
        unset($data['poll_question'], $data['poll_options']);
        if ($request->hasFile('cover_image')) {
            if ($post->cover_image !== null) {
                Storage::disk('public')->delete($post->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('posts', 'public');
        }
        $data['published_at'] = $data['status'] === 'published' ? ($post->published_at ?? now()) : null;
        $data['read_time_minutes'] = max(1, (int) ceil(str_word_count(strip_tags($data['body'])) / 200));

        DB::transaction(function () use ($post, $data, $categoryId, $pollQuestion, $pollOptions): void {
            $post->update($data);
            $post->categories()->sync([$categoryId]);
            $this->syncPoll($post, $pollQuestion, $pollOptions);
        });
        ActivityLog::record($request->user(), 'post.updated', 'Yazı güncellendi.', $post, [], $request->ip());
        $this->storeImages($post, $images, $request->user()->id);

        return redirect()->route('posts.show', $post)->with('success', 'Yazın güncellendi.');
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);
        foreach ($post->images as $image) {
            Storage::disk('public')->delete($image->path);
        }
        $post->delete();
        ActivityLog::record($request->user(), 'post.deleted', 'Yazı silindi.', $post, [], $request->ip());

        return redirect()->route('feed')->with('success', 'Yazın silindi.');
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

    private function syncPoll(Post $post, ?string $question, array $options): void
    {
        if ($question === null || count(array_filter($options)) < 2) {
            return;
        }

        $poll = $post->poll()->updateOrCreate([], ['question' => $question]);
        $poll->options()->delete();
        $poll->options()->createMany(array_map(fn (string $label): array => ['label' => $label], array_values(array_filter($options))));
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

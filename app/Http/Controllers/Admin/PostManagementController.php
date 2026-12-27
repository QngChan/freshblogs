<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Post;
use App\Services\PostFiles;
use App\Services\PostPublisher;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PostManagementController extends Controller
{
    public function __construct(private PostPublisher $publisher, private PostFiles $files) {}

    public function index(Request $request): View
    {
        return view('admin.posts.index', [
            'posts' => $this->filteredPosts($request)->paginate(12)->withQueryString(),
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Listedeki filtrelerle aynı yazıları CSV olarak indirir.
     */
    public function export(Request $request): StreamedResponse
    {
        $posts = $this->filteredPosts($request);

        return response()->streamDownload(function () use ($posts): void {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF"); // Excel'in Türkçe karakterleri tanıması için UTF-8 BOM
            fputcsv($file, ['ID', 'Başlık', 'Yazar', 'Kategoriler', 'Etiketler', 'Durum', 'Yayın tarihi', 'Görüntülenme', 'Yorum', 'Bağlantı'], ';', escape: '');

            foreach ($posts->lazy(200) as $post) {
                fputcsv($file, array_map($this->safeCsvCell(...), [
                    $post->id,
                    $post->title,
                    $post->author->name,
                    $post->categories->pluck('name')->join(', '),
                    $post->tags->pluck('name')->join(', '),
                    $post->statusLabel(),
                    $post->published_at?->format('d.m.Y H:i'),
                    $post->views,
                    $post->comments_count,
                    route('posts.show', $post),
                ]), ';', escape: '');
            }

            fclose($file);
        }, 'yazilar-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function toggle(Request $request, Post $post): RedirectResponse
    {
        $this->changeStatus($request, $post, $post->status === 'published' ? 'draft' : 'published');

        return back()->with('success', $post->isPublished() ? 'Yazı yayına alındı.' : 'Yazı yayından kaldırıldı.');
    }

    public function schedule(Request $request, Post $post): RedirectResponse
    {
        $data = $request->validate(
            ['published_at' => ['required', 'date', 'after:now']],
            ['published_at.after' => 'Yayın tarihi gelecekte bir zaman olmalıdır.'],
            ['published_at' => 'yayın tarihi'],
        );
        $this->changeStatus($request, $post, 'scheduled', $data['published_at']);

        return back()->with('success', 'Yazı '.$post->published_at->format('d.m.Y H:i').' için planlandı.');
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        $this->files->deleteAll($post);
        $post->delete();
        ActivityLog::record($request->user(), 'post.deleted', 'Yazı silindi.', $post, ['title' => $post->title], $request->ip());

        return back()->with('success', 'Yazı silindi.');
    }

    /**
     * @return Builder<Post>
     */
    private function filteredPosts(Request $request): Builder
    {
        $status = $request->string('status')->toString();
        $search = $request->string('q')->trim()->toString();
        abort_unless(in_array($status, ['', 'published', 'scheduled', 'draft', 'archived'], true), 404);

        return Post::query()
            ->with(['author:id,name', 'categories:id,name', 'tags:id,name'])
            ->withCount('comments')
            ->when($status === 'published', fn (Builder $query) => $query->published())
            ->when($status === 'scheduled', fn (Builder $query) => $query->where('status', 'published')->where('published_at', '>', now()))
            ->when(in_array($status, ['draft', 'archived'], true), fn (Builder $query) => $query->where('status', $status))
            ->when($request->integer('category'), fn (Builder $query, int $id) => $query->whereRelation('categories', 'categories.id', $id))
            ->when($search !== '', fn (Builder $query) => $query->where(fn (Builder $match) => $match
                ->whereLike('title', "%{$search}%")
                ->orWhereRelation('author', 'name', 'like', "%{$search}%")))
            ->latest()
            ->latest('id');
    }

    private function changeStatus(Request $request, Post $post, string $status, ?string $publishAt = null): void
    {
        $this->publisher->applyStatus($post, $status, $publishAt);
        $post->save();
        $this->publisher->notifyIfPublic($post);
        ActivityLog::record($request->user(), 'post.status', 'Yazının yayın durumu değiştirildi.', $post, ['status' => $status], $request->ip());
    }

    /**
     * Formül gibi başlayan hücreler Excel'de çalışmasın diye başlarına tek tırnak konur.
     */
    private function safeCsvCell(mixed $value): string
    {
        $value = (string) $value;

        return preg_match('/^\s*[=+\-@\t\r]/', $value) === 1 ? "'".$value : $value;
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FeedController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->filters($request);
        $onlyPublished = fn (Builder $query): Builder => $query->published();

        return view('feed.index', [
            'posts' => $this->postsQuery($request)->paginate(10)->withQueryString()->withPath(route('feed.load-more')),
            'filters' => $filters,
            'categories' => Category::query()->withCount(['posts' => $onlyPublished])->orderBy('name')->get(),
            'tags' => Tag::query()->whereHas('posts', $onlyPublished)->withCount(['posts' => $onlyPublished])->orderByDesc('posts_count')->limit(30)->get()->sortBy('name'),
            'activeCategory' => $filters['category'] === '' ? null : Category::query()->where('slug', $filters['category'])->first(),
            'activeTag' => $filters['tag'] === '' ? null : Tag::query()->where('slug', $filters['tag'])->first(),
        ]);
    }

    public function loadMore(Request $request): Response
    {
        $posts = $this->postsQuery($request)->paginate(10)->withQueryString();

        return response()->view('feed.partials.cards', compact('posts'))
            ->header('X-Has-More', $posts->hasMorePages() ? '1' : '0')
            ->header('X-Next-Url', $posts->nextPageUrl() ?? '');
    }

    private function postsQuery(Request $request): Builder
    {
        $filters = $this->filters($request);

        return Post::query()
            ->published()
            ->with(['author:id,name', 'categories:id,name,slug', 'tags:id,name,slug'])
            ->withCount([
                'comments' => fn (Builder $query) => $query->where('status', 'visible'),
                'reactions' => fn (Builder $query) => $query->where('reaction', 'up'),
            ])
            ->when($filters['q'] !== '', function (Builder $query) use ($filters): void {
                $query->where(function (Builder $searchQuery) use ($filters): void {
                    $searchQuery->where('title', 'like', "%{$filters['q']}%")->orWhere('excerpt', 'like', "%{$filters['q']}%")->orWhere('body', 'like', "%{$filters['q']}%");
                });
            })
            ->when($filters['category'] !== '', fn (Builder $query) => $query->whereHas('categories', fn (Builder $categoryQuery) => $categoryQuery->where('slug', $filters['category'])))
            ->when($filters['tag'] !== '', fn (Builder $query) => $query->whereHas('tags', fn (Builder $tagQuery) => $tagQuery->where('slug', $filters['tag'])))
            ->when($filters['sort'] === 'top', fn (Builder $query) => $query->orderByDesc('views')->latest('published_at'))
            ->when($filters['sort'] === 'hot', function (Builder $query): void {
                // Gündem: son 7 günde en çok "Faydalı" alan yazılar üstte.
                $query->withCount(['reactions as weekly_reactions_count' => fn (Builder $reactions) => $reactions->where('reaction', 'up')->where('created_at', '>=', now()->subDays(7))])
                    ->orderByDesc('weekly_reactions_count')
                    ->latest('published_at');
            })
            ->when($filters['sort'] === 'new', fn (Builder $query) => $query->latest('published_at'));
    }

    /**
     * @return array{q: string, category: string, tag: string, sort: string}
     */
    private function filters(Request $request): array
    {
        // ?q[]=... gibi dizi gelen bozuk parametreler boş sayılır.
        $text = fn (string $key): string => is_string($request->query($key)) ? mb_substr(trim($request->query($key)), 0, 100) : '';
        $sort = $text('sort');

        return [
            'q' => $text('q'),
            'category' => $text('category'),
            'tag' => $text('tag'),
            'sort' => in_array($sort, ['new', 'top', 'hot'], true) ? $sort : 'new',
        ];
    }
}

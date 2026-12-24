<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FeedController extends Controller
{
    public function index(Request $request): View
    {
        $posts = $this->postsQuery($request)->paginate(10)->withQueryString();

        return view('feed.index', [
            'posts' => $posts,
            'filters' => $this->filters($request),
            'categories' => Category::query()->orderBy('name')->get(['id', 'name', 'slug']),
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
            ->with(['author:id,name', 'categories:id,name,slug'])
            ->withCount(['comments', 'reactions'])
            ->when($filters['q'] !== '', function (Builder $query) use ($filters): void {
                $query->where(function (Builder $searchQuery) use ($filters): void {
                    $searchQuery->where('title', 'like', "%{$filters['q']}%")->orWhere('excerpt', 'like', "%{$filters['q']}%")->orWhere('body', 'like', "%{$filters['q']}%");
                });
            })
            ->when($filters['category'] !== '', fn (Builder $query) => $query->whereHas('categories', fn (Builder $categoryQuery) => $categoryQuery->where('slug', $filters['category'])))
            ->when($filters['sort'] === 'top', fn (Builder $query) => $query->orderByDesc('views')->latest('published_at'))
            ->when($filters['sort'] === 'hot', fn (Builder $query) => $query->orderByDesc('reactions_count')->latest('published_at'))
            ->when($filters['sort'] === 'new', fn (Builder $query) => $query->latest('published_at'));
    }

    /**
     * @return array{q: string, category: string, sort: string}
     */
    private function filters(Request $request): array
    {
        $sort = $request->string('sort')->toString();

        return [
            'q' => $request->string('q')->trim()->limit(100)->toString(),
            'category' => $request->string('category')->trim()->toString(),
            'sort' => in_array($sort, ['new', 'top', 'hot'], true) ? $sort : 'new',
        ];
    }
}

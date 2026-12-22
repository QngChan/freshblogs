<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class MarketingController extends Controller
{
    public function __invoke(): View
    {
        return view('marketing.home', [
            'featuredPosts' => Post::query()
                ->published()
                ->with('author:id,name')
                ->latest('published_at')
                ->limit(6)
                ->get(),
            'popularPosts' => Post::query()
                ->published()
                ->with('author:id,name')
                ->withCount('reactions')
                ->orderByDesc('reactions_count')
                ->orderByDesc('views')
                ->latest('published_at')
                ->limit(5)
                ->get(),
            'popularCategories' => Category::query()
                ->withCount('posts')
                ->orderByDesc('posts_count')
                ->orderBy('name')
                ->limit(10)
                ->get(),
            'metrics' => [
                'posts' => Post::query()->published()->count(),
                'authors' => User::query()->whereHas('posts', fn (Builder $query): Builder => $query->published())->count(),
                'categories' => Category::query()->count(),
            ],
        ]);
    }
}

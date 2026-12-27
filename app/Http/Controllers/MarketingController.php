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
            'popularPosts' => Post::query()
                ->published()
                ->with('author:id,name')
                ->withCount(['reactions' => fn (Builder $query): Builder => $query->where('reaction', 'up')])
                ->orderByDesc('reactions_count')
                ->orderByDesc('views')
                ->latest('published_at')
                ->limit(5)
                ->get(),
            'popularCategories' => Category::query()
                ->withCount(['posts' => fn (Builder $query): Builder => $query->published()])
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

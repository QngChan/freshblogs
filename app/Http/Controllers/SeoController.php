<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        return response()->view('feed.sitemap', [
            'posts' => Post::query()->published()->latest('published_at')->get(['id', 'slug', 'updated_at']),
            'categories' => Category::query()->whereHas('posts', fn ($query) => $query->published())->get(['id', 'slug']),
        ])->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $lines = ['User-agent: *', 'Disallow: /admin', 'Disallow: /dashboard', 'Disallow: /account', 'Disallow: /settings', 'Disallow: /write', 'Disallow: /login', 'Disallow: /register', 'Disallow: /feed/load-more', '', 'Sitemap: '.route('sitemap')];

        return response(implode("\n", $lines)."\n")->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}

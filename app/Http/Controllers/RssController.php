<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Response;

class RssController extends Controller
{
    public function index(): Response
    {
        $posts = Post::query()->published()->with('author')->latest('published_at')->limit(20)->get();

        return response()->view('feed.rss', compact('posts'))->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }
}

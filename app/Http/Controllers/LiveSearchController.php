<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LiveSearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $query = is_string($request->query('q')) ? mb_substr(trim($request->query('q')), 0, 100) : '';

        if (mb_strlen($query) < 2) {
            return response()->json(['data' => []]);
        }

        $posts = Post::query()->published()->with('author:id,name')->where(function ($builder) use ($query): void {
            $builder->where('title', 'like', "%{$query}%")->orWhere('excerpt', 'like', "%{$query}%");
        })->latest('published_at')->limit(6)->get(['id', 'user_id', 'title', 'slug', 'excerpt']);

        return response()->json(['data' => $posts->map(fn (Post $post): array => [
            'title' => $post->title,
            'excerpt' => str($post->excerpt)->limit(100)->toString(),
            'url' => route('posts.show', $post),
            'author' => $post->author->name,
        ])]);
    }
}

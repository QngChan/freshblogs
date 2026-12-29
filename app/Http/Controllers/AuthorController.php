<?php

namespace App\Http\Controllers;

use App\Models\Follow;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function show(Request $request, User $user): View
    {
        $posts = $user->posts()->published()->with('categories')->latest('published_at')->paginate(10);
        $isFollowing = $request->user()?->follows()->where('followed_user_id', $user->id)->exists() ?? false;

        return view('authors.show', [
            'author' => $user,
            'posts' => $posts,
            'followersCount' => Follow::query()->where('followed_user_id', $user->id)->count(),
            'isFollowing' => $isFollowing,
        ]);
    }
}

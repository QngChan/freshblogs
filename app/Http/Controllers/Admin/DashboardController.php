<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'users' => User::query()->count(),
                'posts' => Post::query()->count(),
                'publishedPosts' => Post::query()->where('status', 'published')->count(),
                'comments' => Comment::query()->count(),
                'openMessages' => ContactMessage::query()->where('status', 'open')->count(),
            ],
            'recentPosts' => Post::query()->with('author')->latest()->limit(6)->get(),
        ]);
    }
}

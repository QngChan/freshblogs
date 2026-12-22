<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use App\Models\PostReaction;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $posts = $user->posts();
        $publishedPosts = (clone $posts)->where('status', 'published');

        $myPosts = $user->posts()
            ->withCount(['comments', 'reactions'])
            ->latest()
            ->limit(5)
            ->get(['id', 'title', 'slug', 'status', 'views', 'published_at', 'created_at']);

        $discoverPosts = Post::query()
            ->published()
            ->with('author:id,name')
            ->withCount('comments')
            ->orderByDesc('views')
            ->latest('published_at')
            ->limit(4)
            ->get(['id', 'user_id', 'title', 'slug', 'excerpt', 'cover_image', 'views', 'published_at']);

        $messages = $user->contactMessages()
            ->latest()
            ->limit(3)
            ->get(['id', 'subject', 'status', 'reply', 'created_at']);

        $announcements = $user->announcements()
            ->whereNotNull('published_at')
            ->wherePivotNull('deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function (Builder $query): void {
                $query->whereNull('ends_at')->orWhere('ends_at', '>', now());
            })
            ->latest('announcements.published_at')
            ->limit(3)
            ->get(['announcements.id', 'announcements.title', 'announcements.body', 'announcements.published_at']);

        $sessions = DB::table('sessions')
            ->where('user_id', $user->id)
            ->latest('last_activity')
            ->limit(3)
            ->get()
            ->map(function (object $session) use ($request): object {
                $session->is_current = $session->id === $request->session()->getId();

                return $session;
            });

        return view('dashboard.index', [
            'user' => $user,
            'stats' => [
                'total_posts' => $posts->count(),
                'published_posts' => $publishedPosts->count(),
                'total_views' => (int) $posts->sum('views'),
                'total_reactions' => PostReaction::query()
                    ->where('reaction', 'up')
                    ->whereHas('post', fn (Builder $query): Builder => $query->whereBelongsTo($user, 'author'))
                    ->count(),
                'total_comments' => Comment::query()
                    ->whereHas('post', fn (Builder $query): Builder => $query->whereBelongsTo($user, 'author'))
                    ->count(),
            ],
            'myPosts' => $myPosts,
            'discoverPosts' => $discoverPosts,
            'messages' => $messages,
            'announcements' => $announcements,
            'sessions' => $sessions,
            'unreadNotifications' => $user->announcements()
                ->wherePivotNull('read_at')
                ->wherePivotNull('deleted_at')
                ->whereNotNull('published_at')
                ->count(),
            'openMessages' => $user->contactMessages()->where('status', 'open')->count(),
        ]);
    }
}

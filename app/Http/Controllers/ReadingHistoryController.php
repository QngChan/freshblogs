<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\ReadingHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReadingHistoryController extends Controller
{
    public function store(Request $request, Post $post): RedirectResponse
    {
        abort_unless($post->isPublished(), 404);
        ReadingHistory::query()->updateOrCreate(
            ['user_id' => $request->user()->id, 'post_id' => $post->id],
            ['progress' => 100, 'last_read_at' => now()],
        );

        return back();
    }
}

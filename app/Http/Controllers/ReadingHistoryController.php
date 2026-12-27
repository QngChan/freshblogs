<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\ReadingHistory;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReadingHistoryController extends Controller
{
    public function store(Request $request, Post $post): Response
    {
        abort_unless($post->isPublished(), 404);
        $data = $request->validate(['progress' => ['required', 'integer', 'between:0,100']]);
        $history = ReadingHistory::query()->firstOrNew(['user_id' => $request->user()->id, 'post_id' => $post->id]);

        // Okur başa dönse bile en son ulaştığı nokta korunur.
        $history->progress = max((int) $history->progress, (int) $data['progress']);
        $history->last_read_at = now();
        $history->save();

        return response()->noContent();
    }
}

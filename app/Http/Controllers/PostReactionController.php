<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostReaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PostReactionController extends Controller
{
    public function toggle(Request $request, Post $post): RedirectResponse
    {
        abort_unless($post->isPublished(), 404);
        $data = $request->validate(['reaction' => ['required', 'in:up,down']]);
        $existing = PostReaction::query()->whereBelongsTo($request->user(), 'user')->whereBelongsTo($post)->first();

        if ($existing?->reaction === $data['reaction']) {
            $existing->delete();
        } else {
            PostReaction::query()->updateOrCreate(
                ['post_id' => $post->id, 'user_id' => $request->user()->id],
                ['reaction' => $data['reaction']],
            );
        }

        return back()->withFragment('etkilesim');
    }
}

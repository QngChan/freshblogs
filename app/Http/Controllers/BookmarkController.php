<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    public function toggle(Request $request, Post $post): RedirectResponse
    {
        abort_unless($post->isPublished(), 404);
        $bookmark = Bookmark::query()->whereBelongsTo($request->user(), 'user')->whereBelongsTo($post)->first();

        if ($bookmark) {
            $bookmark->delete();
        } else {
            Bookmark::query()->create(['user_id' => $request->user()->id, 'post_id' => $post->id]);
        }

        return back()->withFragment('etkilesim')->with('success', $bookmark ? 'Yazı kayıtlardan çıkarıldı.' : 'Yazı okuma listene eklendi.');
    }
}

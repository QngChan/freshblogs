<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ReadingListController extends Controller
{
    public function bookmarks(Request $request): View
    {
        return view('account.reading-list', [
            'title' => 'Okuma listem',
            'items' => $request->user()->bookmarks()->with('post.author')->latest()->paginate(12),
            'emptyMessage' => 'Henüz kaydettiğin bir yazı yok.',
        ]);
    }

    public function history(Request $request): View
    {
        return view('account.reading-list', [
            'title' => 'Okuma geçmişim',
            'items' => $request->user()->readingHistory()->with('post.author')->latest('last_read_at')->paginate(12),
            'emptyMessage' => 'Henüz okuma geçmişin yok.',
        ]);
    }
}

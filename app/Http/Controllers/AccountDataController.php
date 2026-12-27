<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AccountDataController extends Controller
{
    public function export(Request $request): StreamedResponse
    {
        $user = $request->user()->load(['posts.categories', 'comments', 'bookmarks.post', 'readingHistory.post', 'contactMessages']);
        $payload = [
            'exported_at' => now()->toIso8601String(),
            'profile' => $user->only(['id', 'name', 'email', 'created_at']),
            'posts' => $user->posts->makeHidden(['user_id'])->toArray(),
            'comments' => $user->comments->makeHidden(['user_id'])->toArray(),
            'bookmarks' => $user->bookmarks->toArray(),
            'messages' => $user->contactMessages->makeHidden(['user_id', 'replied_by'])->toArray(),
            'reading_history' => $user->readingHistory->toArray(),
        ];

        return response()->streamDownload(function () use ($payload): void {
            echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, 'freshblogs-verilerim.json', ['Content-Type' => 'application/json; charset=UTF-8']);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\SiteSetting;
use App\Services\CommentModerationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BannedWordController extends Controller
{
    public function edit(CommentModerationService $moderation): View
    {
        return view('admin.comments.banned-words', [
            'words' => $moderation->customTerms(),
            'defaults' => config('comment_moderation.terms', []),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate(['words' => ['nullable', 'string', 'max:10000']], attributes: ['words' => 'yasaklı kelimeler']);
        $words = collect(preg_split('/[\r\n,]+/', $data['words'] ?? ''))
            ->map(fn (string $word): string => trim($word))
            ->filter(fn (string $word): bool => preg_match('/[\pL\pN]/u', $word) === 1)
            ->unique()
            ->values();

        SiteSetting::set('comment_banned_words', $words->join("\n"));
        ActivityLog::record($request->user(), 'moderation.banned-words', 'Yasaklı kelime listesi güncellendi.', null, ['count' => $words->count()], $request->ip());

        return back()->with('success', $words->count().' özel yasaklı kelime kaydedildi.');
    }
}

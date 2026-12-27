<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use App\Models\CommentModerationAttempt;
use App\Models\CommentReaction;
use App\Models\CommentReport;
use App\Models\Post;
use App\Services\CommentModerationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, Post $post): RedirectResponse
    {
        $data = $request->validated();
        abort_unless($post->isPublished(), 404);
        $parent = isset($data['parent_id']) ? Comment::query()->find($data['parent_id']) : null;
        $quotedComment = isset($data['quoted_comment_id']) ? Comment::query()->find($data['quoted_comment_id']) : null;
        abort_if($parent !== null && $parent->post_id !== $post->id, 404);
        abort_if($quotedComment !== null && $quotedComment->post_id !== $post->id, 404);

        // Yorumlar iki seviyelidir: yanıta verilen yanıt aynı ana yorumun altına, alıntıyla eklenir.
        if ($parent?->parent_id !== null) {
            $quotedComment ??= $parent;
            $parent = $parent->parent;
        }

        $body = trim($data['body'] ?? '');
        $matchedCategories = $body !== ''
            ? app(CommentModerationService::class)->matchingCategories($body)
            : [];

        if ($matchedCategories !== []) {
            CommentModerationAttempt::query()->create([
                'user_id' => $request->user()->id,
                'post_id' => $post->id,
                'body' => $body,
                'matched_categories' => array_values($matchedCategories),
            ]);

            throw ValidationException::withMessages([
                'body' => 'Yorumun yayınlanmadı. Uygunsuz içerikleri düzenleyip tekrar deneyebilirsin.',
            ])->redirectTo(url()->previous().'#yorumlar');
        }

        $comment = $post->comments()->create([
            'user_id' => $request->user()->id,
            'parent_id' => $parent?->id,
            'quoted_comment_id' => $quotedComment?->id,
            'body' => $body,
            'giphy_id' => $data['giphy_id'] ?? null,
            'status' => 'visible',
        ]);

        return back()->withFragment("comment-{$comment->id}")->with('success', 'Yorumun yayınlandı.');
    }

    public function update(Request $request, Comment $comment): RedirectResponse
    {
        Gate::authorize('update', $comment);
        $data = $request->validate([
            'body' => ['nullable', 'string', 'min:2', 'max:500'],
            'giphy_id' => ['nullable', 'string', 'max:64', 'regex:/^[A-Za-z0-9_-]+$/'],
            'remove_gif' => ['nullable', 'boolean'],
        ]);
        $giphyId = $comment->giphy_id;

        if (filled($data['giphy_id'] ?? null)) {
            $giphyId = $data['giphy_id'];
        } elseif ($request->boolean('remove_gif')) {
            $giphyId = null;
        }

        if ($request->hasFile('gif')) {
            throw ValidationException::withMessages(['giphy_id' => 'Local GIF yükleme kapatıldı. GIF seçmek için Giphy kullanabilirsin.']);
        }

        $body = trim($data['body'] ?? '');

        if ($body === '' && $giphyId === null) {
            throw ValidationException::withMessages(['body' => 'Yorum boş olamaz; metin yaz veya GIF ekle.'])->redirectTo(url()->previous().'#yorumlar');
        }

        $matchedCategories = $body !== ''
            ? app(CommentModerationService::class)->matchingCategories($body)
            : [];

        if ($matchedCategories !== []) {
            CommentModerationAttempt::query()->create([
                'user_id' => $request->user()->id,
                'post_id' => $comment->post_id,
                'body' => $body,
                'matched_categories' => array_values($matchedCategories),
            ]);

            throw ValidationException::withMessages([
                'body' => 'Yorum güncellenmedi. Uygunsuz içerikleri düzenleyip tekrar deneyebilirsin.',
            ])->redirectTo(url()->previous().'#yorumlar');
        }

        $comment->update([
            'body' => $body,
            'giphy_id' => $giphyId,
        ]);

        return back()->withFragment("comment-{$comment->id}")->with('success', 'Yorumun güncellendi.');
    }

    public function destroy(Request $request, Comment $comment): RedirectResponse
    {
        Gate::authorize('delete', $comment);
        $comment->delete();

        return back()->withFragment('yorumlar')->with('success', 'Yorumun silindi.');
    }

    public function react(Request $request, Comment $comment): RedirectResponse
    {
        abort_unless($comment->status === 'visible' && $comment->post->isPublished(), 404);
        $data = $request->validate(['reaction' => ['required', 'in:up,down']]);
        $existing = CommentReaction::query()->whereBelongsTo($request->user(), 'user')->whereBelongsTo($comment)->first();

        if ($existing?->reaction === $data['reaction']) {
            $existing->delete();
        } else {
            CommentReaction::query()->updateOrCreate(
                ['comment_id' => $comment->id, 'user_id' => $request->user()->id],
                ['reaction' => $data['reaction']],
            );
        }

        return back()->withFragment("comment-{$comment->id}");
    }

    public function report(Request $request, Comment $comment): RedirectResponse
    {
        abort_unless($comment->status === 'visible' && $comment->post->isPublished(), 404);
        abort_if($comment->user_id === $request->user()->id, 403);
        $data = $request->validate([
            'reason' => ['required', 'in:spam,abuse,other'],
            'details' => ['nullable', 'string', 'max:500'],
        ]);
        CommentReport::query()->firstOrCreate(
            ['comment_id' => $comment->id, 'user_id' => $request->user()->id, 'status' => 'open'],
            $data,
        );

        return back()->withFragment("comment-{$comment->id}")->with('success', 'Yorum raporlandı. Editörlerimiz inceleyecek.');
    }

    public function accountComments(Request $request): View
    {
        return view('account.comments', [
            'comments' => $request->user()->comments()->with('post')->latest()->paginate(20),
        ]);
    }

    public function markBest(Request $request, Comment $comment): RedirectResponse
    {
        abort_unless($request->user()->id === $comment->post->user_id || $request->user()->canManageContent(), 403);
        $isBest = ! $comment->is_best;
        // Seçim yorumun içeriğini değiştirmediği için "düzenlendi" sayılmasın diye tarih güncellenmez.
        Comment::withoutTimestamps(function () use ($comment, $isBest): void {
            $comment->post->comments()->where('is_best', true)->update(['is_best' => false]);
            $comment->update(['is_best' => $isBest]);
        });

        return back()->withFragment("comment-{$comment->id}")->with('success', $isBest ? 'En iyi yanıt seçildi.' : 'En iyi yanıt seçimi kaldırıldı.');
    }
}

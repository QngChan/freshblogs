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
use Illuminate\Support\Facades\Storage;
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

        if ($request->hasFile('gif') && filled($data['giphy_id'] ?? null)) {
            throw ValidationException::withMessages(['gif' => 'Yorum başına yalnızca bir GIF seçebilirsin.']);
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
            ]);
        }

        $post->comments()->create([
            'user_id' => $request->user()->id,
            'parent_id' => $parent?->id,
            'quoted_comment_id' => $quotedComment?->id,
            'body' => $body,
            'gif_path' => $request->file('gif')?->store('comments/gifs', 'public'),
            'giphy_id' => $data['giphy_id'] ?? null,
            'status' => 'visible',
        ]);

        return back()->with('success', 'Yorumun yayınlandı.');
    }

    public function update(Request $request, Comment $comment): RedirectResponse
    {
        Gate::authorize('update', $comment);
        $data = $request->validate([
            'body' => ['required_without_all:gif,giphy_id', 'nullable', 'string', 'min:2', 'max:500'],
            'gif' => ['nullable', 'file', 'mimes:gif', 'max:5120'],
            'giphy_id' => ['nullable', 'string', 'max:64', 'regex:/^[A-Za-z0-9_-]+$/'],
            'remove_gif' => ['nullable', 'boolean'],
        ]);
        $gifPath = $comment->gif_path;
        $giphyId = $comment->giphy_id;

        if ($request->hasFile('gif')) {
            $this->deleteGif($gifPath);
            $gifPath = $request->file('gif')->store('comments/gifs', 'public');
            $giphyId = null;
        } elseif (filled($data['giphy_id'] ?? null)) {
            $this->deleteGif($gifPath);
            $gifPath = null;
            $giphyId = $data['giphy_id'];
        } elseif ($request->boolean('remove_gif')) {
            $this->deleteGif($gifPath);
            $gifPath = null;
            $giphyId = null;
        }

        $comment->update([
            'body' => trim($data['body'] ?? ''),
            'gif_path' => $gifPath,
            'giphy_id' => $giphyId,
        ]);

        return back()->with('success', 'Yorumun güncellendi.');
    }

    public function destroy(Request $request, Comment $comment): RedirectResponse
    {
        Gate::authorize('delete', $comment);
        $comment->delete();

        return back()->with('success', 'Yorumun silindi.');
    }

    public function react(Request $request, Comment $comment): RedirectResponse
    {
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

        return back();
    }

    public function report(Request $request, Comment $comment): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', 'in:spam,abuse,other'],
            'details' => ['nullable', 'string', 'max:500'],
        ]);
        CommentReport::query()->firstOrCreate(
            ['comment_id' => $comment->id, 'user_id' => $request->user()->id, 'status' => 'open'],
            $data,
        );

        return back()->with('success', 'Yorum raporlandı.');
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
        $comment->post->comments()->update(['is_best' => false]);
        $comment->update(['is_best' => true]);

        return back()->with('success', 'En iyi yanıt seçildi.');
    }

    private function deleteGif(?string $path): void
    {
        if ($path !== null && str_starts_with($path, 'comments/gifs/')) {
            Storage::disk('public')->delete($path);
        }
    }
}

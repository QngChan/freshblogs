<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\CommentModerationAttempt;
use App\Models\CommentReport;
use App\Services\CommentModerationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CommentManagementController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->string('filter')->toString();
        abort_unless(in_array($filter, ['', 'reported', 'hidden', 'visible'], true), 404);

        return view('admin.comments.index', [
            'comments' => Comment::query()
                ->with(['post', 'user', 'reports'])
                ->when($filter === 'reported', fn ($query) => $query->whereHas('reports', fn ($reports) => $reports->where('status', 'open')))
                ->when($filter === 'hidden', fn ($query) => $query->where('status', 'hidden'))
                ->when($filter === 'visible', fn ($query) => $query->where('status', 'visible'))
                ->latest()
                ->paginate(25)
                ->withQueryString(),
            'filter' => $filter,
            'pendingModerationCount' => CommentModerationAttempt::query()->where('status', 'pending')->count(),
        ]);
    }

    public function blocked(Request $request): View
    {
        $status = $request->string('status', 'pending')->toString();
        abort_unless(in_array($status, ['pending', 'reviewed', 'all'], true), 404);

        return view('admin.comments.blocked', [
            'attempts' => CommentModerationAttempt::query()->with(['user', 'post', 'reviewer'])
                ->when($status !== 'all', fn ($query) => $query->where('status', $status))
                ->latest()->paginate(25)->withQueryString(),
            'status' => $status,
            'pendingModerationCount' => CommentModerationAttempt::query()->where('status', 'pending')->count(),
        ]);
    }

    public function reviewBlocked(Request $request, CommentModerationAttempt $attempt): RedirectResponse
    {
        $attempt->update(['status' => 'reviewed', 'reviewed_by' => $request->user()->id, 'reviewed_at' => now()]);

        return back()->with('success', 'Engellenen yorum denemesi incelendi.');
    }

    public function update(Request $request, Comment $comment): RedirectResponse
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:500']]);
        $body = trim($data['body']);
        $matchedCategories = app(CommentModerationService::class)->matchingCategories($body);

        if ($matchedCategories !== []) {
            CommentModerationAttempt::query()->create([
                'user_id' => $request->user()->id,
                'post_id' => $comment->post_id,
                'body' => $body,
                'matched_categories' => array_values($matchedCategories),
            ]);

            throw ValidationException::withMessages([
                'body' => 'Yorum güncellenmedi. Uygunsuz içerikleri düzenleyip tekrar deneyebilirsin.',
            ]);
        }

        $comment->update(['body' => $body]);

        return back()->with('success', 'Yorum güncellendi.');
    }

    public function toggleVisibility(Comment $comment): RedirectResponse
    {
        $comment->update(['status' => $comment->status === 'hidden' ? 'visible' : 'hidden']);

        return back()->with('success', $comment->status === 'hidden' ? 'Yorum gizlendi.' : 'Yorum görünür yapıldı.');
    }

    public function resolveReport(Request $request, CommentReport $report): RedirectResponse
    {
        $report->update(['status' => 'reviewed', 'reviewed_by' => $request->user()->id, 'reviewed_at' => now()]);

        return back()->with('success', 'Yorum raporu incelendi.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        if ($comment->gif_path !== null) {
            Storage::disk('public')->delete($comment->gif_path);
        }

        $comment->delete();

        return back()->with('success', 'Yorum silindi.');
    }
}

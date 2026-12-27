<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\CommentReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModerationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        abort_unless(in_array($status, ['', 'open', 'reviewed', 'resolved', 'dismissed'], true), 404);

        return view('admin.moderation.index', [
            'reports' => CommentReport::query()
                ->with(['comment.post', 'comment.user', 'user', 'reviewer'])
                ->when($status !== '', fn ($query) => $query->where('status', $status))
                ->latest()
                ->paginate(12)
                ->withQueryString(),
            'status' => $status,
        ]);
    }

    public function update(Request $request, CommentReport $report): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:open,reviewed,resolved,dismissed'],
            'comment_status' => ['required', 'in:visible,hidden'],
        ]);

        $isReviewed = $validated['status'] !== 'open';
        $report->update([
            'status' => $validated['status'],
            'reviewed_by' => $isReviewed ? $request->user()->id : null,
            'reviewed_at' => $isReviewed ? now() : null,
        ]);
        $report->comment()->update(['status' => $validated['comment_status']]);
        ActivityLog::record($request->user(), 'moderation.updated', 'Moderasyon raporu güncellendi.', $report, $validated, $request->ip());

        return back()->with('success', 'Moderasyon kaydı güncellendi.');
    }
}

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
    public function index(): View
    {
        return view('admin.moderation.index', [
            'reports' => CommentReport::query()->with(['comment.post', 'comment.user', 'user'])->latest()->paginate(12),
        ]);
    }

    public function update(Request $request, CommentReport $report): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:open,reviewed,resolved,dismissed'],
            'comment_status' => ['required', 'in:visible,hidden'],
        ]);

        $report->update(['status' => $validated['status']]);
        $report->comment()->update(['status' => $validated['comment_status']]);
        ActivityLog::record($request->user(), 'moderation.updated', 'Moderasyon raporu güncellendi.', $report, $validated, $request->ip());

        return back()->with('success', 'Moderasyon kaydı güncellendi.');
    }
}

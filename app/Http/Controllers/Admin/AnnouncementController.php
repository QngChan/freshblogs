<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendAnnouncementPush;
use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\User;
use App\Services\WebPushService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        return view('admin.announcements.index', [
            'announcements' => Announcement::query()->with('creator')->latest()->paginate(10),
        ]);
    }

    public function store(Request $request, WebPushService $webPush): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'max:5000'],
            'type' => ['required', 'in:info,success,warning'],
            'audience_role' => ['nullable', 'in:user,content_manager,admin,all'],
            'display_location' => ['nullable', 'in:inbox,banner,both'],
            'action_url' => ['nullable', 'url', 'max:2048'],
            'action_text' => ['nullable', 'string', 'max:80'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'push_enabled' => ['nullable', 'boolean'],
        ]);

        $announcement = Announcement::query()->create([
            ...$validated,
            'creator_id' => $request->user()->id,
            'published_at' => now(),
            'audience_role' => $validated['audience_role'] ?? 'all',
            'display_location' => $validated['display_location'] ?? 'inbox',
            'push_enabled' => $request->boolean('push_enabled'),
        ]);
        $recipientQuery = User::query();
        $audienceRole = $validated['audience_role'] ?? 'all';
        if ($audienceRole !== 'all') {
            $recipientQuery->where('role', $audienceRole);
        }
        $announcement->recipients()->sync($recipientQuery->pluck('id'));
        if ($announcement->push_enabled && $webPush->configured()) {
            SendAnnouncementPush::dispatch($announcement->fresh());
        }
        ActivityLog::record($request->user(), 'announcement.created', 'Duyuru yayınlandı.', $announcement, [], $request->ip());

        return back()->with('success', 'Duyuru tüm kullanıcılara gönderildi.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Services\WebPushService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request, WebPushService $webPush): View
    {
        $announcements = $request->user()->announcements()
            ->whereNotNull('published_at')
            ->wherePivotNull('deleted_at')
            ->where(function ($query): void {
                $query->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query): void {
                $query->whereNull('ends_at')->orWhere('ends_at', '>', now());
            })
            ->latest('announcements.published_at')
            ->paginate(12);

        return view('account.notifications', [
            'announcements' => $announcements,
            'pushPublicKey' => $webPush->publicKey(),
        ]);
    }

    public function read(Request $request, Announcement $announcement): RedirectResponse
    {
        abort_unless($request->user()->announcements()->whereKey($announcement->id)->exists(), 404);
        $announcement->recipients()->updateExistingPivot($request->user()->id, ['read_at' => now()]);

        return back();
    }

    public function unreadCount(Request $request): JsonResponse
    {
        return response()->json([
            'count' => $request->user()->announcements()
                ->wherePivotNull('read_at')
                ->wherePivotNull('deleted_at')
                ->whereNotNull('published_at')
                ->count(),
        ]);
    }

    public function dismiss(Request $request, Announcement $announcement): RedirectResponse
    {
        abort_unless($request->user()->announcements()->whereKey($announcement->id)->exists(), 404);
        $announcement->recipients()->updateExistingPivot($request->user()->id, ['header_dismissed_at' => now()]);

        return back()->with('success', 'Bildirim bandı kapatıldı.');
    }

    public function destroy(Request $request, Announcement $announcement): RedirectResponse
    {
        abort_unless($request->user()->announcements()->whereKey($announcement->id)->exists(), 404);
        $announcement->recipients()->updateExistingPivot($request->user()->id, ['deleted_at' => now()]);

        return back()->with('success', 'Bildirim kaldırıldı.');
    }
}

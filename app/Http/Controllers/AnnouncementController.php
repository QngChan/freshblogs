<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Services\WebPushService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request, WebPushService $webPush): View
    {
        return view('account.notifications', [
            'announcements' => $request->user()->inbox()->latest('announcements.published_at')->paginate(12),
            'unreadCount' => $request->user()->unreadNotificationsCount(),
            'pushPublicKey' => $webPush->publicKey(),
        ]);
    }

    /**
     * Bildirimi okundu yapar ve bağlantısına götürür.
     */
    public function open(Request $request, Announcement $announcement): RedirectResponse
    {
        $this->updateState($request, $announcement, ['read_at' => now()]);

        return $announcement->action_url
            ? redirect()->away($announcement->action_url)
            : redirect()->route('notifications.index');
    }

    public function read(Request $request, Announcement $announcement): RedirectResponse
    {
        $this->updateState($request, $announcement, ['read_at' => now()]);

        return back();
    }

    public function readAll(Request $request): RedirectResponse
    {
        DB::table('announcement_user')
            ->where('user_id', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('success', 'Tüm bildirimler okundu olarak işaretlendi.');
    }

    public function unreadCount(Request $request): JsonResponse
    {
        return response()->json(['count' => $request->user()->unreadNotificationsCount()]);
    }

    /**
     * Üst duyuru bandını kapatır. Üyelerde veritabanında, misafirlerde oturumda tutulur.
     */
    public function dismiss(Request $request, Announcement $announcement): RedirectResponse
    {
        $user = $request->user();

        if ($user === null) {
            $request->session()->push('dismissed_announcements', $announcement->id);

            return back();
        }

        abort_unless(in_array($announcement->audience_role, [null, 'all', $user->role], true), 404);
        abort_if($announcement->display_location === 'inbox', 404);

        $announcement->recipients()->syncWithoutDetaching([
            $user->id => ['header_dismissed_at' => now(), 'read_at' => now()],
        ]);

        return back();
    }

    public function destroy(Request $request, Announcement $announcement): RedirectResponse
    {
        $this->updateState($request, $announcement, ['deleted_at' => now()]);

        return back()->with('success', 'Bildirim kaldırıldı.');
    }

    /**
     * @param  array<string, mixed>  $values
     */
    private function updateState(Request $request, Announcement $announcement, array $values): void
    {
        abort_unless($request->user()->inbox()->whereKey($announcement->id)->exists(), 404);

        $announcement->recipients()->updateExistingPivot($request->user()->id, $values);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AnnouncementRequest;
use App\Jobs\SendAnnouncementPush;
use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\User;
use App\Models\WebPushSubscription;
use App\Services\WebPushService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    /** Elle yazılan duyurular ve sistemin otomatik ürettiği bildirimler. */
    public const CATEGORIES = [
        'announcement' => 'Duyurular',
        'post' => 'Yazı bildirimleri',
        'message' => 'Mesaj yanıtları',
        'system' => 'Sistem',
    ];

    public function __construct(private WebPushService $webPush) {}

    public function index(Request $request): View
    {
        $category = $request->string('category')->toString();
        $category = array_key_exists($category, self::CATEGORIES) ? $category : 'announcement';
        $status = $request->string('status')->toString();
        $search = $request->string('q')->trim()->toString();

        $announcements = Announcement::query()
            ->with('creator')
            ->withCount([
                'recipients',
                'recipients as read_count' => fn (Builder $query) => $query->whereNotNull('announcement_user.read_at'),
            ])
            ->where('category', $category)
            ->when($search !== '', fn (Builder $query) => $query->whereLike('title', "%{$search}%"))
            ->when($status === 'scheduled', fn (Builder $query) => $query->where('starts_at', '>', now()))
            ->when($status === 'expired', fn (Builder $query) => $query->where('ends_at', '<=', now()))
            ->when($status === 'active', fn (Builder $query) => $query
                ->where(fn (Builder $query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
                ->where(fn (Builder $query) => $query->whereNull('ends_at')->orWhere('ends_at', '>', now())))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.announcements.index', [
            'announcements' => $announcements,
            'category' => $category,
            'categories' => self::CATEGORIES,
            'categoryCounts' => Announcement::query()->selectRaw('category, COUNT(*) as total')->groupBy('category')->pluck('total', 'category'),
            'pushConfigured' => $this->webPush->configured(),
            'subscriptionCount' => WebPushSubscription::query()->count(),
        ]);
    }

    public function store(AnnouncementRequest $request): RedirectResponse
    {
        $data = $request->announcementData();
        $announcement = Announcement::query()->create([
            ...$data,
            'creator_id' => $request->user()->id,
            'published_at' => $data['starts_at'] ?? now(),
        ]);
        $this->syncRecipients($announcement);
        $this->dispatchPushIfDue($announcement);
        ActivityLog::record($request->user(), 'announcement.created', 'Duyuru yayınlandı.', $announcement, [], $request->ip());

        $count = $announcement->recipients()->count();

        return back()->with('success', $announcement->isScheduled()
            ? "Duyuru planlandı: {$count} kişiye {$announcement->starts_at->format('d.m.Y H:i')} tarihinde gösterilecek."
            : "Duyuru {$count} kişiye gönderildi.");
    }

    public function show(Announcement $announcement): View
    {
        return view('admin.announcements.show', [
            'announcement' => $announcement->load('creator'),
            'categories' => self::CATEGORIES,
            'pushConfigured' => $this->webPush->configured(),
            'readCount' => $announcement->recipients()->whereNotNull('announcement_user.read_at')->count(),
            'recipients' => $announcement->recipients()
                ->orderByRaw('announcement_user.read_at IS NULL')
                ->orderByDesc('announcement_user.read_at')
                ->orderBy('users.name')
                ->paginate(20),
        ]);
    }

    public function update(AnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        abort_unless($announcement->category === 'announcement', 403, 'Otomatik bildirimler düzenlenemez.');

        $data = $request->announcementData();
        $announcement->update([
            ...$data,
            'published_at' => $data['starts_at'] ?? ($announcement->isScheduled() ? now() : $announcement->published_at),
        ]);

        if ($announcement->wasChanged('audience_role')) {
            $this->syncRecipients($announcement);
        }

        $this->dispatchPushIfDue($announcement);
        ActivityLog::record($request->user(), 'announcement.updated', 'Duyuru güncellendi.', $announcement, [], $request->ip());

        return back()->with('success', 'Duyuru güncellendi.');
    }

    /**
     * Push bildirimini baştan sıraya alır (örneğin hatalı bir gönderimden sonra).
     */
    public function resendPush(Request $request, Announcement $announcement): RedirectResponse
    {
        if (! $this->webPush->configured()) {
            return back()->with('error', 'Web Push anahtarları eksik; önce "php artisan webpush:keys" komutunu çalıştır.');
        }

        $announcement->update([
            'push_enabled' => true, 'push_sent_at' => null, 'push_error' => null,
            'push_success_count' => 0, 'push_failure_count' => 0,
        ]);
        $this->dispatchPushIfDue($announcement);
        ActivityLog::record($request->user(), 'announcement.push_resent', 'Push bildirimi yeniden sıraya alındı.', $announcement, [], $request->ip());

        return back()->with('success', 'Push bildirimi gönderim sırasına alındı.');
    }

    public function destroy(Request $request, Announcement $announcement): RedirectResponse
    {
        $announcement->delete();
        ActivityLog::record($request->user(), 'announcement.deleted', 'Duyuru silindi.', null, ['title' => $announcement->title], $request->ip());

        return redirect()->route('admin.announcements.index', ['category' => $announcement->category])->with('success', 'Duyuru silindi.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
        ], ['ids.required' => 'Silmek için en az bir duyuru seç.']);
        $count = Announcement::query()->whereKey($validated['ids'])->delete();
        ActivityLog::record($request->user(), 'announcement.deleted', "{$count} duyuru toplu silindi.", null, [], $request->ip());

        return back()->with('success', "{$count} duyuru silindi.");
    }

    private function syncRecipients(Announcement $announcement): void
    {
        $announcement->recipients()->sync(
            User::query()
                ->when($announcement->audience_role !== 'all', fn (Builder $query) => $query->where('role', $announcement->audience_role))
                ->pluck('id'),
        );
    }

    /**
     * İleri tarihli duyuruları göndermez; onları her dakika çalışan notifications:send-push komutu gönderir.
     */
    private function dispatchPushIfDue(Announcement $announcement): void
    {
        if ($this->webPush->configured() && $announcement->isPushDue()) {
            SendAnnouncementPush::dispatch($announcement);
        }
    }
}

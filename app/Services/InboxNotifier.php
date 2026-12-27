<?php

namespace App\Services;

use App\Jobs\SendAnnouncementPush;
use App\Models\Announcement;
use App\Models\User;

/**
 * Yeni yazı ve mesaj yanıtı gibi otomatik bildirimleri gelen kutusuna bırakır.
 */
class InboxNotifier
{
    public function __construct(private WebPushService $webPush) {}

    /**
     * @param  iterable<int, int>  $userIds
     */
    public function send(User $sender, iterable $userIds, string $category, string $title, string $body, ?string $url = null, ?string $actionText = null): ?Announcement
    {
        $userIds = collect($userIds)->unique()->values();

        if ($userIds->isEmpty()) {
            return null;
        }

        $announcement = Announcement::query()->create([
            'creator_id' => $sender->id,
            'title' => str($title)->limit(175)->toString(),
            'body' => $body,
            'type' => 'info',
            'category' => $category,
            'audience_role' => 'all',
            'display_location' => 'inbox',
            'action_url' => $url,
            'action_text' => $url === null ? null : ($actionText ?? 'Görüntüle'),
            'push_enabled' => true,
            'published_at' => now(),
        ]);
        $userIds->chunk(500)->each(fn ($chunk) => $announcement->recipients()->attach($chunk));

        if ($this->webPush->configured()) {
            SendAnnouncementPush::dispatch($announcement);
        }

        return $announcement;
    }
}

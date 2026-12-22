<?php

namespace App\Console\Commands;

use App\Models\Announcement;
use App\Services\WebPushService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('notifications:send-push')]
#[Description('Zamanı gelen web push duyurularını gönderir.')]
class SendScheduledPushNotifications extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(WebPushService $webPush): int
    {
        if (! $webPush->configured()) {
            $this->warn('Web Push VAPID ayarları eksik.');

            return self::SUCCESS;
        }

        Announcement::query()
            ->where('push_enabled', true)
            ->whereNull('push_sent_at')
            ->whereNotNull('published_at')
            ->where(function ($query): void {
                $query->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query): void {
                $query->whereNull('ends_at')->orWhere('ends_at', '>', now());
            })
            ->each(function (Announcement $announcement) use ($webPush): void {
                if ($webPush->sendAnnouncement($announcement)) {
                    $announcement->forceFill(['push_sent_at' => now()])->save();
                    $this->info("Gönderildi: {$announcement->title}");
                }
            });

        return self::SUCCESS;
    }
}

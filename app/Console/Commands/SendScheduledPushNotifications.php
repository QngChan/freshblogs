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

        foreach (Announcement::query()->pushDue()->get() as $announcement) {
            if ($webPush->sendAnnouncement($announcement)) {
                $this->info("Gönderildi: {$announcement->title} ({$announcement->push_success_count} cihaz, {$announcement->push_failure_count} hata)");
            }
        }

        return self::SUCCESS;
    }
}

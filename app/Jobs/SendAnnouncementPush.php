<?php

namespace App\Jobs;

use App\Models\Announcement;
use App\Services\WebPushService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendAnnouncementPush implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [10, 60, 300];

    /** Duyuru gönderimden önce silinirse iş sessizce düşer. */
    public bool $deleteWhenMissingModels = true;

    /**
     * Create a new job instance.
     */
    public function __construct(public Announcement $announcement) {}

    /**
     * Execute the job.
     */
    public function handle(WebPushService $webPush): void
    {
        $webPush->sendAnnouncement($this->announcement);
    }
}

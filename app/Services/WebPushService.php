<?php

namespace App\Services;

use App\Models\Announcement;
use App\Models\WebPushSubscription;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;
use Throwable;

class WebPushService
{
    private ?WebPush $client = null;

    public function configured(): bool
    {
        foreach (['subject', 'public_key', 'private_key'] as $key) {
            if (! filled(config("services.webpush.{$key}"))) {
                return false;
            }
        }

        return true;
    }

    public function publicKey(): ?string
    {
        $publicKey = config('services.webpush.public_key');

        return is_string($publicKey) && $publicKey !== '' ? $publicKey : null;
    }

    /**
     * Duyuruyu alıcıların kayıtlı tarayıcılarına bir kez gönderir ve sonucu duyuruya yazar.
     */
    public function sendAnnouncement(Announcement $announcement): bool
    {
        if (! $this->configured() || ! $announcement->isPushDue()) {
            return false;
        }

        // Aynı duyurunun eşzamanlı iki kez gönderilmesini engeller.
        $lockKey = "webpush:announcement:{$announcement->id}";
        if (! Cache::add($lockKey, true, 300)) {
            return false;
        }

        try {
            $subscriptions = WebPushSubscription::query()
                ->whereIn('user_id', $announcement->recipients()->whereNull('suspended_at')->select('users.id'))
                ->get();
            [$sentCount, $errors] = $this->deliver($subscriptions, [
                'title' => $announcement->title,
                'body' => Str::limit($announcement->body, 300),
                'url' => $announcement->action_url ?: route('notifications.index', absolute: false),
                'type' => $announcement->type,
            ]);

            // Teslimattan sonra işaretlenir: başarısızsa tekrar denenebilir.
            $announcement->update([
                'push_sent_at' => now(),
                'push_success_count' => $sentCount,
                'push_failure_count' => count($errors),
                'push_error' => $errors === [] ? null : Str::limit($errors[0], 480),
            ]);
            $announcement->refresh();
        } finally {
            Cache::forget($lockKey);
        }

        return true;
    }

    /**
     * @param  iterable<int, WebPushSubscription>  $subscriptions
     * @param  array{title: string, body: string, url: string, type: string}  $payload
     * @return array{int, list<string>} Ulaşılan cihaz sayısı ve hata mesajları
     */
    private function deliver(iterable $subscriptions, array $payload): array
    {
        $sentCount = 0;
        $errors = [];

        foreach ($subscriptions as $subscription) {
            try {
                $report = $this->client()->sendOneNotification(Subscription::create([
                    'endpoint' => $subscription->endpoint,
                    'publicKey' => $subscription->public_key,
                    'authToken' => $subscription->auth_token,
                    'contentEncoding' => $subscription->content_encoding,
                ]), json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE));

                if ($report->isSuccess()) {
                    $sentCount++;

                    continue;
                }

                if ($report->isSubscriptionExpired()) {
                    $subscription->delete();

                    continue;
                }

                $reason = $report->getReason();
            } catch (Throwable $exception) {
                $reason = $exception->getMessage();
            }

            $errors[] = $reason;
            Log::warning('Web Push gönderimi başarısız.', ['user_id' => $subscription->user_id, 'reason' => $reason]);
        }

        return [$sentCount, $errors];
    }

    private function client(): WebPush
    {
        return $this->client ??= new WebPush([
            'VAPID' => [
                'subject' => config('services.webpush.subject'),
                'publicKey' => config('services.webpush.public_key'),
                'privateKey' => config('services.webpush.private_key'),
            ],
        ], ['TTL' => 86400, 'urgency' => 'normal']);
    }
}

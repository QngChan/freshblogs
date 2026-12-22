<?php

namespace App\Services;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;
use Throwable;

class WebPushService
{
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

    public function sendAnnouncement(Announcement $announcement): bool
    {
        if (! $announcement->push_enabled || ! $this->configured()) {
            return false;
        }

        $payload = [
            'title' => $announcement->title,
            'body' => $announcement->body,
            'url' => $announcement->action_url ?: route('notifications.index'),
            'type' => $announcement->type,
        ];

        $announcement->recipients()->with('webPushSubscriptions')->get()->each(
            fn (User $user): int => $this->sendToUser($user, $payload),
        );

        return true;
    }

    /**
     * @param  array{title: string, body: string, url: string, type: string}  $payload
     */
    public function sendToUser(User $user, array $payload): int
    {
        if (! $this->configured()) {
            return 0;
        }

        try {
            $webPush = new WebPush([
                'VAPID' => [
                    'subject' => config('services.webpush.subject'),
                    'publicKey' => config('services.webpush.public_key'),
                    'privateKey' => config('services.webpush.private_key'),
                ],
            ], ['TTL' => 300, 'urgency' => 'normal']);

            foreach ($user->webPushSubscriptions as $storedSubscription) {
                $subscriptionData = $storedSubscription->subscription ?: [
                    'endpoint' => $storedSubscription->endpoint,
                    'publicKey' => $storedSubscription->public_key,
                    'authToken' => $storedSubscription->auth_token,
                    'contentEncoding' => $storedSubscription->content_encoding,
                ];
                $webPush->queueNotification(
                    Subscription::create($subscriptionData),
                    json_encode($payload, JSON_THROW_ON_ERROR),
                );
            }

            $sent = 0;
            foreach ($webPush->flush() as $report) {
                if ($report->isSuccess()) {
                    $sent++;

                    continue;
                }

                if ($report->isSubscriptionExpired()) {
                    $user->webPushSubscriptions()
                        ->where('endpoint_hash', hash('sha256', $report->getEndpoint()))
                        ->delete();
                }

                Log::warning('Web Push gönderimi başarısız.', [
                    'user_id' => $user->id,
                    'reason' => $report->getReason(),
                    'expired' => $report->isSubscriptionExpired(),
                ]);
            }

            return $sent;
        } catch (Throwable $exception) {
            Log::error('Web Push gönderimi sırasında hata oluştu.', [
                'user_id' => $user->id,
                'exception' => $exception,
            ]);

            return 0;
        }
    }
}

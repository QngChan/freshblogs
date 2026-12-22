<?php

use App\Jobs\SendAnnouncementPush;
use App\Models\Announcement;
use App\Models\User;
use App\Models\WebPushSubscription;
use Illuminate\Support\Facades\Queue;

it('stores a browser push subscription for the authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->postJson(route('push-subscriptions.store'), [
        'endpoint' => 'https://push.example.test/subscription-1',
        'keys' => [
            'p256dh' => 'public-key',
            'auth' => 'auth-token',
        ],
        'content_encoding' => 'aes128gcm',
    ])->assertOk()->assertJson(['subscribed' => true]);

    $subscription = WebPushSubscription::query()->firstOrFail();
    expect($subscription->user_id)->toBe($user->id)
        ->and($subscription->subscription['keys']['p256dh'])->toBe('public-key');
});

it('queues a push job when an administrator enables browser notifications', function () {
    Queue::fake();
    config([
        'services.webpush.subject' => 'mailto:test@example.com',
        'services.webpush.public_key' => 'public-vapid-key',
        'services.webpush.private_key' => 'private-vapid-key',
    ]);
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->post(route('admin.announcements.store'), [
        'title' => 'Yeni bildirim',
        'body' => 'Fresh Blogs üzerinde yeni bir duyuru var.',
        'type' => 'info',
        'push_enabled' => '1',
    ])->assertRedirect();

    Queue::assertPushed(SendAnnouncementPush::class, function (SendAnnouncementPush $job): bool {
        return $job->announcement instanceof Announcement && $job->announcement->push_enabled;
    });
});

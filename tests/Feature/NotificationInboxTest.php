<?php

use App\Models\Announcement;
use App\Models\User;

function publishAnnouncement(array $attributes = [], ?User $recipient = null): Announcement
{
    $announcement = Announcement::factory()->create([
        'audience_role' => 'all', 'display_location' => 'inbox', 'published_at' => now(), ...$attributes,
    ]);

    if ($recipient !== null) {
        $announcement->recipients()->attach($recipient);
    }

    return $announcement;
}

it('marks a notification as read when it is opened and goes to its link', function () {
    $user = User::factory()->create();
    $announcement = publishAnnouncement(['action_url' => route('feed')], $user);
    publishAnnouncement([], $user);

    $this->actingAs($user)->getJson(route('notifications.unread-count'))->assertExactJson(['count' => 2]);
    $this->get(route('notifications.open', $announcement))->assertRedirect(route('feed'));
    $this->getJson(route('notifications.unread-count'))->assertExactJson(['count' => 1]);

    $this->post(route('notifications.read-all'))->assertRedirect();
    $this->getJson(route('notifications.unread-count'))->assertExactJson(['count' => 0]);
});

it('does not open the notification of another user', function () {
    $announcement = publishAnnouncement(['action_url' => route('feed')], User::factory()->create());

    $this->actingAs(User::factory()->create())->get(route('notifications.open', $announcement))->assertNotFound();
});

it('shows only active banners addressed to the visitor', function () {
    publishAnnouncement(['title' => 'Herkese açık bant', 'display_location' => 'banner', 'published_at' => now()->subHour()]);
    publishAnnouncement(['title' => 'Yönetici bandı', 'display_location' => 'banner', 'audience_role' => 'admin']);
    publishAnnouncement(['title' => 'Bitmiş bant', 'display_location' => 'both', 'ends_at' => now()->subMinute()]);
    publishAnnouncement(['title' => 'Gelecek bant', 'display_location' => 'both', 'starts_at' => now()->addDay()]);

    $this->get(route('contact.create'))
        ->assertSee('Herkese açık bant')
        ->assertDontSee(['Yönetici bandı', 'Bitmiş bant', 'Gelecek bant']);

    $this->actingAs(User::factory()->create(['role' => 'admin']))->get(route('contact.create'))->assertSee('Yönetici bandı');
});

it('keeps a dismissed banner closed for members and guests', function () {
    $announcement = publishAnnouncement(['title' => 'Kapatılacak bant', 'display_location' => 'banner']);

    $this->post(route('notifications.dismiss', $announcement))->assertRedirect();
    $this->get(route('contact.create'))->assertDontSee('Kapatılacak bant');

    $this->flushSession();
    $user = User::factory()->create();
    $this->actingAs($user)->get(route('contact.create'))->assertSee('Kapatılacak bant');
    $this->post(route('notifications.dismiss', $announcement))->assertRedirect();
    $this->get(route('contact.create'))->assertDontSee('Kapatılacak bant');
});

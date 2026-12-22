<?php

use App\Models\Announcement;
use App\Models\SiteSetting;
use App\Models\User;

it('protects the admin area by role', function () {
    $user = User::factory()->create();
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($user)->get('/admin')->assertForbidden();
    $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Genel bakış');
});

it('publishes announcements to every user', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $recipient = User::factory()->create();

    $this->actingAs($admin)->post('/admin/announcements', [
        'title' => 'Fresh Blogs güncellemesi',
        'body' => 'Yeni özellikler yayında.',
        'type' => 'info',
    ])->assertRedirect();

    $announcement = Announcement::query()->firstOrFail();
    expect($announcement->recipients()->whereKey($recipient->id)->exists())->toBeTrue();
    $this->actingAs($recipient)->get('/notifications')->assertOk()->assertSee('Fresh Blogs güncellemesi');
});

it('redirects visitors to maintenance while keeping admin access', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    SiteSetting::set('maintenance_mode', true, 'boolean');

    $this->get('/feed')->assertRedirect(route('maintenance'));
    $this->actingAs($admin)->get('/admin')->assertOk();
});

it('stores authenticated contact messages for the admin team', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post('/contact', [
        'subject' => 'Bir önerim var',
        'body' => 'Akışta daha fazla kategori görmek istiyorum.',
    ])->assertRedirect(route('account.messages'));

    $this->assertDatabaseHas('contact_messages', [
        'user_id' => $user->id,
        'subject' => 'Bir önerim var',
        'status' => 'open',
    ]);
});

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

    it('blocks visitors with redirect to maintenance page during maintenance while keeping admin and login access', function () {
        $admin = User::factory()->create(['role' => 'admin']);
        SiteSetting::set('maintenance_mode', true, 'boolean');

        $this->get('/feed')->assertRedirect(route('maintenance'));
        $this->get(route('maintenance'))->assertStatus(503)->assertHeader('Retry-After')->assertSee('Birazdan yeniden buradayız');
        $this->getJson('/feed')->assertStatus(503)->assertJsonStructure(['message']);
        $this->get('/login')->assertOk();
        $this->get('/admin')->assertRedirect('/login');
        $this->actingAs(User::factory()->create())->get('/feed')->assertRedirect(route('maintenance'));
        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Bakım modu açık');
        $this->actingAs($admin)->get('/feed')->assertOk();
    });

it('lets an administrator finish the two factor challenge during maintenance', function () {
    $admin = User::factory()->create([
        'role' => 'admin',
        'password' => 'password',
    ]);
    $admin->forceFill([
        'two_factor_secret' => encrypt('secret'),
        'two_factor_recovery_codes' => encrypt(json_encode(['kurtarma-kodu'])),
        'two_factor_confirmed_at' => now(),
    ])->save();
    SiteSetting::set('maintenance_mode', true, 'boolean');

    $this->post('/login', ['email' => $admin->email, 'password' => 'password'])->assertRedirect('/two-factor-challenge');
    $this->get('/two-factor-challenge')->assertOk();
    $this->post('/two-factor-challenge', ['recovery_code' => 'kurtarma-kodu'])->assertRedirect();
    $this->assertAuthenticatedAs($admin);
    $this->post('/logout')->assertRedirect();
    $this->assertGuest();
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

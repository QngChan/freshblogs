<?php

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;

it('registers a user, logs them in and sends the verification mail', function () {
    Notification::fake();

    $this->post(route('register'), [
        'name' => 'Yeni Üye',
        'email' => 'yeni@freshblogs.test',
        'password' => 'sifre12345',
        'password_confirmation' => 'sifre12345',
    ])->assertRedirect(route('dashboard', absolute: false));

    $user = User::query()->where('email', 'yeni@freshblogs.test')->firstOrFail();
    expect($user->role)->toBe('user');
    $this->assertAuthenticatedAs($user);
    Notification::assertSentTo($user, VerifyEmail::class, fn (VerifyEmail $notification): bool => $notification->toMail($user)->subject === 'E-posta adresini doğrula');
});

it('shows Turkish validation messages on registration', function () {
    User::factory()->create(['email' => 'dolu@freshblogs.test']);

    $this->post(route('register'), ['name' => '', 'email' => 'dolu@freshblogs.test', 'password' => '123', 'password_confirmation' => '456'])
        ->assertSessionHasErrors([
            'name' => 'Ad soyad alanı zorunludur.',
            'email' => 'E-posta daha önce kullanılmış.',
            'password' => 'Şifre en az 8 karakter olmalıdır.',
        ]);

    $this->assertGuest();
});

it('offers one-click verification only in a local install without a mail server', function () {
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)->post(route('verification.local'))->assertNotFound();
    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();

    $this->app['env'] = 'local';
    config(['mail.default' => 'log']);

    $this->actingAs($user)->get(route('verification.notice'))->assertOk()->assertSee('E-postamı şimdi doğrula');
    $this->withSession(['_token' => 'test'])->post(route('verification.local'), ['_token' => 'test'])->assertRedirect(route('dashboard'));
    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();
});

it('shows the mascot and a visibility toggle for both password fields', function () {
    $this->get(route('register'))
        ->assertOk()
        ->assertSee('data-mascot="idle"', false)
        ->assertSee('data-password-toggle="password"', false)
        ->assertSee('data-password-toggle="password_confirmation"', false);
});

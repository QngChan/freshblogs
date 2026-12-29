<?php

use App\Models\User;

beforeEach(function () {
    $this->suspendedUser = User::factory()->create(['suspended_at' => now(), 'suspension_reason' => 'Spam']);
});

it('blocks a suspended user at login with the reason', function () {
    $this->post(route('login.store'), ['email' => $this->suspendedUser->email, 'password' => 'password'])
        ->assertSessionHasErrors(['email' => 'Hesabın askıya alındı. Gerekçe: Spam']);

    $this->assertGuest();
});

it('does not reveal the suspension when the password is wrong', function () {
    $this->post(route('login.store'), ['email' => $this->suspendedUser->email, 'password' => 'yanlis'])
        ->assertSessionHasErrors(['email' => 'E-posta adresi veya şifre hatalı.']);
});

it('ends the open session of a suspended user', function () {
    $this->actingAs($this->suspendedUser)->get(route('dashboard'))->assertRedirect(route('login'));
    $this->assertGuest();

    $this->actingAs($this->suspendedUser)->getJson(route('notifications.unread-count'))->assertForbidden();
});

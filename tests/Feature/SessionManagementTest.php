<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;

it('lists and closes only sessions owned by the authenticated user', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    DB::table('sessions')->insert([
        [
            'id' => 'user-session',
            'user_id' => $user->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Fresh Browser',
            'payload' => 'payload',
            'last_activity' => now()->timestamp,
        ],
        [
            'id' => 'other-session',
            'user_id' => $otherUser->id,
            'ip_address' => '127.0.0.2',
            'user_agent' => 'Other Browser',
            'payload' => 'payload',
            'last_activity' => now()->timestamp,
        ],
    ]);

    $this->actingAs($user)
        ->get(route('account.sessions'))
        ->assertOk()
        ->assertViewIs('account.sessions')
        ->assertSee('Fresh Browser');

    $this->actingAs($user)
        ->delete(route('account.sessions.destroy', 'user-session'))
        ->assertRedirect();

    $this->assertDatabaseMissing('sessions', ['id' => 'user-session']);
    $this->assertDatabaseHas('sessions', ['id' => 'other-session']);
});

it('closes the other sessions and invalidates remember-me cookies', function () {
    $user = User::factory()->create(['remember_token' => 'eski-anahtar']);
    DB::table('sessions')->insert(['id' => 'telefon', 'user_id' => $user->id, 'payload' => 'payload', 'last_activity' => now()->timestamp]);

    $this->actingAs($user)->delete(route('account.sessions.destroy-others'))->assertRedirect();

    $this->assertDatabaseMissing('sessions', ['id' => 'telefon']);
    expect($user->fresh()->remember_token)->not->toBe('eski-anahtar');
});

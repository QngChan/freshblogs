<?php

use App\Models\Announcement;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\User;

it('redirects guests away from the user dashboard', function () {
    $this->get(route('dashboard'))
        ->assertRedirect(route('login'));
});

it('shows the signed-in user dashboard with private summaries', function () {
    $user = User::factory()->create(['name' => 'Ada Lovelace']);
    $otherUser = User::factory()->create();
    $ownPost = Post::factory()->for($user, 'author')->create([
        'title' => 'Benim Fresh Blogs yazım',
        'views' => 240,
    ]);
    Post::factory()->for($otherUser, 'author')->create(['title' => 'Başka kullanıcının yazısı']);
    $announcement = Announcement::factory()->create(['title' => 'Hoş geldin duyurusu']);
    $user->announcements()->attach($announcement, ['read_at' => null, 'deleted_at' => null]);
    ContactMessage::factory()->for($user)->create(['subject' => 'Dashboard mesajı']);
    ContactMessage::factory()->for($otherUser)->create(['subject' => 'Başka kullanıcının özel mesajı']);

    $response = $this->actingAs($user)->get(route('dashboard'));

    $response->assertOk()
        ->assertSee('Merhaba, Ada Lovelace.')
        ->assertSee('Benim Fresh Blogs yazım')
        ->assertSee('Dashboard mesajı')
        ->assertSee('Hoş geldin duyurusu')
        ->assertSee('240')
        ->assertDontSee('Başka kullanıcının özel mesajı');
});

<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;

it('creates a comment for an authenticated reader', function () {
    $author = User::factory()->create();
    $reader = User::factory()->create();
    $category = Category::factory()->create();
    $post = Post::factory()->for($author, 'author')->create();
    $post->categories()->attach($category);

    $response = $this->actingAs($reader)->post("/posts/{$post->id}/comments", ['body' => 'Bu yazı çok faydalıydı.']);

    $response->assertRedirect();
    $this->assertDatabaseHas('comments', ['post_id' => $post->id, 'user_id' => $reader->id, 'body' => 'Bu yazı çok faydalıydı.']);
});

it('redirects guests when they try to comment', function () {
    $post = Post::factory()->create();

    $this->post("/posts/{$post->id}/comments", ['body' => 'Giriş yapmadan yorum.'])->assertRedirect(route('login'));
});

it('toggles a post reaction for the authenticated reader', function () {
    $reader = User::factory()->create();
    $post = Post::factory()->create();

    $this->actingAs($reader)->post("/posts/{$post->id}/reaction", ['reaction' => 'up'])->assertRedirect();
    $this->assertDatabaseHas('post_reactions', ['post_id' => $post->id, 'user_id' => $reader->id, 'reaction' => 'up']);

    $this->actingAs($reader)->post("/posts/{$post->id}/reaction", ['reaction' => 'up'])->assertRedirect();
    $this->assertDatabaseMissing('post_reactions', ['post_id' => $post->id, 'user_id' => $reader->id]);
});

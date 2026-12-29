<?php

use App\Models\Comment;
use App\Models\CommentModerationAttempt;
use App\Models\Poll;
use App\Models\PollOption;
use App\Models\Post;
use App\Models\User;

it('runs comment moderation when a user edits an existing comment', function () {
    $user = User::factory()->create();
    $post = Post::factory()->for(User::factory(), 'author')->create();
    $comment = Comment::factory()->for($post)->for($user, 'user')->create(['body' => 'Temiz yorum']);

    $response = $this->actingAs($user)->put(route('comments.update', $comment), [
        'body' => 'Bu yorumda siktir gibi yasaklı içerik var.',
    ]);

    $response->assertSessionHasErrors('body');
    expect($comment->refresh()->body)->toBe('Temiz yorum');
    $this->assertDatabaseHas('comment_moderation_attempts', [
        'user_id' => $user->id,
        'post_id' => $post->id,
    ]);
});

it('runs comment moderation when an administrator edits a comment', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $post = Post::factory()->for(User::factory(), 'author')->create();
    $comment = Comment::factory()->for($post)->create(['body' => 'Temiz yorum']);

    $response = $this->actingAs($admin)->put(route('admin.comments.update', $comment), [
        'body' => 'Siktir yazan yönetici düzenlemesi.',
    ]);

    $response->assertSessionHasErrors('body');
    expect($comment->refresh()->body)->toBe('Temiz yorum');
    expect(CommentModerationAttempt::query()->where('user_id', $admin->id)->exists())->toBeTrue();
});

it('blocks writes against unpublished posts', function () {
    $user = User::factory()->create();
    $draft = Post::factory()->draft()->for(User::factory(), 'author')->create();
    $poll = Poll::factory()->for($draft)->create();
    $option = PollOption::factory()->for($poll)->create();

    $this->actingAs($user)->post(route('posts.reaction', $draft), ['reaction' => 'up'])->assertNotFound();
    $this->actingAs($user)->post(route('bookmarks.toggle', $draft))->assertNotFound();
    $this->actingAs($user)->post(route('reading-history.store', $draft))->assertNotFound();
    $this->actingAs($user)->post(route('polls.vote', $poll), ['poll_option_id' => $option->id])->assertNotFound();

    $this->assertDatabaseMissing('post_reactions', ['post_id' => $draft->id, 'user_id' => $user->id]);
    $this->assertDatabaseMissing('bookmarks', ['post_id' => $draft->id, 'user_id' => $user->id]);
    $this->assertDatabaseMissing('reading_histories', ['post_id' => $draft->id, 'user_id' => $user->id]);
});

it('does not expose author email addresses in RSS', function () {
    $author = User::factory()->create(['email' => 'private-author@example.com', 'name' => 'RSS Yazarı']);
    Post::factory()->for($author, 'author')->create(['title' => 'RSS güvenlik yazısı']);

    $response = $this->get(route('rss'));

    $response->assertOk()->assertSee('RSS güvenlik yazısı')->assertSee('RSS Yazarı')->assertDontSee('private-author@example.com');
});

it('redirects unverified users before security settings', function () {
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)->get(route('security.edit'))
        ->assertRedirect(route('verification.notice'));
});

<?php

use App\Models\Comment;
use App\Models\CommentModerationAttempt;
use App\Models\ContactMessage;
use App\Models\ExceptionLog;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\UploadedFile;

it('blocks moderated comments and records the moderation attempt', function () {
    $author = User::factory()->create();
    $reader = User::factory()->create();
    $post = Post::factory()->for($author, 'author')->create();

    $this->actingAs($reader)
        ->post(route('comments.store', $post), ['body' => 'Bu yazıda siktir gibi bir ifade var.'])
        ->assertSessionHasErrors('body');

    $this->assertDatabaseHas('comment_moderation_attempts', [
        'user_id' => $reader->id,
        'post_id' => $post->id,
        'status' => 'pending',
    ]);
    $this->assertDatabaseMissing('comments', ['post_id' => $post->id]);
});

it('stores a Giphy comment and renders account history pages', function () {
    $author = User::factory()->create();
    $reader = User::factory()->create();
    $post = Post::factory()->for($author, 'author')->create();

    $this->actingAs($reader)
        ->post(route('comments.store', $post), [
            'body' => '',
            'giphy_id' => 'xT9IgG50Fb7Mi0prBC',
        ])
        ->assertRedirect();

    $comment = Comment::query()->where('post_id', $post->id)->firstOrFail();
    expect($comment->giphy_id)->toBe('xT9IgG50Fb7Mi0prBC');

    ContactMessage::factory()->create(['user_id' => $reader->id, 'subject' => 'Destek Mesajı']);
    $this->actingAs($reader)->get(route('account.comments'))->assertOk()->assertSee($post->title);
    $this->actingAs($reader)->get(route('account.messages'))->assertOk()->assertSee('Destek Mesajı');
});

it('rejects local GIF uploads after the Giphy-only migration', function () {
    $author = User::factory()->create();
    $reader = User::factory()->create();
    $post = Post::factory()->for($author, 'author')->create();

    $this->actingAs($reader)
        ->post(route('comments.store', $post), [
            'body' => 'Local GIF artık kullanılmamalı.',
            'gif' => UploadedFile::fake()->create('yorum.gif', 100, 'image/gif'),
        ])
        ->assertSessionHasErrors('gif');

    $this->assertDatabaseMissing('comments', ['post_id' => $post->id, 'user_id' => $reader->id]);
});

it('exposes comment moderation and exception logs to administrators', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    CommentModerationAttempt::factory()->create();
    ExceptionLog::factory()->create(['message' => 'Test hata kaydı']);

    $this->actingAs($admin)->get(route('admin.comments.index'))->assertOk()->assertSee('Yorumlar');
    $this->actingAs($admin)->get(route('admin.logs.index'))->assertOk()->assertSee('Test hata kaydı');
});
test('example', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

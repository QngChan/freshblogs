<?php

use App\Models\Category;
use App\Models\Comment;
use App\Models\Poll;
use App\Models\Post;
use App\Models\User;

it('lets a reader follow an author and view their profile', function () {
    $reader = User::factory()->create();
    $author = User::factory()->create();
    Post::factory()->for($author, 'author')->create();

    $this->actingAs($reader)->post(route('authors.follow', $author))->assertRedirect();
    $this->assertDatabaseHas('follows', ['user_id' => $reader->id, 'followed_user_id' => $author->id]);
    $this->get(route('authors.show', $author))->assertOk()->assertSee($author->name);
});

it('supports comment replies and lets the post owner select the best answer', function () {
    $owner = User::factory()->create();
    $replyAuthor = User::factory()->create();
    $category = Category::factory()->create();
    $post = Post::factory()->for($owner, 'author')->create();
    $post->categories()->attach($category);
    $comment = Comment::factory()->for($post)->for($replyAuthor, 'user')->create();

    $this->actingAs($owner)->post(route('comments.store', $post), [
        'parent_id' => $comment->id,
        'body' => 'Bu da bir yanıt.',
    ])->assertRedirect();
    $this->actingAs($owner)->post(route('comments.best', $comment))->assertRedirect();

    $this->assertDatabaseHas('comments', ['parent_id' => $comment->id, 'body' => 'Bu da bir yanıt.']);
    expect($comment->refresh()->is_best)->toBeTrue();
});

it('publishes the latest published posts through RSS', function () {
    $author = User::factory()->create();
    $post = Post::factory()->for($author, 'author')->create(['title' => 'RSS yazısı']);

    $this->get(route('rss'))->assertOk()->assertHeader('Content-Type', 'application/rss+xml; charset=UTF-8')->assertSee($post->title);
});

it('creates and records a vote in a post poll', function () {
    $author = User::factory()->create();
    $voter = User::factory()->create();
    $category = Category::factory()->create();

    $this->actingAs($author)->post('/write', [
        'title' => 'Anketli yazı',
        'excerpt' => 'Okuyucu anketi.',
        'body' => str_repeat('Bu yazı anket özelliğini doğrulamak için yazılmıştır. ', 3),
        'category_ids' => [$category->id],
        'status' => 'published',
        'poll_question' => 'Hangisini seçersin?',
        'poll_options' => ['Birinci seçenek', 'İkinci seçenek'],
    ])->assertRedirect();

    $poll = Poll::query()->with('options')->firstOrFail();
    $this->actingAs($voter)->post(route('polls.vote', $poll), ['poll_option_id' => $poll->options->first()->id])->assertRedirect();
    $this->assertDatabaseHas('poll_votes', ['poll_id' => $poll->id, 'user_id' => $voter->id]);
    $this->assertDatabaseHas('poll_options', ['id' => $poll->options->first()->id, 'votes' => 1]);
});

<?php

use App\Models\Comment;
use App\Models\Post;
use App\Models\PostReaction;
use App\Models\User;

it('creates the requested demo dataset without downloading covers when skipped', function () {
    $this->artisan('demo:seed', [
        '--users' => 3,
        '--posts' => 4,
        '--comments' => 5,
        '--replies' => 5,
        '--skip-covers' => true,
    ])->assertSuccessful();

    expect(User::query()->where('email', 'like', 'demo.%@freshblogs.test')->count())->toBe(3)
        ->and(Post::query()->where('slug', 'like', 'demo-post-%')->count())->toBe(4)
        ->and(Comment::query()->count())->toBe(10)
        ->and(Comment::query()->whereNotNull('parent_id')->count())->toBe(5)
        ->and(PostReaction::query()->count())->toBeGreaterThan(0);
});

it('refuses to overwrite an existing demo dataset without fresh mode', function () {
    User::factory()->create(['email' => 'demo.0001@freshblogs.test']);
    Post::factory()->create(['slug' => 'demo-post-0001']);

    $this->artisan('demo:seed', ['--skip-covers' => true])->assertFailed();
});

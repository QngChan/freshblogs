<?php

use App\Models\Announcement;
use App\Models\PageVisit;
use App\Models\Post;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
});

it('allows only administrators to manage users', function () {
    $editor = User::factory()->create(['role' => 'content_manager']);

    $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
    $this->actingAs($editor)->delete(route('admin.users.destroy', $this->admin))->assertForbidden();
});

it('filters users by search, role and status', function () {
    User::factory()->create(['name' => 'Aranan Kişi', 'role' => 'content_manager', 'suspended_at' => now()]);
    User::factory()->create(['name' => 'Başka Biri']);

    $this->actingAs($this->admin)
        ->get(route('admin.users.index', ['q' => 'Aranan', 'role' => 'content_manager', 'status' => 'suspended']))
        ->assertOk()->assertSee('Aranan Kişi')->assertDontSee('Başka Biri');
});

it('updates, suspends, restores and deletes a user', function () {
    $user = User::factory()->create();
    $this->actingAs($this->admin);

    $this->get(route('admin.users.show', $user))->assertOk()->assertSee($user->email);
    $this->put(route('admin.users.update', $user), ['name' => 'Yeni Ad', 'email' => 'yeni@example.com', 'role' => 'content_manager'])->assertSessionHas('success');
    expect($user->refresh()->only('name', 'email', 'role'))->toBe(['name' => 'Yeni Ad', 'email' => 'yeni@example.com', 'role' => 'content_manager']);

    $this->post(route('admin.users.suspend', $user))->assertSessionHasErrors('suspension_reason');
    $this->post(route('admin.users.suspend', $user), ['suspension_reason' => 'Spam'])->assertSessionHas('success');
    expect($user->refresh()->isSuspended())->toBeTrue();
    $this->post(route('admin.users.unsuspend', $user));
    expect($user->refresh()->isSuspended())->toBeFalse();

    $this->delete(route('admin.users.destroy', $user))->assertRedirect(route('admin.users.index'));
    $this->assertModelMissing($user);
});

it('never lets an administrator demote, suspend or delete themselves', function () {
    User::factory()->create(['role' => 'admin']);
    $this->actingAs($this->admin);

    $this->put(route('admin.users.update', $this->admin), ['name' => 'A', 'email' => $this->admin->email, 'role' => 'user'])->assertSessionHas('error');
    $this->post(route('admin.users.suspend', $this->admin), ['suspension_reason' => 'x'])->assertSessionHas('error');
    $this->delete(route('admin.users.destroy', $this->admin))->assertSessionHas('error');

    expect($this->admin->refresh()->role)->toBe('admin')->and($this->admin->isSuspended())->toBeFalse();
});

it('keeps announcements when their author is deleted', function () {
    $author = User::factory()->create(['role' => 'admin']);
    $announcement = Announcement::factory()->for($author, 'creator')->create();

    $this->actingAs($this->admin)->delete(route('admin.users.destroy', $author));

    expect($announcement->refresh()->creator_id)->toBe($this->admin->id);
});

it('exports users as a formula safe utf-8 csv', function () {
    User::factory()->create(['name' => '=HYPERLINK("x")']);
    User::factory()->create(['name' => 'Şükrü Öğüt']);

    $csv = $this->actingAs($this->admin)->get(route('admin.users.export'))->assertOk()->streamedContent();

    expect($csv)->toStartWith("\xEF\xBB\xBF")->toContain("'=HYPERLINK")->toContain('Şükrü Öğüt');
});

it('views the site as a user and returns to the administrator account', function () {
    $user = User::factory()->create();

    $this->actingAs($this->admin)->post(route('admin.users.impersonate', $user))->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);
    $this->get(route('feed'))->assertSee('Yönetici hesabına dön');
    $this->get(route('admin.users.index'))->assertForbidden();
    expect(PageVisit::query()->count())->toBe(0);

    $this->delete(route('impersonation.leave'))->assertRedirect(route('admin.users.show', $user));
    $this->assertAuthenticatedAs($this->admin);
    $this->get(route('admin.users.index'))->assertOk()->assertDontSee('fb-impersonation');
});

it('refuses to impersonate administrators', function () {
    $otherAdmin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($this->admin)->post(route('admin.users.impersonate', $otherAdmin))->assertSessionHas('error');
    $this->assertAuthenticatedAs($this->admin);
});

it('does not give administrator access through the leave route without impersonation', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->delete(route('impersonation.leave'))->assertRedirect(route('login'));
    $this->assertGuest();
});

it('tracks only successful public html pages', function () {
    $post = Post::factory()->create(['status' => 'published', 'published_at' => now()->subDay()]);

    $this->get(route('posts.show', $post))->assertOk();
    $this->get('/olmayan-sayfa')->assertNotFound();
    $this->get(route('rss'));
    $this->getJson(route('search.posts', ['q' => 'test']));
    $this->actingAs($this->admin)->get(route('admin.dashboard'))->assertOk();

    $visit = PageVisit::query()->sole();
    expect($visit->post_id)->toBe($post->id)->and($visit->session_hash)->toHaveLength(64);
    $this->get(route('admin.dashboard'))->assertSee('Sayfa görüntüleme')->assertSee($post->title);
});

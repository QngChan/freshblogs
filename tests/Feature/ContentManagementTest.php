<?php

use App\Models\Category;
use App\Models\Comment;
use App\Models\CommentReport;
use App\Models\Post;
use App\Models\User;
use App\Services\CommentModerationService;

beforeEach(function () {
    $this->editor = User::factory()->create(['role' => 'content_manager']);
    $this->actingAs($this->editor);
});

it('filters and searches posts', function () {
    Post::factory()->create(['title' => 'Yayındaki yazı']);
    Post::factory()->create(['title' => 'Planlı yazı', 'published_at' => now()->addDay()]);
    Post::factory()->draft()->create(['title' => 'Taslak yazı']);

    $this->get(route('admin.posts.index', ['status' => 'scheduled']))->assertSee('Planlı yazı')->assertSee('Planlandı')->assertDontSee('Yayındaki yazı');
    $this->get(route('admin.posts.index', ['status' => 'published']))->assertSee('Yayındaki yazı')->assertDontSee('Planlı yazı');
    $this->get(route('admin.posts.index', ['q' => 'Taslak yazı']))->assertSee('Taslak yazı')->assertDontSee('Yayındaki yazı');
    $this->get(route('admin.posts.index', ['status' => 'yok']))->assertNotFound();
});

it('exports the filtered posts as a safe CSV file', function () {
    Post::factory()->create(['title' => '=HYPERLINK("http://kotu.test")']);
    Post::factory()->draft()->create(['title' => 'Dışarıda kalan']);

    $csv = $this->get(route('admin.posts.export', ['status' => 'published']))->assertOk()->streamedContent();

    expect($csv)->toStartWith("\xEF\xBB\xBF")->toContain("'=HYPERLINK")->not->toContain('Dışarıda kalan');
});

it('publishes, unpublishes and schedules a post', function () {
    $post = Post::factory()->draft()->create();

    $this->post(route('admin.posts.toggle', $post))->assertRedirect();
    expect($post->refresh()->isPublished())->toBeTrue();
    $this->post(route('admin.posts.toggle', $post));
    expect($post->refresh()->status)->toBe('draft');
    $this->post(route('admin.posts.schedule', $post), ['published_at' => now()->addDay()->format('Y-m-d\TH:i')]);
    expect($post->refresh()->isScheduled())->toBeTrue();
    $this->post(route('admin.posts.schedule', $post), ['published_at' => now()->subDay()->format('Y-m-d\TH:i')])->assertSessionHasErrors('published_at');
});

it('rejects duplicate categories and explains why a used category stays', function () {
    $category = Category::factory()->create(['name' => 'Tasarım', 'slug' => 'tasarim']);
    $category->posts()->attach(Post::factory()->create());

    $this->post(route('admin.categories.store'), ['name' => 'TASARIM'])->assertSessionHasErrorsIn('category', 'name');
    $this->put(route('admin.categories.update', $category), ['name' => 'Arayüz'])->assertSessionHasNoErrors();
    $this->delete(route('admin.categories.destroy', $category))->assertRedirect()->assertSessionHas('error');

    expect($category->refresh()->slug)->toBe('arayuz');
});

it('blocks words added from the panel together with the built-in list', function () {
    $this->put(route('admin.banned-words.update'), ['words' => "bahis*\nyasak ifade\n\nbahis*"])->assertSessionHasNoErrors();
    $moderation = app(CommentModerationService::class);

    expect($moderation->customTerms())->toBe(['bahis*', 'yasak ifade'])
        ->and($moderation->matchingCategories('BAHİSLER burada'))->toHaveKey('custom')
        ->and($moderation->matchingCategories('SİKTİR git'))->toHaveKey('profanity')
        ->and($moderation->matchingCategories('Güzel bir yazı olmuş'))->toBe([]);

    $this->actingAs(User::factory()->create())->get(route('admin.banned-words.edit'))->assertForbidden();
});

it('deletes replies together with their comment', function () {
    $comment = Comment::factory()->create();
    Comment::factory()->create(['post_id' => $comment->post_id, 'parent_id' => $comment->id]);

    $this->delete(route('admin.comments.destroy', $comment))->assertRedirect();

    expect(Comment::query()->count())->toBe(0);
});

it('records who reviewed a report and hides the comment', function () {
    $report = CommentReport::factory()->create(['status' => 'open']);

    $this->put(route('admin.moderation.reports.update', $report), ['status' => 'resolved', 'comment_status' => 'hidden'])->assertRedirect();

    expect($report->refresh()->reviewed_by)->toBe($this->editor->id)
        ->and($report->comment->status)->toBe('hidden');
    $this->get(route('admin.moderation.reports.index', ['status' => 'resolved']))->assertOk()->assertSee('Çözüldü');
});

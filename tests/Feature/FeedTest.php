<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('renders published posts and hides drafts from the public feed', function () {
    $author = User::factory()->create();
    $category = Category::factory()->create();
    $published = Post::factory()->for($author, 'author')->create(['title' => 'Yayınlanan fikir']);
    $published->categories()->attach($category);
    $draft = Post::factory()->for($author, 'author')->draft()->create(['title' => 'Gizli taslak']);
    $draft->categories()->attach($category);

    $response = $this->get('/feed');

    $response->assertOk()
        ->assertSee('Yayınlanan fikir')
        ->assertDontSee('Gizli taslak');
});

it('creates a published post for the authenticated author', function () {
    $author = User::factory()->create();
    $category = Category::factory()->create();

    $response = $this->actingAs($author)->post('/write', [
        'title' => 'Sade tasarım kararları',
        'excerpt' => 'Kısa bir özet.',
        'body' => str_repeat('Bu yazı, tasarım kararlarını sadeleştirmek için pratik bir yaklaşım anlatır. ', 3),
        'category_ids' => [$category->id],
        'status' => 'published',
    ]);

    $post = Post::query()->where('title', 'Sade tasarım kararları')->firstOrFail();

    $response->assertRedirect(route('posts.show', $post));
    $this->assertDatabaseHas('post_category', ['post_id' => $post->id, 'category_id' => $category->id]);
    expect($post->refresh()->isPublished())->toBeTrue();
});

it('forbids a user from editing another user\'s post', function () {
    $owner = User::factory()->create();
    $stranger = User::factory()->create();
    $post = Post::factory()->for($owner, 'author')->create();

    $this->actingAs($stranger)->get("/write/{$post->id}/edit")->assertForbidden();
});

it('stores an uploaded cover image for a post', function () {
    Storage::fake('public');
    $author = User::factory()->create();
    $category = Category::factory()->create();

    $this->actingAs($author)->post('/write', [
        'title' => 'Görsel destekli yazı',
        'excerpt' => 'Kapak görseli olan yazı.',
        'body' => str_repeat('Bu yazı görsel yükleme akışını doğrulamak için hazırlanmıştır. ', 3),
        'category_ids' => [$category->id],
        'status' => 'published',
        'cover_image' => UploadedFile::fake()->create('kapak.gif', 100, 'image/gif'),
    ])->assertRedirect();

    $post = Post::query()->where('title', 'Görsel destekli yazı')->firstOrFail();
    expect($post->cover_image)->not->toBeNull();
    Storage::disk('public')->assertExists($post->cover_image);
});

it('loads the next feed page through the infinite feed endpoint', function () {
    $author = User::factory()->create();
    Post::factory()->count(11)->for($author, 'author')->create();

    $response = $this->get('/feed/load-more?page=2');

    $response->assertOk()->assertHeader('X-Has-More', '0')->assertSee('article');
});

it('ranks trending posts by reactions from the last seven days', function () {
    $old = Post::factory()->create(['title' => 'Eskiden popüler', 'published_at' => now()->subMonth()]);
    $fresh = Post::factory()->create(['title' => 'Bu hafta gündem', 'published_at' => now()->subMonths(2)]);
    User::factory(3)->create()->each(fn (User $user) => $old->reactions()->forceCreate(['user_id' => $user->id, 'reaction' => 'up', 'created_at' => now()->subDays(10)]));
    $fresh->reactions()->create(['user_id' => User::factory()->create()->id, 'reaction' => 'up']);

    $this->get('/feed?sort=hot')->assertOk()->assertSeeInOrder(['Bu hafta gündem', 'Eskiden popüler']);
});

it('shows the privacy notice linked from the cookie banner', function () {
    $this->get('/feed')->assertSee(route('privacy'));
    $this->get('/kvkk')->assertOk()->assertSee('Aydınlatma metni');
});

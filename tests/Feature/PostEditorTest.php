<?php

use App\Models\Category;
use App\Models\Comment;
use App\Models\Follow;
use App\Models\PollVote;
use App\Models\Post;
use App\Models\PostImage;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Tarayıcıdaki formun gönderdiği alanlar (boş anket kutuları dâhil).
 *
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function postForm(array $overrides = []): array
{
    return [
        'title' => 'Editör denemesi',
        'body' => str_repeat('Türkçe içerik örneği yazıyoruz. ', 5),
        'category_ids' => [Category::factory()->create()->id],
        'status' => 'published',
        'poll_question' => '',
        'poll_options' => ['', '', '', '', ''],
        ...$overrides,
    ];
}

it('saves a post without a poll and with several categories and tags', function () {
    $categories = Category::factory()->count(2)->create();

    $this->actingAs(User::factory()->create())->post(route('posts.store'), postForm([
        'category_ids' => $categories->modelKeys(),
        'tags' => 'Laravel, #tasarım, laravel, , Odak',
        'meta_title' => 'Özel başlık',
    ]))->assertSessionHasNoErrors()->assertRedirect();

    $post = Post::query()->sole();
    expect($post->categories)->toHaveCount(2)
        ->and($post->tags()->pluck('slug')->sort()->values()->all())->toBe(['laravel', 'odak', 'tasarim'])
        ->and($post->meta_title)->toBe('Özel başlık')
        ->and($post->poll)->toBeNull();
});

it('returns Turkish validation errors and keeps the old input', function () {
    $this->actingAs(User::factory()->create())->from(route('posts.create'))->post(route('posts.store'), [
        'title' => '',
        'body' => 'Kısa metin',
        'status' => 'published',
        'poll_question' => 'Tek seçenek olur mu?',
        'poll_options' => ['Evet', ''],
    ])->assertRedirect(route('posts.create'))->assertSessionHasErrors([
        'title' => 'Başlık alanı zorunludur.',
        'body' => 'İçerik en az 80 karakter olmalıdır.',
        'category_ids' => 'En az bir kategori seç.',
        'poll_options' => 'Anket için en az iki seçenek gir.',
    ]);

    $this->get(route('posts.create'))->assertSee('Kısa metin')->assertSee('Tek seçenek olur mu?');
});

it('allows a short body only for drafts', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('posts.store'), postForm(['status' => 'draft', 'body' => 'İlk not']))
        ->assertSessionHasNoErrors();

    expect(Post::query()->sole()->status)->toBe('draft');
});

it('counts Turkish words correctly for the reading time', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('posts.store'), postForm(['body' => str_repeat('ağaçlı ', 200)]));

    expect(Post::query()->sole()->read_time_minutes)->toBe(1);
});

it('lets only content managers create a category from the form', function () {
    $form = postForm(['category_ids' => null, 'new_category' => 'Yapay Zekâ']);

    $this->actingAs(User::factory()->create())->post(route('posts.store'), $form)->assertSessionHasErrors('new_category');
    $this->actingAs(User::factory()->create(['role' => 'content_manager']))->post(route('posts.store'), $form)->assertSessionHasNoErrors();

    expect(Post::query()->sole()->categories()->value('slug'))->toBe('yapay-zeka');
});

it('keeps poll votes for unchanged options and removes a cleared poll', function () {
    $author = User::factory()->create();
    $form = postForm(['poll_question' => 'Hangisi?', 'poll_options' => ['Bir', 'İki', '']]);
    $this->actingAs($author)->post(route('posts.store'), $form);
    $post = Post::query()->sole();
    $option = $post->poll->options()->where('label', 'Bir')->sole();
    $option->increment('votes');
    PollVote::query()->create(['poll_id' => $post->poll->id, 'poll_option_id' => $option->id, 'user_id' => $author->id]);

    $this->put(route('posts.update', $post), [...$form, 'poll_options' => ['Bir', 'Üç']])->assertSessionHasNoErrors();

    expect($post->poll->options()->pluck('votes', 'label')->all())->toBe(['Bir' => 1, 'Üç' => 0])
        ->and(PollVote::query()->count())->toBe(1);

    $this->put(route('posts.update', $post), postForm())->assertSessionHasNoErrors();
    expect($post->poll()->exists())->toBeFalse();
});

it('replaces and removes images on edit and deletes every file with the post', function () {
    Storage::fake('public');
    $author = User::factory()->create();
    $this->actingAs($author)->post(route('posts.store'), postForm([
        'cover_image' => UploadedFile::fake()->create('kapak.gif', 10, 'image/gif'),
        'images' => [UploadedFile::fake()->create('a.gif', 10, 'image/gif'), UploadedFile::fake()->create('b.gif', 10, 'image/gif')],
    ]))->assertSessionHasNoErrors();
    $post = Post::query()->sole();
    [$first, $second] = $post->images->all();
    $oldCover = $post->cover_image;
    $inline = basename($this->post(route('posts.images.store'), ['image' => UploadedFile::fake()->create('c.gif', 10, 'image/gif')])->assertOk()->json('url'));

    $this->put(route('posts.update', $post), postForm([
        'body' => str_repeat('Görselli içerik ', 8)."![c](/storage/posts/inline/{$inline})",
        'cover_image' => UploadedFile::fake()->create('yeni.gif', 10, 'image/gif'),
        'remove_images' => [$first->id],
    ]))->assertSessionHasNoErrors();

    $post->refresh();
    expect($post->images()->pluck('id')->all())->toBe([$second->id]);
    Storage::disk('public')->assertMissing([$oldCover, $first->path])->assertExists([$post->cover_image, $second->path, "posts/inline/{$inline}"]);

    $this->delete(route('posts.destroy', $post))->assertRedirect();
    expect(Storage::disk('public')->allFiles())->toBe([]);
});

it('does not remove images that belong to another post', function () {
    $author = User::factory()->create();
    $post = Post::factory()->for($author, 'author')->create();
    $foreignImage = PostImage::factory()->create();

    $this->actingAs($author)->put(route('posts.update', $post), postForm(['remove_images' => [$foreignImage->id]]));

    expect($foreignImage->fresh())->not->toBeNull();
});

it('hides a scheduled post until its time and then notifies followers once', function () {
    $author = User::factory()->create();
    $follower = User::factory()->create();
    Follow::query()->create(['user_id' => $follower->id, 'followed_user_id' => $author->id]);

    $this->actingAs($author)->post(route('posts.store'), postForm(['status' => 'scheduled', 'published_at' => now()->subHour()->format('Y-m-d\TH:i')]))
        ->assertSessionHasErrors('published_at');
    $this->post(route('posts.store'), postForm(['status' => 'scheduled', 'published_at' => now()->addHours(2)->format('Y-m-d\TH:i')]))
        ->assertSessionHasNoErrors();
    $post = Post::query()->sole();

    $this->artisan('posts:announce-scheduled');
    expect($post->isScheduled())->toBeTrue()->and($follower->announcements()->count())->toBe(0);
    $this->actingAs($follower)->get(route('posts.show', $post))->assertNotFound();

    $this->travel(3)->hours();
    $this->artisan('posts:announce-scheduled');
    $this->artisan('posts:announce-scheduled');

    $this->get(route('posts.show', $post))->assertOk();
    expect($follower->announcements()->count())->toBe(1)
        ->and($author->announcements()->sole()->title)->toBe('Planladığın yazı yayında');
});

it('notifies followers only for the first publication', function () {
    $author = User::factory()->create();
    $follower = User::factory()->create();
    Follow::query()->create(['user_id' => $follower->id, 'followed_user_id' => $author->id]);
    $oldPost = Post::factory()->for($author, 'author')->create(['published_at' => now()->subMonth()]);

    $this->actingAs($author)->put(route('posts.update', $oldPost), postForm());
    expect($follower->announcements()->count())->toBe(0);

    $this->post(route('posts.store'), postForm());
    $post = Post::query()->latest('id')->first();
    $this->put(route('posts.update', $post), postForm(['status' => 'draft']));
    $this->put(route('posts.update', $post), postForm());

    expect($follower->announcements()->count())->toBe(1);
});

it('keeps other users out of the write actions', function () {
    $post = Post::factory()->create();
    Comment::factory()->for($post)->create();
    $this->actingAs(User::factory()->create());

    $this->put(route('posts.update', $post), postForm())->assertForbidden();
    $this->delete(route('posts.destroy', $post))->assertForbidden();
    $this->post(route('admin.posts.toggle', $post))->assertForbidden();
});

it('renders the live preview with escaped HTML', function () {
    $this->actingAs(User::factory()->create())
        ->postJson(route('posts.preview'), ['body' => "## Başlık\n<script>alert(1)</script>"])
        ->assertOk()
        ->assertJsonPath('html', fn (string $html): bool => str_contains($html, '<h2>Başlık</h2>') && ! str_contains($html, '<script>'));
});

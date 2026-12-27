<?php

use App\Models\Category;
use App\Models\Comment;
use App\Models\CommentReport;
use App\Models\Post;
use App\Models\ReadingHistory;
use App\Models\SiteSetting;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Support\Facades\Route;

it('renders markdown safely with heading anchors', function () {
    $post = Post::factory()->create(['body' => "## Kurulum\n\n**kalın**\nikinci satır\n\n<script>alert(1)</script>\n\n[kötü](javascript:alert(1))"]);

    $this->get(route('posts.show', $post))
        ->assertOk()
        ->assertSee('<h2 id="bolum-1-kurulum">Kurulum</h2>', false)
        ->assertSee('href="#bolum-1-kurulum"', false)
        ->assertSee("<strong>kalın</strong><br>\nikinci satır", false)
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertDontSee('javascript:alert', false);
});

it('exposes post meta fields and structured data to search engines', function () {
    $post = Post::factory()->create(['meta_title' => 'Arama başlığı', 'meta_description' => 'Arama açıklaması', 'title' => '</script><b>x']);

    $this->get(route('posts.show', $post))
        ->assertSee('<title>Arama başlığı — Fresh Blogs</title>', false)
        ->assertSee('<meta name="description" content="Arama açıklaması">', false)
        ->assertSee('<link rel="canonical" href="'.route('posts.show', $post).'">', false)
        ->assertSee('"@type":"BlogPosting"', false)
        ->assertDontSee('</script><b>x', false);
});

it('lists only published posts in the sitemap and points robots to it', function () {
    $published = Post::factory()->create();
    $draft = Post::factory()->draft()->create();
    $scheduled = Post::factory()->create(['published_at' => now()->addDay()]);

    $xml = $this->get('/sitemap.xml')->assertOk()->getContent();

    expect(simplexml_load_string($xml))->not->toBeFalse()
        ->and($xml)->toContain(route('posts.show', $published))
        ->not->toContain($draft->slug)
        ->not->toContain($scheduled->slug);
    $this->get('/robots.txt')->assertOk()->assertSee('Sitemap: '.route('sitemap'));
});

it('produces well formed RSS for titles with special characters', function () {
    Post::factory()->create(['title' => 'Kedi & <köpek> ]]>']);

    $feed = simplexml_load_string($this->get(route('rss'))->getContent());

    expect((string) $feed->channel->item->title)->toBe('Kedi & <köpek> ]]>');
});

it('filters the archive by year and month', function () {
    Post::factory()->create(['title' => 'Mart yazısı', 'published_at' => '2024-03-10 10:00']);
    Post::factory()->create(['title' => 'Mayıs yazısı', 'published_at' => '2024-05-10 10:00']);
    Post::factory()->create(['title' => 'Eski yazı', 'published_at' => '2023-03-10 10:00']);

    $this->get(route('archive', ['year' => 2024, 'month' => 3]))->assertSee('Mart yazısı')->assertDontSee('Mayıs yazısı')->assertDontSee('Eski yazı');
    $this->get(route('archive', ['year' => 2024]))->assertSee('Mart yazısı')->assertSee('Mayıs yazısı')->assertDontSee('Eski yazı');
    $this->get(route('archive', ['year' => 'abc', 'month' => 99]))->assertOk()->assertSee('Eski yazı');
});

it('filters the feed by tag', function () {
    $tag = Tag::factory()->create();
    Post::factory()->create(['title' => 'Etiketli yazı'])->tags()->attach($tag);
    Post::factory()->create(['title' => 'Etiketsiz yazı']);

    $this->get(route('feed', ['tag' => $tag->slug]))->assertSee('Etiketli yazı')->assertDontSee('Etiketsiz yazı');
});

it('loads further feed pages from the partial endpoint', function () {
    Post::factory()->count(11)->create();

    $this->get(route('feed', ['sort' => 'top']))->assertSee(route('feed.load-more').'?sort=top&amp;page=2', false);
});

it('ignores malformed filter parameters', function () {
    $this->get('/feed?q[]=a&sort[]=b&tag[]=c&category[]=d')->assertOk();
    $this->get('/search/posts?q[]=a')->assertOk()->assertExactJson(['data' => []]);
    $this->get('/archive?year[]=1&month[]=2')->assertOk();
});

it('keeps the furthest reading progress and offers to resume', function () {
    $reader = User::factory()->create();
    $post = Post::factory()->create();

    $this->actingAs($reader)->get(route('posts.show', $post))->assertDontSee('data-resume-button', false);
    $this->postJson(route('reading-history.store', $post), ['progress' => 60])->assertNoContent();
    $this->postJson(route('reading-history.store', $post), ['progress' => 20])->assertNoContent();
    $this->postJson(route('reading-history.store', $post), ['progress' => 101])->assertUnprocessable();

    expect(ReadingHistory::query()->sole()->progress)->toBe(60);
    $this->get(route('posts.show', $post))->assertSee('%60 kadarını okumuştun');
});

it('counts one view per session and leaves previews uncounted', function () {
    $post = Post::factory()->create(['views' => 0]);

    $this->get(route('posts.show', [$post, 'preview' => 1]));
    $this->get(route('posts.show', $post));
    $this->get(route('posts.show', $post));

    expect($post->refresh()->views)->toBe(1);
});

it('shows a preview banner on drafts only to people allowed to see them', function () {
    $draft = Post::factory()->draft()->create();

    $this->get(route('posts.show', $draft))->assertNotFound();
    $this->actingAs($draft->author)->get(route('posts.show', $draft))->assertOk()->assertSee('Bu yazı yayında değil')->assertSee('noindex,nofollow');
});

it('returns guests to the post they were reading after login', function () {
    $post = Post::factory()->create();
    $user = User::factory()->create();

    $this->get(route('posts.show', $post));
    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('posts.show', $post));
});

it('keeps replies on two levels and quotes the answered reply', function () {
    $post = Post::factory()->create();
    $parent = Comment::factory()->for($post)->create();
    $reply = Comment::factory()->for($post)->create(['parent_id' => $parent->id]);

    $this->actingAs(User::factory()->create())->post(route('comments.store', $post), ['parent_id' => $reply->id, 'body' => 'Yanıta yanıt']);

    $this->assertDatabaseHas('comments', ['body' => 'Yanıta yanıt', 'parent_id' => $parent->id, 'quoted_comment_id' => $reply->id]);
});

it('allows editing a GIF comment without text but never empties a comment', function () {
    $comment = Comment::factory()->create(['body' => '', 'giphy_id' => 'abc123']);
    $this->actingAs($comment->user);

    $this->put(route('comments.update', $comment), ['body' => ''])->assertSessionHasNoErrors();
    $this->put(route('comments.update', $comment), ['body' => '', 'remove_gif' => '1'])->assertSessionHasErrors('body');

    expect($comment->refresh()->giphy_id)->toBe('abc123');
});

it('rejects reports on own or hidden comments', function () {
    $user = User::factory()->create();
    $own = Comment::factory()->for($user)->create();
    $hidden = Comment::factory()->create(['status' => 'hidden']);

    $this->actingAs($user)->post(route('comments.report', $own), ['reason' => 'spam'])->assertForbidden();
    $this->post(route('comments.report', $hidden), ['reason' => 'spam'])->assertNotFound();

    expect(CommentReport::query()->count())->toBe(0);
});

it('does not let one rate limit consume another', function () {
    $user = User::factory()->create();
    $comment = Comment::factory()->create();
    $this->actingAs($user);

    foreach (range(1, 8) as $attempt) {
        $this->post(route('comments.reaction', $comment), ['reaction' => 'up'])->assertRedirect();
    }

    $this->post(route('comments.report', $comment), ['reason' => 'spam'])->assertRedirect();
});

it('shows the about page from site settings with escaped markdown', function () {
    $this->get(route('about'))->assertOk()->assertSee('Fresh Blogs nedir?');

    SiteSetting::set('about_title', 'Biz kimiz?');
    SiteSetting::set('about_content', "## Ekip\n\n<img src=x onerror=alert(1)>");

    $this->get(route('about'))->assertSee('Biz kimiz?')->assertSee('<h2>Ekip</h2>', false)->assertDontSee('<img src=x', false);
});

it('renders Turkish error pages', function (int $status, string $text) {
    config(['app.debug' => false]);
    Route::get('/hata-denemesi', fn () => abort($status));

    $this->get('/hata-denemesi')->assertStatus($status)->assertSee($text);
})->with([
    [403, 'Bu alana erişemezsin'],
    [404, 'Bu sayfa bulunamadı'],
    [418, 'İşlem tamamlanamadı'],
    [419, 'Sayfanın süresi doldu'],
    [429, 'Biraz yavaşlayalım'],
    [500, 'Beklenmeyen bir hata oldu'],
    [502, 'Beklenmeyen bir hata oldu'],
    [503, 'Birazdan yeniden buradayız'],
]);

it('counts only published posts in the topic lists', function () {
    $category = Category::factory()->create(['name' => 'Sayılan konu']);
    Post::factory()->create()->categories()->attach($category);
    Post::factory()->draft()->create()->categories()->attach($category);

    $this->get(route('feed'))->assertSeeInOrder(['Sayılan konu', '<small>1</small>'], false);
});

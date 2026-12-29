<?php

namespace App\Models;

use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $slug
 * @property string|null $excerpt
 * @property string $body
 * @property string $status
 * @property Carbon|null $published_at
 * @property int $read_time_minutes
 * @property int $views
 */
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id', 'title', 'slug', 'excerpt', 'body', 'status',
        'published_at', 'cover_image', 'read_time_minutes', 'views',
        'meta_title', 'meta_description', 'publication_notified_at', 'awaiting_publication',
    ];

    protected function casts(): array
    {
        return ['published_at' => 'datetime', 'publication_notified_at' => 'datetime', 'awaiting_publication' => 'boolean'];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'post_category');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PostImage::class)->orderBy('position');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(PostReaction::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    public function poll(): HasOne
    {
        return $this->hasOne(Poll::class);
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'published')->where('published_at', '<=', now());
    }

    public function isPublished(): bool
    {
        return $this->status === 'published' && $this->published_at !== null && $this->published_at->isPast();
    }

    public function isScheduled(): bool
    {
        return $this->status === 'published' && $this->published_at !== null && $this->published_at->isFuture();
    }

    public function statusLabel(): string
    {
        return match (true) {
            $this->isScheduled() => 'Planlandı',
            $this->status === 'published' => 'Yayında',
            $this->status === 'archived' => 'Arşiv',
            default => 'Taslak',
        };
    }

    /**
     * Markdown metnini güvenli HTML'e çevirir: ham HTML kaçışlanır, javascript: bağlantıları silinir.
     */
    public static function renderMarkdown(string $markdown): string
    {
        return Str::markdown($markdown, [
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
            'max_nesting_level' => 50,
            'renderer' => ['soft_break' => "<br>\n"],
        ]);
    }

    /**
     * Yazı gövdesini HTML olarak, h2/h3 başlıklarından çıkan içindekiler listesiyle birlikte döndürür.
     *
     * @return array{html: string, toc: array<int, array{id: string, title: string, level: int}>}
     */
    public function renderedBody(): array
    {
        $toc = [];
        $html = preg_replace_callback('/<h([1-6])>(.*?)<\/h\1>/s', function (array $match) use (&$toc): string {
            // Sayfadaki tek h1 yazının başlığıdır; gövdedeki h1'ler h2 olur.
            $level = max(2, (int) $match[1]);
            $title = html_entity_decode(strip_tags($match[2]), ENT_QUOTES);
            $id = 'bolum-'.(count($toc) + 1).'-'.Str::slug($title);
            $toc[] = ['id' => $id, 'title' => $title, 'level' => $level];

            return "<h{$level} id=\"{$id}\">{$match[2]}</h{$level}>";
        }, self::renderMarkdown($this->body));

        return ['html' => $html, 'toc' => array_values(array_filter($toc, fn (array $item): bool => $item['level'] <= 3))];
    }

    /**
     * Arama motoru açıklaması: özel meta alanı, yoksa özet, yoksa gövdenin başı.
     */
    public function seoDescription(): string
    {
        $text = $this->meta_description ?: ($this->excerpt ?: strip_tags(self::renderMarkdown($this->body)));

        return Str::limit(Str::squish(html_entity_decode($text, ENT_QUOTES)), 160);
    }

    /**
     * Kapak görselinin adresi; kapak yoksa yerel hazır kapaklardan biri.
     */
    public function coverUrl(): string
    {
        return $this->cover_image
            ? Storage::url($this->cover_image)
            : asset('images/covers/kapak-'.($this->id % 5 + 1).'.svg');
    }
}

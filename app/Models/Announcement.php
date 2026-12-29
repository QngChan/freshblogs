<?php

namespace App\Models;

use Database\Factories\AnnouncementFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Announcement extends Model
{
    /** @use HasFactory<AnnouncementFactory> */
    use HasFactory;

    protected $fillable = [
        'creator_id', 'title', 'body', 'type', 'category', 'audience_role',
        'display_location', 'starts_at', 'ends_at', 'action_url',
        'action_text', 'push_enabled', 'push_sent_at', 'published_at',
        'push_success_count', 'push_failure_count', 'push_error',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'push_enabled' => 'boolean',
            'push_sent_at' => 'datetime',
        ];
    }

    /**
     * Yayınlanmış ve yayın aralığı şu anı kapsayan duyurular.
     *
     * @param  Builder<Announcement>  $query
     */
    #[Scope]
    protected function active(Builder $query): void
    {
        $query->whereNotNull('published_at')
            ->where(fn (Builder $query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn (Builder $query) => $query->whereNull('ends_at')->orWhere('ends_at', '>', now()));
    }

    /**
     * Sayfa üstünde gösterilecek, kullanıcının henüz kapatmadığı en yeni duyuru.
     *
     * @param  array<int, int>  $dismissedIds
     */
    public static function bannerFor(?User $user, array $dismissedIds = []): ?self
    {
        return static::query()
            ->active()
            ->whereIn('display_location', ['banner', 'both'])
            ->whereIn('audience_role', $user === null ? ['all'] : ['all', $user->role])
            ->whereNotIn('id', $dismissedIds)
            ->when($user, fn (Builder $query) => $query->whereDoesntHave(
                'recipients',
                fn (Builder $query) => $query->whereKey($user->id)->whereNotNull('announcement_user.header_dismissed_at'),
            ))
            ->latest('published_at')
            ->first();
    }

    /**
     * Push istenmiş, henüz gönderilmemiş ve yayın aralığı şu anı kapsayan duyurular.
     *
     * @param  Builder<Announcement>  $query
     */
    #[Scope]
    protected function pushDue(Builder $query): void
    {
        $query->active()->where('push_enabled', true)->whereNull('push_sent_at');
    }

    public function isPushDue(): bool
    {
        return static::query()->pushDue()->whereKey($this->id)->exists();
    }

    public function isScheduled(): bool
    {
        return $this->starts_at !== null && $this->starts_at->isFuture();
    }

    public function isExpired(): bool
    {
        return $this->ends_at !== null && $this->ends_at->isPast();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function recipients(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot(['read_at', 'dismissed_at', 'header_dismissed_at', 'deleted_at'])
            ->withTimestamps();
    }
}

<?php

namespace App\Models;

use App\Services\PostFiles;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $suspended_at
 * @property string|null $suspension_reason
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password', 'role', 'suspended_at', 'suspension_reason'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail, PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * Hesap silinince yazıların diskteki görselleri de temizlenir.
     */
    protected static function booted(): void
    {
        static::deleting(function (User $user): void {
            $user->posts()->get()->each(fn (Post $post) => app(PostFiles::class)->deleteAll($post));
        });
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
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

    public function readingHistory(): HasMany
    {
        return $this->hasMany(ReadingHistory::class);
    }

    public function contactMessages(): HasMany
    {
        return $this->hasMany(ContactMessage::class);
    }

    public function webPushSubscriptions(): HasMany
    {
        return $this->hasMany(WebPushSubscription::class);
    }

    public function announcements(): BelongsToMany
    {
        return $this->belongsToMany(Announcement::class)->withPivot(['read_at', 'dismissed_at']);
    }

    public function follows(): HasMany
    {
        return $this->hasMany(Follow::class);
    }

    public function followers(): HasMany
    {
        return $this->hasMany(Follow::class, 'followed_user_id');
    }

    public function pollVotes(): HasMany
    {
        return $this->hasMany(PollVote::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function isSuspended(): bool
    {
        return $this->suspended_at !== null;
    }

    /**
     * "Beni hatırla" çerezlerini geçersiz kılar; kapatılan oturum kendiliğinden geri açılamaz.
     */
    public function forgetRememberedDevices(): void
    {
        $this->forceFill(['remember_token' => Str::random(60)])->save();
    }

    public function closeSessions(?string $except = null): void
    {
        DB::table('sessions')
            ->where('user_id', $this->id)
            ->when($except, fn ($query) => $query->where('id', '!=', $except))
            ->delete();
        $this->forgetRememberedDevices();
    }

    public function suspensionMessage(): string
    {
        $message = trans('auth.suspended');

        return filled($this->suspension_reason)
            ? $message.' '.trans('auth.suspended_reason', ['reason' => $this->suspension_reason])
            : $message;
    }

    /**
     * Kullanıcının gelen kutusunda şu an görünmesi gereken bildirimler.
     */
    public function inbox(): BelongsToMany
    {
        return $this->announcements()
            ->active()
            ->where('display_location', '!=', 'banner')
            ->wherePivotNull('deleted_at');
    }

    public function unreadNotificationsCount(): int
    {
        return $this->inbox()->wherePivotNull('read_at')->count();
    }

    public function pageVisits(): HasMany
    {
        return $this->hasMany(PageVisit::class);
    }

    public function canManageContent(): bool
    {
        return in_array($this->role, ['admin', 'content_manager'], true);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'suspended_at' => 'datetime',
        ];
    }
}

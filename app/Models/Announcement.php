<?php

namespace App\Models;

use Database\Factories\AnnouncementFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Announcement extends Model
{
    /** @use HasFactory<AnnouncementFactory> */
    use HasFactory;

    protected $fillable = [
        'creator_id', 'title', 'body', 'type', 'audience_role',
        'display_location', 'starts_at', 'ends_at', 'action_url',
        'action_text', 'push_enabled', 'push_sent_at', 'published_at',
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

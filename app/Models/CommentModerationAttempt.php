<?php

namespace App\Models;

use Database\Factories\CommentModerationAttemptFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommentModerationAttempt extends Model
{
    /** @use HasFactory<CommentModerationAttemptFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id', 'post_id', 'body', 'matched_categories', 'status',
        'reviewed_by', 'reviewed_at',
    ];

    protected function casts(): array
    {
        return ['matched_categories' => 'array', 'reviewed_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}

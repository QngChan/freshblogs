<?php

namespace App\Models;

use Database\Factories\PollOptionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PollOption extends Model
{
    /** @use HasFactory<PollOptionFactory> */
    use HasFactory;

    protected $fillable = ['poll_id', 'label', 'votes'];

    public function poll(): BelongsTo
    {
        return $this->belongsTo(Poll::class);
    }
}

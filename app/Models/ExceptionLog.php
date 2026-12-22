<?php

namespace App\Models;

use Database\Factories\ExceptionLogFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExceptionLog extends Model
{
    /** @use HasFactory<ExceptionLogFactory> */
    use HasFactory;

    protected $fillable = [
        'level', 'status', 'resolved_at', 'resolved_by', 'exception',
        'message', 'file', 'line', 'trace', 'method', 'url', 'user_id',
        'user_name', 'user_email', 'ip_address', 'user_agent', 'device_type',
        'platform', 'browser', 'accept_language', 'referer', 'route_name',
        'environment',
    ];

    protected function casts(): array
    {
        return ['resolved_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}

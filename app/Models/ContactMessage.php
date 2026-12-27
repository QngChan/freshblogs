<?php

namespace App\Models;

use Database\Factories\ContactMessageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactMessage extends Model
{
    /** @use HasFactory<ContactMessageFactory> */
    use HasFactory;

    protected $fillable = ['user_id', 'guest_name', 'guest_email', 'subject', 'body', 'reply', 'replied_by', 'replied_at', 'status'];

    protected function casts(): array
    {
        return ['replied_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Üye mesajında üyenin, misafir mesajında forma yazılan ad.
     */
    public function senderName(): string
    {
        return $this->user->name ?? $this->guest_name ?? 'Misafir';
    }

    public function senderEmail(): ?string
    {
        return $this->user->email ?? $this->guest_email;
    }

    public function repliedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'replied_by');
    }
}

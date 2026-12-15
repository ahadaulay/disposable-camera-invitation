<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MediaItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'guest_session_id',
        'type',
        'file_path',
        'thumbnail_path',
        'file_size',
        'is_hidden',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'is_hidden' => 'boolean',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function guestSession(): BelongsTo
    {
        return $this->belongsTo(GuestSession::class);
    }
}

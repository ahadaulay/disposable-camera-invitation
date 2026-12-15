<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'name',
        'couple_names',
        'cover_photo_path',
        'slug',
        'event_date',
        'welcome_message',
        'theme',
        'enable_greeting_video',
        'max_photos',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'enable_greeting_video' => 'boolean',
            'max_photos' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function guestSessions(): HasMany
    {
        return $this->hasMany(GuestSession::class);
    }

    public function mediaItems(): HasMany
    {
        return $this->hasMany(MediaItem::class);
    }

    public function getCoverPhotoUrlAttribute(): ?string
    {
        if (! $this->cover_photo_path) {
            return null;
        }

        return Storage::disk('public')->url($this->cover_photo_path);
    }

    public function getGuestUrlAttribute(): string
    {
        return route('guest.event', ['slug' => $this->slug]);
    }
}

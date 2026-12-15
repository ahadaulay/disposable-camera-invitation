<?php

namespace Tests\Feature;

use App\Livewire\Panel\EventRecapPanel;
use App\Models\Event;
use App\Models\GuestSession;
use App\Models\MediaItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class PhaseFourTest extends TestCase
{
    use RefreshDatabase;

    public function test_portrait_photo_caps_longest_side_and_returns_immutable_cache_headers(): void
    {
        Storage::fake('local');

        $event = Event::create([
            'name' => 'Resepsi Portrait',
            'couple_names' => 'Adi & Nia',
            'slug' => 'adi-nia-portrait',
            'event_date' => '2026-12-20',
            'theme' => 'classic-romantic',
            'enable_greeting_video' => false,
            'max_photos' => 10,
            'is_active' => true,
        ]);

        $session = GuestSession::create([
            'event_id' => $event->id,
            'device_token' => (string) Str::uuid(),
            'guest_name' => 'Doni',
        ]);

        // Foto portrait tinggi > 1920px (mis. 1500 x 3000)
        $portrait = UploadedFile::fake()->image('portrait.jpg', 1500, 3000);

        $this->postJson(route('guest.media.photos', ['slug' => $event->slug]), [
            'photo' => $portrait,
            'device_token' => $session->device_token,
        ])->assertCreated();

        $media = MediaItem::where('guest_session_id', $session->id)->firstOrFail();
        $mainSize = getimagesizefromstring(Storage::disk('local')->get($media->file_path));
        $thumbSize = getimagesizefromstring(Storage::disk('local')->get($media->thumbnail_path));

        $this->assertSame(960, $mainSize[0]);
        $this->assertSame(1920, $mainSize[1]);
        $this->assertSame(240, $thumbSize[0]);
        $this->assertSame(480, $thumbSize[1]);

        $thumbResponse = $this->withHeaders(['X-Device-Token' => $session->device_token])
            ->get(route('guest.media.thumb', ['slug' => $event->slug, 'mediaItem' => $media->id]));

        $thumbResponse->assertOk();
        $cacheControl = (string) $thumbResponse->headers->get('Cache-Control');
        $this->assertStringContainsString('private', $cacheControl);
        $this->assertStringContainsString('immutable', $cacheControl);
    }

    public function test_cross_event_media_access_is_blocked_with_404(): void
    {
        Storage::fake('local');

        $admin = User::factory()->admin()->create();
        $eventA = Event::create([
            'name' => 'Acara A',
            'couple_names' => 'A & B',
            'slug' => 'acara-a',
            'event_date' => '2026-12-20',
            'is_active' => true,
        ]);
        $eventB = Event::create([
            'name' => 'Acara B',
            'couple_names' => 'C & D',
            'slug' => 'acara-b',
            'event_date' => '2026-12-21',
            'is_active' => true,
        ]);

        $sessionA = GuestSession::create([
            'event_id' => $eventA->id,
            'device_token' => (string) Str::uuid(),
            'guest_name' => 'Tamu A',
        ]);
        $sessionB = GuestSession::create([
            'event_id' => $eventB->id,
            'device_token' => (string) Str::uuid(),
            'guest_name' => 'Tamu B',
        ]);

        $path = "events/{$eventA->id}/photos/a1.jpg";
        Storage::disk('local')->put($path, UploadedFile::fake()->image('a1.jpg', 600, 600)->get());

        $mediaA = MediaItem::create([
            'event_id' => $eventA->id,
            'guest_session_id' => $sessionA->id,
            'type' => 'photo',
            'file_path' => $path,
            'file_size' => 100,
        ]);

        // Guest B mencoba akses media Event A lewat URL Event B
        $this->withHeaders(['X-Device-Token' => $sessionB->device_token])
            ->get(route('guest.media.view', ['slug' => $eventB->slug, 'mediaItem' => $mediaA->id]))
            ->assertNotFound();

        // Admin mencoba akses media Event A lewat URL Event B
        $this->actingAs($admin)
            ->get(route('panel.media.view', ['event' => $eventB->id, 'mediaItem' => $mediaA->id]))
            ->assertNotFound();
    }

    public function test_recap_panel_aggregate_stats_reflect_hidden_and_visible_counts(): void
    {
        Storage::fake('local');

        $admin = User::factory()->admin()->create();
        $event = Event::create([
            'name' => 'Acara Stats',
            'couple_names' => 'E & F',
            'slug' => 'acara-stats',
            'event_date' => '2026-12-22',
            'is_active' => true,
        ]);

        $guest = GuestSession::create([
            'event_id' => $event->id,
            'device_token' => (string) Str::uuid(),
            'guest_name' => 'Tari',
        ]);

        MediaItem::create([
            'event_id' => $event->id,
            'guest_session_id' => $guest->id,
            'type' => 'photo',
            'file_path' => 'p1.jpg',
            'is_hidden' => false,
        ]);
        MediaItem::create([
            'event_id' => $event->id,
            'guest_session_id' => $guest->id,
            'type' => 'photo',
            'file_path' => 'p2.jpg',
            'is_hidden' => true,
        ]);
        MediaItem::create([
            'event_id' => $event->id,
            'guest_session_id' => $guest->id,
            'type' => 'video',
            'file_path' => 'v1.webm',
            'is_hidden' => false,
        ]);

        Livewire::actingAs($admin)
            ->test(EventRecapPanel::class, ['event' => $event, 'isAdmin' => true])
            ->assertViewHas('stats', [
                'guests_count' => 1,
                'videos_count' => 1,
                'photos_count' => 1,
                'hidden_count' => 1,
            ]);
    }
}

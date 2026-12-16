<?php

namespace Tests\Feature;

use App\Livewire\Guest\EventExperience;
use App\Models\Event;
use App\Models\GuestSession;
use App\Models\MediaItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class PhaseTwoTest extends TestCase
{
    use RefreshDatabase;

    private function createEvent(array $overrides = []): Event
    {
        return Event::create(array_merge([
            'name' => 'Resepsi Pernikahan',
            'couple_names' => 'Budi & Ani',
            'slug' => 'budi-ani-'.Str::lower(Str::random(4)),
            'event_date' => '2026-12-20',
            'welcome_message' => 'Selamat datang!',
            'theme' => 'classic-romantic',
            'enable_greeting_video' => true,
            'max_photos' => 2,
            'is_active' => true,
        ], $overrides));
    }

    public function test_guest_registers_once_and_restores_session_via_device_token(): void
    {
        $event = $this->createEvent(['enable_greeting_video' => true]);

        $component = Livewire::test(EventExperience::class, ['slug' => $event->slug])
            ->assertSet('stage', 'welcome')
            ->set('guestName', 'Rina Wijaya')
            ->call('startSession')
            ->assertHasNoErrors()
            ->assertSet('stage', 'video')
            ->assertDispatched('snapmomen-store-token');

        $token = $component->get('deviceToken');
        $this->assertTrue(Str::isUuid($token));

        $this->assertDatabaseHas('guest_sessions', [
            'event_id' => $event->id,
            'device_token' => $token,
            'guest_name' => 'Rina Wijaya',
            'has_recorded_video' => false,
            'photos_taken' => 0,
        ]);

        // Simulasikan browser dibuka ulang tanpa cookie, lalu localStorage mengirim token
        Livewire::test(EventExperience::class, ['slug' => $event->slug])
            ->assertSet('stage', 'welcome')
            ->call('syncDeviceToken', $token, false)
            ->assertSet('stage', 'video')
            ->assertSet('guestName', 'Rina Wijaya')
            ->call('skipVideo')
            ->assertSet('stage', 'camera');

        $this->assertSame(1, GuestSession::where('event_id', $event->id)->count());
    }

    public function test_guest_can_upload_one_greeting_video_and_cannot_duplicate(): void
    {
        Storage::fake('local');

        $event = $this->createEvent(['enable_greeting_video' => true]);
        $session = GuestSession::create([
            'event_id' => $event->id,
            'device_token' => (string) Str::uuid(),
            'guest_name' => 'Andi',
        ]);

        $videoFile = UploadedFile::fake()->create('greeting.webm', 600, 'video/webm');

        $this->postJson(route('guest.media.video', ['slug' => $event->slug]), [
            'video' => $videoFile,
            'device_token' => $session->device_token,
        ])->assertCreated()
            ->assertJson([
                'ok' => true,
                'has_recorded_video' => true,
            ]);

        $session->refresh();
        $this->assertTrue($session->has_recorded_video);

        $media = MediaItem::where('guest_session_id', $session->id)->where('type', 'video')->first();
        $this->assertNotNull($media);
        Storage::disk('local')->assertExists($media->file_path);

        // Upaya kirim video kedua harus ditolak
        $this->postJson(route('guest.media.video', ['slug' => $event->slug]), [
            'video' => UploadedFile::fake()->create('greeting2.webm', 500, 'video/webm'),
            'device_token' => $session->device_token,
        ])->assertStatus(422);

        // Kunjungan ulang dengan cookie langsung masuk ke tahap kamera
        $this->withUnencryptedCookie("snapmomen_device_{$event->id}", $session->device_token);
        Livewire::withCookies(["snapmomen_device_{$event->id}" => $session->device_token])
            ->test(EventExperience::class, ['slug' => $event->slug])
            ->assertSet('stage', 'camera');
    }

    public function test_photo_upload_resizes_generates_thumbnail_and_enforces_server_quota(): void
    {
        Storage::fake('local');

        $event = $this->createEvent([
            'enable_greeting_video' => false,
            'max_photos' => 2,
        ]);

        $session = GuestSession::create([
            'event_id' => $event->id,
            'device_token' => (string) Str::uuid(),
            'guest_name' => 'Sari',
        ]);

        // Jepretan 1 (resolusi > 1920px untuk verifikasi resize server-side)
        $photo1 = UploadedFile::fake()->image('snap1.jpg', 2400, 1600);
        $this->postJson(route('guest.media.photos', ['slug' => $event->slug]), [
            'photo' => $photo1,
            'device_token' => $session->device_token,
        ])->assertCreated()
            ->assertJson([
                'ok' => true,
                'photos_taken' => 1,
                'max_photos' => 2,
                'remaining' => 1,
            ]);

        // Jepretan 2
        $photo2 = UploadedFile::fake()->image('snap2.jpg', 1200, 900);
        $this->postJson(route('guest.media.photos', ['slug' => $event->slug]), [
            'photo' => $photo2,
            'device_token' => $session->device_token,
        ])->assertCreated()
            ->assertJson([
                'ok' => true,
                'photos_taken' => 2,
                'remaining' => 0,
            ]);

        // Jepretan 3 melebihi kuota -> ditolak 422
        $photo3 = UploadedFile::fake()->image('snap3.jpg', 1000, 1000);
        $this->postJson(route('guest.media.photos', ['slug' => $event->slug]), [
            'photo' => $photo3,
            'device_token' => $session->device_token,
        ])->assertStatus(422);

        $session->refresh();
        $this->assertSame(2, $session->photos_taken);

        $firstMedia = MediaItem::where('guest_session_id', $session->id)->first();
        Storage::disk('local')->assertExists($firstMedia->file_path);
        Storage::disk('local')->assertExists($firstMedia->thumbnail_path);

        $mainSize = getimagesizefromstring(Storage::disk('local')->get($firstMedia->file_path));
        $thumbSize = getimagesizefromstring(Storage::disk('local')->get($firstMedia->thumbnail_path));
        $this->assertSame(1920, $mainSize[0]);
        $this->assertSame(480, $thumbSize[0]);

        // Saat kuota penuh, kunjungan ulang langsung ke galeri pribadi
        Livewire::test(EventExperience::class, ['slug' => $event->slug])
            ->call('syncDeviceToken', $session->device_token, false)
            ->assertSet('stage', 'gallery');
    }

    public function test_guest_media_access_is_restricted_to_session_owner(): void
    {
        Storage::fake('local');

        $event = $this->createEvent(['enable_greeting_video' => false]);

        $owner = GuestSession::create([
            'event_id' => $event->id,
            'device_token' => (string) Str::uuid(),
            'guest_name' => 'Pemilik',
        ]);

        $other = GuestSession::create([
            'event_id' => $event->id,
            'device_token' => (string) Str::uuid(),
            'guest_name' => 'Tamu Lain',
        ]);

        $this->postJson(route('guest.media.photos', ['slug' => $event->slug]), [
            'photo' => UploadedFile::fake()->image('mine.jpg', 800, 600),
            'device_token' => $owner->device_token,
        ])->assertCreated();

        $media = MediaItem::where('guest_session_id', $owner->id)->firstOrFail();

        // Pemilik bisa akses thumbnail, view, dan download
        $this->withHeaders(['X-Device-Token' => $owner->device_token])
            ->get(route('guest.media.thumb', ['slug' => $event->slug, 'mediaItem' => $media->id]))
            ->assertOk();

        $this->withHeaders(['X-Device-Token' => $owner->device_token])
            ->get(route('guest.media.view', ['slug' => $event->slug, 'mediaItem' => $media->id]))
            ->assertOk();

        $this->withHeaders(['X-Device-Token' => $owner->device_token])
            ->get(route('guest.media.download', ['slug' => $event->slug, 'mediaItem' => $media->id]))
            ->assertOk()
            ->assertHeader('content-disposition');

        // Tamu lain ditolak 403
        $this->withHeaders(['X-Device-Token' => $other->device_token])
            ->get(route('guest.media.view', ['slug' => $event->slug, 'mediaItem' => $media->id]))
            ->assertForbidden();

        // Upload tanpa sesi ditolak 401
        $this->flushHeaders();
        $this->postJson(route('guest.media.photos', ['slug' => $event->slug]), [
            'photo' => UploadedFile::fake()->image('anon.jpg', 800, 600),
        ])->assertUnauthorized();
    }

    public function test_video_and_ten_photo_camera_stages_render_permission_prompt_and_flip_controls(): void
    {
        Storage::fake('local');

        $event = $this->createEvent([
            'enable_greeting_video' => true,
            'max_photos' => 10,
        ]);

        $component = Livewire::test(EventExperience::class, ['slug' => $event->slug])
            ->set('guestName', 'Dina')
            ->call('startSession')
            ->assertSet('stage', 'video')
            ->assertSee('Izinkan Kamera')
            ->assertSee('bg-slate-200', false)
            ->assertSee('switchCamera()', false)
            ->call('skipVideo')
            ->assertSet('stage', 'camera')
            ->assertSee('Kuota 10 Foto / Orang')
            ->assertSee('Izinkan Kamera')
            ->assertSee('Menu Efek')
            ->assertSee('onEffectOrbTap', false)
            ->assertSee('effectWheel', false)
            ->assertSee('bg-slate-200', false)
            ->assertSee('switchCamera()', false)
            ->call('setStage', 'photobooth')
            ->assertSet('stage', 'photobooth')
            ->assertSee('Belum Ada Foto untuk Photobooth');

        $token = $component->get('deviceToken');

        $this->postJson(route('guest.media.photos', ['slug' => $event->slug]), [
            'photo' => UploadedFile::fake()->image('pose1.jpg', 900, 1200),
            'device_token' => $token,
        ])->assertCreated();

        $component->call('refreshMediaState')
            ->call('setStage', 'photobooth')
            ->assertSet('stage', 'photobooth')
            ->assertSee('Template Photobooth')
            ->assertSee('snapmomenPhotobooth', false)
            ->assertSee('Unduh Foto Photobooth (PNG HD)');
    }
}

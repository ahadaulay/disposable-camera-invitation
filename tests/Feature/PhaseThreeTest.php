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
use ZipArchive;

class PhaseThreeTest extends TestCase
{
    use RefreshDatabase;

    private function seedEventWithMedia(): array
    {
        Storage::fake('local');

        $admin = User::factory()->admin()->create();
        $client = User::factory()->create(['role' => 'client']);
        $otherClient = User::factory()->create(['role' => 'client']);

        $event = Event::create([
            'client_id' => $client->id,
            'name' => 'Resepsi Budi & Ani',
            'couple_names' => 'Budi & Ani',
            'slug' => 'budi-ani-recap',
            'event_date' => '2026-12-20',
            'theme' => 'classic-romantic',
            'enable_greeting_video' => true,
            'max_photos' => 10,
            'is_active' => true,
        ]);

        $rina = GuestSession::create([
            'event_id' => $event->id,
            'device_token' => (string) Str::uuid(),
            'guest_name' => 'Rina Wijaya',
            'has_recorded_video' => true,
            'photos_taken' => 2,
        ]);

        $bagas = GuestSession::create([
            'event_id' => $event->id,
            'device_token' => (string) Str::uuid(),
            'guest_name' => 'Bagas Pratama',
            'has_recorded_video' => false,
            'photos_taken' => 1,
        ]);

        $photoPath1 = "events/{$event->id}/photos/p1.jpg";
        $thumbPath1 = "events/{$event->id}/thumbs/t1.jpg";
        $photoPath2 = "events/{$event->id}/photos/p2.jpg";
        $videoPath1 = "events/{$event->id}/videos/v1.webm";

        Storage::disk('local')->put($photoPath1, UploadedFile::fake()->image('p1.jpg', 800, 600)->get());
        Storage::disk('local')->put($thumbPath1, UploadedFile::fake()->image('t1.jpg', 400, 300)->get());
        Storage::disk('local')->put($photoPath2, UploadedFile::fake()->image('p2.jpg', 800, 600)->get());
        Storage::disk('local')->put($videoPath1, 'fake-webm-video-content');

        $photoRina = MediaItem::create([
            'event_id' => $event->id,
            'guest_session_id' => $rina->id,
            'type' => 'photo',
            'file_path' => $photoPath1,
            'thumbnail_path' => $thumbPath1,
            'file_size' => 1024,
            'is_hidden' => false,
        ]);

        $photoBagas = MediaItem::create([
            'event_id' => $event->id,
            'guest_session_id' => $bagas->id,
            'type' => 'photo',
            'file_path' => $photoPath2,
            'thumbnail_path' => null,
            'file_size' => 1024,
            'is_hidden' => false,
        ]);

        $videoRina = MediaItem::create([
            'event_id' => $event->id,
            'guest_session_id' => $rina->id,
            'type' => 'video',
            'file_path' => $videoPath1,
            'thumbnail_path' => null,
            'file_size' => 23,
            'is_hidden' => false,
        ]);

        return compact('admin', 'client', 'otherClient', 'event', 'rina', 'bagas', 'photoRina', 'photoBagas', 'videoRina');
    }

    public function test_admin_and_owning_client_can_view_recap_while_other_client_is_forbidden(): void
    {
        $data = $this->seedEventWithMedia();

        $this->actingAs($data['admin'])
            ->get(route('admin.events.recap', $data['event']))
            ->assertOk()
            ->assertSee('Budi &amp; Ani', false)
            ->assertSee('Rina Wijaya');

        $this->actingAs($data['client'])
            ->get(route('client.dashboard'))
            ->assertOk()
            ->assertSee('Budi &amp; Ani', false)
            ->assertSee('Rina Wijaya');

        $this->actingAs($data['otherClient']);
        Livewire::test(EventRecapPanel::class, ['event' => $data['event']])
            ->assertForbidden();
    }

    public function test_recap_search_moderation_tabs_and_lightbox(): void
    {
        $data = $this->seedEventWithMedia();

        $component = Livewire::actingAs($data['client'])
            ->test(EventRecapPanel::class, ['event' => $data['event']])
            ->assertSee('Rina Wijaya')
            ->assertSee('Bagas Pratama')
            ->set('guestSearch', 'Rina')
            ->assertSee('Rina Wijaya')
            ->assertDontSee('Bagas Pratama')
            ->set('guestSearch', '')
            ->call('toggleHide', $data['photoBagas']->id);

        $data['photoBagas']->refresh();
        $this->assertTrue($data['photoBagas']->is_hidden);

        $component->set('moderationFilter', 'visible')
            ->assertSee('Rina Wijaya')
            ->assertDontSee('Bagas Pratama')
            ->set('moderationFilter', 'all')
            ->call('openLightbox', $data['photoRina']->id)
            ->assertSet('lightboxMediaId', $data['photoRina']->id)
            ->call('stepLightbox', 1)
            ->assertSet('lightboxMediaId', $data['photoBagas']->id)
            ->call('closeLightbox')
            ->assertSet('lightboxMediaId', null)
            ->call('setTab', 'videos')
            ->assertSee('Rina Wijaya')
            ->call('setTab', 'guests')
            ->assertSee('Sudah Rekam');
    }

    public function test_panel_media_access_and_streaming_zip_export_excludes_hidden_media(): void
    {
        $data = $this->seedEventWithMedia();

        // Sembunyikan foto Bagas
        $data['photoBagas']->update(['is_hidden' => true]);

        // Klien lain ditolak
        $this->actingAs($data['otherClient'])
            ->get(route('panel.media.view', ['event' => $data['event']->id, 'mediaItem' => $data['photoRina']->id]))
            ->assertForbidden();

        $this->actingAs($data['otherClient'])
            ->get(route('panel.events.export-zip', $data['event']))
            ->assertForbidden();

        // Pemilik acara bisa unduh satuan dan thumbnail
        $this->actingAs($data['client'])
            ->get(route('panel.media.thumb', ['event' => $data['event']->id, 'mediaItem' => $data['photoRina']->id]))
            ->assertOk();

        $this->actingAs($data['client'])
            ->get(route('panel.media.download', ['event' => $data['event']->id, 'mediaItem' => $data['videoRina']->id]))
            ->assertOk()
            ->assertHeader('content-disposition');

        // Ekspor ZIP oleh Klien -> hanya berisi foto Rina & video Rina (foto Bagas tersembunyi)
        $zipResponse = $this->actingAs($data['client'])
            ->get(route('panel.events.export-zip', $data['event']));

        $zipResponse->assertOk();
        $zipBytes = $zipResponse->streamedContent();
        $this->assertStringStartsWith('PK', $zipBytes);

        $tmpZip = tempnam(sys_get_temp_dir(), 'snap_zip_');
        file_put_contents($tmpZip, $zipBytes);

        $archive = new ZipArchive;
        $this->assertTrue($archive->open($tmpZip) === true);
        $this->assertSame(2, $archive->numFiles);

        $names = [];
        for ($i = 0; $i < $archive->numFiles; $i++) {
            $names[] = $archive->getNameIndex($i);
        }

        $this->assertContains("foto/rina-wijaya-{$data['photoRina']->id}.jpg", $names);
        $this->assertContains("video-ucapan/rina-wijaya-{$data['videoRina']->id}.webm", $names);
        $this->assertNotContains("foto/bagas-pratama-{$data['photoBagas']->id}.jpg", $names);

        $archive->close();
        @unlink($tmpZip);
    }
}

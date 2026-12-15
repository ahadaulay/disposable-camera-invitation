<?php

namespace Tests\Feature;

use App\Livewire\Admin\EventForm;
use App\Livewire\Admin\EventIndex;
use App\Livewire\Auth\Login;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class PhaseOneTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_protected_panels(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/client')->assertRedirect('/login');
    }

    public function test_admin_and_client_login_and_role_isolation(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@test.local',
            'password' => Hash::make('secret123'),
        ]);

        $client = User::factory()->create([
            'email' => 'client@test.local',
            'password' => Hash::make('secret123'),
            'role' => 'client',
        ]);

        Livewire::test(Login::class)
            ->set('email', $admin->email)
            ->set('password', 'secret123')
            ->call('authenticate')
            ->assertRedirect(route('admin.events.index'));

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk();

        $this->actingAs($admin)
            ->get('/client')
            ->assertForbidden();

        auth()->logout();

        Livewire::test(Login::class)
            ->set('email', $client->email)
            ->set('password', 'secret123')
            ->call('authenticate')
            ->assertRedirect(route('client.dashboard'));

        $this->actingAs($client)
            ->get('/client')
            ->assertOk();

        $this->actingAs($client)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_can_create_event_with_cropped_cover_and_auto_client_account(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $photo = UploadedFile::fake()->image('couple.jpg', 1200, 800);

        Livewire::actingAs($admin)
            ->test(EventForm::class)
            ->set('couple_names', 'Budi & Ani')
            ->set('name', 'Resepsi Pernikahan')
            ->set('event_date', '2026-12-20')
            ->set('welcome_message', 'Selamat datang di hari bahagia kami!')
            ->set('theme', 'garden-sage')
            ->set('enable_greeting_video', true)
            ->set('max_photos', 12)
            ->set('coverPhoto', $photo)
            ->set('cropX', 0.1)
            ->set('cropY', 0.0)
            ->set('cropSize', 0.8)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.events.index'));

        $event = Event::where('slug', 'budi-ani')->first();
        $this->assertNotNull($event);
        $this->assertSame('garden-sage', $event->theme);
        $this->assertSame(12, $event->max_photos);
        $this->assertTrue($event->enable_greeting_video);
        $this->assertNotNull($event->cover_photo_path);

        Storage::disk('public')->assertExists($event->cover_photo_path);

        $imageBytes = Storage::disk('public')->get($event->cover_photo_path);
        $imageInfo = getimagesizefromstring($imageBytes);
        $this->assertSame(1000, $imageInfo[0]);
        $this->assertSame(1000, $imageInfo[1]);

        $this->assertNotNull($event->client);
        $this->assertSame('client', $event->client->role);
        $this->assertTrue(session()->has('created_client_credentials'));
    }

    public function test_admin_can_edit_toggle_reset_password_and_delete_event(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $client = User::factory()->create(['role' => 'client']);
        $oldCover = UploadedFile::fake()->image('old.jpg', 800, 800)->store('events/covers', 'public');

        $event = Event::create([
            'client_id' => $client->id,
            'name' => 'Acara Awal',
            'couple_names' => 'Rama & Shinta',
            'cover_photo_path' => $oldCover,
            'slug' => 'rama-shinta',
            'event_date' => '2026-12-25',
            'theme' => 'classic-romantic',
            'enable_greeting_video' => true,
            'max_photos' => 10,
            'is_active' => true,
        ]);

        $newCover = UploadedFile::fake()->image('new.png', 900, 900);

        Livewire::actingAs($admin)
            ->test(EventForm::class, ['event' => $event])
            ->set('name', 'Acara Diperbarui')
            ->set('theme', 'luxury-night')
            ->set('max_photos', 15)
            ->set('coverPhoto', $newCover)
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('admin.events.index'));

        $event->refresh();
        $this->assertSame('Acara Diperbarui', $event->name);
        $this->assertSame('luxury-night', $event->theme);
        $this->assertSame(15, $event->max_photos);
        Storage::disk('public')->assertMissing($oldCover);
        Storage::disk('public')->assertExists($event->cover_photo_path);

        $oldPasswordHash = $client->password;

        $component = Livewire::actingAs($admin)
            ->test(EventIndex::class)
            ->call('openQrModal', $event->id)
            ->assertSee('<svg', false)
            ->call('closeQrModal')
            ->call('toggleActive', $event->id)
            ->call('resetClientPassword', $event->id);

        $event->refresh();
        $client->refresh();

        $this->assertFalse($event->is_active);
        $this->assertNotSame($oldPasswordHash, $client->password);
        $this->assertNotNull($component->get('clientCredentialsModal'));

        $updatedCoverPath = $event->cover_photo_path;

        Livewire::actingAs($admin)
            ->test(EventIndex::class)
            ->call('confirmDelete', $event->id)
            ->call('deleteEvent');

        $this->assertDatabaseMissing('events', ['id' => $event->id]);
        $this->assertDatabaseMissing('users', ['id' => $client->id]);
        Storage::disk('public')->assertMissing($updatedCoverPath);
    }

    public function test_qr_code_svg_and_png_downloads_and_authorization(): void
    {
        $admin = User::factory()->admin()->create();
        $ownerClient = User::factory()->create(['role' => 'client']);
        $otherClient = User::factory()->create(['role' => 'client']);

        $event = Event::create([
            'client_id' => $ownerClient->id,
            'name' => 'Resepsi',
            'couple_names' => 'Andi & Sari',
            'slug' => 'andi-sari',
            'event_date' => '2026-12-30',
            'theme' => 'modern-minimalist',
            'enable_greeting_video' => false,
            'max_photos' => 10,
            'is_active' => true,
        ]);

        $svgResponse = $this->actingAs($admin)->get(route('events.qr.svg', $event));
        $svgResponse->assertOk();
        $this->assertStringContainsString('<svg', $svgResponse->getContent());

        $pngResponse = $this->actingAs($ownerClient)->get(route('events.qr.png', $event));
        $pngResponse->assertOk();
        $this->assertStringStartsWith("\x89PNG", $pngResponse->getContent());

        $this->actingAs($otherClient)
            ->get(route('events.qr.svg', $event))
            ->assertForbidden();
    }

    public function test_guest_event_preview_page_renders_active_and_inactive_states(): void
    {
        $event = Event::create([
            'name' => 'Lamaran',
            'couple_names' => 'Dina & Bayu',
            'slug' => 'dina-bayu',
            'event_date' => '2026-12-28',
            'welcome_message' => 'Ayo abadikan momen seru!',
            'theme' => 'cheerful-pastel',
            'enable_greeting_video' => true,
            'max_photos' => 10,
            'is_active' => true,
        ]);

        $this->get(route('guest.event', $event->slug))
            ->assertOk()
            ->assertSee('Dina &amp; Bayu', false)
            ->assertSee('Ayo abadikan momen seru!');

        $event->update(['is_active' => false]);

        $this->get(route('guest.event', $event->slug))
            ->assertOk()
            ->assertSee('Acara Tidak Aktif');
    }
}

<?php

namespace Tests\Feature;

use App\Livewire\Admin\EventForm;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PhaseFiveTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_eleven_themes_render_css_variable_wrapper_on_guest_page(): void
    {
        $themes = array_keys(config('snapmomen.themes'));

        $this->assertSame([
            'classic-romantic',
            'garden-sage',
            'modern-minimalist',
            'cheerful-pastel',
            'luxury-night',
            'floral-bloom',
            'adat-jawa',
            'adat-mandailing',
            'adat-aceh',
            'simple-geometric',
            'random-geometric',
        ], $themes);

        foreach ($themes as $themeKey) {
            $event = Event::create([
                'name' => "Acara {$themeKey}",
                'couple_names' => 'Romeo & Juliet',
                'slug' => "acara-{$themeKey}",
                'event_date' => '2026-12-29',
                'theme' => $themeKey,
                'is_active' => true,
            ]);

            $this->get(route('guest.event', $event->slug))
                ->assertOk()
                ->assertSee("data-snap-theme=\"{$themeKey}\"", false)
                ->assertSee('snap-theme-root');
        }
    }

    public function test_admin_event_form_live_preview_updates_theme_dynamically(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)
            ->test(EventForm::class)
            ->assertSee('data-snap-theme="classic-romantic"', false)
            ->set('theme', 'adat-jawa')
            ->assertSee('data-snap-theme="adat-jawa"', false)
            ->assertSee('Theme: Adat Jawa (Sogan Keraton)')
            ->set('theme', 'adat-mandailing')
            ->assertSee('data-snap-theme="adat-mandailing"', false)
            ->set('theme', 'adat-aceh')
            ->assertSee('data-snap-theme="adat-aceh"', false)
            ->set('theme', 'random-geometric')
            ->assertSee('data-snap-theme="random-geometric"', false);
    }

    public function test_print_ready_poster_renders_theme_couple_qr_and_enforces_authorization(): void
    {
        $admin = User::factory()->admin()->create();
        $owner = User::factory()->create(['role' => 'client']);
        $other = User::factory()->create(['role' => 'client']);

        $event = Event::create([
            'client_id' => $owner->id,
            'name' => 'Resepsi Adat Aceh',
            'couple_names' => 'Teuku & Cut',
            'slug' => 'teuku-cut',
            'event_date' => '2026-12-31',
            'theme' => 'adat-aceh',
            'enable_greeting_video' => true,
            'max_photos' => 10,
            'is_active' => true,
        ]);

        $this->get(route('panel.events.poster', $event))
            ->assertRedirect(route('login'));

        $this->actingAs($other)
            ->get(route('panel.events.poster', $event))
            ->assertForbidden();

        $this->actingAs($owner)
            ->get(route('panel.events.poster', $event))
            ->assertOk()
            ->assertSee('data-snap-theme="adat-aceh"', false)
            ->assertSee('Teuku &amp; Cut', false)
            ->assertSee('<svg', false)
            ->assertSee('Print / Simpan PDF');

        $this->actingAs($admin)
            ->get(route('panel.events.poster', ['event' => $event, 'size' => 'a3']))
            ->assertOk()
            ->assertSee('Poster QR Siap Pajang');
    }
}

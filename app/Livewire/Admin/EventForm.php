<?php

namespace App\Livewire\Admin;

use App\Models\Event;
use App\Models\User;
use App\Services\CoverPhotoService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.panel')]
class EventForm extends Component
{
    use WithFileUploads;

    public ?Event $event = null;

    public string $name = '';

    public string $couple_names = '';

    public string $slug = '';

    public bool $slugManuallyEdited = false;

    public string $event_date = '';

    public string $welcome_message = '';

    public string $theme = 'classic-romantic';

    public bool $enable_greeting_video = true;

    public int $max_photos = 10;

    public bool $is_active = true;

    public $coverPhoto = null;

    public float $cropX = 0.0;

    public float $cropY = 0.0;

    public float $cropSize = 1.0;

    public function mount(?Event $event = null): void
    {
        if ($event && $event->exists) {
            $this->event = $event;
            $this->name = $event->name;
            $this->couple_names = $event->couple_names;
            $this->slug = $event->slug;
            $this->slugManuallyEdited = true;
            $this->event_date = $event->event_date?->format('Y-m-d') ?? '';
            $this->welcome_message = $event->welcome_message ?? '';
            $this->theme = $event->theme ?? 'classic-romantic';
            $this->enable_greeting_video = (bool) $event->enable_greeting_video;
            $this->max_photos = (int) $event->max_photos;
            $this->is_active = (bool) $event->is_active;
        } else {
            $this->event_date = now()->addWeek()->format('Y-m-d');
            $this->welcome_message = 'Selamat datang! Abadikan momen terbaik dan kirimkan ucapan hangat untuk kami.';
        }
    }

    public function updatedCoupleNames(string $value): void
    {
        if (! $this->slugManuallyEdited && ! $this->event?->exists) {
            $this->slug = Str::slug($value);
        }
    }

    public function updatedSlug(string $value): void
    {
        $this->slugManuallyEdited = true;
        $this->slug = Str::slug($value);
    }

    public function updatedCoverPhoto(): void
    {
        $this->cropX = 0.0;
        $this->cropY = 0.0;
        $this->cropSize = 1.0;
    }

    public function save(CoverPhotoService $coverPhotoService): void
    {
        $this->slug = Str::slug($this->slug ?: $this->couple_names);
        $themeKeys = array_keys(config('snapmomen.themes', []));

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:150'],
            'couple_names' => ['required', 'string', 'max:150'],
            'slug' => [
                'required',
                'string',
                'max:150',
                'alpha_dash',
                Rule::unique('events', 'slug')->ignore($this->event?->id),
            ],
            'event_date' => ['required', 'date'],
            'welcome_message' => ['nullable', 'string', 'max:1000'],
            'theme' => ['required', Rule::in($themeKeys)],
            'enable_greeting_video' => ['boolean'],
            'max_photos' => ['required', 'integer', 'min:1', 'max:100'],
            'is_active' => ['boolean'],
            'coverPhoto' => ['nullable', 'image', 'max:10240'],
        ], [
            'name.required' => 'Nama acara wajib diisi.',
            'couple_names.required' => 'Nama pengantin / tuan rumah wajib diisi.',
            'slug.required' => 'Slug URL wajib diisi.',
            'slug.unique' => 'Slug URL ini sudah digunakan acara lain.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'event_date.required' => 'Tanggal acara wajib diisi.',
            'max_photos.min' => 'Minimal kuota foto adalah 1.',
            'max_photos.max' => 'Maksimal kuota foto adalah 100.',
            'coverPhoto.image' => 'File cover harus berupa gambar (JPG, PNG, WebP).',
            'coverPhoto.max' => 'Ukuran foto maksimal 10 MB.',
        ]);

        $coverPath = $this->event?->cover_photo_path;

        if ($this->coverPhoto) {
            $coverPath = $coverPhotoService->storeAndCrop(
                $this->coverPhoto,
                $this->event?->cover_photo_path,
                [
                    'x' => $this->cropX,
                    'y' => $this->cropY,
                    'size' => $this->cropSize,
                ]
            );
        }

        if ($this->event?->exists) {
            $this->event->update([
                'name' => $validated['name'],
                'couple_names' => $validated['couple_names'],
                'cover_photo_path' => $coverPath,
                'slug' => $validated['slug'],
                'event_date' => $validated['event_date'],
                'welcome_message' => $validated['welcome_message'],
                'theme' => $validated['theme'],
                'enable_greeting_video' => $validated['enable_greeting_video'],
                'max_photos' => $validated['max_photos'],
                'is_active' => $validated['is_active'],
            ]);

            session()->flash('status', "Acara \"{$this->event->name}\" berhasil diperbarui.");
            $this->redirectRoute('admin.events.index');

            return;
        }

        $plainPassword = Str::password(10, symbols: false);
        $clientEmail = $this->generateUniqueClientEmail($validated['slug']);

        $createdEvent = DB::transaction(function () use ($validated, $coverPath, $clientEmail, $plainPassword): Event {
            $client = User::create([
                'name' => 'Klien — '.$validated['couple_names'],
                'email' => $clientEmail,
                'password' => Hash::make($plainPassword),
                'role' => 'client',
                'email_verified_at' => now(),
            ]);

            return Event::create([
                'client_id' => $client->id,
                'name' => $validated['name'],
                'couple_names' => $validated['couple_names'],
                'cover_photo_path' => $coverPath,
                'slug' => $validated['slug'],
                'event_date' => $validated['event_date'],
                'welcome_message' => $validated['welcome_message'],
                'theme' => $validated['theme'],
                'enable_greeting_video' => $validated['enable_greeting_video'],
                'max_photos' => $validated['max_photos'],
                'is_active' => $validated['is_active'],
            ]);
        });

        session()->flash('created_client_credentials', [
            'event_id' => $createdEvent->id,
            'event_name' => $createdEvent->name,
            'couple_names' => $createdEvent->couple_names,
            'email' => $clientEmail,
            'password' => $plainPassword,
            'guest_url' => $createdEvent->guest_url,
        ]);

        $this->redirectRoute('admin.events.index');
    }

    private function generateUniqueClientEmail(string $slug): string
    {
        $base = Str::limit(Str::slug($slug, '.'), 40, '');
        $email = "klien.{$base}@snapmomen.test";

        while (User::where('email', $email)->exists()) {
            $email = 'klien.'.$base.'.'.Str::lower(Str::random(3)).'@snapmomen.test';
        }

        return $email;
    }

    public function render()
    {
        $isEdit = (bool) $this->event?->exists;
        $themes = config('snapmomen.themes', []);
        $activeTheme = $themes[$this->theme] ?? reset($themes);

        return view('livewire.admin.event-form', [
            'isEdit' => $isEdit,
            'themes' => $themes,
            'activeTheme' => $activeTheme,
        ])->layoutData([
            'heading' => $isEdit ? 'Edit Acara' : 'Buat Acara Baru',
        ])->title($isEdit ? 'Edit Acara — SnapMomen' : 'Buat Acara Baru — SnapMomen');
    }
}

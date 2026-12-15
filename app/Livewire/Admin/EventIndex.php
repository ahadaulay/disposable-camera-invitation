<?php

namespace App\Livewire\Admin;

use App\Models\Event;
use App\Models\MediaItem;
use App\Models\User;
use App\Services\CoverPhotoService;
use App\Services\QrCodeService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.panel')]
#[Title('Kelola Acara — SnapMomen')]
class EventIndex extends Component
{
    use WithPagination;

    public string $search = '';

    public string $status = 'all';

    public ?int $qrEventId = null;

    public ?array $clientCredentialsModal = null;

    public ?int $confirmDeleteEventId = null;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function toggleActive(int $eventId): void
    {
        $event = Event::findOrFail($eventId);
        $event->update(['is_active' => ! $event->is_active]);
    }

    public function openQrModal(int $eventId): void
    {
        $this->qrEventId = $eventId;
    }

    public function closeQrModal(): void
    {
        $this->qrEventId = null;
    }

    public function resetClientPassword(int $eventId): void
    {
        $event = Event::with('client')->findOrFail($eventId);
        $plainPassword = Str::password(10, symbols: false);

        $client = DB::transaction(function () use ($event, $plainPassword): User {
            if ($event->client) {
                $event->client->update([
                    'password' => Hash::make($plainPassword),
                ]);

                return $event->client;
            }

            $email = $this->generateUniqueClientEmail($event->slug);
            $user = User::create([
                'name' => 'Klien — '.$event->couple_names,
                'email' => $email,
                'password' => Hash::make($plainPassword),
                'role' => 'client',
                'email_verified_at' => now(),
            ]);

            $event->update(['client_id' => $user->id]);

            return $user;
        });

        $this->clientCredentialsModal = [
            'event_name' => $event->name,
            'couple_names' => $event->couple_names,
            'email' => $client->email,
            'password' => $plainPassword,
            'guest_url' => $event->guest_url,
        ];
    }

    public function closeClientCredentialsModal(): void
    {
        $this->clientCredentialsModal = null;
    }

    public function confirmDelete(int $eventId): void
    {
        $this->confirmDeleteEventId = $eventId;
    }

    public function cancelDelete(): void
    {
        $this->confirmDeleteEventId = null;
    }

    public function deleteEvent(CoverPhotoService $coverPhotoService): void
    {
        if (! $this->confirmDeleteEventId) {
            return;
        }

        $event = Event::with('client')->findOrFail($this->confirmDeleteEventId);
        $client = $event->client;
        $coverPath = $event->cover_photo_path;

        DB::transaction(function () use ($event, $client): void {
            $event->delete();

            if ($client && $client->isClient() && $client->events()->count() === 0) {
                $client->delete();
            }
        });

        $coverPhotoService->delete($coverPath);

        $this->confirmDeleteEventId = null;
        session()->flash('status', 'Acara berhasil dihapus.');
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

    public function render(QrCodeService $qrCodeService)
    {
        $query = Event::query()
            ->with('client')
            ->withCount([
                'guestSessions',
                'mediaItems as photos_count' => fn ($q) => $q->where('type', 'photo')->where('is_hidden', false),
                'mediaItems as videos_count' => fn ($q) => $q->where('type', 'video')->where('is_hidden', false),
            ]);

        if ($this->search !== '') {
            $term = '%'.trim($this->search).'%';
            $query->where(function ($q) use ($term): void {
                $q->where('name', 'like', $term)
                    ->orWhere('couple_names', 'like', $term)
                    ->orWhere('slug', 'like', $term);
            });
        }

        if ($this->status === 'active') {
            $query->where('is_active', true);
        } elseif ($this->status === 'inactive') {
            $query->where('is_active', false);
        }

        $events = $query->latest()->paginate(10);

        $qrEvent = $this->qrEventId ? Event::find($this->qrEventId) : null;
        $qrSvg = $qrEvent ? $qrCodeService->svg($qrEvent->guest_url, 260) : null;

        return view('livewire.admin.event-index', [
            'events' => $events,
            'themes' => config('snapmomen.themes', []),
            'qrEvent' => $qrEvent,
            'qrSvg' => $qrSvg,
            'stats' => [
                'total_events' => Event::count(),
                'active_events' => Event::where('is_active', true)->count(),
                'total_clients' => User::where('role', 'client')->count(),
                'total_media' => MediaItem::count(),
            ],
        ])->layoutData(['heading' => 'Kelola Acara']);
    }
}

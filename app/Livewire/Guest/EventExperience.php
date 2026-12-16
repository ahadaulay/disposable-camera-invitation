<?php

namespace App\Livewire\Guest;

use App\Models\Event;
use App\Models\GuestSession;
use App\Models\MediaItem;
use App\Services\GuestSessionService;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class EventExperience extends Component
{
    public Event $event;

    public ?GuestSession $guestSession = null;

    public string $deviceToken = '';

    public string $guestName = '';

    public string $stage = 'welcome';

    public bool $videoSkipped = false;

    public ?int $lightboxMediaId = null;

    public function mount(string $slug, GuestSessionService $sessionService): void
    {
        $this->event = Event::query()->where('slug', $slug)->firstOrFail();

        $session = $sessionService->resolveFromRequest(request(), $this->event);
        if ($session) {
            $this->attachSession($session, $sessionService);
        }
    }

    public function syncDeviceToken(string $token, bool $videoSkipped, GuestSessionService $sessionService): void
    {
        $this->videoSkipped = $videoSkipped;

        if ($this->guestSession && $this->guestSession->device_token === $token) {
            if ($this->stage === 'video' && $this->videoSkipped) {
                $this->stage = $this->guestSession->photos_taken >= $this->event->max_photos ? 'gallery' : 'camera';
            }

            return;
        }

        $session = $sessionService->resolveByToken($this->event, $token);
        if ($session) {
            $this->attachSession($session, $sessionService);
        }
    }

    public function startSession(GuestSessionService $sessionService): void
    {
        if (! $this->event->is_active) {
            return;
        }

        $validated = $this->validate([
            'guestName' => ['required', 'string', 'min:2', 'max:80'],
        ], [
            'guestName.required' => 'Tuliskan nama Anda terlebih dahulu.',
            'guestName.min' => 'Nama minimal 2 karakter.',
            'guestName.max' => 'Nama maksimal 80 karakter.',
        ]);

        $existing = $sessionService->resolveFromRequest(request(), $this->event)
            ?? ($this->deviceToken ? $sessionService->resolveByToken($this->event, $this->deviceToken) : null);

        if ($existing) {
            $this->attachSession($existing, $sessionService);

            return;
        }

        $session = $sessionService->createOrRestore(
            event: $this->event,
            guestName: $validated['guestName'],
            preferredToken: $this->deviceToken ?: null,
            userAgent: request()->userAgent(),
        );

        $this->attachSession($session, $sessionService);
        $this->dispatch('snapmomen-store-token', eventId: $this->event->id, token: $session->device_token);
    }

    public function skipVideo(): void
    {
        if (! $this->guestSession) {
            return;
        }

        $this->videoSkipped = true;
        $this->stage = $this->guestSession->photos_taken >= $this->event->max_photos ? 'gallery' : 'camera';
        $this->dispatch('snapmomen-video-skipped', eventId: $this->event->id);
    }

    public function onVideoUploaded(): void
    {
        if (! $this->guestSession) {
            return;
        }

        $this->guestSession->refresh();
        $this->stage = $this->guestSession->photos_taken >= $this->event->max_photos ? 'gallery' : 'camera';
    }

    public function refreshMediaState(): void
    {
        if ($this->guestSession) {
            $this->guestSession->refresh();
        }
    }

    public function setStage(string $stage): void
    {
        if (! $this->guestSession) {
            $this->stage = 'welcome';

            return;
        }

        if ($stage === 'video' && (! $this->event->enable_greeting_video || $this->guestSession->has_recorded_video)) {
            $stage = 'camera';
        }

        if (in_array($stage, ['video', 'camera', 'gallery', 'photobooth'], true)) {
            $this->stage = $stage;
        }
    }

    public function openLightbox(int $mediaId): void
    {
        $this->lightboxMediaId = $mediaId;
    }

    public function closeLightbox(): void
    {
        $this->lightboxMediaId = null;
    }

    private function attachSession(GuestSession $session, GuestSessionService $sessionService): void
    {
        $this->guestSession = $session;
        $this->deviceToken = $session->device_token;
        $this->guestName = $session->guest_name;
        $sessionService->queueCookie($this->event, $session->device_token);

        if ($this->event->enable_greeting_video && ! $session->has_recorded_video && ! $this->videoSkipped) {
            $this->stage = 'video';
        } elseif ($session->photos_taken < $this->event->max_photos) {
            $this->stage = 'camera';
        } else {
            $this->stage = 'gallery';
        }
    }

    public function render()
    {
        $themes = config('snapmomen.themes', []);
        $theme = $themes[$this->event->theme] ?? reset($themes);

        /** @var Collection<int, MediaItem> $photos */
        $photos = collect();
        $greetingVideo = null;

        if ($this->guestSession) {
            $items = $this->guestSession->mediaItems()->latest()->get();
            $photos = $items->where('type', 'photo')->values();
            $greetingVideo = $items->firstWhere('type', 'video');
        }

        $lightboxMedia = $this->lightboxMediaId
            ? $photos->firstWhere('id', $this->lightboxMediaId)
            : null;

        return view('livewire.guest.event-experience', [
            'theme' => $theme,
            'photos' => $photos,
            'greetingVideo' => $greetingVideo,
            'lightboxMedia' => $lightboxMedia,
            'remainingPhotos' => $this->guestSession
                ? max(0, $this->event->max_photos - $this->guestSession->photos_taken)
                : $this->event->max_photos,
        ])->title("{$this->event->couple_names} — SnapMomen");
    }
}

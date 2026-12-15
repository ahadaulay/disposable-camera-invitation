<?php

namespace App\Livewire\Panel;

use App\Models\Event;
use App\Models\MediaItem;
use App\Services\QrCodeService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class EventRecapPanel extends Component
{
    public Event $event;

    public bool $isAdmin = false;

    public string $activeTab = 'photos';

    public string $guestSearch = '';

    public string $moderationFilter = 'all';

    public ?int $lightboxMediaId = null;

    public bool $showQrModal = false;

    public function mount(Event $event, bool $isAdmin = false): void
    {
        $user = Auth::user();
        abort_unless($user && ($user->isAdmin() || $event->client_id === $user->id), 403);

        $this->event = $event;
        $this->isAdmin = $isAdmin;

        if ($event->mediaItems()->where('type', 'photo')->count() === 0
            && $event->mediaItems()->where('type', 'video')->count() > 0) {
            $this->activeTab = 'videos';
        }
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, ['videos', 'photos', 'guests'], true)) {
            $this->activeTab = $tab;
        }
    }

    public function toggleHide(int $mediaId): void
    {
        $user = Auth::user();
        abort_unless($user && ($user->isAdmin() || $this->event->client_id === $user->id), 403);

        $media = MediaItem::query()
            ->where('event_id', $this->event->id)
            ->findOrFail($mediaId);

        $media->update(['is_hidden' => ! $media->is_hidden]);
    }

    public function openLightbox(int $mediaId): void
    {
        $this->lightboxMediaId = $mediaId;
    }

    public function closeLightbox(): void
    {
        $this->lightboxMediaId = null;
    }

    public function stepLightbox(int $direction): void
    {
        if (! $this->lightboxMediaId) {
            return;
        }

        $photoIds = $this->filteredMediaQuery('photo')->pluck('id')->values();
        $index = $photoIds->search($this->lightboxMediaId);
        if ($index === false || $photoIds->isEmpty()) {
            return;
        }

        $nextIndex = ($index + $direction + $photoIds->count()) % $photoIds->count();
        $this->lightboxMediaId = (int) $photoIds[$nextIndex];
    }

    public function toggleQrModal(): void
    {
        $this->showQrModal = ! $this->showQrModal;
    }

    private function filteredMediaQuery(string $type)
    {
        $search = trim($this->guestSearch);

        return $this->event->mediaItems()
            ->with('guestSession')
            ->where('type', $type)
            ->when($this->moderationFilter === 'visible', fn ($q) => $q->where('is_hidden', false))
            ->when($this->moderationFilter === 'hidden', fn ($q) => $q->where('is_hidden', true))
            ->when($search !== '', function ($q) use ($search): void {
                $q->whereHas('guestSession', fn ($sq) => $sq->where('guest_name', 'like', "%{$search}%"));
            })
            ->latest();
    }

    public function render(QrCodeService $qrCodeService)
    {
        $this->event->refresh();

        $search = trim($this->guestSearch);

        $videos = $this->filteredMediaQuery('video')->get();
        $photos = $this->filteredMediaQuery('photo')->get();

        $guests = $this->event->guestSessions()
            ->when($search !== '', fn ($q) => $q->where('guest_name', 'like', "%{$search}%"))
            ->latest()
            ->get();

        $lightboxMedia = $this->lightboxMediaId
            ? $photos->firstWhere('id', $this->lightboxMediaId)
                ?? $this->event->mediaItems()->with('guestSession')->find($this->lightboxMediaId)
            : null;

        $counts = $this->event->mediaItems()
            ->selectRaw("
                SUM(CASE WHEN type = 'video' AND is_hidden = 0 THEN 1 ELSE 0 END) as videos_count,
                SUM(CASE WHEN type = 'photo' AND is_hidden = 0 THEN 1 ELSE 0 END) as photos_count,
                SUM(CASE WHEN is_hidden = 1 THEN 1 ELSE 0 END) as hidden_count
            ")
            ->first();

        $stats = [
            'guests_count' => $this->event->guestSessions()->count(),
            'videos_count' => (int) ($counts?->videos_count ?? 0),
            'photos_count' => (int) ($counts?->photos_count ?? 0),
            'hidden_count' => (int) ($counts?->hidden_count ?? 0),
        ];

        $qrSvg = $this->showQrModal ? $qrCodeService->svg($this->event->guest_url, 240) : null;

        return view('livewire.panel.event-recap-panel', [
            'videos' => $videos,
            'photos' => $photos,
            'guests' => $guests,
            'stats' => $stats,
            'lightboxMedia' => $lightboxMedia,
            'qrSvg' => $qrSvg,
            'themes' => config('snapmomen.themes', []),
        ]);
    }
}

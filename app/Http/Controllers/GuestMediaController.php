<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\GuestSession;
use App\Models\MediaItem;
use App\Services\GuestMediaService;
use App\Services\GuestSessionService;
use DomainException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GuestMediaController extends Controller
{
    public function uploadPhoto(
        Request $request,
        string $slug,
        GuestSessionService $sessionService,
        GuestMediaService $mediaService,
    ): JsonResponse {
        $event = Event::query()->where('slug', $slug)->firstOrFail();

        if (! $event->is_active) {
            return response()->json(['message' => 'Acara sedang tidak aktif.'], 403);
        }

        $session = $sessionService->resolveFromRequest($request, $event);
        if (! $session) {
            return response()->json(['message' => 'Sesi tamu tidak ditemukan. Silakan isi nama terlebih dahulu.'], 401);
        }

        $request->validate([
            'photo' => ['required', 'image', 'max:15360'],
        ], [
            'photo.required' => 'File foto tidak ditemukan.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.max' => 'Ukuran foto melebihi batas 15 MB.',
        ]);

        try {
            $media = $mediaService->storePhoto($event, $session, $request->file('photo'));
        } catch (DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $session->refresh();

        return response()->json([
            'ok' => true,
            'photos_taken' => $session->photos_taken,
            'max_photos' => $event->max_photos,
            'remaining' => max(0, $event->max_photos - $session->photos_taken),
            'media' => [
                'id' => $media->id,
                'thumbnail_url' => route('guest.media.thumb', ['slug' => $event->slug, 'mediaItem' => $media->id]),
                'view_url' => route('guest.media.view', ['slug' => $event->slug, 'mediaItem' => $media->id]),
                'download_url' => route('guest.media.download', ['slug' => $event->slug, 'mediaItem' => $media->id]),
            ],
        ], 201);
    }

    public function uploadVideo(
        Request $request,
        string $slug,
        GuestSessionService $sessionService,
        GuestMediaService $mediaService,
    ): JsonResponse {
        $event = Event::query()->where('slug', $slug)->firstOrFail();

        if (! $event->is_active) {
            return response()->json(['message' => 'Acara sedang tidak aktif.'], 403);
        }

        $session = $sessionService->resolveFromRequest($request, $event);
        if (! $session) {
            return response()->json(['message' => 'Sesi tamu tidak ditemukan.'], 401);
        }

        $request->validate([
            'video' => ['required', 'file', 'max:51200'],
        ], [
            'video.required' => 'File video tidak ditemukan.',
            'video.max' => 'Ukuran video maksimal 50 MB.',
        ]);

        $file = $request->file('video');
        $mime = strtolower((string) $file->getMimeType());
        $ext = strtolower((string) $file->getClientOriginalExtension());
        $allowedExt = ['mp4', 'webm', 'mov', 'm4v'];

        if (! str_starts_with($mime, 'video/') && $mime !== 'application/octet-stream' && ! in_array($ext, $allowedExt, true)) {
            return response()->json(['message' => 'Format video tidak didukung.'], 422);
        }

        try {
            $media = $mediaService->storeGreetingVideo($event, $session, $file);
        } catch (DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json([
            'ok' => true,
            'has_recorded_video' => true,
            'media_id' => $media->id,
        ], 201);
    }

    public function thumbnail(
        Request $request,
        string $slug,
        MediaItem $mediaItem,
        GuestSessionService $sessionService,
    ): StreamedResponse {
        $this->authorizeMediaOwner($request, $slug, $mediaItem, $sessionService);

        $path = $mediaItem->thumbnail_path ?: $mediaItem->file_path;
        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, null, [
            'Cache-Control' => 'private, max-age=604800, immutable',
        ]);
    }

    public function view(
        Request $request,
        string $slug,
        MediaItem $mediaItem,
        GuestSessionService $sessionService,
    ): StreamedResponse {
        $this->authorizeMediaOwner($request, $slug, $mediaItem, $sessionService);

        abort_unless(Storage::disk('local')->exists($mediaItem->file_path), 404);

        return Storage::disk('local')->response($mediaItem->file_path, null, [
            'Cache-Control' => 'private, max-age=604800, immutable',
        ]);
    }

    public function download(
        Request $request,
        string $slug,
        MediaItem $mediaItem,
        GuestSessionService $sessionService,
    ): StreamedResponse {
        $event = $this->authorizeMediaOwner($request, $slug, $mediaItem, $sessionService);

        abort_unless(Storage::disk('local')->exists($mediaItem->file_path), 404);

        $ext = pathinfo($mediaItem->file_path, PATHINFO_EXTENSION) ?: ($mediaItem->type === 'video' ? 'mp4' : 'jpg');
        $prefix = $mediaItem->type === 'video' ? 'ucapan' : 'foto';
        $filename = "snapmomen-{$event->slug}-{$prefix}-{$mediaItem->id}.{$ext}";

        return Storage::disk('local')->download($mediaItem->file_path, $filename);
    }

    private function authorizeMediaOwner(
        Request $request,
        string $slug,
        MediaItem $mediaItem,
        GuestSessionService $sessionService,
    ): Event {
        $event = Event::query()->where('slug', $slug)->firstOrFail();

        if ($mediaItem->event_id !== $event->id) {
            abort(404);
        }

        $session = $sessionService->resolveFromRequest($request, $event);
        if (! $session instanceof GuestSession || $mediaItem->guest_session_id !== $session->id) {
            abort(403, 'Anda tidak memiliki akses ke file ini.');
        }

        return $event;
    }
}

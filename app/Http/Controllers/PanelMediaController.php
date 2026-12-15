<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\MediaItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipStream\CompressionMethod;
use ZipStream\ZipStream;

class PanelMediaController extends Controller
{
    public function thumbnail(Request $request, Event $event, MediaItem $mediaItem): StreamedResponse
    {
        $this->authorizeEventAccess($request, $event);
        abort_unless($mediaItem->event_id === $event->id, 404);

        $path = $mediaItem->thumbnail_path ?: $mediaItem->file_path;
        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, null, [
            'Cache-Control' => 'private, max-age=604800, immutable',
        ]);
    }

    public function view(Request $request, Event $event, MediaItem $mediaItem): StreamedResponse
    {
        $this->authorizeEventAccess($request, $event);
        abort_unless($mediaItem->event_id === $event->id, 404);
        abort_unless(Storage::disk('local')->exists($mediaItem->file_path), 404);

        return Storage::disk('local')->response($mediaItem->file_path, null, [
            'Cache-Control' => 'private, max-age=604800, immutable',
        ]);
    }

    public function download(Request $request, Event $event, MediaItem $mediaItem): StreamedResponse
    {
        $this->authorizeEventAccess($request, $event);
        abort_unless($mediaItem->event_id === $event->id, 404);
        abort_unless(Storage::disk('local')->exists($mediaItem->file_path), 404);

        $guestSlug = Str::slug($mediaItem->guestSession?->guest_name ?? 'tamu');
        $ext = pathinfo($mediaItem->file_path, PATHINFO_EXTENSION) ?: ($mediaItem->type === 'video' ? 'mp4' : 'jpg');
        $prefix = $mediaItem->type === 'video' ? 'ucapan' : 'foto';
        $filename = "{$event->slug}-{$prefix}-{$guestSlug}-{$mediaItem->id}.{$ext}";

        return Storage::disk('local')->download($mediaItem->file_path, $filename);
    }

    public function exportZip(Request $request, Event $event): StreamedResponse|RedirectResponse
    {
        $this->authorizeEventAccess($request, $event);

        $includeHidden = $request->query('scope') === 'all';

        $items = $event->mediaItems()
            ->with('guestSession')
            ->when(! $includeHidden, fn ($q) => $q->where('is_hidden', false))
            ->orderBy('type')
            ->orderBy('id')
            ->get()
            ->filter(fn (MediaItem $item) => Storage::disk('local')->exists($item->file_path));

        if ($items->isEmpty()) {
            return back()->with('status', 'Belum ada media yang tersedia untuk diunduh.');
        }

        $zipFilename = "{$event->slug}-dokumentasi.zip";

        return response()->streamDownload(function () use ($items): void {
            $output = fopen('php://output', 'wb');

            $zip = new ZipStream(
                outputStream: $output,
                defaultCompressionMethod: CompressionMethod::STORE,
                sendHttpHeaders: false,
            );

            foreach ($items as $item) {
                $guestSlug = Str::slug($item->guestSession?->guest_name ?? 'tamu') ?: 'tamu';
                $ext = pathinfo($item->file_path, PATHINFO_EXTENSION) ?: ($item->type === 'video' ? 'mp4' : 'jpg');
                $folder = $item->type === 'video' ? 'video-ucapan' : 'foto';
                $entryName = "{$folder}/{$guestSlug}-{$item->id}.{$ext}";

                $stream = Storage::disk('local')->readStream($item->file_path);
                if (is_resource($stream)) {
                    $zip->addFileFromStream(fileName: $entryName, stream: $stream);
                    fclose($stream);
                }
            }

            $zip->finish();
            if (is_resource($output)) {
                fclose($output);
            }
        }, $zipFilename, [
            'Content-Type' => 'application/zip',
        ]);
    }

    private function authorizeEventAccess(Request $request, Event $event): void
    {
        $user = $request->user();

        if (! $user) {
            abort(403);
        }

        if ($user->isAdmin()) {
            return;
        }

        if ($user->isClient() && $event->client_id === $user->id) {
            return;
        }

        abort(403, 'Anda tidak memiliki akses ke media acara ini.');
    }
}

<?php

namespace App\Services;

use App\Models\Event;
use App\Models\GuestSession;
use App\Models\MediaItem;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class GuestMediaService
{
    public const MAX_PHOTO_WIDTH = 1920;

    public const THUMB_WIDTH = 480;

    public function storePhoto(Event $event, GuestSession $session, UploadedFile $file): MediaItem
    {
        $raw = file_get_contents($file->getRealPath());
        if ($raw === false) {
            throw new RuntimeException('Gagal membaca file foto.');
        }

        $source = @imagecreatefromstring($raw);
        if (! $source) {
            throw new RuntimeException('Format foto tidak valid.');
        }

        $source = $this->applyExifOrientation($source, $file->getRealPath());

        $photoBinary = $this->encodeResizedJpeg($source, self::MAX_PHOTO_WIDTH, 86);
        $thumbBinary = $this->encodeResizedJpeg($source, self::THUMB_WIDTH, 78);
        imagedestroy($source);

        $uuid = (string) Str::uuid();
        $filePath = "events/{$event->id}/photos/{$uuid}.jpg";
        $thumbPath = "events/{$event->id}/thumbs/{$uuid}.jpg";

        try {
            return DB::transaction(function () use ($event, $session, $filePath, $thumbPath, $photoBinary, $thumbBinary): MediaItem {
                $lockedSession = GuestSession::query()
                    ->whereKey($session->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedSession->photos_taken >= $event->max_photos) {
                    throw new DomainException('Kuota foto untuk perangkat ini sudah habis.');
                }

                Storage::disk('local')->put($filePath, $photoBinary);
                Storage::disk('local')->put($thumbPath, $thumbBinary);

                $media = MediaItem::create([
                    'event_id' => $event->id,
                    'guest_session_id' => $lockedSession->id,
                    'type' => 'photo',
                    'file_path' => $filePath,
                    'thumbnail_path' => $thumbPath,
                    'file_size' => strlen($photoBinary),
                    'is_hidden' => false,
                ]);

                $lockedSession->increment('photos_taken');

                return $media;
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete([$filePath, $thumbPath]);
            throw $e;
        }
    }

    public function storeGreetingVideo(Event $event, GuestSession $session, UploadedFile $file): MediaItem
    {
        if (! $event->enable_greeting_video) {
            throw new DomainException('Fitur video ucapan tidak diaktifkan untuk acara ini.');
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'webm');
        if (! in_array($extension, ['mp4', 'webm', 'mov', 'm4v'], true)) {
            $mime = strtolower((string) $file->getMimeType());
            $extension = str_contains($mime, 'mp4') || str_contains($mime, 'quicktime') ? 'mp4' : 'webm';
        }

        $uuid = (string) Str::uuid();
        $filePath = "events/{$event->id}/videos/{$uuid}.{$extension}";
        $contents = file_get_contents($file->getRealPath());

        if ($contents === false) {
            throw new RuntimeException('Gagal membaca file video.');
        }

        try {
            return DB::transaction(function () use ($event, $session, $filePath, $contents): MediaItem {
                $lockedSession = GuestSession::query()
                    ->whereKey($session->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedSession->has_recorded_video) {
                    throw new DomainException('Video ucapan untuk perangkat ini sudah dikirim.');
                }

                Storage::disk('local')->put($filePath, $contents);

                $media = MediaItem::create([
                    'event_id' => $event->id,
                    'guest_session_id' => $lockedSession->id,
                    'type' => 'video',
                    'file_path' => $filePath,
                    'thumbnail_path' => null,
                    'file_size' => strlen($contents),
                    'is_hidden' => false,
                ]);

                $lockedSession->update(['has_recorded_video' => true]);

                return $media;
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($filePath);
            throw $e;
        }
    }

    private function encodeResizedJpeg(\GdImage $source, int $maxWidth, int $quality): string
    {
        $srcWidth = imagesx($source);
        $srcHeight = imagesy($source);

        if ($srcWidth >= $srcHeight && $srcWidth > $maxWidth) {
            $targetWidth = $maxWidth;
            $targetHeight = max(1, (int) round(($srcHeight / $srcWidth) * $targetWidth));
        } elseif ($srcHeight > $srcWidth && $srcHeight > $maxWidth) {
            $targetHeight = $maxWidth;
            $targetWidth = max(1, (int) round(($srcWidth / $srcHeight) * $targetHeight));
        } else {
            $targetWidth = $srcWidth;
            $targetHeight = $srcHeight;
        }

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefill($canvas, 0, 0, $white);

        imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            0,
            0,
            $targetWidth,
            $targetHeight,
            $srcWidth,
            $srcHeight,
        );

        ob_start();
        imagejpeg($canvas, null, $quality);
        $binary = ob_get_clean();
        imagedestroy($canvas);

        if ($binary === false) {
            throw new RuntimeException('Gagal mengompresi foto.');
        }

        return $binary;
    }

    private function applyExifOrientation(\GdImage $image, string $filePath): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($filePath);
        $orientation = (int) ($exif['Orientation'] ?? 1);

        if (in_array($orientation, [2, 4, 5, 7], true)) {
            imageflip($image, IMG_FLIP_HORIZONTAL);
        }

        return match ($orientation) {
            3, 4 => imagerotate($image, 180, 0) ?: $image,
            5, 6 => imagerotate($image, -90, 0) ?: $image,
            7, 8 => imagerotate($image, 90, 0) ?: $image,
            default => $image,
        };
    }
}

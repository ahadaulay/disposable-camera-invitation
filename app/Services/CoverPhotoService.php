<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class CoverPhotoService
{
    public const TARGET_SIZE = 1000;

    /**
     * Crop and resize the uploaded cover photo to a 1000x1000 JPEG on the public disk.
     *
     * @param  array{x?: float|int, y?: float|int, size?: float|int}|null  $crop  Normalized (0..1) square crop coordinates
     */
    public function storeAndCrop(UploadedFile $file, ?string $oldPath = null, ?array $crop = null): string
    {
        $raw = file_get_contents($file->getRealPath());
        if ($raw === false) {
            throw new RuntimeException('Gagal membaca file foto yang diunggah.');
        }

        $source = @imagecreatefromstring($raw);
        if (! $source) {
            throw new RuntimeException('Format gambar tidak didukung.');
        }

        $source = $this->applyExifOrientation($source, $file->getRealPath());

        $srcWidth = imagesx($source);
        $srcHeight = imagesy($source);

        [$cropX, $cropY, $cropSize] = $this->resolveSquareCrop($srcWidth, $srcHeight, $crop);

        $canvas = imagecreatetruecolor(self::TARGET_SIZE, self::TARGET_SIZE);
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefill($canvas, 0, 0, $white);

        imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            $cropX,
            $cropY,
            self::TARGET_SIZE,
            self::TARGET_SIZE,
            $cropSize,
            $cropSize,
        );

        ob_start();
        imagejpeg($canvas, null, 88);
        $jpegBinary = ob_get_clean();

        imagedestroy($source);
        imagedestroy($canvas);

        if ($jpegBinary === false) {
            throw new RuntimeException('Gagal memproses gambar cover.');
        }

        $path = 'events/covers/'.Str::uuid().'.jpg';
        Storage::disk('public')->put($path, $jpegBinary);

        if ($oldPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * @param  array{x?: float|int, y?: float|int, size?: float|int}|null  $crop
     * @return array{0: int, 1: int, 2: int}
     */
    private function resolveSquareCrop(int $srcWidth, int $srcHeight, ?array $crop): array
    {
        $minSide = min($srcWidth, $srcHeight);

        if ($crop && isset($crop['x'], $crop['y'], $crop['size']) && (float) $crop['size'] > 0) {
            $size = (int) round(max(16, min($minSide, (float) $crop['size'] * $minSide)));
            $x = (int) round(max(0, min($srcWidth - $size, (float) $crop['x'] * $srcWidth)));
            $y = (int) round(max(0, min($srcHeight - $size, (float) $crop['y'] * $srcHeight)));

            return [$x, $y, $size];
        }

        $x = (int) floor(($srcWidth - $minSide) / 2);
        $y = (int) floor(($srcHeight - $minSide) / 2);

        return [$x, $y, $minSide];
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

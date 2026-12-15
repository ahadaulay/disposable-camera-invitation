<?php

namespace App\Services;

use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeService
{
    public function svg(string $url, int $size = 360): string
    {
        return (string) QrCode::format('svg')
            ->size($size)
            ->margin(2)
            ->errorCorrection('H')
            ->generate($url);
    }

    public function png(string $url, int $size = 800): string
    {
        $qrCode = Encoder::encode($url, ErrorCorrectionLevel::H());
        $matrix = $qrCode->getMatrix();
        $matrixWidth = $matrix->getWidth();
        $matrixHeight = $matrix->getHeight();

        $marginModules = 3;
        $totalModules = $matrixWidth + ($marginModules * 2);
        $modulePx = max(4, (int) floor($size / $totalModules));
        $imgSize = $modulePx * $totalModules;

        $image = imagecreatetruecolor($imgSize, $imgSize);
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 15, 23, 42);
        imagefill($image, 0, 0, $white);

        for ($y = 0; $y < $matrixHeight; $y++) {
            for ($x = 0; $x < $matrixWidth; $x++) {
                if ($matrix->get($x, $y) === 1) {
                    $x1 = ($x + $marginModules) * $modulePx;
                    $y1 = ($y + $marginModules) * $modulePx;
                    imagefilledrectangle(
                        $image,
                        $x1,
                        $y1,
                        $x1 + $modulePx - 1,
                        $y1 + $modulePx - 1,
                        $black,
                    );
                }
            }
        }

        ob_start();
        imagepng($image);
        $pngBinary = ob_get_clean();
        imagedestroy($image);

        return $pngBinary ?: '';
    }
}

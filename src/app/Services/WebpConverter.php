<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class WebpConverter
{
    // 大きすぎる写真(約2,500万画素より上)は、メモリが足りなくなるので変えない
    private const MAX_PIXELS = 25_000_000;

    // 写真を、軽い WebP に変える(変えられない写真は null)
    public function convert(UploadedFile $file): ?string
    {
        $path = $file->getRealPath();
        $size = getimagesize($path);
        if (! $size || $size[0] * $size[1] > self::MAX_PIXELS) {
            return null;
        }
        ini_set('memory_limit', '256M');
        // 写真の中の「色のメモ」が少し変でも、止まらずに進む
        $image = @imagecreatefromstring((string) file_get_contents($path));
        if (! $image) {
            return null;
        }
        imagepalettetotruecolor($image);

        // iPhone の写真が横向きにならないよう、向きを直す
        $exif = $size[2] === IMAGETYPE_JPEG ? @exif_read_data($path) : false;
        $angle = [3 => 180, 6 => -90, 8 => 90][$exif['Orientation'] ?? 1] ?? 0;
        if ($angle !== 0) {
            $image = imagerotate($image, $angle, 0) ?: $image;
        }

        // 品質80の WebP にして受け取る
        ob_start();
        imagewebp($image, null, 80);
        return ob_get_clean() ?: null;
    }
}

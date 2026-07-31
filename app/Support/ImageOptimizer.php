<?php

namespace App\Support;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageOptimizer
{
    /**
     * Re-encode an uploaded image to WebP (resizing it down if it's wider than
     * $maxWidth) and store it. WebP keeps photographic quality at a fraction of
     * the size of an unoptimized PNG/JPEG upload — this is what Lighthouse's
     * "Improve image delivery" audit is asking for.
     */
    public static function storeAsWebp(
        UploadedFile $file,
        string $directory,
        string $disk = 'public',
        int $maxWidth = 1920,
        int $quality = 82,
    ): string {
        $source = self::createFromFile($file->getRealPath(), $file->getClientOriginalExtension());
        $width = imagesx($source);
        $height = imagesy($source);

        if ($width > $maxWidth) {
            $scaled = imagescale($source, $maxWidth, (int) round($height * ($maxWidth / $width)));
            imagedestroy($source);
            $source = $scaled;
        }

        ob_start();
        imagewebp($source, quality: $quality);
        $contents = ob_get_clean();
        imagedestroy($source);

        $path = $directory.'/'.Str::random(40).'.webp';
        Storage::disk($disk)->put($path, $contents);

        return $path;
    }

    private static function createFromFile(string $path, string $extension): GdImage
    {
        return match (strtolower($extension)) {
            'png' => imagecreatefrompng($path),
            'gif' => imagecreatefromgif($path),
            'webp' => imagecreatefromwebp($path),
            default => imagecreatefromjpeg($path),
        };
    }
}

<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LogoProcessor
{
    /**
     * Auto-trim excess whitespace/transparency and convert white backgrounds cleanly.
     * Returns the new relative path on the 'public' disk.
     */
    public static function processForTheme(string $relativePath, bool $forDarkBackground = false): string
    {
        if (! function_exists('imagecreatefromstring') || str_ends_with(strtolower($relativePath), '.svg')) {
            return $relativePath;
        }

        $disk = Storage::disk('public');
        if (! $disk->exists($relativePath)) {
            return $relativePath;
        }

        $raw = $disk->get($relativePath);
        $src = @imagecreatefromstring($raw);
        if (! $src) {
            return $relativePath;
        }

        $w = imagesx($src);
        $h = imagesy($src);
        if ($w < 4 || $h < 4) {
            imagedestroy($src);
            return $relativePath;
        }

        $hasLightOpaqueBg = self::hasLightOpaqueBackground($src, $w, $h);
        $bounds = self::detectContentBounds($src, $w, $h, $hasLightOpaqueBg);

        $cropX = $bounds['minX'];
        $cropY = $bounds['minY'];
        $cropW = max(1, $bounds['maxX'] - $bounds['minX'] + 1);
        $cropH = max(1, $bounds['maxY'] - $bounds['minY'] + 1);

        // Add subtle balanced breathing margin (~3% of longest crop dimension)
        $pad = max(6, (int) round(max($cropW, $cropH) * 0.03));
        $outW = $cropW + ($pad * 2);
        $outH = $cropH + ($pad * 2);

        $dst = imagecreatetruecolor($outW, $outH);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
        imagefill($dst, 0, 0, $transparent);

        for ($y = 0; $y < $cropH; $y++) {
            for ($x = 0; $x < $cropW; $x++) {
                $rgba = imagecolorat($src, $cropX + $x, $cropY + $y);
                $a = ($rgba >> 24) & 0x7F;
                $r = ($rgba >> 16) & 0xFF;
                $g = ($rgba >> 8) & 0xFF;
                $b = $rgba & 0xFF;

                if ($hasLightOpaqueBg) {
                    $luminance = (0.299 * $r) + (0.587 * $g) + (0.114 * $b);
                    $chroma = max($r, $g, $b) - min($r, $g, $b);

                    // Make near-white background pixels cleanly transparent
                    if ($luminance >= 244 && $chroma < 18) {
                        continue;
                    }

                    // Smooth alpha edge for anti-aliased light pixels
                    $alpha = $a;
                    if ($luminance > 180 && $chroma < 24) {
                        $edgeStrength = (244 - $luminance) / 64.0;
                        $edgeStrength = max(0.0, min(1.0, $edgeStrength));
                        if ($forDarkBackground) {
                            // Keep thin letter edges crisp against dark backgrounds
                            $edgeStrength = min(1.0, $edgeStrength * 1.25);
                        }
                        $alpha = (int) round(127 - (127 - $a) * $edgeStrength);
                    }

                    if ($forDarkBackground) {
                        if ($chroma <= 28) {
                            // Neutral dark typography -> pure white for maximum contrast
                            $r = 255;
                            $g = 255;
                            $b = 255;
                        } else {
                            // Preserve & subtly brighten gold/colored accents on dark backgrounds
                            $r = min(255, (int) round($r * 1.15));
                            $g = min(255, (int) round($g * 1.15));
                            $b = min(255, (int) round($b * 1.08));
                        }
                    }

                    $col = imagecolorallocatealpha($dst, $r, $g, $b, min(127, max(0, $alpha)));
                    imagesetpixel($dst, $x + $pad, $y + $pad, $col);
                } else {
                    if ($forDarkBackground) {
                        $luminance = (0.299 * $r) + (0.587 * $g) + (0.114 * $b);
                        $chroma = max($r, $g, $b) - min($r, $g, $b);
                        // If a transparent logo still has very dark neutral ink, lift it to white for dark headers
                        if ($a < 115 && $luminance < 95 && $chroma <= 25) {
                            $r = 255;
                            $g = 255;
                            $b = 255;
                        }
                    }
                    $col = imagecolorallocatealpha($dst, $r, $g, $b, $a);
                    imagesetpixel($dst, $x + $pad, $y + $pad, $col);
                }
            }
        }

        ob_start();
        imagepng($dst, null, 6);
        $pngBytes = ob_get_clean();

        imagedestroy($src);
        imagedestroy($dst);

        if (! $pngBytes) {
            return $relativePath;
        }

        $prefix = $forDarkBackground ? 'dark-' : 'light-';
        $newPath = 'branding/' . $prefix . Str::random(32) . '.png';
        $disk->put($newPath, $pngBytes);

        return $newPath;
    }

    protected static function hasLightOpaqueBackground($img, int $w, int $h): bool
    {
        $samples = [
            [1, 1],
            [max(0, $w - 2), 1],
            [1, max(0, $h - 2)],
            [max(0, $w - 2), max(0, $h - 2)],
        ];

        $lightCount = 0;
        foreach ($samples as [$sx, $sy]) {
            $rgba = imagecolorat($img, $sx, $sy);
            $a = ($rgba >> 24) & 0x7F;
            $r = ($rgba >> 16) & 0xFF;
            $g = ($rgba >> 8) & 0xFF;
            $b = $rgba & 0xFF;
            if ($a <= 15 && $r >= 235 && $g >= 235 && $b >= 235) {
                $lightCount++;
            }
        }

        return $lightCount >= 3;
    }

    /**
     * @return array{minX:int, minY:int, maxX:int, maxY:int}
     */
    protected static function detectContentBounds($img, int $w, int $h, bool $lightBg): array
    {
        $minX = $w;
        $minY = $h;
        $maxX = 0;
        $maxY = 0;

        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                $rgba = imagecolorat($img, $x, $y);
                $a = ($rgba >> 24) & 0x7F;
                if ($a >= 120) {
                    continue;
                }

                if ($lightBg) {
                    $r = ($rgba >> 16) & 0xFF;
                    $g = ($rgba >> 8) & 0xFF;
                    $b = $rgba & 0xFF;
                    if ($r >= 242 && $g >= 242 && $b >= 242) {
                        continue;
                    }
                }

                if ($x < $minX) {
                    $minX = $x;
                }
                if ($x > $maxX) {
                    $maxX = $x;
                }
                if ($y < $minY) {
                    $minY = $y;
                }
                if ($y > $maxY) {
                    $maxY = $y;
                }
            }
        }

        if ($minX > $maxX || $minY > $maxY) {
            return ['minX' => 0, 'minY' => 0, 'maxX' => $w - 1, 'maxY' => $h - 1];
        }

        return compact('minX', 'minY', 'maxX', 'maxY');
    }
}

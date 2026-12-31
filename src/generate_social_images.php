<?php
/**
 * Build-time social sharing assets.
 * One 1200x630 PNG per RECORDED-AND-PAGED HEX; all language variants reuse it.
 * R2-B 清剿（12-23 老板定序令①）：12 语全无页色名（＝全站无任何 og:image 引用面）的 hex 不再生成，
 * 与 git 已删的 105 张孤张同口径——本函数在 build 期向 src/assets 重写，不同步此闸则孤张天天复活。
 */
declare(strict_types=1);

function socialText(
    GdImage $im,
    string $text,
    string $font,
    int $size,
    int $x,
    int $y,
    string $color,
    int $maxWidth = 0
): void {
    if ($maxWidth > 0) {
        while ($size > 18) {
            $box = imagettfbbox($size, 0, $font, $text);
            if (($box[2] - $box[0]) <= $maxWidth) {
                break;
            }
            $size--;
        }
    }
    $rgb = sscanf($color, '#%2x%2x%2x');
    $ink = imagecolorallocate($im, $rgb[0], $rgb[1], $rgb[2]);
    imagettftext($im, $size, 0, $x, $y, $ink, $font, $text);
}

function generateSocialImages(string $root): int
{
    $assetDir = $root . '/src/assets';
    $ogDir = $assetDir . '/og';
    if (!is_dir($ogDir) && !mkdir($ogDir, 0777, true) && !is_dir($ogDir)) {
        throw new RuntimeException('Cannot create social image directory');
    }

    $fontRegular = 'C:/Windows/Fonts/arial.ttf';
    $fontBold = 'C:/Windows/Fonts/arialbd.ttf';
    if (!is_file($fontRegular) || !is_file($fontBold)) {
        throw new RuntimeException('Arial fonts are required to generate social images');
    }

    $rows = file($root . '/database/colors.tsv', FILE_IGNORE_NEW_LINES);
    $header = str_getcsv(array_shift($rows), "\t");
    // R2-B：引用集＝建页语集（BUILD_LANGS，壳语退役不入）内有色名者才有页才被 og:image 引。
    $scope = defined('BUILD_LANGS') ? BUILD_LANGS : (defined('DEEP_LANGS') ? DEEP_LANGS : []);
    $paged = [];
    foreach (store()['allNames'] as $hx => $byLang) {
        foreach ($scope as $lg) { if (($byLang[$lg] ?? []) !== []) { $paged[strtolower((string) $hx)] = 1; break; } }
    }
    $count = 0; $skipped = 0;
    foreach ($rows as $line) {
        $row = array_combine($header, str_getcsv($line, "\t"));
        $hex = strtolower((string) $row['hex']);
        if (!isset($paged[$hex])) { $skipped++; continue; }
        $name = (string) ($row['name_en'] ?: $hex);
        [$r, $g, $b] = [(int) $row['rgb_r'], (int) $row['rgb_g'], (int) $row['rgb_b']];

        $im = imagecreatetruecolor(1200, 630);
        $paper = imagecolorallocate($im, 248, 250, 252);
        $ink = imagecolorallocate($im, 15, 23, 42);
        $muted = imagecolorallocate($im, 71, 85, 105);
        $swatch = imagecolorallocate($im, $r, $g, $b);
        imagefilledrectangle($im, 0, 0, 1200, 630, $paper);
        imagefilledrectangle($im, 0, 0, 590, 630, $swatch);

        socialText($im, 'ANALOGOUS COLORS', $fontBold, 24, 650, 92, '#475569');
        socialText($im, $name, $fontBold, 64, 650, 225, '#0f172a', 480);
        socialText($im, '#' . strtoupper($hex), $fontBold, 58, 650, 315, '#0f172a');
        socialText($im, 'RGB ' . $r . ', ' . $g . ', ' . $b, $fontRegular, 28, 650, 382, '#475569');
        socialText($im, 'Similar colors, shades, palettes and WCAG contrast', $fontRegular, 25, 650, 500, '#475569', 480);
        socialText($im, 'analogouscolors.com', $fontBold, 24, 650, 565, '#0f172a');

        imagepng($im, $ogDir . '/' . $hex . '.png', 6);
        imagedestroy($im);
        $count++;
    }

    // Neutral fallback for home, tool and information pages.
    $im = imagecreatetruecolor(1200, 630);
    $paper = imagecolorallocate($im, 248, 250, 252);
    $ink = imagecolorallocate($im, 15, 23, 42);
    $blue = imagecolorallocate($im, 37, 99, 235);
    imagefilledrectangle($im, 0, 0, 1200, 630, $paper);
    imagefilledellipse($im, 190, 315, 260, 260, $blue);
    imagefilledellipse($im, 320, 315, 260, 260, imagecolorallocate($im, 124, 58, 237));
    imagefilledellipse($im, 255, 230, 260, 260, imagecolorallocate($im, 236, 72, 153));
    socialText($im, 'Analogous Colors', $fontBold, 70, 520, 275, '#0f172a');
    socialText($im, 'Color names, palettes and values', $fontRegular, 32, 520, 345, '#475569');
    socialText($im, 'analogouscolors.com', $fontBold, 26, 520, 535, '#0f172a');
    imagepng($im, $ogDir . '/default.png', 6);
    imagedestroy($im);

    // App icons derived from the same simple brand mark.
    foreach ([32 => 'favicon-32x32.png', 180 => 'apple-touch-icon.png'] as $size => $file) {
        $icon = imagecreatetruecolor($size, $size);
        $bg = imagecolorallocate($icon, 248, 250, 252);
        imagefilledrectangle($icon, 0, 0, $size, $size, $bg);
        $d = (int) round($size * 0.58);
        imagefilledellipse($icon, (int) ($size * 0.38), (int) ($size * 0.52), $d, $d, imagecolorallocate($icon, 37, 99, 235));
        imagefilledellipse($icon, (int) ($size * 0.62), (int) ($size * 0.52), $d, $d, imagecolorallocate($icon, 124, 58, 237));
        imagefilledellipse($icon, (int) ($size * 0.50), (int) ($size * 0.36), $d, $d, imagecolorallocate($icon, 236, 72, 153));
        imagepng($icon, $assetDir . '/' . $file, 9);
        imagedestroy($icon);
    }

    return $count;
}

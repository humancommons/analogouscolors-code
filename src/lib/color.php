<?php
/**
 * 颜色换算 —— 全部为纯函数，无 IO、无全局状态、无随机。
 * 配色在构建期算好写进 HTML，运行时零计算。
 */

function hex2rgb(string $hex): array
{
    $hex = ltrim(strtolower($hex), '#');
    if (!preg_match('/^[0-9a-f]{6}$/', $hex)) {
        return [0, 0, 0];
    }
    return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
}

function rgb2hex(int $r, int $g, int $b): string
{
    return sprintf('%02x%02x%02x', max(0, min(255, $r)), max(0, min(255, $g)), max(0, min(255, $b)));
}

function srgbToLinear(float $c): float
{
    $c /= 255.0;
    return $c <= 0.04045 ? $c / 12.92 : pow(($c + 0.055) / 1.055, 2.4);
}

function linearToSrgb(float $c): int
{
    $v = $c <= 0.0031308 ? $c * 12.92 : 1.055 * pow($c, 1 / 2.4) - 0.055;
    return (int) max(0, min(255, round($v * 255)));
}

/** sRGB -> OKLCH，返回 [L, C, H(度)] */
function rgb2oklch(int $r, int $g, int $b): array
{
    $r = srgbToLinear($r); $g = srgbToLinear($g); $b = srgbToLinear($b);
    $l = 0.4122214708 * $r + 0.5363325363 * $g + 0.0514459929 * $b;
    $m = 0.2119034982 * $r + 0.6806995451 * $g + 0.1073969566 * $b;
    $s = 0.0883024619 * $r + 0.2817188376 * $g + 0.6299787005 * $b;
    $l_ = pow($l, 1 / 3); $m_ = pow($m, 1 / 3); $s_ = pow($s, 1 / 3);
    $L = 0.2104542553 * $l_ + 0.7936177850 * $m_ - 0.0040720468 * $s_;
    $a = 1.9779984951 * $l_ - 2.4285922050 * $m_ + 0.4505937099 * $s_;
    $bb = 0.0259040371 * $l_ + 0.7827717662 * $m_ - 0.8086757660 * $s_;
    $C = sqrt($a * $a + $bb * $bb);
    $H = atan2($bb, $a) * 180 / M_PI;
    if ($H < 0) { $H += 360; }
    return [$L, $C, $H];
}

/** OKLCH -> sRGB hex，超出色域时做简单 clamp */
function oklch2hex(float $L, float $C, float $H): string
{
    $H = fmod($H + 360, 360);
    $rad = $H * M_PI / 180;
    $a = $C * cos($rad); $bb = $C * sin($rad);
    $l_ = $L + 0.3963377774 * $a + 0.2158037573 * $bb;
    $m_ = $L - 0.1055613458 * $a - 0.0638541728 * $bb;
    $s_ = $L - 0.0894841775 * $a - 1.2914855480 * $bb;
    $l = $l_ * $l_ * $l_; $m = $m_ * $m_ * $m_; $s = $s_ * $s_ * $s_;
    $r =  4.0767416621 * $l - 3.3077115913 * $m + 0.2309699292 * $s;
    $g = -1.2684380046 * $l + 2.6097574011 * $m - 0.3413193965 * $s;
    $b = -0.0041960863 * $l - 0.7034186147 * $m + 1.7076147010 * $s;
    return rgb2hex(linearToSrgb($r), linearToSrgb($g), linearToSrgb($b));
}

function rgb2hsl(int $r, int $g, int $b): array
{
    $r /= 255; $g /= 255; $b /= 255;
    $mx = max($r, $g, $b); $mn = min($r, $g, $b); $d = $mx - $mn;
    $L = ($mx + $mn) / 2;
    $S = $d == 0 ? 0 : $d / (1 - abs(2 * $L - 1));
    $H = 0;
    if ($d != 0) {
        if ($mx == $r)      { $H = 60 * fmod((($g - $b) / $d), 6); }
        elseif ($mx == $g)  { $H = 60 * (($b - $r) / $d + 2); }
        else                { $H = 60 * (($r - $g) / $d + 4); }
    }
    if ($H < 0) { $H += 360; }
    return [round($H), round($S * 100), round($L * 100)];
}

function rgb2hsv(int $r, int $g, int $b): array
{
    $r /= 255; $g /= 255; $b /= 255;
    $mx = max($r, $g, $b); $mn = min($r, $g, $b); $d = $mx - $mn;
    $S = $mx == 0 ? 0 : $d / $mx;
    $H = 0;
    if ($d != 0) {
        if ($mx == $r)     { $H = 60 * fmod((($g - $b) / $d), 6); }
        elseif ($mx == $g) { $H = 60 * (($b - $r) / $d + 2); }
        else               { $H = 60 * (($r - $g) / $d + 4); }
    }
    if ($H < 0) { $H += 360; }
    return [round($H), round($S * 100), round($mx * 100)];
}

/** CMYK 为设备无关近似换算，页面必须标注「近似值」 */
function rgb2cmyk(int $r, int $g, int $b): array
{
    $r /= 255; $g /= 255; $b /= 255;
    $k = 1 - max($r, $g, $b);
    if ($k >= 1) { return [0, 0, 0, 100]; }
    return [
        round((1 - $r - $k) / (1 - $k) * 100),
        round((1 - $g - $k) / (1 - $k) * 100),
        round((1 - $b - $k) / (1 - $k) * 100),
        round($k * 100),
    ];
}

function relativeLuminance(string $hex): float
{
    [$r, $g, $b] = hex2rgb($hex);
    return 0.2126 * srgbToLinear($r) + 0.7152 * srgbToLinear($g) + 0.0722 * srgbToLinear($b);
}

/** 卡4 #84（12-24 规格卡）：CSS 规范色形纯换算。HWB（Malpelaar 1999）：H 取 HSL 同轴，W=min，B=1-max。
 *  浮点版（2 位小数入串，验收 ΔE00<0.1 需此精度；共享表 rgb2hsl 整数形不动）。 */
function rgb2hslF(int $r, int $g, int $b): array
{
    $rr = $r / 255; $gg = $g / 255; $bb = $b / 255;
    $mx = max($rr, $gg, $bb); $mn = min($rr, $gg, $bb); $d = $mx - $mn;
    $L = ($mx + $mn) / 2;
    $S = $d == 0.0 ? 0.0 : $d / (1 - abs(2 * $L - 1));
    $H = 0.0;
    if ($d != 0.0) {
        if ($mx == $rr)     { $H = 60 * fmod((($gg - $bb) / $d), 6); }
        elseif ($mx == $gg) { $H = 60 * (($bb - $rr) / $d + 2); }
        else                { $H = 60 * (($rr - $gg) / $d + 4); }
    }
    if ($H < 0) { $H += 360; }
    return [$H, $S * 100, $L * 100];
}

function rgb2hwb(int $r, int $g, int $b): array
{
    [$h, $s, $l] = rgb2hslF($r, $g, $b);
    $w = min($r, $g, $b) / 255 * 100;
    $k = (1 - max($r, $g, $b) / 255) * 100;
    if ($w + $k > 100) { $sc = $w + $k; $w = $w * 100 / $sc; $k = 100 - $w; }
    return [$h, $w, $k];
}

/** LCh（D65）：CIELAB 极坐标形；lab 入参＝rgb2lab 的 [L*,a*,b*]。 */
function lab2lch(array $lab): array
{
    $C = sqrt($lab[1] * $lab[1] + $lab[2] * $lab[2]);
    $H = rad2deg(atan2($lab[2], $lab[1]));
    if ($H < 0) { $H += 360; }
    return [$lab[0], $C, $H];
}

/** 卡4 #84 关键修正：CSS Color 4 的 lab()/lch() **默认 D50 白点**，站内 CIELAB 表用 D65。
 *  直接把 D65 值写进 CSS 串＝浏览器偏色（实测 ΔE00 最高 3.9）。此处＝sRGB→XYZ(D65)→Bradford 适配 D50→Lab(D50)。 */
function rgb2lab50(int $r, int $g, int $b): array
{
    $R = srgbToLinear($r); $G = srgbToLinear($g); $B = srgbToLinear($b);
    $x65 = 0.4124564 * $R + 0.3575761 * $G + 0.1804375 * $B;
    $y65 = 0.2126729 * $R + 0.7151522 * $G + 0.0721750 * $B;
    $z65 = 0.0193339 * $R + 0.1191920 * $G + 0.9503041 * $B;
    $x = 1.0478112 * $x65 + 0.0228866 * $y65 - 0.0501270 * $z65;
    $y = 0.0295424 * $x65 + 0.9904844 * $y65 - 0.0170491 * $z65;
    $z = -0.0092345 * $x65 + 0.0150436 * $y65 + 0.7521316 * $z65;
    $xr = $x / 0.96422; $yr = $y / 1.0; $zr = $z / 0.82521;
    $f = static fn($t) => $t > 0.008856451679 ? ($t >= 0 ? pow($t, 1 / 3) : -pow(-$t, 1 / 3)) : (7.787037 * $t + 16 / 116);
    $fx = $f($xr); $fy = $f($yr); $fz = $f($zr);
    return [116 * $fy - 16, 500 * ($fx - $fy), 200 * ($fy - $fz)];
}

/** 卡4 一键格式串组：一行一 CSS 规范形（剪贴板单行保持干净＝12-24 总管裁定①）。 */
function fmtSet(string $hex, string $name, array $rgb, array $hsl, array $hwb, array $oklch, array $lab): array
{
    $up = strtoupper($hex);
    $slug = strtolower(preg_replace('~[^a-z0-9]+~i', '-', $name) ?? '');
    $slug = trim($slug, '-');
    $lch = lab2lch($lab);
    return [
        ['HEX', '#' . $up],
        ['rgb()', 'rgb(' . $rgb[0] . ', ' . $rgb[1] . ', ' . $rgb[2] . ')'],
        ['hsl()', 'hsl(' . number_format($hsl[0], 2, '.', '') . ', ' . number_format($hsl[1], 2, '.', '') . '%, ' . number_format($hsl[2], 2, '.', '') . '%)'],
        ['hwb()', 'hwb(' . number_format($hwb[0], 2, '.', '') . ' ' . number_format($hwb[1], 2, '.', '') . '% ' . number_format($hwb[2], 2, '.', '') . '%)'],
        ['oklch()', 'oklch(' . number_format($oklch[0] * 100, 2, '.', '') . '% ' . number_format($oklch[1], 4, '.', '') . ' ' . number_format($oklch[2], 1, '.', '') . ')'],
        ['lab()', 'lab(' . number_format($lab[0], 2, '.', '') . '% ' . number_format($lab[1], 2, '.', '') . ' ' . number_format($lab[2], 2, '.', '') . ')'],
        ['lch()', 'lch(' . number_format($lch[0], 2, '.', '') . '% ' . number_format($lch[1], 2, '.', '') . ' ' . number_format($lch[2], 1, '.', '') . ')'],
        ['Tailwind', 'text-[#' . $up . '] bg-[#' . $up . ']' . ($slug !== '' ? ' · theme key: ' . $slug : '')],
        ['CSS var', '--color-' . ($slug !== '' ? $slug : strtolower($hex)) . ': #' . $up . ';'],
    ];
}

function contrastRatio(string $hexA, string $hexB): float
{
    $a = relativeLuminance($hexA); $b = relativeLuminance($hexB);
    $hi = max($a, $b); $lo = min($a, $b);
    return ($hi + 0.05) / ($lo + 0.05);
}

function wcagLevel(float $ratio): string
{
    if ($ratio >= 7)   { return 'AAA'; }
    if ($ratio >= 4.5) { return 'AA'; }
    if ($ratio >= 3)   { return 'AA Large'; }
    return 'Fail';
}

/**
 * 一整套配色。无彩色（C 极低）时「类似色」没有色相可转，
 * 自动改为明度梯度 —— 这正是需要人工判断、不能靠公式硬套的地方。
 */
function paletteForHex(string $hex): array
{
    [$r, $g, $b] = hex2rgb($hex);
    [$L, $C, $H] = rgb2oklch($r, $g, $b);
    $achromatic = $C < 0.02;

    if ($achromatic) {
        $analogous = [];
        foreach ([0.99, 0.94, 0.88, 0.78, 0.66] as $Li) {
            $analogous[] = oklch2hex($Li, 0, 0);
        }
    } else {
        $analogous = [];
        foreach ([-30, -15, 0, 15, 30] as $i => $d) {
            $Li = $L + [0.02, 0.01, 0, -0.01, -0.02][$i];
            $analogous[] = oklch2hex($Li, $C, $H + $d);
        }
    }

    // 说明文案属于「界面语言」，交给渲染器按语言输出。
    // 这里只给语义标记，避免中文说明串到英文页（多语言 bug 的根因）。
    return [
        'achromatic'       => $achromatic,
        'note_key'         => $achromatic ? 'note_achromatic' : 'note_hue',
        'analogous'        => $analogous,
        'complementary'    => [$hex, $achromatic ? oklch2hex(max(0.1, $L - 0.45), 0, 0) : oklch2hex($L, $C, $H + 180)],
        'split'            => $achromatic ? [] : [$hex, oklch2hex($L, $C, $H + 150), oklch2hex($L, $C, $H + 210)],
        'triadic'          => $achromatic ? [] : [$hex, oklch2hex($L, $C, $H + 120), oklch2hex($L, $C, $H + 240)],
        'monochromatic'    => [
            oklch2hex(min(0.98, $L + 0.18), $C, $H),
            oklch2hex(min(0.95, $L + 0.09), $C, $H),
            $hex,
            oklch2hex(max(0.15, $L - 0.12), $C, $H),
            oklch2hex(max(0.10, $L - 0.24), $C, $H),
        ],
    ];
}

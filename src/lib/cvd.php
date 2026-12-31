<?php
declare(strict_types=1);
/**
 * PHP 色觉缺陷模拟 + CIELAB —— 镜像 src/assets/colorvision.js（Machado 2009 完整二色视矩阵，
 * 作用于线性 sRGB；Achromatopsia 用 WCAG 相对亮度转灰）。服务端渲染色页"色盲视角"块用，
 * 与浏览器端同算法；tools 交叉复验 PHP==JS。
 */
const CVD_MAT = [
    'protanopia'   => [[0.152286, 1.052583, -0.204868], [0.114503, 0.786281, 0.099216], [-0.003882, -0.048116, 1.051998]],
    'deuteranopia' => [[0.367322, 0.860646, -0.227968], [0.280085, 0.672501, 0.047413], [-0.011820, 0.042940, 0.968881]],
    'tritanopia'   => [[1.255528, -0.076749, -0.178779], [-0.780455, 1.117877, 0.661924], [0.047676, -0.103945, 1.057269]],
];
function cvd_lin(float $c): float { $c /= 255.0; return $c <= 0.04045 ? $c / 12.92 : pow(($c + 0.055) / 1.055, 2.4); }
function cvd_gamma(float $c): int { $v = $c <= 0.0031308 ? $c * 12.92 : 1.055 * pow($c, 1 / 2.4) - 0.055; return (int) max(0, min(255, round($v * 255))); }
function cvd_rgb(string $hex): ?array {
    $h = ltrim(strtolower(trim($hex)), '#');
    if (strlen($h) === 3) { $h = $h[0].$h[0].$h[1].$h[1].$h[2].$h[2]; }
    if (!preg_match('/^[0-9a-f]{6}$/', $h)) { return null; }
    return [hexdec(substr($h, 0, 2)), hexdec(substr($h, 2, 2)), hexdec(substr($h, 4, 2))];
}
function cvd_hex(int $r, int $g, int $b): string { return sprintf('#%02X%02X%02X', max(0, min(255, $r)), max(0, min(255, $g)), max(0, min(255, $b))); }
/** 模拟某色在指定色觉类型下的所见 hex。 */
function cvd_simulate(string $hex, string $type): ?string {
    $rgb = cvd_rgb($hex); if (!$rgb) { return null; }
    if ($type === 'normal') { return cvd_hex($rgb[0], $rgb[1], $rgb[2]); }
    if ($type === 'achromatopsia') {
        $Y = 0.2126 * cvd_lin($rgb[0]) + 0.7152 * cvd_lin($rgb[1]) + 0.0722 * cvd_lin($rgb[2]);
        $g = cvd_gamma($Y); return cvd_hex($g, $g, $g);
    }
    // 唯一入口归一化：缩写 protan/deutan/tritan 映射全名（M164 修复——旧代码缩写键落到 ?? null 静默走恒等矩阵，ΔE 被当真值算高）
    $alias = ['protan' => 'protanopia', 'deutan' => 'deuteranopia', 'tritan' => 'tritanopia'];
    $full = $alias[$type] ?? $type;
    $m = CVD_MAT[$full] ?? null; if (!$m) { return cvd_hex($rgb[0], $rgb[1], $rgb[2]); }
    $L = [cvd_lin($rgb[0]), cvd_lin($rgb[1]), cvd_lin($rgb[2])];
    $o = [
        $m[0][0] * $L[0] + $m[0][1] * $L[1] + $m[0][2] * $L[2],
        $m[1][0] * $L[0] + $m[1][1] * $L[1] + $m[1][2] * $L[2],
        $m[2][0] * $L[0] + $m[2][1] * $L[1] + $m[2][2] * $L[2],
    ];
    return cvd_hex(cvd_gamma($o[0]), cvd_gamma($o[1]), cvd_gamma($o[2]));
}
function rgb2lab(int $r, int $g, int $b): array {
    $R = cvd_lin($r); $G = cvd_lin($g); $B = cvd_lin($b);
    $x = (0.4124564 * $R + 0.3575761 * $G + 0.1804375 * $B) / 0.95047;
    $y = (0.2126390 * $R + 0.7151522 * $G + 0.0721750 * $B);
    $z = (0.0193308 * $R + 0.1191920 * $G + 0.9503041 * $B) / 1.08883;
    $f = static fn($t) => $t > 0.008856 ? ($t >= 0 ? pow($t, 1 / 3) : -pow(-$t, 1 / 3)) : (7.787 * $t + 16 / 116);
    $fx = $f($x); $fy = $f($y); $fz = $f($z);
    return [116 * $fy - 16, 500 * ($fx - $fy), 200 * ($fy - $fz)];
}
/** 两种颜色在指定色觉下的 CIELAB ΔE（可辨性；越大越可辨）。 */
function cvd_deltaE(string $h1, string $h2, string $type): ?float {
    $a = cvd_rgb(cvd_simulate($h1, $type)); $b = cvd_rgb(cvd_simulate($h2, $type));
    if (!$a || !$b) { return null; }
    $la = rgb2lab($a[0], $a[1], $a[2]); $lb = rgb2lab($b[0], $b[1], $b[2]);
    return sqrt(($la[0] - $lb[0]) ** 2 + ($la[1] - $lb[1]) ** 2 + ($la[2] - $lb[2]) ** 2);
}

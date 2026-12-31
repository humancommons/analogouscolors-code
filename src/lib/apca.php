<?php
declare(strict_types=1);
/**
 * PHP APCA 0.0.98G-4g —— 与 src/assets/apca.js 同一算法（服务端渲染色页用）。
 * 自实现，不用 apca-w3。tools 会用 JS 交叉复验（同锚点）。
 */
function apca_lin(float $c): float { return pow($c / 255.0, 2.4); }
function apca_Y(int $r, int $g, int $b): float {
    return 0.2126729 * apca_lin($r) + 0.7151522 * apca_lin($g) + 0.0721750 * apca_lin($b);
}
function apca_clamp(float $y): float { return $y < 0.022 ? $y + pow(0.022 - $y, 1.414) : $y; }
function apca_rgb(string $hex): ?array {
    $h = ltrim(strtolower(trim($hex)), '#');
    if (strlen($h) === 3) { $h = $h[0].$h[0].$h[1].$h[1].$h[2].$h[2]; }
    if (!preg_match('/^[0-9a-f]{6}$/', $h)) { return null; }
    return [hexdec(substr($h, 0, 2)), hexdec(substr($h, 2, 2)), hexdec(substr($h, 4, 2))];
}
/** Lc 有符号：正=深字浅底(BoW)，负=浅字深底(WoB)。参数 (字色, 底色)。 */
function apca_contrast(string $fg, string $bg): ?float {
    $f = apca_rgb($fg); $b = apca_rgb($bg);
    if (!$f || !$b) { return null; }
    $Ytx = apca_clamp(apca_Y($f[0], $f[1], $f[2]));
    $Ybg = apca_clamp(apca_Y($b[0], $b[1], $b[2]));
    if ($Ytx < $Ybg) { $o = (pow($Ybg, 0.56) - pow($Ytx, 0.57)) * 1.14; $o = $o >= 0.1 ? $o - 0.027 : 0.0; }
    else { $o = (pow($Ybg, 0.65) - pow($Ytx, 0.62)) * 1.14; $o = $o <= -0.1 ? $o + 0.027 : 0.0; }
    return $o * 100;
}
function apca_grade(float $lc): string {
    $a = abs($lc);
    if ($a >= 90) { return 'best'; }
    if ($a >= 75) { return 'body'; }
    if ($a >= 60) { return 'body-min'; }
    if ($a >= 45) { return 'large'; }
    if ($a >= 30) { return 'min'; }
    return 'fail';
}

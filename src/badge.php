<?php
declare(strict_types=1);
/**
 * 卡5 #85 README 徽章 —— 纯静态双轨（CF 无 Worker 永久令，12-24 规格卡已改双轨设计）
 *   轨A：分享/工具页客户端生成 analogouscolors-badge.svg（服务端先直出一枚预览，JS 刷新＋下载）
 *   轨B：构建期站级固定徽章 /badge/*.svg（随全量 build 产出，不进 sitemap）
 * 制式：整枚包 <a href="https://www.analogouscolors.com/...">（点击回跳对应页）；
 *       头部注释含 Source 行（下载件自带官网令）；徽章文字对底对比度≥4.5（自家 probe4 自检）。
 */

/** 徽章 SVG（左右双段，色点＋判定）。$opts: side/title/verdict/pass/dots/href
 *  $inline=false → 文件形（带 XML 声明＋Source 头注，满足下载件自带官网令）
 *  $inline=true  → 页内嵌形（去声明/注释，避免 HTML 内出现伪处理指令节点） */
function badge_svg(array $o, bool $inline = false): string
{
    $title = (string) ($o['title'] ?? 'Analogous Colors');
    $verdict = (string) ($o['verdict'] ?? 'WCAG AA PASS');
    $pass = !array_key_exists('pass', $o) || (bool) $o['pass'];
    $dots = array_slice(array_values(array_map(static fn($x) => strtoupper(trim((string) $x)), $o['dots'] ?? [])), 0, 6);
    $href = (string) ($o['href'] ?? 'https://www.analogouscolors.com/');
    $left = '#17223F';                       // 与 #ffffff 文字比约 13:1（自检见 badge_contrast()）
    $right = $pass ? '#0B5B3E' : '#7A1212';   // 深绿/深红配白字，均 >4.5:1
    $esc = static fn(string $s): string => htmlspecialchars($s, ENT_QUOTES | ENT_XML1, 'UTF-8');
    $w1 = 132; $dotStep = 15; $x0 = $w1 + 10;
    $dotSvg = '';
    foreach ($dots as $i => $hx) {
        $dotSvg .= '<circle cx="' . ($x0 + 8 + $i * $dotStep) . '" cy="16" r="5.2" fill="' . $esc($hx) . '" stroke="rgba(255,255,255,.55)" stroke-width="1"/>';
    }
    $w2 = 14 + strlen($verdict) * 6.6 + count($dots) * $dotStep + ($dots ? 10 : 0);
    $w = $w1 + (int) round($w2);
    $h = 32;
    $head = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
        . '<!-- Analogous Colors badge - https://www.analogouscolors.com/ · ' . $esc($title) . ' · ' . ($pass ? 'AA pass' : 'AA fail')
        . ' · data CC BY 4.0, code MIT · generated ' . SCHEMA_BUILD_DATE . ' -->' . "\n";
    return ($inline ? '' : $head)
        . '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="' . $w . '" height="' . $h . '" viewBox="0 0 ' . $w . ' ' . $h . '" role="img" aria-label="' . $esc($title . ': ' . $verdict) . '">'
        . '<a href="' . $esc($href) . '">'
        . '<rect width="' . $w . '" height="' . $h . '" rx="6" fill="' . $left . '"/>'
        . '<path d="M' . $w1 . ' 0 H' . $w . ' V' . $h . ' H' . $w1 . ' Z" fill="' . $right . '" opacity="0"/>'
        . '<rect x="' . $w1 . '" width="' . ($w - $w1) . '" height="' . $h . '" rx="0" fill="' . $right . '"/>'
        . '<path d="M' . ($w1 - 6) . ' 0 h6 v' . $h . ' h-6 a6 6 0 0 1 0 0 Z" fill="' . $right . '"/>'
        . '<text x="12" y="20.5" font-family="Helvetica,Arial,sans-serif" font-size="11.5" font-weight="700" fill="#FFFFFF">' . $esc($title) . '</text>'
        . $dotSvg
        . '<text x="' . ($x0 + (count($dots) ? count($dots) * $dotStep + 4 : 0)) . '" y="20.5" font-family="Helvetica,Arial,sans-serif" font-size="11.5" font-weight="700" fill="#FFFFFF">' . $esc($verdict) . '</text>'
        . '<title>' . $esc($title . ' — ' . $verdict) . '</title>'
        . '</a></svg>' . "\n";
}

/** 徽章底色自检（白字对左右底），返回 [leftRatio, rightRatio] */
function badge_contrast(string $rightHex): array
{
    return [round(contrastRatio('17223F', 'FFFFFF'), 2), round(contrastRatio(ltrim($rightHex, '#'), 'FFFFFF'), 2)];
}

/** 轨B：构建期站级徽章集 */
function badge_site_set(string $origin): array
{
    return [
        'aa-pass' => ['title' => 'Analogous Colors', 'verdict' => 'WCAG AA PASS', 'pass' => true, 'dots' => ['#185FA5', '#2A9D8F', '#F0B323'], 'href' => $origin . '/accessibility-checker/'],
        'aa-fail' => ['title' => 'Analogous Colors', 'verdict' => 'WCAG AA CHECK', 'pass' => false, 'dots' => ['#DA0000', '#FFFFFF', '#239F40'], 'href' => $origin . '/audit-report/'],
        'dataset' => ['title' => 'Color Dataset', 'verdict' => 'CC BY 4.0', 'pass' => true, 'dots' => [], 'href' => $origin . '/downloads/'],
        'apca-draft' => ['title' => 'APCA Draft', 'verdict' => 'Lc 60 target', 'pass' => true, 'dots' => [], 'href' => $origin . '/accessibility-checker/'],
    ];
}

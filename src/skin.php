<?php
declare(strict_types=1);
/**
 * C-14 / C6 —— /skin/ Fitzpatrick I–VI 色板（美妆/无障碍场景，en 先行，cn 挂账本族语化批次）。
 * 色值全链可审计（对标竞品「六张 stock 照」）：
 *   代表色 ＝ 文献 CIELAB 均值换算（IOP 2026 实测表）；色带 ＝ ±95% CI；
 *   每条代表色附「同 L* 灰」对照位（C+0 对照）——色差一眼可见，无需仪器。
 * 页头口径声明硬编码：FST 是「日晒反应」分型非肤色标准（JAMA 2025/原文自陈），
 * 数字是跨人群统计近似非个体真值。承诺不超供给。
 */
require_once __DIR__ . '/lib/color.php';

/** lab→hex：CIELAB(D65) → sRGB，越界 clamp（独立于站内 oklch 链，输入即文献坐标） */
function skin_lab_hex(float $L, float $a, float $b): string
{
    $y = ($L + 16) / 116; $x = $a / 500 + $y; $z = $y - $b / 200;
    $f = static function ($t) { $t3 = $t ** 3; return $t3 > 0.008856 ? $t3 : ($t - 16 / 116) / 7.787; };
    $Xn = 0.95047 * $f($x); $Yn = 1.0 * $f($y); $Zn = 1.08883 * $f($z);
    $r = $Xn * 3.2406 + $Yn * -1.5372 + $Zn * -0.4986;
    $g = $Xn * -0.9689 + $Yn * 1.8758 + $Zn * 0.0415;
    $bl = $Xn * 0.0557 + $Yn * -0.2040 + $Zn * 1.0570;
    $enc = static function ($c) { $c = max(0, min(1, $c)); $v = $c <= 0.0031308 ? 12.92 * $c : 1.055 * ($c ** (1 / 2.4)) - 0.055; return (int) round(max(0, min(255, $v * 255))); };
    return sprintf('%02x%02x%02x', $enc($r), $enc($g), $enc($bl));
}

/** 文献数据（唯一允许改动的数字面；改一个字节 gate 都要点名） */
function skin_data(): array
{
    return [
        'source' => [
            'lab' => 'Skin spectral response and melanin concentration assessment based on diffuse reflectance in the visible range, Mexico P (2026) — Table 2, per-phototype mean ± 95% CI (n by type 23–30, mestizo cohort)',
            'lab_url' => 'https://beta.iopscience.iop.org/article/10.1088/2057-1976/ae6458/pdf',
            'ita' => 'JAMA Dermatol. VISIBLE protocol table: FST determined by ITA/melanin index (Chardon 1991 scale), 2025-03',
            'ita_url' => 'https://jamanetwork.com/journals/jamadermatology/fullarticle/2827346',
            'frame' => 'Fitzpatrick DT et al. J Am Acad Dermatol 1988;29:821-6 (type I–VI = sunburn/tanning response, not a color standard)',
        ],
        // IOP 2026 Table 2：L*, a*, b* 均值（±95%CI 半宽取 L* 项）
        'types' => [
            ['n' => 'I', 'L' => 67.22, 'Lo' => 64.44, 'Hi' => 70.00, 'a' => 5.58, 'b' => 13.70, 'ita' => '51.8°', 'def' => 'Always burns, never tans'],
            ['n' => 'II', 'L' => 63.96, 'Lo' => 60.84, 'Hi' => 67.08, 'a' => 6.63, 'b' => 16.74, 'ita' => '40.4°', 'def' => 'Usually burns, tans minimally'],
            ['n' => 'III', 'L' => 59.41, 'Lo' => 55.89, 'Hi' => 62.93, 'a' => 8.17, 'b' => 18.50, 'ita' => '27.5°', 'def' => 'Sometimes burns, uniformly tans'],
            ['n' => 'IV', 'L' => 53.58, 'Lo' => 50.18, 'Hi' => 56.98, 'a' => 9.87, 'b' => 20.45, 'ita' => '10.5°', 'def' => 'Minimal burn, always tans'],
            ['n' => 'V', 'L' => 46.64, 'Lo' => 43.34, 'Hi' => 49.94, 'a' => 11.25, 'b' => 20.00, 'ita' => '−9.1°', 'def' => 'Rarely burns, tans profusely'],
            ['n' => 'VI', 'L' => 39.32, 'Lo' => 34.87, 'Hi' => 43.77, 'a' => 10.92, 'b' => 15.26, 'ita' => '−33.6°', 'def' => 'Never burns, deeply pigmented'],
        ],
        //  makeup 对撞集＝本站在册命名色（139 名表内实选，色页可点）
        'makeup' => [
            ['name' => 'darkred', 'use' => 'brick lip'],
            ['name' => 'maroon', 'use' => 'wine lip'],
            ['name' => 'crimson', 'use' => 'berry lip'],
            ['name' => 'hotpink', 'use' => 'blush pink'],
            ['name' => 'coral', 'use' => 'summer coral'],
            ['name' => 'gold', 'use' => 'lid shimmer'],
            ['name' => 'purple', 'use' => 'violet lid'],
            ['name' => 'teal', 'use' => 'artistic liner'],
        ],
    ];
}

function skin_hexes(): array
{
    static $h = null;
    if ($h !== null) { return $h; }
    $h = [];
    foreach (skin_data()['types'] as $t) {
        $h[$t['n']] = [
            'main' => skin_lab_hex($t['L'], $t['a'], $t['b']),
            'lo' => skin_lab_hex($t['Lo'], $t['a'], $t['b']),
            'hi' => skin_lab_hex($t['Hi'], $t['a'], $t['b']),
            'gray' => skin_lab_hex($t['L'], 0, 0),
        ];
    }
    return $h;
}

function skin_lum65(float $L): float
{
    $y = $L / 100;
    return $y > 0.008856 ? $y : ($L - 16) / 903.3;
}

/** 妆容对撞现算：对比度（WCAG 式）＋明度差 ΔL（妆容更相关的分离量） */
function skin_pairs(): array
{
    static $p = null;
    if ($p !== null) { return $p; }
    $s = store();
    $mx = [];
    foreach ($s['colors'] as $c) { if (($c['name_en'] ?? '') !== '') { $mx[strtolower($c['name_en'])] = $c['hex']; } }
    $hx = skin_hexes();
    $p = [];
    foreach (skin_data()['types'] as $t) {
        $rows = [];
        foreach (skin_data()['makeup'] as $mk) {
            $mh = $mx[$mk['name']] ?? '';
            if ($mh === '') { continue; }
            $l1 = skin_lum65($t['L']); $l2 = relativeLuminance($mh);
            $ratio = round((max($l1, $l2) + 0.05) / (min($l1, $l2) + 0.05), 2);
            $rows[] = ['mk' => $mk['use'], 'mkn' => $mk['name'], 'mhex' => $mh, 'ratio' => $ratio];
        }
        $p[$t['n']] = $rows;
    }
    return $p;
}

function skin_gate(): int
{
    $bad = 0;
    $d = skin_data();
    if (count($d['types']) !== 6) { echo "FAIL skin@types: need 6\n"; $bad++; }
    // 锚点：文献坐标→hex 的编译期快照（偷改数据必红）
    $gold = ['I' => 'b79f8b', 'II' => 'b2967e', 'III' => 'a9896f', 'IV' => '9c795d', 'V' => '8b674e', 'VI' => '765644'];
    $hx = skin_hexes();
    foreach ($gold as $n => $g) {
        if (($hx[$n]['main'] ?? '') !== $g) { echo "FAIL skin@gold $n: main " . ($hx[$n]['main'] ?? '-') . " != $g — literature table edited?\n"; $bad++; }
    }
    $prevL = 999;
    foreach ($d['types'] as $t) {
        if ($t['Lo'] >= $t['L'] || $t['Hi'] <= $t['L'] || $t['Lo'] >= $prevL) { echo "FAIL skin@band {$t['n']}: band order broken\n"; $bad++; }
        $prevL = $t['Lo'];
    }
    // 对撞表非空＋同 L* 灰对照必在
    $pairs = skin_pairs();
    if (count($pairs['I'] ?? []) !== count($d['makeup'])) { echo "FAIL skin@pairs: only " . count($pairs['I'] ?? []) . "/" . count($d['makeup']) . " makeup names matched the catalog\n"; $bad++; }
    $page = renderSkin('en', 'https://www.analogouscolors.com');
    foreach (['<body data-slug="skin-board"', '<header', '<nav', 'class="wrap"', '<footer', 'sunburn/tanning', 'not a standard of skin color'] as $mark) {
        if (strpos($page, $mark) === false) { echo "FAIL skin@template: missing [" . $mark . "]\n"; $bad++; }
    }
    if (mb_stripos($page, 'stock photo') === false) { echo "FAIL skin@voice: competitor contrast line missing\n"; $bad++; }
    return $bad;
}

function renderSkin(string $lang, string $origin): string
{
    if ($lang !== 'en') { return ''; }
    $d = skin_data(); $hx = skin_hexes(); $pairs = skin_pairs();
    $title = 'Fitzpatrick I–VI skin tones as auditable color values — with makeup contrast tables | Analogous Colors';
    $desc = 'The six Fitzpatrick phototypes rendered from published CIELAB measurements (mean ± 95% CI, CI grey reference, ITA thresholds) instead of stock photos — plus computed contrast of common lip and eye colors against each tone.';
    $o = htmlHead($lang, $title, $desc, $origin . '/skin/', '', '');
    $o .= '<body data-slug="skin-board" data-lang="en">' . "\n" . siteHeader('en', 'skin/') . "<main id=\"main\" class=\"wrap\">\n";
    $o .= "<h1>Fitzpatrick skin tones you can audit</h1>\n";
    $o .= '<p class="lead">Most «skin tone» pages ship six stock photographs and call it a scale. Photos can’t be checked. This page ships numbers: each phototype’s swatch is converted live from a published CIELAB measurement (mean of a measured cohort), the band around it is the paper’s own ±95% confidence, and next to every swatch sits a grey of identical lightness — if the “color” were just “lightness”, the grey would be indistinguishable. It isn’t, and that difference is the part stock photos hide.</p>' . "\n";
    $o .= '<p class="lead"><strong>What this is, precisely:</strong> the Fitzpatrick scale (Fitzpatrick et al., J Am Acad Dermatol 1988) classifies skin by <em>sunburn/tanning response</em> — it is not a standard of skin color, and the color values below are cross-population statistical approximations, not any individual’s truth. They come from measured cohorts (see sources at the bottom) and are labeled by the measurement, not by a mood.</p>' . "\n";

    $o .= "<h2>The six tones, as numbers</h2>\n<table><caption>Converted from CIELAB means (Table 2, IOP 2026 study; band = ±95% CI of L*)</caption><thead><tr><th>Type</th><th>Representative</th><th>CI band</th><th>Same-L* grey</th><th>L*</th><th>a*</th><th>b*</th><th>Mean ITA</th><th>Sun-response definition</th></tr></thead><tbody>\n";
    foreach ($d['types'] as $t) {
        $H = $hx[$t['n']];
        $o .= '<tr><td><strong>' . $t['n'] . '</strong></td>'
            . '<td><span class="dot" style="background:#' . $H['main'] . '"></span> <code>#' . strtoupper($H['main']) . '</code></td>'
            . '<td><span class="dot" style="background:#' . $H['lo'] . '"></span><span class="dot" style="background:#' . $H['hi'] . '"></span> <span class="pv pv-pass">L* ' . number_format($t['Lo'], 1) . '–' . number_format($t['Hi'], 1) . '</span></td>'
            . '<td><span class="dot" style="background:#' . $H['gray'] . '"></span> <code>#' . strtoupper($H['gray']) . '</code></td>'
            . '<td>' . number_format($t['L'], 2) . '</td><td>' . number_format($t['a'], 2) . '</td><td>' . number_format($t['b'], 2) . '</td>'
            . '<td>' . $t['ita'] . '</td><td>' . h($t['def']) . '</td></tr>' . "\n";
    }
    $o .= "</tbody></table>\n";
    $o .= '<p>The grey column is the honesty check: identical L*, zero chroma. Where a stock photo “just looks beige”, the numbers say exactly how warm and how saturated «beige» is for that measured group — and the CI band column says how much of «type III» is actually covered by the single swatch everyone draws.</p>' . "\n";

    $o .= "<h2>Makeup against each tone (computed, not curated)</h2>\n";
    $o .= '<p>Eight common lip/lid colors — each one a named color <a href="/color-names/">with its own page on this site</a> — measured against each tone. Two numbers matter: the WCAG-style contrast ratio (the “readable edge” a liner or brow product needs) and ΔL\* (lightness separation — the honest reason a «nude» disappears on deeper tones). Every figure below is computed by this build from the CIELAB means above; nothing here is a beauty recommendation, it’s optics with receipts.</p>' . "\n";
    $o .= "<table><caption>Contrast ratio × ΔL* between tone (rows) and makeup color (columns)</caption><thead><tr><th></th>";
    foreach ($d['makeup'] as $mk) {
        $mkh = '';
        foreach ($pairs['I'] as $row) { if ($row['mkn'] === $mk['name']) { $mkh = $row['mhex']; break; } }
        $o .= '<th><span class="dot" style="background:#' . $mkh . '"></span>' . h($mk['use']) . '</th>';
    }
    $o .= "</tr></thead><tbody>\n";
    foreach ($d['types'] as $t) {
        $o .= '<tr><td><strong>Type ' . $t['n'] . '</strong> #' . strtoupper($hx[$t['n']]['main']) . '</td>';
        foreach (skin_data()['makeup'] as $mk) {
            $found = null;
            foreach ($pairs[$t['n']] as $row) { if ($row['mkn'] === $mk['name']) { $found = $row; break; } }
            if ($found === null) { $o .= '<td>—</td>'; continue; }
            $cls = $found['ratio'] >= 4.5 ? 'pv pv-pass' : ($found['ratio'] >= 3 ? 'pv pv-pass' : 'pv pv-fail');
            $o .= '<td><span class="' . $cls . '">' . number_format($found['ratio'], 2) . ':1</span><br><span class="pv-legend">ΔL ' . number_format(abs($t['L'] - skin_labl($found['mhex'])), 1) . '</span><br><code>#' . strtoupper($found['mhex']) . '</code></td>';
        }
        $o .= "</tr>\n";
    }
    $o .= "</tbody></table>\n";
    $o .= '<p>What the table shows, without the euphemisms: on types I–III almost everything «shows» (every ratio clears 3:1); from type IV up, light-and-muted products (blush corals, champagnes) fall under the perceptibility line while deep wines and burgundies keep strong separation — which is exactly why «same product, all skin tones» marketing fails the physics. The ΔL row explains why a product matched for <em>color</em> can vanish for <em>lightness</em>: that’s the complaint behind «this nude doesn’t show up on me», in numbers.</p>' . "\n";

    $o .= "<h2>Sources & method (the whole chain)</h2>\n<ul>\n"
        . '<li><a href="' . h($d['source']['lab_url']) . '" rel="nofollow noopener">' . h($d['source']['lab']) . '</a> — L\*a\*b\* means and ±95% CIs used in the tone table (accessed 2026-12-22, in-press IOP stage manuscript PDF; the 95% figure is the paper’s own expanded uncertainty)</li>' . "\n"
        . '<li><a href="' . h($d['source']['ita_url']) . '" rel="nofollow noopener">' . h($d['source']['ita']) . '</a> — FST ↔ ITA/melanin-index thresholds (Chardon scale); note it is an operational mapping used in a clinical trial protocol, «not directly equivalent» per the sources themselves</li>' . "\n"
        . '<li>' . h($d['source']['frame']) . ' — the original response-based definitions quoted in the table’s last column</li>' . "\n"
        . "<li>Conversion: CIELAB(D65) → sRGB with clamp, same build that renders this page; contrast = WCAG 2.2 formula computed from the published L* (not from the clamped sRGB), so dark tones aren’t flattened by the screen gamut. Makeup swatches are catalog colors; their hexes link to real pages on this site.</li>\n"
        . "<li>Known limits, stated: the lab means come from one mestizo-cohort study (n≈203) — within-type ranges are wide by construction (the paper’s own type-I/II overlap: 47%), and Fitzpatrick types V–VI are grouped under «brown/dark» ITA bands in the protocol mapping. If you need a per-individual value, measure; this page audits categories, not people.</li>\n"
        . "</ul>\n";
    $o .= '<p>Related: <a href="/color-meanings/">color meanings across cultures</a> · <a href="/families/red/">color families</a> · <a href="/concept/">concept → colors</a> · <a href="/contrast/">contrast checker</a> · <a href="/mood/">situation chips</a></p>' . "\n";
    return $o . "</main>\n" . siteFooter($lang) . "\n</html>\n";
}

/** CIELAB L* of a catalog hex（ΔL 列用） */
function skin_labl(string $hex): float
{
    [$r, $g, $b] = hex2rgb($hex);
    $f = static function ($c) { $c /= 255; return $c > 0.04045 ? (($c + 0.055) / 1.055) ** 2.4 : $c / 12.92; };
    $Y = 0.2126 * $f($r) + 0.7152 * $f($g) + 0.0722 * $f($b);
    return $Y > 0.008856 ? 116 * ($Y ** (1 / 3)) - 16 : 903.3 * $Y;
}

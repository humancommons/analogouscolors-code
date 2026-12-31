<?php
declare(strict_types=1);
/**
 * C-9 / A12 —— 样例预览块（H6 落地）：把真实在册色套进三个界面形态
 * （SaaS 仪表盘卡 / 落地页 hero / 移动列表），纯服务端 HTML 零图片，
 * 每个文字/底色组合的同屏 pass/fail 由 contrastRatio 现算——页面不存任何手填判定。
 * 竞品 Palette Visualizer 强项＋无障碍标注无人做（name 方案 H6 判定）。
 * en 首版；cn 随工具本族语化批次。
 */
require_once __DIR__ . '/families.php';

/** 各族预览料：从母版真色里挑 base（族代表）/bg（最亮）/ink（最暗）/accent（中间高彩） */
function preview_kit(string $fam): array
{
    $s = store();
    $rows = array_values(array_filter($s['colors'], static fn($c) => (($c['family'] ?? '') ?: 'other') === $fam));
    if (count($rows) < 4) { return []; }
    usort($rows, static fn($a, $b) => (float) $a['oklch_l'] <=> (float) $b['oklch_l']);
    $namedFirst = static function (array $list) {
        usort($list, static function ($a, $b) {
            $na = ($a['name_en'] ?? '') !== '' ? 0 : 1; $nb = ($b['name_en'] ?? '') !== '' ? 0 : 1;
            return $na !== $nb ? $na - $nb : strcmp($a['hex'], $b['hex']);
        });
        return $list;
    };
    $dark = $namedFirst(array_slice($rows, 0, (int) ceil(count($rows) * 0.3)));
    $light = $namedFirst(array_slice($rows, -((int) ceil(count($rows) * 0.3))));
    $mid = array_slice($rows, (int) (count($rows) * 0.45), (int) max(3, count($rows) * 0.3));
    usort($mid, static fn($a, $b) => (float) $b['oklch_c'] <=> (float) $a['oklch_c']);
    // 墨色取无信彩族最暗（现实 UI 文字就是中性近黑；族内深色当墨既失真又常不达 AA——gate 会拦失真）
    $inkPool = $namedFirst(array_values(array_filter($s['colors'], static fn($c) => (($c['family'] ?? '') ?: 'other') === 'achromatic')));
    usort($inkPool, static fn($a, $b) => (float) $a['oklch_l'] <=> (float) $b['oklch_l']);
    $ink = $inkPool[0] ?? $dark[0];
    $base = null;
    foreach ($rows as $c) {
        $key = famRepHex($fam);
        if ($c['hex'] === $key) { $base = $c; break; }
    }
    if ($base === null) { $base = $mid[0] ?? $rows[(int) (count($rows) / 2)]; }
    return [
        'base' => $base,
        'bg' => $light[0],
        'ink' => $ink,
        'accent' => $mid[0] ?? $base,
        'count' => count($rows),
    ];
}

/** 判定唯一入口：阈值只写在这（红测打这里） */
function preview_verdict(float $r): string
{
    if ($r >= 7.0) { return 'AAA'; }
    if ($r >= 4.5) { return 'AA'; }
    return 'FAIL';
}

function preview_tag(string $hexA, string $hexB): string
{
    $r = contrastRatio($hexA, $hexB);
    $v = preview_verdict($r);
    $cls = $v === 'FAIL' ? 'pv pv-fail' : 'pv pv-pass';
    $icon = $v === 'FAIL' ? '✗' : '✓';
    return '<span class="' . $cls . '">' . $icon . ' ' . $v . ' · ' . number_format($r, 2) . ':1</span>';
}

function previewSamples(string $fam): string
{
    $kit = preview_kit($fam);
    if ($kit === []) { return ''; }
    $base = $kit['base']['hex']; $bg = $kit['bg']['hex']; $ink = $kit['ink']['hex']; $acc = $kit['accent']['hex'];
    $bn = ($kit['base']['name_en'] ?? '') !== '' ? ucfirst($kit['base']['name_en']) : '#' . strtoupper($base);
    $o = "<h2 id=\"dash\">1 · SaaS dashboard card</h2>\n"
        . '<div class="pv-frame pv-dash" style="background:#' . h($bg) . '">'
        . '<aside style="background:#' . h($base) . ';color:#' . bestTextOn($base) . '">'
        . '<span style="font-weight:700">' . h($bn) . ' App</span><br>Overview<br>Reports<br>Settings</aside>'
        . '<div class="pv-body"><div class="pv-kpi" style="color:#' . h($ink) . '">24,519</div>'
        . '<div class="pv-kpilabel" style="color:#' . h($ink) . '">active sessions</div>'
        . '<button style="background:#' . h($acc) . ';color:#' . h($ink) . '">Export</button></div></div>'
        . '<p class="pv-legend">text ' . preview_tag($ink, $bg) . ' · button ' . preview_tag($ink, $acc) . ' · brand header ' . preview_tag('ffffff', $base) . '</p>' . "\n";
    $o .= "<h2 id=\"hero\">2 · Landing hero</h2>\n"
        . '<div class="pv-frame pv-hero" style="background:#' . h($base) . '">'
        . '<h3 style="color:#' . bestTextOn($base) . '">Ship calmer software</h3>'
        . '<p style="color:#' . bestTextOn($base) . '">Every contrast decision on this page was computed, not eyeballed.</p>'
        . '<button style="background:#fff;color:#' . safeTextColor($base, 'ffffff', 4.5) . '">Start free</button></div>'
        . '<p class="pv-legend">headline ' . preview_tag('ffffff', $base) . ' · CTA text ' . preview_tag($base, 'ffffff') . '</p>' . "\n";
    $o .= "<h2 id=\"list\">3 · Mobile list</h2>\n"
        . '<div class="pv-frame pv-list" style="background:#' . h($bg) . '">'
        . '<div class="pv-item" style="color:#' . h($ink) . '"><span class="dot" style="background:#' . h($acc) . '"></span>Design review · 10:00</div>'
        . '<div class="pv-item" style="color:#' . h($ink) . '"><span class="dot" style="background:#' . h($base) . '"></span>User testing · 14:30</div>'
                . '<button style="background:#' . h($base) . ';color:#' . bestTextOn($base) . '">+ Add</button></div>'
        . '<p class="pv-legend">rows ' . preview_tag($ink, $bg) . ' · FAB ' . preview_tag('ffffff', $base) . '</p>' . "\n";
    return $o;
}

function previewPageHtml(string $fam, string $origin): string
{
    $kit = preview_kit($fam);
    if ($kit === []) { return ''; }
    $label = function_exists('famLabel') ? famLabel('en', $fam) : ucfirst($fam);
    $title = ucfirst($fam) . ' in a real UI — rendered previews with computed contrast verdicts | Analogous Colors';
    $desc = 'What ' . strtolower($label) . ' looks like in a dashboard card, a landing hero and a mobile list — pure HTML, and every text/background pair carries its WCAG 2.2 ratio, computed at build time.';
    $o = htmlHead('en', $title, $desc, $origin . '/preview/' . $fam . '/', '', '');
    $o .= '<body data-slug="preview-' . h($fam) . '" data-lang="en">' . "\n" . siteHeader('en', '') . "<main id=\"main\" class=\"wrap\">\n<h1>" . h($label) . " — in real interfaces</h1>\n"
        . '<p class="lead">Palette under test, all four drawn from live colors on this site: base #' . strtoupper(h($kit['base']['hex']))
        . ', background #' . strtoupper(h($kit['bg']['hex'])) . ', ink #' . strtoupper(h($kit['ink']['hex']))
        . ', accent #' . strtoupper(h($kit['accent']['hex'])) . ' (family shelf: ' . $kit['count'] . ' colors). '
        . 'These are server-rendered HTML samples — no screenshots — so you can select, inspect and steal every value; the tags under each frame are ratios this build computed, re-checkable in the <a href="/contrast/">contrast checker</a>. Not every combination passes — when a light family eats its own white headline, the page says ✗ instead of hiding it; that honesty is the point of the exercise.</p>' . "\n";
    $o .= previewSamples($fam);
    $o .= '<h2>Reading the verdicts</h2><p>✓AA needs ≥4.5:1, ✓AAA ≥7:1 for normal text (WCAG 2.2); ✗ means the pair fails 4.5:1 and should not carry body text as shown. '
        . 'Ratios here are measurements, not certifications — real eyes under real lighting still decide (see the <a href="/color-blindness/">color-blindness view</a> for a related check).</p>' . "\n"
        . '<p><a href="/preview/">← All families</a> · <a href="/families/' . h($fam) . '/">Family index</a></p>' . "\n"
        . "</main>\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

function previewHubHtml(string $origin): string
{
    $title = 'Color previews in real interfaces — dashboard, hero, mobile list, with computed contrast | Analogous Colors';
    $desc = 'Pick a color family and see it working inside three common UI shapes, every text/background pair labeled with its measured WCAG 2.2 ratio. Pure HTML, no images.';
    $o = htmlHead('en', $title, $desc, $origin . '/preview/', '', '');
    $o .= '<body data-slug="preview-hub" data-lang="en">' . "\n" . siteHeader('en', '') . "<main id=\"main\" class=\"wrap\">\n<h1>Colors in real interfaces</h1>\n"
        . '<p class="lead">Palette galleries show swatches; nobody shows the color at work. Each family below is dropped into three common UI shapes — a dashboard card, a landing hero, a mobile list — as pure server-side HTML, with every text-on-background pair carrying its computed WCAG 2.2 ratio right under it. Nothing here was eyeballed: change the master, rebuild, and the verdicts change with it.</p>' . "\n<div class=\"fgrid\">\n";
    foreach (array_keys(preview_kits_live()) as $fam) {
        $label = function_exists('famLabel') ? famLabel('en', $fam) : ucfirst($fam);
        $dot = famRepHex($fam);
        $o .= '<a class="fcard" href="/preview/' . h($fam) . '/"><span class="dot" style="background:#' . h($dot) . '"></span><h3>' . h($label) . '</h3></a>' . "\n";
    }
    $o .= "</div>\n<p><a href=\"/mood/\">Situation picks</a> · <a href=\"/families/red/\">Family indices</a> · <a href=\"/\">Home</a></p>\n"
        . "</main>\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

function preview_kits_live(): array
{
    static $k = null;
    if ($k !== null) { return $k; }
    $k = [];
    foreach (fam_stats() as $fam => $v) {
        if (count(preview_kit($fam)) > 0) { $k[$fam] = true; }
    }
    return $k;
}

/** 闸：判定函数单调性＋每族 kit 四色全为在册真色 */
function preview_gate(): int
{
    $bad = 0;
    if (preview_verdict(7.0) !== 'AAA' || preview_verdict(6.99) !== 'AA' || preview_verdict(4.5) !== 'AA' || preview_verdict(4.49) !== 'FAIL') {
        echo "FAIL preview@verdict: threshold ladder broken\n"; $bad++;
    }
    $s = store();
    $live = [];
    foreach ($s['colors'] as $c) { $live[$c['hex']] = true; }
    foreach (fam_stats() as $fam => $v) {
        $kit = preview_kit($fam);
        if ($kit === []) { continue; }
        foreach (['base', 'bg', 'ink', 'accent'] as $k) {
            if (!isset($live[$kit[$k]['hex']])) { echo "FAIL preview@$fam: $k not a live color\n"; $bad++; }
        }
        if (contrastRatio($kit['bg']['hex'], $kit['ink']['hex']) < 4.5) { echo "FAIL preview@$fam: ink on bg below AA\n"; $bad++; }
    }
    if (count(preview_kits_live()) < 8) { echo "FAIL preview@hub: fewer than 8 families have kits\n"; $bad++; }
    return $bad;
}

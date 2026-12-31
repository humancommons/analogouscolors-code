<?php
declare(strict_types=1);
/**
 * /data/color-pair-stats/ —— D4 通过率/色觉混淆率一手数据页。
 * 数据 = tools/pair_stats.php 用本站引擎确定性计算（目录全枚举 + 固定种子网格抽样），
 * 非引用社区口径；方法、粒度、caveat 全公开，两次生成同哈希。
 */
require_once __DIR__ . '/render.php';

function pairStats(): array
{
    static $c = null;
    if ($c === null) { $c = json_decode((string)file_get_contents(dirname(__DIR__) . '/data/pair_stats.json'), true) ?: []; }
    return $c;
}

function renderPairStats(string $origin = ''): string
{
    $origin = $origin !== '' ? rtrim($origin, '/') : SITE_ORIGIN;
    $d = pairStats();
    if (($d['catalog_pairs']['pairs'] ?? 0) < 1 || ($d['grid_pairs']['pairs_sampled'] ?? 0) < 1) { return ''; }
    $url = $origin . '/data/color-pair-stats/';
    $title = 'What Share of Color Passes WCAG Contrast? — Computed Statistics';
    $desc = 'Deterministic computed pass rates: all pairs among 521 catalog colors and 1,000,000 seeded pairs across the sRGB grid, for WCAG 4.5:1 / 3:1 / 7:1, plus color-blind confusion rates (Machado matrices, ΔE<12). Method and caveats published; reproducible.';
    $cat = $d['catalog_pairs']; $grid = $d['grid_pairs']; $cvd = $d['cvd'];
    $bandRows = '';
    foreach ($grid['by_lightness_band'] as $b) {
        $bandRows .= '<tr><td>' . h($b['L']) . '</td><td>' . $b['pairs'] . '</td><td><b>' . $b['pass45'] . '%</b></td></tr>';
    }
    $methodRows = '';
    foreach ($d['method'] as $k => $v) { $methodRows .= '<tr><th>' . h(ucwords(str_replace('_', ' ', (string) $k))) . '</th><td>' . h((string) $v) . '</td></tr>'; }
    $cavRows = '';
    foreach ($d['caveats'] as $c) { $cavRows .= '<li>' . h((string) $c) . '</li>'; }
    $jsonBlob = json_encode($d, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

    $body = "\n<style>
.ps-kpis{display:flex;gap:12px;flex-wrap:wrap;margin:14px 0}
.ps-kpi{flex:1;min-width:170px;border:1px solid #e2e2e2;border-radius:12px;padding:14px}
.ps-kpi b{font-size:1.7rem}
.ps-mx{border-collapse:collapse;margin:10px 0;font-size:13px}
.ps-mx th,.ps-mx td{border:1px solid #ddd;padding:6px 10px}
.ps-note{background:#f6f6f8;border-radius:8px;padding:10px 12px;font-size:.9rem}
.ps-code{width:100%;font-family:ui-monospace,monospace;font-size:12px;background:#0f1115;color:#cfe8d6;border-radius:8px;padding:10px;max-height:240px;overflow:auto;white-space:pre}
</style>\n<main id=\"main\" class=\"wrap\">\n"
        . '<p style="font-size:.85rem"><a href="' . h('/data/') . '">← All data</a></p>'
        . '<h1>How much of color space actually passes WCAG?</h1>'
        . '<p class="lead">Community figures circulate (“only ~12% of random pairs pass 4.5:1”) without a reproducible source. Here are <strong>our own computed numbers</strong> — the method is published below and re-running <code>tools/pair_stats.php</code> reproduces them byte-for-byte (fixed seed, fixed grid).</p>'
        . '<div class="ps-kpis">'
        . '<div class="ps-kpi">Catalog pairs<br><b>' . $cat['pass45'] . '%</b><small>' . $cat['pairs'] . ' pairs tested — every distinct pair among our ' . number_format(521) . ' catalog colors, measured against 4.5:1</small></div>'
        . '<div class="ps-kpi">sRGB grid pairs<br><b>' . $grid['pass45'] . '%</b><small>pass 4.5:1 over ' . number_format($grid['pairs_sampled']) . ' seeded random pairs (32-step-per-channel grid, seed ' . $grid['seed'] . ')</small></div>'
        . '<div class="ps-kpi">3:1 (large text / UI)<br><b>' . $grid['pass3'] . '%</b><small>catalog: ' . $cat['pass3'] . '%</small></div>'
        . '<div class="ps-kpi">AAA 7:1<br><b>' . $grid['pass7'] . '%</b><small>catalog: ' . $cat['pass7'] . '%</small></div>'
        . '</div>'
        . '<h2>Color-blind confusion rates</h2>'
        . '<p>Across ' . number_format($cvd['pairs']) . ' seeded grid pairs, simulating dichromacy (Machado et al. 2009) and flagging pairs that fall within <strong>ΔE&lt;12</strong> (CIE76) in the simulation:</p>'
        . '<table class="ps-mx"><tr><th>vision type</th><th>confusable share</th></tr>'
        . '<tr><td>Protanopia (red-1st)</td><td><b>' . $cvd['confuse_rate']['protanopia'] . '%</b></td></tr>'
        . '<tr><td>Deuteranopia (green-2nd)</td><td><b>' . $cvd['confuse_rate']['deuteranopia'] . '%</b></td></tr>'
        . '<tr><td>Tritanopia (blue-3rd)</td><td><b>' . $cvd['confuse_rate']['tritanopia'] . '%</b></td></tr></table>'
        . '<p style="font-size:.85rem">ΔE&lt;12 is this site’s practical cutoff, not a universal standard.</p>'
        . '<h2>Where contrast comes from (lightness bands)</h2>'
        . '<p>Pass rate (4.5:1) per band of the lighter color’s CIE L* — contrast is overwhelmingly a lightness story:</p>'
        . '<table class="ps-mx"><tr><th>L* band (lighter)</th><th>pairs</th><th>pass 4.5:1</th></tr>' . $bandRows . '</table>'
        . '<h2>Method &amp; caveats</h2><table class="ps-mx">' . $methodRows . '</table>'
        . '<ul>' . $cavRows . '</ul>'
        . '<p class="ps-note"><strong>Reading rule</strong>: “random pairs across the space” ≠ “what designers should expect” — curated palettes cluster at higher lightness spread. Use these as a map of the problem space; use the <a href="' . h('/accessibility-checker/') . '">palette audit</a> for your actual colors. All figures are self-computed; cite this page with the URL if you reuse them.</p>'
        . '<h2>Raw data</h2><pre class="ps-code">' . h(mb_substr($jsonBlob, 0, 4000)) . (mb_strlen($jsonBlob) > 4000 ? "\n…" : '') . '</pre>'
        . '<p style="font-size:.85rem">Generated ' . h($d['generated']) . ' · deterministic re-run: same SHA-256 · license CC BY 4.0</p>'
        . "\n</main>\n";
    $schema = ['@context' => 'https://schema.org', '@type' => 'Dataset', 'name' => 'WCAG pass-rate and CVD-confusion statistics (computed, reproducible)',
        'url' => $url, 'description' => $desc, 'license' => 'https://creativecommons.org/licenses/by/4.0/',
        'measurementTechnique' => 'WCAG relative luminance ratios; Machado 2009 dichromacy simulation with CIE76 deltaE',
        'variableMeasured' => ['pass rate 4.5:1', 'pass rate 3:1', 'pass rate 7:1', 'CVD confusable rate'], 'dateModified' => $d['generated']];
    $ld = '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
    $href = '<link rel="alternate" hreflang="en" href="' . h($url) . '">' . "\n" . '<link rel="alternate" hreflang="x-default" href="' . h($url) . '">';
    $o  = htmlHead('en', $title, $desc, $url, $href, $ld . breadcrumbJsonLd('en', 'Color pair statistics', $url, ['name' => 'Data', 'url' => $origin . '/data/']));
    $o .= '<body data-slug="pair-stats">' . "\n" . siteHeader('en', '') . $body . '</body>' . "\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

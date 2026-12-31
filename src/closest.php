<?php
declare(strict_types=1);
/**
 * src/closest.php — C-12 替代链页族（Closest color to X）。
 * 边界（总管裁死）：只做自有库（colors.tsv 603 ＋ TRAD 424），不碰品牌漆号；
 * 断色 discontinued 词形只进 FAQ，title 禁挂。
 * 口径：CIE76·D65（rgb2lab，src/lib/cvd.php）；分档 ≤2.3 / ≤6 / ≤12 / 无近邻诚实档。
 * 排序确定性：ΔE 升序，同分按显示名字典序。排除同 hex。
 */
require_once __DIR__ . '/lib/cvd.php';
require_once __DIR__ . '/lib/color.php';

/** 候选池：hex => [label, href, reg, slug] */
function closest_pool(): array
{
    static $pool = null;
    if ($pool !== null) { return $pool; }
    $pool = [];
    // 真页 URL 权威源：color_names.tsv en 正名（is_canonical=1 且 status=ok）——名字面目录制式
    $enByHex = [];
    $nl = file(dirname(__DIR__) . '/database/color_names.tsv', FILE_IGNORE_NEW_LINES);
    for ($i = 1; $i < count($nl); $i++) {
        $c = explode("\t", $nl[$i]);
        if ((string) ($c[1] ?? '') === 'en' && (string) ($c[3] ?? '') === '1' && (string) ($c[6] ?? '') === 'ok' && !isset($enByHex[(string) ($c[0] ?? '')])) {
            $enByHex[strtolower((string) $c[0])] = (string) $c[2];
        }
    }
    $f = dirname(__DIR__) . '/database/colors.tsv';
    $lines = file($f, FILE_IGNORE_NEW_LINES);
    $hdr = array_map('trim', explode("\t", (string) $lines[0]));
    $iName = null;
    foreach ($hdr as $k => $h) { if ($h === 'name_en') { $iName = $k; break; } }
    $iSrc = array_search('source', $hdr, true);
    $iW3 = array_search('is_w3c', $hdr, true);
    $REG = ['W3C-CSS4' => 'CSS/W3C color keyword', 'XKCD-COLORSURVEY' => 'name survey corpus', 'MEODAI-COLORNAMES' => 'curated name database', 'IS5:2007' => 'IS 5:2007 industrial colour standard', 'MMCA-1992-KR-Q97' => 'MMCA 1992 Korean traditional standard colour', 'legacy' => 'legacy registry'];
    for ($i = 1; $i < count($lines); $i++) {
        $r = explode("\t", $lines[$i]);
        $hex = strtolower((string) ($r[0] ?? ''));
        if (!preg_match('/^[0-9a-f]{6}$/', $hex)) { continue; }
        $nm = trim((string) ($r[$iName] ?? ''));
        $canon = $enByHex[$hex] ?? null;
        $disp = $canon ?? $nm;
        $slug = $disp === '' ? $hex : strtolower(preg_replace('/[^a-z0-9]/', '', $disp));
        $pool[$hex] = [
            'hex' => (string) $hex,
            'label' => $disp !== '' ? $disp : ('#' . strtoupper($hex)),
            'label_en' => $disp !== '' ? $disp : ('#' . strtoupper($hex)),
            'hanzi' => '',
            'slug' => $slug,
            'href' => $canon !== null ? '/' . preg_replace('/[^A-Za-z0-9\' -]/u', '', $canon) . '/' : '',
            'page' => $canon !== null ? 1 : 0,
            'reg' => $REG[(string) ($r[$iSrc] ?? '')] ?? 'site registry',
            'w3c' => (string) ($r[$iW3] ?? '0'),
        ];
    }
    foreach (TRAD as $t) {
        $hex = strtolower(ltrim((string) $t['hex'], '#'));
        if (!preg_match('/^[0-9a-f]{6}$/', $hex)) { continue; }
        if (!isset($pool[$hex])) {
            $pool[$hex] = ['hex' => (string) $hex, 'label' => $t['name'] . ' (' . $t['pinyin'] . ')', 'label_en' => ucfirst($t['pinyin']), 'hanzi' => $t['name'], 'slug' => $t['pinyin'], 'href' => '/traditional-colors/' . $t['pinyin'] . '/', 'page' => 1, 'reg' => 'Chinese traditional colour registry', 'w3c' => '0'];
        }
    }
    return $pool;
}

/** ΔE76·D65 */
function closest_dE(string $h1, string $h2): float
{
    $a = hex2rgb('#' . $h1); $b = hex2rgb('#' . $h2);
    $l1 = rgb2lab($a[0], $a[1], $a[2]); $l2 = rgb2lab($b[0], $b[1], $b[2]);
    return sqrt(($l1[0] - $l2[0]) ** 2 + ($l1[1] - $l2[1]) ** 2 + ($l1[2] - $l2[2]) ** 2);
}

/** 全池最近邻索引：hex => top-6 备选（排除同 hex） */
function closest_index(): array
{
    static $idx = null;
    if ($idx !== null) { return $idx; }
    $pool = closest_pool();
    $labs = [];
    foreach ($pool as $hex => $_) {
        $c = hex2rgb('#' . $hex);
        $labs[$hex] = rgb2lab($c[0], $c[1], $c[2]);
    }
    $idx = [];
    foreach ($pool as $hex => $meta) {
        $l1 = $labs[$hex];
        $cand = [];
        foreach ($pool as $h2 => $m2) {
            if ($h2 === $hex || empty($m2['page'])) { continue; }
            $l2 = $labs[$h2];
            $d = sqrt(($l1[0] - $l2[0]) ** 2 + ($l1[1] - $l2[1]) ** 2 + ($l1[2] - $l2[2]) ** 2);
            $cand[] = ['hex' => (string) $h2, 'd' => round($d, 1), 'label' => $m2['label'], 'label_en' => $m2['label_en'], 'slug' => $m2['slug'], 'href' => $m2['href'], 'reg' => $m2['reg']];
        }
        usort($cand, static fn($a, $b) => [$a['d'], $a['label']] <=> [$b['d'], $b['label']]);
        $idx[$hex] = array_slice($cand, 0, 6);
    }
    return $idx;
}

function closest_tier(float $d): string
{
    if ($d <= 2.3) { return 'near-indistinguishable on screen'; }
    if ($d <= 6.0) { return 'very close'; }
    if ($d <= 12.0) { return 'same family'; }
    return 'distant';
}

/** 机读件：data/closest.json */
function closest_json(): string
{
    $pool = closest_pool(); $idx = closest_index();
    $out = ['meta' => ['generated' => (new DateTime('now', new DateTimeZone('Asia/Shanghai')))->format('Y-m-d'), 'metric' => 'CIE76 (D65 sRGB), computed by this site\'s engine', 'pool_hexes' => count($pool), 'note' => 'On-screen approximations only. Not physical paint matches; sheen, pigments and ageing are out of scope. Buy a sample before committing.'], 'closest' => []];
    foreach ($idx as $hex => $alts) {
        $out['closest'][$hex] = array_map(static fn($a) => ['hex' => $a['hex'], 'name' => $a['label'], 'deltaE' => $a['d'], 'tier' => closest_tier((float) $a['d']), 'url' => rtrim($a['href'], '/') . '/'], $alts);
    }
    return json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
}

function closest_page(array $entry, array $alts, array $r1map): string
{
    $hex = (string) $entry['hex'];
    $label = (string) ($entry['label_en'] ?? $entry['label']);
    $de1 = $alts[0]['d'] ?? null;
    $noClose = $de1 !== null && $de1 > 12.0;
    $url = SITE_ORIGIN . '/closest-color-to/' . $entry['slug'] . '/';
    $title = 'Closest Color to ' . $label . ' (' . '#' . strtoupper($hex) . ') — ΔE-Ranked Alternatives';
    $desc = $noClose
        ? 'No close equivalent exists in this site\'s registry of ' . count(closest_pool()) . ' curated colours: the nearest is ΔE ' . $de1 . ' away. Honest ranking plus on-screen caveats.'
        : 'The ' . min(5, count($alts)) . ' closest colours to ' . $label . ' (' . strtoupper($hex) . ') in this site\'s own registry, ranked by CIE76 color difference with tier labels and screen-vs-paint caveats.';
    $hl = '';
    $rows = '';
    $cap = $noClose ? min(3, count($alts)) : min(5, count($alts));
    for ($i = 0; $i < $cap; $i++) {
        $a = $alts[$i];
        $verdict = $noClose ? 'distant — reference only' : closest_tier((float) $a['d']);
        $rows .= '<tr><td><span class="dot" style="background:#' . h($a['hex']) . '"></span><a href="' . h($a['href']) . '">#' . strtoupper(h($a['hex'])) . '</a></td><td>' . h($a['label_en']) . '</td><td>' . h($a['reg']) . '</td><td><strong>' . number_format((float) $a['d'], 1) . '</strong></td><td>' . h($verdict) . '</td></tr>';
    }
    $faqQ = [
        ['What colour is closest to ' . $label . '?', 'Within this site\'s registry of ' . count(closest_pool()) . ' curated colour entries, ' . ($noClose ? 'nothing is genuinely close: the best candidates still sit at ΔE ' . number_format((float) $de1, 1) . ' or more, so we label them distant and leave the call to your eye.' : 'the nearest is ' . $alts[0]['label_en'] . ' at ΔE ' . number_format((float) $de1, 1) . ' (' . closest_tier((float) $de1) . ').')],
        ['Is there a discontinued-paint style replacement for it?', 'If ' . $label . ' came from a discontinued product line, this page replaces the formula, not the can: match on screen with these ΔE-ranked candidates, then order physical samples before committing to a wall. Paint brands\' actual equivalents live in their own systems, out of scope here by design.'],
        ['Can I use these colours instead of the original?', 'For screen work (UI, charts, docs) yes — ΔE here is computed the same way every swatch page on this site computes it. For paint, fabric or print, treat it as a shortlist generator: sheen, pigment load and ageing shift real materials far more than ΔE 2–6 shifts light.'],
    ];
    $faq = '';
    $faqLd = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => []];
    foreach ($faqQ as [$q, $a]) {
        $faq .= '<h2>' . h($q) . '</h2><p>' . h($a) . '</p>';
        $faqLd['mainEntity'][] = ['@type' => 'Question', 'name' => $q, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a]];
    }
    $ld = ['@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => $title, 'url' => $url, 'description' => $desc, 'inLanguage' => 'en', 'dateModified' => GUIDE_DATE];
    $sw = '<p><span class="dot" style="background:#' . h($hex) . '"></span> <strong>#' . strtoupper($hex) . '</strong> · ' . h($label)
        . ' · registry: ' . h($entry['reg']) . ' · <a href="' . h($entry['href']) . '">full data page</a></p>';
    $lead = $noClose
        ? '<p class="lead"><strong>No close equivalent in our registry.</strong> The candidates below are the least-distant options we can honestly offer (ΔE over 12 — different colour by any standard used on this site). We would rather say so than dress a ΔE 20 up as a match.</p>'
        : '<p class="lead">Every alternative below is computed from this site\'s own registry (CSS/W3C keywords, curated name sets, the traditional Chinese colour book and the IS 5:2007 industrial standard) using the same CIE76 (D65) maths used across the swatch pages — no external paint database, no unclaims.</p>';
    $body = "\n" . '<main id="main" class="wrap">'
        . '<p style="font-size:.85rem"><a href="/closest-color-to/">← All closest-colour pages</a> · Not what you want? Try the <a href="/color-name-finder/">name finder</a> or the <a href="/analogous/">generator</a>.</p>'
        . '<h1>' . h($title) . '</h1>' . $sw . $lead
        . '<table class="gw-mx"><thead><tr><th>Colour</th><th>Name</th><th>Registry</th><th>ΔE (CIE76)</th><th>Verdict</th></tr></thead><tbody>' . $rows . '</tbody></table>'
        . '<p style="color:var(--muted);font-size:.85rem">Screen-only comparison. Physical matching (sheen, pigment, ageing) is outside this site\'s scope by design — order samples before committing. ΔE thresholds here: ≤2.3 is the discrimination floor used site-wide, ≤6 very close, ≤12 same family.</p>'
        . $faq
        . '</main>';
    $o = htmlHead('en', $title, $desc, $url, $hl, '<script type="application/ld+json">' . json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . '<script type="application/ld+json">' . json_encode($faqLd, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>');
    $o .= '<body data-slug="closest-' . h($entry['slug']) . '">' . "\n" . siteHeader('en', '') . $body . '</body>' . "\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

function closest_hub(array $r1): string
{
    $pool = closest_pool();
    $title = 'Closest Color — Substitution Pages for Every Colour in Our Registry';
    $desc = 'One page per colour: the ΔE-ranked closest alternatives inside this site\'s own registry of ' . count($pool) . ' colours (CSS keywords, curated names, Chinese traditional colours). Honest tiers, no paint-brand claims.';
    $url = SITE_ORIGIN . '/closest-color-to/';
    $hl = '';
    $cards = '';
    foreach ($r1 as $e) {
        $cards .= '<a class="gd-card" style="padding:6px 10px" href="/closest-color-to/' . h($e['slug']) . '/"><span class="dot" style="background:#' . h((string) $e['hex']) . '"></span> ' . h($e['label_en'] ?? $e['label']) . '</a> ';
    }
    $ld = json_encode(['@context' => 'https://schema.org', '@type' => 'CollectionPage', 'name' => $title, 'url' => $url, 'description' => $desc, 'inLanguage' => 'en', 'dateModified' => GUIDE_DATE], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $body = "\n" . '<main id="main" class="wrap"><h1>' . h($title) . '</h1>'
        . '<p class="lead">Searching for a <em>closest match</em>, an <em>equivalent</em>, a colour to use <em>instead of</em> this one? Each page below answers for one colour, ranked by CIE76 (D65) ΔE computed on this site — across our own registries: ' . count($pool) . ' curated colours including the CSS/W3C set, name corpora, Chinese traditional colours and IS 5:2007 industrial shades. When nothing is genuinely close, the page says so.</p>'
        . '<h2>FAQ</h2><h3>My paint was discontinued — what do I do?</h3><p>Find the colour you lost (by name or by scanning a chip with the <a href="/image-color-picker/">image picker</a>), open its closest-colour page, shortlist two or three candidates, then buy small samples. Physical discontinued-line formulas belong to paint brands and their mixing counters — this site ranks light, not cans.</p><h3>Are these "dupes" of brand paints?</h3><p>No. By design this library stays inside its own documented colour registries and never claims brand-formula equivalence; the ΔE numbers are screen colours measured identically to every swatch page here.</p>'
        . '<h2>' . count($r1) . ' pages (batch 1)</h2><div style="display:flex;flex-wrap:wrap;gap:6px">' . $cards . '</div>'
        . '<p style="color:var(--muted);font-size:.85rem">More pages arrive batch by batch; the machine-readable twin is <a href="/data/closest.json">/data/closest.json</a>.</p>'
        . '</main>';
    $o = htmlHead('en', $title, $desc, $url, $hl, '<script type="application/ld+json">' . $ld . '</script>');
    $o .= '<body data-slug="closest-hub">' . "\n" . siteHeader('en', '') . $body . '</body>' . "\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

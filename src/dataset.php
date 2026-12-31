<?php
declare(strict_types=1);
/**
 * Color Dataset pillar —— 纯静态、无 Worker，输出到 dist/data/ + llms.txt。
 * 对标 hsklist：可下载数据集 + 每色 JSON 端点 + schema.org/Dataset（顶层字段齐全）
 * + llms.txt。数据全部来自 colors.tsv / color_relations.tsv 实算，事实非文案，绕开 SCA。
 * build.php 在末次构建时调用 dataset_generate($DIST, SITE_ORIGIN)。
 */
require_once __DIR__ . '/render.php';
require_once __DIR__ . '/../dev/store.php';

const DATA_VERSION = '1.0.0';
const DATA_LICENSE = 'https://creativecommons.org/licenses/by/4.0/';

/** 每色 name -> 元信息（status/confidence/needsReview），供「先清洗、机翻标待核」 */
function nameIndex(): array
{
    static $ix = null;
    if ($ix !== null) { return $ix; }
    $ix = [];
    foreach (store()['names'] as $r) {
        $st = $r['status'] ?? '';
        $cf = $r['confidence'] ?? '';
        // 权威：人工 reviewed，或英文标准色（W3C）canonical 且状态 ok；其余一律 needsReview
        $auth = ($st === 'reviewed')
             || (($r['lang'] ?? '') === 'en' && ($st === 'ok' || $st === 'canonical') && (string)($r['is_canonical'] ?? '') === '1');
        $ix[$r['hex']][$r['lang']][$r['name']] = ['status' => $st, 'confidence' => $cf, 'needsReview' => !$auth];
    }
    return $ix;
}

function colorJson(array $c, string $origin, array $relationsDelta, array $relIdx): array
{
    $hex = (string) $c['hex'];
    [$r, $g, $b] = hex2rgb($hex);
    $hsl = rgb2hsl($r, $g, $b); $hsv = rgb2hsv($r, $g, $b); $cmyk = rgb2cmyk($r, $g, $b);
    $pal = paletteForHex($hex);
    $s = store();
    $names = [];
    foreach (LANGS as $lg) {
        $n = $s['local'][$hex][$lg] ?? '';
        if ($n === '') { continue; }
        $meta = nameIndex()[$hex][$lg][$n] ?? ['status' => '', 'confidence' => '', 'needsReview' => true];
        $names[$lg] = ['name' => $n, 'status' => $meta['status'], 'needsReview' => $meta['needsReview']];
    }
    $rel = [];
    foreach (($relIdx[$hex] ?? []) as $rh) {
        $rel[] = ['hex' => $rh, 'delta_oklab' => $relationsDelta[$hex][$rh] ?? null, 'name' => $s['local'][$rh]['en'] ?? ''];
    }
    return [
        // R2-W1-C2（12-23 老板 v2「data 同族 JSON 合并（前端按 key 取）」）：
        // 单色记录落色系文件，@id 用 family 文件＋hex 片断锚（可解析、语义精确）。
        '@id'     => $origin . '/data/hex/' . datasetFamSlug($c) . '.json#' . $hex,
        'hex'     => strtoupper($hex),
        'rgb'     => [$r, $g, $b],
        'hsl'     => $hsl,
        'hsv'     => $hsv,
        'cmyk'    => $cmyk,
        'oklch'   => [(float) ($c['oklch_l'] ?? 0), (float) ($c['oklch_c'] ?? 0), (float) ($c['oklch_h'] ?? 0)],
        'family'  => $c['family'] ?? '',
        'lightness' => $c['lightness'] ?? '',
        'achromatic' => ($c['achromatic'] ?? '0') === '1',
        'is_w3c'  => ($c['is_w3c'] ?? '0') === '1',
        'contrast' => [
            'white' => ['ratio' => round((float) ($c['contrast_white'] ?? 0), 2), 'wcag' => $c['wcag_white'] ?? ''],
            'black' => ['ratio' => round((float) ($c['contrast_black'] ?? 0), 2), 'wcag' => $c['wcag_black'] ?? ''],
            'recommended_text' => $c['recommended_text'] ?? '',
        ],
        'schemes' => [
            'analogous' => $pal['analogous'], 'complementary' => $pal['complementary'],
            'split' => $pal['split'], 'triadic' => $pal['triadic'], 'monochromatic' => $pal['monochromatic'],
        ],
        'related' => $rel,
        'names'   => $names,
        'page'    => $s['local'][$hex]['en'] ?? '' !== '' ? $origin . '/' . rawurlencode($s['local'][$hex]['en']) : $origin,
        'license' => DATA_LICENSE,
        'version' => DATA_VERSION,
        'updated' => gmdate('Y-m-d'),
    ];
}

/** 色系 slug＝母本 family 小写；理论无空值（现扫 521 全落 9 族），空则 achromatic 兜底并计数暴露。 */
function datasetFamSlug(array $c): string
{
    $f = strtolower(trim((string) ($c['family'] ?? '')));
    return $f === '' ? 'achromatic' : $f;
}

/** 9 族名（数据现扫派生，禁硬编码名单——新族自动进面）。 */
function datasetFamilies(): array
{
    static $f = null;
    if ($f === null) {
        $f = [];
        foreach (store()['colors'] as $c) { $f[datasetFamSlug($c)] = true; }
        $f = array_keys($f); sort($f);
    }
    return $f;
}

/** 单色系合并件（＝deploy 静态文件同构；dev 动态面共用，R6.0 动态优先）。 */
function dataset_hex_bundle(string $fam, string $origin): ?string
{
    $fam = strtolower($fam);
    if (!in_array($fam, datasetFamilies(), true)) { return null; }
    $s = store();
    [$relIdx, $delta] = dataset_relmaps();
    $colors = [];
    foreach ($s['colors'] as $c) {
        if (datasetFamSlug($c) !== $fam) { continue; }
        $colors[strtolower((string) $c['hex'])] = colorJson($c, $origin, $delta, $relIdx);
    }
    return json_encode([
        '@id' => rtrim($origin, '/') . '/data/hex/' . $fam . '.json',
        'family' => $fam, 'count' => count($colors),
        'lookup' => 'colors["<6-lowercase-hex>"]',
        'license' => DATA_LICENSE, 'version' => DATA_VERSION, 'generated' => gmdate('Y-m-d'),
        'colors' => $colors,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

/** relations 双查表＝既有 dataset_relmaps()（本文件下方）单源，禁另立。 */

function dataset_generate(string $dist, string $origin): array
{
    $origin = rtrim($origin, '/');
    $s = store();
    ensureDataDir($dist . '/data');
    ensureDataDir($dist . '/data/hex');

    // relations: hex -> [rank-sorted related_hex], 及 delta 查表
    [$relIdx, $delta] = dataset_relmaps();

    $colorsOut = []; $csvRows = []; $n = 0; $byFam = [];
    $langsCsv = ['en', 'cn', 'jp', 'kr', 'tw', 'de', 'fr', 'es', 'ru', 'pt'];
    foreach ($s['colors'] as $c) {
        $rec = colorJson($c, $origin, $delta, $relIdx);
        $hex = strtolower((string) $c['hex']);
        $byFam[datasetFamSlug($c)][$hex] = $rec; // R2-W1-C2：不再 497 件单写，族内按 key 合并
        $colorsOut[] = $rec;
        $nm = [];
        foreach ($langsCsv as $lg) { $nm[$lg] = $rec['names'][$lg]['name'] ?? ''; }
        $csvRows = array_merge($csvRows, [[
            $c['hex'], $c['rgb_r'], $c['rgb_g'], $c['rgb_b'],
            $c['hsl_h'], $c['hsl_s'], $c['hsl_l'], $c['cmyk_c'], $c['cmyk_m'], $c['cmyk_y'], $c['cmyk_k'],
            $c['oklch_l'], $c['oklch_c'], $c['oklch_h'], $c['family'] ?? '', $c['lightness'] ?? '',
            $c['achromatic'] ?? '0', $c['is_w3c'] ?? '0', $c['contrast_white'] ?? '', $c['contrast_black'] ?? '',
            $c['recommended_text'] ?? '',
            $nm['en'], $nm['cn'], $nm['jp'], $nm['kr'], $nm['tw'], $nm['de'], $nm['fr'], $nm['es'], $nm['ru'], $nm['pt'],
        ]]);
        $n++;
    }

    // R2-W1-C2 合并件：9 族文件（497→9，−488 件）；与 dev dataset_hex_bundle 同构同函数级语义
    foreach ($byFam as $fam => $colors) {
        file_put_contents($dist . '/data/hex/' . $fam . '.json', json_encode([
            '@id' => $origin . '/data/hex/' . $fam . '.json',
            'family' => $fam, 'count' => count($colors),
            'lookup' => 'colors["<6-lowercase-hex>"]',
            'license' => DATA_LICENSE, 'version' => DATA_VERSION, 'generated' => gmdate('Y-m-d'),
            'colors' => $colors,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    // colors.json —— 老板 12-24 常令：机器可读端点亦带官网 source 字段
    file_put_contents($dist . '/data/colors.json',
        json_encode(['version' => DATA_VERSION, 'license' => DATA_LICENSE, 'source' => $origin . '/', 'count' => $n, 'colors' => $colorsOut],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

    // colors.csv
    $head = ['hex','rgb_r','rgb_g','rgb_b','hsl_h','hsl_s','hsl_l','cmyk_c','cmyk_m','cmyk_y','cmyk_k',
             'oklch_l','oklch_c','oklch_h','family','lightness','achromatic','is_w3c','contrast_white','contrast_black','recommended_text',
             'name_en','name_cn','name_jp','name_kr','name_tw','name_de','name_fr','name_es','name_ru','name_pt'];
    $csv = '# Analogous Colors - ' . $origin . '/ (CC BY 4.0; see /downloads/)' . "\n" . implode(',', $head) . "\n";
    foreach ($csvRows as $row) {
        $csv .= implode(',', array_map(static fn($v) => '"' . str_replace('"', '""', (string) $v) . '"', $row)) . "\n";
    }
    file_put_contents($dist . '/data/colors.csv', $csv);

    // relations.json
    file_put_contents($dist . '/data/relations.json',
        json_encode(['version' => DATA_VERSION, 'license' => DATA_LICENSE, 'source' => $origin . '/', 'metric' => 'delta_oklab', 'relations' => $relIdx],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

    // tokens.dtcg.json —— W3C DTCG 设计令牌（FAQ 8 语承诺的站级 DTCG 实物；按色系分组, en CSS 名为 token 名）
    $dtcg = ['color' => []];
    foreach ($s['colors'] as $c) {
        $en = strtolower((string) ($c['local']['en'] ?? $c['hex']));
        $tok = preg_replace('~[^a-z0-9-]+~', '-', $en);
        if ($tok === '') { continue; }
        $fam = strtolower((string) ($c['family'] ?? 'other')) ?: 'other';
        $dtcg['color'][$fam][$tok] = ['$value' => '#' . strtoupper((string) $c['hex']), '$type' => 'color'];
    }
    $dtcg['description'] = 'Analogous Colors catalog as W3C Design Tokens (DTCG). License: ' . DATA_LICENSE . '. See /data/manifest.json';
    // Q57-⑵：双署名回潮形态清除——署名唯一落点＝$meta（正统形，老板钉）；顶层 _source 撤字段，
    // 机器消费读 $meta.source（/data/ 页与 manifest 注记同口径），不再双保险。
    $dtcg = ['$meta' => ['source' => $origin . '/', 'license' => DATA_LICENSE, 'generated' => SCHEMA_BUILD_DATE]] + $dtcg;
    file_put_contents($dist . '/data/tokens.dtcg.json',
        json_encode($dtcg, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));
    @copy($dist . '/data/tokens.dtcg.json', $dist . '/files/tokens-dtcg-v1.0.json'); // downloads 卡片同址版本化副本

    // M118 D2: 站级 token 导出两格式(CSS custom properties + Tailwind config)——真实色值实体+来源注释+许可头, 确定性生成(无日期字段保证跨日 sha 稳定)
    $tokRows = [];
    foreach ($s['colors'] as $c) {
        if (($c['is_w3c'] ?? '0') !== '1') { continue; }
        $en = strtolower((string) ($s['local'][$c['hex']]['en'] ?? ''));
        $tok = preg_replace('~[^a-z0-9-]+~', '-', $en);
        if ($tok === '' || isset($tokRows[$tok])) { continue; }
        $tokRows[$tok] = ['#' . strtoupper((string) $c['hex']), $en,
            sprintf('rgb(%d, %d, %d)', ...array_map('intval', explode(',', (string) ($c['rgb'] ?? '0,0,0')))),
            sprintf('%.2f:1', (float) ($c['contrast_white'] ?? 0))];
    }
    ksort($tokRows);
    $hdr = "/* Analogous Colors — W3C standard color tokens\n"
        . " * Source: https://www.analogouscolors.com/data/ (dataset v" . DATA_VERSION . ")\n"
        . " * License: " . DATA_LICENSE . " — attribution: Analogous Colors (analogouscolors.com)\n"
        . " * Values are computed from the site catalog; contrast ratios vs #ffffff included per token.\n"
        . " */\n";
    $cssBody = $hdr . ":root {\n";
    foreach ($tokRows as $tok => $r) { $cssBody .= "  --" . $tok . ": " . $r[0] . "; /* " . $r[1] . " · " . $r[2] . " · vs #fff " . $r[3] . " */\n"; }
    $cssBody .= "}\n";
    file_put_contents($dist . '/files/tokens-v1.0.css', $cssBody);
    $twLines = [];
    foreach ($tokRows as $tok => $r) { $twLines[] = '  "' . $tok . '": "' . $r[0] . '", /* ' . $r[1] . ' */'; }
    $twBody = "// Analogous Colors — Tailwind theme colors (from https://www.analogouscolors.com/data/ v" . DATA_VERSION . ")\n"
        . "// License: " . DATA_LICENSE . " — attribution: Analogous Colors (analogouscolors.com)\n"
        . "// Drop into tailwind.config.js -> theme.extend.colors (keys ready; remove inline comments if your loader dislikes them)\n"
        . "module.exports = {\n" . implode("\n", $twLines) . "\n};\n";
    file_put_contents($dist . '/files/tokens-v1.0.tailwind.js', $twBody);


    // manifest.json
    $manifest = [
        'name' => 'Analogous Colors Dataset', 'version' => DATA_VERSION, 'license' => DATA_LICENSE,
        'generated' => gmdate('Y-m-d'), 'counts' => ['colors' => $n, 'relations_rows' => count($s['relations']), 'languages' => count(LANGS)],
        'files' => [
            'colors.json' => $origin . '/data/colors.json',
            'colors.csv'  => $origin . '/data/colors.csv',
            'relations.json' => $origin . '/data/relations.json',
            'tokens.dtcg.json' => $origin . '/data/tokens.dtcg.json',
            // R2-W1-C2：单色端点并为色系文件（12-23 v2 令「同族 JSON 合并（前端按 key 取）」）
            'hex_by_family_json' => $origin . '/data/hex/{family}.json',
            'hex_families' => array_map(static fn($f) => $origin . '/data/hex/' . $f . '.json', datasetFamilies()),
            'hex_lookup' => 'colors["<6-lowercase-hex>"] — lowercase hex key inside the family file',
        ],
        'fields' => [
            'hex/rgb/hsl/hsv/cmyk/oklch' => '标准色彩空间',
            'family/lightness/achromatic/is_w3c' => '分类与 W3C 标记',
            'contrast.{white,black}.{ratio,wcag}/recommended_text' => 'WCAG 对比',
            'schemes.{analogous,complementary,split,triadic,monochromatic}' => 'OKLCH 感知空间实算配色',
            'related[].delta_oklab' => 'OKLab 最近邻距离',
            'names.{lang}.{name,status,needsReview}' => '多语色名（needsReview=true 为机翻/未核，勿当权威）',
        ],
    ];
    file_put_contents($dist . '/data/manifest.json',
        json_encode($manifest, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

    // llms.txt / llms-full.txt
    $llms = llms_txt($origin, $n);
    file_put_contents($dist . '/llms.txt', $llms['short']);
    file_put_contents($dist . '/llms-full.txt', $llms['full']);

    // /data/ landing page
    file_put_contents($dist . '/data/index.html', dataset_page($origin, $n, count($s['relations'])));
    // 面建设批三：data 面轻量版；丙案v2 钉档＝只留面出烤（七语整语收，动态轨兜底）
    require_once __DIR__ . '/ds_lang.php';
    require_once __DIR__ . '/pages.php';
    foreach (array_intersect(['cn', 'tw', 'kr', 'de', 'es', 'fr', 'pt', 'it', 'ru', 'id'], BAKE_KEEP) as $dl) {
        $html = renderDataLocal($dl, $origin, $n, count($s['relations']));
        if ($html !== '') {
            $dir = $dist . '/' . $dl . '/data';
            if (!is_dir($dir)) { mkdir($dir, 0777, true); }
            file_put_contents($dir . '/index.html', $html);
        }
    }

    return ['colors' => $n, 'bytes_json' => strlen((string) file_get_contents($dist . '/data/colors.json'))];
}

function ensureDataDir(string $d): void
{
    if (!is_dir($d) && !mkdir($d, 0777, true) && !is_dir($d)) { throw new RuntimeException("mkdir fail: $d"); }
}

/** 关系图索引（hex->rank->related + delta 查表），进程内缓存，build 与 dev 共用 */
function dataset_relmaps(): array
{
    static $m = null;
    if ($m !== null) { return $m; }
    $relIdx = []; $delta = [];
    foreach (store()['relations'] as $r) {
        $relIdx[$r['hex']][(int) $r['rank']] = $r['related_hex'];
        $delta[$r['hex']][$r['related_hex']] = (float) ($r['delta_oklab'] ?? 0);
    }
    foreach ($relIdx as &$x) { ksort($x); }
    unset($x);
    return $m = [$relIdx, $delta];
}

/** 单色即时 JSON 端点已并入色系文件（R2-W1-C2），dev 旧 URL 走 301；原 dataset_color_json 死件删除 */

function llms_txt(string $origin, int $n): array
{
    $short = "# Analogous Colors\n"
        . "> Free, no-signup color reference and dataset. Every color has computed analogous/complementary/split/triadic/monochromatic schemes (OKLCH), WCAG contrast, HEX/RGB/HSL/CMYK, perceptual neighbors, and multilingual names.\n\n"
        . "## Tools (free, no signup, in-browser)\n"
        . "- [Analogous Color Generator]({$origin}/analogous/): hex in → analogous/complementary/split/triadic/tetradic/mono schemes + CSS/Tailwind/Figma (W3C DTCG) export (en/de/es/fr/pt-BR/ja/zh-CN/zh-TW).\n"
        . "- [Safe Analogous Generator]({$origin}/safe-analogous/): brand color locked 1:1 + accessible variant with WCAG + color-blind ΔE verdicts per pair; DTCG light/dark export.\n"
        . "- [Contrast Checker]({$origin}/contrast/): WCAG 2.2 AA/AAA + APCA Lc (draft metric, reference only; legal basis = WCAG/EN 301 549).\n"
        . "- [Color-blindness Checker]({$origin}/color-blindness/): protan/deutan/tritan/achroma simulation + confusable-pair flags.\n"
        . "- [Accessibility Checker (audit)]({$origin}/accessibility-checker/): full-palette contrast matrix + downloadable JSON report + embeddable badge (measurement, not certification).\n"
        . "- [Accessibility Statement Generator]({$origin}/accessibility-statement/): DE (BFSG) / EN / ES (Ley 11/2023, OADIS) / FR (RGAA) / PT-BR (LBI, e-MAG) / JA (方針, JIS) / ZH-CN (《无障碍环境建设法》, GB/T 37668) / ZH-TW (generic self-assessment; verify local regulations before publishing) — self-assessment drafts, never a conformity stamp.\n"
        . "- [My Palettes]({$origin}/my-palettes/): palettes you save stay in this browser only (localStorage; no account, no upload, no tracking) — export all as JSON, CSS variables, or CSV.\n"
        . "- [Closest Color]({$origin}/closest-color-to/) — ΔE-ranked substitution pages per colour · [Color Converter]({$origin}/color-converter/) · [Find a Color]({$origin}/color-name-finder/) · [CVD Simulator]({$origin}/cvd-viewer/).\n\n"
        . "## Content hubs\n"
        . "- [What colors go with X]({$origin}/colors-that-go-with/): 140+ named-color pairing guides with computed matrices.\n"
        . "- [Flag colors]({$origin}/flags/): approximate constituent colors, per-color provenance (SVG-sampled vs published common values), verification status table; no flag has one binding screen value.\n"
        . "- Chinese Traditional Colors — " . (defined('TRAD') ? count(TRAD) : 415) . " entries ({$origin}/cn/traditional-colors/): PD-classic citations; hex values are modern site approximations marked needsReview. Same registry mirrored with zh-TW names ({$origin}/tw/traditional-colors/) and Japanese names ({$origin}/jp/traditional-colors/).\n"
        . "- Korean Traditional Colors (MMCA 1992) — " . (function_exists('koreanColorsMmca') ? count(koreanColorsMmca()) : 90) . " entries + Seoul-city official palettes ({$origin}/kr/traditional-colors/): Newhall-renotation sRGB conversions recomputed on-site (grade-B estimates, labelled per entry); one name with two MMCA shades is shown side by side, not merged.\n"
        . "- Color Guides — " . (defined('GUIDES') ? count(GUIDES) : 31) . " long-form pages ({$origin}/guides/), with independently written or transedited mirrors in zh-CN ({$origin}/cn/guides/), ja ({$origin}/jp/guides/), ko ({$origin}/kr/guides/) and zh-TW ({$origin}/tw/guides/); every number inside is computed by this site's engine at build time.\n"
        . "- RAL Classic — 206 shades reconciled (two-source rule, disputed shades excluded ({$origin}/ral-classic/): codes, German/English names, approximate sRGB; nearest-web-color pairing only within ΔE≤6/100, disputed shades excluded; RAL® is a registered trademark of RAL gGmbH, this list is unaffiliated.\n\n"
        . "## Dataset (machine-readable)\n"
        . "- [Dataset landing & schema]({$origin}/data/)\n"
        . "- [colors.json]({$origin}/data/colors.json): {$n} colors with full fields.\n"
        . "- [colors.csv]({$origin}/data/colors.csv): flat table. Line 1 is a `#` attribution comment, the column header is line 2 — parse with pandas comment='#' or skiprows=1 (Excel: import wizard, skip row 1).\n"
        . "- [relations.json]({$origin}/data/relations.json): OKLab nearest-neighbor graph.\n"
        . "- [manifest.json]({$origin}/data/manifest.json): fields, license, version.\n"
        . "- [closest.json]({$origin}/data/closest.json): for every curated colour in this registry, the nearest alternatives ranked by CIE76 (D65) with tier labels — on-screen substitutions, not paint-brand matches.\n"
        . "- [tokens.dtcg.json]({$origin}/data/tokens.dtcg.json): the whole catalog as W3C DTCG design tokens, grouped by color family (\$value/\$type) — import into Figma Tokens Studio / Style Dictionary.\n"
        . "- [Downloads hub]({$origin}/downloads/): versioned files (CSV/JSON/ZIP/XLSX) with per-file SHA-256.\n"
        . "- Per-family color JSON: {$origin}/data/hex/{family}.json  (families: " . implode(', ', datasetFamilies()) . "; a single color = lowercase-hex key inside colors, e.g. {$origin}/data/hex/blue.json -> colors[\"0000ff\"])\n"
        . "- Flag endpoints: {$origin}/data/flags/{iso2}.json (approximate values + sources; CC BY 4.0 display, sampled from MIT flag-icons)\n"
        . "- [Agent Skill]({$origin}/SKILL.md): how to consume this dataset.\n"
        . "- [Agent Skills discovery]({$origin}/.well-known/agent-skills/index.json): machine-readable skill index (draft v0.2.0) pointing to {$origin}/.well-known/agent-skills/color-lookup/SKILL.md — competitors ship none of this.\n"
        . "- [Color-pair statistics]({$origin}/data/color-pair-stats/): WCAG pass rates + CVD confusion rates, computed here with a fixed seed — reproducible, cite the URL.\n\n"
        . "## Evidence & transparency\n"
        . "- [Free-to-use comparison]({$origin}/better/): wall-by-wall comparison — every competitor claim is a verbatim quote from that company's own page, with URL, check date (2026-12-22) and acquisition tier ([direct] vs [indexed · half credit]); free tools are stated free; unverifiable claims are refused, listed, and not used. zh-CN mirror: {$origin}/cn/better/\n"
        . "- [Contrast self-audit report]({$origin}/audit-report/): dated, exportable measurement — self-audit, not a certificate.\n\n"
        . "## Machine-readable mirrors\n"
        . "- Markdown companions: every English page has a plain-text twin at the same path plus `.md` (e.g. {$origin}/blue.md, {$origin}/guides/analogous-color-scheme.md, {$origin}/index.md). Each file starts with one `Source:` line carrying the canonical URL and the license.\n"
        . "- Structured data: {$origin}/data/colors.json, {$origin}/data/relations.json, {$origin}/data/tokens.dtcg.json, {$origin}/data/manifest.json — all carry a `source` field pointing at {$origin}/.\n"
        . "- /_sources: no separate source tree is needed — each page's numbers are reproducible from the dataset endpoints above plus the formulas named on the page (WCAG 2.2 relative luminance, OKLab/OKLCH as published by Björn Ottosson, Machado 2009 CVD matrices).\n\n"
        . "## Reference\n"
        . "- [Colors table]({$origin}/colors/)\n"
        . "- License: " . DATA_LICENSE . " (CC BY 4.0, attribution requested)\n";
    $full = $short . "\n## Field reference\n"
        . "Each color entry (keyed by lowercase hex inside the family files): hex, rgb[3], hsl[3], hsv[3], cmyk[4], oklch[3], family, lightness, achromatic, is_w3c, contrast.white/black {ratio,wcag}, contrast.recommended_text, schemes {analogous, complementary, split, triadic, monochromatic}, related[] {hex, delta_oklab, name}, names {lang: {name, status, needsReview}}.\n"
        . "Color spaces are standard; schemes are computed in OKLCH (perceptually uniform); when a color is achromatic, analogous falls back to a lightness ramp. names[].needsReview=true means machine-translated / unverified — do not cite as authoritative.\n";
    return ['short' => $short, 'full' => $full];
}

function dataset_page(string $origin, int $n, int $relRows, string $lang = 'en'): string
{
    $desc = "An open, machine-readable dataset of {$n} curated colors: full conversions (HEX/RGB/HSL/HSV/CMYK/OKLCH), WCAG contrast, computed harmony schemes, a perceptual OKLab neighbor graph ({$relRows} relations), and multilingual color names.";
    $hreflang = hubAltBlock('en', 'data/'); // Q58-④B：en 面反宣 locale（cn/tw/kr 已宣 en，此前单向 9 对之 3）
    $ds = [
        '@type' => 'Dataset',
        'name' => 'Analogous Colors Dataset',
        'description' => $desc,
        'url' => $origin . '/data/',
        'creator' => ['@id' => rtrim($origin, '/') . '/#org'],
        'license' => DATA_LICENSE,
        'version' => DATA_VERSION,
        'dateModified' => gmdate('Y-m-d'),
        'variableMeasured' => ['HEX', 'RGB', 'HSL', 'CMYK', 'OKLCH', 'WCAG contrast', 'analogous colors', 'complementary colors', 'triadic colors'],
        'distribution' => [
            ['@type' => 'DataDownload', 'name' => 'colors.json', 'encodingFormat' => 'application/json', 'contentUrl' => $origin . '/data/colors.json'],
            ['@type' => 'DataDownload', 'name' => 'colors.csv',  'encodingFormat' => 'text/csv', 'description' => 'Flat table. Line 1 is a # attribution comment; the column header is line 2. Parse with comment=# or skiprows=1 (pandas), or skip row 1 in the Excel import wizard.', 'contentUrl' => $origin . '/data/colors.csv'], // Q57-⑴：制式消费端注明（机读形）
            ['@type' => 'DataDownload', 'name' => 'relations.json', 'encodingFormat' => 'application/json', 'contentUrl' => $origin . '/data/relations.json'],
            ['@type' => 'DataDownload', 'name' => 'tokens.dtcg.json', 'encodingFormat' => 'application/json', 'contentUrl' => $origin . '/data/tokens.dtcg.json'],
            ['@type' => 'DataDownload', 'name' => 'manifest.json', 'encodingFormat' => 'application/json', 'contentUrl' => $origin . '/data/manifest.json'],
        ],
    ];
    $jsonld = entityGraphJsonld($origin, [$ds]);
    $o = htmlHead('en', 'Analogous Colors — Open Color Dataset', $desc, $origin . '/data/', $hreflang, $jsonld, '', false);
    $o .= '<body data-slug="data">' . "\n" . siteHeader('en', 'data/') . '<main id="main" class="wrap">' . "\n"
        . '<h1>Analogous Colors Dataset</h1>' . "\n"
        . '<p class="lead">' . h($desc) . '</p>' . "\n"
        . '<h2>For agents</h2>' . "\n"
        . '<p>The machine-readable contract for AI agents lives at <a href="/.well-known/agent-skills/index.json"><code>/.well-known/agent-skills/index.json</code></a> — an Agent Skills discovery index (draft discovery spec v0.2.0) pointing to <a href="/.well-known/agent-skills/color-lookup/SKILL.md"><code>SKILL.md</code></a>, which lists every static endpoint with formats and honest limits (no API keys, no rate limits, no server-side API — all computation is in the dataset files or the browser). A plain copy is at <a href="/SKILL.md">/SKILL.md</a>; a plain-text overview at <a href="/llms.txt">/llms.txt</a>.</p>' . "\n"
        . authorByline($origin, $lang)
        /* M402⑤裁：'Why this dataset' 段＝端点列表散文复述零增量——删（总管裁单 12-24） */
        . '<h2>Download / endpoints</h2>' . "\n"
        . '<ul>'
        . '<li><a href="' . '/data/colors.json">colors.json</a> — all ' . $n . ' colors, full fields.</li>'
        . '<li><a href="' . '/data/colors.csv">colors.csv</a> — flat table.</li>'
        . '<li><a href="' . '/data/relations.json">relations.json</a> — OKLab nearest-neighbor graph.</li>'
        . '<li><a href="' . '/data/manifest.json">manifest.json</a> — fields, license, version.</li>'
        . '<li><a href="' . '/data/tokens.dtcg.json">tokens.dtcg.json</a> — the catalog as W3C DTCG design tokens, grouped by color family.</li>'
        . '<li>Per-family color JSON: <code>' . '/data/hex/<em>family</em>.json</code> — families: ' . h(implode(', ', datasetFamilies())) . '; a single color is the lowercase-hex key inside <code>colors</code>, e.g. <a href="' . '/data/hex/blue.json">/data/hex/blue.json</a> → <code>colors["0000ff"]</code></li>'
        . '<li>Flag endpoints: <code>' . '/data/flags/<em>iso2</em>.json</code> — approximations with per-color provenance; hub: <a href="' . '/flags/">/flags/</a></li>'
        . '<li><a href="' . '/data/color-pair-stats/">Color-pair statistics</a> — WCAG pass rates + CVD confusion rates, computed here with a fixed seed (raw: <a href="' . '/data/color-pair-stats.json">pair_stats.json</a>).</li>'
        . '<li>Human hubs feeding these files: <a href="' . '/colors-that-go-with/">color pairing guides</a> · <a href="' . '/cn/traditional-colors/">Chinese Traditional Colors (zh)</a></li>'
        . '</ul>' . "\n"
        . '<h2>License &amp; citation</h2>' . "\n"
        . '<p>Released under <a href="' . h(DATA_LICENSE) . '">CC BY 4.0</a>. Please cite <em>Analogous Colors (analogouscolors.com)</em>. Multilingual names marked <code>needsReview</code> are machine-translated and not authoritative.</p>' . "\n"
        . '<p><a href="' . '/llms.txt">llms.txt</a> · <a href="' . '/llms-full.txt">llms-full.txt</a> for AI agents.</p>' . "\n"
        . '</main>' . "\n" . siteFooter('en') . "</body>\n</html>\n";
    return $o;
}

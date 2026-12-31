<?php
declare(strict_types=1);
/**
 * /flags/ + /flags/<code>/ —— 实体配色库第一柱：国旗构成色（料10 方法落地）。
 * 数据 = data/flags.json（tools/gen_flags_data.js 从 flag-icons@7.3.0 SVG 确定性解析 + 料10 权威常见值合并，
 * 每色标注来源 sampled/seed）。页面最少字段（料10③，缺项 noindex）：
 * 构成色+近似声明 / 官方数值标准列 / PD 象征含义 / WCAG+APCA 矩阵(自算) / 色盲 ΔE 矩阵(自算) /
 * 下载(CSS/Tailwind/JSON, 按许可) / 同色族内链 / 真实 lastmod。
 * 红线：一律「近似取样，非官方唯一值」（US 为范本：多套官方互斥）；不复现旗图/国徽；Pantone 名仅描述性引用。
 */
require_once __DIR__ . '/render.php';
require_once __DIR__ . '/lib/color.php';
require_once __DIR__ . '/lib/apca.php';
require_once __DIR__ . '/lib/cvd.php';

function flagsData(): array
{
    static $cache = null;
    if ($cache === null) {
        $cache = json_decode((string)file_get_contents(dirname(__DIR__) . '/data/flags.json'), true) ?: ['meta' => [], 'flags' => []];
    }
    return $cache;
}
function flagld(array $d): string
{
    return '<script type="application/ld+json">' . json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}

/** PD/fact symbolism notes — site's own wording, public-domain facts; no competitor copy. (M142: en-first 红线自查回改, zh 稿只留数据层) */
const FLAG_MEANINGS = [
    'ir' => 'Green-white-red predates the republic: adopted as the national tricolor after the 1906 constitutional revolution with the Lion and Sun at its center. The 1980 statute kept the bands, replaced the emblem with four crescents and a central stroke (design competition won by Hamid Nadimi), and added 22 Allahu Akbar repetitions along the inner edges — encoding 22 Bahman 1357 (11 Feb 1979). The law fixes geometry, not color values; the hexes shown are approximations. The flag is never flown at half-mast because it bears the name of God.',
    'us' => 'Thirteen stripes for the founding states; white stars grew with statehood (50 today). Law assigns no color meanings — the common traditional reading is red = valor, white = purity, blue = justice.',
    'gb' => 'The Union Jack combines the patron crosses of England (St George), Scotland (St Andrew’s saltire) and Ireland (St Patrick’s saltire); the current form dates from 1801.',
    'fr' => 'The tricolor joins the red-and-white of Paris (1789) with royal blue; the constitution specifies only “the blue, white, red tricolor”, with no exact color values.',
    'de' => 'Black-red-gold traces to the 19th-century student movement and the 1848 Frankfurt Parliament, symbolizing unity and freedom; the Basic Law describes only the sequence.',
    'it' => 'Green-white-red in use since the Cispadane Republic of 1797, from Milan civic-guard uniforms; the constitution fixes the three colors but no binding values.',
    'es' => 'The red-yellow-red bands date to the 1785 naval ensign, the yellow band double width; the plain triband is the copyright-free state pattern, the charged version governed separately.',
    'jp' => 'The red sun disc on white (Hinomaru) stems from centuries of sun imagery; the 1999 National Flag and Anthem Act names it Nisshōki but fixes no precise red.',
    'cn' => 'The red field symbolizes revolution; the Flag Law prescribes the five stars and their geometry — one large star for the Party, four smaller for the great unity of the people — and bars altering field or stars.',
    'ru' => 'White-blue-red rose with 17th-century trade flags and spread under Peter the Great; re-adopted in 1991 — official sources give color order, not binding screen values.',
    'nl' => 'Among the oldest surviving horizontal tricolors (17th century; orange gave way to red in princely flags); the constitution fixes the sequence, reference colors published by government in 2021.',
    'in' => 'Saffron for courage and sacrifice, white for peace and truth, green for faith and prosperity; the central blue Ashoka Chakra, from the Lion Capital at Sarnath, signals ceaseless motion (official flag code).',
    'br' => 'Green and yellow echo imperial-household traditions; the blue celestial globe carries 27 white stars for the states and federal district, and the band reads “Ordem e Progresso”, a positivist motto.',
    'ca' => 'An eleven-point maple leaf between red bars; red was proclaimed a national color by royal declaration in 1945, and the current flag was adopted in 1965.',
    'kr' => 'White for purity and unity; the central red-blue taegeuk and four corner trigrams stand for heaven, fire, water and thunder — official guides give color ranges, not a single value.',
    'au' => 'A blue ensign: the Union Jack in the canton, the seven-pointed Commonwealth Star for the states and territories, the Southern Cross on the fly marking the geography.',
    'eu' => 'Twelve gold stars in a circle on blue, designed by the Council of Europe in 1955 and used by the Communities since 1986; twelve symbolises completeness and unity, not membership.',
    'se' => 'The blue shield-with-cross of yellow reaches back to medieval Scanian traditions; current proportions were set in 1906.',
    'no' => 'A red field with a white-fimbriated blue Nordic cross fuses union-era motifs; fixed in 1821 and since a national symbol.',
    'dk' => 'Legend has the Dannebrog falling from the sky in 1219 — among the oldest state-flag designs still in continuous use in Europe (traditional account).',
    'fi' => 'The blue cross on white stands for lakes and sky; the palette was set during the Finnish national awakening of the 1880s.',
    'is' => 'The red Nordic cross fimbriated in white on blue was legislated in 1915 and made state flag when the republic was founded in 1944.',
    'pl' => 'White and red come from the Piast dynasty coat of arms; declared national colors in 1919.',
    'sk' => 'White-blue-red bands with the double-cross shield at the hoist — a state emblem named in the constitution — adopted in 1992 alongside the split from the Czech lands.',
    'cz' => 'White-red Bohemian colors with a blue triangle, established for Czechoslovakia in 1920 and extended with the triangle in 1960.',
    'at' => 'The red-white-red bands descend from the Babenberg arms, in use since the 13th century.',
    'ch' => 'The equilateral white cross on red was fixed as the national flag by federal law in 1889.',
    'be' => 'Black-yellow-red verticals taken from the 1830 Brabant revolutionary colors; written into the 1831 constitution.',
    'pt' => 'Green and red with the armillary sphere and shield, proclaimed after the 1910 revolution and set as the republican flag by the 1911 constitution.',
    'gr' => 'Blue-and-white stripes with a canton cross since the early 19th century; the equation of nine stripes with the motto’s syllables is one folk reading among several.',
    'ro' => 'Blue-yellow-red verticals from 19th-century Danubian-principality military flags; the communist emblem was dropped after the 1989 revolution.',
    'bg' => 'The white-green-red horizontal took shape in the principality era of 1878; emblem elements were removed after 1990.',
    'hu' => 'Red-white-green ties to the 1848 revolutionary tradition; the current emblem-free form dates from 1957.',
    'ee' => 'Blue-black-white stems from an 1880s student corps flag at the University of Tartu; restored as the national flag in 1990.',
    'lv' => 'The deep-red/white/deep-red “legendary carmine” pattern appears in medieval chronicles; back in use from 1990.',
    'lt' => 'Yellow-green-red national colors fixed at independence in 1918, restored 1988, with exact specifications legislated in 2004.',
    'ua' => 'Blue over gold comes from medieval Galicia-Volhynia heraldry and 19th-century national movements; re-adopted in 1991.',
    'vn' => 'The gold star on red, in use since 1945 and nationwide from 1976; the five points officially stand for workers, peasants, soldiers, intellectuals and youth.',
    'id' => 'Red and white have been tied to Java for centuries; confirmed as the national flag at the 1945 independence proclamation.',
    'sg' => 'Red for universal brotherhood, white for purity; the crescent stands for a young nation and the five stars for democracy, peace, progress, justice and equality, per official guidance — fixed with self-government in 1959.',
    'ie' => 'The green-white-orange vertical tricolor was first flown at the 1916 Easter Rising and formally confirmed by the 1937 constitution.',
];

/** FIX-1（Q53 回线 · 12-24 终判单）：/flags/ 为 en-only 面，note 母本 40 条中文＝可见层整段未译（质检员逮 120 处）。
 *  本表为逐国英文镜像（忠实压缩口径，出处锚点原样保留）；母本 zh note 不动（数据层/cn 面用）。
 *  渲染取 FLAG_NOTES_EN[$code]；缺项回落通用句，绝不回吐中文。 */
const FLAG_NOTES_EN = [
    'us' => 'The federal cloth spec (DDD-F-416F Cable colors) has no exact screen conversion; government guides publish several mutually inconsistent Pantone/hex sets (DoS ECA: #B31942/#0A3161; a second DoS guide: #BF0D3E/#041E42; a Vietnam-era CIELAB conversion: #B22234/#3C3B6E; Texas law names PMS 193/281) — every screen value here is an approximation.',
    'gb' => 'Government documents cite Pantone 280/186 as descriptive references (Pantone names are trademarks, used here descriptively only).',
    'fr' => 'The law fixes only the “blue, white, red” tricolor, no values; the flag-icons sample (#000091/#ED2939, 2020 revision) coexists with the common pair (#002395/#ED2939) — a textbook case of no single official screen value.',
    'de' => 'The official “black-red-gold” carries no exact values; common readings vary by era and vendor (flag-icons uses #000001 for black and CSS red #FF0000, alongside the conventional #DD0000/#FFCE00).',
    'it' => 'The government DPCM gives Pantone references — check the current edition before citing.',
    'es' => 'Official color specs exist; the flag-icons file is the charged state flag (the detail colors listed are the emblem’s), while the plain state flag carries the red-yellow-red triband.',
    'jp' => 'The 1999 National Flag Act fixes no precise values; JIS conventions and common renderings coexist — this red is a sampled approximation.',
    'cn' => 'The national standard does define flag colors (GB 4007 star-layout template plus cloth color-card ranges 28C/30C/Y30C); field and stars are legally protected against alteration. The sampled red #EE1C25 coexists with the common conversion #DE2910 — both approximations.',
    'ru' => 'Standard color descriptions (white-blue-red) exist; consult the current official document before citing.',
    'nl' => 'Red-white-blue confirmed by 1937 royal decree; 1949 navy and 1958 NEN parameters give chromaticity values (RGB 169,31,50 / 255,255,255 / 30,71,133, as relayed in the Ministry of Defence protocol annex) that coexist — and conflict — with the common #AE1C28/#21468B: another documented “no single screen value” case.',
    'in' => 'The Flag Code defines color ranges and the Ashoka Chakra design; the design is regulated for use.',
    'br' => 'Decrees describe the four colors green-yellow-blue-white; the version carrying the motto band has separate rules.',
    'ca' => 'The official approximation for maple-leaf red is PMS 032 (no single hex screen value); values shown are common renderings.',
    'kr' => 'The official Taegeukgi production guide gives color ranges (CIE/Munsell); screen values are approximate conversions.',
    'au' => 'The government publishes Pantone references (dark blue ≈ 279C, red ≈ 186C — trademark names cited descriptively).',
    'eu' => 'The Council of Europe specifies PANTONE 300 with a “100”-series description (trademarks cited descriptively); the twelve-star arrangement is regulated.',
    'se' => 'Blue field with a yellow Nordic cross; no single official screen value is published — values here are SVG-sampled approximations, defer to official texts.',
    'no' => 'Red field with a white-fimbriated blue cross, basic form fixed in 1821; official specs describe cloth/color-card ranges, so screen values are approximate.',
    'dk' => 'The Dannebrog — red with a white cross, among the oldest continuously used state flag designs — has no binding single screen value.',
    'fi' => 'White field with a blue cross; the blue was historically defined through Munsell/Pantone references — screen values approximate.',
    'is' => 'Blue with a white-fimbriated red cross, legislated in 1915 and made state flag in 1944; the act carries color-sample descriptions (values here still marked approximate).',
    'pl' => 'White and red descend from the Piast coat of arms, declared the national flag in 1919; official samples exist — screen values approximate.',
    'sk' => 'White-blue-red bands with the hoist double-cross shield (a constitutional emblem since 1992); the emblem is legally protected — this registry parses only the bands.',
    'cz' => 'White-red bands with a blue triangle (1920, triangle added 1960); colors are defined by law — the seeded pair is the legally stated common value (the small blue wedge is easy to miss when parsing SVG, hence seeded).',
    'at' => 'Red-white-red bands, a public-domain pattern descending from medieval Babenberg arms; no binding screen values.',
    'ch' => 'Equilateral white cross on red, fixed by federal law in 1889; the cross inherits its fill through grouped SVG paths (parser-prone) — seeded with the common public value.',
    'be' => 'Black-yellow-red verticals date to the 1831 constitution; reference RGB values were published by the government in the 2010s (seeded; screen values remain approximate).',
    'pt' => 'Green and red with the armillary sphere and shield (republican since 1911); seeded values are published government approximations; emblem elements are regulated — colors are listed here, never reproduced.',
    'gr' => 'Nine blue-white stripes with a canton cross, in use since the early 19th century; historical blues exist in several versions — the screen value is an approximation.',
    'ro' => 'Blue-yellow-red verticals from 19th-century Danubian military flags, the communist emblem dropped after 1989; nearly identical to Chad’s flag (a well-known fact); the seeded RGB is the value carried in law.',
    'bg' => 'White-green-red horizontals took shape in the principality era after 1878, emblems removed after 1990; current law defines the colors.',
    'hu' => 'Red-white-green horizontals tie to the 1848 revolutionary tradition; the emblem-free form dates from 1957 — interpretations of the national colors remain plural.',
    'ee' => 'Blue-black-white stems from an 1880s University of Tartu student corps flag, restored as the national flag in 1990; colors defined by law.',
    'lv' => 'The deep “legendary carmine” 2:1:2 pattern appears in medieval chronicles; back in use from 1990; official values are published.',
    'lt' => 'Yellow-green-red fixed at 1918 independence and restored 1988, with exact specifications legislated in 2004 (the Pantone annex is part of the statute — trademark names cited descriptively).',
    'ua' => 'Blue over gold comes from 19th-century national movements, re-adopted in 1991; official definitions follow current texts (not re-verified here; the seeded pair is the common legislative value).',
    'vn' => 'Gold star on red, in use since 1945 and nationwide from 1976; the star is a small element, seeded with the legislative common yellow.',
    'id' => 'Red over white was confirmed at the 1945 proclamation; sharing its color sequence with Monaco (different proportions) is a well-known fact.',
    'sg' => 'Red and white with crescent and five stars, dating to the 1959 self-government flag; official guidance fixes the symbolism (crescent = a young nation, stars = five ideals).',
    'ie' => 'Green-white-orange was first flown at the 1916 Easter Rising and confirmed by the 1937 constitution; the orange inherits its fill through grouped SVG paths — seeded with published common values.',
];

function flagCssSnippet(array $colors): string
{
    $lines = [];
    foreach ($colors as $i => $c) { $lines[] = '  --flag-' . ($i + 1) . ': ' . $c['hex'] . ';'; }
    // M423（同族扫雷）：原串全单引号字面 \n——页显靠 236 行 str_replace 拐杖遮；根治后拐杖拆
    return ":root {\n" . implode("\n", $lines) . "\n}";
}

// R2-W1-D（12-23 老板 v2「薄页并入主面+301」）：国家面并入 /flags/ 页内锚，
// 本函数从此产出锚点 URL（卡链/schema 同形）；旧 /flags/<code>/ 由 build 出 301。
function flagPageUrl(string $code): string { return SITE_ORIGIN . '/flags/#' . $code; }

/** 同色族：与给定色集 RGB 距<24 即算共用（确定性、可复验）。 */
function flagRelations(string $code, array $flags, string $selfHexes): array
{
    $mine = array_map(fn($c) => $c['hex'], $flags[$code]['primary']);
    $rel = [];
    foreach ($flags as $other => $f) {
        if ($other === $code) { continue; }
        $shared = [];
        foreach ($f['primary'] as $c2) {
            foreach ($mine as $m) { if (rgbClose($m, $c2['hex'])) { $shared[] = $c2['hex']; } }
        }
        if ($shared) { $rel[$other] = count($shared); }
    }
    arsort($rel);
    return $rel;
}
function rgbClose(string $a, string $b): bool
{
    $x = hex2rgb($a); $y = hex2rgb($b);
    return sqrt(($x[0] - $y[0]) ** 2 + ($x[1] - $y[1]) ** 2 + ($x[2] - $y[2]) ** 2) < 24;
}

function renderFlagSection(string $code): string
{
    $d = flagsData(); $meta = $d['meta']; $f = $d['flags'][$code] ?? null;
    if (!$f) { return ''; }
    $colors = $f['primary'];
    $hexes = array_map(fn($c) => $c['hex'], $colors);
    $name = h($f['zh']); $en = h($f['en']);
    $title = $f['en'] . ' flag colors — approx. HEX, sources & matrices';
    $desc = "The constituent colors of the flag of {$f['en']} with approximate HEX values sampled from open SVG sources (flag-icons, MIT), plus WCAG/APCA contrast and color-blind ΔE matrices. No flag has a single binding on-screen color — values are approximations with provenance.";
    $url = flagPageUrl($code);
    $lastmod = $meta['retrieved'];

    // 矩阵（自算）
    $cw = 140;
    $mx = '<table class="fx-mx"><tr><th></th>' . implode('', array_map(fn($hx) => "<th><span class=\"dot\" style=\"background:$hx\"></span>$hx</th>", $hexes)) . '</tr>';
    foreach ($hexes as $i => $a) {
        $mx .= "<tr><th><span class=\"dot\" style=\"background:$a\"></span>$a</th>";
        foreach ($hexes as $j => $b) {
            if ($i === $j) { $mx .= '<td>—</td>'; continue; }
            $r = contrastRatio($a, $b); $lv = wcagLevel($r); $lc = apca_contrast($a, $b);
            $cls = $lv === 'AAA' ? 'g3' : ($lv === 'AA' ? 'g2' : ($lv === 'AA-large' ? 'g1' : 'gf'));
            $mx .= "<td class=\"$cls\" title=\"APCA Lc " . htmlspecialchars((string) $lc, ENT_QUOTES) . "\">$r $lv</td>";
        }
        $mx .= '</tr>';
    }
    $mx .= '</table>';

    $cvdTypes = ['protanopia', 'deuteranopia', 'tritanopia'];
    $cxd = '<table class="fx-mx"><tr><th></th>' . implode('', array_map(fn($hx) => "<th>$hx</th>", $hexes)) . '</tr>';
    foreach ($hexes as $i => $a) {
        foreach ($cvdTypes as $t) {
            $cxd .= "<tr><th>$a · " . h(ucfirst(substr($t, 0, 8))) . '</th>';
            foreach ($hexes as $j => $b) {
                if ($i === $j) { $cxd .= '<td>—</td>'; continue; }
                $de = cvd_deltaE($a, $b, $t);
                $cxd .= '<td class="' . ($de !== null && $de < 12 ? 'gf' : 'g2') . '">' . ($de === null ? '—' : round($de, 1)) . '</td>';
            }
            $cxd .= '</tr>';
        }
    }
    $cxd .= '</table>';

    $chips = '';
    foreach ($colors as $c) {
        $sim = '<span class="fx-sim">' . implode(' ', array_map(fn($t) => '<span class="dot" title="' . h($t) . '" style="background:' . (cvd_simulate($c['hex'], $t) ?: '#888') . '"></span>', $cvdTypes)) . '</span>';
        $chips .= '<div class="fx-chip" style="background:' . h($c['hex']) . ';color:#' . bestTextOn($c['hex']) . '"><b>' . h($c['hex']) . '</b><small>' . h($c['src']) . '</small>' . $sim . '</div>';
    }
    $detailChips = '';
    foreach ($f['detail'] as $c) { $detailChips .= '<span class="fx-mini" style="background:' . h($c['hex']) . '" title="' . h($c['hex']) . ' · ' . h($c['role']) . '"></span> '; }

    $rel = flagRelations($code, $d['flags'], '');
    $relHtml = '';
    foreach (array_keys($rel) as $o) {
        $relHtml .= '<a href="' . h('/flags/#' . $o) . '">' . h($d['flags'][$o]['en']) . '</a> ';
    }

    $css = flagCssSnippet($colors);
    $jsonBlob = json_encode(['code' => $code, 'name' => ['en' => $f['en'], 'zh' => '(local-script name available in the downloadable dataset)'], 'approx' => true, 'source' => $meta['source'] . '@' . $meta['version'], 'retrieved' => $lastmod, 'colors' => $colors], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); // FIX-1：页内预览不再吐中文值，下载件仍含 zh 字段

    $schema = [
        '@context' => 'https://schema.org', '@type' => 'Dataset',
        'name' => "Flag color composition — {$f['en']}", 'description' => $desc,
        'url' => $url, 'license' => 'https://creativecommons.org/licenses/by/4.0/',
        'measurementTechnique' => 'deterministic SVG fill/stroke parsing (flag-icons, MIT) + cross-checked common values',
        'variableMeasured' => 'HEX color', 'includedInDataCatalog' => ['@id' => SITE_ORIGIN . '/data/'], // R2-W1-C2：/data/hex/ 目录端点并为族件，catalog 锚移到 /data/
        'creativeWorkStatus' => 'Approximation — not an official standard',
        'dateModified' => $lastmod,
    ];

    // 样式已上收到 hub 单份输出；本节只产 markup（h1→h2，页壳删除）
    $body = "\n"
        . '<section class="fx-country" id="' . h($code) . '">'
        . '<h2 class="fx-h">Flag of ' . $f['en'] . ' — constituent colors</h2>'
        . '<p class="lead">Approximate HEX values, deterministically sampled from the open <a href="https://github.com/lipis/flag-icons" rel="noopener">flag-icons</a> SVG set (MIT, v' . h($meta['version']) . ', retrieved ' . h($lastmod) . ') and cross-checked against published common values. <strong>These are approximations, not official sole values.</strong></p>'
        . '<div class="fx-chips">' . $chips . '</div>'
        . ($f['detail'] ? '<p>Emblem / detail colors in the with-crest variant: ' . $detailChips . ' <small>(flag-icons draws the coat-of-arms variant; the plain flag uses the primary set above)</small></p>' : '')
        . '<div class="fx-warn"><strong>Why “approximate”?</strong> ' . h(FLAG_NOTES_EN[$code] ?? 'Official sources vary; treat screen values as approximations.') . ' ' . h($meta['disclaimer']) . '</div>' // FIX-1：en 面不再吐中文母本
        . '<h2>Official numeric standard</h2><p><strong>' . h(['是' => 'yes', '部分' => 'partial', '否' => 'no', '未核验' => 'unverified'][$f['official']] ?? 'see note') . '</strong> — see the note above. Pantone names, where governments publish them, are trademark references used descriptively; cloth specs (e.g. U.S. Cable colors) have no exact RGB conversion.</p>'
        . '<h2>Symbolism (public-domain facts)</h2><p>' . h(FLAG_MEANINGS[$code] ?? '') . '</p>'
        . '<h2>Contrast matrix (WCAG, computed)</h2>' . $mx
        . '<p style="font-size:.85rem">APCA Lc shown in cell tooltips — draft metric, reference only; compliance basis is WCAG 2.2.</p>'
        . '<h2>Color-blind separation (CIELAB ΔE under simulation)</h2>' . $cxd
        . '<p style="font-size:.85rem">ΔE below ~12 in any simulation means the pair is easy to confuse for that vision type. Computed with published dichromacy matrices (Machado 2009).</p>'
        . '<h2>Use these colors</h2>'
        . '<pre class="fx-code">' . h($css) . '</pre>'
        . '<pre class="fx-code" style="max-height:180px;overflow:auto">' . h($jsonBlob) . '</pre>'
        . '<p style="font-size:.85rem">Flag designs are generally public domain (some have usage laws — see the note); this dataset page itself is <a href="https://creativecommons.org/licenses/by/4.0/" rel="noopener">CC BY 4.0</a> with the sampled-source attribution shown per color. Do not reproduce emblems or alter protected flag layouts.</p>'
        . '<h2>Other flags using these colors</h2><p class="fx-rel">' . ($relHtml ?: '—') . '</p>'
        . '<p style="font-size:.85rem;color:#777">Last materially updated: ' . h($lastmod) . ' (data retrieval date). Values verified by re-running <code>tools/gen_flags_data.js</code>.</p>'
        . "\n</section>\n" . flagld($schema);
    return $body;
}

function renderFlagsHub(): string
{
    $d = flagsData(); $flags = $d['flags']; $meta = $d['meta'];
    $url = SITE_ORIGIN . '/flags/';
    $title = 'Flag Colors — Approximate HEX, Sources & Matrices';
    $desc = 'Every flag page lists the constituent colors sampled from open SVG sources (with provenance), states whether an official numeric standard exists, and computes WCAG contrast and color-blind ΔE matrices. Flags rarely have one binding screen color — see each flag\'s notes.';
    $cards = '';
    foreach ($flags as $code => $f) {
        $stripes = '<span class="fx-strip">' . implode('', array_map(fn($c) => '<span style="background:' . h($c['hex']) . '"></span>', $f['primary'])) . '</span>';
        $officialEn = ['是' => 'yes', '部分' => 'partial', '否' => 'no', '未核验' => 'unverified'][$f['official']] ?? h($f['official']); // FIX-1：补「否」档
        $cards .= '<a class="fx-card" href="' . h('/flags/#' . $code) . '"><strong>' . h($f['en']) . '</strong><br>' . $stripes . '<small>' . implode(' ', array_map(fn($c) => $c['hex'], $f['primary'])) . ' · official: ' . $officialEn . '</small></a>'; // M421：en-only 页摘除中文国名小注（英文名已在，装饰性 CJK）
    }
    $body = "\n<style>
.fx-strip{display:flex;height:26px;margin:6px 0;border-radius:6px;overflow:hidden}.fx-strip span{flex:1}
.fx-card{display:block;border:1px solid #e2e2e2;border-radius:10px;padding:12px;margin:0 0 10px;text-decoration:none;color:inherit}
.fx-card small{font-family:ui-monospace,monospace;color:#666}
.fx-chips{display:flex;gap:10px;flex-wrap:wrap;margin:14px 0}
.fx-chip{min-width:170px;border-radius:12px;padding:12px;color:#fff;text-shadow:0 1px 3px #0009;border:1px solid #0002;font:12px ui-monospace,monospace}
.fx-chip b{display:block;font-size:15px}.fx-chip small{display:block;opacity:.95;font-family:inherit;margin-top:4px}
.dot{display:inline-block;width:13px;height:13px;border-radius:3px;border:1px solid #0003;vertical-align:middle}
.fx-mini{display:inline-block;width:22px;height:15px;border-radius:3px;border:1px solid #0003;vertical-align:middle}
.fx-sim{display:inline-block;margin-top:6px}
.fx-sim .dot{width:18px;height:12px;border-radius:2px;margin-right:2px}
.fx-mx{border-collapse:collapse;margin:12px 0;font-size:12px}
.fx-mx th,.fx-mx td{border:1px solid #ddd;padding:6px;text-align:center;min-width:70px}
.g3{background:#d9f2df}.g2{background:#eaf7ee}.g1{background:#fff6da}.gf{background:#fde0e0}
.fx-code{width:100%;font-family:ui-monospace,monospace;font-size:12px;background:#0f1115;color:#cfe8d6;border-radius:8px;padding:10px;white-space:pre;overflow:auto}
.fx-warn{background:#fff3cd;border:1px solid #ffe08a;color:#7a5b00;border-radius:8px;padding:10px;margin:10px 0}
.fx-country{border-top:2px solid #eee;margin-top:34px;padding-top:8px}
.fx-h{font-size:1.3rem}
</style>\n<main id=\"main\" class=\"wrap\">\n"
        . '<h1>Flag colors, honestly sourced</h1>'
        . '<p class="lead">Which exact red is “official” for the United States? There is no single answer — government documents themselves disagree (DoS guides publish two different pairs; the federal cloth spec has no exact RGB). Every flag below therefore lists <strong>approximate constituent colors sampled from the MIT-licensed flag-icons SVG set</strong> (re-parsing steps shown), with each color\'s source, the official-standard status, and computed contrast & color-blind matrices.</p>'
        . $cards
        . '<h2>Verification status</h2>'
        . '<p style="font-size:.9rem">The <em>official-standard</em> column records what published sources state (yes/no/partial/unverified); flags marked <strong>unverified</strong> make no accuracy claim until each government text is re-checked (verification queue). Color sources: <code>sampled</code> = parsed from the MIT flag-icons SVG, <code>published</code> = cited legal/authority common values, <code>sampled+published</code> = both agree. Every value on every page is an approximation — see each flag\'s note.</p>'
        . '<table class="fx-mx"><tr><th>flag</th><th>official standard</th><th>colors</th><th>sources</th><th>re-verified</th></tr>'
        . (function () use ($flags, $meta) { $r = ''; $v = $meta['verification'] ?? []; $vEn = ['us' => 'several mutually inconsistent official sets (DoS guides ×2, Texas PMS, cloth Cable spec) recorded first-hand', 'nl' => 'KB1937 + DoD protocol annex (1949/1958 NEN) vs common values — conflict on file']; foreach ($flags as $code => $ff) { $srcs = []; foreach ($ff['primary'] as $c) { $s = strpos($c['src'], 'published') === 0 ? 'published' : (strpos($c['src'], 'published') !== false ? 'sampled+published' : 'sampled'); $srcs[$s] = 1; } if (isset($v[$code])) { $vs = '✓ ' . (preg_match('~(\d{4}-\d{2}-\d{2})~', (string) $v[$code], $dm) ? 'self-checked ' . $dm[1] . ' — ' . ($vEn[$code] ?? 'evidence on file') : htmlspecialchars((string) $v[$code], ENT_QUOTES)); } else { $vs = 'pending'; } $offEn = ['是' => 'yes', '部分' => 'partial', '否' => 'no', '未核验' => 'unverified'][$ff['official']] ?? $ff['official']; $r .= '<tr><td>' . h($code) . '</td><td>' . h($offEn) . '</td><td>' . count($ff['primary']) . '</td><td>' . h(implode(' / ', array_keys($srcs))) . '</td><td style="font-size:.8rem">' . $vs . '</td></tr>'; } return $r; })() /* FIX-1：核查表 official 列补「否」＋verification 中文注英化 */
        . '</table>'
        . '<p style="font-size:.85rem">Data retrieved ' . h($meta['retrieved']) . ' · method: deterministic SVG fill/stroke parse + cross-checked common values · license notes per section (CC BY 4.0 for this dataset display, MIT for the source SVG library).</p>'
        . '<h2 id="details" class="fx-h">Every flag in detail</h2>'
        . implode('', array_map(fn($c) => renderFlagSection((string) $c), array_keys($flags)))
        . "\n</main>\n";
    $schema = ['@context' => 'https://schema.org', '@type' => 'CollectionPage', 'name' => $title, 'url' => $url, 'description' => $desc, 'dateModified' => $meta['retrieved']];
    $o  = htmlHead('en', $title, $desc, $url, hubAltBlock('en', 'flags/'), flagld($schema)); // Q58-④B：整簇互指（原只宣 en 自身）
    $o .= '<body data-slug="flags-hub">' . "\n" . siteHeader('en', '') . $body
        . '</body>' . "\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

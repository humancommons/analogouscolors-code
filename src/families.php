<?php
declare(strict_types=1);
/**
 * C-7 / A13+H5 —— 色系族卡带真数字（成员数 / 族内 AA 达标对数 / 命名邻居数）。
 * 数字全部 build 期实算（lib/color 的 WCAG 对比公式），禁运行时 JS；
 * 族结果页 /families/<slug>/ 仅 en 面（cn 首页只挂数字带——宁缺不机翻纪律）。
 * 「最近命名色数」口径：族内成员 6 近邻（color_relations.tsv）中出现在册命名色（name_en）的去重数。
 */
require_once __DIR__ . '/lib/color.php';

function fam_order(): array
{
    return ['achromatic', 'red', 'orange', 'yellow', 'green', 'cyan', 'blue', 'purple', 'magenta', 'pink', 'brown', 'other'];
}

function fam_stats(): array
{
    static $cache = null;
    if ($cache !== null) { return $cache; }
    $s = store();
    $byHex = [];
    $famRows = [];
    foreach ($s['colors'] as $c) {
        $fam = ($c['family'] ?? '') !== '' ? $c['family'] : 'other';
        $famRows[$fam][] = $c;
        $byHex[$c['hex']] = $c;
    }
    $cache = [];
    foreach ($famRows as $fam => $rows) {
        $total = count($rows);
        $aa = 0;
        for ($i = 0; $i < $total; $i++) {
            for ($j = $i + 1; $j < $total; $j++) {
                if (contrastRatio($rows[$i]['hex'], $rows[$j]['hex']) >= 4.5) { $aa++; }
            }
        }
        $namedN = [];
        $namedSelf = 0;
        foreach ($rows as $c) {
            if (($c['name_en'] ?? '') !== '') { $namedSelf++; }
            $rel = array_filter(explode(',', (string) ($c['related_hex'] ?? '')));
            foreach ($rel as $rh) {
                if (($byHex[$rh]['name_en'] ?? '') !== '') { $namedN[$rh] = true; }
            }
        }
        $cache[$fam] = ['total' => $total, 'aa' => $aa, 'named' => $namedSelf, 'named_neighbors' => count($namedN)];
    }
    return $cache;
}

/** 构建期确定性断言：族总数=母版行数（12-23 收编批后动态化，勿再硬码）、九族在册、AA 单调合理 */
function fam_gate(): int
{
    $bad = 0;
    $st = fam_stats();
    $sum = 0;
    foreach ($st as $fam => $v) {
        $sum += $v['total'];
        if ($v['total'] < 2 && $fam !== 'other') { echo "FAIL fam@{$fam}: suspiciously small\n"; $bad++; }
        if ($v['aa'] > ($v['total'] * ($v['total'] - 1) / 2)) { echo "FAIL fam@{$fam}: aa exceeds pair bound\n"; $bad++; }
    }
    $master = count(store()['colors']);
    if ($sum !== $master) { echo "FAIL fam@total: members sum=$sum ≠ master $master\n"; $bad++; }
    foreach (['red', 'blue', 'green', 'orange', 'yellow', 'cyan', 'purple', 'magenta', 'achromatic'] as $need) {
        if (!isset($st[$need])) { echo "FAIL fam@$need: missing family\n"; $bad++; }
    }
    return $bad;
}

function famBandHtml(string $lang): string
{
    if (!in_array($lang, ['en', 'cn'], true)) { return ''; }
    $st = fam_stats();
    $t = $lang === 'cn'
        ? ['h' => '色族实数卡', 'l' => '数字是构建时从 521 色母版实算的：成员数＝该族色数；AA 对数＝族内两两组合里对比度 ≥4.5 的组数；命名近邻＝族成员六个感知近邻中在册命名色的去重数。点开＝跳到本页该族全表。', 'm1' => '成员', 'm2' => 'AA 达标对', 'm3' => '命名近邻']
        : ['h' => 'Color families, computed from data', 'l' => 'Every figure is computed at build time from the 521-color master: members = colors in the family; AA pairs = intra-family combinations clearing a 4.5:1 ratio; named neighbors = distinct named colors found among members’ six perceptual neighbors. Open a card for the full family index.', 'm1' => 'members', 'm2' => 'AA-passing pairs', 'm3' => 'named neighbors'];
    $o = "<section class=\"fam-cards\"><h2>" . h($t['h']) . "</h2>\n<p class=\"lead\">" . h($t['l']) . "</p>\n<div class=\"fgrid\">\n";
    foreach (fam_order() as $fam) {
        if (!isset($st[$fam])) { continue; }
        $v = $st[$fam];
        $label = function_exists('famLabel') ? famLabel($lang, $fam) : ucfirst($fam);
        $dot = famRepHex($fam);
        $href = ($lang === 'en') ? '/families/' . $fam . '/' : '#fam-' . $fam;
        $o .= '<a class="fcard" href="' . h($href) . '"><span class="dot" style="background:#' . h($dot) . '"></span>'
            . '<h3>' . h($label) . '</h3>'
            . '<p class="fnums"><span>' . $v['total'] . ' ' . h($t['m1']) . '</span><span>' . $v['aa'] . ' ' . h($t['m2']) . '</span><span>' . $v['named_neighbors'] . ' ' . h($t['m3']) . '</span></p></a>' . "\n";
    }
    return $o . "</div></section>\n";
}

function famRepHex(string $fam): string
{
    $pick = ['achromatic' => '808080', 'red' => 'ff0000', 'orange' => 'ffa500', 'yellow' => 'ffff00',
             'green' => '008000', 'cyan' => '008080', 'blue' => '0000ff', 'purple' => '800080',
             'magenta' => 'ff00ff', 'pink' => 'ffc0cb', 'brown' => 'a52a2a', 'other' => '708090'];
    return $pick[$fam] ?? '808080';
}

/** en 族结果页：全部成员（有名→色页链接，无名→纯 hex） */
function renderFamilyPage(string $fam, string $origin): string
{
    $st = fam_stats();
    if (!isset($st[$fam])) { return ''; }
    $s = store();
    $rows = array_values(array_filter($s['colors'], static fn($c) => (($c['family'] ?? '') !== '' ? $c['family'] : 'other') === $fam));
    usort($rows, static fn($a, $b) => strcmp($a['hex'], $b['hex']));
    $label = ucfirst($fam);
    $v = $st[$fam];
    $title = "All " . $v['total'] . " " . $label . " Colors — Family Index | Analogous Colors";
    $desc = 'Complete ' . strtolower($label) . ' color family from our 521-color master: ' . $v['total'] . ' members, ' . $v['aa'] . ' AA-passing pairs (≥4.5:1), each with HEX/RGB/OKLCH, contrast and schemes.';
    $o = htmlHead('en', $title, $desc, $origin . '/families/' . $fam . '/', '', '');
    $o .= '<body data-slug="family-' . h($fam) . '" data-lang="en">' . "\n" . siteHeader('en', '') . "<main id=\"main\" class=\"wrap\">\n<h1>" . h($label) . " colors — the full family</h1>\n";
    $o .= '<p class="lead">' . $v['total'] . ' members · ' . $v['aa'] . ' intra-family pairs clear WCAG AA (4.5:1) · '
        . $v['named_neighbors'] . ' distinct named colors sit among members’ nearest neighbors. '
        . 'Figures computed at build time from the same master the pages render from; methodology note at the bottom.</p>' . "\n";
    $o .= '<div class="wall">' . "\n";
    foreach ($rows as $c) {
        $hex = $c['hex'];
        $nm = (string) ($c['name_en'] ?? '');
        $cn = $s['canonical'][$hex]['en'] ?? '';
        if ($cn !== '' && !preg_match('~[<>:"/\\\\|?*\\x00-\\x1f]~', $cn)) { // G3 R1h：非法名（含 /）无实烤页＝落 hex 自证形
            $o .= '<a href="' . h(urlFor('en', $cn)) . '" title="#' . strtoupper(h($hex)) . '">'
                . '<span class="dot" style="background:#' . h($hex) . '"></span><span class="nm">' . h(ucfirst(str_replace('-', ' ', $cn))) . '</span></a>' . "\n";
        } else {
            $o .= '<span class="fcell"><span class="dot" style="background:#' . h($hex) . '"></span><span class="nm">#' . strtoupper(h($hex)) . '</span></span>' . "\n";
        }
    }
    $o .= "</div>\n";
    $o .= '<h2>How these numbers are made</h2>' . "\n"
        . '<p>Members come from the family field of the site master (TSV, shipped in the dataset). '
        . 'AA pairs count every unordered member pair whose WCAG 2.2 contrast ratio is ≥ 4.5 — the normal-text AA threshold; the same formula every color page uses (relative luminance, sRGB linearized). '
        . 'Named neighbors take each member’s six nearest colors by OKLab distance (relations file) and count the distinct ones that carry a published name. '
        . 'Everything recomputes on each build; nothing is typed by hand. <a href="/data/">Dataset & schema</a> · <a href="/">← Home</a></p>' . "\n";
    $o .= "</main>\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

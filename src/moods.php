<?php
declare(strict_types=1);
/**
 * C-8 / A11 —— 按场景找色（/mood/ hub + 结果页，en 首版；cn 随工具本族语化批次）。
 * 铁律（老板 12-22 令）：每个 chip 的参数区间必须回查得到册内证据行（色义素材/终审引句/期刊行），
 * mood_gate 缺证据/区间倒挂/族名不在 fam_stats＝BUILD FAILED；红测两条实锤后才上线。
 * 排序＝store 母版真筛（OKLCH L/C 区间＋族白名单），SSR 零 JS；文案「为什么是这些色」逐页带出处链。
 */
require_once __DIR__ . '/families.php';
require_once __DIR__ . '/color_meanings.php';

function mood_chips(): array
{
    return [
        ['slug' => 'trust-blue', 'name' => 'Trust & interview', 'emoji' => 'Navy you can shake hands with', 'cp' => 'fintech',
            'fams' => ['blue'], 'lmin' => 0.30, 'lmax' => 0.58, 'cmin' => 0.05, 'cmax' => 0.20,
            'why' => 'Dark, moderately saturated blues carry the «loyalty» reading in English sources — true blue, blue blood — while the same study warns other readings (melancholy, support) depend on context; finance defaults to the loyalty pole. Bound here: blue-family, OKLCH lightness 0.30–0.58, chroma ≥0.05.',
            'evidence' => [
                ['url' => '/color-meanings/blue/', 'txt' => 'Blue card §5 — true blue / blue blood = loyalty; PW 2025 marks the «faithful love» reading itself as hypothetical (both poles stay on that page)'],
                ['url' => '/cn/蓝色/', 'txt' => 'Blue long read §5 (same passage, Chinese page)'], // M421：链标＝chrome，英化；指向 /cn/ 面
            ]],
        ['slug' => 'reading-paper', 'name' => 'Reading comfort', 'emoji' => 'Paper whites + blue-black inks', 'cp' => 'linen',
            'fams' => ['yellow', 'achromatic'], 'lmin' => 0.90, 'lmax' => 0.99, 'cmin' => 0.0, 'cmax' => 0.06, 'mode' => 'pairs',
            'why' => 'The tooling literature converges on dark text over warm light paper: color.review’s own page states «blue text on a white background will be much more easily read than a yellow» — so this page ships paper-white candidates (low chroma, very light) each already paired with a blue-black ink that clears WCAG AAA (≥7:1).',
            'evidence' => [
                ['url' => 'https://color.review/', 'txt' => 'color.review homepage, fetched 2026-12-22 (quote logged in the pricing-wall audit §2.13; site itself is free — stated there too)'],
                ['url' => '/contrast/', 'txt' => 'Every pairing’s ratio recomputes with this site’s WCAG 2.2 engine — verify any row yourself'],
            ]],
        ['slug' => 'festive-red-gold', 'name' => 'Festive red & gold', 'emoji' => 'Wedding, Lunar New Year, launch', 'cp' => 'energy',
            'fams' => ['red'], 'lmin' => 0.52, 'lmax' => 0.72, 'cmin' => 0.16, 'cmax' => 0.28, 'accent' => 'ffd700',
            'why' => 'In Chinese contexts red is the documented auspicious pole (weddings, Spring Festival, rising stock numbers), and gold sits on the value/celebration ledger (a state flag codifies its sun as «wealth and plenitude»). Bound here: saturated mid-light reds + one gold accent — marked as context-specific, never «luck universally».',
            'evidence' => [
                ['url' => '/color-meanings/red/', 'txt' => 'Red card — 吉庆（婚礼·春节·股价上涨）row with cited sources; the same card’s mourning rows are why we scope this claim to Chinese contexts'],
                ['url' => '/gold/', 'txt' => 'Gold long read §5 — Kazakhstan’s golden sun «stands for wealth and plenitude» (official compilation; [indexed] half-credit mark travels with it)'],
            ]],
        ['slug' => 'nature-green', 'name' => 'Green, earned', 'emoji' => 'Content brands & calm growth', 'cp' => 'spring',
            'fams' => ['green'], 'lmin' => 0.45, 'lmax' => 0.78, 'cmin' => 0.06, 'cmax' => 0.20,
            'why' => 'Three independent ledgers point the same way for mid greens: canonical Islamic texts bind green to paradise imagery (state mufti pages, with the over-interpretation caveats on the same card), East Asian five-colors make 青 the east/spring/growth hue, and a journal experiment gave green the top positivity score (95.9%) among tested colors — n=98 Western students, boundary stated. Bound here: greens between lightness 0.45–0.78, chroma ≥0.06.',
            'evidence' => [
                ['url' => '/color-meanings/green/', 'txt' => 'Green card — paradise-garment verses (Dar Al-Ifta) + five-colors 生成之气 + the built-in caveats (green dome only from 1253 AH; «sunnah of wearing green» graded weak)'],
                ['url' => '/cn/绿色/', 'txt' => 'Green quick card (Chinese page)'], // M421：链标英化
            ]],
        ['slug' => 'regal-purple', 'name' => 'Regal purple', 'emoji' => 'Authority without the gold-plating', 'cp' => 'luxury',
            'fams' => ['purple'], 'lmin' => 0.26, 'lmax' => 0.55, 'cmin' => 0.07, 'cmax' => 0.24, 'accent' => 'ffd700',
            'why' => 'Purple holds the rare double record: Confucian canon files it as an «interlarded» color the Master disliked displacing vermilion, while royal ledgers did the opposite — Joseon court wear and Ming empresses reserved purple, commoners were banned (the encyclopedia notes cost of dye as the blunter reason beside the ritual one). Authority here is documented as layer-conflict, not as «purple = premium everywhere».',
            'evidence' => [
                ['url' => '/color-meanings/purple/', 'txt' => 'Purple card — Analerta «恶紫之夺朱» + 자색종 entry (royal usage, bans, both motives kept) + Thailand’s princess/mourning layers'],
                ['url' => '/purple/', 'txt' => 'Purple color page quotes panel'],
            ]],
        ['slug' => 'thai-weekday', 'name' => 'Thai weekday hues', 'emoji' => 'Lucky and taboo, per the grid', 'cp' => 'gold',
            'fams' => [], 'mode' => 'table',
            'grid' => [
                ['day' => 'Monday', 'lucky' => 'yellow', 'taboo' => '', 'src' => '/yellow/'],
                ['day' => 'Tuesday', 'lucky' => 'pink', 'taboo' => '', 'src' => '/color-meanings/pink/'],
                ['day' => 'Wednesday', 'lucky' => 'green', 'taboo' => '', 'src' => '/color-meanings/green/'],
                ['day' => 'Thursday', 'lucky' => 'orange', 'taboo' => 'purple', 'src' => '/color-meanings/orange/'],
                ['day' => 'Friday', 'lucky' => 'blue', 'taboo' => '', 'src' => '/blue/'],
                ['day' => 'Saturday', 'lucky' => 'purple', 'taboo' => 'green', 'src' => '/color-meanings/purple/'],
                ['day' => 'Sunday', 'lucky' => '', 'taboo' => 'blue', 'src' => '/color-meanings/blue/'],
            ],
            'why' => 'For Thailand-facing work the weekday system is a living norm: Monday yellow (the king’s color by birth-day rule, and the Yellow-Shirts era made its political readability explicit), Tuesday pink (Chulalongkorn University’s hue; the 2007 pink-shirt boom is a documented event), Wednesday green, Thursday orange — with its own taboo twin purple, Friday blue, Saturday purple-red — each day also carrying what to avoid (blue on Sundays, green on Saturdays, purple on Thursdays). This page is the grid itself, sourced line-by-line to the SWU thesis and press record.',
            'evidence' => [
                ['url' => '/color-meanings/blue/', 'txt' => 'Blue card §2 (Thai royal blue, Friday lucky / Sunday taboo rows)'],
                ['url' => '/yellow/', 'txt' => 'Yellow long read §7 (Monday→king→Yellow Shirts chain with embassy risk note)'],
                ['url' => '/color-meanings/pink/', 'txt' => 'Pink card (Tuesday lucky + 2007 pink boom event row)'],
                ['url' => '/color-meanings/green/', 'txt' => 'Green card (Wednesday lucky / Saturday taboo)'],
            ]],
    ];
}

/** 构建闸：乱配必死 */
function mood_gate(): int
{
    $bad = 0;
    $st = fam_stats();
    $chips = mood_chips();
    if (count($chips) < 6) { echo "FAIL mood@count: need >=6 chips\n"; $bad++; }
    foreach ($chips as $c) {
        $id = $c["slug"];
        if (empty($c["evidence"])) { echo "FAIL mood@$id: no evidence row\n"; $bad++; }
        if (cm_universal_claim($c["why"]) || cm_universal_claim($c["name"] . " " . $c["emoji"])) { echo "FAIL mood@$id: universal claim in copy\n"; $bad++; }
        foreach ($c["evidence"] as $e) {
            if (($e["url"] ?? "") === "" || ($e["txt"] ?? "") === "") { echo "FAIL mood@$id: evidence missing url/txt\n"; $bad++; }
        }
        $mode = $c["mode"] ?? "filter";
        if ($mode === "table") {
            if (empty($c["grid"])) { echo "FAIL mood@$id: table mode without grid data\n"; $bad++; }
            foreach (($c["grid"] ?? []) as $gr) {
                foreach (["lucky", "taboo"] as $ck) {
                    $fv = (string) ($gr[$ck] ?? "");
                    if ($fv !== "" && !in_array($fv, fam_order(), true)) { echo "FAIL mood@$id: grid [" . $fv . "] not a known family\n"; $bad++; }
                }
                if (($gr["src"] ?? "") === "") { echo "FAIL mood@$id: grid row missing source link\n"; $bad++; }
            }
        } else {
            foreach (["lmin", "lmax", "cmin", "cmax"] as $k) { if (!isset($c[$k])) { echo "FAIL mood@$id: range key $k absent\n"; $bad++; } }
            if ($c["lmin"] >= $c["lmax"] || $c["cmin"] > $c["cmax"]) { echo "FAIL mood@$id: inverted range\n"; $bad++; }
            if (empty($c["fams"])) { echo "FAIL mood@$id: empty family whitelist\n"; $bad++; }
            foreach ($c["fams"] as $fm) { if (!isset($st[$fm])) { echo "FAIL mood@$id: unknown family [" . $fm . "]\n"; $bad++; } }
            if ($mode === "filter") {
                $hits = mood_filter($id);
                if (count($hits) < 8) { echo "FAIL mood@$id: range yields only " . count($hits) . " colors (empty shelf)\n"; $bad++; }
            } else {
                if (count(mood_pairs()) < 3) { echo "FAIL mood@$id: paper-ink pairing yields fewer than 3 usable rows\n"; $bad++; }
            }
        }
    }
    return $bad;
}

/** 真筛：族白名单 × OKLCH 区间，确定性排序（命名优先→距区间中心→hex） */
function mood_filter(string $slug): array
{
    $c = null;
    foreach (mood_chips() as $x) { if ($x["slug"] === $slug) { $c = $x; break; } }
    if ($c === null || ($c["mode"] ?? "filter") === "table") { return []; }
    $s = store();
    $l0 = ($c["lmin"] + $c["lmax"]) / 2;
    $c0 = ($c["cmin"] + $c["cmax"]) / 2;
    $out = [];
    foreach ($s["colors"] as $row) {
        $fam = ($row["family"] ?? "") !== "" ? $row["family"] : "other";
        if (!in_array($fam, $c["fams"], true)) { continue; }
        $L = (float) $row["oklch_l"];
        $C = (float) $row["oklch_c"];
        if ($L < $c["lmin"] || $L > $c["lmax"]) { continue; }
        if ($C < $c["cmin"] || $C > $c["cmax"]) { continue; }
        $d = abs($L - $l0) + abs($C - $c0);
        $out[] = ["hex" => $row["hex"], "name" => (string) ($row["name_en"] ?? ""), "L" => $L, "C" => $C, "d" => $d];
    }
    usort($out, static function ($a, $b) {
        $na = $a["name"] !== "" ? 0 : 1; $nb = $b["name"] !== "" ? 0 : 1;
        if ($na !== $nb) { return $na - $nb; }
        if (abs($a["d"] - $b["d"]) > 1e-9) { return $a["d"] < $b["d"] ? -1 : 1; }
        return strcmp($a["hex"], $b["hex"]);
    });
    return $out;
}

/** 阅读护眼专用：纸色 × 蓝黑墨 AAA 配对 */
function mood_pairs(): array
{
    $papers = mood_filter("reading-paper");
    $s = store();
    $inks = [];
    foreach ($s["colors"] as $row) {
        $fam = $row["family"] ?? "";
        if (!in_array($fam, ["blue", "black", "achromatic"], true)) { continue; }
        if ((float) $row["oklch_l"] > 0.42) { continue; }
        $inks[] = ["hex" => $row["hex"], "name" => (string) ($row["name_en"] ?? "")];
    }
    usort($inks, static fn($a, $b) => strcmp($a["hex"], $b["hex"]));
    $out = [];
    foreach (array_slice($papers, 0, 6) as $p) {
        $best = null;
        foreach ($inks as $ik) {
            $r = contrastRatio($p["hex"], $ik["hex"]);
            if ($best === null || $r > $best["r"]) { $best = ["ink" => $ik, "r" => $r]; }
        }
        if ($best !== null && $best["r"] >= 7.0) { $out[] = ["paper" => $p, "ink" => $best["ink"], "r" => $best["r"]]; }
    }
    return $out;
}

function moodHubHtml(string $origin): string
{
    $title = 'Find colors by situation — mood & context pages with cited reasoning | Analogous Colors';
    $desc = 'Six color-search situations (trust, reading comfort, festive red-and-gold, green, regal purple, Thai weekday hues). Every chip filters our computed 521-color master and cites the source behind its ranges — no horoscope palettes.';
    $o = htmlHead('en', $title, $desc, $origin . '/mood/', '', '');
    $o .= '<body data-slug="mood-hub" data-lang="en">' . "\n" . siteHeader('en', '')
        . "<main id=\"main\" class=\"wrap\">\n<h1>Find colors by situation</h1>\n"
        . '<p class="lead">Each chip below is a filter over the same 521-color master the rest of the site computes from — plus a short written rule for why those ranges, with the source linked. If a situation has no evidence we could cite, it is not here (sleep-inducing and «girls love pink» are explicitly parked; the pink one lives on this site as a debunking exhibit).</p>' . "\n<div class=\"fgrid\">\n";
    foreach (mood_chips() as $c) {
        $o .= '<a class="fcard" href="/mood/' . h($c["slug"]) . '/"><h3>' . h($c["name"]) . '</h3><p>' . h($c["emoji"]) . '</p></a>' . "\n";
    }
    $o .= "</div>\n<h2>How these pages pick</h2>\n"
        . '<p>Ranges are stated in OKLCH (lightness 0–1, chroma ≈0–0.3) and family whitelist — the same fields every color page shows. Sorting puts named colors first, then proximity to the middle of the band, then HEX order: deterministic, recomputed each build, no JavaScript. The written rule on each page links to the card or long-read whose lines the range came from; where a source states a limit («this reading is hypothetical», n=98 students, [indexed] quote), the limit travels to the mood page too.</p>' . "\n"
        . '<p><a href="/concept/">Prefer words? Concept → colors</a> · <a href="/">← Home</a> · <a href="/color-meanings/">Color meanings hub</a> · <a href="/families/red/">Color families with counts</a></p>' . "\n"
        . "</main>\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

function moodPageHtml(array $c, string $origin): string
{
    $slug = $c["slug"];
    $title = $c["name"] . ' colors — computed picks with the reasoning cited | Analogous Colors';
    $desc = 'Colors for: ' . $c["name"] . '. Filtered from the 521-color master; every range tied to a source on this page.';
    $o = htmlHead('en', $title, $desc, $origin . '/mood/' . $slug . '/', '', '');
    $o .= '<body data-slug="mood-' . h($slug) . '" data-lang="en">' . "\n" . siteHeader('en', '') . "<main id=\"main\" class=\"wrap\">\n<h1>" . h($c["name"]) . " colors</h1>\n";
    $o .= '<p class="lead">' . h($c["why"]) . '</p>' . "\n";
    $mode = $c["mode"] ?? "filter";
    if ($mode === "table") {
        $o .= '<table><caption>Weekday grid (central Thai norm; sources per row)</caption><thead><tr><th>Day</th><th>Lucky</th><th>Taboo</th><th>Source line</th></tr></thead><tbody>' . "\n";
        foreach ($c["grid"] as $gr) {
            $cell = static function (string $fv) {
                if ($fv === "") { return '—'; }
                return '<span class="dot" style="background:' . h('#' . famRepHex($fv)) . '"></span> ' . h(ucfirst($fv));
            };
            $o .= '<tr><td data-h="Day">' . h($gr["day"]) . '</td><td data-h="Lucky">' . $cell((string) ($gr["lucky"] ?? "")) . '</td><td data-h="Taboo">' . $cell((string) ($gr["taboo"] ?? "")) . '</td>'
                . '<td data-h="Source"><a href="' . h($gr["src"]) . '">cited</a></td></tr>' . "\n";
        }
        $o .= "</tbody></table>\n<p>The colors above are family representatives per cell; individual HEX choices live in the linked pages, with their caveats — yellow is royal-festival hue and protest-camp signal at once, blue is Friday’s luck and Sunday’s taboo inside one grid.</p>\n";
    } elseif ($mode === "pairs") {
        $o .= '<table><caption>Paper × ink — AAA-tested pairs (ratio ≥ 7:1, computed at build)</caption><thead><tr><th>Paper</th><th>Ink</th><th>Ratio</th><th>AAA</th></tr></thead><tbody>' . "\n";
        foreach (mood_pairs() as $p) {
            $o .= '<tr><td data-h="Paper"><span class="dot" style="background:#' . h($p["paper"]["hex"]) . '"></span> #' . strtoupper(h($p["paper"]["hex"])) . '</td>'
                . '<td data-h="Ink"><span class="dot" style="background:#' . h($p["ink"]["hex"]) . '"></span> #' . strtoupper(h($p["ink"]["hex"])) . ($p["ink"]["name"] !== "" ? ' ' . h($p["ink"]["name"]) : '') . '</td>'
                . '<td data-h="Ratio">' . number_format($p["r"], 2) . ':1</td><td data-h="AAA">✓</td></tr>' . "\n";
        }
        $o .= "</tbody></table>\n<p>Every row re-verifies in the <a href=\"/contrast/\">contrast checker</a>; the paper shelf below feeds it.</p>\n";
    }
    if ($mode === "filter" || $mode === "pairs") {
        $rows = mood_filter($slug);
        $o .= '<div class="wall">' . "\n";
        foreach ($rows as $r) {
            $nm = $r["name"];
            if ($nm !== "") {
                $o .= '<a href="' . h(urlFor('en', $nm)) . '" title="#' . strtoupper(h($r["hex"])) . ' · L ' . number_format($r["L"], 2) . ' · C ' . number_format($r["C"], 3) . '">'
                    . '<span class="dot" style="background:#' . h($r["hex"]) . '"></span><span class="nm">' . h(ucfirst($nm)) . '</span></a>' . "\n";
            } else {
                $o .= '<span class="fcell" title="#' . strtoupper(h($r["hex"])) . ' · L ' . number_format($r["L"], 2) . ' · C ' . number_format($r["C"], 3) . '">'
                    . '<span class="dot" style="background:#' . h($r["hex"]) . '"></span><span class="nm">#' . strtoupper(h($r["hex"])) . '</span></span>' . "\n";
            }
        }
        $o .= "</div>\n";
        if (($c["accent"] ?? "") !== "") {
            $o .= '<p>Accent pairing: <span class="dot" style="background:#' . h($c["accent"]) . '"></span> #' . strtoupper(h($c["accent"])) . ' — its value/celebration reading and limits are documented on the <a href="/gold/">gold long-read</a>.</p>' . "\n";
        }
    }
    $o .= "<h2>Why these colors (and what the sources do not say)</h2>\n<ul>\n";
    foreach ($c["evidence"] as $e) { $o .= '<li><a href="' . h($e["url"]) . '">' . h($e["txt"]) . '</a></li>' . "\n"; }
    $o .= '</ul><p>Prefer the word-rule over the preset? <a href="/concept/#c=' . h($c["cp"] ?? $c["slug"]) . '">Open this in Concept →</a></p>' . "\n";
    $o .= "</ul>\n<p>These pages cite what each source states and stop there: none of them claims a universal psychological response, and none replaces a human check in your actual layout. <a href=\"/mood/\">All situations</a> · <a href=\"/\">Home</a></p>\n"
        . "</main>\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

<?php
declare(strict_types=1);
/**
 * M409x② — 波斯毯色考据数据页（en-only）：/persian-rug-colors/
 * 一手＝Munsell, ORIENTAL RUGS (1900)「DYES AND DYERS」章＋沙阿敕令全文（archive.org 公版，
 * 12-24 直取核对；#25 源册标 Harrop 1903 系混记，章文本同源互见，已记码）。
 * 二手补＝FAU Erlangen 德文论文（1882/1885/1900 三禁令＋比利时海关＋一战后被迫撤销）。
 * 全部 hex＝现代近似值（书无数值，时代所限）——同 jp/kr 真面制式，三字段（染料源/制法/象征）必填。
 */

const PRUG_DATE = '2026-12-24';
const PRUG_SRC = 'Martin A. Munsell, “Oriental Rugs: A Monograph” (1900), public domain via archive.org';

function prugRows(): array
{
    return [
        ['Madder red', '#A6392E', 'rubia tinctorum root, ground and boiled', 'alum-water + grape juice + madder decoction; dried in moderate sun', 'joy, truth; the foundation red of Persian carpets', 'red'],
        ['Cochineal scarlet', '#C02A3A', 'Mexican coccus insect (supplanted kermes)', 'most flaming reds; diluted with madder for scarlet, cherry, pink', 'brilliance; the Eastern dyers judged it less permanent than kermes', 'red'],
        ['Vermilion (sheep’s blood)', '#B03426', 'sheep’s blood by a secret method', 'rich and enduring vermilion; oldest of Oriental dye lines', 'protection; deep ceremonial red', 'red'],
        ['Persian blue', '#20406B', 'indigo over pure madder', 'the “deep Persian blue” — overdye sequence is the whole trick', 'sky, power', 'blue'],
        ['Indigo', '#1D3557', 'indigo compounded “with almost every other dyeing material”', 'in Persia, indigo dyeing ranked as high an art as Turkish reds', 'the sky and the sacred shade of depth', 'blue'],
        ['Weld yellow', '#D9A420', 'Persian berries (rhamnus), turmeric, saffron, sumac root', 'turmeric is not fast alone but livens blends; browns on alkali contact', 'light, wealth; temple gold', 'yellow'],
        ['Leaf green', '#33704A', 'indigo + buckthorn (rhamnus) = Chinese green', 'indigo over weld/Persian berry yellows for the bright-to-dull range', 'sacred colour; paradise', 'green'],
        ['Brown', '#6B4A2F', 'madder over indigo; wood brown + camel’s-hair brown from madder + yellows', 'gallnuts enter largely in the browns', 'earth; the field grounds of nomad weavings', 'brown'],
        ['Outline black', '#1C1B1A', 'iron filings + vinegar + pomegranate rind (± Campeche wood)', 'densest blacks, used mostly to outline patterns and border stripes', 'definition; blacks noted as the most corrosive to the yarn', 'black'],
        ['Gallnut gray', '#8B8578', 'Smyrna gallnuts (+ copperas)', 'gray shades for ground and shadow fields', 'age, wool in its natural state', 'gray'],
        ['Violet (the milk recipe)', '#5E4A6B', 'madder + milk-and-water mix, converted by sour grape juice', 'the exact-proportion mixture the book singles out as signature', 'modesty; mourning blends in some districts', 'violet'],
    ];
    // 象征行另注：白=丧（书内象征表），下表另给白色说明行不入近似值表——白色即素毛，无染方
}

function renderPersianRug(): string
{
    $rows = prugRows();
    $title = 'Persian Rug Colors: The 1900 Dye Book, Read Row by Row (Modern Approximations)';
    $desc = 'Every dye in Munsell’s 1900 chapter “Dyes and Dyers” — madder, indigo-over-madder, Persian berries, gallnuts — with a modern approximate hex for each family, the documented recipe, and the recorded symbolism. Values are labeled approximations: the book fixes processes, not coordinates.';
    $url = '/persian-rug-colors/';
    $body = "\n<style>\n"
        . ".pr-note{background:#f6f8fb;border:1px solid #e2e8f0;border-radius:12px;padding:12px 14px;font-size:.88rem;margin:14px 0}\n"
        . ".pr-tbl{width:100%;border-collapse:collapse;font-size:.86rem}\n"
        . ".pr-tbl th{text-align:left;font-weight:600;color:#334155;border-bottom:1.5px solid #cbd5e1;padding:6px 8px}\n"
        . ".pr-tbl td{border-bottom:1px solid #eef1f5;padding:6px 8px;vertical-align:top}\n"
        . ".pr-sw{display:inline-block;width:44px;height:26px;border-radius:6px;border:1px solid #0002}\n"
        . ".pr-hex{font-family:ui-monospace,Menlo,Consolas,monospace}\n"
        . ".pr-tbl .pr-sym{color:#475569}\n"
        . "</style>\n<main id=\"main\" class=\"wrap\">\n"
        . '<h1>' . h($title) . '</h1>' . "\n"
        . '<p class="lead">In 1900 the rug trade’s dye secrets were written down for Western readers by collector Martin A. Munsell. His chapter <em>“Dyes and Dyers”</em> is still the clearest single description of what the classic Persian palette actually <strong>is</strong>: madder reds fixed with alum and grape juice, the famous “deep Persian blue” made by dipping indigo <em>over</em> pure madder, yellows from Persian berries and saffron, blacks from iron filings and pomegranate rind. This page turns that chapter into a working table — one row per color family, with a modern sRGB approximation, the recorded recipe, and the recorded symbolism.</p>' . "\n"
        . '<p class="pr-note"><strong>How to read the values:</strong> the book names materials and methods, never numbers — sRGB did not exist. Every hex below is <strong>this site’s modern approximation of the described dye</strong>, marked as such everywhere; treat them as signposts into the process, not as “the historical color.” The 1900 text is public domain (Internet Archive scan, consulted ' . PRUG_DATE . '); symbolism follows the book’s own note that “every color used has its significance.”</p>' . "\n";

    $body .= '<table class="pr-tbl"><thead><tr><th>Swatch</th><th>Family</th><th>Approx.</th><th>Dye source (documented)</th><th>Preparation (documented)</th><th class="pr-sym">Recorded meaning</th></tr></thead><tbody>' . "\n";
    foreach ($rows as $r) {
        [$nm, $hex, $src, $prep, $sym, $fam] = $r;
        $body .= '<tr><td><span class="pr-sw" style="background:' . h($hex) . '"></span></td>'
            . '<td><b>' . h($nm) . '</b></td>'
            . '<td class="pr-hex">' . h($hex) . ' <button type="button" class="btn btn-ghost" data-copy="' . h($hex) . '" title="copy hex">⧉</button></td>'
            . '<td>' . h($src) . '</td><td>' . h($prep) . '</td><td class="pr-sym">' . h($sym) . '</td></tr>' . "\n";
    }
    $body .= '</tbody></table>' . "\n";

    $body .= '<h2>The law behind the palette</h2>'
        . '<p>Persia’s natural-dye discipline was not nostalgia — it was statute. Munsell reproduces the royal edict of Mozaffar ad-Din Shah (Tehran, 1 Ramadan 1317 = January 1, 1900) ordering aniline bans published “in all the newspapers of the Empire,” and records that the Belgian-led customs administration was “enforcing the prohibition to the letter,” with whole aniline consignments seized and destroyed. German scholarship adds the dates around it: import bans in <strong>1882, 1885 and 1900</strong>, enforcement that began to bite once the Persian customs service passed to Belgian officials in 1898 — and repeal forced on Iran by Western powers after World War I to keep the market open for European dye works. (A harsher penalty — the dyer’s hand — circulates in modern retellings and is <em>not</em> in the sources quoted here; we say so rather than print it.)</p>'
        . '<p>For the reading of any pair above against white or black text, use the <a href="/contrast/">checker</a>; the full named-color registry behind this page’s approximations is the <a href="/colors/">values table</a>. Related long read: <a href="/guides/persian-rug-dyes/">Persian rug colors: what the 1903 books actually say</a>.</p>';

    $ld = json_encode([
        '@context' => 'https://schema.org', '@type' => 'Dataset',
        'name' => $title, 'url' => SITE_ORIGIN . $url, 'description' => $desc,
        'dateModified' => PRUG_DATE, 'isBasedOn' => PRUG_SRC,
        'creativeWorkStatus' => 'approximations of documented historical dye processes',
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $href = '<link rel="alternate" hreflang="en" href="' . h(SITE_ORIGIN . $url) . '">' . "\n"
        . '<link rel="alternate" hreflang="x-default" href="' . h(SITE_ORIGIN . $url) . '">';
    $o = htmlHead('en', $title, $desc, $url, $href, '<script type="application/ld+json">' . $ld . '</script>');
    $o .= '<body data-slug="persian-rug">' . "\n" . siteHeader('en', '') . $body
        . '</body>' . "\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

<?php
declare(strict_types=1);
/**
 * M408① — 和色（日本の伝統色）真面：/jp/traditional-colors/
 * 数据 = YijiaDuan/nihon-colors（MIT，217 色，字段 漢字/かな/ローマ字/hex/由來）。
 * 权利链处置（调研 #24）：不整表转抄任何受版权书目；本集为 MIT 汇编件，
 * 色值注「和色大辞典／日本の伝統色」通行标准，由来逐条随页展示＝每条出处注。
 * JIS Z 8102 只作体系存在引用锚，不抄表。
 * 中国伝統色 mirror hub 已迁 /jp/chinese-traditional-colors/（降级不删，老板令）。
 */

const NIHON_DATE = '2026-12-24';
const NIHON_JSON = __DIR__ . '/../database/nihon_colors.json';

/** 九卷：数据内 name 为汉字（日中同形），此表补よみ・罗马字与本页日文导语 */
function nihonGroupsJa(): array
{
    return [
        'aka'    => ['よみ' => 'あか', 'lead' => '桜から茜まで。赤は、日本で最も古い感情の色です。'],
        'ao'     => ['よみ' => 'あお', 'lead' => '空と水と藍。日本の「青」は緑をも含みます。'],
        'kuro'   => ['よみ' => 'くろ', 'lead' => '墨と漆。黒は格と静けさの色です。'],
        'shiro'  => ['よみ' => 'しろ', 'lead' => '白は、日本では「未染」そのもの。奥ゆかしさの色です。'],
        'murasaki'=> ['よみ' => 'むらさき', 'lead' => '高貴の色。根彩の紫は平安の位を左右しました。'],
        'midori' => ['よみ' => 'みどり', 'lead' => '若草から深松まで。緑は日本の日常の色です。'],
        'kachi'  => ['よみ' => 'かちどき', 'lead' => '勝色。武家の晴れの色彩です。'],
        'nara'   => ['よみ' => 'ならちゃ', 'lead' => '茶の本場・奈良の系統。侘びの色の底图库です。'],
        'cha'    => ['よみ' => 'ちゃ', 'lead' => '水墨と茶碗の色。日本の侘・寂を形づくった系列です。'],
    ];
}

function nihonData(): array
{
    static $cache = null;
    if ($cache === null) {
        $j = json_decode((string) @file_get_contents(NIHON_JSON), true);
        $cache = is_array($j) ? $j : [];
    }
    return $cache;
}

function renderNihonColors(): string
{
    $groups = nihonData();
    if ($groups === []) { return ''; }
    $total = 0;
    foreach ($groups as $g) { $total += count($g['colors'] ?? []); }
    $title = '和色（日本の伝統色）' . $total . ' — 漢字・かな・ローマ字・HEX と由来 — Analogous Colors'; // C-15 A5：品牌尾同律
    $desc = '日本の伝統色（和色）' . $total . ' 条の登録簿：色名（漢字）・ふりがな・ローマ字・通行標準の HEX 値と、一条ごとの由来注を掲載。九つの色系統に分けて、浅い色から並べています。';
    $url = '/jp/traditional-colors/';

    $jaMap = nihonGroupsJa();
    $body = "\n<style>\n"
        . '.nh-note{background:#f6f8fb;border:1px solid #e2e8f0;border-radius:12px;padding:12px 14px;font-size:.88rem;margin:14px 0}'
        . '.nh-sec{margin:26px 0 8px}'
        . '.nh-lead{color:#475569;font-size:.92rem;margin:2px 0 10px}'
        . '.nh-tbl{width:100%;border-collapse:collapse;font-size:.86rem}'
        . '.nh-tbl th{text-align:left;font-weight:600;color:#334155;border-bottom:1.5px solid #cbd5e1;padding:6px 8px}'
        . '.nh-tbl td{border-bottom:1px solid #eef1f5;padding:6px 8px;vertical-align:middle}'
        . '.nh-sw{display:inline-block;width:34px;height:22px;border-radius:5px;border:1px solid #0002;vertical-align:middle}'
        . '.nh-hex{font-family:ui-monospace,Menlo,Consolas,monospace}'
        . '.nh-kana{color:#475569}'
        . '.nh-rom{color:#64748b;font-family:ui-monospace,monospace;font-size:.8rem}'
        . '@media (max-width:720px){.nh-tbl td,.nh-tbl th{padding:5px 4px}.nh-rom{display:none}}'
        . "</style>\n<main id=\"main\" class=\"wrap\">\n"
        . '<h1>' . h($title) . '</h1>' . "\n"
        . '<p class="lead">和色（にほんいろ／わしょく）は、飛鳥・平安の装束色から江戸の染物、現代の JIS 慣用色名まで、日本で受け継がれてきた色名の体系です。'
        . '本ページは公開の和色コレクションを整理した <strong>' . $total . ' 条の登録簿</strong>で、各項目に <strong>漢字・ふりがな・ローマ字・通行標準の HEX 値・由来</strong>を付けました。九つの色系統ごとに、薄い色から順に並べています。</p>' . "\n"
        . '<p class="nh-note">出典と製作体制：色データは OSS 集『和色谱』（YijiaDuan/nihon-colors、MIT ライセンス）の整理にもとづき、色値は『和色大辞典』『日本の伝統色』で流通する標準値を採りました。各項目の由来注がそのまま出典注です。'
        . '体系の参照点として JIS Z 8102（物体色の慣用色名）にふれますが、本文は規格表の転載ではありません。日本語の导语・注記は本サイト独自の執筆です。</p>' . "\n";

    foreach ($groups as $g) {
        $key = (string) ($g['key'] ?? '');
        $ja = $jaMap[$key] ?? null;
        $gname = (string) ($g['name'] ?? $key);
        $count = count($g['colors'] ?? []);
        $body .= '<h2 class="nh-sec" id="' . h($key) . '">' . h($gname) . ($ja !== null ? '<span class="nh-kana">（' . h($ja['よみ']) . '）</span>' : '')
            . ' <small style="color:#64748b;font-weight:400">' . $count . ' 色</small></h2>' . "\n";
        if ($ja !== null) { $body .= '<p class="nh-lead">' . h($ja['lead']) . '</p>' . "\n"; }
        $body .= '<table class="nh-tbl"><thead><tr><th>色</th><th>漢字</th><th>ふりがな</th><th class="nh-rom">ローマ字</th><th>HEX</th><th>由来（出典整理文・中国語）</th></tr></thead><tbody>' . "\n";
        foreach ($g['colors'] ?? [] as $c) {
            $hex = strtoupper((string) ($c['hex'] ?? ''));
            $body .= '<tr><td><span class="nh-sw" style="background:' . h($hex) . '"></span></td>'
                . '<td><b>' . h((string) ($c['name'] ?? '')) . '</b></td>'
                . '<td class="nh-kana">' . h((string) ($c['kana'] ?? '')) . '</td>'
                . '<td class="nh-rom">' . h((string) ($c['romaji'] ?? '')) . '</td>'
                . '<td class="nh-hex">' . h($hex) . ' <button type="button" class="btn btn-ghost" data-copy="' . h($hex) . '" title="HEX をコピー">⧉</button></td>'
                . '<td>' . h((string) ($c['note'] ?? '')) . '</td></tr>' . "\n";
        }
        $body .= '</tbody></table>' . "\n";
    }

    $body .= '<h2>値の作り方と権利</h2>'
        . '<p>HEX 値は、和色辞典類で広く使われる標準値を OSS 集（MIT）経由で整列させたものです。書物そのものの表を転載したものではありません。'
        . '由来列は同集の中国語整理文を原文のまま掲載しています（翻訳ではなく引用です）。色の実測・比較には <a href="/jp/contrast/">コントラスト検査</a> と <a href="/jp/color-converter/">色変換</a> が使えます。</p>'
        . '<p>関連：<a href="/jp/chinese-traditional-colors/">中国伝統色（同サイト登録簿）</a> ・ <a href="/jp/colors/">色一覧</a> ・ <a href="/jp/color-meanings/">色の意味</a></p>';

    $ld = json_encode([
        '@context' => 'https://schema.org', '@type' => 'CollectionPage',
        'name' => $title, 'url' => SITE_ORIGIN . $url, 'description' => $desc,
        'dateModified' => NIHON_DATE,
        'isBasedOn' => ['https://github.com/YijiaDuan/nihon-colors', 'JIS Z 8102（体系参照のみ）'],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $href = '<link rel="alternate" hreflang="ja" href="' . h(SITE_ORIGIN . $url) . '">';
    $o = htmlHead('jp', $title, $desc, $url, $href, '<script type="application/ld+json">' . $ld . '</script>');
    $o .= '<body data-slug="nihon-jp">' . "\n" . siteHeader('jp', '') . $body
        . '</body>' . "\n" . siteFooter('jp') . "\n</html>\n";
    return $o;
}

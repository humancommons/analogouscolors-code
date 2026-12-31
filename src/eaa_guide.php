<?php
declare(strict_types=1);
/**
 * /eaa-guide/ —— EAA 白话指南（B10）：EN 301 549 / Directive (EU) 2019/882 翻成人话的十条清单。
 * 官方源仅用已核 URL（name DE 一手源 + 常引规范地址）；措辞＝帮人不吓人；
 * 读完直通 /accessibility-statement/ 生成器（互链＝令内要求）。en-only（法条面向 EU 站主，英文为工作语言）。
 */
require_once __DIR__ . '/render.php';
require_once __DIR__ . '/eg_i18n.php';

function renderEaaGuide(string $lang = 'en', string $origin = ''): string
{
    $origin = $origin !== '' ? rtrim($origin, '/') : SITE_ORIGIN;
    $L = isset(EG_I18N[$lang]) ? EG_I18N[$lang] : EG_I18N['en'];
    $lang = isset(EG_I18N[$lang]) ? $lang : 'en';
    $url = $origin . '/eaa-guide/';
    $title = $L['title'];
    $desc = $L['desc'];

    $urls = [
        'https://eur-lex.europa.eu/eli/dir/2019/882/oj',
        'https://www.gesetze-im-internet.de/bfsgv/BFSGV.pdf',
        'https://www.etsi.org/deliver/etsi_en/301500_301599/301549/03.02.01_60/en_301549v030201p.pdf',
        'https://www.w3.org/TR/WCAG21/',
        '/safe-analogous/',
        'https://www.bundesfachstelle-barrierefreiheit.de/SharedDocs/Downloads/DE/BFSG-Newsletter/bfsg-newsletter-3-2026.pdf',
        'https://www.w3.org/TR/WCAG21/',
        'https://www.etsi.org/deliver/etsi_en/301500_301599/301549/03.02.01_60/en_301549v030201p.pdf',
        '/accessibility-statement/',
        'https://www.bundesfachstelle-barrierefreiheit.de/SharedDocs/Downloads/DE/BFSG-Newsletter/bfsg-newsletter-1-2025.pdf',
    ];
    $items = [];
    foreach ($L['items'] as $k => $row) {
        $items[] = [$row[0], $row[1], $row[2], $urls[$k]];
    }

    $hl = '';
    foreach (array_intersect(BAKE_KEEP, array_keys(EG_I18N)) as $hlg) {
        $hl .= '<link rel="alternate" hreflang="' . h(HTML_LANG[$hlg]) . '" href="' . h($origin . ($hlg === 'en' ? '/' : '/' . $hlg . '/') . 'eaa-guide/') . '">' . "\n";
    }
    $hl .= '<link rel="alternate" hreflang="x-default" href="' . h($url) . '">';

    $ld = '<script type="application/ld+json">' . json_encode([
        '@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $title, 'url' => $url,
        'author' => ['@type' => 'Organization', 'name' => 'Analogous Colors'], 'dateModified' => '2026-12-21',
        'about' => ['@type' => 'Thing', 'name' => 'European Accessibility Act'],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";

    $o = htmlHead($lang, $title, $desc, $url, $hl, $ld);
    $o .= '<body data-slug="eaa-guide" data-lang="' . h($lang) . '">' . "\n" . siteHeader($lang, '');
    $o .= '<main id="main" class="wrap"><h1>' . h($L['h1']) . '</h1>'
        . '<p class="lead">' . $L['lead'] . '</p>'
        . '<p class="cvt-disp">' . $L['caveat'] . '</p><ol class="eaa-list">';
    foreach ($items as [$h, $body, $srcName, $srcUrl]) {
        $o .= '<li><h2>' . h($h) . '</h2><p>' . h($body)
            . ' <a href="' . h($srcUrl) . '"' . (str_starts_with($srcUrl, $origin) ? '' : ' rel="noopener"') . '>' . h($srcName) . '</a>.</p></li>';
    }
    $o .= '</ol>'
        . '<h2>' . h($L['startH']) . '</h2><p>' . $L['startP'] . '</p>'
        . '</main>' . siteFooter($lang) . "\n</html>\n";
    return $o;
}

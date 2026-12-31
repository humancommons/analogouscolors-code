<?php
declare(strict_types=1);
/**
 * 卡3 #82 GEO 门面 —— 页面伴生 .md 直出版（构建期产物，纯静态，零 Worker）。
 *
 * 制式（12-24 规格卡＋下载件自带官网令＋总管裁定②）：
 *   - 头部一行 = Source: <页面 www URL> · License: CC BY 4.0 (data) / MIT (code)（与署名令合并，只出一行）
 *   - 站内链接一律升为 https://www.analogouscolors.com/... 全形；
 *   - 站外链接降级为纯文本（红线：md 内只出现自家 www 域，零其他站链接）；
 *   - 交互噪声剔除：button/nav/script/style/select/input/form/svg/img/语言切换。
 */

/** HTML → 伴生 Markdown（只取 <main>，其余 chrome 不进正文）。 */
function geo_main_to_md(string $html, string $url): string
{
    $prev = libxml_use_internal_errors(true);
    $d = new DOMDocument();
    $d->loadHTML('<?xml encoding="utf-8"?><!DOCTYPE html>' . $html, LIBXML_NOERROR | LIBXML_NOWARNING);
    libxml_clear_errors();
    libxml_use_internal_errors($prev);
    $xp = new DOMXPath($d);
    $main = $xp->query('//main')->item(0);
    if (!$main) { return ''; }
    foreach (['//nav', '//button', '//script', '//style', '//noscript', '//select', '//input', '//form', '//svg', '//img',
        '//*[contains(@class,"btnrow")]', '//*[contains(@class,"langs")]', '//*[contains(@class,"lsw")]',
        '//*[contains(@class,"elder-ctl")]', '//*[contains(@class,"adslot")]', '//*[contains(@id,"ad-")]',
        '//label', '//iframe'] as $q) {
        foreach ($xp->query($q) as $n) { if ($n->parentNode) { $n->parentNode->removeChild($n); } }
    }

    $inline = null;
    $inline = static function (DOMNode $n) use (&$inline): string {
        $t = '';
        foreach ($n->childNodes as $c) {
            if ($c->nodeType === XML_TEXT_NODE) { $t .= $c->nodeValue; continue; }
            if ($c->nodeType !== XML_ELEMENT_NODE) { continue; }
            $tag = strtolower($c->nodeName);
            if ($tag === 'code') { $v = trim($c->textContent); $t .= $v !== '' ? '`' . $v . '`' : ''; continue; }
            if ($tag === 'a') {
                $txt = trim($c->textContent);
                $href = (string) $c->getAttribute('href');
                if ($txt === '') { continue; }
                if ($href === '' || $href[0] === '#') { $t .= $txt; continue; }
                if (preg_match('~^https?://~i', $href)) {
                    $host = strtolower((string) parse_url($href, PHP_URL_HOST));
                    if ($host === 'www.analogouscolors.com' || $host === 'analogouscolors.com') {
                        $t .= '[' . $txt . '](https://www.analogouscolors.com' . (string) parse_url($href, PHP_URL_PATH) . ')';
                    } else {
                        $t .= $txt;
                    }
                    continue;
                }
                $p = $href[0] === '/' ? $href : '/' . $href;
                $t .= '[' . $txt . '](https://www.analogouscolors.com' . $p . ')';
                continue;
            }
            if ($tag === 'strong' || $tag === 'b') { $t .= '**' . $inline($c) . '**'; continue; }
            if ($tag === 'em' || $tag === 'i') { $t .= '*' . $inline($c) . '*'; continue; }
            $t .= $inline($c);
        }
        return $t;
    };

    $out = [];
    $block = null;
    $block = static function (DOMNode $el) use (&$block, $inline, &$out): void {
        $tag = strtolower($el->nodeName);
        if (in_array($tag, ['h1', 'h2', 'h3', 'h4'], true)) {
            $txt = preg_replace('~\s+~u', ' ', trim($inline($el)));
            if ($txt !== '') { $out[] = str_repeat('#', (int) substr($tag, 1)) . ' ' . $txt; }
            return;
        }
        if ($tag === 'p') {
            $txt = preg_replace('~\s+~u', ' ', trim($inline($el)));
            if ($txt !== '') { $out[] = $txt; }
            return;
        }
        if ($tag === 'ul' || $tag === 'ol') {
            $i = 1;
            foreach ($el->childNodes as $li) {
                if ($li->nodeType === XML_ELEMENT_NODE && strtolower($li->nodeName) === 'li') {
                    $txt = preg_replace('~\s+~u', ' ', trim($inline($li)));
                    if ($txt !== '') { $out[] = ($tag === 'ol' ? $i++ . '. ' : '- ') . $txt; }
                }
            }
            $out[] = '';
            return;
        }
        if ($tag === 'table') {
            $rows = [];
            foreach ($el->getElementsByTagName('tr') as $tr) {
                $cells = [];
                foreach ($tr->getElementsByTagName('th') as $th) { $cells[] = str_replace('|', '\\|', trim(preg_replace('~\s+~u', ' ', $inline($th)))); }
                foreach ($tr->getElementsByTagName('td') as $td) { $cells[] = str_replace('|', '\\|', trim(preg_replace('~\s+~u', ' ', $inline($td)))); }
                if ($cells) { $rows[] = $cells; }
            }
            if ($rows) {
                $w = max(array_map('count', $rows));
                foreach ($rows as $ri => $r) {
                    $r = array_pad($r, $w, '');
                    $out[] = '| ' . implode(' | ', $r) . ' |';
                    if ($ri === 0) { $out[] = '|' . str_repeat(' --- |', $w); }
                }
                $out[] = '';
            }
            return;
        }
        if ($tag === 'details') {
            foreach ($el->childNodes as $c) {
                if ($c->nodeType === XML_ELEMENT_NODE && strtolower($c->nodeName) === 'summary') {
                    $sum = trim(preg_replace('~\s+~u', ' ', $inline($c)));
                    if ($sum !== '') { $out[] = '### ' . $sum; }
                    $c->parentNode->removeChild($c);
                    break;
                }
            }
            foreach ($el->childNodes as $c) { if ($c->nodeType === XML_ELEMENT_NODE) { $block($c); } }
            return;
        }
        if ($tag === 'pre') {
            $txt = rtrim($el->textContent, "\n");
            if (trim($txt) !== '') { $out[] = "```\n" . $txt . "\n```"; }
            return;
        }
        if ($tag === 'hr') { $out[] = '---'; return; }
        if (in_array($tag, ['div', 'section', 'article', 'figure', 'blockquote'], true)) {
            $hasBlock = false;
            foreach ($el->childNodes as $c) {
                if ($c->nodeType === XML_ELEMENT_NODE && in_array(strtolower($c->nodeName), ['h1', 'h2', 'h3', 'h4', 'p', 'ul', 'ol', 'table', 'details', 'div', 'section', 'article', 'blockquote', 'pre', 'hr'], true)) { $hasBlock = true; break; }
            }
            if ($hasBlock) { foreach ($el->childNodes as $c) { if ($c->nodeType === XML_ELEMENT_NODE) { $block($c); } } return; }
            $txt = preg_replace('~\s+~u', ' ', trim($inline($el)));
            if ($txt !== '') { $out[] = $txt; }
            return;
        }
        if (in_array($tag, ['a', 'span', 'strong', 'em', 'code', 'b', 'i', 'small', 'label'], true)) {
            $txt = preg_replace('~\s+~u', ' ', trim($inline($el)));
            if ($txt !== '') { $out[] = $txt; }
            return;
        }
        foreach ($el->childNodes as $c) { if ($c->nodeType === XML_ELEMENT_NODE) { $block($c); } }
    };

    $h1 = $xp->query('//h1')->item(0);
    if ($h1) { $out[] = '# ' . trim(preg_replace('~\s+~u', ' ', $inline($h1))); }
    foreach ($main->childNodes as $c) {
        if ($c->nodeType === XML_ELEMENT_NODE) { $block($c); }
    }
    $seen = []; $uniq = [];
    foreach ($out as $line) {
        $k = trim($line);
        if ($k === '' || isset($seen[$k])) { continue; }
        $seen[$k] = 1; $uniq[] = rtrim($line);
    }
    $title = '';
    foreach ($uniq as $l) { if (strncmp($l, '# ', 2) === 0) { $title = substr($l, 2); break; } }
    $head = '> Source: ' . $url . ' · License: CC BY 4.0 (data) / MIT (code)';
    if ($title !== '') { $head .= ' · ' . $title; }
    $body = [];
    foreach ($uniq as $l) {
        if ($l === '') { continue; }
        if ($l === ('# ' . $title)) { continue; }
        $body[] = $l;
    }
    return $head . "\n\n" . implode("\n\n", $body) . "\n";
}

/** 该相对目录是否出伴生 .md（先英语面核心页，控文件数＝CF 2 万上限留余量）。 */
/** C-14 孪生增量止血（老板 12-26 裁，总管票①）：四语面（cn/tw/jp/kr）孪生
 *  只认 database/md-legacy-4lang.txt 冻结存量——新增页不出孪生；en 面不受闸。
 *  快照缺失＝闸不生效（回退旧行为，关一支不炸多支）。存量一刀不切。 */
function geo_md_frozen4(): ?array
{
    static $fz = false;
    if ($fz !== false) { return $fz; }
    $f = dirname(__DIR__) . '/database/md-legacy-4lang.txt';
    if (!is_file($f)) { return $fz = null; }
    $set = [];
    foreach (file($f, FILE_IGNORE_NEW_LINES) as $l) {
        $l = trim((string) $l);
        if ($l === '' || $l[0] === '#') { continue; }
        $set[$l] = 1;
    }
    return $fz = $set;
}

function geo_md_welcome(string $relDir): bool
{
    $d = trim($relDir, '/');
    if (str_contains($d, '.')) { return false; }
    if (preg_match('~^(de|es|fr|pt|it|id|ru)(/|$)~', $d)) { return false; } // Q77：退役面无本语页，不出 md
    if (preg_match('~^(cn|tw|jp|kr)(/|$)~', $d)) { // C-14：四语面增量止血＝只认冻结存量
        $fz = geo_md_frozen4();
        if ($fz === null) { return true; } // 快照缺失回退旧行为（不炸）
        return isset($fz[$d]) || $d === '';
    }
    $skip = ['assets', 'files', 'data', 'feed', 'amp', 'offline'];
    foreach ($skip as $s) { if ($d === $s || str_starts_with($d, $s . '/')) { return false; } }
    return true;
}

/** head 伴生链：仅会真正出 .md 的页面挂链（en 面＋非 noindex＋非资产/数据目录）。 */
function geo_md_alternate_link(string $lang, string $canonical, bool $noindex = false): string
{
    if ($noindex || !in_array($lang, ['en', 'cn', 'tw', 'jp', 'kr'], true)) { return ''; } // Q77：五语面 head 伴生链（老面退役不出）
    $path = (string) parse_url($canonical, PHP_URL_PATH);
    $dir = trim($path, '/');
    if (!geo_md_welcome($dir)) { return ''; }
    $href = ($dir === '' ? '/index.md' : '/' . $dir . '.md');
    return '<link rel="alternate" type="text/markdown" href="' . h($href) . '">' . "\n";
}

/** 卡3③：robots.txt 单源文案（build 写盘＋dev 现服共用，防两面漂移）。
 *  12-24 总管裁定②：GEO＝老板定的渠道，search 类显式放行、training 类不屏蔽全放；30 天数据再复算。 */
function geo_robots_txt(string $origin): string
{
    return "User-agent: *\nAllow: /\n\n"
        . "# Content-Signal (owner intent 2026-12-25, per 调研#34 定案 L120): search allowed, ai-train allowed, use=reference\n"
        . "Content-Signal: ai-train=yes, search=yes, use=reference\n\n"
        . "# AI search / answer engines (explicit)\n"
        . "User-agent: OAI-SearchBot\nAllow: /\n\n"
        . "User-agent: Claude-SearchBot\nAllow: /\n\n"
        . "User-agent: PerplexityBot\nAllow: /\n\n"
        . "User-agent: Google-Extended\nAllow: /\n\n"
        . "User-agent: ChatGPT-User\nAllow: /\n\n"
        . "# Model-training crawlers: not blocked (site owner ruling 2026-12-24; revisit with 30-day traffic data)\n"
        . "User-agent: GPTBot\nAllow: /\n\n"
        . "User-agent: ClaudeBot\nAllow: /\n\n"
        . "User-agent: anthropic-ai\nAllow: /\n\n"
        . "User-agent: CCBot\nAllow: /\n\n"
        . "# Machine-readable mirrors: /llms.txt, /llms-full.txt, and per-page .md companions (link rel=\"alternate\" type=\"text/markdown\")\n"
        . "Sitemap: " . $origin . "/sitemap.xml\n";
}

/** dist 目录内批量出伴生件：扫 index.html → 同层 <name>.md（根层写 <dir>.md）。返回写数。 */
function geo_emit_md(string $dist): int
{
    require_once __DIR__ . '/geo_md.php';
    $n = 0;
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dist, FilesystemIterator::SKIP_DOTS));
    $files = [];
    foreach ($it as $f) { if (strtolower($f->getFilename()) === 'index.html') { $files[] = $f->getPathname(); } }
    sort($files);
    foreach ($files as $p) {
        $rel = str_replace('\\', '/', substr($p, strlen($dist)));
        $dir = trim(dirname($rel), '/');
        if (!geo_md_welcome($dir)) { continue; }
        $html = (string) file_get_contents($p);
        $url = SITE_ORIGIN . ($dir === '' ? '/' : '/' . $dir . '/');
        $md = geo_main_to_md($html, $url);
        if (strlen($md) < 600) { continue; }                                   // 薄页不出（宁缺勿噪音）
        if (!preg_match('~^> Source: https://www\.analogouscolors\.com/~', $md)) { continue; }
        $dest = $dir === '' ? $dist . '/index.md' : dirname($p) . '.md';
        file_put_contents($dest, $md);
        $n++;
    }
    return $n;
}

/** Q58-③：烤内对账——凡 head 声明了 text/markdown alternate 而 .md 实物未出（薄页/缺 Source 头被跳）
 *  的页面，当场剥该声明。方向唯一（以实物裁声明），杜绝 HD-1 同款"孤儿 alt"再现。 */
function geo_reconcile_md_alternates(string $dist): int
{
    $stripped = 0;
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dist, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $f) {
        if (strtolower($f->getFilename()) !== 'index.html') { continue; }
        $h = (string) file_get_contents($f->getPathname());
        if (!str_contains($h, 'text/markdown')) { continue; }
        $new = preg_replace_callback(
            '~<link rel="alternate" type="text/markdown" href="([^"]+)">\n?~',
            function (array $m) use ($dist, &$stripped): string {
                $rel = rawurldecode((string) parse_url((string) $m[1], PHP_URL_PATH));
                $fp = $dist . str_replace('/', DIRECTORY_SEPARATOR, $rel);
                if (is_file($fp)) { return $m[0]; }
                $stripped++;
                return '';
            },
            $h
        );
        if (is_string($new) && $new !== $h) { file_put_contents($f->getPathname(), $new); }
    }
    return $stripped;
}

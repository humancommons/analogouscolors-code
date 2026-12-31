<?php
declare(strict_types=1);
/**
 * C-15 批三显示面统一闸（M4/M5/M6/L7 一面一断言＋P3 文案对齐）。
 * 断言口径＝静态页文本（模板存在性）；运行时 JSON 合法性由 tools/disp_mirror.js
 * 对 sa11y.audit 产物真 parse（M191 trailing-comma 教训：导出面必须 parse）。
 */
require_once __DIR__ . '/config_truth.php'; // 段三主页定案闸：truthHas/renderTools 依赖
require_once __DIR__ . '/image_picker.php';
require_once __DIR__ . '/name_finder.php';
require_once __DIR__ . '/color_names_page.php';
require_once __DIR__ . '/concept.php';
require_once __DIR__ . '/color_scale.php';
require_once __DIR__ . '/color_wheel.php';
require_once __DIR__ . '/bulk_converter.php';

function disp_gate(): int
{
    $bad = 0;
    $checks = [
        ['image-picker', 'renderImagePicker', ['function ipLch', 'icp-lchbtn', 'code class="ip-lch"']],
        ['name-finder', 'renderNameFinder', ['function nfLch', 'nf-lch']],
        ['color-names', 'renderColorNamesPage', ['function cnpLch', 'cnp-lch']],
    ];
    foreach ($checks as [$nm, $fn, $marks]) {
        $page = $fn('en', 'https://www.analogouscolors.com');
        foreach ($marks as $m) {
            if (strpos($page, $m) === false) { echo "FAIL disp@$nm: missing [" . $m . "]\n"; $bad++; }
        }
    }
    // L7：concept SSR chip title 含 L/C/H 式样
    $cp = renderConcept('en', 'https://www.analogouscolors.com');
    if (!preg_match('/title="[^"]* · L \d\.\d+ C /u', $cp)) { echo "FAIL disp@concept: chip LCH title pattern gone\n"; $bad++; }
    // P3：skip 文案与 FAQ 同步为精确能力清单（Q-8 裁决：改文案勿改引擎）
    $bp = renderBulkConverter('en', 'https://www.analogouscolors.com');
    if (strpos($bp, 'accepted per line: HEX, rgb(), hsl(), oklch(), or one of 26 names') === false) { echo "FAIL disp@p3: skip copy not aligned\n"; $bad++; }
    if (strpos($bp, 'not a HEX/rgb/hsl/oklch value') !== false) { echo "FAIL disp@p3: old overselling copy remains\n"; $bad++; }
    // C-16/M3：三工具面顶部模拟条（全词唯一靶 data-cvd-mini=，一面一发）
    $faces = [
        ['scale', renderColorScale('en', 'https://www.analogouscolors.com')],
        ['wheel', renderColorWheel('en', 'https://www.analogouscolors.com')],
        ['concept', $cp],
    ];
    foreach ($faces as [$nm, $pg]) {
        if (strpos($pg, 'data-cvd-mini="deuteranopia"') === false || strpos($pg, 'data-cvd-mini-bar="1"') === false) {
            echo "FAIL c16@mini-" . $nm . ": cvd mini bar missing\n"; $bad++;
        }
    }
    // C-16/M4：sa11y 四模口径（t 数组补 achromatopsia，同源引擎零第二套算）
    $sa = (string) file_get_contents(__DIR__ . '/assets/sa11y.js');
    if (strpos($sa, "var t=['protanopia','deuteranopia','tritanopia','achromatopsia']") === false) { echo "FAIL c16@m4: sa11y achroma not wired\n"; $bad++; }
    // C-17：SKILL.md frontmatter（主规范 MUST 双字段）＋ build 接线（v0.2.0 $schema 串）＋ data 页互链
    $sk = (string) file_get_contents(dirname(__DIR__) . '/SKILL.md');
    if (!preg_match('/^---\nname: color-lookup\n/su', $sk)) { echo "FAIL c17@skill: frontmatter name line missing\n"; $bad++; }
    if (strpos($sk, 'description:') === false) { echo "FAIL c17@skill: frontmatter description missing\n"; $bad++; }
    $bl = (string) file_get_contents(__DIR__ . '/build.php');
    if (strpos($bl, 'discovery/0.2.0/schema.json') === false) { echo "FAIL c17@build: index.json generation unwired\n"; $bad++; }
    $dp = dataset_page('https://www.analogouscolors.com', 521, 1000);
    // 精确整串断言（M202 教训镜像：双址同段时弱靶被任一残留子串糊弄——红测逼出的闸强度升级）
    if (strpos($dp, '<a href="/.well-known/agent-skills/index.json"><code>/.well-known/agent-skills/index.json</code></a>') === false || strpos($dp, 'For agents') === false) { echo "FAIL c17@data: agent cross-links missing\n"; $bad++; }
    // C-18B：六新条锚（豇豆红全词唯一靶=拼音路由）＋tsv 对账（in_trad=Y 行数=ingested 现数）
    $tradOk = false;
    foreach (TRAD as $t) { if ($t['pinyin'] === 'jiangdouhong' && $t['hex'] === '#B4536C' && $t['name'] === '豇豆红') { $tradOk = true; } }
    if (!$tradOk) { echo "FAIL c18b@trad: jiangdouhong row drifted\n"; $bad++; }
    foreach (['zengqing', 'kongqing', 'salan', 'jiangdouhong', 'yanzhishui', 'yanghong'] as $py) {
        $found = false; foreach (TRAD as $t) { if ($t['pinyin'] === $py) { $found = true; break; } }
        if (!$found) { echo "FAIL c18b@pinyin: $py missing\n"; $bad++; }
    }
    if (strpos(file_get_contents(dirname(__DIR__) . '/src/traditional.php'), "name'=>'甜白") !== false) { echo "FAIL c18b@dedup: 甜白行应撤（填白同源）\n"; $bad++; }
    // C-20：accent-link 拆分双向锚（链接域用新变量、按钮域维持亮蓝——改回即点名）
    $css = (string) file_get_contents(__DIR__ . '/assets/style.css');
    if (strpos($css, '--accent:#185fa5;--accent-link:#10487f;') === false || strpos($css, 'a{color:var(--accent-link);') === false) { echo "FAIL c20@link-split: accent-link not wired\n"; $bad++; }
    if (strpos($css, '.download-button{display:inline-block;padding:9px 16px;border-radius:7px;background:var(--accent);') === false) { echo "FAIL c20@button-domain: buttons must keep light accent\n"; $bad++; }
    $ap = renderA11yAudit('cn', 'https://www.analogouscolors.com');
    if (strpos($ap, 'data-selfnote="1"') === false || strpos($ap, '4.88:1') === false) { echo "FAIL c20@selfnote: audit note missing\n"; $bad++; }
    // Q-17 目检整改·常驻 CJK 断言：核心 en 面可见文本零汉字/谚文（人名章段带 data-name-seal 豁免，摘标记即红）
    $enFaces = [
        'color-odds' => renderColorOdds('en', 'https://www.analogouscolors.com'),
        'about' => pageAbout('en'),
        'concept' => $cp ?? '',
    ];
    foreach ($enFaces as $nm => $pgx) {
        if ($pgx === '') { continue; }
        $body = preg_replace("/<span[^>]*data-name-seal[^>]*>.*?<\/span>/isu", "", $pgx);
        // 12-22 急单：语言切换器＝功能件（endonym 业界通例，老板自称制令优先），块级豁免与人名 seal 同理
        $body = preg_replace("/<div[^>]*data-langswitch[^>]*>.*?<\/div>/isu", "", $body);
        $body = preg_replace("/<(script|style)[^>]*>.*?<\/\\1>/isu", "", $body);
        $vis = strip_tags($body);
        if (preg_match("/[\x{4e00}-\x{9fff}\x{AC00}-\x{D7AF}]/u", $vis)) { echo "FAIL cjk@en-leak: " . $nm . " visible CJK/hangul\n"; $bad++; }
    }
    // B 单闸：交互增强件在位（点外收起＋Esc＋焦点归还＝details 原生之外的三件）
    if (strpos(siteHeader('en'), "Escape") === false || strpos(siteHeader('en'), "!d.contains(e.target)") === false) { echo "FAIL sw-nav: nav-more outside-click/Esc handler missing\n"; $bad++; }
    // B 单死链探测：guides 只准出现在已建面。窗单 C-11 起 tw/kr 已成面（W1），黑名单只余退役语面；再入面先改此账
    foreach (['de', 'es', 'fr', 'pt'] as $gl) {
        if (preg_match("#href=\"/" . $gl . "/guides/\"#", siteHeader($gl))) { echo "FAIL nav-deadlink@$gl: guides link on unbuilt face\n"; $bad++; }
    }
    // 12-22 深夜终审口径：非中文 locale 引文内容零 CJK（渲染出口直接断言；切换器＝data-langswitch 白名单，dist 全站逐页另扫 cjk_zero_scan）
    $zhProbe = ["繎者", "南方谓之赤", "雨过天青", "齐桓公好服紫"];
    foreach (["en", "de", "es", "fr", "pt", "ru", "it", "id", "nl", "pl", "tr", "jp", "kr"] as $zl) {
        $zq = renderQuotes($zl, "crimson", ["local" => ["en" => "crimson"]]) . renderHome($zl, []);
        $zq = preg_replace("/<div[^>]*data-langswitch[^>]*>.*?<\/div>/isu", "", $zq);
        $zq = preg_replace("/<(script|style)[^>]*>.*?<\/\\1>/isu", "", $zq);
        $zv = strip_tags($zq);
        if (in_array($zl, ["jp", "kr"], true)) {
            foreach ($zhProbe as $zpp) { if (strpos($zv, $zpp) !== false) { echo "FAIL zero-cjk@$zl: zh quote sentence present\n"; $bad++; break; } }
        } elseif (preg_match("/[\x{4e00}-\x{9fff}]/u", $zv)) {
            preg_match_all("/[\x{4e00}-\x{9fff}]+/u", $zv, $zmm);
            echo "FAIL zero-cjk@$zl: " . implode(",", array_slice(array_unique($zmm[0]), 0, 3)) . "\n"; $bad++;
        }
    }
    // 12-22 二档 header 重设计常驻闸：en＝顶4+details面板（href 集合零删，golden26 含 /guides/）；非 en＝无 nav-more
    $hx = siteHeader('en');
    if (strpos($hx, '<details class="nav-more">') === false) { echo "FAIL hdr2@en: details panel missing\n"; $bad++; }
    if (substr_count($hx, '<h4>') !== 4) { echo "FAIL hdr2@en: panel group count != 4\n"; $bad++; }
    $GOLD26 = ["/", "/colors/", "/cmyk/", "/downloads/", "/data/", "/color-names/", "/analogous/", "/safe-analogous/", "/color-scale/", "/color-converter/", "/bulk-converter/", "/image-color-picker/", "/my-palettes/", "/colors-that-go-with/", "/contrast/", "/color-name-finder/", "/guides/", "/accessibility-checker/", "/color-blindness/", "/cvd-viewer/", "/color-blindness-test/", "/audit-report/", "/eaa-guide/", "/accessibility-statement/", "/color-meanings/", "/flags/"];
    preg_match_all('/<a href="([^"]+)"/', $hx, $hmx);
    $hset = array_unique($hmx[1]);
    $hmiss = array_values(array_diff($GOLD26, $hset));
    if ($hmiss) { echo "FAIL hdr2@en: href lost [" . implode(" ", $hmiss) . "]\n"; $bad++; }
    $hdup = count($hmx[1]) - count($hset); // logo 与面板 Colors 指向 / 属既有重复，容忍 ≤1
    if ($hdup > 1) { echo "FAIL hdr2@en: duplicated hrefs=" . $hdup . "\n"; $bad++; }
    // V2① 新约：keep5＝NAV_TREE 全树（h4=4 顶≤4 golden 零删）；七遗留语仍老制（h4=2）
    $NT = include __DIR__ . '/nav_tree.php';
    $GOLDTREE = [];
    foreach ($NT['top'] as $s) { $GOLDTREE[] = $s; }
    foreach ($NT['groups'] as $g) { foreach ($g as $s) { $GOLDTREE[] = $s; } }
    $GOLDTREE[] = 'tools';
    foreach (['cn', 'tw', 'jp', 'kr'] as $dl) {
        $dhx = siteHeader($dl);
        if (strpos($dhx, '<details class="nav-more">') === false) { echo "FAIL hdr8@$dl: panel missing\n"; $bad++; }
        if (substr_count($dhx, '<h4>') !== 4) { echo "FAIL hdr8@$dl: groups != 4 (NAV_TREE)\n"; $bad++; }
        if (preg_match('/<nav>(.*?)<\/nav>/isu', $dhx, $dnm)) {
            $topOnly = preg_replace('/<details.*?<\/details>/isu', '', $dnm[1]);
            $nTop = preg_match_all('/<a /', $topOnly, $ta);
            if ($nTop > 4) { echo "FAIL hdr8@$dl: top nav links=$nTop > 4 (collapse must hide, not append)\n"; $bad++; }
        }
        preg_match_all('/<a [^>]*href="([^"]+)"/', $dhx, $dmx);
        $seen = [];
        foreach ($dmx[1] as $h) {
            $p = trim(parse_url($h, PHP_URL_PATH) ?? '', '/');
            $seg = explode('/', $p);
            if (in_array($seg[0], ['cn', 'tw', 'jp', 'kr'], true)) { array_shift($seg); }
            $seen[implode('/', $seg)] = true;
        }
        $dmiss = [];
        foreach ($GOLDTREE as $e) { $key = $e === '' ? '' : $e; if ($e === 'traditional-colors') { $key = 'traditional-colors'; } if (!isset($seen[$key === '(home)' ? '' : $key])) { $dmiss[] = $e; } }
        if ($dmiss) { echo "FAIL hdr8@$dl: tree href lost [" . implode(" ", $dmiss) . "]\n"; $bad++; }
    }
    foreach (['de', 'es', 'fr', 'pt'] as $dl) { // 七遗留语老制不破（面板≤2 组、golden 零删）
        $dhx = siteHeader($dl);
        if (strpos($dhx, '<details class="nav-more">') === false) { echo "FAIL hdr8@$dl: panel missing\n"; $bad++; }
        if (substr_count($dhx, '<h4>') !== 2) { echo "FAIL hdr8@$dl: groups != 2 (legacy)\n"; $bad++; }
    }
    foreach (['ru', 'it'] as $hl) { // V2①：kr 已有全树面板（新约内）；遗留浅语不得带面板
        if (strpos(siteHeader($hl), '<details class="nav-more">') !== false) { echo "FAIL hdr2@$hl: nav-more panel leaked to shallow lang\n"; $bad++; }
    }
    // 12-22 深夜口径反转（M225 旧"证据行必须在"作废）：非中文面禁现证据行——qsrc-zh 只准 cn/tw 出现
    $faces8 = ['en', 'de', 'es', 'fr', 'pt', 'jp', 'kr', 'ru'];
    $zhQuote = static function (string $lang) {
        $qq = renderQuotes($lang, 'crimson', ['local' => ['en' => 'crimson']]);
        if ($qq === '') { return null; }
        if (!preg_match('/<figure class="qcard">\s*<(?:blockquote|p)[^>]*>([^<]*)</su', $qq, $qm)) { return null; }
        $first = trim(html_entity_decode($qm[1], ENT_QUOTES, 'UTF-8'));
        foreach (COLOR_QUOTES['crimson'] ?? [] as $src) {
            if ($first !== '' && $first === trim($src['q'])) { return 'matches-zh-original'; }
        }
        if (strpos($qq, 'class="qsrc-zh"') !== false) { return 'evidence-present-banned'; }
        return false;
    };
    foreach ($faces8 as $fl) {
        $st = $zhQuote($fl);
        if ($st === 'matches-zh-original') { echo "FAIL qmain@$fl: zh original occupies primary slot\n"; $bad++; }
        if ($st === 'evidence-present-banned') { echo "FAIL qmain@$fl: zh evidence line must not render on non-zh face\n"; $bad++; }
    }
    $hq = renderHome('en', []);
    if (preg_match('/<a class="qcard"[\s\S]{0,400}?<blockquote>([^<]*)</su', $hq, $hqm) && trim($hqm[1]) === trim(COLOR_QUOTES['red'][0]['q'])) { echo "FAIL qmain@home-en: quote card zh original in primary slot\n"; $bad++; }
    if (strpos($hq, 'class="qsrc-zh"') !== false) { echo "FAIL qmain@home-en: zh evidence line banned on en home\n"; $bad++; }
    $hqcn = renderHome('cn', []);
    if (strpos($hqcn, 'qsrc-zh') !== false) { echo "FAIL qmain@home-cn: cn must keep original as primary (no evidence demotion)\n"; $bad++; }
    // 12-22 IA 单闸：home 首屏搜索在＋nowall 独立段没了＋sourced 让位到 faq 之后；色页 valstrip/ocurve 先于 quotes
    $hsrc = (string) file_get_contents(__DIR__ . '/render.php');
    $hr = renderHome('en', []);
    if (strpos($hr, 'class="hero-search"') === false) { echo "FAIL ia@home-search: hero search form missing\n"; $bad++; }
    if (strpos($hr, '<p class="nowall">') !== false) { echo "FAIL ia@home-nowall: nowall still occupies hero band\n"; $bad++; }
    $pFaq = strpos($hr, 'faq-list'); $pSrc = strpos($hr, 'sourced-home');
    if ($pSrc !== false) { echo "FAIL ia@home: sourced band must be gone from final home\n"; $bad++; }
    $pVal = strpos($hsrc, 'class="valstrip"', strpos($hsrc, "function renderColorPage"));
    $pQ = strpos($hsrc, "renderQuotes(\$lang, \$name", $pVal === false ? 0 : $pVal - 4000);
    $pO = strpos($hsrc, "ocurve_svg(\$hex, \$lang)", $pVal === false ? 0 : $pVal - 4000);
    if ($pVal === false || $pQ === false || $pVal > $pQ) { echo "FAIL ia@color-order: valstrip must sit before quotes block\n"; $bad++; }
    if ($pO === false || $pO > $pQ) { echo "FAIL ia@color-order: ocurve must be lifted before origins\n"; $bad++; }
    // Q-20 常驻：色名母表跨语 CJK 泄漏闸——kr/拉丁 locale 的 name 含 CJK＝红（cn/tw 简体繁体、jp 汉字色名＝该语正文合法）
    $tNames = (string) file_get_contents(__DIR__ . '/../database/color_names.tsv');
    $tCJK = [];
    foreach (explode("\n", $tNames) as $tln) {
        $tc = explode("\t", rtrim($tln, "\r"));
        $tl = $tc[1] ?? ""; $tn = $tc[2] ?? "";
        if ($tl === "" || in_array($tl, ['cn', 'tw', 'jp'], true)) { continue; }
        if (preg_match("/[\x{4e00}-\x{9fff}]/u", $tn)) { $tCJK[$tl][] = ($tc[0] ?? "?") . "=" . $tn; }
    }
    foreach ($tCJK as $tl => $tlist) {
        echo "FAIL nm-cjk@" . $tl . ": " . implode(" ", array_slice($tlist, 0, 4)) . "\n"; $bad++;
    }
    // 12-22 急单：切换器自称制闸——可见标签禁国家码、必含关键自称、hreflang 属性齐、cn/tw 书写体标注
    $sh = siteHeader('en');
    $shClean = preg_replace("/<(script|style)[^>]*>.*?<\/\\1>/isu", "", $sh);
    $shVis = strip_tags($shClean);
    if (preg_match("/\b(EN|ES|DE|FR|PT|RU|IT|ID|JP|KR)\b/u", $shVis)) { echo "FAIL sw-langcode: country-code style labels still visible\n"; $bad++; }
    // 丙案v2 显式改基线（12-23 钉档，老板令⑤"不静默"）：面板语言集＝BAKE_KEEP 五语。
    // 正向：五自称齐；反向（新增断言）：七语整语收出——任何七语自称名再现＝红。
    foreach (["English", "日本語", "한국어", "简体中文", "繁體中文"] as $need) {
        if (strpos($sh, $need) === false) { echo "FAIL sw-native: missing [" . $need . "]\n"; $bad++; }
    }
    foreach (["Deutsch", "Português", "Русский", "Français", "Español", "Italiano", "Bahasa"] as $gone) {
        if (strpos($sh, $gone) !== false) { echo "FAIL sw-v2-leak: retired-7 native [" . $gone . "] still in switcher\n"; $bad++; }
    }
    // 总管 01:5x 令①补闭环（12-23 醒单①）：UI 语言数＝BAKE_KEEP 数 的**形式等式**断言
    // （原 <5/>6 双界检并形入此，不造第二闸；面板实扫自 data-langswitch 块）
    $swBlk0 = preg_match('/<(?:div|details)[^>]*(?:data-langswitch|lsw-drop)[^>]*>([\s\S]*?)(<\/div>|<\/details>)/iu', $sh, $swm0) ? $swm0[1] : '';
    $panelN = preg_match_all('~hreflang="~', $swBlk0);
    if ($panelN !== count(BAKE_KEEP)) { echo "FAIL sw-eq: switcher language entries=$panelN != BAKE_KEEP=" . count(BAKE_KEEP) . "\n"; $bad++; }
    foreach (BAKE_KEEP as $bk) {
        if (stripos($swBlk0, 'hreflang="' . $bk . '"') === false && stripos($swBlk0, 'hreflang="' . (HTML_LANG[$bk] ?? $bk) . '"') === false
            && stripos($swBlk0, 'hreflang="' . hrefAttr($bk) . '"') === false) { echo "FAIL sw-eq@missing: $bk not in panel\n"; $bad++; }
    }
    if (preg_match('~hreflang="(?:es|de|fr|pt|ru|it|id)"~', $swBlk0)) { echo "FAIL sw-eq@leak: retired-7 hreflang inside panel\n"; $bad++; }
    foreach (['es', 'de', 'fr', 'pt', 'ru', 'it', 'id'] as $v2r) {
        if (in_array($v2r, buildLangs(), true)) { echo "FAIL v2@build: retired-7 lang $v2r still in BUILD_LANGS\n"; $bad++; }
    }
    if (strpos(siteHeader('kr'), '한국어') === false || strpos(siteHeader('tw'), '繁體中文') === false) { echo "FAIL sw-native@kr/tw: self-label missing\n"; $bad++; }
    // 回炉单：分隔符必须 CSS 生成——HTML 源码里切换器块禁现文本中点（DOM 级可判，孤悬无从发生）
    $swBlk = preg_match('/<div[^>]*data-langswitch[^>]*>([\s\S]*?)<\/div>/isu', $sh, $swm) ? $swm[1] : '';
    if ($swBlk === '') { echo "FAIL sw-sep: switcher block missing\n"; $bad++; }
    if (strpos($swBlk, "\xC2\xB7") !== false || strpos($swBlk, ' · ') !== false) { echo "FAIL sw-sep: literal middle-dot still in markup (must be CSS ::before)\n"; $bad++; }
    if (strpos($swBlk, '<span class="lsw">') === false) { echo "FAIL sw-sep: lsw wrapper missing (CSS separator hook)\n"; $bad++; }
    // 终改包段一闸：hero-lab 主角区＋挂载位全 locale 在位；色系墙 class="wall" 与出处带必须绝迹；壳语 12 停构
    if (function_exists('buildLangs')) {
        foreach (['nl', 'pl', 'tr', 'cs', 'ar', 'hi', 'vi', 'fa', 'uk', 'th', 'bn', 'ms'] as $shl) {
            if (in_array($shl, buildLangs(), true)) { echo "FAIL shell@" . $shl . ": shell lang still in build set\n"; $bad++; }
        }
    }
    foreach (["en", "cn", "jp", "de"] as $hl2) {
        $hh2 = renderHome($hl2, [], []);
        if (strpos($hh2, 'id="hero-lab"') === false || strpos($hh2, 'id="imgpick"') === false) { echo "FAIL fin-home@$hl2: hero-lab/imgpick mount missing\n"; $bad++; }
        if (strpos($hh2, 'id="imgpick-slot"') !== false) { echo "FAIL fin-home@$hl2: dead imgpick-slot placeholder present\n"; $bad++; }
        if (strpos($hh2, '<div class="wall">') !== false) { echo "FAIL fin-home@$hl2: color wall band leaked back\n"; $bad++; }
        if (strpos($hh2, 'id="lab-bar"') === false) { echo "FAIL fin-home@$hl2: lab result bar missing\n"; $bad++; }
    }
    // 打磨包闸：404 富版（搜索框+三工具+防套娃）＋manifest 注入＋频道 OG 单点命中
    $f4 = render404();
    if (strpos($f4, 'hero-search') === false || substr_count($f4, 'class="btn"') < 3) { echo "FAIL polish@404: 404 must carry search + 3 tool entries\n"; $bad++; }
    if (strpos($f4, '<header>') !== false) { echo "FAIL polish@404: chrome loop guard broken (header inside 404)\n"; $bad++; }
    $hd = htmlHead('en', 't', 'd', 'https://www.analogouscolors.com/cmyk/', '');
    if (strpos($hd, 'rel="manifest"') === false) { echo "FAIL polish@manifest\n"; $bad++; }
    if (strpos($hd, 'og/chan/cmyk.png') === false) { echo "FAIL polish@ogchan: channel OG not wired\n"; $bad++; }
    $hd2 = htmlHead('en', 't', 'd', 'https://www.analogouscolors.com/crimson/', '');
    if (strpos($hd2, 'og/chan/crimson') !== false) { echo "FAIL polish@ogchan: non-channel hit wrongly\n"; $bad++; }
    // 段二功能件闸（函数未载入＝跳过不误炸；build 环境必全量命中）
    if (function_exists('renderSafeAnalogous')) {
        $sas = '';
        foreach (['en', 'de', 'cn', 'jp'] as $sl) { $sas .= renderSafeAnalogous($sl); }
        if (substr_count($sas, 'value="ase"') !== 4) { echo "FAIL s2@sa: ASE format option not on all sampled locales\n"; $bad++; }
    }
    if (function_exists('renderAuditReport')) {
        $arp = renderAuditReport('en');
        if (strpos($arp, 'confusable') === false || strpos($arp, 'version:2') === false) { echo "FAIL s2@audit: CVD dimension missing\n"; $bad++; }
    }
    if (function_exists('renderMyPalettes')) {
        $mpe = renderMyPalettes('en');
        if (strpos($mpe, 'mp-export-ase') === false) { echo "FAIL s2@mp: ASE export absent\n"; $bad++; }
    }
    // 段三主页定案闸：任务四块 12 语齐＋tools 页 truth 零死链＋en 面零 CJK＋四卡结构
    $tkLangs = ['en', 'de', 'es', 'fr', 'pt', 'ru', 'it', 'jp', 'cn', 'tw', 'kr', 'id'];
    foreach ($tkLangs as $tl) {
        $tk = tasksFor($tl);
        if (count($tk['cards']) !== 4) { echo "FAIL ia@tasks: $tl not 4 cards\n"; $bad++; }
        $tool = renderTools($tl);
        preg_match_all('#<a[^>]+href="(/(?:[a-z]{2}/)?[a-z0-9-]+/)"#u', $tool, $mt);
        foreach ($mt[1] as $hrefX) {
            $seg = trim(rawurldecode($hrefX), '/');
            if ($seg === '') { continue; }
            $bits = explode('/', $seg);
            if (in_array($bits[0], $tkLangs, true)) { $lgX = $bits[0]; $slugX = $bits[1] ?? ''; } else { $lgX = 'en'; $slugX = $bits[0]; } // en 单段＝本语面
            if ($slugX === 'tools') { continue; } // tools 页＝本次构建产物，truth json 历史基线未含属预期
            if ($slugX !== '' && !truthHas($lgX, $slugX)) { echo "FAIL ia@tooldeck: $tl links dead page $slugX\n"; $bad++; break; }
        }
    }
    $homeEn = renderHome('en', [], []);
    $homeEnX = preg_replace('#<div class="[^"]*langs[^"]*"[^>]*>.*?</div>#us', '', $homeEn); // 切换器自称文（中文/日本語…）＝合法语言名，非内容 CJK
    if (preg_match('/[\x{4E00}-\x{9FFF}]/u', $homeEnX, $mx)) { echo "FAIL ia@home-cjk: en home has CJK: " . mb_substr($mx[0], 0, 30) . "\n"; $bad++; }
    if (substr_count($homeEn, 'class="pcard"') !== 4) { echo "FAIL ia@home-cards: en home not 4 task cards\n"; $bad++; }
    return $bad;
}

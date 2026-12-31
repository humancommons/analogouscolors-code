<?php
/**
 * Static build. Runtime output is plain HTML: no PHP, MySQL or TSV reads.
 * Data and rendering are shared with dev/index.php so preview and production match.
 *
 *   php src/build.php                    full build
 */
declare(strict_types=1);

require_once __DIR__ . '/render.php';
require_once dirname(__DIR__) . '/dev/store.php';
require_once __DIR__ . '/pages.php';
require_once __DIR__ . '/flags_lang.php';
require_once __DIR__ . '/cnp_lang.php';
require_once __DIR__ . '/generate_social_images.php';
require_once __DIR__ . '/download_pages.php';
require_once __DIR__ . '/tool_page.php';
require_once __DIR__ . '/dataset.php';
require_once __DIR__ . '/search_index.php'; // R2 search-lite S1：前端搜索分片索引（含尺寸闸）
require_once __DIR__ . '/config_truth.php';
define('BUILD_LANGS', buildLangs());
require_once __DIR__ . '/name_finder.php';
require_once __DIR__ . '/color_scale.php'; // M162-W1/A3 十步色阶生成器
require_once __DIR__ . '/audit_report.php'; // M166-W2/B4 审计报告导出
require_once __DIR__ . '/bulk_converter.php'; // M173-A5 批量转换
require_once __DIR__ . '/better.php';
require_once __DIR__ . '/changelog.php';
require_once __DIR__ . '/eaa_research.php';
require_once __DIR__ . '/css_diff.php';
require_once __DIR__ . '/gray_print.php';
require_once __DIR__ . '/light_dark.php';
require_once __DIR__ . '/random_good.php';
require_once __DIR__ . '/palette_pk.php';
require_once __DIR__ . '/css_extract.php';
require_once __DIR__ . '/link_distinguish.php';
require_once __DIR__ . '/color_only.php';
require_once __DIR__ . '/palette_ratio.php';
require_once __DIR__ . '/grayscale_converge.php';
require_once __DIR__ . '/senior_legible.php'; // 功能池 #21 老龄视觉可读 // 功能池 #20 降饱和收敛 // 功能池 #17 60-30-10 规划器 // 功能池 #12 颜色用途清单 // 功能池 #14 链接可辨性 // 功能池 #5 CSS 抽色 // 功能池 #16 双板 PK // 功能池 #7 随机不丑 // 功能池 #9 明暗成对主题 // 功能池 #11 灰度打印回退 // 功能池 #4 diff 工单 // A86 EAA 条文级核验页 // A85 进程日志页（段五交付） // M185-C5 差价逐墙对照页
require_once __DIR__ . '/families.php'; // M186-C7 族卡真数字+族结果页
require_once __DIR__ . '/moods.php'; // M187-C8 场景找色 chip 页
require_once __DIR__ . '/previews.php'; // M188-C9 界面样例预览页
require_once __DIR__ . '/color_wheel.php'; // M189-C10 OKLCH 色轮工具页
require_once __DIR__ . '/color_odds.php'; // M190-C11 281 万亿通过率厚页
require_once __DIR__ . '/concept.php'; // M193-C13 概念取色工具页
require_once __DIR__ . '/skin.php'; // M195-C14 Fitzpatrick 色板页
require_once __DIR__ . '/color_meanings.php'; // M175-C5 跨文化色义速查卡
require_once __DIR__ . '/color_names_page.php'; // M163/A15 多语色名查询
require_once __DIR__ . '/cv_test.php'; // M164/B9 色觉自测
require_once __DIR__ . '/eaa_guide.php'; // M164/B10 EAA 白话
require_once __DIR__ . '/image_picker.php'; // M165/A14 图片取色
require_once __DIR__ . '/contrast_tool.php';
require_once __DIR__ . '/a11y_page.php';
require_once __DIR__ . '/safe_analogous.php';
require_once __DIR__ . '/a11y_audit.php';
require_once __DIR__ . '/cvd_viewer.php';
require_once __DIR__ . '/color_converter.php';
require_once __DIR__ . '/statement_gen.php';
require_once __DIR__ . '/flags.php';
require_once __DIR__ . '/guides.php';
require_once __DIR__ . '/guides_cn.php';
require_once __DIR__ . '/guides_ja.php';
require_once __DIR__ . '/guides_kr.php'; // Q102 上半批：韩语面 4 篇+hub（译编自 cn）
require_once __DIR__ . '/guides_tw.php'; // Q102 上半批：繁中面 4 篇+hub（译编自 cn）
require_once __DIR__ . '/ral_classic.php';
require_once __DIR__ . '/traditional-en.php';
require_once __DIR__ . '/goes_with.php';
require_once __DIR__ . '/my_palettes.php';
require_once __DIR__ . '/traditional.php';
require_once __DIR__ . '/pair_stats_page.php';
require_once __DIR__ . '/ads.php';

$ROOT = dirname(__DIR__);
// code/ 是源码根，release/ 是发布根；dist 归发布包，构建直接输出到 release/dist
// 丙案v2（12-23 老板钉档）：COLOR_DIST 环境变量可把烤面重定向到临时目录——件数审计/前后对照
// 一律临时烤，生产 dist 仍唯「部署上线」令统一全量烤。默认行为零变化。
$DIST = getenv('COLOR_DIST') ?: (dirname($ROOT) . '/release/dist');
$NGINX = $ROOT . '/nginx';
$langs = BUILD_LANGS; // 终改包段一：壳语 12 停构（SHELL_RETIRED）
$s = store();

function ensureDir(string $dir): void
{
    if (!is_dir($dir) && !mkdir($dir, 0777, true) && !is_dir($dir)) {
        throw new RuntimeException("Cannot create directory: $dir");
    }
}

/** All pages land as directory/index.html (全站目录形, 老板拍板 2026-12-20). */
function writePage(string $dist, string $lang, string $slug, string $html): string
{
    // Q56 桶二①：bulk 主表里「名合并」的 src 页不许有实物（301 即其终态）——烤面侧同读该表，双态出包前即灭
    $retirePath = '/' . ($lang === 'en' ? '' : $lang . '/') . ltrim($slug, '/');
    $retireKey = rtrim(mb_strtolower(rawurldecode($retirePath)), '/');
    if ($retireKey !== '' && isset(bulkRetireMap()[$retireKey])) {
        $GLOBALS['BAKE_RETIRE_SKIP'] = (int) ($GLOBALS['BAKE_RETIRE_SKIP'] ?? 0) + 1;
        return '';
    }
    $html = str_replace('__MC__', (string) masterN(), $html); // 母版数现算（12-23 令②P3 令牌出口）
    if (str_contains($html, '__NC__')) { $html = str_replace('__NC__', number_format(namesAllCount()), $html); } // W8（12-29）：名字总数现算＝出货 csv 单源（禁硬码 6,785 旧注）
    $dir = $dist . ($lang === 'en' ? '' : '/' . $lang);
    if ($slug !== '') {
        $dir .= '/' . $slug;
    }
    ensureDir($dir);
    $file = $dir . '/index.html';
    if (file_put_contents($file, $html) === false) {
        throw new RuntimeException("Cannot write page: $file");
    }
    return $file;
}

// dist is fully reproducible. Remove only generated pages, never source files or
// directories; this avoids accumulating a 140 MB backup on every routine rebuild.
if (is_dir($DIST)) {
    $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($DIST, FilesystemIterator::SKIP_DOTS));
    foreach ($files as $file) {
        if ($file->isFile() && $file->getFilename() === 'index.html') {
            unlink($file->getPathname());
        }
    }
}
ensureDir($DIST);

$pages = 0;
$canonicalUrls = [];
$redirects = [];
// 丙案v2 核心选择（12-23 钉档）：留语色名页只烤「en 有名核心」交集（en 全量、cn/tw/jp/kr＝与 en 名集同 hex）；
// 非核心 locale 名页从未上线＝直接不烤（零 301），动态轨兜底老 URL。
$coreHex = [];
foreach ($s['colors'] as $c0) {
    $ch = strtolower((string) $c0['hex']);
    if (trim((string) ($s['local'][$ch]['en'] ?? '')) !== '') { $coreHex[$ch] = true; }
}
foreach ($s['colors'] as $color) {
    $hex = (string) $color['hex'];
    foreach ($langs as $lang) {
        // G3 R1a（12-24 桶二①）：旧 coreHex 闸把「无英文名 hex」的 locale 页全部排除在烤集外，
        // 而色表/hreflang 照声明照链＝烤集≠声明集，实测 1,115 死链 / 19 悬空 alternate。
        // 修法＝解禁（实测仅 6 色、+34 页、CF 上限余 14,223），三方对齐；无名行仍走 pages.php 的 hex 自证形。
        if ($lang !== 'en' && !isset($coreHex[strtolower($hex)]) && trim((string) ($s['local'][strtolower($hex)][$lang] ?? '')) === '') { continue; }
        // Preserve every historical named URL (including English CSS loanwords),
        // not only the local display name. Duplicate slugs within a color are collapsed.
        $names = array_values(array_unique($s['allNames'][$hex][$lang] ?? []));
        foreach ($names as $name) {
            if (preg_match('~[<>:"/\\\\|?*\\x00-\\x1f]~', $name)) {
                $targetName = $s['local'][$hex][$lang] ?? '';
                if ($targetName !== '') {
                    $redirects[urlFor($lang, $name)] = urlFor($lang, $targetName);
                }
                continue;
            }
            $hit = lookupColor($lang, $name);
            if ($hit === null || $hit['hex'] !== $hex) {
                continue;
            }
            $html = renderColorPage([
                'lang' => $lang,
                'name' => $name,
                'hex' => $hex,
                'rec' => recFor($hex, $lang),
                'related' => relatedFor($hex, $lang),
                'custom' => customFor($lang, $name),
                'provenance' => provenanceFor($hex, $lang),
                'color' => $color,
                'family' => $color['family'] ?? '',
                'same_family' => sameFamilyFor($hex, $lang),
            ]);
            writePage($DIST, $lang, $name, $html);
            $pages++;
            $local = $s['local'][$hex][$lang] ?? '';
            if ($local !== '' && !isTypoColorName($local)) { // hygiene：错拼残页不进 sitemap（页仍生成、noindex）
                $canonicalUrls[siteUrl($lang, $local)] = true;
            }
        }
        // Hex URLs are historical entry points; redirect to the local canonical page.
        $target = $s['local'][$hex][$lang] ?? '';
        if ($target !== '') {
            $redirects['/' . ($lang === 'en' ? '' : $lang . '/') . $hex] = urlFor($lang, $target);
        }
    }
}

{
    foreach (BUILD_LANGS as $lang) {
        writePage($DIST, $lang, '', renderHome($lang, showcaseFor($lang), wallFor($lang)));
        writePage($DIST, $lang, 'colors/', pageValues($lang));
        writePage($DIST, $lang, 'cmyk/', pageCmyk($lang));
        writePage($DIST, $lang, 'downloads/', pageDownloads($lang));
        writePage($DIST, $lang, 'about/', pageAbout($lang));
        writePage($DIST, $lang, 'contact/', pageContact($lang));
        writePage($DIST, $lang, 'privacy/', pagePrivacy($lang));
        // 段四面建设·批二：color-names 面 11 语（renderColorNamesPage 内置轻量分支）
        if (!in_array($lang, ['en', 'jp'], true)) { $cnp = renderColorNamesPage($lang, SITE_ORIGIN); if ($cnp !== '') { writePage($DIST, $lang, 'color-names/', $cnp); $canonicalUrls[SITE_ORIGIN . '/' . $lang . '/color-names/'] = true; } } // jp 壳层汉字禁＝合法缺（M257 通则）

        // 段四面建设·数据族批一：flags hub 十一语（en 面既有）
        if (!in_array($lang, ['en', 'jp'], true)) { writePage($DIST, $lang, 'flags/', renderFlagsHubLocal($lang)); $canonicalUrls[SITE_ORIGIN . '/' . $lang . '/flags/'] = true; } // jp 合法缺＝国旗国名正字含汉字，零 CJK 口径无完美形（宁缺毋滥条款）
        // 主页定案（12-23）：全功能索引 /tools/ 十二语齐建；sitemap 仅深 locale（doorway 红线）
        writePage($DIST, $lang, 'tools/', renderTools($lang));
        if (isDeepLang($lang)) {
            $canonicalUrls[$lang === 'en' ? SITE_ORIGIN . '/tools/' : SITE_ORIGIN . '/' . $lang . '/tools/'] = true;
        }
        // 类似色生成器工具页（MVP 先英文，其它语言待翻译后再开）
        if ($lang === 'en') {
            foreach (array_intersect(BAKE_KEEP, array_keys(ANALOGOUS_I18N)) as $tl) { // en/de/es：词表加一行 = 多语加一城
                writePage($DIST, $tl, 'analogous/', renderAnalogousTool($tl));
                $canonicalUrls[$tl === 'en' ? SITE_ORIGIN . '/analogous/' : SITE_ORIGIN . '/' . $tl . '/analogous/'] = true;
            }
            foreach (array_intersect(BAKE_KEEP, array_keys(NF_I18N)) as $nfLg) { // 段四批十七：name-finder 十二语（数据驱动壳，NF_DATA 岛语无关）
    writePage($DIST, $nfLg, 'color-name-finder/', renderNameFinder($nfLg, SITE_ORIGIN));
    $canonicalUrls[siteUrl($nfLg, 'color-name-finder')] = true;
}
            // (旧 en 独立登记行摘除＝循环已覆盖)
            // M162-W1/A3 色阶生成器（en-only MVP，沿 name-finder 先例）
            // M191 C-12/A4：语义角色导出闸（映射含对比度断言，改档位数值＝此处点名）
            $csBad = cs_gate();
            if ($csBad > 0) { fwrite(STDERR, "BUILD FAILED: color-scale roles gate, $csBad violations\n"); exit(1); }
writePage($DIST, 'en', 'color-scale/', renderColorScale('en', SITE_ORIGIN));
$canonicalUrls[SITE_ORIGIN . '/color-scale/'] = true;
foreach (array_intersect(BAKE_KEEP, array_keys(CS_I18N)) as $csLg) {
    if ($csLg === 'en') { continue; }
    writePage($DIST, $csLg, 'color-scale/', renderColorScale($csLg, SITE_ORIGIN));
    $canonicalUrls[siteUrl($csLg, 'color-scale/')] = true;
}
    // M166-W2/B4 审计报告导出（en-only，沿 A3 先例；sitemap/lastmod 留末次全量）
foreach (array_intersect(BAKE_KEEP, array_keys(AR_I18N)) as $arLg) { // 段四批十九：audit-report 十二语（旧 en/cn 行收编）
    writePage($DIST, $arLg, 'audit-report/', renderAuditReport($arLg, SITE_ORIGIN));
    $canonicalUrls[siteUrl($arLg, 'audit-report')] = true;
}
    // F1：A13 三落点 cn 面（真本地化词表驱动；sitemap 进图=深面口径）
    writePage($DIST, 'cn', 'color-scale/', renderColorScale('cn', SITE_ORIGIN));
    $canonicalUrls[SITE_ORIGIN . '/cn/color-scale/'] = true;
    // RAL 首批 S（积账序5；双源一致段，深浅尾=双深面）
    $ralBad = ral_gate();
    if ($ralBad > 0) { fwrite(STDERR, "BUILD FAILED: ral gate, $ralBad violations\n"); exit(1); }
    foreach (array_intersect(BAKE_KEEP, array_keys(RAL_RC)) as $ralLg) { // 段四批二十二：ral-classic 十二语（壳串表 18 键全灌）
        writePage($DIST, $ralLg, 'ral-classic/', renderRalClassic($ralLg, SITE_ORIGIN));
        $canonicalUrls[siteUrl($ralLg, 'ral-classic')] = true;
    }
    // M173 队列A1·批量转换（en-only 同先例）
    require_once __DIR__ . '/disp_gate.php'; // M200 C-15批三 显示面统一闸
    $dpBad = disp_gate();
    if ($dpBad > 0) { fwrite(STDERR, "BUILD FAILED: disp gate, $dpBad violations\n"); exit(1); }
    $bkBad = bulk_gate(); // M197 C-15-H1 输入面互锁闸
    if ($bkBad > 0) { fwrite(STDERR, "BUILD FAILED: bulk gate, $bkBad violations\n"); exit(1); }
writePage($DIST, 'en', 'bulk-converter/', renderBulkConverter('en', SITE_ORIGIN));
$canonicalUrls[SITE_ORIGIN . '/bulk-converter/'] = true;
foreach (array_intersect(BAKE_KEEP, array_diff(array_intersect(BAKE_KEEP, array_keys(BC_I18N)), ['en'])) as $bcLg) {
    writePage($DIST, $bcLg, 'bulk-converter/', renderBulkConverter($bcLg, SITE_ORIGIN));
    $canonicalUrls[siteUrl($bcLg, 'bulk-converter/')] = true;
} // 段四批八：BC_I18N 十二语上线
    // M185 C-5 /better/ 逐墙对照页（en+cn；引用纪律=构建闸，缺件/禁用名单/普世断言三重，红测双向）
    $btBad = better_gate();
    if ($btBad > 0) { fwrite(STDERR, "BUILD FAILED: better gate, $btBad violations\n"); exit(1); }
    writePage($DIST, 'en', 'better/', renderBetter('en', SITE_ORIGIN));
    $canonicalUrls[SITE_ORIGIN . '/better/'] = true;
    writePage($DIST, 'cn', 'better/', renderBetter('cn', SITE_ORIGIN));
    $canonicalUrls[SITE_ORIGIN . '/cn/better/'] = true;
    foreach (array_intersect(BAKE_KEEP, array_keys(BET_CHR)) as $btLg) { // 段四批二十四：better 十语（BET_VR/BET_M/BET_CHR/BET_TOOL 四表）
        writePage($DIST, $btLg, 'better/', renderBetter($btLg, SITE_ORIGIN));
        $canonicalUrls[siteUrl($btLg, 'better')] = true;
    }
    // M186 C-7 族结果页（en 面 9 页；数字 build 期实算，fam_gate 不过即构建失败）
    $fmBad = fam_gate();
    if ($fmBad > 0) { fwrite(STDERR, "BUILD FAILED: families gate, $fmBad violations\n"); exit(1); }
    $gpR = renderGrayPrint('en', SITE_ORIGIN);
    if ($gpR === '') { fwrite(STDERR, "BUILD FAILED: gray-print empty\n"); exit(1); }
    writePage($DIST, 'en', 'grayscale-print/', $gpR);
    $canonicalUrls[SITE_ORIGIN . '/grayscale-print/'] = true;
    $ldR = renderLightDark('en', SITE_ORIGIN);
    if ($ldR === '') { fwrite(STDERR, "BUILD FAILED: light-dark empty\n"); exit(1); }
    writePage($DIST, 'en', 'light-dark/', $ldR);
    $canonicalUrls[SITE_ORIGIN . '/light-dark/'] = true;
    $rgR = renderRandomGood('en', SITE_ORIGIN);
    if ($rgR === '') { fwrite(STDERR, "BUILD FAILED: random-good empty\n"); exit(1); }
    writePage($DIST, 'en', 'random-palette/', $rgR);
    $canonicalUrls[SITE_ORIGIN . '/random-palette/'] = true;
    $pkR = renderPalettePk('en', SITE_ORIGIN);
    if ($pkR === '') { fwrite(STDERR, "BUILD FAILED: palette-pk empty\n"); exit(1); }
    writePage($DIST, 'en', 'palette-pk/', $pkR);
    $canonicalUrls[SITE_ORIGIN . '/palette-pk/'] = true;
    $cxR = renderCssExtract('en', SITE_ORIGIN);
    if ($cxR === '') { fwrite(STDERR, "BUILD FAILED: css-extract empty\n"); exit(1); }
    writePage($DIST, 'en', 'css-color-extract/', $cxR);
    $canonicalUrls[SITE_ORIGIN . '/css-color-extract/'] = true;
    $lxR = renderLinkDistinguish('en', SITE_ORIGIN);
    if ($lxR === '') { fwrite(STDERR, "BUILD FAILED: link-distinguish empty\n"); exit(1); }
    writePage($DIST, 'en', 'link-distinguish/', $lxR);
    $canonicalUrls[SITE_ORIGIN . '/link-distinguish/'] = true;
    $coR = renderColorOnly('en', SITE_ORIGIN);
    if ($coR === '') { fwrite(STDERR, "BUILD FAILED: color-only-signals empty\n"); exit(1); }
    writePage($DIST, 'en', 'color-only-signals/', $coR);
    $canonicalUrls[SITE_ORIGIN . '/color-only-signals/'] = true;
    $prR = renderPaletteRatio('en', SITE_ORIGIN);
    if ($prR === '') { fwrite(STDERR, "BUILD FAILED: palette-ratio empty\n"); exit(1); }
    writePage($DIST, 'en', 'palette-ratio/', $prR);
    $canonicalUrls[SITE_ORIGIN . '/palette-ratio/'] = true;
    $gcR = renderGrayscaleConverge('en', SITE_ORIGIN);
    if ($gcR === '') { fwrite(STDERR, "BUILD FAILED: grayscale-converge empty\n"); exit(1); }
    writePage($DIST, 'en', 'grayscale-converge/', $gcR);
    $canonicalUrls[SITE_ORIGIN . '/grayscale-converge/'] = true;
    $slR = renderSeniorLegible('en', SITE_ORIGIN);
    if ($slR === '') { fwrite(STDERR, "BUILD FAILED: senior-legible empty\n"); exit(1); }
    writePage($DIST, 'en', 'senior-legible/', $slR);
    $canonicalUrls[SITE_ORIGIN . '/senior-legible/'] = true;
    // W6-1 css-diff 五留语壳（翻案独件：CSS 变量 diff＋WCAG 前后判定＋保色相修复）
    foreach (BAKE_KEEP as $cdLg) {
        $cdR = renderCssDiff($cdLg, SITE_ORIGIN);
        if ($cdR === '') { fwrite(STDERR, "BUILD FAILED: css-diff empty@{$cdLg}\n"); exit(1); }
        writePage($DIST, $cdLg, 'css-diff/', $cdR);
        $canonicalUrls[SITE_ORIGIN . ($cdLg === 'en' ? '/css-diff/' : '/' . $cdLg . '/css-diff/')] = true;
    }
    $eaaR = renderEaaResearch('en', SITE_ORIGIN);
    if ($eaaR === '') { fwrite(STDERR, "BUILD FAILED: eaa research empty\n"); exit(1); }
    writePage($DIST, 'en', 'research/eaa-verification/', $eaaR);
    $canonicalUrls[SITE_ORIGIN . '/research/eaa-verification/'] = true;
    changelog_refresh(); // A85：git 直读再生（页面日期取 commit 真实日期，不吃 today）
    foreach (["en", "cn"] as $clg) {
        writePage($DIST, $clg, "changelog/", renderChangelog($clg, SITE_ORIGIN));
        $canonicalUrls[siteUrl($clg, "changelog")] = true;
    }
    foreach (array_keys(fam_stats()) as $fm) {
        writePage($DIST, 'en', 'families/' . $fm . '/', renderFamilyPage($fm, SITE_ORIGIN));
        $canonicalUrls[SITE_ORIGIN . '/families/' . $fm . '/'] = true;
    }
    // M187 C-8 /mood/ 场景找色（6 chip，证据同源入闸；红测两条见 F1）
    $mdBad = mood_gate();
    if ($mdBad > 0) { fwrite(STDERR, "BUILD FAILED: mood gate, $mdBad violations\n"); exit(1); }
    writePage($DIST, 'en', 'mood/', moodHubHtml(SITE_ORIGIN));
    $canonicalUrls[SITE_ORIGIN . '/mood/'] = true;
    foreach (mood_chips() as $mc) {
        writePage($DIST, 'en', 'mood/' . $mc["slug"] . '/', moodPageHtml($mc, SITE_ORIGIN));
        $canonicalUrls[SITE_ORIGIN . '/mood/' . $mc["slug"] . '/'] = true;
    }
    // M193 C-13 /concept/ 概念取色（49 词根表＋golden 锚入闸；三件套模板规 gate 自查）
    $cpBad = concept_gate();
    if ($cpBad > 0) { fwrite(STDERR, "BUILD FAILED: concept gate, $cpBad violations\n"); exit(1); }
foreach (array_intersect(BAKE_KEEP, array_keys(CP_I18N)) as $cpLg) { // 段四批十八：concept 十二语（旧 en/cn 行收编）
    writePage($DIST, $cpLg, 'concept/', renderConcept($cpLg, SITE_ORIGIN));
    $canonicalUrls[siteUrl($cpLg, 'concept')] = true;
}
    // F1：concept cn 面（中文根表挂账同收）
    // M195 C-14 /skin/（文献表锚点＋口径声明入闸）
    $skBad = skin_gate();
    if ($skBad > 0) { fwrite(STDERR, "BUILD FAILED: skin gate, $skBad violations
"); exit(1); }
    writePage($DIST, 'en', 'skin/', renderSkin('en', SITE_ORIGIN));
    $canonicalUrls[SITE_ORIGIN . '/skin/'] = true;
    // M188 C-9 /preview/ 界面样例预览（judgement 全 build 现算，preview_gate 阈值梯+真色断言）
    $pvBad = preview_gate();
    if ($pvBad > 0) { fwrite(STDERR, "BUILD FAILED: preview gate, $pvBad violations\n"); exit(1); }
    writePage($DIST, 'en', 'preview/', previewHubHtml(SITE_ORIGIN));
    $canonicalUrls[SITE_ORIGIN . '/preview/'] = true;
    // M189 C-10 /color-wheel/（golden 锚点闸；无 JS 静态示例全可读）
    $cwBad = wheel_gate();
    if ($cwBad > 0) { fwrite(STDERR, "BUILD FAILED: wheel gate, $cwBad violations
"); exit(1); }
    writePage($DIST, 'en', 'color-wheel/', renderColorWheel('en', SITE_ORIGIN));
    // M190 C-11 /color-odds/ 厚页（复现±0.7pp 入闸＋禁语表＋CSV 同源产出）
    $odBad = odds_gate();
    if ($odBad > 0) { fwrite(STDERR, "BUILD FAILED: odds gate, $odBad violations
"); exit(1); }
    writePage($DIST, 'en', 'color-odds/', renderColorOdds('en', SITE_ORIGIN));
    $canonicalUrls[SITE_ORIGIN . '/color-odds/'] = true;
    foreach (array_intersect(BAKE_KEEP, array_keys(ODDS_I18N)) as $odLg) { // 段四批二十五：color-odds 十语
        writePage($DIST, $odLg, 'color-odds/', renderColorOdds($odLg, SITE_ORIGIN));
        $canonicalUrls[siteUrl($odLg, 'color-odds')] = true;
    }
    file_put_contents($DIST . '/color-odds/data.csv', odds_csv());
    $canonicalUrls[SITE_ORIGIN . '/color-wheel/'] = true;
    foreach (array_keys(preview_kits_live()) as $pf) {
        writePage($DIST, 'en', 'preview/' . $pf . '/', previewPageHtml($pf, SITE_ORIGIN));
        $canonicalUrls[SITE_ORIGIN . '/preview/' . $pf . '/'] = true;
    }
    // M175 C5 速查卡（en-only；红=机械闸不过则整站构建失败）
    $cmBad = cm_gate(cm_cards()) + cm_gate_long();
    if ($cmBad > 0) { fwrite(STDERR, "BUILD FAILED: color-meanings gate, $cmBad violations\n"); exit(1); }
    foreach (array_intersect(BAKE_KEEP, array_keys(CMH_I18N)) as $cmLg) { // 段四批二十五：color-meanings hub 十二面（条目页维持 en=内容债在册）
        writePage($DIST, $cmLg, 'color-meanings/', renderColorMeaningsHub(SITE_ORIGIN, $cmLg));
        $canonicalUrls[siteUrl($cmLg, 'color-meanings')] = true;
    }
    foreach (cm_cards() as $cmc) { writePage($DIST, 'en', 'color-meanings/' . $cmc['slug'] . '/', renderColorMeaningCard($cmc['slug'], SITE_ORIGIN)); $canonicalUrls[SITE_ORIGIN . '/color-meanings/' . $cmc['slug'] . '/'] = true; }
            // M163/A15 多语色名查询（打 Encycolorpedia Pro 墙；en-only MVP）
            writePage($DIST, 'en', 'color-names/', renderColorNamesPage('en', SITE_ORIGIN));
            $canonicalUrls[SITE_ORIGIN . '/color-names/'] = true;
foreach (array_intersect(BAKE_KEEP, array_keys(CVT_I18N)) as $vtLg) { // 段四批十六：cv-test 十二语（26 键含医疗警示段）
    writePage($DIST, $vtLg, 'color-blindness-test/', renderCvTest($vtLg, SITE_ORIGIN));
    $canonicalUrls[siteUrl($vtLg, 'color-blindness-test')] = true;
}
            foreach (array_intersect(BAKE_KEEP, array_keys(EG_I18N)) as $egLg) { // 段四批二十一：eaa-guide 十二语（法名原文保留）
    writePage($DIST, $egLg, 'eaa-guide/', renderEaaGuide($egLg, SITE_ORIGIN));
    $canonicalUrls[siteUrl($egLg, 'eaa-guide')] = true;
}
            foreach (array_intersect(BAKE_KEEP, array_keys(ICP_I18N)) as $ipLg) {
    writePage($DIST, $ipLg, 'image-color-picker/', renderImagePicker($ipLg, SITE_ORIGIN));
    $canonicalUrls[siteUrl($ipLg, 'image-color-picker/')] = true;
} // M193-en-only → 段四批七全深化65/A14
            $canonicalUrls[SITE_ORIGIN . '/image-color-picker/'] = true;
            foreach (array_intersect(BAKE_KEEP, array_keys(CONTRAST_I18N)) as $tl) { // 词表加一行 = 多语加一城（de „Kontrast prüfen" / es „comprobar contraste"）
                // M198 C-15-H2：contrast 结果面 LCH 行闸（JS/SSR 双轨互锁，删任一轨点名）
    $ctBad = contrast_gate();
    if ($ctBad > 0) { fwrite(STDERR, "BUILD FAILED: contrast gate, $ctBad violations
"); exit(1); }
    writePage($DIST, $tl, 'contrast/', renderContrastChecker($tl, SITE_ORIGIN));
                $canonicalUrls[$tl === 'en' ? SITE_ORIGIN . '/contrast/' : SITE_ORIGIN . '/' . $tl . '/contrast/'] = true;
            }
            foreach (array_intersect(BAKE_KEEP, array_keys(CDB_I18N)) as $tl) { // 料7 cdb.*：en/de/es
                writePage($DIST, $tl, 'color-blindness/', renderColorBlindChecker($tl, SITE_ORIGIN));
                $canonicalUrls[$tl === 'en' ? SITE_ORIGIN . '/color-blindness/' : SITE_ORIGIN . '/' . $tl . '/color-blindness/'] = true;
            }
            foreach (array_intersect(BAKE_KEEP, array_keys(SAFE_I18N)) as $tl) { // 英雄页 en/de/es（DEEP_LANGS 内）
                writePage($DIST, $tl, 'safe-analogous/', renderSafeAnalogous($tl, SITE_ORIGIN));
                $canonicalUrls[$tl === 'en' ? SITE_ORIGIN . '/safe-analogous/' : SITE_ORIGIN . '/' . $tl . '/safe-analogous/'] = true;
            }
            foreach (array_intersect(BAKE_KEEP, array_keys(AUDIT_I18N)) as $tl) { // 料7/8 audit.*：en/de/es/fr/pt
                writePage($DIST, $tl, 'accessibility-checker/', renderA11yAudit($tl, SITE_ORIGIN));
                $canonicalUrls[$tl === 'en' ? SITE_ORIGIN . '/accessibility-checker/' : SITE_ORIGIN . '/' . $tl . '/accessibility-checker/'] = true;
            }
            // /flags/ 实体库（料10 方法；en-only 起步，字段齐才进 sitemap）
            writePage($DIST, 'en', 'flags/', renderFlagsHub());
            $canonicalUrls[SITE_ORIGIN . '/flags/'] = true;
            $fd = flagsData();
            if (!is_dir($DIST . '/data/flags')) { mkdir($DIST . '/data/flags', 0777, true); }
            // M163/A15 色名 24 语数据端点（页面外置，过 32KB 闸；C10 口径 CC BY 注在页内）
            file_put_contents($DIST . '/data/color-names.json', json_encode(cnpBuildData(), JSON_UNESCAPED_UNICODE));
            foreach ($fd['flags'] as $fc => $ff) {
                // R2-W1-D（12-23 老板 v2「薄页并入主面+301」）：40 国面并入 /flags/ 节锚，
                // 页不出；旧 URL 出 301（nginx 内联＝bulk csv 单源）。/data/flags/*.json 端点原样保留。
                $redirects['/flags/' . $fc] = '/flags/#' . $fc;
                $redirects['/flags/' . $fc . '/'] = '/flags/#' . $fc;
                file_put_contents($DIST . '/data/flags/' . $fc . '.json', json_encode([
                    'code' => $fc, 'name' => ['zh' => $ff['zh'], 'en' => $ff['en']], 'approx' => true,
                    'source' => $fd['meta']['source'] . '@' . $fd['meta']['version'], 'retrieved' => $fd['meta']['retrieved'],
                    'colors' => $ff['primary'], 'detail' => $ff['detail'], 'license' => 'CC BY 4.0 (dataset display); sampled from MIT flag-icons; flag designs mostly PD',
                ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
            }
    // M399：旧站检索形承接（精确两形；nginx 匹配天然丢 query——?q= 同条落；与 bulk/dev 三层单源）
    $redirects['/search'] = '/colors/';
    $redirects['/search/'] = '/colors/';
    foreach (['cn', 'tw', 'jp', 'kr'] as $rl) {
        $redirects['/' . $rl . '/search'] = urlFor($rl, 'colors');
        $redirects['/' . $rl . '/search/'] = urlFor($rl, 'colors');
    }
            // /colors-that-go-with/ 长尾厚页（料11 起步批：hub+15，字段不全即不出页）
            foreach (array_intersect(BAKE_KEEP, array_keys(GW_I18N)) as $gwLg) { // 段四批十二：hub 12 语（子页 en-only 政策入队）
    writePage($DIST, $gwLg, 'colors-that-go-with/', renderGoesWithHub($gwLg));
    $canonicalUrls[siteUrl($gwLg, 'colors-that-go-with')] = true;
}
            $canonicalUrls[SITE_ORIGIN . '/colors-that-go-with/'] = true;
            // 本地色板盒（客户端内容 → noindex、不进 sitemap）
            foreach (array_intersect(BAKE_KEEP, array_keys(MP_I18N)) as $mpLg) {
    writePage($DIST, $mpLg, 'my-palettes/', renderMyPalettes(SITE_ORIGIN, $mpLg)); // noindex 面＝不入 sitemap（原 en 亦未注册，%2F 畸URL随摘清零）
}
            // M409x②：波斯毯色考据页（en-only，注册 canonical→sitemap 自动随）
            require_once __DIR__ . '/persian_rug.php';
            writePage($DIST, 'en', 'persian-rug-colors/', renderPersianRug());
            $canonicalUrls[SITE_ORIGIN . '/persian-rug-colors/'] = true;
            // D4 通过率一手数据页（自算自引、确定性）
            $psHtml = renderPairStats(SITE_ORIGIN);
            if ($psHtml !== '') {
                writePage($DIST, 'en', 'data/color-pair-stats/', $psHtml);
                $canonicalUrls[SITE_ORIGIN . '/data/color-pair-stats/'] = true;
                copy(dirname(__DIR__) . '/data/pair_stats.json', $DIST . '/data/color-pair-stats.json');
            }
            foreach (goesAllSeeds() as $gs) {
                // R2-W1-D：139 个与色页内容重复的子页不出页，301 到本色页；
                // store 无名 7 色（sage/terracotta/burgundy/mustard/mauve/charcoal/cream）无承载面，保留独立页。
                $gwTgt = colorPageFor((string) $gs['hex'], 'en');
                if ($gwTgt !== '') {
                    $redirects['/colors-that-go-with/' . $gs['slug']] = $gwTgt;
                    $redirects['/colors-that-go-with/' . $gs['slug'] . '/'] = $gwTgt;
                    continue;
                }
                $gHtml = renderGoesWithPage((string) $gs['slug']);
                if ($gHtml !== '') {
                    writePage($DIST, 'en', 'colors-that-go-with/' . $gs['slug'], $gHtml);
                    $canonicalUrls[SITE_ORIGIN . '/colors-that-go-with/' . $gs['slug'] . '/'] = true;
                }
            }
            // R2-W1-C2（同 dev 路由同形）：497 单色 JSON 旧制式 301→色系合并件锚。
            // 该制式从未上线（R2 静态候发布＝零外链债），此 301 属纯保险；写在 dataset_generate(735行)之前——conf 731 行已固化。
            foreach ($s['colors'] as $hzColor) {
                $hzHex = strtolower((string) $hzColor['hex']);
                $redirects['/data/hex/' . $hzHex . '.json'] = '/data/hex/' . datasetFamSlug($hzColor) . '.json#' . $hzHex;
            }
            // C4 zh 传统色（cn-only 一次写入；字段门在 renderTradPage 内）
            writePage($DIST, 'cn', 'traditional-colors/', renderTradHub(SITE_ORIGIN));
            $canonicalUrls[SITE_ORIGIN . '/cn/traditional-colors/'] = true;
            for ($hp = 2; $hp <= tradHubPageCount(); $hp++) { // M158② A 案子页
                writePage($DIST, 'cn', 'traditional-colors/page/' . $hp, renderTradHub(SITE_ORIGIN, $hp));
                $canonicalUrls[SITE_ORIGIN . '/cn/traditional-colors/page/' . $hp . '/'] = true;
            }
            foreach (TRAD as $tx) {
                $tp = renderTradPage((string) $tx['pinyin'], SITE_ORIGIN);
                if ($tp !== '') {
                    writePage($DIST, 'cn', 'trad/' . $tx['pinyin'], $tp);
                    $canonicalUrls[SITE_ORIGIN . '/cn/trad/' . $tx['pinyin'] . '/'] = true;
                }
            }
foreach (array_intersect(BAKE_KEEP, array_keys(CVDV_I18N)) as $cvLg) { // 段四批十五：CVDV 十二语（词表加一行模式）
    writePage($DIST, $cvLg, 'cvd-viewer/', renderCvdViewer($cvLg, SITE_ORIGIN));
    $canonicalUrls[siteUrl($cvLg, 'cvd-viewer')] = true;
}
            foreach (array_intersect(BAKE_KEEP, array_keys(CNVC_I18N)) as $lg) {
    writePage($DIST, $lg, 'color-converter/', renderColorConverter($lg, SITE_ORIGIN));
    $canonicalUrls[siteUrl($lg, 'color-converter/')] = true;
}
            $canonicalUrls[SITE_ORIGIN . '/color-converter/'] = true;
            foreach (array_intersect(BAKE_KEEP, array_keys(SG_I18N)) as $sgLg) { // 段四批二十：statement 十二语（8 语模板本体原样保留）
    writePage($DIST, $sgLg, 'accessibility-statement/', renderStatementGen($sgLg, SITE_ORIGIN));
    $canonicalUrls[siteUrl($sgLg, 'accessibility-statement')] = true;
}
            $canonicalUrls[SITE_ORIGIN . '/accessibility-statement/'] = true;
            // M142 指南首批（en-only 第一波; 页内数字全部站内实算）
            writePage($DIST, 'en', 'guides/', renderGuidesHub());
            $canonicalUrls[SITE_ORIGIN . '/guides/'] = true;
            foreach (GUIDES as $g) {
                writePage($DIST, 'en', 'guides/' . $g['slug'], renderGuidePage((string) $g['slug']));
                $canonicalUrls[SITE_ORIGIN . '/guides/' . $g['slug'] . '/'] = true;
            }
            // M143 trad en 面（第4批令 en+cn; 决策: en 面收录全集 330 保持目录一致——预算内, 报账注明）
            writePage($DIST, 'en', 'traditional-colors/', renderTradEnHub());
            $canonicalUrls[SITE_ORIGIN . '/traditional-colors/'] = true;
            for ($hp = 2; $hp <= tradHubPageCount(); $hp++) { // M158② A 案子页（en 面）
                writePage($DIST, 'en', 'traditional-colors/page/' . $hp, renderTradEnHub($hp));
                $canonicalUrls[SITE_ORIGIN . '/traditional-colors/page/' . $hp . '/'] = true;
            }
            // M408①②：jp=和色真面 217／kr=한국색真面占主位；中国色 hub 迁 chinese-traditional-colors（降级不删）
            require_once __DIR__ . '/nihon_colors.php';
            require_once __DIR__ . '/korean_colors.php';
            writePage($DIST, 'jp', 'traditional-colors/', renderNihonColors());
            $canonicalUrls[SITE_ORIGIN . '/jp/traditional-colors/'] = true;
            writePage($DIST, 'kr', 'traditional-colors/', renderKoreanColors());
            $canonicalUrls[SITE_ORIGIN . '/kr/traditional-colors/'] = true;
            foreach (array_intersect(BAKE_KEEP, array_keys(THUB_I18N)) as $thLg) { // 段四批二十三：traditional-colors hub 十语（条目页维持 en/cn=内容债在册）
                $thFace = in_array($thLg, ['jp', 'kr'], true);
                $thDir = $thFace ? 'chinese-traditional-colors/' : 'traditional-colors/';
                writePage($DIST, $thLg, $thDir, renderTradEnHub(1, $thLg));
                $canonicalUrls[siteUrl($thLg, $thFace ? 'chinese-traditional-colors' : 'traditional-colors')] = true;
                for ($tp = 2; $tp <= tradHubPageCount(); $tp++) {
                    writePage($DIST, $thLg, $thDir . 'page/' . $tp, renderTradEnHub($tp, $thLg));
                    $canonicalUrls[siteUrl($thLg, $thFace ? 'chinese-traditional-colors' : 'traditional-colors') . 'page/' . $tp . '/'] = true;
                }
            }
            foreach (TRAD as $t) {
                writePage($DIST, 'en', 'traditional-colors/' . $t['pinyin'], renderTradEnPage((array) $t));
                $canonicalUrls[SITE_ORIGIN . '/traditional-colors/' . $t['pinyin'] . '/'] = true;
            }
            // M148 guides 中文面首波（6 篇+hub, 语境重写非转注; en↔cn hreflang 成对）
            writePage($DIST, 'cn', 'guides/', renderGuidesCnHub());
            $canonicalUrls[SITE_ORIGIN . '/cn/guides/'] = true;
            foreach (GUIDES_CN as $gc) {
                writePage($DIST, 'cn', 'guides/' . $gc, renderGuideCnPage((string) $gc));
                $canonicalUrls[SITE_ORIGIN . '/cn/guides/' . $gc . '/'] = true;
            }
            // M153 guides 日本語面首波（3 篇+hub, 別執筆; en↔ja 成対）
            writePage($DIST, 'jp', 'guides/', renderGuidesJaHub());
            $canonicalUrls[SITE_ORIGIN . '/jp/guides/'] = true;
            foreach (GUIDES_JA as $gj) {
                writePage($DIST, 'jp', 'guides/' . $gj, renderGuideJaPage((string) $gj));
                $canonicalUrls[SITE_ORIGIN . '/jp/guides/' . $gj . '/'] = true;
            }
            // Q102 guides 韩语/繁中面上半批（各 4 篇+hub, 译编自 cn, 五面 hreflang 同集）
            writePage($DIST, 'kr', 'guides/', renderGuidesKrHub());
            $canonicalUrls[SITE_ORIGIN . '/kr/guides/'] = true;
            foreach (GUIDES_KR as $gk) {
                writePage($DIST, 'kr', 'guides/' . $gk, renderGuideKrPage((string) $gk));
                $canonicalUrls[SITE_ORIGIN . '/kr/guides/' . $gk . '/'] = true;
            }
            writePage($DIST, 'tw', 'guides/', renderGuidesTwHub());
            $canonicalUrls[SITE_ORIGIN . '/tw/guides/'] = true;
            foreach (GUIDES_TW as $gt) {
                writePage($DIST, 'tw', 'guides/' . $gt, renderGuideTwPage((string) $gt));
                $canonicalUrls[SITE_ORIGIN . '/tw/guides/' . $gt . '/'] = true;
            }
        }
        $canonicalUrls[siteUrl($lang, '')] = true;
        $canonicalUrls[SITE_ORIGIN . pageUrl($lang, 'colors/')] = true;
        $canonicalUrls[SITE_ORIGIN . pageUrl($lang, 'cmyk/')] = true;
        $canonicalUrls[SITE_ORIGIN . pageUrl($lang, 'downloads/')] = true;
        $canonicalUrls[SITE_ORIGIN . pageUrl($lang, 'about/')] = true;
        $canonicalUrls[SITE_ORIGIN . pageUrl($lang, 'contact/')] = true;
        $canonicalUrls[SITE_ORIGIN . pageUrl($lang, 'privacy/')] = true;
        $redirects['/' . ($lang === 'en' ? '' : $lang . '/') . 'traditional'] = urlFor($lang, '');
        $redirects['/' . ($lang === 'en' ? '' : $lang . '/') . 'traditional/'] = urlFor($lang, '');
        $redirects['/' . ($lang === 'en' ? '' : $lang . '/') . 'cmyk.php'] = pageUrl($lang, 'cmyk/');
        $redirects['/' . ($lang === 'en' ? '' : $lang . '/') . 'downloads'] = pageUrl($lang, 'downloads/');
        foreach (['about', 'about.php'] as $legacy) {
            $redirects['/' . ($lang === 'en' ? '' : $lang . '/') . $legacy] = pageUrl($lang, 'about/');
        }
        foreach (['contact', 'contact.php'] as $legacy) {
            $redirects['/' . ($lang === 'en' ? '' : $lang . '/') . $legacy] = pageUrl($lang, 'contact/');
        }
        if ($lang === 'en') {
            $redirects['/auqamarin'] = '/aquamarine';
// M280 legacy-slug 301（N-审二返工：主表清洗前旧名页 URL→新名，防外部引用断链）
$legF = dirname(__DIR__) . '/database/legacy-slug-301.tsv';
if (is_file($legF)) {
    $legRows = file($legF);
    array_shift($legRows);
    foreach ($legRows as $ln) {
        $t = array_map(static fn($x) => trim($x, " \t\r\n"), explode("\t", rtrim($ln, "\r\n")));
        if (count($t) < 3 || ($t[0] ?? '') === '' || ($t[1] ?? '') === '' || ($t[2] ?? '') === '') { continue; }
        $redirects[urlFor($t[0], $t[1])] = urlFor($t[0], $t[2]);
    }
}
            $redirects['/7fffaa'] = '/aquamarine';
            $redirects['/e1ffff'] = '/lightcyan';
            $redirects['/brulywood'] = '/burlywood';
            $redirects['/cornislk'] = '/cornsilk';
            $redirects['/darkvoilet'] = '/darkviolet';
            $redirects['/doderblue'] = '/dodgerblue';
            $redirects['/palegodenrod'] = '/palegoldenrod';
            $redirects['/style/pc20200307.css'] = '/assets/style.css';
        }
        $redirects['/' . ($lang === 'en' ? '' : $lang . '/') . 'images/'] = pageUrl($lang, 'colors/');
        $redirects['/' . ($lang === 'en' ? '' : $lang . '/') . 'download/'] = pageUrl($lang, 'colors/');
        $redirects['/' . ($lang === 'en' ? '' : $lang . '/') . 'jpg/'] = pageUrl($lang, 'colors/');
        $redirects['/' . ($lang === 'en' ? '' : $lang . '/') . 'png/'] = pageUrl($lang, 'colors/');
        $redirects['/' . ($lang === 'en' ? '' : $lang . '/') . 'gif/'] = pageUrl($lang, 'colors/');
        $redirects['/' . ($lang === 'en' ? '' : $lang . '/') . 'image/'] = pageUrl($lang, 'colors/');
    }
    file_put_contents($DIST . '/404.html', render404());
    // 卡3③（12-24 总管裁定②）：GEO＝老板定的渠道——robots 文案单源 geo_robots_txt()（dev 面共用同函数）
    require_once __DIR__ . '/geo_md.php';
    file_put_contents($DIST . '/robots.txt', geo_robots_txt(SITE_ORIGIN));
    // C-11 装配（Q94 尾账）：IndexNow key 文件随烤落根（keyLocation 404 债闭；文件名＝key 本体，IndexNow 验收口径）
    $ikf = dirname(__DIR__) . '/tools/indexnow-key.txt';
    if (is_file($ikf)) { $ik = trim((string) file_get_contents($ikf)); if ($ik !== '') { file_put_contents($DIST . '/' . $ik . '.txt', $ik . "\n"); } }
    copy($ROOT . '/ads.txt', $DIST . '/ads.txt');
            if (is_file($ROOT . '/SKILL.md')) { copy($ROOT . '/SKILL.md', $DIST . '/SKILL.md'); }
            // M162-W1/C3 → C-17 转正：/.well-known/agent-skills/ 按 discovery-rfc v0.2.0（Draft，如实标注）
            // 双址同源 + index.json（digest 构建时实算；写后回读对账——M181 D9 教训延伸）
            if (is_file($ROOT . '/SKILL.md')) {
                $wk = $DIST . '/.well-known/agent-skills/color-lookup';
                if (!is_dir($wk)) { mkdir($wk, 0777, true); }
                copy($ROOT . '/SKILL.md', $wk . '/SKILL.md');
                $skDigest = 'sha256:' . hash_file('sha256', $wk . '/SKILL.md');
                $idx = ['$schema' => 'https://schemas.agentskills.io/discovery/0.2.0/schema.json', 'skills' => [[
                    'name' => 'color-lookup', 'type' => 'skill-md',
                    'description' => 'Machine-readable color dataset and computed references for analogouscolors.com: per-hex JSON (OKLCH, WCAG, harmonies, multilingual names), full 521-color CSV/JSON, flag colors with provenance, pairing guides, and static tool-page capabilities. No API keys, no rate limits — all artifacts are static files.',
                    'url' => '/.well-known/agent-skills/color-lookup/SKILL.md', 'digest' => $skDigest,
                ]]];
                $idxJson = json_encode($idx, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "\n";
                file_put_contents($DIST . '/.well-known/agent-skills/index.json', $idxJson);
                // 回读对账：index 声明 digest 必须等于磁盘产物实算 digest（不超供给的机检形态）
                $back = json_decode((string) file_get_contents($DIST . '/.well-known/agent-skills/index.json'), true);
                if (!is_array($back) || ($back['skills'][0]['digest'] ?? '') !== 'sha256:' . hash_file('sha256', $ROOT . '/SKILL.md')) {
                    fwrite(STDERR, "BUILD FAILED: agent-skills index digest mismatch\n"); exit(1);
                }
                echo "  agent-skills: index.json + SKILL.md (digest " . substr($skDigest, 7, 12) . ")\n";
            }

// ===== M181 P1(D9) 根治：_headers/_redirects 由 build 产出（12-20 手工件无源可继，先清后写必丢——本次即丢于 M177 清仓）=====
// C-17 拆弹：原块整体被上方 if(SKILL.md 存在) 包着（L440 游离闭括号）——SKILL.md 缺席即复发丢件，现移为顶层无条件执行

// ===== M181 P1(D9) 根治：_headers/_redirects 由 build 产出（12-20 手工件无源可继，先清后写必丢——本次即丢于 M177 清仓）=====
$cmHeaders = <<<'HDR'
# Generated by src/build.php — 勿手改；策略变更改这里（cf/_headers 为 12-20 历史基准）
/assets/*
  Cache-Control: public, max-age=31536000, immutable
/favicon.ico
  Cache-Control: public, max-age=604800
/sitemap.xml
  Cache-Control: public, max-age=3600
/robots.txt
  Cache-Control: public, max-age=3600
/llms.txt
  Cache-Control: public, max-age=3600
/llms-full.txt
  Cache-Control: public, max-age=3600
/*.md
  Content-Type: text/markdown; charset=utf-8
  Vary: Accept
  Cache-Control: public, max-age=3600
/data/*
  Cache-Control: public, max-age=3600
/*.html
  Cache-Control: public, max-age=300
/
  Cache-Control: public, max-age=300
/*
  X-Content-Type-Options: nosniff
  Referrer-Policy: strict-origin-when-cross-origin
  X-Frame-Options: SAMEORIGIN
  Strict-Transport-Security: max-age=15768000; includeSubDomains
  Content-Security-Policy-Report-Only: default-src 'self'; script-src 'self' 'unsafe-inline' https://www.googletagmanager.com https://www.google-analytics.com https://pagead2.googlesyndication.com https://www.googleadservices.com https://adservice.google.com; style-src 'self' 'unsafe-inline'; img-src 'self' data: https://www.google-analytics.com https://pagead2.googlesyndication.com; connect-src 'self' https://www.google-analytics.com https://region1.google-analytics.com; font-src 'self' data:; frame-src https://googleads.g.doubleclick.net https://td.doubleclick.net; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self'
HDR;
file_put_contents($DIST . "/_headers", $cmHeaders . "\n");
$cmRdr = <<<'RDR'
# CF Pages 边缘级重定向——只做必须在此层的规则；整站历史映射走 Bulk Redirects（实物在 ../docs/cf/bulk_redirects_v2.csv，4,777 行，tools/gen_bulk_v2.js 单源——旧 bulk_redirects.csv 4760 行停用勿导入；M426 路径勘正），不重复在这里
# apex→www 整域兜底（DEPLOY.md 域名红线；CF 自动 flattening 之外的显式保险）
https://analogouscolors.com/* https://www.analogouscolors.com/:splat 301 1
RDR;
file_put_contents($DIST . "/_redirects", $cmRdr . "\n");
// 断言：在场+回读 hash 与源一致（D9 点名教训：只验有没有、不验对不对＝不算修）
foreach (["_headers" => $cmHeaders . "\n", "_redirects" => $cmRdr . "\n"] as $hn => $hv) {
    $hf = $DIST . "/" . $hn;
    if (!is_file($hf) || hash("sha256", (string) file_get_contents($hf)) !== hash("sha256", $hv)) { fwrite(STDERR, "BUILD FAILED: $hn write/verify mismatch\n"); exit(1); }
}
echo "  head-files: _headers+_redirects written+verified
";

    ensureDir($DIST . '/assets');
    generateSocialImages($ROOT);
    foreach (glob($ROOT . '/src/assets/*') as $file) {
        if (is_file($file)) {
            copy($file, $DIST . '/assets/' . basename($file));
        }
    }
    ensureDir($DIST . '/assets/og');
    foreach (glob($ROOT . '/src/assets/og/*.png') as $file) {
        copy($file, $DIST . '/assets/og/' . basename($file));
    }
    // 打磨包：og/chan 频道图与 icons 子目录同步拷贝（此前单文件 glob 漏子目录）
    ensureDir($DIST . '/assets/og/chan');
    foreach (glob($ROOT . '/src/assets/og/chan/*.png') as $file) {
        copy($file, $DIST . '/assets/og/chan/' . basename($file));
    }
    ensureDir($DIST . '/assets/icons');
    foreach (glob($ROOT . '/src/assets/icons/*') as $file) {
        if (is_file($file)) { copy($file, $DIST . '/assets/icons/' . basename($file)); }
    }
    ensureDir($DIST . '/files');
    foreach (glob($ROOT . '/src/downloads/*') as $file) {
        if (is_file($file)) {
            copy($file, $DIST . '/files/' . basename($file));
        }
    }
    copy($ROOT . '/src/assets/favicon.ico', $DIST . '/favicon.ico');
    // C-12 替代链页族 R-1（计划票 C12-替代链页族计划-20261226.md，总管 12-26 批复执行）：
    //   closest_index 全池预计算（CIE76·D65）→ data/closest.json 机读面 ＋ R-1 200 页 ＋ hub。
    //   位序钉：必须在 sitemap 写出与 geo_emit_md 之前，否则新页不入图无 .md 伴生（12-26 烤五实证）。
    require_once __DIR__ . '/closest.php';
    $r1file = dirname(__DIR__) . '/database/closest-r1.json';
    if (is_file($r1file)) {
        $r1 = json_decode((string) file_get_contents($r1file), true);
        $pool = closest_pool();
        $idx = closest_index();
        $built = 0; $usedSlugs = [];
        foreach ((array) ($r1['entries'] ?? []) as $e) {
            $hex = (string) ($e['hex'] ?? '');
            if (!isset($pool[$hex]) || empty($pool[$hex]['href']) || isset($usedSlugs[$pool[$hex]['slug']])) { continue; }
            $usedSlugs[$pool[$hex]['slug']] = 1;
            $meta = $pool[$hex]; $meta['hex'] = $hex;
            writePage($DIST, 'en', 'closest-color-to/' . $meta['slug'], closest_page($meta, $idx[$hex], []));
            $canonicalUrls[SITE_ORIGIN . '/closest-color-to/' . $meta['slug'] . '/'] = true;
            $built++;
        }
        $hubEntries = [];
        foreach ((array) ($r1['entries'] ?? []) as $e) {
            $hex = (string) ($e['hex'] ?? '');
            if (!isset($pool[$hex]) || empty($pool[$hex]['href'])) { continue; }
            $m = $pool[$hex]; $m['hex'] = $hex; $hubEntries[] = $m;
        }
        writePage($DIST, 'en', 'closest-color-to/', closest_hub($hubEntries));
        $canonicalUrls[SITE_ORIGIN . '/closest-color-to/'] = true;
        file_put_contents($DIST . '/data/closest.json', closest_json());
        echo "closest: pages=$built hub=1 pool=" . count($pool) . " json=" . filesize($DIST . '/data/closest.json') . "B\n";
    }
    // Keep historically indexed language pages discoverable without adding every
    // thin synonym page to the sitemap. Only URLs confirmed to have a static page.
    $historical = array_map(fn($line) => str_getcsv($line, "\t"), file($ROOT . '/database/url-hex.tsv', FILE_IGNORE_NEW_LINES));
    array_shift($historical);
    foreach ($historical as $row) {
        [$lang, $slug] = $row;
        $file = $DIST . ($lang === 'en' ? '' : '/' . $lang) . '/' . $slug . '/index.html';
        // M52 目录形统一：历史回填也走 urlFor（带尾斜杠）；typo 残页与浅 locale 一并被
        // 下游 isDeepLang/isTypo 过滤兜住，这里直接跳过保持列表干净
        if ($lang !== 'en' && !isDeepLang($lang)) { continue; }
        if (isTypoColorName($slug)) { continue; }
        if (is_file($file)) {
            $canonicalUrls[SITE_ORIGIN . urlFor($lang, $slug)] = true;
        }
    }
    ksort($canonicalUrls);
    // Malformed machine-translated URLs (NBSP or brackets) stay live as real 200
    // pages for historical links, but are not actively submitted. Filter here,
    // after all sources have been merged, so both the local-name table and the
    // historical URL map are covered. The TSV master and rewrite rules stay as-is.
    foreach (array_keys($canonicalUrls) as $url) {
        if (strpos($url, '%C2%A0') !== false
            || strpos($url, '%5B') !== false
            || strpos($url, '%5D') !== false) {
            unset($canonicalUrls[$url]);
        }
    }
    // 质检②（doorway 红线）：浅译 locale 页面照生成（noindex,follow 由 htmlHead 打），
    // 但不进 sitemap；locale 补深译进 DEEP_LANGS 后自动重新收录。
    foreach (array_keys($canonicalUrls) as $url) {
        $seg = explode('/', trim((string) parse_url($url, PHP_URL_PATH), '/'))[0] ?? '';
        if ($seg !== '' && in_array($seg, LANGS, true) && !isDeepLang($seg)) {
            unset($canonicalUrls[$url]);
        }
    }
    // Q56 桶二①：合并僵尸双保险——bulk 名合并行的 src 即便有历史注册也不进 sitemap（页已在 writePage 摘除）
    $retireMap = bulkRetireMap();
    foreach (array_keys($canonicalUrls) as $u) {
        $rk = rtrim(mb_strtolower(rawurldecode((string) parse_url($u, PHP_URL_PATH))), '/');
        if ($rk !== '' && isset($retireMap[$rk])) { unset($canonicalUrls[$u]); }
    }
    $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
    // M181 P1(D9)③：lastmod 改 build-date 源——M123 哈希差分依赖仓外缓存文件（release/ 清盘即静默全体落旧日期，
    // D9 逮到的"弱假 P3"正是它）；根治＝不依赖隐藏态：本包所有文件确为当次烤制重写，日期即真值。
    // D9 逮的根因之一：date() 吃宿主时区 ini——同一次烤在北京早晨却落昨日日期。定死 Asia/Shanghai（全队账目口径）。
    $today = (new DateTime('now', new DateTimeZone('Asia/Shanghai')))->format('Y-m-d');
    foreach (array_keys($canonicalUrls) as $url) {
        $xml .= '  <url><loc>' . h($url) . '</loc><lastmod>' . $today . "</lastmod></url>\n";
    }
    file_put_contents($DIST . '/sitemap.xml', $xml . "</urlset>\n");
}

// Legacy image/download paths use three compact maps instead of ~90,000 exact
// locations. Both #abc and #aabbcc filenames resolve to the local color page.
$langPattern = implode('|', array_filter(array_map(fn($lg) => $lg === 'en' ? '' : $lg, LANGS)));
$imageMaps = 'map $uri $legacy_image_lang {' . "\n    default en;\n"
    . '    ~^/(' . $langPattern . ')/ $1;' . "\n}\n"
    . 'map $uri $legacy_image_hex {' . "\n    default \"\";\n"
    . '    "~^/(?:' . $langPattern . '/)?(?:images?|download|jpg|png|gif)/(?<ih>[0-9a-f]{6})(?:\.(?:jpe?g|png|gif))?$" $ih;' . "\n"
    . '    "~^/(?:' . $langPattern . '/)?(?:images?|download|jpg|png|gif)/(?<ish>[0-9a-f]{3})(?:\.(?:jpe?g|png|gif))?$" $ish$ish$ish$ish$ish$ish;' . "\n}\n"
    . 'map "$legacy_image_lang:$legacy_image_hex" $legacy_image_target {' . "\n    default \"\";\n";
foreach (BUILD_LANGS as $lang) {
    foreach ($s['colors'] as $color) {
        $hex = (string) $color['hex'];
        $target = $s['local'][$hex][$lang] ?? '';
        if ($target !== '') {
            $imageMaps .= '    "' . $lang . ':' . $hex . '" ' . urlFor($lang, $target) . ';' . "\n";
        }
    }
}
$imageMaps .= "}\n";

$template = file_get_contents($NGINX . '/vhost.template.conf');
$lines = [];
foreach ($redirects as $from => $to) {
    if ($from === $to) {
        continue;
    }
    $from = str_replace(['\\', '"'], ['\\\\', '\\"'], $from);
    $to = str_replace(['\\', '"'], ['\\\\', '\\"'], $to);
    $lines[] = '    location = "' . $from . '" { return 301 "' . $to . '"; }';
}
sort($lines);
$red = "# Generated by src/build.php; edit the builder, not this block.\n" . implode("\n", $lines);
$conf = str_replace(['__INLINE_REDIRECTS__', '__IMAGE_MAPS__'], [$red, $imageMaps], $template);
file_put_contents($NGINX . '/analogouscolors.conf', $conf);

// Color Dataset pillar: /data/*.{json,csv}, per-color JSON endpoints, /data/ page, llms.txt
$ds = dataset_generate($DIST, SITE_ORIGIN);
// Q58-①（P1 根治「签名后重算」）：dataset 覆写 /files/tokens-*（+署名头）晚于 700 行的 src/downloads 拷贝
// ＝manifest 行落后实物 10B 族。烤尾统一：dist 覆写件回贴仓内母本（防"下烤回退旧字节"），
// 再按磁盘实字节重算 dist/files/manifest.json 全行并回贴 src/downloads/manifest.json（单源闭环，手贴从此绝迹）。
foreach (['tokens-v1.0.css', 'tokens-v1.0.tailwind.js', 'tokens-dtcg-v1.0.json'] as $syncName) {
    $g = $DIST . '/files/' . $syncName;
    if (is_file($g) && is_file($ROOT . '/src/downloads/' . $syncName)
        && hash_file('sha256', $g) !== hash_file('sha256', $ROOT . '/src/downloads/' . $syncName)) {
        copy($g, $ROOT . '/src/downloads/' . $syncName);
    }
}
foreach ([$DIST . '/files/manifest.json', $ROOT . '/src/downloads/manifest.json'] as $mfPath) {
    if (!is_file($mfPath)) { continue; }
    $baseDir = dirname($mfPath);
    $mf = json_decode((string) file_get_contents($mfPath), true);
    if (!is_array($mf) || empty($mf['files'])) { continue; }
    $chg = 0;
    foreach ($mf['files'] as &$ent) {
        $bn = basename((string) ($ent['path'] ?? $ent['name'] ?? ''));
        $fp = $bn === '' ? '' : $baseDir . '/' . $bn;
        if ($fp !== '' && is_file($fp)) {
            $sha = hash_file('sha256', $fp); $bytes = filesize($fp);
            if (($ent['sha256'] ?? '') !== $sha || (int) ($ent['bytes'] ?? -1) !== $bytes) { $ent['sha256'] = $sha; $ent['bytes'] = $bytes; $chg++; }
        }
    }
    unset($ent);
    if ($chg > 0) { file_put_contents($mfPath, json_encode($mf, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n"); }
    echo "manifest[$baseDir] restamped=$chg\n";
}
// R2 search-lite S1：分片索引写盘（deploy 日随烤；单片≤64KB/总≤300KB 尺寸闸内置）
[$siN, $siB] = search_index_write($DIST);
echo "search-index shards=$siN bytes=$siB\n";

// 卡3 #82：页面伴生 .md 直出版（构建期；en 面核心页，薄页门槛 600B，md 不进 sitemap/hreflang 仅 head alternate 链）
require_once __DIR__ . '/geo_md.php';
$mdN = geo_emit_md($DIST);
$mdStrip = geo_reconcile_md_alternates($DIST); // Q58-③：孤儿 md-alternate 烤内剥除（实物裁声明）
$mdBack = 0;
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($DIST, FilesystemIterator::SKIP_DOTS)) as $mf) {
    if (strtolower($mf->getExtension()) === 'md') { $mdBack++; }
}
if ($mdBack < $mdN) { fwrite(STDERR, "BUILD FAILED: markdown companions written=$mdN but found=$mdBack\n"); exit(1); }
echo "geo-md: companions=$mdN (readback $mdBack)\n";

// 卡5 #85 轨B：站级固定徽章（构建期产物，不进 sitemap；每枚内嵌 <a> 回跳＋头注官网）
if (!is_dir($DIST . '/badge')) { mkdir($DIST . '/badge', 0777, true); }
$badgeN = 0;
foreach (badge_site_set(SITE_ORIGIN) as $bslug => $bopt) {
    $bsvg = badge_svg($bopt);
    file_put_contents($DIST . '/badge/' . $bslug . '.svg', $bsvg);
    if (@simplexml_load_string($bsvg) === false) { fwrite(STDERR, "BUILD FAILED: badge svg not parseable: $bslug\n"); exit(1); }
    $badgeN++;
}
echo "badges: site set=$badgeN (xml-verified)\n";

// 段四硬规矩④：parity gate——核心底面 7×12 缺一即 FAIL；其余面缺口如实列文件
require_once __DIR__ . '/parity_gate.php';
require_once dirname(__DIR__) . '/tools/naming_gate.php';
$par = parity_gate(BUILD_LANGS, $DIST);
file_put_contents(dirname($ROOT) . '/docs/资料/段四parity缺口.txt', implode("\n", $par['gaps']) . "\n");
if ($par['hard'] > 0) {
    fwrite(STDERR, "BUILD FAILED: parity gate core faces missing, $par[hard] violations\n");
    exit(1);
}
echo "parity: core ok, open gaps=" . count($par['gaps']) . " of $par[cells] cells\n";
// N-审二新闸：主表命名两断言（违例即断烤）
$ng = naming_gate();
foreach ($ng['lines'] as $ngl) { fwrite(STDERR, $ngl . "\n"); }
if ($ng['viol'] > 0) { fwrite(STDERR, "BUILD FAILED: naming_gate, {$ng['viol']} violations\n"); exit(1); }
echo "naming: clean\n";

// C-7 焊死（12-25 总管单）：_redirects 全量单源重放在全页面落盘后执行——fuse-only 覆写路径必被行数闸拦下
$rbOut = []; $rbRc = 0;
exec('node ' . escapeshellarg(dirname(__DIR__) . '/tools/q73_rebuild.js') . ' ' . escapeshellarg($DIST) . ' 2>&1', $rbOut, $rbRc);
echo "redirects-replay rc=" . $rbRc . ": " . implode(' / ', $rbOut) . "\n";
if ($rbRc !== 0) { fwrite(STDERR, "BUILD FAILED: _redirects replay gate red (fuse-only overwrite path)\n"); exit(1); }

// Q89 TRAD hreflang 全环（实物配对闸：双面都在才挂，幂等）
$hrOut = []; $hrRc = 0;
exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(dirname(__DIR__) . '/tools/q89_hreflang.php') . ' ' . escapeshellarg($DIST) . ' 2>&1', $hrOut, $hrRc);
echo "hreflang-ring rc=" . $hrRc . ": " . implode(' / ', $hrOut) . "\n";
if ($hrRc !== 0) { fwrite(STDERR, "BUILD FAILED: q89 hreflang ring step red\n"); exit(1); }

// M421（修复单交账口径）：两条常驻机器闸随包跑——
//   ① en_chrome_cjk_gate：英文面可见 chrome（含每个 <details> 首子必为 summary、summary/cltabs/nav/footer/h1/title 零 CJK），
//      根治老板三图的「详情」默认标签复发与出处引文中文泄漏。
//   ② script_purity_gate：全站各面「同页单文字体系」纯度（cn 面禁繁体异体、tw 面禁简体异体），根治 /cn/tools/ 繁简混排。
// 违例即断烤（部署前必绿）。
$gates = [
    'en-chrome-cjk' => dirname(__DIR__) . '/tools/en_chrome_cjk_gate.php',
    'script-purity' => dirname(__DIR__) . '/tools/script_purity_gate.php',
    'link-closure'  => dirname(__DIR__) . '/tools/link_closure_gate.php', // M427：声明集⊆实物集（死链/悬空alternate/%2F 断烤）
];
foreach ($gates as $gname => $gpath) {
    if (!is_file($gpath)) { fwrite(STDERR, "BUILD FAILED: gate missing $gpath\n"); exit(1); }
    $out = []; $rc = 0;
    exec(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($gpath) . ' ' . escapeshellarg($DIST) . ' 2>&1', $out, $rc);
    $tail = implode("\n", array_slice($out, -40));
    echo "gate[$gname] rc=$rc\n";
    if ($rc !== 0) {
        // Q99 制式：script-purity 存量同代债（264+4）走基线等值放行——违例清单必须与基线件完全一致；任何新增/变化＝照旧断烤。
        // （基线件 ASCII 路径＝Windows ACP 下 CJK 路径 is_file 必假，坑实证 12-25 23:0x）
        // W6（12-29）：基线换采 20261229 件——tools 闸 L119 变量名吞中文引号修复（`$ch」`→`{$ch}`）后输出形变，
        //   旧 12-25 件按旧（残缺）形采集必咬 DELTA；换采半径＝tw-only 353→354（12-25 后 c20 前存量，双烤树 gate 输出全等实证非 D2/D3 引入）。
        $blFile = dirname(__DIR__) . '/tools/purity-debt-baseline-20261229.txt';
        if ($gname === 'script-purity' && is_file($blFile)) {
            $norm = array_map(fn($l) => rtrim(preg_replace('~scanned=\d+\s*~', '', (string) $l)), $out);
            $norm = array_values(array_filter($norm, fn($l) => str_contains($l, '=>') || str_contains($l, 'VIOL-C2') || str_contains($l, 'fail=')));
            $bl = array_map('rtrim', array_map(fn($l) => ltrim((string) $l, "\u{FEFF}"), file($blFile, FILE_IGNORE_NEW_LINES)));
            $bl = array_values(array_filter($bl, fn($l) => $l !== ''));
            sort($norm); sort($bl);
            if ($norm === $bl) {
                echo "gate[script-purity] BASELINE-EQUAL 同代债无增放行（清单=tools/purity-debt-baseline-20261229.txt）\n";
                continue;
            }
            fwrite(STDERR, "PURITY DELTA vs baseline（新增即断烤）：\n");
            foreach (array_diff($norm, $bl) as $pd) { fwrite(STDERR, '  + ' . $pd . "\n"); }
        }
        foreach ($out as $gl) { fwrite(STDERR, $gl . "\n"); }
        fwrite(STDERR, "BUILD FAILED: $gname gate violations (rc=$rc)\n");
        exit(1);
    }
}

echo "Static build complete\n  color pages: $pages\n  sitemap URLs: " . count($canonicalUrls) . "\n  redirects: " . count($redirects) . "\n  retired-by-bulk: " . (int) ($GLOBALS['BAKE_RETIRE_SKIP'] ?? 0) . "\n  dataset colors: " . $ds['colors'] . "\n  output: $DIST\n";

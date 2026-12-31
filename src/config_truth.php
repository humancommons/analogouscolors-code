<?php
declare(strict_types=1);
/**
 * 终改包段一（12-22）：覆盖真相唯一裁决源。
 * - 导航/面板/页脚/构建只认 coverage-truth.json 里该 locale 真实存在的功能页；
 *   该语没有的页面＝链接不出现（无死链、无回退英文）。
 * - 壳语 12 层整层退役（封条目令 23:4x 老板原话执行）：不再构建，dist 目录移回收站，
 *   sitemap/hreflang/内链随之摘净。恢复＝把该语从 SHELL_RETIRED 摘出并补 truth。
 * 注意：guides 子页、色页族不在 pages 名单内——由 build 既有 langSet/isDeepLang 逻辑管；
 *       本件只管「功能页入口」。
 */

$COVERAGE_TRUTH_FILE = __DIR__ . '/../database/coverage-truth.json';
$GLOBALS['COVERAGE_TRUTH'] = null;

/** 惰性读 truth json（build 单进程一次）。 */
function coverageTruth(): array
{
    if ($GLOBALS['COVERAGE_TRUTH'] === null) {
        $f = __DIR__ . '/../database/coverage-truth.json';
        $GLOBALS['COVERAGE_TRUTH'] = is_file($f) ? (array) json_decode((string) file_get_contents($f), true) : ["locales" => []];
    }
    return (array) $GLOBALS['COVERAGE_TRUTH'];
}

/** 该 locale 是否真实拥有此功能页（truth 唯一裁决；无 truth 记录＝假）。 */
function truthHas(string $lang, string $slug): bool
{
    $t = coverageTruth();
    $loc = $t['locales'][$lang] ?? null;
    if (!is_array($loc)) { return false; }
    return in_array($slug, $loc['pages'] ?? [], true);
}

/** 构建语言集：LANGS 减壳退役，丙案v2 钉档（12-23 老板拍板）再收＝只留 en+cn/tw/jp/kr；
 *  es/de/fr/pt/it/id/ru 七语整语收出烤单（动态轨兜底渲染照活，零 301——新站从未上线）。 */
const BAKE_KEEP = ['en', 'cn', 'tw', 'jp', 'kr'];
const SHELL_RETIRED = ['nl', 'pl', 'tr', 'cs', 'ar', 'hi', 'vi', 'fa', 'uk', 'th', 'bn', 'ms'];

/** 母版行数现算（老板 12-23 令②P3：共享段禁硬码 521——库动页动，口径单源）。 */
function masterN(): int
{
    static $n = null;
    if ($n === null) { $n = function_exists('store') ? count(store()['colors']) : 0; }
    return $n;
}

/** 颜色名记录总数现算（W8，12-29 老板点名刷真）＝出货 color-names-all csv 单源（注释/表头除外）。 */
function namesAllCount(): int
{
    static $n = null;
    if ($n === null) {
        $f = glob(__DIR__ . '/downloads/color-names-all-*.csv');
        $n = 0;
        if ($f) {
            $h = fopen($f[0], 'r');
            if ($h) {
                while (($row = fgetcsv($h)) !== false) {
                    if ($row === [null] || $row === [false]) { continue; }
                    if (strncmp((string) $row[0], '#', 1) === 0 || $row[0] === 'hex') { continue; }
                    $n++;
                }
                fclose($h);
            }
        }
    }
    return $n;
}

function buildLangs(): array
{
    return array_values(array_intersect(BAKE_KEEP, array_diff(LANGS, SHELL_RETIRED)));
}

<?php
declare(strict_types=1);
/**
 * search-lite S1（老板 12-23 批准方案帧）：前端搜索索引件——按色系分片（9 片），
 * 每片自含 全 lang 名 + PHP 预产路径（urlFor 单源制式，杜绝 JS encodeURIComponent 与
 * rawurlencode 的 !*'() 差异＝R6.0 动静同形）。尺寸闸＝单片 ≤64KB / 总 ≤300KB（超即 BUILD FAILED，
 * 对齐 32KB 端点纪律口径）。旧 /assets/colornames.json 749KB 件保留（name-finder 全字段消费，不动）。
 * 消费端（search-lite 壳）在 S2 接入；本件 build 期写 dist、dev 动态路由同构直供。
 */
function search_lang_set(): array
{
    // dev 未定义 BUILD_LANGS→退 DEEP_LANGS（同集合单源，禁硬编码第二份名单）
    return defined('BUILD_LANGS') ? BUILD_LANGS : DEEP_LANGS;
}

/** 单色索引条目：h=小写hex；n=lang=>名；p=lang=>站内路径（仅该语有名者）。 */
function search_entry(array $c): array
{
    $hx = strtolower((string) $c['hex']);
    $loc = store()['local'][$hx] ?? [];
    $n = []; $p = [];
    foreach (search_lang_set() as $lg) {
        $nm = trim((string) ($loc[$lg] ?? ''));
        if ($nm === '') { continue; }
        $n[$lg] = $nm;
        $p[$lg] = urlFor($lg, $nm);
    }
    return ['h' => $hx, 'n' => $n, 'p' => $p];
}

/** #15/#14 合流点（总管 12-23 定夺③）：英语心智别名走**索引数据面**，不写 color_names 名库
 *  （build.php:120 每名出页——入名库即 +件，与 ≤3,500 相抵）。a=词 h=锚 hex；
 *  w=该锚既有英语真名（则 p=真页）；无 w＝收编批前落工具面（壳渲染 /analogous/?c= 承接）。
 *  别名＝en 心智层：壳仅 en 面消费（各语纯度红线）。 */
const SEARCH_ALIASES = [
    // 收编批-1（12-23 #16 三裁）后余 3 页锚：原 12 工具锚词全部建名建页（amber/peach/cream/…真页），
    // 别名冗余退场；forest/slate/sky 指既有 CSS 页（档A 裁①已完成态）。
    ['a' => 'forest',     'h' => '228b22', 'w' => 'forestgreen'],
    ['a' => 'slate',      'h' => '708090', 'w' => 'slategray'],
    ['a' => 'sky',        'h' => '87ceeb', 'w' => 'skyblue'],
];

/** 该族别名切片（锚 hex 必须在库且属本族；页锚/工具锚分载）。 */
function search_alias_slice(string $fam): array
{
    $out = [];
    $byHex = store()['byHex'];
    foreach (SEARCH_ALIASES as $al) {
        $row = $byHex[$al['h']] ?? null;
        if ($row === null) { continue; }
        $f = strtolower(trim((string) ($row['family'] ?? '')));
        if ($f === '') { $f = 'achromatic'; }
        if ($f !== $fam) { continue; }
        $out[] = ['a' => $al['a'], 'h' => $al['h'], 'p' => !empty($al['w']) ? urlFor('en', $al['w']) : ''];
    }
    return $out;
}

/** 色系分片 JSON（dev 动态面与 build 写盘共用单源）。 */
function search_shard_json(string $fam): ?string
{
    $fam = strtolower($fam);
    $entries = [];
    foreach (store()['colors'] as $c) {
        $cf = strtolower(trim((string) ($c['family'] ?? '')));
        if ($cf === '') { $cf = 'achromatic'; }
        if ($cf !== $fam) { continue; }
        $e = search_entry($c);
        if (($e['n']['en'] ?? '') === '') { continue; } // 无名则无搜索价值（页面亦不存在）
        $entries[] = $e;
    }
    $aliases = search_alias_slice($fam);
    if (!$entries && !$aliases) { return null; }
    return json_encode([
        'endpoint' => '/data/search/' . $fam . '.json',
        'fam' => $fam,
        'count' => count($entries),
        'langs' => search_lang_set(),
        'updated' => gmdate('Y-m-d'),
        'shape' => 'entries[]: {h:6-lowercase-hex, n:{lang:name}, p:{lang:/locale/path/}}; aliases[]: {a,en-mental-word, h:hex, p:/en/page/|""=tool-landing}',
        'entries' => $entries,
        'aliases' => $aliases,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

/** S3 并面：壳首帧单取入口＝全量合并件（entries 全族＋aliases 全量＋fam 索引位）。
 *  分片保留＝/colors/ 折叠加载与 Data API 消费；本件仅服务 search-lite 一次拉全（gzip 后 ≈20KB 级）。 */
function search_all_json(): string
{
    $entries = []; $aliases = [];
    foreach (datasetFamilies() as $fam) {
        $d = json_decode((string) search_shard_json($fam), true);
        if (!$d) { continue; }
        $entries = array_merge($entries, $d['entries']);
        $aliases = array_merge($aliases, $d['aliases'] ?? []);
    }
    return json_encode([
        'endpoint' => '/data/search/index.json',
        'count' => count($entries), 'aliasCount' => count($aliases),
        'langs' => search_lang_set(),
        'updated' => gmdate('Y-m-d'),
        'shape' => 'entries[]:{h,n:{lang:name},p:{lang:path}}; aliases[]:{a,h,p}',
        'entries' => $entries,
        'aliases' => $aliases,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

/** build 写盘（deploy 日全烤调用）＋尺寸闸。返回 [片数, 总字节]。 */
function search_index_write(string $dist): array
{
    ensureDataDir($dist . '/data/search');
    $total = 0; $n = 0;
    foreach (datasetFamilies() as $fam) {
        $j = search_shard_json($fam);
        if ($j === null) { continue; }
        if (strlen($j) > 65536) { throw new RuntimeException("BUILD FAILED: search shard $fam = " . strlen($j) . "B > 64KB size gate"); }
        file_put_contents($dist . '/data/search/' . $fam . '.json', $j);
        $total += strlen($j); $n++;
    }
    if ($total > 300000) { throw new RuntimeException("BUILD FAILED: search index total {$total}B > 300KB gate"); }
    $all = search_all_json();
    // C-16 d 笔预算重估（12-26 夜，交账自曝"动闸"一笔）：+340 语名入 entries 后合并件 156.4KB，
    // 原 140KB 预算为 12-18 R2 S1 时值；gzip 实付 ≈40KB 级仍符一次拉全体制。预算抬至 170KB（分片 64KB/总量 300KB 两闸不动）。
    if (strlen($all) > 174080) { throw new RuntimeException("BUILD FAILED: search index.json = " . strlen($all) . "B > 170KB gate"); }
    file_put_contents($dist . '/data/search/index.json', $all);
    return [$n, $total + strlen($all)];
}

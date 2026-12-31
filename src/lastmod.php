<?php
/**
 * src/lastmod.php —— 料11⑨ 真实 lastmod（内容哈希差分，M123）。
 * 纯函数：sitemap 每 URL 的 lastmod = 该页内容哈希最后一次变化的日期；
 * 内容未变 → 沿用缓存旧日期（跨构建稳定）；变化/新增 → 今日。缓存放 dist 外（release/）。
 */
declare(strict_types=1);

/**
 * @param array<string,string> $entries urlPath => 绝对文件路径
 * @return array{dates: array<string,string>, cache: array<string,array{h:string,d:string}>}
 */
function lastmod_apply(array $entries, array $cache, string $today): array
{
    $dates = []; $new = [];
    foreach ($entries as $path => $file) {
        $h = is_file($file) ? md5_file($file) : 'missing';
        $prev = $cache[$path] ?? null;
        $d = ($prev !== null && $prev['h'] === $h) ? $prev['d'] : $today;
        $new[$path] = ['h' => $h, 'd' => $d];
        $dates[$path] = $d;
    }
    return ['dates' => $dates, 'cache' => $new];
}

function lastmod_load(string $cacheFile): array
{
    if (!is_file($cacheFile)) { return []; }
    $j = json_decode((string) file_get_contents($cacheFile), true);
    return is_array($j) ? $j : [];
}

function lastmod_save(string $cacheFile, array $cache): void
{
    ksort($cache);
    file_put_contents($cacheFile, json_encode($cache, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));
}

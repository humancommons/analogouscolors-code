<?php
declare(strict_types=1);
/**
 * C-13 / A7 —— /concept/ 概念取色工具页（en 先行，cn 随本族语化批次，F1 规矩）。
 * 词→色全走可回溯映射：49 词根×五族（时段/天气/情绪/材质/场景），
 * 每根＝OKLCH 色相带+明度带+彩度带（数值参照本站母版实算色，非拍脑袋）；
 * 组合＝多词目标点取加权圆均值、带取并集短弧；选色＝母版真筛（同 mood/族页引擎），
 * 色板关系位＝paletteForHex（与色页同函数，不造第二套算）。
 * 无 JS 双轨沿 wheel 选型理由：静态托管无 GET 通道，SSR 完整示例（默认 "cyberpunk sunset"）＋JS 增算＋#c= 词组直达。
 * 三件套模板规（C-12b 血案）：body data-slug + siteHeader() + main class="wrap"——gate 里当断言查。
 */
require_once __DIR__ . '/lib/color.php';

/** 词根表：word, family, h1, h2(度，允许跨0), lmin, lmax, cmin, cmax */
function concept_roots(): array
{
    return [
        // 时段（8）
        ['w' => 'dawn', 'zh' => '黎明/清晨', 'fam' => 'time', 'h1' => 20, 'h2' => 75, 'lmin' => 0.74, 'lmax' => 0.94, 'cmin' => 0.03, 'cmax' => 0.13],
        ['w' => 'sunset', 'zh' => '日落/黄昏', 'fam' => 'time', 'h1' => 15, 'h2' => 55, 'lmin' => 0.50, 'lmax' => 0.80, 'cmin' => 0.12, 'cmax' => 0.30],
        ['w' => 'dusk', 'zh' => '暮色', 'fam' => 'time', 'h1' => 258, 'h2' => 305, 'lmin' => 0.35, 'lmax' => 0.60, 'cmin' => 0.05, 'cmax' => 0.20],
        ['w' => 'midnight', 'zh' => '午夜/深夜', 'fam' => 'time', 'h1' => 245, 'h2' => 288, 'lmin' => 0.15, 'lmax' => 0.36, 'cmin' => 0.02, 'cmax' => 0.20],
        ['w' => 'noon', 'zh' => '正午', 'fam' => 'time', 'h1' => 205, 'h2' => 250, 'lmin' => 0.85, 'lmax' => 0.98, 'cmin' => 0.01, 'cmax' => 0.10],
        ['w' => 'golden hour', 'zh' => '黄金时刻', 'fam' => 'time', 'h1' => 40, 'h2' => 72, 'lmin' => 0.60, 'lmax' => 0.82, 'cmin' => 0.10, 'cmax' => 0.22],
        ['w' => 'blue hour', 'zh' => '蓝调时刻', 'fam' => 'time', 'h1' => 228, 'h2' => 262, 'lmin' => 0.30, 'lmax' => 0.56, 'cmin' => 0.05, 'cmax' => 0.18],
        ['w' => 'night', 'zh' => '夜晚/夜色', 'fam' => 'time', 'h1' => 240, 'h2' => 282, 'lmin' => 0.18, 'lmax' => 0.42, 'cmin' => 0.02, 'cmax' => 0.18],
        // 天气（8）
        ['w' => 'rain', 'zh' => '雨/雨天', 'fam' => 'weather', 'h1' => 200, 'h2' => 242, 'lmin' => 0.45, 'lmax' => 0.76, 'cmin' => 0.01, 'cmax' => 0.09],
        ['w' => 'storm', 'zh' => '风暴/暴风雨', 'fam' => 'weather', 'h1' => 228, 'h2' => 272, 'lmin' => 0.20, 'lmax' => 0.46, 'cmin' => 0.01, 'cmax' => 0.10],
        ['w' => 'fog', 'zh' => '雾/迷雾', 'fam' => 'weather', 'h1' => 195, 'h2' => 260, 'lmin' => 0.88, 'lmax' => 0.98, 'cmin' => 0.005, 'cmax' => 0.05],
        ['w' => 'snow', 'zh' => '雪', 'fam' => 'weather', 'h1' => 205, 'h2' => 252, 'lmin' => 0.94, 'lmax' => 0.995, 'cmin' => 0.0, 'cmax' => 0.045],
        ['w' => 'heatwave', 'zh' => '热浪', 'fam' => 'weather', 'h1' => 8, 'h2' => 48, 'lmin' => 0.50, 'lmax' => 0.74, 'cmin' => 0.14, 'cmax' => 0.30],
        ['w' => 'clear sky', 'zh' => '晴空', 'fam' => 'weather', 'h1' => 205, 'h2' => 240, 'lmin' => 0.70, 'lmax' => 0.92, 'cmin' => 0.06, 'cmax' => 0.18],
        ['w' => 'thunder', 'zh' => '雷', 'fam' => 'weather', 'h1' => 268, 'h2' => 312, 'lmin' => 0.22, 'lmax' => 0.48, 'cmin' => 0.03, 'cmax' => 0.16],
        ['w' => 'wind', 'zh' => '风', 'fam' => 'weather', 'h1' => 175, 'h2' => 220, 'lmin' => 0.60, 'lmax' => 0.88, 'cmin' => 0.01, 'cmax' => 0.08],
        // 情绪（9）
        ['w' => 'calm', 'zh' => '平静/宁静', 'fam' => 'emotion', 'h1' => 178, 'h2' => 232, 'lmin' => 0.62, 'lmax' => 0.90, 'cmin' => 0.01, 'cmax' => 0.09],
        ['w' => 'energy', 'zh' => '活力/能量', 'fam' => 'emotion', 'h1' => 8, 'h2' => 62, 'lmin' => 0.56, 'lmax' => 0.86, 'cmin' => 0.15, 'cmax' => 0.30],
        ['w' => 'melancholy', 'zh' => '忧郁', 'fam' => 'emotion', 'h1' => 230, 'h2' => 272, 'lmin' => 0.30, 'lmax' => 0.55, 'cmin' => 0.02, 'cmax' => 0.11],
        ['w' => 'romance', 'zh' => '浪漫', 'fam' => 'emotion', 'h1' => 328, 'h2' => 368, 'lmin' => 0.60, 'lmax' => 0.90, 'cmin' => 0.05, 'cmax' => 0.20],
        ['w' => 'luxury', 'zh' => '奢华', 'fam' => 'emotion', 'h1' => 272, 'h2' => 315, 'lmin' => 0.26, 'lmax' => 0.50, 'cmin' => 0.07, 'cmax' => 0.22],
        ['w' => 'playfulness', 'zh' => '俏皮/活泼', 'fam' => 'emotion', 'h1' => 40, 'h2' => 105, 'lmin' => 0.72, 'lmax' => 0.94, 'cmin' => 0.09, 'cmax' => 0.22],
        ['w' => 'nostalgia', 'zh' => '怀旧', 'fam' => 'emotion', 'h1' => 25, 'h2' => 75, 'lmin' => 0.45, 'lmax' => 0.75, 'cmin' => 0.03, 'cmax' => 0.11],
        ['w' => 'grief', 'zh' => '哀伤/悲恸', 'fam' => 'emotion', 'h1' => 248, 'h2' => 300, 'lmin' => 0.16, 'lmax' => 0.38, 'cmin' => 0.0, 'cmax' => 0.07],
        ['w' => 'anger', 'zh' => '愤怒', 'fam' => 'emotion', 'h1' => 352, 'h2' => 22, 'lmin' => 0.40, 'lmax' => 0.62, 'cmin' => 0.17, 'cmax' => 0.30],
        // 材质（11）
        ['w' => 'velvet', 'zh' => '天鹅绒/丝绒', 'fam' => 'material', 'h1' => 278, 'h2' => 322, 'lmin' => 0.28, 'lmax' => 0.52, 'cmin' => 0.08, 'cmax' => 0.22],
        ['w' => 'marble', 'zh' => '大理石', 'fam' => 'material', 'h1' => 208, 'h2' => 252, 'lmin' => 0.92, 'lmax' => 0.99, 'cmin' => 0.0, 'cmax' => 0.04],
        ['w' => 'wood', 'zh' => '木/木纹', 'fam' => 'material', 'h1' => 40, 'h2' => 82, 'lmin' => 0.40, 'lmax' => 0.66, 'cmin' => 0.04, 'cmax' => 0.14],
        ['w' => 'copper', 'zh' => '铜', 'fam' => 'material', 'h1' => 28, 'h2' => 58, 'lmin' => 0.50, 'lmax' => 0.74, 'cmin' => 0.10, 'cmax' => 0.20],
        ['w' => 'silver', 'zh' => '银', 'fam' => 'material', 'h1' => 200, 'h2' => 262, 'lmin' => 0.70, 'lmax' => 0.90, 'cmin' => 0.0, 'cmax' => 0.035],
        ['w' => 'gold', 'zh' => '金', 'fam' => 'material', 'h1' => 82, 'h2' => 104, 'lmin' => 0.74, 'lmax' => 0.92, 'cmin' => 0.11, 'cmax' => 0.22],
        ['w' => 'leather', 'zh' => '皮革', 'fam' => 'material', 'h1' => 18, 'h2' => 52, 'lmin' => 0.34, 'lmax' => 0.60, 'cmin' => 0.05, 'cmax' => 0.16],
        ['w' => 'silk', 'zh' => '丝绸', 'fam' => 'material', 'h1' => 55, 'h2' => 98, 'lmin' => 0.80, 'lmax' => 0.95, 'cmin' => 0.03, 'cmax' => 0.12],
        ['w' => 'neon', 'zh' => '霓虹', 'fam' => 'material', 'h1' => 308, 'h2' => 348, 'lmin' => 0.65, 'lmax' => 0.95, 'cmin' => 0.17, 'cmax' => 0.32],
        ['w' => 'granite', 'zh' => '花岗岩', 'fam' => 'material', 'h1' => 205, 'h2' => 245, 'lmin' => 0.42, 'lmax' => 0.66, 'cmin' => 0.0, 'cmax' => 0.045],
        ['w' => 'linen', 'zh' => '亚麻', 'fam' => 'material', 'h1' => 40, 'h2' => 95, 'lmin' => 0.86, 'lmax' => 0.97, 'cmin' => 0.01, 'cmax' => 0.07],
        // 场景（13）
        ['w' => 'cyberpunk', 'zh' => '赛博朋克', 'fam' => 'scene', 'h1' => 285, 'h2' => 322, 'lmin' => 0.45, 'lmax' => 0.82, 'cmin' => 0.12, 'cmax' => 0.30],
        ['w' => 'spa', 'zh' => '水疗', 'fam' => 'scene', 'h1' => 148, 'h2' => 192, 'lmin' => 0.72, 'lmax' => 0.93, 'cmin' => 0.02, 'cmax' => 0.10],
        ['w' => 'forest', 'zh' => '森林', 'fam' => 'scene', 'h1' => 128, 'h2' => 168, 'lmin' => 0.35, 'lmax' => 0.68, 'cmin' => 0.05, 'cmax' => 0.18],
        ['w' => 'desert', 'zh' => '沙漠', 'fam' => 'scene', 'h1' => 38, 'h2' => 78, 'lmin' => 0.58, 'lmax' => 0.86, 'cmin' => 0.05, 'cmax' => 0.17],
        ['w' => 'ocean', 'zh' => '海洋/大海', 'fam' => 'scene', 'h1' => 200, 'h2' => 245, 'lmin' => 0.35, 'lmax' => 0.70, 'cmin' => 0.06, 'cmax' => 0.20],
        ['w' => 'bakery', 'zh' => '面包房', 'fam' => 'scene', 'h1' => 18, 'h2' => 68, 'lmin' => 0.72, 'lmax' => 0.94, 'cmin' => 0.04, 'cmax' => 0.15],
        ['w' => 'tropical', 'zh' => '热带', 'fam' => 'scene', 'h1' => 72, 'h2' => 145, 'lmin' => 0.62, 'lmax' => 0.92, 'cmin' => 0.11, 'cmax' => 0.26],
        ['w' => 'vintage', 'zh' => '复古', 'fam' => 'scene', 'h1' => 22, 'h2' => 82, 'lmin' => 0.50, 'lmax' => 0.82, 'cmin' => 0.03, 'cmax' => 0.11],
        ['w' => 'industrial', 'zh' => '工业', 'fam' => 'scene', 'h1' => 205, 'h2' => 248, 'lmin' => 0.44, 'lmax' => 0.72, 'cmin' => 0.0, 'cmax' => 0.06],
        ['w' => 'nursery', 'zh' => '育儿室', 'fam' => 'scene', 'h1' => 322, 'h2' => 358, 'lmin' => 0.80, 'lmax' => 0.95, 'cmin' => 0.03, 'cmax' => 0.12],
        ['w' => 'autumn', 'zh' => '秋天/秋', 'fam' => 'scene', 'h1' => 15, 'h2' => 62, 'lmin' => 0.40, 'lmax' => 0.75, 'cmin' => 0.09, 'cmax' => 0.24],
        ['w' => 'spring', 'zh' => '春天/春', 'fam' => 'scene', 'h1' => 88, 'h2' => 152, 'lmin' => 0.75, 'lmax' => 0.95, 'cmin' => 0.07, 'cmax' => 0.19],
        ['w' => 'fintech', 'zh' => '金融科技', 'fam' => 'scene', 'h1' => 228, 'h2' => 262, 'lmin' => 0.40, 'lmax' => 0.72, 'cmin' => 0.04, 'cmax' => 0.16],
    ];
}

/** 圆均值（deg）与跨0并集带 */
function concept_merge(array $hits): array
{
    $sx = 0.0; $sy = 0.0; $lmin = 1.0; $lmax = 0.0; $cmin = 0.3; $cmax = 0.0; $n = 0;
    foreach ($hits as $r) {
        $center = fmod($r['h1'] + concept_span($r) / 2, 360);
        $sx += cos(deg2rad($center)); $sy += sin(deg2rad($center));
        $lmin = min($lmin, $r['lmin']); $lmax = max($lmax, $r['lmax']);
        $cmin = min($cmin, $r['cmin']); $cmax = max($cmax, $r['cmax']);
        $n++;
    }
    $hmean = fmod(rad2deg(atan2($sy / $n, $sx / $n)) + 360, 360);
    return ['h' => $hmean, 'lmin' => $lmin, 'lmax' => $lmax, 'cmin' => $cmin, 'cmax' => $cmax, 'words' => array_column($hits, 'w')];
}
function concept_span(array $r): float
{
    return fmod($r['h2'] - $r['h1'] + 360, 360);
}
function concept_hdist(float $a, float $b): float
{
    $d = fmod(abs($a - $b), 360);
    return $d > 180 ? 360 - $d : $d;
}
function concept_in_band(float $h, array $r): bool
{
    return concept_hdist($h, fmod($r['h1'] + concept_span($r) / 2, 360)) <= concept_span($r) / 2 + 0.001;
}

/** 解析词组→命中词根（先双词后单词，最长优先，确定性） */
function concept_parse(string $phrase): array
{
    $phrase = mb_strtolower(trim($phrase));
    $tokens = preg_split('/[^a-z]+/u', $phrase, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $roots = concept_roots();
    $byWord = [];
    foreach ($roots as $r) { $byWord[$r['w']] = $r; }
    $hits = []; $used = [];
    // F1 挂账收：中文子串匹配（长词优先，确定性；'zh' 多值以 / 分）
    $zhPairs = [];
    foreach ($roots as $r) {
        if (empty($r['zh'])) { continue; }
        foreach (explode('/', $r['zh']) as $z) { $zhPairs[mb_strlen($z)][] = [$z, $r]; }
    }
    krsort($zhPairs);
    foreach ($zhPairs as $group) {
        foreach ($group as [$z, $r]) {
            if (!isset($used['zh:' . $z]) && !isset($used[$r['w']]) && mb_strpos($phrase, $z) !== false) { $hits[] = $r; $used['zh:' . $z] = true; $used[$r['w']] = true; }
        }
    }
    for ($i = 0; $i < count($tokens); $i++) {
        $big = ($i + 1 < count($tokens)) ? $tokens[$i] . ' ' . $tokens[$i + 1] : '';
        if ($big !== '' && isset($byWord[$big]) && !isset($used[$big])) { $hits[] = $byWord[$big]; $used[$big] = true; $i++; continue; }
        if (isset($byWord[$tokens[$i]]) && !isset($used[$tokens[$i]])) { $hits[] = $byWord[$tokens[$i]]; $used[$tokens[$i]] = true; }
    }
    return $hits;
}

/** 主引擎：词组→{base, band, shelf[], palette[]}，全确定性 */
function concept_run(string $phrase): array
{
    $hits = concept_parse($phrase);
    if (!$hits) { return ['hits' => [], 'base' => null]; }
    $band = concept_merge($hits);
    $s = store();
    $scored = [];
    foreach ($s['colors'] as $c) {
        [$L, $C, $H] = rgb2oklch((int) $c['rgb_r'], (int) $c['rgb_g'], (int) $c['rgb_b']);
        $inBand = true;
        $bandHit = false;
        foreach ($hits as $r) { if (concept_in_band($H, $r)) { $bandHit = true; } }
        $lPen = max(0, $L - $band['lmax']) + max(0, $band['lmin'] - $L);
        $cPen = max(0, $C - $band['cmax']) + max(0, $band['cmin'] - $C);
        $hPen = concept_hdist($H, $band['h']);
        $score = $hPen / 60 + $lPen * 3 + $cPen * 8 + ($bandHit ? 0 : 0.6);
        $scored[] = ['hex' => $c['hex'], 'name' => (string) ($c['name_en'] ?? ''), 'L' => $L, 'C' => $C, 'H' => $H, 'score' => $score];
    }
    usort($scored, static function ($a, $b) {
        if (abs($a['score'] - $b['score']) > 1e-9) { return $a['score'] < $b['score'] ? -1 : 1; }
        return strcmp($a['hex'], $b['hex']);
    });
    $base = $scored[0];
    $pal = paletteForHex($base['hex']);
    return ['hits' => $hits, 'band' => $band, 'base' => $base, 'palette' => $pal, 'shelf' => array_slice($scored, 0, 12)];
}

function concept_gate(): int
{
    $bad = 0;
    $roots = concept_roots();
    if (count($roots) < 40) { echo "FAIL concept@roots: only " . count($roots) . " roots (<40)\n"; $bad++; }
    $fams = array_count_values(array_column($roots, 'fam'));
    foreach (['time', 'weather', 'emotion', 'material', 'scene'] as $f) {
        if (($fams[$f] ?? 0) < 6) { echo "FAIL concept@fam $f: fewer than 6 roots\n"; $bad++; }
    }
    foreach ($roots as $r) {
        if ($r['lmin'] >= $r['lmax'] || $r['cmin'] > $r['cmax'] || $r['lmin'] < 0 || $r['lmax'] > 1) { echo "FAIL concept@root {$r['w']}: band invalid\n"; $bad++; }
        $run = concept_run($r['w']);
        if ($run['base'] === null) { echo "FAIL concept@root {$r['w']}: no base color\n"; $bad++; }
        elseif (concept_hdist($run['base']['H'], fmod($r['h1'] + concept_span($r) / 2, 360)) > concept_span($r) / 2 + 30) {
            echo "FAIL concept@root {$r['w']}: base hue " . round($run['base']['H'], 1) . " outside band±30\n"; $bad++;
        }
    }
    // golden 锚：词表/评分常数任何漂移都必须在这三句上现形（沿 APCA/wheel 锚点纪律）
    $gold = ['storm' => '365471', 'cyberpunk sunset' => 'bb505d', 'velvet grief' => '635ba2']; // storm 锚 Q99 刷：IS78 入册后 aircraftblue 365471 抢得带内基色（真漂移，非 bug；cyberpunk/velvet 未动＝过）
    foreach ($gold as $ph => $gx) {
        $rr = concept_run($ph);
        if (($rr['base']['hex'] ?? '') !== $gx) { echo "FAIL concept@gold [$ph]: base " . ($rr['base']['hex'] ?? '-') . " != $gx\n"; $bad++; }
    }
    // 模板三件套＋同源断言（C-12b 血案入规）
    $page = renderConcept('en', 'https://www.analogouscolors.com');
    foreach (['<body data-slug="concept-tool"', '<header', '<nav', 'class="wrap"', '<footer'] as $mark) {
        if (strpos($page, $mark) === false) { echo "FAIL concept@template: missing [" . $mark . "]\n"; $bad++; }
    }
    if (mb_stripos($page, 'cyberpunk') === false) { echo "FAIL concept@ssr: default SSR phrase missing\n"; $bad++; }
    // 双词命中断言：golden hour 必须按词组吃（非拆两词）
    $h = concept_parse('golden hour');
    if (count($h) !== 1 || ($h[0]['w'] ?? '') !== 'golden hour') { echo "FAIL concept@parse: bigram broken\n"; $bad++; }
    // Q-17 覆盖态断言（全新靶域）：mini-note 禁 opacity 叠底 + 实色四模现算 worst≥4.5（引擎=colorvision 同源 PHP 镜像）
    $css = (string) file_get_contents(__DIR__ . '/assets/style.css');
    if (preg_match('/\.cvd-mini-note\{[^}]*opacity/iu', $css)) { echo "FAIL concept@filter-op: opacity compositing returned\n"; $bad++; }
    if (!preg_match('/\.cvd-mini-note\{[^}]*color:#57606a/iu', $css)) { echo "FAIL concept@filter-fg: note must be solid muted\n"; $bad++; }
    $worst = 99.0;
    foreach (['protanopia', 'deuteranopia', 'tritanopia', 'achromatopsia'] as $m) {
        $f = cc_php_sim('57606A', $m);
        $r = cc_php_ratio($f, 'FFFFFF');
        if ($r < $worst) { $worst = $r; }
    }
    if ($worst < 4.5) { echo "FAIL concept@filter-math: four-mode worst " . number_format($worst, 2) . " < 4.5\n"; $bad++; }
    return $bad;
}

/** F1：concept 双面条（cn 面收词表挂账——zh 根注已入 roots 表） */
const CP_I18N = [
    'en' => ['title' => 'Color from a concept — words in, reasoned palette out (cyberpunk sunset, rain, velvet…) | Analogous Colors',
        'desc' => 'Type a concept like “cyberpunk sunset” or “a lake before the storm” and get a usable palette where every color carries the exact rule that chose it: 49 mapped word-roots across time, weather, emotion, material and scene — deterministic, no magic 8-ball, no external API.',
        'h1' => 'Color from a concept', 'formLabel' => 'Concept phrase', 'go' => 'Extract',
        'lead' => 'Not a mood board, not a coin-flip: this page maps concept words onto OKLCH bands (hue window, lightness band, chroma band) through a published word-list of 49 roots — then filters the same __MC__-color master every other tool uses. Every color you get can be opened and asked <em>why</em>. Try it below; the worked example is server-rendered with no JavaScript.',
        'nos' => 'Full worked example below («cyberpunk sunset») is computed server-side and needs no JavaScript; live re-runs for other phrases do. Direct links work without JS too: <code>/concept/#c=storm+lantern</code> loads on the next script run.',
        'resultH' => 'Result', 'matched' => 'Matched roots',
        'bandFmt' => 'hue target %h°, lightness %l, chroma %c.', 'bandTail' => 'The base color is the master’s closest fit to that intersection; the rest are its harmony positions (same engine as every color page).',
        'whyH' => 'Why this base color', 'whyBase1' => 'base', 'whyBase2' => 'scored by distance to each matched band (hue/60 + lightness×3 + chroma×8, out-of-band words penalized), lowest score wins, ties by HEX order',
        'whyHarmony' => 'harmony rows come from paletteForHex() — the same function every color page on this site ships; no second color engine exists here',
        'tableH' => 'The word-list is the algorithm', 'tableP' => 'All 49 roots with their bands, so you can audit (or disagree with) any assignment:',
        'posBase' => 'base · band center', 'posAna' => 'analogous (−30…+30°)', 'posComp' => 'complementary', 'posTri' => 'triadic',
        'js' => ['nores' => 'No mapped root in that phrase — the list lives at the bottom of this page (49 words; try “storm neon”, “golden hour”, “velvet grief”).',
            'roots' => 'roots', 'hueTarget' => 'hue target', 'scale' => 'scale', 'showName' => 1,
            'pBase' => 'base', 'pComp' => 'complement', 'pTriA' => 'triad A', 'pTriB' => 'triad B', 'pA30' => 'analog +30', 'pAm30' => 'analog −30']],
    'cn' => ['title' => '从一个概念出发 — 输入词语，输出讲得清理由的色板（赛博朋克、雨夜、丝绒…）| Analogous Colors',
        'desc' => '输入「赛博朋克 黄昏」或「暴雨前的湖面」这样的概念词，得到一套每个颜色都带着选取规则的可用色板：49 个映射词根横跨时段/天气/情绪/材质/场景五族——全确定性，没有魔法八球，没有外部 API。',
        'h1' => '从概念到颜色', 'formLabel' => '概念词组', 'go' => '提取',
        'lead' => '不是情绪板，也不是抛硬币：本页把概念词映射到 OKLCH 色带（色相窗、明度带、彩度带），依据是公开的 49 词根表——再在本站通用的 __MC__ 色母版上过滤。你拿到的每个颜色都可以点开追问<em>为什么</em>。示例由服务端渲染，无需 JavaScript。',
        'nos' => '下方完整示例（「赛博朋克 黄昏」）由服务端计算，无需 JavaScript；换词实时重算需要 JS。直达链接同样无 JS 可载入：<code>/cn/concept/#c=霓虹+雨</code>。',
        'resultH' => '结果', 'matched' => '命中词根',
        'bandFmt' => '目标色相 %h°，明度 %l，彩度 %c。', 'bandTail' => '基准色是母版数据里最贴合该交集的颜色；其余是它的调和位（与每个色页同一引擎）。',
        'whyH' => '为什么是这个基准色', 'whyBase1' => '基准色', 'whyBase2' => '按到各命中带的距离打分（色相/60 + 明度×3 + 彩度×8，越带罚分），得分最低者当选，平票按 HEX 序',
        'whyHarmony' => '调和行来自 paletteForHex()——本站每个色页用的同一函数；这里不存在第二套色彩引擎',
        'tableH' => '词表就是算法', 'tableP' => '49 个词根连同各自色带全公开，任何 assignment 你都可以审查（或反对）：',
        'posBase' => '基准 · 带心', 'posAna' => '类似色（−30…+30°）', 'posComp' => '互补色', 'posTri' => '三角对位',
        'js' => ['nores' => '这个词组里没有已映射的词根——完整词表在页面底部（49 词；可以试试「霓虹 风暴」「黄金时刻」「丝绒 哀伤」）。',
            'roots' => '词根', 'hueTarget' => '目标色相', 'scale' => '色阶', 'showName' => 0,
            'pBase' => '基准', 'pComp' => '互补', 'pTriA' => '三角 A', 'pTriB' => '三角 B', 'pA30' => '类似 +30',         'pAm30' => '类似 −30']],
    'de' => ['title' => 'Farbe aus einem Konzept — Wörter rein, begründete Palette raus (Cyberpunk-Sonnenuntergang, Regen, Samt…) | Analogous Colors',
        'desc' => 'Tippe ein Konzept wie „Cyberpunk-Sonnenuntergang" oder „See vor dem Sturm" und erhalte eine nutzbare Palette, bei der jede Farbe ihre exakte Auswahlregel trägt: 49 gemappte Wortwurzeln über Zeit, Wetter, Emotion, Material und Szene — deterministisch, kein magischer 8-Ball, keine externe API.',
        'h1' => 'Farbe aus einem Konzept', 'formLabel' => 'Konzept-Phrase', 'go' => 'Extrahieren',
        'lead' => 'Kein Moodboard, kein Münzwurf: Diese Seite mappt Konzeptwörter über eine publizierte Wortliste mit 49 Wurzeln auf OKLCH-Bänder (Farbtonfenster, Helligkeitsband, Sättigungsband) — und filtert dieselben __MC__ Farben, die jedes andere Werkzeug nutzt. Jede Farbe lässt sich öffnen und nach dem <em>Warum</em> fragen. Das Beispiel unten ist serverseitig gerendert, ganz ohne JavaScript.',
        'nos' => 'Das vollständige Beispiel unten («Cyberpunk-Sonnenuntergang») rechnet serverseitig ohne JavaScript; live Neu-Runden für andere Phrasen brauchen es. Direktlinks funktionieren ebenfalls ohne JS: <code>/concept/#c=storm+lantern</code> lädt beim nächsten Scriptlauf.',
        'resultH' => 'Ergebnis', 'matched' => 'Getroffene Wurzeln',
        'bandFmt' => 'Farbtonziel %h°, Helligkeit %l, Sättigung %c.', 'bandTail' => 'Die Grundfarbe ist der nächste Master-Fit auf diese Schnittmenge; die übrigen sind ihre Harmoniepositionen (dieselbe Engine wie jede Farbseite).',
        'whyH' => 'Warum diese Grundfarbe', 'whyBase1' => 'basis', 'whyBase2' => 'bewertet nach Distanz zu jedem getroffenen Band (Farbton/60 + Helligkeit×3 + Sättigung×8, außerhalb der Bänder wird bestraft), niedrigster Score gewinnt, Gleichstand nach HEX-Reihenfolge',
        'whyHarmony' => 'Harmonie-Zeilen kommen aus paletteForHex() — derselben Funktion, die jede Farbseite dieser Site ausliefert; eine zweite Farb-Engine existiert hier nicht',
        'tableH' => 'Die Wortliste ist der Algorithmus', 'tableP' => 'Alle 49 Wurzeln mit ihren Bändern, damit du jede Zuweisung prüfen (oder ihr widersprechen) kannst:',
        'posBase' => 'Basis · Bandmitte', 'posAna' => 'analog (−30…+30°)', 'posComp' => 'komplementär', 'posTri' => 'triadisch',
        'js' => ['nores' => 'Keine gemappte Wurzel in dieser Phrase — die Liste steht unten auf der Seite (49 Wörter; versuche „sturm neongrün", „goldene stunde", „samt trauer").',
            'roots' => 'wurzeln', 'hueTarget' => 'farbtonziel', 'scale' => 'skala', 'showName' => 1,
            'pBase' => 'basis', 'pComp' => 'komplement', 'pTriA' => 'triade A', 'pTriB' => 'triade B', 'pA30' => 'analog +30', 'pAm30' => 'analog −30']],
    'es' => ['title' => 'Color desde un concepto — entran palabras, sale una paleta razonada (atardecer cyberpunk, lluvia, terciopelo…) | Analogous Colors',
        'desc' => 'Escribe un concepto como «atardecer cyberpunk» o «lago antes de la tormenta» y obtén una paleta útil donde cada color carga la regla exacta que lo eligió: 49 raíces mapeadas entre tiempo, clima, emoción, material y escena — determinista, sin bola 8 mágica, sin API externa.',
        'h1' => 'Color desde un concepto', 'formLabel' => 'Frase concepto', 'go' => 'Extraer',
        'lead' => 'Ni tabla de humor ni moneda al aire: esta página mapea palabras conceptuales sobre bandas OKLCH (ventana de tono, banda de luz, banda de croma) mediante una lista publicada de 49 raíces — y filtra los mismos __MC__ colores que usa cada herramienta. Cada color se puede abrir y preguntar <em>por qué</em>. El ejemplo está servido por el servidor sin JavaScript.',
        'nos' => 'El ejemplo completo de abajo («atardecer cyberpunk») se calcula en el servidor sin JavaScript; recalcular en vivo requiere JS. Los enlaces directos también funcionan sin JS: <code>/concept/#c=storm+lantern</code> carga en la siguiente pasada del script.',
        'resultH' => 'Resultado', 'matched' => 'Raíces coincidentes',
        'bandFmt' => 'tono objetivo %h°, luz %l, croma %c.', 'bandTail' => 'El color base es el ajuste más cercano del máster a esa intersección; los demás son sus posiciones de armonía (el mismo motor que cada página de color).',
        'whyH' => 'Por qué esta base', 'whyBase1' => 'base', 'whyBase2' => 'puntuado por distancia a cada banda acertada (tono/60 + luz×3 + croma×8, penaliza fuera de banda), gana la puntuación más baja, empates por orden HEX',
        'whyHarmony' => 'las filas de armonía salen de paletteForHex() — la misma función que sirven todas las páginas de color del sitio; no existe un segundo motor cromático aquí',
        'tableH' => 'La lista de palabras ES el algoritmo', 'tableP' => 'Las 49 raíces con sus bandas, para auditar (o discrepar de) cualquier asignación:',
        'posBase' => 'base · centro de banda', 'posAna' => 'análogos (−30…+30°)', 'posComp' => 'complementario', 'posTri' => 'triádico',
        'js' => ['nores' => 'Ninguna raíz mapeada en esa frase — la lista vive al pie de la página (49 palabras; prueba «tormenta neón», «hora dorada», «terciopelo duelo»).',
            'roots' => 'raíces', 'hueTarget' => 'tono objetivo', 'scale' => 'escala', 'showName' => 1,
            'pBase' => 'base', 'pComp' => 'complemento', 'pTriA' => 'tríada A', 'pTriB' => 'tríada B', 'pA30' => 'análog +30', 'pAm30' => 'análog −30']],
    'fr' => ['title' => 'Couleur depuis un concept — des mots entrent, une palette raisonnée sort (coucher cyberpunk, pluie, velours…) | Analogous Colors',
        'desc' => 'Tapez un concept comme « coucher de soleil cyberpunk » ou « lac avant l’orage » et obtenez une palette exploitable où chaque couleur porte la règle exacte qui l’a choisie : 49 racines mappées couvrant temps, météo, émotion, matière et scène — déterministe, pas de boule 8 magique, pas d’API externe.',
        'h1' => 'Couleur depuis un concept', 'formLabel' => 'Phrase concept', 'go' => 'Extraire',
        'lead' => 'Ni planche d’ambiance ni pile ou face : cette page mappe les mots conceptuels sur des bandes OKLCH (fenêtre de teinte, bande de luminance, bande de saturation) via une liste publiée de 49 racines — puis filtre les mêmes __MC__ couleurs que tous les autres outils. Chaque couleur s’ouvre et se demande <em>pourquoi</em>. L’exemple est calculé côté serveur, sans JavaScript.',        'nos' => 'L’exemple complet ci-dessous (« coucher cyberpunk ») est calculé côté serveur sans JavaScript ; les re-calculs en direct en demandent. Les liens directs fonctionnent aussi sans JS : <code>/concept/#c=storm+lantern</code> se charge au prochain passage du script.',
        'resultH' => 'Résultat', 'matched' => 'Racines trouvées',
        'bandFmt' => 'teinte cible %h°, luminance %l, chroma %c.', 'bandTail' => 'La couleur de base est l’ajustement le plus proche du master à cette intersection ; les autres sont ses positions d’harmonie (même moteur que chaque page couleur).',
        'whyH' => 'Pourquoi cette base', 'whyBase1' => 'base', 'whyBase2' => 'noté par distance à chaque bande touchée (teinte/60 + luminance×3 + chroma×8, hors bande pénalisé), le score le plus bas gagne, égalité par ordre HEX',
        'whyHarmony' => 'les lignes d’harmonie viennent de paletteForHex() — la même fonction que livrent toutes les pages couleur du site ; il n’existe pas de second moteur couleur ici',
        'tableH' => 'La liste de mots EST l’algorithme', 'tableP' => 'Les 49 racines avec leurs bandes, pour auditer (ou contester) toute assignation :',
        'posBase' => 'base · centre de bande', 'posAna' => 'analogues (−30…+30°)', 'posComp' => 'complémentaire', 'posTri' => 'triadique',
        'js' => ['nores' => 'Aucune racine mappée dans cette phrase — la liste vit en bas de page (49 mots ; essayez « orage néon », « heure dorée », « velours chagrin »).',
            'roots' => 'racines', 'hueTarget' => 'teinte cible', 'scale' => 'échelle', 'showName' => 1,
            'pBase' => 'base', 'pComp' => 'complément', 'pTriA' => 'triade A', 'pTriB' => 'triade B', 'pA30' => 'analog +30', 'pAm30' => 'analog −30']],
    'pt' => ['title' => 'Cor a partir de conceito — palavras entram, paleta justificada sai (pôr do sol cyberpunk, chuva, veludo…) | Analogous Colors',
        'desc' => 'Digite um conceito como «pôr do sol cyberpunk» ou «lago antes da tempestade» e receba uma paleta usável em que cada cor traz a regra exata que a escolheu: 49 raízes mapeadas em tempo, clima, emoção, material e cena — determinístico, sem bola 8 mágica, sem API externa.',
        'h1' => 'Cor a partir de conceito', 'formLabel' => 'Frase-conceito', 'go' => 'Extrair',
        'lead' => 'Nem moodboard nem cara ou coroa: esta página mapeia palavras de conceito sobre bandas OKLCH (janela de matiz, faixa de luz, faixa de croma) por uma lista publicada de 49 raízes — e filtra os mesmos __MC__ cores que toda ferramenta usa. Cada cor pode ser aberta e questionada <em>por quê</em>. O exemplo roda no servidor, sem JavaScript.',
        'nos' => 'O exemplo completo abaixo («pôr do sol cyberpunk») é calculado no servidor sem JavaScript; recálculos ao vivo exigem JS. Links diretos também funcionam sem JS: <code>/concept/#c=storm+lantern</code> carrega na próxima execução do script.',
        'resultH' => 'Resultado', 'matched' => 'Raízes casadas',
        'bandFmt' => 'matiz alvo %h°, luz %l, croma %c.', 'bandTail' => 'A cor base é o ajuste mais próximo do master àquela interseção; as demais são suas posições de harmonia (o mesmo motor de cada página de cor).',
        'whyH' => 'Por que esta base', 'whyBase1' => 'base', 'whyBase2' => 'pontuada pela distância a cada banda atingida (matiz/60 + luz×3 + croma×8, fora da banda penaliza), menor pontuação vence, empate por ordem HEX',
        'whyHarmony' => 'as linhas de harmonia vêm de paletteForHex() — a mesma função que todas as páginas de cor do site entregam; não existe segundo motor de cor aqui',
        'tableH' => 'A lista de palavras É o algoritmo', 'tableP' => 'As 49 raízes com suas bandas, para auditar (ou discordar de) qualquer atribuição:',
        'posBase' => 'base · centro da banda', 'posAna' => 'análogos (−30…+30°)', 'posComp' => 'complementar', 'posTri' => 'triádico',
        'js' => ['nores' => 'Nenhuma raiz mapeada nessa frase — a lista fica no pé da página (49 palavras; teste «tempestade neon», «hora dourada», «veludo luto»).',
            'roots' => 'raízes', 'hueTarget' => 'matiz alvo', 'scale' => 'escala', 'showName' => 1,
            'pBase' => 'base', 'pComp' => 'complemento', 'pTriA' => 'tríade A', 'pTriB' => 'tríade B', 'pA30' => 'análog +30', 'pAm30' => 'análog −30']],
    'ru' => ['title' => 'Цвет из понятия — слова на входе, обоснованная палитра на выходе (киберпанк-закат, дождь, бархат…) | Analogous Colors',
        'desc' => 'Напишите понятие вроде «киберпанк-закат» или «озеро перед грозой» — получите рабочую палитру, где у каждого цвета точное правило выбора: 49 маппинг-корней по времени, погоде, эмоциям, материалам и сценам — детерминированно, без волшебного шара и внешних API.',
        'h1' => 'Цвет из понятия', 'formLabel' => 'Фраза-понятие', 'go' => 'Извлечь',
        'lead' => 'Не мудборд и не подбрасывание монетки: страница маппит понятийные слова на полосы OKLCH (окно тона, полоса светлоты, полоса хроматичности) по опубликованному списку из 49 корней — и фильтрует те же __MC__ цветов, что и любой другой инструмент. Каждый цвет можно открыть и спросить <em>почему</em>. Пример ниже рендерится сервером, JavaScript не нужен.',
        'nos' => 'Полный пример ниже («киберпанк-закат») считается на сервере без JavaScript; живой пересчёт других фраз его требует. Прямые ссылки работают и без JS: <code>/concept/#c=storm+lantern</code> загрузится на следующем проходе скрипта.',
        'resultH' => 'Результат', 'matched' => 'Попавшие корни',
        'bandFmt' => 'целевой тон %h°, светлота %l, хрома %c.', 'bandTail' => 'Базовый цвет — ближайший фит мастера к этому пересечению; остальные — его позиции гармонии (тот же движок, что на каждой цветовой странице).',
        'whyH' => 'Почему такая база', 'whyBase1' => 'база', 'whyBase2' => 'оценка по расстоянию до каждой пойманной полосы (тон/60 + светлота×3 + хрома×8, вне полосы штраф), минимальный счёт побеждает, ничьи — по порядку HEX',
        'whyHarmony' => 'строки гармонии из paletteForHex() — та же функция, что поставляет каждая цветовая страница сайта; второго цветового движка здесь нет',
        'tableH' => 'Список слов — и есть алгоритм', 'tableP' => 'Все 49 корней с полосами, чтобы проверить (или оспорить) любое назначение:',
        'posBase' => 'база · центр полосы', 'posAna' => 'аналоги (−30…+30°)', 'posComp' => 'комплемент', 'posTri' => 'триада',
        'js' => ['nores' => 'В этой фразе нет маппинг-корня — список внизу страницы (49 слов; попробуйте «шторм неон», «золотой час», «бархат печали»).',
            'roots' => 'корни', 'hueTarget' => 'цель по тону', 'scale' => 'шкала', 'showName' => 1,
            'pBase' => 'база', 'pComp' => 'комплемент', 'pTriA' => 'триада A', 'pTriB' => 'триада B', 'pA30' => 'аналог +30', 'pAm30' => 'аналог −30']],
    'it' => ['title' => 'Colore da un concetto — parole in entrata, palette ragionate in uscita (tramonto cyberpunk, pioggia, velluto…) | Analogous Colors',
        'desc' => 'Digita un concetto come “tramonto cyberpunk” o “lago prima della tempesta” e ottieni una palette usabile dove ogni colore porta la regola esatta che l’ha scelto: 49 radici mappate tra tempo, meteo, emozione, materiale e scena — deterministica, niente palla 8 magica, nessuna API esterna.',
        'h1' => 'Colore da un concetto', 'formLabel' => 'Frase concetto', 'go' => 'Estrai',
        'lead' => 'Non una moodboard, non un lancio della moneta: questa pagina mappa le parole concetto su bande OKLCH (finestra di tinta, banda di luce, banda di croma) tramite una lista pubblicata di 49 radici — e filtra gli stessi __MC__ colori che usa ogni altro strumento. Ogni colore si può aprire e chiedere <em>perché</em>. L’esempio è renderizzato dal server, senza JavaScript.',
        'nos' => 'L’esempio completo qui sotto («tramonto cyberpunk») è calcolato lato server e non richiede JavaScript; i ricalcoli live di altre frasi sì. I link diretti funzionano senza JS: <code>/concept/#c=storm+lantern</code> si carica alla prossima esecuzione dello script.',
        'resultH' => 'Risultato', 'matched' => 'Radici colpite',
        'bandFmt' => 'tinta obiettivo %h°, luce %l, croma %c.', 'bandTail' => 'Il colore base è il fit più vicino del master a quell’intersezione; gli altri sono le sue posizioni di armonia (stesso motore di ogni pagina colore).',
        'whyH' => 'Perché questo base', 'whyBase1' => 'base', 'whyBase2' => 'punteggiato per distanza a ogni banda colpita (tinta/60 + luce×3 + croma×8, fuori banda penalizzato), vince il punteggio più basso, parità per ordine HEX',
        'whyHarmony' => 'le righe di armonia vengono da paletteForHex() — la stessa funzione servita da ogni pagina colore del sito; qui non esiste un secondo motore colore',
        'tableH' => 'La lista di parole È l’algoritmo', 'tableP' => 'Tutte le 49 radici con le loro bande, per verificare (o contestare) ogni assegnazione:',
        'posBase' => 'base · centro banda', 'posAna' => 'analoghi (−30…+30°)', 'posComp' => 'complementare', 'posTri' => 'triadico',
        'js' => ['nores' => 'Nessuna radice mappata in questa frase — la lista sta in fondo alla pagina (49 parole; prova “tempesta neon”, “ora d’oro”, “velluto lutto”).',
            'roots' => 'radici', 'hueTarget' => 'tinta obiettivo', 'scale' => 'scala', 'showName' => 1,
            'pBase' => 'base', 'pComp' => 'complemento', 'pTriA' => 'triade A', 'pTriB' => 'triade B', 'pA30' => 'analog +30', 'pAm30' => 'analog −30']],
    'kr' => ['title' => '개념에서 색 만들기 — 말을 넣으면 근거 있는 팔레트가 (사이버선셋, 비, 벨벳…) | Analogous Colors',
        'desc' => '«사이버펑크 노을»이나 «폭풍 전 호수» 같은 개념을 입력하면, 모든 색이 선택 규칙을 달고 나오는 실전 팔레트를 얻습니다: 시간·날씨·감정·재질·장면의 49개 매핑 어근 — 결정론적, 마술 8구도 외부 API도 없습니다.',
        'h1' => '개념에서 색', 'formLabel' => '개념 구문', 'go' => '추출',
        'lead' => '무드보드도 coin flip도 아닙니다: 이 페이지는 공개된 49 어근 목록으로 개념 말을 OKLCH 대역(색상 창·명도 대·채도 대)에 매핑한 뒤, 다른 도구와 같은 __MC__색 마스터를 필터합니다. 얻은 모든 색은 열어 <em>왜</em>인지 물을 수 있어요. 아래 예시는 서버 렌더링 — JS 불필요.',
        'nos' => '아래 완전 예시(«사이버펑크 노을»)는 서버 계산이라 JavaScript가 없어도 됩니다. 다른 구문의 실시간 재계산엔 JS가 필요해요. 직링크도 JS 없이 동작: <code>/concept/#c=storm+lantern</code>은 스크립트 다음 실행 때-load됩니다.',
        'resultH' => '결과', 'matched' => '매칭 어근',
        'bandFmt' => '목표 색상 %h°, 명도 %l, 채도 %c.', 'bandTail' => '베이스 색은 그 교차점에 가장 가까운 마스터 색이고, 나머지는 그 하모니 위치입니다(모든 색 페이지와 같은 엔진).',
        'whyH' => '이 베이스 색인 이유', 'whyBase1' => '베이스',         'whyBase2' => '각 매칭 대역까지의 거리로 채점(색상/60 + 명도×3 + 채도×8, 대역 밖은 감점), 최저점 승리, 동점은 HEX 순서',
        'whyHarmony' => '하모니 행은 paletteForHex() 산출 — 사이트 모든 색 페이지가 쓰는 그 함수, 두 번째 색 엔진은 없습니다',
        'tableH' => '단어 목록이 곧 알고리즘', 'tableP' => '49개 어근 전부와 그 대역 — 어떤 배정이라도 검증(또는 반론)할 수 있게:',
        'posBase' => '베이스 · 대역 중심', 'posAna' => '유사색(−30…+30°)', 'posComp' => '보색', 'posTri' => '삼각',
        'js' => ['nores' => '이 구문엔 매핑 어근이 없어요 — 목록은 페이지 아래(49개 단어; «폭풍 네온», «골든아워», «벨벳 슬픔» 시도해보세요).',
            'roots' => '어근', 'hueTarget' => '목표 색상', 'scale' => '스케일', 'showName' => 1,
            'pBase' => '베이스', 'pComp' => '보색', 'pTriA' => '삼각 A', 'pTriB' => '삼각 B', 'pA30' => '유사 +30', 'pAm30' => '유사 −30']],
    'jp' => ['title' => 'コンセプトから色を — 言葉を入れると根拠あるパレットが（サイバーパンク夕暮れ、雨、ビロード…） | Analogous Colors',
        'desc' => '「サイバーパンク夕暮れ」「嵐前の湖」などの語を入れると、全色に選択ルールが付いた実用パレットが出ます：時間・天気・感情・素材・場面の 49 マッピング語根 — 決定論的で、マジック8ボールも外部 API もなし。',
        'h1' => 'コンセプトから色', 'formLabel' => 'コンセプト句', 'go' => '抽出',
        'lead' => 'ムードボードでもコイン toss でもありません：本ページは公開の 49 語根リストでコンセプト語を OKLCH 帯（色相窓・明度帯・彩度帯）へマッピングし、ほかのツールと同じ __MC__ 色マスターを絞り込みます。得た各色は開いて <em>なぜ</em> を尋ねられます。下記見本はサーバー描画、JavaScript 不要。',
        'nos' => '下の完全な作例（«サイバーパンク夕暮れ»）はサーバー計算で JavaScript 不要。語を変えたライブ再計算には JS が必要です。直リンクも JS なしで動作：<code>/concept/#c=storm+lantern</code> はスクリプト次回実行時に読み込まれます。',
        'resultH' => '結果', 'matched' => 'マッチ語根',
        'bandFmt' => '目標色相 %h°、明度 %l、彩度 %c。', 'bandTail' => 'ベース色はその交点へのマスター最寄適合、残りはその調和位置（各カラーページと同じエンジン）。',
        'whyH' => 'このベース色の理由', 'whyBase1' => 'ベース', 'whyBase2' => '各ヒット帯までの距離で採点（色相/60＋明度×3＋彩度×8、帯外は減点）、最低点の勝ち、同点は HEX 順',
        'whyHarmony' => '調和行は paletteForHex() 産出 — サイト全カラーページが出荷する同じ関数で、第二の色エンジンは存在しません',
        'tableH' => '語列表こそアルゴリズム', 'tableP' => '割当を監査（または異議）できるよう、49 語根全と帯を掲載：',
        'posBase' => 'ベース · 帯中心', 'posAna' => '類似（−30…+30°）', 'posComp' => '補色', 'posTri' => 'トライアド',
        'js' => ['nores' => 'その句にマップ語根なし — 一覧はページ最下部（49語；「嵐ネオン」「ゴールデンアワー」「ビロード追悼」をお試しください）。',
            'roots' => '語根', 'hueTarget' => '目標色相', 'scale' => 'スケール', 'showName' => 1,
            'pBase' => 'ベース', 'pComp' => '補色', 'pTriA' => 'トライアド A', 'pTriB' => 'トライアド B', 'pA30' => '類似 +30', 'pAm30' => '類似 −30']],
    'tw' => ['title' => '從概念到顏色 — 輸入詞語，輸出講得出理由的色板（賽博朋克黃昏、雨、絲絨…） | Analogous Colors',
        'desc' => '輸入「賽博朋克黃昏」或「暴風雨前的湖面」這類概念詞，得到一套每個顏色都帶著選取規則的可用色板：49 個映射詞根橫跨時段／天氣／情緒／材質／場景——全確定性，沒有魔法八球，沒有外部 API。',
        'h1' => '從概念到顏色', 'formLabel' => '概念詞組', 'go' => '提取',
        'lead' => '不是情緒板，也不是擲硬幣：本頁把概念詞映射到 OKLCH 色帶（色相窗、明度帶、彩度帶），依據是公開的 49 詞根表——再在本站通用的 __MC__ 色母版上過濾。你拿到的每個顏色都可以點開追問<em>為什麼</em>。示例由服務端渲染，無需 JavaScript。',
        'nos' => '下方完整範例（「賽博朋克黃昏」）由服務端計算，無需 JavaScript；換詞即時重算需要 JS。直達連結同樣無需 JS：<code>/concept/#c=storm+lantern</code> 會在腳本次輪執行時載入。',
        'resultH' => '結果', 'matched' => '命中詞根',
        'bandFmt' => '目標色相 %h°、明度 %l、彩度 %c。', 'bandTail' => '基準色是母版對該交集的最貼近擬合；其餘是它的和諧位置（與每個顏色頁同一引擎）。',
        'whyH' => '為什麼是這個基準色', 'whyBase1' => '基準', 'whyBase2' => '依到每個命中色帶的距離計分（色相/60＋明度×3＋彩度×8，帶外扣分），最低分獲勝，同分依 HEX 順序',
        'whyHarmony' => '和諧列出自 paletteForHex()——本站每個顏色頁出貨的同一函數；這裡不存在第二套顏色引擎',
        'tableH' => '詞表就是演算法', 'tableP' => '全部 49 詞根與其色帶，供你稽核（或反對）任何指派：',
        'posBase' => '基準 · 色帶中心', 'posAna' => '類似（−30…+30°）', 'posComp' => '互補', 'posTri' => '三角',
        'js' => ['nores' => '該詞組沒有映射詞根——清單在本頁底部（49 個詞；試試「暴風雨霓虹」「黃金時刻」「絲絨哀悼」）。',
            'roots' => '詞根', 'hueTarget' => '目標色相', 'scale' => '梯度', 'showName' => 1,
            'pBase' => '基準', 'pComp' => '互補', 'pTriA' => '三角 A', 'pTriB' => '三角 B', 'pA30' => '類似 +30', 'pAm30' => '類似 −30']],
    'id' => ['title' => 'Warna dari konsep — kata masuk, palet beralasan keluar (senja cyberpunk, hujan, beludru…) | Analogous Colors',
        'desc' => 'Ketik konsep seperti “senja cyberpunk” atau “danau sebelum badai” dan dapatkan palet terpakai di mana tiap warna membawa aturan persis yang memilihnya: 49 akar kata terpetakan lintas waktu, cuaca, emosi, material, dan adegan — deterministik, tanpa bola 8 ajaib, tanpa API eksternal.',
        'h1' => 'Warna dari konsep', 'formLabel' => 'Frasa konsep', 'go' => 'Ekstrak',
        'lead' => 'Bukan papan suasana, bukan lemparan koin: halaman ini memetakan kata konsep ke pita OKLCH (jendela rona, pita terang, pita kroma) lewat daftar publik 49 akar — lalu menyaring __MC__ warna master yang sama dipakai semua alat. Tiap warna bisa dibuka dan ditanya <em>kenapa</em>. Contoh di bawah dirender server, tanpa JavaScript.',
        'nos' => 'Contoh lengkap di bawah («senja cyberpunk») dihitung di server tanpa JavaScript; hitung ulang frasa lain secara langsung butuh JS. Tautan langsung juga jalan tanpa JS: <code>/concept/#c=storm+lantern</code> termuat pada jalannya skrip berikutnya.',
        'resultH' => 'Hasil', 'matched' => 'Akar kena',
        'bandFmt' => 'rona target %h°, terang %l, kroma %c.', 'bandTail' => 'Warna dasar ialah fit master terdekat ke irisan itu; sisanya posisi harmoninya (mesin yang sama dengan tiap halaman warna).',
        'whyH' => 'Kenapa dasar ini', 'whyBase1' => 'dasar', 'whyBase2' => 'dinilai dari jarak ke tiap kena (rona/60 + terang×3 + kroma×8, keluar pita kena penalti), skor terendah menang, seri ikut urutan HEX',
        'whyHarmony' => 'baris harmoni keluar dari paletteForHex() — fungsi yang sama dipakai semua halaman warna situs ini; tidak ada mesin warna kedua di sini',
        'tableH' => 'Daftar kata ADALAH algoritmanya', 'tableP' => 'Semua 49 akar beserta pitanya, supaya tiap penetapan bisa diaudit (atau dibantah):',
        'posBase' => 'dasar · pusat pita', 'posAna' => 'analog (−30…+30°)', 'posComp' => 'komplementer', 'posTri' => 'triad',
        'js' => ['nores' => 'Tak ada akar terpetakan di frasa itu — daftarnya ada di dasar halaman (49 kata; coba “badai neon”, “jam emas”, “beludru duka”).',
            'roots' => 'akar', 'hueTarget' => 'rona target', 'scale' => 'skala', 'showName' => 1,
            'pBase' => 'dasar', 'pComp' => 'komplemen', 'pTriA' => 'triad A', 'pTriB' => 'triad B', 'pA30' => 'analog +30', 'pAm30' => 'analog −30']],
];

function renderConcept(string $lang, string $origin): string
{
    $L = isset(CP_I18N[$lang]) ? CP_I18N[$lang] : CP_I18N['en'];
    $lang = isset(CP_I18N[$lang]) ? $lang : 'en';
    $cn = $lang === 'cn';
    $demo = $cn ? '赛博朋克 黄昏' : 'cyberpunk sunset';
    $run = concept_run($demo);
    $selfUrl = $origin . ($cn ? '/cn/concept/' : '/concept/');
    $title = $L['title'];
    $desc = $L['desc'];
    $hreflang = '';
    foreach (array_intersect(BAKE_KEEP, array_keys(CP_I18N)) as $hlg) {
        $hreflang .= '<link rel="alternate" hreflang="' . h(HTML_LANG[$hlg]) . '" href="' . h($origin . ($hlg === 'en' ? '/' : '/' . $hlg . '/') . 'concept/') . '">' . "\n";
    }
    $hreflang .= '<link rel="alternate" hreflang="x-default" href="' . h($origin . '/concept/') . '">';
    $o = htmlHead($lang, $title, $desc, $selfUrl, $hreflang, '');
    $o .= '<body data-slug="concept-tool" data-lang="' . h($lang) . '">' . "\n" . siteHeader($lang, $cn ? 'concept/' : 'concept/') . "<main id=\"main\" class=\"wrap\">\n";
    $o .= '<h1>' . h($L['h1']) . "</h1>\n" . cvdMiniBar($lang);
    $o .= '<p class="lead">' . $L['lead'] . '</p>' . "\n";
    $o .= '<form id="cp-form" class="cw-form" action="' . h($cn ? '/cn/concept/' : '/concept/') . '" onsubmit="return false;"><label for="cp-in">' . h($L['formLabel']) . '</label>'
        . '<input id="cp-in" type="text" value="' . h($demo) . '" maxlength="48" autocomplete="off" spellcheck="false">'
        . '<button type="button" id="cp-go">' . h($L['go']) . '</button></form>' . "\n";
    $o .= '<noscript><p>' . $L['nos'] . '</p></noscript>' . "\n";
    $o .= '<div id="cp-out"></div>' . "\n";

    // SSR demo
    if ($run['base'] !== null) {
        $words = implode(' + ', $run['band']['words']);
        $o .= '<h2>' . h($L['resultH']) . ': ' . h($demo) . '</h2>' . "\n";
        $o .= '<p><strong>' . h($L['matched']) . ':</strong> ' . h($words) . ' — ' . h(strtr($L['bandFmt'], ['%h' => number_format($run['band']['h'], 1), '%l' => number_format($run['band']['lmin'], 2) . '–' . number_format($run['band']['lmax'], 2), '%c' => number_format($run['band']['cmin'], 2) . '–' . number_format($run['band']['cmax'], 2)])) . ' ' . h($L['bandTail']) . "</p>\n";
        $o .= '<div class="wall">' . "\n";
        $positions = [
            ['label' => $L['posBase'], 'hexes' => [$run['base']['hex']]],
            ['label' => $L['posAna'], 'hexes' => $run['palette']['analogous']],
            ['label' => $L['posComp'], 'hexes' => $run['palette']['complementary']],
            ['label' => $L['posTri'], 'hexes' => $run['palette']['triadic']],
        ];
        foreach ($positions as $pos) {
            foreach (array_unique($pos['hexes']) as $hx) {
                $rw = contrastRatio($hx, 'ffffff'); $rb = contrastRatio($hx, '000000');
                $best = max($rw, $rb); $tag = $best >= 7 ? 'AAA' : ($best >= 4.5 ? 'AA' : 'low');
                $cls = $tag === 'low' ? 'pv pv-fail' : 'pv pv-pass';
                $st = store();
                [$oL, $oC, $oH] = rgb2oklch((int) hexdec(substr($hx, 0, 2)), (int) hexdec(substr($hx, 2, 2)), (int) hexdec(substr($hx, 4, 2)));
                $lchTip = ' · L ' . number_format($oL, 3) . ' C ' . number_format($oC, 3) . ' H ' . number_format($oH, 1) . '°';
                $cn2 = $st['canonical'][$hx]['en'] ?? '';
                $o .= '<span class="cw-chip" title="' . h($pos['label'] . $lchTip) . '"><span class="dot" style="background:#' . h($hx) . '"></span>#' . strtoupper(h($hx));
                if ($cn2 !== '' && !$cn) { $o .= ' <a href="' . h(urlFor('en', $cn2)) . '">' . h(ucfirst($cn2)) . '</a>'; }
                $o .= ' <span class="' . $cls . '">' . $tag . '</span> <a href="' . h($cn ? '/cn/color-scale/#p=' : '/color-scale/#p=') . h($hx) . '">' . h($L['js']['scale']) . '</a></span>' . "\n";
            }
        }
        $o .= "</div>\n";
        // 为什么是这个色（证据链式解释）
        $b = $run['base'];
        $whyLines = [];
        $o .= '<h3>' . h($L['whyH']) . '</h3><ul>' . "\n";
        $famZh = ['time' => '时段', 'weather' => '天气', 'emotion' => '情绪', 'material' => '材质', 'scene' => '场景'];
        foreach ($run['hits'] as $r) {
            $whyLines[] = $cn
                ? '“' . $r['w'] . '”（' . ($r['zh'] ?? '') . '）→ 色相 ' . $r['h1'] . '–' . $r['h2'] . '°，明度 L ' . $r['lmin'] . '–' . $r['lmax'] . '，彩度 C ' . $r['cmin'] . '–' . $r['cmax'] . '（' . $famZh[$r['fam']] . '族）'
                : '“' . $r['w'] . '” → hue ' . $r['h1'] . '–' . $r['h2'] . '°, L ' . $r['lmin'] . '–' . $r['lmax'] . ', C ' . $r['cmin'] . '–' . $r['cmax'] . ' (root ' . $r['fam'] . ' family)';
        }
            $o .= '<li>' . h($L['whyBase1']) . ' #' . strtoupper($b['hex']) . ' — ' . ($cn ? '实测 H ' : 'measured H ') . number_format($b['H'], 1) . '°, L ' . number_format($b['L'], 3) . ', C ' . number_format($b['C'], 3) . ($cn ? '；' : '; ') . h($L['whyBase2']) . "</li>\n"
            . '<li>' . h($L['whyHarmony']) . "</li>\n";
        foreach ($whyLines as $wl) { $o .= '<li>' . h($wl) . "</li>\n"; }
        $o .= "</ul>\n";
    }
    $o .= '<h3>' . h($L['tableH']) . '</h3><p>' . h($L['tableP']) . ' ' . "\n" . '<span class="cw-chips">' . "\n";
    foreach (concept_roots() as $r) {
        $o .= '<span class="cw-chip" title="' . h($r['fam']) . ': L ' . $r['lmin'] . '–' . $r['lmax'] . ' · C ' . $r['cmin'] . '–' . $r['cmax'] . '">' . h($r['w']) . ($cn && !empty($r['zh']) ? '（' . h(explode('/', $r['zh'])[0]) . '）' : '') . '</span>' . "\n";
    }
    $o .= '</span></p>' . "\n";
    $o .= '<p>' . ($cn
        ? '诚实声明：这些色带是我们把<em>设计文化共识</em>编码成的数字——「奢华读作紫」是西方市场的惯例被写成数，不是感知定律。跨文化的语义差异（红≠处处喜庆）请看色义卡片（英文面）；配色概率数学见 odds 页（英文面）。本面相关工具：<a href="/cn/color-scale/">色阶生成器</a>。'
        : 'Known honesty: these bands are <em>design-culture consensus</em> encoded by us — «luxury reads purple» is a Western-market convention we wrote down as numbers, not a law of perception. For cross-cultural claims (red ≠ luck everywhere) see the <a href="/color-meanings/">color-meanings cards</a>; for contrast math <a href="/color-odds/">the odds page</a>. Related tools: <a href="/mood/">situation chips</a> · <a href="/color-wheel/">color wheel</a> · <a href="/color-scale/">scale generator</a>.') . "</p>\n";

    $o .= '<script>
(function(){
 var CP_L=' . json_encode($L['js'], JSON_UNESCAPED_UNICODE) . ';
 var ROOTS=' . json_encode(array_map(static fn($r) => [$r['w'], $r['fam'], $r['h1'], $r['h2'], $r['lmin'], $r['lmax'], $r['cmin'], $r['cmax'], $r['zh'] ?? ''], concept_roots())) . ';
 var MASTER=' . json_encode(array_map(static fn($c) => [$c['hex'], (float) $c['oklch_l'], (float) $c['oklch_c'], (float) $c['oklch_h'], (string) ($c['name_en'] ?? '')], store()['colors'])) . ';
 var SCALE="' . ($cn ? "/cn/color-scale/" : "/color-scale/") . '";
 function hd(a,b){var d=Math.abs(a-b)%360;return d>180?360-d:d;}
 function span(r){return (((r[3]-r[2])%360)+360)%360;}
 function run(){
  var raw=(document.getElementById("cp-in").value||"").toLowerCase();
  var zhHits=[],zu={},i,j;
  var zp=[];for(j=0;j<ROOTS.length;j++){if(ROOTS[j][8]){ROOTS[j][8].split("/").forEach(function(z){zp.push([z,ROOTS[j]]);});}}
  zp.sort(function(a,b){return b[0].length-a[0].length;});
  for(i=0;i<zp.length;i++){var z=zp[i][0];if(!zu[z]&&!zu[zp[i][1][0]]&&raw.indexOf(z)>=0){zhHits.push(zp[i][1]);zu[z]=1;zu[zp[i][1][0]]=1;}}
  var v=raw.replace(/[^a-z ]/g," ").trim().split(/ +/).filter(Boolean);
  var hits=zhHits.slice(),used={};hits.forEach(function(r){used[r[0]]=1;});
  for(i=0;i<v.length;i++){var matched=false;var bg=(i+1<v.length)?v[i]+" "+v[i+1]:"";
   if(bg){for(var j=0;j<ROOTS.length;j++){if(ROOTS[j][0]===bg&&!used[bg]){hits.push(ROOTS[j]);used[bg]=1;i++;matched=true;break;}}}
   if(!matched){for(var k=0;k<ROOTS.length;k++){if(ROOTS[k][0]===v[i]&&!used[v[i]]){hits.push(ROOTS[k]);used[v[i]]=1;break;}}}}
  var box=document.getElementById("cp-out");if(!box)return;
  if(!hits.length){box.innerHTML="<p>"+CP_L.nores+"</p>";return;}
  var sx=0,sy=0,lmin=1,lmax=0,cmin=1,cmax=0;
  hits.forEach(function(r){var ctr=(((r[2]+span(r)/2)%360)+360)%360;sx+=Math.cos(ctr*Math.PI/180);sy+=Math.sin(ctr*Math.PI/180);lmin=Math.min(lmin,r[4]);lmax=Math.max(lmax,r[5]);cmin=Math.min(cmin,r[6]);cmax=Math.max(cmax,r[7]);});
  var hh=(Math.atan2(sy,hits.length?sx:1)*180/Math.PI+360)%360;
  var best=null,bestS=1e9,bestH=null;
  MASTER.forEach(function(c){var penH=hd(c[3],hh)/60,penL=(Math.max(0,c[1]-lmax)+Math.max(0,lmin-c[1]))*3,penC=(Math.max(0,c[2]-cmax)+Math.max(0,cmin-c[2]))*8,s=penH+penL+penC;if(s<bestS){bestS=s;best=c[0];bestH=c;}});
   var out="<p><strong>"+CP_L.roots+":</strong> "+hits.map(function(r){return r[0];}).join(" + ")+" — "+CP_L.hueTarget+" "+hh.toFixed(1)+"°</p><div class=\'wall\' id=\'cp-wall\'></div>";
   box.innerHTML=out;
   var rels=[[best,CP_L.pBase],[shift(best,180),CP_L.pComp],[shift(best,120),CP_L.pTriA],[shift(best,240),CP_L.pTriB],[shift(best,30),CP_L.pA30],[shift(best,-30),CP_L.pAm30]];
   var wall=document.getElementById("cp-wall");wall.innerHTML=rels.map(function(x){var hx=x[0].toLowerCase();
    var m=MASTER.filter(function(c){return c[0]===hx;})[0];
    var link=m&&m[4]&&CP_L.showName?"/"+encodeURIComponent(m[4])+"/":"";
    return "<span class=\'cw-chip\'><span class=\'dot\' style=\'background:#"+hx+"\'></span>#"+hx.toUpperCase()+" "+x[1]+(link?" <a href=\'"+link+"\'>"+m[4]+"</a>":"")+" <a href=\'"+SCALE+"#p="+hx+"\'>"+CP_L.scale+"</a></span>";}).join("");
 }
 function shift(hex,deg){var c=MASTER.filter(function(x){return x[0]===hex.toLowerCase();})[0];if(!c)return hex.slice(0,6);
  var L=c[1],C=c[2],H=(((c[3]+deg)%360)+360)%360;return toHex(L,C,H);}
 var A=[[0.4122214708,0.5363325363,0.0514459929],[0.2119034982,0.6806995451,0.1073969566],[0.0883024619,0.2817188376,0.6299787005]];
 function s2l(c){c/=255;return c<=0.04045?c/12.92:Math.pow((c+0.055)/1.055,2.4);}
 function l2s(c){c=Math.max(0,Math.min(1,c));var v=c<=0.0031308?12.92*c:1.055*Math.pow(c,1/2.4)-0.055;return Math.round(Math.max(0,Math.min(255,v*255)));}
 function toHex(L,C,Hdeg){var H=((Hdeg%360)+360)%360,rad=H*Math.PI/180,a=C*Math.cos(rad),b=C*Math.sin(rad);
  var l_=L+0.3963377774*a+0.2158037573*b,m_=L-0.1055613458*a-0.0638541728*b,s_=L-0.0894841775*a-1.2914855480*b;
  var l=l_*l_*l_,m=m_*m_*m_,s=s_*s_*s_;
  var R=4.0767416621*l-3.3077115913*m+0.2309699292*s,G=-1.2684380046*l+2.6097574011*m-0.3413193965*s,B=-0.0041960863*l-0.7034186147*m+1.7076147010*s;
  function x(n){n=l2s(n).toString(16);return n.length<2?"0"+n:n;}return x(R)+x(G)+x(B);}
 var go=document.getElementById("cp-go");if(go)go.addEventListener("click",run);
 var inp=document.getElementById("cp-in");if(inp)inp.addEventListener("keydown",function(e){if(e.key==="Enter")run();});
 var hp=(location.hash||"").match(/c=([^&]+)/);if(hp){inp&&(inp.value=decodeURIComponent(hp[1].replace(/\\+/g," ")));run();}
})();
</script>' . "\n";
    return $o . "</main>\n" . siteFooter($lang) . "\n</html>\n";
}

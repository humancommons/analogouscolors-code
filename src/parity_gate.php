<?php
declare(strict_types=1);
/**
 * 段四硬规矩④：parity gate（12 locale × 33 面存在矩阵）。
 * - 核心底面 7（colors/cmyk/downloads/about/contact/privacy/tools）＝缺一即 BUILD FAIL。
 * - 其余面＝缺口如实列（stdout 计数＋资料/段四parity缺口.txt 由 build 写），
 *   段四全对齐后把 $HARD_ALL=true 翻成全硬错（一行刀，台账点名）。
 * - guides 宁缺毋滥条款：只列缺口不计 FAIL（质量闸未过＝不入）。
 */
function parity_gate(array $langs, string $dist): array
{
    $faces = [
        'colors', 'cmyk', 'downloads', 'data', 'color-names', 'flags', 'traditional-colors', 'ral-classic',
        'analogous', 'safe-analogous', 'color-scale', 'color-converter', 'bulk-converter', 'image-color-picker',
        'my-palettes', 'colors-that-go-with', 'guides', 'contrast', 'color-name-finder', 'concept',
        'color-blindness', 'accessibility-checker', 'cvd-viewer', 'color-blindness-test', 'audit-report',
        'eaa-guide', 'accessibility-statement', 'color-meanings', 'better', 'color-odds',
        'about', 'contact', 'privacy', 'tools',
    ];
    $core = ['colors', 'cmyk', 'downloads', 'about', 'contact', 'privacy', 'tools'];
    // M270 合法缺豁免（仅限既有老板裁案，新面一律应建）：
    //  ① guides＝宁缺毋滥条款（质量闸未过不入，段四不押齐）；
    //  ② jp×(flags/color-names/data)＝M257 通则（本族语含汉字面按 jp 走合法缺，老板已裁不建）。
    // 本土内容面（traditional-colors/ral-classic/better/audit-report/color-name-finder/concept）的缺口＝真内容债，
    // 不入豁免——按段四应建数推进；parity=0 的口径以本矩阵应建格为准。
    $exempt = [
        'guides' => ['en', 'de', 'es', 'fr', 'pt', 'ru', 'it', 'jp', 'kr', 'cn', 'tw', 'id'],
        'flags' => ['jp'],
        'color-names' => ['jp'],
        'data' => ['jp'],
    ];
    $hardFail = 0; $gaps = [];
    foreach ($langs as $lg) {
        $base = $lg === 'en' ? $dist : $dist . '/' . $lg;
        foreach ($faces as $f) {
            if (isset($exempt[$f]) && in_array($lg, $exempt[$f], true)) { continue; }
            $built = file_exists($base . '/' . $f . '/index.html');
            if (!$built) {
                $gaps[] = $lg . '/' . $f;
                if (in_array($f, $core, true)) { $hardFail++; }
            }
        }
    }
    return ['hard' => $hardFail, 'gaps' => $gaps, 'cells' => count($langs) * count($faces)];
}

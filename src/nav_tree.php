<?php
declare(strict_types=1);
/**
 * NAV_TREE 统一菜单树（V2① 制式：同一棵树五语全量对齐，同条目同层级，逐语翻译）。
 * 规则：
 *  - href 面全站同源：每条目 slug（'' = 首页），渲染时经 urlFor($lang,$slug) 加语前缀；
 *  - 真存在闸：truthHas($lang,$slug) 不通过的条目该语不出现（防死链切换器）——
 *    tw/kr 的 guides（专页未建）落 /tools/ 兜底行，其余条目五语页全在（ral/concept 等已全烤）；
 *  - label 制式：逐语人工翻译（禁机翻上导航）；'24-Language' 类旧口径已按②翻新。
 * 出口组：colors / make / a11y / explore；top 四条＝高频动线。
 */
return [
    'top' => ['analogous', 'contrast', 'color-name-finder', 'guides'],
    'groups' => [
        // M420② 任务式分组（href 集不变，只按用户任务归并重排）
        'colors' => ['', 'colors', 'color-names', 'image-color-picker'],
        'make' => ['safe-analogous', 'color-scale', 'colors-that-go-with', 'concept', 'color-odds', 'my-palettes', 'bulk-converter', 'color-converter'],
        'a11y' => ['accessibility-checker', 'audit-report', 'color-blindness', 'cvd-viewer', 'color-blindness-test', 'eaa-guide', 'accessibility-statement', 'better'],
        'explore' => ['downloads', 'data', 'cmyk', 'color-meanings', 'flags', 'traditional-colors', 'ral-classic'],
    ],
    'toolsFallback' => true, // 面板尾行＝/tools/ 全索引（五语在烤，truth 已补账）
    'labels' => [
        'en' => [
            'more' => 'More', 'all' => 'All tools',
            'g_colors' => 'Find & identify', 'g_make' => 'Build palettes', 'g_a11y' => 'Check accessibility', 'g_explore' => 'Data & explore',
            'analogous' => 'Generator', 'contrast' => 'Contrast', 'color-name-finder' => 'Find a Color', 'guides' => 'Guides',
            '' => 'Colors', 'colors' => 'Color Values', 'cmyk' => 'CMYK Table', 'downloads' => 'Download Data',
            'data' => 'Open Data', 'color-names' => 'Names in 24 Languages',
            'safe-analogous' => 'Safe Analogous', 'color-scale' => 'Color Scale', 'color-converter' => 'Converter',
            'bulk-converter' => 'Bulk Convert', 'image-color-picker' => 'Image Picker', 'my-palettes' => 'My Palettes',
            'colors-that-go-with' => 'Pairing Guides', 'concept' => 'Concept to Color', 'color-odds' => 'Color Odds',
            'accessibility-checker' => 'Contrast Checker', 'audit-report' => 'Audit Report', 'color-blindness' => 'Color-blind Tools',
            'cvd-viewer' => 'Vision Simulator', 'color-blindness-test' => 'Vision Self-Check', 'eaa-guide' => 'EAA Guide',
            'accessibility-statement' => 'Accessibility Statement', 'better' => 'Free Tools — Compared',
            'color-meanings' => 'Color Meanings', 'flags' => 'Flag Colors', 'traditional-colors' => 'Traditional Colors',
            'ral-classic' => 'RAL Classic', 'tools-index' => 'All tools',
        ],
        'cn' => [
            'more' => '更多', 'all' => '全部工具',
            'g_colors' => '查色取名', 'g_make' => '做配色', 'g_a11y' => '无障碍检查', 'g_explore' => '数据与探索',
            'analogous' => '生成配色', 'contrast' => '对比度检查', 'color-name-finder' => '按名称找色', 'guides' => '配色指南',
            '' => '色彩首页', 'colors' => '色值总表', 'cmyk' => 'CMYK 对照', 'downloads' => '数据下载',
            'data' => '开放数据', 'color-names' => '二十四语色名',
            'safe-analogous' => '无障碍类似色', 'color-scale' => '色阶生成器', 'color-converter' => '色值转换',
            'bulk-converter' => '批量转换', 'image-color-picker' => '图片取色', 'my-palettes' => '我的色板',
            'colors-that-go-with' => '配色搭配查询', 'concept' => '从概念到颜色', 'color-odds' => '颜色概率',
            'accessibility-checker' => '无障碍体检', 'audit-report' => '无障碍审计报告', 'color-blindness' => '色觉工具',
            'cvd-viewer' => '色觉模拟', 'color-blindness-test' => '色觉自测', 'eaa-guide' => 'EAA 无障碍指南',
            'accessibility-statement' => '无障碍声明', 'better' => '免费工具对照',
            'color-meanings' => '色彩含义', 'flags' => '国旗色彩', 'traditional-colors' => '传统色',
            'ral-classic' => '劳尔 RAL 色号', 'tools-index' => '全部工具',
        ],
        'tw' => [
            'more' => '更多', 'all' => '全部工具',
            'g_colors' => '查色取名', 'g_make' => '做配色', 'g_a11y' => '無障礙檢查', 'g_explore' => '數據與探索',
            'analogous' => '產生配色', 'contrast' => '對比檢查', 'color-name-finder' => '依名稱找色', 'guides' => '配色指南' /* Q104: /tw/guides/ live after next bake; (EN) badge retired */, // Q62-G：tw 無 /tw/guides/ 面＝降級指 en hub，標籤誠實標 (EN)
            '' => '色彩首頁', 'colors' => '色值總表', 'cmyk' => 'CMYK 對照', 'downloads' => '資料下載',
            'data' => '開放資料', 'color-names' => '二十四語色名',
            'safe-analogous' => '無障礙類似色', 'color-scale' => '色階產生器', 'color-converter' => '色值轉換',
            'bulk-converter' => '批次轉換', 'image-color-picker' => '圖片取色', 'my-palettes' => '我的調色盤',
            'colors-that-go-with' => '配色搭配查詢', 'concept' => '從概念到顏色', 'color-odds' => '顏色機率',
            'accessibility-checker' => '無障礙體檢', 'audit-report' => '無障礙審計報告', 'color-blindness' => '色覺工具',
            'cvd-viewer' => '色覺模擬', 'color-blindness-test' => '色覺自測', 'eaa-guide' => 'EAA 無障礙指南',
            'accessibility-statement' => '無障礙聲明', 'better' => '免費工具對照',
            'color-meanings' => '色彩意涵', 'flags' => '國旗色彩', 'traditional-colors' => '傳統色',
            'ral-classic' => '勞爾 RAL 色號', 'tools-index' => '全部工具',
        ],
        'jp' => [
            'more' => 'その他', 'all' => 'すべてのツール',
            'g_colors' => '色を調べる', 'g_make' => '配色をつくる', 'g_a11y' => 'アクセシビリティ確認', 'g_explore' => 'データと探索',
            'analogous' => '類似配色ジェネレーター', 'contrast' => 'コントラスト', 'color-name-finder' => '色名で探す', 'guides' => '配色ガイド',
            '' => '色のトップ', 'colors' => '色値一覧', 'cmyk' => 'CMYK 対照表', 'downloads' => 'データダウンロード',
            'data' => 'オープンデータ (EN)', 'color-names' => '24言語のカラーネーム (EN)', // Q62-G：jp 三面合法缺（M257 壳层汉字禁/国旗正字/数据页）＝降级 (EN) 标
            'safe-analogous' => 'アクセシブル類似色', 'color-scale' => 'カラースケール', 'color-converter' => '色変換',
            'bulk-converter' => '一括変換', 'image-color-picker' => '画像から色取得', 'my-palettes' => 'マイパレット',
            'colors-that-go-with' => '相性カラー検索', 'concept' => 'コンセプトから色へ', 'color-odds' => '色の出現確率',
            'accessibility-checker' => 'アクセシビリティ検査', 'audit-report' => '監査レポート', 'color-blindness' => '色覚ツール',
            'cvd-viewer' => '色覚シミュレーター', 'color-blindness-test' => '色覚セルフチェック', 'eaa-guide' => 'EAA ガイド',
            'accessibility-statement' => 'アクセシビリティ方針', 'better' => '無料ツール比較',
            'color-meanings' => '色の意味', 'flags' => '国旗の色 (EN)', 'traditional-colors' => '伝統色',
            'ral-classic' => 'RALクラシック', 'tools-index' => 'すべてのツール',
        ],
        'kr' => [
            'more' => '더 보기', 'all' => '모든 도구',
            'g_colors' => '색 찾기', 'g_make' => '팔레트 만들기', 'g_a11y' => '접근성 검사', 'g_explore' => '데이터·탐색',
            'analogous' => '유사색 생성', 'contrast' => '명암비', 'color-name-finder' => '이름으로 찾기', 'guides' => '배색 가이드' /* Q104: /kr/guides/ live after next bake */, // Q62-G：kr 無 /kr/guides/＝(EN) 誠實標
            '' => '색 개요', 'colors' => '색값 전체표', 'cmyk' => 'CMYK 대조표', 'downloads' => '데이터 다운로드',
            'data' => '오픈 데이터', 'color-names' => '24개 언어 색 이름',
            'safe-analogous' => '접근성 유사색', 'color-scale' => '칼라 스케일', 'color-converter' => '색 변환',
            'bulk-converter' => '일괄 변환', 'image-color-picker' => '이미지 색 추출', 'my-palettes' => '내 팔레트',
            'colors-that-go-with' => '궁합 색 찾기', 'concept' => '개념에서 색으로', 'color-odds' => '색 통계',
            'accessibility-checker' => '접근성 검사', 'audit-report' => '감사 보고서', 'color-blindness' => '색각 도구',
            'cvd-viewer' => '색각 시뮬레이터', 'color-blindness-test' => '색각 자가진단', 'eaa-guide' => 'EAA 가이드',
            'accessibility-statement' => '접근성 보고서', 'better' => '무료 도구 비교',
            'color-meanings' => '색의 의미', 'flags' => '국기 색', 'traditional-colors' => '전통색',
            'ral-classic' => 'RAL 클래식', 'tools-index' => '모든 도구',
        ],
    ],
];

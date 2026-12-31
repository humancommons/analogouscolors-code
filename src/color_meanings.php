<?php
declare(strict_types=1);
/**
 * /color-meanings/ —— C5 跨文化色义速查卡（队列A4·段①框架+首批 red/white/black）。
 * 素材与红线母本：资料/调研-C5跨文化色义素材-20261221.md（name 线 C5 段①-④，全部引文带 URL+访问日期）。
 * 机械闸（素材 0.1 三条硬红线落地）：
 *   ① 每条必须有 sources[{org,url}]＋accessed——无出处不上卡；
 *   ② region 禁用裸大洲名做单一结论（Africa/Asia/Europe/Middle East… 单词=FAIL）；
 *   ③ meaning 含「普世/全世界都/universal」=FAIL；
 *   ④ strength 必须落在枚举（规范/实证/二手/说法不一/民俗/惯例/当地实务）。
 * 学术锚：Taylor, Clifford & Franklin (2013) 普世偏好不成立；Hurlbert & Ling (2007) 性别差**跨样本不一致**（阿拉伯样本复现成立、英方样本未复现；"appears not to be robust" 出自后续复现研究者，非 H&L 本人原话）——方法横幅固定引用。
 */

const CM_ANCHORS = [
    ['Taylor, C., Clifford, A., & Franklin, A. (2013). Color preferences are not universal. JEP: General, 142(4), 1015–1027.', 'https://psycnet.apa.org/doiLanding?doi=10.1037%2Fa0030273'],
    ['Hurlbert & Ling (2007) «universal» sex-colour preference: evidence is inconsistent across samples — the L-M weighting sex difference was reproduced in an Arabic sample but not in a UK one; a later replication study concludes that it «appears not to be robust».', 'https://doi.org/10.1016/j.cub.2007.06.022'],
];
const CM_STRENGTHS = ['规范', '实证', '二手', '说法不一', '民俗', '惯例', '当地实务'];

// M421（修复单 P0-A②）：卡页＝en-only（见 renderColorMeaningCard htmlHead('en')），
// 但 strength 枚举、访问标签、source org 名曾把中文原样打到英文面＝红线违规（老板点名 /red/ 财金股/雪球）。
// 渲染层英译映射：数据母本不动（中文值仍是唯一事实源），出文时转写。语言数据本体色名另见《语言数据本体清单》报总管裁。
const CM_STRENGTH_EN = ['规范' => 'Norm', '实证' => 'Evidence', '二手' => 'Secondary', '说法不一' => 'Accounts differ', '民俗' => 'Folklore', '惯例' => 'Convention', '当地实务' => 'Local practice'];
// M421：卡名汉字注记的拼音形（en 卡页 h1 与非 cn/tw hub 瓦片用；原形仍在 cn/tw 面与数据母本）
const CM_ZH_ROM = ['红' => 'hóng', '白' => 'bái', '黑' => 'hēi', '紫' => 'zǐ', '黄' => 'huáng', '绿' => 'lǜ', '蓝／青' => 'lán / qīng', '橙／藏红' => 'chéng / zànghóng', '粉' => 'fěn'];
/** 出处源名→拉丁转写（含日期括注变体），未知者回落原串并由闸记账（不静默丢证据）。 */
function cmOrgEn(string $org): string
{
    $map = [
        '财金股' => 'Caijing Stocks',
        '雪球当事人回忆' => 'Xueqiu participant recollection',
        '韩国国立民俗博物馆 webzine' => 'National Folk Museum of Korea webzine',
        '央广网转《环球时报》' => 'CNR via Global Times',
        '中新网转北京青年报' => 'Chinanews via Beijing Youth Daily',
        '网易号·万物杂志' => 'NetEase Hao · Wanwu Magazine',
        '泰国国家旅游局公众区' => 'Tourism Authority of Thailand public zone',
        '한국민족문화대백과 자색' => 'Doopedia (Encyclopedia of Korean Culture), jasik entry',
    ];
    $out = $org;
    foreach ($map as $zh => $en) { $out = str_replace($zh, $en, $out); }
    return $out;
}
/**
 * M421 英文面卡页可见文本出口：源名/平台名等「出处引文」转写（cmOrgEn），
 * 真正在讨论的汉字色名（赤/青/黄…）＝语言数据本体，保留不删，但登记进 CM_DATA_CJK 供《语言数据本体清单》生成→报总管裁。
 */
function cmEnVisible(string $s): string
{
    $s = cmOrgEn($s);
    if (preg_match_all('/[\x{4E00}-\x{9FFF}][\x{4E00}-\x{9FFF}、·]{0,6}/u', $s, $m)) {
        foreach ($m[0] as $c) { $GLOBALS['CM_DATA_CJK'][$c] = ($GLOBALS['CM_DATA_CJK'][$c] ?? 0) + 1; }
    }
    return $s;
}

/** 速查卡数据（段①=red/white/black，transcribed from C5 素材；余 7 色下段续） */
function cm_cards(): array
{
    return array_merge(cm_cards1(), cm_cards2());
}

/** 段①三卡（red/white/black） */
function cm_cards1(): array
{
    return [
        [
            'slug' => 'red', 'name' => 'Red', 'zh' => '红', 'hex' => '#E02020', 'oklch' => 'oklch(0.58 0.24 27)',
            'advice' => 'Treat red as the flagship «same color, opposite poles» case: auspicious (weddings, Spring Festival, rising A-share tickers) ↔ mourning and taboo (names never written in red; funeral red in parts of Africa; hostile political factions in Thailand). A card that says only «red = lucky» is guaranteed to fail cross-culturally.',
            'incident' => 'Documented risk: during Thai protest periods (2013) foreigners wearing red/yellow were mistaken for faction members; the Chinese embassy in Thailand advised against wearing either. Brand-level failure cases: data not obtained (honestly recorded).',
            'entries' => [
                ['region' => 'Mainland China · HK / TW', 'meaning' => 'Auspiciousness and prosperity (Spring Festival, weddings, red envelopes); in finance the A-share convention is red=up, green=down (opposite of US/Japan). Why that mapping was chosen: accounts differ.', 'occasion' => 'festivals · weddings · finance UI', 'strength' => '惯例', 'evidence' => 'industry convention + exchange insider recollection', 'accessed' => '2026-12-21', 'sources' => [['org' => '财金股 (2026-02-16)', 'url' => 'http://www.caijingu.com/news/news-trw2yxg4.html'], ['org' => '雪球当事人回忆 (2022-03-09)', 'url' => 'https://xueqiu.com/8049734276/213546801']]],
                ['region' => 'Sinosphere (CN/JP/KR + Chinese communities in TH)', 'meaning' => 'Taboo: never write a living person’s name in red ink (associated with death and shortened life). Origin accounts differ — the museum itself lists two folk explanations.', 'occasion' => 'everyday writing', 'strength' => '民俗', 'evidence' => 'museum science article / university folklore archive (both self-labelled folklore)', 'accessed' => '2026-12-21', 'sources' => [['org' => '韩国国立民俗博物馆 webzine (2016-03-30)', 'url' => 'https://webzine.nfm.go.kr/2016-03-30/'], ['org' => 'USC Digital Folklore «Chinese Red Name» (2020-04-28)', 'url' => 'https://folklore.usc.edu/chinese-red-name/']]],
                ['region' => 'East Asia · traditional five-color system', 'meaning' => '赤 (crimson) = south/fire, the strongest warding-evil color in the classical system.', 'occasion' => 'ritual · cosmology', 'strength' => '规范', 'evidence' => 'official cultural institution', 'accessed' => '2026-12-21', 'sources' => [['org' => 'Korean Cultural Center Osaka, Korea in Brief', 'url' => 'https://k-culture.jp/korean/korea_story_01.php']]],
                ['region' => 'Thailand', 'meaning' => 'Red = lucky color of Sunday; simultaneously a faction color (Red Shirts vs Yellow Shirts) — during protests wearing red carries personal risk.', 'occasion' => 'calendar · politics · dress', 'strength' => '当地实务', 'evidence' => 'university thesis (7-day color table) + state media relaying embassy advisory', 'accessed' => '2026-12-21', 'sources' => [['org' => 'SWU thesis (TH)', 'url' => 'http://ir-ithesis.swu.ac.th/dspace/bitstream/123456789/1072/1/gs591130022.pdf'], ['org' => '央广网转《环球时报》 (2013-12-09)', 'url' => 'http://travel.cnr.cn/2011lvpd/cjy/news/201312/t20131209_514355579.shtml']]],
                ['region' => 'India', 'meaning' => 'Red/vermilion ≈ married life and auspice; BUT the flag’s own history: the 1931 draft assigned red to Hindus and green to Muslims — later re-defined «to avoid sectarian reading» into courage/peace terms. Best case study of symbols being constructed.', 'occasion' => 'marriage · national symbols', 'strength' => '规范', 'evidence' => 'government document + 1931 resolution text', 'accessed' => '2026-12-21', 'sources' => [['org' => 'MyGov flag material', 'url' => 'https://static.mygov.in/indiancc/2022/08/mygov-1000000000525033890.pdf'], ['org' => 'Archive.org, Dr. Rajendra Prasad papers', 'url' => 'https://archive.org/stream/in.ernet.dli.2015.463267/2015.463267.Dr-Rajendra_djvu.txt']]],
                ['region' => 'Southern Africa: South Africa · Ghana · Zimbabwe (never «Africa» as one voice)', 'meaning' => 'Red is used as a MOURNING color: Ghana — red+black for the death of a close relative; Zimbabwe — red cloth on doors signals bereavement.', 'occasion' => 'funerals', 'strength' => '二手', 'evidence' => 'academic (USP thesis citing Soares 2020)', 'accessed' => '2026-12-21', 'sources' => [['org' => 'USP BDTD (2024, A. Matsuo TCC)', 'url' => 'https://bdta.abcd.usp.br/directbitstream/6a71007c-7ea2-43d0-b62a-58607015ba3c/2024.2_amanda_matsuo_tcc.pdf']]],
                ['region' => 'Post-Soviet states', 'meaning' => 'Red = revolution and Soviet power — a symbolism that measurably faded after 1991 (proof that color meanings have expiry dates).', 'occasion' => 'politics', 'strength' => '实证', 'evidence' => 'peer-reviewed journal', 'accessed' => '2026-12-21', 'sources' => [['org' => 'Przegląd Wschodnioeuropejski 1/2025 (UWM)', 'url' => 'http://wydawnictwo.uwm.edu.pl/uploads/documents/czytelnia/przeglad/PW_16_1_2025.pdf']]],
            ],
        ],
        [
            'slug' => 'white', 'name' => 'White', 'zh' => '白', 'hex' => '#F5F5F2', 'oklch' => 'oklch(0.97 0.005 95)',
            'advice' => 'Split «wedding white» and «mourning white» into two separate cells — they COEXIST inside the same cultures (JP, KR, TH, contemporary CN). The claim «plain white gift wrapping offends in East Asia» lacks hard evidence → keep it as 说法不一, never as a conclusion.',
            'incident' => 'data not obtained (honestly recorded).',
            'entries' => [
                ['region' => 'East & SE Asia (CN/JP/KR/KH/VN) and South Asia', 'meaning' => 'A principal mourning color; in Buddhist context white = purity and the path of renewal. The academic list spans IT, ET, SO, GH, NG, BR, IR, CN, HK, TW, JP, KR, KH, VN, AU.', 'occasion' => 'funerals', 'strength' => '二手', 'evidence' => 'academic (USP thesis citing Soares 2020 table)', 'accessed' => '2026-12-21', 'sources' => [['org' => 'USP BDTD (2024)', 'url' => 'https://bdta.abcd.usp.br/directbitstream/6a71007c-7ea2-43d0-b62a-58607015ba3c/2024.2_amanda_matsuo_tcc.pdf']]],
                ['region' => 'India', 'meaning' => 'Hindu funerals: white, ~13-day mourning period; traditionally widows wore white only. (Secondary press; needs re-verification against primary ethnography.)', 'occasion' => 'funerals · widowhood', 'strength' => '二手', 'evidence' => 'newspaper culture column (citing historia.ro)', 'accessed' => '2026-12-21', 'sources' => [['org' => 'Viața Liberă (2018-03)', 'url' => 'https://www.viata-libera.ro/pdf/2018/03_martie/vlg_23_mart.pdf']]],
                ['region' => 'Korea', 'meaning' => 'White = purity, honesty, life — hence the «white-clad people» nickname. A dynasty reportedly restricted white clothing as «out of harmony with the five colors»; an editor’s note says the real cause was white cloth being a luxury — motive accounts differ.', 'occasion' => 'dress · sumptuary history', 'strength' => '说法不一', 'evidence' => 'official cultural institution + annotated wiki', 'accessed' => '2026-12-21', 'sources' => [['org' => 'k-culture.jp', 'url' => 'https://k-culture.jp/korean/korea_story_01.php'], ['org' => 'namu.wiki 오방색 (rev. 2026-12-01)', 'url' => 'https://namu.moe/w/%EC%98%A4%EB%B0%A9%EC%83%89']]],
                ['region' => 'Western Europe · royal tradition', 'meaning' => 'White ≠ always weddings: at the 1393 Paris funeral of Leo V of Armenia, nobles mourned in WHITE (deuil blanc) — a royal mourning custom that vanished in France but persisted for centuries in Spain.', 'occasion' => 'royal funerals', 'strength' => '实证', 'evidence' => 'historical press column with dated event', 'accessed' => '2026-12-21', 'sources' => [['org' => 'Viața Liberă (2018-03)', 'url' => 'https://www.viata-libera.ro/pdf/2018/03_martie/vlg_23_mart.pdf']]],
                ['region' => 'Thailand', 'meaning' => 'White carries no funeral taboo (purity; worn for temple retreat and merit-making) — yet attendees of funerals must dress fully in BLACK.', 'occasion' => 'temple · funerals', 'strength' => '当地实务', 'evidence' => 'state media + local university thesis', 'accessed' => '2026-12-21', 'sources' => [['org' => '央广网转《环球时报》', 'url' => 'http://travel.cnr.cn/2011lvpd/cjy/news/201312/t20131209_514355579.shtml'], ['org' => 'SWU thesis', 'url' => 'http://ir-ithesis.swu.ac.th/dspace/bitstream/123456789/1072/1/gs591130022.pdf']]],
                ['region' => 'Russia (contemporary trend)', 'meaning' => 'White mourning «never took root» in Russia traditionally — but today light-colored and even white/pink coffins are increasing as funeral aesthetics loosen.', 'occasion' => 'funerals', 'strength' => '当地实务', 'evidence' => 'press citing official funeral service & industry association', 'accessed' => '2026-12-21', 'sources' => [['org' => 'mskgazeta.ru', 'url' => 'https://mskgazeta.ru/obshchestvo/o-chem-govorit-cvet-v-pogrebal-nyh-obryadah-v-rossii-i-v-mire-16523.html']]],
            ],
        ],
        [
            'slug' => 'black', 'name' => 'Black', 'zh' => '黑', 'hex' => '#1B1B1F', 'oklch' => 'oklch(0.22 0.01 265)',
            'advice' => 'Explicitly separate «premium/fashion black» (a modern, global-consumption product) from «mourning black» (in Russia only fixed since the 18th c.; Japan shifted white→black under Westernization). This split directly refutes the stereotype «black-is-mourning is an Asian quirk».',
            'incident' => 'data not obtained (honestly recorded).',
            'entries' => [
                ['region' => 'Europe & North America', 'meaning' => 'Mourning black is a MODERN construction: Queen Victoria went into permanent black after Prince Albert’s death (1861) and the classes copied; a dedicated mourning-wear department store existed in London by 1841 (Jay’s). Widow rules: 2 years minimum, up to lifetime.', 'occasion' => 'funerals · dress codes', 'strength' => '实证', 'evidence' => 'historical press column with dated institutions', 'accessed' => '2026-12-21', 'sources' => [['org' => 'Viața Liberă (2018-03)', 'url' => 'https://www.viata-libera.ro/pdf/2018/03_martie/vlg_23_mart.pdf']]],
                ['region' => 'Russia', 'meaning' => 'Mourning black was fixed at church+state level only in the 18th century (Peter I imported Protestant-style strict rites); today pure black is relaxed (dark blue/wine/gray/brown acceptable). The Soviet «black-and-red coffin» was an industrial-material outcome, not symbolism.', 'occasion' => 'funerals', 'strength' => '规范', 'evidence' => 'official funeral service + national association experts', 'accessed' => '2026-12-21', 'sources' => [['org' => 'mskgazeta.ru', 'url' => 'https://mskgazeta.ru/obshchestvo/o-chem-govorit-cvet-v-pogrebal-nyh-obryadah-v-rossii-i-v-mire-16523.html']]],
                ['region' => 'East Asia · five-color system', 'meaning' => 'Black = north/water/“storing qi”, governing wisdom; Korean Peninsula mourning also uses black and deep blue.', 'occasion' => 'cosmology · funerals', 'strength' => '二手', 'evidence' => 'official cultural institution + press column', 'accessed' => '2026-12-21', 'sources' => [['org' => 'k-culture.jp', 'url' => 'https://k-culture.jp/korean/korea_story_01.php'], ['org' => 'Viața Liberă', 'url' => 'https://www.viata-libera.ro/pdf/2018/03_martie/vlg_23_mart.pdf']]],
                ['region' => 'Iran & Muslim-majority areas', 'meaning' => 'Black = mourning (coexisting with green as a religious symbol — occasion decides which applies).', 'occasion' => 'funerals · religion', 'strength' => '二手', 'evidence' => 'academic (USP citing Soares 2020)', 'accessed' => '2026-12-21', 'sources' => [['org' => 'USP BDTD (2024)', 'url' => 'https://bdta.abcd.usp.br/directbitstream/6a71007c-7ea2-43d0-b62a-58607015ba3c/2024.2_amanda_matsuo_tcc.pdf']]],
                ['region' => 'Ghana', 'meaning' => 'Red AND black are the formal colors for the death of a close relative.', 'occasion' => 'funerals', 'strength' => '二手', 'evidence' => 'academic (USP citing Soares 2020)', 'accessed' => '2026-12-21', 'sources' => [['org' => 'USP BDTD (2024)', 'url' => 'https://bdta.abcd.usp.br/directbitstream/6a71007c-7ea2-43d0-b62a-58607015ba3c/2024.2_amanda_matsuo_tcc.pdf']]],
                ['region' => 'Thailand', 'meaning' => 'Funerals: black, uniformly. Separately, Friday’s calendar taboo colors are black & deep blue — the calendar system and the funeral system are two different grids; never merge them.', 'occasion' => 'funerals · calendar', 'strength' => '当地实务', 'evidence' => 'state media relaying advisory + local thesis', 'accessed' => '2026-12-21', 'sources' => [['org' => '央广网转《环球时报》', 'url' => 'http://travel.cnr.cn/2011lvpd/cjy/news/201312/t20131209_514355579.shtml']]],
            ],
        ],
    ];
}

/** D8 微单：普世断言机检——双语词表＋否定豁免窗（M177 词表扩词；「no universal / not robust / 并不普遍」类否定语境豁免，塞进来的肯定式断言必拦） */
function cm_universal_claim(string $text): bool
{
    $triggers = [
        '/普世/', '/全世界(都|人|民族)?/u', '/所有人都/u', '/所有文化/u', '/普遍(来说|认为|喜欢|偏好)?/u', '/一律/u', '/永恒/u', '/共通(的)?(偏好|象征)/u',
        '/\buniversal(ly|ity)?\b/i', '/\ball (people|cultures?|societies)\b/i', '/\bevery culture\b/i', '/\beverywhere (prefers?|means?)\b/i', '/\balways meant\b/i', '/\beternal(meaning|symbol)/i',
    ];
    $exempts = '/(not|no\b|never|anti|despite|does\s*not|isn.t|without|fail(ed|ure|s)?|reject|未|不|非|没有|并非|拒|打假|失败|复现|反证|反例|debunk|refut)/iu';
    foreach ($triggers as $re) {
        if (preg_match($re, $text, $m, PREG_OFFSET_CAPTURE)) {
            $pos = $m[0][1]; // 字节偏移→先转字符位，窗口按字符计（M180 修两轮：先误用字节 substr 截半汉字，又误把窗口当字符数导致否定词落窗外）
            $chars = mb_strlen(substr($text, 0, $pos));
            $win = mb_substr($text, max(0, $chars - 90), 180);
            if (!preg_match($exempts, $win)) { return true; }
        }
    }
    return false;
}

/** 机械闸：违规=构建失败（红线是闸出来的，不是自觉出来的） */
function cm_gate(array $cards): int
{
    $bad = 0;
    foreach ($cards as $c) {
        foreach ($c['entries'] as $i => $e) {
            if (empty($e['sources'])) { echo "FAIL {$c['slug']}#$i: no source\n"; $bad++; }
            foreach (($e['sources'] ?? []) as $s) { if (empty($s['url']) || empty($s['org'])) { echo "FAIL {$c['slug']}#$i: source needs org+url\n"; $bad++; } }
            if (empty($e['accessed'])) { echo "FAIL {$c['slug']}#$i: no accessed date\n"; $bad++; }
            if (preg_match('/^\s*(Africa|Asia|Europe|Americas|Oceania|Middle East|非洲|亚洲|欧洲|美洲|大洋洲|中东)\s*$/u', (string) ($e['region'] ?? ''))) { echo "FAIL {$c['slug']}#$i: bare-continent region\n"; $bad++; }
            if (cm_universal_claim((string) ($e['meaning'] ?? '') . ' ' . (string) ($e['evidence'] ?? ''))) { echo "FAIL {$c['slug']}#$i: universal claim (extended lexicon)\n"; $bad++; }
            if (!in_array((string) ($e['strength'] ?? ''), CM_STRENGTHS, true)) { echo "FAIL {$c['slug']}#$i: strength not in enum\n"; $bad++; }
            if (empty($e['occasion'])) { echo "FAIL {$c['slug']}#$i: no occasion dimension\n"; $bad++; }
        }
    }
    return $bad;
}

/** 卡页（en-only MVP，沿工具柱纯度先例；非英文面不出英文卡） */
function renderColorMeaningCard(string $slug, string $origin = ''): string
{
    $origin = $origin !== '' ? rtrim($origin, '/') : SITE_ORIGIN;
    $card = null;
    foreach (cm_cards() as $c) { if ($c['slug'] === $slug) { $card = $c; break; } }
    if (!$card) { return ''; }
    $url = $origin . '/color-meanings/' . $card['slug'] . '/';
    $title = $card['name'] . ' Across Cultures — Contexts, Taboos and Sources | Analogous Colors';
    $desc = 'Evidence-graded quick card for ' . strtolower($card['name']) . ': what it means where, in which setting, how strong the evidence is, and the counter-readings inside the same culture. Every claim carries a source URL.';
    $rows = '';
    foreach ($card['entries'] as $e) {
        $src = [];
        foreach ($e['sources'] as $s) { $src[] = '<a href="' . h($s['url']) . '" rel="noopener">' . h(cmOrgEn($s['org'])) . '</a>'; }
        $stCls = $e['strength'] === '说法不一' || $e['strength'] === '民俗' ? ' cm-soft' : '';
        $stEn = CM_STRENGTH_EN[$e['strength']] ?? $e['strength']; // M421：卡页 en-only，强度枚举出英译
        $rows .= '<tr><td><strong>' . h($e['region']) . '</strong></td><td>' . h(cmEnVisible($e['meaning'])) . '</td>'
            . '<td>' . h($e['occasion']) . '</td><td class="cm-str' . $stCls . '">' . h($stEn) . '</td>'
            . '<td class="cm-ev">' . h($e['evidence']) . '</td>'
            . '<td class="cm-src">' . implode(' · ', $src) . ' <time datetime="' . h($e['accessed']) . '">accessed ' . h($e['accessed']) . '</time></td></tr>';
    }
    $ld = '<script type="application/ld+json">' . json_encode(['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $title, 'url' => $url, 'dateModified' => '2026-12-21', 'author' => ['@type' => 'Organization', 'name' => 'Analogous Colors'], 'description' => $desc], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>'
        . '<script type="application/ld+json">' . json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $origin . '/'], ['@type' => 'ListItem', 'position' => 2, 'name' => 'Color Meanings', 'item' => $origin . '/color-meanings/'], ['@type' => 'ListItem', 'position' => 3, 'name' => $card['name'], 'item' => $url]]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
    $o = htmlHead('en', $title, $desc, $url, '', $ld);
    $o .= '<body data-slug="color-meaning-' . h($card['slug']) . '" data-lang="en">' . "\n" . siteHeader('en', '');
    $o .= '<main id="main" class="wrap">' . "\n"
        . '<p><a href="' . h('/color-meanings/') . '">← All color-meaning cards</a></p>'
        . '<h1><span class="cm-dot" style="background:' . h($card['hex']) . '"></span>' . h($card['name']) . ' (' . h(CM_ZH_ROM[$card['zh']] ?? $card['zh']) . ') across cultures</h1>' . "\n"
        . '<p class="lead">Reference value <code>' . h($card['hex']) . '</code> · <code>' . h($card['oklch']) . '</code> — color names are imprecise labels, so each card binds one value, not a word.</p>' . "\n"
        . '<div class="cm-wrap" role="region" aria-label="Meanings table" tabindex="0"><table class="cm-table"><thead><tr><th>Culture / place</th><th>Meaning or taboo</th><th>Setting</th><th>Strength</th><th>Evidence type</th><th>Source · accessed</th></tr></thead><tbody>' . $rows . '</tbody></table></div>' . "\n"
        . '<h2>How to use this card</h2><p>' . h($card['advice']) . '</p>' . "\n"
        . '<h2>Known incidents</h2><p>' . h($card['incident']) . '</p>' . "\n"
        . '<p class="cm-method">Strengths: Norm (norm/institution) · Evidence (evidence-grade) · Secondary (secondary academic) · Accounts differ (contested) · Folklore (not evidence) · Convention · Local practice. Nothing here is universal — see the method note on the hub.</p>' . "\n"
        . "</main>\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

/** hub 壳串 12 语（卡片 entries 原文保留＝学术引用不译，证据可溯；见 M271 政策注记） */
const CMH_I18N = [
    'en' => ['title' => 'Cross-Cultural Color Meanings — Evidence-Graded Quick Cards',
        'desc' => 'Quick cards for what colors mean (and offend) where: every line carries a source, a strength grade, and the counter-reading inside the same culture. Built on Taylor, Clifford & Franklin (2013): color preferences are NOT universal.',
        'h1' => 'Cross-cultural color meanings — quick cards',
        'lead' => 'For marketing, product and design teams shipping across cultures: one color, many readings, graded evidence. <strong>No card may contain an unsourced line, a bare-continent verdict, or the words “universal / every culture”.</strong>',
        'gridNote' => 'culture/setting rows, all sourced.',
        'methodH' => 'Method & academic anchors',
        'coverageH' => 'Coverage & honest gaps',
        'refuteH' => 'Three claims you can now refute with sources',
        'note' => 'Accessed dates on every source line follow the research package (2026-12-21). Gap list (what we have NOT found) is published, not hidden.',
        'crumb' => 'Color Meanings'],
    'de' => ['title' => 'Kulturübergreifende Farbsymbolik — Evidenz-graduierte Quickcards',
        'desc' => 'Kurz-Karten dazu, was Farben wo bedeuten (und beleidigen): Jede Zeile trägt Quelle, Stärkengrad und die Gegenlesart derselben Kultur. Gebaut auf Taylor, Clifford & Franklin (2013): Farbpräferenzen sind NICHT universell.',
        'h1' => 'Kulturübergreifende Farbbedeutungen — Quickcards',
        'lead' => 'Für Marketing-, Produkt- und Designteams im Kulturrelease: eine Farbe, viele Lesarten, nach Evidenz graduiert. <strong>Keine Karte darf unbelegte Zeilen, Kontinential-Urteile oder die Wörter „universell / jede Kultur" enthalten.</strong>',
        'gridNote' => 'Kultur-/Setting-Zeilen, alle belegt.',
        'methodH' => 'Methode & wissenschaftliche Anker',
        'coverageH' => 'Abdeckung & ehrliche Lücken',
        'refuteH' => 'Drei Behauptungen, die sich jetzt mit Quellen widerlegen lassen',
        'note' => 'Zugriffsdaten jeder Quellzeile folgen dem Forschungspaket (2026-12-21). Die Liste der offenen Lücken (was wir NICHT gefunden haben) ist veröffentlicht, nicht versteckt.',
        'crumb' => 'Farbbedeutungen'],
    'es' => ['title' => 'Significados culturales del color — fichas graduadas por evidencia',
        'desc' => 'Fichas rápidas de qué significan (y ofenden) los colores según el lugar: cada línea lleva fuente, grado de solidez y la lectura contraria dentro de la misma cultura. Basado en Taylor, Clifford & Franklin (2013): las preferencias cromáticas NO son universales.',
        'h1' => 'Significados culturales del color — fichas',
        'lead' => 'Para equipos de marketing, producto y diseño que lanzan entre culturas: un color, muchas lecturas, evidencia graduada. <strong>Ninguna ficha puede contener líneas sin fuente, veredigos continentales ni las palabras «universal / todas las culturas».</strong>',
        'gridNote' => 'filas de cultura/ámbito, todas con fuente.',
        'methodH' => 'Método y anclas académicas',
        'coverageH' => 'Cobertura y huecos honestos',
        'refuteH' => 'Tres afirmaciones que ya puedes refutar con fuentes',
        'note' => 'Las fechas de consulta de cada línea siguen el paquete de investigación (2026-12-21). La lista de huecos (lo que NO encontramos) está publicada, no escondida.',
        'crumb' => 'Significados del color'],
    'fr' => ['title' => 'Significations culturelles des couleurs — fiches graduées par la preuve',
        'desc' => 'Fiches rapides de ce que les couleurs signifient (et offensent) où : chaque ligne porte sa source, son grade de solidité et la lecture contraire dans la même culture. Fondé sur Taylor, Clifford & Franklin (2013) : les préférences chromatiques ne sont PAS universelles.',
        'h1' => 'Significations culturelles des couleurs — fiches',
        'lead' => 'Pour les équipes marketing, produit et design qui livrent entre cultures : une couleur, plusieurs lectures, preuve graduée. <strong>Aucune fiche ne peut contenir de ligne sans source, de verdict continental nu, ni les mots « universel / toutes les cultures ».</strong>',
        'gridNote' => 'lignes culture/contexte, toutes sourcées.',
        'methodH' => 'Méthode et ancres académiques',
        'coverageH' => 'Couverture et lacunes assumées',
        'refuteH' => 'Trois affirmations que vous pouvez désormais réfuter sources à l’appui',
        'note' => 'Les dates de consultation de chaque ligne suivent le pack de recherche (2026-12-21). La liste des lacunes (ce que nous n’avons PAS trouvé) est publiée, pas cachée.',
        'crumb' => 'Sens des couleurs'],
    'pt' => ['title' => 'Significados culturais das cores — fichas graduadas por evidência',
        'desc' => 'Fichas rápidas do que as cores significam (e ofendem) onde: cada linha traz fonte, grau de solidez e a leitura contrária dentro da mesma cultura. Feito sobre Taylor, Clifford & Franklin (2013): preferências cromáticas NÃO são universais.',
        'h1' => 'Significados culturais das cores — fichas',
        'lead' => 'Para times de marketing, produto e design que lançam entre culturas: uma cor, muitas leituras, evidência graduada. <strong>Nenhuma ficha pode conter linha sem fonte, veredito continental nu ou as palavras “universal / toda cultura”.</strong>',
        'gridNote' => 'linhas de cultura/âmbito, todas com fonte.',
        'methodH' => 'Método e âncoras acadêmicas',
        'coverageH' => 'Cobertura e lacunas honestas',
        'refuteH' => 'Três alegações que você já pode refutar com fontes',
        'note' => 'As datas de acesso de cada linha seguem o pacote de pesquisa (2026-12-21). A lista de lacunas (o que NÃO achamos) é publicada, não escondida.',
        'crumb' => 'Significados das cores'],
    'ru' => ['title' => 'Кросс-культурные значения цвета — карточки с градацией доказательности',
        'desc' => 'Быстрые карточки о том, что значат (и чем оскорбляют) цвета где: каждая строка с источником, степенью надёжности и контр-чтением внутри той же культуры. Опирается на Taylor, Clifford & Franklin (2013): цветовые предпочтения НЕ универсальны.',
        'h1' => 'Кросс-культурные значения цвета — карточки',
        'lead' => 'Для маркетинга, продукта и дизайна, выходящего между культурами: один цвет, много прочтений, градация доказательств. <strong>Ни одна карточка не имеет права на строку без источника, континентальный вердикт или слова «универсально / все культуры».</strong>',
        'gridNote' => 'строк культура/контекст, все с источниками.',
        'methodH' => 'Метод и научные опоры',
        'coverageH' => 'Покрытие и честные пробелы',
        'refuteH' => 'Три утверждения, которые теперь можно опровергнуть источниками',
        'note' => 'Даты обращения каждой строки — по исследовательскому пакету (2026-12-21). Список пробелов (чего мы НЕ нашли) публикуется, а не прячется.',
        'crumb' => 'Значения цвета'],
    'it' => ['title' => 'Significati culturali dei colori — schede graduate per evidenza',
        'desc' => 'Schede rapide su cosa i colori significano (e offendono) dove: ogni riga porta fonte, grado di solidità e la lettura contraria dentro la stessa cultura. Costruito su Taylor, Clifford & Franklin (2013): le preferenze cromatiche NON sono universali.',
        'h1' => 'Significati culturali dei colori — schede',
        'lead' => 'Per team marketing, prodotto e design che spediscono tra culture: un colore, molte letture, evidenza graduata. <strong>Nessuna scheda può contenere righe senza fonte, verdetti continentali o le parole «universale / ogni cultura».</strong>',
        'gridNote' => 'righe cultura/contesto, tutte con fonte.',
        'methodH' => 'Metodo e ancore accademiche',
        'coverageH' => 'Copertura e lacune oneste',
        'refuteH' => 'Tre affermazioni che ora puoi confutare con le fonti',
        'note' => 'Le date di consultazione di ogni riga seguono il pacchetto di ricerca (2026-12-21). L’elenco delle lacune (cosa NON abbiamo trovato) è pubblicato, non nascosto.',
        'crumb' => 'Significati dei colori'],
    'kr' => ['title' => '문화권별 색의 의미 — 근거 등급 빠른 카드',
        'desc' => '색이 어디서 무엇을 뜻하고(또는 범하는지)의 속성 카드: 모든 줄에 출처·강도 등급·같은 문화 내 반대 해석을 달았습니다. Taylor, Clifford & Franklin(2013) 기반 — 색 선호는 범용이 아닙니다.',
        'h1' => '문화별 색 의미 — 빠른 카드',
        'lead' => '문화를 넘나드는 마케팅·제품·디자인 팀을 위해: 색 하나, 해석 여럿, 근거는 등급화. <strong>어떤 카드도 출처 없는 줄, 대륙 단정, «범용/모든 문화» 표현을 담지 않습니다.</strong>',
        'gridNote' => '문화/상황 행, 전부 출처 포함.',
        'methodH' => '방법과 학술 기준점',
        'coverageH' => '커버리지와 정직한 공백',
        'refuteH' => '이제 출처로 반박할 수 있는 세 가지 통념',
        'note' => '모든 출처 줄의 열람 날짜는 조사 패키지(2026-12-21)를 따릅니다. 공백 목록(찾지 못한 것)은 숨기지 않고 공개합니다.',
        'crumb' => '색의 의미'],
    'jp' => ['title' => '文化圏別の色の意味 — 実証格付けクイックカード',
        'desc' => '色がどこで何を意味し（何を送犯し）るかの早見カード：全行に典拠・強度格・同一文化内の反対解釈付き。Taylor, Clifford & Franklin (2013) 準拠 — 色好みに普遍性はない。',
        'h1' => '文化別・色の意味 — クイックカード',
        'lead' => '異文化に届けるマーケ・プロダクト・デザイン部門へ：一色、多数の読み、段階的な証拠。<strong>どのカードも典拠なき行・大陸断罪・「普遍/どの文化も」の語を許しません。</strong>',
        'gridNote' => '文化/場面行、全行典拠付き。',
        'methodH' => '方法と学術の錨',
        'coverageH' => 'カバー率と正直な空白',
        'refuteH' => 'いま出典で反証できる三つの通説',
        'note' => '各典拠行の閲覧日は調査パッケージ（2026-12-21）に従います。空白リスト（未発見事項）は伏せず公開。',
        'crumb' => '色の意味'],
    'cn' => ['title' => '跨文化颜色含义 — 证据分级速览卡',
        'desc' => '颜色在各处意味着什么（又冒犯什么）的速览卡：每一行都带来源、强度等级与同一文化内的反向解读。基于 Taylor, Clifford & Franklin (2013)：色彩偏好并非普世。',
        'h1' => '跨文化颜色含义 — 速览卡',
        'lead' => '给跨文化交付的市场、产品与设计团队：一个颜色，多种解读，证据分级。<strong>任何卡片不得出现无来源行、裸的大洲断言，或“普世/所有文化”字样。</strong>',
        'gridNote' => '文化/场景条目，全部有出处。',
        'methodH' => '方法与学术锚点',
        'coverageH' => '覆盖面与诚实的空白',
        'refuteH' => '现在可以用来源反驳的三种说法',
        'note' => '每条来源的访问日期以研究包（2026-12-21）为准。空白清单（我们没找到什么）如实公开，不藏。',
        'crumb' => '颜色含义'],
    'tw' => ['title' => '跨文化顏色含義 — 證據分級速覽卡',
        'desc' => '顏色在各處意味著什麼（又冒犯什麼）的速覽卡：每一行都帶來源、強度等級與同一文化內的反向解讀。基於 Taylor, Clifford & Franklin (2013)：色彩偏好並非普世。',
        'h1' => '跨文化顏色含義 — 速覽卡',
        'lead' => '給跨文化交付的市場、產品與設計團隊：一個顏色，多種解讀，證據分級。<strong>任何卡片不得出現無來源行、裸的大洲斷言，或「普世/所有文化」字樣。</strong>',
        'gridNote' => '文化/場景條目，全部有出處。',
        'methodH' => '方法與學術錨點',
        'coverageH' => '覆蓋面與誠實的空白',
        'refuteH' => '現在可以用來源反駁的三種說法',
        'note' => '每條來源的瀏覽日期以研究包（2026-12-21）為準。空白清單（我們沒找到什麼）如實公開，不藏。',
        'crumb' => '顏色含義'],
    'id' => ['title' => 'Makna Warna Lintas Budaya — Kartu Cepat Bergolong Bukti',
        'desc' => 'Kartu cepat tentang apa arti (dan seberapa menyinggung) warna di mana: tiap baris membawa sumber, tingkat kekuatan, dan pembacaan tandingan dalam budaya yang sama. Disusun atas Taylor, Clifford & Franklin (2013): preferensi warna TIDAK universal.',
        'h1' => 'Makna warna lintas budaya — kartu cepat',
        'lead' => 'Untuk tim pemasaran, produk, dan disain yang rilis lintas budaya: satu warna, banyak pembacaan, bukti berjenjang. <strong>Tak boleh ada kartu berisi baris tanpa sumber, vonis benua mentah, atau kata “universal / semua budaya”.</strong>',
        'gridNote' => 'baris budaya/konteks, semua bersumber.',
        'methodH' => 'Metode & jangkar akademik',
        'coverageH' => 'Cakupan & celah yang jujur',
        'refuteH' => 'Tiga klaim yang kini bisa Anda bantah dengan sumber',
        'note' => 'Tanggal akses tiap baris sumber mengikuti paket riset (2026-12-21). Daftar celah (apa yang TIDAK kami temukan) dipublikasi, bukan disembunyikan.',
        'crumb' => 'Makna Warna'],
];

/** hub：方法论横幅＋三锚＋已开卡＋在建色如实列（绝不含糊占位） */
function renderColorMeaningsHub(string $origin = '', string $lang = 'en'): string
{
    $origin = $origin !== '' ? rtrim($origin, '/') : SITE_ORIGIN;
    $L = isset(CMH_I18N[$lang]) ? CMH_I18N[$lang] : CMH_I18N['en'];
    $lang = isset(CMH_I18N[$lang]) ? $lang : 'en';
    $url = $origin . '/color-meanings/';
    $title = $L['title'];
    $desc = $L['desc'];
    $cards = cm_cards();
    $grid = '';
    foreach ($cards as $c) {
        $tileZh = in_array($lang, ['cn', 'tw'], true) ? $c['zh'] : (CM_ZH_ROM[$c['zh']] ?? preg_replace('/[\x{4E00}-\x{9FFF}]+/u', '', $c['zh']));// M421：非 cn/tw 面瓦片拼音形，汉字本体进清单待裁
        $grid .= '<a class="pcard" href="' . h('/color-meanings/' . $c['slug']) . '/"><h3><span class="cm-dot" style="background:' . h($c['hex']) . '"></span>' . h($c['name']) . ' · ' . h($tileZh) . '</h3><p>' . count($c['entries']) . ' ' . h($L['gridNote']) . ' ' . h(mb_substr($c['advice'], 0, 120)) . '…</p></a>';
    }
    $pend = '<h2>Coverage &amp; honest gaps</h2><p>Cards shipped: red, white, black, purple, yellow, green, blue, orange, pink (9). Silver is deliberately NOT a standalone card — the research package merges it into the white family and keeps the Chinese material-noun naming pattern (yín huī silver-grey / yín hè silver-brown / yín xiāng silver-linen / yín zhěshí silver-ochre) as a naming-construct example. Known open gaps stay published, not papered over: Dutch royal-orange primary sources, the dictionary etymology of the Chinese green-hat idiom, an Imperial-Household primary for Japan’s hakuro rule, first-hand African ethnography, and brand-level failure cases beyond the Thai dressing warnings. Gold: no sourced material yet in the research package — deliberately uncarded until the batch lands (nothing padded with legend).</p>';
    $ld = '<script type="application/ld+json">' . json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [['@type' => 'ListItem', 'position' => 1, 'name' => $L['crumb'], 'item' => $origin . '/'], ['@type' => 'ListItem', 'position' => 2, 'name' => $L['crumb'], 'item' => $url]]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
    $hreflangCm = '';
    foreach (array_intersect(BAKE_KEEP, array_keys(CMH_I18N)) as $hl) {
        $hreflangCm .= '<link rel="alternate" hreflang="' . h(HTML_LANG[$hl]) . '" href="' . h($origin . ($hl === 'en' ? '/' : '/' . $hl . '/') . 'color-meanings/') . '">' . "\n";
    }
    $hreflangCm .= '<link rel="alternate" hreflang="x-default" href="' . h($origin . '/color-meanings/') . '">';
    $o = htmlHead($lang, $title, $desc, $url, $hreflangCm, $ld);
    $o .= '<body data-slug="color-meanings-hub" data-lang="' . h($lang) . '">' . "\n" . siteHeader($lang, '');
    $o .= '<main id="main" class="wrap">' . "\n"
        . '<h1>' . h($L['h1']) . '</h1>' . "\n"
        . '<p class="lead">' . $L['lead'] . '</p>' . "\n"
        . '<div class="pgrid">' . $grid . '</div>' . "\n" . $pend
        . '<h2>' . h($L['methodH']) . '</h2>'
        . '<p><strong>Color preferences are not universal.</strong> Taylor, Clifford &amp; Franklin (2013), <em>JEP: General</em> 142(4): British adults and Namibian rural Himba share almost no preference structure — Himba show none of the claimed «universal» or sex-linked patterns. Every card therefore speaks by culture and setting, never for «the world».</p>'
        . '<p><strong>The famous pink-blue sex difference is not stable across samples.</strong> Hurlbert &amp; Ling (2007) reported it; the doubt comes from later replications — an Arabic sample reproduced the L-M weighting sex difference, a UK sample did not, and a subsequent replication study concludes that the effect «appears not to be robust». That verdict belongs to the replicators, not to the original authors. The pink card will carry this side by side with the claim.</p>'
        . '<p><strong>Names are coarse; values are not.</strong> Cards bind to one HEX/OKLCH reference. 青/蓝/绿 boundaries differ across Chinese, Korean, Russian and English — adjacent-color disambiguation is part of each entry.</p>'
        . '<h2>Three claims you can now refute with sources</h2><ol>'
        . '<li>“Red is lucky in Asia” — no: red-letter name taboo across the Sinosphere, and red as a funeral color in Ghana, South Africa, Zimbabwe.</li>'
        . '<li>“Black = mourning is universal” — no: Russian mourning black was fixed only in the 18th century; Japanese tradition mourned in white and switched under Western influence.</li>'
        . '<li>“White = wedding” — no: white is simultaneously a funeral color in CN/JP/KR/VN/KH/IN — and 1393 Paris royalty mourned in white.</li></ol>'
        . '<p class="cm-note">Accessed dates on every source line follow the research package (2026-12-21). Gap list (what we have NOT found) is published, not hidden.</p>' . "\n"
        . "</main>\n" . siteFooter($lang) . "\n</html>\n";
    return $o;
}

function cm_cards2(): array
{
    return [
        ['slug' => 'purple', 'name' => 'Purple', 'zh' => '紫', 'hex' => '#6A2C9E', 'oklch' => 'oklch(0.45 0.22 305)',
            'advice' => 'Make purple a three-cell card: Confucian ritual rank (intercolor, lowly) ↔ actual royal prestige (forbidden to commoners) ↔ mourning. Cite which layer a claim rests on — the same dynasty both despised and hoarded it.',
            'incident' => 'Occasion risks documented: Brazil treats purple outside funerals as improper; Thai Thursday taboos adjoin the purple-red slot. Brand-level failures: data not obtained (honestly recorded).',
            'entries' => [
                ['region' => 'Confucian East Asia (CN/KR/VN classics)', 'meaning' => 'Purple is an intercolor — «the blend of black» in the five-color scheme — and the Analects openly distrust it «usurping vermilion»: LOW ritual status in the canonical layer.', 'occasion' => 'ritual cosmology', 'strength' => '实证', 'evidence' => 'encyclopedia quoting primary classics (Analects 17.18, Huang Kan commentary)', 'accessed' => '2026-12-21', 'sources' => [['org' => 'namu.wiki 오방색 (rev. 2026-12-01)', 'url' => 'https://namu.moe/w/%EC%98%A4%EB%B0%A9%EC%83%89']]],
                ['region' => 'Joseon court / Ming palace', 'meaning' => 'The opposite in practice: purple = royal authority. Ming empresses used purple; Joseon early sumptuary rules forbade purple for commoners (Veritable Records entry dates recorded). Court prestige, not ritual rank.', 'occasion' => 'court dress · sumptuary law', 'strength' => '规范', 'evidence' => 'national academic encyclopedia (Encyclopaedia of Korean Culture)', 'accessed' => '2026-12-21', 'sources' => [['org' => '한국민족문화대백과 자색종(紫色鍾)', 'url' => 'https://dh.aks.ac.kr/sillokwiki/index.php/자색종_(紫色鍾)']]],
                ['region' => 'Joseon — why the ban', 'meaning' => 'Accounts differ: alongside the reverence explanation, the article’s editors note a practical cause — purple dye was expensive and fine material scarce. Present both motives side by side.', 'occasion' => 'historiography', 'strength' => '说法不一', 'evidence' => 'same entry lists both explanations', 'accessed' => '2026-12-21', 'sources' => [['org' => 'AKS encyclopedia entry (editor note)', 'url' => 'https://dh.aks.ac.kr/sillokwiki/index.php/자색종_(紫色鍾)']]],
                ['region' => 'Brazil · Thailand · Catholic tradition · UK royalty', 'meaning' => 'Purple = mourning in several lineages: Thai widows wear purple at funerals; British royal mourning includes purple; Brazilian etiquette reads purple OUTSIDE funerals as improper.', 'occasion' => 'funerals · dress codes', 'strength' => '二手', 'evidence' => 'academic (USP thesis citing Soares 2020) + press tradition column', 'accessed' => '2026-12-21', 'sources' => [['org' => 'USP BDTD (2024)', 'url' => 'https://bdta.abcd.usp.br/directbitstream/6a71007c-7ea2-43d0-b62a-58607015ba3c/2024.2_amanda_matsuo_tcc.pdf'], ['org' => 'Viața Liberă (2018-03)', 'url' => 'https://www.viata-libera.ro/pdf/2018/03_martie/vlg_23_mart.pdf']]],
                ['region' => 'Thailand (contemporary layers)', 'meaning' => 'Purple is the princess color (Thai airlines brand with it) — while many young Thais also read it as an LGBT and widow color. Three coexisting readings in one country; do not collapse them into one.', 'occasion' => 'branding · social codes', 'strength' => '当地实务', 'evidence' => 'state media relay', 'accessed' => '2026-12-21', 'sources' => [['org' => '央广网转《环球时报》 (2013-12-09)', 'url' => 'http://travel.cnr.cn/2011lvpd/cjy/news/201312/t20131209_514355579.shtml']]],
                ['region' => 'Thailand (calendar)', 'meaning' => 'Saturday’s lucky color is purple-red; the same grid marks Thursday taboos. Calendar colors form their own system — separate from the royal grid and the funeral grid.', 'occasion' => 'calendar · dress', 'strength' => '规范', 'evidence' => 'Thai university thesis (seven-day color table)', 'accessed' => '2026-12-21', 'sources' => [['org' => 'SWU thesis (TH)', 'url' => 'http://ir-ithesis.swu.ac.th/dspace/bitstream/123456789/1072/1/gs591130022.pdf']]],
            ]],
        ['slug' => 'yellow', 'name' => 'Yellow', 'zh' => '黄', 'hex' => '#E8B000', 'oklch' => 'oklch(0.79 0.14 85)',
            'advice' => 'Yellow must carry a TIME field — «imperial since antiquity» is false (commoners wore it through the early eras; restriction began under Tang Gaozong). Split the family (ochre-yellow ≠ saffron ≠ turmeric ≠ bright yellow), and flag the Chinese media register: 黄色 alone reads as pornography.',
            'incident' => 'Documented semantic trap for CN/EN bilingual copy (yellow journalism vs 黄色内容). Thailand: yellow-shirt politics made wearing yellow a street risk in 2013 (embassy advisory). Brand-level cases: data not obtained.',
            'entries' => [
                ['region' => 'China (conceptual layer)', 'meaning' => 'Yellow = the earth and the center: Shuowen «黄，地之色也», Yupian «中央色也»; xuan-huang names heaven-and-earth together (Yijing, hexagram Kun).', 'occasion' => 'cosmology · ritual', 'strength' => '实证', 'evidence' => 'peer-reviewed article citing the character dictionaries', 'accessed' => '2026-12-21', 'sources' => [['org' => 'Вестник / Oriental Courier (RAS)', 'url' => 'https://oriental-courier.ru/index.php?dispatch=selectel.getfile&object_id=110660&object_type=pdf']]],
                ['region' => 'China (institutional layer — a dynamic history)', 'meaning' => 'NOT imperial from the start: Qin through Northern & Southern dynasties yellow was mostly commoner wear; Sui Wendi favored the yellow robe; Tang Gaozong began restricting it; Song fixed ochre-yellow for the throne and extended the ban to willow/bright/turmeric yellows; Ming & Qing codified it; only the Republic restored freedom to wear yellow.', 'occasion' => 'sumptuary history', 'strength' => '实证', 'evidence' => 'academic chronology (citing Schafer 1981) + mainstream press', 'accessed' => '2026-12-21', 'sources' => [['org' => 'Oriental Courier (same article)', 'url' => 'https://oriental-courier.ru/index.php?dispatch=selectel.getfile&object_id=110660&object_type=pdf'], ['org' => '中新网转北京青年报 (2013-03-15)', 'url' => 'https://www.chinanews.com.cn/cul/2013/03-15/4647348.shtml']]],
                ['region' => 'Japan', 'meaning' => 'The Tang-modeled rule survives: hakuro (ochre-yellow dyer) remains restricted to the imperial house — the 1989 enthronement robe was exactly this. (Secondary source; an Imperial Household primary is a recorded gap.)', 'occasion' => 'court ritual', 'strength' => '二手', 'evidence' => 'science-media longform with bibliography', 'accessed' => '2026-12-21', 'sources' => [['org' => '网易号·万物杂志 (2025-06-03)', 'url' => 'https://www.163.com/dy/article/K13V85460526DQM7.html']]],
                ['region' => 'Europe (religion and persecution chain)', 'meaning' => 'Christian tradition cast yellow as the color of Judas (envy, deceit); accused heretics were made to wear yellow cloaks; Louis IX imposed yellow badges; the Nazi era reused a yellow star (1939); 19th-century «Yellow Peril» media used the same tag. Sequence documented — primary re-verification stays an open gap.', 'occasion' => 'religious art · persecution history', 'strength' => '二手', 'evidence' => 'press history column with dated events', 'accessed' => '2026-12-21', 'sources' => [['org' => 'Viața Liberă (2018-03)', 'url' => 'https://www.viata-libera.ro/pdf/2018/03_martie/vlg_23_mart.pdf']]],
                ['region' => 'Media semantics (EN/CN)', 'meaning' => 'English «yellow journalism» (1895, the Yellow Kid strip) means sensationalism; imported into Chinese, 黄色 drifted to mean pornography — a headline-level false friend.', 'occasion' => 'media · localization', 'strength' => '实证', 'evidence' => 'documentary sources cited in the article’s bibliography', 'accessed' => '2026-12-21', 'sources' => [['org' => '网易号·万物杂志 (with bibliography)', 'url' => 'https://www.163.com/dy/article/K13V85460526DQM7.html']]],
                ['region' => 'Egypt · Mexico', 'meaning' => 'Yellow appears in surveyed funeral usage (autumn-light symbolism).', 'occasion' => 'funerals', 'strength' => '二手', 'evidence' => 'academic (USP citing Soares 2020)', 'accessed' => '2026-12-21', 'sources' => [['org' => 'USP BDTD (2024)', 'url' => 'https://bdta.abcd.usp.br/directbitstream/6a71007c-7ea2-43d0-b62a-58607015ba3c/2024.2_amanda_matsuo_tcc.pdf']]],
                ['region' => 'Thailand', 'meaning' => 'Yellow = Monday’s lucky color and the king’s color (Rama IX and X were both born Monday); «Yellow Shirts» = royalist faction — embassies warned against wearing yellow during protest periods. Reverence and street risk in one hue.', 'occasion' => 'calendar · politics · dress', 'strength' => '当地实务', 'evidence' => 'university thesis + state media relay', 'accessed' => '2026-12-21', 'sources' => [['org' => 'SWU thesis', 'url' => 'http://ir-ithesis.swu.ac.th/dspace/bitstream/123456789/1072/1/gs591130022.pdf'], ['org' => '央广网转《环球时报》', 'url' => 'http://travel.cnr.cn/2011lvpd/cjy/news/201312/t20131209_514355579.shtml']]],
                ['region' => 'India (flag and faith)', 'meaning' => 'Saffron (bhagwa) = renunciation and disinterestedness in the flag’s own commentary; the 1931 resolution states the colors signify qualities, NOT communities. Saffron ≠ plain bright yellow — keep them apart.', 'occasion' => 'national symbols · religion', 'strength' => '规范', 'evidence' => 'government document + resolution text in archives', 'accessed' => '2026-12-21', 'sources' => [['org' => 'MyGov flag material', 'url' => 'https://static.mygov.in/indiancc/2022/08/mygov-1000000000525033890.pdf'], ['org' => 'Archive.org Rajendra Prasad papers', 'url' => 'https://archive.org/stream/in.ernet.dli.2015.463267/2015.463267.Dr-Rajendra_djvu.txt']]],
            ]],
        ['slug' => 'green', 'name' => 'Green', 'zh' => '绿', 'hex' => '#1E7A46', 'oklch' => 'oklch(0.52 0.13 155)',
            'advice' => 'Green’s four dimensions must stay on one screen: classical basis (Paradise garments) ↔ later tradition (the Prophet’s Mosque green dome dates only to 1253 AH) ↔ legal grading (scholars call the «sunnah of green» weak — merely permissible) ↔ Chinese slang (the green hat). Never print «Islam = green» as one sentence — official fatwa bodies themselves warn against that over-read, and for the Chinese-market green-hat risk the dictionary-level etymology is a recorded gap (see the gap list).',
            'incident' => 'No verified brand incident found this round (recorded as data not obtained). Safe writing rule: do not call green «Islam’s official color» or «the Prophet’s mandated color» — both the Dar al-Ifta ruling and the cited scholars reject that framing.',
            'entries' => [
                ['region' => 'Muslim societies (classical layer)', 'meaning' => 'The Qur’an describes the people of Paradise in green garments (55:76 cushions; 18:31; 76:21), and a hadith reports the Prophet wearing two green robes — strong textual grounding for green’s positive religious valence.', 'occasion' => 'religion · visual culture', 'strength' => '规范', 'evidence' => 'Egypt’s Dar al-Ifta ruling page + Saudi Alifta hadith archive + USIM conference paper', 'accessed' => '2026-12-21', 'sources' => [['org' => 'Dar Al-Ifta Al-Misriyya', 'url' => 'https://www.dar-alifta.org/en/article/details/481/is-there-any-relation-between-the-green-color-and-prophet-muhammad'], ['org' => 'sunna.alifta.gov.sa hadith service', 'url' => 'https://sunna.alifta.gov.sa/MatnService/HadithServiceData?serviceId=6&mainId=101161&inx=0']]],
                ['region' => 'Muslim societies (the limits — same screen required)', 'meaning' => 'Green dome of the Prophet’s Mosque: painted only in 1253 AH — not an original institution. Scholars cited in the USIM paper grade «wearing green is sunnah» as weak («its weakness is apparent»): the sound ruling is permissible (mubah), not recommended — and declaring preference for green an innovation is itself the innovation Dar al-Ifta warns about.', 'occasion' => 'religious practice', 'strength' => '实证', 'evidence' => 'three official/academic sources agreeing', 'accessed' => '2026-12-21', 'sources' => [['org' => 'USIM conference paper', 'url' => 'https://swanfpqs.usim.edu.my/index.php/conference/article/download/82/83/101'], ['org' => 'Dar Al-Ifta Al-Misriyya', 'url' => 'https://www.dar-alifta.org/en/article/details/481/is-there-any-relation-between-the-green-color-and-prophet-muhammad']]],
                ['region' => 'Middle East · Arab color systems', 'meaning' => 'Green sits inside pan-Arab (red-white-black-green) and pan-Iranian (red-white-green) sets — national-flag grammar, not one pan-regional «meaning».', 'occasion' => 'flags · politics', 'strength' => '二手', 'evidence' => 'encyclopedia section (primary flag statutes still open)', 'accessed' => '2026-12-21', 'sources' => [['org' => 'namu.wiki 오방색', 'url' => 'https://namu.moe/w/%EC%98%A4%EB%B0%A9%EC%83%89']]],
                ['region' => 'Thailand (calendar)', 'meaning' => 'Green = Wednesday’s lucky color; and green is the taboo color of Saturday — auspice and taboo in one hue, depending which day grid you are in.', 'occasion' => 'calendar · dress', 'strength' => '规范', 'evidence' => 'Thai university thesis + state media relay', 'accessed' => '2026-12-21', 'sources' => [['org' => 'SWU thesis', 'url' => 'http://ir-ithesis.swu.ac.th/dspace/bitstream/123456789/1072/1/gs591130022.pdf']]],
                ['region' => 'East Asia · five-color system', 'meaning' => 'Qing (青) covers blue-green as «east/wood/spring» — the warding and life-giving color; in traditional Korean usage 파랑 also spans both. Note the boundary: classical 青 ≠ modern green.', 'occasion' => 'cosmology · traditional dress', 'strength' => '规范', 'evidence' => 'official cultural institution + annotated encyclopedia', 'accessed' => '2026-12-21', 'sources' => [['org' => 'Korean Cultural Center Osaka', 'url' => 'https://k-culture.jp/korean/korea_story_01.php'], ['org' => 'namu.wiki 오방색', 'url' => 'https://namu.moe/w/%EC%98%A4%EB%B0%A9%EC%83%89']]],
                ['region' => 'Funeral systems comparison (survey table)', 'meaning' => 'Green is not a mainstream mourning color across the surveyed Asian funeral systems (the table lists Islamic green usage alongside Buddhist white) — one more reason no single «green means X» sentence survives.', 'occasion' => 'funerals', 'strength' => '二手', 'evidence' => 'academic (USP citing Soares 2020)', 'accessed' => '2026-12-21', 'sources' => [['org' => 'USP BDTD (2024)', 'url' => 'https://bdta.abcd.usp.br/directbitstream/6a71007c-7ea2-43d0-b62a-58607015ba3c/2024.2_amanda_matsuo_tcc.pdf']]],
            ]],
        ['slug' => 'blue', 'name' => 'Blue', 'zh' => '蓝／青', 'hex' => '#2B5BA8', 'oklch' => 'oklch(0.46 0.15 265)',
            'advice' => 'Blue must ship with a NAME-BOUNDARY note: one hex falls inside different color words across Chinese 青, Korean 파랑, Russian синий/голубой, Turkish and Greek — search and translation cross these lines. Then hold three readings side by side (Qur’anic doom-day blue ↔ Thai royal blue ↔ English faithful-and-melancholy) and let context decide.',
            'incident' => 'No first-hand brand failure found (recorded as data not obtained). Main documented risk: depth/hue confusion in Thai royal contexts (light vs dark blue carry different protocol).',
            'entries' => [
                ['region' => 'Qur’anic layer (single occurrence, doom scene)', 'meaning' => 'Blue appears once (20:102 — the guilty gathered «blue-eyed» on Judgment Day), glossed as terror/thirst or blindness; classical Arab usage also rated blue eyes unattractive. The same study immediately balances this: blue carries positive natural imagery (sky, sea) — symbolism follows context.', 'occasion' => 'religion · literature', 'strength' => '实证', 'evidence' => 'conference paper with Arabic primary and commentaries', 'accessed' => '2026-12-21', 'sources' => [['org' => 'USIM conference paper', 'url' => 'https://swanfpqs.usim.edu.my/index.php/conference/article/download/82/83/101']]],
                ['region' => 'Thailand (royal and calendar)', 'meaning' => 'The Thai flag’s blue = the monarchy (Rama VI’s own poem assigns deep blue to the king); Queen Sirikit’s Friday color is blue and people wear light blue on Mother’s Day; calendar Friday lucky = blue, Sunday taboo = blue. Reverence and taboo, same hue, different grids.', 'occasion' => 'national symbols · calendar', 'strength' => '规范', 'evidence' => 'Thai university thesis (with royal poem citation)', 'accessed' => '2026-12-21', 'sources' => [['org' => 'SWU thesis (TH)', 'url' => 'http://ir-ithesis.swu.ac.th/dspace/bitstream/123456789/1072/1/gs591130022.pdf']]],
                ['region' => 'Korea (funeral usage)', 'meaning' => 'Mourning main colors recorded as black AND deep blue (bleumarin). Secondary account; flagged for re-check.', 'occasion' => 'funerals', 'strength' => '二手', 'evidence' => 'press tradition column', 'accessed' => '2026-12-21', 'sources' => [['org' => 'Viața Liberă (2018-03)', 'url' => 'https://www.viata-libera.ro/pdf/2018/03_martie/vlg_23_mart.pdf']]],
                ['region' => 'CN/KR (color-name boundaries)', 'meaning' => 'Chinese 青 and Korean 파랑 straddle blue and green; Joseon royal objects (teaching certificates, the blue-dragon banner, cheoudong dance costume) prove the five-color «wood» slot was indigo — searching «blue» vs «green» crosses categories.', 'occasion' => 'translation · search · cultural goods', 'strength' => '规范', 'evidence' => 'encyclopedia + official cultural institution', 'accessed' => '2026-12-21', 'sources' => [['org' => 'namu.wiki 오방색', 'url' => 'https://namu.moe/w/%EC%98%A4%EB%B0%A9%EC%83%89'], ['org' => 'k-culture.jp', 'url' => 'https://k-culture.jp/korean/korea_story_01.php']]],
                ['region' => 'Europe (double-faced)', 'meaning' => 'English blue is simultaneously loyal (true blue, blue blood) and sad (feeling blue). A Polish academic article explicitly grades the «blue ribbon = faithful love» reading as HYPOTHETICAL — the ribbon also reads as quality, honor, fame, support, depending on discourse.', 'occasion' => 'literature · branding', 'strength' => '实证', 'evidence' => 'peer-reviewed article', 'accessed' => '2026-12-21', 'sources' => [['org' => 'Przegląd Wschodnioeuropejski 1/2025', 'url' => 'http://wydawnictwo.uwm.edu.pl/uploads/documents/czytelnia/przeglad/PW_16_1_2025.pdf']]],
                ['region' => 'Lexical layer (RU/TR/GR/AR/IT/ES)', 'meaning' => 'Russian, Turkish and Greek each carry TWO basic blue words; Arabic has light/dark blue terms judged secondary; Italian/Spanish boundaries differ too. Any cross-language «blue» filter over- or under-selects by design.', 'occasion' => 'localization · data tagging', 'strength' => '实证', 'evidence' => 'color-naming literature (Davies & Corbett 1994 etc. cited)', 'accessed' => '2026-12-21', 'sources' => [['org' => 'CORE paper PDF', 'url' => 'https://core.ac.uk/download/40036266.pdf']]],
                ['region' => 'Cognitive effect (with its ceiling)', 'meaning' => 'ERP studies (Thierry et al. 2009; Winawer et al. 2007) show Greek’s two-blue system sharpens within-category discrimination — language modulates perception, but category differences ≠ capacity differences. Keep the effect small and task-bound.', 'occasion' => 'research literacy', 'strength' => '实证', 'evidence' => 'primary studies cited in the review', 'accessed' => '2026-12-21', 'sources' => [['org' => 'CORE review PDF', 'url' => 'https://core.ac.uk/download/40036266.pdf']]],
            ]],
        ['slug' => 'orange', 'name' => 'Orange', 'zh' => '橙／藏红', 'hex' => '#E8720C', 'oklch' => 'oklch(0.66 0.17 45)',
            'advice' => 'Split orange into its cousins before anything else: Indian saffron (bhagwa) ≠ ochre ≠ vermilion ≠ bright yellow. Give religious-robe color rules their own column — Thailand’s monk-robe ban list is a local institution, not folklore.',
            'incident' => 'Netherlands «orange = royalty»: NOT SOURCED THIS ROUND — common web claims were rejected for lack of primary evidence; do not reuse this card for Dutch royal color until the gap is closed (gap list item 3).',
            'entries' => [
                ['region' => 'India', 'meaning' => 'Saffron = renunciation and disinterestedness per the flag commentary (first President’s reading); the 1931 resolution text explicitly says no color stands for any community.', 'occasion' => 'national symbols · religion', 'strength' => '规范', 'evidence' => 'government document + archived resolution text', 'accessed' => '2026-12-21', 'sources' => [['org' => 'MyGov flag material', 'url' => 'https://static.mygov.in/indiancc/2022/08/mygov-1000000000525033890.pdf'], ['org' => 'Archive.org Rajendra Prasad papers', 'url' => 'https://archive.org/stream/in.ernet.dli.2015.463267/2015.463267.Dr-Rajendra_djvu.txt']]],
                ['region' => 'Thailand (calendar and robes)', 'meaning' => 'Orange (saet) = Thursday’s lucky color (from the seven-luminary guardian-skin scheme); Thursday’s own taboo color is purple; Buddhist monk robes are barred from seven named shades (water-lily green, eaves-tile yellow, flame red, …) — robe palettes follow local monastic rules.', 'occasion' => 'calendar · religious dress', 'strength' => '规范', 'evidence' => 'Thai university thesis (Thai-language ban list quoted)', 'accessed' => '2026-12-21', 'sources' => [['org' => 'SWU thesis (TH)', 'url' => 'http://ir-ithesis.swu.ac.th/dspace/bitstream/123456789/1072/1/gs591130022.pdf']]],
                ['region' => 'East Asian five-color system', 'meaning' => 'Xun (纁, red+yellow blend) is the intercolor slot for orange-range hues — a secondary (non-cardinal) position in the classical scheme.', 'occasion' => 'cosmology · traditional dress', 'strength' => '规范', 'evidence' => 'encyclopedia citing Huang Kan commentary', 'accessed' => '2026-12-21', 'sources' => [['org' => 'namu.wiki 오방색', 'url' => 'https://namu.moe/w/%EC%98%A4%EB%B0%A9%EC%83%89']]],
            ]],
        ['slug' => 'pink', 'name' => 'Pink', 'zh' => '粉', 'hex' => '#E89AB0', 'oklch' => 'oklch(0.80 0.09 355)',
            'advice' => 'Pink is this hub’s scientific-claim refutation slot: show Hurlbert & Ling (2007) side by side with its failed replications — and note the authors’ own mechanism (pink wins on reddish+bluish contrast channels, not on «pink-ness»). Then keep Thai calendar rows apart: same month, pink is Tuesday’s lucky color and Wednesday’s tabu.',
            'incident' => 'Verified positive event: after the king’s 2007 hospital discharge, Thais wore pink en masse and pink shirts sold out within days (documented). CN/JP/KR «cute consumption» reading: academic first-hand NOT obtained — recorded as gap, not asserted.',
            'entries' => [
                ['region' => 'Thailand', 'meaning' => 'Pink = Tuesday’s lucky color; Chulalongkorn University’s identity color is pink (the university’s founding king was born Tuesday); in 2007 the king left hospital in a pink jacket and pink fashion swept the country — shirts sold out in days.', 'occasion' => 'calendar · institutional identity · dress', 'strength' => '实证', 'evidence' => 'state media relay + national tourism authority account', 'accessed' => '2026-12-21', 'sources' => [['org' => '央广网转《环球时报》 (2013-12-09)', 'url' => 'http://travel.cnr.cn/2011lvpd/cjy/news/201312/t20131209_514355579.shtml'], ['org' => '泰国国家旅游局公众号', 'url' => 'https://mp.weixin.qq.com/s?__biz=MzAxMjA1NjY4OQ==&mid=2652161846&idx=5&sn=9ff02b042a099c45a931d26f085be32c']]],
                ['region' => 'East Asian five-color system', 'meaning' => 'Hong (粉红) is the intercolor «between red and white» in the classical grid — and modern depictions often swap the black/white slots for pink/green instead.', 'occasion' => 'cosmology · modern usage drift', 'strength' => '规范', 'evidence' => 'encyclopedia citing Huang Kan commentary', 'accessed' => '2026-12-21', 'sources' => [['org' => 'namu.wiki 오방색', 'url' => 'https://namu.moe/w/%EC%98%A4%EB%B0%A9%EC%83%89']]],
                ['region' => 'Science claim under test (global research)', 'meaning' => 'The widely repeated «girls everywhere prefer pink» claim does NOT hold: the 2007 study failed replication in Arabic samples (and the UK L-M sex gap the authors reported was «not robust»); the authors themselves explain pink’s appeal via basic red+blue contrast channels. Cite the claim only together with this row.', 'occasion' => 'research literacy · marketing ethics', 'strength' => '实证', 'evidence' => 'replication study + authors’ own response', 'accessed' => '2026-12-21', 'sources' => [['org' => 'Taylor, Clifford & Franklin (2013)', 'url' => 'https://psycnet.apa.org/doiLanding?doi=10.1037%2Fa0030273'], ['org' => 'Nature blog — authors’ response', 'url' => 'https://blogs.nature.com/blog/women_prefer_pink_author_respo/'], ['org' => 'CORE review PDF', 'url' => 'https://core.ac.uk/download/40036266.pdf']]],
            ]],
    ];
}


/** ===== C5 厚页段（长文）——首件 red；blue/gold 候下批按 hex 扩展 ===== */
function cm_long_red(): array
{
    return [
        "slug" => "red",
        "hexes" => ["ff0000"],
        "title" => ["cn" => "红色：一篇可以逐行查证的跨文化长读", "en" => "Red: a cross-cultural long read you can verify line by line"],
        "intro" => [
            "cn" => "本页所有断言逐行给出处、年份与强度；绑定的参考值是 #FF0000 一系的正红（OKLCH 见下）。为什么必须绑数值：Hurlbert 本人提醒——“Colour names are imprecise labels, not quantitative descriptors”（色名是不精确的标签，不是定量描述），所以谈“红”必须先说清你指的是哪段波长。",
            "en" => "Every claim below carries its source, year and strength grade, bound to the reference value #FF0000 (OKLCH shown below). Why a value and not a word: in the author’s own words, “Colour names are imprecise labels, not quantitative descriptors” — so “red” must first say which red it means.",
        ],
        "sections" => [
            ["h" => ["cn" => "一、吉庆红，与一块涨跌色", "en" => "1. Auspicious red — and a market convention"],
             "p" => ["cn" => "春节、婚礼、红包：中国大陆与港台把红用作喜庆与繁荣的主色，这一层无需考证，人人都活在它里面。值得考证的是衍生惯例——A 股“红涨绿跌”。财金股 2026 年 2 月的梳理把它归入交易所早期界面惯例；雪球 2022 年 3 月则有当事人回忆谈当初为何定色。注意两点：其一，美股与日股是绿涨红跌，方向正好相反；其二，“当初为何选红”各说不一——本行强度记“惯例（强）＋起源说法不一”。", "en" => "Spring Festival, weddings, red envelopes: mainland China, Hong Kong and SARs run auspicious red at the core of celebration — no citation needed to live inside it. The checkable part is the derivative convention: A-share charts paint gains red and losses green (Caijing Stocks, 2026-02), with insider recollections on why red was chosen circulating since 2022 (Xueqiu). Two cautions: US and Japanese markets invert the mapping (green=up), and the origin story itself is contested — hence grade: strong convention, disputed origin."],
             "check" => ["cn" => "金融界面出海：涨跌色必须跟随目标市场惯例，全球没有通用方向。", "en" => "Finance UI: gain/loss colors must follow the target market — there is no global direction."]],
            ["h" => ["cn" => "二、红笔写名的忌讳：连出处都在自我声明", "en" => "2. The red-name taboo — and a source that labels itself"],
             "p" => ["cn" => "汉字文化圈（中、日、韩及泰华人圈）普遍流传“不能用红字写活人姓名”，与丧事、折寿挂钩。这一页最有教学价值的不是忌讳本身，而是两条出处各自的诚实：韩国国立民俗博物馆 2016 年 webzine 在文中自陈起源“대략 두 가지 설”（大约两种说法）——秦始皇独占朱色说、埃及王后肖像说并列存疑；南加州大学数字民俗档案 2020 年条目直接自我标注 folklore。强度因此只能记“民俗·非实证”，且起源存疑。", "en" => "Across the Sinosphere (China, Japan, Korea, Thai Chinese communities) writing a living person’s name in red ink is taboo, linked to death and shortened life. What makes this line a teaching model is the honesty of its sources: the National Folk Museum of Korea’s 2016 webzine itself lists two competing origin theories («daeryak du gaiji seol» — roughly “about two accounts”) — Qin Shi Huang’s monopoly of vermilion, or an Egyptian queen’s portrait, side by side with doubt, while USC’s Digital Folklore archive (2020) self-labels the entry as folklore. Grade: folklore, not evidence; origin contested."],
             "check" => ["cn" => "华语市场的合同、名录、墓碑、礼品署名，别用红字写人名——即使你查到的只是民俗级证据，它的负面联想也足够真实。", "en" => "Contracts, directories, tombstones, gift tags in Chinese markets: do not print names in red — the association is real even where the evidence is folklore-grade."]],
            ["h" => ["cn" => "三、五方色里的赤：南方、火、最强的驱邪色", "en" => "3. Crimson in the five-color system: south, fire, the strongest warding hue"],
             "p" => ["cn" => "驻大阪韩国文化院（k-culture.jp）刊载的传统色谱解读：赤＝南方＝火，主生成与创造，并被用作最强驱邪之色。这是“体系内地位”的陈述（规范级、传统体系），不是现代人的共同直觉——引用时要标明层次，别把古典宇宙论写成今天的民意。", "en" => "The Korean Cultural Center Osaka publishes the classical reading: crimson = south = fire, the color of generation and the strongest apotropaic hue in the five-color scheme. That is a normative statement inside a historical system — not modern public intuition. Cite the layer, and never convert classical cosmology into today’s consensus."],
             "check" => ["cn" => "涉及传统视觉（宫殿、节庆、仪式）可引；做成“东亚人都这么想”的调研结论不行。", "en" => "Fine inside traditional visual contexts; invalid as «what East Asians believe today»."]],
            ["h" => ["cn" => "四、泰国的红：星期天的幸运色，和街头的高危色", "en" => "4. Thailand: Sunday’s lucky color and a street-level risk flag"],
             "p" => ["cn" => "诗纳卡琳威洛大学论文（泰文，2019 前后收录的七日七色制度）把红列为星期二的幸运色体系成员；而 2013 年 12 月央广网转《环球时报》报道，中国驻泰使馆专门提醒示威期间勿穿红或黄——红是“红衫军”的阵营标识。同一块布，历法里是吉，政治里是险，两套系统必须分格记录，不能互相覆盖。", "en" => "A Srinakharinwirot University thesis documents the seven-day color grid (red among the weekday palette); meanwhile in December 2013 Chinese state media relayed the embassy advisory: avoid red or yellow clothing during Thai protest seasons — red being the Red Shirts’ banner. One hue, two unrelated grids: calendar auspice and political legibility. Keep them in separate cells; neither cancels the other."],
             "check" => ["cn" => "泰国市场的“星期配色”营销与示威期的着装建议，要分两套规则书写。", "en" => "Day-of-week marketing and protest-season dress advice are different rulebooks in Thailand."]],
            ["h" => ["cn" => "五、印度国旗的红：象征被明确重建过", "en" => "5. India’s flag red: a symbolism rebuilt on the record"],
             "p" => ["cn" => "MyGov 的官方国旗资料与《兰德拉·普拉萨德文集》（Archive.org 托管）所收 1931 年决议原文构成了完整闭环：初稿曾以红代表印度教徒、绿代表穆斯林；正式方案随后整体改义——各色代表品性而非社群（勇气与牺牲、和平与真理一类表述）。为什么这是全页最重要的一行：它把“颜色象征是被决定的”从论点变成了有政府文件支撑的史实。", "en" => "MyGov’s official flag notes plus the 1931 resolution text (in the Rajendra Prasad papers on Archive.org) close the loop: an early draft mapped red to Hindus and green to Muslims; the adopted flag explicitly reassigned all colors to qualities, not communities. This is the page’s most important line — «symbols are decided» stops being an opinion and becomes a documented act."],
             "check" => ["cn" => "引用印度国旗色义时，用“品性释义”而非“社群释义”，并注明 1931 决议这一层。", "en" => "Quote the qualities reading (1931 resolution), never the sectarian draft, when explaining India’s flag colors."]],
            ["h" => ["cn" => "六、南非、加纳、津巴布韦：红是丧色", "en" => "6. Ghana, South Africa, Zimbabwe: red is a funeral color"],
             "p" => ["cn" => "圣保罗大学 2024 年本科论文（转引 Soares, 2020）所载丧俗色彩表：加纳以红与黑标示近亲亡故；津巴布韦以门上红布报丧。强度记“二手学术”——它是经过同行院校流程的转引，但一手民族志文本未在本轮取得（缺口清单第 8 条，公开挂账）。", "en" => "The USP 2024 thesis (citing Soares 2020) tabulates mourning colors: Ghana marks a close relative’s death in red and black; Zimbabwe signals bereavement with red cloth on doors. Grade: secondary academic — the primary ethnography was not obtained this round (public gap-list item 8)."],
             "check" => ["cn" => "南部非洲市场的红色主视觉先查品类语境；礼品、哀悼两用的包装尤其小心。", "en" => "Check category context before shipping red-led visuals into Southern Africa; dual-purpose gift/mourning packaging especially."]],
            ["h" => ["cn" => "七、苏联红：象征的保质期", "en" => "7. Soviet red: symbolism has an expiry date"],
             "p" => ["cn" => "《Przegląd Wschodnioeuropejski》2025 年第一期（瓦尔米亚-马祖里大学出版社）研究原文写道：红色作为革命与苏维埃政权的象征——“this symbolism, however, has disappeared due to the collapse of the USSR”。一个曾经国家机器级强推的颜色，意义可以在一代人内消退。这就是为什么本页每条都带“时效”维度：象征不是属性，是状态。", "en" => "Przegląd Wschodnioeuropejski 1/2025 (UWM) documents that red’s revolutionary-Soviet symbolism «however, has disappeared due to the collapse of the USSR». A hue enforced at state scale can lose its meaning within a generation. Hence the timeliness column on every row here: symbolism is a state, not a property."],
             "check" => ["cn" => "涉及后苏联市场的红色政治联想，按“可能已淡出”评估，不按 1991 年前的强度引用。", "en" => "Post-Soviet markets: assess red’s political charge as faded, not at its pre-1991 strength."]],
        ],
        "science" => [
            "h" => ["cn" => "科学怎么说（打假区）", "en" => "What science says (the refutation shelf)"],
            "p" => ["cn" => "第一块地基：Taylor, Clifford & Franklin (2013, JEP: General 142(4), 标题原句就是结论) «Color preferences are not universal»——英国成人与纳米比亚 rural Himba 的偏好结构共享极少，没有任何单一模型能同时解释两组。第二块：Hurlbert & Ling (2007) 的“女性普遍偏爱红粉”式主张，在其后的阿拉伯样本复现中，L-M 锥对比权重的性别差被评为 “appears not to be robust”，原文综述直言 “claims for a ’universal’ sex difference are not supported”（CORE 博士论文 §4.4.3/§5.4）。第三块最有意思：连提出者本人都只敢用假说措辞——Hurlbert 在 Nature 博客（2007-08-24）回应稿里写中国受访者 “had a slightly stronger preference for red shades, which she suggests may be because in China red is the colour of good luck”。一个 “suggests may be because”，就是这条因果链的证据上限。三条合起来：跨文化红研究里，感知能力各组无差异，差异在词汇与联想；任何“某文化就是爱红”的句子都必须降级为假说。", "en" => "Foundation one: Taylor, Clifford & Franklin (2013, JEP: General 142(4)) — the title is the finding, «Color preferences are not universal»; British adults and rural Himba share almost no preference structure. Foundation two: the celebrated sex-linked red/pink preference (Hurlbert & Ling 2007) — in subsequent Arabic samples the L-M weighting difference «appears not to be robust», and a doctoral review states flatly that «claims for a ’universal’ sex difference are not supported» (CORE, §4.4.3/§5.4). Foundation three — the tell: in her own Nature blog response (2007-08-24) Hurlbert describes Chinese participants as having «a slightly stronger preference for red shades, which she suggests may be because in China red is the colour of good luck». That «suggests may be because» is the evidence ceiling of the entire causal chain. Cross-culture, discrimination ability is equal; what differs is vocabulary and association. Every «culture X loves red» sentence must be demoted to hypothesis."],
            "check" => ["cn" => "营销文案可以借用红色在特定语境的联想（引本页相应行），不得引用“科学证明中国人爱红”这类不存在的支持度。", "en" => "Copy may borrow red’s contextual associations (cite the relevant row); «science proves Chinese people prefer red» cites support that does not exist."],
        ],
        "miswrites" => [
            "cn" => ["「红色在亚洲一律吉利」——反证见第二、四、六节。", "「红涨是行规」——美股日股反向（第一节）。", "「中国人爱红是文化天性」——官方口径只是假说（科学区第三块）。", "「红礼盒全球安全」——先过第六节。"],
            "en" => ["«Red is lucky everywhere in Asia» — see sections 2, 4, 6.", "«Red means up» — US/Japan invert it (section 1).", "«Chinese people love red by cultural nature» — hypothesis wording only (science, third foundation).", "«Red gift boxes are globally safe» — run section 6 first."],
        ],
        "gaps" => ["cn" => "本节缺口公开：品牌级红色翻车一手案例未获；Soares 2020 一手民族志未取得；辞书级的「红字忌名」语源未获。均在素材包缺口清单，不以传说填充。", "en" => "Published gaps: no first-hand brand-failure case for red; Soares 2020 primary ethnography not obtained; no dictionary-level etymology for the red-name taboo. The gap list stays open rather than padded with folklore."],
    ];
}


function cm_long_all(): array
{
    return ["red" => cm_long_red(), "blue" => cm_long_blue(), "yellow" => cm_long_yellow(), "gold" => cm_long_gold()];
}

function cmRenderMeaningLong(string $lang, string $hex): string
{
    if (!in_array($lang, ["en", "cn"], true)) { return ""; }
    $d = null;
    foreach (cm_long_all() as $d0) { if (in_array(strtolower($hex), $d0["hexes"], true)) { $d = $d0; break; } }
    if (!$d) { return ""; }
    $lab = $lang === "cn" ? "实操" : "Check";
    // M423（总管眼审①）：冒号此前全语硬挂全角「：」＝en 面出「Check：」。cn 面保全角（中文排版），其余半角。
    $col = $lang === "cn" ? "：" : ": ";
    $o = "<section class=\"cm-long\"><h2>" . h($d["title"][$lang]) . "</h2>\n"
        . "<p class=\"lead\">" . h($d["intro"][$lang]) . "</p>\n";
    foreach ($d["sections"] as $s) {
        $o .= "<h3>" . h($s["h"][$lang]) . "</h3><p>" . h($s["p"][$lang]) . "</p>\n";
        if (($s["check"][$lang] ?? "") !== "") { $o .= "<p class=\"cm-check\"><strong>" . h($lab) . $col . "</strong>" . h($s["check"][$lang]) . "</p>\n"; }
    }
    $sc = $d["science"];
    $o .= "<h3>" . h($sc["h"][$lang]) . "</h3><p>" . h($sc["p"][$lang]) . "</p>\n";
    $o .= "<p class=\"cm-check\"><strong>" . h($lab) . $col . "</strong>" . h($sc["check"][$lang]) . "</p>\n";
    $o .= "<h3>" . ($lang === "cn" ? "常见错写（本页可直接反驳）" : "Common misreads this page refutes") . "</h3><ul>\n";
    foreach ($d["miswrites"][$lang] as $m) { $o .= "<li>" . h($m) . "</li>\n"; }
    $o .= "</ul><p class=\"cm-gaps\">" . h($d["gaps"][$lang]) . "</p>\n";
    // C-2b：gold 无速查卡（M179 挂账未开）——页脚兜底链总览，防空 404；seealso 双向互链
    $hasCard = ($d["card"] ?? true) !== false;
    $sa = $d["seealso"][$lang] ?? null;
    if ($sa !== null) { $o .= "<p><a href=\"" . h($sa["href"]) . "\">" . h($sa["t"]) . "</a></p>\n"; }
    $o .= "<p><a href=\"" . ($lang === "cn" ? "/cn/color-meanings/" : ($hasCard ? "/color-meanings/" . $d["slug"] . "/" : "/color-meanings/")) . "\">← " . ($lang === "cn" ? "速查卡总览" : ($hasCard ? "Quick cards" : "All color cards")) . "</a></p></section>\n";
    return $o;
}

function cm_gate_long(): int
{
    $bad = 0;
    $walk = static function ($node, string $path) use (&$walk, &$bad) {
        if (is_string($node)) {
            if (cm_universal_claim($node)) { echo "FAIL long@$path: universal claim\n"; $bad++; }
            return;
        }
        if (is_array($node)) { foreach ($node as $k => $v) { $walk($v, $path . "/" . $k); } }
    };
    foreach (cm_long_all() as $nm => $dd) { $walk($dd, $nm); }
    return $bad;
}

/** C5 厚页第二张 blue——素材段③七（一手：USIM 论文/诗纳卡琳威洛 SWU 御制诗引文/PW 2025/CORE 词数研究） */
function cm_long_blue(): array
{
    return [
        "slug" => "blue",
        "hexes" => ["0000ff"],
        "title" => ["cn" => "蓝色：一个词装下多少条边界", "en" => "Blue: how many borders fit inside one word"],
        "intro" => [
            "cn" => "本页逐行给出处、年份、原句与强度，绑定参考值 #0000FF 一系的正蓝（OKLCH 见速查卡）。蓝比红更适合讲「边界」这件事：它在经典文本里的首次出场、它在泰国王室制度里的位置、它在俄语和希腊语里的词义切分，全都不重合——而每一条都能查证或指明查不到。",
            "en" => "Every line below carries source, year, quoted wording and a strength grade, bound to the reference value #0000FF. Blue is the ideal hue to teach boundaries: its first appearance in scripture, its place in Thai royal protocol and its lexical split across Russian and Greek do not overlap — and each claim is either checkable or openly marked uncheckable.",
        ],
        "sections" => [
            ["h" => ["cn" => "一、古兰经里唯一的蓝，出现在末日场景", "en" => "1. The Qur’an’s single blue is an eschatological one"],
             "p" => ["cn" => "USIM（马来西亚伊斯兰科学大学）会议论文考订：蓝色词在《古兰经》仅出现一次——《塔哈章》102 节「那日我要把犯罪者集合为 زرقا（青蓝色的）」，注疏两解：或因极度恐惧口渴而眼色发青，或指失明；论文同时记录前现代阿拉伯审美视蓝眼为可恶之相（骂辞含 أزرق العين）。但同一研究随即自我限定：蓝色亦有天空、海洋等正面自然意象，「其象征依语境与情形而变」。强度记实证（学术，且出处自带限度声明）。", "en" => "A USIM conference paper documents that the blue lexeme occurs exactly once in the Qur’an (20:102, the guilty gathered «blue-eyed» on Judgment Day), with classical glosses reading it as terror-thirst darkening or blindness, and records pre-modern Arab pejorative usage of blue eyes. The same study then bounds itself: blue also carries positive natural imagery (sky, sea) — «its symbolism varies with context and circumstance». Grade: evidence, with the source’s own ceiling."],
             "check" => ["cn" => "对穆斯林市场把蓝说成宗教吉祥色或宗教忌讳色都不成立——引用只到语境级。", "en" => "Neither «religiously lucky» nor «religiously taboo» works for Muslim markets; cite context-level only."]],
            ["h" => ["cn" => "二、泰国的深蓝：国王诗里亲手的分配", "en" => "2. Thailand’s deep blue: assigned in a king’s own poem"],
             "p" => ["cn" => "泰国国旗的蓝＝王室，这不是后人附会——拉玛六世在御制诗中写明「นํ้าเงินคือสีโลกา อันจอมประชา โปรดเป็นของส่วนองค์」（深蓝属王，为民所赐归己身），诗纳卡琳威洛大学论文引此诗论国旗色彩来源。同一制度网里：诗丽吉王后生于星期五、其旗为蓝，母亲节民众着浅蓝致敬；而历法 grids 中星期五幸运色恰是蓝、星期日禁忌色也是蓝。强度记规范（当地制度＋一手诗文）。", "en" => "The blue band of the Thai flag means monarchy by royal decree of verse: Rama VI wrote «นํ้าเงินคือสีโลกา อันจอมประชา โปรดเป็นของส่วนองค์» — deep blue belongs to the king — cited in the SWU thesis on flag-color origins. In the same grid, Queen Sirikit’s Friday color is blue and Mother’s Day crowds wear light blue; the weekday system lists blue as Friday’s lucky hue and Sunday’s tabu. Grade: norm, with a first-hand royal poem."],
             "check" => ["cn" => "泰国用蓝先分深浅与场合：王室场合、日常致敬、星期禁忌是三套规则，混用即失礼。", "en" => "Thailand: shade and setting decide everything — royal protocol, homage, and weekday taboos are three separate rulebooks."]],
            ["h" => ["cn" => "三、韩国丧仪的黑与深蓝：二手，标着待核", "en" => "3. Korean mourning black-and-deep-blue: marked for re-check"],
             "p" => ["cn" => "有报社传统专栏记韩国丧礼主色为黑与深蓝（bleumarin）。本行只到二手强度：一手丧俗调查未取得，引用时必须带着这个标记走。", "en" => "A press tradition column records Korean funerals’ main colors as black and deep blue (bleumarin). Grade stays secondary — first-hand funerary fieldwork was not obtained; the caveat must travel with the claim."],
             "check" => ["cn" => "可作线索引用，不可作结论引用；后续拿到一手再升级。", "en" => "Usable as a lead, not as a verdict; upgrade only with primary evidence."]],
            ["h" => ["cn" => "四、青不是 blue，也不是 green：跨界的词", "en" => "4. Qīng is neither blue nor green: a border-straddling word"],
             "p" => ["cn" => "汉语「青」与韩语「파랑」都同时覆盖蓝与绿；namu.wiki 오방색 条目并注：朝鲜五方色「木」位的实物（教命、青龙旗、处容舞服）是靛蓝而非现代绿。这意味着任何跨语言检索、色卡翻译、数据打标，在蓝绿边界上都会系统性串类。强度记规范＋语言学考证。", "en" => "Chinese qīng and Korean palleung both span blue and green; the obangsaek entry notes that the Joseon «wood» slot’s real objects (royal certificates, the blue-dragon banner, cheoyong costume) sit at indigo, not modern green. Every cross-language search, palette translation or image tag will mis-sort at this boundary. Grade: norm plus philology."],
             "check" => ["cn" => "做多语色彩产品：蓝绿词按语言各自建边界，绝不用一个 blue 硬映射。", "en" => "Multilingual color products: build per-language blue/green boundaries; never map one English word across."]],
            ["h" => ["cn" => "五、忠诚与忧郁同词：学者自己画的界限", "en" => "5. Loyalty and melancholy share a word — and a warning"],
             "p" => ["cn" => "英语 blue 同时通向 true blue／blue blood（忠贞、血统）与 feeling blue（忧郁）。波兰《Przegląd Wschodnioeuropejski》2025 年一期研究把话说得更细：把某诗中「蓝丝带」释为「爱情忠贞」「应视为假设（should rather be considered as hypothetical）」——同一符号还有高品质、荣誉、名望、支持等多种读法，取哪种取决于语境与话语类型。强度记实证，且它本身就是「别收敛成一句」的示范条目。", "en" => "English blue feeds both true blue/blue blood and feeling blue. The PW 1/2025 study draws the line explicitly: reading a poem’s «blue ribbon» as faithful love «should rather be considered as hypothetical» — the same token also reads as quality, honour, prestige, or support depending on discourse. Grade: evidence — and a standing model against one-line verdicts."],
             "check" => ["cn" => "品牌借用 blue 的双义时，先定读者语境（金融/医疗/时尚各有默认读法），别赌一词两吃。", "en" => "When branding on blue’s double life, fix the reader context first (finance, health, fashion each default differently)."]],
            ["h" => ["cn" => "六、有的语言里蓝是两个基本词：检索系统的暗坑", "en" => "6. Some languages have two basic blues: a search-index trap"],
             "p" => ["cn" => "俄语（синий／голубой）、土耳其语（mavi／açık mavi 体系）、希腊语（μπλε／γαλάζιο）各有两个「蓝」的基本色词；阿拉伯语虽有 samawee／kuhlee 两词，实证判定为次级而非基本色词；意、西语同样存在边界差（CORE 托管论文综述 Davies & Corbett 1994、Özgen & Davies 1998、Androulaki et al. 2006）。强度记实证——这条的工程含义一句话：任何以 blue 为键的色彩检索，在六种语言里查的不是同一个东西。", "en" => "Russian, Turkish and Greek each carry two basic blue terms; Arabic’s light/dark pair is judged secondary rather than basic; Italian and Spanish differ again (survey with Davies & Corbett 1994, Özgen & Davies 1998, Androulaki et al. 2006). Grade: evidence. Engineering corollary: a search index keyed on “blue” is not querying the same thing in six languages."],
             "check" => ["cn" => "色彩搜索/电商筛选项：按语言拆词表；跨语料统计蓝系占比＝自欺。", "en" => "Color search and faceted filters need per-language vocabularies; cross-corpus “share of blue” stats are self-deception."]],
            ["h" => ["cn" => "七、语言调制感知的证据与其上限", "en" => "7. Language modulates perception — within a stated ceiling"],
             "p" => ["cn" => "Thierry 等（2009）用 ERP 失配负波显示：希腊语双蓝词使用者对浅深跨范畴蓝的辨别快于英语组；Winawer 等（2007）在俄语上得同类方向。但同一批综述反复强调：这是任务相关的效应（分类/辨别速度），**不等于感知能力差异**，且不同语言社区对基本色的辨别力本身相同（Matsumoto & Juang 2007 转引）。强度记实证（效应小、任务依赖）——引用时两个半句必须同时在场。", "en" => "Thierry et al. (2009) found larger mismatch-negativity and faster within-category discrimination for Greek two-blue speakers versus English; Winawer et al. (2007) similar for Russian. The reviews insist on the ceiling: these are task-linked effects (speed of categorization), not differences in perceptual capacity — and basic-color discrimination across communities is equal (Matsumoto & Juang 2007, cited in the survey). Grade: evidence, small and task-bound; both half-sentences must travel together."],
             "check" => ["cn" => "「俄语者看得更细」这类文案＝越界；「他们的词把蓝分得更细」＝可写。", "en" => "«Russians see finer shades» overreaches; «their lexicon splits blue» is writable."]],
        ],
        "science" => [
            "h" => ["cn" => "科学怎么说：蓝是「语言相对论」的弱效应样本", "en" => "What science says: blue is the weak-effect specimen"],
            "p" => ["cn" => "蓝恰好集中了这条研究线的光与限：一方面，范畴效应在 ERP 与反应时里稳定复现（§4.4.3 综述：Thierry、Winawer 一线）；另一方面，同样这批文献明确：辨别能力无群体差异、效应依任务而生，且「偏好」层面连普世模式都不成立（Taylor, Clifford & Franklin 2013：Color preferences are not universal——Himba 组完全没有所谓普世或性别模式）。三块合起来给蓝画出的证据边界是：词可以切分光谱、可以加快或拖慢分类，但既不能造出偏好，也不能改变视觉硬件。", "en" => "Blue concentrates both the promise and the limit of this literature: category effects replicate in ERP and reaction-time tasks (Thierry, Winawer line), yet the same corpus states there is no group difference in discrimination capacity, the effect is task-bound, and at the preference level there is no universal pattern to modulate — Taylor, Clifford & Franklin (2013): «Color preferences are not universal», with Himba showing none of the claimed universal or sex-linked structure. Together: words can slice the spectrum and speed or slow categorization, but they neither manufacture liking nor rewire vision."],
            "check" => ["cn" => "引用蓝的任一语言效应时，把「效应小、任务依赖、不改能力」三件一起带上；漏一件就是断章。", "en" => "Cite any blue-language effect with all three riders — small, task-bound, capacity-neutral. Drop one and you have cherry-picked."],
        ],
        "miswrites" => [
            "cn" => ["「青出于蓝」的「青」按 modern blue 翻译——它是跨界词（第四节）。", "「伊斯兰＝蓝/绿」等一句式宗教配色结论——原文只到语境级（第一节）。", "「蓝丝带＝爱的忠贞」被当作定解——学者原话是 hypothetical（第五节）。", "「说俄语的人更能分辨蓝色」——效应存在，能力差异不存在（第七节）。"],
            "en" => ["Translating the qīng of «qīng chū yú lán» as modern blue — it is a border-straddling word (section 4).", "«Islam = blue/green» one-liners — the source only supports context-level claims (section 1).", "«Blue ribbon = faithful love» as settled reading — the scholar’s word is hypothetical (section 5).", "«Russian speakers see more blues» — the effect exists; the capacity claim does not (section 7)."],
        ],
        "gaps" => ["cn" => "公开缺口：蓝的品牌级翻车一手未获（现有风险集中在泰国深浅蓝场合误用）；韩国丧俗一手调查未取得；前现代阿拉伯蓝眼贬义的独立文学史一手未核。均不以传说填充。", "en" => "Published gaps: no first-hand brand failure for blue (documented risk concentrates on Thai shade/protocol misuse); Korean funerary fieldwork not obtained; the pre-modern Arab blue-eye pejorative lacks an independent literary-history primary. None padded with legend."],
    ];
}

function cm_long_yellow(): array
{
    return [
        "slug" => "yellow",
        "seealso" => ["cn" => ["href" => "/cn/金色/", "t" => "邻近色厚读：金色（物名与价值账）"], "en" => ["href" => "/gold/", "t" => "Neighbor long-read: gold (material & value books)"]],
        "hexes" => ["ffff00"],
        "title" => ["cn" => "黄色：一条动态史，四条不能合并的边界", "en" => "Yellow: one dynamic history, four borders you must not merge"],
        "intro" => [
            "cn" => "本页逐行给出处、年份、原典与强度，绑定参考值 #FFFF00 一系的明黄。黄是最好的「防一句式」教材：它的尊贵地位是逐朝建出来的（且中途反复），它在欧洲挂着迫害史，它的英语词义与中文转义各自独立漂移，而它的同族色（藏红花／赭黄／杏黄／姜黄）各有各的规则——任何「黄＝X」的一句话都至少踩中其中一条。",
            "en" => "Every line carries source, year, primary text and strength grade, bound to reference #FFFF00. Yellow is the perfect anti-one-liner teaching hue: its royal status was built dynasty by dynasty (with reversals), Europe hung a persecution history on it, its English and Chinese senses drifted independently, and its siblings (saffron, ochre, apricot, ginger) each obey separate rules — any sentence «yellow means X» trips at least one of these.",
        ],
        "sections" => [
            ["h" => ["cn" => "一、观念层：黄是「地之色」，不是「光之色」", "en" => "1. Concept layer: yellow is the color of earth, not of light"],
             "p" => ["cn" => "俄罗斯科学院系统期刊《Вестник / Oriental Courier》刊文（引汉语原典）：《说文解字》「黄，地之色也」；《玉篇》「黄，中央色也」；与《周礼·考工记》「地谓之黄」同源；《易·坤》「龙战于野，其血玄黄」——玄黄即天地之色。这套坐标里黄的位置由五行「中央／土」定死，与阳光、黄金的联想是另一条平行线。强度记实证（文献），引用需带原典层级。", "en" => "A paper in the RAS-system journal Oriental Courier (citing the Chinese canon): Shuowen defines huáng as «the color of earth»; the Yupian as «the central hue»; cognate with the Rites Weekly «the earth is called yellow»; the Book of Changes sends dragon-blood «dark and yellow» across the battlefield — heaven-and-earth paired. Yellow’s seat is fixed by the Five Phases center/earth slot; sun-and-gold associations run on a parallel, different track. Grade: textual evidence, cite at canon level."],
             "check" => ["cn" => "对中文用户讲黄的「正统性」，出处要落到字书与经礼，不能落到「皇帝喜欢」。", "en" => "For Chinese audiences, yellow’s legitimacy cites dictionaries and ritual canon — not imperial taste."]],
            ["h" => ["cn" => "二、制度层：「自古皇家专用」是错的——这是一条由卑转尊的动态史", "en" => "2. Institutional layer: «royal since antiquity» is false — the climb was dynastic"],
             "p" => ["cn" => "同一研究考订时序：自秦至南北朝，黄多为平民服饰，仅祭五方帝礼装偶见；隋文帝好黄而常服黄袍；唐高宗起逐步禁止庶民用黄；宋以降赭黄帝专用、禁及柳黄明黄姜黄；《大明集礼》确立其位；清乾隆以明黄／杏黄／金黄／香黄为主、颁「颜色诏」规范；**至民国普通人才恢复用黄自由**（参 Э. Шефер《撒马尔罕的金桃》1981、邵旻《光明日报》2025-05-02；中新网转《北京青年报》2013-03-15）。强度记实证（含时序）——每一档禁令都有朝代边界，「中国历来」句式即翻车点。", "en" => "The same study dates the climb: Qin to Northern-Southern dynasties yellow was everyday wear, ritual-only glimpses; Emperor Wen of Sui favored it in daily robes; Tang Gaozong began banning it for commoners; from the Song, ochre-yellow went imperial-sole (extending to willow, bright and ginger yellows); the Great Ming Collected Rituals (Daming jili) sealed its rank; Qianlong regulated it by color edict across four imperial yellows; **only the Republic restored yellow for everyone** (Schafer 1981; Guangming Daily 2025-05-02; Chinanews via Beijing Youth Daily 2013). Grade: dated evidence — each ban has a dynasty border, and «China has always…» is exactly where it breaks."],
             "check" => ["cn" => "写黄的中国皇家叙事必须带时代字段：唐高宗前平民可着黄，民国后才人人可穿。", "en" => "Any Chinese imperial-yellow narrative needs a date field: commoners wore it before Tang Gaozong; everyone could again only after 1912."]],
            ["h" => ["cn" => "三、日本：黄栌染——至今仍在生效的御用色", "en" => "3. Japan: the sumac-dyed yellow still legally imperial"],
             "p" => ["cn" => "日本仿唐制立色位，**至今仍以「赭黄（黄栌染）」为天皇家专属**，他人不得用；1989 年明仁即位礼束带即「黄栌染御袍」。本行强度：二手（科普长文引《颜色的故事》等，文末列参考文献），宫内厅级一手未取得——引用须带「需补一手」标记。", "en" => "Japan modeled its color ranks on Tang codes and **still reserves ochre (sumac-dyed) yellow for the imperial house**; Akihito’s 1989 enthronement attire was the yellow-sumac robe. Grade: secondary — a popular-science long read citing color histories; no Imperial Household Agency primary obtained, so the caveat travels with the claim."],
             "check" => ["cn" => "日本市场：黄栌染不是「复古金」设计元素，是仍在册的御用色——礼服与皇室场合先查再配色。", "en" => "For Japan, sumac-yellow is a live imperial reserve, not a vintage-gold design motif — check before placing it on formal or court-coded goods."]],
            ["h" => ["cn" => "四、欧洲：从犹大之色到大卫星——同色的迫害层累", "en" => "4. Europe: from Judas’ hue to the Star — persecution layered on one color"],
             "p" => ["cn" => "同一二手长文梳理的序列：基督教传统把黄指为出卖耶稣的犹大之色，转义嫉妒·猜忌·虚伪；中世纪被控异端者被迫披黄斗篷；法王路易九世令犹太人戴黄色尖顶帽或圆形黄徽章；**1939 年纳粹立法令犹太人佩戴黄色大卫星**；19 世纪欧美「黄祸论」亦以黄为标签。事件序列清楚，但每一环目前都只到二手强度——引用必须逐环标待核，且这段是带血的历史，营销语境引用需极端克制。", "en" => "The same secondary long read sequences: Christianity pegged yellow as Judas’ color, bending it into envy, suspicion and hypocrisy; accused heretics were forced into yellow cloaks; Louis IX marked Jews with yellow conical hats or round badges; **in 1939 Nazi law forced the yellow Star**; nineteenth-century «Yellow Peril» propaganda used the same tag. The chain is clear but each link currently grades secondary — mark every link as to-be-verified, and treat any marketing use of this history with extreme restraint."],
             "check" => ["cn" => "欧洲黄色物料：迫害史层只可作严肃内容引用，不可作「复古」美学借用；各环一手（教会文献／王室敕令／1939 法令原文）未补齐前按二手口径带注引用。", "en" => "For European yellow assets: the persecution layers are for serious editorial use only, never retro aesthetics; cite at secondary grade with flags until church, royal and 1939 primaries are attached."]],
            ["h" => ["cn" => "五、词义漂移：yellow journalism 与中文「黄色」是两条线", "en" => "5. Sense drift: yellow journalism and Chinese huángsè are separate rivers"],
             "p" => ["cn" => "英语 yellow journalism 考订自 1895 年纽约报战里穿黄睡衣的 Yellow Kid 漫画（The Ohio State Libraries 资料线），义为耸动渲染；**该词传入中文后转指色情内容**——「黄色网站」「扫黄」的「黄」与英语 yellow 的义项不再共享。英语自己的漂移也另走一路（yellow-bellied 表怯懦一系）。强度记实证（词源）。中英对照产品里「黄色」字面是最高危的假朋友。", "en" => "Yellow journalism traces to the 1895 New York war over the Yellow Kid comic (Ohio State Libraries line), meaning sensationalism; **carried into Chinese, the calque huángsè came to mean pornographic** — huángsè wǎngzhàn (“porn sites”) and anti-porn campaigns share no sense with English yellow. English’s own drifts (yellow-bellied for cowardice) run a third way. Grade: etymological evidence. In bilingual products, the literal huángsè is the highest-risk false friend."],
             "check" => ["cn" => "中英双语色彩文案：黄系命名分表处理，中文栏慎用「黄色」裸词，英文栏不反向直译。", "en" => "Split the vocabulary tables: Chinese copy avoids the naked huángsè, English copy never back-translates from it."]],
            ["h" => ["cn" => "六、丧色一格：埃及与墨西哥的黄色", "en" => "6. A mourning slot: yellow in Egypt and Mexico"],
             "p" => ["cn" => "USP 学位论文（引 Soares 2020）列埃及、墨西哥丧仪用黄，象征「秋日落叶之光」；清单同时覆盖多国丧色差异。强度记实证·二手学术——须分国引用，不可并成「东方/拉美都…」的整块结论（该方法红线在素材包里明文写着）。", "en" => "The USP thesis (citing Soares 2020) lists yellow in Egyptian and Mexican mourning, symbolizing the light of autumn fallen leaves; the same table separates country by country. Grade: secondary academic — cite per country; never merge into «the East/Latin America all…», a red line the source pack states in its own method notes."],
             "check" => ["cn" => "面向埃及或墨西哥市场的明黄物料：丧仪联想是真实存在的格，节庆配色先分场合；两国规则互不背书。", "en" => "Bright-yellow assets for Egypt or Mexico: the funerary slot is real — festive use needs occasion checks, and neither country endorses the other."]],
            ["h" => ["cn" => "七、泰国：同是国王色，蓝黄两套账", "en" => "7. Thailand: another royal color, another rulebook entirely"],
             "p" => ["cn" => "黄＝星期一幸运色（历法规范），因拉玛九世、十世均生于周一而升为**国王代表色**；「黄衫军」即拥王室阵营，示威期穿黄同样被中国驻泰使馆列入风险提醒（央广网转《环球时报》2013-12）。与 blue 页并读：深蓝归王室诗里钦定，明黄归星期历法加现代政治——同一王室的两种颜色，来源、深浅、场合全不同，抄蓝页结论到黄页必错。强度记规范＋事件实证。", "en" => "Yellow is Monday’s lucky hue (calendar norm) and, because Rama IX and X were both born on Monday, the **king’s representative color**; the Yellow Shirts are the royalist camp, and wearing yellow in protest drew the same embassy risk advisories as red (CNR via Global Times, Dec 2013). Read against the blue page: deep blue was fixed by a king’s poem, bright yellow by weekday astrology plus modern politics — one monarchy, two unrelated color ledgers. Grade: norm plus documented incident."],
             "check" => ["cn" => "泰国黄/蓝/红三色规则各查各的：王室≠星期≠阵营，跨色类推一律不成立。", "en" => "Thailand keeps separate ledgers for yellow, blue and red: monarchy, weekday and camp are three systems; cross-hue analogy never holds."]],
            ["h" => ["cn" => "八、印度：藏红花色不是黄色", "en" => "8. India: saffron is not yellow"],
             "p" => ["cn" => "印度国旗顶条官方名藏红花色（Bhagwa/saffron），MyGov 政府资料与 1931 年决议原文（Archive.org《Rajendra Prasad 公文集》）：初稿曾以颜色标社群，**后为规避教派联想整体改义**——现官方口径为勇气与牺牲等，且决议明文「各颜色不代表社群」。素材包红线：藏红花 ≠ 明黄，色带、色卡、翻译三处都不得归入「黄色」档。强度记规范（政府文件＋决议原文）。", "en" => "India’s flag band is officially saffron (Bhagwa): MyGov files and the 1931 resolution text (Rajendra Prasad papers on Archive.org) show the original draft colored communities, **then re-signed wholesale to avoid sectarian reading** — courage and sacrifice today, and the resolution states no band represents a community. The source pack’s red line: saffron ≠ bright yellow — not in the band, the swatch, or the translation. Grade: official norm."],
             "check" => ["cn" => "涉印物料把 saffron 写成「黄色/橙色」即失敬；其宗教政治含义按官方「勇气与牺牲」口径走。", "en" => "Rendering saffron as «yellow/orange» for India assets is a respect failure; follow the official «courage and sacrifice» line."]],
        ],
        "science" => [
            "h" => ["cn" => "科学怎么说：黄是「象征由人建、可以被改」的最强样本", "en" => "What science says: yellow is the strongest specimen of symbols being built — and rebuilt"],
            "p" => ["cn" => "把黄的八行叠起来看：它的尊贵不是光谱属性也不是知觉普世偏好，而是唐高宗的一道令、乾隆的一纸诏、民国的一撤禁建出来的，日本甚至把其中一档颜色冻结生效至今；它的耻辱层（犹大／徽章／大卫星）同样由法令叠加；它的词义在英中两条语流里各自漂向怯懦耸动与色情——连「同族」明黄与藏红花都被一份决议切割出两套宪章含义。偏好研究那条线（Taylor, Clifford & Franklin 2013：Color preferences are not universal）在这里的作用只剩一句：不存在可以拿来为任何一条黄「背书」的普世心理底座。", "en" => "Stack the eight rows: yellow’s rank is not spectral and no universal preference endorses it — it was built by a Tang ban, a Qianlong edict, a Republican repeal, and one shade is still frozen in Japanese imperial law; its shame-layers (Judas, badges, the Star) were likewise legislated; its senses drifted independently in English and Chinese toward cowardice/sensationalism and pornography; even saffron versus bright yellow were split by a formal resolution. Against the preference literature (Taylor, Clifford & Franklin 2013: «Color preferences are not universal»), nothing here has a universal psychological floor."],
            "check" => ["cn" => "写黄的任何「天然含义」（尊贵/警示/欢快）都要先问：这是哪条制度或哪段词史建的？答不出出处就删。", "en" => "Any «natural meaning» of yellow (royal, caution, cheer) must name the law or word-history that built it; no citation, no claim."],
        ],
        "miswrites" => [
            "cn" => [
                "「黄自古是皇家专用色」——秦至南北朝平民着黄，民国后全员自由（第二节）。",
                "把印度国旗 saffron 归进「黄色」档——政府文件与决议原文都单列（第八节）。",
                "「中国『黄色』＝英语 yellow 的引申」——色情转义是入华后新漂，不共享义项（第五节）。",
                "「中世纪犹太人徽章＝纳粹同款」——9 百年间三套法令三种形制，须分环引用（第四节）。",
            ],
            "en" => [
                "«Yellow was imperial-only since antiquity» — commoners wore it from Qin to the sixth century; the Republic freed it (section 2).",
                "Filing India’s saffron band under «yellow» — official papers and the 1931 text keep it separate (section 8).",
                "«Chinese huángsè extends like English yellow» — the porn sense drifted only after entering Chinese (section 5).",
                "«The medieval badge was the Nazi one» — three regimes, three forms across 700 years; cite link by link (section 4).",
            ],
        ],
        "gaps" => ["cn" => "公开缺口：黄栌染御用的宫内厅一手（法令条文/式目原文）未取得，本批按二手带注；欧洲迫害序列（路易九世敕令、1939 法令原文）逐环一手未补；黄的跨语言品牌翻车一手案例未获（词义风险有证、商业事故未证）。均不以传说填充。", "en" => "Published gaps: no Imperial Household primary for sumac-yellow (statutes or shikimenku text) — this batch cites secondary with flags; each persecution link lacks its primary (Louis IX’s ordinance, the 1939 statute); no first-hand cross-language brand failure for yellow (the semantic hazard is documented, a commercial one is not). None padded with legend."],
    ];
}

function cm_long_gold(): array
{
    return [
        "slug" => "gold",
        "card" => false,
        "seealso" => ["cn" => ["href" => "/cn/黄色/", "t" => "邻近色厚读：黄色（色相与词义账）"], "en" => ["href" => "/yellow/", "t" => "Neighbor long-read: yellow (hue & word-history books)"]],
        "hexes" => ["ffd700"],
        "title" => ["cn" => "金色：一个物名穿过的五套账", "en" => "Gold: one material-name crossing five ledgers"],
        "intro" => [
            "cn" => "本页逐行给机构、年份、原句与取证方式，绑定参考值 #FFD700。金与所有色相页都不同：它首先是贵金属的名字，颜色义是从物名借来的——博物馆的金地、铸币局的 Gold 900、国旗学的金太阳、语料库学家的高频争议，四本账各记各的。取证标注是本页硬规则：【直抓】＝代理直连对方页面；【索引件】＝经搜索快照取得正文，引用时降半档信用、用时再直抓一次（调研手 name 的两档口径，本页原样执行）。",
            "en" => "Every line below carries institution, year, quoted wording and acquisition mode, bound to reference #FFD700. Gold differs from every hue page here: it is first the name of a precious metal, and its color-sense is borrowed from that material. Museum gold-ground, a mint's Gold 900, a vexillological golden sun, and a corpus-linguistics frequency fight — four separate ledgers. Acquisition marks are this page's hard rule: [fetched] = agent hit the page directly; [indexed] = text recovered via search snapshot, credit demoted half a grade, re-fetch before reuse (the two-tier standard set by the researcher, applied verbatim here).",
        ],
        "sections" => [
            ["h" => ["cn" => "一、金地不是背景：1204 之后流入意大利的一整套工艺", "en" => "1. Gold ground is not a backdrop: a craft system that entered Italy after 1204"],
             "p" => ["cn" => "The Metropolitan Museum of Art（Heilbrunn 艺术史时间线，Jennifer Meagher，欧绘部）：1204 年君士坦丁堡陷落后拜占庭珍物流入意大利，「尤其催生了十三世纪大量涌现的明亮金地板面画」；工艺逐层可查——贴金前先上「bole（红色黏土）作黏附底层」，金箔由小块黄金捶薄，贴后「以硬尖工具摩擦压实抛光（burnishing）」，光环的细部靠冲花（punching）。强度档：规范（艺术史权威机构撰述）。取证方式：【索引件】（Met 本轮直抓 429 限流，正文经快照取得——引用降半档，用时再直抓）。", "en" => "The Met's Heilbrunn Timeline (Jennifer Meagher, European Paintings): after the 1204 sack of Constantinople, Byzantine treasures flowed into Italy, «especially the brightly colored gold-ground panels that proliferated during the thirteenth century»; the craft is layer-by-layer checkable — «a layer of bole, a reddish clay» under the leaf, hammered foil, then «rubbed with a hard-tipped instrument to smooth and polish» (burnishing), haloes punched. Grade: authoritative institutional essay. Acquisition: [indexed] — direct fetch hit a 429 rate-limit this round; text via snapshot, half-grade demotion, re-fetch on reuse."],
             "check" => ["cn" => "「金底＝豪华质感贴图」的设计话术与史实相反：金地是有底料、有合同、有工序的贵金属工艺，引用请带 Met 原句。", "en" => "«Gold background = luxury texture» inverts history: gold-ground is leaf over bole with contracts and burnishers behind it — quote the Met line."]],
            ["h" => ["cn" => "二、合同里的金：修复科学家看见的另一面", "en" => "2. Gold in the contract: the conservator’s other view"],
             "p" => ["cn" => "The J. Paul Getty Museum 官方播客转录（修复部主管 Yvonne Szafran 谈锡耶纳画）：天使翅膀「以尖刻画入金层、露出底层的红 bole」；且「委托人（patron）会在合同里约定一定数量的金」——金既是神性介质，也是**可计价的物料**。强度档：实证（修复科学家对实物的一手描述）。取证方式：【直抓】（Getty 官方媒体库 PDF 到手）。", "en" => "Getty’s official podcast transcript (chief conservator Yvonne Szafran on a Sienese panel): angels were «incised into the gold with a pointed implement … revealing the red bole», and «a patron would’ve stipulated a certain amount of gold» — divinity priced by contract. Grade: first-hand conservator evidence. Acquisition: [fetched] (Getty media PDF in hand)."],
             "check" => ["cn" => "讲祭坛画的「金」时把工艺与造价两条一起带——只有神性没有钱，是半句真话。", "en" => "When citing altarpiece gold, bring craft and cost together — divinity without the invoice is half a truth."]],
            ["h" => ["cn" => "三、编目术语里的金：独立媒材，不是装饰形容", "en" => "3. Gold in the catalogue: a medium, not an adjective"],
             "p" => ["cn" => "Met 馆藏编目对 Berlinghiero《圣母子》（约 1230 年代）的媒材行原文：「Tempera on wood, gold ground」——金色以**独立媒材类目**出现在博物馆编目语言里，与「蛋彩」「木板」并列，而非画面描述词。强度档：规范（博物馆编目）。取证方式：【直抓】结果页收录。", "en" => "The Met’s catalogue line for Berlinghiero’s Madonna and Child (ca. 1230s) reads «Tempera on wood, gold ground» — gold appears as a standalone medium category, ranked with «tempera» and «wood», never as decorative prose. Grade: catalogue norm. Acquisition: [fetched] results page."],
             "check" => ["cn" => "艺术品电商/图录文案借用「gold ground」一词时按媒材义用，别当「金色打底」的形容词。", "en" => "Art- commerce and catalogue copy should use «gold ground» as medium vocabulary, not as an adjective for «golden base coat»."]],
            ["h" => ["cn" => "四、铸币局的金：成分与价值，与色相无关", "en" => "4. The mint’s gold: composition and value, hue irrelevant"],
             "p" => ["cn" => "Swissmint（瑞士联邦铸币局）百年 Vreneli 金币页原文：「与 1925 年一样，金币 Vreneli 以 900 金合金铸造，直径 35mm、重 32.258g」；规格表列 Alloy «Gold 900」、面值 100 瑞郎。货币语义里的 gold 指**含金量成分**，页面颜色反而未必金黄。强度档：规范（国家铸币局官网）。取证方式：【直抓】。本条同时钉住金的地基：金色一词的词源就是贵金属实物。", "en" => "Swissmint (the Swiss federal mint), centenary Vreneli page: «As in 1925, the gold Vreneli is made of a 900 gold alloy», 35mm, 32.258g; the spec table lists Alloy «Gold 900», CHF 100 face. In monetary language gold denotes fineness — alloy content — not a hue at all. Grade: national mint, official. Acquisition: [fetched]. This line also anchors the rest: the word’s foundation is the metal, and the color sense hangs off it."],
             "check" => ["cn" => "金融/贵金属类产品用 gold 字样时按成分口径核对（900/999），色彩设计稿里的 gold 与合规文本里的 gold 是两个字段。", "en" => "For finance and bullion products, «gold» must reconcile against fineness codes (900/999); design-copy gold and compliance-text gold are two fields."]],
            ["h" => ["cn" => "五、国旗上的金太阳：财富与丰饶的国家符号", "en" => "5. The golden sun on the flag: a state symbol of wealth and plenitude"],
             "p" => ["cn" => "CIA World Factbook 哈萨克斯坦条目：「azure 地上居金色 32 芒太阳与翱翔的草原雕；太阳芒纹呈麦粒形，象征财富与丰饶（wealth and plenitude）」，雕为草原部落数世纪旧徽。金色＝财富丰饶在此是**国家符号级**的明文。强度档：规范（政府间官方资料汇编）。取证方式：【索引件】（cia.gov 直抓 200 但旗描述为 JS 渲染未取正文，正文经搜索快照与镜像核对一致——引用降半档）。", "en" => "CIA World Factbook, Kazakhstan: a golden sun of 32 rays above a soaring steppe eagle on azure, «the sun stands for wealth and plenitude, with rays shaped like grain»; the eagle centuries old on tribal banners. Gold-as-wealth here is codified at state-symbol level. Grade: official compilation. Acquisition: [indexed] — direct fetch returned 200 but the flag text is JS-rendered; body cross-checked via snapshot and mirror, half-grade demotion."],
             "check" => ["cn" => "面向哈萨克/草原语境的金色物料可引此条；但「金色＝财富」到此为止是**该语境**的明文，不得写成普世（见第七节）。", "en" => "Usable for Kazakhstan-facing gold assets; «gold = wealth» remains that context’s stated code — never a universal (see section 7)."]],
            ["h" => ["cn" => "六、语言学诚实条：gold 是判据里被点名的反例", "en" => "6. The linguistic honesty clause: gold is the named counterexample"],
             "p" => ["cn" => "Berlin & Kay（1969）基本色词判据原文逐字：「ii. 它不得是某该色物体的名称，例如 gold」——gold 在学科奠基文献里就被**明文踢出基本色词**（物名来源，语义来自贵金属而非色相）。但语料库又给出纠缠面：Corbett & Davies（LOB 语料，1995/97）发现 silver、bronze、scarlet 等非基本词频高于基本词；Steinvall（2002，Bank of English）称 yellow 的低位缘于 gold、golden、blond 分流——**合并计数则 yellow 挤进初级**。中英口语都把 gold 当「高级/贵/庆祝」联想源，而非色相描述。强度档：规范（B&K 判据转引）＋实证（两大学语料）。取证方式：CORE PDF 与 KU Leuven PDF【直抓】。", "en" => "Berlin & Kay (1969), criterion ii verbatim: «It must not be the name of an object that is of that colour, such as 'gold' for example» — the founding literature names gold **out of** the basic-color list (material-word origin, semantics from the metal, not the hue). The corpora then blur it: Corbett & Davies (LOB, 1995/97) found silver/bronze/scarlet out-ranking basics; Steinvall (2002, Bank of English) attributes yellow’s low count to gold, golden and blond siphoning it — merged, yellow «would place … among other primary BCTs». Chinese and English alike treat gold as a status lexeme, not a color term. Grade: norm (criterion quoted via scholarly PDFs) plus corpus evidence. Acquisition: CORE and KU Leuven PDFs [fetched]."],
             "check" => ["cn" => "任何「gold 是基本色/黄的一种」的表述先过 B&K 判据这一关；色彩系统里 gold 与 yellow 必须分槽建账。", "en" => "Any claim that gold is a basic term «just another yellow» must first survive criterion ii; color systems need separate gold and yellow slots."]],
            ["h" => ["cn" => "七、邻近色的实证与它的上限：93.9% 不是 gold 的", "en" => "7. The neighbor’s evidence — and its ceiling: 93.9% is not gold’s"],
             "p" => ["cn" => "Kaya & Epps（College Student Journal, 2004-09，n=98，Munsell 标准刺激、Ishihara 排色盲）：yellow 获 93.9% 正面反应（仅次于 green 95.9%），机制归因「与太阳、盛花、夏季关联而显得活泼有力、唤起快乐与兴奋」。本页引用必须带**素材包划定的红线**：该实验刺激是 yellow，gold 未被单独测——金卡只能写「邻近色实证＋gold 语料高频」，**不得写成「gold 经实证令人愉悦」**。强度档：实证（期刊实验）＋边界条款。取证方式：Gale 学术库全文【直抓】。", "en" => "Kaya & Epps (College Student Journal, Sep 2004; n=98, Munsell stimuli, Ishihara-screened): yellow drew 93.9% positive responses (second only to green at 95.9%), explained as «lively and energetic … associated with the sun, blooming flowers, and summer time». The source pack’s red line travels with it: the stimuli were yellow — gold was never tested separately — so this page may say «neighbor-hue evidence plus high gold corpus frequency», and must NOT say «gold is proven pleasant». Grade: journal evidence plus a boundary clause. Acquisition: Gale full text [fetched]."],
             "check" => ["cn" => "把 yellow 实验数字挂到 gold 名下＝越界引用；引用格式请连「邻近色」三字一起带。", "en" => "Filing yellow’s 93.9% under gold is over-claiming; cite with the words «neighbor hue» attached."]],
            ["h" => ["cn" => "八、金与黄：四百年编目、一份判据、一条语料线的两本账", "en" => "8. Gold and yellow: a catalogue line, a criterion, a corpus fight — two ledgers"],
             "p" => ["cn" => "把本页与前页对照：yellow 的账在**色相与词义史**（中央土色、逐朝禁令、犹大到大卫星、Yellow Kid）；gold 的账在**物与值**（金箔工艺、合同成色、900 合金、国家金太阳），语言学条（第六节）显示两本账在语料里彼此分流又互相咬合——合并计数会改写基本色词名单。工程结论：色卡、检索、翻译三处，gold 与 yellow 各建条目；「金色」在中文里同样不是「黄色」的加深版（金色带材质联想，黄色带词义包袱）。", "en" => "Set this page against yellow’s: yellow keeps the hue-and-word-history books (earth-center, dynastic bans, Judas to the Star, Yellow Kid); gold keeps the object-and-value books (leaf craft, contracted fineness, 900 alloy, a state golden sun). Section 6 shows the two books siphon from and bite into each other in corpora — merged counts would rewrite the basic-term lists. Engineering verdict: separate entries in swatches, search and translation; Chinese jīnsè (gold) is likewise no “darker huángsè” — it carries material association where huángsè carries word baggage."],
             "check" => ["cn" => "双语色彩产品：gold/金色 与 yellow/黄色 四槽分立建账，跨槽归并在检索与合规两处都会出事。", "en" => "Bilingual color products: four distinct slots (gold/jīnsè, yellow/huángsè); merging across them breaks both retrieval and compliance."]],
        ],
        "science" => [
            "h" => ["cn" => "科学怎么说：金是「物名词」的教科书样本", "en" => "What science says: gold, the textbook material-word"],
            "p" => ["cn" => "金的证据线与其他色都不同：它没有可靠的本体偏好研究（第七节连 yellow 的实验都不能借），却有可以层层复现的**工艺与制度实证**（bole 底料、烧光工序、合同成色、Gold 900 规范、32 芒旗制）与一条学科奠基判据（B&K 点名逐出基本色词）。叠上偏好研究的普世性否定（Taylor, Clifford & Franklin 2013：Color preferences are not universal），金页能立住的表述只有一种：**金的语义来自贵金属实物及其制度，颜色义是借来的第二层**——凡把它当普通色相做「金色心理分析」的，都是把物名错读成光谱。", "en" => "Gold’s evidence line differs from every hue’s: no reliable preference study for it (section 7 denies even borrowing yellow’s), yet craft-and-institution evidence layers perfectly reproducible (bole, burnish, contracted fineness, Gold 900, the 32-ray flag law), topped by a founding criterion that names gold out of the basic list. Add the universality rejection (Taylor, Clifford & Franklin 2013: «Color preferences are not universal»), and only one framing stands: gold’s meaning comes from the metal and its institutions; the color-sense is a borrowed second story — any «psychology of the color gold» misreads a material-name as a spectrum."],
            "check" => ["cn" => "写金：先分「物名账」（成色/工艺/制度）与「颜色账」（联想/语境），两账各自带出处；混账即越界。", "en" => "Writing gold: split the object ledger (fineness/craft/institution) from the color ledger (association/context); mix them and you over-claim."],
        ],
        "miswrites" => [
            "cn" => [
                "「金色就是更贵的黄色」——gold 是 B&K 判据点名的物名反例，与 yellow 分账（第六、八节）。",
                "「gold 经实验证明令人愉悦」——93.9% 那组测的是 yellow，gold 未被单独测（第七节红线）。",
                "「金色＝财富，全世界如此」——财富明文只见哈萨克旗制与铸币价值语境，普世句式不成立（第四、五节）。",
                "「宗教画的金地＝装饰风格」——编目按媒材立项、合同按克计价（第一至三节）。",
            ],
            "en" => [
                "«Gold is just a pricier yellow» — B&K name gold as the material-word counterexample; the books are separate (sections 6, 8).",
                "«Experiments prove gold feels pleasant» — the 93.9% study tested yellow; gold was never measured (section 7 red line).",
                "«Gold means wealth everywhere» — the codified wealth reading is Kazakh flag law and mint value language, not a universal (sections 4, 5).",
                "«Gold grounds are decorative styling» — catalogues file gold as medium; contracts priced it by weight (sections 1–3).",
            ],
        ],
        "gaps" => ["cn" => "公开缺口：佛教金书一线（大英图书馆「A bar of pure gold」 Shan 写本，2016）只核到存档页与篇名、正文未取——本页不设佛教金行，不以传说填充；U.S. Mint 成色页未核（R6 以 Swissmint 补位）；Met 与 CIA 两条为【索引件】口径，用时须再直抓升档。速查卡的 gold 席位仍按 M179 挂账未开——本页页脚因此链向总览而非空卡页。", "en" => "Published gaps: the Buddhist gold-manuscript line (British Library «A bar of pure gold», Shan manuscripts, 2016) reached only its archive page and title — no body text, so no Buddhism row here and no legend padding; U.S. Mint fineness unchecked (Swissmint stands in, R6); Met and CIA lines sit at [indexed] grade and must be re-fetched before reuse. The quick-card gold slot stays deferred per the earlier ledger — this page’s footer therefore links to the hub, not an empty card."],
    ];
}

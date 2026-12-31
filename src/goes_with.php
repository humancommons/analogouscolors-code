<?php
declare(strict_types=1);
/**
 * /colors-that-go-with/{slug} —— 长尾搭配厚页（料11 规格①起步批：15 高频色 + hub）。
 * 每页最少字段（缺任一 → 不出页；对应料11 noindex 门槛）：
 *  完整色彩数学(HEX/RGB/HSL/HSV/CMYK/Lab/OKLCH) · 真实和谐集(本站 OKLCH 引擎 paletteForHex, 与全站一致——
 *  注意料11范例用 HSL 旋转, 值有出入属预期, 我们用自己 node 对齐过的引擎) · WCAG 全对比+AA/AAA ·
 *  APCA Lc(自实现, 标草案/仅参考) · 色盲 ΔE 表(Machado/CIELAB, 自算) · 就近 CSS 名(ΔE76) ·
 *  PD 含义(有锚才写, 否则明说“现代约定无典籍”) · CSS/Tailwind/JSON 下载块 · 和谐色→站内页内链 + hub + 工具 ·
 *  真实 lastmod(数据日)。首批只烤 15 页(防 SCA, 同质检 R6 纪律), 达标一批放一批。
 */
require_once __DIR__ . '/render.php';

/** 15 种子：CSS 标准值(css=true) + 常见约定近似(css=false, 页上如实标注)。 */
const GOES_SEEDS = [
    ['slug'=>'navy','name'=>'Navy','hex'=>'#000080','css'=>true,'zh'=>'藏青'],
    ['slug'=>'teal','name'=>'Teal','hex'=>'#008080','css'=>true,'zh'=>'水鸭青'],
    ['slug'=>'coral','name'=>'Coral','hex'=>'#FF7F50','css'=>true,'zh'=>'珊瑚色'],
    ['slug'=>'sage','name'=>'Sage','hex'=>'#8A9A5B','css'=>false,'zh'=>'鼠尾草绿'],
    ['slug'=>'terracotta','name'=>'Terracotta','hex'=>'#E2725B','css'=>false,'zh'=>'陶土色'],
    ['slug'=>'burgundy','name'=>'Burgundy','hex'=>'#800020','css'=>false,'zh'=>'勃艮第酒红'],
    ['slug'=>'gold','name'=>'Gold','hex'=>'#FFD700','css'=>true,'zh'=>'金色'],
    ['slug'=>'mustard','name'=>'Mustard','hex'=>'#FFDB58','css'=>false,'zh'=>'芥末黄'],
    ['slug'=>'olive','name'=>'Olive','hex'=>'#808000','css'=>true,'zh'=>'橄榄色'],
    ['slug'=>'crimson','name'=>'Crimson','hex'=>'#DC143C','css'=>true,'zh'=>'深红'],
    ['slug'=>'salmon','name'=>'Salmon','hex'=>'#FA8072','css'=>true,'zh'=>'鲑肉粉'],
    ['slug'=>'mauve','name'=>'Mauve','hex'=>'#E0B0FF','css'=>false,'zh'=>'木槿紫'],
    ['slug'=>'charcoal','name'=>'Charcoal','hex'=>'#36454F','css'=>false,'zh'=>'炭灰'],
    ['slug'=>'cream','name'=>'Cream','hex'=>'#FFFDD0','css'=>false,'zh'=>'奶油色'],
    ['slug'=>'royalblue','name'=>'Royal Blue','hex'=>'#4169E1','css'=>true,'zh'=>'皇家蓝'],
];
const GOES_DATA_DATE = '2026-12-20';

/** 按 HSL 色相确定性分族（hub 导航用；无彩单列）。 */
function goesHueGroup(string $hex): string
{
    $rgb = hex2rgb($hex);
    $hsl = rgb2hsl(...$rgb);
    if ((int) $hsl[1] < 12) { return 'Neutrals & grays'; }
    $h = (int) $hsl[0];
    foreach ([[15,'Reds'],[45,'Oranges'],[70,'Yellows'],[160,'Greens'],[200,'Cyans & teals'],[250,'Blues'],[290,'Purples'],[340,'Pinks & magentas'],[361,'Reds']] as [$max,$name]) {
        if ($h < $max) { return $name; }
    }
    return 'Reds';
}

/** 全量种子 = 15 curated + 45 由 store W3C 命名色确定性派生（hex 排序取前 45，去重 curated 已用值）。 */
function goesAllSeeds(): array
{
    static $cache = null;
    if ($cache !== null) { return $cache; }
    $cache = GOES_SEEDS;
    $used = array_column(GOES_SEEDS, 'hex');
    $st = store(); $rows = [];
    foreach ($st['colors'] as $c) {
        if (($c['is_w3c'] ?? '0') !== '1') { continue; }
        $raw = (string) $c['hex'];                      // store local 键为原样小写
        $hex = '#' . strtoupper($raw);
        $nm = (string) ($st['local'][$raw]['en'] ?? ($c['name'] ?? ''));
        if ($nm === '' || in_array($hex, $used, true)) { continue; }
        $rows[] = [$hex, $nm, $c];
    }
    usort($rows, fn($a, $b) => strcmp($a[0], $b[0]));   // 确定性：按 hex 排序
    foreach ($rows as [$hex, $nm]) {                     // C1 对齐：全部 140 W3C 命名色（去重 curated 后）入搭配页
        $slug = strtolower(preg_replace('/\s+/', '-', $nm));
        $cache[] = ['slug' => $slug, 'name' => ucwords(str_replace('-', ' ', $nm)), 'hex' => $hex, 'css' => true, 'zh' => ''];
    }
    return $cache;
}

/** hex → 站内色页 URL（store 里有名者才链，找不到返回 ''）。
 *  R2-W1-D 根治（12-23）：旧实现查 byHex（键＝小写 hex 的 tsv 行，无 local 字段）
 *  且 strtoupper 取键 → 恒 ''，guides/traditional-en/ctgw 三处内链一直静默空 href。
 *  正确表＝store()['local'][lowercase-hex][lang]；本族无名回退 en 名（URL 也落 en 页），仍无则 ''。 */
function colorPageFor(string $hex, string $lang = 'en'): string
{
    static $local = null;
    if ($local === null) { $local = store()['local'] ?? []; }
    $row = $local[strtolower(ltrim($hex, '#'))] ?? [];
    $name = (string)($row[$lang] ?? '');
    if ($name !== '') { return urlFor($lang, $name); }
    $name = (string)($row['en'] ?? '');
    return $name === '' ? '' : urlFor('en', $name);
}

/** paletteForHex 返回裸小写 hex；统一补 '#' 大写化用于展示/样式。 */
function hexpref(string $hx): string { return (isset($hx[0]) && $hx[0] === '#') ? strtoupper($hx) : '#' . strtoupper($hx); }

/** 就近 CSS 命名色（ΔE76 via Lab）。 */
function nearestCssColor(string $hex): array
{
    $st = store(); $best = null; $bestD = INF;
    $lab1 = rgb2lab(...hex2rgb($hex));
    foreach ($st['colors'] as $c) {
        if (($c['is_w3c'] ?? '0') !== '1') { continue; }
        $lab2 = rgb2lab(...hex2rgb('#' . $c['hex']));
        $d = sqrt(($lab1[0]-$lab2[0])**2 + ($lab1[1]-$lab2[1])**2 + ($lab1[2]-$lab2[2])**2);
        if ($d < $bestD) { $bestD = $d; $best = ['name'=>$c['local']['en'] ?? $c['hex'], 'hex'=>'#'.strtoupper($c['hex']), 'dE'=>round($d,1)]; }
    }
    return $best ?? ['name'=>'—','hex'=>'','dE'=>0];
}

function gwld(array $d): string
{
    return '<script type="application/ld+json">' . json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}

/** hub 分组名本地化（hue 组＝色相族名，zh 字段沿表）。 */
const GW_GROUPS_I18N = [
    'en' => ['Reds', 'Oranges', 'Yellows', 'Greens', 'Cyans & teals', 'Blues', 'Purples', 'Pinks & magentas', 'Neutrals & grays'],
    'de' => ['Rottöne', 'Orangetöne', 'Gelbtöne', 'Grüntöne', 'Cyan & Türkis', 'Blautöne', 'Violettöne', 'Pink & Magenta', 'Neutrale & Graus'],
    'es' => ['Rojos', 'Naranjas', 'Amarillos', 'Verdes', 'Cianes y turquesas', 'Azules', 'Morados', 'Rosas y magentas', 'Neutros y grises'],
    'fr' => ['Rouges', 'Oranges', 'Jaunes', 'Verts', 'Cyans et turquoises', 'Bleus', 'Violets', 'Roses et magentas', 'Neutres et gris'],
    'pt' => ['Vermelhos', 'Laranjas', 'Amarelos', 'Verdes', 'Cianos e turquesas', 'Azuis', 'Roxos', 'Rosas e magentas', 'Neutros e cinzas'],
    'ru' => ['Красные', 'Оранжевые', 'Жёлтые', 'Зелёные', 'Циан и бирюза', 'Синие', 'Фиолетовые', 'Розовые и пурпурные', 'Нейтральные и серые'],
    'it' => ['Rossi', 'Arancioni', 'Gialli', 'Verdi', 'Ciano e turchesi', 'Blu', 'Viola', 'Rosa e magenta', 'Neutri e grigi'],
    'kr' => ['빨강 계열', '주황 계열', '노랑 계열', '초록 계열', '시안·틸 계열', '파랑 계열', '보라 계열', '핑크·마젠타 계열', '중립·회색 계열'],
    'jp' => ['赤系', 'オレンジ系', '黄系', '緑系', 'シアン・ティール系', '青系', '紫系', 'ピンク・マゼンタ系', 'ニュートラル・グレー系'],
    'cn' => ['红色系', '橙色系', '黄色系', '绿色系', '青色与蓝绿', '蓝色系', '紫色系', '粉色与品红', '中性与灰色'],
    'tw' => ['紅色系', '橙色系', '黃色系', '綠色系', '青色與藍綠', '藍色系', '紫色系', '粉色與品紅', '中性與灰色'],
    'id' => ['Merah', 'Oranye', 'Kuning', 'Hijau', 'Sian dan teal', 'Biru', 'Ungu', 'Pink dan magenta', 'Netral dan abu'],
];

/** hub/页 全壳串 12 语。%s 位＝色名/HEX。 */
const GW_I18N = [
    'en' => ['hubTitle' => 'What Colors Go With Each Other — Computed Pairing Guides',
        'hubDesc' => 'For each popular color: its complementary, analogous, triadic and split schemes with exact HEX, WCAG and APCA contrast, color-blind ΔE separation, and downloadable palette. Every number computed, nothing invented.',
        'hubH1' => 'What colors go with it?',
        'hubLead' => 'Pick a color — get its full computed scheme set: complementary, analogous, triadic, split and monochromatic, every swatch carrying exact HEX/RGB/OKLCH, WCAG AA/AAA verdicts (with APCA Lc shown as a draft reference), and color-blind ΔE separation. Nothing here is hand-picked taste; it\'s reproducible math on our perceptual (OKLCH) engine, the same one our tools use.',
        'hubFoot' => 'Harmony math: OKLCH hue rotation with lightness hold (grays fall back to lightness ramps). Values retrieved/computed %s. Non-CSS bases (sage, terracotta, burgundy, mustard, mauve, charcoal, cream) are <em>common approximations</em> — different palettes define them slightly differently, and we say so on each page.',
        'cssTag' => 'CSS-standard value', 'approxTag' => 'common approx. value (no standard)'],
    'de' => ['hubTitle' => 'Welche Farben zusammenpassen — berechnete Kombinations-Guides',
        'hubDesc' => 'Für jede populäre Farbe: komplementäre, analoge, triadische und Split-Schemata mit exaktem HEX, WCAG- und APCA-Kontrast, Farbfehlsicht-Trennung (ΔE) und herunterladbarer Palette. Jede Zahl berechnet, nichts erfunden.',
        'hubH1' => 'Welche Farben passen dazu?',
        'hubLead' => 'Wähle eine Farbe — erhalte ihr komplettes berechnetes Schema-Set: komplementär, analog, triadisch, gesplittet und monochrom. Jeder Farbfleck trägt exaktes HEX/RGB/OKLCH, WCAG-AA/AAA-Urteil (APCA Lc als Entwurfsreferenz) und ΔE-Abstand für Farbfehlsicht. Hier ist nichts handverlesener Geschmack — es ist reproduzierbare Mathematik auf unserem wahmehmungsgleichen OKLCH-Engine.',
        'hubFoot' => 'Harmonie-Mathematik: OKLCH-Hue-Rotation bei gehaltener Helligkeit (Graus fallen auf Helligkeitsrampen zurück). Werte abgerufen/berechnet %s. Nicht-CSS-Grundlagen (sage, terracotta, burgundy, mustard, mauve, charcoal, cream) sind <em>gängige Näherungen</em> — verschiedene Paletten definieren sie leicht anders, und jede Seite sagt das.',
        'cssTag' => 'CSS-Normwert', 'approxTag' => 'gängige Näherung (ohne Norm)'],
    'es' => ['hubTitle' => 'Qué colores combinan — guías de combinación calculadas',
        'hubDesc' => 'Para cada color popular: esquemas complementario, análogo, triádico y split con HEX exacto, contraste WCAG y APCA, separación ΔE para daltonismo y paleta descargable. Cada número calculado, nada inventado.',
        'hubH1' => '¿Qué colores combinan?',
        'hubLead' => 'Elige un color — obtén su juego completo de esquemas calculados: complementario, análogo, triádico, split y monocromático. Cada muestra lleva HEX/RGB/OKLCH exactos, veredicto WCAG AA/AAA (con APCA Lc como referencia de borrador) y separación ΔE para daltonismo. Nada aquí es gusto a mano: es matemática reproducible sobre nuestro motor OKLCH, el mismo de nuestras herramientas.',
        'hubFoot' => 'Matemática de armonía: rotación de tono en OKLCH manteniendo la luz (los grises caen a rampas de luz). Valores recuperados/calculados %s. Las bases no-CSS (sage, terracotta, burgundy, mustard, mauve, charcoal, cream) son <em>aproximaciones comunes</em> — distintas paletas las definen algo diferente, y cada página lo dice.',
        'cssTag' => 'valor estándar CSS', 'approxTag' => 'aproximación común (sin estándar)'],
    'fr' => ['hubTitle' => 'Quelles couleurs s’accordent — guides d’association calculés',
        'hubDesc' => 'Pour chaque couleur populaire : schémas complémentaires, analogues, triadiques et split avec HEX exact, contraste WCAG et APCA, séparation ΔE pour le daltonisme et palette téléchargeable. Chaque nombre est calculé, rien n’est inventé.',
        'hubH1' => 'Quelles couleurs vont avec ?',
        'hubLead' => 'Choisissez une couleur — obtenez son jeu complet de schémas calculés : complémentaire, analogue, triadique, split et monochrome. Chaque pastille porte son HEX/RGB/OKLCH exact, son verdict WCAG AA/AAA (APCA Lc en référence de brouillon) et sa séparation ΔE pour le daltonisme. Rien ici n’est du goût à la main : c’est des maths reproductibles sur notre moteur OKLCH, celui de nos outils.',
        'hubFoot' => 'Maths d’harmonie : rotation de teinte en OKLCH à luminance tenue (les gris retombent sur des rampes de luminance). Valeurs récupérées/calculées %s. Les bases non-CSS (sage, terracotta, burgundy, mustard, mauve, charcoal, cream) sont des <em>approximations courantes</em> — différentes palettes les définissent un peu autrement, et chaque page le dit.',
        'cssTag' => 'valeur norme CSS', 'approxTag' => 'approximation courante (sans norme)'],
    'pt' => ['hubTitle' => 'Que cores combinam — guias de combinação calculados',
        'hubDesc' => 'Para cada cor popular: esquemas complementares, análogos, triádicos e split com HEX exato, contraste WCAG e APCA, separação ΔE para daltonismo e paleta baixável. Cada número calculado, nada inventado.',
        'hubH1' => 'Que cores combinam com ela?',
        'hubLead' => 'Escolha uma cor — receba o conjunto completo de esquemas calculados: complementar, análogo, tríade, split e monocromático. Cada amostra traz HEX/RGB/OKLCH exatos, veredito WCAG AA/AAA (APCA Lc como referência de rascunho) e separação ΔE para daltonismo. Nada aqui é gosto à mão: é matemática reproduzível no nosso motor OKLCH, o mesmo das nossas ferramentas.',
        'hubFoot' => 'Matemática de harmonia: rotação de matiz em OKLCH com luz mantida (cinzas caem em rampas de luz). Valores obtidos/calculados %s. Bases não-CSS (sage, terracotta, burgundy, mustard, mauve, charcoal, cream) são <em>aproximações comuns</em> — paletas diferentes as definem um pouco distinto, e cada página diz isso.',
        'cssTag' => 'valor padrão CSS', 'approxTag' => 'aproximação comum (sem padrão)'],
    'ru' => ['hubTitle' => 'Какие цвета сочетаются — расчётные гиды по парам',
        'hubDesc' => 'Для каждого популярного цвета: комплементарная, аналоговая, триадная и сплит-схемы с точным HEX, контрастом WCAG и APCA, разделением ΔE для ЦС и палитрой на скачивание. Все числа посчитаны, ничего не выдумано.',
        'hubH1' => 'Что сочетается с этим цветом?',
        'hubLead' => 'Выберите цвет — получите полный расчётный набор схем: комплементарную, аналоговую, триаду, сплит и монохрому. Каждая плашка несёт точные HEX/RGB/OKLCH, вердикт WCAG AA/AAA (APCA Lc как справочная метрика черновика) и разделение ΔE при цветовой слепоте. Здесь нет ручного вкуса — это воспроизводимая математика на нашем перцептивном движке OKLCH, том же, что в инструментах.',
        'hubFoot' => 'Математика гармонии: поворот тона в OKLCH при удержании светлоты (серые уходят в светлотные лесенки). Значения получены/посчитаны %s. Некорневые CSS основы (sage, terracotta, burgundy, mustard, mauve, charcoal, cream) — <em>расхожие приближения</em>: разные палитры определяют их чуть иначе, и каждая страница об этом говорит.',
        'cssTag' => 'значение из нормы CSS', 'approxTag' => 'расхожее приближение (без нормы)'],
    'it' => ['hubTitle' => 'Quali colori stanno insieme — guide di abbinamento calcolate',
        'hubDesc' => 'Per ogni colore popolare: schemi complementari, analoghi, triadici e split con HEX esatto, contrasto WCAG e APCA, separazione ΔE daltonismo e palette scaricabile. Ogni numero è calcolato, nulla inventato.',
        'hubH1' => 'Quali colori stanno con questo?',
        'hubLead' => 'Scegli un colore — ottieni il set completo di schemi calcolati: complementare, analogo, triade, split e monocromo. Ogni campione porta HEX/RGB/OKLCH esatti, verdetto WCAG AA/AAA (APCA Lc come riferimento di bozza) e separazione ΔE per il daltonismo. Niente qui è gusto a mano: è matematica riproducibile sul nostro motore OKLCH, lo stesso degli strumenti.',
        'hubFoot' => 'Matematica d’armonia: rotazione di tinta in OKLCH a luce costante (i grigi ricadono su rampe di luce). Valori recuperati/calcolati %s. Le basi non-CSS (sage, terracotta, burgundy, mustard, mauve, charcoal, cream) sono <em>approssimazioni comuni</em> — palette diverse le definiscono leggermente in modo diverso, e ogni pagina lo dichiara.',
        'cssTag' => 'valore standard CSS', 'approxTag' => 'approssimazione comune (senza standard)'],
    'kr' => ['hubTitle' => '어떤 색이 어울릴까 — 계산 기반 색상 궁합 가이드',
        'hubDesc' => '인기 색마다 보색·유사색·삼각·스플릿 조합을 정확한 HEX, WCAG·APCA 대비, 색각 ΔE 분리, 내려받는 팔레트로 보여드려요. 모든 숫자는 계산값, 지어낸 것 없습니다.',
        'hubH1' => '어떤 색이 어울리나요?',
        'hubLead' => '색을 고르세요 — 계산된 조합 세트가 통째로 나옵니다: 보색, 유사색, 삼각, 스플릿, 단색. 모든 견본에 정확한 HEX/RGB/OKLCH, WCAG AA/AAA 판정(초안 지표 APCA Lc 참고), 색각 ΔE 분리가 붙어요. 손으로 고른 취향이 아니라, 도구와 같은 OKLCH 지각 엔진 위의 재현 가능한 수학입니다.',
        'hubFoot' => '하모니 수학: 명도를 지키는 OKLCH 색상 회전(회색은 명도 램프로 대체). 값 수집/계산 %s. 비-CSS 기준(sage, terracotta, burgundy, mustard, mauve, charcoal, cream)은 <em>흔한 근사값</em>입니다 — 팔레트마다 조금씩 다르게 정의하고, 각 페이지에 그렇게 적습니다.',
        'cssTag' => 'CSS 표준값', 'approxTag' => '흔한 근사(표준 없음)'],
    'jp' => ['hubTitle' => 'どの色が合う？ — 計算による配色ペアリングガイド',
        'hubDesc' => '人気の色ごとに補色・類似色・トライアド・スプリッドの計算結果を正確な HEX、WCAG・APCA 対比、色覚 ΔE 分離、ダウンロード可能なパレットで提示。数字はすべて計算値で、捏造なし。',
        'hubH1' => 'どんな色と合う？',
        'hubLead' => '色を選ぶと、計算済みスキーム一式が勢ぞろい — 補色、類似色、トライアド、スプリッド、モノクローム。各スウォッチに正確な HEX/RGB/OKLCH、WCAG AA/AAA 判定（APCA Lc は下書き指標として参考表示）、色覚 ΔE 分離を表示します。手の込んだ好みの羅列ではなく、ツールと同じ知覚均一 OKLCH エンジン上の再現可能な数学です。',
        'hubFoot' => '調和の数学：明度を保ったまま OKLCH の色相を回転（灰色は明度ランプにフォールバック）。値の取得・計算 %s。非 CSS 起点（sage、terracotta、burgundy、mustard、mauve、charcoal、cream）は<em>慣用近似</em>です — パレットごとに定義が少し異なり、各ページでもそう告げています。',
        'cssTag' => 'CSS 標準値', 'approxTag' => '慣用近似（規格なし）'],
    'cn' => ['hubTitle' => '什么颜色和它搭 — 计算生成的配色指南',
        'hubDesc' => '每个流行颜色都附互补、类似、三角与分裂互补方案：精确 HEX、WCAG 与 APCA 对比度、色觉 ΔE 分离距离，以及可下载色板。所有数字均为计算值，绝无编造。',
        'hubH1' => '什么颜色和它搭？',
        'hubLead' => '挑一个颜色 — 立即得到整套计算方案：互补、类似、三角、分裂互补与单色系。每个色块自带精确 HEX/RGB/OKLCH、WCAG AA/AAA 判定（APCA Lc 作草案指标参考）与色觉 ΔE 分离度。这里没有手工挑选的品味，只有与我们工具同一套感知均匀 OKLCH 引擎上可复算的数学。',
        'hubFoot' => '和谐数学：OKLCH 色相旋转、明度保持（灰色退化为明度梯度）。数值采集/计算于 %s。非 CSS 基准色（sage、terracotta、burgundy、mustard、mauve、charcoal、cream）属<em>通行近似</em> —— 不同色卡定义略有出入，每页都如此声明。',
        'cssTag' => 'CSS 标准值', 'approxTag' => '通行近似（无标准）'],
    'tw' => ['hubTitle' => '什麼顏色和它搭 — 計算生成的配色指南',
        'hubDesc' => '每個流行顏色都附互補、類似、三角與分裂互補方案：精確 HEX、WCAG 與 APCA 對比、色覺 ΔE 分離距離，以及可下載色板。所有數字均為計算值，絕無編造。',
        'hubH1' => '什麼顏色和它搭？',
        'hubLead' => '挑一個顏色 — 立即得到整套計算方案：互補、類似、三角、分裂互補與單色系。每個色塊自帶精確 HEX/RGB/OKLCH、WCAG AA/AAA 判定（APCA Lc 作草案指標參考）與色覺 ΔE 分離度。這裡沒有手工挑選的品味，只有與我們工具同一套感知均勻 OKLCH 引擎上可複算的數學。',
        'hubFoot' => '和諧數學：OKLCH 色相旋轉、明度保持（灰色退化為明度梯度）。數值採集/計算於 %s。非 CSS 基準色（sage、terracotta、burgundy、mustard、mauve、charcoal、cream）屬<em>通行近似</em> —— 不同色卡定義略有出入，每頁都如此宣告。',
        'cssTag' => 'CSS 標準值', 'approxTag' => '通行近似（無標準）'],
    'id' => ['hubTitle' => 'Warna apa cocok dengan apa — panduan padanan terhitung',
        'hubDesc' => 'Untuk tiap warna populer: skema komplementer, analog, triadik dan split dengan HEX persis, kontras WCAG dan APCA, pemisahan ΔE buta warna, dan palet yang bisa diunduh. Semua angka dihitung, tidak ada yang dikarang.',
        'hubH1' => 'Warna apa yang cocok?',
        'hubLead' => 'Pilih sebuah warna — dapatkan seluruh set skema terhitung: komplementer, analog, triad, split, dan monokrom. Tiap sampel membawa HEX/RGB/OKLCH persis, vonis WCAG AA/AAA (APCA Lc tampil sebagai referensi metrik draf), dan pemisahan ΔE buta warna. Tak ada cita rasa hasil pilih tangan di sini; ini matematika terkalkulasi ulang di mesin OKLCH perseptual kami, mesin yang sama dengan alat-alat kami.',
        'hubFoot' => 'Matematika harmoni: rotasi rona OKLCH dengan terang ditahan (kelabu jatuh ke tangga terang). Nilai diambil/dihitung %s. Basis non-CSS (sage, terracotta, burgundy, mustard, mauve, charcoal, cream) ialah <em>pendekatan lazim</em> — palet berbeda mendefinisikannya sedikit berlainan, dan tiap halaman mengatakannya.',
        'cssTag' => 'nilai standar CSS', 'approxTag' => 'pendekatan lazim (tanpa standar)'],
];

function renderGoesWithHub(string $lang = 'en'): string
{
    $L = isset(GW_I18N[$lang]) ? GW_I18N[$lang] : GW_I18N['en'];
    $lang = isset(GW_I18N[$lang]) ? $lang : 'en';
    $url = SITE_ORIGIN . '/colors-that-go-with/';
    $title = $L['hubTitle'];
    $desc = $L['hubDesc'];
    $gT = GW_GROUPS_I18N[$lang] ?? GW_GROUPS_I18N['en'];
    $gMap = ['Reds' => 0, 'Oranges' => 1, 'Yellows' => 2, 'Greens' => 3, 'Cyans & teals' => 4, 'Blues' => 5, 'Purples' => 6, 'Pinks & magentas' => 7, 'Neutrals & grays' => 8];
    $cards = '';
    $groups = [];
    foreach (goesAllSeeds() as $s) {
        $groups[goesHueGroup($s['hex'])][] = $s;
    }
    foreach ($groups as $gname => $list) {
        $gDisp = $gMap[$gname] !== null ? $gT[$gMap[$gname]] : $gname;
        $cards .= '<h2 class="gw-g">' . h($gDisp) . ' <small>(' . count($list) . ')</small></h2>';
        foreach ($list as $s) {
            $p = paletteForHex($s['hex']);
            $strip = '<span class="gw-strip"><span style="background:' . $s['hex'] . '"></span><span style="background:' . hexpref($p['complementary'][1]) . '"></span><span style="background:' . hexpref($p['analogous'][0]) . '"></span><span style="background:' . hexpref($p['analogous'][4]) . '"></span></span>';
            // R2-W1-D：可解色直链色页（省一次 301 跳）；store 无名 7 色仍链子页
            $cardHref = colorPageFor((string) $s['hex'], $lang);
            if ($cardHref === '') { $cardHref = '/colors-that-go-with/' . $s['slug'] . '/'; }
            $cards .= '<a class="gw-card" href="' . h($cardHref) . '"><strong>' . h($s['name']) . ' ' . h($s['hex']) . '</strong> · ' . ($s['css'] ? h($L['cssTag']) : h($L['approxTag'])) . '<br>' . $strip . '</a>';
        }
    }
    $body = "\n<style>
.gw-card{display:block;border:1px solid #e2e2e2;border-radius:10px;padding:12px;margin:0 0 10px;text-decoration:none;color:inherit}
.gw-g{margin:22px 0 8px;font-size:1.05rem;border-bottom:1px solid #eee;padding-bottom:4px}.gw-g small{color:#888;font-weight:400}
.gw-strip{display:flex;height:26px;margin-top:6px;border-radius:6px;overflow:hidden}.gw-strip span{flex:1}
</style>\n<main id=\"main\" class=\"wrap\">\n"
        . '<h1>' . h($L['hubH1']) . '</h1>'
        . '<p class="lead">' . $L['hubLead'] . '</p>'
        . $cards
        . '<p style="font-size:.85rem">' . sprintf($L['hubFoot'], GOES_DATA_DATE) . '</p>'
        . "\n</main>\n";
    $schema = ['@context'=>'https://schema.org','@type'=>'CollectionPage','name'=>$title,'url'=>$url,'description'=>$desc,'dateModified'=>GOES_DATA_DATE];
    $href = '<link rel="alternate" hreflang="en" href="' . h(SITE_ORIGIN . '/colors-that-go-with/') . '">' . "\n";
    foreach (array_intersect(BAKE_KEEP, array_keys(GW_I18N)) as $hl) {
        $href .= '<link rel="alternate" hreflang="' . h(HTML_LANG[$hl]) . '" href="' . h(SITE_ORIGIN . ($hl === 'en' ? '/' : '/' . $hl . '/') . 'colors-that-go-with/') . '">' . "\n";
    }
    $href .= '<link rel="alternate" hreflang="x-default" href="' . h(SITE_ORIGIN . '/colors-that-go-with/') . '">';
    $o  = htmlHead($lang, $title, $desc, $url, $href, gwld($schema));
    $o .= '<body data-slug="goes-with-hub">' . "\n" . siteHeader($lang, '') . $body . '</body>' . "\n" . siteFooter($lang) . "\n</html>\n";
    return $o;
}

function renderGoesWithPage(string $slug): string
{
    $seed = null;
    foreach (goesAllSeeds() as $s) { if ($s['slug'] === $slug) { $seed = $s; break; } }
    if (!$seed) { return ''; }
    $hex = $seed['hex'];
    $rgb = hex2rgb($hex);
    $hsl = rgb2hsl(...$rgb); $hsv = rgb2hsv(...$rgb); $cmyk = rgb2cmyk(...$rgb);
    $lab = rgb2lab(...$rgb); $ok = rgb2oklch(...$rgb);
    $pal = paletteForHex($hex);
    $near = nearestCssColor($hex);
    $cw = contrastRatio($hex, '#FFFFFF'); $cb = contrastRatio($hex, '#000000');
    $lcW = apca_contrast($hex, '#FFFFFF'); $lcB = apca_contrast($hex, '#000000');

    // —— 字段完备性门槛（料11①: 缺 和谐/矩阵/ΔE/内链 任一 = 不出页）——
    $groups = ['Complementary' => array_map('hexpref', $pal['complementary']), 'Analogous' => array_map('hexpref', $pal['analogous']),
               'Split-complementary' => array_map('hexpref', $pal['split']), 'Triadic' => array_map('hexpref', $pal['triadic']), 'Monochromatic' => array_map('hexpref', $pal['monochromatic'])];
    if (!$pal['analogous'] || !$pal['complementary'] || $near['name'] === '—') { return ''; }
    $cvdTypes = ['protanopia', 'deuteranopia', 'tritanopia'];
    $keyNeighbors = array_slice(array_merge([hexpref($pal['complementary'][1])], array_map('hexpref', array_slice($pal['analogous'], 0, 2))), 0, 3);
    $cvdT = '';
    foreach ($keyNeighbors as $nb) {
        $row = "<tr><th>" . h($hex . ' × ' . $nb) . '</th>';
        foreach ($cvdTypes as $t) { $de = cvd_deltaE($hex, $nb, $t); $row .= '<td class="' . ($de < 12 ? 'gf' : 'g2') . '">' . round($de, 1) . ($de < 12 ? ' ⚠' : ' ✓') . '</td>'; }
        $cvdT .= $row . '</tr>';
    }
    if ($cvdT === '') { return ''; }

    $url = SITE_ORIGIN . '/colors-that-go-with/' . $slug . '/';
    $title = 'What colors go with ' . $seed['name'] . ' (' . $hex . ')? — Schemes, HEX & contrast';
    $desc = 'Computed pairings for ' . $seed['name'] . ' ' . $hex . ': complementary, analogous, triadic and split schemes with exact HEX, WCAG AA/AAA contrast, APCA (draft) and color-blind ΔE tables, plus CSS/Tailwind/JSON export.';

    $chipTable = '';
    foreach ($groups as $gname => $list) {
        if (!$list) { continue; }
        $cells = '';
        foreach ($list as $hx) {
            $r1 = contrastRatio($hx, '#FFFFFF'); $r2 = contrastRatio($hx, '#000000');
            $best = max($r1, $r2);
            $link = colorPageFor($hx);
            $hxL = h($hx);
            $label = $link !== '' ? '<a href="' . h($link) . '">' . $hxL . '</a>' : $hxL;
            $cells .= '<div class="gw-sw" style="background:' . $hx . ';color:#' . bestTextOn($hx) . '"><b>' . $label . '</b><small>vs⬜ ' . round($r1, 2) . ' · vs⬛ ' . round($r2, 2) . ($best >= 4.5 ? ' · AA ✓' : ($best >= 3 ? ' · AA-large' : ' · low')) . '</small></div>';
        }
        $chipTable .= '<h3>' . h($gname) . '</h3><div class="gw-row">' . $cells . '</div>';
    }
    if ($chipTable === '') { return ''; }

    $cssVars = ":root {\n" . implode("\n", array_map(fn($hx, $i) => '  --' . $slug . '-' . ($i + 1) . ': ' . hexpref($hx) . ';', $pal['analogous'], array_keys($pal['analogous']))) . "\n}";
    $json = json_encode(['base'=>$hex,'name'=>$seed['name'],'cssStandard'=>$seed['css'],'oklch'=>[round($ok[0],4),round($ok[1],4),round($ok[2],2)],
        'harmony'=>$groups,'contrast'=>['white'=>round($cw,2),'black'=>round($cb,2),'apcaLc'=>['white'=>round($lcW,1),'black'=>round($lcB,1)]],
        'nearestCss'=>$near,'computed'=>GOES_DATA_DATE], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

    // M421（P0-A②）：en-only 面，色名中文别名括号＝装饰性 CJK（英文名已在）→摘除；中文别名为真实语言数据，cn 面另出。
    $anchor = $seed['css']
        ? '<strong>' . h($seed['name']) . '</strong> <code>' . $hex . '</code> is a fixed CSS/HTML color keyword — its exact value is standardized by the W3C Color Module (public, citable). '
        : '<strong>' . h($seed['name']) . '</strong> <code>' . $hex . '</code> is a <em>common approximation</em>: the name is widely used but no standard binds its value (design systems vary by a few ΔE). No classical source is claimed. ';

    $others = '';
    $nOther = 0;
    // G3 R1d（12-24 桶二④）：139 子页按 R2-W1-D 设计 301 到本色页（只存在于 bulk/conf，dist 无实物）——
    // 内链再指中转 URL＝多一跳且被离线审计计为死链。改直链终态：有本色页指本色页，无则指自身带斜杠形。
    $gwFinal = static function (array $o): string {
        $tgt = function_exists('colorPageFor') ? colorPageFor((string) $o['hex'], 'en') : '';
        return $tgt !== '' ? $tgt : '/colors-that-go-with/' . $o['slug'] . '/';
    };
    foreach (goesAllSeeds() as $o) {
        if ($o['slug'] === $slug) { continue; }
        $others .= '<a href="' . h($gwFinal($o)) . '">' . h($o['name']) . '</a> · ';
        if (++$nOther >= 12) { $others .= '<a href="' . h('/colors-that-go-with/') . '">…all pairing guides</a>'; break; }
    }

    $body = "\n<style>
.gw-row{display:flex;gap:8px;flex-wrap:wrap;margin:8px 0 18px}
.gw-sw{min-width:120px;border-radius:10px;padding:10px;color:#fff;text-shadow:0 1px 3px #000a;font:12px ui-monospace,monospace;border:1px solid #0002}
.gw-sw a{color:inherit}
.gw-mx{border-collapse:collapse;margin:10px 0;font-size:13px}
.gw-mx th,.gw-mx td{border:1px solid #ddd;padding:6px 10px;text-align:center}
.g2{background:#eaf7ee}.gf{background:#fde0e0}
.gw-code{width:100%;font-family:ui-monospace,monospace;font-size:12px;background:#0f1115;color:#cfe8d6;border-radius:8px;padding:10px;overflow:auto}
.gw-note{background:#fff3cd;border:1px solid #ffe08a;color:#7a5b00;border-radius:8px;padding:10px;margin:10px 0;font-size:.9rem}
</style>\n<main id=\"main\" class=\"wrap\">\n"
        . '<p style="font-size:.85rem"><a href="' . h('/colors-that-go-with/') . '">← All pairing pages</a></p>'
        . '<h1>What colors go with ' . h($seed['name']) . ' (' . $hex . ')?</h1>'
        . '<p class="lead">' . $anchor . 'Every scheme below is computed in OKLCH (perceptually uniform) — the same engine as our <a href="/analogous/">generator</a> and color pages — and each swatch shows its live contrast verdict against white and black.</p>'
        . '<h2>' . h($seed['name']) . ' color math</h2>'
        . '<table class="gw-mx"><tr><th>HEX</th><th>RGB</th><th>HSL</th><th>HSV</th><th>CMYK</th><th>CIELAB</th><th>OKLCH</th></tr><tr><td><span class="dot" style="background:' . $hex . '"></span>' . $hex . '</td><td>' . $rgb[0] . ' ' . $rgb[1] . ' ' . $rgb[2] . '</td><td>' . $hsl[0] . '°, ' . $hsl[1] . '%, ' . $hsl[2] . '%</td><td>' . $hsv[0] . '°, ' . $hsv[1] . '%, ' . $hsv[2] . '%</td><td>' . $cmyk[0] . ' / ' . $cmyk[1] . ' / ' . $cmyk[2] . ' / ' . $cmyk[3] . '</td><td>' . round($lab[0],1) . ' ' . round($lab[1],1) . ' ' . round($lab[2],1) . '</td><td>' . round($ok[0],3) . ' / ' . round($ok[1],3) . ' / ' . round($ok[2],1) . '°</td></tr></table>'
        . '<h2>On white vs on black (WCAG 2.2 + APCA draft)</h2>'
        . '<table class="gw-mx"><tr><th></th><th>vs #FFFFFF</th><th>vs #000000</th></tr>'
        . '<tr><th>contrast ratio</th><td>' . round($cw,2) . ' (' . h(wcagLevel($cw)) . ')</td><td>' . round($cb,2) . ' (' . h(wcagLevel($cb)) . ')</td></tr>'
        . '<tr><th>APCA Lc <small>(draft metric, reference only — not the EAA/EN&nbsp;301&nbsp;549 basis)</small></th><td>' . round($lcW,1) . ' · ' . h(apca_grade($lcW)) . '</td><td>' . round($lcB,1) . ' · ' . h(apca_grade($lcB)) . '</td></tr></table>'
        . '<h2>Schemes (every hex computed)</h2>' . $chipTable
        . '<h2>Color-blind separation (CIELAB ΔE)</h2>'
        . '<table class="gw-mx"><tr><th>pair</th><th>protanopia</th><th>deuteranopia</th><th>tritanopia</th></tr>' . $cvdT . '</table>'
        . '<p style="font-size:.85rem">ΔE under 12 in a column = easy to confuse for that vision type (⚠). Matrices: Machado et al. 2009.</p>'
        . '<div class="gw-note"><strong>Nearest standard color:</strong> ' . h($near['name']) . ' ' . h($near['hex']) . ' (CIE76 ΔE ≈ ' . $near['dE'] . '). ' . ($seed['css'] ? 'This color <em>is</em> the standard — no Pantone/RAL equivalence is claimed (cloth/trademark specs are multi-valued; see our <a href="/flags/#us">flag-color analysis</a>).' : 'The exact CSS name does not exist for this word; treat named matches as approximations.') . '</div>'
        . '<h2>Export</h2><button class="btn" id="gw-save" type="button" data-keep style="margin:0 0 8px">Save palette</button><pre class="gw-code">' . h($cssVars) . '</pre><pre class="gw-code" style="max-height:220px;overflow:auto">' . h($json) . '</pre>'
        . '<script>window.KEEP_SOURCE=function(){return {name:' . json_encode($seed['name'] . ' schemes') . ',hexes:' . json_encode(array_values(array_map('hexpref', $pal['analogous']))) . '};};</script>'
        . '<script src="/assets/keep.js?v=' . ASSET_VERSION . '"></script>'
        . '<p style="font-size:.85rem">Want to test your own pair? <a href="' . h('/contrast/') . '">Contrast checker</a> · <a href="' . h('/accessibility-checker/') . '">Full palette audit</a> · <a href="' . h('/safe-analogous/') . '">Accessible analogous generator</a></p>'
        . '<h2>Other pairing guides</h2><p>' . rtrim($others, ' · ') . '</p>'
        . '<p style="font-size:.85rem;color:#777">All numbers are deterministic computations (data date ' . GOES_DATA_DATE . '); re-run the build to reproduce. Prose is subject to native review before localization ships.</p>'
        . "\n</main>\n";

    $schema = ['@context'=>'https://schema.org','@type'=>'Article','headline'=>$title,'url'=>$url,'description'=>$desc,
        'dateModified'=>GOES_DATA_DATE,'about'=>['@type'=>'ColorSwatch','color'=>$hex],'mention'=>array_map(fn($hx)=>['@type'=>'ColorSwatch','color'=>$hx], $pal['complementary'])];
    $href = '<link rel="alternate" hreflang="en" href="' . h($url) . '">' . "\n" . '<link rel="alternate" hreflang="x-default" href="' . h($url) . '">';
    $o  = htmlHead('en', $title, $desc, $url, $href, gwld($schema) . breadcrumbJsonLd('en', $seed['name'] . ' pairings', $url, ['name' => 'Color pairing guides', 'url' => SITE_ORIGIN . '/colors-that-go-with/']));
    $o .= '<body data-slug="goes-with-' . h($slug) . '">' . "\n" . siteHeader('en', '') . $body . '</body>' . "\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

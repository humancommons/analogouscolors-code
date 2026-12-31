<?php
/**
 * 纯函数渲染器。
 * 铁律：不读 $_GET / $_SERVER / 数据库 / 时间 / 随机数，不 echo，
 *       只接收上下文、返回 HTML 字符串。动态期与静态构建期共用同一份。
 */

require_once __DIR__ . '/lib/color.php';
require_once __DIR__ . '/geo_md.php'; // 卡3 #82：伴生 .md（head alternate＋构建期产出）
require_once __DIR__ . '/badge.php';   // 卡5 #85：README 徽章双轨（轨A 页内／轨B 构建期文件）
require_once __DIR__ . '/config_truth.php'; // 丙案v2：BAKE_KEEP 留面单源（hreflang/语言面板/互指链收缩闸）
require_once __DIR__ . '/tracker.php';      // 全站唯一第三方出口件（总管设计批 12-23；ads.php 只留 manual 管线）
require_once __DIR__ . '/imgpick_mount.php';
require_once __DIR__ . '/lib/apca.php';
require_once __DIR__ . '/lib/cvd.php';
require_once __DIR__ . '/lib/markdown.php';
require_once __DIR__ . '/i18n_gap.php';

const SITE_ORIGIN = 'https://www.analogouscolors.com';
// 打磨包①：Cloudflare Web Analytics token（免 cookie/免费；老板 dashboard 建站后填入即全站生效，空＝不注入死脚本）
const CF_BEACON_TOKEN = '';
// 打磨包④：有专属 OG 图的频道面（assets/og/chan/{slug}.png，build 前脚本生成）
const CHAN_OG_SET = ['analogous','contrast','color-scale','color-name-finder','color-converter','bulk-converter','image-color-picker','my-palettes','safe-analogous','color-blindness','accessibility-checker','cvd-viewer','color-blindness-test','audit-report','eaa-guide','accessibility-statement','colors','cmyk','downloads','data','color-names','flags','guides','color-meanings','colors-that-go-with','better','color-odds','ral-classic','traditional-colors','concept','about'];
const ADS_CLIENT  = 'ca-pub-4993568282518218'; // 现役全站 client id（老板 12-23 21:4x 亲批全站开广告；线上老站同件同 id 实测在用）五
const ASSET_VERSION = '20261229-W8'; // W8 metadata batch（assets 本体未动，bump＝部后对身凭据，每批必 bump 制式）
// 卡3④：schema dateModified 站级基准日（内容再改随批更新；FAQ/Article 注入点见 tools/stamp_faq_schemamod.php）
const SCHEMA_BUILD_DATE = '2026-12-24';

/**
 * 站点启用语言 —— 想停用某国语言，只改这一行：
 * 页面生成、hreflang、sitemap、首页、导航、301 规则全部自动跟随，
 * 被停用语言的已收录 URL 由 build.php 生成 301 指向英文对应页，不会变死链。
 */
const LANGS = [
    'en', 'es', 'de', 'fr', 'cn', 'tw', 'jp', 'kr', 'pt', 'ru', 'it', 'id',
    'nl', 'pl', 'tr', 'cs', 'ar', 'hi', 'vi', 'fa', 'uk', 'th', 'bn', 'ms',
];

/**
 * 退役语言：填进来的语言不再生成页面，但其已收录 URL 会由 build.php
 * 自动生成 301 指向英文对应页，不会变死链。默认全部启用。
 */
const RETIRED_LANGS = [];

/**
 * 质检②（2026-12-20 红线审计）：**深译达标** locale 名单。按实测 UI 词典深译率≥70%
 * 且本地色名充分（阈值来自 measure：浅译 12 语仅 ~16%，会吃英文回退正文）。
 * 浅 locale 一律 noindex,follow + 不入 sitemap + 不进 hreflang/切换器（doorway 红线），
 * 页面保留可访问，待 name 的本地化文案包补齐核心页正文后**加进本表即放开**。
 */
const DEEP_LANGS = ['en','es','de','fr','cn','tw','jp','kr','pt','ru','it','id'];
function isDeepLang(string $lang): bool { return in_array($lang, DEEP_LANGS, true); }

/**
 * 质检 hygiene（老板拍板）：历史机翻错拼残页（如 es/de/fr 主名仍是 auqamarin/darkvoilet）。
 * 口径：能确定的拼写已在 build 做 301 收编（en 侧）；**残页上线批次统一 noindex、不进 sitemap、不进 hreflang**，
 * 待 name 逐词终审给出地道拼写后再改回。归一化比较（去空格/连字符，小写）。
 */
const TYPO_SLUGS = ['auqamarin', 'darkvoilet', 'cornislk'];
function isTypoColorName(string $name): bool
{
    return in_array(preg_replace('/[^a-z0-9]/u', '', strtolower($name)) ?? '', TYPO_SLUGS, true);
}

/**
 * 料7 成品草稿 locale：术语/法规锚点一手核实、可直接上线，但**母语终审尚未完成**（清单 D.1）。
 * deploy 前该项必须转 PASS（cf/DEPLOY.md 检查单），不得当已终审对外宣称。
 */
const PENDING_NATIVE_REVIEW = ['de', 'es', 'fr', 'pt', 'jp', 'cn', 'tw']; // 料7+料8+料9 批次，终审未过不得宣称

const HTML_LANG = [
    'en' => 'en', 'es' => 'es', 'de' => 'de', 'fr' => 'fr',
    'cn' => 'zh-CN', 'tw' => 'zh-TW', 'jp' => 'ja', 'kr' => 'ko',
    'pt' => 'pt-BR', 'ru' => 'ru', 'it' => 'it', 'id' => 'id', // 料8：站点 pt 内容=巴葡词形 → hreflang/lang 标 pt-BR
    'nl' => 'nl', 'pl' => 'pl', 'tr' => 'tr', 'cs' => 'cs',
    'ar' => 'ar', 'hi' => 'hi', 'vi' => 'vi', 'fa' => 'fa',
    'uk' => 'uk', 'th' => 'th', 'bn' => 'bn', 'ms' => 'ms',
];

/** hreflang/lang 属性值（工具页字典 key → 规范语言码，如 pt→pt-BR）。 */
/** C-17 钉名簇放行表读取（database/pinned-slots.tsv）：hex|lang → rep 页名。 */
function hreflangPinnedRep(string $hex, string $lang, string $name): bool
{
    static $pin = null;
    if ($pin === null) {
        $pin = [];
        $f = dirname(__DIR__) . '/database/pinned-slots.tsv';
        if (is_file($f)) {
            foreach (file($f, FILE_IGNORE_NEW_LINES) as $l) {
                $l = trim((string) $l);
                if ($l === '' || $l[0] === '#') { continue; }
                $c = explode("\t", $l);
                if (count($c) >= 3) { $pin[strtolower($c[0]) . '|' . $c[1]] = trim($c[2]); }
            }
        }
    }
    $rep = $pin[$hex . '|' . $lang] ?? null;
    return $rep !== null && $rep === $name;
}
function hrefAttr(string $lg): string { return HTML_LANG[$lg] ?? $lg; }

/**
 * 料8 法语排印判据：冒号/分号/叹号/问号前不间断空格、« » 内侧 NBSP。
 * 应用于渲染文案（含 JSON-LD 无害）。'4,5:1' 这类无空格数值不受影响。
 */
function frTypo(string $s): string
{
    return str_replace(
        [' : ', ' ; ', ' !', ' ?', '« ', ' »'],
        ["\u{00A0}: ", "\u{00A0}; ", "\u{00A0}!", "\u{00A0}?", "\u{00AB}\u{00A0}", "\u{00A0}\u{00BB}"],
        $s
    );
}
/** 递归对整个词表应用语种排印（目前仅 fr 有规则）。 */
function localizeTypography(array $L, string $lang): array
{
    array_walk_recursive($L, static function (&$v) use ($lang): void {
        if (is_string($v)) {
            $v = str_replace('&nbsp;', "\u{00A0}", $v); // 实体转真 NBSP：经 h() 与 JSON-LD 均安全
            if ($lang === 'fr') { $v = frTypo($v); }
        }
    });
    return $L;
}

/** 从右到左书写的语言：html 上补 dir="rtl" */
const RTL_LANGS = ['ar', 'fa'];

/** 名字用汉字 / 假名 / 谚文的语言：其名字不出现在拉丁语系页面上 */
const CJK_LANGS = ['cn', 'tw', 'jp', 'kr'];

/**
 * 界面文案规则：
 *  - 短标题 / 按钮 / 导航：8 语言齐全
 *  - 长句子：只给 en / cn / tw，其余语言自动回退英文（不塞机翻，避免污染页面质量）
 *  - 缺 key 或缺语言一律回退英文
 */
const I18N = [
    'nav_home'       => ['en'=>'Home','es'=>'Inicio','de'=>'Start','fr'=>'Accueil','cn'=>'首页','tw'=>'首頁','jp'=>'ホーム','kr'=>'홈'],
    'nav_colors'     => ['en'=>'Colors','es'=>'Colores','de'=>'Farben','fr'=>'Couleurs','cn'=>'颜色','tw'=>'顏色','jp'=>'色','kr'=>'색상'],
    'lang_label'     => ['en'=>'Language','es'=>'Idioma','de'=>'Sprache','fr'=>'Langue','cn'=>'语言','tw'=>'語言','jp'=>'言語','kr'=>'언어'],
    // M422 #29 键盘全可达：键盘用户首 Tab 直达主内容的跳链（siteHeader 首焦点件）。缺语回退英文（T() 链）。
    'skip_to_content' => ['en'=>'Skip to main content','es'=>'Saltar al contenido principal','de'=>'Zum Hauptinhalt springen','fr'=>'Aller au contenu principal','cn'=>'跳到主内容','tw'=>'跳到主內容','jp'=>'本文へスキップ','kr'=>'본문으로 건너뛰기','pt'=>'Pular para o conteúdo principal'],
    // Q62-E（总管制·第一眼工程）：顶栏搜索 placeholder 五面同串英文色名＝jp/kr/cn/tw 用户首屏撞英文。
    // 逐语本形（锚色 #185FA5 不动，色名本地化；sky blue 各语正规称呼）。
    'hs_ph' => ['en'=>'#185FA5 · sky blue','cn'=>'#185FA5 · 天蓝','tw'=>'#185FA5 · 天藍','jp'=>'#185FA5 · スカイブルー','kr'=>'#185FA5 · 하늘색','es'=>'#185FA5 · azul cielo','de'=>'#185FA5 · himmelblau','fr'=>'#185FA5 · bleu ciel','ru'=>'#185FA5 · голубой','pt'=>'#185FA5 · azul-celeste','it'=>'#185FA5 · azzurro','id'=>'#185FA5 · biru langit'],
    // R3 nav 二轮②（总管核眼 12-23）：顶条控件字面去黑话——本键此前全表缺失，兜底裸挂 'Vision sim'。
    'cvd_sim_label'  => ['en'=>'Vision Simulator','es'=>'Simulador de visión','de'=>'Sehsimulator','fr'=>'Simulateur visuel','cn'=>'色觉模拟','tw'=>'色覺模擬','jp'=>'色覚シミュレーター','kr'=>'색각 시뮬레이터','pt'=>'Simulador de visão','ru'=>'Симулятор зрения','it'=>'Simulatore visivo','id'=>'Simulator penglihatan'],
    // Q52-E1（12-24 总管制）：一键色觉下拉的四个医学词＋Off 曾全站硬编码英文——日/韩用户面对拉丁术语选不动＝无障碍工具自身设语言门槛。逐语本地化（值仍英文＝JS data-cvd 契约键）。
    'cvd_off'   => ['en'=>'Off','es'=>'Desactivado','de'=>'Aus','fr'=>'Désactivé','cn'=>'关闭','tw'=>'關閉','jp'=>'オフ','kr'=>'끔','pt'=>'Desligado','ru'=>'Выкл','it'=>'Spento','id'=>'Mati'],
    'cvd_prot'  => ['en'=>'Protanopia (red-weak)','es'=>'Protanopía (rojo débil)','de'=>'Rotsehschwäche (Protanopie)','fr'=>'Protanopie (rouge affaibli)','cn'=>'红色弱（红色盲）','tw'=>'紅色弱（紅色彩盲）','jp'=>'第一色覚（赤に弱い）','kr'=>'1형 색각 이상(적색 약함)','pt'=>'Protanopia (vermelho fraco)','ru'=>'Протанопия (слабое красное)','it'=>'Protanopia (rosso debole)','id'=>'Protanopia (merah lemah)'],
    'cvd_deut'  => ['en'=>'Deuteranopia (green-weak)','es'=>'Deuteranopía (verde débil)','de'=>'Grünsehschwäche (Deuteranopie)','fr'=>'Deutéranopie (vert affaibli)','cn'=>'绿色弱（绿色盲）','tw'=>'綠色弱（綠色彩盲）','jp'=>'第二色覚（緑に弱い）','kr'=>'2형 색각 이상(녹색 약함)','pt'=>'Deuteranopia (verde fraco)','ru'=>'Дейтеранопия (слабое зелёное)','it'=>'Deuteranopia (verde debole)','id'=>'Deuteranopia (hijau lemah)'],
    'cvd_trit'  => ['en'=>'Tritanopia (blue-weak)','es'=>'Tritanopía (azul débil)','de'=>'Blausehschwäche (Tritanopie)','fr'=>'Tritanopie (bleu affaibli)','cn'=>'蓝色弱（蓝色盲）','tw'=>'藍色弱（藍色彩盲）','jp'=>'第三色覚（青に弱い）','kr'=>'3형 색각 이상(청색 약함)','pt'=>'Tritanopia (azul fraco)','ru'=>'Тританопия (слабое синее)','it'=>'Tritanopia (blu debole)','id'=>'Tritanopia (biru lemah)'],
    'cvd_achro' => ['en'=>'Achromatopsia (no color)','es'=>'Acromatopsia (sin color)','de'=>'Achromatopsie (farblos)','fr'=>'Achromatopsie (sans couleur)','cn'=>'全色盲（无色）','tw'=>'全色盲（無色）','jp'=>'全色覚（色なし）','kr'=>'전색각 이상(색 없음)','pt'=>'Acromatopsia (sem cor)','ru'=>'Ахроматопсия (нет цвета)','it'=>'Acromatopsia (senza colore)','id'=>'Akromatopsia (tanpa warna)'],
    'home_h1'        => [
        'en' => 'Give a color. Get a palette you can actually use.',
        'es' => 'Colores bonitos que todo el mundo puede ver',
        'de' => 'Schöne Farben, die wirklich alle sehen können',
        'fr' => 'De belles couleurs que tout le monde peut voir', // 料8 home.h1（PENDING_NATIVE_REVIEW）
        'cn' => '让所有人都看得见的漂亮配色', // 料9 home.h1（PENDING_NATIVE_REVIEW）
        'tw' => '給一個顏色，得到一套能直接用的配色。',
        'jp' => 'すべての人に伝わる、美しい配色を。', // 料9 home.h1
        'kr' => '색을 고르면 바로 쓸 수 있는 팔레트가 나옵니다.',
        'pt' => 'Cores bonitas que todo mundo consegue ver', // 料8 home.h1 巴葡（PENDING_NATIVE_REVIEW）
    ],
    // 12-22 IA 单：首页首屏搜索（动线第一动作零步直达）
    'home_search_aria' => [
        'en' => 'Search a color: paste a HEX like #185FA5 or a name like sky blue',
        'es' => 'Busca un color: pega un HEX como #185FA5 o un nombre como sky blue',
        'de' => 'Farbe suchen: HEX wie #185FA5 oder Name wie sky blue einfügen',
        'fr' => 'Rechercher une couleur : HEX comme #185FA5 ou nom comme sky blue',
        'cn' => '搜索颜色：粘贴 #185FA5 或输入 sky blue 等色名',
        'tw' => '搜尋顏色：貼上 #185FA5 或輸入 sky blue 等色名',
        'jp' => '色を検索：#185FA5 のような HEX、sky blue のような名前を入力',
        'kr' => '색 검색: #185FA5 같은 HEX나 sky blue 같은 이름 입력',
        'pt' => 'Busque uma cor: cole um HEX como #185FA5 ou um nome como sky blue',
    ],
    'home_lab_hint' => [
        'en' => 'Analogous colors, computed live in your browser', 'es' => 'Colores análogos, calculados en vivo en tu navegador',
        'de' => 'Analoge Farben, live im Browser berechnet', 'fr' => 'Couleurs analogues, calculées en direct dans votre navigateur',
        'cn' => '类似色，在浏览器本地实时计算', 'tw' => '類似色，在瀏覽器本地即時計算', 'jp' => '類似色はブラウザ内で即時計算',
        'kr' => '비슷한 색은 브라우저에서 즉시 계산됩니다', 'pt' => 'Cores análogas, calculadas ao vivo no navegador',
        'ru' => 'Аналоговые цвета, вычисляются прямо в браузере', 'it' => 'Colori analoghi, calcolati dal vivo nel browser',
        'id' => 'Warna analog, dihitung langsung di peramban',
    ],
    'home_imgpick_hint' => [
        'en' => 'Drop an image or pick a file — dominant colors, computed on your device. Nothing is uploaded.',
        'cn' => '拖入图片或选择文件——主色在你的设备上提取，不上传任何东西。',
        'tw' => '拖入圖片或選擇檔案——主色在你的裝置上擷取，不上傳任何東西。',
        'jp' => '画像をドラッグまたは選択——主色はお使いのデバイス上で抽出、アップロードなし。',
        'kr' => '이미지를 놓거나 선택하세요 — 주요 색은 기기에서 추출되며 업로드되지 않습니다.',
        'de' => 'Bild hierher ziehen oder wählen — dominante Farben, direkt auf deinem Gerät berechnet. Kein Upload.',
        'es' => 'Arrastra o elige una imagen: los colores dominantes se calculan en tu dispositivo. Nada se sube.',
        'fr' => 'Déposez ou choisissez une image — les couleurs dominantes sont calculées sur votre appareil, sans envoi.',
        'pt' => 'Arraste ou escolha uma imagem — as cores dominantes são calculadas no seu dispositivo. Nada é enviado.',
        'ru' => 'Перетащите или выберите изображение — доминирующие цвета считаются на вашем устройстве, без загрузки.',
        'it' => 'Trascina o scegli un’immagine — i colori dominanti sono calcolati sul tuo dispositivo, nessun invio.',
        'id' => 'Letakkan atau pilih gambar — warna dominan dihitung di perangkat Anda, tanpa unggahan.',
    ],
    'home_imgpick_btn' => [
        'en' => 'Choose image', 'cn' => '选择图片', 'tw' => '選擇圖片', 'jp' => '画像を選択', 'kr' => '이미지 선택',
        'de' => 'Bild wählen', 'es' => 'Elegir imagen', 'fr' => 'Choisir une image', 'pt' => 'Escolher imagem',
        'ru' => 'Выбрать изображение', 'it' => 'Scegli immagine', 'id' => 'Pilih gambar',
    ],
    'home_lab_go' => [
        'en' => 'Open in generator', 'es' => 'Abrir en el generador', 'de' => 'Im Generator öffnen', 'fr' => 'Ouvrir dans le générateur',
        'cn' => '在生成器中打开', 'tw' => '在產生器中開啟', 'jp' => 'ジェネレーターで開く', 'kr' => '생성기에서 열기',
        'pt' => 'Abrir no gerador', 'ru' => 'Открыть в генераторе', 'it' => 'Apri nel generatore', 'id' => 'Buka di generator',
    ],
    'home_search_btn' => [
        'en' => 'Find', 'es' => 'Buscar', 'de' => 'Finden', 'fr' => 'Chercher',
        'cn' => '查找', 'tw' => '查找', 'jp' => '検索', 'kr' => '찾기', 'pt' => 'Buscar',
    ],
    'home_lead'      => [
        'en' => 'Analogous colors, complementary accents, full value conversions and WCAG contrast — for every color name in the directory.',
        'es' => 'Crea paletas armónicas cuyos contrastes cumplen WCAG 2.2 y siguen siendo distinguibles con daltonismo, gratis y sin registrarte.',
        'de' => 'Erstellen Sie harmonische Farbpaletten, deren Kontraste WCAG 2.2 erfüllen und die auch bei Farbfehlsichtigkeit unterscheidbar bleiben – kostenlos und ohne Anmeldung.',
        'fr' => 'Créez des palettes harmonieuses dont les contrastes respectent WCAG 2.2 et restent distinguables en cas de daltonisme, gratuitement et sans inscription.',
        'pt' => 'Crie paletas harmoniosas cujos contrastes atendem à WCAG 2.2 e continuam distinguíveis em caso de daltonismo — de graça e sem cadastro.',
        'cn' => '在满足 WCAG 2.2 对比度与色觉可辨的前提下，免费、免注册地生成协调配色。', // 料9 home.lead
        'tw' => '類似色、互補強調色、完整色值換算與 WCAG 對比度，涵蓋目錄裡每個顏色名。',
        'jp' => '調和する配色を、WCAG 2.2 のコントラスト基準と色覚多様性の観点を確認しながら、無料で・登録なしに作成できます。', // 料9 home.lead
        'kr' => '유사색, 보색 강조, 색값 변환, WCAG 대비를 각 색상에 제공합니다.',
    ],
    'home_featured'  => ['en'=>'Featured palettes','es'=>'Paletas destacadas','de'=>'Ausgewählte Paletten','fr'=>'Palettes en vedette','cn'=>'精选配色','tw'=>'精選配色','jp'=>'注目のパレット','kr'=>'추천 팔레트'],
    'home_browse'    => ['en'=>'Browse','es'=>'Explorar','de'=>'Entdecken','fr'=>'Parcourir','cn'=>'浏览','tw'=>'瀏覽','jp'=>'探す','kr'=>'둘러보기'],
    'btn_directory'  => ['en'=>'A–Z color directory','es'=>'Directorio A–Z','de'=>'A–Z Farbverzeichnis','fr'=>'Répertoire A–Z','cn'=>'A–Z 颜色目录','tw'=>'A–Z 顏色目錄','jp'=>'A–Z 色一覧','kr'=>'A–Z 색상 목록'],
    'btn_cmyk'       => ['en'=>'CMYK table','es'=>'Tabla CMYK','de'=>'CMYK-Tabelle','fr'=>'Tableau CMYK','cn'=>'CMYK 对照表','tw'=>'CMYK 對照表','jp'=>'CMYK 早見表','kr'=>'CMYK 표'],
    'btn_traditional'=> ['en'=>'Traditional colors','es'=>'Colores tradicionales','de'=>'Traditionelle Farben','fr'=>'Couleurs traditionnelles','cn'=>'传统色','tw'=>'傳統色','jp'=>'伝統色','kr'=>'전통 색'],
    'lead'           => [
        'en' => 'Analogous color palettes, full value conversions, WCAG contrast and copy-ready code.',
        'cn' => '类似色配色方案、色值对照、WCAG 对比度与可直接复制的代码。',
        'tw' => '類似色配色方案、色值對照、WCAG 對比度與可直接複製的代碼。',
    ],
    'note_hue'       => [
        'en' => 'Five neighbouring hues at ±30° in the perceptually uniform OKLCH space, with a slight lightness gradient so the palette is usable as-is.',
        'cn' => '在 OKLCH 感知均匀色彩空间里，保持明度与彩度、色相 ±30° 取 5 个邻近色，并做小幅明度梯度，让色板可以直接用。',
        'tw' => '在 OKLCH 感知均勻色彩空間裡，保持明度與彩度、色相 ±30° 取 5 個鄰近色，並做小幅明度梯度，讓色板可以直接用。',
    ],
    'note_achromatic'=> [
        'en' => 'This color is nearly achromatic (no hue to rotate), so a lightness gradient is shown instead of analogous hues.',
        'cn' => '该颜色接近无彩色，没有可旋转的色相，这里给出的是明度梯度而非类似色。',
        'tw' => '該顏色接近無彩色，沒有可旋轉的色相，這裡給出的是明度梯度而非類似色。',
    ],
    'h_analogous'    => ['en'=>'Analogous colors','es'=>'Colores análogos','de'=>'Analoge Farben','fr'=>'Couleurs analogues','cn'=>'类似色配色（Analogous colors）','tw'=>'類似色配色（Analogous colors）','jp'=>'類似色（Analogous colors）','kr'=>'유사색 (Analogous colors)'],
    'h_schemes'      => ['en'=>'Ready-to-use schemes','es'=>'Esquemas listos para usar','de'=>'Sofort nutzbare Schemata','fr'=>'Palettes prêtes à l’emploi','cn'=>'可以直接拿去用的方案','tw'=>'可以直接拿去用的方案','jp'=>'そのまま使える配色','kr'=>'바로 쓰는 배색'],
    'h_other_rel'    => ['en'=>'Other color relationships','es'=>'Otras relaciones de color','de'=>'Weitere Farbbeziehungen','fr'=>'Autres relations de couleur','cn'=>'其他配色关系','tw'=>'其他配色關係','jp'=>'その他の配色関係','kr'=>'기타 색 관계'],
    'h_comp_split'   => ['en'=>'Complementary / split','es'=>'Complementario / dividido','de'=>'Komplementär / geteilt','fr'=>'Complémentaire / divisé','cn'=>'互补 / 分裂互补','tw'=>'互補 / 分裂互補','jp'=>'補色 / 分裂補色','kr'=>'보색 / 분할보색'],
    'h_triadic'      => ['en'=>'Triadic','es'=>'Triádico','de'=>'Triadisch','fr'=>'Triadique','cn'=>'三角色','tw'=>'三角色','jp'=>'トライアド','kr'=>'삼색조'],
    'h_mono'         => ['en'=>'Monochromatic','es'=>'Monocromático','de'=>'Monochromatisch','fr'=>'Monochromatique','cn'=>'单色阶','tw'=>'單色階','jp'=>'モノクロマティック','kr'=>'단색 계조'],
    'h_values'       => ['en'=>'Color values','es'=>'Valores de color','de'=>'Farbwerte','fr'=>'Valeurs de couleur','cn'=>'色值对照','tw'=>'色值對照','jp'=>'色値','kr'=>'색값'],
    'h_code'         => ['en'=>'Copy-ready code','es'=>'Código listo para copiar','de'=>'Kopierfertiger Code','fr'=>'Code prêt à copier','cn'=>'可复制的代码','tw'=>'可複製的代碼','jp'=>'コピー用コード','kr'=>'복사용 코드'],
    'h_contrast'     => ['en'=>'Text contrast (WCAG)','es'=>'Contraste de texto (WCAG)','de'=>'Textkontrast (WCAG)','fr'=>'Contraste du texte (WCAG)','cn'=>'文字对比度（WCAG）','tw'=>'文字對比度（WCAG）','jp'=>'文字コントラスト（WCAG）','kr'=>'텍스트 대비 (WCAG)'],
    'h_about'        => ['en'=>'About this color','es'=>'Sobre este color','de'=>'Über diese Farbe','fr'=>'À propos de cette couleur','cn'=>'关于这个颜色','tw'=>'關於這個顏色','jp'=>'この色について','kr'=>'이 색에 대하여'],
    'h_try'          => ['en'=>'Try any color','es'=>'Prueba cualquier color','de'=>'Beliebige Farbe testen','fr'=>'Essayez une couleur','cn'=>'输入任意颜色，出一套配色','tw'=>'輸入任意顏色，出一套配色','jp'=>'好きな色で試す','kr'=>'원하는 색으로 시도'],
    'h_related'      => ['en'=>'Related colors','es'=>'Colores relacionados','de'=>'Verwandte Farben','fr'=>'Couleurs proches','cn'=>'相近的颜色','tw'=>'相近的顏色','jp'=>'近い色','kr'=>'비슷한 색'],
    'h_names'        => ['en'=>'Names in other languages','es'=>'Nombres en otros idiomas','de'=>'Namen in anderen Sprachen','fr'=>"Noms dans d'autres langues",'cn'=>'其他语言里的名字','tw'=>'其他語言裡的名字','jp'=>'他言語での名前','kr'=>'다른 언어의 이름'],
    'white_text'     => ['en'=>'White text','es'=>'Texto blanco','de'=>'Weißer Text','fr'=>'Texte blanc','cn'=>'白字','tw'=>'白字','jp'=>'白文字','kr'=>'흰 글자'],
    'black_text'     => ['en'=>'Black text','es'=>'Texto negro','de'=>'Schwarzer Text','fr'=>'Texte noir','cn'=>'黑字','tw'=>'黑字','jp'=>'黒文字','kr'=>'검은 글자'],
    'btn_copy'       => ['en'=>'Copy','es'=>'Copiar','de'=>'Kopieren','fr'=>'Copier','cn'=>'复制','tw'=>'複製','jp'=>'コピー','kr'=>'복사'],
    'btn_copy_css'   => ['en'=>'Copy CSS','es'=>'Copiar CSS','de'=>'CSS kopieren','fr'=>'Copier le CSS','cn'=>'复制 CSS','tw'=>'複製 CSS','jp'=>'CSS をコピー','kr'=>'CSS 복사'],
    'btn_download'   => ['en'=>'Download .css','es'=>'Descargar .css','de'=>'.css herunterladen','fr'=>'Télécharger .css','cn'=>'下载 .css','tw'=>'下載 .css','jp'=>'.css をダウンロード','kr'=>'.css 다운로드'],
    // 卡4 #84 一键格式串组（12-24 规格卡；五留语基线）
    'fmt_set_title'  => ['en'=>'One-click format set (HEX · rgb · hsl · hwb · oklch · lab · lch)','cn'=>'一键格式串组（HEX · rgb · hsl · hwb · oklch · lab · lch）','tw'=>'一鍵格式字串組（HEX · rgb · hsl · hwb · oklch · lab · lch）','jp'=>'ワンクリック形式セット（HEX · rgb · hsl · hwb · oklch · lab · lch）','kr'=>'원클릭 형식 세트（HEX · rgb · hsl · hwb · oklch · lab · lch）'],
    'fmt_copy_all'   => ['en'=>'Copy all lines','cn'=>'全部复制','tw'=>'全部複製','jp'=>'すべてコピー','kr'=>'모두 복사'],
    'fmt_dl_txt'     => ['en'=>'Download .txt','cn'=>'下载 .txt','tw'=>'下載 .txt','jp'=>'.txt をダウンロード','kr'=>'.txt 다운로드'],
    'fmt_dl_css'     => ['en'=>'Download .css','cn'=>'下载 .css','tw'=>'下載 .css','jp'=>'.css をダウンロード','kr'=>'.css 다운로드'],
    // 卡1 #62 撞名警告条（en 面零装饰汉字＝档位/角色词全出英文；数据列仅数值）
    'clash_summary'  => ['en'=>'“{name}” is not one color: IS 5:2007 lacquer No.{isc} differs from {src} on this page by ΔE00 {de}','cn'=>'“{name}”并非一色：IS 5:2007 漆色 No.{isc} 与本页所用{src}相差 ΔE00 {de}','tw'=>'“{name}”並非一色：IS 5:2007 漆色 No.{isc} 與本頁所用{src}相差 ΔE00 {de}','jp'=>'「{name}」は一つの色ではありません：IS 5:2007 漆色 No.{isc} は本ページで使う{src}と ΔE00 {de} 離れています','kr'=>'“{name}”은 하나의 색이 아닙니다: IS 5:2007 락커 No.{isc}가 이 페이지에서 쓰는 {src}와 ΔE00 {de} 차이입니다'],
    'clash_src_css'    => ['en'=>'the CSS value','cn'=>'CSS 值','tw'=>'CSS 值','jp'=>'CSS 値','kr'=>'CSS 값'],
    'clash_src_meodai' => ['en'=>'the meodai value','cn'=>'meodai 值','tw'=>'meodai 值','jp'=>'meodai 値','kr'=>'meodai 값'],
    'clash_src_site'   => ['en'=>'this site’s registry value','cn'=>'本站登记录值','tw'=>'本站登記錄值','jp'=>'当サイトの登録値','kr'=>'이 사이트 등록값'],
    'clash_used'       => ['en'=>'used on this page','cn'=>'本页采用','tw'=>'本頁採用','jp'=>'本ページで使用','kr'=>'이 페이지에서 사용'],
    'clash_th_sys'     => ['en'=>'System','cn'=>'体系','tw'=>'體系','jp'=>'体系','kr'=>'체계'],
    'clash_th_name'    => ['en'=>'Name','cn'=>'名','tw'=>'名','jp'=>'名','kr'=>'이름'],
    'clash_th_val'     => ['en'=>'Value','cn'=>'值','tw'=>'值','jp'=>'値','kr'=>'값'],
    'clash_th_note'    => ['en'=>'Note','cn'=>'注','tw'=>'註','jp'=>'注記','kr'=>'비고'],
    'clash_note_css'   => ['en'=>'browser keyword set','cn'=>'浏览器关键字集','tw'=>'瀏覽器關鍵字集','jp'=>'ブラウザキーワード集','kr'=>'브라우저 키워드 집합'],
    'clash_note_md'    => ['en'=>'community name corpus (32,007)','cn'=>'社区名库（32,007）','tw'=>'社區名庫（32,007）','jp'=>'コミュニティ名庫（32,007）','kr'=>'커뮤니티 이름 집합（32,007）'],
    'clash_note_is5'   => ['en'=>'ISC {isc}; instrument L*a*b* {lab}; sRGB render approximate','cn'=>'ISC {isc}；仪器值 L*a*b* {lab}；sRGB 呈现为近似','tw'=>'ISC {isc}；儀器值 L*a*b* {lab}；sRGB 呈現為近似','jp'=>'ISC {isc}；計測値 L*a*b* {lab}；sRGB 表示は近似','kr'=>'ISC {isc}; 계측값 L*a*b* {lab}; sRGB 표시는 근사'],
    'clash_v_alias'    => ['en'=>'Close enough to treat as the same color.','cn'=>'可视为同色。','tw'=>'可視為同色。','jp'=>'同色とみなしてよい。','kr'=>'같은 색으로 볼 수 있습니다.'],
    'clash_v_doubt'    => ['en'=>'Same naming domain, real lightness/saturation gap — cite one source and note the other.','cn'=>'同一名域但明度/彩度有差——择一采用并注明另一源。','tw'=>'同一名域但明度／彩度有差——擇一採用並註明另一源。','jp'=>'同一の命名域だが明度・彩度に差あり——一方を使い他方を注記。','kr'=>'같은 명명 영역이나 명도·채도 차이 있음 — 하나를 쓰고 나머지는 병기하십시오.'],
    'clash_v_distinct' => ['en'=>'Different colors: never substitute one for the other.','cn'=>'属不同色：切勿互相顶替。','tw'=>'屬不同色：切勿互相頂替。','jp'=>'別物です：互いに代用しないこと。','kr'=>'서로 다른 색: 절대 바꿔 쓰지 마십시오.'],
    'clash_redline'    => ['en'=>'Values are from IS 5:2007 (sixth edition); the 1994 instrument set is different and must not be mixed.','cn'=>'数值取自 IS 5:2007（第六版）；1994 版仪器值不同，禁混。','tw'=>'數值取自 IS 5:2007（第六版）；1994 版儀器值不同，禁混。','jp'=>'値は IS 5:2007（第6版）；1994 年版の計測値は別物で混用禁。','kr'=>'수치는 IS 5:2007(제6판); 1994년 계측값은 별개이며 혼용 금지.'],
    // M391b②：三处裸英文根修（h_cvd/th_vision 旧走 en-literal fallback）＋h_more 折叠兜底题四录制
    'h_cvd'          => ['en'=>'Color-blind view & separability','cn'=>'色觉模拟与可分辨性','tw'=>'色覺模擬與可分辨性','jp'=>'色覚シミュレーションと判別性','kr'=>'색각 시뮬레이션과 구분성','de'=>'Farbseh-Simulation & Unterscheidbarkeit','es'=>'Simulación daltónica y separabilidad','fr'=>'Simulation dichromatique et séparabilité'],
    'th_vision'      => ['en'=>'Vision','cn'=>'视觉','tw'=>'視覺','jp'=>'視覚','kr'=>'시각','de'=>'Sehen','es'=>'Visión','fr'=>'Vision'],
    'h_more'         => ['en'=>'Details','cn'=>'详情','tw'=>'詳情','jp'=>'詳細','kr'=>'세부','de'=>'Details','es'=>'Detalles','fr'=>'Détails'],
    // M421（修复单 P1-C）：详情页知识区三组折叠的组题（旧逐块兜底「Details/详情」重名制废除）
    'fold_meaning'   => ['en'=>'Meaning & sources','cn'=>'含义与出处','tw'=>'含義與出處','jp'=>'由来と出典','kr'=>'의미와 출처','de'=>'Bedeutung & Quellen','es'=>'Significado y fuentes','fr'=>'Sens et sources'],
    'fold_profile'   => ['en'=>'Color profile & data','cn'=>'颜色档案与数据','tw'=>'顏色檔案與資料','jp'=>'色のプロファイルとデータ','kr'=>'색 프로필과 데이터','de'=>'Farbprofil & Daten','es'=>'Perfil del color y datos','fr'=>'Profil de la couleur et données'],
    'fold_custom'    => ['en'=>'About this color','cn'=>'关于这个颜色','tw'=>'關於這個顏色','jp'=>'この色について','kr'=>'이 색에 대하여','de'=>'Über diese Farbe','es'=>'Sobre este color','fr'=>'À propos de cette couleur'],
    // M421（P0-A②根修）：出处角标旧兜底字面量 '参考·待核' 直接漏 CJK 到英面——补 8 语入册
    'prov_review'    => ['en'=>'Reference · pending review','cn'=>'参考·待核','tw'=>'參考·待核','jp'=>'参考・未検証','kr'=>'참고·미검증','de'=>'Referenz · Prüfung ausstehend','es'=>'Referencia · pendiente de revisión','fr'=>'Référence · à vérifier'],
    'scheme_soft'    => ['en'=>'Soft layer','cn'=>'柔和层次','tw'=>'柔和層次'],
    'scheme_soft_tx' => [
        'en' => 'Base plus two near neighbours — backgrounds, cards and charts that stay quiet.',
        'cn' => '主色 + 两个邻近色，适合背景、卡片与图表，低对比不抢内容。',
        'tw' => '主色 + 兩個鄰近色，適合背景、卡片與圖表，低對比不搶內容。',
    ],
    'scheme_accent'  => ['en'=>'Base + accent','cn'=>'主色 + 强调色','tw'=>'主色 + 強調色'],
    'scheme_accent_tx'=> [
        'en' => 'Analogous base with one complementary accent — keep the accent small.',
        'cn' => '邻近色打底，互补色只用在按钮或关键标记上，避免大面积对撞。',
        'tw' => '鄰近色打底，互補色只用在按鈕或關鍵標記上，避免大面積對撞。',
    ],
    'cmyk_note'      => [
        'en' => 'CMYK values are device-independent approximations; use a real ICC profile for print.',
        'cn' => 'CMYK 为设备无关近似换算，印刷请以实际 ICC 描述文件为准。',
        'tw' => 'CMYK 為設備無關近似換算，印刷請以實際 ICC 描述檔案為準。',
    ],
    'try_note'       => [
        'en' => 'Computed locally in your browser — no request is sent to the server.',
        'cn' => '在浏览器里本地计算，不向服务器发任何请求。',
        'tw' => '在瀏覽器裡本機計算，不向伺服器發任何請求。',
    ],
    // ===== M157 出处落地：详情页出处区 + 首页出处带（12 深语本层齐，t_parity 零豁免）=====
    'h_quotes' => [
        'en' => 'Origins in classical sources', 'es' => 'Orígenes en fuentes clásicas',
        'de' => 'Herkunft in klassischen Quellen', 'fr' => 'Origines dans les sources classiques',
        'cn' => '典籍出处', 'tw' => '典籍出處', 'jp' => '古典の出典', 'kr' => '고전 문헌의 출처',
        'pt' => 'Origens em fontes clássicas', 'ru' => 'Происхождение в классических источниках',
        'it' => 'Origini nelle fonti classiche', 'id' => 'Asal-usul dalam sumber klasik',
    ],
    'quotes_intro' => [
        'en' => 'Each entry quotes a checked historical text verbatim — book and era named.',
        'es' => 'Cada entrada cita textualmente un texto histórico verificado, con libro y época.',
        'de' => 'Jeder Eintrag zitiert einen geprüften historischen Text wörtlich – mit Buch und Epoche.',
        'fr' => 'Chaque entrée cite textuellement un texte historique vérifié, livre et époque indiqués.',
        'cn' => '每条均为已核验典籍的逐字引文，书名与时代随注。',
        'tw' => '每一條均為已核驗典籍的逐字引文，書名與時代隨註。',
        'jp' => '各項目は検証済みの古典原文の逐語引用です。書名と時代を明記します。',
        'kr' => '각 항목은 검증된 고전 원문 그대로를 인용하며, 책과 시대를 함께 밝힙니다.',
        'pt' => 'Cada entrada cita literalmente um texto histórico verificado, com livro e época.',
        'ru' => 'Каждая запись дословно цитирует проверенный исторический текст — с книгой и эпохой.',
        'it' => 'Ogni voce cita testualmente un testo storico verificato, con libro ed epoca.',
        'id' => 'Setiap entri mengutip verbatim teks sejarah yang terverifikasi — dengan buku dan zaman.',
    ],
    'quotes_badge_a' => [
        'en' => 'Verified source', 'es' => 'Fuente verificada', 'de' => 'Quelle geprüft',
        'fr' => 'Source vérifiée', 'cn' => '出处已核', 'tw' => '出處已核', 'jp' => '出典確認済み',
        'kr' => '출처 검증됨', 'pt' => 'Fonte verificada', 'ru' => 'Источник проверен',
        'it' => 'Fonte verificata', 'id' => 'Sumber terverifikasi',
    ],
    'quotes_badge_list' => [
        'en' => 'Listed in inventory', 'es' => 'Registrado en inventario', 'de' => 'Im Inventar verzeichnet',
        'fr' => 'Inscrit à l’inventaire', 'cn' => '清单在册', 'tw' => '清單在册', 'jp' => '目録記載',
        'kr' => '물품 목록 등재', 'pt' => 'Registrado no inventário', 'ru' => 'Указан в описи',
        'it' => 'Elencato nell’inventario', 'id' => 'Tercatat dalam daftar',
    ],
    'home_sourced_h2' => [
        'en' => 'Every color has a source', 'es' => 'Cada color tiene una fuente',
        'de' => 'Jede Farbe hat eine Quelle', 'fr' => 'Chaque couleur a une source',
        'cn' => '每个颜色都有出处', 'tw' => '每個顏色都有出處', 'jp' => 'すべての色に出典を',
        'kr' => '모든 색에는 출처가 있습니다', 'pt' => 'Toda cor tem uma fonte',
        'ru' => 'У каждого цвета есть источник', 'it' => 'Ogni colore ha una fonte',
        'id' => 'Setiap warna punya sumber',
    ],
    'home_sourced_lead' => [
        'en' => 'Every sourced page pairs the color with exact quotes from classic books, right next to the numbers — check them, cite them, use them.',
        'es' => 'Citas literales de textos históricos identificados acompañan los cálculos: compruébalas, cítalas, úsalas.',
        'de' => 'Wörtliche Zitate benannter historischer Texte stehen direkt neben den Farbwerten – prüfen, zitieren, verwenden.',
        'fr' => 'Des citations exactes de textes historiques identifiés accompagnent les calculs : vérifiez, citez, utilisez.',
        'cn' => '每个出处页的引文都来自具名典籍、可逐字回查——先查证，再引用，直接用。',
        'tw' => '每個出處頁的引文都來自具名典籍、可逐字回查——先查證，再引用，直接用。',
        'jp' => '出典付きのページでは、古典原文の引用が数値データの並びに掲載されています。検証し、引用し、そのまま使えます。',
        'kr' => '출처가 있는 페이지에서는 고전 원문 인용이 수치 데이터 옆에 실립니다. 확인하고 인용 바로 쓸 수 있습니다.',
        'pt' => 'Cada página com fonte traz citações de textos clássicos identificados ao lado dos valores — confira, cite, use.',
        'ru' => 'На каждой странице с источником — дословные цитаты классических текстов рядом с расчётами: сверяйте, цитируйте, используйте.',
        'it' => 'Ogni pagina con fonte riporta citazioni di testi classici identificati accanto ai valori: verifica, cita, usa.',
        'id' => 'Setiap halaman bersumber memuat kutipan teks klasik yang bernama di samping angkanya — periksa, kutip, pakai.',
    ],
    'home_sourced_cta' => [
        'en' => 'Browse the full color table', 'es' => 'Ver la tabla completa de colores',
        'de' => 'Zur vollständigen Farbtabelle', 'fr' => 'Voir le tableau complet des couleurs',
        'cn' => '浏览完整颜色表', 'tw' => '瀏覽完整顏色表', 'jp' => '全色テーブルを見る',
        'kr' => '전체 색 표 보기', 'pt' => 'Ver a tabela completa de cores',
        'ru' => 'Смотреть полную таблицу цветов', 'it' => 'Vedi la tabella completa dei colori',
        'id' => 'Lihat tabel warna lengkap',
    ],
    // M163② 无墙卖点（差价表墙2：我们本就无墙，讲出来）
    'home_nowall' => [
        'en' => 'And it stays free the honest way: no signup, no cap on palettes, no paywall on exports — and when you pick colors from an image, the image never leaves your device.',
        'es' => 'Y sigue gratis sin trampa: sin registro, sin límite de paletas, sin muro de pago al exportar; y al tomar colores de una imagen, esta nunca sale de tu dispositivo.',
        'de' => 'Und es bleibt ehrlich kostenlos: keine Anmeldung, keine Palettenlimits, keine Export-Mauer — und beim Farbwahl aus Bildern verlässt das Bild Ihr Gerät nie.',
        'fr' => 'Et ça reste gratuit sans piège : inscription inutile, pas de limite de palettes, pas de mur payant à l’export — et pour prendre des couleurs sur une image, celle-ci ne quitte jamais votre appareil.',
        'cn' => '而且是实在的免费：无需注册、不限量、导出不设卡；从图片取色时，图片不出你的设备。',
        'tw' => '而且是實在的免費：無需註冊、不限量、導出不設卡；從圖片取色時，圖片不出你的裝置。',
        'jp' => 'これからも正直に無料で:登録不要、パレット数の制限なし、書き出しに課金なし。画像から色を取る時も、画像は端末から送信されません。',
        'kr' => '그리고 솔직하게 무료입니다: 가입 불필요, 팔레트 제한 없음, 내보내기 과금 없음. 이미지에서 색을 뽑을 때도 이미지는 기기를 벗어나지 않습니다.',
        'pt' => 'E continua grátis de verdade: sem cadastro, sem limite de paletas, sem muro de exportação — e ao extrair cores de uma imagem, ela nunca sai do seu dispositivo.',
        'ru' => 'И остаётся честным бесплатным: без регистрации, без лимита палитр, без платы за экспорт; при заборе цвета из картинки она не покидает ваше устройство.',
        'it' => 'E resta gratis senza inganni: niente registrazione, niente limiti di palette, niente paywall sull’export; quando prelevi colori da un’immagine, questa non lascia il dispositivo.',
        'id' => 'Dan tetap gratis tanpa jebakan: tanpa daftar, tanpa batas palet, tanpa tembok ekspor; saat mengambil warna dari gambar, gambarnya tidak pernah keluar dari perangkat Anda.',
    ],
    'color_nowall' => [
        'en' => 'Free the honest way: no signup, no export caps, nothing uploaded.',        'es' => 'Gratis sin trampa: sin registro, sin límites de exportación, nada se sube.',
        'de' => 'Ehrlich kostenlos: keine Anmeldung, keine Export-Limits, nichts wird hochgeladen.',
        'fr' => 'Gratuit sans piège : pas d’inscription, pas de limite d’export, rien n’est envoyé.',
        'cn' => '实在的免费：无需注册、导出不限量、什么都不上传。',
        'tw' => '實在的免費：無需註冊、導出不限量、什麼都不上傳。',
        'jp' => '正直に無料:登録不要、書き出しに上限なし、何も送信されません。',
        'kr' => '솔직하게 무료: 가입 불필요, 내보내기 제한 없음, 아무것도 업로드되지 않습니다.',
        'pt' => 'Grátis de verdade: sem cadastro, sem limite de exportação, nada é enviado.',
        'ru' => 'Честно бесплатно: без регистрации, без лимитов экспорта, ничего не отправляется.',
        'it' => 'Gratis senza inganni: niente registrazione, niente limiti di export, nulla viene caricato.',
        'id' => 'Gratis tanpa jebakan: tanpa daftar, tanpa batas ekspor, tidak ada yang diunggah.',
    ],
    'cvd_src' => [
        'en' => 'Simulation model: Machado, Oliveira & Fernandes (2009), severity 1.0 matrices, applied in linear sRGB.',
        'es' => 'Modelo de simulación: Machado, Oliveira & Fernandes (2009), matrices de severidad 1.0, aplicadas en sRGB lineal.',
        'de' => 'Simulationsmodell: Machado, Oliveira & Fernandes (2009), Severity-1.0-Matrizen, angewandt auf lineares sRGB.',
        'fr' => 'Modèle de simulation : Machado, Oliveira & Fernandes (2009), matrices de sévérité 1.0, appliquées en sRGB linéaire.',
        'cn' => '模拟模型：Machado、Oliveira 与 Fernandes（2009）Severity 1.0 变换矩阵，作用于线性 sRGB。',
        'tw' => '模擬模型：Machado、Oliveira 與 Fernandes（2009）Severity 1.0 變換矩陣，作用於線性 sRGB。',
        'jp' => 'シミュレーションモデル：Machado, Oliveira & Fernandes（2009）の severity 1.0 変換行列を線形 sRGB に適用。',
        'kr' => '시뮬레이션 모델: Machado, Oliveira & Fernandes(2009)의 severity 1.0 변환 행렬, 선형 sRGB에 적용.',
        'pt' => 'Modelo de simulação: Machado, Oliveira & Fernandes (2009), matrizes de severidade 1.0, aplicadas em sRGB linear.',
        'ru' => 'Модель симуляции: матрицы Machado, Oliveira & Fernandes (2009), severity 1.0, применяются в линейном sRGB.',
        'it' => 'Modello di simulazione: Machado, Oliveira & Fernandes (2009), matrici severity 1.0, applicate in sRGB lineare.',
        'id' => 'Model simulasi: matriks severity 1.0 Machado, Oliveira & Fernandes (2009), diterapkan pada sRGB linear.',
    ],
    'h_a11y' => [ // M391⑤：无障碍节名五行正制（旧 fallback 裸英文'Accessibility'上非 en 面＝红线伤）
        'en' => 'Accessibility', 'cn' => '无障碍实测', 'tw' => '無障礙實測', 'jp' => 'アクセシビリティ実測', 'kr' => '접근성 실측',
        'de' => 'Barrierefreiheit gemessen', 'es' => 'Accesibilidad medida', 'fr' => 'Accessibilité mesurée', 'pt' => 'Acessibilidade medida',
    ],
    // M164① B2 整板对比矩阵 + M164② B8 老年高对比模式
    'h_matrix' => [
        'en' => 'Full-palette contrast matrix', 'es' => 'Matriz de contraste de toda la paleta',
        'de' => 'Kontrastmatrix der ganzen Palette', 'fr' => 'Matrice de contraste de toute la palette',
        'cn' => '对比总表', 'tw' => '對比總表', 'jp' => 'コントラスト総表',
        'kr' => '대비 총표', 'pt' => 'Matriz de contraste da paleta inteira',
        'ru' => 'Матрица контраста всей палитры', 'it' => 'Matrice di contrasto della tavolozza',
        'id' => 'Matriks kontras seluruh palet',
    ],
    'matrix_intro' => [
        'en' => 'Every pair of nearby colors scored for text use (WCAG 2.2): ≥7:1 AAA, ≥4.5:1 AA, ≥3:1 large text only. Computed at build time — no clicking, works offline.',
        'es' => 'Cada par de colores cercanos puntuado para texto (WCAG 2.2): ≥7:1 AAA, ≥4.5:1 AA, ≥3:1 solo texto grande. Calculado al compilar: sin clics y funciona sin conexión.',
        'de' => 'Jedes Paar benachbarter Farben für Text geprüft (WCAG 2.2): ≥7:1 AAA, ≥4.5:1 AA, ≥3:1 nur Großtext. Zur Build-Zeit berechnet – ohne Klick, offline nutzbar.',
        'fr' => 'Chaque paire de couleurs proches notée pour le texte (WCAG 2.2) : ≥7:1 AAA, ≥4.5:1 AA, ≥3:1 gros texte. Calculé à la compilation — sans clic, fonctionne hors ligne.',
        'cn' => '相邻配色两两按 WCAG 2.2 文字用评定：≥7:1 AAA、≥4.5:1 AA、≥3:1 仅大字。构建时算好——无需点击，离线可用。',
        'tw' => '相鄰配色兩兩按 WCAG 2.2 文字用評定：≥7:1 AAA、≥4.5:1 AA、≥3:1 僅大字。建構時算好——無需點擊，離線可用。',
        'jp' => '近接カラーの全ペアを文字使用で採点（WCAG 2.2）：≥7:1 AAA、≥4.5:1 AA、≥3:1 は大型文字のみ。ビルド時に計算済み——クリック不要、オフラインでも動作します。',
        'kr' => '인접 색 두 색씩 WCAG 2.2 본문 기준으로 채점: ≥7:1 AAA, ≥4.5:1 AA, ≥3:1은 큰 글자만. 빌드 시 계산 완료 — 클릭 불필요, 오프라인에서도 동작합니다.',
        'pt' => 'Cada par de cores próximas avaliado para texto (WCAG 2.2): ≥7:1 AAA, ≥4.5:1 AA, ≥3:1 só texto grande. Calculado na build — sem cliques, funciona offline.',
        'ru' => 'Каждая пара близких цветов оценена для текста (WCAG 2.2): ≥7:1 AAA, ≥4.5:1 AA, ≥3:1 только крупный текст. Рассчитано при сборке — без кликов, работает офлайн.',
        'it' => 'Ogni coppia di colori vicini valutata per il testo (WCAG 2.2): ≥7:1 AAA, ≥4.5:1 AA, ≥3:1 solo testo grande. Calcolato in build — senza clic, funziona offline.',
        'id' => 'Setiap pasangan warna berdekatan dinilai untuk teks (WCAG 2.2): ≥7:1 AAA, ≥4.5:1 AA, ≥3:1 hanya teks besar. Dihitung saat build — tanpa klik, tetap jalan saat luring.',
    ],
    'elder_mode' => [
        'en' => 'Bigger text, stronger contrast', 'es' => 'Texto más grande, más contraste',
        'de' => 'Größere Schrift, mehr Kontrast', 'fr' => 'Texte plus grand, plus de contraste',
        'cn' => '大字号·高对比', 'tw' => '大字級·高對比', 'jp' => '文字大きめ・高コントラスト',
        'kr' => '큰 글자·고대비', 'pt' => 'Letra maior, mais contraste',
        'ru' => 'Крупный текст, высокий контраст', 'it' => 'Testo più grande, più contrasto',
        'id' => 'Teks lebih besar, kontras lebih kuat',
    ],
    'elder_note' => [
        'en' => 'Saved on this device only.', 'es' => 'Se guarda solo en este dispositivo.',
        'de' => 'Nur auf diesem Gerät gespeichert.', 'fr' => 'Enregistré uniquement sur cet appareil.',
        'cn' => '仅保存在本设备。', 'tw' => '僅儲存在本裝置。', 'jp' => 'この端末にのみ保存されます。',
        'kr' => '이 기기에만 저장됩니다.', 'pt' => 'Salvo apenas neste dispositivo.',
        'ru' => 'Сохраняется только на этом устройстве.', 'it' => 'Salvato solo su questo dispositivo.',
        'id' => 'Hanya tersimpan di perangkat ini.',
    ],
];

/**
 * 第二批 4 语言（pt / ru / it / id）的界面短文案。
 * 只补导航、按钮、小节标题和首页引导句；长句子继续回退英文，不塞机翻。
 * 按语言组织，T() 优先查这里，缺失才回退 I18N / 英文。
 */
const I18N_12 = [
    'pt' => [
        'nav_home' => 'Início', 'nav_colors' => 'Cores', 'lang_label' => 'Idioma', // 修历史西里尔 і 混入
        'home_h1' => 'Cores bonitas que todo mundo consegue ver', // 料8（PENDING_NATIVE_REVIEW）
        'home_lead' => 'Crie paletas harmoniosas cujos contrastes atendem à WCAG 2.2 e continuam distinguíveis em caso de daltonismo — de graça e sem cadastro.',
        'home_featured' => 'Todas as cores', 'home_browse' => 'Explorar',
        'btn_directory' => 'Diretório A–Z', 'btn_cmyk' => 'Tabela CMYK',
        'h_analogous' => 'Cores análogas', 'h_schemes' => 'Esquemas prontos',
        'h_other_rel' => 'Outras relações de cor', 'h_comp_split' => 'Complementar / dividida',
        'h_triadic' => 'Triádico', 'h_mono' => 'Monocromático',
        'h_values' => 'Valores da cor', 'h_code' => 'Código pronto para copiar',
        'h_contrast' => 'Contraste de texto (WCAG)', 'h_about' => 'Sobre esta cor',
        'h_try' => 'Teste qualquer cor', 'h_related' => 'Cores relacionadas',
        'h_names' => 'Nomes em outros idiomas', 'h_profile' => 'Perfil da cor',
        'white_text' => 'Texto branco', 'black_text' => 'Texto preto',
        'btn_copy' => 'Copiar', 'btn_copy_css' => 'Copiar CSS', 'btn_download' => 'Baixar .css',
        'scheme_soft' => 'Camada suave', 'scheme_accent' => 'Base + destaque',
    ],
    'ru' => [
        'nav_home' => 'Главная', 'nav_colors' => 'Цвета', 'lang_label' => 'Язык',
        'home_h1' => 'Выберите цвет — получите готовую палитру.',
        'home_lead' => 'Аналогичные цвета, дополнительные акценты, все значения и контраст WCAG для каждого цвета в каталоге.',
        'home_featured' => 'Все цвета', 'home_browse' => 'Смотреть',
        'btn_directory' => 'Каталог A–Z', 'btn_cmyk' => 'Таблица CMYK',
        'h_analogous' => 'Аналогичные цвета', 'h_schemes' => 'Готовые схемы',
        'h_other_rel' => 'Другие сочетания', 'h_comp_split' => 'Дополнительный / разделённый',
        'h_triadic' => 'Триада', 'h_mono' => 'Монохромный',
        'h_values' => 'Значения цвета', 'h_code' => 'Готовый код',
        'h_contrast' => 'Контраст текста (WCAG)', 'h_about' => 'Об этом цвете',
        'h_try' => 'Любой цвет', 'h_related' => 'Похожие цвета',
        'h_names' => 'Названия на других языках', 'h_profile' => 'Профиль цвета',
        'white_text' => 'Белый текст', 'black_text' => 'Чёрный текст',
        'btn_copy' => 'Копировать', 'btn_copy_css' => 'Копировать CSS', 'btn_download' => 'Скачать .css',
        'scheme_soft' => 'Мягкий слой', 'scheme_accent' => 'База + акцент',
    ],
    'it' => [
        'nav_home' => 'Home', 'nav_colors' => 'Colori', 'lang_label' => 'Lingua',
        'home_h1' => 'Scegli un colore e ottieni una palette pronta da usare.',
        'home_lead' => 'Colori analoghi, accenti complementari, conversioni e contrasto WCAG per ogni colore del catalogo.',
        'home_featured' => 'Tutti i colori', 'home_browse' => 'Esplora',
        'btn_directory' => 'Elenco A–Z', 'btn_cmyk' => 'Tabella CMYK',
        'h_analogous' => 'Colori analoghi', 'h_schemes' => 'Schemi pronti',
        'h_other_rel' => 'Altre relazioni', 'h_comp_split' => 'Complementare / diviso',
        'h_triadic' => 'Triadico', 'h_mono' => 'Monocromatico',
        'h_values' => 'Valori del colore', 'h_code' => 'Codice pronto',
        'h_contrast' => 'Contrasto del testo (WCAG)', 'h_about' => 'Informazioni sul colore',
        'h_try' => 'Prova un colore', 'h_related' => 'Colori correlati',
        'h_names' => 'Nomi in altre lingue', 'h_profile' => 'Profilo del colore',
        'white_text' => 'Testo bianco', 'black_text' => 'Testo nero',
        'btn_copy' => 'Copia', 'btn_copy_css' => 'Copia CSS', 'btn_download' => 'Scarica .css',
        'scheme_soft' => 'Strato morbido', 'scheme_accent' => 'Base + accento',
    ],
    'id' => [
        'nav_home' => 'Beranda', 'nav_colors' => 'Warna', 'lang_label' => 'Bahasa',
        'home_h1' => 'Pilih satu warna, dapatkan palet siap pakai.',
        'home_lead' => 'Warna analog, aksen komplementer, konversi nilai dan kontras WCAG untuk setiap warna di direktori.',
        'home_featured' => 'Semua warna', 'home_browse' => 'Jelajahi',
        'btn_directory' => 'Direktori A–Z', 'btn_cmyk' => 'Tabel CMYK',
        'h_analogous' => 'Warna analog', 'h_schemes' => 'Skema siap pakai',
        'h_other_rel' => 'Hubungan warna lain', 'h_comp_split' => 'Komplementer / terpisah',
        'h_triadic' => 'Triadik', 'h_mono' => 'Monokromatik',
        'h_values' => 'Nilai warna', 'h_code' => 'Kode siap salin',
        'h_contrast' => 'Kontras teks (WCAG)', 'h_about' => 'Tentang warna ini',
        'h_try' => 'Coba warna apa pun', 'h_related' => 'Warna terkait',
        'h_names' => 'Nama dalam bahasa lain', 'h_profile' => 'Profil warna',
        'white_text' => 'Teks putih', 'black_text' => 'Teks hitam',
        'btn_copy' => 'Salin', 'btn_copy_css' => 'Salin CSS', 'btn_download' => 'Unduh .css',
        'scheme_soft' => 'Lapisan lembut', 'scheme_accent' => 'Dasar + aksen',
    ],
];

/**
 * 第三批 12 语言（nl / pl / tr / cs / ar / hi / vi / fa / uk / th / bn / ms）界面短文案。
 * 只补高置信度的短词与短语；长句、科普、meta 说明一律回退英文，不塞机翻污染页面。
 * T() 优先查这里，缺失才依次回退 I18N_EXTRA / I18N_12 / I18N / 英文。
 * 数据层：这 12 国各约 74 个本国名字，与 pt / ru / it / id 同一水平。
 */
const I18N_24 = [
    'nl' => [
        'nav_home'=>'Home','nav_colors'=>'Kleuren','lang_label'=>'Taal',
        'home_h1'=>'Kies een kleur en krijg een direct bruikbaar palet.',
        'home_lead'=>'Analoge kleuren, complementaire accenten, alle kleurwaarden en WCAG-contrast voor elke kleur.',
        'home_featured'=>'Alle kleuren','home_browse'=>'Ontdekken',
        'btn_directory'=>'A–Z kleurenlijst','btn_cmyk'=>'CMYK-tabel',
        'val_title'=>'Kleurwaarden tabel','val_all'=>'Alle','val_search'=>'Zoek naam of HEX','val_rows'=>'kleuren',
        'h_values'=>'Kleurwaarden','h_analogous'=>'Analoge kleuren','h_related'=>'Verwante kleuren','h_profile'=>'Kleurprofiel',
        'h_contrast'=>'Tekstcontrast (WCAG)','h_about'=>'Over deze kleur','h_try'=>'Probeer een kleur',
        'btn_copy'=>'Kopiëren','footer_text'=>'Kleurnamen, paletten en contrastwaarden',
        'fam_achromatic'=>'Achromatisch','fam_red'=>'Rood','fam_orange'=>'Oranje','fam_yellow'=>'Geel',
        'fam_green'=>'Groen','fam_cyan'=>'Cyaan','fam_blue'=>'Blauw','fam_purple'=>'Paars',
        'fam_magenta'=>'Magenta','fam_pink'=>'Roze','fam_brown'=>'Bruin','fam_other'=>'Overig',
    ],
    'pl' => [
        'nav_home'=>'Start','nav_colors'=>'Kolory','lang_label'=>'Język',
        'home_h1'=>'Wybierz kolor i otrzymaj gotową paletę.',
        'home_lead'=>'Kolory analogiczne, akcenty dopełniające, wartości kolorów i kontrast WCAG dla każdego koloru.',
        'home_featured'=>'Wszystkie kolory','home_browse'=>'Przeglądaj',
        'btn_directory'=>'Katalog A–Z','btn_cmyk'=>'Tabela CMYK',
        'val_title'=>'Tabela wartości kolorów','val_all'=>'Wszystkie','val_search'=>'Szukaj nazwy lub HEX','val_rows'=>'kolorów',
        'h_values'=>'Wartości koloru','h_analogous'=>'Kolory analogiczne','h_related'=>'Podobne kolory','h_profile'=>'Profil koloru',
        'h_contrast'=>'Kontrast tekstu (WCAG)','h_about'=>'O tym kolorze','h_try'=>'Dowolny kolor',
        'btn_copy'=>'Kopiuj','footer_text'=>'Nazwy kolorów, palety i kontrast',
        'fam_achromatic'=>'Achromatyczny','fam_red'=>'Czerwony','fam_orange'=>'Pomarańczowy','fam_yellow'=>'Żółty',
        'fam_green'=>'Zielony','fam_cyan'=>'Cyjan','fam_blue'=>'Niebieski','fam_purple'=>'Fioletowy',
        'fam_magenta'=>'Magenta','fam_pink'=>'Różowy','fam_brown'=>'Brązowy','fam_other'=>'Inne',
    ],
    'tr' => [
        'nav_home'=>'Ana sayfa','nav_colors'=>'Renkler','lang_label'=>'Dil',
        'home_h1'=>'Bir renk seçin, kullanıma hazır bir palet alın.',
        'home_lead'=>'Her renk için analog renkler, tamamlayıcı vurgular, renk değerleri ve WCAG kontrastı.',
        'home_featured'=>'Tüm renkler','home_browse'=>'Keşfet',
        'btn_directory'=>'A–Z renk dizini','btn_cmyk'=>'CMYK tablosu',
        'val_title'=>'Renk değerleri tablosu','val_all'=>'Tümü','val_search'=>'Ad veya HEX ara','val_rows'=>'renk',
        'h_values'=>'Renk değerleri','h_analogous'=>'Analog renkler','h_related'=>'İlgili renkler','h_profile'=>'Renk profili',
        'h_contrast'=>'Metin kontrastı (WCAG)','h_about'=>'Bu renk hakkında','h_try'=>'Herhangi bir renk dene',
        'btn_copy'=>'Kopyala','footer_text'=>'Renk adları, paletler ve kontrast',
        'fam_achromatic'=>'Akromatik','fam_red'=>'Kırmızı','fam_orange'=>'Turuncu','fam_yellow'=>'Sarı',
        'fam_green'=>'Yeşil','fam_cyan'=>'Camgöbeği','fam_blue'=>'Mavi','fam_purple'=>'Mor',
        'fam_magenta'=>'Macenta','fam_pink'=>'Pembe','fam_brown'=>'Kahverengi','fam_other'=>'Diğer',
    ],
    'cs' => [
        'nav_home'=>'Domů','nav_colors'=>'Barvy','lang_label'=>'Jazyk',
        'home_h1'=>'Vyberte barvu a zіskejte hotovou paletu.',
        'home_lead'=>'Analogické barvy, doplňkové akcenty, hodnoty barev a WCAG kontrast pro každou barvu.',
        'home_featured'=>'Všechny barvy','home_browse'=>'Procházet',
        'btn_directory'=>'A–Z seznam barev','btn_cmyk'=>'Tabulka CMYK',
        'val_title'=>'Tabulka hodnot barev','val_all'=>'Vše','val_search'=>'Hledat název nebo HEX','val_rows'=>'barev',
        'h_values'=>'Hodnoty barvy','h_analogous'=>'Analogické barvy','h_related'=>'Podobné barvy','h_profile'=>'Profil barvy',
        'h_contrast'=>'Kontrast textu (WCAG)','h_about'=>'O této barvě','h_try'=>'Zkuste libovolnou barvu',
        'btn_copy'=>'Kopіrovat','footer_text'=>'Názvy barev, palety a kontrast',
        'fam_achromatic'=>'Achromatická','fam_red'=>'Červená','fam_orange'=>'Oranžová','fam_yellow'=>'Žlutá',
        'fam_green'=>'Zelená','fam_cyan'=>'Azurová','fam_blue'=>'Modrá','fam_purple'=>'Fialová',
        'fam_magenta'=>'Purpurová','fam_pink'=>'Růžová','fam_brown'=>'Hnědá','fam_other'=>'Ostatnі',
    ],
    'ar' => [
        'nav_home'=>'الرئيسية','nav_colors'=>'الألوان','lang_label'=>'اللغة',
        'home_h1'=>'اختر لونًا واحصل على لوحة جاهزة للاستخدام.',
        'home_lead'=>'ألوان متجاورة، لمسات مكمّلة، قيم الألوان وتباين WCAG لكل لون.',
        'home_featured'=>'كل الألوان','home_browse'=>'تصفح',
        'btn_directory'=>'دليل الألوان','btn_cmyk'=>'جدول CMYK',
        'val_title'=>'جدول قيم الألوان','val_all'=>'الكل','val_search'=>'ابحث بالاسم أو HEX','val_rows'=>'لونًا',
        'h_values'=>'قيم اللون','h_analogous'=>'ألوان متجاورة','h_related'=>'ألوان قريبة','h_profile'=>'ملف اللون',
        'h_contrast'=>'تباين النص (WCAG)','h_about'=>'عن هذا اللون','h_try'=>'جرّب أي لون',
        'btn_copy'=>'نسخ','footer_text'=>'أسماء الألوان واللوحات والتباين',
        'fam_achromatic'=>'محايد','fam_red'=>'أحمر','fam_orange'=>'برتقالي','fam_yellow'=>'أصفر',
        'fam_green'=>'أخضر','fam_cyan'=>'سماوي','fam_blue'=>'أزرق','fam_purple'=>'بنفسجي',
        'fam_magenta'=>'أرجواني','fam_pink'=>'وردي','fam_brown'=>'بني','fam_other'=>'أخرى',
    ],
    'hi' => [
        'nav_home'=>'होम','nav_colors'=>'रंग','lang_label'=>'भाषा',
        'home_h1'=>'एक रंग चुनें, तैयार पैलेट पाएँ।',
        'home_lead'=>'हर रंग के लिए सदृश रंग, पूरक रंग, रंग मान और WCAG कंट्रास्ट।',
        'home_featured'=>'सभी रंग','home_browse'=>'देखें',
        'btn_directory'=>'A–Z रंग सूची','btn_cmyk'=>'CMYK तालिका',
        'val_title'=>'रंग मान तालिका','val_all'=>'सभी','val_search'=>'नाम या HEX खोजें','val_rows'=>'रंग',
        'h_values'=>'रंग मान','h_analogous'=>'सदृश रंग','h_related'=>'नज़दीकी रंग','h_profile'=>'रंग प्रोफ़ाइल',
        'h_contrast'=>'पाठ कंट्रास्ट (WCAG)','h_about'=>'इस रंग के बारे में','h_try'=>'कोई भी रंग आज़माएँ',
        'btn_copy'=>'कॉपी करें','footer_text'=>'रंग नाम, पैलेट और कंट्रास्ट',
        'fam_achromatic'=>'वर्णहीन','fam_red'=>'लाल','fam_orange'=>'नारंगी','fam_yellow'=>'पीला',
        'fam_green'=>'हरा','fam_cyan'=>'सियान','fam_blue'=>'नीला','fam_purple'=>'बैंगनी',
        'fam_magenta'=>'मैजेंटा','fam_pink'=>'गुलाबी','fam_brown'=>'भूरा','fam_other'=>'अन्य',
    ],
    'vi' => [
        'nav_home'=>'Trang chủ','nav_colors'=>'Màu sắc','lang_label'=>'Ngôn ngữ',
        'home_h1'=>'Chọn một màu, nhận bảng phối dùng ngay.',
        'home_lead'=>'Màu tương đồng, điểm nhấn bổ sung, giá trị màu và độ tương phản WCAG cho mọi màu.',
        'home_featured'=>'Tất cả màu','home_browse'=>'Khám phá',
        'btn_directory'=>'Danh mục A–Z','btn_cmyk'=>'Bảng CMYK',
        'val_title'=>'Bảng giá trị màu','val_all'=>'Tất cả','val_search'=>'Tìm tên hoặc HEX','val_rows'=>'màu',
        'h_values'=>'Giá trị màu','h_analogous'=>'Màu tương đồng','h_related'=>'Màu liên quan','h_profile'=>'Hồ sơ màu',
        'h_contrast'=>'Tương phản chữ (WCAG)','h_about'=>'Về màu này','h_try'=>'Thử màu bất kỳ',
        'btn_copy'=>'Sao chép','footer_text'=>'Tên màu, bảng phối và độ tương phản',
        'fam_achromatic'=>'Không màu','fam_red'=>'Đỏ','fam_orange'=>'Cam','fam_yellow'=>'Vàng',
        'fam_green'=>'Xanh lá','fam_cyan'=>'Xanh lam nhạt','fam_blue'=>'Xanh dương','fam_purple'=>'Tіm',
        'fam_magenta'=>'Đỏ tіa','fam_pink'=>'Hồng','fam_brown'=>'Nâu','fam_other'=>'Khác',
    ],
    'fa' => [
        'nav_home'=>'خانه','nav_colors'=>'رنگ‌ها','lang_label'=>'زبان',
        'home_h1'=>'یک رنگ انتخاب کنید، پالتی آماده بگیرید.',
        'home_lead'=>'رنگ‌های همجوار، تأکیدهای مکمل، مقادیر رنگ و کنتراست WCAG برای هر رنگ.',
        'home_featured'=>'همه رنگ‌ها','home_browse'=>'مرور',
        'btn_directory'=>'فهرست رنگ‌ها','btn_cmyk'=>'جدول CMYK',
        'val_title'=>'جدول مقادیر رنگ','val_all'=>'همه','val_search'=>'جستجوی نام یا HEX','val_rows'=>'رنگ',
        'h_values'=>'مقادیر رنگ','h_analogous'=>'رنگ‌های همجوار','h_related'=>'رنگ‌های نزدیک','h_profile'=>'پروفایل رنگ',
        'h_contrast'=>'کنتراست متن (WCAG)','h_about'=>'درباره این رنگ','h_try'=>'رنگ دلخواه را امتحان کنید',
        'btn_copy'=>'کپی','footer_text'=>'نام رنگ‌ها، پالت‌ها و کنتراست',
        'fam_achromatic'=>'بی‌رنگ','fam_red'=>'قرمز','fam_orange'=>'نارنجی','fam_yellow'=>'زرد',
        'fam_green'=>'سبز','fam_cyan'=>'فیروزه‌ای','fam_blue'=>'آبی','fam_purple'=>'بنفش',
        'fam_magenta'=>'سرخ ارغوانی','fam_pink'=>'صورتی','fam_brown'=>'قهوه‌ای','fam_other'=>'سایر',
    ],
    'uk' => [
        'nav_home'=>'Головна','nav_colors'=>'Кольори','lang_label'=>'Мова',
        'home_h1'=>'Оберіть колір — отримайте готову палітру.',
        'home_lead'=>'Аналогічні кольори, додаткові акценти, значення кольорів і контраст WCAG для кожного кольору.',
        'home_featured'=>'Усі кольори','home_browse'=>'Переглянути',
        'btn_directory'=>'Каталог A–Z','btn_cmyk'=>'Таблиця CMYK',
        'val_title'=>'Таблиця значень кольору','val_all'=>'Усі','val_search'=>'Пошук назви або HEX','val_rows'=>'кольорів',
        'h_values'=>'Значення кольору','h_analogous'=>'Аналогічні кольори','h_related'=>'Схожі кольори','h_profile'=>'Профіль кольору',
        'h_contrast'=>'Контраст тексту (WCAG)','h_about'=>'Про цей колір','h_try'=>'Спробуйте будь-який колір',
        'btn_copy'=>'Копіювати','footer_text'=>'Назви кольорів, палітри та контраст',
        'fam_achromatic'=>'Ахроматичний','fam_red'=>'Червоний','fam_orange'=>'Оранжевий','fam_yellow'=>'Жовтий',
        'fam_green'=>'Зелений','fam_cyan'=>'Блакитний','fam_blue'=>'Синій','fam_purple'=>'Фіолетовий',
        'fam_magenta'=>'Пурпуровий','fam_pink'=>'Рожевий','fam_brown'=>'Коричневий','fam_other'=>'Інші',
    ],
    'th' => [
        'nav_home'=>'หน้าแรก','nav_colors'=>'สี','lang_label'=>'ภาษา',
        'home_h1'=>'เลือกสี รับชุดสีที่ใช้ได้ทันที',
        'home_lead'=>'สีที่ใกล้เคียง สีเสริม ค่าสี และความเปรียบต่าง WCAG สำหรับทุกสี',
        'home_featured'=>'สีทั้งหมด','home_browse'=>'สำรวจ',
        'btn_directory'=>'สารบัญสี A–Z','btn_cmyk'=>'ตาราง CMYK',
        'val_title'=>'ตารางค่าสี','val_all'=>'ทั้งหมด','val_search'=>'ค้นหาชื่อหรือ HEX','val_rows'=>'สี',
        'h_values'=>'ค่าสี','h_analogous'=>'สีที่ใกล้เคียง','h_related'=>'สีที่เกี่ยวข้อง','h_profile'=>'ข้อมูลสี',
        'h_contrast'=>'ความเปรียบต่างของข้อความ (WCAG)','h_about'=>'เกี่ยวกับสีนี้','h_try'=>'ลองสีอะไรก็ได้',
        'btn_copy'=>'คัดลอก','footer_text'=>'ชื่อสี ชุดสี และความเปรียบต่าง',
        'fam_achromatic'=>'ไร้สี','fam_red'=>'แดง','fam_orange'=>'ส้ม','fam_yellow'=>'เหลือง',
        'fam_green'=>'เขียว','fam_cyan'=>'ฟ้า','fam_blue'=>'น้ำเงิน','fam_purple'=>'ม่วง',
        'fam_magenta'=>'ม่วงแดง','fam_pink'=>'ชมพู','fam_brown'=>'น้ำตาล','fam_other'=>'อื่น ๆ',
    ],
    'bn' => [
        'nav_home'=>'হোম','nav_colors'=>'রঙ','lang_label'=>'ভাষা',
        'home_h1'=>'একটি রঙ বেছে নিন, ব্যবহারযোগ্য প্যালেট পান।',
        'home_lead'=>'প্রতিটি রঙের জন্য সদৃশ রঙ, পরিপূরক রঙ, রঙের মান ও WCAG কনট্রাস্ট।',
        'home_featured'=>'সব রঙ','home_browse'=>'দেখুন',
        'btn_directory'=>'A–Z রঙ তালিকা','btn_cmyk'=>'CMYK ছক',
        'val_title'=>'রঙের মান ছক','val_all'=>'সব','val_search'=>'নাম বা HEX খুঁজুন','val_rows'=>'রঙ',
        'h_values'=>'রঙের মান','h_analogous'=>'সদৃশ রঙ','h_related'=>'কাছের রঙ','h_profile'=>'রঙের প্রোফাইল',
        'h_contrast'=>'লেখার কনট্রাস্ট (WCAG)','h_about'=>'এই রঙ সম্পর্কে','h_try'=>'যেকোনো রঙ চেষ্টা করুন',
        'btn_copy'=>'কপি','footer_text'=>'রঙের নাম, প্যালেট ও কনট্রাস্ট',
        'fam_achromatic'=>'বর্ণহীন','fam_red'=>'লাল','fam_orange'=>'কমলা','fam_yellow'=>'হলুদ',
        'fam_green'=>'সবুজ','fam_cyan'=>'সায়ান','fam_blue'=>'নীল','fam_purple'=>'বেগুনি',
        'fam_magenta'=>'ম্যাজেন্টা','fam_pink'=>'গোলাপি','fam_brown'=>'বাদামি','fam_other'=>'অন্যান্য',
    ],
    'ms' => [
        'nav_home'=>'Utama','nav_colors'=>'Warna','lang_label'=>'Bahasa',
        'home_h1'=>'Pilih satu warna, dapatkan palet sedia guna.',
        'home_lead'=>'Warna analog, aksen pelengkap, nilai warna dan kontras WCAG untuk setiap warna.',
        'home_featured'=>'Semua warna','home_browse'=>'Terokai',
        'btn_directory'=>'Direktori A–Z','btn_cmyk'=>'Jadual CMYK',
        'val_title'=>'Jadual nilai warna','val_all'=>'Semua','val_search'=>'Cari nama atau HEX','val_rows'=>'warna',
        'h_values'=>'Nilai warna','h_analogous'=>'Warna analog','h_related'=>'Warna berkaitan','h_profile'=>'Profil warna',
        'h_contrast'=>'Kontras teks (WCAG)','h_about'=>'Tentang warna ini','h_try'=>'Cuba sebarang warna',
        'btn_copy'=>'Salin','footer_text'=>'Nama warna, palet dan kontras',
        'fam_achromatic'=>'Akromatik','fam_red'=>'Merah','fam_orange'=>'Jingga','fam_yellow'=>'Kuning',
        'fam_green'=>'Hijau','fam_cyan'=>'Sian','fam_blue'=>'Biru','fam_purple'=>'Ungu',
        'fam_magenta'=>'Magenta','fam_pink'=>'Merah jambu','fam_brown'=>'Coklat','fam_other'=>'Lain-lain',
    ],
];

/**
 * 追加界面文案：色系名、明度、颜色档案字段名、别名/同色系标题、页脚、
 * 综合色值总表，以及「每色不同」的使用建议句模板。
 * 12 语言齐全；{占位符} 由 colorLead() 用本页数据替换。
 * 颜色数值本身（HEX/RGB/HSL/…）是通用符号，不需要翻译。
 */
const I18N_EXTRA = [
    'h_profile'      => ['en'=>'Color profile','es'=>'Perfil del color','de'=>'Farbprofil','fr'=>'Profil de la couleur','cn'=>'颜色档案','tw'=>'顏色檔案','jp'=>'色のプロフィール','kr'=>'색 프로필','pt'=>'Perfil da cor','ru'=>'Профиль цвета','it'=>'Profilo del colore','id'=>'Profil warna'],
    'fam_achromatic' => ['en'=>'Achromatic','es'=>'Acromático','de'=>'Achromatisch','fr'=>'Achromatique','cn'=>'无彩色','tw'=>'無彩色','jp'=>'無彩色','kr'=>'무채색','pt'=>'Acromático','ru'=>'Ахроматический','it'=>'Acromatico','id'=>'Akromatik'],
    'fam_red'        => ['en'=>'Red','es'=>'Rojo','de'=>'Rot','fr'=>'Rouge','cn'=>'红色','tw'=>'紅色','jp'=>'赤','kr'=>'빨간색','pt'=>'Vermelho','ru'=>'Красный','it'=>'Rosso','id'=>'Merah'],
    'fam_orange'     => ['en'=>'Orange','es'=>'Naranja','de'=>'Orange','fr'=>'Orange','cn'=>'橙色','tw'=>'橙色','jp'=>'オレンジ','kr'=>'주황색','pt'=>'Laranja','ru'=>'Оранжевый','it'=>'Arancione','id'=>'Oranye'],
    'fam_yellow'     => ['en'=>'Yellow','es'=>'Amarillo','de'=>'Gelb','fr'=>'Jaune','cn'=>'黄色','tw'=>'黃色','jp'=>'黄','kr'=>'노란색','pt'=>'Amarelo','ru'=>'Жёлтый','it'=>'Giallo','id'=>'Kuning'],
    'fam_green'      => ['en'=>'Green','es'=>'Verde','de'=>'Grün','fr'=>'Vert','cn'=>'绿色','tw'=>'綠色','jp'=>'緑','kr'=>'초록색','pt'=>'Verde','ru'=>'Зелёный','it'=>'Verde','id'=>'Hijau'],
    'fam_cyan'       => ['en'=>'Cyan','es'=>'Cian','de'=>'Cyan','fr'=>'Cyan','cn'=>'青色','tw'=>'青色','jp'=>'シアン','kr'=>'청록색','pt'=>'Ciano','ru'=>'Голубой','it'=>'Ciano','id'=>'Sian'],
    'fam_blue'       => ['en'=>'Blue','es'=>'Azul','de'=>'Blau','fr'=>'Bleu','cn'=>'蓝色','tw'=>'藍色','jp'=>'青','kr'=>'파란색','pt'=>'Azul','ru'=>'Синий','it'=>'Blu','id'=>'Biru'],
    'fam_purple'     => ['en'=>'Purple','es'=>'Púrpura','de'=>'Violett','fr'=>'Violet','cn'=>'紫色','tw'=>'紫色','jp'=>'紫','kr'=>'보라색','pt'=>'Roxo','ru'=>'Фиолетовый','it'=>'Viola','id'=>'Ungu'],
    'fam_magenta'    => ['en'=>'Magenta','es'=>'Magenta','de'=>'Magenta','fr'=>'Magenta','cn'=>'品红','tw'=>'洋紅','jp'=>'マゼンタ','kr'=>'자홍색','pt'=>'Magenta','ru'=>'Пурпурный','it'=>'Magenta','id'=>'Magenta'],
    'fam_pink'       => ['en'=>'Pink','es'=>'Rosa','de'=>'Rosa','fr'=>'Rose','cn'=>'粉色','tw'=>'粉色','jp'=>'ピンク','kr'=>'분홍색','pt'=>'Rosa','ru'=>'Розовый','it'=>'Rosa','id'=>'Merah muda'],
    'fam_brown'      => ['en'=>'Brown','es'=>'Marrón','de'=>'Braun','fr'=>'Brun','cn'=>'棕色','tw'=>'棕色','jp'=>'茶色','kr'=>'갈색','pt'=>'Marrom','ru'=>'Коричневый','it'=>'Marrone','id'=>'Coklat'],
    'fam_other'      => ['en'=>'Other','es'=>'Otros','de'=>'Sonstige','fr'=>'Autres','cn'=>'其他','tw'=>'其他','jp'=>'その他','kr'=>'기타','pt'=>'Outros','ru'=>'Прочие','it'=>'Altri','id'=>'Lainnya'],
    'lt_dark'        => ['en'=>'dark','es'=>'oscura','de'=>'dunkel','fr'=>'sombre','cn'=>'偏暗','tw'=>'偏暗','jp'=>'暗め','kr'=>'어두운','pt'=>'escura','ru'=>'тёмная','it'=>'scura','id'=>'gelap'],
    'lt_mid'         => ['en'=>'medium','es'=>'media','de'=>'mittel','fr'=>'moyenne','cn'=>'中等','tw'=>'中等','jp'=>'中間','kr'=>'중간','pt'=>'média','ru'=>'средняя','it'=>'media','id'=>'sedang'],
    'lt_light'       => ['en'=>'light','es'=>'clara','de'=>'hell','fr'=>'claire','cn'=>'偏亮','tw'=>'偏亮','jp'=>'明るめ','kr'=>'밝은','pt'=>'clara','ru'=>'светлая','it'=>'chiara','id'=>'terang'],
    'lt_very-light'  => ['en'=>'very light','es'=>'muy clara','de'=>'sehr hell','fr'=>'très claire','cn'=>'很亮','tw'=>'很亮','jp'=>'非常に明るい','kr'=>'매우 밝은','pt'=>'muito clara','ru'=>'очень светлая','it'=>'molto chiara','id'=>'sangat terang'],
    'prof_family'    => ['en'=>'Family','es'=>'Familia','de'=>'Familie','fr'=>'Famille','cn'=>'色系','tw'=>'色系','jp'=>'色系','kr'=>'색계','pt'=>'Famіlia','ru'=>'Семейство','it'=>'Famiglia','id'=>'Keluarga'],
    'prof_lightness' => ['en'=>'Lightness','es'=>'Luminosidad','de'=>'Helligkeit','fr'=>'Luminosité','cn'=>'明度','tw'=>'明度','jp'=>'明度','kr'=>'명도','pt'=>'Luminosidade','ru'=>'Светлота','it'=>'Luminosità','id'=>'Kecerahan'],
    'prof_standard'  => ['en'=>'Standard name','es'=>'Nombre estándar','de'=>'Standardname','fr'=>'Nom standard','cn'=>'标准色名','tw'=>'標準色名','jp'=>'標準色名','kr'=>'표준 색명','pt'=>'Nome padrão','ru'=>'Стандартное имя','it'=>'Nome standard','id'=>'Nama standar'],
    'prof_source'    => ['en'=>'Source','es'=>'Fuente','de'=>'Quelle','fr'=>'Source','cn'=>'来源','tw'=>'來源','jp'=>'出典','kr'=>'출처','pt'=>'Fonte','ru'=>'Источник','it'=>'Fonte','id'=>'Sumber'],
    'prof_confidence'=> ['en'=>'Confidence','es'=>'Confianza','de'=>'Konfidenz','fr'=>'Confiance','cn'=>'置信度','tw'=>'置信度','jp'=>'信頼度','kr'=>'신뢰도','pt'=>'Confiança','ru'=>'Достоверность','it'=>'Affidabilità','id'=>'Keyakinan'],
    'prof_names'     => ['en'=>'Names total','es'=>'Nombres en total','de'=>'Namen insgesamt','fr'=>'Noms au total','cn'=>'名字总数','tw'=>'名字總數','jp'=>'名前の総数','kr'=>'이름 총수','pt'=>'Total de nomes','ru'=>'Всего названий','it'=>'Nomi totali','id'=>'Total nama'],
    'prof_langs'     => ['en'=>'Languages','es'=>'Idiomas','de'=>'Sprachen','fr'=>'Langues','cn'=>'有名字的语言数','tw'=>'有名字的語言數','jp'=>'名前のある言語数','kr'=>'이름이 있는 언어 수','pt'=>'Idiomas com nome','ru'=>'Языков с названием','it'=>'Lingue con nome','id'=>'Bahasa dengan nama'],
    'prof_recommended'=> ['en'=>'Recommended text','es'=>'Texto recomendado','de'=>'Empfohlener Text','fr'=>'Texte recommandé','cn'=>'推荐文字色','tw'=>'推薦文字色','jp'=>'推奨文字色','kr'=>'추천 글자색','pt'=>'Texto recomendado','ru'=>'Рекомендуемый текст','it'=>'Testo consigliato','id'=>'Teks yang disarankan'],
    'h_aliases'      => ['en'=>'Other names for this color','es'=>'Otros nombres de este color','de'=>'Weitere Namen dieser Farbe','fr'=>'Autres noms de cette couleur','cn'=>'这个颜色的其他名字','tw'=>'這個顏色的其他名字','jp'=>'この色の他の名前','kr'=>'이 색의 다른 이름','pt'=>'Outros nomes desta cor','ru'=>'Другие названия этого цвета','it'=>'Altri nomi di questo colore','id'=>'Nama lain warna ini'],
    'h_same_family'  => ['en'=>'Same color family','es'=>'Misma familia de color','de'=>'Gleiche Farbfamilie','fr'=>'Même famille de couleurs','cn'=>'同色系的其他颜色','tw'=>'同色系的其他顏色','jp'=>'同じ色系の色','kr'=>'같은 색계의 색','pt'=>'Mesma famіlia de cores','ru'=>'Цвета того же семейства','it'=>'Altri colori della stessa famiglia','id'=>'Warna satu keluarga'],
    'h_usage'        => ['en'=>'How to use this color','es'=>'Cómo usar este color','de'=>'So nutzen Sie diese Farbe','fr'=>'Comment utiliser cette couleur','cn'=>'这个颜色怎么用','tw'=>'這個顏色怎麼用','jp'=>'この色の使い方','kr'=>'이 색 쓰는 법','pt'=>'Como usar esta cor','ru'=>'Как использовать этот цвет','it'=>'Come usare questo colore','id'=>'Cara memakai warna ini'],
    'near_none'      => ['en'=>'no closer recorded color in this directory','es'=>'no hay otro color más cercano en este directorio','de'=>'keine nähere erfasste Farbe in diesem Verzeichnis','fr'=>'aucune autre couleur plus proche dans ce répertoire','cn'=>'本站没有更接近的已收录颜色','tw'=>'本站沒有更接近的已收錄顏色','jp'=>'このサイトでこれより近い色は見つかりませんでした','kr'=>'이 사이트에서 더 가까운 색은 없습니다','pt'=>'nenhuma outra cor mais próxima neste diretório','ru'=>'в этом каталоге нет более близкого цвета','it'=>'nessun altro colore più vicino in questo catalogo','id'=>'tidak ada warna tercatat yang lebih dekat di direktori ini'],
    'h_palette_links'=> ['en'=>'Colors in this palette with their own page','es'=>'Colores de esta paleta con página propia','de'=>'Farben dieser Palette mit eigener Seite','fr'=>'Couleurs de cette palette ayant leur propre page','cn'=>'本页配色里已收录的颜色','tw'=>'本頁配色裡已收錄的顏色','jp'=>'このパレット内の収録色','kr'=>'이 팔레트 안의 수록 색','pt'=>'Cores desta paleta com página própria','ru'=>'Цвета этой палитры со своей страницей','it'=>'Colori di questa tavolozza con pagina propria','id'=>'Warna dalam palet ini yang punya halaman sendiri'],
    'footer_text'    => ['en'=>'Color names, palettes and contrast values','es'=>'Nombres de colores, paletas y contraste','de'=>'Farbnamen, Paletten und Kontrastwerte','fr'=>'Noms de couleurs, palettes et contraste','cn'=>'颜色名、配色方案与对比度','tw'=>'顏色名、配色方案與對比度','jp'=>'色名・パレット・コントラスト','kr'=>'색 이름·팔레트·대비','pt'=>'Nomes de cores, paletas e contraste','ru'=>'Названия цветов, палитры и контраст','it'=>'Nomi dei colori, palette e contrasto','id'=>'Nama warna, palet dan kontras'],
    'std_yes'        => ['en'=>'a W3C CSS Color 4 standard name','es'=>'un nombre estándar W3C CSS Color 4','de'=>'ein W3C-CSS-Color-4-Standardname','fr'=>'un nom standard W3C CSS Color 4','cn'=>'W3C CSS Color 4 标准色名','tw'=>'W3C CSS Color 4 標準色名','jp'=>'W3C CSS Color 4 の標準色名','kr'=>'W3C CSS Color 4 표준 색명','pt'=>'um nome padrão W3C CSS Color 4','ru'=>'стандартное имя W3C CSS Color 4','it'=>'un nome standard W3C CSS Color 4','id'=>'nama standar W3C CSS Color 4'],
    'std_no'         => ['en'=>'a name recorded in this directory','es'=>'un nombre registrado en este directorio','de'=>'ein im Verzeichnis erfasster Name','fr'=>'un nom enregistré dans ce répertoire','cn'=>'本站收录的颜色名','tw'=>'本站收錄的顏色名','jp'=>'当サイトで扱う色名','kr'=>'이 사이트가 정리한 색 이름','pt'=>'um nome registrado neste diretório','ru'=>'название из этого каталога','it'=>'un nome registrato in questo catalogo','id'=>'nama yang tercatat di direktori ini'],
    'wcag_fail'      => ['en'=>'fails AA','es'=>'no cumple AA','de'=>'unter AA','fr'=>'sous AA','cn'=>'未达 AA','tw'=>'未達 AA','jp'=>'AA 未達','kr'=>'AA 미달','pt'=>'abaixo de AA','ru'=>'ниже AA','it'=>'sotto AA','id'=>'di bawah AA'],
    'wcag_aa_large'  => ['en'=>'AA Large','es'=>'AA grande','de'=>'AA groß','fr'=>'AA grand','cn'=>'AA 大字','tw'=>'AA 大字','jp'=>'AA 大文字','kr'=>'AA 큰 글자','pt'=>'AA grande','ru'=>'AA крупный','it'=>'AA grandi','id'=>'AA besar'],
    'lead_1'         => ['en'=>'{name} (#{HEX}) is {std} in the {fam} family, with {lt} lightness and {sat}% saturation.','es'=>'{name} (#{HEX}) es {std} de la familia {fam}, con luminosidad {lt} y saturación {sat}%.','de'=>'{name} (#{HEX}) ist {std} der Familie {fam}, mit {lt} Helligkeit und {sat}% Sättigung.','fr'=>'{name} (#{HEX}) est {std} de la famille {fam}, avec une luminosité {lt} et {sat}% de saturation.','cn'=>'{name}（#{HEX}）是{std}，属于{fam}系，{lt}明度、饱和度 {sat}%。','tw'=>'{name}（#{HEX}）是{std}，屬於{fam}系，{lt}明度、飽和度 {sat}%。','jp'=>'{name}（#{HEX}）は{std}、{fam}色系に属し、明度は{lt}、彩度は{sat}%です。','kr'=>'{name}(#{HEX})은 {std}이며 {fam} 계열에 속하고 명도는 {lt}, 채도는 {sat}%입니다.','pt'=>'{name} (#{HEX}) é {std} da famіlia {fam}, com luminosidade {lt} e saturação de {sat}%.','ru'=>'{name} (#{HEX}) — {std} из семейства {fam}, светлота {lt}, насыщенность {sat}%.','it'=>'{name} (#{HEX}) è {std} della famiglia {fam}, con luminosità {lt} e saturazione {sat}%.','id'=>'{name} (#{HEX}) adalah {std} dari keluarga {fam}, dengan kecerahan {lt} dan saturasi {sat}%.'],
    'lead_2'         => ['en'=>'White text gives {cw}:1 ({cwl}), black {cb}:1 ({cbl}); for body text use {rec}. {nt} names across {nl} languages are recorded for this color.','es'=>'El texto blanco da {cw}:1 ({cwl}), el negro {cb}:1 ({cbl}); para el cuerpo usa {rec}. Hay {nt} nombres en {nl} idiomas para este color.','de'=>'Weißer Text ergibt {cw}:1 ({cwl}), schwarzer {cb}:1 ({cbl}); für Fließtext {rec} verwenden. {nt} Namen in {nl} Sprachen erfasst.','fr'=>'Le texte blanc donne {cw}:1 ({cwl}), le noir {cb}:1 ({cbl}); pour le corps utilisez {rec}. {nt} noms dans {nl} langues enregistrés.','cn'=>'白字对比度 {cw}:1（{cwl}）、黑字 {cb}:1（{cbl}），正文建议用 {rec}；本站为它收录 {nt} 个名字，覆盖 {nl} 种语言。','tw'=>'白字對比度 {cw}:1（{cwl}）、黑字 {cb}:1（{cbl}），正文建議用 {rec}；本站為它收錄 {nt} 個名字，覆蓋 {nl} 種語言。','jp'=>'白文字は {cw}:1（{cwl}）、黒文字は {cb}:1（{cbl}）。本文には {rec} を推奨。この色には {nl} 言語で {nt} 個の名前が収録されています。','kr'=>'흰 글자는 {cw}:1({cwl}), 검은 글자는 {cb}:1({cbl})이며 본문에는 {rec}을 권장합니다. 이 색에는 {nl}개 언어로 {nt}개 이름이 수록되어 있습니다.','pt'=>'Texto branco dá {cw}:1 ({cwl}), preto {cb}:1 ({cbl}); para o corpo use {rec}. Há {nt} nomes em {nl} idiomas para esta cor.','ru'=>'Белый текст даёт {cw}:1 ({cwl}), чёрный {cb}:1 ({cbl}); для основного текста используйте {rec}. Записано {nt} названий на {nl} языках.','it'=>'Il testo bianco dà {cw}:1 ({cwl}), il nero {cb}:1 ({cbl}); per il corpo usa {rec}. Registrati {nt} nomi in {nl} lingue.','id'=>'Teks putih {cw}:1 ({cwl}), hitam {cb}:1 ({cbl}); untuk isi gunakan {rec}. Tercatat {nt} nama dalam {nl} bahasa untuk warna ini.'],
    'lead_3'         => ['en'=>'Closest recorded colors: {near}. {usage}','es'=>'Colores registrados más cercanos: {near}. {usage}','de'=>'Nächstliegende erfasste Farben: {near}. {usage}','fr'=>'Couleurs enregistrées les plus proches : {near}. {usage}','cn'=>'最接近的已收录色：{near}。{usage}','tw'=>'最接近的已收錄色：{near}。{usage}','jp'=>'最も近い収録色：{near}。{usage}','kr'=>'가장 가까운 수록 색: {near}. {usage}','pt'=>'Cores registradas mais próximas: {near}. {usage}','ru'=>'Ближайшие записанные цвета: {near}. {usage}','it'=>'Colori registrati più vicini: {near}. {usage}','id'=>'Warna tercatat terdekat: {near}. {usage}'],
    'usage_neutral'  => ['en'=>'A neutral with no hue — good for backgrounds, dividers and body text.','es'=>'Un neutro sin tono: ideal para fondos, separadores y texto.','de'=>'Ein Neutralton ohne Farbton — gut für Hintergründe, Trennlinien und Fließtext.','fr'=>'Un neutre sans teinte — idéal pour les fonds, séparateurs et le texte.','cn'=>'无彩色，不带色相，适合做背景、分隔线与正文。','tw'=>'無彩色，不帶色相，適合做背景、分隔線與正文。','jp'=>'色相のない無彩色。背景・区切り線・本文に向いています。','kr'=>'색상이 없는 무채색으로 배경·구분선·본문에 적합합니다.','pt'=>'Um neutro sem matiz — bom para fundos, divisores e texto.','ru'=>'Нейтральный без оттенка — подходит для фона, разделителей и текста.','it'=>'Un neutro senza tinta — adatto a sfondi, divisori e testo.','id'=>'Netral tanpa rona — cocok untuk latar, pembatas, dan teks.'],
    'usage_pale'     => ['en'=>'A pale color — best for large backgrounds and soft surfaces, with dark text on top.','es'=>'Un color pálido: ideal para fondos amplios y superficies suaves, con texto oscuro encima.','de'=>'Ein blasser Ton — am besten für große Flächen und weiche Oberflächen, mit dunklem Text darauf.','fr'=>'Une couleur pâle — idéale pour les grands fonds et surfaces douces, avec du texte sombre.','cn'=>'颜色很浅，适合大面积背景与柔和底块，上面配深色文字更清楚。','tw'=>'顏色很淺，適合大面積背景與柔和底塊，上面配深色文字更清楚。','jp'=>'淡い色。大きな背景や柔らかい面に向き、上に濃い文字を置くと読みやすいです。','kr'=>'연한 색으로 넓은 배경과 부드러운 면에 좋으며 위에는 어두운 글자가 잘 읽힙니다.','pt'=>'Uma cor clara — ideal para fundos amplos e superfіcies suaves, com texto escuro por cima.','ru'=>'Светлый цвет — лучше для больших фонов и мягких поверхностей, сверху тёмный текст.','it'=>'Un colore chiaro — ideale per sfondi ampi e superfici morbide, con testo scuro sopra.','id'=>'Warna pucat — cocok untuk latar luas dan permukaan lembut, dengan teks gelap di atasnya.'],
    'usage_vivid'    => ['en'=>'Highly saturated — use it for accents, buttons and icons rather than large fills.','es'=>'Muy saturado: úsalo en acentos, botones e iconos, no en grandes áreas.','de'=>'Sehr gesättigt — lieber für Akzente, Buttons und Icons als für große Flächen.','fr'=>'Très saturé — à utiliser pour les accents, boutons et icônes plutôt que de grandes surfaces.','cn'=>'饱和度偏高，建议用在强调、按钮与图标，不宜大面积铺底。','tw'=>'飽和度偏高，建議用在強調、按鈕與圖示，不宜大面積鋪底。','jp'=>'彩度が高め。強調・ボタン・アイコンに使い、大きな面には向きません。','kr'=>'채도가 높아 강조·버튼·아이콘에 쓰고 넓은 면에는 피하는 편이 좋습니다.','pt'=>'Muito saturado — use em destaques, botões e іcones, não em grandes áreas.','ru'=>'Высокая насыщенность — используйте для акцентов, кнопок и иконок, не для больших заливок.','it'=>'Molto saturo — usalo per accenti, pulsanti e icone, non per grandi aree.','id'=>'Sangat jenuh — pakai untuk aksen, tombol, dan ikon, bukan bidang luas.'],
    'usage_dark'     => ['en'=>'A dark color — works well for text, headings and dark surfaces.','es'=>'Un color oscuro: funciona bien para texto, tіtulos y superficies oscuras.','de'=>'Ein dunkler Ton — gut für Text, Überschriften und dunkle Flächen.','fr'=>'Une couleur sombre — convient au texte, aux titres et aux surfaces sombres.','cn'=>'颜色偏暗，适合做文字、标题与深色底块。','tw'=>'顏色偏暗，適合做文字、標題與深色底塊。','jp'=>'暗めの色。文字・見出し・濃い面に向いています。','kr'=>'어두운 색으로 글자·제목·어두운 면에 잘 어울립니다.','pt'=>'Uma cor escura — funciona bem para texto, tіtulos e superfіcies escuras.','ru'=>'Тёмный цвет — хорошо для текста, заголовков и тёмных поверхностей.','it'=>'Un colore scuro — adatto a testo, titoli e superfici scure.','id'=>'Warna gelap — cocok untuk teks, judul, dan permukaan gelap.'],
    'usage_mid'      => ['en'=>'A balanced mid-tone — works for both surfaces and accents.','es'=>'Un tono medio equilibrado: sirve tanto para superficies como para acentos.','de'=>'Ein ausgewogener Mittelton — geeignet für Flächen wie für Akzente.','fr'=>'Un ton moyen équilibré — convient aux surfaces comme aux accents.','cn'=>'明度与饱和度适中，做底块或强调都合适。','tw'=>'明度與飽和度適中，做底塊或強調都合適。','jp'=>'中間の明度と彩度。面にも強調にも使えます。','kr'=>'명도와 채도가 적당해 면에도 강조에도 무난합니다.','pt'=>'Um tom médio equilibrado — serve tanto para superfіcies quanto para destaques.','ru'=>'Сбалансированный средний тон — подходит и для поверхностей, и для акцентов.','it'=>'Un tono medio equilibrato — adatto sia a superfici sia ad accenti.','id'=>'Nada seimbang — cocok untuk permukaan maupun aksen.'],
    'val_all'        => ['en'=>'All','es'=>'Todo','de'=>'Alle','fr'=>'Tout','cn'=>'全部','tw'=>'全部','jp'=>'すべて','kr'=>'전체','pt'=>'Tudo','ru'=>'Все','it'=>'Tutti','id'=>'Semua'],
    'val_search'     => ['en'=>'Search a name or HEX','es'=>'Buscar nombre o HEX','de'=>'Name oder HEX suchen','fr'=>'Chercher un nom ou HEX','cn'=>'搜索颜色名或 HEX','tw'=>'搜尋顏色名或 HEX','jp'=>'名前または HEX で検索','kr'=>'이름 또는 HEX 검색','pt'=>'Buscar nome ou HEX','ru'=>'Поиск названия или HEX','it'=>'Cerca nome o HEX','id'=>'Cari nama atau HEX'],
    'val_rows'       => ['en'=>'colors','es'=>'colores','de'=>'Farben','fr'=>'couleurs','cn'=>'个颜色','tw'=>'個顏色','jp'=>'色','kr'=>'개 색','pt'=>'cores','ru'=>'цветов','it'=>'colori','id'=>'warna'],
    'val_title'      => ['en'=>'Color values table','es'=>'Tabla de valores de color','de'=>'Farbwerttabelle','fr'=>'Tableau des valeurs de couleur','cn'=>'颜色数值总表','tw'=>'顏色數值總表','jp'=>'色値一覧表','kr'=>'색 값 표','pt'=>'Tabela de valores de cor','ru'=>'Таблица значений цвета','it'=>'Tabella dei valori colore','id'=>'Tabel nilai warna'],
    'val_lead'       => ['en'=>'Every recorded color, with HEX, RGB, HSL, HSV, CMYK, OKLCH and WCAG contrast in one searchable, sortable table.','es'=>'Todos los colores registrados, con HEX, RGB, HSL, HSV, CMYK, OKLCH y contraste WCAG en una tabla que se puede buscar y ordenar.','de'=>'Alle erfassten Farben mit HEX, RGB, HSL, HSV, CMYK, OKLCH und WCAG-Kontrast in einer durchsuchbaren, sortierbaren Tabelle.','fr'=>'Toutes les couleurs enregistrées, avec HEX, RGB, HSL, HSV, CMYK, OKLCH et contraste WCAG dans un tableau cherchable et triable.','cn'=>'本站收录的每个颜色，HEX、RGB、HSL、HSV、CMYK、OKLCH 与 WCAG 对比度汇总在一张可搜索、可排序的表里。','tw'=>'本站收錄的每個顏色，HEX、RGB、HSL、HSV、CMYK、OKLCH 與 WCAG 對比度彙整在一張可搜尋、可排序的表裡。','jp'=>'収録された全色の HEX・RGB・HSL・HSV・CMYK・OKLCH・WCAG コントラストを、検索・並べ替えできる一つの表にまとめました。','kr'=>'수록된 모든 색의 HEX·RGB·HSL·HSV·CMYK·OKLCH·WCAG 대비를 검색·정렬 가능한 하나의 표로 정리했습니다.','pt'=>'Todas as cores registradas, com HEX, RGB, HSL, HSV, CMYK, OKLCH e contraste WCAG numa tabela pesquisável e ordenável.','ru'=>'Все записанные цвета со значениями HEX, RGB, HSL, HSV, CMYK, OKLCH и контрастом WCAG в одной таблице с поиском и сортировкой.','it'=>'Tutti i colori registrati, con HEX, RGB, HSL, HSV, CMYK, OKLCH e contrasto WCAG in una tabella cercabile e ordinabile.','id'=>'Semua warna tercatat, dengan HEX, RGB, HSL, HSV, CMYK, OKLCH, dan kontras WCAG dalam satu tabel yang bisa dicari dan diurutkan.'],
    'meta_desc'      => ['en'=>'{name} #{HEX} — {fam} color, white-text contrast {cw}:1, {nt} recorded names. Analogous palettes and full HEX/RGB/HSL/HSV/CMYK/OKLCH/WCAG values.','es'=>'{name} #{HEX} — color {fam}, contraste de texto blanco {cw}:1, {nt} nombres registrados. Paletas análogas y valores HEX/RGB/HSL/HSV/CMYK/OKLCH/WCAG.','de'=>'{name} #{HEX} — {fam}-Farbe, Kontrast für weißen Text {cw}:1, {nt} erfasste Namen. Analoge Paletten und alle HEX/RGB/HSL/HSV/CMYK/OKLCH/WCAG-Werte.','fr'=>'{name} #{HEX} — couleur {fam}, contraste du texte blanc {cw}:1, {nt} noms enregistrés. Palettes analogues et valeurs HEX/RGB/HSL/HSV/CMYK/OKLCH/WCAG.','cn'=>'{name} #{HEX}：{fam}，白字对比度 {cw}:1，收录 {nt} 个名字；含类似色配色与 HEX/RGB/HSL/HSV/CMYK/OKLCH/WCAG 全部色值。','tw'=>'{name} #{HEX}：{fam}，白字對比度 {cw}:1，收錄 {nt} 個名字；含類似色配色與 HEX/RGB/HSL/HSV/CMYK/OKLCH/WCAG 全部色值。','jp'=>'{name} #{HEX}：{fam}色、白文字コントラスト {cw}:1、収録名 {nt} 件。類似色パレットと HEX/RGB/HSL/HSV/CMYK/OKLCH/WCAG の全色値を掲載。','kr'=>'{name} #{HEX}: {fam}, 흰 글자 대비 {cw}:1, 수록 이름 {nt}개. 유사색 팔레트와 HEX/RGB/HSL/HSV/CMYK/OKLCH/WCAG 전체 값 제공.','pt'=>'{name} #{HEX} — cor {fam}, contraste de texto branco {cw}:1, {nt} nomes registrados. Paletas análogas e valores HEX/RGB/HSL/HSV/CMYK/OKLCH/WCAG.','ru'=>'{name} #{HEX} — цвет {fam}, контраст белого текста {cw}:1, {nt} записанных названий. Аналогичные палитры и значения HEX/RGB/HSL/HSV/CMYK/OKLCH/WCAG.','it'=>'{name} #{HEX} — colore {fam}, contrasto del testo bianco {cw}:1, {nt} nomi registrati. Palette analoghe e valori HEX/RGB/HSL/HSV/CMYK/OKLCH/WCAG.','id'=>'{name} #{HEX} — warna {fam}, kontras teks putih {cw}:1, {nt} nama tercatat. Palet analog dan nilai HEX/RGB/HSL/HSV/CMYK/OKLCH/WCAG.'],
    'info_hex'       => ['en'=>'6-digit hex #RRGGBB — the standard notation for web and CSS.','es'=>'Hexadecimal de 6 dіgitos #RRGGBB, notación estándar de la web y CSS.','de'=>'6-stelliges Hex #RRGGBB, Standardschreibweise für Web und CSS.','fr'=>'Hexadécimal 6 chiffres #RRGGBB, notation standard du web et CSS.','cn'=>'6 位十六进制 #RRGGBB，网页与 CSS 的标准写法。','tw'=>'6 位十六進位 #RRGGBB，網頁與 CSS 的標準寫法。','jp'=>'6 桁の 16 進数 #RRGGBB。Web / CSS の標準表記。','kr'=>'6자리 16진수 #RRGGBB, 웹·CSS 표준 표기.','pt'=>'Hex de 6 dіgitos #RRGGBB, notação padrão da web e do CSS.','ru'=>'6-значный HEX #RRGGBB — стандарт веба и CSS.','it'=>'Esadecimale a 6 cifre #RRGGBB, notazione standard di web e CSS.','id'=>'Heksadesimal 6 digit #RRGGBB, notasi standar web dan CSS.'],
    'info_rgb'       => ['en'=>'Additive model for screens: red, green and blue, each 0–255.','es'=>'Modelo aditivo para pantallas: rojo, verde y azul, cada uno 0–255.','de'=>'Additives Modell für Bildschirme: Rot, Grün, Blau, je 0–255.','fr'=>'Modèle additif pour écrans : rouge, vert, bleu, chacun 0–255.','cn'=>'屏幕加色模型：红、绿、蓝三个通道，各 0–255。','tw'=>'螢幕加色模型：紅、綠、藍三個通道，各 0–255。','jp'=>'画面の加法混色：赤・緑・青の各チャンネル 0–255。','kr'=>'화면 가산 모델: 빨강·초록·파랑 각 0–255.','pt'=>'Modelo aditivo para telas: vermelho, verde e azul, cada um 0–255.','ru'=>'Аддитивная модель для экранов: красный, зелёный, синий, каждый 0–255.','it'=>'Modello additivo per schermi: rosso, verde e blu, ciascuno 0–255.','id'=>'Model aditif untuk layar: merah, hijau, biru, masing-masing 0–255.'],
    'info_hsl'       => ['en'=>'Hue 0–360°, saturation and lightness in % — closer to how people describe a color than RGB.','es'=>'Tono 0–360°, saturación y luminosidad en % — más cercano a cómo describimos un color que RGB.','de'=>'Farbton 0–360°, Sättigung und Helligkeit in % — näher an der menschlichen Beschreibung als RGB.','fr'=>'Teinte 0–360°, saturation et luminosité en % — plus proche de la perception que RGB.','cn'=>'色相 0–360°、饱和度与亮度用 % 表示，比 RGB 更贴近人对颜色的描述。','tw'=>'色相 0–360°、飽和度與亮度用 % 表示，比 RGB 更貼近人對顏色的描述。','jp'=>'色相 0–360°、彩度・明度を % で表し、RGB より感覚に近い表現です。','kr'=>'색상 0–360°, 채도·명도를 %로 표시해 RGB보다 직관적입니다.','pt'=>'Matiz 0–360°, saturação e luminosidade em % — mais próximo da percepção que RGB.','ru'=>'Тон 0–360°, насыщенность и светлота в % — ближе к восприятию, чем RGB.','it'=>'Tonalità 0–360°, saturazione e luminosità in % — più vicino alla percezione di RGB.','id'=>'Rona 0–360°, saturasi dan kecerahan dalam % — lebih dekat ke persepsi daripada RGB.'],
    'info_hsv'       => ['en'=>'Hue 0–360°, saturation and value in % — the model behind most color pickers.','es'=>'Tono 0–360°, saturación y valor en % — el modelo de la mayorіa de selectores de color.','de'=>'Farbton 0–360°, Sättigung und Hellwert in % — das Modell der meisten Farbwähler.','fr'=>'Teinte 0–360°, saturation et valeur en % — le modèle de la plupart des sélecteurs de couleur.','cn'=>'色相 0–360°、饱和度与明度用 % 表示，是大多数取色器采用的模型。','tw'=>'色相 0–360°、飽和度與明度用 % 表示，是大多數取色器採用的模型。','jp'=>'色相 0–360°、彩度・明度を % で表し、多くのカラーピッカーが採用するモデルです。','kr'=>'색상 0–360°, 채도·명도를 %로 표시하며 대부분의 컬러 피커가 쓰는 모델입니다.','pt'=>'Matiz 0–360°, saturação e valor em % — o modelo da maioria dos seletores de cor.','ru'=>'Тон 0–360°, насыщенность и яркость в % — модель большинства палитр выбора цвета.','it'=>'Tonalità 0–360°, saturazione e valore in % — il modello della maggior parte dei selettori.','id'=>'Rona 0–360°, saturasi dan nilai dalam % — model di balik kebanyakan pemilih warna.'],
    'info_cmyk'      => ['en'=>'Subtractive print model: C, M, Y, K in 0–100%. Screen colors need an ICC profile to convert; the numbers here are device-independent approximations.','es'=>'Modelo sustractivo de impresión: C, M, Y, K en 0–100%. Los colores de pantalla necesitan un perfil ICC; estos valores son aproximaciones independientes del dispositivo.','de'=>'Subtraktives Druckmodell: C, M, Y, K in 0–100%. Bildschirmfarben brauchen ein ICC-Profil zur Umrechnung; diese Werte sind geräteunabhängige Näherungen.','fr'=>'Modèle soustractif d’impression : C, M, J, N en 0–100 %. Les couleurs écran nécessitent un profil ICC ; ces valeurs sont des approximations indépendantes du périphérique.','cn'=>'印刷减色模型：C / M / Y / K 各 0–100%。屏幕色要经 ICC 描述文件转换，表中是与设备无关的近似换算，印刷请以实际打样为准。','tw'=>'印刷減色模型：C / M / Y / K 各 0–100%。螢幕色要經 ICC 描述檔轉換，表中是與設備無關的近似換算，印刷請以實際打樣為準。','jp'=>'印刷の減法混色：C / M / Y / K を 0–100% で表します。画面色の変換には ICC プロファイルが必要で、ここでは機器に依存しない近似値です。','kr'=>'인쇄 감산 모델: C / M / Y / K 각 0–100%. 화면 색은 ICC 프로파일로 변환해야 하며 여기 값은 기기 무관 근사치입니다.','pt'=>'Modelo subtrativo de impressão: C, M, Y, K em 0–100%. Cores de tela precisam de um perfil ICC; estes valores são aproximações independentes do dispositivo.','ru'=>'Субтрактивная модель печати: C, M, Y, K в 0–100%. Для экранных цветов нужен ICC-профиль; здесь приблизительные, не зависящие от устройства значения.','it'=>'Modello sottrattivo di stampa: C, M, Y, K in 0–100%. I colori a schermo richiedono un profilo ICC; questi valori sono approssimazioni indipendenti dal dispositivo.','id'=>'Model cetak subtraktif: C, M, Y, K dalam 0–100%. Warna layar butuh profil ICC; angka di sini adalah perkiraan independen perangkat.'],
    'info_oklch'     => ['en'=>'Perceptually uniform: L lightness, C chroma, H hue. Equal numeric steps look equally different — which is why palettes are generated in this space.','es'=>'Perceptualmente uniforme: L luminosidad, C croma, H tono. Pasos numéricos iguales se perciben iguales, por eso las paletas se generan en este espacio.','de'=>'Wahrnehmungsgleichmäßig: L Helligkeit, C Chroma, H Farbton. Gleiche Zahlenabstände wirken gleich groß — darum entstehen Paletten in diesem Raum.','fr'=>'Perceptivement uniforme : L luminosité, C chroma, H teinte. Des pas numériques égaux se perçoivent également — d’où la génération des palettes dans cet espace.','cn'=>'感知均匀色彩空间：L 明度、C 彩度、H 色相。数值上等步长，看起来变化也大致均等，所以本站的配色在这个空间里生成。','tw'=>'感知均勻色彩空間：L 明度、C 彩度、H 色相。數值上等步長，看起來變化也大致均等，所以本站的配色在這個空間裡生成。','jp'=>'知覚的に均等な空間：L 明度・C 彩度・H 色相。数値の等間隔が見た目もほぼ等しいため、パレットはこの空間で生成します。','kr'=>'지각적으로 균등한 공간: L 명도, C 채도, H 색상. 같은 수치 간격이 비슷하게 보여 팔레트를 이 공간에서 생성합니다.','pt'=>'Perceptualmente uniforme: L luminosidade, C croma, H matiz. Passos numéricos iguais parecem iguais — por isso as paletas são geradas neste espaço.','ru'=>'Перцептивно равномерное пространство: L светлота, C хроматичность, H тон. Равные числовые шаги выглядят одинаково — поэтому палитры строятся здесь.','it'=>'Percettivamente uniforme: L luminosità, C croma, H tonalità. Passi numerici uguali appaiono uguali — per questo le palette nascono qui.','id'=>'Seragam secara perseptual: L kecerahan, C kroma, H rona. Langkah angka sama terlihat sama — karena itu palet dibuat di ruang ini.'],
    'info_wcag'      => ['en'=>'Contrast ratio for readability: body text needs 4.5:1 (AA), large text 3:1, and 7:1 reaches AAA. Both white and black text are measured here.','es'=>'Contraste para legibilidad: el texto normal necesita 4.5:1 (AA), el grande 3:1 y 7:1 llega a AAA. Aquі se miden texto blanco y negro.','de'=>'Kontrast für Lesbarkeit: Fließtext braucht 4.5:1 (AA), großer Text 3:1, 7:1 erreicht AAA. Gemessen werden weißer und schwarzer Text.','fr'=>'Contraste pour la lisibilité : le texte courant exige 4.5:1 (AA), le grand texte 3:1, et 7:1 atteint AAA. Texte blanc et noir mesurés ici.','cn'=>'文字可读性对比度：正文需 ≥4.5:1（AA），大字 ≥3:1，≥7:1 为 AAA。表中分别给出白字与黑字在该色上的比值。','tw'=>'文字可讀性對比度：正文需 ≥4.5:1（AA），大字 ≥3:1，≥7:1 為 AAA。表中分別給出白字與黑字在該色上的比值。','jp'=>'読みやすさのコントラスト比：本文は 4.5:1（AA）、大きな文字は 3:1、7:1 で AAA。白文字と黒文字の両方を測定しています。','kr'=>'가독성 대비: 본문 4.5:1(AA), 큰 글자 3:1, 7:1이면 AAA. 흰 글자와 검은 글자를 모두 측정했습니다.','pt'=>'Contraste para legibilidade: texto normal exige 4.5:1 (AA), texto grande 3:1 e 7:1 atinge AAA. Medidos texto branco e preto.','ru'=>'Контраст для читаемости: обычному тексту нужно 4.5:1 (AA), крупному 3:1, 7:1 — это AAA. Измерены белый и чёрный текст.','it'=>'Contrasto per la leggibilità: il testo normale richiede 4.5:1 (AA), quello grande 3:1, 7:1 raggiunge AAA. Misurati testo bianco e nero.','id'=>'Rasio kontras untuk keterbacaan: teks biasa butuh 4.5:1 (AA), teks besar 3:1, 7:1 mencapai AAA. Teks putih dan hitam diukur di sini.'],
    /** CMYK 表头：原来硬编码中文「色块」，非中文页会串字 */
    'h_swatch'       => ['en'=>'Swatch','es'=>'Muestra','de'=>'Farbfeld','fr'=>'Nuancier','cn'=>'色块','tw'=>'色塊','jp'=>'色見本','kr'=>'색견본','pt'=>'Amostra','ru'=>'Образец','it'=>'Campione','id'=>'Contoh'],
    /** 综合总表末尾的常见 HEX 速查：静态可索引文本，承接具体 hex 查询 */
    'val_quick'      => ['en'=>'Common HEX quick reference','es'=>'Referencia rápida de HEX','de'=>'HEX-Schnellübersicht','fr'=>'Aide-mémoire HEX','cn'=>'常用 HEX 速查','tw'=>'常用 HEX 速查','jp'=>'よく使う HEX 早見','kr'=>'자주 쓰는 HEX','pt'=>'HEX mais comuns','ru'=>'Частые HEX','it'=>'HEX più comuni','id'=>'HEX umum'],
    'val_quick_lead' => ['en'=>'Frequently used standard colors — find a HEX code and jump to its color page.','es'=>'Colores estándar habituales: busca un HEX y abre su página.','de'=>'Häufige Standardfarben – HEX finden und zur Farbseite springen.','fr'=>'Couleurs standard courantes : trouvez un HEX et ouvrez sa page.','cn'=>'常用标准色：查 HEX 色号，直接跳到对应颜色页。','tw'=>'常用標準色：查 HEX 色號，直接跳到對應顏色頁。','jp'=>'よく使う標準色。HEX から色ページへ移動できます。','kr'=>'자주 쓰는 표준색. HEX를 찾아 색 페이지로 이동하세요.','pt'=>'Cores padrão comuns: encontre um HEX e abra a página.','ru'=>'Частые стандартные цвета: найдите HEX и перейдите на страницу.','it'=>'Colori standard comuni: trova un HEX e apri la pagina.','id'=>'Warna standar umum: cari HEX dan buka halamannya.'],
    /** 详情页自然语言色值回答：把完整数值串写进正文，承接「#000000 是什么颜色」类查询 */
    'hex_answer'     => ['en'=>'{name} is #{HEX}. RGB {RGB}; HSL {HSL}; HSV {HSV}; CMYK {CMYK}; OKLCH {OKLCH}.','es'=>'{name} es #{HEX}. RGB {RGB}; HSL {HSL}; HSV {HSV}; CMYK {CMYK}; OKLCH {OKLCH}.','de'=>'{name} ist #{HEX}. RGB {RGB}; HSL {HSL}; HSV {HSV}; CMYK {CMYK}; OKLCH {OKLCH}.','fr'=>'{name} est #{HEX}. RVB {RGB}; TSL {HSL}; HSV {HSV}; CMJN {CMYK}; OKLCH {OKLCH}.','cn'=>'{name} 的色号是 #{HEX}，RGB {RGB}，HSL {HSL}，HSV {HSV}，CMYK {CMYK}，OKLCH {OKLCH}。','tw'=>'{name} 的色號是 #{HEX}，RGB {RGB}，HSL {HSL}，HSV {HSV}，CMYK {CMYK}，OKLCH {OKLCH}。','jp'=>'{name} のカラーコードは #{HEX}。RGB {RGB}、HSL {HSL}、HSV {HSV}、CMYK {CMYK}、OKLCH {OKLCH}。','kr'=>'{name}의 색 코드는 #{HEX}. RGB {RGB}, HSL {HSL}, HSV {HSV}, CMYK {CMYK}, OKLCH {OKLCH}.','pt'=>'{name} é #{HEX}. RGB {RGB}; HSL {HSL}; HSV {HSV}; CMYK {CMYK}; OKLCH {OKLCH}.','ru'=>'{name} — #{HEX}. RGB {RGB}; HSL {HSL}; HSV {HSV}; CMYK {CMYK}; OKLCH {OKLCH}.','it'=>'{name} è #{HEX}. RGB {RGB}; HSL {HSL}; HSV {HSV}; CMYK {CMYK}; OKLCH {OKLCH}.','id'=>'{name} adalah #{HEX}. RGB {RGB}; HSL {HSL}; HSV {HSV}; CMYK {CMYK}; OKLCH {OKLCH}.'],
    /** /cmyk/ 独立成「印刷换算工具页」，不与 /colors/#cmyk 的科普重复 */
    'cmyk_intro'     => ['en'=>'Convert screen colors to CMYK for print. These are device-independent approximations — always proof with a real ICC profile.','es'=>'Convierte colores de pantalla a CMYK para impresión. Son aproximaciones independientes del dispositivo; usa un perfil ICC real.','de'=>'Bildschirmfarben für den Druck in CMYK umrechnen. Die Werte sind geräteunabhängige Näherungen – mit echtem ICC-Profil prüfen.','fr'=>'Convertissez les couleurs écran en CMYK pour l’impression. Valeurs approximatives ; vérifiez avec un profil ICC réel.','cn'=>'把屏幕色换算成印刷用 CMYK。表中为与设备无关的近似值，实际印刷请以 ICC 描述文件打样为准。','tw'=>'把螢幕色換算成印刷用 CMYK。表中為與設備無關的近似值，實際印刷請以 ICC 描述檔打樣為準。','jp'=>'画面色を印刷用 CMYK に換算します。値は機器に依存しない近似値です。印刷は ICC プロファイルで確認してください。','kr'=>'화면 색을 인쇄용 CMYK로 변환합니다. 값은 기기 무관 근사치이며 실제 인쇄는 ICC 프로파일로 확인하세요.','pt'=>'Converta cores de tela para CMYK de impressão. São aproximações independentes do dispositivo; use um perfil ICC real.','ru'=>'Переводите экранные цвета в CMYK для печати. Значения приблизительны и не зависят от устройства — проверяйте по ICC-профилю.','it'=>'Converti i colori dello schermo in CMYK per la stampa. Valori approssimativi indipendenti dal dispositivo: verifica con un profilo ICC reale.','id'=>'Ubah warna layar ke CMYK untuk cetak. Nilai di sini perkiraan independen perangkat; gunakan profil ICC saat mencetak.'],
    'val_models_head' => ['en'=>'Color models explained','es'=>'Modelos de color explicados','de'=>'Erklärte Farbmodelle','fr'=>'Modèles de couleurs expliqués','cn'=>'色彩模型详解','tw'=>'色彩模型詳解','jp'=>'色モデル解説','kr'=>'색상 모델 해설','pt'=>'Modelos de cor explicados','ru'=>'Объяснение цветовых моделей','it'=>'Modelli di colore spiegati','id'=>'Model warna dijelaskan'],
    'cmyk_ref_head' => ['en'=>'Reference: all colors with print values','es'=>'Referencia: todos los colores con valores de imprenta','de'=>'Referenz: alle Farben mit Druckwerten','fr'=>'Référence : toutes les couleurs avec valeurs d’impression','cn'=>'参考表：全部颜色的印刷值','tw'=>'參考表：全部顏色的印刷值','jp'=>'参考：全色の印刷値','kr'=>'참고: 모든 색상의 인쇄값','pt'=>'Referência: todas as cores com valores de impressão','ru'=>'Справка: все цвета со значениями для печати','it'=>'Riferimento: tutti i colori con valori di stampa','id'=>'Referensi: semua warna dengan nilai cetak'],
    'h_faq_head' => ['en'=>'Notes & common questions','es'=>'Notas y preguntas frecuentes','de'=>'Hinweise & häufige Fragen','fr'=>'Notes et questions fréquentes','cn'=>'说明与常见问题','tw'=>'說明與常見問題','jp'=>'メモとよくある質問','kr'=>'참고와 자주 묻는 질문','pt'=>'Notas e perguntas frequentes','ru'=>'Примечания и частые вопросы','it'=>'Note e domande frequenti','id'=>'Catatan & pertanyaan umum'],
    'cmyk_tool_lead' => ['en'=>'Pick or type any color to see its CMYK breakdown instantly. Computed in your browser.','es'=>'Elige o escribe cualquier color para ver su CMYK al instante. Se calcula en tu navegador.','de'=>'Beliebige Farbe wählen oder eingeben und die CMYK-Werte sofort sehen. Berechnung im Browser.','fr'=>'Choisissez ou saisissez une couleur pour voir immédiatement sa décomposition CMYK. Calcul dans le navigateur.','cn'=>'选一个颜色或直接输入色值，立刻看到 CMYK 分解；在浏览器里本地计算。','tw'=>'選一個顏色或直接輸入色值，立刻看到 CMYK 分解；在瀏覽器裡本機計算。','jp'=>'色を選ぶか入力すると CMYK の内訳をすぐ表示します。ブラウザ内で計算します。','kr'=>'색을 고르거나 입력하면 CMYK 분해값을 바로 볼 수 있습니다. 브라우저에서 계산합니다.','pt'=>'Escolha ou digite uma cor para ver o CMYK na hora. Calculado no navegador.','ru'=>'Выберите или введите цвет, чтобы сразу увидеть разложение CMYK. Вычисляется в браузере.','it'=>'Scegli o digita un colore per vedere subito la scomposizione CMYK. Calcolato nel browser.','id'=>'Pilih atau ketik warna apa pun untuk langsung melihat CMYK. Dihitung di browser.'],
    /* ================================================================
     * 长尾词承接文案（2026-12-03 整站 SEO 优化）
     *
     * 真实搜索意图分组（竞品页 FAQ / 常见查询反推）：
     *  ① 色值识别与换算  what color is #HEX / hex to rgb / rgb to hex / X hex code
     *  ② 类似色与色阶    colors similar to X / colors like X / shades of X / tints of X
     *  ③ 搭配与配色关系  what colors go with X / complementary color of X / X color palette
     *  ④ 文字色与无障碍  best text color on X / white or black text on X / WCAG contrast ratio
     *  ⑤ 色名与别名      other names for X / X in other languages / all blue shades with names
     *  ⑥ 工具词          hex color picker / contrast checker / color palette generator
     *
     * 铁律：所有答案都由本页数据（name / hex / related / palette / steps / WCAG / own）
     * 拼出，逐页不同；静态写进 HTML，Google 不需要执行 JS；不写模板长文。
     * 24 国短模板（title / desc / H2）全部本地化；长句只给 12 个主要语言，
     * 其余按项目既定原则回退英文，不塞机翻。
     * ================================================================ */

    /** 详情页 title：24 国本地化，含 similar colors / shades 等长尾短语 */
    'seo_title'      => [
        'en'=>'{name} #{HEX} — Similar Colors, Shades & Free Palette Builder',
        'es'=>'{name} #{HEX} — Colores similares, tonos y HEX/RGB/CMYK',
        'de'=>'{name} #{HEX} – Ähnliche Farben, Farbtöne & HEX/RGB/CMYK',
        'fr'=>'{name} #{HEX} — Couleurs similaires, nuances & HEX/RVB/CMJN',
        'cn'=>'{name} #{HEX} 的类似色、相近色与色阶 | HEX/RGB/CMYK 色值',
        'tw'=>'{name} #{HEX} 的類似色、相近色與色階 | HEX/RGB/CMYK 色值',
        'jp'=>'{name} #{HEX} に似た色・色階 | HEX/RGB/CMYK 色値',
        'kr'=>'{name} #{HEX} 비슷한 색·색조 | HEX/RGB/CMYK 색값',
        'pt'=>'{name} #{HEX} — Cores semelhantes, tons e HEX/RGB/CMYK',
        'ru'=>'{name} #{HEX} — похожие цвета, оттенки и HEX/RGB/CMYK',
        'it'=>'{name} #{HEX} — Colori simili, sfumature e HEX/RGB/CMYK',
        'id'=>'{name} #{HEX} — Warna serupa, nuansa & HEX/RGB/CMYK',
        'nl'=>'{name} #{HEX} — Vergelijkbare kleuren, tinten & HEX/RGB/CMYK',
        'pl'=>'{name} #{HEX} — Podobne kolory, odcienie i HEX/RGB/CMYK',
        'tr'=>'{name} #{HEX} — Benzer renkler, tonlar ve HEX/RGB/CMYK',
        'cs'=>'{name} #{HEX} — Podobné barvy, odstіny a HEX/RGB/CMYK',
        'ar'=>'{name} #{HEX} — ألوان مشابهة ودرجات و HEX/RGB/CMYK',
        'hi'=>'{name} #{HEX} — समान रंग, शेड और HEX/RGB/CMYK',
        'vi'=>'{name} #{HEX} — Màu tương tự, sắc độ & HEX/RGB/CMYK',
        'fa'=>'{name} #{HEX} — رنگ‌های مشابه، سایه‌ها و HEX/RGB/CMYK',
        'uk'=>'{name} #{HEX} — схожі кольори, відтінки та HEX/RGB/CMYK',
        'th'=>'{name} #{HEX} — สีที่ใกล้เคียง, เฉดสี & HEX/RGB/CMYK',
        'bn'=>'{name} #{HEX} — অনুরূপ রঙ, শেড ও HEX/RGB/CMYK',
        'ms'=>'{name} #{HEX} — Warna serupa, ton & HEX/RGB/CMYK',
    ],
    /** 详情页 description：含本页相近色名，逐页不同，承接「X 相近的颜色」 */
    'seo_desc'       => [
        'en'=>'Build a free palette around {name} (#{HEX}): similar colors {near1}, {near2}, {fam} shades, complementary & analogous schemes, HEX/RGB/HSL/CMYK/OKLCH and WCAG contrast {cw}:1.',
        'es'=>'Colores similares a {name} (#{HEX}): {near1}, {near2}. Tonos {fam}, paletas complementarias y análogas, HEX/RGB/HSL/CMYK/OKLCH y contraste WCAG {cw}:1.',
        'de'=>'Ähnliche Farben wie {name} (#{HEX}): {near1}, {near2}. {fam}-Farbtöne, komplementäre und analoge Paletten, HEX/RGB/HSL/CMYK/OKLCH, WCAG-Kontrast {cw}:1.',
        'fr'=>'Couleurs similaires à {name} (#{HEX}) : {near1}, {near2}. Nuances {fam}, palettes complémentaires et analogues, HEX/RVB/TSL/CMJN/OKLCH, contraste WCAG {cw}:1.',
        'cn'=>'和{name}（#{HEX}）相近的颜色：{near1}、{near2}；含{fam}系色阶、类似色与互补色配色、HEX/RGB/HSL/CMYK/OKLCH 色值，白字对比度 {cw}:1。',
        'tw'=>'和{name}（#{HEX}）相近的顏色：{near1}、{near2}；含{fam}系色階、類似色與互補色配色、HEX/RGB/HSL/CMYK/OKLCH 色值，白字對比度 {cw}:1。',
        'jp'=>'{name}（#{HEX}）に似た色：{near1}、{near2}。{fam}系の色階、補色・類似色パレット、HEX/RGB/HSL/CMYK/OKLCH、WCAG コントラスト {cw}:1。',
        'kr'=>'{name}(#{HEX})과 비슷한 색: {near1}, {near2}. {fam} 계열 색조, 보색·유사색 팔레트, HEX/RGB/HSL/CMYK/OKLCH, WCAG 대비 {cw}:1.',
        'pt'=>'Cores semelhantes a {name} (#{HEX}): {near1}, {near2}. Tons {fam}, paletas complementares e análogas, HEX/RGB/HSL/CMYK/OKLCH e contraste WCAG {cw}:1.',
        'ru'=>'Похожие цвета на {name} (#{HEX}): {near1}, {near2}. Оттенки {fam}, комплементарные и аналогичные палитры, HEX/RGB/HSL/CMYK/OKLCH, контраст WCAG {cw}:1.',
        'it'=>'Colori simili a {name} (#{HEX}): {near1}, {near2}. Sfumature {fam}, palette complementari e analoghe, HEX/RGB/HSL/CMYK/OKLCH, contrasto WCAG {cw}:1.',
        'id'=>'Warna serupa {name} (#{HEX}): {near1}, {near2}. Nuansa {fam}, palet komplementer & analog, HEX/RGB/HSL/CMYK/OKLCH, kontras WCAG {cw}:1.',
        'nl'=>'Vergelijkbare kleuren als {name} (#{HEX}): {near1}, {near2}. {fam} tinten, complementaire & analoge paletten, HEX/RGB/HSL/CMYK/OKLCH, WCAG-contrast {cw}:1.',
        'pl'=>'Podobne kolory do {name} (#{HEX}): {near1}, {near2}. Odcienie {fam}, palety dopełniające i analogiczne, HEX/RGB/HSL/CMYK/OKLCH, kontrast WCAG {cw}:1.',
        'tr'=>'{name} (#{HEX}) benzeri renkler: {near1}, {near2}. {fam} tonları, tamamlayıcı & analog paletler, HEX/RGB/HSL/CMYK/OKLCH, WCAG kontrastı {cw}:1.',
        'cs'=>'Podobné barvy jako {name} (#{HEX}): {near1}, {near2}. Odstіny {fam}, komplementárnі & analogické palety, HEX/RGB/HSL/CMYK/OKLCH, WCAG kontrast {cw}:1.',
        'ar'=>'ألوان مشابهة لـ {name} (#{HEX}): {near1}, {near2}. درجات {fam}، لوحات متكاملة ومتجاورة، HEX/RGB/HSL/CMYK/OKLCH، تباين WCAG {cw}:1.',
        'hi'=>'{name} (#{HEX}) के समान रंग: {near1}, {near2}. {fam} शेड्स, पूरक & सदृश पैलेट, HEX/RGB/HSL/CMYK/OKLCH, WCAG कंट्रास्ट {cw}:1.',
        'vi'=>'Màu tương tự {name} (#{HEX}): {near1}, {near2}. Sắc độ {fam}, bảng màu bổ sung & tương đồng, HEX/RGB/HSL/CMYK/OKLCH, tương phản WCAG {cw}:1.',
        'fa'=>'رنگ‌های مشابه {name} (#{HEX}): {near1}, {near2}. سایه‌های {fam}، پالت‌های مکمل و همجوار، HEX/RGB/HSL/CMYK/OKLCH، کنتراست WCAG {cw}:1.',
        'uk'=>'Схожі кольори до {name} (#{HEX}): {near1}, {near2}. Відтінки {fam}, комплементарні & аналогічні палітри, HEX/RGB/HSL/CMYK/OKLCH, контраст WCAG {cw}:1.',
        'th'=>'สีที่ใกล้เคียง {name} (#{HEX}): {near1}, {near2}. เฉด {fam}, พาเลตต์คู่ตรงข้าม & ใกล้เคียง, HEX/RGB/HSL/CMYK/OKLCH, ความเปรียบต่าง WCAG {cw}:1.',
        'bn'=>'{name} (#{HEX}) এর অনুরূপ রঙ: {near1}, {near2}. {fam} শেড, পরিপূরক & সদৃশ প্যালেট, HEX/RGB/HSL/CMYK/OKLCH, WCAG কনট্রাস্ট {cw}:1.',
        'ms'=>'Warna serupa {name} (#{HEX}): {near1}, {near2}. Ton {fam}, palet pelengkap & analog, HEX/RGB/HSL/CMYK/OKLCH, kontras WCAG {cw}:1.',
    ],
    /** 首页 / 栏目页 title 与 description：24 国本地化长尾 */
    'home_title'     => [
        'en'=>'Free Color Palette Generator — Analogous & Complementary Colors', // W8（12-29 老板点名）：题签随现功能＝免费配色工具/palette generator 定位（P2 旧签＝色名查询期遗留）
        'es'=>'Crea paletas de color accesibles: contraste WCAG y gratis',
        'de'=>'Farbpaletten erstellen – kontrastreich, barrierefrei, kostenlos',
        'fr'=>'Créez des palettes de couleurs accessibles : contraste WCAG, gratuit', // 料8 home.title
        'cn'=>'颜色名、HEX 色号、相近色与配色方案 — Analogous Colors',
        'tw'=>'顏色名、HEX 色號、相近色與配色方案 — Analogous Colors',
        'jp'=>'アクセシブルな配色を無料で｜WCAG・JIS対応カラーパレット', // 料9 home.title（PENDING_NATIVE_REVIEW）
        'kr'=>'색 이름·HEX 코드·비슷한 색·팔레트 — Analogous Colors',
        'pt'=>'Crie paletas de cores acessíveis: contraste WCAG, grátis', // 料8 home.title
        'cn'=>'免费生成无障碍配色 · 满足 WCAG / GB/T 37668', // 料9 home.title
        'ru'=>'Названия цветов, HEX-коды, похожие цвета и палитры',
        'it'=>'Nomi dei colori, codici HEX, colori simili e palette',
        'id'=>'Nama warna, kode HEX, warna serupa & palet',
        'nl'=>'Kleurnamen, HEX-codes, vergelijkbare kleuren & paletten',
        'pl'=>'Nazwy kolorów, kody HEX, podobne kolory i palety',
        'tr'=>'Renk adları, HEX kodları, benzer renkler ve paletler',
        'cs'=>'Názvy barev, HEX kódy, podobné barvy a palety',
        'ar'=>'أسماء الألوان، أكواد HEX، الألوان المشابهة واللوحات',
        'hi'=>'रंग नाम, HEX कोड, समान रंग और पैलेट',
        'vi'=>'Tên màu, mã HEX, màu tương tự & bảng màu',
        'fa'=>'نام رنگ‌ها، کدهای HEX، رنگ‌های مشابه و پالت‌ها',
        'uk'=>'Назви кольорів, HEX-коди, схожі кольори та палітри',
        'th'=>'ชื่อสี, โค้ด HEX, สีที่ใกล้เคียง & พาเลตต์',
        'bn'=>'রঙের নাম, HEX কোড, অনুরূপ রঙ ও প্যালেট',
        'ms'=>'Nama warna, kod HEX, warna serupa & palet',
    ],
    'home_seo_desc'  => [
        'en'=>'Free color palette generator: analogous, complementary and triadic schemes from any name or HEX — RGB / HSL / CMYK / OKLCH values, WCAG contrast checks. No signup.',
        'es'=>'Genera paletas de color armónicas con comprobación integrada de contraste WCAG 2.2 y APCA. Gratis, en el navegador y sin registro.',
        'de'=>'Kostenlose Farbpaletten mit analoger Harmonie und eingebauter WCAG-2.2- und APCA-Kontrastprüfung – direkt im Browser, ohne Anmeldung.',
        'fr'=>'Générez des palettes harmonieuses avec vérification intégrée du contraste WCAG 2.2 et APCA. Gratuit, dans le navigateur, sans inscription.', // 料8 home.meta
        'cn'=>'按颜色名或 HEX 色号查色值：找相近的颜色、看 RGB / HSL / CMYK / OKLCH、检查 WCAG 文字对比度，并生成类似色、互补色与三角色配色方案。',
        'tw'=>'按顏色名或 HEX 色號查色值：找相近的顏色、看 RGB / HSL / CMYK / OKLCH、檢查 WCAG 文字對比度，並產生類似色、互補色與三角色配色方案。',
        'jp'=>'コントラスト（WCAG 2.2／APCA）チェック付きのカラーパレットを、登録なし・ブラウザで無料作成。色覚多様性に配慮した配色にも対応。', // 料9 home.meta
        'kr'=>'색 이름이나 HEX 코드로 색값 조회: 비슷한 색, RGB / HSL / CMYK / OKLCH, WCAG 대비, 유사색·보색·삼색조 팔레트를 확인하세요.',
        'pt'=>'Gere paletas harmoniosas com verificação de contraste WCAG 2.2 e APCA integrada. Grátis, no navegador, sem cadastro.', // 料8 home.meta
        'cn'=>'内置对比度检测（WCAG 2.2 / APCA）的配色生成器，免登录、浏览器直接可用，并兼顾色觉障碍人群。', // 料9 home.meta
        'ru'=>'Найдите цвет по названию или HEX-коду, похожие цвета, значения RGB / HSL / CMYK / OKLCH, контраст WCAG и аналогичные, комплементарные, триадные палитры.',
        'it'=>'Cerca un nome o codice HEX, trova colori simili, valori RGB / HSL / CMYK / OKLCH, contrasto WCAG e palette analoghe, complementari e triadiche.',
        'id'=>'Cari nama warna atau kode HEX, temukan warna serupa, lihat RGB / HSL / CMYK / OKLCH, cek kontras WCAG, buat palet analog, komplementer & triadik.',
        'nl'=>'Zoek een kleurnaam of HEX-code, vind vergelijkbare kleuren, bekijk RGB / HSL / CMYK / OKLCH, controleer WCAG-contrast en maak analoge, complementaire en triadische paletten.',
        'pl'=>'Szukaj nazwy koloru lub kodu HEX, znajdź podobne kolory, wartości RGB / HSL / CMYK / OKLCH, sprawdź kontrast WCAG i utwórz palety analogiczne, dopełniające i triadyczne.',
        'tr'=>'Renk adı veya HEX kodu ara, benzer renkleri bul, RGB / HSL / CMYK / OKLCH değerlerini al, WCAG kontrastını kontrol et ve analog, tamamlayıcı, üçlü paletler oluştur.',
        'cs'=>'Vyhledejte název barvy nebo HEX kód, najděte podobné barvy, hodnoty RGB / HSL / CMYK / OKLCH, zkontrolujte WCAG kontrast a vytvořte analogické, komplementárnі a triádické palety.',
        'ar'=>'ابحث عن أي اسم لون أو كود HEX، واعثر على ألوان مشابهة، وقيم RGB / HSL / CMYK / OKLCH، وتباين WCAG، ولوحات متجاورة ومتكاملة وثلاثية.',
        'hi'=>'किसी भी रंग नाम या HEX कोड खोजें, समान रंग पाएँ, RGB / HSL / CMYK / OKLCH मान, WCAG कंट्रास्ट और सदृश, पूरक, त्रिकोणीय पैलेट देखें।',
        'vi'=>'Tra cứu tên màu hoặc mã HEX, tìm màu tương tự, xem RGB / HSL / CMYK / OKLCH, kiểm tra tương phản WCAG và tạo bảng màu tương đồng, bổ sung, tam giác.',
        'fa'=>'جستجوی نام رنگ یا کد HEX، یافتن رنگ‌های مشابه، مقادیر RGB / HSL / CMYK / OKLCH، کنتراست WCAG و پالت‌های همجوار، مکمل و سه‌گانه.',
        'uk'=>'Шукайте назву кольору або HEX-код, схожі кольори, значення RGB / HSL / CMYK / OKLCH, контраст WCAG та аналогічні, комплементарні, тріадні палітри.',
        'th'=>'ค้นหาชื่อสีหรือโค้ด HEX หาสีที่ใกล้เคียง ดูค่า RGB / HSL / CMYK / OKLCH ตรวจความเปรียบต่าง WCAG และสร้างพาเลตต์ใกล้เคียง คู่ตรงข้าม สามเส้า',
        'bn'=>'যেকোনো রঙের নাম বা HEX কোড খুঁজুন, অনুরূপ রঙ পান, RGB / HSL / CMYK / OKLCH মান, WCAG কনট্রাস্ট ও সদৃশ, পরিপূরক, ত্রিকোণীয় প্যালেট দেখুন।',
        'ms'=>'Cari nama warna atau kod HEX, temui warna serupa, lihat RGB / HSL / CMYK / OKLCH, semak kontras WCAG & bina palet analog, pelengkap, triadik.',
    ],
    'home_faq_h'     => ['en'=>'FAQ','de'=>'Häufige Fragen','es'=>'Preguntas frecuentes','fr'=>'Questions fréquentes','pt'=>'Perguntas frequentes','jp'=>'よくある質問','cn'=>'常见问题','tw'=>'常見問題'],
    'home_faq'       => [
        // 料7/8/9 home.faq.*（PENDING_NATIVE_REVIEW；de 已按料6 判据转 Sie）
        'en' => [['What contrast does text need?','Body text needs at least 4.5:1 against its background (WCAG 2.2, level AA); large text — 24px+, or 18px+ bold — needs at least 3:1.'],
                 ['Is APCA legally required?','No. The legal baseline is EN 301 549 / WCAG 2.1–2.2 AA. APCA (from the WCAG 3 draft) is a better voluntary reference; we show both.'],
                 ['Can I download my palette?','Yes — CSS variables, a Tailwind config, DTCG tokens and plain JSON/CSV, free to use with no watermark.']],
        'de' => [['Welchen Kontrast müssen Texte einhalten?','Fließtext braucht mindestens ein Kontrastverhältnis von 4,5:1 zum Hintergrund (WCAG 2.2, Stufe AA). Großer Text – ab 24 px oder ab 18 px fetter Schrift – benötigt mindestens 3:1.'],
                 ['Ist APCA gesetzlich Pflicht?','Nein. Rechtlich maßgeblich sind die EN 301 549 und die WCAG 2.1 bzw. 2.2 auf Stufe AA. APCA (aus der WCAG-3-Arbeitsversion) ist ein verbesserter, freiwilliger Richtwert – wir zeigen beide Werte an.'],
                 ['Kann ich meine Palette herunterladen?','Ja. Sie erhalten CSS-Variablen, eine Tailwind-Config, DTCG-Tokens sowie JSON und CSV – frei nutzbar und ohne Wasserzeichen.']],
        'es' => [['¿Qué contraste debe tener el texto?','El texto normal necesita al menos una relación de contraste de 4,5:1 con el fondo (WCAG 2.2, nivel AA). El texto grande –desde 24 px, o desde 18 px en negrita– necesita al menos 3:1.'],
                 ['¿La APCA es obligatoria por ley?','No. Lo que exige la normativa es la UNE-EN 301 549 y las WCAG 2.1 o 2.2 en nivel AA. La APCA (de borrador de WCAG 3) es una referencia voluntaria y más precisa; mostramos ambos valores.'],
                 ['¿Puedo descargar mi paleta?','Sí. Obtienes variables CSS, configuración de Tailwind, tokens DTCG y también JSON y CSV, de uso libre y sin marca de agua.']],
        'fr' => [['Quel contraste le texte doit-il respecter ?','Le texte courant exige un contraste d\'au moins 4,5:1 avec l\'arrière-plan (WCAG 2.2, niveau AA). Le grand texte — à partir de 24 px, ou 18 px en gras — exige au moins 3:1.'],
                 ['L\'APCA est-elle obligatoire ?','Non. Ce qu\'exige la réglementation, c\'est l\'EN 301 549 et les WCAG 2.1 ou 2.2 au niveau AA. L\'APCA (issue de l\'ébauche WCAG 3) est une référence volontaire et plus fine ; nous affichons les deux valeurs.'],
                 ['Puis-je télécharger ma palette ?','Oui. Vous obtenez des variables CSS, une configuration Tailwind, des jetons DTCG, ainsi que JSON et CSV, libres d\'utilisation et sans filigrane.']],
        'pt' => [['Qual contraste o texto precisa ter?','O texto comum exige uma relação de contraste mínima de 4,5:1 com o fundo (WCAG 2.2, nível AA). Texto grande — a partir de 24 px, ou 18 px em negrito — exige pelo menos 3:1.'],
                 ['A APCA é obrigatória?','Não. O que a norma exige é a EN 301 549 e as WCAG 2.1 ou 2.2 no nível AA. A APCA (rascunho da WCAG 3) é uma referência voluntária e mais precisa; mostramos os dois valores.'],
                 ['Posso baixar minha paleta?','Sim. Você recebe variáveis CSS, configuração do Tailwind, tokens DTCG, além de JSON e CSV, de uso livre e sem marca d\'água.']],
        'jp' => [['文字のコントラストは何対1以上ですか？','本文の文字は背景に対し4.5:1以上（WCAG 2.2 レベルAA）、大きな文字（24px以上、または18pxの太字）は3:1以上が目安です。'],
                 ['APCA は必須ですか？','いいえ。基準となるのは EN 301 549 と WCAG 2.1／2.2（レベルAA）です。APCA（WCAG 3 草案）はより精度の高い任意の指標で、両方の値を表示します。'],
                 ['パレットは保存・ダウンロードできますか？','できます。CSS変数・Tailwind設定・DTCGトークン、JSON・CSVとして自由に利用でき、透かしも入りません。']],
        'cn' => [['正文文字的对比度要多少？','正文与背景对比度至少 4.5:1（WCAG 2.2 AA 级）；大号文字（≥24px，或 ≥18px 加粗）至少 3:1。'],
                 ['APCA 是强制的吗？','不是。现行法定依据是 GB/T 37668-2019、EN 301 549 与 WCAG 2.1/2.2 AA 级；APCA 源自 WCAG 3 草案，是更精细的自愿参考，本站同时显示两者。'],
                 ['能下载配色吗？','可以。导出为 CSS 变量、Tailwind 配置、DTCG 令牌，以及 JSON / CSV，可自由使用、无水印。']],
        'tw' => [['正文文字的對比度要多少？','正文與背景對比度至少 4.5:1（WCAG 2.2 AA 級）；大型文字（≥24px，或 ≥18px 粗體）至少 3:1。'],
                 ['APCA 是強制性的嗎？','不是。法規依據是 EN 301 549 與 WCAG 2.1/2.2 AA 級；APCA 出自 WCAG 3 草案，是更精細的自願參考，本站同時顯示兩者數值。'],
                 ['能下載配色嗎？','可以。匯出為 CSS 變數、Tailwind 設定、DTCG 令牌，以及 JSON / CSV，可自由使用、無浮水印。']],
    ],
    'home_market'    => [        // 料7 home.market（PENDING_NATIVE_REVIEW：母语终审后再上线定稿）
        'en' => 'Accessibility is becoming a legal requirement: since 28 June 2025 the European Accessibility Act applies to many digital services (Germany: BFSG; Spain: Ley 11/2023), referencing EN 301 549. Our tools help you verify contrast and color usage with traceable measurements — the assessment and the statement remain yours.',
        'de' => 'Barrierefreiheit ist Pflicht: Seit dem 28. Juni 2025 verlangt das Barrierefreiheitsstärkungsgesetz (BFSG) von vielen Online-Diensten eine Erklärung zur Barrierefreiheit nach § 14 BFSG sowie die Beachtung der harmonisierten Norm EN 301 549. Unsere Werkzeuge helfen Ihnen, Kontraste und Farbgebung nachvollziehbar zu prüfen. Die Bewertung und die Erklärung selbst erstellen und verantworten Sie.',
        'es' => 'La accesibilidad es obligatoria: desde el 28 de junio de 2025, la Ley 11/2023 (transposición de la Ley Europea de Accesibilidad) obliga a muchos servicios digitales a publicar una Declaración de accesibilidad conforme a la UNE-EN 301 549. El OADIS actúa como organismo de referencia. Nuestras herramientas te ayudan a medir contrastes; la evaluación y la declaración las elaboras y asumes tú.',
        'fr' => 'L\'accessibilité est une obligation : depuis l\'article 47 de la loi n° 2005-102 et la transposition de la directive européenne sur l\'accessibilité (applicable depuis le 28 juin 2025), de nombreux services doivent publier une déclaration d\'accessibilité conforme au RGAA, fondé sur l\'EN 301 549 / WCAG 2.1 AA. En cas de manquement, l\'usager peut saisir le Défenseur des droits. Nos outils vous aident à mesurer les contrastes ; l\'évaluation et la déclaration vous incombent.', // 料8 home.market（PENDING_NATIVE_REVIEW）
        'pt' => 'No Brasil, a LBI (Lei nº 13.146/2015) e o e-MAG (Modelo de Acessibilidade em Governo Eletrônico) orientam a acessibilidade digital. O e-MAG, sob licença CC BY-SA 3.0, traz uma tabela de contraste de cores que citamos aqui com atribuição. Use nossas ferramentas para medir os contrastes; a avaliação e a política de acessibilidade são sua responsabilidade.', // 料8 home.market（PENDING_NATIVE_REVIEW）
        'jp' => '日本のデジタル庁デザインシステムは、文字サイズを問わず本文色を4.5:1以上に揃えるなど、WCAGより厳格に運用しています。本ツールは JIS X 8341-3:2016 と WCAG 2.1/2.2 AA を踏まえた確認を行いますが、最終的な適合判定はご自身で実施してください。', // 料9 home.market（PENDING_NATIVE_REVIEW）
        'cn' => '中国《无障碍环境建设法》已于 2023-09-01 施行，网站与 App 应满足 GB/T 37668-2019 等无障碍可访问性要求。本工具帮助你测量对比度与色差；最终达标判定与声明，需由你自行评估并负责。', // 料9 home.market（PENDING_NATIVE_REVIEW）
    ],
    'val_seo_title'  => [
        'en'=>'All Color HEX Codes, RGB, CMYK & WCAG Values — Analogous Colors',
        'es'=>'Todos los códigos HEX, RGB, CMYK y contraste WCAG',
        'de'=>'Alle HEX-Codes, RGB-, CMYK- & WCAG-Werte',
        'fr'=>'Tous les codes HEX, RVB, CMJN et contrastes WCAG',
        'cn'=>'全部颜色 HEX 色号、RGB、CMYK 与 WCAG 对比度总表',
        'tw'=>'全部顏色 HEX 色號、RGB、CMYK 與 WCAG 對比度總表',
        'jp'=>'全色の HEX コード・RGB・CMYK・WCAG コントラスト一覧',
        'kr'=>'모든 색의 HEX 코드·RGB·CMYK·WCAG 대비 표',
        'pt'=>'Todos os códigos HEX, RGB, CMYK e contraste WCAG',
        'ru'=>'Все HEX-коды, RGB, CMYK и контраст WCAG',
        'it'=>'Tutti i codici HEX, RGB, CMYK e contrasto WCAG',
        'id'=>'Semua kode HEX, RGB, CMYK & kontras WCAG',
        'nl'=>'Alle HEX-codes, RGB, CMYK & WCAG-waarden',
        'pl'=>'Wszystkie kody HEX, RGB, CMYK i kontrast WCAG',
        'tr'=>'Tüm HEX kodları, RGB, CMYK ve WCAG değerleri',
        'cs'=>'Všechny HEX kódy, RGB, CMYK a WCAG hodnoty',
        'ar'=>'جميع أكواد HEX و RGB و CMYK وتباين WCAG',
        'hi'=>'सभी HEX कोड, RGB, CMYK और WCAG कंट्रास्ट',
        'vi'=>'Tất cả mã HEX, RGB, CMYK & tương phản WCAG',
        'fa'=>'همه کدهای HEX، RGB، CMYK و کنتراست WCAG',
        'uk'=>'Усі HEX-коди, RGB, CMYK та контраст WCAG',
        'th'=>'โค้ด HEX, RGB, CMYK & ความเปรียบต่าง WCAG ทั้งหมด',
        'bn'=>'সব HEX কোড, RGB, CMYK ও WCAG কনট্রাস্ট',
        'ms'=>'Semua kod HEX, RGB, CMYK & kontras WCAG',
    ],
    'val_seo_desc'   => [
        'en'=>'All {n} recorded colors with HEX, RGB, HSL, HSV, CMYK, OKLCH and WCAG white/black text contrast in one searchable table. Convert HEX to RGB, look up any hex color code, or check contrast ratios.',
        'es'=>'Los {n} colores con HEX, RGB, HSL, HSV, CMYK, OKLCH y contraste WCAG en una tabla buscable. Convierte HEX a RGB o consulta cualquier código hexadecimal.',
        'de'=>'Alle {n} Farben mit HEX, RGB, HSL, HSV, CMYK, OKLCH und WCAG-Kontrast in einer durchsuchbaren Tabelle. HEX in RGB umrechnen oder jeden HEX-Code nachschlagen.',
        'fr'=>'Les {n} couleurs avec HEX, RVB, TSL, HSV, CMJN, OKLCH et contraste WCAG dans un tableau cherchable. Convertir HEX en RVB ou chercher un code couleur.',
        'cn'=>'本站 {n} 个颜色的 HEX、RGB、HSL、HSV、CMYK、OKLCH 与 WCAG 白字/黑字对比度汇总在一张可搜索的表里；可查任意 HEX 色号、做 HEX 转 RGB、核对对比度。',
        'tw'=>'本站 {n} 個顏色的 HEX、RGB、HSL、HSV、CMYK、OKLCH 與 WCAG 白字/黑字對比度彙整在一張可搜尋的表裡；可查任意 HEX 色號、做 HEX 轉 RGB、核對對比度。',
        'jp'=>'{n} 色の HEX・RGB・HSL・HSV・CMYK・OKLCH・WCAG コントラストを検索可能な一表にまとめました。HEX→RGB 変換や色番号の照会に。',
        'kr'=>'{n} 개 색의 HEX·RGB·HSL·HSV·CMYK·OKLCH·WCAG 대비를 검색 가능한 표로 정리했습니다. HEX→RGB 변환과 색 코드 조회에 활용하세요.',
        'pt'=>'Todos os {n} cores com HEX, RGB, HSL, HSV, CMYK, OKLCH e contraste WCAG numa tabela pesquisável. Converta HEX em RGB ou consulte qualquer código.',
        'ru'=>'Все {n} цветов с HEX, RGB, HSL, HSV, CMYK, OKLCH и контрастом WCAG в одной таблице с поиском. Перевод HEX в RGB и поиск любого кода.',
        'it'=>'Tutti i {n} colori con HEX, RGB, HSL, HSV, CMYK, OKLCH e contrasto WCAG in una tabella cercabile. Converti HEX in RGB o cerca un codice.',
        'id'=>'Semua {n} warna dengan HEX, RGB, HSL, HSV, CMYK, OKLCH & kontras WCAG dalam satu tabel yang bisa dicari. Konversi HEX ke RGB atau cari kode warna.',
        'nl'=>'Alle {n} kleuren met HEX, RGB, HSL, HSV, CMYK, OKLCH en WCAG-contrast in één doorzoekbare tabel. Zet HEX om naar RGB of zoek een kleurcode op.',
        'pl'=>'Wszystkie {n} kolorów z HEX, RGB, HSL, HSV, CMYK, OKLCH i kontrastem WCAG w jednej przeszukiwalnej tabeli. Konwersja HEX na RGB.',
        'tr'=>'{n} rengin HEX, RGB, HSL, HSV, CMYK, OKLCH ve WCAG kontrastı tek bir aranabilir tabloda. HEX - RGB dönüşümü veya kod sorgulama.',
        'cs'=>'Všech {n} barev s HEX, RGB, HSL, HSV, CMYK, OKLCH a WCAG kontrastem v jedné prohledávatelné tabulce. Převod HEX na RGB.',
        'ar'=>'جميع الألوان الـ {n} مع HEX و RGB و HSL و HSV و CMYK و OKLCH وتباين WCAG في جدول واحد قابل للبحث. حوّل HEX إلى RGB.',
        'hi'=>'सभी {n} रंग HEX, RGB, HSL, HSV, CMYK, OKLCH और WCAG कंट्रास्ट के साथ एक खोजयोग्य तालिका में। HEX को RGB में बदलें।',
        'vi'=>'Tất cả {n} màu với HEX, RGB, HSL, HSV, CMYK, OKLCH & tương phản WCAG trong một bảng có thể tìm kiếm. Chuyển HEX sang RGB.',
        'fa'=>'همه {n} رنگ با HEX، RGB، HSL، HSV، CMYK، OKLCH و کنتراست WCAG در یک جدول قابل جستجو. تبدیل HEX به RGB.',
        'uk'=>'Усі {n} кольорів з HEX, RGB, HSL, HSV, CMYK, OKLCH та контрастом WCAG в одній таблиці з пошуком. Переведення HEX у RGB.',
        'th'=>'สีทั้ง {n} สีพร้อม HEX, RGB, HSL, HSV, CMYK, OKLCH และความเปรียบต่าง WCAG ในตารางเดียวที่ค้นหาได้ แปลง HEX เป็น RGB',
        'bn'=>'{n} টি রঙ HEX, RGB, HSL, HSV, CMYK, OKLCH ও WCAG কনট্রাস্টসহ একটিমাত্র অনুসন্ধানযোগ্য ছকে। HEX → RGB রূপান্তর।',
        'ms'=>'Semua {n} warna dengan HEX, RGB, HSL, HSV, CMYK, OKLCH & kontras WCAG dalam satu jadual boleh cari. Tukar HEX ke RGB.',
    ],
    'cmyk_seo_desc'  => [
        'en'=>'Convert HEX to CMYK or RGB to CMYK for print with a free browser-based converter, plus a CMYK table for all {n} recorded colors. Device-independent approximations; proof with an ICC profile.',
        'es'=>'Convierte HEX a CMYK o RGB a CMYK para impresión con un conversor gratuito, más una tabla CMYK de los {n} colores. Valores aproximados; comprueba con un perfil ICC.',
        'de'=>'HEX in CMYK oder RGB in CMYK für den Druck umrechnen – kostenloser Konverter im Browser, plus CMYK-Tabelle aller {n} Farben. Geräteunabhängige Näherungen, mit ICC-Profil prüfen.',
        'fr'=>'Convertissez HEX en CMJN ou RVB en CMJN pour l’impression avec un convertisseur gratuit, plus un tableau CMJN des {n} couleurs. Valeurs approximatives à vérifier avec un profil ICC.',
        'cn'=>'免费在线把 HEX 转 CMYK、RGB 转 CMYK（浏览器本地计算，不上传数据），并附 {n} 个颜色的 CMYK 对照表。表中为与设备无关的近似值，印刷请以 ICC 打样为准。',
        'tw'=>'免費線上把 HEX 轉 CMYK、RGB 轉 CMYK（瀏覽器本機計算，不上傳資料），並附 {n} 個顏色的 CMYK 對照表。表中為與設備無關的近似值，印刷請以 ICC 打樣為準。',
        'jp'=>'HEX→CMYK、RGB→CMYK をブラウザ内で無料換算（データ送信なし）。全 {n} 色の CMYK 表付き。値は近似値なので印刷時は ICC プロファイルで確認してください。',
        'kr'=>'HEX→CMYK, RGB→CMYK 무료 브라우저 변환기(데이터 전송 없음) + {n} 개 색 CMYK 표. 근사값이므로 인쇄 시 ICC 프로파일로 확인하세요.',
        'pt'=>'Converta HEX para CMYK ou RGB para CMYK para impressão num conversor gratuito no navegador, mais uma tabela CMYK das {n} cores. Valores aproximados; confirme com perfil ICC.',
        'ru'=>'Бесплатный конвертер HEX в CMYK и RGB в CMYK для печати прямо в браузере, плюс таблица CMYK всех {n} цветов. Приблизительные значения, проверяйте по ICC-профилю.',
        'it'=>'Converti HEX in CMYK o RGB in CMYK per la stampa con un convertitore gratuito nel browser, più una tabella CMYK di tutti i {n} colori. Valori approssimativi, verifica con profilo ICC.',
        'id'=>'Konversi HEX ke CMYK atau RGB ke CMYK untuk cetak gratis di browser, plus tabel CMYK {n} warna. Nilai perkiraan; verifikasi dengan profil ICC.',
        'nl'=>'Zet HEX om naar CMYK of RGB naar CMYK voor drukwerk met een gratis browser-converter, plus een CMYK-tabel van alle {n} kleuren. Benaderingen, controleer met ICC-profiel.',
        'pl'=>'Konwertuj HEX na CMYK lub RGB na CMYK do druku za darmo w przeglądarce, plus tabela CMYK wszystkich {n} kolorów. Wartości przybliżone, sprawdź profilem ICC.',
        'tr'=>'HEX - CMYK veya RGB - CMYK dönüşümü için ücretsiz tarayıcı aracı, ayrıca {n} rengin CMYK tablosu. Yaklaşık değerler; ICC profiliyle doğrulayın.',
        'cs'=>'Převádějte HEX na CMYK nebo RGB na CMYK pro tisk zdarma v prohlížeči, plus tabulka CMYK všech {n} barev. Přibližné hodnoty, ověřte ICC profilem.',
        'ar'=>'حوّل HEX إلى CMYK أو RGB إلى CMYK للطباعة بأداة مجانية في المتصفح، مع جدول CMYK لكل الألوان الـ {n}. قيم تقريبية؛ تحقق بملف ICC.',
        'hi'=>'HEX को CMYK या RGB को CMYK में प्रिंट के लिए मुफ़्त ब्राउज़र कनवर्टर, साथ में {n} रंगों की CMYK तालिका। अनुमानित मान; ICC प्रोफ़ाइल से जाँचें।',
        'vi'=>'Chuyển HEX sang CMYK hoặc RGB sang CMYK để in bằng công cụ miễn phí trên trình duyệt, kèm bảng CMYK {n} màu. Giá trị xấp xỉ; kiểm tra bằng ICC.',
        'fa'=>'تبدیل رایگان HEX به CMYK یا RGB به CMYK برای چاپ در مرورگر، به همراه جدول CMYK همه {n} رنگ. مقادیر تقریبی؛ با پروفایل ICC بررسی کنید.',
        'uk'=>'Безкоштовний конвертер HEX у CMYK та RGB у CMYK для друку в браузері, плюс таблиця CMYK усіх {n} кольорів. Наближені значення, перевіряйте ICC-профілем.',
        'th'=>'แปลง HEX เป็น CMYK หรือ RGB เป็น CMYK สำหรับพิมพ์ฟรีในเบราว์เซอร์ พร้อมตาราง CMYK ของสีทั้ง {n} สี ค่าประมาณ ตรวจสอบด้วย ICC',
        'bn'=>'প্রিন্টের জন্য HEX → CMYK বা RGB → CMYK বিনামূল্যে ব্রাউজার কনভার্টার, সাথে {n} রঙের CMYK ছক। আনুমানিক মান; ICC দিয়ে যাচাই করুন।',
        'ms'=>'Tukar HEX ke CMYK atau RGB ke CMYK untuk cetak secara percuma dalam pelayar, serta jadual CMYK {n} warna. Nilai anggaran; sahkan dengan profil ICC.',
    ],
    'cmyk_seo_title' => [
        'en'=>'HEX to CMYK Converter & RGB to CMYK Table — Analogous Colors',
        'es'=>'Convertidor HEX a CMYK y tabla RGB a CMYK',
        'de'=>'HEX-zu-CMYK-Konverter & RGB-zu-CMYK-Tabelle',
        'fr'=>'Convertisseur HEX vers CMJN & tableau RVB vers CMJN',
        'cn'=>'HEX 转 CMYK 换算器与 RGB 转 CMYK 对照表',
        'tw'=>'HEX 轉 CMYK 換算器與 RGB 轉 CMYK 對照表',
        'jp'=>'HEX→CMYK 変換ツールと RGB→CMYK 早見表',
        'kr'=>'HEX→CMYK 변환기 & RGB→CMYK 표',
        'pt'=>'Conversor HEX para CMYK & tabela RGB para CMYK',
        'ru'=>'Конвертер HEX в CMYK и таблица RGB в CMYK',
        'it'=>'Convertitore HEX in CMYK & tabella RGB in CMYK',
        'id'=>'Konverter HEX ke CMYK & tabel RGB ke CMYK',
        'nl'=>'HEX naar CMYK omzetter & RGB naar CMYK tabel',
        'pl'=>'Konwerter HEX na CMYK & tabela RGB na CMYK',
        'tr'=>'HEX - CMYK dönüştürücü & RGB - CMYK tablosu',
        'cs'=>'Převodnіk HEX na CMYK & tabulka RGB na CMYK',
        'ar'=>'محول HEX إلى CMYK وجدول RGB إلى CMYK',
        'hi'=>'HEX से CMYK कनवर्टर और RGB से CMYK तालिका',
        'vi'=>'Bộ chuyển HEX sang CMYK & bảng RGB sang CMYK',
        'fa'=>'مبدل HEX به CMYK و جدول RGB به CMYK',
        'uk'=>'Конвертер HEX у CMYK & таблиця RGB у CMYK',
        'th'=>'ตัวแปลง HEX เป็น CMYK & ตาราง RGB เป็น CMYK',
        'bn'=>'HEX → CMYK কনভার্টার ও RGB → CMYK ছক',
        'ms'=>'Penukar HEX ke CMYK & jadual RGB ke CMYK',
    ],
    /** 长尾化 H2：含本页色名，逐页不同；24 国本地化 */
    'h_related_q'    => [
        'en'=>'Colors similar to {name}','es'=>'Colores similares a {name}','de'=>'Ähnliche Farben wie {name}',
        'fr'=>'Couleurs similaires à {name}','cn'=>'和{name}相近的颜色有哪些','tw'=>'和{name}相近的顏色有哪些',
        'jp'=>'{name}に似た色','kr'=>'{name}과 비슷한 색','pt'=>'Cores semelhantes a {name}',
        'ru'=>'Похожие цвета на {name}','it'=>'Colori simili a {name}','id'=>'Warna serupa {name}',
        'nl'=>'Vergelijkbare kleuren als {name}','pl'=>'Podobne kolory do {name}','tr'=>'{name} benzeri renkler',
        'cs'=>'Podobné barvy jako {name}','ar'=>'ألوان مشابهة لـ {name}','hi'=>'{name} के समान रंग',
        'vi'=>'Màu tương tự {name}','fa'=>'رنگ‌های مشابه {name}','uk'=>'Схожі кольори до {name}',
        'th'=>'สีที่ใกล้เคียง {name}','bn'=>'{name} এর অনুরূপ রঙ','ms'=>'Warna serupa {name}',
    ],
    'h_family_q'     => [
        'en'=>'More {fam} shades','es'=>'Más tonos {fam}','de'=>'Weitere {fam}-Farbtöne',
        'fr'=>'Autres nuances {fam}','cn'=>'更多{fam}系的颜色','tw'=>'更多{fam}系的顏色',
        'jp'=>'{fam}系の他の色','kr'=>'{fam} 계열의 다른 색','pt'=>'Mais tons {fam}',
        'ru'=>'Другие оттенки {fam}','it'=>'Altre sfumature {fam}','id'=>'Nuansa {fam} lainnya',
        'nl'=>'Meer {fam} tinten','pl'=>'Więcej odcieni {fam}','tr'=>'Diğer {fam} tonları',
        'cs'=>'Dalšі odstіny {fam}','ar'=>'درجات {fam} أخرى','hi'=>'अन्य {fam} शेड्स',
        'vi'=>'Thêm sắc độ {fam}','fa'=>'سایه‌های دیگر {fam}','uk'=>'Інші відтінки {fam}','th'=>'เฉด {fam} อื่นๆ','bn'=>'আরও {fam} শেড','ms'=>'Lagi ton {fam}',
    ],
    'h_aliases_q'    => [
        'en'=>'Other names for {name}','es'=>'Otros nombres de {name}','de'=>'Weitere Namen für {name}',
        'fr'=>'Autres noms de {name}','cn'=>'{name}的其他名字','tw'=>'{name}的其他名字',
        'jp'=>'{name}の他の名前','kr'=>'{name}의 다른 이름','pt'=>'Outros nomes de {name}',
        'ru'=>'Другие названия {name}','it'=>'Altri nomi di {name}','id'=>'Nama lain {name}',
        'nl'=>'Andere namen voor {name}','pl'=>'Inne nazwy {name}','tr'=>'{name} için diğer adlar',
        'cs'=>'Dalšі názvy {name}','ar'=>'أسماء أخرى لـ {name}','hi'=>'{name} के अन्य नाम',
        'vi'=>'Tên khác của {name}','fa'=>'نام‌های دیگر {name}','uk'=>'Інші назви {name}',
        'th'=>'ชื่ออื่นของ {name}','bn'=>'{name} এর অন্যান্য নাম','ms'=>'Nama lain {name}',
    ],
    'h_pair_q'       => [
        'en'=>'What colors go with {name}','es'=>'Qué colores combinan con {name}','de'=>'Welche Farben passen zu {name}',
        'fr'=>'Quelles couleurs vont avec {name}','cn'=>'{name}配什么颜色','tw'=>'{name}配什麼顏色',
        'jp'=>'{name}に合う色','kr'=>'{name}와 어울리는 색','pt'=>'Que cores combinam com {name}',
        'ru'=>'Какие цвета сочетаются с {name}','it'=>'Quali colori stanno bene con {name}','id'=>'Warna yang cocok dengan {name}',
        'nl'=>'Welke kleuren passen bij {name}','pl'=>'Jakie kolory pasują do {name}','tr'=>'{name} ile hangi renkler uyar',
        'cs'=>'Které barvy se hodі k {name}','ar'=>'ما الألوان التي تناسب {name}','hi'=>'{name} के साथ कौन से रंग',
        'vi'=>'Màu nào hợp với {name}','fa'=>'چه رنگ‌هایی با {name} هماهنگند','uk'=>'Які кольори поєднуються з {name}',
        'th'=>'สีไหนเข้ากับ {name}','bn'=>'{name} এর সাথে কোন রঙ মানায়','ms'=>'Warna apa sesuai dengan {name}',
    ],
    /** 首页色系分组标题：含 shades 长尾词 + 数量 */
    'home_fam_h3'    => [
        'en'=>'{fam} shades · {n} colors','es'=>'Tonos {fam} · {n} colores','de'=>'{fam}-Farbtöne · {n} Farben',
        'fr'=>'Nuances {fam} · {n} couleurs','cn'=>'{fam}系色阶 · {n} 个颜色','tw'=>'{fam}系色階 · {n} 個顏色',
        'jp'=>'{fam}系の色階 · {n} 色','kr'=>'{fam} 계열 색조 · {n} 색','pt'=>'Tons {fam} · {n} cores',
        'ru'=>'Оттенки {fam} · {n} цветов','it'=>'Sfumature {fam} · {n} colori','id'=>'Nuansa {fam} · {n} warna',
        'nl'=>'{fam} tinten · {n} kleuren','pl'=>'Odcienie {fam} · {n} kolorów','tr'=>'{fam} tonları · {n} renk',
        'cs'=>'Odstіny {fam} · {n} barev','ar'=>'درجات {fam} · {n} لون','hi'=>'{fam} शेड्स · {n} रंग',
        'vi'=>'Sắc độ {fam} · {n} màu','fa'=>'سایه‌های {fam} · {n} رنگ','uk'=>'Відтінки {fam} · {n} кольорів',
        'th'=>'เฉด {fam} · {n} สี','bn'=>'{fam} শেড · {n} রঙ','ms'=>'Ton {fam} · {n} warna',
    ],

    /* ---- 以下长句只给 12 个主要语言，其余按项目原则回退英文，不塞机翻 ---- */
    /** 问答式自然语言答案：全部由本页数据拼出，静态 HTML，逐页不同 */
    'qa_similar'     => [
        'en'=>'Colors similar to {name} (#{HEX}), nearest first: {list}. Ranked by perceptual OKLab color difference; {near1} is the closest recorded color.',
        'es'=>'Colores similares a {name} (#{HEX}), de más cercano a más lejano: {list}. Ordenados por diferencia de color OKLab; {near1} es el más cercano.',
        'de'=>'Ähnliche Farben wie {name} (#{HEX}), von nah nach fern: {list}. Sortiert nach wahrnehmungsgleichem OKLab-Farbabstand; {near1} liegt am nächsten.',
        'fr'=>'Couleurs similaires à {name} (#{HEX}), de la plus proche à la plus éloignée : {list}. Classées par différence de couleur OKLab ; {near1} est la plus proche.',
        'cn'=>'和{name}（#{HEX}）相近的颜色，由近到远依次是：{list}；按 OKLab 感知色差排序，其中 {near1} 最接近。',
        'tw'=>'和{name}（#{HEX}）相近的顏色，由近到遠依次是：{list}；按 OKLab 感知色差排序，其中 {near1} 最接近。',
        'jp'=>'{name}（#{HEX}）に似た色を近い順に：{list}。OKLab 知覚色差で並べており、{near1} が最も近い収録色です。',
        'kr'=>'{name}(#{HEX})과 비슷한 색을 가까운 순서로: {list}. OKLab 지각 색차로 정렬했으며 {near1}이 가장 가깝습니다.',
        'pt'=>'Cores semelhantes a {name} (#{HEX}), da mais próxima à mais distante: {list}. Ordenadas pela diferença de cor OKLab; {near1} é a mais próxima.',
        'ru'=>'Похожие цвета на {name} (#{HEX}), от ближайшего к дальнему: {list}. Упорядочены по перцептивной разнице OKLab; ближе всего {near1}.',
        'it'=>'Colori simili a {name} (#{HEX}), dal più vicino: {list}. Ordinati per differenza percettiva OKLab; {near1} è il più vicino.',
        'id'=>'Warna serupa {name} (#{HEX}), dari terdekat: {list}. Diurutkan menurut beda warna OKLab; {near1} paling dekat.',
    ],
    'qa_shades'      => [
        'en'=>'Shades of {name}: lighter tints {light}; darker shades {dark}. All ten lightness steps are listed below with copyable HEX codes.',
        'es'=>'Tonos de {name}: matices claros {light}; tonos oscuros {dark}. Los diez niveles de luminosidad están más abajo con códigos HEX copiables.',
        'de'=>'Farbtöne von {name}: hellere Tönungen {light}; dunklere Töne {dark}. Alle zehn Helligkeitsstufen stehen unten mit kopierbaren HEX-Codes.',
        'fr'=>'Nuances de {name} : teintes claires {light} ; nuances sombres {dark}. Les dix niveaux de luminosité sont plus bas avec leurs codes HEX copiables.',
        'cn'=>'{name}的色阶：浅色调 {light}，深色调 {dark}；下方列出 10 级明度阶梯，每级都可复制 HEX 色号。',
        'tw'=>'{name}的色階：淺色調 {light}，深色調 {dark}；下方列出 10 級明度階梯，每級都可複製 HEX 色號。',
        'jp'=>'{name} の色階：明るい色調 {light}、暗い色調 {dark}。10 段階の明度ステップを下に HEX コード付きで掲載しています。',
        'kr'=>'{name} 의 색조: 밝은 틴트 {light}, 어두운 셰이드 {dark}. 10단계 명도 스텝은 아래에 HEX 코드와 함께 있습니다.',
        'pt'=>'Tons de {name}: matizes claros {light}; tons escuros {dark}. Os dez nіveis de luminosidade estão abaixo com códigos HEX copiáveis.',
        'ru'=>'Оттенки {name}: светлые тона {light}; тёмные тона {dark}. Все десять ступеней светлоты приведены ниже с копируемыми HEX-кодами.',
        'it'=>'Sfumature di {name}: tinte chiare {light}; toni scuri {dark}. I dieci livelli di luminosità sono più sotto con codici HEX copiabili.',
        'id'=>'Nuansa {name}: tint terang {light}; bayangan gelap {dark}. Sepuluh tingkat kecerahan ada di bawah dengan kode HEX yang bisa disalin.',
    ],
    'qa_pair'        => [
        'en'=>'What colors go with {name}? The complementary color is #{comp}; analogous neighbours #{a1} and #{a3}; split-complementary #{s1}, #{s2}; triadic #{t1}, #{t2}.',
        'es'=>'¿Qué colores combinan con {name}? El complementario es #{comp}; vecinos análogos #{a1} y #{a3}; complementario dividido #{s1}, #{s2}; triádico #{t1}, #{t2}.',
        'de'=>'Welche Farben passen zu {name}? Komplementärfarbe #{comp}; analogue Nachbarn #{a1} und #{a3}; geteilt-komplementär #{s1}, #{s2}; triadisch #{t1}, #{t2}.',
        'fr'=>'Quelles couleurs vont avec {name} ? La complémentaire est #{comp} ; voisins analogues #{a1} et #{a3} ; complémentaire divisée #{s1}, #{s2} ; triadique #{t1}, #{t2}.',
        'cn'=>'{name}配什么颜色？互补色是 #{comp}，类似色邻色 #{a1} 与 #{a3}，分裂互补 #{s1}、#{s2}，三角色 #{t1}、#{t2}。',
        'tw'=>'{name}配什麼顏色？互補色是 #{comp}，類似色鄰色 #{a1} 與 #{a3}，分裂互補 #{s1}、#{s2}，三角色 #{t1}、#{t2}。',
        'jp'=>'{name}に合う色は？補色 #{comp}、類似色の隣 #{a1} と #{a3}、分裂補色 #{s1}・#{s2}、トライアド #{t1}・#{t2}。',
        'kr'=>'{name}와 어울리는 색? 보색 #{comp}, 유사색 이웃 #{a1}·#{a3}, 분할보색 #{s1}·#{s2}, 삼색조 #{t1}·#{t2}.',
        'pt'=>'Que cores combinam com {name}? A complementar é #{comp}; vizinhos análogos #{a1} e #{a3}; complementar dividida #{s1}, #{s2}; triádica #{t1}, #{t2}.',
        'ru'=>'Какие цвета сочетаются с {name}? Комплементарный #{comp}; аналогичные соседи #{a1} и #{a3}; раздельно-комплементарные #{s1}, #{s2}; триада #{t1}, #{t2}.',
        'it'=>'Quali colori stanno bene con {name}? Complementare #{comp}; vicini analoghi #{a1} e #{a3}; complementare divisa #{s1}, #{s2}; triadica #{t1}, #{t2}.',
        'id'=>'Warna yang cocok dengan {name}? Komplementer #{comp}; tetangga analog #{a1} & #{a3}; komplementer terbagi #{s1}, #{s2}; triadik #{t1}, #{t2}.',
    ],
    'qa_text'        => [
        'en'=>'White or black text on {name}? White gives {cw}:1 ({cwl}), black {cb}:1 ({cbl}); use {rec}. AA body text needs 4.5:1, large text 3:1, AAA 7:1.',
        'es'=>'¿Texto blanco o negro sobre {name}? Blanco {cw}:1 ({cwl}), negro {cb}:1 ({cbl}); usa {rec}. AA exige 4.5:1 para texto normal, 3:1 para grande y 7:1 para AAA.',
        'de'=>'Weißer oder schwarzer Text auf {name}? Weiß {cw}:1 ({cwl}), Schwarz {cb}:1 ({cbl}); empfohlen {rec}. AA braucht 4.5:1 für Fließtext, 3:1 für großen Text, AAA 7:1.',
        'fr'=>'Texte blanc ou noir sur {name} ? Blanc {cw}:1 ({cwl}), noir {cb}:1 ({cbl}) ; utilisez {rec}. AA exige 4.5:1 pour le texte courant, 3:1 pour le grand, AAA 7:1.',
        'cn'=>'{name}上放白字还是黑字？白字 {cw}:1（{cwl}），黑字 {cb}:1（{cbl}），推荐 {rec}；正文 AA 需 ≥4.5:1，大字 3:1，AAA 7:1。',
        'tw'=>'{name}上放白字還是黑字？白字 {cw}:1（{cwl}），黑字 {cb}:1（{cbl}），推薦 {rec}；正文 AA 需 ≥4.5:1，大字 3:1，AAA 7:1。',
        'jp'=>'{name}に白文字か黒文字か？白 {cw}:1（{cwl}）、黒 {cb}:1（{cbl}）、推奨 {rec}。本文 AA は 4.5:1、大字 3:1、AAA 7:1 が必要です。',
        'kr'=>'{name} 위에 흰 글자 vs 검은 글자? 흰 글자 {cw}:1({cwl}), 검은 글자 {cb}:1({cbl}), 권장 {rec}. 본문 AA 4.5:1, 큰 글자 3:1, AAA 7:1.',
        'pt'=>'Texto branco ou preto em {name}? Branco {cw}:1 ({cwl}), preto {cb}:1 ({cbl}); use {rec}. AA exige 4.5:1 para texto normal, 3:1 para grande, AAA 7:1.',
        'ru'=>'Белый или чёрный текст на {name}? Белый {cw}:1 ({cwl}), чёрный {cb}:1 ({cbl}); рекомендуем {rec}. Для AA нужно 4.5:1, для крупного 3:1, для AAA 7:1.',
        'it'=>'Testo bianco o nero su {name}? Bianco {cw}:1 ({cwl}), nero {cb}:1 ({cbl}); usa {rec}. AA richiede 4.5:1 per il testo normale, 3:1 per il grande, AAA 7:1.',
        'id'=>'Teks putih atau hitam di {name}? Putih {cw}:1 ({cwl}), hitam {cb}:1 ({cbl}); pakai {rec}. AA butuh 4.5:1, teks besar 3:1, AAA 7:1.',
    ],
    'qa_aliases'     => [
        'en'=>'Other names for {name}: {own}. {nt} names across {nl} languages are recorded for #{HEX} in this directory.',
        'es'=>'Otros nombres de {name}: {own}. Hay {nt} nombres en {nl} idiomas registrados para #{HEX}.',
        'de'=>'Weitere Namen für {name}: {own}. Für #{HEX} sind {nt} Namen in {nl} Sprachen erfasst.',
        'fr'=>'Autres noms de {name} : {own}. {nt} noms dans {nl} langues sont enregistrés pour #{HEX}.',
        'cn'=>'{name}的其他名字：{own}；本站为 #{HEX} 收录了 {nl} 种语言共 {nt} 个名字。',
        'tw'=>'{name}的其他名字：{own}；本站為 #{HEX} 收錄了 {nl} 種語言共 {nt} 個名字。',
        'jp'=>'{name}の他の名前：{own}。#{HEX} には {nl} 言語で {nt} 個の名前が収録されています。',
        'kr'=>'{name}의 다른 이름: {own}. #{HEX} 에 {nl}개 언어로 {nt}개 이름이 수록되어 있습니다.',
        'pt'=>'Outros nomes de {name}: {own}. {nt} nomes em {nl} idiomas registrados para #{HEX}.',
        'ru'=>'Другие названия {name}: {own}. Для #{HEX} записано {nt} названий на {nl} языках.',
        'it'=>'Altri nomi di {name}: {own}. Per #{HEX} sono registrati {nt} nomi in {nl} lingue.',
        'id'=>'Nama lain {name}: {own}. Tercatat {nt} nama dalam {nl} bahasa untuk #{HEX}.',
    ],
    /** 首页 / 栏目页长尾引导段：把真实问句静态写进 HTML */
    'home_qa'        => [
        'en'=>'Looking for the HEX code of a color, colors similar to a shade, what colors go with it, or the best text color on it? Every one of the {n} colors in this directory below has its own page with full HEX, RGB, HSL, HSV, CMYK, OKLCH and WCAG values, plus analogous, complementary and triadic palettes. Browse by color family, or use the color values table to search any HEX code.',
        'es'=>'¿Buscas el código HEX de un color, colores similares, qué colores combinan con él o el mejor color de texto? Cada uno de los {n} colores de abajo tiene su propia página con HEX, RGB, HSL, HSV, CMYK, OKLCH, contraste WCAG y paletas análogas, complementarias y triádicas.',
        'de'=>'Sie suchen den HEX-Code einer Farbe, ähnliche Farben, passende Farben oder die beste Textfarbe? Jede der {n} Farben unten hat eine eigene Seite mit HEX, RGB, HSL, HSV, CMYK, OKLCH, WCAG-Kontrast sowie analogen, komplementären und triadischen Paletten.',
        'fr'=>'Vous cherchez le code HEX d’une couleur, des couleurs similaires, les couleurs qui vont avec elle ou la meilleure couleur de texte ? Chacune des {n} couleurs ci-dessous a sa page avec HEX, RVB, TSL, HSV, CMJN, OKLCH, contraste WCAG et palettes analogues, complémentaires et triadiques.',
        'cn'=>'想查某个颜色的 HEX 色号、和它相近的颜色、它配什么颜色、或者上面放白字还是黑字？下面 {n} 个已收录颜色每个都有独立页面，含 HEX / RGB / HSL / HSV / CMYK / OKLCH 全部色值、WCAG 对比度，以及类似色、互补色、三角色配色方案。可按色系浏览，也可以去色值总表按 HEX 搜索。',
        'tw'=>'想查某個顏色的 HEX 色號、和它相近的顏色、它配什麼顏色、或上面放白字還是黑字？下面 {n} 個已收錄顏色每個都有獨立頁面，含 HEX / RGB / HSL / HSV / CMYK / OKLCH 全部色值、WCAG 對比度，以及類似色、互補色、三角色配色方案。可按色系瀏覽，也可以去色值總表按 HEX 搜尋。',
        'jp'=>'色の HEX コード、似た色、合う色、最適な文字色を探していませんか？下の {n} 色はそれぞれ専用ページを持ち、HEX / RGB / HSL / HSV / CMYK / OKLCH の全色値、WCAG コントラスト、類似色・補色・トライアドのパレットを掲載しています。',
        'kr'=>'색의 HEX 코드, 비슷한 색, 어울리는 색, 최적의 글자색을 찾으시나요? 아래 {n} 개 색은 각각 전용 페이지에서 HEX / RGB / HSL / HSV / CMYK / OKLCH 전체 값, WCAG 대비, 유사색·보색·삼색조 팔레트를 제공합니다.',
        'pt'=>'Procura o código HEX de uma cor, cores semelhantes, cores que combinam ou a melhor cor de texto? Cada uma das {n} cores abaixo tem página própria com HEX, RGB, HSL, HSV, CMYK, OKLCH, contraste WCAG e paletas análogas, complementares e triádicas.',
        'ru'=>'Ищете HEX-код цвета, похожие цвета, сочетающиеся цвета или лучший цвет текста? У каждой из {n} цветов ниже есть страница с HEX, RGB, HSL, HSV, CMYK, OKLCH, контрастом WCAG и аналогичными, комплементарными, триадными палитрами.',
        'it'=>'Cerchi il codice HEX di un colore, colori simili, colori abbinati o il miglior colore del testo? Ognuno dei {n} colori sotto ha una pagina con HEX, RGB, HSL, HSV, CMYK, OKLCH, contrasto WCAG e palette analoghe, complementari e triadiche.',
        'id'=>'Mencari kode HEX, warna serupa, warna yang cocok, atau warna teks terbaik? Setiap dari {n} warna di bawah punya halaman sendiri dengan HEX, RGB, HSL, HSV, CMYK, OKLCH, kontras WCAG & palet analog, komplementer, triadik.',
    ],
    'val_qa'         => [
        'en'=>'What color is a HEX code, how do I convert HEX to RGB, what is the CMYK of a color, and what WCAG contrast ratio does it have? This table answers all of them in one place: {n} recorded colors with HEX, RGB, HSL, HSV, CMYK, OKLCH and white/black text contrast. Use the search box to find a name or paste any 6-digit HEX code.',
        'es'=>'¿Qué color es un código HEX, cómo convertir HEX a RGB, cuál es el CMYK de un color y qué contraste WCAG tiene? Esta tabla responde a todo: {n} colores con HEX, RGB, HSL, HSV, CMYK, OKLCH y contraste de texto blanco/negro.',
        'de'=>'Welche Farbe ist ein HEX-Code, wie rechnet man HEX in RGB um, was ist der CMYK-Wert und welcher WCAG-Kontrast gilt? Diese Tabelle beantwortet alles: {n} Farben mit HEX, RGB, HSL, HSV, CMYK, OKLCH und Kontrast für weißen/schwarzen Text.',
        'fr'=>'Quelle couleur correspond à un code HEX, comment convertir HEX en RVB, quel est le CMJN et le contraste WCAG ? Ce tableau répond à tout : {n} couleurs avec HEX, RVB, TSL, HSV, CMJN, OKLCH et contraste texte blanc/noir.',
        'cn'=>'某个 HEX 色号是什么颜色、HEX 怎么转 RGB、CMYK 是多少、WCAG 对比度够不够？这张表一次回答：{n} 个已收录颜色，含 HEX / RGB / HSL / HSV / CMYK / OKLCH，以及白字与黑字的对比度。用搜索框按颜色名或 6 位 HEX 色号查找。',
        'tw'=>'某個 HEX 色號是什麼顏色、HEX 怎麼轉 RGB、CMYK 是多少、WCAG 對比度夠不夠？這張表一次回答：{n} 個已收錄顏色，含 HEX / RGB / HSL / HSV / CMYK / OKLCH，以及白字與黑字的對比度。用搜尋框按顏色名或 6 位 HEX 色號查找。',
        'jp'=>'HEX コードは何色か、HEX を RGB にどう変換するか、CMYK はいくつか、WCAG コントラストは？この表がまとめて回答します：{n} 色の HEX / RGB / HSL / HSV / CMYK / OKLCH と白・黒文字のコントラスト。',
        'kr'=>'HEX 코드가 무슨 색인지, HEX→RGB 변환, CMYK 값, WCAG 대비는? 이 표가 한 번에 답합니다: {n} 개 색의 HEX / RGB / HSL / HSV / CMYK / OKLCH 와 흰·검은 글자 대비.',
        'pt'=>'Que cor é um código HEX, como converter HEX para RGB, qual o CMYK e o contraste WCAG? Esta tabela responde a tudo: {n} cores com HEX, RGB, HSL, HSV, CMYK, OKLCH e contraste de texto branco/preto.',
        'ru'=>'Какой цвет у HEX-кода, как перевести HEX в RGB, каков CMYK и контраст WCAG? Эта таблица отвечает на всё: {n} цветов с HEX, RGB, HSL, HSV, CMYK, OKLCH и контрастом белого/чёрного текста.',
        'it'=>'Che colore è un codice HEX, come convertire HEX in RGB, qual è il CMYK e il contrasto WCAG? Questa tabella risponde a tutto: {n} colori con HEX, RGB, HSL, HSV, CMYK, OKLCH e contrasto testo bianco/nero.',
        'id'=>'Kode HEX itu warna apa, bagaimana HEX ke RGB, berapa CMYK, dan rasio kontras WCAG? Tabel ini menjawab semuanya: {n} warna dengan HEX, RGB, HSL, HSV, CMYK, OKLCH & kontras teks putih/hitam.',
    ],
    'cmyk_qa'        => [
        'en'=>'How do I convert HEX to CMYK, or RGB to CMYK for print? Pick or type any color above to see its CMYK breakdown instantly, computed in your browser. The table below lists CMYK for all {n} recorded colors alongside HEX and RGB. Screen colors need an ICC profile for accurate print conversion; these values are device-independent approximations.',
        'es'=>'¿Cómo convertir HEX a CMYK o RGB a CMYK para imprimir? Elige o escribe un color arriba para ver su desglose CMYK al instante. La tabla below lista el CMYK de los {n} colores junto a HEX y RGB.',
        'de'=>'Wie rechnet man HEX in CMYK oder RGB in CMYK für den Druck um? Farbe oben wählen oder eingeben. Die Tabelle unten listet CMYK für alle {n} Farben mit HEX und RGB.',
        'fr'=>'Comment convertir HEX en CMJN ou RVB en CMJN pour l’impression ? Choisissez une couleur ci-dessus. Le tableau ci-dessous donne le CMJN des {n} couleurs avec HEX et RVB.',
        'cn'=>'HEX 怎么转 CMYK、RGB 怎么转印刷 CMYK？在上面选颜色或直接输入色值，浏览器本地立刻算出 CMYK 分解；下表列出全部 {n} 个颜色的 HEX / RGB / CMYK。屏幕色需经 ICC 描述文件才能准确印刷换算，表中为与设备无关的近似值。',
        'tw'=>'HEX 怎麼轉 CMYK、RGB 怎麼轉印刷 CMYK？在上面選顏色或直接輸入色值，瀏覽器本機立刻算出 CMYK 分解；下表列出全部 {n} 個顏色的 HEX / RGB / CMYK。螢幕色需經 ICC 描述檔才能準確印刷換算，表中為與設備無關的近似值。',
        'jp'=>'HEX→CMYK、RGB→CMYK の印刷換算は？上で色を選ぶか入力すると CMYK 内訳を即座に表示。下の表は {n} 色の HEX / RGB / CMYK を掲載しています。',
        'kr'=>'HEX→CMYK, RGB→CMYK 인쇄 변환은? 위에서 색을 고르거나 입력하면 CMYK 분해값이 바로 나옵니다. 아래 표는 {n} 개 색의 HEX / RGB / CMYK 입니다.',
        'pt'=>'Como converter HEX para CMYK ou RGB para CMYK para impressão? Escolha uma cor acima. A tabela abaixo lista o CMYK das {n} cores com HEX e RGB.',
        'ru'=>'Как перевести HEX в CMYK или RGB в CMYK для печати? Выберите цвет выше. Таблица ниже содержит CMYK для всех {n} цветов вместе с HEX и RGB.',
        'it'=>'Come convertire HEX in CMYK o RGB in CMYK per la stampa? Scegli un colore sopra. La tabella sotto elenca il CMYK di tutti i {n} colori con HEX e RGB.',
        'id'=>'Bagaimana HEX ke CMYK atau RGB ke CMYK untuk cetak? Pilih warna di atas. Tabel di bawah memuat CMYK {n} warna beserta HEX dan RGB.',
    ],
    /** 「#HEX 是什么颜色」的问句式答案，替换原 hex_answer 的平铺句 */
    'qa_what'        => [
        'en'=>'What color is #{HEX}? It is {name}. #{HEX} in RGB is {RGB}; HSL {HSL}; HSV {HSV}; CMYK {CMYK}; OKLCH {OKLCH}.',
        'es'=>'¿Qué color es #{HEX}? Es {name}. #{HEX} en RGB es {RGB}; HSL {HSL}; HSV {HSV}; CMYK {CMYK}; OKLCH {OKLCH}.',
        'de'=>'Welche Farbe ist #{HEX}? Es ist {name}. #{HEX} in RGB ist {RGB}; HSL {HSL}; HSV {HSV}; CMYK {CMYK}; OKLCH {OKLCH}.',
        'fr'=>'Quelle couleur est #{HEX} ? C’est {name}. #{HEX} en RVB est {RGB}; TSL {HSL}; HSV {HSV}; CMJN {CMYK}; OKLCH {OKLCH}.',
        'cn'=>'#{HEX} 是什么颜色？是{name}。RGB {RGB}，HSL {HSL}，HSV {HSV}，CMYK {CMYK}，OKLCH {OKLCH}。',
        'tw'=>'#{HEX} 是什麼顏色？是{name}。RGB {RGB}，HSL {HSL}，HSV {HSV}，CMYK {CMYK}，OKLCH {OKLCH}。',
        'jp'=>'#{HEX} は何色？{name} です。RGB {RGB}、HSL {HSL}、HSV {HSV}、CMYK {CMYK}、OKLCH {OKLCH}。',
        'kr'=>'#{HEX} 은 무슨 색? {name} 입니다. RGB {RGB}, HSL {HSL}, HSV {HSV}, CMYK {CMYK}, OKLCH {OKLCH}.',
        'pt'=>'Que cor é #{HEX}? É {name}. #{HEX} em RGB é {RGB}; HSL {HSL}; HSV {HSV}; CMYK {CMYK}; OKLCH {OKLCH}.',
        'ru'=>'Какой цвет у #{HEX}? Это {name}. #{HEX} в RGB: {RGB}; HSL {HSL}; HSV {HSV}; CMYK {CMYK}; OKLCH {OKLCH}.',
        'it'=>'Che colore è #{HEX}? È {name}. #{HEX} in RGB è {RGB}; HSL {HSL}; HSV {HSV}; CMYK {CMYK}; OKLCH {OKLCH}.',
        'id'=>'Warna apa #{HEX}? {name}. #{HEX} dalam RGB {RGB}; HSL {HSL}; HSV {HSV}; CMYK {CMYK}; OKLCH {OKLCH}.',
    ],
];

/**
 * 详情页「实用工具」文案。
 * 只放短标签（24 国齐全）；长说明句只给主要语言、其余回退英文，不塞机翻。
 * CSS / SCSS / JSON / WCAG 等国际术语一律不翻译。
 */
const I18N_TOOLS = [
    'tools_title'    => ['en'=>'Tools','es'=>'Herramientas','de'=>'Werkzeuge','fr'=>'Outils','cn'=>'实用工具','tw'=>'實用工具','jp'=>'ツール','kr'=>'도구','pt'=>'Ferramentas','ru'=>'Инструменты','it'=>'Strumenti','id'=>'Alat','nl'=>'Gereedschap','pl'=>'Narzędzia','tr'=>'Araçlar','cs'=>'Nástroje','ar'=>'أدوات','hi'=>'उपकरण','vi'=>'Công cụ','fa'=>'ابزارها','uk'=>'Інструменти','th'=>'เครื่องมือ','bn'=>'সরঞ্জাম','ms'=>'Alat'],
    'tools_swatch'   => ['en'=>'Color card','es'=>'Tarjeta de color','de'=>'Farbkarte','fr'=>'Carte couleur','cn'=>'色卡','tw'=>'色卡','jp'=>'カラーカード','kr'=>'색 카드','pt'=>'Cartão de cor','ru'=>'Карточка цвета','it'=>'Cartella colori','id'=>'Kartu warna','nl'=>'Kleurkaart','pl'=>'Karta koloru','tr'=>'Renk kartı','cs'=>'Karta barev','ar'=>'بطاقة لون','hi'=>'रंग कार्ड','vi'=>'Thẻ màu','fa'=>'کارت رنگ','uk'=>'Картка кольору','th'=>'การ์ดสี','bn'=>'রঙ কার্ড','ms'=>'Kad warna'],
    'tools_contrast' => ['en'=>'Contrast','es'=>'Contraste','de'=>'Kontrast','fr'=>'Contraste','cn'=>'对比度','tw'=>'對比度','jp'=>'コントラスト','kr'=>'대비','pt'=>'Contraste','ru'=>'Контраст','it'=>'Contrasto','id'=>'Kontras','nl'=>'Contrast','pl'=>'Kontrast','tr'=>'Kontrast','cs'=>'Kontrast','ar'=>'التباين','hi'=>'कंट्रास्ट','vi'=>'Tương phản','fa'=>'کنتراست','uk'=>'Контраст','th'=>'ความเปรียบต่าง','bn'=>'কনট্রাস্ট','ms'=>'Kontras'],
    'tools_fg'       => ['en'=>'Text','es'=>'Texto','de'=>'Text','fr'=>'Texte','cn'=>'文字','tw'=>'文字','jp'=>'文字','kr'=>'글자','pt'=>'Texto','ru'=>'Текст','it'=>'Testo','id'=>'Teks','nl'=>'Tekst','pl'=>'Tekst','tr'=>'Metin','cs'=>'Text','ar'=>'النص','hi'=>'पाठ','vi'=>'Chữ','fa'=>'متن','uk'=>'Текст','th'=>'ข้อความ','bn'=>'লেখা','ms'=>'Teks'],
    'tools_bg'       => ['en'=>'Background','es'=>'Fondo','de'=>'Hintergrund','fr'=>'Fond','cn'=>'背景','tw'=>'背景','jp'=>'背景','kr'=>'배경','pt'=>'Fundo','ru'=>'Фон','it'=>'Sfondo','id'=>'Latar','nl'=>'Achtergrond','pl'=>'Tło','tr'=>'Arka plan','cs'=>'Pozadі','ar'=>'الخلفية','hi'=>'पृष्ठभूमि','vi'=>'Nền','fa'=>'پس‌زمینه','uk'=>'Фон','th'=>'พื้นหลัง','bn'=>'পটভূমি','ms'=>'Latar'],
    'tools_sample'   => ['en'=>'Sample text','es'=>'Texto de ejemplo','de'=>'Beispieltext','fr'=>'Texte d’exemple','cn'=>'示例文字','tw'=>'範例文字','jp'=>'サンプル文字','kr'=>'예시 글자','pt'=>'Texto de exemplo','ru'=>'Пример текста','it'=>'Testo di esempio','id'=>'Teks contoh','nl'=>'Voorbeeldtekst','pl'=>'Przykładowy tekst','tr'=>'Örnek metin','cs'=>'Ukázkový text','ar'=>'نص تجريبي','hi'=>'नमूना पाठ','vi'=>'Văn bản mẫu','fa'=>'متن نمونه','uk'=>'Зразок тексту','th'=>'ข้อความตัวอย่าง','bn'=>'নমুনা লেখা','ms'=>'Teks contoh'],
    'tools_preview'  => ['en'=>'Live preview','es'=>'Vista previa','de'=>'Vorschau','fr'=>'Aperçu','cn'=>'实景预览','tw'=>'實景預覽','jp'=>'プレビュー','kr'=>'미리보기','pt'=>'Pré-visualização','ru'=>'Предпросмотр','it'=>'Anteprima','id'=>'Pratinjau','nl'=>'Voorbeeld','pl'=>'Podgląd','tr'=>'Önizleme','cs'=>'Náhled','ar'=>'معاينة','hi'=>'पूर्वावलोकन','vi'=>'Xem trước','fa'=>'پیش‌نمایش','uk'=>'Попередній перегляд','th'=>'ตัวอย่าง','bn'=>'প্রিভিউ','ms'=>'Pratonton'],
    'tools_steps'    => ['en'=>'Lightness steps','es'=>'Escalones de luz','de'=>'Helligkeitsstufen','fr'=>'Niveaux de lumière','cn'=>'明度阶梯','tw'=>'明度階梯','jp'=>'明度ステップ','kr'=>'명도 단계','pt'=>'Degraus de luz','ru'=>'Ступени светлоты','it'=>'Gradazioni di luminosità','id'=>'Tingkat kecerahan','nl'=>'Lichtheidsstappen','pl'=>'Stopnie jasności','tr'=>'Parlaklık basamakları','cs'=>'Stupně světlosti','ar'=>'درجات الإضاءة','hi'=>'चमक के स्तर','vi'=>'Cấp độ sáng','fa'=>'پله‌های روشنایی','uk'=>'Ступені світлоти','th'=>'ระดับความสว่าง','bn'=>'উজ্জ্বলতার ধাপ','ms'=>'Tahap kecerahan'],
    'tools_note'     => ['en'=>'Everything below runs in your browser — nothing is sent to a server.','es'=>'Todo funciona en tu navegador; no se envіa nada al servidor.','de'=>'Alles läuft im Browser – es werden keine Daten an den Server gesendet.','fr'=>'Tout fonctionne dans votre navigateur, sans envoi au serveur.','cn'=>'下面的工具都在浏览器本地计算，不会向服务器发送任何数据。','tw'=>'下面的工具都在瀏覽器本機計算，不會向伺服器傳送任何資料。','jp'=>'以下のツールはすべてブラウザ内で動作し、サーバーには送信しません。','kr'=>'아래 도구는 모두 브라우저에서 동작하며 서버로 전송되지 않습니다.','pt'=>'Tudo funciona no navegador, sem enviar dados ao servidor.','ru'=>'Всё считается в браузере, на сервер ничего не отправляется.','it'=>'Tutto funziona nel browser, nessun dato viene inviato al server.','id'=>'Semua berjalan di browser, tidak ada data dikirim ke server.'],
];

function T(string $lang, string $key): string
{
    // 语言专属字典优先于英文兜底：否则新增语言会直接吃到英文句子，
    // I18N_24 / I18N_12 里的本地短文案永远不会被用到。
    return I18N_GAP[$key][$lang]
        ?? I18N_24[$lang][$key]
        ?? I18N_TOOLS[$key][$lang]
        ?? I18N_EXTRA[$key][$lang]
        ?? I18N_12[$lang][$key]
        ?? I18N[$key][$lang]
        ?? I18N_TOOLS[$key]['en']
        ?? I18N_EXTRA[$key]['en']
        ?? I18N[$key]['en']
        ?? $key;
}

/** 色系名的本地化；未知色系回退到 other */
function famLabel(string $lang, string $family): string
{
    return T($lang, 'fam_' . ($family !== '' ? $family : 'other'));
}

/** 明度取值的本地化 */
function ltLabel(string $lang, string $lightness): string
{
    return T($lang, 'lt_' . ($lightness !== '' ? $lightness : 'mid'));
}

/** WCAG 等级里带文字的两档本地化，AAA / AA 是通用缩写不动 */
function wcagLabel(string $lang, string $level): string
{
    if ($level === 'Fail')     { return T($lang, 'wcag_fail'); }
    if ($level === 'AA Large') { return T($lang, 'wcag_aa_large'); }
    return $level;
}

/**
 * 「每色不同」的页面导语：把本页数据填进本地化句式。
 * 名字、HEX、色系、明度、饱和度、对比度、推荐文字色、名字数、语言数、
 * 相近色名全部来自母版，且逐色不同 —— 不是全站重复的一句模板文案。
 */
function colorLead(string $lang, array $c): string
{
    $d = $c['color'] ?? [];
    if (!$d) {
        return '<p class="lead">' . h(T($lang, 'lead')) . '</p>';
    }
    $wcagW = wcagLabel($lang, (string) ($d['wcag_white'] ?? 'Fail'));
    $wcagB = wcagLabel($lang, (string) ($d['wcag_black'] ?? 'Fail'));

    $sat = (int) ($d['hsl_s'] ?? 0);
    $lt  = $d['lightness'] ?? 'mid';
    if (($d['achromatic'] ?? '0') === '1') {
        $bucket = 'neutral';
    } elseif (in_array($lt, ['very-light', 'light'], true) && $sat < 40) {
        $bucket = 'pale';
    } elseif ($sat >= 60) {
        $bucket = 'vivid';
    } elseif ($lt === 'dark') {
        $bucket = 'dark';
    } else {
        $bucket = 'mid';
    }

    $near = [];
    foreach (array_slice($c['related'] ?? [], 0, 3) as $it) {
        $near[] = $it['name'] . ' #' . strtoupper($it['hex']);
    }
    if (!$near) {
        $near[] = T($lang, 'near_none');
    }

    $map = [
        '{name}'  => $c['name'],
        '{HEX}'   => strtoupper($c['hex']),
        '{std}'   => ($d['is_w3c'] ?? '0') === '1' ? T($lang, 'std_yes') : T($lang, 'std_no'),
        '{fam}'   => famLabel($lang, (string) ($d['family'] ?? '')),
        '{lt}'    => ltLabel($lang, (string) $lt),
        '{sat}'   => (string) $sat,
        '{cw}'    => number_format((float) ($d['contrast_white'] ?? 0), 2),
        '{cb}'    => number_format((float) ($d['contrast_black'] ?? 0), 2),
        '{cwl}'   => (string) $wcagW,
        '{cbl}'   => (string) $wcagB,
        '{rec}'   => (string) ($d['recommended_text'] ?? ''),
        '{nt}'    => (string) ($d['name_total'] ?? 0),
        '{nl}'    => (string) ($d['langs_with_name'] ?? 0),
        '{near}'  => qaJoin($lang, $near),
        '{usage}' => T($lang, 'usage_' . $bucket),
    ];
    $s1 = strtr(T($lang, 'lead_1'), $map);
    $s2 = strtr(T($lang, 'lead_2'), $map);
    $s3 = strtr(T($lang, 'lead_3'), $map);

    return '<p class="lead">' . h($s1 . ' ' . $s2) . '</p>' . "\n"
         . '<div class="tip"><b>' . h(T($lang, 'h_usage')) . (in_array($lang, ['cn', 'tw', 'jp', 'kr'], true) ? '：' : ':') . '</b> ' . h($s3) . '</div>' . "\n";
}

function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function langPrefix(string $lang): string { return $lang === 'en' ? '' : $lang . '/'; }

/** M122: 分享还原降级说明（D3 母本"可爬降级说明"）——挂 5 个依赖 JS/URL 状态的页面 */
function share_noscript(string $lang): string
{
    return '<noscript><p style="background:#f6f7f8;border-left:4px solid var(--accent);padding:10px 14px;border-radius:6px">'
        . h(T($lang, 'share_noscript')) . '</p></noscript>' . "\n";
}

/** M93: 保存按钮兜底文案（audit/contrast 等无本地 keep 键的页共用；keep.js 加载后覆盖为本地化） */
const SAVE_LABELS = [
    'en' => 'Save palette', 'de' => 'Palette speichern', 'es' => 'Guardar paleta', 'fr' => 'Enregistrer la palette',
    'pt' => 'Salvar paleta', 'jp' => 'パレットを保存', 'cn' => '保存配色', 'tw' => '儲存配色',
];
/** M104: 复制链接按钮文案（contrast 等带 URL 状态的工具面） */
const SHARE_LABELS = [
    'en' => 'Copy link', 'de' => 'Link kopieren', 'es' => 'Copiar enlace', 'fr' => 'Copier le lien',
    'pt' => 'Copiar link', 'jp' => 'リンクをコピー', 'cn' => '复制链接', 'tw' => '複製連結',
];

/** URL 全站统一目录形（老板 2026-12-20 拍板）：/blue/、/cn/%E8%93%9D%E8%89%B2/、/cn/；
 *  canonical / sitemap loc / 内链 / hreflang / 重定向目标同源同形。
 *  静态托管(CF Pages)会把无斜杠请求自动 301 到目录形，站方不再手写 301（新站无历史包袱）。 */
function urlFor(string $lang, string $slug): string
{
    $slug = rtrim($slug, '/'); // 12-23 M269 根治：调用方常带尾斜杠（'tool/'）——旧版被 rawurlencode 成 %2F 入 sitemap（46 条历史畸值即此）
    return '/' . langPrefix($lang) . ($slug === '' ? '' : rawurlencode($slug) . '/');
}

/**
 * 栏目 / 首页路径：bare 已含尾斜杠（'colors/'、'cmyk/'）或为空。
 * 全站目录形统一后与 urlFor 产形一致。
 */
function pageUrl(string $lang, string $bare): string
{
    return '/' . langPrefix($lang) . $bare;
}

/**
 * Q56 桶二①烤集整备：CF Bulk 主表（线上现实）里「名合并」行＝src 页必须不存在（301 才是其终态）。
 * 单源＝docs/cf/bulk_redirects_v3.csv 本身——烤面、sitemap、声明三侧同读一张表，杜绝再造双态。
 * 排除：补杠自指形（src+/==dst，CF 自动行为重复，无害保留）；ctgw 族（Q56 裁一候裁，暂不摘页）。
 * @return array<string,string> 解码后小写路径(无尾杠) => 目标路径
 */
function bulkRetireMap(): array
{
    if (isset($GLOBALS['BULK_RETIRE'])) { return $GLOBALS['BULK_RETIRE']; }
    $map = [];
    $f = dirname(__DIR__, 2) . '/docs/cf/bulk_redirects_v3.csv';
    if (is_file($f) && ($fh = fopen($f, 'rb')) !== false) {
        fgetcsv($fh);
        while (($r = fgetcsv($fh)) !== false) {
            $sp = (string) parse_url(trim((string) ($r[0] ?? ''), '"'), PHP_URL_PATH);
            $dp = (string) parse_url(trim((string) ($r[1] ?? ''), '"'), PHP_URL_PATH);
            if ($sp === '' || $sp[0] !== '/' || $dp === '') { continue; }
            $k = rtrim(mb_strtolower(rawurldecode($sp)), '/');
            if ($k === '') { continue; } // Q58-② 定案全退：ctgw 豁免撤（总管 12-24 裁）——子页随 bulk 行一并摘，hub 面保留承接
            if (rtrim(mb_strtolower(rawurldecode($dp)), '/') === $k) { continue; }         // 补杠自指
            $map[$k] = rtrim(mb_strtolower(rawurldecode($dp)), '/');
        }
        fclose($fh);
    }
    return $GLOBALS['BULK_RETIRE'] = $map;
}

/**
 * Q58-④B：栏目页 hreflang 整簇单源——与 devShell 同一 hubFaces 口径，
 * 令「en 面不反宣 locale」与「locale 宣 en」必然互指（簇同源生成，声明无从单向）。
 */
function hubAltBlock(string $lang, string $bare): string
{
    $bare = ltrim($bare, '/');
    $out = [];
    foreach (hubFaces($bare) as $lg) {
        $out[] = '<link rel="alternate" hreflang="' . h(HTML_LANG[$lg]) . '" href="' . h(SITE_ORIGIN . '/' . ($lg === 'en' ? '' : $lg . '/') . $bare) . '">';
    }
    $out[] = '<link rel="alternate" hreflang="x-default" href="' . h(SITE_ORIGIN . '/' . $bare) . '">';
    return implode("\n", $out);
}

/**
 * G3 R3（12-24 桶二①派生死链）：栏目页 hreflang 互指只能列「该 slug 真会烤出」的语面。
 * build.php 的写盘跳过名单＝本表唯一真相（jp 壳层汉字禁 / 国旗正字含汉字＝合法缺面，
 * 宁缺毋滥条款）；两处若漂移，build.php 尾部的烤后内链闸会直接把烤面打回，不许带声明上线。
 * @return string[] 该 slug 实际存在的语面（含 en）
 */
function hubFaces(string $bare): array
{
    $bare = rtrim(ltrim($bare, '/'), '/');
    static $missing = [
        'color-names' => ['jp'],
        'flags'       => ['jp'],
        'data'        => ['jp'],
    ];
    $skip = $missing[$bare] ?? [];
    return array_values(array_filter(BAKE_KEEP, static fn($lg) => !in_array($lg, $skip, true)));
}

function siteUrl(string $lang, string $slug): string
{
    return SITE_ORIGIN . urlFor($lang, $slug);
}

/**
 * 详情页 title：24 国本地化长尾模板，含 similar colors / shades / HEX/RGB/CMYK。
 * 原来除 cn/tw 外全是同一句英文，既漏掉长尾词、又是跨语言重复源。
 */
function pageTitle(string $lang, string $name, string $hex): string
{
    return strtr(T($lang, 'seo_title'), [
        '{name}' => $name,
        '{HEX}'  => $hex,
    ]);
}

/**
 * 详情页 description：用本页真实相近色名 + 色系 + 对比度拼，逐页不同。
 * 承接「colors similar to X」「X 相近的颜色」这类长尾；无相近色数据时
 * 回退到精简版 meta_desc，绝不编造色名。
 */
function pageDescription(string $lang, string $name, string $hex, array $d = [], array $related = []): string
{
    $common = [
        '{name}' => $name,
        '{HEX}'  => $hex,
        '{fam}'  => famLabel($lang, (string) ($d['family'] ?? '')),
        '{cw}'   => number_format((float) ($d['contrast_white'] ?? 0), 2),
        '{nt}'   => (string) ($d['name_total'] ?? 0),
    ];
    if (!$related) {
        return strtr(T($lang, 'meta_desc'), $common);
    }
    return strtr(T($lang, 'seo_desc'), $common + [
        '{near1}' => (string) ($related[0]['name'] ?? $name),
        '{near2}' => (string) ($related[1]['name'] ?? $related[0]['name'] ?? $name),
    ]);
}

/**
 * 详情页问答占位符：全部来自本页数据，静态写进 HTML，逐页不同。
 * Google 不需要执行 JS 就能读到完整自然语言答案；不新增 URL、不注入模板长文。
 */
function qaPlaceholders(string $lang, array $c, array $pal, float $wContrast, float $bContrast): array
{
    $hex  = $c['hex']; $name = $c['name']; $d = $c['color'] ?? [];
    [$r, $g, $b] = hex2rgb($hex);
    $hsl = rgb2hsl($r, $g, $b); $hsv = rgb2hsv($r, $g, $b); $cmyk = rgb2cmyk($r, $g, $b);

    $related = $c['related'] ?? [];
    $nearList = [];
    foreach (array_slice($related, 0, 6) as $it) {
        $nearList[] = $it['name'] . ' #' . strtoupper((string) $it['hex']);
    }
    // 该语言没有本国文字的相近色内链时，回退到本页算法算出的 analogous 邻色
    // （真实计算出的 hex，不编造名字），保证「colors similar to X」长尾始终有答案。
    if (!$nearList) {
        foreach (array_slice($pal['analogous'] ?? [], 0, 5) as $ah) {
            if ($ah !== $hex) { $nearList[] = '#' . strtoupper((string) $ah); }
        }
    }
    // 10 级明度阶梯（与工具箱同一套 mixHex 算法），取浅 2 / 深 2 作例句
    $steps = [];
    foreach ([0.8, 0.6, 0.4, 0.2] as $t) { $steps[] = mixHex($hex, 'ffffff', $t); }
    $steps[] = $hex;
    foreach ([0.167, 0.333, 0.5, 0.667, 0.833] as $t) { $steps[] = mixHex($hex, '000000', $t); }
    $U = static fn(string $h): string => strtoupper($h);

    $ana  = $pal['analogous'];
    $comp = $pal['complementary'][1] ?? $hex;
    $split = $pal['split']; $tri = $pal['triadic'];
    $own = array_values(array_filter($c['rec']['own'] ?? [], static fn($n) => $n !== $name));
    $oklch = !empty($d['oklch_l'])
        ? $d['oklch_l'] . ' / ' . $d['oklch_c'] . ' / ' . $d['oklch_h'] . '°'
        : '—';

    return [
        '{name}'  => $name,
        '{HEX}'   => $U($hex),
        '{RGB}'   => "$r, $g, $b",
        '{HSL}'   => "{$hsl[0]}°, {$hsl[1]}%, {$hsl[2]}%",
        '{HSV}'   => "{$hsv[0]}°, {$hsv[1]}%, {$hsv[2]}%",
        '{CMYK}'  => "{$cmyk[0]}%, {$cmyk[1]}%, {$cmyk[2]}%, {$cmyk[3]}%",
        '{OKLCH}' => $oklch,
        '{list}'  => $nearList ? qaJoin($lang, $nearList) : '—',
        '{near1}' => (string) ($related[0]['name'] ?? ($nearList[0] ?? $name)),
        '{fam}'   => famLabel($lang, (string) ($c['family'] ?? '')),
        '{light}' => '#' . $U($steps[1]) . ', #' . $U($steps[0]),
        '{dark}'  => '#' . $U($steps[6]) . ', #' . $U($steps[9]),
        '{comp}'  => $U($comp),
        '{a1}'    => $U($ana[0] ?? $hex), '{a3}' => $U($ana[4] ?? $hex),
        '{s1}'    => $U($split[1] ?? $comp), '{s2}' => $U($split[2] ?? $comp),
        '{t1}'    => $U($tri[1] ?? $comp),  '{t2}' => $U($tri[2] ?? $comp),
        '{cw}'    => number_format($wContrast, 2), '{cb}' => number_format($bContrast, 2),
        '{cwl}'   => wcagLabel($lang, wcagLevel($wContrast)),
        '{cbl}'   => wcagLabel($lang, wcagLevel($bContrast)),
        '{rec}'   => (string) ($d['recommended_text'] ?? '#ffffff'),
        '{nt}'    => (string) ($d['name_total'] ?? 0),
        '{nl}'    => (string) ($d['langs_with_name'] ?? 0),
        '{own}'   => $own ? qaJoin($lang, array_slice($own, 0, 8)) : '—',
    ];
}

/** 中文/日文/韩文用顿号，其余语言用逗号 + 空格，避免英文页出现中文标点 */
function qaJoin(string $lang, array $parts): string
{
    return implode(in_array($lang, CJK_LANGS, true) ? '、' : ', ', $parts);
}

function qaP(string $lang, string $key, array $qa): string
{
    return '<p class="qa-answer">' . h(strtr(T($lang, $key), $qa)) . '</p>' . "\n";
}

/** 每种语言该色的 canonical 名；用于 hreflang，缺失语言不输出 */
function hreflangLinks(array $rec, string $selfLang = '', string $selfName = ''): string
{
    // Q58-④（互宣 21,464 断口的单源根治）：一 hex 多同名主张时（如 cn 洋红/紫红色 双正主），
    // 非「本面 local 主名」页整族照宣＝Google 簇外声明必被忽略且永不互指。定死：
    // 每面只有 local 主名页产 alt 块（簇=各面主名，天然双向）；其余同名页只留 canonical。
    if ($selfLang !== '' && $selfName !== '' && $rec['hex'] !== '') {
        $primary = (string) (($rec['local'][$selfLang] ?? ''));
        if ($primary === '' || $primary !== trim($selfName)) {
            // C-17（12-26 夜·总管裁）：§七-3 断言钉名簇放行——正主行名被异色页占槽时，
            // 允许 database/pinned-slots.tsv 在册的 rep 页（该面首条 status-ok 代宣名）自挂环；
            // 非在册簇行为零变化。断言表本身一字不动（镜像源＝naming_gate.php $expect）。
            if (!hreflangPinnedRep(strtolower((string) $rec['hex']), $selfLang, trim($selfName))) { return ''; }
        }
        if (function_exists('lookupColor')) {
            $own = lookupColor($selfLang, (string) $selfName);
            if ($own === null || strtolower((string) ($own['hex'] ?? '')) !== strtolower((string) $rec['hex'])) {
                return '';
            }
        }
    }
    // 优先本地文字主名；该语言没有本地名时，用已收录的原始主名兜底，
    // 避免英文 CSS 专名页（线上已存在）的 alternate 链断掉。
    $local = $rec['local'] ?? [];
    $fallback = $rec['canonical'] ?? [];
    // 质检②＋丙案v2 钉档（12-23 老板拍板）：hreflang 互指链收至 BAKE_KEEP 五语；
    // 七语整语出烤单＝残留链出口必须为 0（tools/v2_residual.php 断言）。noindex 浅 locale 老规照守。
    $out = [];
    $hexSelf = strtolower(trim((string) ($rec['hex'] ?? '')));
    // C-17：rep 页正身自宣（local 表里钉名指向异色页，循环内会被 hex 闸踢掉，此处补 self）
    if ($selfLang !== '' && $selfName !== '' && $hexSelf !== '' && hreflangPinnedRep($hexSelf, $selfLang, trim($selfName))) {
        $out[] = '<link rel="alternate" hreflang="' . h(HTML_LANG[$selfLang]) . '" href="' . h(siteUrl($selfLang, trim($selfName))) . '">';
    }
    foreach (BAKE_KEEP as $lg) {
        $n = $local[$lg] ?? $fallback[$lg] ?? '';
        if ($n === '' || isTypoColorName((string) $n)) { continue; } // hygiene：错拼页 noindex → 禁用交叉指
        // G3 R2（12-24 桶二①同根）：alternate 只指「真会烤出且归属本色」的页面，防悬空声明与跨色指认
        if (preg_match('~[<>:"/\\\\|?*\\x00-\\x1f]~', (string) $n)) { continue; }
        if ($hexSelf !== '' && function_exists('lookupColor')) {
            $hit = lookupColor($lg, (string) $n);
            if ($hit === null || strtolower((string) ($hit['hex'] ?? '')) !== $hexSelf) { continue; }
        }
        $out[] = '<link rel="alternate" hreflang="' . h(HTML_LANG[$lg]) . '" href="' . h(siteUrl($lg, $n)) . '">';
    }
    $en = $local['en'] ?? $fallback['en'] ?? '';
    if ($en !== '' && preg_match('~[<>:"/\\\\|?*\\x00-\\x1f]~', (string) $en)) { $en = ''; } // G3 R2b：x-default 同款非法名闸
    if ($en !== '') {
        $out[] = '<link rel="alternate" hreflang="x-default" href="' . h(siteUrl('en', $en)) . '">';
    }
    return implode("\n", $out);
}

/** C-19 meta 批清规则（12-27 总管票·ST4 存量：盘上现数 title>60＝558、desc>160＝914，mb 字符口径）。
 *  title CJ SHORT：只裁 title/og（H1 与正文调用方各自输出，不动）——CJK 面截 59＋…；
 *  拉丁面优先保品牌尾（… — Analogous Colors），从基串末空格断词补…，保不住整串截 57＋…。
 *  desc：词边界裁 ≤155，**esc 后口径**（&→&amp; 膨胀教训 ashwag），CJK 无空格按 mb 截；省略号计 1 字。 */
function metaShortTitle(string $t): string
{
    $len = mb_strlen($t);
    if ($len <= 60) { return metaFitEsc($t, 60); }
    $tail = ' — Analogous Colors';
    $tailLen = mb_strlen($tail);
    if (str_ends_with($t, $tail) && $tailLen < 56) {
        $base = mb_substr($t, 0, $len - $tailLen);
        $budget = 60 - $tailLen - 1; // 1 for ellipsis
        $cut = mb_substr($base, 0, $budget);
        $sp = mb_strrpos($cut, ' ');
        if ($sp !== false && $sp > $budget * 0.6) { $cut = mb_substr($cut, 0, $sp); }
        if (mb_strlen($cut) < 12) { $cut = mb_substr($base, 0, $budget); }
        return metaFitEsc(rtrim($cut) . '…' . $tail, 60);
    }
    $cut = mb_substr($t, 0, 59);
    $sp = mb_strrpos($cut, ' ');
    if ($sp !== false && $sp > 36) { $cut = mb_substr($cut, 0, $sp); }
    return metaFitEsc(rtrim($cut) . '…', 60);
}

/** C-21 补钉：title/desc 出口统一 esc 后口径（&→&amp; 膨胀计入；字符计数非字节，CJK 面免过裁）。 */
function metaFitEsc(string $s, int $cap): string
{
    while ($s !== '' && mb_strlen(htmlspecialchars($s, ENT_QUOTES, 'UTF-8')) > $cap) {
        $s = rtrim(mb_substr($s, 0, mb_strlen($s) - 1));
    }
    return $s;
}

function metaShortDesc(string $d): string
{
    $cap = 155;
    $escLen = fn(string $x): int => mb_strlen(htmlspecialchars($x, ENT_QUOTES, 'UTF-8'));
    if ($escLen($d) <= $cap) { return $d; }
    $cut = $d;
    while ($escLen($cut . '…') > $cap) { $cut = mb_substr($cut, 0, -1); }
    $sp = mb_strrpos($cut, ' ');
    $noSpace = mb_strpos($cut, ' ') === false || mb_strpos($cut, ' ') > mb_strlen($cut) * 0.85; // CJK 文无词界
    if (!$noSpace && $sp !== false && $sp > mb_strlen($cut) * 0.6) { $cut = mb_substr($cut, 0, $sp); }
    return rtrim($cut) . '…';
}

function htmlHead(string $lang, string $title, string $desc, string $canonical, string $hreflang, string $jsonld = '', string $image = '', bool $adsUnused = true, bool $noindex = false): string
{
    // C-19 meta 批清单点：title/og 与 description 全走短规则（页内 H1/正文零波及）
    $title = metaShortTitle($title);
    $desc = metaShortDesc($desc);
    // 打磨包④：频道面未显式传 OG 时，按 canonical 路径命中专属频道图（单点裁决，非每页生成）
    if ($image === '') {
        $cseg = basename(str_replace('%2F', '/', rawurldecode((string) parse_url($canonical, PHP_URL_PATH))));
        if (in_array($cseg, CHAN_OG_SET, true)) { $image = SITE_ORIGIN . '/assets/og/chan/' . $cseg . '.png'; }
    }
    $image = $image !== '' ? $image : SITE_ORIGIN . '/assets/og/default.png';
    // M405：五语 og 本语版——首页恒换 home-{lg}；频道段命中 {seg}-{lg} 即换（gen_og_lang.php 产物）
    if (in_array($lang, ['en', 'cn', 'tw', 'jp', 'kr'], true)) {
        $cseg0 = basename(str_replace('%2F', '/', rawurldecode((string) parse_url($canonical, PHP_URL_PATH))));
        $langSetAll = defined('LANGS') ? LANGS : ['en', 'cn', 'tw', 'jp', 'kr'];
        $ogPick = ($cseg0 === '' || $cseg0 === 'index' || $cseg0 === '/' || in_array($cseg0, $langSetAll, true)) ? 'home' : $cseg0; // 首页 canonical 尾段=语言码形一并识 home
        $cand = SITE_ORIGIN . '/assets/og/' . $ogPick . '-' . $lang . '.png';
        if ($ogPick === 'home' || in_array($ogPick, ['analogous', 'colors', 'contrast'], true)) { $image = $cand; }
    }
    return '<!doctype html>' . "\n"
        . '<html lang="' . h(HTML_LANG[$lang]) . '"' . (in_array($lang, RTL_LANGS, true) ? ' dir="rtl"' : '') . '>' . "\n<head>\n"
        . '<meta charset="utf-8">' . "\n"
        . '<meta name="viewport" content="width=device-width, initial-scale=1">' . "\n"
        . '<title>' . h($title) . '</title>' . "\n"
        . '<meta name="description" content="' . h($desc) . '">' . "\n"
        . '<meta name="robots" content="' . (($noindex || !isDeepLang($lang)) ? 'noindex,follow' : 'index,follow') . '">' . "\n"
        . '<link rel="canonical" href="' . h($canonical) . '">' . "\n"
        . geo_md_alternate_link($lang, $canonical, $noindex)
        . '<link rel="icon" href="/favicon.ico" sizes="any">' . "\n"
        . '<link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon-32x32.png">' . "\n"
        . '<link rel="apple-touch-icon" sizes="180x180" href="/assets/apple-touch-icon.png">' . "\n"
        . '<link rel="manifest" href="/assets/manifest.webmanifest">' . "\n"
        . (CF_BEACON_TOKEN !== '' ? '<script defer src="https://static.cloudflareinsights.com/beacon.min.js" data-cf-beacon=\'{"token": "' . CF_BEACON_TOKEN . '"}\'></script>' . "\n" : '')
        . $hreflang . "\n"
        . '<meta property="og:type" content="website">' . "\n"
        . '<meta property="og:url" content="' . h($canonical) . '">' . "\n"
        . '<meta property="og:title" content="' . h($title) . '">' . "\n"
        . '<meta property="og:description" content="' . h($desc) . '">' . "\n"
        . ($image !== '' ? '<meta property="og:image" content="' . h($image) . '">' . "\n"
            . '<meta property="og:image:width" content="1200">' . "\n"
            . '<meta property="og:image:height" content="630">' . "\n" : '')
        . '<meta name="twitter:card" content="' . ($image !== '' ? 'summary_large_image' : 'summary') . '">' . "\n"
        . '<meta name="twitter:title" content="' . h($title) . '">' . "\n"
        . '<meta name="twitter:description" content="' . h($desc) . '">' . "\n"
        . ($image !== '' ? '<meta name="twitter:image" content="' . h($image) . '">' . "\n" : '')
        . '<link rel="stylesheet" href="/assets/style.css?v=' . ASSET_VERSION . '">' . "\n"
        . "<script>try{if(localStorage.getItem('acElder')==='1')document.documentElement.className+=' elder';}catch(e){}</script>\n" // M164② B8 早应用防闪烁（无 JS 则默认视图，纯渐进增强）
        . $jsonld
        // 第三方出口单点（总管设计批 12-23·老板令"归拢一键可控"）＝tracker.php::trackerEmbed()：
        // auto-ads＋GA4 全经此，条款页豁免（privacy/accessibility-statement）在 tracker 内守。
        . (function_exists('trackerEmbed') ? trackerEmbed($canonical) : '')
        . "</head>\n";
}

/** D-GA＝C 案（总管裁 12-23）：Google Analytics 注入整体移除，全站分析只靠 CF Web Analytics（cookieless，token 待填＝现零第三方）。 */

function breadcrumbJsonLd(string $lang, string $name, string $url, array $mid = []): string
{
    $items = [
        ['@type' => 'ListItem', 'position' => 1, 'name' => T($lang, 'nav_home'), 'item' => SITE_ORIGIN . urlFor($lang, '')],
    ];
    if ($mid !== []) {
        $items[] = ['@type' => 'ListItem', 'position' => 2, 'name' => (string) $mid['name'], 'item' => (string) $mid['url']];
    }
    $items[] = ['@type' => 'ListItem', 'position' => count($items) + 1, 'name' => $name, 'item' => $url];
    $ld = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items];
    return '<script type="application/ld+json">' . json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}

/** Q81-A2：40–60 词自足定义句（JSON-LD description 与可见文同源，防不一致判）。 */
function colorDefSentence(string $name, string $hex): string
{
    [$r, $g, $b] = hex2rgb($hex);
    $hsl = rgb2hsl($r, $g, $b);
    $lum = $hsl[2]; $sat = $hsl[1];
    $tone = $lum < 25 ? 'dark' : ($lum > 80 ? 'very light' : ($lum > 60 ? 'light' : 'medium-lightness'));
    $satT = $sat < 15 ? 'low-saturation (near-neutral)' : ($sat < 45 ? 'muted' : ($sat > 80 ? 'highly saturated' : 'medium-saturation'));
    $hueWords = [355, 25, 55, 70, 160, 190, 250, 285, 330, 355];
    $hueNames = ['red', 'orange', 'yellow', 'yellow-green', 'green', 'cyan', 'blue', 'purple', 'magenta', 'red'];
    $hh = $hsl[0]; $hue = 'neutral';
    if ($sat > 8) { $hue = 'red'; for ($i = 0; $i < 9; $i++) { $a = $hueWords[$i]; $bnd = $hueWords[$i + 1]; $in = $a <= $bnd ? ($hh >= $a && $hh < $bnd) : ($hh >= $a || $hh < $bnd); if ($in) { $hue = $hueNames[$i]; break; } } }
    return $name . ' (#' . strtoupper($hex) . ') is a ' . $hue . '-family, ' . $tone . ', ' . $satT . ' color with HSL values ' . $hsl[0] . '/' . $hsl[1] . '%/' . $hsl[2] . '%; white-contrast ' . number_format(contrastRatio($hex, 'ffffff'), 2) . ':1, black-contrast ' . number_format(contrastRatio($hex, '000000'), 2) . ':1.';
}

/**
 * 颜色结构化数据：把本色的全部色值写进 JSON-LD，让搜索引擎明确知道
 * 这页讲的是「一个具体色值」，而不只是另一段模板文字。
 */
function colorJsonLd(string $lang, string $name, string $hex): string
{
    [$r, $g, $b] = hex2rgb($hex);
    $hsl = rgb2hsl($r, $g, $b); $hsv = rgb2hsv($r, $g, $b); $cmyk = rgb2cmyk($r, $g, $b);
    $def = colorDefSentence($name, $hex);
    $props = [
        ['@type'=>'PropertyValue','name'=>'HEX','value'=>'#' . strtoupper($hex)],
        ['@type'=>'PropertyValue','name'=>'RGB','value'=>"$r, $g, $b"],
        ['@type'=>'PropertyValue','name'=>'HSL','value'=>"{$hsl[0]}°, {$hsl[1]}%, {$hsl[2]}%"],
        ['@type'=>'PropertyValue','name'=>'CIELAB (D65)','value'=>implode(', ', array_map(fn($x) => round($x, 1), rgb2lab($r, $g, $b)))],
        ['@type'=>'PropertyValue','name'=>'HSV','value'=>"{$hsv[0]}°, {$hsv[1]}%, {$hsv[2]}%"],
        ['@type'=>'PropertyValue','name'=>'CMYK','value'=>"{$cmyk[0]}%, {$cmyk[1]}%, {$cmyk[2]}%, {$cmyk[3]}%"],
    ];
    $ld = [
        '@context' => 'https://schema.org',
        '@type'    => ['DefinedTerm', 'Thing'],
        'name'     => $name . ' #' . strtoupper($hex),
        'color'    => '#' . strtoupper($hex),
        'url'      => siteUrl($lang, $name),
        'description' => $def,
        'inDefinedTermSet' => ['@type' => 'DefinedTermSet', 'name' => 'Analogous Colors color dataset', 'url' => siteUrl($lang, 'colors/')],
        'additionalProperty' => $props,
    ];
    return '<script type="application/ld+json">' . json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}

/**
 * 页头与语言切换。
 *  - 导航三个链接一律带当前语言前缀（原来 /colors/、/cmyk/、logo 写死英文路径）
 *  - $bare：当前页裸路径（'' / 'colors/' / 'cmyk/'），栏目页切语言时只换前缀，保留当前页
 *  - $rec：详情页传名字映射；切语言必须查该语言对应色名，否则 /cn/蓝色 -> /de/蓝色 会 404
 *  - 语言切换与 hreflangLinks() 用同一份 local / canonical 映射，机器信号与可见链接一致
 */
function siteHeader(string $lang, string $bare = '', array $rec = [], ?array $langSet = null): string
{
    $navJs = '';
    $links = [
        '<a href="' . pageUrl($lang, '') . '">' . h(T($lang, 'nav_colors')) . '</a>',
        '<a href="' . pageUrl($lang, 'colors/') . '">' . h(T($lang, 'val_title')) . '</a>',
        '<a href="' . pageUrl($lang, 'cmyk/') . '">' . h(T($lang, 'btn_cmyk')) . '</a>',
        '<a href="' . pageUrl($lang, 'downloads/') . '">' . h(downloadCopy($lang, 'h1')) . '</a>',
    ];
    // V2①（总管 12-23 单·老板截图实锤）：keep5 统一菜单树——同条目同层级逐语翻译；
    // en-only 面（data/color-names/meanings/flags＋tw/kr 的 guides）＝译名＋指 en 真页（全树对齐制，老板钦定优先于旧"文字纯度"条）
    static $NTREE0 = null;
    $NTREE0 = $NTREE0 ?? (include __DIR__ . '/nav_tree.php');
    $NTREE = $NTREE0;
    if (isset($NTREE['labels'][$lang])) {
        $L5 = $NTREE['labels'][$lang];
        $links = [];
        foreach ($NTREE['top'] as $slug) {
            $links[] = '<a href="' . h(truthHas($lang, $slug) ? urlFor($lang, $slug) : urlFor('en', $slug)) . '">' . h($L5[$slug]) . '</a>';
        }
        $np = '';
        foreach ($NTREE['groups'] as $gk => $slugs) {
            $items = '';
            foreach ($slugs as $slug) {
                $href = $slug === '' ? urlFor($lang, '') : (truthHas($lang, $slug) ? urlFor($lang, $slug) : urlFor('en', $slug)); // Q46b：首页条恒本语（旧制把 '' 落 en 面＝kr 首页 '/' 双现根因）
                $items .= '<a href="' . h($href) . '">' . h($L5[$slug]) . '</a>';
            }
            $np .= '<h4>' . h($L5['g_' . $gk]) . '</h4>' . $items;
        }
        $np .= '<a class="npall" href="' . h(urlFor($lang, 'tools')) . '">' . h($L5['all']) . ' →</a>';
        $links[] = '<details class="nav-more"><summary>' . h($L5['more']) . '</summary><div class="npanel">' . $np . '</div></details>';
    } elseif (false) {
        // 旧 en 硬码面板退役：keep5 全走 NAV_TREE；七语遗留面落下方 TOOL_NAV 旧支不动
        // 二档首页重设计（12-22 目检单）：顶栏 4 项＋More 四组面板，26→6 视觉。
        // 铁约束＝href 集合零删除（base 4 并入面板）；/guides/ 为已存在页新增入口；
        // details/summary＝零 JS 原生折叠，面板链接常驻 DOM（SEO 内链不降级）。非 en 分支不动。
        array_splice($links, 0); // 摘走 base 4（Colors/Color values/CMYK/Downloads），进面板重排
        $panels = [
            'Colors &amp; data' => [
                ['/', 'Colors'],
                ['/colors/', 'Color Values'],
                ['/cmyk/', 'CMYK Table'],
                ['/downloads/', 'Download Data'],
                ['/data/', 'Open Data'],
                ['/color-names/', '24-Language Names'],
            ],
            'Make palettes' => [
                ['/safe-analogous/', 'Safe Analogous'],
                ['/color-scale/', 'Color Scale'],
                ['/color-converter/', 'Converter'],
                ['/bulk-converter/', 'Bulk Convert'],
                ['/image-color-picker/', 'Image Picker'],
                ['/my-palettes/', 'My Palettes'],
                ['/colors-that-go-with/', 'Pairing Guides'],
            ],
            'Accessibility' => [
                ['/accessibility-checker/', 'Accessibility Audit'],
                ['/color-blindness/', 'Color-blind Tools'],
                ['/cvd-viewer/', 'Color-Vision Simulator'],
                ['/color-blindness-test/', 'Vision Self-Check'],
                ['/audit-report/', 'Audit Report'],
                ['/eaa-guide/', 'EAA Guide'],
                ['/accessibility-statement/', 'Accessibility Statement'],
            ],
            'Explore' => [
                ['/color-meanings/', 'Color Meanings'],
                ['/flags/', 'Flag Colors'],
            ],
        ];
        $np = '';
        foreach ($panels as $gtitle => $items) {
            $np .= '<h4>' . $gtitle . '</h4>';
            foreach ($items as [$u, $lab]) {
                // 终改包段一 truth 过滤：面板项必须该语真实存在（'/' 首页恒真）
                if ($u !== '/' && function_exists('truthHas') && !truthHas($lang, trim($u, '/'))) { continue; }
                $np .= '<a href="' . $u . '">' . $lab . '</a>';
            }
        }
        // R3 nav 二轮①（总管核眼 12-23）：More 与 All tools 并存＝逻辑冗余。
        // 制式＝顶条 4 任务项＋唯一溢出钮 More；/tools/ 全索引页收进面板尾行（入口不丢、href 零删）。
        $np .= '<a class="npall" href="/tools/">' . h(tasksFor('en')['all']) . ' →</a>';
        $links[] = '<a href="/analogous/">Generator</a>';
        $links[] = '<a href="/contrast/">Contrast</a>';
        $links[] = '<a href="/color-name-finder/">Find&nbsp;a&nbsp;Color</a>'; // R3 导航 pass：任务动词前置，去工具腔复合名
        $links[] = '<a href="/guides/">Guides</a>'; // 已存在专页（15 locale 在图），首次进顶栏
        $links[] = '<details class="nav-more"><summary>More</summary><div class="npanel">' . $np . '</div></details>';
        unset($panels, $np);
    }
    // M79: 5 个已本地化工具面——各深 locale 首页给本族语入口（en-only 柱仍留英文页，守本国文字纯度）
    static $TOOL_NAV = [
        'en' => ['Analogous', 'Contrast', 'Safe&nbsp;Analogous', 'Color&#8203;blind', 'A11y&nbsp;Audit'],
        'de' => ['Analogfarben', 'Kontrast prüfen', 'Barrierefreie Analogfarben', 'Farbfehlsichtigkeit', 'Barrierefreiheit prüfen'],
        'es' => ['Análogos', 'Comprobar contraste', 'Análogos accesibles', 'Daltonismo', 'Comprobar accesibilidad'],
        'fr' => ['Analogues', 'Contraste', 'Analogues accessibles', 'Daltonisme', 'Audit d’accessibilité'],
        'pt' => ['Análogas', 'Contraste', 'Análogas acessíveis', 'Daltonismo', 'Verificação de acessibilidade'],
        'jp' => ['類似配色', 'コントラスト', 'アクセシブル類似色', '色覚チェック', 'アクセシビリティ検査'],
        'cn' => ['类似色', '对比度', '无障碍类似色', '色觉检查', '无障碍体检'],
        'tw' => ['類似色', '對比', '無障礙類似色', '色覺檢查', '無障礙體檢'],
    ];
    if ($lang !== 'en' && !isset($NTREE['labels'][$lang]) && isset($TOOL_NAV[$lang])) {
        // 二档八语同步＋B 单（12-22 深夜）：guides 死链摘除（只 cn/jp 已建）；cn 面板按覆盖真相补齐 13 项
        // （B 单已注：jp 的 guides 页面存在＝405 深页矩阵在册；tw/de/es/fr/pt 无 guides 面）
        static $HDR8 = [
            'de' => ['Mehr', 'Farben &amp; Daten', 'Barrierefreiheit', 'Leitfäden', 'Paletten erstellen'],
            'es' => ['Más', 'Colores y datos', 'Accesibilidad', 'Guías', 'Crear paletas'],
            'fr' => ['Plus', 'Couleurs et données', 'Accessibilité', 'Guides', 'Créer des palettes'],
            'pt' => ['Mais', 'Cores e dados', 'Acessibilidade', 'Guias', 'Criar paletas'],
            'jp' => ['その他', '色とデータ', 'アクセシビリティ', '配色ガイド', 'パレット作成'],
            'cn' => ['更多', '色彩与数据', '无障碍', '配色指南', '做配色'],
            'tw' => ['更多', '色彩與數據', '無障礙', '配色指南', '做配色'],
        ];
        $t = $TOOL_NAV[$lang];
        $base = array_splice($links, 0); // base 链 html（cn 含传统色）
        $links[] = '<a href="' . h(urlFor($lang, 'analogous')) . '">' . $t[0] . '</a>';
        $links[] = '<a href="' . h(urlFor($lang, 'contrast')) . '">' . $t[1] . '</a>';
        $links[] = '<a href="' . h(urlFor($lang, 'safe-analogous')) . '">' . $t[2] . '</a>';
        if (function_exists('truthHas') && truthHas($lang, 'guides')) { // guides 已建面才进顶栏（真相：en/cn/jp——tw/de/es/fr/pt 未建，摘死链）
            $links[] = '<a href="' . h(pageUrl($lang, 'guides/')) . '">' . $HDR8[$lang][3] . '</a>';
        }
        $np = '<h4>' . $HDR8[$lang][1] . '</h4>' . implode('', $base);
        if ($lang === 'cn') { $np .= '<a href="/cn/ral-classic/">劳尔 RAL 色号</a>'; }
        if ($lang === 'cn') {
            $np .= '<h4>' . $HDR8[$lang][4] . '</h4>'
                . '<a href="/cn/color-scale/">色阶生成器</a>'
                . '<a href="/cn/color-name-finder/">颜色名称查询</a>'
                . '<a href="/cn/concept/">从概念到颜色</a>';
        }
        $np .= '<h4>' . $HDR8[$lang][2] . '</h4>'
            . '<a href="' . h(urlFor($lang, 'color-blindness')) . '">' . $t[3] . '</a>'
            . '<a href="' . h(urlFor($lang, 'accessibility-checker')) . '">' . $t[4] . '</a>';
        if ($lang === 'cn') {
            $np .= '<a href="/cn/audit-report/">无障碍审计报告</a>'
                . '<a href="/cn/better/">免费与差价对照</a>';
        }
        $links[] = '<details class="nav-more"><summary>' . $HDR8[$lang][0] . '</summary><div class="npanel">' . $np . '</div></details>';
        unset($t, $base, $np);
    }
    // B-1 菜单交互增强（渐进增强：details 原生开合不依赖 JS；此件只加 点外/Esc 收起＋焦点归还）——R3 二轮③：同制式覆盖语言下拉
    $navJs = "<script>(function(){var ds=[].slice.call(document.querySelectorAll('details.nav-more,details.lsw-drop,details.nav-menu'));if(!ds.length)return;"
        . "document.addEventListener('click',function(e){ds.forEach(function(d){if(d.open&&!d.contains(e.target)){d.open=false;}});});"
        . "document.addEventListener('keydown',function(e){if(e.key==='Escape'){ds.forEach(function(d){if(d.open){d.open=false;var s=d.querySelector('summary');if(s)s.focus();}});}});})();</script>" . "\n";
    $langs = [];
    // R3 nav 二轮③（总管核眼 12-23）：12 语平铺吃 header 高度且本地名裸挂对美国用户反直觉——
    // 收下拉（details 零 JS 原生，同 nav-more 制式）；条目＝英文名（本地名括注），当前语言恒显最前（summary 即其位）。
    // href 零删除：12 条 <a hreflang> 全数保留在 DOM（内链/机器层不降级；disp_gate sw-* 八闸照守）。
    static $LANG_NATIVE = [
        'en' => 'English', 'es' => 'Español', 'de' => 'Deutsch', 'fr' => 'Français',
        'cn' => '简体中文', 'tw' => '繁體中文', 'jp' => '日本語', 'kr' => '한국어',
        'pt' => 'Português', 'ru' => 'Русский', 'it' => 'Italiano', 'id' => 'Bahasa Indonesia',
        'nl' => 'Nederlands', 'pl' => 'Polski', 'tr' => 'Türkçe', 'cs' => 'Čeština',
        'ar' => 'العربية', 'hi' => 'हिन्दी', 'vi' => 'Tiếng Việt', 'fa' => 'فارسی',
        'uk' => 'Українська', 'th' => 'ไทย', 'bn' => 'বাংলা', 'ms' => 'Bahasa Melayu',
    ];
    static $LANG_EN = [
        'en' => 'English', 'es' => 'Spanish', 'de' => 'German', 'fr' => 'French',
        'cn' => 'Chinese Simplified', 'tw' => 'Chinese Traditional', 'jp' => 'Japanese', 'kr' => 'Korean',
        'pt' => 'Portuguese', 'ru' => 'Russian', 'it' => 'Italian', 'id' => 'Indonesian',
        'nl' => 'Dutch', 'pl' => 'Polish', 'tr' => 'Turkish', 'cs' => 'Czech',
        'ar' => 'Arabic', 'hi' => 'Hindi', 'vi' => 'Vietnamese', 'fa' => 'Persian',
        'uk' => 'Ukrainian', 'th' => 'Thai', 'bn' => 'Bengali', 'ms' => 'Malay',
    ];
    // V2④：工具页切换器＝五留语中该页真在面者全列（旧＝只列当前语，形态各页不一）；防死链仍守 truthHas
    $switchSet = $langSet ?? ($bare === '' ? BAKE_KEEP : (function () use ($bare, $lang) {
        $seg = explode('/', trim($bare, '/'))[0] ?? '';
        $ok = array_values(array_filter(BAKE_KEEP, static fn($lg) => $seg === '' || truthHas($lg, $seg)));
        return $ok ?: [$lang];
    })()); // 丙案v2：主页系语言面板＝留面五语；bare＝已建语言，防死链切换器
    // 排序＝当前语言恒最前，其余按英文名；条目制式＝英文名（本地名括注），同名不注
    $rest = array_values(array_filter($switchSet, static fn($lg) => $lg !== $lang));
    usort($rest, static function ($a, $b) use ($LANG_EN) {
        return strcmp($LANG_EN[$a] ?? $a, $LANG_EN[$b] ?? $b);
    });
    $ordered = in_array($lang, $switchSet, true) ? array_merge([$lang], $rest) : $switchSet;
    $curLabel = '';
    foreach ($ordered as $lg) {
        if ($rec) {
            $n  = $rec['local'][$lg] ?? $rec['canonical'][$lg] ?? '';
            // G3 R1e（12-24 桶二②残族）：名含 '/' 等非法字符者 build 只发 nginx 段 301、CF 无实物亦无 bulk 规则
            // ＝切换器指过去即死链。与「无名」同形处理：回落该面首页。
            if ($n !== '' && preg_match('~[<>:"/\\\\|?*\\x00-\\x1f]~', (string) $n)) { $n = ''; }
            $to = $n !== '' ? urlFor($lg, $n) : urlFor($lg, '');
        } else {
            $to = pageUrl($lg, $bare);
        }
        $native = $LANG_NATIVE[$lg] ?? strtoupper($lg);
        $enN = $LANG_EN[$lg] ?? $native;
        // Q46①（V-P3）：非 en 界面的自称条目＝本地名主形、英文降括注；他语条目/en 界面维持英文主形
        $label = ($native === $enN) ? $enN : (($lg === $lang && $lang !== 'en') ? $native . ' (' . $enN . ')' : $enN . ' (' . $native . ')');
        if ($lg === $lang) { $curLabel = $label; }
        // 12-22 回炉单：分隔符不再用文本中点（换行孤悬行尾）——a 间以空白文本占位，视觉分隔由 CSS ::before 生成并随词同换行
        // Q60-②（总管裁·与别名页同纪律）：切换器每条带 hreflang＝机器声明。非「本面 local 主名」页
        // （legacy 旧名族，alt 块已灭）其 lsw 一律**去 hreflang 属性**——导航链保留（UX/crawl 不断），
        // 单向空头归零；主名页照旧全宣（簇内互指已由 head alt 块闭）。
        $lswHl = (!$rec || trim((string) ($rec['local'][$lang] ?? '')) === trim((string) $bare)) ? ' hreflang="' . h(hrefAttr($lg)) . '"' : '';
        $langs[] = '<a href="' . h($to) . '"' . ($lg === $lang ? ' aria-current="page"' : '') . $lswHl . '>' . h($label) . '</a>';
    }
    if ($curLabel === '') { $curLabel = $LANG_EN[$lang] ?? $lang; }
    // V1 眼审④：语言区全站统一＝details 下拉制式（旧 ≥3 才下拉，表页落文字排＝形态漂移根因）
    // Color-D2（12-28）：入 header 右端后 summary 收短＝本语自称主形（括注英文名只留面板条目，sw-* 闸吃条目面不动）；
    // 宽度账实测：英文全称 summary 使 nav 内容超预算 ~30px 落第二行，自称主形后桌面单行成立。
    $curShort = $LANG_NATIVE[$lang] ?? $curLabel;
    $lswBlock = '<details class="lsw-drop"><summary>' . h($curShort) . '</summary><span class="lsw">' . implode('', $langs) . '</span></details>';
    // C-16/H1：一键色觉模拟（全站 chrome）。SVG feColorMatrix 用 colorvision.js 同一组矩阵（linearRGB），
    // 属近似层——精算在专页（/color-blindness/、对比器模拟行）；此差异写进 select title 与 aria。
    $cvdLab = T($lang, 'cvd_sim_label');
    if (!is_string($cvdLab) || strpos($cvdLab, 'cvd_') === 0 || $cvdLab === '') { $cvdLab = 'Vision&nbsp;Simulator'; }
    // Q52-E1：选项标签逐语本地化；value 仍英文＝JS data-cvd 契约键不动。缺语回退英文。off 单列不入 $cvdOpts（防重复 option）。
    $cvdOptRaw = ['protanopia' => 'cvd_prot', 'deuteranopia' => 'cvd_deut', 'tritanopia' => 'cvd_trit', 'achromatopsia' => 'cvd_achro'];
    $cvdFallback = ['protanopia' => 'Protanopia (red-weak)', 'deuteranopia' => 'Deuteranopia (green-weak)', 'tritanopia' => 'Tritanopia (blue-weak)', 'achromatopsia' => 'Achromatopsia (no color)'];
    $cvdOpts = [];
    foreach ($cvdOptRaw as $val => $key) { $lab = T($lang, $key); $cvdOpts[$val] = (is_string($lab) && $lab !== $key && $lab !== '') ? $lab : $cvdFallback[$val]; }
    $cvdOff = T($lang, 'cvd_off'); if (!is_string($cvdOff) || $cvdOff === 'cvd_off' || $cvdOff === '') { $cvdOff = 'Off'; }
    $cvdSel = '<span class="cvd-box"><label for="cvd-sel">' . $cvdLab . '</label>'
        . '<select id="cvd-sel" title="One-click approximation (browser filter). Exact per-color simulation lives on the dedicated tools." data-cvd-widget="site">'
        . '<option value="off">' . h($cvdOff) . '</option>'
        . implode('', array_map(static fn($k, $v) => '<option value="' . $k . '" data-cvd="' . $k . '">' . h($v) . '</option>', array_keys($cvdOpts), $cvdOpts))
        . '</select></span>';
    $cvdSvg = '<svg id="cvd-defs" aria-hidden="true" focusable="false" style="position:absolute;width:0;height:0">'
        . '<filter id="cvd-protanopia" color-interpolation-filters="linearRGB"><feColorMatrix type="matrix" values="0.152286 1.052583 -0.204868 0 0 0.114503 0.786281 0.099216 0 0 -0.003882 -0.048116 1.051998 0 0 0 0 0 1 0"/></filter>'
        . '<filter id="cvd-deuteranopia" color-interpolation-filters="linearRGB"><feColorMatrix type="matrix" values="0.367322 0.860646 -0.227968 0 0 0.280085 0.672501 0.047413 0 0 -0.011820 0.042940 0.968881 0 0 0 0 0 1 0"/></filter>'
        . '<filter id="cvd-tritanopia" color-interpolation-filters="linearRGB"><feColorMatrix type="matrix" values="1.255528 -0.076749 -0.178779 0 0 -0.780455 1.117877 0.661924 0 0 0.047676 -0.103945 1.057269 0 0 0 0 0 1 0"/></filter>'
        . '<filter id="cvd-achromatopsia" color-interpolation-filters="linearRGB"><feColorMatrix type="matrix" values="0.2126 0.7152 0.0722 0 0 0.2126 0.7152 0.0722 0 0 0.2126 0.7152 0.0722 0 0 0 0 0 1 0"/></filter>'
        . '</svg>' . "\n";
    if (!in_array($lang, ['en', 'de', 'es', 'fr', 'pt', 'jp', 'cn', 'tw'], true) && !isset($NTREE['labels'][$lang])) { // V2①：keep5（含 kr）全走树制，此链只留给遗留浅语
        $links[] = '<a href="' . h(pageUrl($lang, 'tools/')) . '">' . h(tasksFor($lang)['all']) . '</a>';
    }
    // M422 #29 键盘全可达：skip-link 平时视觉隐藏、键盘聚焦现身左上；样式内嵌（部分工具页自带 CSS 不挂 style.css，内嵌保全站一致）
    $skipCss = '<style>.skip-link{position:absolute;left:-9999px;top:0;z-index:1000;background:#fff;color:#10487f;padding:8px 14px;border:1px solid #185fa5;border-radius:0 0 8px 0;font-size:14px;text-decoration:none}.skip-link:focus{left:0}</style>';
    // Color-D2（12-28 顶栏修复·老板图证）：语言器从正文上方孤悬行收进 header——header 第二行右端对齐
    // （第一行＝现产 logo|nav|Vision 零宽度扰动制式，实测 kr 面单行塞语言器溢出 60+px，两行制全语零溢出＝④一致性正解）；
    // data-langswitch 壳形原样保留＝sw-* 闸口径不动；汉堡＝details.nav-menu 扳机＋nav 兄弟（≤680 CSS 显隐，零 JS，mutex 同制覆盖）。
    static $BURGER = ['en' => 'Menu', 'cn' => '菜单', 'tw' => '功能表', 'jp' => 'メニュー', 'kr' => '메뉴'];
    $burgerTxt = h($BURGER[$lang] ?? 'Menu');
    return $skipCss . $cvdSvg . '<header><a class="skip-link" href="#main">' . h(T($lang, 'skip_to_content')) . '</a><div class="wrap"><a class="logo" href="' . pageUrl($lang, '') . '">Analogous Colors</a>'
         . '<details class="nav-menu"><summary class="nav-toggle"><span class="nb-ico" aria-hidden="true">☰</span><span class="nb-txt">' . $burgerTxt . '</span></summary></details>'
         . '<nav id="site-nav">' . implode('', $links) . '</nav>' . $cvdSel . '</div>'
         . '<div class="wrap langs" data-langswitch="1">' . $lswBlock . '</div></header>' . "\n"
         . $navJs
         . '<script>(function(){try{var k="ac-cvd-mode",s=document.getElementById("cvd-sel");if(!s)return;'
         . 'var m=localStorage.getItem(k)||"off";s.value=m;function ap(v){if(v==="off"||!v){delete document.documentElement.dataset.cvd;try{localStorage.removeItem(k)}catch(e){}}'
         . 'else{document.documentElement.dataset.cvd=v;try{localStorage.setItem(k,v)}catch(e){}}if(s)s.value=v==="off"||!v?"off":v;}'
         . 's.addEventListener("change",function(){ap(this.value)});ap(m);window.acCvdSet=ap;'
         . 'document.addEventListener("click",function(e){var b=e.target&&e.target.closest?e.target.closest("[data-cvd-mini]"):null;if(b){ap(b.getAttribute("data-cvd-mini"));}});}catch(e){}})();</script>' . "\n";
}

/** C-16/M3：工具面顶部"模拟态下看"迷你条——接 siteHeader 全局开关（window.acCvdSet），近似口径页内注明 */
function cvdMiniBar(string $lang = 'en'): string
{
    static $LBL = [
        'en' => ['View under', 'browser-filter approximation; exact per-color sim on the contrast & color-blindness tools', 'Off'],
        'de' => ['Ansehen mit', 'Browserfilter-Näherung; exakte Simulation pro Farbe in Kontrast- und Farbfehlsichtigkeits-Tool', 'Aus'],
        'es' => ['Ver con', 'aproximación por filtro; simulación exacta por color en las herramientas de contraste y daltonismo', 'Apagar'],
        'fr' => ['Voir avec', 'approximation par filtre ; simulation exacte par couleur dans les outils contraste et daltonisme', 'Désactiver'],
        'pt' => ['Ver com', 'aproximação por filtro; simulação exata por cor nas ferramentas de contraste e daltonismo', 'Desligar'],
        'jp' => ['で見る', 'ブラウザフィルターの近似。色ごとの精密計算はコントラスト／色覚ツールで', '解除'],
        'cn' => ['模拟视觉查看', '浏览器滤镜近似；逐色精算见对比工具与色觉检查', '关闭'],
        'tw' => ['模擬視覺檢視', '瀏覽器濾鏡近似；逐色精算見對比工具與色覺檢查', '關閉'],
    ];
    $l = $LBL[$lang] ?? $LBL['en'];
    $bt = static fn(string $v, string $t) => '<button type="button" class="cvd-mini-btn" data-cvd-mini="' . $v . '">' . $t . '</button>';
    $jpx = $lang === 'jp' || $lang === 'cn' || $lang === 'tw';
    return '<p class="cvd-mini" data-cvd-mini-bar="1">' . ($jpx ? '' : $l[0] . ' ')
        . $bt('protanopia', 'Protanopia') . $bt('deuteranopia', 'Deuteranopia') . $bt('tritanopia', 'Tritanopia') . $bt('achromatopsia', 'Achromatopsia') . ' · ' . $bt('off', $l[2])
        . ($jpx ? ' ' . $l[0] : '') . ' <span class="cvd-mini-note">' . $l[1] . '</span></p>' . "\n";
}

function siteFooter(string $lang = 'en'): string
{
    $info = infoCopy($lang);
    static $NT5 = null; $NT5 = $NT5 ?? (include __DIR__ . '/nav_tree.php');
    // M392①：14 链文字流 → 三列网格（Tools / Resources / Company），列头本语制，移动端堆叠
    $HEAD = [
        'en' => ['Tools', 'Resources', 'Company'], 'cn' => ['工具', '资源', '关于'], 'tw' => ['工具', '資源', '關於'],
        'jp' => ['ツール', 'リソース', '概要'], 'kr' => ['도구', '리소스', '소개'],
    ];
    $hd = $HEAD[$lang] ?? $HEAD['en'];
    $lab = static function (string $slug, string $fallback = '') use ($NT5, $lang): string {
        return h($NT5['labels'][$lang][$slug] ?? $NT5['labels']['en'][$slug] ?? $fallback);
    };
    $col = static function (string $title, array $items): string {
        if (!$items) { return ''; }
        return '<div class="footcol"><h4>' . h($title) . '</h4>' . implode('', $items) . '</div>';
    };
    $th = static fn(string $s): bool => !function_exists('truthHas') || truthHas($lang, $s);
    $toolsCol = [];
    // M407（老板点名）：Generator/Contrast/Find a Color 与顶部导航/More 面板重复——页脚摘除，只留全工具索引一枚
    foreach ([['tools', 'tools-index', 'All tools']] as [$sl, $labKey, $fb]) {
        if ($th($sl)) { $toolsCol[] = '<a href="' . h(pageUrl($lang, $sl . '/')) . '">' . $lab($labKey, $fb) . '</a>'; }
    }
    $resCol = [];
    // M420④：按「用户下一步」排序——查完色先带走（数据下载/引用），再深读（指南/长尾），目录学序让位
    foreach ([['downloads', 'Download data'], ['guides', 'Color guides'], ['colors-that-go-with', 'Pairing guides'], ['color-names', 'Names in 24 Languages'],
              ['traditional-colors', 'Traditional colors'], ['ral-classic', 'RAL colors'], ['data', 'Open data']] as [$sl, $fb]) {
        if ($th($sl)) { $resCol[] = '<a href="' . h(pageUrl($lang, $sl . '/')) . '">' . $lab($sl, $fb) . '</a>'; }
        if ($sl === 'ral-classic' && $lang === 'en') { // M409x②：波斯毯色数据页入列（en-only，随页脚单源）
            $resCol[] = '<a href="/persian-rug-colors/">Persian Rug Colors</a>';
        }
        if ($sl === 'data' && $lang === 'en') { // W8（12-29 老板点名互挂口径，本线自定）：hsk 词表站群互挂＝已上线正主 hsklist.com
            $resCol[] = '<a href="https://www.hsklist.com/" rel="noopener">HSK Word Lists &amp; Decks</a>';
        }
    }
    $coCol = [
        '<a href="' . h(pageUrl($lang, 'about/')) . '">' . h($info[0]) . '</a>',
        '<a href="' . h(pageUrl($lang, 'contact/')) . '">' . h($info[1]) . '</a>',
        '<a href="' . h(pageUrl($lang, 'privacy/')) . '">' . h(privacyCopy($lang)[0]) . '</a>',
    ];
    if ($th('better')) { $coCol[] = '<a href="' . h(pageUrl($lang, 'better/')) . '">' . $lab('better', 'Free Tools — Compared') . '</a>'; }
    return '<footer><div class="wrap"><p class="foot-brand">Analogous Colors · ' . h(T($lang, 'footer_text')) . '</p>'
         . '<div class="footgrid">' . $col($hd[0], $toolsCol) . $col($hd[1], $resCol) . $col($hd[2], $coCol) . '</div></div></footer>' . "\n"
         . '<script src="/assets/app.js?v=' . ASSET_VERSION . '"></script>' . "\n"
         . (function_exists('adLazyScript') ? adLazyScript() : '');
}

// R2 瘦身 W1-A（12-23 老板 v2 亲令「可 CSS 渐变/内联替代者清剿」）：
// 色卡图＝底色＋白标签条＋HEX 文字，是 hex 的确定性派生，base64 data-URI 内联，
// 替代 497 个 /assets/sw-<hex>.svg 独立资产（省 497 文件＋每页一次请求）。
// 旧「Google Images 素材/右键保存」理由属 SEO 时代——谷歌 SEO 路已裁死（12-22 定），
// 取色动作由 valstrip 复制条承担，alt/显示语义不变。与已删 SVG 逐字符同构（属性引号改单引号）。
function swatchDataUri(string $hex): string
{
    $hex = strtolower(preg_replace('/[^0-9a-f]/', '', strtolower($hex)));
    $up = strtoupper($hex);
    $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='600' height='400' viewBox='0 0 600 400' role='img' aria-label='#{$up}'>"
         . "<rect width='600' height='400' fill='#{$hex}'/>"
         . "<rect y='336' width='600' height='64' fill='#ffffff'/>"
         . "<text x='300' y='379' text-anchor='middle' font-family='monospace' font-size='30' font-weight='700' fill='#111111'>#{$up}</text>"
         . "</svg>";
    return 'data:image/svg+xml;base64,' . base64_encode($svg);
}

/** 卡1 #62：撞名数据（构建期生成 database/is5-clash.json，页内零计算；缺文件＝静默不渲染）。 */
function clashRows(): array
{
    static $cache = null;
    if ($cache === null) {
        $j = json_decode((string) @file_get_contents(dirname(__DIR__) . '/database/is5-clash.json'), true);
        $cache = is_array($j['rows'] ?? null) ? $j['rows'] : [];
    }
    return $cache;
}

function clashFor(string $name): ?array
{
    $n = preg_replace('~[\s\-]+~', '', strtolower(trim($name)));
    if ($n === '') { return null; }
    foreach (clashRows() as $r) {
        foreach (['css_name', 'meodai_name'] as $k) {
            $v = (string) ($r[$k] ?? '');
            if ($v !== '' && preg_replace('~[\s\-]+~', '', strtolower($v)) === $n) { return $r; }
        }
    }
    return null;
}
/** 提示条：默认折叠一行，展开列三系对照。档位词出语区形（en 面零装饰汉字红线）。
 *  $names ＝ 候选名序列（本面显示名 → 该色英文名），首个命中即用。 */
function clashBanner(string $lang, string $name, string $hex, array $extraNames = []): string
{
    $r = null;
    foreach (array_merge([$name], $extraNames) as $cand) {
        $r = clashFor((string) $cand);
        if ($r !== null) { break; }
    }
    if ($r === null) { return ''; }
    $name = (string) ($r['css_name'] ?? $r['meodai_name'] ?? $name);
    $page = strtolower(ltrim($hex, '#'));
    $deCss = isset($r['de00_css']) && $r['de00_css'] !== null ? (float) $r['de00_css'] : null;
    $deMd = isset($r['de00_md']) && $r['de00_md'] !== null ? (float) $r['de00_md'] : null;
    $deMax = max($deCss ?? 0, $deMd ?? 0);
    $src = 'site';
    if ($page !== '' && strtolower((string) ($r['css_hex'] ?? '')) === '#' . $page) { $src = 'css'; }
    elseif ($page !== '' && strtolower((string) ($r['meodai_hex'] ?? '')) === '#' . $page) { $src = 'meodai'; }
    $vkey = ($deMax <= 2) ? 'clash_v_alias' : (($deMax <= 12) ? 'clash_v_doubt' : 'clash_v_distinct');
    $sum = str_replace(
        ['{name}', '{isc}', '{de}', '{src}'],
        [$name, (string) $r['is5_isc'], number_format($deMax, 1, '.', ''), T($lang, 'clash_src_' . $src)],
        T($lang, 'clash_summary')
    );
    $rowsH = '';
    $add = static function (string $sys, string $nm, ?string $hx, ?float $de, string $note) use (&$rowsH, $page, $lang): void {
        if ($nm === '' && ($hx === null || $hx === '')) { return; }
        $same = $hx !== null && $hx !== '' && strtolower($hx) === '#' . $page;
        $rowsH .= '<tr><th>' . h($sys) . '</th>'
            . '<td>' . h($nm !== '' ? $nm : '—') . '</td>'
            . '<td>' . ($hx ? '<span class="clsw" style="background:' . h($hx) . '"></span><code>' . h(strtoupper($hx)) . '</code>' : '—') . '</td>'
            . '<td>' . ($de !== null ? number_format($de, 1, '.', '') : '—') . '</td>'
            . '<td>' . h($note) . ($same ? ' · ' . h(T($lang, 'clash_used')) : '') . '</td></tr>';
    };
    $add('CSS / W3C', (string) ($r['css_name'] ?? ''), $r['css_hex'] ?? null, $deCss, T($lang, 'clash_note_css'));
    $add('meodai 32k', (string) ($r['meodai_name'] ?? ''), $r['meodai_hex'] ?? null, $deMd, T($lang, 'clash_note_md'));
    $add('IS 5:2007', (string) $r['is5_name'], (string) $r['is5_hex'], $deMax,
        str_replace(['{isc}', '{lab}'], [(string) $r['is5_isc'], implode(' / ', array_map(static fn($x) => number_format((float) $x, 1, '.', ''), $r['is5_lab']))], T($lang, 'clash_note_is5')));
    return '<details class="clash"><summary><span class="clmark" aria-hidden="true">!</span>'
        . h($sum) . '</summary>'
        . '<div class="table-scroll"><table class="cltbl"><thead><tr><th>' . h(T($lang, 'clash_th_sys')) . '</th><th>' . h(T($lang, 'clash_th_name')) . '</th><th>' . h(T($lang, 'clash_th_val')) . '</th><th>ΔE00</th><th>' . h(T($lang, 'clash_th_note')) . '</th></tr></thead><tbody>'
        . $rowsH . '</tbody></table></div>'
        . '<p class="clfoot">' . h(T($lang, $vkey)) . ' ' . h(T($lang, 'clash_redline')) . '</p>'
        . '</details>' . "\n";
}

function swatchRow(array $hexes, array $roles = []): string
{
    $out = '<div class="swatches">';
    foreach ($hexes as $i => $hex) {
        $role = $roles[$i] ?? '';
        $out .= '<div class="sw"><div class="chip chip-pick" data-hex="#' . h($hex) . '" style="background:#' . h($hex) . '" title="#' . h($hex) . '"></div>'
              . '<div class="hex">#' . h($hex) . '</div>'
              . ($role !== '' ? '<div class="role">' . h($role) . '</div>' : '')
              . '</div>';
    }
    return $out . '</div>';
}

function analogousCss(array $palette): string
{
    $lines = [':root{'];
    foreach ($palette['analogous'] as $i => $hex) {
        $lines[] = '  --analogous-' . ($i + 1) . ': #' . $hex . ';';
    }
    $lines[] = '}';
    return implode("\n", $lines);
}

/** 线性混合两个 hex：明度阶梯用，纯函数、不依赖 JS */
function mixHex(string $a, string $b, float $t): string
{
    [$r1, $g1, $b1] = hex2rgb($a);
    [$r2, $g2, $b2] = hex2rgb($b);
    return sprintf('%02x%02x%02x',
        (int) round($r1 + ($r2 - $r1) * $t),
        (int) round($g1 + ($g2 - $g1) * $t),
        (int) round($b1 + ($b2 - $b1) * $t));
}

/** WCAG 自证（M167-AA整改）：给定底色配白/黑字取对比更高者 */
function bestTextOn(string $bg): string
{
    return contrastRatio('ffffff', $bg) >= contrastRatio('000000', $bg) ? 'ffffff' : '000000';
}

/** 色板色当文字用：对底色不足 4.5 时沿黑线性压暗到达标（同色相可辨识），10 档仍不达标退回 ink */
function safeTextColor(string $fg, string $bg = 'ffffff', float $min = 4.5): string
{
    if (contrastRatio($fg, $bg) >= $min) { return $fg; }
    for ($t = 0.1; $t <= 1.001; $t += 0.1) {
        $c = mixHex($fg, '000000', $t);
        if (contrastRatio($c, $bg) >= $min) { return $c; }
    }
    return '1f2328';
}

/**
 *
 * SEO 铁律：所有答案（对比度比值、示例文字、实景预览配色、10 级色阶 hex）
 * 都静态写在 HTML 里，Google 不需要执行 JS 就能看到完整内容；JS 只负责
 * 用户交互（改颜色、复制）。共享的 app.js 不参与正文重复判定，且这里没有
 * 注入任何大段模板长文。所有输出由本页 hex / palette 驱动，逐页不同。
 */
function renderToolbox(array $c, array $qa = []): string
{
    $lang = $c['lang']; $name = $c['name']; $hex = $c['hex'];
    $pal  = paletteForHex($hex);
    $p    = $pal['analogous'];
    $H    = strtoupper($hex);
    $rec  = ltrim((string) ($c['color']['recommended_text'] ?? 'ffffff'), '#');
    if ($rec === '') { $rec = 'ffffff'; }

    // 静态初始值：不依赖 JS；初始文字色=黑白择优（M167 AA 整改，用户仍可交互改）
    $initFg = bestTextOn($hex);
    $ratio = contrastRatio($initFg, $hex);
    $level = wcagLabel($lang, wcagLevel($ratio));
    $smp   = h(T($lang, 'tools_sample'));

    $o  = '<h2>' . h(T($lang, 'tools_title')) . '</h2>' . "\n";
    $o .= '<div class="toolbox" data-hex="#' . h($hex) . '" data-name="' . h($name) . '">' . "\n";
    $o .= '<p class="tools-note">' . h(T($lang, 'tools_note')) . '</p>' . "\n";

    // ① WCAG 交互试色器：静态写出本页色 + 白字的真实比值与等级
    $o .= '<section class="tcard"><h3>' . h(T($lang, 'tools_contrast')) . ' · WCAG</h3>' . "\n"
        . '<div class="trow">'
        . '<label class="tlabel">' . h(T($lang, 'tools_fg')) . ' <input type="color" id="cx-fg" value="#' . $initFg . '"></label> '
        . '<label class="tlabel">' . h(T($lang, 'tools_bg')) . ' <input type="color" id="cx-bg" value="#' . h($hex) . '"></label> '
        . '<output id="cx-ratio" class="cx-ratio" data-large="' . h(T($lang, 'wcag_aa_large')) . '" data-fail="' . h(T($lang, 'wcag_fail')) . '">'
        . number_format($ratio, 2) . ':1 · ' . h($level) . '</output>'
        . '</div>' . "\n"
        . '<div class="cx-demo" id="cx-demo" style="background:#' . h($hex) . ';color:#' . bestTextOn($hex) . '">'
        . $smp . ' · #' . $H . '</div>' . "\n"
        . (((contrastRatio('ffffff', $hex) < 4.5 && contrastRatio('000000', $hex) >= 4.5) && isset(['en' => 1, 'cn' => 1, 'tw' => 1][$lang]))
            ? '<p class="tools-note cx-warn">' . h(['en' => 'White text can never pass AA on this color — it is simply too light, its luminance sits close to white itself. Dark text is the accessible choice here; the demo above is set accordingly.', 'cn' => '白字在这块颜色上永远达不到 AA——它本身太亮，亮度几乎和白色重叠。想让文字立得住请用深色字（上方演示已按此配色）。', 'tw' => '白字在這塊顏色上永遠達不到 AA——它本身太亮，亮度幾乎與白色重疊。請改用深色字（上方示範已按此配色）。'][$lang]) . '</p>' . "\n"
            : '')
        . '</section>' . "\n";

    // ② 配色实景预览：全部颜色由本页 analogous 5 色静态输出
    $o .= '<section class="tcard"><h3>' . h(T($lang, 'tools_preview')) . '</h3>' . "\n"
        . '<div class="ui-preview"><div class="ui-card" style="border-color:#' . h($p[0]) . '">'
        . '<div class="ui-kicker" style="color:#' . h(safeTextColor($p[4])) . '">ANALOGOUS COLORS</div>'
        . '<div class="ui-title" style="color:#' . h(safeTextColor($p[3])) . '">' . h($name) . ' · #' . $H . '</div>'
        . '<p class="ui-body">' . $smp . '</p>'
        . '<div class="ui-row"><span class="ui-btn" style="background:#' . h($p[2]) . ';color:#' . bestTextOn($p[2]) . '">' . $smp . '</span> '
        . '<span class="ui-link" style="color:#' . h(safeTextColor($p[1])) . '">#' . strtoupper(h($p[1])) . '</span></div>'
        . '</div></div>' . "\n" . '</section>' . "\n";

    // ③ 明度阶梯：10 个 hex 静态输出，逐页不同、可点复制
    $o .= '<section class="tcard"><h3>' . h(T($lang, 'tools_steps')) . '</h3>' . "\n";
    if ($qa) { $o .= qaP($lang, 'qa_shades', $qa); }  // 长尾：shades of X / tints of X
    $o .= '<div class="steps">';
    $steps = [];
    foreach ([0.8, 0.6, 0.4, 0.2] as $t) { $steps[] = mixHex($hex, 'ffffff', $t); }
    $steps[] = $hex;
    foreach ([0.167, 0.333, 0.5, 0.667, 0.833] as $t) { $steps[] = mixHex($hex, '000000', $t); }
    foreach ($steps as $sh) {
        $o .= '<button class="step step-copy" data-hex="#' . h($sh) . '" style="background:#' . h($sh) . '" title="#' . strtoupper(h($sh)) . '">'
            . '<span>#' . strtoupper(h($sh)) . '</span></button>';
    }
    $o .= '</div>' . "\n" . '</section>' . "\n";

    return $o . '</div>' . "\n";
}

// ===== E-E-A-T 实体图（料3：连接起来的实体才被 AI/Google 沿图解析）=====
require_once __DIR__ . '/config_author.php'; // 真人作者（老板 2026-12-20 提供；假头像/假资历禁止）
defined('SITE_AUTHOR_NAME') or define('SITE_AUTHOR_NAME', '');
defined('SITE_AUTHOR_URL')  or define('SITE_AUTHOR_URL', SITE_ORIGIN . '/about/');
defined('SITE_AUTHOR_JOB')  or define('SITE_AUTHOR_JOB', '');
defined('SITE_AUTHOR_SAMEAS') or define('SITE_AUTHOR_SAMEAS', []); // e.g. ['https://www.wikidata.org/wiki/Q…','https://www.linkedin.com/in/…']

function siteEntities(string $origin, array $extra = [], string $lang = 'en'): array
{
    $origin = rtrim($origin, '/');
    $graph = [];
    $graph[] = ['@type' => 'Organization', '@id' => $origin . '/#org', 'name' => 'Analogous Colors', 'url' => $origin,
        'description' => 'Free color reference & open dataset: analogous/harmony, WCAG + APCA, color-blind-safe, OKLCH, names in up to 24 languages.'];
    if (SITE_AUTHOR_NAME !== '') {
        $person = ['@type' => 'Person', '@id' => $origin . '/#author', 'name' => SITE_AUTHOR_NAME, 'url' => SITE_AUTHOR_URL,
            'jobTitle' => SITE_AUTHOR_JOB !== '' ? SITE_AUTHOR_JOB : 'Editor', 'worksFor' => ['@id' => $origin . '/#org']];
        if (defined('SITE_AUTHOR_NAME_ZH') && SITE_AUTHOR_NAME_ZH !== '' && in_array($lang, ['cn', 'tw'], true)) { $person['alternateName'] = SITE_AUTHOR_NAME_ZH; } // 深夜口径：汉字只上中文面
        if (SITE_AUTHOR_SAMEAS) { $person['sameAs'] = SITE_AUTHOR_SAMEAS; }
        $graph[] = $person;
    }
    $site = ['@type' => 'WebSite', '@id' => $origin . '/#site', 'url' => $origin, 'name' => 'Analogous Colors', 'publisher' => ['@id' => $origin . '/#org'], 'inLanguage' => 'en'];
    $graph[] = $site;
    foreach ($extra as $e) { $graph[] = $e; }
    return $graph;
}
function entityGraphJsonld(string $origin, array $extra = [], string $lang = 'en'): string
{
    return '<script type="application/ld+json">'
        . json_encode(['@context' => 'https://schema.org', '@graph' => siteEntities($origin, $extra, $lang)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        . '</script>' . "\n";
}

/** E1: BreadcrumbList JSON-LD（见上方 breadcrumbJsonLd，支持中间层）。 */
function authorByline(string $origin, string $lang = 'en'): string
{
    // 12-22 深夜口径：汉字署名只上 cn/tw 面
    $who = SITE_AUTHOR_NAME !== ''
        ? SITE_AUTHOR_NAME . (in_array($lang, ['cn', 'tw'], true) && defined('SITE_AUTHOR_NAME_ZH') && SITE_AUTHOR_NAME_ZH !== '' ? '（' . SITE_AUTHOR_NAME_ZH . '）' : '')
        : 'Analogous Colors editorial';
    return '<p class="byline">By <a href="' . '/about/#author">' . h($who) . '</a> — computed from objective color math; figures cited, never fabricated.</p>' . "\n";
}

/**
 * SCA 反同质：每色页一段「用法速记」——全部由该色自己的确定性数值+分支生成
 * （不同色 → 数字/措辞分支双重差异）。目前仅 en（sca_gate 主扫 en 页；其余语言
 * 待料包句式，返回空不加，绝不为凑差异写错语文案）。
 */
function renderUsageTip(string $lang, string $hex, array $pal, array $related): string
{
    if ($lang !== 'en') { return ''; }
    $H = strtoupper(ltrim($hex, '#'));
    $cw = contrastRatio('#ffffff', $H); $cb = contrastRatio('#000000', $H);
    [$L] = rgb2lab(...hex2rgb($hex));
    $white = match (true) { $cw >= 7 => 'even long white body text is comfortable on it', $cw >= 4.5 => 'white body text clears AA but check small sizes', $cw >= 3 => 'white only survives at large-text sizes', default => 'white text fails outright — treat it as a light surface' };
    $black = match (true) { $cb >= 7 => 'near-black text reads AAA on it', $cb >= 4.5 => 'near-black text clears AA', $cb >= 3 => 'near-black works only bold and large', default => 'it is too dark for black text — go light instead' };
    $band  = match (true) { $L >= 90 => 'near-white territory', $L >= 75 => 'the light band', $L >= 50 => 'the middle band', $L >= 25 => 'the deep band', default => 'the near-black band' };
    $achro = $L < 0.5 || abs(rgb2lab(...hex2rgb($hex))[1]) + abs(rgb2lab(...hex2rgb($hex))[2]) < 2;
    $tip = '<h2 id="usage-tip">Using ' . h('#' . $H) . ' well</h2><p>';
    $tip .= ucfirst(trim("With white, {$white}; with black, {$black}.")) . ' ';
    $tip .= 'At L* ' . round($L, 1) . ' it sits in ' . $band . ', so contrast here is driven mostly by lightness, not hue. ';
    if (!empty($pal['achromatic'])) {
        $tip .= 'Because it is achromatic, “harmony” for it means a lightness ramp rather than neighbours on the hue wheel. ';
    } else {
        $comp = strtoupper(ltrim((string) ($pal['complementary'][1] ?? $hex), '#'));
        $cr = contrastRatio('#' . $H, '#' . $comp);
        $tip .= 'Its exact complement ' . h('#' . $comp) . ' lands at only ' . $cr . ':1 against it — never place text of one on the other; separate them with a neutral. ';
    }
    $rel = $related[0] ?? null;
    if ($rel && isset($rel['hex'])) {
        $rn = h((string) ($rel['name'] ?? ('#' . strtoupper((string) $rel['hex']))));
        $tip .= 'Its closest catalog neighbour, ' . $rn . ', differs by a hair — keep the pair as surface-plus-accent, never as a text/background combo. ';
    }
    $tip .= 'All figures on this page are computed, not taste.</p>';
    return $tip . "\n";
}

/**
 * 服务端渲染色页「无障碍」块：APCA Lc(草案参考) + 色盲模拟色块 + 各类似色对本色的
 * CIELAB ΔE/可辨标记。全部由 hex 确定性计算 -> 每页天然唯一（反 SCA/doorway，料4②）。
 */
function renderA11yBlock(string $lang, string $hex, array $pal): string
{
    if (!function_exists('apca_contrast')) { return ''; }
    $H = strtoupper($hex);
    $lcW = apca_contrast('#FFFFFF', $hex);
    $lcB = apca_contrast('#000000', $hex);
    $cw = contrastRatio($hex, 'ffffff');
    $cb = contrastRatio($hex, '000000');
    $head = T($lang, 'h_a11y'); if ($head === 'h_a11y') { $head = 'Accessibility'; }
    $o = '<h2>' . h($head) . '</h2>' . "\n";
    $an = T($lang, 'apca_note'); if ($an === 'apca_note') { $an = 'APCA Lc (WCAG 3 draft metric, not the EAA legal basis):'; }
    $o .= '<p>' . h($an) . ' white text <b>' . number_format($lcW, 1) . '</b> (' . h(apca_grade($lcW)) . '), black text <b>'
        . number_format($lcB, 1) . '</b> (' . h(apca_grade($lcB)) . '); WCAG 2.x ' . number_format($cw, 2) . ':1 white / ' . number_format($cb, 2) . ':1 black.</p>' . "\n";
    $ch = T($lang, 'h_cvd'); if ($ch === 'h_cvd') { $ch = 'Color-blind view & separability'; }
    $o .= '<h3>' . h($ch) . '</h3>' . "\n";
    $cn = T($lang, 'cvd_note');
    if ($cn === 'cvd_note') { $cn = 'Simulated with published dichromacy matrices; ΔE is CIELAB distance from this color. Color vision deficiency affects ~2.59% of people globally (men ~4.38%, women ~0.64%; AAO 2025); up to ~1 in 12 men of Northern European descent (NEI); population stat, not medical advice.'; }
    $o .= '<p style="font-size:.85rem;color:var(--muted)">' . h($cn) . '</p>' . "\n";
    $types = ['deuteranopia', 'protanopia', 'tritanopia', 'achromatopsia'];
    $ana = $pal['analogous'];
    $thT = T($lang, 'th_vision'); if ($thT === 'th_vision') { $thT = 'Vision'; }
    $o .= '<div class="table-scroll"><table><tr><th>' . h($thT) . '</th><th>#' . h($H) . '</th>'
        . implode('', array_map(static fn($x) => '<th>#' . h(strtoupper($x)) . '</th>', $ana))
        . '<th>ΔE min</th></tr>';
    foreach ($types as $t) {
        $simBase = cvd_simulate($hex, $t);
        $row = '<tr><th>' . h($t) . '</th><td><span class="dot" style="background:' . h($simBase) . '"></span></td>';
        $minDe = null;
        foreach ($ana as $a) {
            $sa = cvd_simulate($a, $t);
            if ($t !== 'achromatopsia') { $de = cvd_deltaE($hex, $a, $t); if ($de !== null && ($minDe === null || $de < $minDe)) { $minDe = $de; } }
            $row .= '<td><span class="dot" style="background:' . h($sa) . '"></span></td>';
        }
        $flag = $minDe === null ? '—' : (number_format($minDe, 1) . ($minDe >= 12 ? ' ok' : ' low'));
        $o .= $row . '<td>' . h($flag) . '</td></tr>' . "\n";
    }
    $o .= '</table></div>' . "\n";
    return $o;
}

/**
 * M158① 出处标注行英文化（老板跨站红线：chrome 零装饰性中文；被引原文＝内容豁免）。
 * 标注行（书名/年代）属 chrome 面：拉丁语面＋jp/kr 一律英文题名＋拼音转写＋英文朝代；
 * cn/tw 本语面保留中文原名。键必须与 COLOR_QUOTES 的 src/era 全量对齐（漏译会被 chrome 闸红）。
 */
const QUOTE_SRC_EN = [
    '《周礼·考工记·画缋》' => 'Rites of Zhou — Kaogongji (Artificers’ Record)',
    '《说文解字·丹部》' => 'Shuowen jiezi (Sayings of Characters), cinnabar section',
    '《天工开物·丹青》' => 'Tiangong kaiwu (Exploitation of the Works of Nature), pigments chapter',
    '宋·苏轼《山茶》' => 'Su Shi, “Camellia” (Song dynasty)',
    '《急就篇》颜师古注' => 'Jijiupian (Han primer) with Yan Shigu’s commentary',
    '《饮流斋说瓷》' => 'Yinliuzhai shuoci (Notes on Porcelain, Xu Zhiheng)',
    '清·程哲《窑器说》' => 'Cheng Zhe, “Yaoyi shuo” on kiln wares (Qing)',
    '《红楼梦》第六回' => 'Dream of the Red Chamber, ch. 6',
    '《韩非子·外储说左上》' => 'Han Feizi, Outer Stored Sayings I',
    '清·李斗《扬州画舫录》' => 'Li Dou, Record of Pleasure Boats of Yangzhou (Qing)',
    '明·谢肇淛《五杂俎》记柴窑御批' => 'Xie Zhaozhe, Wuzazu — the imperial brief for Chai kiln sky-blue (Ming)',
    '《说文解字·糸部》' => 'Shuowen jiezi, silk section',
    '南朝梁·吴均《与宋元思书》' => 'Wu Jun, Letter to Song Yuansi (Liang, 6th c.)',
    '《尔雅·释器》' => 'Erya (Approaching the Correct), glosses on implements',
    '《急就篇》卷二' => 'Jijiupian (Han primer), juan 2',
    '《红楼梦》第四十九回' => 'Dream of the Red Chamber, ch. 49',
    '《红楼梦》第五十二回' => 'Dream of the Red Chamber, ch. 52',
    '《红楼梦》第三回' => 'Dream of the Red Chamber, ch. 3',
    '《天工开物·丹青》附引《本草》' => 'Tiangong kaiwu, pigments — citing the Materia Medica',
    '清·唐英《陶成纪事碑》' => 'Tang Ying, stele of imperial kiln records (Qing, 1739)',
    '《天水冰山录》（明·抄严嵩织物清单）' => 'Tianshui bingshan lu — the 1562 household inventory of Yan Song’s textiles (Ming)',
    '《雪宦绣谱》黑白调（沈寿/张謇）' => 'Xueyi xiupu (Embroidery Manual of Shen Shou), black-and-white tones',
    '《释名·释采帛》' => 'Shiming (Words Explained by Sounds), dyed silks',
    '《天工开物·丹青·墨》' => 'Tiangong kaiwu, ink',
    '《说文解字·羽部》' => 'Shuowen jiezi, feathers section',
];
const QUOTE_ERA_EN = [
    '先秦' => 'Pre-Qin', '东汉' => 'Eastern Han, c. 100 CE', '明' => 'Ming dynasty',
    '宋' => 'Song dynasty', '西汉·唐注' => 'Former Han text, Tang commentary', '民国' => 'Republican era',
    '清（记明宣德）' => 'Qing text, on Xuande-era wares', '清' => 'Qing dynasty', '战国' => 'Warring States',
    '明（记五代）' => 'Ming text, on Five Dynasties kilns', '南朝' => 'Southern Dynasties',
    '民国（记明正德）' => 'Republican text, on Zhengde-era wares', '先秦—汉' => 'Pre-Qin to Han',
    '西汉' => 'Former Han', '民国（记清）' => 'Republican text, on Qing wares',
    '清·雍正/乾隆' => 'Qing, Yongzheng–Qianlong', '近代' => 'early 20th c.',
];

/** 标注行分面：cn/tw 用原名；其余语言走英文表，无译回退原串（chrome 闸会红，倒逼补全）。 */
function quoteLabel(string $lang, string $key, array $map): string
{
    return in_array($lang, ['cn', 'tw'], true) ? $key : ($map[$key] ?? $key);
}

/**
 * M157③ 出处落地——古典引文库（上线前最后一公里，老板 12-21 19:1x 令）。
 * 取料纪律：只收 name 六批引文库 A 档（检索证实/逐字命中）＋权威料在册项；
 *           B/C/未获数据一律不入页；kind=list 表「清单逐字列名」（名在录而散句短截）。
 * 键 = en 色族 slug（url-hex.tsv 在册页），非 en 页经 rec.name_en 回落命中同名族。
 * Q-21（12-22）：home qgrid 首条译语＝de/es/fr/pt/ru/it/kr 已补（文学引语体例，人工措辞非机翻）；
 * 故意留英文回落（无把握宁缺）：nl/pl/tr/vi/th/ar/hi/id——上线后按母语复核批再喂，禁机翻腔。
 */
const COLOR_QUOTES = [
    'red' => [
        ['q' => '南方谓之赤。', 'src' => '《周礼·考工记·画缋》', 'era' => '先秦', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“The south is called red.” — the oldest five-direction color canon.',
                  'cn' => '“南方叫做赤。”——五方色最古的典籍表述。', 'tw' => '「南方謂之赤。」——五方色最古的典籍表述。', 'jp' => '「南方を赤と謂う。」——五方色を記す最古の体系。',
                  'de' => '„Der Süden heißt Rot.“ — der älteste Kanon der fünf Farben der Himmelsrichtungen.',
                  'es' => '«El sur se llama rojo»: el canon más antiguo de los cinco colores cardinales.',
                  'fr' => '« Le Sud se dit rouge » — le plus ancien canon des cinq couleurs cardinales.',
                  'pt' => '«O sul se chama vermelho» — o mais antigo cânone das cinco cores cardeais.',
                  'ru' => '«Юг называется красным» — древнейший канон пяти цветов сторон света.',
                  'it' => '«Il Sud si chiama rosso»: il più antico canone dei cinque colori cardinali.',
                  'kr' => '“남쪽은 적이라 이른다” — 오방색을 실은 가장 오래된 경전.']],
        ['q' => '丹，巴越之赤石也。', 'src' => '《说文解字·丹部》', 'era' => '东汉', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“Dan is the red stone of Ba and Yue.” — cinnabar, the root of Chinese red.',
                  'cn' => '“丹是巴越一带的赤石。”——朱砂，中国红的母色。', 'tw' => '「丹是巴越一帶的赤石。」——硃砂，中國紅的母色。', 'jp' => '「丹は巴越の赤石なり。」——辰砂、中国の赤の源流。']],
        ['q' => '凡朱砂、水银、银朱，原同一物。', 'src' => '《天工开物·丹青》', 'era' => '明', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'Cinnabar, mercury and silver-vermilion share one origin — pigment chemistry as early as 1637.',
                  'cn' => '朱砂、水银、银朱本出一物——1637 年的颜料化学。', 'tw' => '朱砂、水銀、銀朱本出一物——1637 年的顏料化學。', 'jp' => '朱砂・水銀・銀朱は元来同一のもの——1637 年の顔料化学。']],
        ['q' => '掌中调丹砂，染此鹤顶红。', 'src' => '宋·苏轼《山茶》', 'era' => '宋', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“Crane’s-crown red,” dyed with cinnabar in the palm — a poem naming a color.',
                  'cn' => '“鹤顶红”以掌心调丹砂染就——诗里落色的名字。', 'tw' => '「鶴頂紅」以掌心調丹砂染就——詩裡落色的名字。', 'jp' => '「鶴頂紅」は掌中で丹砂を調えて染む——詩に色名が遺る。']],
    ],
    'crimson' => [
        ['q' => '繎者，红色之尤深，言若火之然也。', 'src' => '《急就篇》颜师古注', 'era' => '西汉·唐注', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“The deepest red, as if fire itself were burning.” — a schoolbook gloss from 2,000 years ago.',
                  'cn' => '「红里最深的，像火在烧。」——两千年前的启蒙课本注。', 'tw' => '「紅裡最深的，像火在燒。」——兩千年前的啟蒙課本注。', 'jp' => '「紅色の尤も深いもの、火の燃ゆるがごとし。」——二千年前の初等教本の註。']],
        ['q' => '色深红如初凝之牛血。', 'src' => '《饮流斋说瓷》', 'era' => '民国', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'Blood-red “like newly clotted ox blood” — the Qing connoisseur’s words for ruby glaze.',
                   'cn' => '深红「如初凝牛血」——瓷评家对红宝石釉的判词。', 'tw' => '深紅「如初凝牛血」——瓷評家對紅寶石釉的判詞。', 'jp' => '「色は深紅、凝りたる牛血の如し」——骨董鑑賞家の赤釉評。']],
        ['q' => '宣压之祭红杯盘……朱砂祭红。', 'src' => '清·程哲《窑器说》', 'era' => '清（记明宣德）', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“Sacrificial red” cups and saucers of the Xuande court — ritual red, fixed by kiln record.',
                  'cn' => '宣德祭红杯盘——以「祭」为名的官窑红。', 'tw' => '宣德祭紅杯盤——以「祭」為名的官窯紅。', 'jp' => '宣徳の祭紅の杯盤——「祭」の名を持つ官窯の赤。']],
    ],
    'pink' => [
        ['q' => '粉红为鲜红之化身，亦即积红之最淡者。', 'src' => '《饮流斋说瓷》', 'era' => '民国', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“Pink is fresh-red diluted — the palest of the layered reds.”',
                  'cn' => '「粉红是鲜红的化身，也就是积红最淡的一档。」', 'tw' => '「粉紅是鮮紅的化身，也就是積紅最淡的一檔。」', 'jp' => '「粉紅は鮮紅の化身、すなわち積紅のもっとも淡いもの。」']],
        ['q' => '穿着桃红撒花袄。', 'src' => '《红楼梦》第六回', 'era' => '清', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'A peach-red sprigged jacket — pink named after the blossom, in fiction, 1760s.',
                  'cn' => '桃红撒花袄——以花命名的粉，写在小说里。', 'tw' => '桃紅撒花襖——以花命名的粉，寫在小說裡。', 'jp' => '桃紅の撒花の襖——花にちなむ赤茶色、小説の中の記述。']],
    ],
    'purple' => [
        ['q' => '齐桓公好服紫，一国尽服紫。', 'src' => '《韩非子·外储说左上》', 'era' => '战国', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“When the Duke of Huan of Qi loved purple, the whole state wore purple.” — purple as fashion, 2,300 years ago.',
                  'cn' => '齐桓公好紫，一国尽紫——最早的「紫＝潮流」记载。', 'tw' => '齊桓公好紫，一國盡紫——最早的「紫＝潮流」記載。', 'jp' => '斉の桓公が紫を好めば国中が紫を服す——最古の「紫＝流行」の記録。',
                  'de' => '„Liebte Herzog Huan von Qi das Purpur, so trug das ganze Land Purpur“ — Purpur als Mode vor 2300 Jahren.',
                  'es' => '«Si el duque Huan de Qi amaba el púrpura, todo el estado vestía púrpura»: moda púrpura hace 2300 años.',
                  'fr' => '« Quand le duc Huan de Qi aimait le pourpre, tout l’État s’habillait de pourpre » — la mode du pourpre il y a 2300 ans.',
                  'pt' => '«Se o duque Huan de Qi amava o púrpura, todo o estado vestia púrpura» — a moda púrpura de 2300 anos atrás.',
                  'ru' => '«Полюбил князь Хуан Циский пурпур — вся страна рядилась в пурпур»: мода на пурпур 2300 лет назад.',
                  'it' => '«Se il duca Huan di Qi amava la porpora, tutto lo stato la indossava»: la moda della porpora di 2300 anni fa.',
                  'kr' => '“환공이 자색을 좋아하니 온 나라가 자색을 입었다” — 2300년 전의 유행.']],
        ['q' => '均紫最秾丽，初制有类长熟之葡萄。', 'src' => '《饮流斋说瓷》', 'era' => '民国', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'Jun-ware purple, “rich as a fully ripe grape.”',
                  'cn' => '均紫秾丽，如熟透的葡萄。', 'tw' => '均紫穠麗，如熟透的葡萄。', 'jp' => '均紫は最も穠麗、長く熟した葡萄に似る。']],
        ['q' => '紫黑色曰火薰。', 'src' => '清·李斗《扬州画舫录》', 'era' => '清', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“Purple-black is called fire-smoke.” — a dyers’ guild term, recorded 1795.',
                  'cn' => '紫黑色叫「火薰」——染坊行话，1795 年在册。', 'tw' => '紫黑色叫「火薰」——染坊行話，1795 年在冊。', 'jp' => '紫黒色を「火薰」と呼ぶ——染色業の用語、1795 年記載。']],
    ],
    'violet' => [
        ['q' => '后制则近鲜有类开透之玫瑰。', 'src' => '《饮流斋说瓷》', 'era' => '民国', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'Later purple glazes “approach a fresh, translucent rose.”',
                  'cn' => '后制紫釉「近鲜有类开透之玫瑰」。', 'tw' => '後制紫釉「近鮮有類開透之玫瑰」。', 'jp' => '後代の紫釉は「開透せる薔薇に類す」。']],
        ['q' => '有葡萄紫、玫瑰紫等名。', 'src' => '《饮流斋说瓷》', 'era' => '民国', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'Grape-purple and rose-purple — violet named twice over, from fruit and flower.',
                  'cn' => '葡萄紫、玫瑰紫——紫以果与花两名。', 'tw' => '葡萄紫、玫瑰紫——紫以果與花兩名。', 'jp' => '葡萄紫・薔薇紫——紫を果と花の二つの名で表す。']],
    ],
    'blue' => [
        ['q' => '雨过天青云破处，者般颜色做将来。', 'src' => '明·谢肇淛《五杂俎》记柴窑御批', 'era' => '明（记五代）', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“The color of sky after rain where the clouds break” — an emperor’s brief for a kiln.',
                  'cn' => '「雨过天青云破处」——帝王给窑口出的题。', 'tw' => '「雨過天青雲破處」——帝王給窯口出的題。', 'jp' => '「雨過ぐるの天青、雲破るる処」——帝が窯に出したお題。',
                  'de' => '„Die Farbe des Himmels nach dem Regen, wo die Wolken brechen“ — der Auftrag eines Kaisers an seinen Brennofen.',
                  'es' => '«El color del cielo tras la lluvia, allí donde se rompen las nubes»: el encargo de un emperador a su horno.',
                  'fr' => '« La couleur du ciel après la pluie, là où les nuages se déchirent » — la commande d’un empereur à ses fours.',
                  'pt' => '«A cor do céu depois da chuva, onde as nuvens se abrem» — a encomenda de um imperador ao seu forno.',
                  'ru' => '«Цвет небес после дождя там, где расходятся облака» — императорский заказ гончарной палате.',
                  'it' => '«Il colore del cielo dopo la pioggia, dove le nubi si squarciano»: la commissione di un imperatore alla fornace.',
                  'kr' => '“비 갠 뒤 하늘이 푸르니 구름 갈라진 곳의 빛” — 황제가 가마에 내린 어지.']],
        ['q' => '靛花（淀花）：至蓝色。', 'src' => '《天工开物·丹青》', 'era' => '明', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'Indigo-flower is “the uttermost blue” — dye craft in one sentence.',
                  'cn' => '靛花为「至蓝」——染作一句话定色。', 'tw' => '靛花為「至藍」——染作一句話定色。', 'jp' => '靛花は「至藍」——染色の一言で色を定める。']],
        ['q' => '蓝色深者有宝石蓝、酒蓝等名。', 'src' => '《饮流斋说瓷》', 'era' => '民国', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'The deep blues: sapphire blue, wine blue.',
                  'cn' => '深蓝一档有宝石蓝、酒蓝之名。', 'tw' => '深藍一档有寶石藍、酒藍之名。', 'jp' => '青の濃いものには宝石藍・酒藍などの名がある。']],
    ],
    'indigo' => [
        ['q' => '积蓝又名霁蓝，其釉比洒蓝为厚。', 'src' => '《饮流斋说瓷》', 'era' => '民国', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'Layered blue, also “clearing-sky blue,” glazed thicker than splashed blue.',
                  'cn' => '积蓝又名霁蓝，釉比洒蓝厚。', 'tw' => '積藍又名霽藍，釉比灑藍厚。', 'jp' => '積藍は霽藍とも呼び、釉は灑藍より厚い。']],
        ['q' => '蓝紫相和而蓝尤浓厚者曰毡包青。', 'src' => '《饮流斋说瓷》', 'era' => '民国', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“Blue and purple mingled, blue dominant — felt-wrapped green.”',
                  'cn' => '蓝紫相和、蓝尤浓者名「毡包青」。', 'tw' => '藍紫相和、藍尤濃者名「氈包青」。', 'jp' => '藍と紫と和して藍特に濃きを「毡包青」と曰う。']],
    ],
    'teal' => [
        ['q' => '缥，帛青白色也。', 'src' => '《说文解字·糸部》', 'era' => '东汉', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“Piao: the blue-white of silk.” — teal defined by woven fabric.',
                  'cn' => '「缥」是丝帛的青白色。', 'tw' => '「縹」は絲帛の青白色。', 'jp' => '「縹」は帛の青白色なり。']],
        ['q' => '水皆缥碧，千丈见底。', 'src' => '南朝梁·吴均《与宋元思书》', 'era' => '南朝', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“The water is piao-green; a thousand fathoms deep, yet the bottom shows.”',
                  'cn' => '水皆缥碧、千丈见底——青绿之色的名句锚。', 'tw' => '水皆縹碧、千丈見底——青緑色の名句の錨。', 'jp' => '水みな縹碧、千丈にして底を見る——青緑を詠む名句。']],
    ],
    'aqua' => [
        ['q' => '正德发明一种蛋青，浅绿色，其釉极厚极透。', 'src' => '《饮流斋说瓷》', 'era' => '民国（记明正德）', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“Egg-green” — a Zhengde-era pale aqua glaze, “thick and perfectly translucent.”',
                  'cn' => '蛋青：正德朝浅绿釉，极厚极透。', 'tw' => '蛋青：正德朝淺綠釉，極厚極透。', 'jp' => '蛋青——正徳朝の淡緑釉、極めて厚く極めて透く。']],
        ['q' => '西湖水、松花绿亦不甚相远。', 'src' => '《饮流斋说瓷》', 'era' => '民国', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'West-Lake water and pine-flower green — aqua named by lake and pollen.',
                  'cn' => '西湖水、松花绿诸名相去不远。', 'tw' => '西湖水、松花綠諸名相去不遠。', 'jp' => '西湖水・松花緑、いずれも大差ない色名。']],
    ],
    'green' => [
        ['q' => '青谓之葱。', 'src' => '《尔雅·释器》', 'era' => '先秦—汉', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“Green (qing) is called scallion.” — the oldest Chinese glossary names green after a vegetable.',
                  'cn' => '青色叫作「葱」——最古词典以蔬菜命名绿。', 'tw' => '青色叫作「蔥」——最古詞典以蔬菜命名綠。', 'jp' => '「青を葱と謂う」——最古の辞書は緑を野菜で命名する。']],
        ['q' => '石绿：详《珠玉》卷。', 'src' => '《天工开物·丹青》', 'era' => '明', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'Malachite green — the mineral pigment ledger.',
                  'cn' => '石绿——矿物颜料条账在册。', 'tw' => '石綠——礦物顏料條賬在册。', 'jp' => '石緑——鉱物顔料の台帳に記載。']],
        ['q' => '瓜皮绿如西瓜之皮，因以得名。', 'src' => '《饮流斋说瓷》', 'era' => '民国', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“Melon-skin green, named for the watermelon’s rind.”',
                  'cn' => '瓜皮绿因西瓜皮得名。', 'tw' => '瓜皮綠因西瓜皮得名。', 'jp' => '瓜皮緑は西瓜の皮に因りて名を得る。']],
        ['q' => '诸绿以孔雀绿为最可爱，葱翠夺目。', 'src' => '《饮流斋说瓷》', 'era' => '民国', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'Of all greens, peacock-green “dazzles the eye.”',
                  'cn' => '诸绿之中孔雀绿最夺目。', 'tw' => '諸綠之中孔雀綠最奪目。', 'jp' => '諸々の緑のうち孔雀緑が最も人を惹く。']],
    ],
    'yellow' => [
        ['q' => '缃，绮也。', 'src' => '《说文解字·糸部》', 'era' => '东汉', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“Xiang: pale-yellow gauze.” — soft yellow defined as a textile.',
                  'cn' => '缃是浅黄的绮。', 'tw' => '緗是淺黃的綺。', 'jp' => '緗は浅黄の綺なり。']],
        ['q' => '郁金半见缃白缃。', 'src' => '《急就篇》卷二', 'era' => '西汉', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“Turmeric, half-visible xiang, white xiang” — a color-scale drill in a Han-dynasty primer.',
                  'cn' => '郁金、半见、缃白缃——汉代启蒙课本里的色阶练习。', 'tw' => '郁金、半見、緗白緗——漢代啟蒙課本裡的色階練習。', 'jp' => '郁金・半見・緗白緗——漢代の初等教本にある配色の練習。']],
        ['q' => '一顶挖云鹅黄片金里大红猩猩毡昭君套。', 'src' => '《红楼梦》第四十九回', 'era' => '清', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'A cloak lined goose-yellow with gold leaf — yellow of hoods and linings.',
                  'cn' => '鹅黄片金里——斗篷里的鹅黄。', 'tw' => '鵝黃片金裡——斗篷裡的鵝黃。', 'jp' => '鵝黄に片金の裏地——外套の内側の黄。']],
        ['q' => '康熙以后专尚淡黄，统称蛋黄。', 'src' => '《饮流斋说瓷》', 'era' => '民国（记清）', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'After Kangxi, pale yellow ruled — all of it called “egg yolk.”',
                  'cn' => '康熙以后专尚淡黄，统称蛋黄。', 'tw' => '康熙以後專尚淡黃，統稱蛋黃。', 'jp' => '康熙以降は淡黄を専尚し、総称して蛋黃という。']],
    ],
    'gold' => [
        ['q' => '金酱而加金花，亦乾隆间所尚。', 'src' => '《饮流斋说瓷》', 'era' => '民国（记清）', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“Gold-paste” with flowers laid in gold — Qianlong-era taste.',
                  'cn' => '金酱加金花，乾隆朝所尚。', 'tw' => '金醬加金華，乾隆朝所尚。', 'jp' => '金醬に金花を加う——乾隆の時代の好尚。']],
        ['q' => '烝栗，黄色，若烝熟之栗也。', 'src' => '《急就篇》颜师古注', 'era' => '西汉·唐注', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“Steamed chestnut” — a golden-brown named by cooking.',
                  'cn' => '烝栗：像蒸熟栗子的金黄。', 'tw' => '烝栗：像蒸熟栗子的金黃。', 'jp' => '烝栗——蒸し栗のような黄金色。']],
        ['q' => '深者又别之为鸡油黄。', 'src' => '《饮流斋说瓷》', 'era' => '民国', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'The deeper shade is set apart as “chicken-fat yellow.”',
                  'cn' => '较深的另名鸡油黄。', 'tw' => '較深的另名雞油黃。', 'jp' => '濃いものは改めて鶏油黄という。']],
    ],
    'orange' => [
        ['q' => '缇，黄赤色也。', 'src' => '《急就篇》颜师古注', 'era' => '西汉·唐注', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“Ti: a yellow tinged red.” — orange, before orange had a word.',
                  'cn' => '缇，黄里带赤——「橙」字未生时的橙。', 'tw' => '緹、黃裡帶赤——「橙」字未生時的橙。', 'jp' => '緹は黄赤色——オレンジの語以前の色名。']],
        ['q' => '橘红又有广橘、福橘之殊。', 'src' => '《饮流斋说瓷》', 'era' => '民国', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'Orange-red splits into Canton and Fukien tangerine shades.',
                  'cn' => '橘红分广橘、福橘两档。', 'tw' => '橘紅分廣橘、福橘兩檔。', 'jp' => '橘紅は広橘・福橘の二通りに分かれる。']],
    ],
    'coral' => [
        ['q' => '珊瑚一种，釉汁极薄，干窑最精。', 'src' => '《饮流斋说瓷》', 'era' => '民国', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'Coral glaze: thinnest wash, best from the Kangxi kilns.',
                  'cn' => '珊瑚釉汁极薄，干窑最精。', 'tw' => '珊瑚釉汁極薄，干窯最精。', 'jp' => '珊瑚の釉はごく薄く、乾窯が最も精しい。']],
        ['q' => '贾母见宝玉身上穿着荔色哆罗呢的天马箭袖。', 'src' => '《红楼梦》第五十二回', 'era' => '清', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“Lychee-color” doro cloth — coral-pink borrowed from fruit.',
                  'cn' => '荔色哆罗呢——借荔枝的珊瑚粉。', 'tw' => '荔色哆啰呢——借荔枝的珊瑚粉。', 'jp' => '荔色の哆羅呢——荔枝に倣うコーラルピンク。']],
    ],
    'brown' => [
        ['q' => '代赭石：殷红色，处处山中有之，以代郡者为最佳。', 'src' => '《天工开物·丹青》附引《本草》', 'era' => '明', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'Red ochre from Dai commandery — “best of all,” says the material canon.',
                  'cn' => '代郡赭石最佳——材料经典给的产地评级。', 'tw' => '代郡赭石最佳——材料經典給的產地評級。', 'jp' => '代郡の赭石が最上——材料の典籍が产地を評す。']],
        ['q' => '仿厂官窑，有鳝鱼黄、蛇皮绿、黄斑点三种。', 'src' => '清·唐英《陶成纪事碑》', 'era' => '清·雍正/乾隆', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'Eel-skin yellow among the Changguan kiln reproductions.',
                  'cn' => '厂官窑三种里有鳝鱼黄。', 'tw' => '廠官窯三種裡有鱔魚黃。', 'jp' => '厂官窯の三種のうちに鱔魚黄あり。']],
    ],
    'gray' => [
        ['q' => '鼠色／芦花色', 'src' => '《天水冰山录》（明·抄严嵩织物清单）', 'era' => '明', 'kind' => 'list', 'g' => 'A',
         'en' => ['' => 'Mouse and reed-flower grays, itemized in an inventory of 1562.',
                  'cn' => '鼠色、芦花色——1562 年抄家清单逐件在册。', 'tw' => '鼠色、蘆花色——1562 年抄家清單逐件在册。', 'jp' => '鼠色・蘆花色——1562 年の目録に列記。']],
        ['q' => '银灰／老灰／枯灰', 'src' => '《雪宦绣谱》黑白调（沈寿/张謇）', 'era' => '近代', 'kind' => 'list', 'g' => 'A',
         'en' => ['' => 'Silver-, old- and withered-gray: three grays catalogued for embroidery silk.',
                  'cn' => '银灰、老灰、枯灰——绣线谱里的三档灰。', 'tw' => '銀灰、老灰、枯灰——繡線譜裡的三檔灰。', 'jp' => '銀灰・老灰・枯灰——刺繍糸の三階調の灰色。']],
    ],
    'white' => [
        ['q' => '凡画缋之事，后素功。', 'src' => '《周礼·考工记·画缋》', 'era' => '先秦', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'In painting, the white ground comes last — whiteness as the founding skill.',
                  'cn' => '画缋之事以素功殿后——白地是画的本事。', 'tw' => '畫繢之事以素功殿後——白地是畫的本事。', 'jp' => '画繢の事、素功を後とす——白地こそ絵の基本。']],
        ['q' => '胡粉：至白色。', 'src' => '《天工开物·丹青》', 'era' => '明', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'Lead-white (hufen) — “the uttermost white.”',
                  'cn' => '胡粉：至白之色。', 'tw' => '胡粉：至白之色。', 'jp' => '胡粉——至白の色。']],
        ['q' => '练，烂也，煮使委烂也。', 'src' => '《释名·释采帛》', 'era' => '东汉', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“Lian white: silk boiled down to softness” — whiteness made through process.',
                  'cn' => '练是煮到绵软的熟帛白。', 'tw' => '練是煮到綿軟的熟帛白。', 'jp' => '練は烂なるなり、煮て軟らかくする——工程が白を作る。']],
    ],
    'black' => [
        ['q' => '凡墨烧烟凝质而为之。', 'src' => '《天工开物·丹青·墨》', 'era' => '明', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'Ink is soot gathered and set — black made by fire.',
                  'cn' => '墨是烧烟凝质而成——火做的黑。', 'tw' => '墨是燒煙凝質而成——火做的黑。', 'jp' => '墨は煙を焼べ質を凝して之を作る——火がつくる黒。']],
        ['q' => '皂，黑色。', 'src' => '《急就篇》颜师古注', 'era' => '西汉·唐注', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“Zao: the color of black.” — black as a schoolboy’s vocabulary word.',
                  'cn' => '皂就是黑色——蒙学里的黑。', 'tw' => '皂就是黑色——蒙學裡的黑。', 'jp' => '皂は黑色なり——初等教本に出る黒。']],
        ['q' => '黑谓之黝。', 'src' => '《尔雅·释器》', 'era' => '先秦—汉', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“Black is called you.”',
                  'cn' => '黑叫作黝。', 'tw' => '黑叫作黝。', 'jp' => '黒を黝と謂う。']],
        ['q' => '乌金者，黑彩之尤莹亮者也。', 'src' => '《饮流斋说瓷》', 'era' => '民国', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'Crow-black (gold-black) — “the most lustrous of the black enamels.”',
                  'cn' => '乌金是黑彩里最莹亮的。', 'tw' => '烏金是黑彩裡最瑩亮的。', 'jp' => '烏金は黒彩の尤も莹亮なるもの。']],
    ],
    'ivory' => [
        ['q' => '牙白则稍闪黄色矣。', 'src' => '《饮流斋说瓷》', 'era' => '民国', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“Tusk-white flashes slightly of yellow.” — ivory, defined by its tint.',
                  'cn' => '牙白稍闪黄——象牙白以偏黄定界。', 'tw' => '牙白稍閃黃——象牙白以偏黃定界。', 'jp' => '牙白は少し黄色を閃う——象牙色の定義。']],
    ],
    'jade' => [
        ['q' => '下着翡翠撒花洋绉裙。', 'src' => '《红楼梦》第三回', 'era' => '清', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'Kingfisher-jade sprigged skirt — the green of nephrite, named by a bird.',
                  'cn' => '翡翠撒花洋绉裙——以翠鸟命名的玉绿。', 'tw' => '翡翠撒花洋縐裙——以翠鳥命名的玉綠。', 'jp' => '翡翠の撒花の洋綢の裙——翠鳥にちなむ翡翠緑。']],
        ['q' => '翠，青羽雀也。', 'src' => '《说文解字·羽部》', 'era' => '东汉', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => '“Cui: the bird with blue-green feathers” — jade-green’s etymology, per the first dictionary.',
                  'cn' => '翠本是青羽之鸟——玉绿的词源。', 'tw' => '翠本是青羽之鳥——玉綠的詞源。', 'jp' => '翠は青羽の雀なり——翡翠色の語源。']],
    ],
    'turquoise' => [
        ['q' => '绿者成片则谓之苹果绿。', 'src' => '《饮流斋说瓷》', 'era' => '民国', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'When the green pools into sheets, they call it apple-green.',
                  'cn' => '绿成片者称苹果绿。', 'tw' => '綠成片者稱蘋果綠。', 'jp' => '緑、片を成す者はこれを苹果緑と謂う。']],
        ['q' => '色微近浅蓝之鹦哥绿。', 'src' => '《饮流斋说瓷》', 'era' => '民国', 'kind' => 'prose', 'g' => 'A',
         'en' => ['' => 'Parrot-green leaning slightly toward pale blue.',
                  'cn' => '鹦哥绿微近浅蓝。', 'tw' => '鸚哥綠微近淺藍。', 'jp' => '鹦哥緑、少し浅藍に近い。']],
    ],
];

/** 取本页出处引文：en slug 直查；非 en 页经 rec 回落（build 侧 name_en 列 / store 侧 local.en 主名）。 */
function quotesFor(string $name, array $rec = []): array
{
    $key = strtolower(trim($name));
    if (isset(COLOR_QUOTES[$key])) { return COLOR_QUOTES[$key]; }
    $en = strtolower(trim((string) ($rec['name_en'] ?? '')));
    if ($en === '' && isset($rec['local']['en'])) { $en = strtolower(trim((string) $rec['local']['en'])); } // M160 修复：dev/build 的 rec 结构无 name_en，取 local 表 en 主名
    return $en !== '' && isset(COLOR_QUOTES[$en]) ? COLOR_QUOTES[$en] : [];
}

/** 详情页出处区：引文＋英文/本语释义＋书名·年代＋可信度徽章。空表＝整块不显（宁缺毋滥）。 */
function renderQuotes(string $lang, string $name, array $rec = []): string
{
    $qs = quotesFor($name, $rec);
    if ($qs === []) { return ''; }
    $head = T($lang, 'h_quotes');
    if ($head === 'h_quotes') { $head = 'Sources'; }
    $intro = T($lang, 'quotes_intro');
    $o = '<section class="quotes">' . "\n" . '<h2>' . h($head) . "</h2>\n";
    if ($intro !== 'quotes_intro' && trim($intro) !== '') { $o .= '<p>' . h($intro) . "</p>\n"; }
    $bA = T($lang, 'quotes_badge_a'); if ($bA === 'quotes_badge_a') { $bA = 'Verified source'; }
    $bL = T($lang, 'quotes_badge_list'); if ($bL === 'quotes_badge_list') { $bL = 'Listed in inventory'; }
    foreach ($qs as $q) {
        $gloss = $q['en'][$lang] ?? $q['en'][''];
        $badge = ($q['kind'] === 'list') ? $bL : $bA;
        // 12-22 深夜终审口径（老板原话，旧推导作废）：非中文面零 CJK 可见——
        // 汉字引文原句只出现在 cn/tw 面（cn/tw＝原文主位）；其余 locale 只放该语译文，证据次行一并移除。数据层不动，纯面出文。
        $cjkMain = ($lang === 'cn' || $lang === 'tw');
        $o .= '<figure class="qcard">' . "\n";
        $primary = $cjkMain ? $q['q'] : $gloss;
        if ($q['kind'] === 'list') {
            $o .= '<p class="qquote">' . h($primary) . "</p>\n";
        } else {
            $o .= '<blockquote>' . h($primary) . "</blockquote>\n";
        }
        $o .= '<figcaption>'
            . '<cite>' . h(quoteLabel($lang, $q['src'], QUOTE_SRC_EN)) . '</cite>'
            . '<span class="qera">' . h(quoteLabel($lang, $q['era'], QUOTE_ERA_EN)) . '</span>'
            . '<span class="qbadge">' . h($badge) . '</span>'
            . ($cjkMain ? '<span class="qgloss">' . h($gloss) . '</span>' : '')
            . "</figcaption>\n</figure>\n";
    }
    $o .= '</section>' . "\n";
    return $o;
}

/**
 * M164① B2：色页整板对比矩阵——基准色×相邻类似色×补色×三取色，两两 WCAG 2.2 分级。
 * 服务端确定性计算（每页唯一，反 SCA）；滚动包裹防 390 横溢（P1 教训口径）。
 */
function renderPaletteMatrix(string $lang, string $hex, array $pal): string
{
    $cols = [];
    $push = static function ($x) use (&$cols): void {
        $x = strtoupper(ltrim((string) $x, '#'));
        if (preg_match('/^[0-9A-F]{6}$/', $x) && !in_array($x, $cols, true)) { $cols[] = $x; }
    };
    $push($hex);
    foreach ((array) ($pal['analogous'] ?? []) as $a) { $push($a); }
    $push($pal['complementary'][1] ?? '');
    foreach ((array) ($pal['triadic'] ?? []) as $t) { $push($t); }
    $cols = array_slice($cols, 0, 7);
    if (count($cols) < 4) { return ''; }
    $dot = static fn(string $h): string => '<span class="pmx-dot" style="background:#' . $h . '"></span>';
    $head = '<tr><th></th>';
    foreach ($cols as $c2) { $head .= '<th>' . $dot($c2) . '#' . $c2 . '</th>'; }
    $head .= '</tr>';
    $rows = '';
    foreach ($cols as $fg) {
        $rows .= '<tr><th>' . $dot($fg) . '#' . $fg . '</th>';
        foreach ($cols as $bg) {
            if ($fg === $bg) { $rows .= '<td>—</td>'; continue; }
            $r = contrastRatio('#' . $fg, '#' . $bg);
            [$tag, $cls] = $r >= 7 ? ['AAA', 'pass'] : ($r >= 4.5 ? ['AA', 'pass'] : ($r >= 3 ? ['Lg', 'mid'] : ['✕', 'fail']));
            $rows .= '<td class="pmx-c ' . $cls . '">' . number_format($r, 2) . '<small>' . $tag . '</small></td>';
        }
        $rows .= '</tr>';
    }
    return '<section class="pmx"><h2>' . h(T($lang, 'h_matrix')) . '</h2>'
        . '<p>' . h(T($lang, 'matrix_intro')) . '</p>'
        . '<div class="table-scroll"><table class="pmx-t">' . $head . $rows . '</table></div></section>' . "\n";
}

function renderProvenance(string $lang, ?array $p): string
{
    if ($p === null || $p === []) {
        return '';
    }
    $desc = trim((string) ($p['description'] ?? ''));
    // 权威角标（#20 名库审计批 M360：source/authority_tier 上页，C8 诚实标注制式扩全站）
    $tier = trim((string) ($p['authority_tier'] ?? ''));
    // M411④修：tsv 注记串（"disputed; 20b csv 20261223"）归一——取分号前主档，注记挪 title
    $tierNote = '';
    if (strpos($tier, ';') !== false) { [$tier, $tierNote] = array_map('trim', explode(';', $tier, 2)); }
    $tier = strtolower($tier);
    $srcs = trim((string) ($p['source'] ?? ''));
    $authLine = '';
    if ($tier !== '') {
        $AL = [
            'en' => ['Authority: ', 'Adjudicated pair (token = CSS, mind page = measured value) — see decision ledger', 'Approximate value — index entry, source: '],
            'cn' => ['权威源：', '分歧裁定对（token 用 CSS，心智页用实测值）——见决策账', '拟值·仅索引，出处：'],
            'tw' => ['權威源：', '分歧裁定對（token 用 CSS，心智頁用實測值）——見決策賬', '擬值·僅索引，出處：'],
            'jp' => ['典拠：', '裁定対象（トークン=CSS、名称ページ=実測値）——決定台帳参照', '近似値·索引のみ・出典：'],
            'kr' => ['출처: ', '판정 쌍(토큰=CSS, 명칭 페이지=실측값) — 결정 장부 참조', '근사값·색인 전용, 출처: '],
        ][$lang] ?? [null, null, null];
        $badge = $tier === 'confirmed' ? ($AL[0] . $srcs) : ($tier === 'disputed' ? $AL[1] : $AL[2] . $srcs);
        $authLine = '<p class="prov-auth"><span class="prov-tag prov-' . h($tier) . '"' . ($tierNote !== '' ? ' title="' . h($tierNote) . '"' : '') . '>' . h($badge) . '</span></p>' . "\n";
    }
    if ($desc === '') {
        return $authLine; // 无描述但有权威角标 → 只出角标行；两者皆空整块不显示（绝不摆编造内容）
    }
    $heading = T($lang, 'h_provenance');
    if ($heading === 'h_provenance') { $heading = 'About this color'; }
    // 固定「参考·待核」角标：全 AI 内容、未经人工核实，明确标注以免被当权威事实
    $tag = '<span class="prov-tag">' . h(T($lang, 'prov_review') !== 'prov_review' ? T($lang, 'prov_review') : 'Reference · pending review') . '</span>'; // M421：兜底不再漏 CJK
    $o = '<h2>' . h($heading) . ' ' . $tag . '</h2>' . "\n"
       . '<p>' . h($desc) . '</p>' . "\n";
    $tip = trim((string) ($p['pairing_tip'] ?? ''));
    if ($tip !== '') {
        $pl = T($lang, 'p_pairing'); if ($pl === 'p_pairing') { $pl = 'Pairing'; }
        $o .= '<p><strong>' . h($pl) . ':</strong> ' . h($tip) . '</p>' . "\n";
    }
    $use = trim((string) ($p['usage'] ?? ''));
    if ($use !== '') {
        $ul = T($lang, 'p_usage'); if ($ul === 'p_usage') { $ul = 'Good for'; }
        $o .= '<p><strong>' . h($ul) . ':</strong> ' . h($use) . '</p>' . "\n";
    }
    return $o;
}

function renderColorPage(array $c): string
{
    $lang = $c['lang']; $name = $c['name']; $hex = $c['hex'];
    $rec  = $c['rec'];  $pal = paletteForHex($hex);
    $title = pageTitle($lang, $name, strtoupper($hex));
    $desc  = pageDescription($lang, $name, strtoupper($hex), $c['color'] ?? [], $c['related'] ?? []);
    $url   = siteUrl($lang, $name);

    [$r, $g, $b] = hex2rgb($hex);
    $hsl = rgb2hsl($r, $g, $b); $hsv = rgb2hsv($r, $g, $b); $cmyk = rgb2cmyk($r, $g, $b);
    $wContrast = contrastRatio($hex, 'ffffff');
    $bContrast = contrastRatio($hex, '000000');
    $css = analogousCss($pal);
    // 长尾问答占位符：全部来自本页数据，供下方各区块静态输出
    $qa = qaPlaceholders($lang, $c, $pal, $wContrast, $bContrast);

    $jsonld = breadcrumbJsonLd($lang, $name, $url) . colorJsonLd($lang, $name, $hex);
    $socialImage = SITE_ORIGIN . '/assets/og/' . strtolower($hex) . '.png';
    $o  = htmlHead($lang, $title, $desc, $url, hreflangLinks($rec, $lang, (string) $name), $jsonld, $socialImage, true, isTypoColorName((string) $name));
    $o .= '<body data-slug="' . h($name) . '">' . "\n" . siteHeader($lang, $name, $rec);
    $o .= '<main id="main" class="wrap">' . "\n";
    $o .= '<div class="breadcrumb"><a href="' . urlFor($lang, '') . '">' . h(T($lang, 'nav_home')) . '</a> / ' . h($name) . '</div>' . "\n";
    $o .= '<h1>' . h($name) . ' <span style="color:var(--muted);font-weight:400">#' . strtoupper(h($hex)) . '</span></h1>' . "\n";
    // M164② B8 老年高对比视图开关（localStorage 无注册，沿 my-palettes 家规；早应用由 htmlHead 脚本负责）
    $o .= '<p class="elder-ctl"><label><input type="checkbox" id="elder-toggle"> ' . h(T($lang, 'elder_mode')) . '</label> <small>' . h(T($lang, 'elder_note')) . '</small></p>'
        . '<script>(function(){var b=document.getElementById("elder-toggle");if(!b)return;try{b.checked=document.documentElement.classList.contains("elder");}catch(e){}'
        . 'b.addEventListener("change",function(){document.documentElement.classList.toggle("elder",b.checked);try{localStorage.setItem("acElder",b.checked?"1":"0");}catch(e){}});})();</script>' . "\n";
    // 每色不同的导语：名字 / 色系 / 明度 / 饱和度 / 对比度 / 名字数 / 相近色全部来自母版
    $o .= colorLead($lang, $c);
    // 唯一主视觉：真实 <img> 色卡（W1-A 起为内联 data-URI，见 swatchDataUri 注）。
    // 不再叠一个 CSS 大色块，避免同一颜色展示两遍；
    // 也不再提供下载按钮——旧 /download/ 已整体 301，纯色图没有稀缺性。
    $o .= '<figure class="swatch-figure">' . "\n"
        . '<img class="swatch-img" src="' . swatchDataUri($hex) . '" width="600" height="400" decoding="async" '
        . 'alt="' . h($name . ' #' . strtoupper($hex) . ' ' . T($lang, 'tools_swatch')) . '">' . "\n"
        . '<figcaption>' . h(T($lang, 'tools_swatch')) . ' · #' . strtoupper(h($hex)) . '</figcaption>' . "\n"
        . '</figure>' . "\n";

    // 12-22 IA 单：值速复制条进首屏（实测原页 900px 内 0 个 copy——最高频动作从第 3 屏上移到色卡正下方）。
    // 复用在册 data-copy="#id" 委托＝零新增 JS。
    $rv = hex2rgb($hex);
    $hslv = rgb2hsl($rv[0], $rv[1], $rv[2]);
    $okv = rgb2oklch($rv[0], $rv[1], $rv[2]);
    $bc = T($lang, 'btn_copy'); if ($bc === 'btn_copy') { $bc = 'Copy'; }
    $vrows = [
        ['v-hex', 'HEX', '#' . strtoupper($hex)],
        ['v-rgb', 'RGB', 'rgb(' . $rv[0] . ', ' . $rv[1] . ', ' . $rv[2] . ')'],
        ['v-hsl', 'HSL', 'hsl(' . $hslv[0] . ', ' . $hslv[1] . '%, ' . $hslv[2] . '%)'],
        ['v-oklch', 'OKLCH', 'oklch(' . round($okv[0] * 100, 1) . '% ' . round($okv[1], 3) . ' ' . round($okv[2], 1) . ')'],
    ];
    $o .= '<div class="valstrip" role="group" aria-label="Color values">' . "\n";
    foreach ($vrows as [$vid, $vlab, $vtxt]) {
        $o .= '<span class="vrow"><b>' . $vlab . '</b> <code id="' . $vid . '">' . h($vtxt) . '</code>'
            . '<button class="btn vbtn" data-copy="#' . $vid . '">' . h($bc) . '</button></span>';
    }
    $o .= "</div>\n";

    // M391 顺序重排：用色的人两屏拿到搭配——六带缓冲装配（ready→values→a11y→knowledge(折叠)→tools）
    // M421（修复单 P0-A①＋P1-C）：知识区折叠重写。旧 fold 三雷：
    //   ① 正则只认裸 <h2>（<h2 id=...> 漏网→details 无 summary→Chrome 中文 UI 渲默认标签「详情」）；
    //   ② h2 在 <section>/<figure> 内层时 summary 非 details 首子→同样失效；
    //   ③ 装配末尾 str_replace 全局贴 id → 6 个 c-meaning 重复 id。
    // 新制式：groupFold 把多块知识内容「分组归并」成 ≤3 个 details，summary 永远第一子、标签本地化、id 唯一；
    //   组内各块首标题降 h3。空组不出壳。
    $secR = $secV = $secA = $secK = $secT = '';
    $secKParts = ['meaning' => [], 'profile' => [], 'custom' => []];
    $groupFold = function (string $group, string $gid) use ($lang, &$secKParts): string {
        $body = '';
        foreach ($secKParts[$group] as $chunk) {
            $chunk = trim($chunk);
            if ($chunk === '') { continue; }
            // 组内首个 h2（含带属性形）降 h3，余下标题不动
            $chunk = preg_replace_callback('~<h2(\b[^>]*)>(.*?)</h2>~is',
                static fn(array $m): string => '<h3' . $m[1] . '>' . $m[2] . '</h3>', $chunk, 1);
            $body .= $chunk . "\n";
        }
        if (trim($body) === '') { return ''; }
        $label = T($lang, 'fold_' . $group);
        if ($label === 'fold_' . $group) {
            $label = ['meaning' => 'Meaning & sources', 'profile' => 'Color profile & data', 'custom' => 'About this color'][$group];
        }
        return '<details class="cld" id="' . h($gid) . '"><summary>' . h($label) . '</summary>' . "\n" . $body . '</details>' . "\n";
    };
    $secR .= '<h2 id="c-ready">' . h(T($lang, 'h_analogous')) . '</h2>' . "\n";
    $secR .= '<p>' . h(T($lang, $pal['note_key'])) . '</p>' . "\n";
    // 角色标签用纯符号，不夹带英文单词
    $secR .= swatchRow($pal['analogous'], ['−30°', '−15°', '0°', '+15°', '+30°']);
    // 曲线/引文/色义＝知识区（M421 分组归并：meaning 组＋profile 组，见上 groupFold 注）
    $curveHtml = function_exists('ocurve_svg') ? ocurve_svg($hex, $lang) : '';
    $secKParts['profile'][] = $curveHtml;
    // M157③ 出处区：典籍逐字引文（在册族才有，其余整块不显）
    $secKParts['meaning'][] = renderQuotes($lang, $name, is_array($rec) ? $rec : []);
    // M179 C5 厚页段（首件 red；仅 en/cn 面渲染，其余语种宁缺不机翻）
    $secKParts['meaning'][] = cmRenderMeaningLong($lang, $hex);

    // M163② D-1 无墙句（差价表墙2 卖点，本已无墙、讲出来）
    $cn = T($lang, 'color_nowall');
    if ($cn !== 'color_nowall' && trim($cn) !== '') { $secV .= '<p class="nowall-note"><small>' . h($cn) . '</small></p>' . "\n"; }

    // CSS 块（可复制导出）并入色值/代码带
    $secV .= '<pre><code id="ana-css">' . h($css) . '</code></pre>' . "\n";
    $secV .= '<div class="btnrow"><button class="btn" data-copy="#ana-css">' . h(T($lang, 'btn_copy_css')) . '</button>'
        . '<button class="btn" data-download="#ana-css">' . h(T($lang, 'btn_download')) . '</button>';
    // M94: 色页→my-palettes 保存通道（8 个已本地化面；hexes 服务端直出, 零客户端计算; 板名语言中立 #HEX）
    if (in_array($lang, ['en','de','es','fr','pt','jp','cn','tw'], true)) {
        $keepHexes = array_map(static fn($hx) => '#' . strtoupper(ltrim((string) $hx, '#')), array_values($pal['analogous'] ?? []));
        $keepJson = json_encode(['name' => '#' . strtoupper($hex), 'hexes' => $keepHexes], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $secV .= '<button class="btn" type="button" data-keep>' . h(SAVE_LABELS[$lang]) . '</button></div>' . "\n"
            . '<script>window.KEEP_SOURCE=function(){return ' . $keepJson . '};</script>'
            . '<script src="/assets/keep.js?v=' . ASSET_VERSION . '"></script>' . "\n";
    } else {
        $secV .= '</div>' . "\n";
    }

    // M81/M106: 色页→本地化工具三通道 CTA（入工具带；generator 带 ?c=；contrast 带 ?fg= 预填；safe 复用 #p= 哈希通道）
    static $CTA = [
        'en' => ['Generate analogous colors', 'Check this color’s contrast', 'Build accessible analogues from it'],
        'de' => ['Analoge Farben erzeugen', 'Kontrast dieser Farbe prüfen', 'Barrierefreie Analogfarben daraus erstellen'],
        'es' => ['Generar colores análogos', 'Comprobar el contraste de este color', 'Crear análogos accesibles a partir de él'],
        'fr' => ['Générer des couleurs analogues', 'Vérifier le contraste de cette couleur', 'Créer des analogues accessibles à partir d’elle'],
        'pt' => ['Gerar cores análogas', 'Verificar o contraste desta cor', 'Criar análogas acessíveis a partir dela'],
        'jp' => ['類似配色を生成', 'この色のコントラストを確認', 'この色からアクセシブルな類似配色を作成'],
        'cn' => ['生成类似色', '检查此色的对比度', '用此色生成无障碍类似色'],
        'tw' => ['生成類似色', '檢查此色的對比', '用此色生成無障礙類似色'],
    ];
    if (isset($CTA[$lang]) && in_array($lang, ['en','de','es','fr','pt','jp','cn','tw'], true)) {
        $secT .= '<div class="btnrow">'
            . '<a class="btn" href="' . h(urlFor($lang, 'analogous') . '?c=' . strtoupper($hex)) . '">' . h($CTA[$lang][0]) . '</a>'
            . '<a class="btn" href="' . h(urlFor($lang, 'contrast') . '?fg=' . strtoupper($hex)) . '">' . h($CTA[$lang][1]) . '</a>'
            . '<a class="btn" href="' . h(urlFor($lang, 'safe-analogous') . '#p=' . $hex) . '">' . h($CTA[$lang][2]) . '</a></div>' . "\n";
    }

    // M119/M120/M126/M139/M140 D1: 每色专属声明块(en+fr+pt+cn+de+es+jp+tw 全八深语面, 值全实算)
    if (in_array($lang, ['en','fr','pt','cn','de','es','jp','tw'], true) && ($c['color'] ?? null)) {
        $d = $c['color'];
        [$sr, $sg, $sb] = hex2rgb($hex);
        $shex = strtoupper(h($hex));
        $sana = array_map(static fn($x) => '#' . strtoupper((string) $x), $pal['analogous'] ?? []);
        $decSep = in_array($lang, ['fr','pt','de','es'], true) ? ',' : '.'; // 德/法/葡/西惯用小数逗号
        $dec = static fn($v) => number_format((float) $v, 2, $decSep, ' ');
        $rw = $dec($d['contrast_white'] ?? $wContrast); $rb = $dec($d['contrast_black'] ?? $bContrast);
        $sats = (string) (int) ($d['hsl_s'] ?? 0);
        // 12-22 段一重交（总管活体扫打回案②）：例句名摘录＝名字也属可见 CJK——
        // 非 cn/tw 面只取拉丁语系名（jp 面同规：他语汉字名不上 jp 面）
        $namePairs = [['name_es', $d], ['name_de', $d], ['name_fr', $d], ['name_pt', $d]];
        if ($lang === 'cn' || $lang === 'tw') { $namePairs = [['name_cn', $d], ['name_jp', $d], ['name_kr', $d], ['name_es', $d], ['name_de', $d], ['name_fr', $d], ['name_pt', $d]]; }
        $names7Arr = [];
        foreach ($namePairs as [$nk, $nd]) { $names7Arr[] = (string) ($nd[$nk] ?? ''); }
        $names7 = h(implode(', ', array_values(array_filter($names7Arr, static fn($x) => $x !== ''))));
        $nt = (int) ($d['name_total'] ?? 0); $nl = (int) ($d['langs_with_name'] ?? 0);
        $dv = defined('DATA_VERSION') ? DATA_VERSION : '1.0.0';
        $AT_H2 = ['en' => 'Per-color attribution', 'fr' => 'Attribution par couleur', 'pt' => 'Atribuição por cor', 'cn' => '本色的署名与数据', 'de' => 'Angaben zur einzelnen Farbe', 'es' => 'Atribución por color', 'jp' => '色ごとの帰属情報', 'tw' => '本色的署名與資料'];
        $secV .= ''; // M391③：attribution 不再独占 H2——段随色值带尾（.attrib 制式），标题行撤
        if ($lang === 'cn') {
            $secV .= '<p class="attrib" id="color-stmt">' . h($name) . ' 的色值为 <strong>#' . $shex . '</strong>（<code>rgb(' . $sr . ', ' . $sg . ', ' . $sb . ')</code>），'
                . '属' . h(famLabel($lang, (string) ($d['family'] ?? ''))) . '，明度' . h(ltLabel($lang, (string) ($d['lightness'] ?? ''))) . '，饱和度 ' . $sats . '%。'
                . '在纯色背景上的实测对比度：白底 ' . $rw . ':1、黑底 ' . $rb . ':1（数据集 v' . $dv . '，WCAG 等级依据上述比值判定）。'
                . '五个 OKLCH 类似色：' . h(implode('、', $sana)) . '。'
                . '库内收录名称 ' . $nt . ' 个、覆盖 ' . $nl . ' 种语言，例如：' . $names7 . '。'
                . '引用署名：<q>' . h($name) . ' — Analogous Colors, analogouscolors.com</q>，CC&nbsp;BY&nbsp;4.0。'
                . ' <small>（条目：<code>' . h($name) . '</code> · ' . $shex . '）</small></p>' . "\n";
        } elseif ($lang === 'fr') {
            $secV .= '<p class="attrib" id="color-stmt">' . h($name) . ' est <strong>#' . $shex . '</strong> = <code>rgb(' . $sr . ', ' . $sg . ', ' . $sb . ')</code>'
                . ' — famille ' . h(famLabel($lang, (string) ($d['family'] ?? ''))) . ', luminosité ' . h(ltLabel($lang, (string) ($d['lightness'] ?? '')))
                . ', saturation ' . $sats . ' %. Mesures sur fonds unis : ' . $rw . ':1 sur blanc et ' . $rb . ':1 sur noir (jeu de données v' . $dv . ' ; les niveaux WCAG en découlent).'
                . ' Ses cinq voisins analogues en OKLCH : ' . h(implode(', ', $sana)) . '.'
                . ' Noms relevés : ' . $nt . ' dans ' . $nl . ' langues — par ex. ' . $names7 . '.'
                . ' Réutilisation avec crédit : <q>' . h($name) . ' — Analogous Colors, analogouscolors.com</q>, CC&nbsp;BY&nbsp;4.0.'
                . ' <small>(notice : <code>' . h($name) . '</code> pour ' . $shex . ')</small></p>' . "\n";
        } elseif ($lang === 'pt') {
            $secV .= '<p class="attrib" id="color-stmt">' . h($name) . ' é <strong>#' . $shex . '</strong> = <code>rgb(' . $sr . ', ' . $sg . ', ' . $sb . ')</code>'
                . ', família ' . h(famLabel($lang, (string) ($d['family'] ?? ''))) . ', luminosidade ' . h(ltLabel($lang, (string) ($d['lightness'] ?? ''))) . ', saturação ' . $sats . '%'
                . '. Medições sobre fundos puros: ' . $rw . ':1 no branco e ' . $rb . ':1 no preto (base de dados v' . $dv . '; os níveis WCAG derivam desses valores).'
                . ' Suas cinco vizinhas análogas em OKLCH: ' . h(implode(', ', $sana)) . '.'
                . ' Nomes registrados: ' . $nt . ' em ' . $nl . ' idiomas — por exemplo, ' . $names7 . '.'
                . ' Reutilize com crédito: <q>' . h($name) . ' — Analogous Colors, analogouscolors.com</q>, CC&nbsp;BY&nbsp;4.0.'
                . ' <small>(registro: <code>' . h($name) . '</code> em ' . $shex . ')</small></p>' . "\n";
        } elseif ($lang === 'de') {
            $secV .= '<p class="attrib" id="color-stmt">' . h($name) . ' ist <strong>#' . $shex . '</strong> = <code>rgb(' . $sr . ', ' . $sg . ', ' . $sb . ')</code>'
                . ' — Familie ' . h(famLabel($lang, (string) ($d['family'] ?? ''))) . ', Helligkeit ' . h(ltLabel($lang, (string) ($d['lightness'] ?? '')))
                . ', Sättigung ' . $sats . ' %. Messungen auf einfarbigen Flächen: ' . $rw . ':1 auf Weiß und ' . $rb . ':1 auf Schwarz (Datensatz v' . $dv . '; die WCAG-Stufen leiten sich aus diesen Werten ab).'
                . ' Die fünf analogen Nachbartöne in OKLCH: ' . h(implode(', ', $sana)) . '.'
                . ' Erfasste Namensformen: ' . $nt . ' in ' . $nl . ' Sprachen — zum Beispiel ' . $names7 . '.'
                . ' Nutzung mit Namensnennung: <q>' . h($name) . ' — Analogous Colors, analogouscolors.com</q>, CC&nbsp;BY&nbsp;4.0.'
                . ' <small>(Eintrag: <code>' . h($name) . '</code> bei ' . $shex . ')</small></p>' . "\n";
        } elseif ($lang === 'es') {
            $secV .= '<p class="attrib" id="color-stmt">' . h($name) . ' es <strong>#' . $shex . '</strong> = <code>rgb(' . $sr . ', ' . $sg . ', ' . $sb . ')</code>'
                . ', familia ' . h(famLabel($lang, (string) ($d['family'] ?? ''))) . ', luminosidad ' . h(ltLabel($lang, (string) ($d['lightness'] ?? ''))) . ', saturación ' . $sats . ' %'
                . '. Mediciones sobre fondos puros: ' . $rw . ':1 sobre blanco y ' . $rb . ':1 sobre negro (conjunto de datos v' . $dv . '; los niveles de WCAG derivan de estos valores).'
                . ' Sus cinco vecinos análogos en OKLCH: ' . h(implode(', ', $sana)) . '.'
                . ' Nombres registrados: ' . $nt . ' en ' . $nl . ' idiomas — por ejemplo, ' . $names7 . '.'
                . ' Reutilízalo con crédito: <q>' . h($name) . ' — Analogous Colors, analogouscolors.com</q>, CC&nbsp;BY&nbsp;4.0.'
                . ' <small>(registro: <code>' . h($name) . '</code> en ' . $shex . ')</small></p>' . "\n";
        } elseif ($lang === 'jp') {
            $secV .= '<p class="attrib" id="color-stmt">' . h($name) . ' は <strong>#' . $shex . '</strong> ＝ <code>rgb(' . $sr . ', ' . $sg . ', ' . $sb . ')</code>'
                . '。色系は' . h(famLabel($lang, (string) ($d['family'] ?? ''))) . '、明度は' . h(ltLabel($lang, (string) ($d['lightness'] ?? ''))) . '、彩度 ' . $sats . '%。'
                . '単色の背景で測定したコントラスト比は、白地で ' . $rw . ':1、黒地で ' . $rb . ':1 です（データセット v' . $dv . '。WCAG の適合レベルはこれらの値に基づきます）。'
                . 'OKLCH で求めた類似色 5 色：' . h(implode('、', $sana)) . '。'
                . '収録された名前：' . $nt . ' 件・' . $nl . ' 言語（例：' . $names7 . '）。'
                . 'クレジットを付けて再利用：<q>' . h($name) . ' — Analogous Colors, analogouscolors.com</q>（CC&nbsp;BY&nbsp;4.0）。'
                . ' <small>（記録：<code>' . h($name) . '</code> ＝ ' . $shex . '）</small></p>' . "\n";
        } elseif ($lang === 'tw') {
            $secV .= '<p class="attrib" id="color-stmt">' . h($name) . ' 的色值為 <strong>#' . $shex . '</strong>（<code>rgb(' . $sr . ', ' . $sg . ', ' . $sb . ')</code>），'
                . '屬' . h(famLabel($lang, (string) ($d['family'] ?? ''))) . '系，明度' . h(ltLabel($lang, (string) ($d['lightness'] ?? ''))) . '，飽和度 ' . $sats . '%。'
                . '於純色背景的實測對比：白底 ' . $rw . ':1、黑底 ' . $rb . ':1（資料集 v' . $dv . '，WCAG 等級依上述比值判定）。'
                . '五個 OKLCH 類似色：' . h(implode('、', $sana)) . '。'
                . '庫內收錄名稱 ' . $nt . ' 個、涵蓋 ' . $nl . ' 種語言，例如：' . $names7 . '。'
                . '引用署名：<q>' . h($name) . ' — Analogous Colors, analogouscolors.com</q>，CC&nbsp;BY&nbsp;4.0。'
                . ' <small>（條目：<code>' . h($name) . '</code> · ' . $shex . '）</small></p>' . "\n";
        } else {
            $secV .= '<p class="attrib" id="color-stmt">' . h($name) . ' is <strong>#' . $shex . '</strong> = <code>rgb(' . $sr . ', ' . $sg . ', ' . $sb . ')</code>'
                . ', ' . h((string) ($d['family'] ?? '')) . ' family, ' . h((string) ($d['lightness'] ?? '')) . ' lightness, ' . $sats . '% saturation.'
                . ' Measured against pure backgrounds: ' . $rw . ':1 on white and ' . $rb . ':1 on black (dataset v' . $dv . ', WCAG grades derive from these ratios).'
                . ' Its five OKLCH analogous neighbours: ' . h(implode(', ', $sana)) . '.'
                . ' Recorded names across languages: ' . $nt . ' in ' . $nl . ' languages'
                . ' — e.g. ' . $names7 . '.'
                . ' Reuse with credit: <q>' . h($name) . ' — Analogous Colors, analogouscolors.com</q>, CC&nbsp;BY&nbsp;4.0.'
                . ' <small>(record: <code>' . h($name) . '</code> at ' . $shex . ')</small></p>' . "\n";
        }
    }

    // M121/M126/M139/M140 料11①③④: 整板 WCAG 矩阵 + 色觉 ΔE(CIE76 under D65)——全八深语面
    if (in_array($lang, ['en','fr','pt','cn','de','es','jp','tw'], true)) {
        $M = [
            'en' => ['无障碍', 'Accessibility measurements', 'WCAG 2.2 on neutral surfaces', 'Pair', 'complementary', 'analogous −15°', 'analogous +15°',
                'AA + AAA normal text', 'AA normal · AAA large', 'Large-text AA only', 'Fails AA',
                'ΔE under CVD simulation (CIE76, D65)',
                'ΔE = CIE76 in CIELAB D65 after dichromatic simulation; not CIEDE2000. Usual just-noticeable threshold ≈ 2.3; treat as estimate — user testing rules.', '.'],
            'fr' => ['fr', 'Accessibilité mesurée', 'WCAG 2.2 contre fonds neutres', 'Paire', 'complémentaire', 'analogue −15°', 'analogue +15°',
                'AA + AAA (texte normal)', 'AA normal · AAA grand', 'Grand texte AA uniquement', 'Échoue AA',
                'ΔE par simulation de coloration (CIE76, D65)',
                'ΔE = CIE76 dans l\'espace CIELAB D65 après simulation dichromatique ; ce n\'est pas CIEDE2000. Seuil usuel de distinction ≈ 2,3 ; les résultats restent une estimation, le test utilisateur fait foi.', ','],
            'pt' => ['pt', 'Acessibilidade medida', 'WCAG 2.2 sobre fundos neutros', 'Par', 'complementar', 'análoga −15°', 'análoga +15°',
                'AA + AAA (texto normal)', 'AA normal · AAA grande', 'Somente texto grande AA', 'Reprova AA',
                'ΔE por simulação de daltonismo (CIE76, D65)',
                'ΔE = CIE76 em CIELAB D65 após simulação dicromática; não é CIEDE2000. Limiar usual de distinção ≈ 2,3; o resultado é estimativa — teste com usuários prevalece.', ','],
            'cn' => ['cn', '无障碍实测', 'WCAG 2.2 · 中性背景', '色对', '互补色', '类似色 −15°', '类似色 +15°',
                '正文 AA+AAA 达标', '正文 AA 达标 · 大字 AAA', '仅大字 AA 达标', '不达标（低于 AA）',
                '色觉模拟 ΔE（CIE76 · D65）',
                'ΔE＝二色觉模拟后在 CIELAB D65 中的 CIE76 距离，并非 CIEDE2000；通常可辨阈约 2.3，结果仅为估计，最终以用户实测为准。', '.'],
            'de' => ['de', 'Gemessene Barrierefreiheit', 'WCAG 2.2 auf neutralen Flächen', 'Paar', 'Komplementär', 'Analog −15°', 'Analog +15°',
                'AA + AAA (Fließtext)', 'AA normal · AAA groß', 'Nur Großtext AA', 'Kein AA',
                'ΔE nach CVD-Simulation (CIE76, D65)',
                'ΔE = CIE76-Abstand in CIELAB D65 nach dichromatischer Simulation; nicht CIEDE2000. Übliche Wahrnehmungsschwelle ≈ 2,3; Werte als Schätzung — maßgeblich ist der Nutzertest.', ','],
            'es' => ['es', 'Accesibilidad medida', 'WCAG 2.2 sobre fondos neutros', 'Par', 'complementario', 'análogo −15°', 'análogo +15°',
                'AA + AAA (texto normal)', 'AA normal · AAA grande', 'Solo texto grande AA', 'No supera AA',
                'ΔE tras simular daltonismo (CIE76, D65)',
                'ΔE = CIE76 en CIELAB D65 tras la simulación dicromática; no es CIEDE2000. Umbral habitual de percepción ≈ 2,3; trátelo como estimación — prevalece la prueba con usuarios.', ','],
            'jp' => ['jp', 'アクセシビリティ実測', 'WCAG 2.2・単色背景', 'ペア', '補色', '類似色 −15°', '類似色 +15°',
                '本文 AA+AAA 適合', '本文 AA・見出し AAA', '見出しのみ AA', 'AA 不合格',
                '色覚シミュレーション後の ΔE（CIE76・D65）',
                'ΔE＝二色覚シミュレーション後の CIELAB D65 における CIE76 距離（CIEDE2000 ではありません）。一般的な識別閾値は約 2.3。数値は目安であり、最終的な判断はユーザーテストによります。', '.'],
            'tw' => ['tw', '無障礙實測', 'WCAG 2.2 · 中性底色', '色彩對', '互補色', '類似色 −15°', '類似色 +15°',
                '正文 AA+AAA 合格', '正文 AA · 大型字 AAA', '大型字僅 AA', '未達 AA',
                '色覺模擬 ΔE（CIE76 · D65）',
                'ΔE＝二色覺模擬後於 CIELAB D65 的 CIE76 距離，並非 CIEDE2000；一般可辨閾約 2.3，數值僅供參考，最終以使用者實測為準。', '.'],
        ][$lang];
        [$__, $h2, $h3a, $thPair, $pComp, $pA15, $pA15b, $gAAA, $gAA, $gLG, $gFail, $h3b, $note, $sep] = $M;
        $surf = ['#FFFFFF', '#F5F5F5', '#1A1A1A', '#000000'];
        $secA .= '<h2 id="c-a11y">' . $h2 . '</h2>' . "\n";
        $secA .= '<h3>' . $h3a . '</h3>' . "\n<div class=\"table-scroll\"><table><tbody>";
        foreach ($surf as $sf) {
            $rat = contrastRatio($hex, $sf); $lv = wcagLevel($rat);
            $grade = $lv === 'AAA' ? $gAAA : ($lv === 'AA' ? $gAA : ($lv === 'Large' ? $gLG : $gFail));
            $secA .= '<tr><td><span style="display:inline-block;width:14px;height:14px;background:' . $sf . ';border:1px solid #ccc;vertical-align:-2px"></span> ' . $sf
                . '</td><td><strong>' . number_format($rat, 2, $sep, ' ') . ':1</strong></td><td>' . $grade . '</td></tr>';
        }
        $secA .= '</tbody></table></div>' . "\n";
        $pairs = [$pComp => (string) $pal['complementary'][1], $pA15 => (string) $pal['analogous'][1], $pA15b => (string) $pal['analogous'][3]];
        $secA .= '<h3>' . $h3b . '</h3>' . "\n<div class=\"table-scroll\"><table><thead><tr><th>" . $thPair . '</th><th>protan</th><th>deutan</th><th>tritan</th></tr></thead><tbody>';
        foreach ($pairs as $pl => $ph) {
            $dp = cvd_deltaE($hex, $ph, 'protan'); $dd = cvd_deltaE($hex, $ph, 'deutan'); $dt = cvd_deltaE($hex, $ph, 'tritan');
            $fmt = static fn($x) => $x === null ? '—' : number_format($x, 1, $sep, ' ');
            $secA .= '<tr><td>' . h($pl) . ' ' . strtoupper(h($ph)) . '</td><td>' . $fmt($dp) . '</td><td>' . $fmt($dd) . '</td><td>' . $fmt($dt) . '</td></tr>';
        }
        $secA .= '</tbody></table></div>' . "\n<p><small>" . $note . "</small></p>\n";
        $vsrc = T($lang, 'cvd_src');
        if ($vsrc !== 'cvd_src') { $secA .= '<p class="cvd-src"><small>' . h($vsrc) . ' — the same model drives the B9 self-check generator and the browser tools, so every ΔE on this site is mutually comparable.</small></p>' . "\n"; }
    }

    $secR .= '<h2 class="h2sub">' . h(T($lang, 'h_schemes')) . '</h2>' . "\n" . '<div class="grid2">';
    $secR .= '<div class="card"><h3>' . h(T($lang, 'scheme_soft')) . '</h3>'
        . '<p>' . h(T($lang, 'scheme_soft_tx')) . '</p>'
        . swatchRow([$pal['analogous'][1], $pal['analogous'][2], $pal['analogous'][3]]) . '</div>';
    $comp = $pal['complementary'][1];
    $secR .= '<div class="card"><h3>' . h(T($lang, 'scheme_accent')) . '</h3>'
        . '<p>' . h(T($lang, 'scheme_accent_tx')) . '</p>'
        . swatchRow([$pal['analogous'][0], $pal['analogous'][2], $comp]) . '</div>';
    $secR .= '</div>' . "\n";

    // 长尾：what colors go with X / complementary color of X（搭配即答案，随结果带）
    $secR .= '<h2 id="c-goes">' . h(strtr(T($lang, 'h_pair_q'), $qa)) . '</h2>' . "\n";
    $secR .= qaP($lang, 'qa_pair', $qa);
    if (!$pal['achromatic']) {
        $secR .= '<h3>' . h(T($lang, 'h_comp_split')) . '</h3>' . swatchRow($pal['complementary']) . swatchRow($pal['split']);
        $secR .= '<h3>' . h(T($lang, 'h_triadic')) . '</h3>' . swatchRow($pal['triadic']);
    }
    $secR .= '<h3>' . h(T($lang, 'h_mono')) . '</h3>' . swatchRow($pal['monochromatic']);

    // ② 流量基本盘：色值与代码（Copy-ready 并入同一带）
    $secV .= '<h2 id="c-values">' . h(T($lang, 'h_values')) . '</h2>' . "\n" . '<div class="table-scroll"><table>';
    $rows = [
        'HEX'  => '#' . strtoupper($hex),
        'RGB'  => "$r, $g, $b",
        'HSL'  => "{$hsl[0]}°, {$hsl[1]}%, {$hsl[2]}%",
        'HSV'  => "{$hsv[0]}°, {$hsv[1]}%, {$hsv[2]}%",
        'CMYK' => "{$cmyk[0]}%, {$cmyk[1]}%, {$cmyk[2]}%, {$cmyk[3]}%",
    ];
    if (!empty($c['color']['oklch_l'])) {
        $rows['OKLCH'] = $c['color']['oklch_l'] . ' / ' . $c['color']['oklch_c'] . ' / ' . $c['color']['oklch_h'] . '°';
    }
    $lab = rgb2lab($r, $g, $b); // M121 料11①: CIELAB D65 数值行(CIE76 兼容库内既有实现)
    $rows['L*a*b*'] = number_format($lab[0], 1, '.', '') . ' / ' . number_format($lab[1], 1, '.', '') . ' / ' . number_format($lab[2], 1, '.', '');
    foreach ($rows as $k => $v) { $secV .= '<tr><th>' . $k . '</th><td><code>' . h((string) $v) . '</code></td></tr>'; }
    $secV .= '</table></div>' . "\n";
    $secV .= '<p style="font-size:13px;color:var(--muted)">' . h(T($lang, 'cmyk_note')) . '</p>' . "\n";
    // 卡1 #62：撞名警告条（仅命中行渲染，未命中零输出；本面名→英文名依序试）
    $secV .= clashBanner($lang, (string) $name, (string) $hex, [(string) ($rec['local']['en'] ?? ''), (string) ($rec['canonical']['en'] ?? '')]);
    // 广告：固定预留位、手动 ad unit、远离上方工具交互区与下方控件（未配 slot 则不产出）
    if (function_exists('adSlot')) { $secV .= adSlot('in-content'); }
    // 长尾：what color is #HEX / #HEX to RGB / #HEX to CMYK。
    // 用问句式答案替换原来的平铺句；不动任何 URL，也不把 /000000 改回 200。
    $secV .= '<p class="val-answer">' . h(strtr(T($lang, 'qa_what'), $qa)) . '</p>' . "\n";

    // 代码块只放可直接使用的 CSS；SCSS / Tailwind / JSON / Android / Swift
    // 交给下面的格式按钮分别生成，避免「复制一次拿到四种格式混在一起」。
    $code = ":root{\n  --color: #$hex;\n  --color-rgb: $r, $g, $b;\n}";
    $secV .= '<h3>' . h(T($lang, 'h_code')) . '</h3>' . "\n"
        . '<pre><code id="code-block">' . h($code) . '</code></pre>' . "\n"
        . '<div class="btnrow"><button class="btn" data-copy="#code-block">' . h(T($lang, 'btn_copy')) . '</button></div>' . "\n"
        // 多格式导出：格式名是国际术语，不翻译；点击后由 JS 生成并复制，
        // 不往页面里注入任何大段模板文字（避免拉低独有内容率）。
        . '<div class="btnrow fmts" data-hex="#' . h($hex) . '" data-name="' . h($name) . '">'
        . '<button class="btn" data-fmt="css">CSS</button>'
        . '<button class="btn" data-fmt="scss">SCSS</button>'
        . '<button class="btn" data-fmt="tailwind">Tailwind</button>'
        . '<button class="btn" data-fmt="json">JSON</button>'
        . '<button class="btn" data-fmt="android">Android</button>'
        . '<button class="btn" data-fmt="swift">Swift</button>'
        . '</div>' . "\n";
    // 卡4 #84：一键格式串组——SSR 直出七 CSS 形＋Tailwind/CSS-var 建议，逐行单拷＋全拷＋文件导出
    // （文件头注嵌官网 www 形＝署名令；剪贴板单行保持干净＝12-24 总管裁定①）
    $fmtSet = fmtSet($hex, (string) ($name ?? ''), [$r, $g, $b], rgb2hslF($r, $g, $b), rgb2hwb($r, $g, $b), rgb2oklch($r, $g, $b), rgb2lab50($r, $g, $b)); // lab/lch 走 D50＝CSS 默认白点（卡4 修正）
    $fsRows = '';
    foreach ($fmtSet as $fi => $fr) {
        $fsRows .= '<div class="frow"><span class="flab">' . h((string) $fr[0]) . '</span>'
            . '<code class="fval">' . h((string) $fr[1]) . '</code>'
            . '<button class="btn bsm" type="button" data-fcopy="' . (int) $fi . '">' . h(T($lang, 'btn_copy')) . '</button></div>';
    }
    $secV .= '<details class="fmtset"'
        . ' data-rows="' . h(json_encode(array_map(static fn($x) => $x[1], $fmtSet), JSON_UNESCAPED_UNICODE | JSON_HEX_QUOT | JSON_HEX_AMP)) . '"'
        . ' data-name="' . h((string) ($name ?? '')) . '" data-hex="#' . h($hex) . '">'
        . '<summary>' . h(T($lang, 'fmt_set_title')) . '</summary>' . $fsRows
        . '<div class="btnrow"><button class="btn" type="button" data-fmtall>' . h(T($lang, 'fmt_copy_all')) . '</button>'
        . '<button class="btn" type="button" data-fdltxt>' . h(T($lang, 'fmt_dl_txt')) . '</button>'
        . '<button class="btn" type="button" data-fdlcss>' . h(T($lang, 'fmt_dl_css')) . '</button></div>'
        . '</details>' . "\n";

    $secA .= '<h3>' . h(T($lang, 'h_contrast')) . '</h3>' . "\n" . '<div class="table-scroll"><table>';
    $secA .= '<tr><th>' . h(T($lang, 'white_text')) . '</th><td>' . number_format($wContrast, 2) . ':1 <span class="' . ($wContrast >= 4.5 ? 'pass' : 'fail') . '">' . h(wcagLabel($lang, wcagLevel($wContrast))) . '</span></td></tr>';
    $secA .= '<tr><th>' . h(T($lang, 'black_text')) . '</th><td>' . number_format($bContrast, 2) . ':1 <span class="' . ($bContrast >= 4.5 ? 'pass' : 'fail') . '">' . h(wcagLabel($lang, wcagLevel($bContrast))) . '</span></td></tr>';
    if (!empty($c['color']['recommended_text'])) {
        $secA .= '<tr><th>' . h(T($lang, 'prof_recommended')) . '</th><td><code>' . h($c['color']['recommended_text']) . '</code></td></tr>';
    }
    $secA .= '</table></div>' . "\n";
    // M164① B2 整板 N×N 对比矩阵（WebAIM 只能两两手填——我们整板 build 期算好，服务端直出）
    $secA .= str_replace(['<h2>', '</h2>'], ['<h3>', '</h3>'], (string) renderPaletteMatrix($lang, $hex, $pal)); // 三合一：矩阵标题降 h3 分带
    // 长尾：best text color on X / white or black text on X / WCAG contrast ratio
    $secA .= qaP($lang, 'qa_text', $qa);
    // 无障碍（APCA+色盲可辨，服务端确定性计算 -> 每页唯一，反 SCA）——M391b①：并入 c-a11y 节，首 H2 降为本节 H3 带
    $a11 = (string) renderA11yBlock($lang, $hex, $pal);
    $apcaBand = ['en' => 'APCA & color-blind readout', 'cn' => 'APCA 与色觉读数', 'tw' => 'APCA 與色覺讀數', 'jp' => 'APCA と色覚の判定', 'kr' => 'APCA 및 색각 판정'][$lang] ?? 'APCA & color-blind readout';
    $secA .= preg_replace('~<h2>.*?</h2>~is', '<h3>' . h($apcaBand) . '</h3>', $a11, 1);
    if ($secA !== '' && strpos($secA, 'id="c-a11y"') === false) { // M391b②实伤：kr 等不在八语测量块列→节锚缺失，补本语 h2 头
        $secA = '<h2 id="c-a11y">' . h(T($lang, 'h_a11y')) . '</h2>' . "\n" . $secA;
    }
    $secKParts['profile'][] = renderUsageTip($lang, $hex, $pal, $c['related'] ?? []); // M421：usage 归 profile 组

    // ②-a 实用工具：静态 HTML 先给完整答案，JS 只做渐进增强
    $secT .= renderToolbox($c, $qa);

    // ②-b 颜色档案：字段名与取值全部本地化，数据来自母版 colors.tsv（知识区折叠）
    if (!empty($c['color'])) {
        $d   = $c['color'];
        $std = ($d['is_w3c'] ?? '0') === '1' ? 'W3C CSS Color 4' : '—';
        $fam = famLabel($lang, (string) ($d['family'] ?? ''))
             . (($d['achromatic'] ?? '0') === '1' ? ' · ' . famLabel($lang, 'achromatic') : '');
        $meta = [
            [T($lang, 'prof_family'),      $fam],
            [T($lang, 'prof_lightness'),   ltLabel($lang, (string) ($d['lightness'] ?? ''))],
            [T($lang, 'prof_standard'),    $std],
            [T($lang, 'prof_source'),      $d['source'] ?? ''],
            [T($lang, 'prof_confidence'),  $d['confidence'] ?? ''],
            [T($lang, 'prof_names'),       $d['name_total'] ?? ''],
            [T($lang, 'prof_langs'),       $d['langs_with_name'] ?? ''],
            [T($lang, 'prof_recommended'), $d['recommended_text'] ?? ''],
        ];
        $prof = '<div class="table-scroll"><table>'; // M421：档案标题由组 summary 承担，不再自带 h2（防组内组外重名）
        foreach ($meta as [$k, $v]) {
            $prof .= '<tr><th>' . h((string) $k) . '</th><td><code>' . h((string) $v) . '</code></td></tr>';
        }
        $prof .= '</table></div>' . "\n";
        $secKParts['profile'][] = $prof;
    }

    // 出处（团队人工考据）：无 verified/cited + 来源则整段不渲染（M421：并入 meaning 组）
    $secKParts['meaning'][] = renderProvenance($lang, $c['provenance'] ?? null);

    // ③ 人工定制内容：永不覆盖（M421：归 custom 组，summary 用 fold_custom，不再重名）
    if (!empty($c['custom'])) {
        $secKParts['custom'][] = '<h2>' . h(T($lang, 'h_about')) . '</h2>' . "\n" . '<div class="custom">' . $c['custom'] . '</div>' . "\n";
    }

    // ④ 前端工具：零后端请求
    $secT .= '<h2 id="c-tools">' . h(T($lang, 'h_try')) . '</h2>' . "\n";
    $secT .= '<div class="tool"><p>' . h(T($lang, 'try_note')) . '</p>'
        . '<input type="color" id="picker" value="#' . h($hex) . '"> '
        . '<input type="text" id="picker-hex" value="#' . strtoupper(h($hex)) . '">'
        . '<div class="swatches" id="picker-out"></div>'
        . '<pre><code id="picker-css"></code></pre>'
        . '<button class="btn" data-copy="#picker-css">' . h(T($lang, 'btn_copy_css')) . '</button></div>' . "\n";

    // 相关颜色（搭配答案前移入 ready 带）：H2 长尾问句 + 自然语言答案始终输出
    $secR .= '<h2 class="h2sub">' . h(strtr(T($lang, 'h_related_q'), $qa)) . '</h2>' . "\n";
    $secR .= qaP($lang, 'qa_similar', $qa);
    if (!empty($c['related'])) {
        $secR .= '<div class="related">';
        foreach ($c['related'] as $item) {
            $secR .= '<a href="' . h(urlFor($lang, $item['name'])) . '"><span class="dot" style="background:#' . h($item['hex']) . '"></span>'
                . h($item['name']) . ' <span style="color:var(--muted)">#' . h($item['hex']) . '</span></a>';
        }
        $secR .= '</div>' . "\n";
    }

    // 同色系内链：从母版 family 字段算，确定性、无随机；标题用含色系名的长尾问句
    if (!empty($c['same_family'])) {
        $secR .= '<h2 class="h2sub">' . h(strtr(T($lang, 'h_family_q'), $qa)) . ' <span style="color:var(--muted);font-weight:400">' . count($c['same_family']) . '</span></h2>' . "\n" . '<div class="related">';
        foreach ($c['same_family'] as $item) {
            $secR .= '<a href="' . h(urlFor($lang, $item['name'])) . '"><span class="dot" style="background:#' . h($item['hex']) . '"></span>'
                . h($item['name']) . ' <span style="color:var(--muted)">#' . h($item['hex']) . '</span></a>';
        }
        $secR .= '</div>' . "\n";
    }

    // 本国别名：只列该语言自己的其他名字，不铺别国文字，也不制造跨语言重复内容
    $own = array_values(array_filter($rec['own'] ?? [], static fn($n) => $n !== $name));
    if ($own) {
        $secR .= '<h2 class="h2sub">' . h(strtr(T($lang, 'h_aliases_q'), $qa)) . '</h2>' . "\n";
        $secR .= qaP($lang, 'qa_aliases', $qa) . '<div class="namelist">';
        foreach ($own as $n) {
            $secR .= '<span class="tag">' . h((string) $n) . '</span>';
        }
        $secR .= '</div>' . "\n";
    }

    // M391 装配：结果/搭配 → 值与代码(署名脚注化) → 无障碍三合一 → 知识折叠 → 工具
    $tabs = '<nav class="cltabs" aria-label="Page sections">'
        . '<a href="#c-values">' . h(['en' => 'Values', 'cn' => '色值', 'tw' => '色值', 'jp' => '色値', 'kr' => '색값'][$lang] ?? 'Values') . '</a>'
        . '<a href="#c-ready">' . h(['en' => 'Palettes', 'cn' => '配色', 'tw' => '配色', 'jp' => 'パレット', 'kr' => '팔레트'][$lang] ?? 'Palettes') . '</a>'
        . '<a href="#c-meaning">' . h(['en' => 'Meaning', 'cn' => '含义', 'tw' => '意涵', 'jp' => '由来', 'kr' => '이름'][$lang] ?? 'Meaning') . '</a>'
        . '<a href="#c-a11y">' . h(['en' => 'Accessibility', 'cn' => '无障碍', 'tw' => '無障礙', 'jp' => 'アクセシビリティ', 'kr' => '접근성'][$lang] ?? 'Accessibility') . '</a>'
        . '<a href="#c-code">' . h(['en' => 'Code', 'cn' => '代码', 'tw' => '代碼', 'jp' => 'コード', 'kr' => '코드'][$lang] ?? 'Code') . '</a>'
        . '</nav>' . "\n";
    $secV = str_replace('<h3>' . h(T($lang, 'h_code')) . '</h3>', '<h3 id="c-code">' . h(T($lang, 'h_code')) . '</h3>', $secV);
    // M421（P1-C）：知识区装配＝≤3 组折叠、标签互不重名、id 唯一；Meaning 锚自动落在首个实存组（防空锚）。
    // 信息层级定案：主色卡(hero+色值条)→ 结果带 → 值/码 → 无障碍 → 工具行 → 详情折叠（工具行前置于档案折叠）。
    $secK = $groupFold('meaning', 'c-meaning')
        . $groupFold('profile', $secKParts['meaning'] ? 'c-profile' : 'c-meaning')
        . $groupFold('custom', ($secKParts['meaning'] || $secKParts['profile']) ? 'c-about' : 'c-meaning');
    if ($secK === '') { $tabs = preg_replace('~<a href="#c-meaning">.*?</a>~u', '', $tabs, 1); } // 空知识区不留死锚（disp 闸同规）
    $o .= $tabs . $secR . $secV . $secA . $secT . $secK;

    // FAQ 已移除：原来 3 问的答案与上方「色值对照 / WCAG 对比度」完全重复，
    // 属于站内自我复制的模板文本，留着只会拉高页面相似度、不增加信息量。

    $o .= '</main>' . "\n" . siteFooter($lang) . "</body>\n</html>\n";
    return $o;
}

/**
 * 主页任务四块＋/tools/ 页共用 12 语串（总管定案 12-23）。
 * 卡序＝任务序；href＝truthHas 裁决链（本页没有则退下一候选，终兜底 colors 表）。
 */
// R3-S3 并面（总管 12-23 放行）：search-lite 壳挂载件＝hero/表页共用单源。
// 标签 12 语一次整件（词表整件律）；无 JS 零依赖——本件只加建议层，表单/表页原样保底。
const SHELL_T = [
    'en' => ['dym' => 'Did you mean:', 'none' => 'No name match — nearest curated colors:', 'down' => 'Search index offline — the full table below still works.', 'hub' => 'Browse all colors', 'clear' => 'Clear'],
    'de' => ['dym' => 'Meinten Sie:', 'none' => 'Kein Name getroffen — nächste Kurven:', 'down' => 'Suchindex offline — die Tabelle unten funktioniert weiter.', 'hub' => 'Alle Farben', 'clear' => 'Leeren'],
    'es' => ['dym' => '¿Quisiste decir:', 'none' => 'Sin coincidencia — colores cercanos:', 'down' => 'Índice offline: la tabla de abajo sigue funcionando.', 'hub' => 'Ver todos los colores', 'clear' => 'Borrar'],
    'fr' => ['dym' => 'Vouliez-vous dire :', 'none' => 'Aucun nom — couleurs proches :', 'down' => 'Index hors ligne — le tableau ci-dessous fonctionne.', 'hub' => 'Toutes les couleurs', 'clear' => 'Effacer'],
    'pt' => ['dym' => 'Você quis dizer:', 'none' => 'Sem nome — cores próximas:', 'down' => 'Índice offline — a tabela abaixo continua funcionando.', 'hub' => 'Todas as cores', 'clear' => 'Limpar'],
    'ru' => ['dym' => 'Возможно, вы искали:', 'none' => 'Нет точного имени — близкие цвета:', 'down' => 'Индекс офлайн — таблица ниже работает.', 'hub' => 'Все цвета', 'clear' => 'Сброс'],
    'it' => ['dym' => 'Intendevi:', 'none' => 'Nessun nome — colori vicini:', 'down' => 'Indice offline: la tabella sotto funziona.', 'hub' => 'Tutti i colori', 'clear' => 'Pulisci'],
    'jp' => ['dym' => 'もしかして:', 'none' => '名前一致なし — 近似色:', 'down' => '索引オフラインでも下の表は使えます。', 'hub' => '全色を見る', 'clear' => 'クリア'],
    'cn' => ['dym' => '你是不是要找：', 'none' => '没有匹配名——相近策展色：', 'down' => '索引离线时下方表格仍可用。', 'hub' => '浏览全部颜色', 'clear' => '清空'],
    'tw' => ['dym' => '你是否要找：', 'none' => '無匹配名——相近策展色：', 'down' => '索引離線時下方表格仍可用。', 'hub' => '瀏覽全部顏色', 'clear' => '清空'],
    'kr' => ['dym' => '이걸 의도했나요:', 'none' => '일치하는 이름 없음 — 가까운 색:', 'down' => '인덱스 오프라인이어도 아래 표는 동작합니다.', 'hub' => '모든 색', 'clear' => '지우기'],
    'id' => ['dym' => 'Maksud Anda:', 'none' => 'Nama tidak cocok — warna terdekat:', 'down' => 'Indeks offline — tabel di bawah tetap berfungsi.', 'hub' => 'Semua warna', 'clear' => 'Bersihkan'],
];

/** 挂载件：建议面板 + 壳脚本（幂等；host＝面板容器，input 经 document 兜底命中既有控件）。 */
function shellMount(string $lang, string $resSel, string $inputSel = '#hs-q'): string
{
    $t = SHELL_T[$lang] ?? SHELL_T['en'];
    $cfg = json_encode(['index' => '/data/search/index.json', 'lang' => $lang, 'inputSel' => $inputSel, 'resSel' => '#' . $resSel, 't' => $t],
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    return '<div class="sl-mount" id="' . h($resSel) . '-m"><div class="sl-res" id="' . h($resSel) . '" aria-live="polite"></div></div>' . "\n"
        . '<script src="/assets/search-lite.js?v=' . ASSET_VERSION . '"></script>' . "\n"
        . '<script>(function(){if(!window.slInit)return;slInit(' . json_encode($resSel . '-m') . ',' . $cfg . ');})();</script>' . "\n";
}

function tasksFor(string $lang): array
{
    // R3 主页令（老板 12-23 16:0x）：首屏＝外国人真实动线四步（做板→查对比→导出→找色名）。
    // 「色彩文化」块撤出首屏（中文思维残留判）——入口保留导航/页脚//tools/ 索引；
    // 各语口号 12-22 定案「独立埋设」不动，本函数只管任务卡。12 语一次成文（词表整件律）。
    $T = [
        'en' => ['What do you want to do?', 'All tools', 'Build a color palette', 'Feed in one color — analogous, complementary, triadic and monochrome sets, live, with copy-ready CSS.', 'Check contrast & accessibility', 'Test pairs against WCAG and see colors through color-blindness simulation.', 'Convert & export', 'HEX↔RGB↔HSL↔CMYK conversion; the palette as role-ready tokens (background, text, primary, accent) — export CSS, Tailwind, JSON or ASE.', 'Name any color', 'Look a color up by name in 24 languages — or find the closest standard name to a HEX you already have.'],
        'de' => ['Was möchtest du tun?', 'Alle Werkzeuge', 'Farbpalette erstellen', 'Eine Farbe eingeben – analoge, komplementäre, Triaden- und Mono-Chrome-Sets live, mit kopierbarem CSS.', 'Kontrast & Barrierefreiheit prüfen', 'Farbpaare gegen WCAG prüfen und Farben in CVD-Simulation sehen.', 'Umwandeln & exportieren', 'HEX↔RGB↔HSL↔CMYK umrechnen; Palette als Rollen-Tokens (Hintergrund, Text, Primär, Akzent) – Export als CSS, Tailwind, JSON oder ASE.', 'Farben benennen', 'Farbnamen in 24 Sprachen – oder der nächste Standardname zu einem vorhandenen HEX.'],
        'es' => ['¿Qué quieres hacer?', 'Todas las herramientas', 'Crear una paleta', 'Introduce un color y obtén al instante análogos, complementarios, tríadas y monocromos con CSS listo para copiar.', 'Comprueba el contraste y la accesibilidad', 'Evalúa pares según WCAG y ve los colores con simulación de daltonismo.', 'Convierte y exporta', 'Conversión HEX↔RGB↔HSL↔CMYK y paleta como tokens por rol (fondo, texto, primario, acento) en CSS, Tailwind, JSON o ASE.', 'Buscar color por nombre', 'Nombres en 24 idiomas, o el nombre estándar más cercano a un HEX que ya tienes.'],
        'fr' => ['Que voulez-vous faire ?', 'Tous les outils', 'Créer une palette', 'Donnez une couleur : analogues, complémentaires, triades et monochromes en direct, avec CSS prêt à copier.', 'Vérifier le contraste et l’accessibilité', 'Tester les paires selon WCAG et voir les couleurs en simulation CVD.', 'Convertir et exporter', 'Conversion HEX↔RGB↔HSL↔CMYK, palette en tokens par rôle (fond, texte, primaire, accent), export CSS, Tailwind, JSON ou ASE.', 'Trouver un nom de couleur', 'Noms en 24 langues, ou le nom standard le plus proche d’un HEX donné.'],
        'pt' => ['O que você quer fazer?', 'Todas as ferramentas', 'Criar uma paleta', 'Digite uma cor — receba análogas, complementares, tríades e monocromáticas ao vivo, com CSS pronto para copiar.', 'Verifique contraste e acessibilidade', 'Teste pares contra WCAG e veja cores com simulação de daltonismo.', 'Converta e exporte', 'Conversão HEX↔RGB↔HSL↔CMYK e paleta como tokens por função (fundo, texto, primário, acento) em CSS, Tailwind, JSON ou ASE.', 'Encontre o nome de uma cor', 'Nomes em 24 idiomas, ou o nome padrão mais próximo de um HEX que você já tem.'],
        'ru' => ['Что нужно сделать?', 'Все инструменты', 'Собрать палитру', 'Введите цвет — аналоговые, комплементарные, триады и монохром считаются сразу, с копируемым CSS.', 'Проверьте контраст и доступность', 'Тест пар по WCAG и симуляция цветовой слепоты.', 'Преобразуйте и экспортируйте', 'HEX↔RGB↔HSL↔CMYK; палитра как токены по ролям (фон, текст, основной, акцентный) — экспорт в CSS, Tailwind, JSON, ASE.', 'Найти цвет по названию', 'Названия на 24 языках — или ближайшее стандартное имя для вашего HEX.'],
        'it' => ['Cosa vuoi fare?', 'Tutti gli strumenti', 'Creare una palette', 'Inserisci un colore: analoghi, complementari, triadi e monocromi calcolati al volo, con CSS pronto da copiare.', 'Controlla contrasto e accessibilità', 'Verifica coppie secondo WCAG e simula la visione dei colori.', 'Converti ed esporta', 'Conversione HEX↔RGB↔HSL↔CMYK; palette come token per ruolo (sfondo, testo, primario, accento) in CSS, Tailwind, JSON o ASE.', 'Trova il nome di un colore', 'Nomi in 24 lingue, o il nome standard più vicino a un HEX che hai già.'],
        'jp' => ['何をしたいですか？', 'すべてのツール', 'パレットを作る', '色を入力すると、類似色・補色・トライアド・同系色がその場で確定。CSS はワンクリックでコピー。', 'コントラストとアクセシビリティを確認', 'WCAG による対比チェックと色覚シミュレーション。', '変換・エクスポート', 'HEX↔RGB↔HSL↔CMYK 変換、パレットを役割トークン（背景・文字・主色・アクセント）にして CSS / Tailwind / JSON / ASE 出力。', '色名で探す', '24言語のカラーネーム検索、手元のHEXに最も近い標準色名の特定も可能。'],
        'cn' => ['你想做什么？', '全部工具', '生成配色方案', '输入一个颜色，实时得到类似色、互补色、三角对比与同色系，CSS 一键复制。', '检查对比度与无障碍', '按 WCAG 测试配色对比，并用色觉模拟查看效果。', '转换与导出', 'HEX↔RGB↔HSL↔CMYK 互转，把配色变成带角色的 tokens（背景/文字/主色/强调），导出 CSS、Tailwind、JSON 或 ASE。', '按名称找色', '24 种语言色名检索，或为已有 HEX 找最接近的标准色名。'],
        'tw' => ['你想做什麼？', '全部工具', '產生配色方案', '輸入一個顏色，即時得到類似色、互補色、三角對比與同色系，CSS 一鍵複製。', '檢查對比與無障礙', '依 WCAG 測試配色對比，並以色覺模擬檢視效果。', '轉換與匯出', 'HEX↔RGB↔HSL↔CMYK 互轉，將配色變成帶角色的 tokens（背景/文字/主色/強調），匯出 CSS、Tailwind、JSON 或 ASE。', '依名稱找色', '24 種語言色名檢索，或為既有 HEX 找最接近的標準色名。'],
        'kr' => ['무엇을 하고 싶나요?', '모든 도구', '팔레트 만들기', '색 하나를 입력하면 유사·보완·삼각·단색 조합이 즉시 완성되고, CSS를 바로 복사할 수 있어요.', '명암비·접근성 확인', 'WCAG 대비 시험과 색각 시뮬레이션으로 확인.', '변환·내보내기', 'HEX↔RGB↔HSL↔CMYK 변환, 팔레트를 역할 토큰(배경·텍스트·주색·강조)으로 만들어 CSS·Tailwind·JSON·ASE 내보내기.', '이름으로 색 찾기', '24개 언어 색 이름 검색, 이미 가진 HEX에 가장 가까운 표준색 찾기.'],
        'id' => ['Mau mengerjakan apa?', 'Semua alat', 'Buat palet warna', 'Masukkan satu warna — dapat warna analog, komplementer, triadik, dan monokrom secara langsung, lengkap dengan CSS siap salin.', 'Periksa kontras & aksesibilitas', 'Uji pasangan warna sesuai WCAG dengan simulasi CVD.', 'Konversi & ekspor', 'Konversi HEX↔RGB↔HSL↔CMYK; ubah palet menjadi token berbasis peran (latar, teks, utama, aksen) — ekspor CSS, Tailwind, JSON, atau ASE.', 'Cari nama warna', 'Nama dalam 24 bahasa, atau nama standar terdekat dari HEX yang sudah Anda punya.'],
    ];
    $t = $T[$lang] ?? $T['en'];
    $pick = function (array $cands) use ($lang): string {
        foreach ($cands as $slug) {
            if (!function_exists('truthHas') || truthHas($lang, $slug)) { return pageUrl($lang, $slug . '/'); }
        }
        return pageUrl($lang, 'colors/');
    };
    // R3 动线复核（调研员四件① T1→T5 实测 20261223）：卡序＝做板(T1)→**转换/角色 tokens(T3)**→对比度(T4)→找色名(T5)。
    // T2（真页预览）＝全站无对应工具，不造占位卡（证据缺口挂账：mock UI 预览候池 R3 #16 同源件）；旧序 Contrast 在 Convert 前＝按功能目录惯性，非频次序。
    return [
        'head' => $t[0], 'all' => $t[1],
        'cards' => [
            [$t[2], $t[3], $pick(['analogous', 'colors'])],
            [$t[8], $t[9], $pick(['color-name-finder', 'colors'])],
            [$t[4], $t[5], $pick(['contrast', 'accessibility-checker', 'colors'])],
            [$t[6], $t[7], $pick(['color-converter', 'cmyk', 'colors'])],
        ],
    ];
}

function renderHome(string $lang, array $showcase, array $wall = []): string
{
    // 首页 title / description：24 国本地化并含长尾词（color names, HEX codes,
    // similar colors, palettes）。原来全站共用一句英文，是跨语言重复源。
    $title = T($lang, 'home_title');
    $desc  = T($lang, 'home_seo_desc');
    $o  = htmlHead($lang, $title, $desc, SITE_ORIGIN . urlFor($lang, ''),
                   implode("\n", array_map(fn($lg) => '<link rel="alternate" hreflang="' . HTML_LANG[$lg] . '" href="' . SITE_ORIGIN . urlFor($lg, '') . '">', BAKE_KEEP))
                   . "\n" . '<link rel="alternate" hreflang="x-default" href="' . SITE_ORIGIN . '/">',
                   // P1-1: 首页补 Organization+WebSite @graph（M22 实体层闭环，Person 仅在配置真名时出现）
                    entityGraphJsonld(SITE_ORIGIN, [], $lang));
    $o .= '<body data-slug="home">' . "\n" . siteHeader($lang, '', []) . '<main id="main" class="wrap">' . "\n";
    $o .= '<h1>' . h(T($lang, 'home_h1')) . '</h1>' . "\n";
    // C-15 A1（12-26 抽检刀）：输入框提至 H1 正下（lead 让位其后）＋Try 示例 chip；导航下沉见 style.css home 支＋quick row。
    // 12-22 IA 单：首屏搜索＝用户第一动作零步直达。hex→generator ?c=（在册参数），
    // 词→色页直链（slug＝去空格小写，未在册落 404 引导页）；noscript 兜底 action=/colors/ 表页永不为坏。
    $sa = T($lang, 'home_search_aria'); if ($sa === 'home_search_aria') { $sa = 'Search a color: paste a HEX or a color name'; }
    $sb = T($lang, 'home_search_btn'); if ($sb === 'home_search_btn') { $sb = 'Find'; }
    $o .= '<form class="hero-search" role="search" action="' . h(pageUrl($lang, 'colors/')) . '" method="get">'
        . '<input type="text" id="hs-q" name="q" placeholder="' . h(T($lang, 'hs_ph')) . '" aria-label="' . h($sa) . '" autocomplete="off">'
        . '<button type="submit">' . h($sb) . '</button></form>'
        . "<script>(function(){var f=document.querySelector('.hero-search');if(!f)return;"
        . "f.addEventListener('submit',function(e){var v=(document.getElementById('hs-q').value||'').trim();if(!v)return;"
        . "e.preventDefault();var hx=v.replace(/^#/,'');"
        . "if(/^[0-9a-fA-F]{6}$/.test(hx)){location.href='/analogous/?c=%23'+hx.toUpperCase();return;}"
        // S3：索引首卡真路径优先（别名/did-you-mean 直达），旧 slug 猜测降为无索引兜底
        . "var tpf=window.slTop&&(slTop['hero-q-m']||slTop['hero-q']);var tp=tpf&&tpf();if(tp&&typeof tp==='string'){location.href=tp;return;}"
        . "if(/^[A-Za-z][A-Za-z ]{1,23}$/.test(v)){location.href='/'+v.toLowerCase().replace(/\\s+/g,'')+'/';return;}"
        . "f.submit();});})();</script>" . "\n"
        . shellMount($lang, 'hero-q');
    $tryChip = ['en' => 'Try #4a7c59', 'cn' => '试试 #4a7c59', 'tw' => '試試 #4a7c59', 'jp' => '#4a7c59 を試す', 'kr' => '#4a7c59 시도'][$lang] ?? 'Try #4a7c59';
    $o .= '<p class="hero-try"><button class="btn ghost" id="try-chip" type="button">' . h($tryChip) . '</button></p>'
        . "<script>(function(){var b=document.getElementById('try-chip');if(!b)return;b.addEventListener('click',function(){var q=document.getElementById('hs-q');if(q){q.value='#4A7C59';q.focus();}var x=document.getElementById('lab-hex');if(x){x.value='#4A7C59';try{x.dispatchEvent(new Event('input',{bubbles:true}))}catch(e){}}var p=document.getElementById('lab-pick');if(p){try{p.value='#4a7c59'}catch(e){}}});})();</script>" . "\n";
    $o .= '<p class="lead">' . h(T($lang, 'home_lead')) . '</p>' . "\n";
    // 终改包段一（老板令 23:4x）：首页单主角——真交互主角区（hex→类似色即时出结果，零后端），
    // #imgpick-slot＝段二图片取色挂载位；其余频道块（出处带/faq/色系墙）已摘除，入口全收导航＋页脚。
    $labHint = T($lang, 'home_lab_hint'); if ($labHint === 'home_lab_hint') { $labHint = 'Analogous colors, computed live in your browser'; }
    $labGo = T($lang, 'home_lab_go'); if ($labGo === 'home_lab_go') { $labGo = 'Open in generator'; }
    $o .= '<section class="hero-lab" id="hero-lab">'
        . '<div class="lab-ctl"><input type="color" id="lab-pick" value="#185FA5" aria-label="' . h($labHint) . '">'
        . '<input type="text" id="lab-hex" value="#185FA5" maxlength="7" spellcheck="false" autocomplete="off">'
        . '<a class="lab-more btn" id="lab-go" href="' . h(urlFor($lang, 'analogous')) . '?c=%23185FA5">' . h($labGo) . ' →</a></div>'
        . '<div class="lab-bar" id="lab-bar" aria-live="polite"></div>'
        . '<div class="lab-acts"><button class="btn" id="lab-copycss" type="button">' . h(T($lang, 'btn_copy_css')) . '</button>'
        . '<button class="btn ghost" id="lab-copylink" type="button">' . h(['en' => 'Copy link', 'cn' => '复制链接', 'tw' => '複製連結', 'jp' => 'リンクをコピー', 'kr' => '링크 복사'][$lang] ?? 'Copy link') . '</button></div>'
        . '<pre class="lab-css"><code id="lab-css"></code></pre>'
        . imgpickMount($lang)
        . "<script>(function(){var p=document.getElementById('lab-pick'),x=document.getElementById('lab-hex'),bar=document.getElementById('lab-bar'),css=document.getElementById('lab-css'),go=document.getElementById('lab-go');if(!p||!x||!bar||!css)return;"
        . "function h2r(v){v=(v||'').replace('#','').trim();if(/^[0-9a-f]{3}$/i.test(v))v=v.split('').map(function(c){return c+c}).join('');if(!/^[0-9a-f]{6}$/i.test(v))return null;return [parseInt(v.slice(0,2),16),parseInt(v.slice(2,4),16),parseInt(v.slice(4,6),16)];}"
        . "function r2h(a){return '#'+a.map(function(c){c=Math.max(0,Math.min(255,Math.round(c)));return (c<16?'0':'')+c.toString(16).toUpperCase()}).join('');}"
        . "function h2s(r){var R=r[0]/255,G=r[1]/255,B=r[2]/255,m=Math.max(R,G,B),n=Math.min(R,G,B),h=0,s=0,l=(m+n)/2,d=m-n;if(d){s=l>0.5?d/(2-m-n):d/(m+n);h=m===R?(G-B)/d+(G<B?6:0):m===G?(B-R)/d+2:(R-G)/d+4;h*=60}return [h,s*100,l*100];}"
        . "function s2h(H,S,L){H=((H%360)+360)%360;S/=100;L/=100;var C=(1-Math.abs(2*L-1))*S,X=C*(1-Math.abs((H/60)%2-1)),m=L-C/2,r=H<60?[C,X,0]:H<120?[X,C,0]:H<180?[0,C,X]:H<240?[0,X,C]:H<300?[X,0,C]:[C,0,X];return r.map(function(v){return (v+m)*255})}"
        . "function draw(hexv){var rgb=h2r(hexv);if(!rgb)return;var hs=h2s(rgb),out=[-30,-15,0,15,30].map(function(o){return r2h(s2h(hs[0]+o,hs[1],hs[2]))});"
        . "bar.innerHTML=out.map(function(c){return '<span class=\"lab-sw\" style=\"background:'+c+'\" title=\"'+c+'\"></span>'}).join('');"
        . "css.textContent=':root{'+['--analogous-1','--analogous-2','--analogous-3','--analogous-4','--analogous-5'].map(function(k,i){return '\\n  '+k+': '+out[i]+';'}).join('')+'\\n}';if(go)go.href=go.href.replace(/c=%23[0-9a-fA-F]{6}/,'c=%23'+out[2].slice(1));}"
        . "p.addEventListener('input',function(){x.value=p.value;draw(p.value)});"
        . "x.addEventListener('input',function(){var r=h2r(x.value);if(r){try{p.value='#'+x.value.replace('#','').toLowerCase()}catch(e){}draw(x.value)}});"
        . "draw('#185FA5');var cb=document.getElementById('lab-copycss'),lb=document.getElementById('lab-copylink');"
        . "if(cb)cb.addEventListener('click',function(){var t=css.textContent||'';if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(t);}else{var a=document.createElement('textarea');a.value=t;document.body.appendChild(a);a.select();try{document.execCommand('copy')}catch(e){}document.body.removeChild(a);}var o=cb.textContent;cb.textContent='\\u2713';setTimeout(function(){cb.textContent=o},1200);});"
        . "if(lb)lb.addEventListener('click',function(){var v=(x.value||'#185FA5').toUpperCase();var u=location.origin+location.pathname+'?c='+encodeURIComponent(v);if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(u);}var o=lb.textContent;lb.textContent='\\u2713';setTimeout(function(){lb.textContent=o},1200);});})();</script>" . "\n";

    // M411①：最近使用色（纯本地 localStorage 最近 8 色，点击即恢复；隐私=零上传，privacy 页 localStorage 条款已覆盖）
    $recLabel = ['en' => 'Recently used', 'cn' => '最近使用', 'tw' => '最近使用', 'jp' => '最近使った色', 'kr' => '최근 사용한 색'][$lang] ?? 'Recently used';
    $o .= '<div class="recent" id="recent-strip"><span class="recent-h">' . h($recLabel) . '</span><span class="recent-row" id="recent-row"></span></div>' . "\n"
        . "<script>(function(){var K='qp_recent_v1';function ld(){try{return JSON.parse(localStorage.getItem(K)||'[]')}catch(e){return[]}}function save(hx){var a=ld();a=a.filter(function(x){return x!==hx});a.unshift(hx);a=a.slice(0,8);try{localStorage.setItem(K,JSON.stringify(a))}catch(e){}}function paint(){var a=ld();if(!a.length)return;var box=document.getElementById('recent-row');if(!box)return;box.innerHTML=a.map(function(hx){return '<a class=\"recent-c\" href=\"/analogous/?c=%23'+hx+'\"><span style=\"background:#'+hx+'\"></span><code>#'+hx+'</code></a>'}).join('');}paint();var x=document.getElementById('lab-hex');if(x){x.addEventListener('change',function(){var v=(x.value||'').replace('#','').trim().toUpperCase();if(/^[0-9A-F]{6}$/.test(v)){save(v);paint();}});}var f=document.querySelector('.hero-search');if(f){f.addEventListener('submit',function(){var v=(document.getElementById('hs-q').value||'').replace('#','').trim().toUpperCase();if(/^[0-9A-F]{6}$/.test(v)){save(v);}});}})();</script>" . "\n";

    // 主页定案（总管裁 12-23）：任务导向四块封顶（非功能名罗列），truth 裁决链接；
    // 全功能索引在 /tools/ 页。selfbadge 两面照旧（en/cn 专文）。
    // Color-D2（12-28 局部回退 C-15 A1/A4，老板图证否决）：quicknav 快行摘除——四件即顶栏 nav 前四链（同源 nav_tree top），
    // 顶栏恢复显示后此行＝纯重复。hero 搜索主角位不动。$NT 仍供下方 A4 分区标签。
    $NT = include __DIR__ . '/nav_tree.php';
    $tasks = tasksFor($lang);
    $o .= "<section class=\"paths-home\"><h2>" . h($tasks['head']) . "</h2><div class=\"pgrid\">\n";
    foreach ($tasks['cards'] as $c) {
        $o .= '<a class="pcard" href="' . h($c[2]) . '"><h3>' . h($c[0]) . '</h3><p>' . h($c[1]) . '</p></a>' . "\n";
    }
    $o .= "</div>\n";
    $o .= '<p><a class="btn" href="' . h(pageUrl($lang, 'tools/')) . '">' . h($tasks['all']) . '</a></p>' . "\n";
    if ($lang === 'en') {
        $o .= '<p><a class="selfbadge" href="' . h(urlFor('en', 'audit-report')) . '" title="WCAG contrast self-audit — see the report tool">✓ Contrast self-audited <span>· self-check, not a certificate · see evidence</span></a>'
            . ' <a class="selfbadge" href="/better/" title="Free to use, wall by wall — dated quotes from each company’s own page">✓ Free-to-use comparison <span>· quotes + check dates, refused claims listed too</span></a></p>' . "\n";
    }
    if ($lang === 'cn') {
        $o .= '<p><a class="selfbadge" href="' . h(urlFor('cn', 'audit-report')) . '" title="WCAG 对比度自我审计——查看报告工具">✓ 对比度已自我审计 <span>· 自检，非证书 · 查看证据</span></a>'
            . ' <a class="selfbadge" href="/cn/better/" title="免费且完整可用——逐墙举证，附各公司原文引句与核对日期">✓ 「免费、完整可用」——逐墙证据 <span>· 引句与核对日期，拒答的也列了</span></a></p>' . "\n";
    }
    // M416②：广告位确定性预留（治 auto-ads 异步注抖 CLS）——固定高盒在位，ad 注入不再推页；
    // 关闭 AdSense 时此块随 pub 空自然不显（h_ad 常量与 pub 判定同件）
    if ($lang === 'en' && function_exists('trackerAdsClient')) {
        $apub = trackerAdsClient();
        if ($apub !== null && $apub !== '') {
        $o .= '<div class="ad-slot" aria-hidden="true"><ins class="adsbygoogle" style="display:block" data-ad-format="fluid" data-ad-layout-key="-fb+5w+4e-db+86" data-ad-client="ca-pub-' . h($apub) . '" data-ad-slot="4186203905"></ins></div>' . "\n"
            . "<script>(function(){function push(){try{(adsbygoogle=window.adsbygoogle||[]).push({});}catch(e){}}document.readyState==='complete'?setTimeout(push,0):window.addEventListener('load',push);})();</script>\n";
        }
    }
    $o .= "</section>\n";
    // C-15 A4（12-26 抽检刀）：首页分区 H2——Tools（上段）＋Color names/Traditional/Data 三节，h2≥4。
    $SEC = [
        'en' => [
            ['Color names', 'Every color in the directory carries names in up to 24 languages — search by name, or find the closest standard name to a HEX you already have.'],
            ['Traditional colors', 'The Chinese traditional colour book, RAL classics and flag colours — every entry registry-backed with a source, not vibes.'],
            ['Open data', 'The full curated dataset as CSV and JSON with its license — plus a machine-readable closest-colour index (ΔE-ranked).'],
        ],
        'cn' => [
            ['颜色名称', '目录里每个颜色有多达 24 种语言的名称——可按名字搜索，也可反查手边 HEX 最接近的标准名。'],
            ['传统色', '中国传统色、RAL 经典色卡与国旗色——每条都有出处登记，不凭感觉。'],
            ['开放数据', '整套精选色库以 CSV/JSON 带许可开放，另有机器可读的最近色索引（按 ΔE 排序）。'],
        ],
        'tw' => [
            ['顏色名稱', '目錄裡每個顏色有多達 24 種語言的名稱——可按名字搜尋，也可反查手邊 HEX 最接近的標準名。'],
            ['傳統色', '中國傳統色、RAL 經典色卡與國旗色——每條都有出處登記，不憑感覺。'],
            ['開放資料', '整套精選色庫以 CSV/JSON 帶授權開放，另有機器可讀的最近色索引（依 ΔE 排序）。'],
        ],
        'jp' => [
            ['色の名前', 'ディレクトリの全色に最大24言語の名称。名前からもHEXからも引けます。'],
            ['伝統色', '中国伝統色・RALクラシック・国旗色——全項目に出典登録あり。'],
            ['オープンデータ', '選定済みの全色庫をCSV/JSONでライセンス付き公開。最近色索引（ΔE順）も機械可読。'],
        ],
        'kr' => [
            ['색 이름', '카탈로그의 모든 색은 최대 24개 언어 이름 — 이름으로도, HEX로도 검색.'],
            ['전통 색', '중국 전통색, RAL 클래식, 국기 색 — 전부 출처 등록 기준.'],
            ['오픈 데이터', '전체 큐레이션 데이터셋을 CSV/JSON 라이선스와 함께 공개. 가장 가까운 색 인덱스(ΔE)도 기계 판독.'],
        ],
    ];
    $S = $SEC[$lang] ?? $SEC['en'];
    $nl = ($NT['labels'][$lang] ?? []);
    $L = static function (string $slug, string $enLabel) use ($NT, $lang, $nl): string { return (string) ($nl[$slug] ?? $enLabel); };
    $secLink = static function (string $slug, string $label) use ($lang): string {
        $href = (str_contains($slug, '/')) ? '/' . $slug : (truthHas($lang, $slug) ? urlFor($lang, $slug) : urlFor('en', $slug));
        return '<a class="btn ghost" href="' . h($href) . '">' . h($label) . '</a> ';
    };
    $secLinks = [
        0 => $secLink('color-names', $L('color-names', T($lang, 'btn_directory'))) . $secLink('color-name-finder', $L('color-name-finder', 'Find a Color')) . $secLink('closest-color-to', 'en' === $lang ? 'Closest color' : (['cn' => '最近色页', 'tw' => '最近色頁', 'jp' => '最近色ページ', 'kr' => '가장 가까운 색'][$lang] ?? 'Closest color')),
        1 => $secLink('traditional-colors', T($lang, 'btn_traditional')) . $secLink('ral-classic', $L('ral-classic', 'RAL Classic')) . $secLink('flags', $L('flags', 'Flag colors')),
        2 => $secLink('data', ['en' => 'Open data', 'cn' => '开放数据', 'tw' => '開放資料', 'jp' => 'データ', 'kr' => '데이터'][$lang] ?? 'Open data') . $secLink('downloads', downloadCopy($lang, 'h1')) . $secLink('data/closest.json', 'closest.json'),
    ];
    foreach ($S as $si => $sec) {
        $o .= '<section class="home-sec"><h2>' . h($sec[0]) . '</h2><p>' . h($sec[1]) . '</p><p>' . $secLinks[$si] . '</p></section>' . "\n";
    }
    $o .= '</main>' . "\n" . siteFooter($lang) . "</body>\n</html>\n";
    return $o;
}

function render404(): string
{
    // 打磨包③：CF Pages 认 404.html——搜索框（复用 hero-search 行为）＋三工具入口，不再半白屏
    $o = htmlHead('en', 'Page not found — Analogous Colors', 'The page you requested could not be found. Search a color instead.', SITE_ORIGIN . '/404.html', '', '', SITE_ORIGIN . '/assets/og/default.png');
    $o .= '<body><main id="main" class="wrap" style="padding-top:48px"><h1>404 — this page moved or never existed</h1>'
        . '<p class="lead">Paste a color instead — names in up to 24 languages, contrast, palettes:</p>'
        . '<form class="hero-search" role="search" action="/colors/" method="get">'
        . '<input type="text" id="hs-q" name="q" placeholder="#185FA5 · sky blue" aria-label="Search a color: paste a HEX or a color name" autocomplete="off">'
        . '<button type="submit">Find</button></form>'
        . '<p><a class="btn" href="/analogous/">Analogous generator</a> <a class="btn" href="/contrast/">Contrast check</a> <a class="btn" href="/color-name-finder/">Find a Color</a></p>'
        // Q104（P3 挂账）：404 四语关键句（折叠块＝语言内容，summary 纯 ASCII，闸 lsw/data-langswitch 豁免形；版式不动）
        . '<details data-langswitch style="margin-top:14px;font-size:.9rem"><summary>Not your language? Quick help in Chinese / Japanese / Korean</summary><p style="margin:8px 0 0"><strong style="font-weight:600">简体中文：</strong><a href="/cn/">找不到此页？回中文首页，或贴一个颜色值试试。</a><br><strong style="font-weight:600">繁體中文：</strong><a href="/tw/">找不到此頁？回繁體首頁，或貼一個顏色值試試。</a><br><strong style="font-weight:600">日本語：</strong><a href="/jp/">このページは見つかりません。日本語トップへ戻るか、色の値を貼り付けてみてください。</a><br><strong style="font-weight:600">한국어：</strong><a href="/kr/">페이지를 찾을 수 없습니다. 한국어 홈으로 돌아가거나 색 값을 붙여넣어 보세요.</a></p></details>'
        // M411②：色名形 URL 打错时给 did-you-mean（复用在册索引，零后端；非色名形静默）
        . '<p class="dym" id="dym" hidden><strong>Did you mean:</strong> <span id="dym-list"></span></p>'
        . '<script src="/assets/dym.js?v=' . ASSET_VERSION . '"></script>'
        . '<p style="color:var(--muted);font-size:.85rem"><a href="/">Home</a> · <a href="/colors/">Color values table</a></p>'
        . "<script>(function(){var f=document.querySelector('.hero-search');if(!f)return;"
        . "f.addEventListener('submit',function(e){var v=(document.getElementById('hs-q').value||'').trim();if(!v)return;"
        . "e.preventDefault();var hx=v.replace(/^#/,'');"
        . "if(/^[0-9a-fA-F]{6}$/.test(hx)){location.href='/analogous/?c=%23'+hx.toUpperCase();return;}"
        . "var tpf=window.slTop&&(slTop['hero-q-m']||slTop['hero-q']);var tp=tpf&&tpf();if(tp&&typeof tp==='string'){location.href=tp;return;}"
        . "if(/^[A-Za-z][A-Za-z ]{1,23}$/.test(v)){location.href='/'+v.toLowerCase().replace(/\\s+/g,'')+'/';return;}"
        . "f.submit();});})();</script>" . "\n"
        . shellMount('en', 'hero-q')
        . '</main>' . siteFooter('en') . "</body>\n</html>\n";
    return $o;
}

<?php
/**
 * src/traditional-en.php — M143 en 面传统色参考页（第4批令"en+cn 两面"的 en 侧）。
 * 诚实结构：英文-first 的 chrome；典籍引文以中文原文呈现（被展示内容，属新红线允许的
 * “CJK only as presented content”）；hex 明示为本站现代拟值（复核前不定论）；本批转引条目
 * 自动附加“original edition check pending”注记。零假翻译：不逐条硬译古籍语义。
 */
declare(strict_types=1);
require_once __DIR__ . '/traditional.php';

const TRAD_EN_DATE = '2026-12-21';

/** 段四批二十三：traditional-colors hub 十语壳串表（条目页维持 en/cn＝内容债在册；
 *  汉字卡面＝被展示内容，新红线允许。键：title/page/desc/lead/how/howTitle/catWord/cnLink/nPrev/nNext/nFirst。 */
const THUB_I18N = [
    'de' => [
        'title' => 'Traditionelle chinesische Farben — %d historische Farbnamen mit modernen Referenzwerten',
        'page' => ' · Seite %d', 'catWord' => 'Fachbegriff',
        'desc' => 'Ein Verzeichnis von %d traditionellen chinesischen Farbnamen: Jede Seite zitiert die überlieferte Quelle im chinesischen Original, nennt Ursprung und Zeitstellung und schlägt eine moderne sRGB-Näherung mit vollständigen Kontrast- und Farbseh-Messwerten vor. Transkribierte Einträge sind bis zur Prüfung der Originalausgabe entsprechend markiert.',
        'lead' => 'Das Chinesische hat über Färbehandschriften, Porzellankataloge, Stickereiverzeichnisse und Glossare Tausende von Farbnamen bewahrt. Dieses Verzeichnis zeigt %d davon als Belegseiten: <strong>der Eintrag im Originalchinesisch, die Quelle mit Zeitstellung und ein von dieser site vorgeschlagener moderner sRGB-Wert</strong> — klar als Näherung markiert, nie als antiker Standard. Einträge, die aus Forschungsliteratur transkribiert wurden, sagen das auf der Seite.',
        'howTitle' => 'Wie die Werte entstehen',
        'how' => 'Namen und Zitate folgen dem chinesischen Verzeichnis dieser site (gemeinfreie Klassiker; der neueste Satz ist aus Forschungsliteratur transkribiert und für die Prüfung der Originalausgabe markiert). HEX-Werte sind moderne Lesungen dieser site — erst Semantik, dann kontrastgeprüft. Jede Seite trägt WCAG-2.2-Verhältnisse auf Weiß/Schwarz, APCA-Entwürfe, nächste CSS-Farbe mit CIE76-Distanz und Dichromasie-ΔE (Machado 2009; Schätzwerte — der Nutzertest entscheidet). CC BY 4.0 mit Quellenangabe.',
        'cnLink' => 'Chinesischsprachige Ausgabe: ', 'nPrev' => 'Zurück', 'nNext' => 'Weiter', 'nFirst' => 'Erste',
    ],
    'es' => [
        'title' => 'Colores tradicionales chinos — %d nombres históricos con valores de referencia modernos',
        'page' => ' · página %d', 'catWord' => 'término de oficio',
        'desc' => 'Un registro de %d nombres tradicionales chinos de colores: cada página cita el documento histórico en su chino original, indica fuente y época y propone una aproximación sRGB moderna con medidas completas de contraste y visión del color. Las entradas transcritas se marcan hasta revisar la edición original.',
        'lead' => 'El chino ha conservado miles de nombres de color a través de manuales de tinte, catálogos de porcelana, libros de bordado y glosarios. Este registro presenta %d de ellos como páginas de evidencia: <strong>el documento en chino original, la fuente con su época y un valor sRGB moderno propuesto por este sitio</strong> — marcado siempre como aproximación, nunca como estándar antiguo. Las entradas transcritas de listas académicas lo advierten en la página.',
        'howTitle' => 'Cómo se hacen los valores',
        'how' => 'Nombres y citas siguen el registro chino de este sitio (clásicos de dominio público; el lote más reciente está transcrito de literatura de investigación y marcado para revisión de edición original). Los valores HEX son lecturas modernas de este sitio: primero semántica, después comprobación de contraste. Cada página incluye ratios WCAG 2.2 sobre blanco/negro, borradores APCA, color CSS más cercano con distancia CIE76 y ΔE dicromático (matrices Machado 2009; estimaciones — manda la prueba con usuarios). CC BY 4.0 con atribución.',
        'cnLink' => 'Edición en chino: ', 'nPrev' => 'Anterior', 'nNext' => 'Siguiente', 'nFirst' => 'Primera',
    ],
    'fr' => [
        'title' => 'Couleurs traditionnelles chinoises — %d noms historiques avec valeurs de référence modernes',
        'page' => ' · page %d', 'catWord' => 'terme de métier',
        'desc' => 'Un registre de %d noms traditionnels chinois de couleurs : chaque page cite le document en chinois original, indique la source et son époque, et propose une approximation sRGB moderne assortie de mesures complètes de contraste et de vision des couleurs. Les notices transcrites restent signalées jusqu’à vérification de l’édition princeps.',
        'lead' => 'Le chinois a conservé des milliers de noms de couleurs à travers traités de teinture, catalogues de porcelaine, registres de broderie et glossaires. Ce registre en présente %d sous forme de pages à l’appui : <strong>la notice en chinois original, la source et son époque, et une valeur sRGB moderne proposée par ce site</strong> — clairement marquée comme approximation, jamais comme norme ancienne. Les notices transcrites depuis des listes savantes le signalent sur la page.',
        'howTitle' => 'Comment les valeurs sont faites',
        'how' => 'Noms et citations suivent le registre chinois de ce site (classiques du domaine public ; le lot le plus récent est transcrit de littérature de recherche et marqué pour vérification d’édition originale). Les valeurs HEX sont des lectures modernes faites par ce site — d’abord la sémantique, ensuite le contrôle de contraste. Chaque page porte les rapports WCAG 2.2 sur blanc/noir, des ébauches APCA, la couleur CSS la plus proche avec distance CIE76 et le ΔE dichromatique (matrices Machado 2009 ; estimations — le test utilisateur fait foi). CC BY 4.0 avec mention.',
        'cnLink' => 'Édition en chinois : ', 'nPrev' => 'Précédent', 'nNext' => 'Suivant', 'nFirst' => 'Première',
    ],
    'pt' => [
        'title' => 'Cores tradicionais chinesas — %d nomes históricos com valores de referência modernos',
        'page' => ' · página %d', 'catWord' => 'termo de ofício',
        'desc' => 'Um registro de %d nomes tradicionais chineses de cores: cada página cita o documento histórico em chinês original, indica a fonte e sua época e propõe uma aproximação sRGB moderna com medições completas de contraste e visão de cores. Entradas transcritas ficam marcadas até a revisão da edição original.',
        'lead' => 'O chinês conservou milhares de nomes de cores por manuais de tinturaria, catálogos de porcelana, livros de bordado e glossários. Este registro apresenta %d deles como páginas de evidência: <strong>a fonte em chinês original, a procedência com sua época e um valor sRGB moderno proposto por este site</strong> — sempre marcado como aproximação, nunca como padrão antigo. Entradas transcritas de listas acadêmicas avisam na página.',
        'howTitle' => 'Como os valores são feitos',
        'how' => 'Nomes e citações seguem o registro chinês deste site (clássicos de domínio público; o lote mais recente é transcrito de literatura de pesquisa e marcado para revisão da edição original). Os valores HEX são leituras modernas deste site — primeiro semântica, depois verificação de contraste. Cada página traz razões WCAG 2.2 sobre branco/preto, rascunhos APCA, cor CSS mais próxima com distância CIE76 e ΔE dicromático (matrizes Machado 2009; estimativas — o teste com usuários decide). CC BY 4.0 com atribuição.',
        'cnLink' => 'Edição em chinês: ', 'nPrev' => 'Anterior', 'nNext' => 'Próxima', 'nFirst' => 'Primeira',
    ],
    'ru' => [
        'title' => 'Традиционные китайские цвета — %d исторических названий с современными опорными значениями',
        'page' => ' · страница %d', 'catWord' => 'термин',
        'desc' => 'Реестр из %d традиционных китайских названий цветов: на каждой странице историческая запись приведена на китайском оригинале, указаны источник и эпоха, а также предложено современное приближение sRGB с полными измерениями контраста и цветовосприятия. Транскрибированные записи помечены до сверки с оригинальным изданием.',
        'lead' => 'Китайский язык сохранил тысячи названий цветов — через красильные рукописи, каталоги фарфора, ведомости вышивки и глоссарии. Этот реестр представляет %d из них как страницы-документы: <strong>запись на китайском оригинале, источник с датировкой и современное значение sRGB, предложенное этим сайтом</strong> — открыто как приближение, никогда как древний стандарт. Записи, переведённые в транскрипцию из научных списков, помечены на странице.',
        'howTitle' => 'Как получены значения',
        'how' => 'Названия и цитаты следуют китайскому реестру этого сайта (классические тексты в общественном достоянии; новейший блок транскрибирован из исследовательской литературы и помечен для сверки с оригинальным изданием). Значения HEX — современные прочтения этого сайта: сначала семантика, затем проверка контраста. Каждая страница содержит соотношения WCAG 2.2 на белом и чёрном, черновые APCA, ближайший CSS-цвет с расстоянием CIE76 и дихроматический ΔE (матрицы Machado 2009; оценки — решающим остаётся пользовательское тестирование). CC BY 4.0 с указанием источника.',
        'cnLink' => 'Издание на китайском: ', 'nPrev' => 'Назад', 'nNext' => 'Вперёд', 'nFirst' => 'Первая',
    ],
    'it' => [
        'title' => 'Colori tradizionali cinesi — %d nomi storici con valori di riferimento moderni',
        'page' => ' · pagina %d', 'catWord' => 'termine',
        'desc' => 'Un registro di %d nomi tradizionali cinesi dei colori: ogni pagina cita la fonte storica in cinese originale, indica epoca e affidabilità e propone un’approssimazione sRGB moderna con misure complete di contrasto e visione del colore. Le voci trascritte restano segnalate finché l’edizione originale non è verificata.',
        'lead' => 'Il cinese ha conservato migliaia di nomi di colore attraverso manuali di tintura, cataloghi di porcellane, registri di ricamo e glossari. Questo registro ne presenta %d come pagine-prova: <strong>la fonte in cinese originale, la provenienza con l’epoca e un valore sRGB moderno proposto da questo sito</strong> — indicato sempre come approssimazione, mai come standard antico. Le voci trascritte da elenchi accademici lo dichiarano in pagina.',
        'howTitle' => 'Come sono fatti i valori',
        'how' => 'Nomi e citazioni seguono il registro cinese di questo sito (classici di pubblico dominio; il lotto più recente è trascritto da letteratura di ricerca e segnalato per la verifica sull’edizione originale). I valori HEX sono letture moderne di questo sito: prima la semantica, poi il controllo di contrasto. Ogni pagina riporta i rapporti WCAG 2.2 su bianco/nero, bozze APCA, il colore CSS più vicino con distanza CIE76 e il ΔE dicromatico (matrici Machado 2009; stime — decisivi sono i test con utenti). CC BY 4.0 con attribuzione.',
        'cnLink' => 'Edizione in cinese: ', 'nPrev' => 'Precedente', 'nNext' => 'Successiva', 'nFirst' => 'Prima',
    ],
    'kr' => [
        'title' => '전통 중국 색 — 현대 기준값을 실은 역사적 색 이름 %d',
        'page' => ' · %d 쪽', 'catWord' => '전통 색명',
        'desc' => '전통 중국 색 이름 %d의 대장: 각 쪽은 고전 기록을 중국어 원문으로 싣고 출처와 시대·신뢰도를 밝히며, 이 사이트가 제안한 현대 sRGB 근삿값과 대비·색각 측정 전체를 제시합니다. 전사 항목은 원본 대조 심사 전까지 표시됩니다.',
        'lead' => '중국어는 염색 지침서, 도자기 도감, 자수 대장, 자전을 통해 수천 개의 색 이름을 지켜왔습니다. 이 대장은 그중 %d 개를 근거 쪽으로 보여 줍니다: <strong>중국어 원문의 기록, 출처와 시대, 이 사이트가 제안한 현대 sRGB 값</strong> — 오래된 표준이 아니라 근삿값임을 분명히 표시합니다. 문헌 전사 항목은 쪽에 그 사실을 적습니다.',
        'howTitle' => '값 만드는 법',
        'how' => '이름과 인용은 이 사이트의 중국어 대장을 따릅니다(공유저전적; 최근 묶음은 연구 문헌 전사본이라 원본 대조 심사 표시가 붙어 있습니다). HEX 값은 이 사이트의 현대적 판독 — 먼저 의미, 다음 대비 검증. 각 쪽에는 흰색/검정 배경의 WCAG 2.2 배율, APCA 초안, CIE76 거리의 최근접 CSS 색, 이색색 ΔE(Machado 2009 행렬; 추정치 — 최종 판단은 사용자 검사)가 실립니다. CC BY 4.0 출처 표기.',
        'cnLink' => '중국어판: ', 'nPrev' => '이전', 'nNext' => '다음', 'nFirst' => '맨 앞',
    ],
    'jp' => [
        'title' => '中国伝統色 — 現代参照値付きの歴史的色名 %d 条',
        'page' => ' · %d ページ', 'catWord' => '色名',
        'desc' => '中国の伝統色名 %d 条の登録簿：各ページは古典記載を中国語原文で掲げ、出典と時代・信頼度を明記し、本サイトが提案した現代的 sRGB 近似値とコントラスト・色覚の全測定値を添えます。転写記載は原本対照の確認前である旨を表示します。',
        'lead' => '中国語は染色の手引、磁器の目録、刺繍台帳、釈詁書を通じて、数千の色名を受け継いできました。本登録簿はそのうち %d 条を根拠ページとして提示します：<strong>中国語原文の記載、出典とその時代、本サイトが提案する現代的 sRGB 値</strong> — 古代の標準ではなく近似値である旨を明示します。研究リストからの転写項目はページ上にその旨を記します。',
        'howTitle' => '値の作り方',
        'how' => '名称と引用は本サイトの中国語登録簿に従います（パブリックドメインの古典；最新の一群は研究文献からの転写で原本照査前の標記付き）。HEX 値は本サイトの現代的読み取り — 意味を先に、のちコントラスト検証。各ページに白/黒地の WCAG 2.2 比、APCA 草案、CIE76 距離付きの最近 CSS カラー、二本色覚 ΔE（Machado 2009 行列；推定値 — 最終判断はユーザーテスト）を掲載。CC BY 4.0 出典表示。',
        'cnLink' => '中国語版： ', 'nPrev' => '前へ', 'nNext' => '次へ', 'nFirst' => '最初',
    ],
    'tw' => [
        'title' => '中國傳統色 — 附現代參考值的歷史色名 %d 條',
        'page' => ' · 第 %d 頁', 'catWord' => '色名',
        'desc' => '中國傳統色名 %d 條的登錄簿：每一頁以中文原文呈顯典籍記載，標明出處、時代與可靠度，並提出本站建議的現代 sRGB 近似值與完整的對比、色覺測量。轉引條目在原本核對前會標示狀態。',
        'lead' => '中文透過染色手冊、瓷器圖錄、繡線賬簿與詁林保留了數千個色名。本登錄簿以 %d 條作爲證據頁呈現：<strong>中文原文記載、出處與時代，以及本站提出的現代 sRGB 值</strong> — 明確標爲近似，絕非古代標準。自學術清單轉引之條目於頁上如實註明。',
        'howTitle' => '數值如何產生',
        'how' => '名稱與引文遵循本站中文登錄簿（公有領域典籍；最新一批係自研究文獻轉引，標有待核原本）。HEX 為本站的現代判讀 — 先語義、後對比驗證。每頁含白/黑底 WCAG 2.2 對比、APCA 草稿、附 CIE76 距離的最近 CSS 色與二色覺 ΔE（Machado 2009 矩陣；估計值 — 最终以使用者測試爲準）。CC BY 4.0 署名。',
        'cnLink' => '中文簡體版： ', 'nPrev' => '上一頁', 'nNext' => '下一頁', 'nFirst' => '首頁',
    ],
    'id' => [
        'title' => 'Warna Tradisional Tionghoa — %d nama historis dengan nilai rujukan modern',
        'page' => ' · halaman %d', 'catWord' => 'istilah',
        'desc' => 'Sebuah registrasi %d nama warna tradisional Tionghoa: tiap halaman mengutip catatan klasik dalam bahasa Mandarin aslinya, menyebut sumber dan zamannya, serta mengusulkan perkiraan sRGB modern dengan pengukuran kontras dan penglihatan warna lengkap. Entri transkripsi ditandai sampai edisi asli diperiksa ulang.',
        'lead' => 'Bahasa Tionghoa telah menyimpan ribuan nama warna lewat manual pencelupan, katalog porselen, catatan bordir, dan glosarium. Registrasi ini menyajikan %d di antaranya sebagai halaman bukti: <strong>catatan dalam Mandarin asli, sumber beserta zamannya, dan nilai sRGB modern yang diusulkan situs ini</strong> — tegas ditandai sebagai perkiraan, bukan standar kuno. Entri yang ditranskripsi dari daftar akademik mengatakannya di halaman.',
        'howTitle' => 'Cara nilai dibuat',
        'how' => 'Nama dan kutipan mengikuti registrasi Tionghoa situs ini (klasik domain publik; batch terbaru ditranskripsi dari literatur riset dan ditandai menunggu cek edisi asli). Nilai HEX adalah pembacaan modern situs ini — semantik dulu, cek kontras kemudian. Setiap halaman memuat rasio WCAG 2.2 di atas putih/hitam, draf APCA, warna CSS terdekat dengan jarak CIE76, dan ΔE dikromat (matriks Machado 2009; estimasi — uji pengguna yang menentukan). CC BY 4.0 dengan atribusi.',
        'cnLink' => 'Edisi bahasa Mandarin: ', 'nPrev' => 'Sebelumnya', 'nNext' => 'Berikutnya', 'nFirst' => 'Awal',
    ],
];

function tradEnCat(string $cat): string
{
    static $map = [
        '五方正色' => 'One of the five orthodox hues', '间色' => 'A blended (secondary) hue',
        '赤之深者' => 'Deep-red family', '染色系' => 'Dye-craft tradition', '瓷釉' => 'Glaze color (ceramics)',
        '窑釉' => 'Kiln glaze color', '织色·天水冰山录' => 'Textile color from the Ming-era Tianshui Bingshan lu inventory',
        '绣线' => 'Embroidery-silk shade', '染事·敦煌写本' => 'Dyeing term from Dunhuang manuscripts',
        '服饰·红楼梦' => 'Garment color named in Dream of the Red Chamber', '蒙学' => 'Named in an early Chinese primers catalogue',
        '训诂' => 'Recorded in classical glossaries', '颜料' => 'Artist-pigment term', '染绫' => 'Silk-dye shade',
        '织绣·转引改判' => 'Textile/embroidery term (upgraded record)', '花青' => 'Pigment tradition',
    ];
    foreach ($map as $k => $v) { if (str_contains($cat, $k)) { return $v; } }
    return 'A traditional Chinese color term';
}

/** M421（章2 purity 整改）：tw 面分组题的繁體形——枚举 17 组、逐组义检（无 松/髮/後 类一简对多繁陷阱），
 *  未命中回落原形并由 script_purity_gate 记账（不静默）。色名卡体＝登记原文数据，闸内结构化豁免＋待裁。 */
function tradCatTw(string $g): string
{
    static $tw = [
        '五方正色' => '五方正色', '间色' => '間色', '赤之深者' => '赤之深者', '染色系' => '染色系',
        '瓷釉' => '瓷釉', '窑釉' => '窯釉', '织色' => '織色', '绣线' => '繡線', '染事' => '染事',
        '服饰' => '服飾', '蒙学' => '蒙學', '训诂' => '訓詁', '颜料' => '顏料', '染绫' => '染綾',
        '织绣' => '織繡', '花青' => '花青', '时令' => '時令',
    ];
    return $tw[$g] ?? $g;
}

// C2（Q52 终判单 · 12-24）：tw 面色名主形繁体化——老板定案『有繁体对应时主形必须繁体』。
// 底座＝Unihan 16.0 kTraditionalVariant/kSimplifiedForm 1:1 咬合安全集(55字)＋色词语境人工定档(21字)；
// 松/朱/郁/余/园/秋/冬/出/栗/淀 等本就存标准同形或不判（保留登记原形）；『姜』仅色名姜黄→薑黃单条定档。
// 母本 zh 名不动（cn 面/数据层仍登记原形）；仅 tw 面渲染应用。
const TRAD_TW_NAME = [
    'huang' => '黃',
    'jiang' => '絳',
    'fei' => '緋',
    'cheng' => '赬',
    'zi1' => '緇',
    'gan' => '紺',
    'piao' => '縹',
    'lv' => '綠',
    'hong' => '紅',
    'lian' => '練',
    'wan' => '紈',
    'xiang' => '緗',
    'piaobi' => '縹碧',
    'honglan' => '紅藍',
    'dongqing' => '東青',
    'cang' => '蒼',
    'xing' => '騂',
    'shilv' => '石綠',
    'qianbai' => '鉛白',
    'dianlan' => '靛藍',
    'jihong' => '祭紅',
    'langyaohong' => '郎窯紅',
    'jiangzi' => '絳紫',
    'gao' => '縞',
    'chayemo' => '茶葉末',
    'jilan' => '霽藍',
    'shuihong' => '水紅',
    'tenghuang' => '藤黃',
    'jiqiao' => '雞翹',
    'fuweng' => '鳧翁',
    'banjian' => '半見',
    'jin' => '縉',
    'ti' => '緹',
    'cong' => '蔥',
    'li1' => '驪',
    'yinhong' => '銀紅',
    'taohong' => '桃紅',
    'conglv' => '蔥綠',
    'youlv' => '油綠',
    'liulv' => '柳綠',
    'shuilv' => '水綠',
    'lianqing' => '蓮青',
    'songlv' => '松綠',
    'ehuang' => '鵝黃',
    'xinghong' => '猩紅',
    'shanyuhuang' => '鱔魚黃',
    'shepilv' => '蛇皮綠',
    'jihong1' => '霽紅',
    'jihong2' => '積紅',
    'zuihong' => '醉紅',
    'jihong3' => '雞紅',
    'baoshihong' => '寶石紅',
    'zhuhong' => '朱紅',
    'dahong' => '大紅',
    'xianhong' => '鮮紅',
    'mohong' => '抹紅',
    'yanzhihong' => '胭脂紅',
    'fenhong' => '粉紅',
    'wawalian' => '娃娃臉',
    'meirenlian' => '美人臉',
    'yangfeise' => '楊妃色',
    'yundou' => '雲豆',
    'shihong' => '柿紅',
    'zaohong' => '棗紅',
    'juhong' => '橘紅',
    'fanhong' => '礬紅',
    'fanhong1' => '翻紅',
    'zhugan' => '豬肝',
    'pingguolv' => '蘋果綠',
    'zhanbaoqing' => '氈包青',
    'guapilv' => '瓜皮綠',
    'gelv' => '哥綠',
    'guolv' => '果綠',
    'kongquelv' => '孔雀綠',
    'zimulv' => '子母綠',
    'bocailv' => '菠菜綠',
    'yinggelv' => '鸚哥綠',
    'qiukuilv' => '秋葵綠',
    'songhualv' => '松花綠',
    'jilan1' => '積藍',
    'baoshilan' => '寶石藍',
    'bolilan' => '玻璃藍',
    'yuzilan' => '魚子藍',
    'molang' => '抹藍',
    'danhuan' => '蛋黃',
    'milahuang' => '密蠟黃',
    'jiyouhuang' => '雞油黃',
    'yuzihuang' => '魚子黃',
    'yasedanhuang' => '牙色淡黃',
    'jinjiang' => '金醬',
    'zhimajiang' => '芝麻醬',
    'biyan' => '鼻煙',
    'shanyupi' => '鱔魚皮',
    'huanghese' => '黃褐色',
    'wujin' => '烏金',
    'gutong' => '古銅',
    'tiezong' => '鐵棕',
    'yudubai' => '魚肚白',
    'conghuang' => '蔥黃',
    'doulv' => '豆綠',
    'rouhong' => '肉紅',
    'xiaqing' => '蝦青',
    'hongshanse' => '紅閃色',
    'huangshanse' => '黃閃色',
    'qingshanhong' => '青閃紅',
    'liusi' => '柳絲',
    'lvshans' => '綠閃色',
    'heilv' => '黑綠',
    'molv' => '墨綠',
    'guanshanlv' => '官閃綠',
    'shailv' => '沙綠',
    'lan' => '藍',
    'lanshanse' => '藍閃色',
    'huangshanhong' => '黃閃紅',
    'luhuase' => '蘆花色',
    'congbai' => '蔥白',
    'zishanse' => '紫閃色',
    'jiang1' => '醬',
    'zhihong' => '脂紅',
    'luoyehong' => '落葉紅',
    'wuhong' => '烏紅',
    'feihong' => '緋紅',
    'xiaohong' => '小紅',
    'lianhong' => '蓮紅',
    'muhong' => '木紅',
    'shuanghong' => '雙紅',
    'lianghong' => '亮紅',
    'xuehong' => '血紅',
    'zhehuang' => '赭黃',
    'xinghuang' => '杏黃',
    'zhihuang' => '梔黃',
    'shihuang' => '柿黃',
    'jianghuang' => '薑黃',
    'jinhuang' => '金黃',
    'nenhuang' => '嫩黃',
    'danhuang' => '丹黃',
    'mihuang' => '蜜黃',
    'minghuang' => '明黃',
    'fenhuang' => '粉黃',
    'jiguanzi' => '雞冠紫',
    'hongqing' => '紅青',
    'xiazi' => '蝦子色',
    'qinglian' => '青蓮',
    'jiangse' => '醬色',
    'tiese' => '鐵色',
    'zijiang' => '紫絳',
    'mojiang' => '墨絳',
    'hongjiang' => '紅絳',
    'lanqing' => '藍青',
    'cuilan' => '翠藍',
    'tianlan' => '天藍',
    'chaolan' => '潮藍',
    'julan' => '雎藍',
    'pulan' => '蒲藍',
    'chilan' => '赤藍',
    'hailan' => '海藍',
    'hulan' => '湖藍',
    'yuelan' => '月藍',
    'pinlan' => '品藍',
    'liufanglv' => '柳芳綠',
    'guanlv' => '官綠',
    'mailv' => '麥綠',
    'baizhilv' => '柏枝綠',
    'tanliulv' => '檀柳綠',
    'putaolv' => '葡萄綠',
    'conggenlv' => '蔥根綠',
    'chayelv' => '茶葉綠',
    'gualv' => '瓜綠',
    'minglv' => '明綠',
    'zhulv' => '竹綠',
    'yinhui' => '銀灰',
    'chuluyin' => '出爐銀',
    'dongfangliang' => '東方亮',
    'jiangchabo' => '醬茶褐',
    'zhuanhe' => '磚褐',
    'ousihe' => '藕絲褐',
    'chalvhe' => '茶綠褐',
    'jinghe' => '荊褐',
    'yinhe' => '銀褐',
    'tuohe' => '駝褐',
    'zaohe' => '棗褐',
    'sufang' => '蘇方',
    'wu' => '烏',
    'bilv' => '碧綠',
    'honghua' => '紅花',
    'tuihong' => '退紅',
    'yaqing' => '鴉青',
    'qinghuajiazi' => '青花夾紫',
    'biequn' => '鱉裙',
    'liuhuang' => '柳黃',
    'xingzihong' => '杏子紅',
    'guilianqing' => '鬼臉青',
    'jianghong' => '絳紅',
    'biyuhong' => '碧玉紅',
    'shanlv' => '閃綠',
    'xiyoutiehe' => '西洋鐵色褐',
    'biluohong' => '荸蘿紅',
    'bulaohong' => '不老紅',
    'kaohong' => '靠紅',
    'huaianhong' => '淮安紅',
    'jinghong' => '京紅',
    'yafei' => '牙緋',
    'binghong' => '并紅',
    'jianghuang1' => '江黃',
    'banghuang' => '藩黃',
    'laoxiang' => '老緗',
    'moxiang' => '墨緗',
    'yinxiang' => '銀緗',
    'mianyangqing' => '沔陽青',
    'qingmen' => '青捫',
    'jiaoqing' => '膠青',
    'jinglan' => '京藍',
    'ruanlan' => '軟藍',
    'shuanglan' => '雙藍',
    'pingpolv' => '苹婆綠',
    'jinglv' => '京綠',
    'sumo' => '蘇木',
    'qingyang' => '青陽',
    'bipiao' => '碧縹',
    'tianpiao' => '天縹',
    'gupiao' => '骨縹',
    'zhonghuang' => '中黃',
    'lvhe' => '綠褐',
    'taishi' => '太師青',
    'ti1' => '綈',
    'tuorong' => '駝茸',
    'hongzong' => '紅綜',
    'heizong' => '黑綜',
    'ehuang1' => '蛾黃',
    'sanzi' => '黲紫',
    'hedinghong' => '鶴頂紅',
    'salan' => '灑藍',
    'jiangdouhong' => '豇豆紅',
    'yanghong' => '洋紅',
];

function renderTradEnPage(array $t): string
{
    $py = $t['pinyin']; $name = $t['name']; $hex = strtoupper($t['hex']);
    $url = SITE_ORIGIN . '/traditional-colors/' . $py . '/';
    [$r, $g, $b] = hex2rgb($hex);
    [$hl, $hs, $ll] = rgb2hsl($r, $g, $b);
    [$okL, $okC, $okH] = rgb2oklch($r, $g, $b);
    [$L, $A, $B] = rgb2lab($r, $g, $b);
    $rw = contrastRatio($hex, '#FFFFFF'); $rb = contrastRatio($hex, '#000000');
    $gw = wcagLevel($rw); $gb2 = wcagLevel($rb);
    $near = nearestCssColor($hex);
    $pal = paletteForHex($hex);
    $ana = array_map(static fn($x) => hexpref((string) $x), array_slice($pal['analogous'], 0, 5));
    $lcW = apca_contrast($hex, '#FFFFFF'); $lcB = apca_contrast($hex, '#1A1A1A');
    $dePairs = '';
    $cvd = [['Protanopia', 'protanopia'], ['Deuteranopia', 'deuteranopia'], ['Tritanopia', 'tritanopia']];
    foreach ($cvd as [$lbl, $key]) {
        $comp = hexpref((string) ($pal['complementary'][0] ?? $hex));
        $de = cvd_deltaE($hex, $comp, $key);
        $dePairs .= '<tr><td>' . $lbl . ' vs complement ' . $comp . '</td><td>' . ($de === null ? '—' : number_format($de, 1)) . '</td></tr>';
    }
    $transcriptNote = str_contains($t['quote'], '转引') ? ' This record was compiled from scholarly transcription of the source inventory; the original edition check is still pending.' : '';
    $titleEn = $py . ' — a traditional Chinese color name';
    // C-15 A5（12-26 抽检刀·总管批）：条目页 SEO title 统一模板含品牌（h1 维持原语），枚现数 424。
    $titleT = ucfirst($py) . ' — Traditional Chinese Color — Analogous Colors';
    $desc = 'Reference page for ' . $py . ', a traditional Chinese color name: classical record quoted in the original Chinese, with this site’s modern sRGB approximation, computed contrast and color-vision data.' . $transcriptNote;
    $anaLinks = implode(' ', array_map(static fn($a) => '<a href="' . h(colorPageFor($a, 'en')) . '"><code>' . $a . '</code></a>', $ana));
    $badgeTrans = str_contains($t['quote'], '转引') ? ' · source transcription pending original-edition review' : '';
    $body = "\n<style>
.te-hero{display:flex;gap:18px;align-items:center;flex-wrap:wrap;margin:10px 0}
.te-sw{width:120px;height:120px;border-radius:14px;border:1px solid #0002}
.te-hanzi{font-size:44px;line-height:1.1}
.te-t{border-collapse:collapse;font-size:.9rem}.te-t td,.te-t th{border:1px solid #ddd;padding:5px 9px;text-align:left}
.te-note{background:#f6f7fb;border:1px solid #e2e5ee;border-radius:8px;padding:10px 14px;font-size:.9rem}
.te-quote{border-left:3px solid #2F6BD0;padding:6px 12px;color:#333;background:#fafafa}
</style>\n<main id=\"main\" class=\"wrap\">\n"
        . '<p style="font-size:.85rem"><a href="' . h('/traditional-colors/') . '">← All traditional Chinese colors</a> · Chinese edition: <a href="' . h('/cn/trad/' . $py . '/') . '">' . h($name) . '</a></p>'
        . '<h1>' . h($titleEn) . '</h1>'
        . '<div class="te-hero"><div class="te-sw" style="background:' . $hex . '"></div><div class="te-hanzi">' . h($name) . '</div><div><code style="font-size:1.05rem">' . $hex . '</code><br><small>' . h(tradEnCat($t['cat'])) . '</small></div></div>'
        . '<p>' . h($name) . ' (pinyin: <em>' . h($py) . '</em>) is ' . strtolower(h(tradEnCat($t['cat']))) . '. The classical record is quoted below in its original Chinese; the hex value shown is <strong>this site’s modern approximation</strong>, proposed from the term’s described semantics — historical texts name colors but never fix numeric screen values.' . $transcriptNote . '</p>'
        . '<h2>The record</h2><p class="te-quote">' . h($t['quote']) . '</p>'
        . '<p><strong>What the name conveys:</strong> ' . h($t['meaning']) . ' <small>(quoted from the site’s Chinese record; the phrase is part of the presented data, not a translation of the classical text)</small></p>'
        . (trim((string) ($t['use'] ?? '')) !== '' ? '<p><strong>Where this colour was used:</strong> ' . h($t['use']) . ' <small>(same Chinese record as above; part of the presented data)</small></p>' : '')
        . (isset(SHENGXUN[$py]) ? '<h2>Han-era sound gloss (Shiming, Liu Xi)</h2><p class="te-quote">' . h(SHENGXUN[$py]['q']) . '</p><p>' . SHENGXUN[$py]['en'] . '</p>' : '')
        . '<h2>Computed values (approximation ' . $hex . ')</h2><table class="te-t"><tr><td>HEX</td><td><code>' . $hex . '</code></td></tr><tr><td>RGB</td><td>' . $r . ', ' . $g . ', ' . $b . '</td></tr><tr><td>HSL</td><td>' . $hl . ', ' . $hs . '%, ' . $ll . '%</td></tr><tr><td>OKLCH</td><td>' . number_format($okL, 3) . ' ' . number_format($okC, 3) . ' ' . number_format($okH, 1) . '°</td></tr><tr><td>CIELAB (D65)</td><td>L* ' . number_format($L, 1) . ', a* ' . number_format($A, 1) . ', b* ' . number_format($B, 1) . '</td></tr><tr><td>Nearest named CSS color</td><td>' . h($near['name']) . ' ' . h($near['hex']) . ' (CIE76 ΔE ≈ ' . $near['dE'] . ')</td></tr></table>'
        . '<h2>Usability, measured</h2><table class="te-t"><tr><th>pair</th><th>WCAG ratio</th><th>grade</th><th>APCA (draft)</th></tr><tr><td>on white</td><td>' . number_format($rw, 2) . ':1</td><td>' . h($gw) . '</td><td>' . ($lcW === null ? '—' : 'Lc ' . number_format($lcW, 1)) . '</td></tr><tr><td>on black</td><td>' . number_format($rb, 2) . ':1</td><td>' . h($gb2) . '</td><td>' . ($lcB === null ? '—' : 'Lc ' . number_format($lcB, 1)) . '</td></tr></table>'
        . '<h2>Color-vision distance</h2><table class="te-t"><tr><th>simulation</th><th>ΔE (CIE76, D65)</th></tr>' . $dePairs . '</table><p class="te-note">ΔE below ≈ 2.3 is borderline; below ≈ 12 for meaningful pairs is a caution — user testing is authoritative. APCA values are draft-stage.</p>'
        . '<h2>Neighboring hues</h2><p>' . $anaLinks . ' — five-step analogous walk in OKLCH. Build on them: <a href="' . h('/analogous/?c=' . $hex) . '">generator</a> · <a href="' . h('/contrast/?fg=' . $hex) . '">contrast checker</a> · <a href="' . h('/safe-analogous/#p=' . strtolower($hex)) . '">safe family</a></p>'
        . '<p class="te-note"><strong>Method &amp; license:</strong> names and quotes follow the site’s Chinese registry (public-domain sources; 4th-batch records are scholarly transcriptions' . ($badgeTrans ? ' with original-edition review pending' : '') . '); the sRGB value is a modern proposal by this site, marked for review. Cite: <q>' . h($name) . ' (' . $py . ') — Analogous Colors, analogouscolors.com</q>, CC&nbsp;BY&nbsp;4.0.</p>'
        . "\n</main>\n";
    $href = '<link rel="alternate" hreflang="en" href="' . h($url) . '">' . "\n" . '<link rel="alternate" hreflang="x-default" href="' . h($url) . '">';
    $ld = json_encode(['@context' => 'https://schema.org', '@type' => 'DefinedTerm', 'name' => $name, 'alternateName' => $py, 'description' => $desc, 'url' => $url, 'inDefinedTermSet' => ['@id' => SITE_ORIGIN . '/traditional-colors/'], 'dateModified' => TRAD_EN_DATE], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $o = htmlHead('en', $titleT, $desc, $url, $href, '<script type="application/ld+json">' . $ld . '</script>' . breadcrumbJsonLd('en', $name . ' (' . $py . ')', $url, ['name' => 'Traditional Chinese colors', 'url' => SITE_ORIGIN . '/traditional-colors/']));
    $o .= '<body data-slug="tenc-' . h($py) . '">' . "\n" . siteHeader('en', '') . $body
        . '</body>' . "\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

function renderTradEnHub(int $page = 1, string $lang = 'en'): string
{
    $isEn = $lang === 'en';
    $L = $isEn ? null : (THUB_I18N[$lang] ?? null);
    if (!$isEn && $L === null) { $lang = 'en'; $isEn = true; }
    $E = static function (string $k, string $en) use ($isEn, $L): string { return $isEn ? $en : $L[$k]; };
    // M408：jp/kr 面让位真色大榜——中国色 hub 迁 /{jp|kr}/chinese-traditional-colors/（降级不删）
    $cnFace = in_array($lang, ['jp', 'kr'], true);
    $base = $isEn ? '/traditional-colors/' : ($cnFace ? '/' . $lang . '/chinese-traditional-colors/' : '/' . $lang . '/traditional-colors/');
    $pages = max(1, (int) ceil(count(TRAD) / TRAD_HUB_PER));
    $page = max(1, min($page, $pages));
    $url = $page === 1 ? $base : $base . 'page/' . $page . '/';
    $n = count(TRAD);
    $title = $E('title', 'Traditional Chinese Colors — ' . $n . ' HEX Names');
    if (!$isEn) { $title = sprintf($title, $n); }
    // M423（VLM 眼审追加）：非英支 page 后缀此前直吐原文串＝「第 %d 頁」占位符漏 sprintf；与 450 行 desc 同律补齐
    if ($page > 1) { $title .= $isEn ? ' · page ' . $page : ' ' . sprintf($L['page'], $page); }
    $title .= ' — Analogous Colors'; // C-15 A5：hub＋分页全语统一品牌尾（模板＝基串 [· page N] — Analogous Colors）
    $desc = $isEn
        ? 'A registry of ' . $n . ' traditional Chinese color names: each page quotes the classical (or textile-inventory) record in the original Chinese, states the source’s era and reliability, and proposes a modern sRGB approximation with full contrast and color-vision measurements. Transcribed records are flagged until the original edition is re-checked.' . ($page > 1 ? ' This is gallery page ' . $page . ' (' . TRAD_HUB_PER . ' colors per page).' : '')
        : sprintf($L['desc'], $n) . ($page > 1 ? sprintf($L['page'], $page) . ' (' . TRAD_HUB_PER . ').' : '');
    $byGroup = [];
    foreach (TRAD as $t) {
        $g = preg_replace('/[·(].*$/u', '', $t['cat']) ?: 'other';
        $byGroup[$g][] = $t;
    }
    ksort($byGroup);
    $flat = [];
    foreach ($byGroup as $g => $items) { foreach ($items as $t) { $flat[] = [$g, $t]; } }
    $slice = array_slice($flat, ($page - 1) * TRAD_HUB_PER, TRAD_HUB_PER);
    $groups = ''; $curG = null; $open = false;
    foreach ($slice as [$g, $t]) {
        if ($g !== $curG) {
            if ($open) { $groups .= '</div>'; }
            $groups .= '<h2>' . h($isEn ? tradEnCat((string) $g) : (($lang === 'tw' ? tradCatTw((string) $g) : $g) . ' (' . $E('catWord', 'term') . ')')) . '</h2><div class="th-grid">';
            $curG = $g; $open = true;
        }
        $nameShow = ($lang === 'tw' && isset(TRAD_TW_NAME[$t['pinyin']])) ? TRAD_TW_NAME[$t['pinyin']] : $t['name']; // C2：tw 面主形繁体（登记原形仍在 en/jp/kr 面与数据层）
        $groups .= '<a class="th-item" href="/traditional-colors/' . h($t['pinyin']) . '/"><span style="background:' . strtoupper($t['hex']) . '"></span><b>' . h($nameShow) . '</b><small>' . h($t['pinyin']) . ' · ' . strtoupper($t['hex']) . '</small></a>';
    }
    if ($open) { $groups .= '</div>'; }
    $nav = tradHubNav($page, $pages, $base, $lang);
    $body = "\n<style>
.th-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:8px;margin:8px 0 18px}
.th-item{display:flex;flex-direction:column;border:1px solid #e2e2e2;border-radius:10px;padding:8px;text-decoration:none;color:inherit;font-size:.8rem}
.th-item span{height:34px;border-radius:6px;border:1px solid #0002;margin-bottom:6px}
.th-item b{font-size:.98rem}.th-item small{color:#666;font-family:ui-monospace,monospace}
</style>\n<main id=\"main\" class=\"wrap\">\n<h1>" . h($title) . "</h1>\n"
        . '<p class="lead">' . ($isEn ? 'Chinese has kept thousands of color names through dye manuals, porcelain catalogs, embroidery ledgers and glossaries. This registry presents ' . $n . ' of them as evidence pages: <strong>the record in original Chinese, the source and its era, and a modern sRGB value proposed by this site</strong> — clearly marked as an approximation, never as an ancient standard. Entries transcribed from scholarly lists without a direct original-edition check say so on the page.' : preg_replace('/\d+/', (string) $n, sprintf($L['lead'], $n), 1)) . '</p>'
        . '<p style="font-size:.88rem">' . h($E('cnLink', 'Chinese-language edition: ')) . '<a href="' . h('/cn/traditional-colors/') . '">' . ($lang === 'tw' ? '中國傳統色' : ($lang === 'jp' ? '中国伝統色（簡体字原版）' : ($lang === 'kr' ? '중국 전통색 원판' : 'Chinese traditional colours registry'))) . '</a>' . h($isEn ? ' — same registry, native layout.' : '') . '</p>' // M421：锚字面分语，非中文面不再裸出简体串
        . (in_array($lang, ['jp', 'kr'], true) ? '<p style="font-size:.88rem">' . ($lang === 'jp' ? '本サイトの和色登録簿：<a href="/jp/traditional-colors/">日本の伝統色（和色）</a>' : '이 사이트 한국색 대장: <a href="/kr/traditional-colors/">한국 전통색 (오방색·단청)</a>') . '</p>' : '')
        . $nav
        . $groups
        . $nav
        . '<h2>' . h($E('howTitle', 'How values are made')) . '</h2><p>' . ($isEn ? 'Names and quotations follow the site’s Chinese registry (public-domain classics; the newest batch is transcribed from research literature and flagged for original-edition review). HEX values are this site’s modern readings of the terms — semantics first, then contrast-checked. Every page carries WCAG 2.2 ratios on white/black, APCA drafts, nearest CSS color with CIE76 distance, and dichromacy ΔE (Machado 2009 matrices; estimates — user testing is authoritative). CC BY 4.0 with credit.' : h($L['how'])) . '</p>'
        . "\n</main>\n";
    $ld = json_encode(['@context' => 'https://schema.org', '@type' => 'CollectionPage', 'name' => $title, 'url' => $url, 'description' => $desc, 'dateModified' => TRAD_EN_DATE], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $href = '';
    if ($page === 1) {
        foreach (array_merge(['en'], array_intersect(BAKE_KEEP, array_keys(THUB_I18N))) as $hl) {
            $altUrl = $hl === 'en' ? SITE_ORIGIN . '/traditional-colors/' : SITE_ORIGIN . '/' . $hl . '/' . (in_array($hl, ['jp', 'kr'], true) ? 'chinese-traditional-colors/' : 'traditional-colors/');
            $href .= '<link rel="alternate" hreflang="' . h(HTML_LANG[$hl]) . '" href="' . h($altUrl) . '">' . "\n";
        }
        // C-15 刀一（12-26 批二-2）：cn 真面入 page1 环（族制＝zh-Hans，与条目页 424 对环同律）
        $href .= '<link rel="alternate" hreflang="zh-Hans" href="' . h(SITE_ORIGIN . '/cn/traditional-colors/') . '">' . "\n";
        $href .= '<link rel="alternate" hreflang="x-default" href="' . h(SITE_ORIGIN . '/traditional-colors/') . '">';
    } else {
        $href = '<link rel="alternate" hreflang="' . h(HTML_LANG[$lang]) . '" href="' . h($url) . '">';
    }
    $o = htmlHead($lang, $title, $desc, $url, $href, '<script type="application/ld+json">' . $ld . '</script>');
    $o .= '<body data-slug="trahub-' . h($lang) . '">' . "\n" . siteHeader($lang, '') . $body
        . '</body>' . "\n" . siteFooter($lang) . "\n</html>\n";
    return $o;
}

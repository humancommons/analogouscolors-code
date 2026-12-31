<?php
declare(strict_types=1);
/**
 * /better/ —— C-5 差价新轴逐墙对照页（en + cn，方案批于 12-22）。
 * 数据单源＝总管区《汇报/差价表一手终审-20261222.md》：本页零新抓取、零新断言，
 * 每条引句均为终审件在册原文（对手官网自述），带 URL＋抓取日＋取证档。
 * 三轴定案口径：主轴「免费我好用」（区B体验墙两条＝差距不在价格在做实）；
 * 辅助「收费我免费」只挂区A三实锤；页尾方法区＝「好用我透明」本体。
 * 引用纪律=构建闸（better_gate）：url/fetched/quote 缺一即 BUILD FAILED；
 * 禁用名单（终审 §6.5 四格＋已下架行＋错价数字）命中即 FAIL；普世断言闸罩全页。
 * 措辞红线：尊重式——免费者明说免费，未证者明说未证；不点名被拒断言（品类化描述）。
 */

function better_walls(): array
{
    return [
        ['id' => 'coolors', 'name' => 'Coolors', 'tier' => 'A',
            'url' => 'https://coolors.co/pricing', 'fetched' => '2026-12-22', 'acq' => 'direct',
            'quote' => "«Check palette contrast» · «Check the palette contrast and all color variations» (Pro column); «Generate your palettes, up to 5 colors» (Free column)",
            'verdict' => ['en' => 'Hard paywall — contrast checking sits in the Pro column, stated on the official pricing page.',
                          'cn' => '硬价墙——对比检查列在 Pro 栏，出自官方定价页本身。'],
            'read' => ['en' => 'On their pricing page, palette contrast checking appears only under Pro, and free generation is capped at five colors. Our full N×N contrast matrix (WCAG 2.2 AA/AAA, APCA draft shown alongside) renders on every palette view, free and without an account.',
                       'cn' => '其定价页把色板对比检查整个放在 Pro 列，免费版生成上限五色的字样也在同页。我们的整板 N×N 矩阵（WCAG 2.2 AA/AAA，APCA 草案值同列标注）在每个色板视图直接给出——免费、无账号。'],
            'ours' => [ ['/contrast/', 'Contrast checker — WCAG 2.2 + APCA draft', '对比检查器（WCAG 2.2＋APCA 草案值）'],
                        ['/accessibility-checker/', 'Full-palette matrix + JSON report', '整板矩阵＋可下载报告'] ] ],
        ['id' => 'atmos', 'name' => 'Atmos', 'tier' => 'A',
            'url' => 'https://atmos.style/pricing', 'fetched' => '2026-12-22', 'acq' => 'direct',
            'quote' => "«Can I use Atmos for free? Yes, we offer a 14 day free trial for everyone, no credit card required … After that you need to upgrade to Atmos Pro to continue» (their FAQ)",
            'verdict' => ['en' => 'No permanent free tier — the vendor’s own FAQ says the trial ends and requires an upgrade.',
                          'cn' => '无永久免费档——厂商 FAQ 原文写明试用到期须升级 Pro 才能继续。'],
            'read' => ['en' => 'Their FAQ also lists «All export formats», «Shareable palettes» and «Sync with Figma» among paid-plan items. Nothing here runs on a clock: exports, shareable data files and the bulk converter stay free with no trial state and no account to expire.',
                       'cn' => '同页付费列还包含「全部导出格式」「可分享色板」「Figma 同步」。我们这边没有倒计时：导出、可分享数据文件与批量转换不设试用态、无到期账号。'],
            'ours' => [ ['/bulk-converter/', 'Bulk color converter, no signup', '批量颜色转换，零注册'],
                        ['/data/', 'Free datasets: JSON / CSV / DTCG tokens', '免费数据集（JSON/CSV/DTCG）'] ] ],
        ['id' => 'encycolorpedia', 'name' => 'Encycolorpedia', 'tier' => 'A',
            'url' => 'https://encycolorpedia.com/', 'fetched' => '2026-12-22', 'acq' => 'indexed',
            'quote' => "«User-level API access» · «Pro-level API access» · «Enterprise-level API access» (homepage copy via search index; direct fetch 403 on check day)",
            'verdict' => ['en' => 'Interface wall, not a feature wall — programmatic access is what the plans tier. We could not verify whether any webpage feature is paid (direct fetch was blocked on check day), so we do not claim it.',
                          'cn' => '接口墙，非功能墙——其套餐分层的是程序化访问。网页端功能是否收费当日直连被挡、未能一手核实，故不作该断言。'],
            'read' => ['en' => 'The distinction matters and we hold ourselves to it: «locked behind an API plan» is provable from their own copy; «their site features are paid» is not, and we will not write it. What we publish instead: signup-free machine-readable endpoints on the open web.',
                       'cn' => '这个区分必须守住：「程序化访问分层」有对方原文可证；「网页功能收费」无证，我们不写。我们发布的是：开放网页上零注册、机器可读的数据端点。'],
            'ours' => [ ['/data/', 'Open dataset landing', '数据集主页'],
                        ['/llms.txt', 'llms.txt', 'llms.txt'],
                        ['/SKILL.md', 'Agent skill file', 'Agent 说明文件'] ] ],
        ['id' => 'webaim', 'name' => 'WebAIM', 'tier' => 'B',
            'url' => 'https://webaim.org/resources/contrastchecker/', 'fetched' => '2026-12-22', 'acq' => 'direct',
            'quote' => "«This tool requires Javascript.» (page copy) + UI shows one fg/bg pair, no upload entry (first-hand structure check)",
            'verdict' => ['en' => 'Not a price wall — an experience wall. The tool is free; the ceiling is interaction: one pair at a time, and the page states it needs JavaScript.',
                          'cn' => '非价墙，是体验墙——工具免费；上限在交互：一次一对、且页面自标需要 JavaScript。'],
            'read' => ['en' => 'We say plainly: WebAIM is free, well-made, and worth bookmarking. The difference is method, not money — so we built the other method: a whole-palette matrix computed server-side that stays readable with JavaScript off, plus per-pair tools.',
                       'cn' => '明说：WebAIM 免费、做得好、值得收藏。差别不在钱，在做法——于是我们把另一种做法做了出来：服务端算好的整板矩阵，关 JS 也可读，另配两两检查工具。'],
            'ours' => [ ['/accessibility-checker/', 'Full-palette matrix, readable without JS', '整板矩阵，无 JS 可读'] ] ],
        ['id' => 'stark', 'name' => 'Stark', 'tier' => 'B',
            'url' => 'https://www.getstark.co/pricing/', 'fetched' => '2026-12-22', 'acq' => 'direct',
            'quote' => "«Launch … From $2,500 per year» (pricing page); their blog corroborates: «Even on Stark’s free individual and team Starter plans, you get the core essentials for contrast checking»",
            'verdict' => ['en' => 'Team-tier paywall, individual tier free — both halves stated by the vendor. Not a «they charge, we don’t» story.',
                          'cn' => '团队档价墙、个人档免费——两面都是厂商自述。这不是一条「他们收费我们免费」的故事。'],
            'read' => ['en' => 'Stark’s own materials show core contrast checking on free individual plans; what the $2,500+ tier adds is team automation. Our overlap with the paid tier is narrower than it looks: what we give without an account is the full-matrix view and the exportable data — no seat count, no org pricing.',
                       'cn' => 'Stark 自证个人免费档已含核心对比检查；$2,500 起加的是团队自动化。我们与付费档的真实重叠比看上去小：无账号即可拿到的，是整板矩阵视图与可导出资料——按人头计价的东西这里没有。'],
            'ours' => [ ['/contrast/', 'Pair check with APCA draft, free', '两两检查（APCA 草案值同列），免费'],
                        ['/my-palettes/', 'Save palettes locally, no account', '本地保存色板，无账号'] ] ],
    ];
}

/** 构建闸：缺件＋禁用名单＋普世断言，三重罩页。返回违规数（>0＝build 失败） */
function better_gate(): int
{
    $bad = 0;
    $forbidden = ["59.99", "2022-08-16", "Pantone", "Canva", "Polychrom", "Color.review", "Khroma", "Adobe", "Leonardo"];
    $allowed = ["Coolors", "Atmos", "Encycolorpedia", "WebAIM", "Stark"];
    foreach (better_walls() as $w) {
        foreach (["url", "fetched", "quote", "name"] as $req) {
            if (($w[$req] ?? "") === "") { echo "FAIL better@" . $w["id"] . ": missing $req\n"; $bad++; }
        }
        if (!in_array($w["name"], $allowed, true)) { echo "FAIL better@" . $w["id"] . ": competitor not allow-listed\n"; $bad++; }
        $strings = array_merge(
            [$w["quote"], $w["verdict"]["en"], $w["verdict"]["cn"], $w["read"]["en"], $w["read"]["cn"]],
            array_column($w["ours"], 1), array_column($w["ours"], 2),
            BET_VR[$w["id"]]["de"], BET_VR[$w["id"]]["es"], BET_VR[$w["id"]]["fr"], BET_VR[$w["id"]]["pt"], BET_VR[$w["id"]]["ru"],
            BET_VR[$w["id"]]["it"], BET_VR[$w["id"]]["kr"], BET_VR[$w["id"]]["jp"], BET_VR[$w["id"]]["tw"], BET_VR[$w["id"]]["id"]
        );
        foreach ($strings as $si => $sv) { if (is_array($sv)) { $strings = array_merge($strings, array_values($sv)); unset($strings[$si]); } }
        foreach ($strings as $s) {
            foreach ($forbidden as $fb) { if (stripos($s, $fb) !== false) { echo "FAIL better@" . $w["id"] . ": forbidden mention «$fb»\n"; $bad++; } }
            if (cm_universal_claim($s)) { echo "FAIL better@" . $w["id"] . ": universal claim\n"; $bad++; }
        }
    }
    foreach (better_method() as $m) {
        foreach (["en", "cn"] as $lg) {
            $s = $m[$lg] ?? "";
            foreach ($forbidden as $fb) { if (stripos($s, $fb) !== false) { echo "FAIL better@method: forbidden mention «$fb»\n"; $bad++; } }
            if (cm_universal_claim($s)) { echo "FAIL better@method: universal claim\n"; $bad++; }
        }
    }
    // 根治式收口：不逐字段列名单，整页成稿再过一遍闸（tier 语/lead/按钮标签全罩）
    foreach (array_merge(["en", "cn"], array_intersect(BAKE_KEEP, array_keys(BET_CHR))) as $lg) {
        $html = renderBetter($lg, "https://www.analogouscolors.com");
        foreach ($forbidden as $fb) { if (stripos($html, $fb) !== false) { echo "FAIL better@render/$lg: forbidden mention «$fb»\n"; $bad++; } }
        if (cm_universal_claim(strip_tags($html))) { echo "FAIL better@render/$lg: universal claim\n"; $bad++; }
    }
    return $bad;
}
/** 段四批二十四：十语判定/解读表（措辞纪律沿 en/cn：尊重式、无普世断言、禁用名单零触碰）。 */
const BET_VR = [
    'coolors' => [
        'de' => ['v' => 'Harte Bezahlschranke — die Kontrastprüfung steht laut offizieller Preisseite in der Pro-Spalte.',
                 'r' => 'Auf der Preisseite erscheint die Paletten-Kontrastprüfung nur unter Pro; die kostenlose Generierung ist auf fünf Farben begrenzt. Unsere vollständige N×N-Kontrastmatrix (WCAG 2.2 AA/AAA, APCA-Entwurf daneben ausgewiesen) wird in jeder Palettenansicht angezeigt — kostenlos und ohne Konto.'],
        'es' => ['v' => 'Muro de pago duro — la comprobación de contraste figura en la columna Pro, según la propia página de precios.',
                 'r' => 'En su página de precios, la comprobación de contraste de paletas aparece solo bajo Pro, y la generación gratuita tiene un tope de cinco colores. Nuestra matriz N×N completa (WCAG 2.2 AA/AAA, con borrador APCA junto a cada valor) se muestra en cada vista de paleta, gratis y sin cuenta.'],
        'fr' => ['v' => 'Mur payant net — la vérification de contraste figure dans la colonne Pro, sur la page tarifaire officielle.',
                 'r' => 'Sur leur page de tarifs, la vérification du contraste des palettes n’apparaît que sous Pro, et la génération gratuite est limitée à cinq couleurs. Notre matrice N×N complète (WCAG 2.2 AA/AAA, ébauche APCA affichée en regard) s’affiche dans chaque vue de palette — gratuitement, sans compte.'],
        'pt' => ['v' => 'Muro de pagamento firme — a checagem de contraste fica na coluna Pro, na própria página de preços.',
                 'r' => 'Na página de preços deles, a checagem de contraste de paletas aparece só sob Pro, e a geração gratuita tem teto de cinco cores. Nossa matriz N×N completa (WCAG 2.2 AA/AAA, rascunho APCA lado a lado) é exibida em cada visualização de paleta — grátis e sem conta.'],
        'ru' => ['v' => 'Жёсткая платная граница — проверка контраста стоит в колонке Pro официальной страницы цен.',
                 'r' => 'На их странице цен проверка контраста палитры указана только в Pro, а бесплатная генерация ограничена пятью цветами. Наша полная матрица N×N (WCAG 2.2 AA/AAA, черновой APCA рядом) показывается в каждом виде палитры — бесплатно и без аккаунта.'],
        'it' => ['v' => 'Barriera di pagamento netta — il controllo di contrasto compare nella colonna Pro della pagina prezzi ufficiale.',
                 'r' => 'Loro pagina prezzi: il controllo contrasto delle palette compare solo sotto Pro, e la generazione gratuita è limitata a cinque colori. La nostra matrice N×N completa (WCAG 2.2 AA/AAA, bozza APCA a fianco) è mostrata in ogni vista di palette — gratis e senza account.'],
        'kr' => ['v' => '완전한 결재 벽 — 대비 검사는 공식 가격표의 Pro 칸에 자리합니다.',
                 'r' => '그들 가격 페이지에서는 팔레트 대비 검사만 Pro 아래에 실려, 무료 생성은 다섯 색으로 묶여 있습니다. 저희의 완전한 N×N 대비 행렬(WCAG 2.2 AA/AAA, APCA 초안을 나란히 제시)은 모든 팔레트 보기에서 그대로 열립니다 — 무료이고 계정이 필요 없습니다.'],
        'jp' => ['v' => '明確な課金の壁 — コントラスト検査は公式価格表の Pro 欄に置かれています。',
                 'r' => '相手の価格ページではパレットのコントラスト検査が Pro 段にのみ記載され、無料生成は 5 色上限です。当サイトの完全な N×N コントラスト行列（WCAG 2.2 AA/AAA、APCA 草案値を併記）はすべてのパレット表示でそのまま開けます — 無料、アカウント不要。'],
        'tw' => ['v' => '硬性價牆——對比檢查列於官方定價頁的 Pro 欄。', 'r' => '其定價頁將色票對比檢查整列放在 Pro 之下，免費生成上限五色的字樣亦在同頁。本站完整的 N×N 對比矩陣（WCAG 2.2 AA/AAA，APCA 草稿值並列標示）在每個色票檢視直接呈現——免費、免帳號。'],
        'id' => ['v' => 'Tembok bayar yang tegas — pemeriksaan kontras berada di kolom Pro pada halaman harga resmi mereka.',
                 'r' => 'Di halaman harga mereka, pemeriksaan kontras palet hanya muncul di bawah Pro, dan pembuatan gratis dibatasi lima warna. Matriks N×N lengkap kami (WCAG 2.2 AA/AAA, draf APCA ditampilkan berdampingan) muncul di setiap tampilan palet — gratis dan tanpa akun.'],
    ],
    'atmos' => [
        'de' => ['v' => 'Kein dauerhafter Gratis-Plan — die eigene FAQ sagt: Die Testphase endet, danach ist ein Upgrade nötig.',
                 'r' => 'Ihre FAQ zählt zudem «Alle Exportformate», «Teilbare Paletten» und «Sync mit Figma» zu den Bezahl-Plänen. Bei uns läuft nichts auf Zeit: Exporte, teilbare Datendateien und der Massenkonverter bleiben ohne Teststatus und ohne Konto, das abläuft.'],
        'es' => ['v' => 'Sin nivel gratuito permanente — su propia FAQ dice que la prueba termina y exige actualización.',
                 'r' => 'Su FAQ también incluye «Todos los formatos de exportación», «Paletas compartibles» y «Sincronización con Figma» entre los planes de pago. Aquí nada corre contra reloj: las exportaciones, los archivos de datos compartibles y el conversor masivo siguen gratis, sin periodo de prueba ni cuenta que caduque.'],
        'fr' => ['v' => 'Pas d’offre gratuite permanente — leur propre FAQ dit que l’essai s’achève et qu’il faut passer au payant.',
                 'r' => 'Leur FAQ place aussi « Tous les formats d’export », « Palettes partageables » et « Sync avec Figma » dans les offres payantes. Chez nous, rien ne tourne sur une horloge : exports, fichiers de données partageables et convertisseur par lots restent gratuits, sans essai ni compte qui expire.'],
        'pt' => ['v' => 'Sem camada gratuita permanente — a própria FAQ deles diz que o teste termina e exige upgrade.',
                 'r' => 'A FAQ deles também lista «Todos os formatos de exportação», «Paletas compartilháveis» e «Sync com Figma» entre os itens pagos. Aqui nada corre contra o relógio: exportações, arquivos de dados compartilháveis e o conversor em lote seguem grátis, sem estado de teste nem conta que expira.'],
        'ru' => ['v' => 'Постоянного бесплатного тарифа нет — их собственный FAQ говорит: пробный период заканчивается, нужно обновление.',
                 'r' => 'В том же FAQ в платные пункты входят «Все форматы экспорта», «Делимые палитры» и «Синхронизация с Figma». У нас ничего не отсчитывает время: экспорт, разделяемые файлы данных и пакетный конвертер остаются бесплатными — без пробного статуса и без аккаунта, который истекает.'],
        'it' => ['v' => 'Nessun piano gratuito permanente — la loro stessa FAQ dice che la prova finisce e serve l’upgrade.',
                 'r' => 'La loro FAQ elenca anche «Tutti i formati di esportazione», «Palette condivisibili» e «Sync con Figma» tra gli item a pagamento. Da noi niente scorre su un orologio: esportazioni, file di dati condivisibili e il convertitore in blocco restano gratuiti, senza stato di prova né account che scade.'],
        'kr' => ['v' => '영구 무료 단계는 없습니다 — 본인들 FAQ가 체험 종료와 업그레이드 필요를 명시합니다.',
                 'r' => '같은 FAQ는 「모든 내보내기 형식」「공유 가능한 팔레트」「Figma 동기화」도 유료 항목에 둡니다. 저희 쪽에는 시간 제한이 없습니다: 내보내기, 공유 데이터 파일, 일괄 변환기는 체험 상태도, 만료되는 계정도 없이 무료입니다.'],
        'jp' => ['v' => '恒久的な無料枠はなし — 同社 FAQ が試用終了とアップグレード必要を明記しています。',
                 'r' => '同じ FAQ は「全エクスポート形式」「共有可能なパレット」「Figma 同期」も有料項目に並べます。当側にカウントダウンはありません — エクスポート、共有可能データファイル、一括変換は試用状態も期限切れアカウントなしで無料のままです。'],
        'tw' => ['v' => '無永久免費檔——對方 FAQ 原文寫明試用到期須升級始可繼續。', 'r' => '同頁付費列亦含「全部匯出格式」「可分享色票」「Figma 同步」。本站沒有倒數：匯出、可分享資料檔與批次轉換器不設試用狀態、無到期帳號。'],
        'id' => ['v' => 'Tidak ada tingkat gratis permanen — FAQ mereka sendiri menyebut uji coba berakhir dan wajib naik tingkat.',
                 'r' => 'FAQ mereka juga mencantumkan «Semua format ekspor», «Palet yang bisa dibagikan», dan «Sinkron dengan Figma» di antara item berbayar. Di sisi kami tidak ada yang berjalan di atas jam: ekspor, berkas data yang bisa dibagikan, dan konverter massal tetap gratis tanpa status uji coba dan tanpa akun yang kedaluwarsa.'],
    ],
    'encycolorpedia' => [
        'de' => ['v' => 'Schnittstellen-Grenze, keine Funktionsgrenze — die Pläne staffeln den programmatischen Zugriff. Ob eine Webseiten-Funktion bezahlt ist, war am Prüftag nicht einsehbar (direkter Abruf 403), daher behaupten wir das nicht.',
                 'r' => 'Die Unterscheidung zählt, und wir nehmen sie ernst: «hinter einem API-Plan gesperrt» ist am eigenen Text der Anbieter belegbar; «ihre Webseiten-Funktionen sind kostenpflichtig» nicht — das schreiben wir nicht. Was wir stattdessen veröffentlichen: maschinenlesbare Endpunkte im offenen Web, ohne Registrierung.'],
        'es' => ['v' => 'Muro de interfaz, no de funciones — lo que los planes escalonan es el acceso programático. No pudimos verificar si alguna función web es de pago (el acceso directo falló el día de la comprobación), así que no lo afirmamos.',
                 'r' => 'La distinción importa y nos atengamos a ella: «bloqueado tras un plan de API» es demostrable con su propio texto; «sus funciones web son de pago» no lo es, y no lo escribiremos. Lo que publicamos en cambio: endpoints legibles por máquina en la web abierta, sin registro.'],
        'fr' => ['v' => 'Mur d’interface, pas de fonction — ce que les offres hiérarchisent, c’est l’accès programmatique. Nous n’avons pas pu vérifier si une fonction du site est payante (requête directe bloquée le jour du contrôle) ; nous ne l’affirmons donc pas.',
                 'r' => 'La distinction compte, et nous l’appliquons à nous-mêmes : « verrouillé derrière une offre API » se prouve par leur propre texte ; « leurs fonctions web sont payantes » ne se prouve pas, et nous ne l’écrivons pas. Ce que nous publions, en revanche : des points d’accès lisibles par machine sur le web ouvert, sans inscription.'],
        'pt' => ['v' => 'Muro de interface, não de recursos — o que os planos escalonam é o acesso programático. Não foi possível verificar se algum recurso da página web é pago (requisição direta bloqueada no dia da checagem), então não afirmamos isso.',
                 'r' => 'A distinção importa e nós a cumprimos: «bloqueado atrás de um plano de API» é provável pelo texto deles; «os recursos do site são pagos» não é, e não escrevemos isso. O que publicamos, em vez disso: endpoints legíveis por máquina na web aberta, sem cadastro.'],
        'ru' => ['v' => 'Граница интерфейса, а не возможностей — тарифы дозируют программный доступ. Платная ли какая-то функция на самом сайте, проверить не удалось: в день сверки прямой запрос был заблокирован, поэтому такого утверждения мы не делаем.',
                 'r' => 'Разграничение важно, и мы его держим: «заперто за API-тарифом» доказывается их собственным текстом; «функции их сайта платные» — недоказуемо, и этого мы не пишем. Что мы публикуем вместо этого: машиночитаемые эндпоинты в открытом вебе, без регистрации.'],
        'it' => ['v' => 'Barriera di interfaccia, non di funzionalità — ciò che i piani scaglionano è l’accesso programmatico. Non abbiamo potuto verificare se qualche funzione del sito web sia a pagamento (fetch diretto bloccato nel giorno del controllo), quindi non lo affermiamo.',
                 'r' => 'La distinzione conta e la applichiamo a noi stessi: «bloccato dietro un piano API» è dimostrabile dal loro testo; «le funzioni del loro sito sono a pagamento» non lo è, e non lo scriviamo. Cosa pubblichiamo invece: endpoint leggibili da macchina sul web aperto, senza registrazione.'],
        'kr' => ['v' => '인터페이스 벽이지 기능 벽이 아닙니다 — 요금제가 가르는 것은 프로그램 접근입니다. 페이지 자체의 기능 유료 여부는 확인일 직접 차단으로 1차 검증을 못 했기에, 그 주장은 하지 않습니다.',
                 'r' => '이 구분을 저희가 먼저 지킵니다: 「API 요금제 뒤 잠김」은 상대 문구로 입증 가능하지만, 「사이트 기능이 유료」는 입증 불가하여 쓰지 않습니다. 저희가 대신 공개하는 것: 회원가입 없는, 열린 웹의 기계 가독 엔드포인트입니다.'],
        'jp' => ['v' => 'インターフェース側の壁であって機能側の壁ではありません — 課金段が分けるのはプログラム経由のアクセスです。Web ページ側の機能課金の有無は照会日に直接取得が阻まれ一手検証できなかったので、その主張はしません。',
                 'r' => 'この区切りは自らにも課します:「API 計画の後ろにロック」は相手文面で立証可能、「サイト機能が有料」は立証不能なので書きません。代わりに公開しているのは：登録不要、開かれた Web 上の機械可読エンドポイントです。'],
        'tw' => ['v' => '介面牆而非功能牆——方案分層的是程式化存取。網頁端功能是否收費，核對日直連被封未能一手查證，故不作該斷言。',
                 'r' => '這個區分我們守得嚴格：「鎖在 API 方案後」有對方原文可證；「網站功能收費」無證，不寫。我們發佈的是：開放網頁上免註冊、機器可讀的資料端點。'],
        'id' => ['v' => 'Tembok antarmuka, bukan tembok fitur — yang ditierkan rencana adalah akses terprogram. Kami belum bisa memverifikasi apakah fitur halaman web mana yang berbayar (ambil langsung diblokir pada hari pengecekan), jadi kami tidak mengklaimnya.',
                 'r' => 'Pembedaan ini penting dan kami menepatinya: «terkunci di balik rencana API» terbukti dari teks mereka sendiri; «fitur situs mereka berbayar» tidak terbukti, dan itu tidak kami tulis. Yang kami terbitkan sebagai gantinya: titik akhir terbaca mesin di web terbuka, tanpa daftar akun.'],
    ],
    'webaim' => [
        'de' => ['v' => 'Keine Preisgrenze — eine Erfahrungsgrenze. Das Werkzeug ist frei; die Decke sitzt in der Interaktion: ein Paar nach dem anderen, und die Seite verlangt ausdrücklich JavaScript.',
                 'r' => 'Klar gesagt: WebAIM ist kostenlos, gut gemacht und merkt euch die Seite. Der Unterschied ist Methode, nicht Geld — deshalb haben wir die andere Methode gebaut: eine ganze Palettenmatrix, serverseitig berechnet, ohne JavaScript lesbar, plus Werkzeuge für einzelne Paare.'],
        'es' => ['v' => 'No es muro de precio, es muro de experiencia — la herramienta es gratis; el techo está en la interacción: un par por vez, y la página declara necesitar JavaScript.',
                 'r' => 'Lo decimos claro: WebAIM es gratis, está bien hecho y vale guardarlo. La diferencia es de método, no de dinero — por eso construimos el otro método: una matriz de paleta completa calculada en el servidor, legible con JavaScript apagado, más herramientas por par.'],
        'fr' => ['v' => 'Ce n’est pas un mur de prix mais un mur d’usage — l’outil est gratuit ; le plafond est dans l’interaction : une paire à la fois, et la page affiche qu’elle requiert JavaScript.',
                 'r' => 'Disons-le net : WebAIM est gratuit, bien fait, et mérite un signet. La différence est de méthode, pas d’argent — c’est pourquoi nous avons bâti l’autre méthode : une matrice de palette entière calculée côté serveur, lisible JavaScript désactivé, plus des outils paire par paire.'],
        'pt' => ['v' => 'Não é muro de preço, é muro de experiência — a ferramenta é gratuita; o teto está na interação: um par por vez, e a página declara precisar de JavaScript.',
                 'r' => 'Dito com clareza: WebAIM é grátis, bem feito, vale o marcador. A diferença é de método, não de dinheiro — por isso construímos o outro método: uma matriz de paleta inteira calculada no servidor, legível com JavaScript desligado, além de ferramentas por par.'],
        'ru' => ['v' => 'Не ценовая — практическая граница: инструмент бесплатный; потолок в взаимодействии — по одной паре за раз, и страница прямо требует JavaScript.',
                 'r' => 'Скажем прямо: WebAIM бесплатен, хорошо сделан, стоит держать его в закладках. Разница в методе, а не в деньгах — поэтому мы построили и другой метод: полная матрица палитры, посчитанная на сервере, читаемая и без JavaScript, плюс инструменты для отдельных пар.'],
        'it' => ['v' => 'Non è una barriera di prezzo ma di esperienza — lo strumento è gratuito; il limite sta nell’interazione: una coppia alla volta, e la pagina dichiara di richiedere JavaScript.',
                 'r' => 'Detto chiaro: WebAIM è gratis, ben fatto, merita un segnalibro. La differenza è di metodo, non di denaro — per questo abbiamo costruito l’altro metodo: una matrice completa di palette calcolata lato server, leggibile con JavaScript spento, più strumenti a coppie.'],
        'kr' => ['v' => '가격 벽이 아니라 경험 벽입니다 — 도구는 무료이고, 천장은 상호작용에 있습니다: 한 번에 한 쌍, 그리고 페이지가 JS를 요구함을 스스로 밝힙니다.',
                 'r' => '분명히 말합니다: WebAIM은 무료이고, 잘 만들어졌고, 즐겨찾기할 만한 도구입니다. 차이는 돈이 아니라 방식 — 그래서 다른 방식을 하나 더 만들었습니다: 서버에서 계산한 팔레트 전체 행렬을 JS 없이도 읽을 수 있게, 여기에 한 쌍씩 검사 도구도 곁들였습니다.'],
        'jp' => ['v' => '価格の壁ではなく運用の壁です — ツールは無料、天井は操作周りにあります: 1 回 1 ペア、かつページ自身が JavaScript 必須とうたっています。',
                 'r' => 'はっきり言います: WebAIM は無料で、作りは良好で、ブックマーク価値あり。違いは金ではなく手法です — だからもう一つの手法を作りました: サーバー側で計算済みのパレット全体マトリクスを JS オフでも読める形に、加えてペア単位の検査道具も併設しています。'],
        'tw' => ['v' => '非價牆，是體驗牆——工具免費；上限在操作：一次一對，且頁面自標需要 JavaScript。',
                 'r' => '明說：WebAIM 免費、做得好、值得收藏。差別不在錢，在做法——於是我們把另一種做法做了出來：伺服器端算好的整票矩陣，關 JS 仍可讀，另配兩兩檢查工具。'],
        'id' => ['v' => 'Bukan tembok harga melainkan tembok pengalaman — alatnya gratis; langit-langitnya ada di interaksi: sepasang sekali jalan, dan halaman menyatakan butuh JavaScript.',
                 'r' => 'Kami katakan terang: WebAIM gratis, dibuat dengan baik, layak dijadikan penanda. Bedanya metode, bukan uang — karena itu kami membangun metode satunya: matriks palet utuh yang dihitung di sisi server, tetap terbaca dengan JavaScript mati, plus alat per pasangan.'],
    ],
    'stark' => [
        'de' => ['v' => 'Team-Plan hinter Zahlung, Einzel-Plan frei — beide Hälften sagen die Anbieter selbst. Keine Geschichte nach dem Muster «die zahlen, wir nicht».',
                 'r' => 'Starks eigenes Material zeigt die Kern-Kontrastprüfung bereits in den kostenlosen Einzel- und Starter-Plänen; was das Paket ab 2.500 Dollar hinzufügt, ist Team-Automatisierung. Unsere Überschneidung mit dem Bezahlplan ist kleiner als sie wirkt: ohne Konto geben wir die Vollmatrix-Ansicht und die exportierbaren Daten — Platzzahlen und Organisationspreise gibt es hier nicht.'],
        'es' => ['v' => 'Muro de pago en el nivel de equipo, gratis en el individual — ambas mitades las afirma el proveedor. No es un relato de «ellos cobran, nosotros no».',
                 'r' => 'Los propios materiales de Stark muestran la comprobación básica de contraste en los planes individuales gratuitos; lo que añade el nivel de 2.500 $ es automatización de equipos. Nuestra superposición con el nivel pago es menor de lo que parece: lo que damos sin cuenta es la vista de matriz completa y los datos exportables — por aquí no hay conteo de asientos ni precios por organización.'],
        'fr' => ['v' => 'Mur payant côté équipe, gratuité côté individuel — l’éditeur le dit des deux côtés. Ce n’est pas une histoire « eux facturent, nous non ».',
                 'r' => 'Leurs propres documents placent la vérification de contraste de base dans les offres individuelles gratuites ; ce qu’ajoute le palier à 2 500 $, c’est l’automatisation d’équipe. Notre recouvrement avec le palier payant est plus étroit qu’il n’y paraît : ce que nous donnons sans compte, c’est la vue matricielle complète et les données exportables — pas de tarification par siège ni par organisation ici.'],
        'pt' => ['v' => 'Muro de pagamento na camada de equipe, camada individual gratuita — o próprio fornecedor afirma as duas metades. Não é uma história «eles cobram, nós não».',
                 'r' => 'Os materiais da própria Stark mostram o essencial da checagem de contraste nos planos individuais gratuitos; o que a camada de US$ 2.500 acrescenta é automação de equipe. Nossa sobreposição com a camada paga é menor do que parece: o que damos sem conta é a visão de matriz completa e os dados exportáveis — contagem de assentos e preço por organização não existem aqui.'],
        'ru' => ['v' => 'Платная граница на командном уровне, индивидуальный уровень бесплатен — обе половины утверждает сам вендор. Это не история «они берут деньги, а мы нет».',
                 'r' => 'Материалы Stark показывают базовую проверку контраста уже в бесплатных индивидуальных планах; что добавляет уровень от 2 500 $ — автоматизация для команд. Наше пересечение с платным уровнем уже, чем кажется: без аккаунта мы даём полный матричный вид и выгружаемые данные — тарификации по местам или по организациям здесь нет.'],
        'it' => ['v' => 'Barriera di pagamento sul piano team, piano individuale gratuito — lo dicono entrambe le metà i materiali del fornitore. Non è una storia «loro pagano, noi no».',
                 'r' => 'I materiali di Stark mostrano il controllo di contrasto essenziale già nei piani individuali gratuiti; ciò che il piano da 2.500 $ aggiunge è l’automazione di team. La nostra sovrapposizione col piano a pagamento è più stretta di quanto appaia: senza account diamo la vista a matrice completa e i dati esportabili — conteggio dei posti e prezzi organizzativi, qui, non esistono.'],
        'kr' => ['v' => '팀 요금제는 결재 벽, 개인 요금제는 무료 — 두 쪽 모두 업체 스스로 밝힌 내용입니다. 「저희는 무료, 저쪽은 유료」 서사가 아닙니다.',
                 'r' => 'Stark 자신의 자료로 개인 무료 플랜에 기본 대비 검사가 포함됨이 확인됩니다. 2,500달러 이상이 더하는 것은 팀 자동화입니다. 저희가 유료 단계와 겹치는 실제 범위는 보이는 것보다 좁습니다: 계정 없이 드리는 것은 전체 행렬 보기와 내보내기 가능한 자료뿐 — 좌석 수나 조직 단가란 것은 이쪽에 없습니다.'],
        'jp' => ['v' => 'チーム計画は課金の壁、個人計画は無料 — 両面ともベンダー自身の記述です。「あちら有料・こちら無料」の単純話ではありません。',
                 'r' => 'Stark 自身の資料上、中核のコントラスト検査は個人無料プラン側にあります。2,500 ドル超が足すのはチーム運用の自動化です。当サイトが有料段と重なる実態は見た目より狭く、アカウントなしで得られるのは行列全体の表示と書き出し可能なデータのみ — 席数課金や組織価格はこの側に存在しません。'],
        'tw' => ['v' => '團隊檔為價牆、個人檔免費——兩面皆廠商自述。這不是「他們收費、我們免費」的故事。',
                 'r' => 'Stark 自證個人免費檔已含核心對比檢查；2,500 美元起加的是團隊自動化。本站與付費檔的真實重疊比看上去小：免帳號可取得的，是整票矩陣檢視與可匯出資料——按人數計價的東西這邊沒有。'],
        'id' => ['v' => 'Tembok bayar di tingkat tim, tingkat individu gratis — kedua sisi dinyatakan sendiri oleh vendornya. Bukan cerita «mereka berbayar, kami tidak».',
                 'r' => 'Material Stark sendiri memperlihatkan pemeriksaan kontras inti sudah ada di rencana individu gratis; yang ditambahkan tingkat di atas US$2.500 adalah otomasi tim. Tumpang susut kami dengan tingkat berbayar lebih sempit daripada kelihatannya: yang kami berikan tanpa akun adalah tampilan matriks penuh dan data yang bisa diekspor — hitungan kursi dan harga organisasi tidak ada di sini.'],
    ],
];
/** 段四批二十四：方法区十语表（四段结构与 en/cn 同义，无增删断言）。 */
const BET_M = [
    'de' => [
        ['h' => 'Wie die Zitate auf dieser Seite erhoben wurden', 'p' => 'Jede Zeile zitiert die veröffentlichte Seite des jeweiligen Anbieters selbst. Zwei Erhebungsstufen, pro Zeile angegeben: [direkt] = unser Agent rief genau diese URL ab; [Index] = aus einem Suchindex der offiziellen Seite wiederhergestellt, nachdem der direkte Abruf scheiterte — mit halber Wertung angerechnet und vor jeder Hochstufung der Behauptung erneut direkt abgerufen. Prüfdatum 2026-12-22; Preisseiten ändern sich, das Datum gehört zur Aussage.'],
        ['h' => 'Behauptungen, die wir nicht aufstellen', 'p' => 'Vier Absagen, alle aus diesem Prüfzyklus: ein Wettbewerber, dessen Gratis-Stufe wir nie gerendert sahen (nur JavaScript, die Zahlen erreichten unseren Parser nie — keine Aussage); eine Abo-Schwelle, die sich über keine offizielle Seite bestätigen ließ (nur blockierte Abrufe — keine Aussage); ein Löschdatum, das sich nur auf ein Jahr eingrenzen ließ (dann nur das Jahr — kein Tag); und ein Preis, den wir einst nach einem Drittanbieter-Blog nannten und später auf der Herstellerseite um rund 37 % zu niedrig fanden (bei uns berichtigt, hier höchstens zitiert als «ab 95 $/Jahr pro Platz, laut offizieller Supportseite, im Wandel begriffen»). Eine Aussage, die unsere eigene Prüfung nicht besteht, bekommt auf dieser Seite keinen Platz — auch wenn sie uns genützt hätte.'],
        ['h' => 'Wen wir nicht beurteilen', 'p' => 'Kostenlose Werkzeuge bleiben als kostenlos benannt (Abschnitt zwei sagt das zweimal). Nichts auf dieser Seite behauptet, eine Firma sei «schlecht» oder «überteuert»: Firmen dürfen Geld nehmen, und manches Bezahlte kauft Dinge, die wir nicht verkaufen. Die einzige Frage, die diese Seite beantwortet, ist enger — wo eine gängige Aufgabe (Palettenkontrast prüfen, Farben herausbekommen, Daten ohne Konto lesen) heute bepreist oder hinter eine Schranke gestellt ist, und was dieselbe Aufgabe auf unserer Seite des Zauns kostet.'],
        ['h' => 'Unsere eigenen Beweisseiten', 'p' => 'Der Transparenzanspruch schneidet bei uns selbst: Jede Werkzeugseite hier verlinkt eine Messung, kein Siegel — siehe unseren Contrast-Selbstprüfbericht und die weiter oben genannten reproduzierbaren Datenendpunkte. Zitieren Sie jede Zeile dieser Seite samt ihrer URL und ihres Prüfdatums; genau so haben wir alle Fremdquellen gehoben.'],
    ],
    'es' => [
        ['h' => 'Cómo se tomaron las citas de esta página', 'p' => 'Cada línea cita la página publicada de la propia empresa rival. Dos niveles de obtención, indicados por línea: [directo] = nuestro agente descargó esa URL exacta; [indexado] = texto recuperado de un índice de búsqueda de la página oficial tras fallar la descarga directa — contabilizado a medio crédito y vuelto a descargar antes de elevar la afirmación. Fecha de verificación 2026-12-22; las páginas de precios cambian, así que la fecha es parte de la afirmación.'],
        ['h' => 'Afirmaciones que nos negamos a hacer', 'p' => 'Cuatro rechazos, todos nacidos de este ciclo de auditoría: un competidor cuyo nivel gratuito nunca vimos renderizado (página solo JS, las cifras jamás llegaron a nuestro analizador — sin afirmación); un requisito de suscripción que no pudimos confirmar en ninguna página oficial (solo descargas bloqueadas — sin afirmación); una fecha de retirada que solo pudimos acotar a un año (un año, entonces — sin día); y un precio que publicamos una vez según un blog de terceros y luego hallamos unos 37 % demasiado bajo frente a la página del propio proveedor (corregido en lo nuestro, citado aquí como nada más fuerte que «desde 95 $/año por puesto, declarado en la página oficial de soporte, sujeto a cambios»). Si una afirmación no pasa nuestra propia comprobación, no merece estar en esta página — aunque nos conviniera.'],
        ['h' => 'A quién no juzgamos', 'p' => 'Las herramientas gratuitas siguen nombradas como gratuitas (la sección dos lo dice dos veces). Nada en esta página afirma que ninguna empresa sea «mala» o «cara de más»: las empresas pueden cobrar, y varios ítems de pago compran cosas que nosotros no vendemos. La única pregunta que responde esta página es más estrecha: dónde una tarea común (comprobar el contraste de una paleta, sacar colores, leer datos sin cuenta) está hoy tarificada o tras un muro, y qué cuesta esa misma tarea de nuestro lado de la cerca.'],
        ['h' => 'Nuestras propias páginas de evidencia', 'p' => 'La transparencia se corta primero a sí misma: cada página de herramienta enlaza una medición, no una insignia — vea nuestro informe de autoauditoría de contraste y los endpoints de datos reproducibles citados arriba. Cite cualquier línea de esta página con su URL y su fecha de comprobación; así es exactamente como nosotros buscamos las fuentes ajenas.'],
    ],
    'fr' => [
        ['h' => 'Comment les citations de cette page ont été relevées', 'p' => 'Chaque ligne cite la page publiée du concurrent lui-même. Deux régimes d’obtention, précisés ligne à ligne : [direct] = notre agent a récupéré cette URL exacte ; [indexé] = texte retrouvé dans un index de recherche de la page officielle après échec de la récupération directe — compté pour moitié et re-récupéré avant toute montée en force de l’assertion. Date de vérification 2026-12-22 ; les pages tarifaires bougent, la date fait donc partie de l’assertion.'],
        ['h' => 'Les affirmations que nous refusons d’écrire', 'p' => 'Quatre refus, tous nés de ce cycle d’audit : un concurrent dont nous n’avons jamais vu le niveau gratuit s’afficher (page uniquement JS, les chiffres n’ont jamais atteint notre analyseur — aucune affirmation) ; une exigence d’abonnement impossible à confirmer sur une quelconque page officielle (seuls des accès bloqués — aucune affirmation) ; une date de retrait que nous ne pouvions resserrer qu’à l’année (l’année, alors — pas le jour) ; et un prix publié jadis d’après un blog tiers, trouvé ensuite trop bas d’environ 37 % face à la page de l’éditeur (corrigé chez nous, cité ici rien au-delà de « à partir de 95 $/an par siège, indiqué sur la page officielle de support, sujet à changement »). Une affirmation qui échoue à notre propre contrôle n’a pas sa place sur cette page — même quand elle nous avantagerait.'],
        ['h' => 'Qui nous ne jugeons pas', 'p' => 'Les outils gratuits restent nommés comme gratuits (la section deux le dit deux fois). Rien sur cette page n’affirme qu’une entreprise est « mauvaise » ou « trop chère » : les entreprises peuvent facturer, et plusieurs items payants achètent des choses que nous ne vendons pas. La seule question à laquelle cette page répond est plus étroite — où une tâche courante (vérifier le contraste d’une palette, sortir des couleurs, lire des données sans compte) est aujourd’hui tarifée ou murée, et ce que coûte la même tâche de notre côté de la barrière.'],
        ['h' => 'Nos propres pages de preuve', 'p' => 'L’exigence de transparence se coupe d’abord elle-même : chaque page d’outil d’ici lie une mesure, pas un badge — voyez notre rapport d’auto-audit de contraste et les points d’accès de données reproductibles cités plus haut. Citez toute ligne de cette page avec son URL et sa date de vérification ; c’est exactement ainsi que nous avons sourcé.'],
    ],
    'pt' => [
        ['h' => 'Como as citações desta página foram obtidas', 'p' => 'Cada linha cita a página publicada da própria concorrente. Dois regimes de coleta, indicados linha a linha: [direto] = nosso agente baixou exatamente aquela URL; [indexado] = texto recuperado de um índice de busca da página oficial depois de falhar a coleta direta — contabilizado por meio crédito e recoletado antes de qualquer promoção da afirmação. Data de conferência 2026-12-22; páginas de preço mudam, então a data é parte da afirmação.'],
        ['h' => 'Afirmações que nos recusamos a escrever', 'p' => 'Quatro recusas, todas nascidas deste ciclo de auditoria: um concorrente cujo nível gratuito nunca vimos renderizar (página só JS, os números jamais chegaram ao nosso parser — sem afirmação); um requisito de assinatura que não conseguimos confirmar em nenhuma página oficial (apenas coletas bloqueadas — sem afirmação); uma data de remoção que só pudemos estreitar até o ano (o ano, então — sem dia); e um preço que publicamos certa vez por blog de terceiros e achamos depois cerca de 37% abaixo da página do próprio fornecedor (corrigido do nosso lado, citado aqui nada além de «a partir de US$ 95/ano por assento, declarado na página oficial de suporte, sujeito a mudança»). Se uma afirmação não passa na nossa própria checagem, não merece lugar nesta página — mesmo quando nos favoreceria.'],
        ['h' => 'Quem não julgamos', 'p' => 'Ferramentas gratuitas continuam nomeadas como gratuitas (a seção dois diz isso duas vezes). Nada nesta página afirma que qualquer empresa seja «ruim» ou «cara demais»: empresas podem cobrar, e vários itens pagos compram coisas que não vendemos. A única pergunta que esta página responde é mais estreita — onde uma tarefa comum (checar contraste de paleta, exportar cores, ler dados sem conta) está hoje precificada ou atrás de muro, e quanto custa a mesma tarefa do nosso lado da cerca.'],
        ['h' => 'Nossas próprias páginas de evidência', 'p' => 'O corte da transparência corta primeiro a nós mesmos: cada página de ferramenta aqui linka uma medição, não um selo — veja nosso relatório de autoauditoria de contraste e os endpoints de dados reproduzíveis citados acima. Cite qualquer linha desta página com sua URL e data de conferência; foi exatamente assim que buscamos as fontes alheias.'],
    ],
    'ru' => [
        ['h' => 'Как снимались цитаты с этой страницы', 'p' => 'Каждая строка цитирует опубликованную страницу самого конкурента. Два способа получения, указаны построчно: [прямой] = наш агент получил ровно этот URL; [из индекса] = текст восстановлен из поискового индекса официальной страницы, когда прямой запрос не удался — засчитан вполовину и перезапрошен перед любым усилением утверждения. Дата сверки 2026-12-22; страницы цен меняются, поэтому дата — часть утверждения.'],
        ['h' => 'Утверждения, которые мы отказываемся писать', 'p' => 'Четыре отказа, все родом из этого цикла проверки: конкурент, чей бесплатный уровень мы так и не увидели отрисованным (страница только на JS, цифры не дошли до нашего парсера — без утверждения); условие подписки, которое не удалось подтвердить ни на одной официальной странице (только заблокированные запросы — без утверждения); дату удаления, которую удалось сузить лишь до года (значит, только год — без дня); и цену, однажды опубликованную по стороннему блогу и впоследствии найденную примерно на 37% заниженной против страницы самого вендора (у нас исправлено, здесь процитировано не сильнее чем «от 95 $/год за место, по официальной странице поддержки, возможно изменение»). Если утверждение не проходит нашу собственную проверку, оно не попадает на эту страницу — даже когда было бы нам выгодно.'],
        ['h' => 'Кого мы не судим', 'p' => 'Бесплатные инструменты так и называются бесплатными (раздел два говорит об этом дважды). Ничто на этой странице не утверждает, что какая-то компания «плохая» или «слишком дорогая»: компании вправе брать деньги, и часть платных пунктов покупает то, чего мы не продаём. Единственный вопрос, на который отвечает страница, уже: где привычная работа (проверить контраст палитры, выгрузить цвета, читать данные без аккаунта) сегодня тарифицирована или спрятана за стеной — и сколько та же работа стоит по нашу сторону забора.'],
        ['h' => 'Наши собственные страницы-доказательства', 'p' => 'Прозрачность в первую очередь режет нас самих: каждая страница инструмента здесь ссылается на измерение, а не на значок — см. наш отчёт самостоятельной аудиторской проверки контраста и воспроизводимые эндпоинты данных, названные выше. Цитируя любую строку этой страницы, приводите её URL и дату сверки — именно так мы собирали чужие источники.'],
    ],
    'it' => [
        ['h' => 'Come sono state raccolte le citazioni di questa pagina', 'p' => 'Ogni riga cita la pagina pubblicata dal concorrente stesso. Due regimi di raccolta, indicati per riga: [diretta] = il nostro agente ha scaricato esattamente quell’URL; [da indice] = testo recuperato da un indice di ricerca della pagina ufficiale dopo il fallimento del fetch diretto — contato a mezzo credito e rifetchato prima di ogni promozione dell’affermazione. Data di verifica 2026-12-22; le pagine dei prezzi cambiano, quindi la data fa parte dell’affermazione.'],
        ['h' => 'Affermazioni che rifiutiamo di fare', 'p' => 'Quattro rifiuti, tutti nati da questo ciclo di verifica: un concorrente del quale non abbiamo mai visto renderizzare il livello gratuito (pagina solo JS, i numeri non hanno mai raggiunto il nostro parser — nessuna affermazione); un requisito di abbonamento che non abbiamo potuto confermare su nessuna pagina ufficiale (solo fetch bloccati — nessuna affermazione); una data di rimozione che siamo riusciti a stringere solo all’anno (allora l’anno — non il giorno); e un prezzo che pubblicammo una volta da un blog di terzi e trovammo poi basso di circa il 37% rispetto alla pagina del fornitore (corretto da noi, qui citato niente di più forte di «da 95 $/anno per postazione, dichiarato sulla pagina ufficiale di supporto, soggetto a variazione»). Se un’affermazione non passa il nostro stesso controllo, non ha posto su questa pagina — anche quando ci avvantaggerebbe.'],
        ['h' => 'Chi non stiamo giudicando', 'p' => 'Gli strumenti gratuiti restano nominati come gratuiti (la sezione due lo dice due volte). Niente su questa pagina afferma che qualche azienda sia «cattiva» o «sovraprezzata»: le aziende possono far pagare, e diversi item a pagamento comprano cose che noi non vendiamo. L’unica domanda a cui questa pagina risponde è più ristretta — dove un compito comune (controllare il contrasto di una palette, esportare colori, leggere dati senza account) è oggi tariffato o murato, e quanto costa lo stesso compito dalla nostra parte della rete.'],
        ['h' => 'Le nostre pagine di prova', 'p' => 'Il taglio della trasparenza taglia per prima noi stessi: ogni pagina di strumento qui linka una misurazione, non un badge — vedi il nostro rapporto di auto-audit del contrasto e gli endpoint di dati riproducibili citati sopra. Cita ogni riga di questa pagina con il suo URL e la sua data di verifica; è esattamente così che abbiamo cercato le fonti altrui.'],
    ],
    'kr' => [
        ['h' => '이 쪽의 인용을 채증한 방식', 'p' => '모든 줄은 경쟁사 스스로 공개한 쪽을 따릅니다. 채증 두 등급을 줄마다 밝힙니다: [직접 수집] = 당대리인이 바로 그 URL을 가져왔습니다; [색인본] = 직접 수집이 실패한 뒤 공식 쪽의 검색 색인에서 되살린 글로, 인용을 절반으로 계산하고 주장을 올리기 전 반드시 재수집합니다. 확인일 2026-12-22; 가격 쪽은 바뀌므로 날짜 자체가 주장의 일부입니다.'],
        ['h' => '쓰지 않기로 한 주장들', 'p' => '네 번의 거절, 모두 이번 심사 주기에서 나왔습니다: 한 경쟁사의 무료 단계는 끝내 렌더링을 보지 못했습니다(JS 쪽이라 숫자가 분석기에 닿지 않음 — 주장 없음); 한 구독 문턱은 어떤 공식 쪽에서도 확인하지 못했습니다(차단 기록만 — 주장 없음); 한 삭제 시기는 해까지만 좁힐 수 있었습니다(그럼 해만 — 날은 안 씀); 그리고 한때 남의 블로그를 따라 실었던 가격은 제조사 본인 쪽과 견주어 약 37% 낮았음을 나중에 알았습니다(저희 쪽은 바로잡았고, 여기서는 기껏해야 「공식 지원 쪽 기재: 좌석당 연 95달러부터, 변동 가능」까지만 씁니다). 저희 조사를 통과하지 못한 문장은 이 쪽에 오르지 못합니다.'],
        ['h' => '우리는 누구를 심판하지 않는가', 'p' => '무료 도구는 이 쪽에서도 무료로 불립니다(위 두 대목이 그렇습니다). 이 쪽 어디에도 어느 회사가 「나쁘다」거나 「터무니없이 비싸다」는 말이 없습니다: 회사는 돈을 받을 권리가 있고, 일부 유료 항목은 저희가 팔지 않는 것을 삽니다. 이 쪽이 답하는 질문은 더 좁습니다 — 흔한 일(팔레트 대비 점검, 색 내보내기, 계정 없이 데이터 읽기)이 오늘 어디에서 가격이나 문턱에 막혀 있고, 같은 일이 저희 울타리 이편에서 어떤 조건인가, 그것뿐입니다.'],
        ['h' => '저희 자신의 증거 쪽', 'p' => '투명이라는 칼은 일단 저희부터 겨눕니다: 이 쪽의 모든 도구 연결은 증서가 아니라 측정물을 가리킵니다 — 저희 대비 자기진단 보고와 위의 재현 가능한 데이터 엔드포인트를 보십시오. 이 쪽의 어느 줄이든 인용할 때는 그 쪽의 URL과 확인일을 함께 얹어 주십시오 — 저희가 남을 인용한 방식이 바로 그것입니다.'],
    ],
    'jp' => [
        ['h' => 'この頁の引用をとった方法', 'p' => 'すべての行は競合各社自身が公開したページを引いています。取得は 2 段階で行ごとに明示: [直接取得] = 当エージェントがまさにその URL を取得; [索引経由] = 直接取得が失敗した後、公式ページの検索インデックスから復元した文言で、引用は半額計算とし、主張を上げる前に必ず再取得します。照査日 2026-12-22; 価格ページは動くので、日付自体が主張の一部です。'],
        ['h' => '書かないと決めた主張', 'p' => '四度の拒否、すべてこの審査周期で出たもの: ある競合の無料枠はついに描画を見られず(JS のみで数字がパーサに届かない — 主張なし); ある購読条件はいかなる公式ページでも確認不能(ブロック記録のみ — 主張なし); ある撤去日は年までしか窄めず(ならば年だけ — 日は書かない); かつて第三者ブログで載せた価格を后来自社ページと較べ約 37% 安いと判明(当方は是正済み、ここでの記載は「公式サポート頁記載：席当たり年 95 ドルから・変動あり」まで)。自前の照査を通らない文はこの頁に載せません。'],
        ['h' => '裁かない対象', 'p' => '無料の道具はこの頁でも無料と名乗ります(上区二か所がそう述べる)。この頁のどこにも、どの会社が「悪い」「法外だ」という文はありません: 企業は課金してよいし、有料項目のなかには当サイトが売らないものも買えます。この頁が答える問いはずっと狭く — よくある作業(パレット対比の検証、色を書き出す、アカウントなしでデータを読む)が今日どこで価格や門に阻まれ、同じ作業が当側の柵の内側でどんな条件か、ただそれだけです。'],
        ['h' => '当サイト自身の証拠ページ', 'p' => '透明性という刃はまず己に向かいます: この頁の各ツールリンクは認定証ではなく実測物を指します — 当コントラスト自己監査レポートと上記の再現可能なデータエンドポイントを見てください。この頁の一行を引くときは、その URL と照査日をそえてください — 他を引くとき、当方もそうしました。'],
    ],
    'tw' => [
        ['h' => '本頁引句如何取證', 'p' => '每一行都引對方自己發佈的頁面。取證分兩檔、逐行標注：【直抓】＝代理直連該 URL；【索引件】＝直連失敗後自官方頁搜尋索引快照取得——引用降半檔、升檔前須再直抓。核對日 2026-12-22；定價頁會變，日期本身就是斷言的一部分。'],
        ['h' => '我們拒絕寫下的斷言', 'p' => '四次拒絕，都出自這輪終審：其一，某競品免費頁純 JS 渲染、數字進不了解析器——不寫；其二，某訂閱門檻無法從任何官方頁證實（只有被封記錄）——不寫；其三，某移除日期只能收窄到年份——那就只寫年份；其四，我們曾按第三方部落格報過一個價，回官方頁核出低了約 37%——已勘正，此處至多寫「官方支援頁現行 $95/年起・按席位・或有變動」。斷言過不了自家核對，就不配上本頁——哪怕它明明對我們有利。'],
        ['h' => '我們不在這裡評判什麼', 'p' => '免費者在本頁照舊以免費之名出現（上區兩條即如此）。本頁沒有任何一句稱誰「爛」或「貴得離譜」：公司有權收費，且部分付費項買的東西我們並不出售。本頁只答一個更窄的問題——那些最常見的差事（整票對比、把顏色導出去、免帳號讀數據）今天被什麼擋住，以及同樣的活兒在我們這一側是什麼條件。'],
        ['h' => '我們自己的證據頁', 'p' => '透明這把刀先切自己：本頁每個工具連結指向的是測量件而非證書——見我們的對比度自證報告與上文可複現的資料端點。引用本頁任何一行，請帶上它自己的 URL 與核對日——我們引別人時就是這樣做的。'],
    ],
    'id' => [
        ['h' => 'Cara kutipan di halaman ini diambil', 'p' => 'Tiap baris mengutip halaman terbitan perusahaan pesaing itu sendiri. Dua tingkat perolehan, dinyatakan per baris: [langsung] = agen kami mengambil persis URL itu; [terindeks] = teks yang dipulihkan dari indeks pencarian halaman resmi setelah pengambilan langsung gagal — dihitung setengah kredit dan diambil ulang sebelum klaimnya dinaikkan. Tanggal cek 2026-12-22; halaman harga bergerak, jadi tanggal adalah bagian dari klaim.'],
        ['h' => 'Klaim yang kami tolak untuk ditulis', 'p' => 'Empat penolakan, semuanya lahir dari siklus audit ini: sebuah pesaing yang tingkat gratisnya tidak pernah kami lihat tampil (halaman JS-saja, angkanya tidak pernah sampai ke parser kami — tanpa klaim); syarat langganan yang tidak bisa kami konfirmasi lewat halaman resmi mana pun (hanya pengambilan yang terblokir — tanpa klaim); tanggal penghapusan yang hanya bisa kami persempit sampai tahun (ya tahunnya saja — tanpa hari); dan satu harga yang pernah kami muat dari blog pihak ketiga lalu belakangan kami temukan sekitar 37% terlalu rendah dibanding halaman vendornya sendiri (dikoreksi di sisi kami, dikutip di sini tidak lebih kuat dari «mulai $95/tahun per kursi, sebagaimana dinyatakan di halaman dukungan resmi, dapat berubah»). Bila sebuah klaim gagal lolos cek kami sendiri, ia tidak berhak tampil di halaman ini — bahkan ketika klaim itu menguntungkan kami.'],
        ['h' => 'Siapa yang tidak kami adili', 'p' => 'Perkakas gratis tetap disebut sebagai gratis (bagian dua mengatakannya dua kali). Tidak ada satu pun di halaman ini yang menyatakan perusahaan mana pun «buruk» atau «kemahalan»: perusahaan boleh menagih, dan beberapa item berbayar membeli hal yang tidak kami jual. Satu-satunya pertanyaan yang dijawab halaman ini lebih sempit — di mana pekerjaan umum (cek kontras palet, mengeluarkan warna, membaca data tanpa akun) hari ini dipatok harga atau dikurung tembok, dan berapa biaya pekerjaan yang sama di sisi kami pagar.'],
        ['h' => 'Halaman bukti kami sendiri', 'p' => 'Tuntutan transparan memotong ke diri kami lebih dulu: tiap halaman perkakas di sini menautkan pengukuran, bukan lencana — lihat laporan audit-bandingkan-kami sendiri dan titik akhir data yang dapat direproduksi yang dikutip di atas. Kutip baris mana pun dari halaman ini beserta URL dan tanggal cek-nya; persis begitulah kami menyadur sumber pihak lain.'],
    ],
];
// BET_M-TAIL-MARKER

/** 段四批二十四：chrome 十语表 + 工具锚名九键表（锚名=链接文字，法名原文口径外的自定短名）。 */
const BET_CHR = [
    'de' => [
        'title' => 'Kostenlos und voll nutzbar: Wand-für-Wand-Vergleich mit datierten Zitaten | Analogous Colors',
        'tH' => '„Gratis und voll nutzbar“ — die Wände, mit Belegen',
        'desc' => 'Jede Aussage zitiert die eigene Seite des Wettbewerbers, mit URL und Prüfdatum; kostenlose Werkzeuge werden als kostenlos benannt, unbelegte Aussagen bleiben weg. Drei Preiswände und zwei Erfahrungsmauern, Zeile für Zeile.',
        'lead' => 'Diese Seite führt keinen Streit über Preise — sie tut etwas Engeres und Nachprüfbareres: sie legt für jede Wand das Zitat von der Herstellerseite selbst, dazu URL, Prüfdatum und Erhebungsart. Preise ändern sich; deshalb steht das Datum neben jedem Satz. Wenn unsere Prüfung veraltet, ist diese Seite das Erste, was schlecht aussieht.',
        'tierAh' => 'Wo die Mauer aus Geld ist', 'tierAl' => 'Drei Aussagen, alle auf den eigenen Seiten der Firmen genannt, alle mit Datum zitiert. Nur diese behalten wir aus einer längeren Liste — alles, was unsere Prüfung nicht bestand, steht unten bei „Behauptungen, die wir nicht aufstellen“, nicht hier.',
        'tierBh' => 'Wo die Mauer aus Machart ist — und sie sind kostenlos', 'tierBl' => 'Die härtere und ehrlichere Achse: diese Werkzeuge kosten nichts. Der Unterschied, den wir zeigen, ist die Machart — wie viele Farben auf einmal, ob es ohne JavaScript läuft, ob ein Konto im Weg steht.',
        'acqD' => '[direkt]', 'acqI' => '[Index · halbe Wertung]',
        'srcL' => 'Quelle: ', 'chkL' => 'geprüft ', 'vrdL' => 'Befund: ', 'oursL' => 'Auf unserer Seite: ',
        'methH' => 'Methodik — Teil der Seite, nicht Kleingedrucktes', 'relL' => 'Verwandt: ',
        'home' => 'Startseite (mit dem Selbstprüf-Siegel)', 'report' => 'Unser Contrast-Selbstprüfbericht', 'scale' => 'Kontrast-Zielskala',
    ],
    'es' => [
        'title' => 'Gratis y plenamente usable: comparación muro a muro con citas fechadas | Analogous Colors',
        'tH' => '«Gratis y plenamente usable» — los muros, con recibos',
        'desc' => 'Cada afirmación cita la página propia del competidor, con URL y fecha de verificación; las herramientas gratuitas se nombran gratuitas, las afirmaciones sin prueba se quedan fuera. Tres muros de precio y dos de experiencia, línea a línea.',
        'lead' => 'Esta página no riñe sobre precios — hace algo más estrecho y comprobable: alinea «qué paso está bloqueado, en quién», con una cita verbatim de la página de cada empresa por línea, más URL y fecha. Los precios cambian; por eso la fecha está junto a cada frase. Cuando nuestra comprobación envejezca, esta página será lo primero en quedar mal.',
        'tierAh' => 'Dónde el muro está hecho de dinero', 'tierAl' => 'Tres afirmaciones, todas dichas en las páginas de las propias empresas y todas citadas con fecha. Conservamos solo estas de una lista más larga — todo lo que no pasó nuestra comprobación está abajo en «Afirmaciones que nos negamos a hacer», no aquí.',
        'tierBh' => 'Dónde el muro está hecho de método — y son gratis', 'tierBl' => 'El eje más duro y más honesto: estas herramientas no cuestan nada. La brecha que mostramos es de método — cuántos colores a la vez, si funciona sin JavaScript, si un usuario se interpone.',
        'acqD' => '[directo]', 'acqI' => '[indexado · medio crédito]',
        'srcL' => 'Fuente: ', 'chkL' => 'comprobado ', 'vrdL' => 'Veredicto: ', 'oursL' => 'De nuestro lado: ',
        'methH' => 'Metodología — parte de la página, no letra pequeña', 'relL' => 'Relacionado: ',
        'home' => 'Inicio (con la insignia de autoauditoría)', 'report' => 'Nuestro informe de autoauditoría de contraste', 'scale' => 'Escala de color con contraste objetivo',
    ],
    'fr' => [
        'title' => 'Gratuit et pleinement utilisable : comparaison mur à mur avec citations datées | Analogous Colors',
        'tH' => '« Gratuit et pleinement utilisable » — les murs, avec les preuves',
        'desc' => 'Chaque affirmation cite la page du concurrent lui-même, avec URL et date de vérification ; les outils gratuits sont dits gratuits, les affirmations non prouvées restent hors jeu. Trois murs de prix et deux murs d’usage, ligne à ligne.',
        'lead' => 'Cette page ne cherche pas la querelle des prix — elle fait plus étroit et plus vérifiable : elle aligne « quelle étape est bloquée, chez qui », une citation verbatim de la page de chaque entreprise par ligne, avec URL et date de vérification. Les prix bougent ; c’est pourquoi la date borde chaque phrase. Quand notre contrôle aura pris son âge, cette page sera la première à faire mauvaise figure.',
        'tierAh' => 'Là où le mur est fait d’argent', 'tierAl' => 'Trois affirmations, toutes dites sur les pages des intéressés, toutes citées avec date. Nous ne gardons que celles-ci d’une liste plus longue — tout ce qui a échoué à notre contrôle est plus bas dans « Les affirmations que nous refusons d’écrire », pas ici.',
        'tierBh' => 'Là où le mur est fait de méthode — et ils sont gratuits', 'tierBl' => 'L’axe plus dur et plus honnête : ces outils ne coûtent rien. L’écart que nous montrons est de méthode — combien de couleurs à la fois, si cela fonctionne sans JavaScript, si un compte se dresse en travers.',
        'acqD' => '[direct]', 'acqI' => '[indexé · demi-crédit]',
        'srcL' => 'Source : ', 'chkL' => 'vérifié le ', 'vrdL' => 'Constat : ', 'oursL' => 'De notre côté : ',
        'methH' => 'Méthodologie — partie intégrante de la page, pas des mentions légales', 'relL' => 'En lien : ',
        'home' => 'Accueil (avec le badge d’auto-audit)', 'report' => 'Notre rapport d’auto-audit de contraste', 'scale' => 'Échelle de couleurs à contraste visé',
    ],
    'pt' => [
        'title' => 'Grátis e plenamente utilizável: comparação muro a muro com citações datadas | Analogous Colors',
        'tH' => '«Grátis e plenamente utilizável» — os muros, com recibos',
        'desc' => 'Cada afirmação cita a própria página da concorrente, com URL e data de conferência; ferramentas gratuitas são nomeadas gratuitas, afirmações não provadas ficam de fora. Três muros de preço e dois de experiência, linha a linha.',
        'lead' => 'Esta página não riça sobre preços — faz algo mais estreito e conferível: alinha «qual passo está bloqueado, em quem», uma citação verbatim da página de cada empresa por linha, com URL e data de conferência. Preços mudam; por isso a data fica ao lado de cada frase. Quando nossa checagem envelhecer, esta página será a primeira a ficar mal na foto.',
        'tierAh' => 'Onde o muro é feito de dinheiro', 'tierAl' => 'Três afirmações, todas ditas nas páginas das próprias empresas e todas citadas com data. Destas guardamos apenas três de uma lista maior — tudo o que falhou na nossa checagem está abaixo em «Afirmações que nos recusamos a escrever», não aqui.',
        'tierBh' => 'Onde o muro é feito de método — e eles são grátis', 'tierBl' => 'O eixo mais duro e mais honesto: essas ferramentas não custam nada. A lacuna que mostramos é de método — quantas cores de uma vez, se roda sem JavaScript, se uma conta fica no caminho.',
        'acqD' => '[direto]', 'acqI' => '[indexado · meio crédito]',
        'srcL' => 'Fonte: ', 'chkL' => 'conferido em ', 'vrdL' => 'Veredicto: ', 'oursL' => 'Do nosso lado: ',
        'methH' => 'Metodologia — parte da página, não letra miúda', 'relL' => 'Relacionado: ',
        'home' => 'Início (com o selo de autoauditoria)', 'report' => 'Nosso relatório de autoauditoria de contraste', 'scale' => 'Escala de cor com contraste-alvo',
    ],
    'ru' => [
        'title' => 'Бесплатно и полностью работоспособно: сравнение по стенам, с цитатами и датами | Analogous Colors',
        'tH' => '«Бесплатно и полностью работоспособно» — стены с квитанциями',
        'desc' => 'Каждое утверждение цитирует собственную страницу конкурента, с URL и датой сверки; бесплатные инструменты названы бесплатными, недоказанное не пишется. Три ценовые стены и две практические — построчно.',
        'lead' => 'Эта страница не торгуется о ценах — она делает дело уже и проверяемее: выкладывает «где шаг перекрыт и у кого», по одной дословной цитате со страницы самой компании на строку, плюс URL и дата сверки. Цены меняются; потому дата стоит рядом с каждым предложением. Когда наша сверка устареет, эта страница похудеет первой.',
        'tierAh' => 'Где стена сделана из денег', 'tierAl' => 'Три утверждения — все сказаны на собственных страницах компаний и все приведены с датой. Из длинного списка мы оставили только эти; всё, что не прошло нашу проверку, лежит ниже в разделе «Утверждения, которые мы отказываемся писать», а не здесь.',
        'tierBh' => 'Где стена сделана из подхода — и они бесплатны', 'tierBl' => 'Ось потвёрже и почестнее: эти инструменты ничего не стоят. Показанный нами разрыв — про метод: сколько цветов разом, работает ли без JavaScript, стоит ли аккаунт поперёк дороги.',
        'acqD' => '[прямой]', 'acqI' => '[из индекса · вполовину]',
        'srcL' => 'Источник: ', 'chkL' => 'сверено ', 'vrdL' => 'Вывод: ', 'oursL' => 'По нашу сторону: ',
        'methH' => 'Методика — часть страницы, а не мелкий шрифт', 'relL' => 'Связано: ',
        'home' => 'Главная (со знаком самопроверки)', 'report' => 'Наш отчёт самопроверки контраста', 'scale' => 'Шкала цветов с целевым контрастом',
    ],
    'it' => [
        'title' => 'Gratis e pienamente utilizzabile: confronto muro per muro con citazioni datate | Analogous Colors',
        'tH' => '«Gratis e pienamente utilizzabile» — i muri, con le ricevute',
        'desc' => 'Ogni affermazione cita la pagina del concorrente stesso, con URL e data di verifica; gli strumenti gratuiti sono detti gratuiti, le affermazioni non provate restano fuori. Tre barriere di prezzo e due di esperienza, riga per riga.',
        'lead' => 'Questa pagina non litiga sui prezzi — fa una cosa più stretta e più verificabile: allinea «quale passo è bloccato, presso chi», una citazione verbatim dalla pagina di ogni azienda per riga, con URL e data di verifica. I prezzi cambiano; per questo la data sta accanto a ogni frase. Quando il nostro controllo invecchia, questa pagina è la prima a far brutta figura.',
        'tierAh' => 'Dove il muro è fatto di denaro', 'tierAl' => 'Tre affermazioni, tutte dette sulle pagine delle stesse aziende, tutte citate con data. Teniamo solo queste da una lista più lunga — tutto ciò che non ha passato il nostro controllo sta sotto in «Affermazioni che rifiutiamo di fare», non qui.',
        'tierBh' => 'Dove il muro è fatto di metodo — e sono gratis', 'tierBl' => 'L’asse più dura e più onesta: questi strumenti non costano nulla. Il divario che mostriamo è di metodo — quanti colori insieme, se gira senza JavaScript, se un account sta di mezzo.',
        'acqD' => '[diretta]', 'acqI' => '[da indice · mezzo credito]',
        'srcL' => 'Fonte: ', 'chkL' => 'verificato ', 'vrdL' => 'Verdetto: ', 'oursL' => 'Dal nostro lato: ',
        'methH' => 'Metodologia — parte della pagina, non printino', 'relL' => 'Correlati: ',
        'home' => 'Casa (col badge di auto-audit)', 'report' => 'Il nostro rapporto di auto-audit del contrasto', 'scale' => 'Scala di colori con contrasto target',
    ],
    'kr' => [
        'title' => '무료이며 온전히 씁니다 — 장벽별 대조, 날짜 있는 인용 | Analogous Colors',
        'tH' => '「무료이고 온전히 쓸 수 있음」— 영수증 달린 벽들',
        'desc' => '모든 주장은 경쟁사 본인 쪽을 URL과 확인일과 함께 인용합니다; 무료 도구는 무료라 밝히고, 입증 못 한 주장은 싣지 않습니다. 세 개의 가격 벽과 두 개의 경험 벽을 줄마다 견줍니다.',
        'lead' => '이 쪽은 값 놓고 다투지 않습니다 — 그보다 좁고 확인할 수 있는 일을 합니다: 「어느 걸음이 막혀 있는지, 누구에게」를 줄마다 상대 쪽 원문 인용＋URL＋확인일로 늘어놓습니다. 값은 변하니 날짜를 모든 문장 곁에 둡니다. 저희 확인이 낡는 날, 먼저 추해지는 쪽은 이 쪽입니다.',
        'tierAh' => '돈으로 쌓은 벽', 'tierAl' => '세 개의 주장, 모두 상대 본인 쪽에 쓰인 글이고 모두 날짜를 달아 인용했습니다. 긴 명단에서 이 셋만 남겼습니다 — 저희 확인을 못 통과한 것은 아래 「쓰지 않기로 한 주장들」로 갔지, 이 벽 위에 오르지 못했습니다.',
        'tierBh' => '방식으로 쌓은 벽 — 그리고 그들은 무료입니다', 'tierBl' => '더 단단하고 더 정직한 축: 이 도구들은 돈이 들지 않습니다. 저희가 보여주는 차이는 방식입니다 — 한 번에 몇 색을 보는지, JS 없이도 도는지, 계정이 길목을 지키는지.',
        'acqD' => '[직접 수집]', 'acqI' => '[색인본 · 절반 계산]',
        'srcL' => '출처: ', 'chkL' => '확인일 ', 'vrdL' => '판정: ', 'oursL' => '저희 쪽: ',
        'methH' => '방법 — 쪽의 일부이며 밑의 작은 글씨가 아닙니다', 'relL' => '관련: ',
        'home' => '집으로 (자기진단 배지 포함)', 'report' => '저희 대비 자기진단 보고', 'scale' => '목표 대비 색계 생성',
    ],
    'jp' => [
        'title' => '無料でフルに使える — 壁ごとの対照、日付つき引用 | Analogous Colors',
        'tH' => '「無料でフルに使える」— 証憑付きの壁一覧',
        'desc' => 'どの主張も競合自身のページを URL と照査日を添えて引用。無料の道具は無料と明記し、未証の主張は載せません。三つの価格の壁と二つの運用の壁を、行ごとに並べます。',
        'lead' => 'この頁は価格で口論しません — もっと狭く、もっと検算できることをします: 「どの一手が誰のところで塞がれているか」を、会社ごとの自頁からの逐語引用・URL・照査日つきで行ごとに並べます。価格は動くので、日付を文の脇に置きます。当方の照査が古くなれば、この頁が一番先にみっともなくなります。',
        'tierAh' => 'お金で築かれた壁', 'tierAl' => '三つの主張 — いずれも相手の自頁に書かれた文言で、引用はすべて日つき。長い名簿からこの三つだけ残しました — 当方の検算を通らなかったものは下段「書かないと決めた主張」へ回り、この壁には載りません。',
        'tierBh' => '手法で築かれた壁 — そして向こうは無料', 'tierBl' => 'より硬くより誠実な軸: この二つの道具はただです。当方が見せる差は手法 — 一度に何色見られるか、JS を切っても動くか、アカウントが道をふさぐか。',
        'acqD' => '[直接取得]', 'acqI' => '[索引経由・半額計算]',
        'srcL' => '出典: ', 'chkL' => '照査 ', 'vrdL' => '判定: ', 'oursL' => '当側では: ',
        'methH' => '方法論 — ページの一部であって脚注の文字ではない', 'relL' => '関連: ',
        'home' => 'ホーム（自己監査バッジ付き）', 'report' => '当コントラスト自己監査レポート', 'scale' => '目標コントラストの色階',
    ],
    'tw' => [
        'title' => '免費且完整可用：逐牆對照（引句＋核對日）｜Analogous Colors',
        'tH' => '「免費且完整可用」— 附憑證的牆',
        'desc' => '每條斷言皆引對手官方頁原文，附 URL 與核對日；免費者明說免費，未證者明說未證。三處價牆加兩處體驗牆，逐條對照。',
        'lead' => '本頁不做「比誰便宜」的口舌之爭——它做一件更窄也更能核的事：把「哪一步被擋住」逐條擺出來，每條都是對方官網原文＋抓取日期＋取證方式。價格會變，日期就在句子旁邊；哪天我們的核對過期了，本頁自己會先難看。',
        'tierAh' => '擋在錢上的三處', 'tierAl' => '三條，全部出自對方自己的頁面、全部帶日期引註。長名單裡只留下這三條實錘——其餘沒過硬核對的，盡數轉入下文「我們拒絕寫下的斷言」，不上牆。',
        'tierBh' => '擋在做法上的兩處——而且它們免費', 'tierBl' => '更硬也更誠實的一條軸：這兩件工具不要錢。我們展示的差距是做法——一次看幾組色、關不關 JS 還能不能用、要不要先註冊。',
        'acqD' => '【直抓】', 'acqI' => '【索引件·降半檔】',
        'srcL' => '來源：', 'chkL' => '核對日：', 'vrdL' => '判定：', 'oursL' => '我們這邊：',
        'methH' => '方法區（本頁的一部分，不是頁腳小字）', 'relL' => '相關：',
        'home' => '首頁（含本站自證徽章）', 'report' => '對比度自證報告', 'scale' => '目標對比色階生成',
    ],
    'id' => [
        'title' => 'Gratis dan sepenuhnya terpakai: perbandingan tembok demi tembok dengan kutipan bertanggal | Analogous Colors',
        'tH' => '«Gratis dan sepenuhnya terpakai» — dinding-dindingnya, lengkap dengan kuitansinya',
        'desc' => 'Tiap klaim mengutip halaman resmi pesaingnya sendiri, dengan URL dan tanggal cek; perkakas gratis disebut gratis, klaim tak terverifikasi tidak ditulis. Tiga tembok harga dan dua tembok pengalaman, baris demi baris.',
        'lead' => 'Halaman ini tidak bertengkar soal harga — ia melakukan hal yang lebih sempit dan lebih bisa diperiksa: membentangkan «langkah mana yang terhalang, pada siapa», satu kutipan verbatim dari halaman tiap perusahaan per baris, dengan URL dan tanggal cek. Harga bergerak; karena itu tanggal duduk di sebelah tiap kalimat. Saat pengecekan kami basi, halaman inilah yang pertama kali tampak buruk.',
        'tierAh' => 'Tembok yang terbuat dari uang', 'tierAl' => 'Tiga klaim, semuanya dinyatakan di halaman resmi perusahaan bersangkutan dan semuanya dikutip beserta tanggal. Dari daftar yang lebih panjang hanya tiga ini kami simpan — semua yang gagal cek kami masuk ke «Klaim yang kami tolak untuk ditulis» di bawah, bukan ke sini.',
        'tierBh' => 'Tembok yang terbuat dari cara — dan mereka gratis', 'tierBl' => 'Sumbu yang lebih keras dan lebih jujur: perkakas ini tidak berharga. Selisih yang kami tunjukkan adalah metode — berapa warna sekaligus, apakah jalan tanpa JavaScript, apakah akun berdiri di jalan.',
        'acqD' => '[langsung]', 'acqI' => '[terindeks · setengah kredit]',
        'srcL' => 'Sumber: ', 'chkL' => 'dicek ', 'vrdL' => 'Putusan: ', 'oursL' => 'Di sisi kami: ',
        'methH' => 'Metodologi — bagian dari halaman, bukan huruf kecil', 'relL' => 'Terkait: ',
        'home' => 'Beranda (dengan lencana audit mandiri)', 'report' => 'Laporan audit kontras mandiri kami', 'scale' => 'Skala warna dengan kontras target',
    ],
];
const BET_TOOL = [
    'contrast' => ['de' => 'Kontrastprüfer — WCAG 2.2 + APCA-Entwurf', 'es' => 'Comprobador de contraste — WCAG 2.2 + borrador APCA', 'fr' => 'Vérificateur de contraste — WCAG 2.2 + ébauche APCA', 'pt' => 'Checador de contraste — WCAG 2.2 + rascunho APCA', 'ru' => 'Проверка контраста — WCAG 2.2 + черновик APCA', 'it' => 'Controllo contrasto — WCAG 2.2 + bozza APCA', 'kr' => '대비 검사기 — WCAG 2.2＋APCA 초안', 'jp' => 'コントラスト検査 — WCAG 2.2＋APCA 草案', 'tw' => '對比檢查器（WCAG 2.2＋APCA 草稿值）', 'id' => 'Pemeriksa kontras — WCAG 2.2 + draf APCA'],
    'matrix' => ['de' => 'Palettenmatrix + Bericht als Download', 'es' => 'Matriz de paleta + informe descargable', 'fr' => 'Matrice de palette + rapport téléchargeable', 'pt' => 'Matriz de paleta + relatório baixável', 'ru' => 'Матрица палитры + отчёт на скачивание', 'it' => 'Matrice palette + report scaricabile', 'kr' => '팔레트 전체 행렬＋보고서 다운로드', 'jp' => 'パレット全体マトリクス＋レポート出力', 'tw' => '整票矩陣＋可下載報告', 'id' => 'Matriks palet + laporan terunduh'],
    'bulk' => ['de' => 'Farben im Stapel umrechnen, ohne Anmeldung', 'es' => 'Conversor masivo de colores, sin registro', 'fr' => 'Convertisseur par lots, sans inscription', 'pt' => 'Conversor em lote, sem cadastro', 'ru' => 'Пакетный конвертер цветов без регистрации', 'it' => 'Convertitore in blocco, senza registrazione', 'kr' => '일괄 색 변환, 가입 없음', 'jp' => '一括変換、登録不要', 'tw' => '批次顏色轉換，零註冊', 'id' => 'Konverter warna massal, tanpa daftar'],
    'data' => ['de' => 'Freie Datensätze: JSON / CSV / DTCG-Token', 'es' => 'Datasets libres: JSON / CSV / tokens DTCG', 'fr' => 'Jeux de données libres : JSON / CSV / jetons DTCG', 'pt' => 'Conjuntos de dados livres: JSON / CSV / tokens DTCG', 'ru' => 'Открытые датасеты: JSON / CSV / токены DTCG', 'it' => 'Dataset liberi: JSON / CSV / token DTCG', 'kr' => '무료 데이터셋: JSON / CSV / DTCG 토큰', 'jp' => '無料データセット：JSON / CSV / DTCG トークン', 'tw' => '免費資料集（JSON/CSV/DTCG）', 'id' => 'Dataset terbuka: JSON / CSV / token DTCG'],
    'landing' => ['de' => 'Startseite des Datensatzes', 'es' => 'Portada del conjunto de datos', 'fr' => 'Page d’entrée du jeu de données', 'pt' => 'Página inicial do conjunto de dados', 'ru' => 'Главная датасета', 'it' => 'Pagina iniziale del dataset', 'kr' => '데이터셋 안내 쪽', 'jp' => 'データセットの入口', 'tw' => '資料集主頁', 'id' => 'Beranda dataset'],
    'llms' => ['de' => 'llms.txt', 'es' => 'llms.txt', 'fr' => 'llms.txt', 'pt' => 'llms.txt', 'ru' => 'llms.txt', 'it' => 'llms.txt', 'kr' => 'llms.txt', 'jp' => 'llms.txt', 'tw' => 'llms.txt', 'id' => 'llms.txt'],
    'skill' => ['de' => 'Agent-Skill-Datei', 'es' => 'Archivo de skill para agentes', 'fr' => 'Fichier de compétence pour agent', 'pt' => 'Arquivo de skill para agentes', 'ru' => 'Файл-навык для агентов', 'it' => 'File skill per agenti', 'kr' => '에이전트 스킬 파일', 'jp' => 'エージェント向けスキルファイル', 'tw' => '代理技能說明檔', 'id' => 'Berkas skill agen'],
    'pairfree' => ['de' => 'Paarprüfung mit APCA-Entwurf, frei', 'es' => 'Comprobación por par con borrador APCA, gratis', 'fr' => 'Vérification par paire avec ébauche APCA, gratuite', 'pt' => 'Checagem por par com rascunho APCA, grátis', 'ru' => 'Проверка пар с черновиком APCA — бесплатно', 'it' => 'Controllo a coppie con bozza APCA, gratis', 'kr' => '한 쌍 검사(APCA 초안 병기), 무료', 'jp' => 'ペア検査（APCA 草案併記）、無料', 'tw' => '兩兩檢查（APCA 草稿值並列），免費', 'id' => 'Cek berpasangan dengan draf APCA, gratis'],
    'save' => ['de' => 'Paletten lokal speichern, ohne Konto', 'es' => 'Guarda paletas en local, sin cuenta', 'fr' => 'Enregistrez des palettes en local, sans compte', 'pt' => 'Salve paletas no aparelho, sem conta', 'ru' => 'Хранение палитр локально, без аккаунта', 'it' => 'Salva palette in locale, senza account', 'kr' => '팔레트 로컬 저장, 계정 없음', 'jp' => 'パレットのローカル保存、アカウント不要', 'tw' => '本地儲存色票，免帳號', 'id' => 'Simpan palet secara lokal, tanpa akun'],
];

/** 取证方法区（en/cn 原文；十语版=BET_M 表）。 */
function better_method(): array
{
    return [
        ['h' => ['en' => 'How the quotes on this page were taken', 'cn' => '本页引句如何取证'],
         'p' => ['en' => 'Every line quotes the rival company’s own published page. Two acquisition tiers, stated per row: [direct] = our agent fetched that exact URL; [indexed] = text recovered from a search index of the official page after a direct fetch failed — cited at half credit and re-fetched before any upgrade of the claim. Check date 2026-12-22; pricing pages move, so the date is part of the claim.',
                'cn' => '每行都引对方自己发布的页面。取证两档、逐行标注：【直抓】＝代理直连该 URL；【索引件】＝直连失败后经官方页搜索索引快照取得——引用降半档、升档前须再直抓。核对日 2026-12-22；定价页会变，日期本身就是断言的一部分。']],
        ['h' => ['en' => 'Claims we refuse to make', 'cn' => '我们拒绝写下的断言'],
         'p' => ['en' => 'Four refusals, all born of this audit cycle: a competitor whose free tier we could not see rendered (JS-only page, numbers never reached our parser — no claim); a subscription requirement we could not confirm through any official page (blocked fetches only — no claim); a removal date we could only narrow to a year (a year, then — no day); and one price we once published from a third-party blog and later found roughly 37% too low against the vendor’s own page (corrected on our side, quoted here at nothing stronger than «from $95/year per seat, stated on the official support page», subject to change). If a claim fails our own check, it does not earn a place on this page — even when it would have helped us.',
                'cn' => '四次拒绝，都出自这轮终审：其一，某竞品免费档页面纯 JS 渲染、数字进不了解析器——不写；其二，某订阅门槛无法从任何官方页证实（只有被挡记录）——不写；其三，某移除日期只能收窄到年份——那就只写年份；其四，我们曾按第三方博客报过一个价，回官方页核出低了约 37%——已勘正，此处至多写「官方支持页现行 $95/年起·按席位·或有变动」。断言过不了自家核对，就不配上本页——哪怕它明明对我们有利。']],
        ['h' => ['en' => 'Who we are not judging', 'cn' => '我们不在这里评判什么'],
         'p' => ['en' => 'Free tools stay named as free (section two above says so twice). Nothing on this page claims any company is «bad» or «overpriced»: companies are allowed to charge, and several of the paid items buy things we do not sell. The only question this page answers is narrower — where a common job (checking a palette’s contrast, getting colors out, reading data without an account) is priced or gated today, and what the same job costs on our side of the fence.',
                'cn' => '免费者在本页照旧以免费之名出现（上区两条即如此）。本页没有任何一句称谁「烂」或「贵得离谱」：公司有权收费，且部分付费项买的东西我们并不出售。本页只答一个更窄的问题——那些最常见的活儿（整板对比、把颜色导出去、免账号读数据）今天被什么挡住，以及同样的差事在我们这一侧是什么条件。']],
        ['h' => ['en' => 'Our own evidence pages', 'cn' => '我们自己的证据页'],
         'p' => ['en' => 'The transparency claim cuts at ourselves first: every tool page here links a measurement, not a badge — see our contrast self-audit report, and the reproducible dataset endpoints cited above. Cite any line of this page back to its URL and check date; that is exactly how we sourced it.',
                'cn' => '透明这把刀先切自己：本页每个工具链指向的是测量件而非证书——见我们的对比度自证报告与上文可复现的数据端点。引用本页任何一行，请带上它自己的 URL 与核对日——我们引别人时就是这样做的。']],
    ];
}

function renderBetter(string $lang, string $origin): string
{
    if (!in_array($lang, ["en", "cn"], true) && !isset(BET_CHR[$lang])) { return ""; }
    $isEn = $lang === 'en'; $isCn = $lang === 'cn'; $isLoc = !in_array($lang, ["en", "cn"], true);
    $L = $isLoc ? BET_CHR[$lang] : null;
    $E = static function (string $k, string $en, string $cn) use ($isLoc, $isCn, $L): string { return $isLoc ? $L[$k] : ($isCn ? $cn : $en); };
    $vr = static function (string $wid, string $field, string $en, string $cn) use ($isLoc, $isCn, $lang): string { return $isLoc ? (BET_VR[$wid][$lang][$field] ?? $en) : ($isCn ? $cn : $en); };
    $tl = static function (string $key, string $en, string $cn) use ($isLoc, $isCn, $lang): string { return $isLoc ? (BET_TOOL[$key][$lang] ?? $en) : ($isCn ? $cn : $en); };
    $walls = better_walls();
    $acqLab = ['direct' => ['en' => '[direct]', 'cn' => '【直抓】', 'loc' => $E('acqD', '[direct]', '【直抓】')], 'indexed' => ['en' => '[indexed · half credit]', 'cn' => '【索引件·降半档】', 'loc' => $E('acqI', '[indexed · half credit]', '【索引件·降半档】')]];
    $tier = [
        'A' => ['h' => ['en' => 'Where the wall is made of money', 'cn' => '挡在钱上的三处'],
                'l' => ['en' => 'Three claims, all stated on the companies’ own pages, all quoted with date. These are the only ones we keep from a longer list — everything that failed our check is in «Claims we refuse to make» below, not here.',
                        'cn' => '三条，全部出自对方自己的页面、全部带日期引注。长名单里只留下这叁条实锤——其余没过硬核对的，尽数转入下文「我们拒绝写下的断言」，不上墙。']],
        'B' => ['h' => ['en' => 'Where the wall is made of workflow — and they are free', 'cn' => '挡在做法上的两处——而且它们免费'],
                'l' => ['en' => 'The harder axis, and the honest one: these tools cost nothing. The gap we are showing is method — how many colors at once, whether it runs without JavaScript, whether an account stands in the way.',
                        'cn' => '更硬也更诚实的一条轴：这两件工具不要钱。我们展示的差距是做法——一次看多少组色、关不关 JS 还能不能用、要不要先注册。']],
    ];
    $tH = $E('tH', "Free to use, wall by wall: what competitors charge with dated quotes", "免费可用逐墙对照 · 引句带日期");
    $title = $E('title', "Free to use, wall by wall: a competitor comparison with dated quotes | Analogous Colors", "免费与差价：逐墙对照（引句＋核对日）｜Analogous Colors");
    $desc = $E('desc', "Every claim quotes the competitor’s own page, with URL and check date; free tools are named free, unverified claims are refused. Three price walls and two experience walls, line by line.", "每一行都引对方官网原文，带 URL 与核对日；免费者明说免费，未证者明说未证。三处价墙＋两处体验墙的逐条对照。");
    $pageUrl = $origin . '/' . ($lang === 'en' ? '' : $lang . '/') . 'better/';
    $hrefB = '';
    foreach (array_merge(['en', 'cn'], array_intersect(BAKE_KEEP, array_keys(BET_CHR))) as $hb) {
        $hrefB .= '<link rel="alternate" hreflang="' . h(HTML_LANG[$hb]) . '" href="' . h($origin . '/' . ($hb === 'en' ? '' : $hb . '/') . 'better/') . '">' . "\n";
    }
    $hrefB .= '<link rel="alternate" hreflang="x-default" href="' . h($origin . '/better/') . '">';
    $o = htmlHead($lang, $title, $desc, $pageUrl, $hrefB, '');
    // C-12b：接全站 chrome（body+siteHeader+wrap，与老工具页同式）
    $o .= '<body data-slug="better-page" data-lang="' . h($lang) . '">' . "\n" . siteHeader($lang, 'better/') . "<main id=\"main\" class=\"wrap\">\n"
        . "<h1>" . h($tH) . "</h1>\n";
    $lead = $lang === 'cn'
        ? '<p class="lead">这一页不做「比谁便宜」的口舌之争——它做一件更窄也更能核的事：把「哪一步被挡住」逐条摆出来，每条都是对方官网原文＋抓取日期＋取证方式。价格会变，日期就在句子旁边；哪天我们的核对过期了，这一页自己会先难看。</p>'
        : '<p class="lead">No mudslinging about prices here — this page does something narrower and more checkable: it lines up «which step is gated, at whom», one verbatim quote from each company’s own page per row, with URL and check date. Prices move; that is why the date sits next to every sentence. When our check goes stale, this page is the first thing to look bad.</p>';
    $o .= $lead . "\n";
    foreach (["A", "B"] as $tk) {
        $o .= '<section class="bt-tier"><h2>' . h($E($tk === 'A' ? 'tierAh' : 'tierBh', $tier[$tk]['h']['en'], $tier[$tk]['h']['cn'])) . '</h2>'
            . '<p>' . h($E($tk === 'A' ? 'tierAl' : 'tierBl', $tier[$tk]['l']['en'], $tier[$tk]['l']['cn'])) . '</p></section>' . "\n";
        foreach ($walls as $w) {
            if ($w["tier"] !== $tk) { continue; }
            $o .= '<section class="bt-wall"><h3>' . h($w["name"]) . '</h3>' . "\n";
            $o .= '<blockquote>' . h($w["quote"]) . '</blockquote>' . "\n";
            $o .= '<p class="bt-src">' . h($E('srcL', 'Source: ', '来源：')) . '<a href="' . h($w["url"]) . '" rel="nofollow noopener">' . h($w["url"]) . '</a> · '
                . h($E('chkL', 'checked ', '核对日：')) . h($w["fetched"]) . ' · ' . h($acqLab[$w["acq"]]['loc']) . '</p>' . "\n";
            $o .= '<p><strong>' . h($E('vrdL', 'Verdict: ', '判定：')) . '</strong>' . h($vr($w["id"], 'v', $w["verdict"]["en"], $w["verdict"]["cn"])) . '</p>' . "\n";
            $o .= '<p>' . h($vr($w["id"], 'r', $w["read"]["en"], $w["read"]["cn"])) . '</p>' . "\n";
            $o .= '<p class="bt-ours"><strong>' . h($E('oursL', 'On our side: ', '我们这边：')) . '</strong>';
            $links = [];
            foreach ($w["ours"] as $a) {
                // 工具面 en 路径直链（cn 面无机翻口径沿色义页；data/llms/SKILL 本为通用面）
                $tk2 = preg_replace('/[^a-z]/', '', basename(rtrim($a[0], '/'))) ?: 'tool';
                $toolKey = ['contrast' => 'contrast', 'accessibility-checker' => 'matrix', 'bulk-converter' => 'bulk', 'data' => 'data', 'llms.txt' => 'llms', 'SKILL.md' => 'skill', 'my-palettes' => 'save'][$tk2] ?? null;
                $links[] = '<a href="' . h($a[0]) . '">' . h($isLoc && $toolKey && isset(BET_TOOL[$toolKey][$lang]) ? BET_TOOL[$toolKey][$lang] : ($isLoc ? $a[1] : $a[$lang === 'cn' ? 2 : 1])) . '</a>';
            }
            $o .= implode(' · ', $links) . '</p>' . "\n" . '</section>' . "\n";
        }
    }
    $o .= '<section class="bt-method"><h2>' . h($E('methH', 'Methodology — part of the page, not fine print', '方法区（本页的一部分，不是页脚小字）')) . '</h2>' . "\n";
    if ($isLoc) {
        foreach (BET_M[$lang] as $m) { $o .= '<h3>' . h($m['h']) . '</h3><p>' . h($m['p']) . '</p>' . "\n"; }
    } else {
        foreach (better_method() as $m) { $o .= '<h3>' . h($m["h"][$lang]) . '</h3><p>' . h($m["p"][$lang]) . '</p>' . "\n"; }
    }
    $o .= '<p class="bt-ours"><strong>' . h($E('relL', 'Related: ', '相关：')) . '</strong>'
        . '<a href="' . h(urlFor($lang, 'audit-report')) . '">' . h($E('report', 'Our contrast self-audit report', '对比度自证报告')) . '</a> · '
        . '<a href="' . h(urlFor($lang, 'color-scale')) . '">' . h($E('scale', 'Contrast-target color scale', '目标对比色阶生成')) . '</a> · '
        . '<a href="' . h('/') . '">← ' . h($E('home', 'Home (with the self-audit badge)', '首页（含本站自证徽章）')) . '</a></p>' . "\n" . '</section>' . "\n";
    $o .= "</main>\n" . siteFooter($lang) . "\n</html>\n";
    return $o;
}

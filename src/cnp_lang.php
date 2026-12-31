<?php
declare(strict_types=1);
/**
 * color-names 面 11 语表（面建设批二·数据族）：轻量版＝h1/lead/工具标签/来源短注/无名兜底/两按钮。
 * FAQ 长文仅 en（宁缺毋滥：不做半翻译正文）；数据卡语言名保持自称制无涉（数据标签）。
 */
function cnpLang(string $lang): ?array
{
    return [
        'cn' => ['24 种语言的颜色名', '粘贴任意 HEX，查看这种颜色在多达 24 种语言里的称呼——从 W3C CSS 名到中文传统色与社区色名库。每行标注来源与核验状态，免费无需注册。', '24 种语言的颜色名', '粘贴任意 HEX，立即得到它在各语言中的名称，每个名字都带来源与核验标记。', '随机', '尚无该颜色的记录。', '来源与许可：', '色名查找器 →', '← 首页'],
        'tw' => ['24 種語言的顏色名', '貼上任意 HEX，查看這種顏色多達 24 種語言裡的稱呼——從 W3C CSS 名到中文傳統色與社群色名庫。每行標示來源與核驗狀態，免費免註冊。', '24 種語言的顏色名', '貼上任意 HEX，立即得到它在各語言中的名稱，每個名稱都附來源與核驗標記。', '隨機', '尚未收錄此顏色的名稱。', '來源與授權：', '色名搜尋器 →', '← 首頁'],
        'jp' => ['24ことばの いろなまえ', 'HEX をはりつけると、このいろが 24のことばまでで なんという なまえかわかります——W3C の CSS めい、てんれきの いろ、コミュニティの しゅうまで。ぎょうごとに しんぱいと けんしょうじょうたいつき。ムリョウ、トウロクフヨウ。', '24ことばの いろなまえ', 'HEX をはりつけると、それぞれの ことばでの なまえがすぐにでます。しんぱいと けんしょうステータスつき。', 'ランダム', 'この いろの なまえはまだ のっとされていません。', 'しんぱいと ライセンス：', 'いろなまえ けんさく →', '← ホーム'],
        'kr' => ['24개 언어의 색 이름', 'HEX를 붙여 넣으면 최대 24개 언어에서의 이름 확인 — W3C CSS 이름부터 고전 색이름, 커뮤니티 컬렉션까지. 행마다 출처·검증 상태 표시. 무료, 가입 불필요.', '24개 언어 색 이름', 'HEX를 붙여 넣으면 언어별 색 이름을 즉시 확인할 수 있습니다. 모든 이름에 출처와 검증 표시가 붙습니다.', '무작위', '이 색의 이름은 아직 기록되지 않았습니다.', '출처 및 라이선스:', '색 이름 찾기 →', '← 홈'],
        'de' => ['Farbnamen in 24 Sprachen', 'HEX einfügen und sehen, wie diese Farbe in bis zu 24 Sprachen heißt – von W3C-CSS-Namen über klassische Farbnamen bis zur Community-Sammlung. Jede Zeile mit Quelle und Verifizierungsstatus. Kostenlos, ohne Konto.', 'Farbnamen in 24 Sprachen', 'HEX einfügen – sofort die Namen in allen Sprachen, jeder Eintrag mit Quelle und Verifizierungsstatus.', 'Zufall', 'Für diese Farbe ist noch kein Name erfasst.', 'Quellen & Lizenz:', 'Namenssuche →', '← Startseite'],
        'es' => ['Nombres de colores en 24 idiomas', 'Pega un HEX y descubre cómo se llama ese color en hasta 24 idiomas — desde nombres CSS del W3C hasta colores clásicos y de la comunidad. Cada fila muestra su fuente y estado de verificación. Gratis, sin registro.', 'Nombres de colores en 24 idiomas', 'Pega un HEX y obtén al momento su nombre en cada idioma, con fuente y estado de verificación.', 'Aleatorio', 'Aún no hay nombres registrados para este color.', 'Fuentes y licencia:', 'Buscador de nombres →', '← Inicio'],
        'fr' => ['Noms de couleurs en 24 langues', 'Collez un HEX et découvrez le nom de cette couleur dans jusqu’à 24 langues — des noms CSS du W3C aux couleurs classiques et communautaires. Chaque ligne indique sa source et son état de vérification. Gratuit, sans compte.', 'Noms de couleurs en 24 langues', 'Collez un HEX : le nom dans chaque langue s’affiche aussitôt, avec source et statut de vérification.', 'Aléatoire', 'Aucun nom enregistré pour cette couleur.', 'Sources et licence :', 'Chercheur de noms →', '← Accueil'],
        'pt' => ['Nomes de cores em 24 idiomas', 'Cole um HEX e veja como essa cor é chamada em até 24 idiomas — dos nomes CSS do W3C a cores clássicas e da comunidade. Cada linha mostra a fonte e o estado de verificação. Grátis, sem cadastro.', 'Nomes de cores em 24 idiomas', 'Cole um HEX e obtenha na hora o nome em cada idioma, com fonte e status de verificação.', 'Aleatório', 'Ainda não há nomes registrados para esta cor.', 'Fontes e licença:', 'Busca-nomes →', '← Início'],
        'it' => ['Nomi dei colori in 24 lingue', 'Incolla un HEX e scopri come si chiama quel colore in fino a 24 lingue — dai nomi CSS del W3C ai colori classici e della community. Ogni riga mostra fonte e stato di verifica. Gratis, senza registrazione.', 'Nomi dei colori in 24 lingue', 'Incolla un HEX: il nome in ogni lingua appare subito, con fonte e stato di verifica.', 'Casuale', 'Nessun nome registrato per questo colore.', 'Fonti e licenza:', 'Ricerca nomi →', '← Home'],
        'ru' => ['Названия цветов на 24 языках', 'Вставьте HEX — и узнайте, как этот цвет называют вплоть на 24 языках: от имён CSS W3C до классических и народных. В каждой строке — источник и статус проверки. Бесплатно, без регистрации.', 'Названия цветов на 24 языках', 'Вставьте HEX — названия на всех языках появятся сразу, с источником и статусом проверки.', 'Случайно', 'Для этого цвета названия ещё не записаны.', 'Источники и лицензия:', 'Поиск названий →', '← Главная'],
        'id' => ['Nama warna dalam 24 bahasa', 'Tempel HEX dan lihat sebutan warna ini dalam hingga 24 bahasa — dari nama CSS W3C sampai warna klasik dan komunitas. Setiap baris menandai sumber dan status verifikasinya. Gratis, tanpa daftar.', 'Nama warna dalam 24 bahasa', 'Tempel HEX — nama dalam tiap bahasa langsung muncul, lengkap dengan sumber dan status verifikasi.', 'Acak', 'Belum ada nama tercatat untuk warna ini.', 'Sumber & lisensi:', 'Pencari nama →', '← Beranda'],
    ][$lang] ?? null;
}

/** 11 语轻量渲染：无 FAQ（宁缺毋滥），工具区与 en 同件同数据 */
function renderCnpLocal(string $lang, string $origin): string
{
    $t = cnpLang($lang);
    if ($t === null) { return ''; }
    require_once __DIR__ . '/color_names_page.php';
    $url = $origin . '/' . $lang . '/color-names/';
    $nHex = count(cnpBuildData());
    $hreflang = implode("\n", array_map(
        fn($lg) => '<link rel="alternate" hreflang="' . HTML_LANG[$lg] . '" href="'
                 . $origin . '/' . ($lg === 'en' ? '' : $lg . '/') . 'color-names/">',
        hubFaces('color-names/') // 丙案v2 ∩ G3 R3：jp 壳层汉字禁＝合法缺面，不声明
    )) . "\n" . '<link rel="alternate" hreflang="x-default" href="' . $origin . '/color-names/">';
    $ld = '<script type="application/ld+json">' . json_encode(['@context' => 'https://schema.org', '@type' => 'WebApplication',
        'name' => $t[2], 'url' => $url, 'applicationCategory' => 'DesignApplication', 'operatingSystem' => 'Any',
        'inLanguage' => $lang, 'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD']],
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n";
    $o = htmlHead($lang, $t[0] . ' — Analogous Colors', $t[1], $url, $hreflang, $ld);
    $o .= '<body data-slug="color-names-page" data-lang="' . h($lang) . '">' . "\n" . siteHeader($lang, '');
    $o .= '<style>' . CNP_CSS . '</style>' . "\n";
    $o .= '<main id="main" class="wrap">' . "\n"
        . '<h1>' . h($t[2]) . '</h1>' . "\n"
        . '<p class="lead">' . h($t[3]) . '</p>' . "\n"
        . '<div class="cnp-tool">'
        . '<div class="cnp-input"><label for="cnp-pick">HEX</label>'
        . '<input type="color" id="cnp-pick" value="#7a5cff" aria-label="Color picker">'
        . '<input type="text" id="cnp-hex" value="#7A5CFF" maxlength="7" spellcheck="false" aria-label="Hex value">'
        . '<button type="button" id="cnp-rand">' . h($t[4]) . '</button></div>'
        . '<div id="cnp-out" class="cnp-out" aria-live="polite"></div>'
        . '<p class="cnp-src"><strong>' . h($t[6]) . '</strong> W3C CSS4; <a href="https://github.com/meodai/color-names" rel="noopener">meodai/color-names</a> (MIT); <a href="https://creativecommons.org/licenses/by/4.0/" rel="noopener">CC BY 4.0</a> · <a href="' . h('/data/') . '"><code>/data/</code></a></p>'
        . '</div>' . "\n"
        . '<p><a class="btn" href="' . h(pageUrl($lang, (function_exists('truthHas') && truthHas($lang, 'color-name-finder')) ? 'color-name-finder/' : 'colors/')) . '">' . h($t[7]) . '</a> <a class="btn" href="' . h(pageUrl($lang, '')) . '">' . h($t[8]) . '</a></p>' . "\n"
        . "</main>\n" . CNP_JS . "\n"
        . siteFooter($lang) . "\n</html>\n";
    return $o;
}

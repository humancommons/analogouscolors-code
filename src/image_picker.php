<?php
declare(strict_types=1);
/**
 * /image-color-picker/ —— 图片取色器（A14，差价表墙3：Encycolorpedia Pro $29.99/年、Coolors 限额、Adobe 账号墙）。
 * 技术路线照 name 参照件 §二：仅用户本地文件（input file + createObjectURL 同源 blob，无 CORS 污染面）、
 * 先缩 ≤512 再取样、median-cut + ΔE-OKLab 去重、revokeObjectURL 防泄漏、EXIF 不读、零网络请求（无 fetch/XHR/beacon）。
 * 隐私措辞沿 §3.3 且限 §3.2 纪律：描述处理位置、配两条限定（刷新即失/不做识别），不写 "100% private"。
 * 取完接站内能力：每色链色名查询/对比工具、CSS/Tailwind 复制、Keep.save 入本地色板盒（A10 串联）。
 * en-only MVP。
 */
require_once __DIR__ . '/render.php';

function renderImagePicker(string $lang = 'en', string $origin = ''): string
{
    $origin = $origin !== '' ? rtrim($origin, '/') : SITE_ORIGIN;
    $L = isset(ICP_I18N[$lang]) ? ICP_I18N[$lang] : ICP_I18N['en'];
    $lang = isset(ICP_I18N[$lang]) ? $lang : 'en';
    $url = $origin . '/image-color-picker/';
    $title = $L['title'];
    $desc = $L['desc'];
    $appJson = ['@context' => 'https://schema.org', '@type' => 'WebApplication', 'name' => $L['h1'], 'url' => $url,
        'applicationCategory' => 'DesignApplication', 'operatingSystem' => 'Any',
        'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'], 'description' => $desc];
    $faqs = $L['faqs'];
    $faqJson = ['@context' => 'https://schema.org', '@type' => 'FAQPage','dateModified' => SCHEMA_BUILD_DATE, 
        'mainEntity' => array_map(static fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faqs)];
    $ld = '<script type="application/ld+json">' . json_encode($appJson, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n"
        . '<script type="application/ld+json">' . json_encode($faqJson, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";

    $hreflang = '';
    foreach (array_intersect(BAKE_KEEP, array_keys(ICP_I18N)) as $hl) {
        $hreflang .= '<link rel="alternate" hreflang="' . h($hl === 'cn' ? 'zh-Hans' : ($hl === 'tw' ? 'zh-Hant' : ($hl === 'kr' ? 'ko' : ($hl === 'jp' ? 'ja' : $hl)))) . '" href="' . h($origin . ($hl === 'en' ? '/' : '/' . $hl . '/') . 'image-color-picker/') . '">' . "\n";
    }
    $hreflang .= '<link rel="alternate" hreflang="x-default" href="' . h($url) . '">';
    $o = htmlHead($lang, $title, $desc, $url, $hreflang, $ld);
    $o .= '<body data-slug="image-color-picker" data-lang="' . h($lang) . '">' . "\n" . siteHeader($lang, '');
    $o .= '<style>' . ICP_CSS . '</style>' . "\n";
    $o .= '<main id="main" class="wrap">' . "\n" . share_noscript($lang)
        . '<h1>' . h($L['h1']) . '</h1>'
        . '<p class="lead">' . $L['lead'] . '</p>'
        . '<p class="icp-fine">' . $L['fine'] . '</p>'
        . '<div class="icp-tool">'
        . '<label class="icp-drop"><input type="file" id="icp-file" accept="image/*">' . h($L['drop']) . '</label>'
        . '<div id="icp-preview" class="icp-preview" hidden></div>'
        . '<div id="icp-pal" class="icp-pal" aria-live="polite"></div>'
        . '<div id="icp-act" class="icp-act" hidden><button type="button" class="btn" id="icp-css">' . h($L['copyCss']) . '</button> <button type="button" class="btn" id="icp-lchbtn">' . h($L['copyOklch']) . '</button> <button type="button" class="btn" id="icp-tw">' . h($L['copyTw']) . '</button> <button type="button" class="btn" id="icp-save">' . h($L['save']) . '</button> <button type="button" class="btn" id="icp-tailwind">' . h($L['copyTw']) . '</button><button type="button" class="btn" id="icp-ase">' . h($L['download']) . '</button> <a class="btn" id="icp-scale" href="/color-scale/">' . h($L['scaleLink']) . '</a></div>'
        . '<noscript><p>' . $L['noscript'] . '</p></noscript>'
        . '</div>'
        . '<h2>' . h($L['howH']) . '</h2><p>' . $L['howP'] . '</p>';
    foreach ($faqs as $f) { $o .= '<h2>' . h($f[0]) . '</h2><p>' . h($f[1]) . '</p>' . "\n"; }
    $o .= '<p><a class="btn" href="' . h('/') . '">' . h($L['home']) . '</a></p>'
        . "</main>\n"
        . '<script src="/assets/keep.js" defer></script>' . "\n" . ICP_JS
        . "<script src='/assets/exportkit.js?v=" . ASSET_VERSION . "'></script>" // 冲突自查#1：本页取色走内联 medcut 高保真实现，不载 dominant.js（段二误加死载已摘；双实现合并入大队列）
        . siteFooter($lang) . "\n</html>\n";
    return $o;
}

const ICP_I18N = [
    'en' => ['title' => 'Image Color Picker — Extract a Palette, the Picture Never Leaves Your Browser',
        'desc' => 'Pick the main colors from any photo or image right in your browser. No upload, no account, no limits: get a deduplicated palette with links to contrast checks, a color scale, and CSS/Tailwind export.',
        'h1' => 'Image Color Picker',
        'lead' => 'Pick the dominant colors from any image — <strong>the picture never leaves your browser</strong>. No upload, no account, no cap on palettes or exports; nothing is sent anywhere for processing.',
        'fine' => 'Two honest caveats: results live only on this screen (refresh closes them — save or copy first), and the tool reads colors only: <strong>no face or content recognition</strong>, no filenames leave the page.',
        'drop' => 'Drop an image here or click to choose — it stays on this device.',
        'copyCss' => 'Copy CSS', 'copyOklch' => 'Copy oklch', 'copyTw' => 'Copy Tailwind', 'save' => 'Save to palette box', 'download' => 'Download ASE', 'scaleLink' => 'Open in color scale →', 'home' => '← Home',
        'noscript' => 'With JavaScript disabled this tool cannot read pixels — the static <a href="/color-name-finder/">name finder</a>, <a href="/color-scale/">color scale generator</a> and <a href="/contrast/">contrast checker</a> still work by entering a HEX directly.',
        'howH' => 'How it works',
        'howP' => 'The file is read by your browser’s File API into a local canvas (no server is involved, and no EXIF metadata is touched). The image is downscaled to ≤512&nbsp;px, clustered with median-cut, then near-duplicates are merged by OKLab distance, so you get truly distinct colors ranked by coverage — not five flavors of the same beige.',
        'faqs' => [
            ['Is my image uploaded anywhere?', 'No. The file is read locally through your browser’s File API and drawn on a local canvas. This page makes zero network requests for your image — no upload endpoint exists — and it does not read EXIF metadata. Like every “in your browser” claim, you can verify it yourself: open DevTools → Network, pick a file, and watch that nothing containing your image is sent.'],
            ['How many colors do I get?', 'Up to 8 dominant colors, merged when they are nearly identical (ΔE-OKLab dedupe), ordered by how much of the image they cover. No account needed, no palette cap, and the result stays on screen — refresh or close and it is gone, so save or copy what you want.'],
            ['What can I do with the palette?', 'Every color links straight into its name lookup and contrast checks; one click saves it to your local palette box, exports it as CSS variables or a Tailwind config, or sends it to the OKLCH color-scale generator.'],
        ]],
    'de' => ['title' => 'Bild-Farbpicker — Farbpalette extrahieren, das Bild verlässt nie deinen Browser',
        'desc' => 'Hole die Hauptfarben aus jedem Foto direkt im Browser. Kein Upload, kein Konto, keine Limits: dedupertierte Palette mit Links zu Kontrastprüfung, Farbskala und CSS/Tailwind-Export.',
        'h1' => 'Bild-Farbpicker',
        'lead' => 'Extrahiere die dominanten Farben aus jedem Bild — <strong>das Bild verlässt deinen Browser nie</strong>. Kein Upload, kein Konto, keine Grenze für Paletten oder Exporte; nichts wird zur Verarbeitung verschickt.',
        'fine' => 'Zwei ehrliche Hinweise: Ergebnisse existieren nur auf diesem Bildschirm (Neuladen schließt sie — erst speichern oder kopieren), und das Werkzeug liest nur Farben: <strong>keine Gesichts- oder Inhaltserkennung</strong>, kein Dateiname verlässt die Seite.',
        'drop' => 'Bild hierher ziehen oder klicken zum Wählen — es bleibt auf diesem Gerät.',
        'copyCss' => 'CSS kopieren', 'copyOklch' => 'oklch kopieren', 'copyTw' => 'Tailwind kopieren', 'save' => 'In die Palettenbox', 'download' => 'ASE herunterladen', 'scaleLink' => 'In Farbskala öffnen →', 'home' => '← Startseite',
        'noscript' => 'Ohne JavaScript kann dieses Tool keine Pixel lesen — der statische <a href="/color-name-finder/">Namensfinder</a>, der <a href="/color-scale/">Farbskalen-Generator</a> und der <a href="/contrast/">Kontrastprüfer</a> funktionieren auch, wenn du einfach ein HEX eingibst.',
        'howH' => 'So funktioniert es',
        'howP' => 'Die Datei wird per File-API des Browsers in ein lokales Canvas gelesen (kein Server im Spiel, keine EXIF-Metadaten angefasst). Das Bild wird auf ≤512&nbsp;px verkleinert, mit Median-Cut geclustert und fast-doppelte Farben über OKLab-Distanz verschmolzen — so bekommst du wirklich verschiedene Farben, nach Flächenanteil sortiert, nicht fünf Beige-Varianten.',
        'faqs' => [
            ['Wird mein Bild hochgeladen?', 'Nein. Die Datei wird lokal über die File-API gelesen und in ein lokales Canvas gezeichnet. Diese Seite tätigt null Netzwerkzugriffe für dein Bild — es gibt keinen Upload-Endpunkt — und liest keine EXIF-Metadaten. Wie jede „in deinem Browser"-Angabe kannst du es selbst prüfen: DevTools → Netzwerk öffnen, Datei wählen und zusehen, dass nichts mit deinem Bild Inhalt gesendet wird.'],
            ['Wie viele Farben bekomme ich?', 'Bis zu 8 dominante Farben, zusammengeführt wenn nahezu identisch (ΔE-OKLab-Dedupe), sortiert nach Flächenanteil. Kein Konto nötig, keine Palettengrenze — und das Ergebnis bleibt auf dem Bildschirm; neu laden oder schließen löscht es, also speichern oder kopieren.'],
            ['Was mache ich mit der Palette?', 'Jede Farbe verlinkt direkt zur Namenssuche und Kontrastprüfung; ein Klick speichert sie in die lokale Palettenbox, exportiert sie als CSS-Variablen oder Tailwind-Config oder schickt sie in den OKLCH-Farbskalen-Generator.'],
        ]],
    'es' => ['title' => 'Selector de colores de imagen — saca una paleta sin que la foto salga de tu navegador',
        'desc' => 'Extrae los colores principales de cualquier foto directamente en tu navegador. Sin subir nada, sin cuenta, sin límites: una paleta deduplicada con enlaces a contraste, escala de color y exportación CSS/Tailwind.',
        'h1' => 'Selector de colores de imagen',
        'lead' => 'Saca los colores dominantes de cualquier imagen — <strong>la foto nunca sale de tu navegador</strong>. Sin subidas, sin cuenta, sin límite de paletas ni exportaciones; nada se envía a ningún servidor.',
        'fine' => 'Dos advertencias honestas: los resultados viven solo en esta pantalla (recargar los cierra — guarda o copia primero), y la herramienta solo lee colores: <strong>sin reconocimiento facial ni de contenido</strong>, ningún nombre de archivo sale de la página.',
        'drop' => 'Suelta una imagen aquí o haz clic para elegir — se queda en este dispositivo.',
        'copyCss' => 'Copiar CSS', 'copyOklch' => 'Copiar oklch', 'copyTw' => 'Copiar Tailwind', 'save' => 'Guardar en la paleta', 'download' => 'Descargar ASE', 'scaleLink' => 'Abrir en escala de color →', 'home' => '← Inicio',
        'noscript' => 'Sin JavaScript esta herramienta no puede leer píxeles — el <a href="/color-name-finder/">buscador de nombres</a>, el <a href="/color-scale/">generador de escalas</a> y el <a href="/contrast/">comprobador de contraste</a> estáticos siguen funcionando escribiendo un HEX directamente.',
        'howH' => 'Cómo funciona',
        'howP' => 'El archivo se lee con la File API del navegador hacia un canvas local (sin servidor y sin tocar metadatos EXIF). La imagen se reduce a ≤512&nbsp;px, se agrupa con median-cut y los casi-duplicados se fusionan por distancia OKLab, así que obtienes colores realmente distintos ordenados por cobertura — no cinco sabores del mismo beige.',
        'faqs' => [
            ['¿Se sube mi imagen a algún sitio?', 'No. El archivo se lee localmente mediante la File API y se dibuja en un canvas local. Esta página no hace ninguna petición de red con tu imagen — no existe endpoint de subida — y no lee metadatos EXIF. Como todo lo que corre „en tu navegador", puedes verificarlo: abre DevTools → Red, elige un archivo y comprueba que no se envía nada con tu imagen.'],
            ['¿Cuántos colores obtengo?', 'Hasta 8 colores dominantes, fusionados si son casi idénticos (ΔE-OKLab), ordenados por cobertura. Sin cuenta y sin límite: el resultado vive en pantalla — recargar o cerrar lo borra, así que guarda o copia lo que quieras.'],
            ['¿Qué hago con la paleta?', 'Cada color enlaza directo a su búsqueda de nombre y su comprobación de contraste; un clic la guarda en tu paleta local, la exporta como variables CSS o config Tailwind, o la envía al generador de escalas OKLCH.'],
        ]],
    'fr' => ['title' => 'Pipette d’image — extrayez une palette sans que la photo quitte votre navigateur',
        'desc' => 'Récupérez les couleurs dominantes de n’importe quelle photo, directement dans le navigateur. Sans envoi, sans compte, sans limite : une palette dédupliquée avec liens vers contraste, échelle de couleurs et export CSS/Tailwind.',
        'h1' => 'Pipette d’image',
        'lead' => 'Extrayez les couleurs dominantes de n’importe quelle image — <strong>la photo ne quitte jamais votre navigateur</strong>. Aucun envoi, aucun compte, aucune limite de palettes ou d’exports ; rien n’est envoyé pour traitement.',
        'fine' => 'Deux réserves honnêtes : les résultats n’existent que sur cet écran (recharger les ferme — enregistrez ou copiez d’abord), et l’outil ne lit que les couleurs : <strong>aucune reconnaissance faciale ou de contenu</strong>, aucun nom de fichier ne quitte la page.',
        'drop' => 'Déposez une image ici ou cliquez pour choisir — elle reste sur cet appareil.',
        'copyCss' => 'Copier CSS', 'copyOklch' => 'Copier oklch', 'copyTw' => 'Copier Tailwind', 'save' => 'Garder dans la palette', 'download' => 'Télécharger ASE', 'scaleLink' => 'Ouvrir dans l’échelle →', 'home' => '← Accueil',
        'noscript' => 'Sans JavaScript, cet outil ne peut pas lire les pixels — le <a href="/color-name-finder/">findeur de noms</a>, le <a href="/color-scale/">générateur d’échelle</a> et le <a href="/contrast/">testeur de contraste</a> statiques fonctionnent toujours en saisissant un HEX.',
        'howH' => 'Comment ça marche',
        'howP' => 'Le fichier est lu par la File API du navigateur dans un canvas local (aucun serveur, aucune métadonnée EXIF touchée). L’image est réduite à ≤512&nbsp;px, regroupée par median-cut, puis les quasi-doublons sont fusionnés par distance OKLab — vous obtenez de vraies couleurs distinctes classées par couverture, pas cinq nuances du même beige.',
        'faqs' => [
            ['Mon image est-elle envoyée quelque part ?', 'Non. Le fichier est lu localement via la File API et dessiné sur un canvas local. Cette page ne fait zéro requête réseau pour votre image — aucun endpoint d’envoi n’existe — et ne lit pas les EXIF. Comme toute promesse « dans votre navigateur », vérifiez vous-même : DevTools → Réseau, choisissez un fichier, observez que rien contenant votre image ne part.'],
            ['Combien de couleurs ?','Jusqu’à 8 couleurs dominantes, fusionnées si quasi identiques (dédupe ΔE-OKLab), ordonnées par couverture. Sans compte, sans plafond, et le résultat reste à l’écran — recharger ou fermer l’efface, donc enregistrez ou copiez.'],
            ['Que faire de la palette ?', 'Chaque couleur renvoie vers sa recherche de nom et ses contrôles de contraste ; un clic l’enregistre dans votre palette locale, l’exporte en variables CSS ou config Tailwind, ou l’envoie au générateur d’échelle OKLCH.'],
        ]],
    'pt' => ['title' => 'Conta-gotos de imagem — extraia uma paleta sem a foto sair do seu navegador',
        'desc' => 'Colha as cores principais de qualquer foto direto no navegador. Sem upload, sem conta, sem limites: paleta deduplicada com links para contraste, escala de cores e exportação CSS/Tailwind.',
        'h1' => 'Conta-gotos de imagem',
        'lead' => 'Extraia as cores dominantes de qualquer imagem — <strong>a foto nunca sai do seu navegador</strong>. Sem upload, sem conta, sem teto de paletas ou exportações; nada é enviado para processamento.',
        'fine' => 'Duas ressalvas honestas: os resultados existem só nesta tela (recarregar os fecha — salve ou copie primeiro), e a ferramenta só lê cores: <strong>sem reconhecimento facial ou de conteúdo</strong>, nenhum nome de arquivo sai da página.',
        'drop' => 'Solte uma imagem aqui ou clique para escolher — ela fica neste dispositivo.',
        'copyCss' => 'Copiar CSS', 'copyOklch' => 'Copiar oklch', 'copyTw' => 'Copiar Tailwind', 'save' => 'Salvar na paleta', 'download' => 'Baixar ASE', 'scaleLink' => 'Abrir na escala de cor →', 'home' => '← Início',
        'noscript' => 'Sem JavaScript esta ferramenta não lê pixels — o <a href="/color-name-finder/">buscador de nomes</a>, o <a href="/color-scale/">gerador de escala</a> e o <a href="/contrast/">verificador de contraste</a> estáticos continuam funcionando com um HEX digitado.',
        'howH' => 'Como funciona',
        'howP' => 'O arquivo é lido pela File API do navegador num canvas local (sem servidor, sem tocar em metadados EXIF). A imagem é reduzida a ≤512&nbsp;px, agrupada por median-cut, e quase-duplicatas são fundidas pela distância OKLab — você recebe cores de fato distintas, ordenadas por cobertura, não cinco sabores do mesmo bege.',
        'faqs' => [
            ['Minha imagem é enviada a algum lugar?', 'Não. O arquivo é lido localmente pela File API e desenhado num canvas local. Esta página faz zero requisições de rede com sua imagem — não existe endpoint de upload — e não lê EXIF. Como toda promessa „no seu navegador", verifique você mesmo: DevTools → Rede, escolha um arquivo e veja que nada com sua imagem sai.'],
            ['Quantas cores recebo?', 'Até 8 cores dominantes, fundidas quando quase idênticas (dedupe ΔE-OKLab), ordenadas por cobertura. Sem conta, sem limite, e o resultado fica na tela — recarregar ou fechar apaga, então salve ou copie.'],
            ['O que faço com a paleta?', 'Cada cor leva direto à busca de nome e aos testes de contraste; um clique salva na sua paleta local, exporta como variáveis CSS ou config Tailwind, ou manda para o gerador de escala OKLCH.'],
        ]],
    'ru' => ['title' => 'Пипетка изображения — палитра без загрузки фото, кадр не покидает браузер',
        'desc' => 'Извлекайте основные цвета из любого фото прямо в браузере. Без загрузки, без аккаунта, без лимитов: дедуплицированная палитра со ссылками на контраст, шкалу и экспорт CSS/Tailwind.',
        'h1' => 'Пипетка изображения',
        'lead' => 'Получите доминантные цвета любого изображения — <strong>картинка никогда не покидает браузер</strong>. Без загрузки, без аккаунта, без потолка палитр и экспортов; никуда не отправляется ничего.',
        'fine' => 'Две честные оговорки: результат живёт только на этом экране (перезагрузка закрывает — сначала сохраните или скопируйте), и инструмент читает только цвета: <strong>без распознавания лиц и содержимого</strong>, имена файлов не покидают страницу.',
        'drop' => 'Перетащите изображение сюда или нажмите для выбора — оно останется на этом устройстве.',
        'copyCss' => 'Копировать CSS', 'copyOklch' => 'Копировать oklch', 'copyTw' => 'Копировать Tailwind', 'save' => 'В копилку палитр', 'download' => 'Скачать ASE', 'scaleLink' => 'Открыть в шкале →', 'home' => '← На главную',
        'noscript' => 'Без JavaScript этот инструмент не читает пиксели — статичные <a href="/color-name-finder/">поиск имён</a>, <a href="/color-scale/">генератор шкалы</a> и <a href="/contrast/">проверка контраста</a> работают и с вручную введённым HEX.',
        'howH' => 'Как это работает',
        'howP' => 'Файл читается File API браузера в локальный canvas (без сервера, EXIF-метаданные не трогаются). Изображение уменьшается до ≤512&nbsp;px, кластеризуется median-cut, почти-дубликаты сливаются по расстоянию OKLab — так вы получаете действительно разные цвета в порядке покрытия, а не пять оттенков одного бежевого.',
        'faqs' => [
            ['Моё изображение куда-то загружается?', 'Нет. Файл читается локально через File API и рисуется на локальном canvas. Страница не делает ни одного сетевого запроса с вашим изображением — эндпоинта загрузки просто нет — и не читает EXIF. Как и любое «в браузере», это проверяется: DevTools → Сеть, выберите файл и убедитесь, что ничего с вашим изображением не уходит.'],
            ['Сколько цветов я получу?', 'До 8 доминантных цветов, слитых при почти идентичности (дедуп по ΔE-OKLab), по убыванию покрытия. Без аккаунта и лимитов; результат живёт на экране — перезагрузка стирает, сохраняйте или копируйте.'],
            ['Что делать с палитрой?', 'Каждый цвет ссылается на поиск имени и проверку контраста; одна кнопка кладёт его в локальную копилку, экспортирует как CSS-переменные или Tailwind-конфиг, или отправляет в генератор OKLCH-шкалы.'],
        ]],
    'it' => ['title' => 'Contagocci da immagine — estrai una palette senza che la foto lasci il browser',
        'desc' => 'Recupera i colori principali da qualsiasi foto direttamente nel browser. Nessun caricamento, nessun account, nessun limite: palette deduplicata con collegamenti a contrasto, scala colori ed export CSS/Tailwind.',
        'h1' => 'Contagocci da immagine',
        'lead' => 'Estrai i colori dominanti da qualsiasi immagine — <strong>la foto non lascia mai il browser</strong>. Nessun upload, nessun account, nessun tetto a palette o export; nulla viene inviato per l’elaborazione.',
        'fine' => 'Due avvertenze oneste: i risultati vivono solo su questo schermo (ricaricare li chiude — prima salva o copia), e lo strumento legge solo colori: <strong>nessun riconoscimento facciale o di contenuti</strong>, nessun nome di file lascia la pagina.',
        'drop' => 'Trascina un’immagine qui o clicca per scegliere — resta su questo dispositivo.',
        'copyCss' => 'Copia CSS', 'copyOklch' => 'Copia oklch', 'copyTw' => 'Copia Tailwind', 'save' => 'Salva nella palette', 'download' => 'Scarica ASE', 'scaleLink' => 'Apri nella scala colori →', 'home' => '← Home',
        'noscript' => 'Senza JavaScript questo strumento non legge i pixel — il <a href="/color-name-finder/">cerca-nomi</a>, il <a href="/color-scale/">generatore di scala</a> e il <a href="/contrast/">verificatore di contrasto</a> statici funzionano comunque inserendo un HEX.',
        'howH' => 'Come funziona',
        'howP' => 'Il file è letto dalla File API del browser in un canvas locale (nessun server, nessun metadato EXIF toccato). L’immagine è ridotta a ≤512&nbsp;px, raggruppata con median-cut, i quasi-duplicati sono fusi per distanza OKLab — ottieni colori davvero distinti ordinati per copertura, non cinque varianti dello stesso beige.',
        'faqs' => [
            ['La mia immagine viene caricata da qualche parte?', 'No. Il file è letto localmente tramite la File API e disegnato su un canvas locale. Questa pagina fa zero richieste di rete con la tua immagine — non esiste endpoint di upload — e non legge gli EXIF. Come ogni promessa „nel browser", verificalo tu: DevTools → Rete, scegli un file e guarda che nulla contenente la tua immagine parte.'],
            ['Quanti colori ottengo?', 'Fino a 8 colori dominanti, fusi se quasi identici (dedupe ΔE-OKLab), ordinati per copertura. Senza account e senza limiti: il risultato resta a video — ricaricare o chiudere lo cancella, quindi salva o copia.'],
            ['Cosa faccio con la palette?', 'Ogni colore rimanda diretto alla ricerca del nome e ai controlli di contrasto; un clic la salva nella palette locale, la esporta come variabili CSS o config Tailwind, o la manda al generatore di scala OKLCH.'],
        ]],
    'kr' => ['title' => '이미지 컬러 피커 — 사진은 브라우저를 떠나지 않아요',
        'desc' => '어떤 사진이든 브라우저에서 바로 주요 색을 뽑습니다. 업로드 없음, 가입 없음, 제한 없음 — 중복 제거된 팔레트에 대비 검사·컬러 스케일·CSS/Tailwind 내보내기 링크가 달려 있어요.',
        'h1' => '이미지 컬러 피커',
        'lead' => '이미지의 지배 색을 추출하세요 — <strong>사진은 브라우저를 절대 떠나지 않습니다</strong>. 업로드도 계정 팔레트 제한도 없고, 처리용으로 전송되는 것도 없어요.',
        'fine' => '정직한 단서 두 가지: 결과는 이 화면에만 존재합니다(새로 고침이면 사라져요 — 먼저 저장하거나 복사), 그리고 도구는 색만 읽습니다: <strong>얼굴·내용물 인식은 하지 않으며</strong> 파일명도 페이지를 벗어나지 않아요.',
        'drop' => '이미지를 여기 놓거나 클릭해 선택하세요 — 이 기기에만 남습니다.',
        'copyCss' => 'CSS 복사', 'copyOklch' => 'oklch 복사', 'copyTw' => 'Tailwind 복사', 'save' => '팔레트 박스에 저장', 'download' => 'ASE 내려받기', 'scaleLink' => '컬러 스케일에서 열기 →', 'home' => '← 홈',
        'noscript' => 'JavaScript가 꺼져 있으면 이 도구는 픽셀을 읽지 못합니다 — 정적인 <a href="/color-name-finder/">이름 찾기</a>, <a href="/color-scale/">스케일 생성기</a>, <a href="/contrast/">대비 검사기</a>는 HEX 입력으로 계속 쓸 수 있어요.',
        'howH' => '작동 방식',
        'howP' => '파일은 브라우저의 File API로 로컬 canvas에 읽히고(서버 경유 없음, EXIF 미접촉), 512&nbsp;px 이하로 축소한 뒤 median-cut으로 묶고 OKLab 거리로 유사색을 병합합니다 — 같은 베이지의 아류 다섯 개가 아니라, 면적순으로 정렬된 진짜 서로 다른 색을 받습니다.',
        'faqs' => [
            ['이미지가 업로드되나요?', '아니요. 파일은 브라우저 File API로만 읽고 로컬 canvas에 그림. 이 페이지는 이미지를 가지고 네트워크 요청을 0회 합니다(업로드 엔드포인트 자체가 존재하지 않아요) — EXIF도 읽지 않습니다. 모든 “브라우저 내부” 주장이 그렇듯 직접 검증할 수 있어요: DevTools → 네트워크 탭에서 파일을 골라 이미지 포함 전송이 없는 걸 확인하세요.'],
            ['색은 몇 개나 주나요?', '최대 8개의 지배색, 거의 같은 색은 병합(ΔE-OKLab)하고 면적순으로 정렬돼요. 가입도 상한도 없고 결과는 화면에만 남습니다 — 새로 고침·닫기면 사라지니 저장이나 복사부터 하세요.'],
            ['팔레트로 뭘 할 수 있나요?', '색마다 이름 조회·대비 검사로 바로 연결되고, 클릭 한 번에 로컬 팔레트 박스 저장, CSS 변수·Tailwind 설정 내보내기, OKLCH 스케일 생성기로 넘기기예요.'],
        ]],
    'jp' => ['title' => '画像カラーピッカー — 写真はブラウザから一歩も出さずにパレット抽出',
        'desc' => 'どんな写真からもブラウザ上で主色を抽出。アップロードなし・アカウントなし・制限なし。重複除去済みのパレットに、コントラスト検査・カラースケール・CSS/Tailwind エクスポートへのリンク付き。',
        'h1' => '画像カラーピッカー',
        'lead' => '画像から支配色を取り出します — <strong>写真はブラウザから絶対に外出しません</strong>。アップロードもアカウントも、パレットやエクスポートの上限もなし。処理名目で送るものもゼロ。',
        'fine' => '正直な但し書き二つ：結果はこの画面にのみ存在（更新で閉じるので先に保存・コピー）、そして読むのは色だけ — <strong>顔や内容物の認識はしません</strong>。ファイル名もページを出ません。',
        'drop' => 'ここに画像をドロップ、またはクリックして選択 — この端末内に留まります。',
        'copyCss' => 'CSS をコピー', 'copyOklch' => 'oklch をコピー', 'copyTw' => 'Tailwind をコピー', 'save' => 'パレットボックスへ保存', 'download' => 'ASE をダウンロード', 'scaleLink' => 'カラースケールで開く →', 'home' => '← ホーム',
        'noscript' => 'JavaScript 無効ではピクセルを読めません — 静的な<a href="/color-name-finder/">名前検索</a>・<a href="/color-scale/">スケール生成器</a>・<a href="/contrast/">コントラスト検査</a>は HEX 直接入力でそのまま使えます。',
        'howH' => '仕組み',
        'howP' => 'ファイルはブラウザの File API でローカル canvas に読み込まれ（サーバー非経路、EXIF 非接触）、512&nbsp;px 以下へ縮小後に median-cut でクラスタ化、OKLab 距離で類似色を統合します。同一ベージュの類品五つではなく、被面積順に並ぶ本当に違う色が届きます。',
        'faqs' => [
            ['画像はアップロードされる？', 'されません。ファイルは File API でローカルに読まれ、ローカル canvas へ描画。このページは画像について通信ゼロ — アップロード先は構造的に存在せず、EXIF も読みません。「ブラウザ内で完結」は全て自社検証可：DevTools のネットワークで、画像を含む送信がないことをご確認ください。'],
            ['色はいくつ出ますか？', '最大 8 支配色。ほぼ同一（ΔE-OKLab）は統合、面積順に並びます。アカウント不要・上限なし。結果は画面のみに留まり、更新や閉じるで消えるため先に保存・コピーを。'],
            ['パレットで何ができる？', '各色が名前検索とコントラスト検査へ直結し、ワンクリックでローカルパレットへ保存、CSS 変数・Tailwind 設定へエクスポート、OKLCH スケール生成器へ引き継げます。'],
        ]],
    'cn' => ['title' => '图片取色器 — 提取色板，照片从不离开浏览器',
        'desc' => '在浏览器里直接从任何照片提取主色。不上传、不注册、无限制：去重后的色板自带对比度检查、色阶生成和 CSS/Tailwind 导出链接。',
        'h1' => '图片取色器',
        'lead' => '从任何图片取出色板 —<strong>照片从不离开你的浏览器</strong>。不上传、不注册，色板与导出都没有上限；没有任何东西被发出去处理。',
        'fine' => '两条诚实的提醒：结果只存在于本屏幕（刷新即关闭——请先保存或复制），且工具只读颜色：<strong>不做人脸或内容识别</strong>，文件名也不出页面。',
        'drop' => '把图片拖到这里，或点击选择 — 它只留在本机。',
        'copyCss' => '复制 CSS', 'copyOklch' => '复制 oklch', 'copyTw' => '复制 Tailwind', 'save' => '存入色板盒', 'download' => '下载 ASE', 'scaleLink' => '在色阶生成器中打开 →', 'home' => '← 返回首页',
        'noscript' => '禁用 JavaScript 时本工具无法读取像素——静态的<a href="/color-name-finder/">颜色名查询</a>、<a href="/color-scale/">色阶生成器</a>和<a href="/contrast/">对比度检查器</a>直接输入 HEX 仍可用。',
        'howH' => '工作原理',
        'howP' => '文件由浏览器 File API 读入本地 canvas（不经服务器、不碰 EXIF 元数据）。图像先缩到 ≤512&nbsp;px，用 median-cut 聚簇，再按 OKLab 距离合并近似色——所以你拿到的是按覆盖率排序、真正互不相同的颜色，而不是同一米色的五种变体。',
        'faqs' => [
            ['我的图片会被上传吗？', '不会。文件仅通过浏览器 File API 本地读取并画在本地 canvas 上。本页对你的图片零网络请求——根本不存在上传端点——也不读 EXIF。所有“在浏览器内”的承诺都可自查：开 DevTools 的网络面板，选个文件，看没有任何含图片的数据发出。'],
            ['能拿到几个颜色？', '最多 8 个主色，近似（ΔE-OKLab）自动合并，按覆盖面积排序。无需账号、没有色板上限；结果只在屏幕上——刷新或关闭即消失，请先行保存或复制。'],
            ['色板能干什么？', '每个颜色直达色名查询与对比度检查；一键存入本地色板盒、导出 CSS 变量或 Tailwind 配置，或送进 OKLCH 色阶生成器。'],
        ]],
    'tw' => ['title' => '圖片取色器 — 提取色板，照片從不離開瀏覽器',
        'desc' => '在瀏覽器裡從任何照片直接提取主色。不上傳、不註冊、無限制：去重後的色板自帶對比檢查、色階產生器和 CSS/Tailwind 匯出連結。',
        'h1' => '圖片取色器',
        'lead' => '從任何圖片取出色板 —<strong>照片從不離開你的瀏覽器</strong>。不上傳、不註冊，色板與匯出都沒有上限；沒有東西被發出去處理。',
        'fine' => '兩條誠實的提醒：結果只存在於本螢幕（重新整理即關閉——請先儲存或複製），且工具唯讀顏色：<strong>不做人臉或內容辨識</strong>，檔名也不出頁面。',
        'drop' => '把圖片拖到這裡，或點擊選擇 — 它只留在本機。',
        'copyCss' => '複製 CSS', 'copyOklch' => '複製 oklch', 'copyTw' => '複製 Tailwind', 'save' => '存入色板盒', 'download' => '下載 ASE', 'scaleLink' => '在色階產生器中開啟 →', 'home' => '← 返回首頁',
        'noscript' => '停用 JavaScript 時本工具無法讀取像素——靜態的<a href="/color-name-finder/">顏色名查詢</a>、<a href="/color-scale/">色階產生器</a>和<a href="/contrast/">對比檢查器</a>直接輸入 HEX 仍可用。',
        'howH' => '運作原理',
        'howP' => '檔案由瀏覽器 File API 讀入本地 canvas（不經伺服器、不碰 EXIF 中繼資料）。圖片先縮到 ≤512&nbsp;px，以 median-cut 聚叢，再按 OKLab 距離合併近似色——所以你拿到的是依覆蓋率排序、真正互不相同的顏色，而非同一米色的五種變體。',
        'faqs' => [
            ['我的圖片會被上傳嗎？', '不會。檔案僅透過瀏覽器 File API 本地讀取並畫在本地 canvas 上。本頁對你的圖片零網路請求——根本不存在上傳端點——也不讀 EXIF。所有「在瀏覽器內」的承諾都可自檢：開 DevTools 的網路面板，選個檔案，看沒有任何含圖片的資料發出。'],
            ['能拿到幾個顏色？', '最多 8 個主色，近似（ΔE-OKLab）自動合併，依覆蓋面積排序。無需帳號、沒有色板上限；結果只在螢幕上——重新整理或關閉即消失，請先行儲存或複製。'],
            ['色板能做什麼？', '每個顏色直達色名查詢與對比檢查；一鍵存入本地色板盒、匯出 CSS 變數或 Tailwind 設定，或送進 OKLCH 色階產生器。'],
        ]],
    'id' => ['title' => 'Pengambil Warna Gambar — ambil palet tanpa foto pernah meninggalkan peramban',
        'desc' => 'Ambil warna utama dari foto mana pun langsung di peramban. Tanpa unggah, tanpa akun, tanpa batas: palet terdeduplikasi dengan tautan ke uji kontras, skala warna, dan ekspor CSS/Tailwind.',
        'h1' => 'Pengambil Warna Gambar',
        'lead' => 'Ambil warna dominan dari gambar apa pun — <strong>gambarnya tak pernah keluar dari peramban Anda</strong>. Tanpa unggah, tanpa akun, tanpa batas palet maupun ekspor; tak ada apa pun yang dikirim untuk diproses.',
        'fine' => 'Dua catatan jujur: hasil hanya hidup di layar ini (muat ulang menutupnya — simpan atau salin dulu), dan alat ini hanya membaca warna: <strong>tanpa pengenalan wajah maupun konten</strong>, tanpa nama berkas yang keluar dari halaman.',
        'drop' => 'Letakkan gambar di sini atau klik untuk memilih — ia tetap di perangkat ini.',
        'copyCss' => 'Salin CSS', 'copyOklch' => 'Salin oklch', 'copyTw' => 'Salin Tailwind', 'save' => 'Simpan ke kotak palet', 'download' => 'Unduh ASE', 'scaleLink' => 'Buka di skala warna →', 'home' => '← Beranda',
        'noscript' => 'Tanpa JavaScript alat ini tak bisa membaca piksel — <a href="/color-name-finder/">pencari nama</a>, <a href="/color-scale/">pembuat skala</a>, dan <a href="/contrast/">pemeriksa kontras</a> statis tetap jalan dengan mengetikkan HEX.',
        'howH' => 'Cara kerjanya',
        'howP' => 'Berkas dibaca File API peramban ke kanvas lokal (tanpa server, tanpa menyentuh metadata EXIF). Gambar diturunkan ke ≤512&nbsp;px, dikelompokkan dengan median-cut, lalu kemiripan digabung lewat jarak OKLab — jadi Anda benar-benar dapat warna yang berbeda, diurutkan berdasarkan cakupan, bukan lima rasa dari beige yang sama.',
        'faqs' => [
            ['Apakah gambar saya diunggah?', 'Tidak. Berkas dibaca secara lokal lewat File API peramban dan digambar di kanvas lokal. Halaman ini nol permintaan jaringan untuk gambar Anda — memang tak ada titik unggah — dan tidak membaca EXIF. Seperti semua klaim „di peramban", Anda bisa membuktikannya sendiri: buka DevTools → Jaringan, pilih berkas, dan lihat tak ada apa pun berisi gambar Anda yang terkirim.'],
            ['Berapa warna yang saya dapat?', 'Maksimum 8 warna dominan, digabung bila nyaris identik (dedupe ΔE-OKLab), diurutkan menurut cakupan. Tanpa akun, tanpa batas palet; hasilnya hanya di layar — muat ulang atau tutup dan ia hilang, jadi simpan atau salin yang Anda mau.'],
            ['Apa yang bisa saya lakukan dengan paletnya?', 'Setiap warna terhubung langsung ke pencarian nama dan uji kontras; sekali klik menyimpannya ke kotak palet lokal, mengekspornya sebagai variabel CSS atau konfigurasi Tailwind, atau mengirimnya ke pembuat skala OKLCH.'],
        ]],
];

const ICP_CSS = <<<'CSS'
<style>
.icp-drop{display:block;border:2px dashed var(--line,#cbd5e1);border-radius:12px;padding:22px;text-align:center;color:var(--muted,#475569);cursor:pointer;margin:14px 0}
.icp-drop input{margin-right:8px}
.icp-preview img{max-width:180px;max-height:140px;border-radius:10px;border:1px solid var(--line,#e2e8f0)}
.icp-pal{display:grid;grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:10px;margin:14px 0}
.icp-sw{border:1px solid var(--line,#e2e8f0);border-radius:10px;overflow:hidden;background:var(--surface,#f8fafc)}
.icp-sw .chip{height:56px}
.icp-sw .meta{padding:6px 9px;font-size:.82rem}
.icp-sw .meta a{margin-right:6px}
.icp-act{margin:10px 0}
.icp-fine{font-size:.92rem;color:var(--muted,#475569)}
@media(max-width:680px){.icp-pal{grid-template-columns:repeat(2,1fr)}}
</style>
CSS;

const ICP_JS = <<<'JS'
<script>
(function(){
var file=document.getElementById('icp-file'),pal=document.getElementById('icp-pal'),prev=document.getElementById('icp-preview'),act=document.getElementById('icp-act');
var CUR=[];
function rgb2lin(c){c/=255;return c<=0.04045?c/12.92:Math.pow((c+0.055)/1.055,2.4);}
function hex(r,g,b){return'#'+[r,g,b].map(function(v){return v.toString(16).padStart(2,'0');}).join('').toUpperCase();}
function oklab(r,g,b){var R=rgb2lin(r),G=rgb2lin(g),B=rgb2lin(b);
 var l=0.4122214708*R+0.5363325363*G+0.0514459929*B,m=0.2119034982*R+0.6806995451*G+0.1073969566*B,s=0.0883024619*R+0.2817188376*G+0.6299787005*B;
 var l_=Math.cbrt(l),m_=Math.cbrt(m),s_=Math.cbrt(s);
 return[0.2104542553*l_+0.7936177850*m_-0.0040720468*s_,1.9779984951*l_-2.4285922050*m_+0.4505937099*s_,0.0259040371*l_+0.7827717662*m_-0.8086757660*s_];}
function medcut(px){ // px=[[r,g,b],...]
 var box=function(list){var mn=[255,255,255],mx=[0,0,0];list.forEach(function(p){for(var i=0;i<3;i++){if(p[i]<mn[i])mn[i]=p[i];if(p[i]>mx[i])mx[i]=p[i];}});
  var sp=mx.map(function(v,i){return v-mn[i];}),ax=sp[0]>=sp[1]?(sp[0]>=sp[2]?0:2):(sp[1]>=sp[2]?1:2);
  return{list:list,mn:mn,mx:mx,ax:ax,vol:(mx[0]-mn[0]+1)*(mx[1]-mn[1]+1)*(mx[2]-mn[2]+1)};};
 var boxes=[box(px)];
 while(true){var t=0;for(var i=0;i<boxes.length;i++)t+=boxes[i].list.length;
  var cand=-1,cv=-1;for(i=0;i<boxes.length;i++){if(boxes[i].list.length>8&&boxes[i].vol>cv){cv=boxes[i].vol;cand=i;}}
  if(cand<0||boxes.length>=10)break;
  var b=boxes[cand],L=b.list.slice().sort(function(x,y){return x[b.ax]-y[b.ax];}),mid=L.length>>1;
  boxes.splice(cand,1,box(L.slice(0,mid)),box(L.slice(mid)));}
 return boxes.filter(function(b){return b.list.length>=8;}).map(function(b){
  var n=b.list.length,sum=[0,0,0];b.list.forEach(function(p){sum[0]+=p[0];sum[1]+=p[1];sum[2]+=p[2];});
  return{c:[Math.round(sum[0]/n),Math.round(sum[1]/n),Math.round(sum[2]/n)],share:n};});
}
function dedupe(cols){var out=[];cols.forEach(function(x){var l1=oklab(x.c[0],x.c[1],x.c[2]);
 for(var i=0;i<out.length;i++){var l2=out[i].l,d=Math.sqrt(Math.pow(l1[0]-l2[0],2)+Math.pow(l1[1]-l2[1],2)+Math.pow(l1[2]-l2[2],2));
  if(d<0.06){out[i].share+=x.share;return;}}
 out.push({c:x.c,l:l1,share:x.share});});
 return out.sort(function(a,b){return b.share-a.share;}).slice(0,8);}
function lumOf(r,g,b){return 0.2126*rgb2lin(r)+0.7152*rgb2lin(g)+0.0722*rgb2lin(b);}
function ratio(a,b){var x=lumOf(a[0],a[1],a[2])+0.05,y=lumOf(b[0],b[1],b[2])+0.05;return Math.round(Math.max(x,y)/Math.min(x,y)*100)/100;}
function render(cols,total){var t=total||cols.reduce(function(s,x){return s+x.share;},0)||1;
 function ipLch(r,g,b){var f=function(x){x/=255;return x<=0.04045?x/12.92:Math.pow((x+0.055)/1.055,2.4);};
 var R=f(r),G=f(g),B=f(b);
 var l=Math.cbrt(0.4122214708*R+0.5363325363*G+0.0514459929*B),m=Math.cbrt(0.2119034982*R+0.6806995451*G+0.1073969566*B),s=Math.cbrt(0.0883024619*R+0.2817188376*G+0.6299787005*B);
 var L=0.2104542553*l+0.7936177850*m-0.0040720468*s,A=1.9779984951*l-2.4285922050*m+0.4505937099*s,Bb=0.0259040371*l+0.7827717662*m-0.8086757660*s;
 return 'oklch('+L.toFixed(3)+' '+Math.sqrt(A*A+Bb*Bb).toFixed(3)+' '+(((Math.atan2(Bb,A)*180/Math.PI)%360+360)%360).toFixed(1)+'deg)';}
pal.innerHTML=cols.map(function(x){var h=hex(x.c[0],x.c[1],x.c[2]);
  var wb=ratio(x.c,[255,255,255]),bb=ratio(x.c,[0,0,0]);
  return'<div class="icp-sw"><div class="chip" style="background:'+h+'"></div><div class="meta"><b>'+h+'</b><span>'+Math.round(x.share/t*100)+'%</span><br>'
   +'<a href="/color-name-finder/#p='+h.slice(1)+'">name</a><a href="/contrast/#p='+h.slice(1)+',FFFFFF">contrast '+Math.max(wb,bb).toFixed(1)+':1</a><code class="ip-lch">'+ipLch(x.c[0],x.c[1],x.c[2])+'</code></div></div>';}).join('');
 CUR=cols.map(function(x){return hex(x.c[0],x.c[1],x.c[2]);});act.hidden=!CUR.length;
 var sc=document.getElementById('icp-scale');if(CUR.length&&sc)sc.href='/color-scale/#p='+(CUR[0]||'').slice(1);}
function runCanvas(cv){var w=cv.width,h=cv.height;var r=Math.min(1,512/Math.max(w,h));
 var c2=document.createElement('canvas');c2.width=Math.max(1,Math.round(w*r));c2.height=Math.max(1,Math.round(h*r));
 var ctx=c2.getContext('2d',{willReadFrequently:true});ctx.drawImage(cv,0,0,c2.width,c2.height);
 var d=ctx.getImageData(0,0,c2.width,c2.height).data,px=[];
 for(var i=0;i<d.length;i+=4){if(d[i+3]<128)continue;px.push([d[i],d[i+1],d[i+2]]);}
 if(!px.length)return;render(dedupe(medcut(px)),px.length);}
    window.ACP={runCanvas:runCanvas}; // 测试钩子（同源程序入口，与文件路径同码路）
    function bindKit(){var tw=document.getElementById('icp-tailwind'),ase=document.getElementById('icp-ase');if(tw&&!tw._b){tw._b=1;tw.addEventListener('click',function(){if(!window.acExportTailwind||!CUR.length)return;var ta=document.createElement('textarea');ta.value=acExportTailwind(CUR,'image');document.body.appendChild(ta);ta.select();try{document.execCommand('copy');}catch(e){}ta.remove();tw.textContent='✓';setTimeout(function(){tw.textContent='Copy Tailwind';},1200);});}if(ase&&!ase._b){ase._b=1;ase.addEventListener('click',function(){if(!window.acExportAseBlob||!CUR.length)return;window.acExportDl(acExportAseBlob(CUR,'image'),'palette.ase');});}}bindKit();
if(file)file.addEventListener('change',function(){var f=file.files&&file.files[0];if(!f)return;
 var u=URL.createObjectURL(f),img=new Image();
 img.onload=function(){prev.hidden=false;prev.innerHTML='';prev.appendChild(img);
  var cv=document.createElement('canvas');cv.width=img.naturalWidth;cv.height=img.naturalHeight;
  cv.getContext('2d').drawImage(img,0,0);runCanvas(cv);URL.revokeObjectURL(u);};
 img.src=u;});
function copy(txt){if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(txt).catch(function(){});}}
var b1=document.getElementById('icp-css');if(b1)b1.addEventListener('click',function(){copy(':root {\n'+CUR.map(function(h,i){return'  --color-'+(i+1)+': '+h+';';}).join('\n')+'\n}');});
var b2=document.getElementById('icp-tw');if(b2)b2.addEventListener('click',function(){copy('colors: {\n  picked: {\n'+CUR.map(function(h,i){return"    "+(i+1)+": '"+h+"',";}).join('\n')+'\n  }\n}');});
var b2l=document.getElementById('icp-lchbtn');if(b2l)b2l.addEventListener('click',function(){copy(CUR.map(function(h){var c=h.replace('#','');var r=parseInt(c.slice(0,2),16),g=parseInt(c.slice(2,4),16),b=parseInt(c.slice(4,6),16);return ipLch(r,g,b);}).join('\n'));});
var b3=document.getElementById('icp-save');if(b3)b3.addEventListener('click',function(){if(window.Keep&&CUR.length){var res=Keep.save('Image picks '+CUR.length,CUR,'/image-color-picker/');b3.textContent=res&&res.ok?('Saved ✓'+(res.dup?' (already there)':'') ):'Save failed';}});
})();
</script>
JS;

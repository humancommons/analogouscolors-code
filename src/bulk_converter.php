<?php
declare(strict_types=1);
/**
 * /bulk-converter/ —— A5 批量转换（N 色一次进出 + JSON/CSV 导出 + 无 JS 可读态）。M173·队列A1。
 * 口径出处：资料/思路排产映射-20261221.md A5 行「批量转换（N 色一次进出）❌未做（colorconv 单色）」
 * ＋老板 12-22 排队令 A1「批量结果 JSON/CSV 导出＋无 JS 可读态——帮设计/打印散户最实」。
 * 双引擎：SSR 静态样例表用 lib/color.php（PHP 母版），浏览器端 JS 镜像同公式（A3/A4 纪律）；
 * 坏行点名不猜测、零上传、无注册。仅英文 MVP（沿 name-finder/audit-report 先例）。
 */
require_once __DIR__ . '/render.php';
require_once __DIR__ . '/lib/color.php';

/** 默认样例（SSR 表与 textarea 预填同源） */
function bc_samples(): array
{
    return ['#1f6feb', '#e63946', '#f4a261', '#2a9d8f', '#7b2cbf', '#111111'];
}

/** 一行转换结果（PHP 母版；JS 镜像见 BC_JS） */
function bc_convert(string $hex): array
{
    [$r, $g, $b] = hex2rgb($hex);
    [$h, $s, $l] = rgb2hsl($r, $g, $b);
    $hsv = rgb2hsv($r, $g, $b);
    $cmyk = rgb2cmyk($r, $g, $b);
    $okl = rgb2oklch($r, $g, $b);
    $rw = round(contrastRatio('ffffff', $hex), 2);
    $rb = round(contrastRatio('000000', $hex), 2);
    $rec = $rw >= $rb ? 'ffffff' : '000000';
    return [
        'hex' => '#' . strtoupper($hex),
        'rgb' => "rgb($r $g $b)",
        'hsl' => sprintf('hsl(%d %d%% %d%%)', (int) round($h), $s, $l),
        'hsv' => sprintf('hsv(%d %d%% %d%%)', (int) round($hsv[0]), $hsv[1], $hsv[2]),
        'cmyk' => sprintf('cmyk(%d%% %d%% %d%% %d%%)', $cmyk[0], $cmyk[1], $cmyk[2], $cmyk[3]),
        'oklch' => sprintf('oklch(%.3f %.3f %.1f)', $okl[0], $okl[1], $okl[2]),
        'contrast_white' => $rw, 'contrast_black' => $rb,
        'wcag_white' => wcagLevel($rw), 'wcag_black' => wcagLevel($rb),
        'recommended_text' => '#' . strtoupper($rec),
    ];
}

function renderBulkConverter(string $lang = 'en', string $origin = ''): string
{
    $origin = $origin !== '' ? rtrim($origin, '/') : SITE_ORIGIN;
    $L = isset(BC_I18N[$lang]) ? BC_I18N[$lang] : BC_I18N['en'];
    $lang = isset(BC_I18N[$lang]) ? $lang : 'en';
    $url = $origin . '/bulk-converter/';
    $title = $L['title'];
    $desc = $L['desc'];

    $faqs = $L['faqs'];
    $faqJson = ['@context' => 'https://schema.org', '@type' => 'FAQPage','dateModified' => SCHEMA_BUILD_DATE, 
        'mainEntity' => array_map(static fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faqs)];
    $appJson = ['@context' => 'https://schema.org', '@type' => 'WebApplication', 'name' => $L['h1'],
        'url' => $url, 'applicationCategory' => 'UtilitiesApplication', 'operatingSystem' => 'Any',
        'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
        'description' => $desc];
    $crumb = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => $L['crumbHome'], 'item' => $origin . '/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => $L['h1'], 'item' => $url]]];
    $ld = '<script type="application/ld+json">' . json_encode($appJson, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n"
        . '<script type="application/ld+json">' . json_encode($faqJson, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n"
        . '<script type="application/ld+json">' . json_encode($crumb, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";

    /* SSR 静态样例表（无 JS 可读态：完整样例行 + 表头 + 说明） */
    $rows = '';
    foreach (bc_samples() as $hx) {
        $c = bc_convert(ltrim($hx, '#'));
        $rows .= '<tr><td><span class="bc-sw" style="background:' . h($c['hex']) . '"></span><code>' . h($c['hex']) . '</code></td>'
            . '<td><code>' . h($c['rgb']) . '</code></td><td><code>' . h($c['hsl']) . '</code></td><td><code>' . h($c['hsv']) . '</code></td><td><code>' . h($c['cmyk']) . '</code></td>'
            . '<td><code>' . h($c['oklch']) . '</code></td><td>' . number_format($c['contrast_white'], 2) . ' (' . h($c['wcag_white']) . ')</td>'
            . '<td>' . number_format($c['contrast_black'], 2) . ' (' . h($c['wcag_black']) . ')</td><td><code>' . h($c['recommended_text']) . '</code></td></tr>';
    }
    $ssr = '<div class="bc-wrap" role="region" aria-label="' . h($L['ssrAria']) . '" tabindex="0"><table class="bc-table"><thead><tr><th>HEX</th><th>RGB</th><th>HSL</th><th>HSV</th><th>CMYK</th><th>OKLCH</th><th>' . h($L['thWhite']) . '</th><th>' . h($L['thBlack']) . '</th><th>' . h($L['thText']) . '</th></tr></thead><tbody>' . $rows . '</tbody></table></div>'
        . '<p class="bc-note">' . h($L['ssrNote']) . '</p>';

    $ta = implode("\n", bc_samples());
    $hreflang = '';
    foreach (array_intersect(BAKE_KEEP, array_keys(BC_I18N)) as $hl) {
        $hreflang .= '<link rel="alternate" hreflang="' . h(HTML_LANG[$hl]) . '" href="' . h($origin . ($hl === 'en' ? '/' : '/' . $hl . '/') . 'bulk-converter/') . '">' . "\n";
    }
    $hreflang .= '<link rel="alternate" hreflang="x-default" href="' . h($url) . '">';
    $o = htmlHead($lang, $title, $desc, $url, $hreflang, $ld);
    $o .= '<body data-slug="bulk-converter-tool" data-lang="' . h($lang) . '">' . "\n" . siteHeader($lang, '');
    $o .= '<style>' . BC_CSS . '</style>' . "\n";
    $o .= '<main id="main" class="wrap">' . "\n"
        . share_noscript($lang)
        . '<h1>' . h($L['h1']) . '</h1>' . "\n"
        . '<p class="lead">' . $L['lead'] . '</p>' . "\n"
        . '<div class="bc-tool">'
        . '<label for="bc-in">' . h($L['inLabel']) . '</label>'
        . '<textarea id="bc-in" rows="8" spellcheck="false">' . h($ta) . '</textarea>'
        . '<p class="bc-note">' . $L['accepted'] . '</p>'
        . '<div class="bc-acts">'
        . '<button type="button" class="btn" id="bc-json">' . h($L['btnJson']) . '</button>'
        . '<button type="button" class="btn" id="bc-csv">' . h($L['btnCsv']) . '</button>'
        . '<button type="button" class="btn" id="bc-copy">' . h($L['btnCopy']) . '</button>'
        . '<button type="button" class="btn" id="bc-print">' . h($L['btnPrint']) . '</button>'
        . '</div>'
        . '<p id="bc-msg" class="bc-note" aria-live="polite"></p>'
        . '<div id="bc-out" class="bc-out"></div>'
        . '</div>' . "\n"
        . '<noscript><h2>' . h($L['noscriptH']) . '</h2>' . $ssr . '</noscript>' . "\n"
        . '<h2>' . h($L['questionsH']) . '</h2>' . "\n";
    foreach ($faqs as $f) { $o .= '<h3>' . h($f[0]) . '</h3><p>' . h($f[1]) . '</p>' . "\n"; }
    $o .= '<p class="bc-note">' . $L['footNote'] . '</p>' . "\n"
        . '<p><a class="btn" id="bc-backlink" href="' . h('/') . '">' . h($L['home']) . '</a></p>' . "\n"
        . "</main>\n" . BC_JS . siteFooter($lang) . "\n</html>\n";
    return $o;
}

const BC_I18N = [
    'en' => ['title' => 'Bulk Color Converter — HEX/RGB/HSL/HSV/CMYK/OKLCH for Many Colors at Once, JSON & CSV Export',
        'desc' => 'Paste a list of colors (HEX, rgb, hsl, oklch or common names) and get every notation for all of them in one table — RGB, HSL, HSV, CMYK, OKLCH plus WCAG contrast against white and black. Export the whole result as JSON or CSV, or print it. Free, no signup, nothing is uploaded.',
        'h1' => 'Bulk Color Converter', 'crumbHome' => 'Home',
        'lead' => 'Paste HEX colors one per line (with or without <code>#</code>) and every notation comes back in one table — including WCAG contrast against white and black. <strong>Export the result as JSON or CSV</strong>, print it, or copy the rows. Nothing is uploaded; the conversion runs in your browser, and the same engine is computed server-side for the sample below.',
        'inLabel' => 'Colors (up to 200 lines)',
        'accepted' => 'Accepted per line: <code>#rrggbb</code>, <code>rrggbb</code>, <code>#rgb</code>. Anything else is named back to you, not guessed.',
        'btnJson' => 'Download JSON', 'btnCsv' => 'Download CSV', 'btnCopy' => 'Copy TSV', 'btnPrint' => 'Print / save as PDF',
        'noscriptH' => 'Sample output (no JavaScript)', 'ssrAria' => 'Conversion sample table',
        'ssrNote' => 'Sample computed on the server — this is what the tool outputs; the live table and exports run in your browser.',
        'thWhite' => 'vs white', 'thBlack' => 'vs black', 'thText' => 'Text on it',
        'questionsH' => 'Questions', 'home' => '← Analogous Colors home',
        'footNote' => 'Contrast values are WCAG 2.2 relative luminance; single-color deep dives live on each color page, and the single converter is at <a href="/color-converter/">/color-converter/</a>. Data behind the ~500 named colors: <a href="/data/">/data/</a> (CC BY 4.0).',
        'faqs' => [
            ['How many colors can I convert at once?', 'Up to 200 lines per run — enough for a full brand ramp or a print swatch sheet. Results sort in your input order; bad lines are listed, never guessed around.'],
            ['Which notations come out?', 'HEX (uppercased), rgb(), hsl(), hsv(), cmyk(), oklch(), plus the WCAG 2.2 contrast ratios of the color against white and black with their pass levels and the recommended text color.'],
            ['Which formats can I paste in?', 'One color per line, any mix of: HEX (#3C7DFF or 3c7dff), rgb(60 125 255), hsl(220 100% 60%), oklch(0.7 0.14 250) — and 26 common color names (coral, teal, gold…). Anything unreadable lands in the skipped list with its line number, never guessed around.'],
            ['Is the CSV Excel-safe?', 'Yes — UTF-8 with BOM and quoted fields; double-click opens cleanly. The JSON mirrors the CSV rows one-for-one with numeric contrast fields.'],
        ]],
    'de' => ['title' => 'Bulk-Farbkonverter — HEX/RGB/HSL/HSV/CMYK/OKLCH für viele Farben zugleich, JSON & CSV Export',
        'desc' => 'Farbliste einfügen (HEX, rgb, hsl, oklch oder gängige Namen) und jede Schreibweise aller Farben in einer Tabelle — RGB, HSL, HSV, CMYK, OKLCH plus WCAG-Kontrast auf Weiß und Schwarz. Ergebnis als JSON oder CSV exportieren oder drucken. Kostenlos, ohne Konto, nichts wird hochgeladen.',
        'h1' => 'Bulk-Farbkonverter', 'crumbHome' => 'Start',
        'lead' => 'HEX-Farben zeilenweise einfügen (mit oder ohne <code>#</code>) — alle Schreibweisen kommen als Tabelle zurück, inklusive WCAG-Kontrast auf Weiß und Schwarz. <strong>Ergebnis als JSON oder CSV exportieren</strong>, drucken oder Zeilen kopieren. Nichts wird hochgeladen; die Umrechnung läuft im Browser, dieselbe Engine berechnet das Server-Beispiel unten.',
        'inLabel' => 'Farben (bis zu 200 Zeilen)',
        'accepted' => 'Pro Zeile akzeptiert: <code>#rrggbb</code>, <code>rrggbb</code>, <code>#rgb</code>. Alles andere wird beim Namen genannt, nicht geraten.',
        'btnJson' => 'JSON herunterladen', 'btnCsv' => 'CSV herunterladen', 'btnCopy' => 'TSV kopieren', 'btnPrint' => 'Drucken / als PDF speichern',
        'noscriptH' => 'Beispielausgabe (ohne JavaScript)', 'ssrAria' => 'Konvertierungs-Beispiel-Tabelle',
        'ssrNote' => 'Beispiel serverseitig berechnet — so sieht die Ausgabe aus; Live-Tabelle und Exporte laufen im Browser.',
        'thWhite' => 'auf Weiß', 'thBlack' => 'auf Schwarz', 'thText' => 'Text darauf',
        'questionsH' => 'Fragen', 'home' => '← Zurück zu Analogous Colors',
        'footNote' => 'Kontrastwerte sind WCAG 2.2 relative Leuchtkraft; Einzelfarbendetails liegen auf den Farbseiten, der Einzelkonverter unter <a href="/color-converter/">/color-converter/</a>. Daten zu ~500 benannten Farben: <a href="/data/">/data/</a> (CC BY 4.0).',
        'faqs' => [
            ['Wie viele Farben schaffe ich auf einmal?', 'Bis zu 200 Zeilen pro Durchlauf — genug für eine komplette Markenrampe oder einen Druckfächer. Ergebnisse bleiben in Eingabereihenfolge; fehlerhafte Zeilen werden gelistet, nie umgeraten.'],
            ['Welche Schreibweisen kommen raus?', 'HEX (groß), rgb(), hsl(), hsv(), cmyk(), oklch(), plus die WCAG-2.2-Kontrastverhältnisse gegen Weiß und Schwarz mit Bestehensstufen und empfohlener Textfarbe.'],
            ['Welche Formate kann ich einfügen?', 'Eine Farbe pro Zeile, frei gemischt: HEX (#3C7DFF oder 3c7dff), rgb(60 125 255), hsl(220 100% 60%), oklch(0.7 0.14 250) — und 26 gängige Farbnamen (coral, teal, gold…). Unlesbares landet mit Zeilennummer in der Übersprungen-Liste, wird nie geraten.'],
            ['Ist die CSV Excel-sicher?', 'Ja — UTF-8 mit BOM und umschlossenen Feldern; Doppelklick öffnet sauber. Das JSON spiegelt die CSV-Zeilen eins zu eins mit numerischen Kontrastfeldern.'],
        ]],
    'es' => ['title' => 'Convertor masivo de colores — HEX/RGB/HSL/HSV/CMYK/OKLCH para muchos colores, export JSON y CSV',
        'desc' => 'Pega una lista de colores (HEX, rgb, hsl, oklch o nombres comunes) y obtén todas las notaciones en una tabla — RGB, HSL, HSV, CMYK, OKLCH más contraste WCAG sobre blanco y negro. Exporta el resultado como JSON o CSV, o imprímelo. Gratis, sin cuenta, nada se sube.',
        'h1' => 'Convertor masivo', 'crumbHome' => 'Inicio',
        'lead' => 'Pega colores HEX uno por línea (con o sin <code>#</code>) y todas las notaciones vuelven en una tabla, incluido el contraste WCAG sobre blanco y negro. <strong>Exporta el resultado como JSON o CSV</strong>, imprímelo o copia las filas. Nada se sube; la conversión corre en tu navegador y el mismo motor calcula el ejemplo del servidor.',
        'inLabel' => 'Colores (hasta 200 líneas)',
        'accepted' => 'Aceptado por línea: <code>#rrggbb</code>, <code>rrggbb</code>, <code>#rgb</code>. Lo demás se te nombra, no se adivina.',
        'btnJson' => 'Descargar JSON', 'btnCsv' => 'Descargar CSV', 'btnCopy' => 'Copiar TSV', 'btnPrint' => 'Imprimir / guardar PDF',
        'noscriptH' => 'Salida de ejemplo (sin JavaScript)', 'ssrAria' => 'Tabla de ejemplo de conversión',
        'ssrNote' => 'Ejemplo calculado en el servidor — así sale la herramienta; la tabla viva y los exportes corren en tu navegador.',
        'thWhite' => 'sobre blanco', 'thBlack' => 'sobre negro', 'thText' => 'Texto encima',
        'questionsH' => 'Preguntas', 'home' => '← Volver a Analogous Colors',
        'footNote' => 'Los contrastes son luminancia relativa WCAG 2.2; el análisis monocolor vive en cada página de color y el conversor simple está en <a href="/color-converter/">/color-converter/</a>. Datos de los ~500 colores nombrados: <a href="/data/">/data/</a> (CC BY 4.0).',
        'faqs' => [
            ['¿Cuántos colores convierto de una vez?', 'Hasta 200 líneas por tanda — suficiente para una rampa de marca completa o un abanico impreso. Los resultados guardan tu orden de entrada; las líneas malas se listan, nunca se adivinan.'],
            ['¿Qué notaciones salen?', 'HEX (en mayúsculas), rgb(), hsl(), hsv(), cmyk(), oklch(), más los ratios WCAG 2.2 contra blanco y negro con sus niveles de aprobación y el color de texto recomendado.'],
            ['¿Qué formatos puedo pegar?', 'Un color por línea, en cualquier mezcla: HEX (#3C7DFF o 3c7dff), rgb(60 125 255), hsl(220 100% 60%), oklch(0.7 0.14 250) — y 26 nombres comunes (coral, teal, gold…). Lo ilegible va a la lista de omitidas con su número de línea, sin adivinar.'],
            ['¿El CSV abre bien en Excel?', 'Sí — UTF-8 con BOM y campos entrecomillados; doble clic y abre limpio. El JSON espeja las filas del CSV una a una con los contrastes numéricos.'],
        ]],
    'fr' => ['title' => 'Convertisseur en masse — HEX/RGB/HSL/HSV/CMYK/OKLCH pour de nombreuses couleurs, export JSON & CSV',
        'desc' => 'Collez une liste de couleurs (HEX, rgb, hsl, oklch ou noms courants) et obtenez toutes les notations dans un seul tableau — RGB, HSL, HSV, CMYK, OKLCH plus le contraste WCAG sur blanc et noir. Exportez le résultat en JSON ou CSV, ou imprimez-le. Gratuit, sans compte, rien n’est envoyé.',
        'h1' => 'Convertisseur en masse', 'crumbHome' => 'Accueil',
        'lead' => 'Collez des couleurs HEX ligne par ligne (avec ou sans <code>#</code>) — toutes les notations reviennent dans un tableau, y compris le contraste WCAG sur blanc et noir. <strong>Exportez le résultat en JSON ou CSV</strong>, imprimez-le ou copiez les lignes. Rien n’est envoyé ; la conversion tourne dans le navigateur et le même moteur calcule l’exemple côté serveur.',
        'inLabel' => 'Couleurs (jusqu’à 200 lignes)',
        'accepted' => 'Accepté par ligne : <code>#rrggbb</code>, <code>rrggbb</code>, <code>#rgb</code>. Tout le reste vous est nommé, pas deviné.',
        'btnJson' => 'Télécharger JSON', 'btnCsv' => 'Télécharger CSV', 'btnCopy' => 'Copier TSV', 'btnPrint' => 'Imprimer / PDF',
        'noscriptH' => 'Exemple de sortie (sans JavaScript)', 'ssrAria' => 'Tableau d’exemple de conversion',
        'ssrNote' => 'Exemple calculé côté serveur — voici ce que rend l’outil ; le tableau vivant et les exports tournent dans le navigateur.',
        'thWhite' => 'sur blanc', 'thBlack' => 'sur noir', 'thText' => 'Texte dessus',
        'questionsH' => 'Questions', 'home' => '← Retour à Analogous Colors',
        'footNote' => 'Les contrastes sont la luminance relative WCAG 2.2 ; l’analyse monochrome vit sur chaque page couleur, le convertisseur simple est sur <a href="/color-converter/">/color-converter/</a>. Données des ~500 couleurs nommées : <a href="/data/">/data/</a> (CC BY 4.0).',
        'faqs' => [
            ['Combien de couleurs à la fois ?', 'Jusqu’à 200 lignes par lot — de quoi couvrir une rampe de marque complète ou une planche d’échantillons imprimée. Les résultats gardent votre ordre de saisie ; les lignes fautives sont listées, jamais devinées.'],
            ['Quelles notations en sortent ?', 'HEX (majuscules), rgb(), hsl(), hsv(), cmyk(), oklch(), plus les ratios WCAG 2.2 contre blanc et noir avec leurs niveaux de réussite et la couleur de texte recommandée.'],
            ['Quels formats coller ?', 'Une couleur par ligne, en tout mélange : HEX (#3C7DFF ou 3c7dff), rgb(60 125 255), hsl(220 100% 60%), oklch(0.7 0.14 250) — et 26 noms courants (coral, teal, gold…). Tout illisible tombe dans la liste des sauts avec son numéro de ligne, sans devinette.'],
            ['Le CSV est-il sûr pour Excel ?', 'Oui — UTF-8 avec BOM et champs entre guillemets ; double-clic ouvre proprement. Le JSON reflète ligne à ligne le CSV avec des champs de contraste numériques.'],
        ]],
    'pt' => ['title' => 'Conversor em lote — HEX/RGB/HSL/HSV/CMYK/OKLCH para muitas cores, exportação JSON e CSV',
        'desc' => 'Cole uma lista de cores (HEX, rgb, hsl, oklch ou nomes comuns) e receba todas as notações numa tabela só — RGB, HSL, HSV, CMYK, OKLCH mais contraste WCAG sobre branco e preto. Exporte o resultado em JSON ou CSV, ou imprima. Grátis, sem cadastro, nada é enviado.',
        'h1' => 'Conversor em lote', 'crumbHome' => 'Início',
        'lead' => 'Cole cores HEX uma por linha (com ou sem <code>#</code>) — todas as notações voltam numa tabela, incluindo contraste WCAG sobre branco e preto. <strong>Exporte o resultado em JSON ou CSV</strong>, imprima ou copie as linhas. Nada é enviado; a conversão roda no navegador e o mesmo motor calcula o exemplo do servidor.',
        'inLabel' => 'Cores (até 200 linhas)',
        'accepted' => 'Aceito por linha: <code>#rrggbb</code>, <code>rrggbb</code>, <code>#rgb</code>. O resto é dito pelo nome, não adivinhado.',
        'btnJson' => 'Baixar JSON', 'btnCsv' => 'Baixar CSV', 'btnCopy' => 'Copiar TSV', 'btnPrint' => 'Imprimir / salvar PDF',
        'noscriptH' => 'Saída de exemplo (sem JavaScript)', 'ssrAria' => 'Tabela de exemplo de conversão',
        'ssrNote' => 'Exemplo calculado no servidor — é assim que a ferramenta responde; a tabela ao vivo e as exportações rodam no navegador.',
        'thWhite' => 'sobre branco', 'thBlack' => 'sobre preto', 'thText' => 'Texto em cima',
        'questionsH' => 'Perguntas', 'home' => '← Voltar ao Analogous Colors',
        'footNote' => 'Os contrastes são luminância relativa WCAG 2.2; a análise monocor vive em cada página de cor e o conversor simples está em <a href="/color-converter/">/color-converter/</a>. Dados das ~500 cores nomeadas: <a href="/data/">/data/</a> (CC BY 4.0).',
        'faqs' => [
            ['Quantas cores de uma vez?', 'Até 200 linhas por rodada — o bastante para uma rampa de marca inteira ou cartela de impressão. Os resultados mantêm sua ordem de entrada; linhas ruins são listadas, nunca contornadas por chute.'],
            ['Que notações saem?', 'HEX (maiúsculo), rgb(), hsl(), hsv(), cmyk(), oklch(), mais os ratios WCAG 2.2 contra branco e preto com seus níveis de aprovação e a cor de texto recomendada.'],
            ['Que formatos posso colar?', 'Uma cor por linha, em qualquer mistura: HEX (#3C7DFF ou 3c7dff), rgb(60 125 255), hsl(220 100% 60%), oklch(0.7 0.14 250) — e 26 nomes comuns (coral, teal, gold…). O ilegível cai na lista de puladas com o número da linha, sem chute.'],
            ['O CSV abre bem no Excel?', 'Sim — UTF-8 com BOM e campos entre aspas; duplo clique abre limpo. O JSON espelha as linhas do CSV uma a uma com campos de contraste numéricos.'],
        ]],
    'ru' => ['title' => 'Пакетный конвертер цветов — HEX/RGB/HSL/HSV/CMYK/OKLCH сразу для многих, экспорт JSON и CSV',
        'desc' => 'Вставьте список цветов (HEX, rgb, hsl, oklch или распространённые названия) и получите все записи в одной таблице — RGB, HSL, HSV, CMYK, OKLCH плюс контраст WCAG на белом и чёрном. Экспортируйте результат в JSON или CSV или распечатайте. Бесплатно, без регистрации, ничего не загружается.',
        'h1' => 'Пакетный конвертер', 'crumbHome' => 'Главная',
        'lead' => 'Вставляйте HEX-цвета построчно (с <code>#</code> или без) — все записи вернутся одной таблицей, включая контраст WCAG на белом и чёрном. <strong>Экспортируйте результат в JSON или CSV</strong>, печатайте или копируйте строки. Ничего не уходит на сервер; конвертация идёт в браузере, а тот же движок считает пример ниже.',
        'inLabel' => 'Цвета (до 200 строк)',
        'accepted' => 'На строку принимаются: <code>#rrggbb</code>, <code>rrggbb</code>, <code>#rgb</code>. Прочее называется, а не угадывается.',
        'btnJson' => 'Скачать JSON', 'btnCsv' => 'Скачать CSV', 'btnCopy' => 'Копировать TSV', 'btnPrint' => 'Печать / в PDF',
        'noscriptH' => 'Пример вывода (без JavaScript)', 'ssrAria' => 'Пример таблицы конвертации',
        'ssrNote' => 'Пример посчитан на сервере — так выглядит вывод; живая таблица и экспорты идут в браузере.',
        'thWhite' => 'на белом', 'thBlack' => 'на чёрном', 'thText' => 'Текст сверху',
        'questionsH' => 'Вопросы', 'home' => '← На главную Analogous Colors',
        'footNote' => 'Контрасты — относительная светимость WCAG 2.2; разбор одного цвета живёт на каждой цветовой странице, одиночный конвертер — на <a href="/color-converter/">/color-converter/</a>. Данные ~500 именованных цветов: <a href="/data/">/data/</a> (CC BY 4.0).',
        'faqs' => [
            ['Сколько цветов за раз?', 'До 200 строк за прогон — хватит на полную брендовую лесенку или печатный веер. Порядок сохраняется по вводу; битые строки перечисляются, но не угадываются.'],
            ['Какие записи на выходе?', 'HEX (заглавные), rgb(), hsl(), hsv(), cmyk(), oklch() плюс коэффициенты контраста WCAG 2.2 к белому и чёрному с уровнями прохождения и рекомендованным цветом текста.'],
            ['Что можно вставлять?', 'По цвету на строку, в любом миксе: HEX (#3C7DFF или 3c7dff), rgb(60 125 255), hsl(220 100% 60%), oklch(0.7 0.14 250) — и 26 распространённых имён (coral, teal, gold…). Нечитаемое попадает в список пропусков с номером строки, без догадок.'],
            ['CSV безопасен для Excel?', 'Да — UTF-8 с BOM и кавычками полей; двойной клик открывает чисто. JSON зеркалит строки CSV один-к-одному с числовыми полями контраста.'],
        ]],
    'it' => ['title' => 'Convertitore in blocco — HEX/RGB/HSL/HSV/CMYK/OKLCH per molti colori, export JSON e CSV',
        'desc' => 'Incolla un elenco di colori (HEX, rgb, hsl, oklch o nomi comuni) e ottieni ogni notazione in una tabella — RGB, HSL, HSV, CMYK, OKLCH più contrasto WCAG su bianco e nero. Esporta il risultato in JSON o CSV o stampalo. Gratis, senza registrazione, nulla viene caricato.',
        'h1' => 'Convertitore in blocco', 'crumbHome' => 'Home',
        'lead' => 'Incolla colori HEX uno per riga (con o senza <code>#</code>) — ogni notazione torna in una tabella, incluso il contrasto WCAG su bianco e nero. <strong>Esporta il risultato in JSON o CSV</strong>, stampalo o copia le righe. Nulla viene caricato; la conversione gira nel browser e lo stesso motore calcola l’esempio del server.',
        'inLabel' => 'Colori (fino a 200 righe)',
        'accepted' => 'Accettati per riga: <code>#rrggbb</code>, <code>rrggbb</code>, <code>#rgb</code>. Tutto il resto viene nominato, non indovinato.',
        'btnJson' => 'Scarica JSON', 'btnCsv' => 'Scarica CSV', 'btnCopy' => 'Copia TSV', 'btnPrint' => 'Stampa / salva PDF',
        'noscriptH' => 'Output d’esempio (senza JavaScript)', 'ssrAria' => 'Tabella d’esempio di conversione',
        'ssrNote' => 'Esempio calcolato sul server — così risponde lo strumento; tabella live ed export girano nel browser.',
        'thWhite' => 'su bianco', 'thBlack' => 'su nero', 'thText' => 'Testo sopra',
        'questionsH' => 'Domande', 'home' => '← Torna ad Analogous Colors',
        'footNote' => 'I contrasti sono luminanza relativa WCAG 2.2; l’analisi monocolo vive su ogni pagina colore e il convertitore singolo è su <a href="/color-converter/">/color-converter/</a>. Dati dei ~500 colori nominati: <a href="/data/">/data/</a> (CC BY 4.0).',
        'faqs' => [
            ['Quanti colori insieme?', 'Fino a 200 righe per volta — abbastanza per una rampa di brand completa o un ventaglio di stampa. I risultati restano nell’ordine di inserimento; le righe sbagliate vengono elencate, mai aggirate per ipotesi.'],
            ['Quali notazioni escono?', 'HEX (maiuscole), rgb(), hsl(), hsv(), cmyk(), oklch(), più i rapporti WCAG 2.2 contro bianco e nero con livelli di superamento e colore di testo consigliato.'],
            ['Quali formati posso incollare?', 'Un colore per riga, in qualunque miscuglio: HEX (#3C7DFF o 3c7dff), rgb(60 125 255), hsl(220 100% 60%), oklch(0.7 0.14 250) — e 26 nomi comuni (coral, teal, gold…). L’illeggibile finisce nella lista degli scarti col numero di riga, senza supposizioni.'],
            ['Il CSV è Excel-sicuro?', 'Sì — UTF-8 con BOM e campi quotati; doppio clic apre pulito. Il JSON rispecchia le righe CSV una a una con i campi contrasto numerici.'],
        ]],
    'kr' => ['title' => '일괄 색 변환기 — 여러 색 한 번에 HEX/RGB/HSL/HSV/CMYK/OKLCH, JSON·CSV 내보내기',
        'desc' => '색 목록(HEX, rgb, hsl, oklch, 흔한 이름)을 붙이면 모든 표기가 표 하나로 — RGB, HSL, HSV, CMYK, OKLCH에 흰/검 배경 WCAG 대비까지. 결과를 JSON이나 CSV로 내보내거나 인쇄하세요. 무료, 가입 없음, 업로드 없음.',
        'h1' => '일괄 색 변환기', 'crumbHome' => '홈',
        'lead' => 'HEX 색을 한 줄에 하나씩 붙여넣으면(<code>#</code> 유무 무관) 모든 표기가 표로 돌아옵니다 — 흰/검 배경 WCAG 대비 포함. <strong>결과를 JSON·CSV로 내보내기</strong>, 인쇄하거나 행을 복사하세요. 업로드 없이 변환은 브라우저에서 돌고, 같은 엔진이 아래 예시를 서버에서 계산합니다.',
        'inLabel' => '색 (최대 200줄)',
        'accepted' => '줄당 허용: <code>#rrggbb</code>, <code>rrggbb</code>, <code>#rgb</code>. 나머지는 추측하지 않고 그대로 이름 알려줍니다.',
        'btnJson' => 'JSON 내려받기', 'btnCsv' => 'CSV 내려받기', 'btnCopy' => 'TSV 복사', 'btnPrint' => '인쇄 / PDF 저장',
        'noscriptH' => '예시 출력 (JavaScript 없음)', 'ssrAria' => '변환 예시 표',
        'ssrNote' => '서버에서 계산한 예시입니다 — 도구가 이렇게 출력해요; 실표와 내보내기는 브라우저에서 돕니다.',
        'thWhite' => '흰 배경', 'thBlack' => '검 배경', 'thText' => '올릴 텍스트',
        'questionsH' => '질문', 'home' => '← Analogous Colors 홈으로',
        'footNote' => '대비값은 WCAG 2.2 상대 광도입니다; 단일 색 분석은 각 색 페이지에, 단일 변환기는 <a href="/color-converter/">/color-converter/</a>에 있어요. 이름 가진 ~500색 데이터: <a href="/data/">/data/</a> (CC BY 4.0).',
        'faqs' => [
            ['한 번에 몇 개까지?', '한 실행에 최대 200줄 — 브랜드 램프 전체나 인쇄 견본 시트 하나면 충분합니다. 결과는 입력 순서대로 정렬되고, 불량 줄은 추측하지 않고 목록으로 알려드려요.'],
            ['어떤 표기가 나오나요?', 'HEX(대문자), rgb(), hsl(), hsv(), cmyk(), oklch()에 흰/검 대비 WCAG 2.2 배율과 통과 등급, 추천 텍스트 색까지요.'],
            ['어떤 형식을 붙여넣을 수 있나요?', '한 줄에 한 색씩 섞어도 됩니다: HEX (#3C7DFF나 3c7dff), rgb(60 125 255), hsl(220 100% 60%), oklch(0.7 0.14 250) — 흔한 색 이름 26개(coral, teal, gold…)도요. 못 읽는 건 줄 번호와 함께 건너뜀 목록에 가고 절대 짐작하지 않아요.'],
            ['CSV는 엑셀에서 안전한가요?', '네 — 필드 따옴표에 BOM 붙인 UTF-8이라 더블클릭이면 깔끔하게 열립니다. JSON은 CSV 행과 1:1 대응하고 대비 필드는 숫자형이에요.'],
        ]],
    'jp' => ['title' => '一括カラーコンバーター — 多数の色を一括で HEX/RGB/HSL/HSV/CMYK/OKLCH 化、JSON・CSV 出力',
        'desc' => '色のリスト（HEX、rgb、hsl、oklch、一般色名）を貼り付けると、全表記が一つの表に — RGB、HSL、HSV、CMYK、OKLCH に白黒地の WCAG 比較まで。結果は JSON・CSV で出力、印刷も可能。無料・登録不要・アップロードなし。',
        'h1' => '一括カラーコンバーター', 'crumbHome' => 'ホーム',
        'lead' => 'HEX 色を行ごと貼り付け（<code>#</code> 有無問わず）— 全表記が比較対照付きの表で返ります。<strong>結果を JSON・CSV 出力</strong>、印刷、行コピーも。アップロードなし、変換はブラウザ内。下記の計算例は同じエンジンをサーバー側で走らせています。',
        'inLabel' => '色（最大200行）',
        'accepted' => '行頭の受理形式: <code>#rrggbb</code>、<code>rrggbb</code>、<code>#rgb</code>。それ以外は推測せず名前を返します。',
        'btnJson' => 'JSON ダウンロード', 'btnCsv' => 'CSV ダウンロード', 'btnCopy' => 'TSV コピー', 'btnPrint' => '印刷 / PDF 保存',
        'noscriptH' => '出力例（JavaScript なし）', 'ssrAria' => '変換サンプル表',
        'ssrNote' => 'サンプルはサーバー計算 — ツールの出力はこうなります。ライブ表と書き出しはブラウザ内で動きます。',
        'thWhite' => '白地', 'thBlack' => '黒地', 'thText' => '上の文字色',
        'questionsH' => '質問', 'home' => '← Analogous Colors ホームへ',
        'footNote' => '比較値は WCAG 2.2 相対輝度。単色の深掘りは各色ページに、単色コンバーターは <a href="/color-converter/">/color-converter/</a> に。命名色約500件のデータ: <a href="/data/">/data/</a> (CC BY 4.0)。',
        'faqs' => [
            ['一度にいくつ変換？', '1実行あたり最大200行 — ブランドの全ランプや印刷見本帳にも十分です。結果は入力順、不正行は推測せずリストでお返しします。'],
            ['出力表記は？', 'HEX（大文字）、rgb()、hsl()、hsv()、cmyk()、oklch() に、白/黒との WCAG 2.2 比・合格レベル・推奨文字色まで。'],
            ['どんな形式を貼れる？', '1行1色なら混在可: HEX (#3C7DFF/3c7dff)、rgb(60 125 255)、hsl(220 100% 60%)、oklch(0.7 0.14 250) — 一般色名26語（coral、teal、gold…）も。読めないものは行番号付きでスキップ行き、推測しません。'],
            ['CSV は Excel で大丈夫？', 'はい — BOM 付き UTF-8・フィールド引用符つき、ダブルクリックで素直に開けます。JSON は CSV 行と 1対1、比較値は数値フィールドです。'],
        ]],
    'cn' => ['title' => '批量颜色转换器 — 一次转完 HEX/RGB/HSL/HSV/CMYK/OKLCH，可导出 JSON 与 CSV',
        'desc' => '粘贴一串颜色（HEX、rgb、hsl、oklch 或常用色名），所有写法汇成一张表——RGB、HSL、HSV、CMYK、OKLCH，外加黑白底 WCAG 对比度。结果可导出 JSON/CSV 或直接打印。免费、免注册、不上传。',
        'h1' => '批量颜色转换器', 'crumbHome' => '首页',
        'lead' => '每行一个 HEX（带不带 <code>#</code> 都行）——所有写法连黑白底 WCAG 对比度一起回到一张表里。<strong>结果可导出 JSON 或 CSV</strong>、打印或复制行。全程不上传；转换在你的浏览器里跑，下方示例则由同一引擎在服务端预算。',
        'inLabel' => '颜色（最多 200 行）',
        'accepted' => '每行接受：<code>#rrggbb</code>、<code>rrggbb</code>、<code>#rgb</code>。其余内容原样点名，绝不猜测。',
        'btnJson' => '下载 JSON', 'btnCsv' => '下载 CSV', 'btnCopy' => '复制 TSV', 'btnPrint' => '打印 / 存为 PDF',
        'noscriptH' => '示例输出（无 JavaScript）', 'ssrAria' => '转换示例表',
        'ssrNote' => '示例由服务端计算——这就是工具的输出样子；实时表格与导出都在浏览器里完成。',
        'thWhite' => '白底', 'thBlack' => '黑底', 'thText' => '上面文字',
        'questionsH' => '问答', 'home' => '← 返回 Analogous Colors 首页',
        'footNote' => '对比值为 WCAG 2.2 相对亮度；单色深挖在各颜色页，单色转换器在 <a href="/color-converter/">/color-converter/</a>。约 500 个命名颜色的数据：<a href="/data/">/data/</a>（CC BY 4.0）。',
        'faqs' => [
            ['一次能转多少？', '每轮最多 200 行——一整条品牌色阶或一张打样卡都装得下。结果按你的输入顺序排列；坏行列出来点名，从不猜着糊弄。'],
            ['输出哪些写法？', 'HEX（大写）、rgb()、hsl()、hsv()、cmyk()、oklch()，外加对黑白底的 WCAG 2.2 对比度比值、及格等级和推荐文字色。'],
            ['能粘贴哪些格式？', '一行一色、随意混搭：HEX（#3C7DFF 或 3c7dff）、rgb(60 125 255)、hsl(220 100% 60%)、oklch(0.7 0.14 250)——还有 26 个常用色名（coral、teal、gold…）。读不懂的带着行号进跳过清单，绝不臆测。'],
            ['CSV 对 Excel 友好吗？', '友好——带 BOM 的 UTF-8、字段加引号，双击即开。JSON 与 CSV 行行对应，对比字段是数值型。'],
        ]],
    'tw' => ['title' => '批次顏色轉換器 — 一次轉完 HEX/RGB/HSL/HSV/CMYK/OKLCH，可匯出 JSON 與 CSV',
        'desc' => '貼上串顏色（HEX、rgb、hsl、oklch 或常用色名），所有寫法匯成一張表——RGB、HSL、HSV、CMYK、OKLCH，外加黑白底 WCAG 對比。結果可匯出 JSON/CSV 或直接列印。免費、免註冊、不上傳。',
        'h1' => '批次顏色轉換器', 'crumbHome' => '首頁',
        'lead' => '每行一個 HEX（帶不帶 <code>#</code> 都行）——所有寫法連黑白底 WCAG 對比一起回到一張表裡。<strong>結果可匯出 JSON 或 CSV</strong>、列印或複製行。全程不上傳；轉換在你的瀏覽器裡跑，下方例題由同一引擎在服務端預算。',
        'inLabel' => '顏色（最多 200 行）',
        'accepted' => '每行接受：<code>#rrggbb</code>、<code>rrggbb</code>、<code>#rgb</code>。其餘內容原樣點名，絕不猜測。',
        'btnJson' => '下載 JSON', 'btnCsv' => '下載 CSV', 'btnCopy' => '複製 TSV', 'btnPrint' => '列印 / 存 PDF',
        'noscriptH' => '範例輸出（無 JavaScript）', 'ssrAria' => '轉換範例表',
        'ssrNote' => '範例由伺服端計算——這就是工具的輸出樣子；即時表格與匯出都在瀏覽器裡完成。',
        'thWhite' => '白底', 'thBlack' => '黑底', 'thText' => '上面文字',
        'questionsH' => '問答', 'home' => '← 返回 Analogous Colors 首頁',
        'footNote' => '對比值為 WCAG 2.2 相對亮度；單色深挖在各顏色頁，單色轉換器在 <a href="/color-converter/">/color-converter/</a>。約 500 個命名顏色的資料：<a href="/data/">/data/</a>（CC BY 4.0）。',
        'faqs' => [
            ['一次能轉多少？', '每輪最多 200 行——一整條品牌色階或一張打樣卡都裝得下。結果依你的輸入順序排列；壞行列出來點名，從不猜著糊弄。'],
            ['輸出哪些寫法？', 'HEX（大寫）、rgb()、hsl()、hsv()、cmyk()、oklch()，外加對黑白底的 WCAG 2.2 對比比值、及格等級和建議文字色。'],
            ['能貼上哪些格式？', '一行一色、隨意混搭：HEX（#3C7DFF 或 3c7dff）、rgb(60 125 255)、hsl(220 100% 60%)、oklch(0.7 0.14 250)——還有 26 個常用色名（coral、teal、gold…）。讀不懂的帶著行號進跳過清單，絕不臆測。'],
            ['CSV 對 Excel 友善嗎？', '友善——帶 BOM 的 UTF-8、欄位加引號，雙擊即開。JSON 與 CSV 行行對應，對比欄位是數值型。'],
        ]],
    'id' => ['title' => 'Konversi Massal Warna — HEX/RGB/HSL/HSV/CMYK/OKLCH untuk banyak warna sekaligus, ekspor JSON & CSV',
        'desc' => 'Tempel daftar warna (HEX, rgb, hsl, oklch, atau nama umum) dan dapatkan semua notasi dalam satu tabel — RGB, HSL, HSV, CMYK, OKLCH plus kontras WCAG di atas putih dan hitam. Ekspor hasilnya sebagai JSON atau CSV, atau cetak. Gratis, tanpa daftar, tak ada yang diunggah.',
        'h1' => 'Konversi Massal Warna', 'crumbHome' => 'Beranda',
        'lead' => 'Tempel warna HEX per baris (dengan atau tanpa <code>#</code>) — semua notasi kembali dalam satu tabel, termasuk kontras WCAG di atas putih dan hitam. <strong>Ekspor hasil sebagai JSON atau CSV</strong>, cetak, atau salin barisnya. Tak ada yang diunggah; konversi berjalan di peramban, dan mesin yang sama menghitung contoh di bawah dari server.',
        'inLabel' => 'Warna (maks. 200 baris)',
        'accepted' => 'Diterima per baris: <code>#rrggbb</code>, <code>rrggbb</code>, <code>#rgb</code>. Sisanya disebut apa adanya, tidak ditebak.',
        'btnJson' => 'Unduh JSON', 'btnCsv' => 'Unduh CSV', 'btnCopy' => 'Salin TSV', 'btnPrint' => 'Cetak / simpan PDF',
        'noscriptH' => 'Contoh keluaran (tanpa JavaScript)', 'ssrAria' => 'Tabel contoh konversi',
        'ssrNote' => 'Contoh dihitung di server — begini keluaran alatnya; tabel langsung dan ekspor berjalan di peramban.',
        'thWhite' => 'di atas putih', 'thBlack' => 'di atas hitam', 'thText' => 'Teks di atasnya',
        'questionsH' => 'Pertanyaan', 'home' => '← Ke beranda Analogous Colors',
        'footNote' => 'Nilai kontras adalah luminansi relatif WCAG 2.2; bedah satu warna ada di tiap halaman warna, konversi tunggal di <a href="/color-converter/">/color-converter/</a>. Data ~500 warna bernama: <a href="/data/">/data/</a> (CC BY 4.0).',
        'faqs' => [
            ['Berapa warna sekaligus?', 'Hingga 200 baris per jalan — cukup untuk satu ramp merek penuh atau lembar conto cetak. Hasil tersuai urutan masukan; baris rusak didaftarkan, tidak pernah ditebak-tebak.'],
            ['Notasi apa yang keluar?', 'HEX (huruf besar), rgb(), hsl(), hsv(), cmyk(), oklch(), plus rasio kontras WCAG 2.2 terhadap putih dan hitam beserta tingkat lulusnya dan warna teks yang disarankan.'],
            ['Format apa yang bisa ditempel?', 'Satu warna per baris, campur bebas: HEX (#3C7DFF atau 3c7dff), rgb(60 125 255), hsl(220 100% 60%), oklch(0.7 0.14 250) — dan 26 nama warna umum (coral, teal, gold…). Yang tak terbaca masuk daftar lewatan beserta nomor barisnya, tanpa tebak.'],
            ['Apakah CSV aman untuk Excel?', 'Ya — UTF-8 dengan BOM dan field berpetik; klik dua kali terbuka rapi. JSON mencerminkan baris CSV satu-satu dengan kolom kontras numerik.'],
        ]],
];

const BC_CSS = <<<'CSS'
<style>
.bc-tool{margin:18px 0}
.bc-tool textarea{width:100%;max-width:44rem;font-family:ui-monospace,monospace;padding:10px;border:1px solid #cbd5e1;border-radius:10px}
.bc-acts{display:flex;flex-wrap:wrap;gap:8px;margin:10px 0}
.bc-note{color:var(--muted,#475569);font-size:.9rem}
.bc-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch;max-width:100%}
.bc-wrap:focus-visible{outline:3px solid var(--accent,#185fa5);outline-offset:2px}
.bc-table{border-collapse:collapse;min-width:46rem;width:100%;margin:10px 0}
.bc-table th,.bc-table td{border:1px solid #e2e8f0;padding:6px 9px;text-align:left;font-size:.88rem}
.bc-table th{background:#f8fafc}
.bc-table code{font-family:ui-monospace,monospace;font-size:.85rem}
.bc-sw{display:inline-block;width:14px;height:14px;border-radius:4px;border:1px solid #0002;margin-right:6px;vertical-align:-2px}
.bc-bad{color:#8a2b2b}
@media print{
  .bc-tool textarea,.bc-acts,#bc-msg,nav,.site-ft,.bc-note,#bc-backlink,.lead{display:none!important}
  .bc-table{font-size:10pt;min-width:0}
  body{background:#fff;color:#000}
}
</style>
CSS;

/** C-15/H1 闸：输入面承诺与解析分支同页互锁（删任一分支/文案，这里点名） */
function bulk_gate(): int
{
    $bad = 0;
    $page = renderBulkConverter('en', 'https://www.analogouscolors.com');
    foreach (['oklch(0.7 0.14 250)', 'function fromOklch', 'function fromHsl', 'NAMES24', "aria-label='Skipped lines", 'Which formats can I paste in?'] as $mark) {
        if (strpos($page, $mark) === false) { echo "FAIL bulk@h1: missing [" . $mark . "]\n"; $bad++; }
    }
    // 锚：oklch(0.7 0.14 250) 的 hex 快照（PHP 侧同常数独立算）
    require_once __DIR__ . '/lib/color.php';
    $anchor = strtoupper(oklch2hex(0.7, 0.14, 250));
    if ($anchor !== '53A3F2') { echo "FAIL bulk@anchor: PHP inverse drifted (" . $anchor . " != 53A3F2)\n"; $bad++; }
    return $bad;
}

const BC_JS = <<<'JS'
<script>
(function(){
"use strict";
var inp=document.getElementById("bc-in"),out=document.getElementById("bc-out"),msg=document.getElementById("bc-msg");
if(!inp||!out)return;
function hx(v){v=(v||"").trim().replace(/^#?/,"");if(/^[0-9a-fA-F]{3}$/.test(v)){v=v[0]+v[0]+v[1]+v[1]+v[2]+v[2];}return /^[0-9a-fA-F]{6}$/.test(v)?v.toUpperCase():null;}
var NAMES24={aliceblue:"F0F8FF",coral:"FF7F50",crimson:"DC143C",gold:"FFD700",gray:"808080",green:"008000",hotpink:"FF69B4",indigo:"4B0082",ivory:"FFFFF0",khaki:"F0E68C",lavender:"E6E6FA",maroon:"800000",navy:"000080",olive:"808000",orange:"FFA500",peachpuff:"FFDAB9",purple:"800080",red:"FF0000",rose:"FF007F",salmon:"FA8072",seagreen:"2E8B57",teal:"008080",turquoise:"40E0D0",wheat:"F5DEB3",white:"FFFFFF",yellow:"FFFF00"};
function l2c(c){c=Math.max(0,Math.min(1,c));var v=c<=0.0031308?12.92*c:1.055*Math.pow(c,1/2.4)-0.055;return Math.round(Math.max(0,Math.min(255,v*255)));}
function fromOklch(L,C,Hdeg){if(L<0||L>1||C<0||C>0.5)return null;var H=((Hdeg%360)+360)%360,rad=H*Math.PI/180,a=C*Math.cos(rad),b=C*Math.sin(rad);
 var l_=L+0.3963377774*a+0.2158037573*b,m_=L-0.1055613458*a-0.0638541728*b,s_=L-0.0894841775*a-1.2914855480*b;
 var l=l_*l_*l_,m=m_*m_*m_,s=s_*s_*s_;
 var R=4.0767416621*l-3.3077115913*m+0.2309699292*s,G=-1.2684380046*l+2.6097574011*m-0.3413193965*s,B=-0.0041960863*l-0.7034186147*m+1.7076147010*s;
 return [l2c(R),l2c(G),l2c(B)];}
function fromHsl(h,s,l){h=((h%360)+360)%360;s=Math.max(0,Math.min(1,s));l=Math.max(0,Math.min(1,l));
 var c=(1-Math.abs(2*l-1))*s,x=c*(1-Math.abs((h/60)%2-1)),m=l-c/2,r,g,b;
 if(h<60){r=c;g=x;b=0;}else if(h<120){r=x;g=c;b=0;}else if(h<180){r=0;g=c;b=x;}else if(h<240){r=0;g=x;b=c;}else if(h<300){r=x;g=0;b=c;}else{r=c;g=0;b=x;}
 return [Math.round((r+m)*255),Math.round((g+m)*255),Math.round((b+m)*255)];}
function hex3(r,g,b){return [r,g,b].map(function(n){n=Math.max(0,Math.min(255,n|0)).toString(16);return n.length<2?"0"+n:n;}).join("").toUpperCase();}
function num(v){if(v==null)return null;v=String(v).trim();var pct=v.endsWith("%");if(pct)v=v.slice(0,-1);var n=parseFloat(v);if(isNaN(n))return null;return pct?n/100:n;}
function parseAny(line){var v=(line||"").trim();if(!v)return null;
 var h=hx(v);if(h)return h;
 var low=v.toLowerCase().replace(/\s+/g," ");
 var m=low.match(/^oklch\(([^)]+)\)$/);if(m){var p=m[1].split(/[\s\/,]+/).filter(Boolean);if(p.length<2)return null;
  var L=num(p[0]),C=num(p[1]),Hg=p.length>2?num(p[2]):0;if(L==null||C==null)return null;if(L>1)L=L/100;if(Hg==null)Hg=0;var a=fromOklch(L,C,Hg);return a?hex3(a[0],a[1],a[2]):null;}
 m=low.match(/^rgb\(([^)]+)\)$/);if(m){var p=m[1].split(/[\s\/,]+/).filter(Boolean);if(p.length<3)return null;var r=num(p[0]),g=num(p[1]),b=num(p[2]);if(r==null||g==null||b==null)return null;if(r<=1&&g<=1&&b<=1&&String(p[0]).indexOf(".")>=0){r*=255;g*=255;b*=255;}return hex3(r,g,b);}
 m=low.match(/^hsl\(([^)]+)\)$/);if(m){var p=m[1].split(/[\s\/,]+/).filter(Boolean);if(p.length<2)return null;var hDeg=num(p[0]),s=num(p[1]),l=num(p[2]);if(hDeg==null||s==null||l==null)return null;if(s>1)s=s/100;if(l>1)l=l/100;return hex3.apply(null,fromHsl(hDeg,s,l));}
 if(NAMES24[low])return NAMES24[low];
 return null;}
function rgb(h){var n=parseInt(h,16);return [(n>>16)&255,(n>>8)&255,n&255];}
function lin(c){c/=255;return c<=0.04045?c/12.92:Math.pow((c+0.055)/1.055,2.4);}
function lum(h){var r=rgb(h);return 0.2126*lin(r[0])+0.7152*lin(r[1])+0.0722*lin(r[2]);}
function ratio(a,b){var x=lum(a),y=lum(b);return Math.round((Math.max(x,y)+0.05)/(Math.min(x,y)+0.05)*100)/100;}
function level(r){return r>=7?"AAA":r>=4.5?"AA":r>=3?"AA Large":"Fail";}
function toHsl(r,g,b){r/=255;g/=255;b/=255;var mx=Math.max(r,g,b),mn=Math.min(r,g,b),l=(mx+mn)/2,d=mx-mn,h=0,s=0;
 if(d){s=l>0.5?d/(2-mx-mn):d/(mx+mn);
  if(mx===r)h=((g-b)/d+(g<b?6:0));else if(mx===g)h=(b-r)/d+2;else h=(r-g)/d+4;h*=60;}
 return [Math.round(h),Math.round(s*100),Math.round(l*100)];}
function toHsv(r,g,b){var mx=Math.max(r,g,b),mn=Math.min(r,g,b),d=mx-mn,h=0;
 if(d){if(mx===r)h=((g-b)/d+(g<b?6:0));else if(mx===g)h=(b-r)/d+2;else h=(r-g)/d+4;h*=60;}
 return [Math.round(h),Math.round((mx?d/mx:0)*100),Math.round(mx/255*100)];}
function toCmyk(r,g,b){var R=r/255,G=g/255,B=b/255,k=1-Math.max(R,G,B);
 if(k>=1)return [0,0,0,100];
 return [Math.round((1-R-k)/(1-k)*100),Math.round((1-G-k)/(1-k)*100),Math.round((1-B-k)/(1-k)*100),Math.round(k*100)];}
function toOklch(r,g,b){var f=function(x){return x<=0.04045?x/12.92:Math.pow((x+0.055)/1.055,2.4);};
 var R=f(r/255),G=f(g/255),B=f(b/255);
 var l=Math.cbrt(0.4122214708*R+0.5363325363*G+0.0514459929*B);
 var m=Math.cbrt(0.2119034982*R+0.6806995451*G+0.1073969566*B);
 var s=Math.cbrt(0.0883024619*R+0.2817188376*G+0.6299787005*B);
 var L=0.2104542553*l+0.7936177850*m-0.0040720468*s;
 var A=1.9779984951*l-2.4285922050*m+0.4505937099*s;
 var Bb=0.0259040371*l+0.7827717662*m-0.8086757660*s;
 return [Math.round(L*1000)/1000,Math.round(Math.sqrt(A*A+Bb*Bb)*1000)/1000,Math.round((Math.atan2(Bb,A)*180/Math.PI+360)%360*10)/10];}
var COLS=["hex","rgb","hsl","hsv","cmyk","oklch","contrast_white","contrast_black","wcag_white","wcag_black","recommended_text"];
function convOne(h){var r=rgb(h),hsl=toHsl(r[0],r[1],r[2]),hsv=toHsv(r[0],r[1],r[2]),cmyk=toCmyk(r[0],r[1],r[2]),ok=toOklch(r[0],r[1],r[2]);
 var rw=ratio(h,"ffffff"),rb=ratio(h,"000000");
 return {hex:"#"+h,rgb:"rgb("+r.join(" ")+")",hsl:"hsl("+hsl[0]+" "+hsl[1]+"% "+hsl[2]+"%)",hsv:"hsv("+hsv[0]+" "+hsv[1]+"% "+hsv[2]+"%)",
  cmyk:"cmyk("+cmyk[0]+"% "+cmyk[1]+"% "+cmyk[2]+"% "+cmyk[3]+"%)",oklch:"oklch("+ok[0]+" "+ok[1]+" "+ok[2]+")",
  contrast_white:rw,contrast_black:rb,wcag_white:level(rw),wcag_black:level(rb),recommended_text:"#"+(rw>=rb?"FFFFFF":"000000")};}
function build(){
 var rows=[],bad=[];
 (inp.value||"").split(/\r?\n/).forEach(function(l,i){l=l.trim();if(!l)return;
  if(rows.length>=200){bad.push("line "+(i+1)+": over 200-line cap, skipped");return;}
   var h=parseAny(l);if(!h){bad.push("line "+(i+1)+": "+l.slice(0,24));return;}
  rows.push(convOne(h));});
 return {rows:rows,bad:bad};
}
function esc(s){return String(s).replace(/[&<>"]/g,function(c){return {"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;"}[c];});}
function render(){
 var p=build(),h="";
 h+="<h2>"+p.rows.length+" color"+(p.rows.length===1?"":"s")+" converted</h2>";
  if(p.bad.length){h+="<p class='bc-note' aria-live='polite'>"+p.bad.length+" line(s) skipped — see the list below.</p><ul class='bc-bad' aria-label='Skipped lines, fix and re-run'>"+p.bad.map(function(x){return "<li>Skipped "+esc(x)+" — unrecognized — accepted per line: HEX, rgb(), hsl(), oklch(), or one of 26 names.</li>";}).join("")+"</ul>";}
 if(p.rows.length){
  h+="<div class='bc-wrap' role='region' aria-label='Conversion results' tabindex='0'><table><thead><tr><th>HEX</th><th>RGB</th><th>HSL</th><th>HSV</th><th>CMYK</th><th>OKLCH</th><th>vs white</th><th>vs black</th><th>Text on it</th></tr></thead><tbody>";
  p.rows.forEach(function(x){
   h+="<tr><td><span class='bc-sw' style='background:"+x.hex+"'></span><code>"+x.hex+"</code></td><td><code>"+esc(x.rgb)+"</code></td><td><code>"+esc(x.hsl)+"</code></td><td><code>"+esc(x.hsv)+"</code></td><td><code>"+esc(x.cmyk)+"</code></td><td><code>"+esc(x.oklch)+"</code></td>"
    +"<td>"+x.contrast_white.toFixed(2)+" ("+x.wcag_white+")</td><td>"+x.contrast_black.toFixed(2)+" ("+x.wcag_black+")</td><td><code>"+x.recommended_text+"</code></td></tr>";
  });
  h+="</tbody></table></div>";
 }
 out.innerHTML=h;
 return p;
}
function q(v){v=String(v==null?"":v);return /[",\n]/.test(v)?'"'+v.replace(/"/g,'""')+'"':v;}
function jsonOf(p){return JSON.stringify({source:"https://www.analogouscolors.com/",tool:"https://www.analogouscolors.com/bulk-converter",version:1,generated:new Date().toISOString().slice(0,10),colors:p.rows,skipped:p.bad},null,2);}
function csvOf(p){
 var lines=["# Analogous Colors - https://www.analogouscolors.com/ (CC BY 4.0)",["hex","rgb","hsl","hsv","cmyk","oklch","contrast_white","contrast_black","wcag_white","wcag_black","recommended_text"].join(",")];
 p.rows.forEach(function(x){lines.push(COLS.map(function(k){return q(x[k]);}).join(","));});
 return "\uFEFF"+lines.join("\r\n");
}
function save(name,txt,mime){
 var b=new Blob([txt],{type:mime}),a=document.createElement("a");
 a.href=URL.createObjectURL(b);a.download=name;document.body.appendChild(a);a.click();document.body.removeChild(a);
 setTimeout(function(){URL.revokeObjectURL(a.href);},4000);
}
function say(t){if(msg){msg.textContent=t;setTimeout(function(){if(msg.textContent===t)msg.textContent="";},4000);}}
function copyText(t){
 if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(t).then(function(){say("Copied.");},function(){say("Copy blocked — select manually.");});}
 else{var ta=document.createElement("textarea");ta.value=t;document.body.appendChild(ta);ta.select();try{document.execCommand("copy");say("Copied.");}catch(e){say("Copy blocked.");}document.body.removeChild(ta);}
}
document.getElementById("bc-json").addEventListener("click",function(){var p=build();save("colors-"+new Date().toISOString().slice(0,10)+".json",jsonOf(p),"application/json");say("Downloaded JSON.");});
document.getElementById("bc-csv").addEventListener("click",function(){var p=build();save("colors-"+new Date().toISOString().slice(0,10)+".csv",csvOf(p),"text/csv");say("Downloaded CSV.");});
document.getElementById("bc-copy").addEventListener("click",function(){var p=build();
 copyText(COLS.join("\t")+"\n"+p.rows.map(function(x){return COLS.map(function(k){return x[k];}).join("\t");}).join("\n"));});
document.getElementById("bc-print").addEventListener("click",function(){render();window.print();});
inp.addEventListener("input",function(){render();});
render();
})();
</script>
JS;

<?php
declare(strict_types=1);
/**
 * /audit-report/ —— B4 可下载无障碍审计报告（JSON / 打印即 PDF / 分享 URL）。M166·W2。
 * 口径出处：资料/思路排产映射-20261221.md L34「可下载无障碍审计报告（PDF/JSON+分享 URL）」，
 * 与 /accessibility-checker/（本站自检清单页）互补不互替：那边查本站，这边让用户交自己的一组配色、出可存档报告。
 * 引擎=WCAG 2.2 相对亮度比（PHP/JS 双实现同常数可互验，沿 A3 色阶页纪律）；APCA 数值仍归 /contrast/。
 * 措辞红线：自查报告 ≠ 合规认证 ≠ 法律意见（B9/A6 同律）；PDF 通道=浏览器打印（零依赖，服务端不产 PDF）。
 */
require_once __DIR__ . '/render.php';

/** 报告默认样例（也是 SSR 静态表的数据源） */
function ar_sample_pairs(): array
{
    return [
        ['Body text on paper', '#333333', '#f5f5f5'],
        ['Primary button label', '#FFFFFF', '#1f6feb'],
        ['Muted caption', '#8a8a8a', '#FFFFFF'],
        ['Link color on paper', '#155e6e', '#f7f9fa'],
    ];
}

/** PHP 侧对比度（与前端 AR_JS 的 ratio() 同公式同常数） */
function ar_ratio(string $h1, string $h2): float
{
    $lum = static function (string $h): float {
        $h = ltrim($h, '#');
        if (strlen($h) === 3) { $h = $h[0] . $h[0] . $h[1] . $h[1] . $h[2] . $h[2]; }
        $f = static function (int $c): float { $c /= 255; return $c <= 0.04045 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4; };
        return 0.2126 * $f((int) hexdec(substr($h, 0, 2))) + 0.7152 * $f((int) hexdec(substr($h, 2, 2))) + 0.0722 * $f((int) hexdec(substr($h, 4, 2)));
    };
    $a = $lum($h1); $b = $lum($h2);
    return round((max($a, $b) + 0.05) / (min($a, $b) + 0.05), 2);
}

/** 一行报告的等级判定（与 JS 同阈值：AA 4.5 / 大字 3.0 / AAA 7.0 / 大字 AAA 4.5） */
function ar_verdicts(float $r): array
{
    return [
        'aa' => $r >= 4.5, 'aa_large' => $r >= 3.0, 'aaa' => $r >= 7.0, 'aaa_large' => $r >= 4.5,
    ];
}

/** 示错行角标文案（字面模板双语，stmt/双表先例——不入 T() 134 键链，无 parity 负担；z 面中文 / en 面英文） */
const AR_DEMO_BADGE = ['en' => 'DEMO — intentionally low-contrast example, not a site defect', 'cn' => 'DEMO (intentionally low-contrast sample, not a site defect)'];
/** 默认样例中故意示错的对（label|FG|BG 大写键，JS 端同集比对） */
function ar_demo_fail_keys(): array
{
    $keys = [];
    foreach (ar_sample_pairs() as [$lbl, $fg, $bg]) {
        if (ar_ratio($fg, $bg) < 4.5) { $keys[] = strtoupper($lbl . '|' . $fg . '|' . $bg); }
    }
    return $keys;
}

function renderAuditReport(string $lang = 'en', string $origin = ''): string
{
    $origin = $origin !== '' ? rtrim($origin, '/') : SITE_ORIGIN;
    $L = isset(AR_I18N[$lang]) ? AR_I18N[$lang] : AR_I18N['en'];
    $lang = isset(AR_I18N[$lang]) ? $lang : 'en';
    $cn = $lang === 'cn';
    $url = $origin . ($cn ? '/cn/audit-report/' : '/audit-report/');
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
        ['@type' => 'ListItem', 'position' => 1, 'name' => $L['crumbHome'], 'item' => $origin . ($cn ? '/cn/' : '/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => $L['crumbSelf'], 'item' => $url]]];
    $ld = '<script type="application/ld+json">' . json_encode($appJson, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n"
        . '<script type="application/ld+json">' . json_encode($faqJson, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n"
        . '<script type="application/ld+json">' . json_encode($crumb, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";

    /* SSR 静态样例报告（无 JS 也是一份真报告，双引擎互验） */
    $rows = ''; $fail = 0; $today = gmdate('Y-m-d');
    $badgeTxt = AR_DEMO_BADGE[$lang] ?? AR_DEMO_BADGE['en'];
    foreach (ar_sample_pairs() as [$lbl, $fg, $bg]) {
        $r = ar_ratio($fg, $bg);
        $v = ar_verdicts($r);
        if (!$v['aa']) { $fail++; }
        $demo = !$v['aa'] ? '<span class="ar-demo">' . h($badgeTxt) . '</span> ' : '';
        $sw = '<span class="ar-sw" style="background:' . h($bg) . ';color:' . h($fg) . '">Aa</span>';
        $rows .= '<tr><td>' . $demo . h($lbl) . '</td><td><code>' . h($fg) . '</code> on <code>' . h($bg) . '</code></td><td>' . $sw . '</td>'
            . '<td><strong>' . number_format($r, 2) . ':1</strong></td>'
            . '<td>' . ($v['aa'] ? 'pass' : 'fail') . '</td><td>' . ($v['aa_large'] ? 'pass' : 'fail') . '</td>'
            . '<td>' . ($v['aaa'] ? 'pass' : 'fail') . '</td></tr>';
    }
    $checked = count(ar_sample_pairs());
    // 1.4.10：宽表进横向滚动容器（键盘可达 region），防 640 断点死区撑爆
    $ssr = '<div class="tblwrap" role="region" aria-label="Contrast audit sample table" tabindex="0"><table class="ar-table"><thead><tr><th>' . h($L['thPair']) . '</th><th>' . h($L['thColors']) . '</th><th>' . h($L['thSample']) . '</th><th>' . h($L['thRatio']) . '</th><th>AA</th><th>' . h($L['thAaLarge']) . '</th><th>AAA</th></tr></thead><tbody>' . $rows . '</tbody></table></div>'
        . '<p class="ar-sum">' . h(strtr($L['sumFmt'], ['%c' => (string) $checked, '%f' => (string) $fail, '%d' => $today])) . '</p>';

    $hreflangAr = '';
    foreach (array_intersect(BAKE_KEEP, array_keys(AR_I18N)) as $hlg) {
        $hreflangAr .= '<link rel="alternate" hreflang="' . h(HTML_LANG[$hlg]) . '" href="' . h($origin . ($hlg === 'en' ? '/' : '/' . $hlg . '/') . 'audit-report/') . '">' . "\n";
    }
    $hreflangAr .= '<link rel="alternate" hreflang="x-default" href="' . h($origin . '/audit-report/') . '">';
    $o = htmlHead($lang, $title, $desc, $url, $hreflangAr, $ld);
    $o .= '<body data-slug="audit-report-tool" data-lang="' . h($lang) . '">' . "\n" . siteHeader($lang, '');
    $o .= '<style>' . AR_CSS . '</style>' . "\n";
    $ta = '';
    foreach (ar_sample_pairs() as [$lbl, $fg, $bg]) { $ta .= $lbl . ', ' . $fg . ', ' . $bg . "\n"; }
    $o .= '<main id="main" class="wrap">' . "\n"
        . share_noscript($lang)
        . '<h1>' . h($L['h1']) . '</h1>' . "\n"
        . '<p><span class="selfbadge">✓ ' . h($L['badge']) . '</span></p>' . "\n"
        . '<p class="lead">' . $L['lead'] . '</p>' . "\n"
        . '<div class="ar-tool">'
        . '<label for="ar-in">' . $L['inLabel'] . '</label>'
        . '<textarea id="ar-in" rows="7" spellcheck="false" aria-describedby="ar-help">' . h(rtrim($ta)) . '</textarea>'
        . '<p id="ar-help" class="ar-note">' . h($L['help']) . '</p>'
        . '<div class="ar-acts">'
        . '<button type="button" class="btn" id="ar-copy">' . h($L['btnCopy']) . '</button>'
        . '<button type="button" class="btn" id="ar-dl">' . h($L['btnDl']) . '</button>'
        . '<button type="button" class="btn" id="ar-print">' . h($L['btnPrint']) . '</button>'
        . '<button type="button" class="btn" id="ar-share">' . h($L['btnShare']) . '</button>'
        . '</div>'
        . '<p id="ar-msg" class="ar-note" aria-live="polite"></p>'
        . '<div id="ar-report" class="ar-report"></div>'
        . '</div>' . "\n"
        . '<noscript><h2>' . h($L['nsH']) . '</h2>'
        . '<p>' . h($L['nsP']) . '</p>' . $ssr . '</noscript>' . "\n"
        . '<h2>' . h($L['methodH']) . '</h2>' . "\n";
    foreach ($faqs as $f) { $o .= '<h3>' . h($f[0]) . '</h3><p>' . h($f[1]) . '</p>' . "\n"; }
    $o .= '<p class="ar-note">' . ($cn
        ? '这是对色彩对比度的自我审计，不是合规证书，也不是法律建议——请配合<a href="/cn/accessibility-checker/">无障碍体检</a>与<a href="/cn/contrast/">对比度检查器（含 APCA）</a>使用；其余 WCAG 条目需要真人测试。'
        : 'This is a self-audit of color contrast, not a compliance certificate or legal advice — pair it with the <a href="/eaa-guide/">EAA plain-language guide</a>, the <a href="/accessibility-checker/">site self-check</a> and the <a href="/contrast/">contrast checker (with APCA)</a>. For your own public commitment, generate an <a href="/accessibility-statement/">accessibility statement</a> that says what you actually did.') . '</p>' . "\n"
        . '<p><a class="btn" id="ar-backlink" href="' . h(($cn ? '/cn/' : '/')) . '">← ' . h($L['homeBtn']) . '</a></p>' . "\n"
        . "</main>\n"
        . '<script>var AR_DEMO=' . json_encode(array_fill_keys(ar_demo_fail_keys(), 1), JSON_UNESCAPED_UNICODE) . ';var AR_BADGE=' . json_encode(AR_DEMO_BADGE, JSON_UNESCAPED_UNICODE) . ';</script>' . "\n"
        . AR_JS . siteFooter($lang) . "\n</html>\n";
    return $o;
}

/** F1：cn 面词表（合规口径三件套：自我审计/非证书/非法律建议——与 en 等强度） */
const AR_I18N = [
    'en' => ['title' => 'Accessibility Audit Report — Export Contrast Findings as JSON, PDF or a Share URL',
        'desc' => 'Turn your color pairs into a dated accessibility audit report: WCAG 2.2 contrast ratios with AA and AAA verdicts, worst first, exportable as JSON, printable to PDF and shareable by URL. Free, no signup, runs in your browser.',
        'h1' => 'Accessibility Audit Report', 'crumbHome' => 'Home', 'crumbSelf' => 'Audit Report', 'homeBtn' => 'Analogous Colors home',
        'badge' => 'This page is the audit evidence tool · runs in your browser · self-check, not a certificate',
        'lead' => 'Paste your color pairs — one per line — and get a <strong>dated report you can keep</strong>: WCAG 2.2 contrast verdicts worst-first, export as <strong>JSON</strong>, <strong>print to PDF</strong>, or hand out a <strong>share URL</strong> that carries the data itself. Nothing is uploaded; the report lives in your browser and your clipboard.',
        'inLabel' => 'Pairs — <code>label, #foreground, #background</code>',
        'help' => 'Free-text labels keep commas if wrapped in quotes. Bad HEX lines are named in the report, never guessed.',
        'btnCopy' => 'Copy JSON', 'btnDl' => 'Download JSON', 'btnPrint' => 'Print / save as PDF', 'btnShare' => 'Copy share URL',
        'nsH' => 'Report with JavaScript off', 'nsP' => 'The same engine runs server-side — this is a real static report for the sample pairs; exports need JS.',
        'methodH' => 'Methodology on the page',
        'thPair' => 'Pair', 'thColors' => 'Colors', 'thSample' => 'Sample', 'thRatio' => 'Ratio', 'thAaLarge' => 'AA large',
        'sumFmt' => 'Static sample computed on the server: %c pairs checked, %f fail AA — audit date %d.',
        'faqs' => [
            ['Is this a compliance certificate?', 'No. It is a self-audit of color contrast only — one slice of WCAG. It never says your product is compliant, and it is not legal advice. For the legal framing, read the plain-language EAA guide and have humans test the rest.'],
            ['What can I do with the exported report?', 'Attach the JSON to a ticket, paste the share URL into a design review, or print the table to PDF for documentation. Every report is stamped with its audit date so stale verdicts are visible at a glance.'],
            ['Which checks run per pair?', 'WCAG 2.2 relative-luminance ratio, then four verdicts: AA normal text (4.5), AA large text (3.0), AAA normal (7.0), AAA large (4.5). APCA Lc values live in the contrast checker; this report keeps one axis so the export stays readable.'],
        ]],
    'cn' => ['title' => '无障碍审计报告 — 把对比度结论导出为 JSON、PDF 或分享链接',
        'desc' => '把你的颜色对变成一份带日期的无障碍审计报告：WCAG 2.2 对比度、AA/AAA 判定、最差的排最前；可导出 JSON、打印为 PDF、用自带数据的分享 URL 分发。免费、无需注册、全部在浏览器内计算。',
        'h1' => '无障碍审计报告', 'crumbHome' => '首页', 'crumbSelf' => '审计报告', 'homeBtn' => '回到 Analogous Colors 首页',
        'badge' => '本页面是审计证据工具 · 在浏览器内运行 · 自我检查，不是合规证书',
        'lead' => '粘贴你的颜色对（每行一条），得到一份<strong>可以留存、带日期的报告</strong>：WCAG 2.2 对比度判定按最差的排前，可导出 <strong>JSON</strong>、<strong>打印为 PDF</strong>，或分发一个<strong>数据自带在 URL 里</strong>的分享链接。不上传任何内容；报告活在你的浏览器和剪贴板里。',
        'inLabel' => '颜色对——<code>标签, #前景色, #背景色</code>',
        'help' => '自由文本标签含逗号请用引号包住。坏掉的 HEX 行会在报告里点名，绝不猜测。',
        'btnCopy' => '复制 JSON', 'btnDl' => '下载 JSON', 'btnPrint' => '打印 / 存为 PDF', 'btnShare' => '复制分享链接',
        'nsH' => '关闭 JavaScript 时的报告', 'nsP' => '同一引擎在服务端跑——下面示例对是一份真实的静态报告；导出功能需要 JS。',
        'methodH' => '页内方法学',
        'thPair' => '颜色对', 'thColors' => '颜色', 'thSample' => '示例', 'thRatio' => '比值', 'thAaLarge' => '大字 AA',
        'sumFmt' => '服务端计算的静态示例：共检查 %c 对，其中 %f 对未过正文 AA——审计日期 %d。',
        'faqs' => [
            ['这是合规证书吗？', '不是。它只是色彩对比度这一个切面的自我审计——WCAG 的一小部分。它永远不会宣称你的产品合规，也不是法律建议。法务口径请读 EAA 通俗指南（英文页），其余条目要真人测试。'],
            ['导出的报告能干什么？', '把 JSON 贴进工单、把分享 URL 发进设计评审、把表格打印成 PDF 存档。每份报告都盖了审计日期，过期结论一眼可见。'],
            ['每对颜色跑哪些检查？', 'WCAG 2.2 相对亮度比值，然后四个判定：正文 AA（4.5）、大字 AA（3.0）、正文 AAA（7.0）、大字 AAA（4.5）。APCA 的 Lc 值在对比度检查器里；本报告只保留一条轴，保证导出可读。'],
        ]],
    'de' => ['title' => 'Barrierefreiheits-Auditbericht — Kontrastbefunde als JSON, PDF oder Link exportieren',
        'desc' => 'Aus deinen Farbpappaaren wird ein datierter Barrierefreiheits-Auditbericht: WCAG-2.2-Kontrast, AA/AAA-Urteile, schlechteste zuerst; exportierbar als JSON, druckbar als PDF, teilbar per URL mit Daten im Link. Kostenlos, ohne Konto, im Browser gerechnet.',
        'h1' => 'A11y-Auditbericht', 'crumbHome' => 'Start', 'crumbSelf' => 'Auditbericht', 'homeBtn' => 'Zur Analogous-Colors-Startseite',
        'badge' => 'Diese Seite ist ein Audit-Nachweisinstrument · läuft im Browser · Selbstprüfung, keine Konformitätsbescheinigung',
        'lead' => 'Füge deine Farbpappaare ein (eine Zeile pro Paar) und erhalte einen <strong>archivierbaren, datierten Bericht</strong>: WCAG-2.2-Urteile nach schlechtestem sortiert, exportierbar als <strong>JSON</strong>, <strong>druckbar als PDF</strong>, oder teilbar als <strong>URL mit Daten im Link</strong>. Nichts wird hochgeladen; der Bericht lebt in deinem Browser und Clipboard.',
        'inLabel' => 'Farbpappaare — <code>Label, #Vordergrund, #Hintergrund</code>',
        'help' => 'Labels mit Komma bitte in Anführungszeichen setzen. Defekte HEX-Zeilen werden im Bericht namentlich gezeigt, nie geraten.',
        'btnCopy' => 'JSON kopieren', 'btnDl' => 'JSON herunterladen', 'btnPrint' => 'Drucken / als PDF', 'btnShare' => 'Link kopieren',
        'nsH' => 'Bericht ohne JavaScript', 'nsP' => 'Dieselbe Engine läuft serverseitig — das folgende Beispiel ist ein echter statischer Bericht; Exportfunktionen brauchen JS.',
        'methodH' => 'Methodik auf der Seite',
        'thPair' => 'Farbpaar', 'thColors' => 'Farben', 'thSample' => 'Beispiel', 'thRatio' => 'Verhältnis', 'thAaLarge' => 'Groß AA',
        'sumFmt' => 'Statisch serverseitig berechnet: %c Paare geprüft, %f davon unter Körper-Text-AA — Audittag %d.',
        'faqs' => [
            ['Ist das eine Konformitätsbescheinigung?', 'Nein. Es ist eine Selbstprüfung nur im Schnittstellen-Winkelfeld Farbkontrast — ein kleiner Teil von WCAG. Sie behauptet niemals, dein Produkt sei konform, und ist keine Rechtsberatung. Für die Rechtslage lies den EAA-Leitfaden (englische Seite); alle übrigen Kriterien brauchen echte Nutzertests.'],
            ['Was fange ich mit dem Export an?', 'JSON ins Ticket, Share-URL ins Design-Review, Tabelle als PDF ins Archiv. Jeder Bericht trägt sein Auditdatum — veraltete Befunde sind sofort sichtbar.'],
            ['Welche Checks pro Paar?', 'WCAG-2.2-relative-Luminanz-Ratio, dann vier Urteile: Körper AA (4,5), Groß AA (3,0), Körper AAA (7,0), Groß AAA (4,5). APCA-Lc-Werte liegen im Kontrastprüfer; dieser Bericht hält eine Achse, damit Exporte lesbar bleiben.'],
        ]],
    'es' => ['title' => 'Informe de auditoría de accesibilidad — exporta los contrastes como JSON, PDF o enlace',
        'desc' => 'Tus pares de color se convierten en un informe fechado de accesibilidad: contraste WCAG 2.2, veredictos AA/AAA, los peores primero; exportable a JSON, imprimible a PDF, distribuible por URL con los datos dentro del enlace. Gratis, sin cuenta, calculado en tu navegador.',
        'h1' => 'Informe de auditoría', 'crumbHome' => 'Inicio', 'crumbSelf' => 'Informe de auditoría', 'homeBtn' => 'Volver al inicio de Analogous Colors',
        'badge' => 'Esta página es una herramienta de evidencia de auditoría · corre en el navegador · autochequeo, no certificado de cumplimiento',
        'lead' => 'Pega tus pares de color (una línea por par) y obtén un <strong>informe archivable y fechado</strong>: veredictos WCAG 2.2 ordenados por el peor, exportable en <strong>JSON</strong>, <strong>imprimible a PDF</strong>, o compartible por <strong>URL con los datos incluidos</strong>. No se sube nada; el informe vive en tu navegador y portapapeles.',
        'inLabel' => 'Pares de color — <code>etiqueta, #primerplano, #fondo</code>',
        'help' => 'Si la etiqueta libre lleva coma, ponla entre comillas. Las líneas HEX rotas se nombran en el informe, nunca se adivinan.',
        'btnCopy' => 'Copiar JSON', 'btnDl' => 'Descargar JSON', 'btnPrint' => 'Imprimir / a PDF', 'btnShare' => 'Copiar enlace',
        'nsH' => 'Informe sin JavaScript', 'nsP' => 'El mismo motor corre en el servidor — el ejemplo siguiente es un informe estático real; las exportaciones requieren JS.',
        'methodH' => 'Metodología en la página',
        'thPair' => 'Par', 'thColors' => 'Colores', 'thSample' => 'Muestra', 'thRatio' => 'Ratio', 'thAaLarge' => 'AA texto grande',
        'sumFmt' => 'Ejemplo estático calculado en servidor: %c pares revisados, %f por debajo de AA de cuerpo — auditoría %d.',
        'faqs' => [
            ['¿Es un certificado de cumplimiento?', 'No. Es una auditoría propia solo del eje del contraste cromático — una fracción de WCAG. Nunca afirma que tu producto sea conforme ni es asesoría legal. Para el marco legal lee la guía EAA (página en inglés); el resto de requisitos exige pruebas con personas reales.'],
            ['¿Qué hago con el export?', 'Pega el JSON en la incidencia, manda la URL a la revisión de diseño, imprime la tabla a PDF para archivar. Cada informe lleva su fecha de auditoría: los hallazgos caducos se ven al instante.'],
            ['Qué comprobaciones corre cada par?', 'Ratio de luminancia relativa WCAG 2.2 y cuatro veredictos: cuerpo AA (4,5), grande AA (3,0), cuerpo AAA (7,0), grande AAA (4,5). Los Lc de APCA viven en el comprobador de contraste; este informe mantiene un eje para que los exportos se lean bien.'],
        ]],
    'fr' => ['title' => 'Rapport d’audit d’accessibilité — exportez les contrastes en JSON, PDF ou lien',
        'desc' => 'Vos paires de couleurs deviennent un rapport d’accessibilité daté : contraste WCAG 2.2, verdicts AA/AAA, les pires en tête ; exportable en JSON, imprimable en PDF, partageable par URL portant ses données. Gratuit, sans compte, calculé dans le navigateur.',
        'h1' => 'Rapport d’audit', 'crumbHome' => 'Accueil', 'crumbSelf' => 'Rapport d’audit', 'homeBtn' => 'Retour à l’accueil d’Analogous Colors',
        'badge' => 'Cette page est un outil de preuve d’audit · tourne dans le navigateur · auto-contrôle, pas un certificat de conformité',
        'lead' => 'Collez vos paires de couleurs (une par ligne) et obtenez un <strong>rapport archivables, daté</strong> : verdicts WCAG 2.2 triés du pire, exportable en <strong>JSON</strong>, <strong>imprimable en PDF</strong>, ou partageable par <strong>URL autoportante</strong>. Rien n’est envoyé ; le rapport vit dans votre navigateur et votre presse-papiers.',
        'inLabel' => 'Paires — <code>libellé, #premier-plan, #fond</code>',
        'help' => 'Un libellé libre contenant une virgule doit être entre guillemets. Les lignes HEX cassées sont nommées dans le rapport, jamais devinées.',
        'btnCopy' => 'Copier JSON', 'btnDl' => 'Télécharger JSON', 'btnPrint' => 'Imprimer / PDF', 'btnShare' => 'Copier le lien',
        'nsH' => 'Rapport sans JavaScript', 'nsP' => 'Le même moteur tourne côté serveur — l’exemple ci-dessous est un vrai rapport statique ; les exports exigent JS.',
        'methodH' => 'Méthodologie sur la page',
        'thPair' => 'Paire', 'thColors' => 'Couleurs', 'thSample' => 'Aperçu', 'thRatio' => 'Ratio', 'thAaLarge' => 'AA grand texte',
        'sumFmt' => 'Exemple statique calculé serveur : %c paires auditées, %f sous AA corps — audit du %d.',
        'faqs' => [
            ['Est-ce un certificat de conformité ?', 'Non. C’est un auto-audit du seul angle du contraste colorimétrique — une fraction de WCAG. Cela n’affirme jamais que votre produit est conforme et ce n’est pas un conseil juridique. Pour le cadre légal, lisez le guide EAA (page anglaise) ; les autres critères demandent des tests avec de vraies personnes.'],
            ['Que faire de l’export ?', 'Collez le JSON dans le ticket, envoyez l’URL à la revue de design, imprimez le tableau en PDF pour l’archive. Chaque rapport porte sa date d’audit : les constats périmés se voient d’un coup.'],
            ['Quels contrôles par paire ?', 'Ratio de luminance relative WCAG 2.2, puis quatre verdicts : corps AA (4,5), grand AA (3,0), corps AAA (7,0), grand AAA (4,5). Les Lc d’APCA vivent dans le vérificateur de contraste ; ce rapport garde un axe pour que les exports restent lisibles.'],
        ]],
    'pt' => ['title' => 'Relatório de auditoria de acessibilidade — exporte os contrastes como JSON, PDF ou link',
        'desc' => 'Seus pares de cor viram um relatório de acessibilidade com data: contraste WCAG 2.2, vereditos AA/AAA, os piores primeiro; exportável em JSON, imprimível em PDF, distribuível por URL com os dados no link. Grátis, sem cadastro, calculado no navegador.',
        'h1' => 'Relatório de auditoria', 'crumbHome' => 'Início', 'crumbSelf' => 'Relatório de auditoria', 'homeBtn' => 'Voltar ao início do Analogous Colors',
        'badge' => 'Esta página é ferramenta de evidência de auditoria · roda no navegador · autoexame, não certificado de conformidade',
        'lead' => 'Cole seus pares de cor (uma linha por par) e receba um <strong>relatório arquivável e datado</strong>: vereditos WCAG 2.2 ordenados pelo pior, exportável em <strong>JSON</strong>, <strong>imprimível em PDF</strong> ou compartilhável por <strong>URL com dados embutidos</strong>. Nada é enviado; o relatório vive no seu navegador e na área de transferência.',
        'inLabel' => 'Pares de cor — <code>rótulo, #primeiro-plano, #fundo</code>',
        'help' => 'Rótulo livre com vírgula? Envolva entre aspas. Linhas HEX quebradas são nomeadas no relatório, nunca adivinhadas.',
        'btnCopy' => 'Copiar JSON', 'btnDl' => 'Baixar JSON', 'btnPrint' => 'Imprimir / PDF', 'btnShare' => 'Copiar link',
        'nsH' => 'Relatório sem JavaScript', 'nsP' => 'O mesmo motor roda no servidor — o exemplo abaixo é um relatório estático real; as exportações pedem JS.',
        'methodH' => 'Metodologia na página',
        'thPair' => 'Par', 'thColors' => 'Cores', 'thSample' => 'Amostra', 'thRatio' => 'Razão', 'thAaLarge' => 'AA texto grande',
        'sumFmt' => 'Exemplo estático calculado no servidor: %c pares auditados, %f abaixo de AA de corpo — auditoria %d.',
        'faqs' => [
            ['Isto é um certificado de conformidade?', 'Não. É auditoria própria só do eixo do contraste cromático — uma fração da WCAG. Nunca afirma que seu produto está em conformidade e não é aconselhamento jurídico. Para o quadro legal leia o guia EAA (página em inglês); os demais itens exigem teste com gente de verdade.'],
            ['O que faço com o export?', 'Cole o JSON no chamado, mande a URL para a revisão de design, imprima a tabela em PDF para o arquivo. Todo relatório carrega a data da auditoria — conclusões vencidas aparecem de cara.'],
            ['Que checagens rodam por par?', 'Razão de luminância relativa WCAG 2.2 e quatro vereditos: corpo AA (4,5), grande AA (3,0), corpo AAA (7,0), grande AAA (4,5). Os Lc da APCA ficam no verificador de contraste; este relatório mantém um eixo para os exports ficarem legíveis.'],
        ]],
    'ru' => ['title' => 'Аудит-отчёт доступности — выгрузите контрасты в JSON, PDF или ссылку',
        'desc' => 'Ваши пары цветов становятся датированным отчётом доступности: контраст WCAG 2.2, вердикты AA/AAA, худшие сверху; экспорт в JSON, печать в PDF, раздача URL с встроенными данными. Бесплатно, без регистрации, считается в браузере.',
        'h1' => 'Аудит-отчёт', 'crumbHome' => 'Главная', 'crumbSelf' => 'Аудит-отчёт', 'homeBtn' => 'На главную Analogous Colors',
        'badge' => 'Эта страница — инструмент доказательств аудита · работает в браузере · самопроверка, не сертификат соответствия',
        'lead' => 'Вставьте пары цветов (по строке на пару) — получите <strong>архивируемый датированный отчёт</strong>: вердикты WCAG 2.2 от худших, экспорт <strong>JSON</strong>, <strong>печать в PDF</strong> или <strong>ссылка с данными внутри</strong>. Ничего не загружается; отчёт живёт в браузере и буфере обмена.',
        'inLabel' => 'Пары цветов — <code>метка, #передний, #фон</code>',
        'help' => 'Свободную метку с запятой берите в кавычки. Битые HEX-строки называются в отчёте поимённо, никогда не угадываются.',
        'btnCopy' => 'Копировать JSON', 'btnDl' => 'Скачать JSON', 'btnPrint' => 'Печать / PDF', 'btnShare' => 'Копировать ссылку',
        'nsH' => 'Отчёт без JavaScript', 'nsP' => 'Тот же движок считается на сервере — пример ниже настоящий статический отчёт; для экспортов нужен JS.',
        'methodH' => 'Методика на странице',
        'thPair' => 'Пара', 'thColors' => 'Цвета', 'thSample' => 'Образец', 'thRatio' => 'Отношение', 'thAaLarge' => 'AA крупный',
        'sumFmt' => 'Статический пример на сервере: проверено %c пар, %f ниже AA для корпусного текста — аудит %d.',
        'faqs' => [
            ['Это сертификат соответствия?', 'Нет. Это самоаудит только реза цветового контраста — малая часть WCAG. Он никогда не утверждает, что ваш продукт соответствует, и это не юридический совет. Правовую рамку читайте в гиде EAA (англ. страница); остальные критерии требуют живых испытаний людьми.'],
            ['Что делать с экспортом?', 'JSON — в тикет, ссылку — на дизайн-ревью, таблицу — печатью в PDF в архив. Каждый отчёт датирован аудитором: просроченные выводы видны сразу.'],
            ['Какие проверки на пару?', 'Отношение относительной светимости WCAG 2.2 и четыре вердикта: корпус AA (4,5), крупный AA (3,0), корпус AAA (7,0), крупный AAA (4,5). Значения Lc APCA живут в проверке контраста; этот отчёт держит одну ось, чтобы экспорты читались.'],
        ]],
    'it' => ['title' => 'Report di audit di accessibilità — esporta i contrasti come JSON, PDF o link',
        'desc' => 'Le tue coppie di colori diventano un report di accessibilità datato: contrasto WCAG 2.2, verdetti AA/AAA, i peggiori prima; esportabile in JSON, stampabile in PDF, distribuibile via URL con i dati nel link. Gratis, senza registrazione, calcolato nel browser.',
        'h1' => 'Report di audit', 'crumbHome' => 'Home', 'crumbSelf' => 'Report di audit', 'homeBtn' => 'Torna alla home di Analogous Colors',
        'badge' => 'Questa pagina è uno strumento di prova dell’audit · gira nel browser · autoverifica, non certificazione di conformità',
        'lead' => 'Incolla le tue coppie di colori (una riga per coppia) e ottieni un <strong>report archiviabile e datato</strong>: verdetti WCAG 2.2 ordinati dal peggiore, esportabili in <strong>JSON</strong>, <strong>stampabili in PDF</strong>, o condivisibili via <strong>URL con dati incorporati</strong>. Nulla viene caricato; il report vive nel tuo browser e negli appunti.',
        'inLabel' => 'Coppie di colori — <code>etichetta, #primo-piano, #sfondo</code>',
        'help' => 'Un’etichetta libera con virgola va tra virgolette. Le righe HEX rotte vengono nominate nel report, mai indovinate.',
        'btnCopy' => 'Copia JSON', 'btnDl' => 'Scarica JSON', 'btnPrint' => 'Stampa / PDF', 'btnShare' => 'Copia link',
        'nsH' => 'Report senza JavaScript', 'nsP' => 'Lo stesso motore gira sul server — l’esempio sotto è un vero report statico; le esportazioni richiedono JS.',
        'methodH' => 'Metodologia in pagina',
        'thPair' => 'Coppia', 'thColors' => 'Colori', 'thSample' => 'Campione', 'thRatio' => 'Rapporto', 'thAaLarge' => 'AA testo grande',
        'sumFmt' => 'Esempio statico calcolato sul server: %c coppie auditate, %f sotto AA corpo — audit del %d.',
        'faqs' => [
            ['È una certificazione di conformità?', 'No. È un autoaudit solo del taglio del contrasto cromatico — una frazione della WCAG. Non afferma mai che il tuo prodotto è conforme e non è consulenza legale. Per il quadro legale leggi la guida EAA (pagina inglese); le altre voci chiedono test con persone vere.'],
            ['Cosa faccio con l’export?', 'Incolla il JSON nel ticket, manda l’URL alla revisione di design, stampa la tabella in PDF per l’archivio. Ogni report porta la data dell’audit: le conclusioni scadute si vedono subito.'],
            ['Che controlli per coppia?', 'Rapporto di luminanza relativa WCAG 2.2, poi quattro verdetti: corpo AA (4,5), grande AA (3,0), corpo AAA (7,0), grande AAA (4,5). I valori Lc APCA stanno nel verificatore di contrasto; questo report tiene un asse perché gli export restino leggibili.'],
        ]],
    'kr' => ['title' => '접근성 감사 보고서 — 대비 결과를 JSON·PDF·링크로 내보내기',
        'desc' => '색 짝을 날짜 박힌 접근성 감사 보고서로: WCAG 2.2 대비, AA/AAA 판정, 최악부터 정렬; JSON 내보내기·PDF 인쇄·데이터를 품은 URL 공유. 무료, 가입 없음, 브라우저 계산.',
        'h1' => '접근성 감사 보고서', 'crumbHome' => '홈', 'crumbSelf' => '감사 보고서', 'homeBtn' => 'Analogous Colors 홈으로',
        'badge' => '이 페이지는 감사 근거 도구 · 브라우저에서 작동 · 자가 점검, 적합성 인증서 아님',
        'lead' => '색 짝을 붙여넣으면(줄당 한 짝) <strong>보관 가능하고 날짜가 찍힌 보고서</strong>가 됩니다 — WCAG 2.2 판정을 최악부터 정렬, <strong>JSON 내보내기</strong>·<strong>PDF 인쇄</strong>·<strong>URL 자체에 데이터를 담</strong>아 공유해요. 업로드 없음, 보고서는 브라우저와 클립보드에 머물러요.',
        'inLabel' => '색 짝 — <code>label, #전경, #배경</code>',
        'help' => '쉼표가 있는 자유 라벨은 큰따옴표로 감으세요. 깨진 HEX 줄은 보고서에 이름으로 적히고 추측하지 않아요.',
        'btnCopy' => 'JSON 복사', 'btnDl' => 'JSON 내려받기', 'btnPrint' => '인쇄 / PDF', 'btnShare' => '공유 링크 복사',
        'nsH' => 'JavaScript 없이 보는 보고서', 'nsP' => '같은 엔진이 서버에서 돕니다 — 아래 예시는 진짜 정적 보고서이고, 내보내기엔 JS가 필요해요.',
        'methodH' => '페이지 안 방법론',
        'thPair' => '색 짝', 'thColors' => '색', 'thSample' => '샘플', 'thRatio' => '배율', 'thAaLarge' => '큰 글자 AA',
        'sumFmt' => '서버 계산 정적 예시: %c짝 감사, %f짝 본문 AA 미달 — 감사일 %d.',
        'faqs' => [
            ['인증서인가요?', '아니요. 색 대비라는 한 쟁점만 다루는 자가 감사예요 — WCAG의 일부에 불과합니다. 제품 적합성을 선언하지 않고 법률 자문도 아니에요. 법적 프레임은 EAA 일반 가이드(영문 페이지)를 읽고, 나머지 항목은 실제 사용자 테스트로 채우세요.'],
            ['내보낸 보고서는 뭐에 쓰나요?', 'JSON은 티켓에, 공유 URL은 디자인 리뷰에, 표는 PDF로 인쇄해 보관실에. 모든 보고서에 감사 날짜가 찍혀 있어 지난 결론이 한눈에 보여요.'],
            ['짝마다 어떤 검사를 하나요?', 'WCAG 2.2 상대 광도 배율 뒤 네 판정 — 본문 AA(4.5)·큰 글자 AA(3.0)·본문 AAA(7.0)·큰 글자 AAA(4.5). APCA Lc 값은 대비 검사기에 있고, 이 보고서는 축을 하나만 둬 내보내기 가독성을 지킵니다.'],
        ]],
    'jp' => ['[' => ''],
    'jp' => ['title' => 'アクセシビリティ監査レポート — 対比結果を JSON・PDF・リンクで出力',
        'desc' => '色のペア日付入りアクセシビリティ監査レポートに：WCAG 2.2 対比、AA/AAA 判定、ワースト順；JSON 出力・PDF 印刷・データ内包 URL 共有。無料・登録不要・ブラウザ内で計算。',
        'h1' => 'アクセシビリティ監査レポート', 'crumbHome' => 'ホーム', 'crumbSelf' => '監査レポート', 'homeBtn' => 'Analogous Colors ホームへ',
        'badge' => '本ページは監査エビデンスツール · ブラウザ内で動作 · 自己点検であって適合証明ではありません',
        'lead' => '色のペアを貼り付け（1 行 1 ペア）と<strong>保管可能・日付付きレポート</strong>が得られます — WCAG 2.2 判定をワースト順に並べ、<strong>JSON 出力</strong>・<strong>PDF 印刷</strong>・<strong>データ入り URL</strong> 共有に対応。アップロードなし、レポートはブラウザとクリップボード内に留まります。',
        'inLabel' => '色のペア — <code>ラベル, #前景, #背景</code>',
        'help' => 'カンマを含む自由ラベルは引用符で囲ってください。不正な HEX 行はレポートで名指し表示、推測はしません。',
        'btnCopy' => 'JSON コピー', 'btnDl' => 'JSON ダウンロード', 'btnPrint' => '印刷 / PDF 保存', 'btnShare' => '共有リンクコピー',
        'nsH' => 'JavaScript なしのレポート', 'nsP' => '同じエンジンをサーバー側でも実行 — 下の作例は実物の静的レポート、出力機能には JS が必要です。',
        'methodH' => 'ページ内方法論',
        'thPair' => '色のペア', 'thColors' => '色', 'thSample' => '見本', 'thRatio' => '倍率', 'thAaLarge' => '拡大文字 AA',
        'sumFmt' => 'サーバー計算の静的作例：%c ペア監査、%f ペアが本文 AA 未満 — 監査日 %d。',
        'faqs' => [
            ['適合証明ですか？', 'いいえ。色の対比という一面だけを扱う自己監査です — WCAG の一部にすぎず、製品の適合を宣言せず法的助言でもありません。法的枠組みは EAA 通俗ガイド（英語頁）を読み、残る項目は実地テストで詰めてください。'],
            ['出力レポートの使い道は？', 'JSON はチケットへ、共有 URL はデザインレビューへ、表は PDF 印刷で保管庫へ。全レポートに監査日が刻まれ、期限切れ判定が一目で分かります。'],
            ['ペア毎の検査項目は？', 'WCAG 2.2 相対輝度比のあと 4 判定 — 本文 AA（4.5）・拡大 AA（3.0）・本文 AAA（7.0）・拡大 AAA（4.5）。APCA の Lc 値は対比チェッカー側にあり、本レポートは軸を 1 本に絞って出力の読める形を守ります。'],
        ]],
    'tw' => ['title' => '無障礙稽核報告 — 把對比度結論匯出為 JSON、PDF 或分享連結',
        'desc' => '把你的顏色對變成一份帶日期的無障礙稽核報告：WCAG 2.2 對比度、AA/AAA 判定、最差的排最前；可匯出 JSON、列印為 PDF、用自帶資料的分享 URL 分發。免費、免註冊，全部在瀏覽器內計算。',
        'h1' => '無障礙稽核報告', 'crumbHome' => '首頁', 'crumbSelf' => '稽核報告', 'homeBtn' => '回到 Analogous Colors 首頁',
        'badge' => '本頁是稽核證據工具 · 在瀏覽器內執行 · 自我檢查，不是合規證書',
        'lead' => '貼上你的顏色對（每行一組），得到一份<strong>可留存、帶日期的報告</strong>：WCAG 2.2 對比度判定按最差的排前，可匯出 <strong>JSON</strong>、<strong>列印為 PDF</strong>，或分發一個<strong>資料自帶在 URL 裡</strong>的分享連結。不上傳任何東西；報告活在你的瀏覽器和剪貼簿裡。',
        'inLabel' => '顏色對 — <code>標籤, #前景色, #背景色</code>',
        'help' => '自由文字標籤含逗號請用引號包住。壞掉的 HEX 行會在報告裡點名，絕不猜測。',
        'btnCopy' => '複製 JSON', 'btnDl' => '下載 JSON', 'btnPrint' => '列印 / 存 PDF', 'btnShare' => '複製分享連結',
        'nsH' => '關閉 JavaScript 時的報告', 'nsP' => '同一引擎在服務端執行——下方範例對是一份真的靜態報告；匯出功能需要 JS。',
        'methodH' => '頁內方法學',
        'thPair' => '顏色對', 'thColors' => '顏色', 'thSample' => '範例', 'thRatio' => '比值', 'thAaLarge' => '大字 AA',
        'sumFmt' => '服務端計算的靜態範例：共稽核 %c 對，其中 %f 對未過正文 AA——稽核日期 %d。',
        'faqs' => [
            ['這是合規證書嗎？', '不是。它只是色彩對比度這一個切面的自我稽核——WCAG 的一小部分。它永遠不會宣稱你的產品合規，也不是法律意見。法務口徑請讀 EAA 通俗指南（英文頁），其餘條目要真人測試。'],
            ['匯出的報告能做什麼？', '把 JSON 貼進工單、把分享 URL 發進設計評審、把表格列印成 PDF 存檔。每份報告都蓋了稽核日期，過期結論一眼可見。'],
            ['每對顏色跑哪些檢查？', 'WCAG 2.2 相對亮度比值，然後四個判定：正文 AA（4.5）、大字 AA（3.0）、正文 AAA（7.0）、大字 AAA（4.5）。APCA 的 Lc 值在對比檢查器裡；本報告只保留一條軸，保證匯出可讀。'],
        ]],
    'id' => ['title' => 'Laporan audit aksesibilitas — ekspor temuan kontras sebagai JSON, PDF, atau tautan',
        'desc' => 'Pasangan warna Anda menjadi laporan aksesibilitas bertanggal: kontras WCAG 2.2, vonis AA/AAA, yang terburuk di depan; bisa diekspor JSON, dicetak PDF, disebar lewat URL yang membawa datanya sendiri. Gratis, tanpa daftar, dihitung di peramban.',
        'h1' => 'Laporan Audit Aksesibilitas', 'crumbHome' => 'Beranda', 'crumbSelf' => 'Laporan audit', 'homeBtn' => 'Ke beranda Analogous Colors',
        'badge' => 'Halaman ini alat bukti audit · berjalan di peramban · pemeriksaan mandiri, bukan sertifikat kesesuaian',
        'lead' => 'Tempel pasangan warna Anda (satu baris per pasangan) dan dapatkan <strong>laporan bertarikh yang bisa disimpan</strong>: vonis kontras WCAG 2.2 terurut dari terburuk, diekspor <strong>JSON</strong>, <strong>dicetak ke PDF</strong>, atau disebar lewat <strong>URL yang membawa datanya sendiri</strong>. Tak ada yang diunggah; laporan hidup di peramban dan papan klip Anda.',
        'inLabel' => 'Pasangan warna — <code>label, #warna-depan, #latar</code>',
        'help' => 'Label bebas yang mengandung koma perlu dibungkus kutip. Baris HEX rusak disebutkan namanya di laporan, tidak pernah ditebak.',
        'btnCopy' => 'Salin JSON', 'btnDl' => 'Unduh JSON', 'btnPrint' => 'Cetak / PDF', 'btnShare' => 'Salin tautan berbagi',
        'nsH' => 'Laporan tanpa JavaScript', 'nsP' => 'Mesin yang sama berjalan di server — contoh di bawah adalah laporan statis sungguhan; fitur ekspor butuh JS.',
        'methodH' => 'Metodologi di halaman',
        'thPair' => 'Pasangan', 'thColors' => 'Warna', 'thSample' => 'Contoh', 'thRatio' => 'Rasio', 'thAaLarge' => 'AA teks besar',
        'sumFmt' => 'Contoh statis terhitung di server: %c pasangan diaudit, %f di bawah AA teks tubuh — audit %d.',
        'faqs' => [
            ['Apakah ini sertifikat kesesuaian?', 'Bukan. Ini audit mandiri satu irisan saja — kontras warna — yang cuma sebagian kecil WCAG. Laporan tidak pernah mengklaim produk Anda patuh dan bukan nasihat hukum. Untuk kerangka hukum baca panduan EAA (halaman Inggris); butir lainnya butuh pengujian dengan manusia sungguhan.'],
            ['Apa gunanya hasil ekspor?', 'Tempel JSON ke tiket, kirim URL ke tinjauan disain, cetak tabel ke PDF untuk arsip. Setiap laporan membawa tanggal audit — temuan kedaluwarsa terlihat seketika.'],
            ['Pemeriksaan apa jalan per pasangan?', 'Rasio luminansi relatif WCAG 2.2, lalu empat vonis: tubuh AA (4,5), besar AA (3,0), tubuh AAA (7,0), besar AAA (4,5). Nilai Lc APCA tinggal di pemeriksa kontras; laporan ini menahan satu sumbu supaya ekspor tetap terbaca.'],
        ]],
];
const AR_CSS = <<<'CSS'
<style>
.ar-tool{margin:18px 0}
.ar-tool textarea{width:100%;max-width:44rem;font-family:ui-monospace,monospace;padding:10px;border:1px solid #cbd5e1;border-radius:10px}
.ar-acts{display:flex;flex-wrap:wrap;gap:8px;margin:10px 0}
.ar-note{color:var(--muted,#475569);font-size:.9rem}
.ar-report table,.ar-table{border-collapse:collapse;width:100%;margin:10px 0}
.tblwrap{overflow-x:auto;-webkit-overflow-scrolling:touch;max-width:100%}
.tblwrap:focus-visible{outline:3px solid var(--accent,#185fa5);outline-offset:2px}
.ar-report th,.ar-report td,.ar-table th,.ar-table td{border:1px solid #e2e8f0;padding:6px 10px;text-align:left;font-size:.92rem}
.ar-report th,.ar-table th{background:#f8fafc}
.ar-sw{display:inline-block;min-width:44px;text-align:center;border:1px solid #0002;border-radius:6px;padding:2px 8px;font-weight:700}
.ar-pass{color:#155e6e;font-weight:700}
.ar-fail{color:#8a2b2b;font-weight:700}
.ar-sum{font-weight:600;margin:8px 0}
.ar-bad{color:#8a2b2b}
.ar-demo{display:inline-block;background:#eceff3;border:1px solid #cbd5e1;border-radius:4px;padding:0 6px;font-size:.75rem;color:#475569;margin-right:6px;vertical-align:1px}
@media print{
  .ar-tool textarea,.ar-acts,.ar-note,#ar-msg,nav,.site-ft,#ar-backlink{display:none!important}
  .ar-report,.ar-table{font-size:11pt}
  body{background:#fff;color:#000}
  /* M411③：打印不截列＋色块保色 */
  .tblwrap{overflow:visible!important;max-width:none!important}
  .ar-table,.ar-report table{table-layout:auto;width:100%}
  .ar-sw,.ar-table th,.ar-report th{-webkit-print-color-adjust:exact;print-color-adjust:exact}
  .ar-table th,.ar-report th{background:#f8fafc!important}
}
</style>
CSS;

const AR_JS = <<<'JS'
<script>
(function(){
"use strict";
var inp=document.getElementById("ar-in"),out=document.getElementById("ar-report"),msg=document.getElementById("ar-msg");
if(!inp||!out)return;
function lin(c){c/=255;return c<=0.04045?c/12.92:Math.pow((c+0.055)/1.055,2.4);}
function lum(hex){var n=parseInt(hex.slice(1),16);return 0.2126*lin((n>>16)&255)+0.7152*lin((n>>8)&255)+0.0722*lin(n&255);}
function ratio(a,b){var x=lum(a),y=lum(b);return Math.round((Math.max(x,y)+0.05)/(Math.min(x,y)+0.05)*100)/100;}
function norm(h){h=(h||"").trim().replace(/^#?/,"#");if(/^#[0-9a-fA-F]{3}$/.test(h)){h="#"+h[1]+h[1]+h[2]+h[2]+h[3]+h[3];}return /^#[0-9a-fA-F]{6}$/.test(h)?h:null;}
function parsePairs(text){
  var rows=[],bad=[];
  (text||"").split(/\r?\n/).forEach(function(line,i){
    line=line.trim();if(!line)return;
    var m=line.match(/^(?:"([^"]+)"|([^,]+)),\s*([^\s,]+)\s*,\s*([^\s,]+)\s*$/);
    if(!m){bad.push("line "+(i+1)+": "+line.slice(0,40));return;}
    var label=(m[1]||m[2]||"").trim()||"pair "+(rows.length+1);
    var fg=norm(m[3]),bg=norm(m[4]);
    if(!fg||!bg){bad.push("line "+(i+1)+": bad HEX");return;}
    rows.push({label:label,fg:fg.toUpperCase(),bg:bg.toUpperCase()});
  });
  return {rows:rows,bad:bad};
}
function build(){
  var p=parsePairs(inp.value),pairs=[],res={source:"https://www.analogouscolors.com/",tool:"https://www.analogouscolors.com/audit-report",version:2,generated:new Date().toISOString().slice(0,10),pairs:[],bad:p.bad};
  // 段二③：同页并入色觉维度（与全站 SVG 滤镜同一组 CVD 矩阵常量，ΔE76 于模拟空间）
  function hex2rgb(h){h=h.replace('#','');if(h.length===3){h=h.split('').map(function(c){return c+c;}).join('');}return [parseInt(h.slice(0,2),16),parseInt(h.slice(2,4),16),parseInt(h.slice(4,6),16)];}
  function lin(c){c/=255;return c<=0.04045?c/12.92:Math.pow((c+0.055)/1.055,2.4);}
  var MT={deutan:[0.367322,0.860646,-0.227968,0.280085,0.672501,0.047413,-0.011820,0.042940,0.968881],protan:[0.566678,0.646124,-0.212802,0.047330,0.895444,0.057226,-0.022873,0.321490,0.701383],tritan:[1.255528,-0.076749,-0.178779,-0.780455,1.117877,0.661924,0.047676,-0.103945,1.057269]};
  function sim(rgb,m){var R=lin(rgb[0]),G=lin(rgb[1]),B=lin(rgb[2]);var o=[m[0]*R+m[1]*G+m[2]*B,m[3]*R+m[4]*G+m[5]*B,m[6]*R+m[7]*G+m[8]*B];return o.map(function(v){v=Math.max(0,Math.min(1,v));return 255*(v<=0.0031308?v*12.92:1.055*Math.pow(v,1/2.4)-0.055);});}
  function lab(rgb){var R=lin(rgb[0]),G=lin(rgb[1]),B=lin(rgb[2]);var X=(0.4124*R+0.3576*G+0.1805*B)/0.95047,Y=(0.2126*R+0.7152*G+0.0722*B),Z=(0.0193*R+0.1192*G+0.9505*B)/1.08883;function f(t){return t>0.008856?Math.cbrt(t):(7.787*t+16/116);}var fx=f(X),fy=f(Y),fz=f(Z);return [116*fy-16,500*(fx-fy),200*(fy-fz)];}
  function de(a,b){var l1=lab(a),l2=lab(b);return Math.sqrt(Math.pow(l1[0]-l2[0],2)+Math.pow(l1[1]-l2[1],2)+Math.pow(l1[2]-l2[2],2));}
  p.rows.forEach(function(x){
    var r=ratio(x.fg,x.bg),fr=hex2rgb(x.fg),br=hex2rgb(x.bg),cvd={};
    Object.keys(MT).forEach(function(k){cvd[k]=Math.round(de(sim(fr,MT[k]),sim(br,MT[k]))*10)/10;});
    res.pairs.push({label:x.label,fg:x.fg,bg:x.bg,ratio:r,aa:r>=4.5,aa_large:r>=3,aaa:r>=7,aaa_large:r>=4.5,cvd:cvd,confusable:(Math.min(cvd.deutan,cvd.protan)<15||cvd.tritan<10)});
  });
  res.pairs.sort(function(a,b){return a.ratio-b.ratio;});
  res.summary={checked:res.pairs.length,fail_aa:res.pairs.filter(function(x){return !x.aa;}).length,confusable:res.pairs.filter(function(x){return x.confusable;}).length};
  return res;
}
function esc(s){return String(s).replace(/[&<>"]/g,function(c){return {"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;"}[c];});}
function render(){
  var res=build(),h="",fail=res.summary.fail_aa;
  h+="<h2>Contrast audit — "+res.summary.checked+" pair"+(res.summary.checked===1?"":"s")+" · "+res.generated+"</h2>";
  h+="<p class='ar-sum'>"+(fail?("<span class='ar-fail'>"+fail+" of "+res.summary.checked+" fail AA (4.5:1)</span>"):res.summary.checked?("All "+res.summary.checked+" pairs pass AA"):("No valid pairs yet"))+"</p>";
  if(res.bad.length){h+="<p class='ar-bad'>Skipped (fix the line): "+res.bad.map(esc).join(" · ")+"</p>";}
  if(res.summary.checked){
    h+="<div class='tblwrap' role='region' aria-label='Contrast audit table' tabindex='0'><table><thead><tr><th>Pair</th><th>Colors</th><th>Sample</th><th>Ratio</th><th>AA</th><th>AA large</th><th>AAA</th><th>AAA large</th><th>CVD ΔE (P/D/T)</th></tr></thead><tbody>";
    res.pairs.forEach(function(x){
      var blang=((document.documentElement.getAttribute("lang")||"en").indexOf("zh")===0)?"cn":"en";
      var demo=(window.AR_DEMO&&AR_DEMO[(x.label+"|"+x.fg+"|"+x.bg).toUpperCase()]&&!x.aa)?"<span class='ar-demo'>"+esc((window.AR_BADGE&&(AR_BADGE[blang]||AR_BADGE.en))||"DEMO")+"</span> ":"";
      h+="<tr><td>"+demo+esc(x.label)+"</td><td><code>"+x.fg+"</code> on <code>"+x.bg+"</code></td>"
          +"<td><span class='ar-sw' style='background:"+x.bg+";color:"+x.fg+"'>Aa</span></td>"
        +"<td><strong>"+x.ratio.toFixed(2)+":1</strong></td>"
        +"<td class='"+(x.aa?"ar-pass":"ar-fail")+"'>"+(x.aa?"pass":"fail")+"</td>"
        +"<td class='"+(x.aa_large?"ar-pass":"ar-fail")+"'>"+(x.aa_large?"pass":"fail")+"</td>"
        +"<td class='"+(x.aaa?"ar-pass":"ar-fail")+"'>"+(x.aaa?"pass":"fail")+"</td>"
        +"<td class='"+(x.aaa_large?"ar-pass":"ar-fail")+"'>"+(x.aaa_large?"pass":"fail")+"</td>"
        +"<td class='"+(x.confusable?"ar-fail":"ar-pass")+"'>"+(x.cvd?x.cvd.protan+"/"+x.cvd.deutan+"/"+x.cvd.tritan:"—")+"</td></tr>";
    });
    h+="</tbody></table></div>";
    if(res.summary.confusable){h+="<p class='ar-sum'><span class='ar-fail'>"+res.summary.confusable+" pair"+(res.summary.confusable===1?"":"s")+" look similar under red-green color vision (ΔE&lt;7 in simulated space)</span> — distinguish them with icons, labels or lightness, not hue alone.</p>";}
  }
  h+="<p class='ar-note'>Self-audit of color contrast and color-vision distinguishability — not a compliance certificate. Methodology: WCAG 2.2 relative luminance; CVD via board-certified simulation matrices (LMS-space linear, same values as this site's vision filters), ΔE*ab in the simulated space; flagged when red-green ΔE&lt;15 or blue-yellow ΔE&lt;10 (calibrated on classic red/green confusion pairs: pure hue opposites measure 10-22 in this metric, lightness-separated pairs 18-43).</p>";
  out.innerHTML=h;
  return res;
}
function say(t){if(msg){msg.textContent=t;setTimeout(function(){if(msg.textContent===t)msg.textContent="";},4000);}}
function copyText(t){
  if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(t).then(function(){say("Copied.");},function(){fallback(t);});}else{fallback(t);}
  function fallback(t){var ta=document.createElement("textarea");ta.value=t;document.body.appendChild(ta);ta.select();try{document.execCommand("copy");say("Copied.");}catch(e){say("Copy blocked — select manually.");}document.body.removeChild(ta);}
}
document.getElementById("ar-copy").addEventListener("click",function(){copyText(JSON.stringify(render(),null,2));});
document.getElementById("ar-dl").addEventListener("click",function(){
  var res=render(),b=new Blob([JSON.stringify(res,null,2)],{type:"application/json"}),a=document.createElement("a");
  a.href=URL.createObjectURL(b);a.download="contrast-audit-"+res.generated+".json";document.body.appendChild(a);a.click();document.body.removeChild(a);setTimeout(function(){URL.revokeObjectURL(a.href);},4000);say("Downloaded.");
});
document.getElementById("ar-print").addEventListener("click",function(){render();window.print();});
document.getElementById("ar-share").addEventListener("click",function(){
  var res=build();
  var payload=res.pairs.map(function(x){return [x.label,x.fg,x.bg].join(":");}).join("|");
  var hash="#r="+encodeURIComponent(btoa(unescape(encodeURIComponent(payload))));
  history.replaceState(null,"",location.pathname+location.search+hash);
  copyText(location.href);
});
inp.addEventListener("input",function(){render();});
if(location.hash.indexOf("#r=")===0){
  try{
    var raw=decodeURIComponent(escape(atob(decodeURIComponent(location.hash.slice(3))))),lines=raw.split("|").map(function(s){var p=s.split(":");return p.join(", ");});
    if(lines.length){inp.value=lines.join("\n");say("Report restored from share URL.");}
  }catch(e){say("Share URL malformed — showing defaults.");}
}
render();
})();
</script>
JS;

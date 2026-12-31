<?php
declare(strict_types=1);
/**
 * /cvd-viewer/ —— 「改变你正在浏览的任何网站的颜色」的查看辅助工具（严格定位：不是 overlay 修站）。
 * 提供：① 书签(bookmarklet)生成器 ② Tampermonkey 用户脚本(/assets/cvd-viewer.user.js)
 * 作用：把当前网页模拟成红/绿/蓝色盲或全色盲所见、或拉高对比 —— 帮用户“看清”，不吹“修好站”。
 * 纯客户端、无 Worker；脚本带回 analogouscolors 链接（品牌/流量/外链）。英文 MVP。
 */
require_once __DIR__ . '/render.php';

function cvld(array $d): string
{
    return '<script type="application/ld+json">' . json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}

function renderCvdViewer(string $lang = 'en', string $origin = ''): string
{
    $origin = $origin !== '' ? rtrim($origin, '/') : SITE_ORIGIN;
    $url = $origin . '/cvd-viewer/';
    // 词表骨架（料包未到前仅 en；新语言=加一行，模式同 CONTRAST/SAFE）
    $L = (defined('CVDV_I18N') && isset(CVDV_I18N[$lang])) ? CVDV_I18N[$lang] : CVDV_I18N['en'];
    $lang = isset(CVDV_I18N[$lang]) ? $lang : 'en';
    $title = $L['title'];
    $desc  = $L['desc'];
    $hreflang = '';
    foreach (array_intersect(BAKE_KEEP, array_keys(CVDV_I18N)) as $hl) {
        $hreflang .= '<link rel="alternate" hreflang="' . h(HTML_LANG[$hl]) . '" href="' . h($origin . ($hl === 'en' ? '/' : '/' . $hl . '/') . 'cvd-viewer/') . '">' . "\n";
    }
    $hreflang .= '<link rel="alternate" hreflang="x-default" href="' . h($url) . '">';
    $webapp = cvld(['@context' => 'https://schema.org', '@type' => 'WebApplication', 'name' => 'Color-Blind Viewer (Bookmarklet & Userscript)', 'url' => $url,
        'applicationCategory' => 'AccessibilityApplication', 'operatingSystem' => 'Any', 'browserRequirements' => 'Requires JavaScript',
        'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'], 'description' => $desc,
        'featureList' => ['Simulate protanopia/deuteranopia/tritanopia/achromatopsia on any site', 'High-contrast mode', 'Bookmarklet + Tampermonkey userscript']]);
    $faq = cvld(['@context' => 'https://schema.org', '@type' => 'FAQPage','dateModified' => SCHEMA_BUILD_DATE,  'mainEntity' => [
        ['@type' => 'Question', 'name' => 'Is this an accessibility overlay?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'No. It is a personal viewing aid you install in your own browser. It does not modify a website for other users and does not make any site compliant — accessibility overlays that claim to do so are not considered a real fix by regulators.']],
        ['@type' => 'Question', 'name' => 'What does it do?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'It applies color-vision-deficiency simulation filters (Machado matrices) or a contrast boost to the page you are viewing, so you can see it as someone with that type of color blindness would. Great for designers checking their own work.']],
    ]]);

    $body = "\n<style>
.cv-row{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin:12px 0}
.cv-sel{padding:8px}
.cv-drag{display:inline-block;background:#0b3d2e;color:#fff;padding:10px 16px;border-radius:10px;font-weight:700;text-decoration:none;cursor:grab}
.cv-note{background:#fff3cd;border:1px solid #ffe08a;color:#7a5b00;padding:12px;border-radius:10px;margin:14px 0}
.cv-code{width:100%;font-family:ui-monospace,monospace;font-size:12px;background:#0f1115;color:#cfe8d6;border-radius:8px;padding:10px;box-sizing:border-box}
</style>\n<main id=\"main\" class=\"wrap\">\n"
        . '<h1>' . h($L['h1']) . '</h1>' . "\n"
        . '<p class="lead">' . $L['lead'] . '</p>' . "\n"
        . '<div class="cv-note">' . $L['scope'] . '</div>' . "\n"
        . '<h2>' . h($L['bmH']) . '</h2>' . "\n"
        . '<div class="cv-row"><label>' . h($L['mode']) . ' <select id="cv-mode" class="cv-sel">'
        . '<option value="deuteranopia">' . h($L['optDeut']) . '</option>'
        . '<option value="protanopia">' . h($L['optProt']) . '</option>'
        . '<option value="tritanopia">' . h($L['optTrit']) . '</option>'
        . '<option value="achromatopsia">' . h($L['optAchro']) . '</option>'
        . '<option value="contrast">' . h($L['optContrast']) . '</option>'
        . '</select></label></div>' . "\n"
        . '<p>' . $L['dragP'] . '<br>'
        . '<a id="cv-drag" class="cv-drag" href="#">👁 CVD: Deuteranopia</a></p>' . "\n"
        . '<label>' . h($L['pasteLabel']) . '</label>' . "\n"
        . '<textarea id="cv-bkmk" class="cv-code" rows="4" readonly></textarea>' . "\n"
        . '<h2>' . h($L['usH']) . '</h2>' . "\n"
        . '<p>' . h($L['usP']) . '</p>' . "\n"
        . '<p><a class="btn" href="/assets/cvd-viewer.user.js">' . h($L['usInstall']) . '</a> '
        . '<button class="btn" id="cv-show" type="button">' . h($L['showSrc']) . '</button></p>' . "\n"
        . '<textarea id="cv-src" class="cv-code" rows="12" readonly style="display:none"></textarea>' . "\n"
        . '<h2>' . h($L['howH']) . '</h2>' . "\n"
        . '<p>' . $L['howP'] . '</p>'
        . "\n<script>\n" . CV_VIEWER_JS . "\n</script>\n</main>\n";

    $o  = htmlHead($lang, $title, $desc, $url, $hreflang, $webapp . $faq);
    $o .= '<body data-slug="cvd-viewer">' . "\n" . siteHeader($lang, 'cvd-viewer/') . $body
        . '</body>' . "\n" . siteFooter($lang) . "\n</html>\n";
    return $o;
}

const CV_VIEWER_JS = <<<'JS'
(function(){
var MAT={protanopia:[0.152286,1.052583,-0.204868,0.114503,0.786281,0.099216,-0.003882,-0.048116,1.051998],
deuteranopia:[0.367322,0.860646,-0.227968,0.280085,0.672501,0.047413,-0.011820,0.042940,0.968881],
tritanopia:[1.255528,-0.076749,-0.178779,-0.780455,1.117877,0.661924,0.047676,-0.103945,1.057269]};
var LUM=[0.2126,0.7152,0.0722];
function fe(m){if(m==='lum')m=LUM.concat(LUM,LUM);return [m[0],m[1],m[2],0,0,m[3],m[4],m[5],0,0,m[6],m[7],m[8],0,0,0,0,0,1,0].join(' ');}
function bkmk(mode){
 var filt = mode==='contrast' ? "d.style.filter='contrast(1.45) saturate(1.15) brightness(1.02)'"
   : "(function(){var k='"+mode+"';var v=" + JSON.stringify(fe(mode==='achromatopsia'?'lum':MAT[mode])) + ";var s=document.getElementById('cvds');if(!s){s=document.createElementNS('http://www.w3.org/2000/svg','svg');s.id='cvds';s.style.display='none';document.documentElement.appendChild(s);}s.innerHTML='<filter id=cvdf color-interpolation-filters=linearRGB><feColorMatrix type=matrix values=\"'+v+'\"/></filter>';d.style.filter='url(#cvdf)'})()";
 var code="(function(){var d=document.documentElement;var e=d.getAttribute('data-cvd');if(e='"+mode+"'){d.style.filter='';d.removeAttribute('data-cvd');return;}d.setAttribute('data-cvd','"+mode+"');"+filt+"})()";
 return 'javascript:'+encodeURIComponent(code);
}
function upd(){var mode=document.getElementById('cv-mode').value;var uri=bkmk(mode);var a=document.getElementById('cv-drag');a.href=uri;a.textContent='👁 CVD: '+mode;document.getElementById('cv-bkmk').value=uri;}
document.getElementById('cv-mode').addEventListener('change',upd);
document.getElementById('cv-show').addEventListener('click',function(){var t=document.getElementById('cv-src');if(t.style.display==='none'){fetch('/assets/cvd-viewer.user.js').then(function(r){return r.text();}).then(function(x){t.value=x;t.style.display='';});}else{t.style.display='none';}});
upd();
})();
JS;

const CVDV_I18N = [
    'en' => ['title' => 'Color-Blind Viewer — Bookmarklet & Userscript (viewing aid)',
             'desc'  => 'A bookmarklet and Tampermonkey userscript that simulate protanopia, deuteranopia, tritanopia and achromatopsia on ANY website, or boost contrast — a viewing aid to help you see, not an accessibility overlay that claims to fix sites. By Analogous Colors.',
             'h1' => 'Color-Blind Viewer (Bookmarklet &amp; Userscript)',
             'lead' => 'See <em>any</em> website as a person with red-green, blue-yellow, or no color vision sees it — or boost its contrast. Runs entirely in your browser.',
             'scope' => '<strong>Honest scope: this is a viewing aid, not an accessibility overlay.</strong> It changes what <em>you</em> see in <em>your</em> browser; it does <strong>not</strong> “fix” or alter a site for other visitors, and it does not make any site compliant. Regulators note that bolt-on overlays are not a real fix — we agree, and we don’t pretend otherwise. Use it to check and improve your own color choices.',
             'bmH' => '1) Bookmarklet (quickest)', 'mode' => 'Mode',
             'optDeut' => 'Deuteranopia (no green)', 'optProt' => 'Protanopia (no red)', 'optTrit' => 'Tritanopia (no blue)', 'optAchro' => 'Achromatopsia (no color)', 'optContrast' => 'High contrast',
             'dragP' => 'Drag to your bookmarks bar, then click it on any page to toggle the simulation:',
             'pasteLabel' => 'Or paste as a bookmark URL:', 'usH' => '2) Userscript (auto button on every site)',
             'usP' => 'Install in Tampermonkey/Violentmonkey:', 'usInstall' => 'Install “Color-Blind &amp; Contrast Viewer” userscript',
             'showSrc' => 'Show source', 'howH' => 'How the simulation is computed',
             'howP' => 'Pages are transformed with published dichromacy matrices (Machado et al. 2009) via SVG <code>feColorMatrix</code> in linear RGB — the same objective math our <a href="/color-blindness/">palette checker</a> and <a href="/safe-analogous/">safe-analogous generator</a> use. Deterministic, not a guess.'],
    'de' => ['title' => 'Farbseh-Störer — Bookmarklet & Userscript (Sehhilfe)',
             'desc' => 'Bookmarklet und Tampermonkey-Script, die Protanopie, Deuteranopie, Tritanopie und Achromatopsie auf JEDER Website simulieren oder den Kontrast stärken — eine Sehhilfe zum Hinschauen, kein Overlay, das Seiten „repariert“. Von Analogous Colors.',
             'h1' => 'Farbblind-Viewer (Bookmarklet &amp; Userscript)',
             'lead' => 'Sieh jede Website wie Menschen mit rot-grün-, blau-gelb- oder ohne Farbssehen — oder stärke den Kontrast. Läuft komplett in deinem Browser.',
             'scope' => '<strong>Ehrlicher Rahmen: Dies ist eine Sehhilfe, kein Accessibility-Overlay.</strong> Es ändert, was <em>du</em> in <em>deinem</em> Browser siehst; es „repariert“ nicht die Seite für andere Besucher und macht keine Website konform. Aufsatz-Overlays gelten Aufsichtsbehörden zufolge nicht als echte Lösung — dem schließen wir uns an. Nutze es, um eigene Farbwahlen zu prüfen und zu verbessern.',
             'bmH' => '1) Bookmarklet (am schnellsten)', 'mode' => 'Modus',
             'optDeut' => 'Deuteranopie (kein Grün)', 'optProt' => 'Protanopie (kein Rot)', 'optTrit' => 'Tritanopie (kein Blau)', 'optAchro' => 'Achromatopsie (kein Farbsehen)', 'optContrast' => 'Starker Kontrast',
             'dragP' => 'Zieh es in die Lesezeichenleiste und klicke es auf einer beliebigen Seite, um die Simulation umzuschalten:',
             'pasteLabel' => 'Oder als Lesezeichen-URL einfügen:', 'usH' => '2) Userscript (Auto-Schaltfläche auf jeder Seite)',
             'usP' => 'In Tampermonkey/Violentmonkey installieren:', 'usInstall' => 'Userscript „Color-Blind &amp; Contrast Viewer“ installieren',
             'showSrc' => 'Quelltext zeigen', 'howH' => 'Wie die Simulation berechnet wird',
             'howP' => 'Seiten werden mit publizierten Dichromasie-Matrizen (Machado et al. 2009) per SVG-<code>feColorMatrix</code> in linearem RGB umgeformt — dieselbe objektive Mathematik wie in unserem <a href="/color-blindness/">Palettenprüfer</a> und dem <a href="/safe-analogous/">Analog-Generator</a>. Deterministisch, kein Raten.'],
    'es' => ['title' => 'Visor de daltonismo — Bookmarklet y userscript (ayuda visual)',
             'desc' => 'Un bookmarklet y un userscript de Tampermonkey que simulan protanopía, deuteranopía, tritanopía y acromatopsia en CUALQUIER sitio, o suben el contraste — una ayuda para ver, no un overlay que promete arreglar sitios. De Analogous Colors.',
             'h1' => 'Visor de daltonismo (Bookmarklet y Userscript)',
             'lead' => 'Mira cualquier web como la ve una persona con visión rojo-verde, azul-amarillo ausente o sin color — o sube el contraste. Corre íntegro en tu navegador.',
             'scope' => '<strong>Alcance honesto: es una ayuda visual, no un overlay de accesibilidad.</strong> Cambia lo que <em>tú</em> ves en <em>tu</em> navegador; no «arregla» ni altera el sitio para otras visitas y no vuelve conforme a ninguna web. Los reguladores señalan que los overlays pegados no son un arreglo real — coincidimos y no fingimos lo contrario. Úsalo para revisar y mejorar tus propias decisiones de color.',
             'bmH' => '1) Bookmarklet (lo más rápido)', 'mode' => 'Modo',
             'optDeut' => 'Deuteranopía (sin verde)', 'optProt' => 'Protanopía (sin rojo)', 'optTrit' => 'Tritanopía (sin azul)', 'optAchro' => 'Acromatopsia (sin color)', 'optContrast' => 'Contraste alto',
             'dragP' => 'Arrástralo a la barra de marcadores y haz clic en cualquier página para alternar la simulación:',
             'pasteLabel' => 'O pégalo como URL de marcador:', 'usH' => '2) Userscript (botón automático en cada sitio)',
             'usP' => 'Instálalo en Tampermonkey/Violentmonkey:', 'usInstall' => 'Instalar userscript «Color-Blind &amp; Contrast Viewer»',
             'showSrc' => 'Ver código', 'howH' => 'Cómo se calcula la simulación',
             'howP' => 'Las páginas se transforman con matrices dicrómicas publicadas (Machado et al. 2009) mediante <code>feColorMatrix</code> SVG en RGB lineal — la misma matemática objetiva de nuestro <a href="/color-blindness/">comprobador de paletas</a> y el <a href="/safe-analogous/">generador seguro</a>. Determinista, no adivinación.'],
    'fr' => ['title' => 'Visionneur daltonisme — Bookmarklet &amp; userscript (aide visuelle)',
             'desc' => 'Un bookmarklet et un userscript Tampermonkey qui simulent protanopie, deutéranopie, tritanopie et achromatopsie sur N’IMPORTE QUEL site, ou rehaussent le contraste — une aide pour voir, pas un overlay qui prétend réparer les sites. Par Analogous Colors.',
             'h1' => 'Visionneur daltonisme (Bookmarklet &amp; Userscript)',
             'lead' => 'Voyez n’importe quel site comme une personne avec une vision rouge-vert, bleu-jaune ou sans couleur — ou renforcez le contraste. Tourne entièrement dans le navigateur.',
             'scope' => '<strong>Périmètre honnête : c’est une aide visuelle, pas un overlay d’accessibilité.</strong> Cela change ce que <em>vous</em> voyez dans <em>votre</em> navigateur ; cela ne « répare » pas le site pour les autres visiteurs et ne rend aucun site conforme. Les régulateurs notent que les overlays rapportés ne sont pas une vraie solution — nous sommes d’accord et ne feignons pas le contraire. Servez-vous-en pour vérifier et améliorer vos propres choix de couleurs.',
             'bmH' => '1) Bookmarklet (le plus rapide)', 'mode' => 'Mode',
             'optDeut' => 'Deutéranopie (pas de vert)', 'optProt' => 'Protanopie (pas de rouge)', 'optTrit' => 'Tritanopie (pas de bleu)', 'optAchro' => 'Achromatopsie (pas de couleur)', 'optContrast' => 'Contraste renforcé',
             'dragP' => 'Glissez-le dans la barre de favoris, puis cliquez-le sur n’importe quelle page pour basculer la simulation :',
             'pasteLabel' => 'Ou collez-le comme URL de favori :', 'usH' => '2) Userscript (bouton auto sur chaque site)',
             'usP' => 'Installez dans Tampermonkey/Violentmonkey :', 'usInstall' => 'Installer le userscript « Color-Blind &amp; Contrast Viewer »',
             'showSrc' => 'Voir la source', 'howH' => 'Comment la simulation est calculée',
             'howP' => 'Les pages sont transformées par les matrices dichromatiques publiées (Machado et al. 2009) via <code>feColorMatrix</code> SVG en RVB linéaire — les mêmes maths objectives que notre <a href="/color-blindness/">vérificateur de palette</a> et le <a href="/safe-analogous/">générateur sûr</a>. Déterministe, pas du devin.'],
    'pt' => ['title' => 'Visualizador de daltonismo — Bookmarklet e userscript (ajuda visual)',
             'desc' => 'Bookmarklet e userscript Tampermonkey que simulam protanopia, deuteranopia, tritanopia e acromatopsia em QUALQUER site, ou elevam o contraste — ajuda para ver, não overlay que promete consertar sites. Por Analogous Colors.',
             'h1' => 'Visualizador de daltonismo (Bookmarklet &amp; Userscript)',
             'lead' => 'Veja qualquer site como quem tem visão vermelho-verde, azul-amarelo ou sem cor — ou aumente o contraste. Roda inteiro no seu navegador.',
             'scope' => '<strong>Escopo honesto: isto é ajuda visual, não overlay de acessibilidade.</strong> Muda o que <em>você</em> vê no <em>seu</em> navegador; não „conserta“ nem altera o site para outros visitantes e não torna site algum conforme. Reguladores apontam que overlays plugados não são conserto real — concordamos e não fingimos o contrário. Use para checar e melhorar suas próprias escolhas de cor.',
             'bmH' => '1) Bookmarklet (mais rápido)', 'mode' => 'Modo',
             'optDeut' => 'Deuteranopia (sem verde)', 'optProt' => 'Protanopia (sem vermelho)', 'optTrit' => 'Tritanopia (sem azul)', 'optAchro' => 'Acromatopsia (sem cor)', 'optContrast' => 'Contraste alto',
             'dragP' => 'Arraste para a barra de favoritos e clique em qualquer página para alternar a simulação:',
             'pasteLabel' => 'Ou cole como URL de favorito:', 'usH' => '2) Userscript (botão automático em cada site)',
             'usP' => 'Instale no Tampermonkey/Violentmonkey:', 'usInstall' => 'Instalar userscript „Color-Blind &amp; Contrast Viewer“',
             'showSrc' => 'Ver código', 'howH' => 'Como a simulação é calculada',
             'howP' => 'Páginas são transformadas com matrizes dicromáticas publicadas (Machado et al. 2009) via <code>feColorMatrix</code> SVG em RGB linear — a mesma matemática objetiva do nosso <a href="/color-blindness/">verificador de paleta</a> e do <a href="/safe-analogous/">gerador seguro</a>. Determinístico, não palpite.'],
    'ru' => ['title' => 'Просмотр цветовой слепоты — букклет и юзерскрипт (помощь взгляду)',
             'desc' => 'Букклет и Tampermonkey-скрипт, симулирующие протанопию, дейтеранопию, тританопию и ахроматопсию на ЛЮБОМ сайте, либо поднимающие контраст — средство увидеть, а не оверлей, обещающий «починить» сайты. От Analogous Colors.',
             'h1' => 'Просмотр ЦС (букклет и юзерскрипт)',
             'lead' => 'Смотрите на любой сайт глазами человека с красно-зелёным, сине-жёлтым или вовсе без цветового зрения — или поднимите контраст. Всё считается в браузере.',
             'scope' => '<strong>Честная рамка: это помощь просмотру, не оверлей доступности.</strong> Меняет лишь то, что видите <em>вы</em> в <em>своём</em> браузере; ничего не «чинит» для других посетителей и не делает сайты соответствующими. Регуляторы отмечают: пристёгнутые оверлеи — не настоящее исправление; мы согласны и не делаем вид. Используйте, чтобы проверять и улучшать собственные цветовые решения.',
             'bmH' => '1) Букклет (быстрее всего)', 'mode' => 'Режим',
             'optDeut' => 'Дейтеранопия (без зелёного)', 'optProt' => 'Протанопия (без красного)', 'optTrit' => 'Тританопия (без синего)', 'optAchro' => 'Ахроматопсия (без цвета)', 'optContrast' => 'Высокий контраст',
             'dragP' => 'Перетащите на панель закладок и нажимайте на любой странице для переключения симуляции:',
             'pasteLabel' => 'Или вставьте как URL закладки:', 'usH' => '2) Юзерскрипт (авто-кнопка на каждом сайте)',
             'usP' => 'Установите в Tampermonkey/Violentmonkey:', 'usInstall' => 'Установить юзерскрипт «Color-Blind &amp; Contrast Viewer»',
             'showSrc' => 'Показать исходник', 'howH' => 'Как считается симуляция',
             'howP' => 'Страницы преображаются опубликованными дихроматическими матрицами (Machado et al. 2009) через SVG <code>feColorMatrix</code> в линейном RGB — та же объективная математика, что в нашей <a href="/color-blindness/">проверке палитры</a> и <a href="/safe-analogous/">доступном генераторе</a>. Детерминированно, не наугад.'],
    'it' => ['title' => 'Visualizzatore daltonismo — bookmarklet e userscript (aiuto visivo)',
             'desc' => 'Bookmarklet e userscript Tampermonkey che simulano protanopia, deuteranopia, tritanopia e acromatopsia su QUALSIASI sito, o rinforzano il contrasto — un aiuto per vedere, non un overlay che promette di sistemare i siti. Di Analogous Colors.',
             'h1' => 'Visualizzatore daltonismo (Bookmarklet &amp; Userscript)',
             'lead' => 'Vedi qualsiasi sito come lo vede chi ha visione rosso-verde, blu-giallo o nessun colore — o alza il contrasto. Gira tutto nel browser.',
             'scope' => '<strong>Perimetro onesto: è un aiuto di visione, non un overlay di accessibilità.</strong> Cambia ciò che <em>tu</em> vedi nel <em>tuo</em> browser; non «sistema» né altera il sito per gli altri visitatori e non rende conforme alcun sito. I regolatori notano che gli overlay applicati non sono una vera soluzione — siamo d’accordo e non facciamo finta. Usalo per verificare e migliorare le tue scelte di colore.',
             'bmH' => '1) Bookmarklet (il più rapido)', 'mode' => 'Modalità',
             'optDeut' => 'Deuteranopia (niente verde)', 'optProt' => 'Protanopia (niente rosso)', 'optTrit' => 'Tritanopia (niente blu)', 'optAchro' => 'Acromatopsia (niente colore)', 'optContrast' => 'Contrasto alto',
             'dragP' => 'Trascinalo nella barra dei segnalibri e cliccalo su qualsiasi pagina per alternare la simulazione:',
             'pasteLabel' => 'O incollalo come URL di segnalibro:', 'usH' => '2) Userscript (pulsante automatico su ogni sito)',
             'usP' => 'Installa in Tampermonkey/Violentmonkey:', 'usInstall' => 'Installa l’userscript „Color-Blind &amp; Contrast Viewer“',
             'showSrc' => 'Mostra sorgente', 'howH' => 'Come viene calcolata la simulazione',
             'howP' => 'Le pagine sono trasformate con matrici dicromatiche pubblicate (Machado et al. 2009) tramite <code>feColorMatrix</code> SVG in RGB lineare — la stessa matematica oggettiva del nostro <a href="/color-blindness/">controllo palette</a> e del <a href="/safe-analogous/">generatore sicuro</a>. Deterministica, non un’ipotesi.'],
    'kr' => ['title' => '색각 시뮬레이터 — 북마크릿·Userscript (보기 보조)',
             'desc' => '어느 사이트에서나 적색맹·녹색맹·청색맹·전색맹을 띄우거나 대비를 끌어올리는 북마크릿과 Tampermonkey 스크립트 — 사이트를 고친다고 주장하는 오버레이가 아니라 보는 보조 도구입니다. By Analogous Colors.',
             'h1' => '색각 시뮬레이터 (북마크릿·Userscript)',
             'lead' => '빨강-녹색·파랑-노랑·색이 없는 시야로 모든 사이트를 보거나 대비를 높이세요 — 전부 브라우저 안에서 돕니다.',
             'scope' => '<strong>정직한 범위: 이건 보기 보조일 뿐 접근성 오버레이가 아닙니다.</strong> <em>당신의</em> 브라우저에서 <em>당신이</em> 보는 것만 바꾸고, 다른 방문자를 위해 사이트를 «고치»지 않으며 어느 사이트도 적합하게 만들지 않습니다. 규제 당국은 얹어놓는 오버레이를 진짜 해결책으로 보지 않습니다 — 저희도 동의하며 덧치지 않아요. 자신의 색 선택을 점검하고 다듬는 데 쓰세요.',
             'bmH' => '1) 북마크릿 (가장 빠름)', 'mode' => '모드',
             'optDeut' => '녹색맹(Deuteranopia)', 'optProt' => '적색맹(Protanopia)', 'optTrit' => '청색맹(Tritanopia)', 'optAchro' => '전색맹(Achromatopsia)', 'optContrast' => '고대비',
             'dragP' => '북마크 바에 끌어다 놓고 아무 페이지에서나 클릭하면 시뮬레이션이 켜졌다 꺼집니다:',
             'pasteLabel' => '또는 북마크 URL로 붙여넣기:', 'usH' => '2) Userscript (모든 사이트에 자동 버튼)',
             'usP' => 'Tampermonkey/Violentmonkey에 설치:', 'usInstall' => '„Color-Blind &amp; Contrast Viewer“ userscript 설치',
             'showSrc' => '소스 보기', 'howH' => '시뮬레이션 계산 방식',
             'howP' => '공개된 이색형 시각 행렬(Machado et al. 2009)로 SVG <code>feColorMatrix</code>·선형 RGB 변환을 적용합니다 — <a href="/color-blindness/">팔레트 검사기</a>·<a href="/safe-analogous/">안전 유사색 생성기</a>와 같은 대상적 수학이고, 추측이 아닙니다.'],
    'jp' => ['title' => '色覚シミュレーター — ブックマークレット＆Userscript（閲覧補助）',
             'desc' => 'ANY のサイトで第一・第二・第三色覚異常や全色盲を再現、またはコントラストを底上げするブックマークレットと Tampermonkey スクリプト。サイトを「直す」とうたうオーバーレイではなく、見るための補助具です。By Analogous Colors。',
             'h1' => '色覚シミュレーター（ブックマークレット＆Userscript）',
             'lead' => '赤色盲・緑色盲・青色盲や全色盲の目で任意の Web を見る、またはコントラストを強める — すべてブラウザ内で完結します。',
             'scope' => '<strong>正直なスコープ：閲覧補助でありアクセシビリティ・オーバーレイではありません。</strong>変わるだけで、他の訪問者のためにサイトを「修復」せず、適合状態を作るものでもありません。規制当局は後付けオーバーレイを真の解決とは認めず、当方も同見です。自分の色選びの点検・改善にお使いください。',
             'bmH' => '1) ブックマークレット（最速）', 'mode' => 'モード',
             'optDeut' => '第二色覚異常（緑なし）', 'optProt' => '第一色覚異常（赤なし）', 'optTrit' => '第三色覚異常（青なし）', 'optAchro' => '全色盲（色なし）', 'optContrast' => 'ハイコントラスト',
             'dragP' => 'ブックマークバーへドラッグし、任意のページでクリックすると表示が切り替わります：',
             'pasteLabel' => 'ブックマーク URL として貼る：', 'usH' => '2) Userscript（各サイトに自動ボタン）',
             'usP' => 'Tampermonkey / Violentmonkey に導入：', 'usInstall' => 'Userscript「Color-Blind &amp; Contrast Viewer」を導入',
             'showSrc' => 'ソースを見る', 'howH' => 'シミュレーションの計算法',
             'howP' => '公開されている二色視マトリクス（Machado et al. 2009）を線形 RGB 上の SVG <code>feColorMatrix</code> で適用 — <a href="/color-blindness/">パレットチェッカー</a>や<a href="/safe-analogous/">安全類似色生成器</a>と同じ客観的数学です。決定論的推測なし。'],
    'cn' => ['title' => '色觉模拟器 — 书签脚本与 Userscript（浏览辅助）',
             'desc' => '在任意网站模拟红绿、蓝黄或无色视觉、或拉高对比度的书签脚本与 Tampermonkey 脚本——是帮你「看清」的辅助，不是号称「修好网站」的无障碍浮层。来自 Analogous Colors。',
             'h1' => '色觉模拟器（书签脚本 & Userscript）',
             'lead' => '以红绿色盲、蓝黄色盲或全色盲的视角查看任何网站，或增强对比——全部在你的浏览器内运行。',
             'scope' => '<strong>诚实定位：这是浏览辅助，不是无障碍浮层挂件。</strong>它只改变你在自己浏览器里看到的内容；不会为其他访客“修复”网站，也不能让任何网站达标。监管方已指出贴片式浮层并非真正解决之道——我们认同，也不假装。用它检验并改进你自己的配色。',
             'bmH' => '1) 书签脚本（最快）', 'mode' => '模式',
             'optDeut' => '绿色盲（无绿）', 'optProt' => '红色盲（无红）', 'optTrit' => '蓝色盲（无蓝）', 'optAchro' => '全色盲（无色）', 'optContrast' => '高对比',
             'dragP' => '拖到书签栏，之后在任意页面点击即可切换模拟：',
             'pasteLabel' => '或直接粘贴为书签 URL：', 'usH' => '2) Userscript（每个网站自动挂按钮）',
             'usP' => '在 Tampermonkey/Violentmonkey 中安装：', 'usInstall' => '安装「Color-Blind &amp; Contrast Viewer」脚本',
             'showSrc' => '查看源码', 'howH' => '模拟如何计算',
             'howP' => '页面以公开发表的二色视矩阵（Machado et al. 2009）经线性 RGB 的 SVG <code>feColorMatrix</code> 变换——与我们的<a href="/color-blindness/">色板检查器</a>、<a href="/safe-analogous/">安全类似色生成器</a>同一套客观数学，确定可复算。'],
    'tw' => ['title' => '色覺模擬器 — 書籤腳本與 Userscript（瀏覽輔助）',
             'desc' => '在任意網站模擬紅綠、藍黃或無色視覺、或拉高對比的書籤腳本與 Tampermonkey 腳本——是幫你「看清」的輔助，不是號稱「修好網站」的無障礙浮層。來自 Analogous Colors。',
             'h1' => '色覺模擬器（書籤腳本 & Userscript）',
             'lead' => '以紅綠色盲、藍黃色盲或全色盲的視角檢視任何網站，或增強對比——全部在你的瀏覽器內執行。',
             'scope' => '<strong>誠實定位：這是瀏覽輔助，不是無障礙浮層掛件。</strong>它只改變你在自己瀏覽器裡看到的內容；不會為其他訪客「修復」網站，也不能讓任何網站達標。監管方已指出貼片式浮層並非真正解決之道——我們認同，也不假裝。用它檢驗並改進你自己的配色。',
             'bmH' => '1) 書籤腳本（最快）', 'mode' => '模式',
             'optDeut' => '綠色盲（無綠）', 'optProt' => '紅色盲（無紅）', 'optTrit' => '藍色盲（無藍）', 'optAchro' => '全色盲（無色）', 'optContrast' => '高對比',
             'dragP' => '拖到書籤欄，之後在任意頁面點擊即可切換模擬：',
             'pasteLabel' => '或直接貼上為書籤 URL：', 'usH' => '2) Userscript（每個網站自動掛按鈕）',
             'usP' => '在 Tampermonkey/Violentmonkey 中安裝：', 'usInstall' => '安裝「Color-Blind &amp; Contrast Viewer」腳本',
             'showSrc' => '檢視原始碼', 'howH' => '模擬如何計算',
             'howP' => '頁面以公開發表的二色視矩陣（Machado et al. 2009）經線性 RGB 的 SVG <code>feColorMatrix</code> 變換——與我們的<a href="/color-blindness/">色板檢查器</a>、<a href="/safe-analogous/">安全類似色產生器</a>同一套客觀數學，確定可複算。'],
    'id' => ['title' => 'Penampil Buta Warna — Bookmarklet & Userscript (alat bantu lihat)',
             'desc' => 'Bookmarklet dan userscript Tampermonkey yang mensimulasikan protanopia, deuteranopia, tritanopia, dan akromatopsia di SITUS APA PUN, atau menaikkan kontras — alat bantu untuk melihat, bukan overlay yang mengklaim memperbaiki situs. Oleh Analogous Colors.',
             'h1' => 'Penampil Buta Warna (Bookmarklet &amp; Userscript)',
             'lead' => 'Lihat situs mana pun sebagaimana orang dengan penglihatan merah-hijau, biru-kuning, atau tanpa warna — atau naikkan kontrasnya. Sepenuhnya berjalan di peramban Anda.',
             'scope' => '<strong>Kawasan yang jujur: ini alat bantu lihat, bukan overlay aksesibilitas.</strong> Ia mengubah apa yang <em>Anda</em> lihat di peramban <em>Anda</em>; ia <strong>tidak</strong> „memperbaiki“ situs bagi pengunjung lain dan tidak membuat situs mana pun patuh. Regulator menyebut overlay tempelan bukan perbaikan nyata — kami sepakat, dan tidak berpaling. Pakai untuk memeriksa serta memperbaiki pilihan warna Anda sendiri.',
             'bmH' => '1) Bookmarklet (paling cepat)', 'mode' => 'Mode',
             'optDeut' => 'Deuteranopia (tanpa hijau)', 'optProt' => 'Protanopia (tanpa merah)', 'optTrit' => 'Tritanopia (tanpa biru)', 'optAchro' => 'Akromatopsia (tanpa warna)', 'optContrast' => 'Kontras tinggi',
             'dragP' => 'Seret ke bilah markah, lalu klik di halaman mana pun untuk menoggle simulasi:',
             'pasteLabel' => 'Atau tempel sebagai URL markah:', 'usH' => '2) Userscript (tombol otomatis di setiap situs)',
             'usP' => 'Pasang di Tampermonkey/Violentmonkey:', 'usInstall' => 'Pasang userscript „Color-Blind &amp; Contrast Viewer“',
             'showSrc' => 'Lihat sumber', 'howH' => 'Bagaimana simulasi dihitung',
             'howP' => 'Halaman ditransformasi dengan matriks dikromatik publik (Machado et al. 2009) via <code>feColorMatrix</code> SVG dalam RGB linear — matematika objektif yang sama dipakai <a href="/color-blindness/">pemeriksa palet</a> dan <a href="/safe-analogous/">pembuat analog aman</a> kami. Deterministik, bukan tebak.'],
];

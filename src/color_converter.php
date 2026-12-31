<?php
declare(strict_types=1);
/**
 * /color-converter/ —— OKLCH 一等公民的颜色转换器。
 * HEX/RGB/HSL/HSV/CMYK/OKLCH 双向，可编辑 OKLCH 反算 HEX、逐值复制。纯客户端计算，无 Worker。
 * 2026 “无 OKLCH = 不完整”，而 ColorHexa/Coolors/W3Schools 普遍没 OKLCH —— 抢这个空窗。
 */
require_once __DIR__ . '/render.php';

function ccld(array $d): string
{
    return '<script type="application/ld+json">' . json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}

function renderColorConverter(string $lang = 'en', string $origin = ''): string
{
    $origin = $origin !== '' ? rtrim($origin, '/') : SITE_ORIGIN;
    $url = $origin . '/color-converter/';
    // 词表骨架（料包未到前仅 en；新语言=加一行）
    $L = isset(CNVC_I18N[$lang]) ? CNVC_I18N[$lang] : CNVC_I18N['en'];
    $lang = isset(CNVC_I18N[$lang]) ? $lang : 'en';
    $title = $L['title'];
    $desc  = $L['desc'];
    $hreflang = '';
    foreach (array_intersect(BAKE_KEEP, array_keys(CNVC_I18N)) as $hl) {
        $hreflang .= '<link rel="alternate" hreflang="' . h($hl) . '" href="' . h($origin . ($hl === 'en' ? '/' : '/' . $hl . '/') . 'color-converter/') . '">' . "\n";
    }
    $hreflang .= '<link rel="alternate" hreflang="x-default" href="' . h($url) . '">';
    $webapp = ccld(['@context' => 'https://schema.org', '@type' => 'WebApplication', 'name' => 'Color Converter (OKLCH)', 'url' => $url,
        'applicationCategory' => 'DesignApplication', 'operatingSystem' => 'Any', 'browserRequirements' => 'Requires JavaScript',
        'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'], 'description' => $desc,
        'featureList' => ['HEX to RGB/HSL/HSV/CMYK/OKLCH', 'Editable OKLCH to HEX', 'Copy any value']]);
    $faq = ccld(['@context' => 'https://schema.org', '@type' => 'FAQPage','dateModified' => SCHEMA_BUILD_DATE,  'mainEntity' => [
        ['@type' => 'Question', 'name' => 'What is OKLCH?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'OKLCH is a perceptually uniform color space (Lightness, Chroma, Hue) designed so equal numeric steps look equally different to humans. It is supported in modern CSS (color: oklch()) and is better for building ramps and palettes than HSL.']],
        ['@type' => 'Question', 'name' => 'Why convert to OKLCH?', 'acceptedAnswer' => ['@type' => 'Answer', 'text' => 'Unlike HSL, OKLCH lightness matches perceived lightness, so you can create even tonal scales, harmonious palettes, and accessible color systems that hold up across displays.']],
    ]]);

    $body = "\n<style>
.cc2-row{display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin:14px 0}
.cc2-row input[type=text]{font-family:ui-monospace,monospace;width:180px;padding:8px}
.cc2-grid{display:grid;grid-template-columns:110px 1fr auto;gap:8px;align-items:center;margin:6px 0}
.cc2-grid label{font-weight:700}
.cc2-grid code,.cc2-grid input{font-family:ui-monospace,monospace}
.cc2-grid .val{background:#f4f4f5;border:1px solid #ddd;border-radius:6px;padding:8px;min-height:20px}
.cc2-okl{display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin:8px 0}
.cc2-okl input{width:90px;padding:6px;font-family:ui-monospace,monospace}
</style>\n<main id=\"main\" class=\"wrap\">\n"
        . '<h1>' . h($L['h1']) . '</h1>' . "\n"
        . '<p class="lead">' . $L['lead'] . '</p>' . "\n"
        . '<div class="cc2-row"><input type="color" id="cv2-pick" value="#3a86ff" aria-label="' . h($L['picker']) . '"><input type="text" id="cv2-hex" value="#3A86FF" maxlength="7" spellcheck="false"><button class="btn" id="cv2-rand" type="button">' . h($L['random']) . '</button></div>' . "\n"
        . '<div class="cc2-grid"><label>HEX</label><span class="val" id="o-hex"></span><button class="btn" data-copy="#o-hex">' . h($L['copy']) . '</button></div>' . "\n"
        . '<div class="cc2-grid"><label>RGB</label><span class="val" id="o-rgb"></span><button class="btn" data-copy="#o-rgb">' . h($L['copy']) . '</button></div>' . "\n"
        . '<div class="cc2-grid"><label>HSL</label><span class="val" id="o-hsl"></span><button class="btn" data-copy="#o-hsl">' . h($L['copy']) . '</button></div>' . "\n"
        . '<div class="cc2-grid"><label>HSV</label><span class="val" id="o-hsv"></span><button class="btn" data-copy="#o-hsv">' . h($L['copy']) . '</button></div>' . "\n"
        . '<div class="cc2-grid"><label>CMYK</label><span class="val" id="o-cmyk"></span><button class="btn" data-copy="#o-cmyk">' . h($L['copy']) . '</button></div>' . "\n"
        . '<div class="cc2-grid"><label>OKLCH</label><span class="val" id="o-oklch"></span><button class="btn" data-copy="#o-oklch">' . h($L['copy']) . '</button></div>' . "\n"
        . '<h2>' . h($L['editH2']) . '</h2>' . "\n"
        . '<div class="cc2-okl">L <input type="number" id="e-L" step="0.01" min="0" max="1"> C <input type="number" id="e-C" step="0.01" min="0" max="0.5"> H <input type="number" id="e-H" step="1" min="0" max="360"> deg <button class="btn" id="e-apply" type="button">' . h($L['apply']) . '</button></div>' . "\n"
        . '<p id="cv2-css" style="font-family:ui-monospace,monospace;color:var(--muted)"></p>'
        . "\n<script src=\"/assets/colorvision.js?v=" . ASSET_VERSION . "\"></script>"
        . "\n<script src=\"/assets/sa11y.js?v=" . ASSET_VERSION . "\"></script>"
        . "\n<script src=\"/assets/colorconv.js?v=" . ASSET_VERSION . "\"></script>"
        . "\n<script>\n" . CC2_JS . "\n</script>\n</main>\n";

    $o  = htmlHead($lang, $title, $desc, $url, $hreflang, $webapp . $faq);
    $o .= '<body data-slug="color-converter">' . "\n" . siteHeader($lang, 'color-converter/') . $body
        . '</body>' . "\n" . siteFooter($lang) . "\n</html>\n";
    return $o;
}

const CC2_JS = <<<'JS'
(function(){
function G(i){return document.getElementById(i);}
function setv(id,v){G(id).textContent=v;}
function fromHex(hex){var o=ColorConv.all(hex);if(!o)return null;return o;}
function show(o){if(!o)return;setv('o-hex',o.hex);setv('o-rgb','rgb('+o.rgb.join(', ') + ')');setv('o-hsl','hsl('+o.hsl[0]+', '+o.hsl[1]+'%, '+o.hsl[2]+'%)');setv('o-hsv','hsv('+o.hsv[0]+', '+o.hsv[1]+'%, '+o.hsv[2]+'%)');setv('o-cmyk','cmyk('+o.cmyk.join('%, ')+'%)');setv('o-oklch','oklch('+o.oklch[0]+' '+o.oklch[1]+' '+o.oklch[2]+')');G('e-L').value=o.oklch[0];G('e-C').value=o.oklch[1];G('e-H').value=o.oklch[2];
 G('cv2-css').textContent='CSS: color: '+o.hex+';  /* or */  color: oklch('+o.oklch[0]+' '+o.oklch[1]+' '+o.oklch[2]+');';}
function upd(hex){var o=fromHex(hex);if(!o)return;G('cv2-hex').value=o.hex;try{G('cv2-pick').value=o.hex.toLowerCase();}catch(e){}show(o);}
G('cv2-pick').addEventListener('input',function(){upd(this.value.toUpperCase());});
G('cv2-hex').addEventListener('input',function(){var h=this.value.trim();if(/^#?[0-9a-fA-F]{6}$/.test(h))upd(h.replace('#',''));});
G('cv2-rand').addEventListener('click',function(){upd('#'+Math.floor(Math.random()*0xffffff).toString(16).padStart(6,'0').toUpperCase());});
G('e-apply').addEventListener('click',function(){var L=parseFloat(G('e-L').value),C=parseFloat(G('e-C').value),H=parseFloat(G('e-H').value);if(isNaN(L)||isNaN(C)||isNaN(H))return;upd(Sa11y.oklch2hex(L,C,H));});
document.addEventListener('click',function(e){var b=e.target.closest('[data-copy]');if(b){var t=document.querySelector(b.getAttribute('data-copy'));if(t){var txt=t.textContent;try{navigator.clipboard?navigator.clipboard.writeText(txt):(function(){var a=document.createElement('textarea');a.value=txt;document.body.appendChild(a);a.select();document.execCommand('copy');document.body.removeChild(a);})();}catch(_){}}}});
upd('#3A86FF');
})();
JS;

const CNVC_I18N = [
    'en' => ['title' => 'Color Converter with OKLCH — HEX, RGB, HSL, HSV, CMYK, OKLCH',
             'desc'  => 'Convert any color across HEX, RGB, HSL, HSV, CMYK and OKLCH/OKLab — edit OKLCH and get HEX back. Perceptual OKLCH first-class, free, no signup, computed in your browser.',
             'h1' => 'Color Converter', 'lead' => 'Paste a HEX or pick a color — get HEX, RGB, HSL, HSV, CMYK and <strong>OKLCH</strong>, and edit OKLCH to get HEX back. Runs in your browser.',
             'picker' => 'Color picker', 'random' => 'Random', 'copy' => 'Copy', 'apply' => 'Apply', 'editH2' => 'Edit OKLCH → HEX'],
    'de' => ['title' => 'Farbkonverter mit OKLCH — HEX, RGB, HSL, HSV, CMYK, OKLCH',
             'desc'  => 'Jede Farbe zwischen HEX, RGB, HSL, HSV, CMYK und OKLCH/OKLab umrechnen — OKLCH bearbeiten, HEX zurückholen. Wahrnehmungs-OKLCH gleichberechtigt, kostenlos, ohne Konto, im Browser gerechnet.',
             'h1' => 'Farbkonverter', 'lead' => 'HEX einfügen oder Farbe wählen – HEX, RGB, HSL, HSV, CMYK und <strong>OKLCH</strong> erscheinen sofort; OKLCH lässt sich bearbeiten und zurück in HEX rechnen. Läuft im Browser.',
             'picker' => 'Farbwähler', 'random' => 'Zufall', 'copy' => 'Kopieren', 'apply' => 'Anwenden', 'editH2' => 'OKLCH bearbeiten → HEX'],
    'es' => ['title' => 'Conversor de color con OKLCH — HEX, RGB, HSL, HSV, CMYK, OKLCH',
             'desc'  => 'Convierte cualquier color entre HEX, RGB, HSL, HSV, CMYK y OKLCH/OKLab — edita OKLCH y recupera HEX. OKLCH perceptual de primera clase, gratis, sin registro, calculado en tu navegador.',
             'h1' => 'Conversor de color', 'lead' => 'Pega un HEX o elige un color — obtén HEX, RGB, HSL, HSV, CMYK y <strong>OKLCH</strong>, y edita OKLCH para volver a HEX. Todo en tu navegador.',
             'picker' => 'Selector de color', 'random' => 'Aleatorio', 'copy' => 'Copiar', 'apply' => 'Aplicar', 'editH2' => 'Editar OKLCH → HEX'],
    'fr' => ['title' => 'Convertisseur de couleurs avec OKLCH — HEX, RGB, HSL, HSV, CMYK, OKLCH',
             'desc'  => 'Convertissez n’importe quelle couleur entre HEX, RGB, HSL, HSV, CMYK et OKLCH/OKLab — éditez l’OKLCH et retrouvez le HEX. OKLCH perceptif de premier plan, gratuit, sans compte, calculé dans le navigateur.',
             'h1' => 'Convertisseur de couleurs', 'lead' => 'Collez un HEX ou choisissez une couleur — HEX, RGB, HSL, HSV, CMYK et <strong>OKLCH</strong> s’affichent, et l’OKLCH se réédite pour retrouver le HEX. Tout dans le navigateur.',
             'picker' => 'Sélecteur de couleur', 'random' => 'Aléatoire', 'copy' => 'Copier', 'apply' => 'Appliquer', 'editH2' => 'Éditer OKLCH → HEX'],
    'pt' => ['title' => 'Conversor de cores com OKLCH — HEX, RGB, HSL, HSV, CMYK, OKLCH',
             'desc'  => 'Converta qualquer cor entre HEX, RGB, HSL, HSV, CMYK e OKLCH/OKLab — edite o OKLCH e recupere o HEX. OKLCH perceptual de primeira classe, grátis, sem cadastro, calculado no navegador.',
             'h1' => 'Conversor de cores', 'lead' => 'Cole um HEX ou escolha uma cor — obtenha HEX, RGB, HSL, HSV, CMYK e <strong>OKLCH</strong>, e edite o OKLCH para voltar ao HEX. Tudo no navegador.',
             'picker' => 'Seletor de cor', 'random' => 'Aleatório', 'copy' => 'Copiar', 'apply' => 'Aplicar', 'editH2' => 'Editar OKLCH → HEX'],
    'ru' => ['title' => 'Конвертер цветов с OKLCH — HEX, RGB, HSL, HSV, CMYK, OKLCH',
             'desc'  => 'Пересчитывайте любой цвет между HEX, RGB, HSL, HSV, CMYK и OKLCH/OKLab — правьте OKLCH и получайте HEX обратно. Перцептивный OKLCH первого класса, бесплатно, без регистрации, всё в браузере.',
             'h1' => 'Конвертер цветов', 'lead' => 'Вставьте HEX или выберите цвет — получите HEX, RGB, HSL, HSV, CMYK и <strong>OKLCH</strong>; правьте OKLCH, чтобы вернуть HEX. Всё считается в браузере.',
             'picker' => 'Выбор цвета', 'random' => 'Случайно', 'copy' => 'Копировать', 'apply' => 'Применить', 'editH2' => 'Правка OKLCH → HEX'],
    'it' => ['title' => 'Convertitore di colori con OKLCH — HEX, RGB, HSL, HSV, CMYK, OKLCH',
             'desc'  => 'Converti qualsiasi colore tra HEX, RGB, HSL, HSV, CMYK e OKLCH/OKLab — modifica OKLCH e riottieni HEX. OKLCH percettivo di prima classe, gratis, senza registrazione, calcolato nel browser.',
             'h1' => 'Convertitore di colori', 'lead' => 'Incolla un HEX o scegli un colore — ottieni HEX, RGB, HSL, HSV, CMYK e <strong>OKLCH</strong>, e modifica OKLCH per riottenere HEX. Tutto nel browser.',
             'picker' => 'Selettore colore', 'random' => 'Casuale', 'copy' => 'Copia', 'apply' => 'Applica', 'editH2' => 'Modifica OKLCH → HEX'],
    'jp' => ['title' => 'OKLCH 対応カラーコンバーター — HEX / RGB / HSL / HSV / CMYK / OKLCH',
             'desc'  => 'HEX、RGB、HSL、HSV、CMYK、OKLCH/OKLab を双方向に変換。OKLCH を編集して HEX に戻せます。知覚均一な OKLCH を一等級にサポート。無料・登録不要・ブラウザ内で計算。',
             'h1' => 'カラーコンバーター', 'lead' => 'HEX を貼り付けるか色を選ぶと、HEX・RGB・HSL・HSV・CMYK・<strong>OKLCH</strong> が勢ぞろい。OKLCH を編集して HEX に戻すこともできます。すべてブラウザ内で動作。',
             'picker' => 'カラーピッカー', 'random' => 'ランダム', 'copy' => 'コピー', 'apply' => '適用', 'editH2' => 'OKLCH 編集 → HEX'],
    'kr' => ['title' => 'OKLCH 색 변환기 — HEX, RGB, HSL, HSV, CMYK, OKLCH',
             'desc'  => 'HEX, RGB, HSL, HSV, CMYK, OKLCH/OKLab 사이를 자유롭게 변환 — OKLCH를 편집해 HEX로 돌아오세요. 지각 균등 OKLCH 1급 지원, 무료, 가입 없음, 브라우저에서 계산.',
             'h1' => '색 변환기', 'lead' => 'HEX를 붙이거나 색을 고르면 HEX·RGB·HSL·HSV·CMYK·<strong>OKLCH</strong>가 한꺼번에 나옵니다. OKLCH를 편집해 HEX로 되돌릴 수도 있어요. 모두 브라우저에서 동작합니다.',
             'picker' => '색 고르기', 'random' => '무작위', 'copy' => '복사', 'apply' => '적용', 'editH2' => 'OKLCH 편집 → HEX'],
    'cn' => ['title' => '带 OKLCH 的颜色转换器 — HEX、RGB、HSL、HSV、CMYK、OKLCH',
             'desc'  => '在 HEX、RGB、HSL、HSV、CMYK 与 OKLCH/OKLab 之间任意转换——编辑 OKLCH 再拿回 HEX。感知均匀的 OKLCH 一等公民，免费、无需注册、在浏览器内计算。',
             'h1' => '颜色转换器', 'lead' => '粘贴 HEX 或挑选一个颜色——立即得到 HEX、RGB、HSL、HSV、CMYK 与 <strong>OKLCH</strong>，还能编辑 OKLCH 反算回 HEX。全程在浏览器里运行。',
             'picker' => '颜色选择器', 'random' => '随机', 'copy' => '复制', 'apply' => '应用', 'editH2' => '编辑 OKLCH → HEX'],
    'tw' => ['title' => '帶 OKLCH 的顏色轉換器 — HEX、RGB、HSL、HSV、CMYK、OKLCH',
             'desc'  => '在 HEX、RGB、HSL、HSV、CMYK 與 OKLCH/OKLab 之間任意轉換——編輯 OKLCH 再拿回 HEX。感知均勻的 OKLCH 一等公民，免費、免註冊、在瀏覽器內計算。',
             'h1' => '顏色轉換器', 'lead' => '貼上 HEX 或挑選一個顏色——立即得到 HEX、RGB、HSL、HSV、CMYK 與 <strong>OKLCH</strong>，還能編輯 OKLCH 反算回 HEX。全程在瀏覽器裡執行。',
             'picker' => '顏色選擇器', 'random' => '隨機', 'copy' => '複製', 'apply' => '套用', 'editH2' => '編輯 OKLCH → HEX'],
    'id' => ['title' => 'Konversi Warna dengan OKLCH — HEX, RGB, HSL, HSV, CMYK, OKLCH',
             'desc'  => 'Konversi warna apa pun antara HEX, RGB, HSL, HSV, CMYK, dan OKLCH/OKLab — sunting OKLCH dan dapatkan HEX kembali. OKLCH perseptual kelas satu, gratis, tanpa daftar, dihitung di peramban.',
             'h1' => 'Konversi Warna', 'lead' => 'Tempel HEX atau pilih warna — dapatkan HEX, RGB, HSL, HSV, CMYK, dan <strong>OKLCH</strong>, lalu sunting OKLCH untuk kembali ke HEX. Semuanya berjalan di peramban.',
             'picker' => 'Pemilih warna', 'random' => 'Acak', 'copy' => 'Salin', 'apply' => 'Terapkan', 'editH2' => 'Sunting OKLCH → HEX'],
];

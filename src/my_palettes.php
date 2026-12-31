<?php
declare(strict_types=1);
/**
 * /my-palettes/ —— 浏览器本地色板盒（localStorage-only：无账号、无服务器存储、无跟踪）。
 * 页内列表由 JS 从本地键渲染；服务端输出外壳与说明。noindex（客户端内容，不做收录面）。
 */
require_once __DIR__ . '/render.php';

function renderMyPalettes(string $origin = '', string $lang = 'en'): string
{
    $origin = $origin !== '' ? rtrim($origin, '/') : SITE_ORIGIN;
    $L = isset(MP_I18N[$lang]) ? MP_I18N[$lang] : MP_I18N['en'];
    $lang = isset(MP_I18N[$lang]) ? $lang : 'en';
    $url = $origin . '/my-palettes/';
    $title = $L['title'];
    $desc = $L['desc'];
    $body = "\n<style>
.mp-item{border:1px solid #e2e2e2;border-radius:10px;padding:10px 12px;margin:0 0 10px;display:flex;gap:12px;align-items:center;flex-wrap:wrap}
.mp-strip{display:flex;flex:1;min-width:180px;height:34px;border-radius:8px;overflow:hidden}.mp-strip span{flex:1}
.mp-name{font-weight:700;font-size:.9rem}.mp-date{color:#777;font-size:.8rem}
.mp-empty{background:#f6f6f8;border-radius:10px;padding:18px;color:#555}
</style>\n<main id=\"main\" class=\"wrap\">\n" . share_noscript($lang)
        . '<h1>' . h($L['h1']) . '</h1>'
        . '<p class="lead">' . $L['lead'] . '</p>'
        . '<div id="mp-list"><div class="mp-empty">Loading…</div></div>'
        . '<p><button class="btn" id="mp-export" type="button">' . h($L['btnJson']) . '</button> '
        . '<button class="btn" id="mp-export-css" type="button">' . h($L['btnCss']) . '</button> '
        . '<button class="btn" id="mp-export-csv" type="button">' . h($L['btnCsv']) . '</button> '
        . '<button class="btn" id="mp-export-ase" type="button">' . h($L['btnAse']) . '</button> '
        . '<a class="btn" href="' . h('/analogous/') . '">' . h($L['genLink']) . '</a> '
        . '<a class="btn" href="' . h('/accessibility-checker/') . '">' . h($L['auditLink']) . '</a></p>'
        . '<script src="/assets/keep.js?v=' . ASSET_VERSION . '"></script>'
        . "<script>\n(function(){\n"
        . "function esc(s){return (s+'').replace(/[&<>\"']/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','\"':'&quot;',\"'\":'&#39;'}[c];});}\n"
        . "function render(){var list=Keep.load();var el=document.getElementById('mp-list');\n"
        . " if(!list.length){el.innerHTML='<div class=\"mp-empty\">'+esc(Keep.t().none)+'</div>';return;}\n"
        . " el.innerHTML=list.map(function(p,i){var safe=p.hexes.filter(function(h){return /^#[0-9a-f]{6}$/i.test(h);});var strip=safe.map(function(h){return '<span style=\"background:'+esc(h)+'\" title=\"'+esc(h)+'\"></span>';}).join('');\n"
        . "  var share=location.origin+'/accessibility-checker/#p='+safe.map(function(h){return h.replace('#','');}).join(',');\n"
        . "  var okFrom=['/analogous/','/contrast/','/safe-analogous/','/color-blindness/','/accessibility-checker/','/my-palettes/'];var from=(p.from&&okFrom.some(function(x){return p.from.indexOf(x)>=0;}))?'<a class=\"btn\" href=\"'+esc(p.from)+'\">Back to tool</a> ':'';\n"
        . "  return '<div class=\"mp-item\"><div style=\"flex:1;min-width:220px\"><div class=\"mp-name\">'+esc(p.name||'palette')+' <span class=\"mp-date\">'+new Date(p.ts).toLocaleDateString()+'</span></div><div class=\"mp-strip\">'+strip+'</div></div>'\n"
        . "    +'<button class=\"btn\" data-copycss=\"'+i+'\">Copy CSS</button>'\n"
        . "    +from\n"
        . "    +'<a class=\"btn\" href=\"'+share+'\">Audit &amp; share</a>'\n"
        . "    +'<button class=\"btn\" data-del=\"'+i+'\">Remove</button></div>';}).join('');}\n"
        . "function safeHexes(p){return (p.hexes||[]).filter(function(h){return /^#[0-9a-f]{6}$/i.test(h);}).map(function(h){return h.toUpperCase();});}\n"
        . "function cssFor(p){return p.hexes.filter(function(h){return /^#[0-9a-f]{6}$/i.test(h);}).map(function(h,i){return '  --c'+(i+1)+': '+h+';';}).join('\\n');}\n"
        . "function copyText(s,done){if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(s).then(done,function(){});}else{var t=document.createElement('textarea');t.value=s;document.body.appendChild(t);t.select();try{document.execCommand('copy');}catch(e){}document.body.removeChild(t);done();}}\n"
        . "document.getElementById('mp-list').addEventListener('click',function(e){var b=e.target.closest('[data-del]');if(b){Keep.remove(parseInt(b.getAttribute('data-del'),10));render();return;}var c=e.target.closest('[data-copycss]');if(c){var p=Keep.load()[parseInt(c.getAttribute('data-copycss'),10)];if(!p)return;copyText(':root{\\n'+cssFor(p)+'\\n}',function(){c.textContent='Copied \\u2713';setTimeout(function(){c.textContent='Copy CSS';},1200);});}});\n"
        . "document.getElementById('mp-export-csv').addEventListener('click',function(){var list=Keep.load();var q=function(s){return '\"'+String(s).replace(/\"/g,'\"\"')+'\"';};var rows=['# Analogous Colors - https://www.analogouscolors.com/ (CC BY 4.0)','name,hexes'].concat(list.map(function(p){return q(p.name||'palette')+','+q(safeHexes(p).join(' '));}));var blob=new Blob([rows.join('\\r\\n')+'\\r\\n'],{type:'text/csv;charset=utf-8'});var u=URL.createObjectURL(blob);var a=document.createElement('a');a.href=u;a.download='analogouscolors-palettes.csv';a.click();URL.revokeObjectURL(u);});\n"
        . "document.getElementById('mp-export-css').addEventListener('click',function(){var list=Keep.load();var body='/* Analogous Colors - https://www.analogouscolors.com/ */\\n\\n'+list.map(function(p){return '/* '+p.name+' */\\n:root{\\n'+cssFor(p)+'\\n}';}).join('\\n\\n');var blob=new Blob([body||':root{}'],{type:'text/css'});var u=URL.createObjectURL(blob);var a=document.createElement('a');a.href=u;a.download='analogouscolors-palettes.css';a.click();URL.revokeObjectURL(u);});\n"
        . "document.getElementById('mp-export').addEventListener('click',function(){var blob=new Blob([JSON.stringify({source:'https://www.analogouscolors.com/',tool:'https://www.analogouscolors.com/my-palettes/',palettes:Keep.load()},null,2)],{type:'application/json'});var u=URL.createObjectURL(blob);var a=document.createElement('a');a.href=u;a.download='analogouscolors-palettes.json';a.click();URL.revokeObjectURL(u);});\n"
        . "(function(){var b=document.getElementById('mp-export-ase');if(!b)return;function wU16(v){var d=new Uint8Array([v&255,(v>>8)&255]);return [d[1],d[0]];}function f32(v){var ab=new ArrayBuffer(4),dv=new DataView(ab);dv.setFloat32(0,v,true);var u=new Uint8Array(ab);return [u[0],u[1],u[2],u[3]];}b.addEventListener('click',function(){var list=Keep.load(),enc=[];[65,83,69,70].forEach(function(x){enc.push(x);});enc=enc.concat(wU16(1),wU16(list.length));function h2r(h){h=(h||'').replace('#','');if(h.length===3){h=h.split('').map(function(c){return c+c}).join('');}return [parseInt(h.slice(0,2),16)||0,parseInt(h.slice(2,4),16)||0,parseInt(h.slice(4,6),16)||0];}list.forEach(function(p){var nm=String(p.name||'palette');var nb=[];for(var k=0;k<nm.length;k++){nb.push(nm.charCodeAt(k)&255);}enc=enc.concat(wU16(nm.length),nb,wU16(0));var hx=safeHexes(p)[0]||'000000';var rgb=h2r(hx);enc=enc.concat(f32(rgb[0]/255),f32(rgb[1]/255),f32(rgb[2]/255),f32(1));enc=enc.concat(wU16(0),wU16(0),wU16(0));});var blob=new Blob([new Uint8Array(enc)],{type:'application/octet-stream'});var u=URL.createObjectURL(blob);var a=document.createElement('a');a.href=u;a.download='analogouscolors.ase';a.click();URL.revokeObjectURL(u);});})();\n"
        . "if(Keep.t)document.querySelectorAll('[data-keep]').length;render();})();\n</script>\n</main>\n";
    $hreflang = '';
    foreach (array_intersect(BAKE_KEEP, array_keys(MP_I18N)) as $hl) {
        $hreflang .= '<link rel="alternate" hreflang="' . h(HTML_LANG[$hl]) . '" href="' . h($origin . ($hl === 'en' ? '/' : '/' . $hl . '/') . 'my-palettes/') . '">' . "\n";
    }
    $hreflang .= '<link rel="alternate" hreflang="x-default" href="' . h($url) . '">';
    $o  = htmlHead($lang, $title, $desc, $url, $hreflang, '', '', true, true);
    $o .= '<body data-slug="my-palettes" data-lang="' . h($lang) . '">' . "\n" . siteHeader($lang, '') . $body . '</body>' . "\n" . siteFooter($lang) . "\n</html>\n";
    return $o;
}

const MP_I18N = [
    'en' => ['title' => 'My Saved Palettes (this browser only)',
        'desc' => 'Palettes you saved with the “Save palette” button, stored only in this browser (localStorage). Nothing is uploaded; clearing site data deletes them.',
        'h1' => 'My saved palettes',
        'lead' => 'Everything on this page lives <strong>in this browser only</strong> — saved by the “Save palette” button on our tools. No account, no upload; clearing site data removes it. (Storage key: <code>ac_palettes_v1</code>, max 50, deduplicated.)',
        'btnJson' => 'Download all as JSON', 'btnCss' => 'Download all as CSS variables', 'btnCsv' => 'Download all as CSV', 'btnAse' => 'Download all as ASE',
        'genLink' => 'Palette generator', 'auditLink' => 'Audit a palette'],
    'de' => ['title' => 'Meine gespeicherten Paletten (nur in diesem Browser)',
        'desc' => 'Paletten, die du mit dem Button „Palette speichern“ abgelegt hast — nur in diesem Browser (localStorage). Nichts wird hochgeladen; Website-Daten löschen entfernt sie.',
        'h1' => 'Meine gespeicherten Paletten',
        'lead' => 'Alles auf dieser Seite lebt <strong>nur in diesem Browser</strong> — gespeichert über „Palette speichern" in unseren Tools. Kein Konto, kein Upload; löscht man die Websitedaten, sind sie weg. (Speicher­schlüssel: <code>ac_palettes_v1</code>, max. 50, dedupliziert.)',
        'btnJson' => 'Alle als JSON laden', 'btnCss' => 'Alle als CSS-Variablen laden', 'btnCsv' => 'Alle als CSV laden', 'btnAse' => 'Alle als ASE laden',
        'genLink' => 'Paletten-Generator', 'auditLink' => 'Palette prüfen'],
    'es' => ['title' => 'Mis paletas guardadas (solo este navegador)',
        'desc' => 'Las paletas que guardaste con el botón «Guardar paleta» viven solo en este navegador (localStorage). No se sube nada; borrar los datos del sitio las elimina.',
        'h1' => 'Mis paletas guardadas',
        'lead' => 'Todo lo de esta página vive <strong>solo en este navegador</strong> — guardado con el botón «Guardar paleta» de nuestras herramientas. Sin cuenta ni subida; si borras los datos del sitio, se va. (Clave de almacenamiento: <code>ac_palettes_v1</code>, máximo 50, deduplicadas.)',
        'btnJson' => 'Descargar todo en JSON', 'btnCss' => 'Descargar todo en variables CSS', 'btnCsv' => 'Descargar todo en CSV', 'btnAse' => 'Descargar todo en ASE',
        'genLink' => 'Generador de paletas', 'auditLink' => 'Auditar una paleta'],
    'fr' => ['title' => 'Mes palettes enregistrées (ce navigateur uniquement)',
        'desc' => 'Les palettes enregistrées via le bouton « Enregistrer la palette » restent dans ce seul navigateur (localStorage). Rien n’est envoyé ; effacer les données du site les supprime.',
        'h1' => 'Mes palettes enregistrées',
        'lead' => 'Tout ce qui figure ici vit <strong>dans ce seul navigateur</strong> — enregistré par le bouton « Enregistrer la palette » de nos outils. Sans compte ni envoi ; vider les données du site efface tout. (Clé de stockage : <code>ac_palettes_v1</code>, max 50, dédupliquées.)',
        'btnJson' => 'Tout télécharger en JSON', 'btnCss' => 'Tout télécharger en variables CSS', 'btnCsv' => 'Tout télécharger en CSV', 'btnAse' => 'Tout télécharger en ASE',
        'genLink' => 'Générateur de palette', 'auditLink' => 'Auditer une palette'],
    'pt' => ['title' => 'Minhas paletas salvas (só neste navegador)',
        'desc' => 'As paletas guardadas pelo botão „Salvar paleta" ficam só neste navegador (localStorage). Nada é enviado; limpar os dados do site as apaga.',
        'h1' => 'Minhas paletas salvas',
        'lead' => 'Tudo nesta página vive <strong>só neste navegador</strong> — salvo pelo botão „Salvar paleta" das nossas ferramentas. Sem conta nem upload; limpar os dados do site remove tudo. (Chave de armazenamento: <code>ac_palettes_v1</code>, máx. 50, deduplicadas.)',
        'btnJson' => 'Baixar tudo em JSON', 'btnCss' => 'Baixar tudo em variáveis CSS', 'btnCsv' => 'Baixar tudo em CSV', 'btnAse' => 'Baixar tudo em ASE',
        'genLink' => 'Gerador de paletas', 'auditLink' => 'Auditar uma paleta'],
    'ru' => ['title' => 'Мои сохранённые палитры (только в этом браузере)',
        'desc' => 'Палитры, сохранённые кнопкой „Сохранить палитру", лежат только в этом браузере (localStorage). Ничего не загружается; очистка данных сайта их удаляет.',
        'h1' => 'Мои сохранённые палитры',
        'lead' => 'Всё на этой странице живёт <strong>только в этом браузере</strong> — сохранено кнопкой „Сохранить палитру" в наших инструментах. Без аккаунта и загрузки; очистка данных сайта стирает их. (Ключ хранения: <code>ac_palettes_v1</code>, максимум 50, дедупликация.)',
        'btnJson' => 'Скачать всё в JSON', 'btnCss' => 'Скачать всё в CSS-переменных', 'btnCsv' => 'Скачать всё в CSV', 'btnAse' => 'Скачать всё в ASE',
        'genLink' => 'Генератор палитр', 'auditLink' => 'Аудит палитры'],
    'it' => ['title' => 'Le mie palette salvate (solo in questo browser)',
        'desc' => 'Le palette salvate col pulsante „Salva palette" restano solo in questo browser (localStorage). Nulla viene caricato; cancellare i dati del sito le elimina.',
        'h1' => 'Le mie palette salvate',
        'lead' => 'Tutto ciò che vedi qui vive <strong>solo in questo browser</strong> — salvato dal pulsante „Salva palette" dei nostri strumenti. Niente account, niente upload; cancellando i dati del sito sparisce tutto. (Chiave di archiviazione: <code>ac_palettes_v1</code>, max 50, deduplicate.)',
        'btnJson' => 'Scarica tutto in JSON', 'btnCss' => 'Scarica tutto in variabili CSS', 'btnCsv' => 'Scarica tutto in CSV', 'btnAse' => 'Scarica tutto in ASE',
        'genLink' => 'Generatore di palette', 'auditLink' => 'Audit di una palette'],
    'kr' => ['title' => '내 색 팔레트 (이 브라우저에만 저장)',
        'desc' => '“팔레트 저장” 버튼으로 담은 팔레트는 이 브라우저(localStorage)에만 있습니다. 업로드 없음, 사이트 데이터 삭제 시 사라져요.',
        'h1' => '내 저장된 팔레트',
        'lead' => '이 페이지의 모든 것은 <strong>이 브라우저에만</strong> 존재합니다 — 도구들의 “팔레트 저장” 버튼으로 저장돼요. 계정도 업로드도 없고, 사이트 데이터를 지우면 함께 사라집니다. (저장 키: <code>ac_palettes_v1</code>, 최대 50개, 중복 제거.)',
        'btnJson' => '전체 JSON 내려받기', 'btnCss' => '전체 CSS 변수로 내려받기', 'btnCsv' => '전체 CSV 내려받기', 'btnAse' => '전체 ASE 내려받기',
        'genLink' => '팔레트 생성기', 'auditLink' => '팔레트 감사하기'],
    'jp' => ['title' => '保存したパレット（このブラウザ内のみ）',
        'desc' => '「パレットを保存」ボタンで残したパレットはこのブラウザ（localStorage）のみに置かれます。アップロードなし、サイトデータの削除で消えます。',
        'h1' => '保存済みのパレット',
        'lead' => 'このページの内容はすべて<strong>このブラウザの中だけ</strong>に存在します — 各ツールの「パレットを保存」で記録したもの。アカウントもアップロードもなし、サイトデータを消せば無くなります。（保存キー：<code>ac_palettes_v1</code>、最大50件、重複除去済み。）',
        'btnJson' => '全件 JSON 出力', 'btnCss' => '全件 CSS 変数で出力', 'btnCsv' => '全件 CSV 出力', 'btnAse' => '全件 ASE 出力',
        'genLink' => 'パレット生成器', 'auditLink' => 'パレット監査'],
    'cn' => ['title' => '我的已存色板（仅存本浏览器）',
        'desc' => '用「保存色板」按钮存下的色板只保存在此浏览器（localStorage）。不上传；清除站点数据即删除。',
        'h1' => '我的已存色板',
        'lead' => '本页所有内容<strong>只存在于此浏览器</strong>——由各工具的「保存色板」按钮写入。无账号、无上传；清除站点数据即清空。（存储键：<code>ac_palettes_v1</code>，上限 50 组，自动去重。）',
        'btnJson' => '全部导出 JSON', 'btnCss' => '全部导出 CSS 变量', 'btnCsv' => '全部导出 CSV', 'btnAse' => '全部导出 ASE',
        'genLink' => '色板生成器', 'auditLink' => '色板审计'],
    'tw' => ['title' => '我的已存色板（僅存本瀏覽器）',
        'desc' => '用「儲存色板」按鈕存下的色板只儲在此瀏覽器（localStorage）。不上傳；清除網站資料即刪除。',
        'h1' => '我的已存色板',
        'lead' => '本頁所有內容<strong>只存在於此瀏覽器</strong>——由各工具的「儲存色板」按鈕寫入。無帳號、無上傳；清除網站資料即清空。（儲存鍵：<code>ac_palettes_v1</code>，上限 50 組，自動去重。）',
        'btnJson' => '全部匯出 JSON', 'btnCss' => '全部匯出 CSS 變數', 'btnCsv' => '全部匯出 CSV', 'btnAse' => '全部匯出 ASE',
        'genLink' => '色板產生器', 'auditLink' => '色板稽核'],
    'id' => ['title' => 'Palet Tersimpan Saya (hanya di peramban ini)',
        'desc' => 'Palet yang Anda simpan lewat tombol „Simpan palet" tersimpan hanya di peramban ini (localStorage). Tak ada unggahan; menghapus data situs menghapusnya.',
        'h1' => 'Palet saya yang tersimpan',
        'lead' => 'Semua di halaman ini hidup <strong>hanya di peramban ini</strong> — disimpan tombol „Simpan palet" di alat-alat kami. Tanpa akun, tanpa unggah; bersihkan data situs dan semuanya hilang. (Kunci penyimpanan: <code>ac_palettes_v1</code>, maks 50, terdeduplikasi.)',
        'btnJson' => 'Unduh semua sebagai JSON', 'btnCss' => 'Unduh semua sebagai variabel CSS', 'btnCsv' => 'Unduh semua sebagai CSV', 'btnAse' => 'Unduh semua sebagai ASE',
        'genLink' => 'Pembuat palet', 'auditLink' => 'Audit sebuah palet'],
];

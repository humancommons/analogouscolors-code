<?php
declare(strict_types=1);
/**
 * /color-names/ —— 输入任意 HEX，看它在 24 种语言里叫什么（A15·打 Encycolorpedia 付费墙）。
 * 数据＝database/color_names.tsv（meodai/color-names MIT ＋ 本站 742/24 语补录），
 * 页内按 C10 件口径注明：meodai 部分 MIT 署名，本站聚合库再分发按 CC BY 4.0 引用条款。
 * 纯客户端近邻检索（OKLab ΔE），无注册无墙；仅英文 MVP（沿 name-finder 先例）。
 */
require_once __DIR__ . '/render.php';

/** 数据装配（页面与端点共用唯一入口）：hex => [lang => [[name, srcCode, statusFlag], ...]] */
function cnpBuildData(): array
{
    $srcCode = static function (string $s): string {
        return match (true) { str_starts_with($s, 'W3C') => 'W', $s === 'legacy' => 'L', $s === 'meodai' => 'M', str_contains($s, 'class') => 'C', default => '?' };
    };
    $data = [];
    $rows = file(dirname(__DIR__) . '/database/color_names.tsv', FILE_IGNORE_NEW_LINES);
    array_shift($rows);
    foreach ($rows as $ln) {
        $c = array_map('trim', explode("\t", $ln));
        if (($c[0] ?? '') === '' || !preg_match('/^[0-9a-f]{6}$/i', $c[0])) continue;
        $data[strtolower($c[0])][$c[1]][] = [$c[2], $srcCode($c[4]), $c[6] === 'ok' ? '' : $c[6]];
    }
    return $data;
}

function renderColorNamesPage(string $lang = 'en', string $origin = ''): string
{
    $origin = $origin !== '' ? rtrim($origin, '/') : SITE_ORIGIN;
    if ($lang !== 'en') {
        $r = renderCnpLocal($lang, $origin);
        if ($r !== '') { return $r; }
    }
    $url = $origin . '/color-names/';
    $title = 'Color Names in 24 Languages — Look Up Any HEX';
    $desc = 'Paste any HEX and see what that color is called in up to 24 languages — from W3C CSS names to Chinese classics and community color lists. Every row shows its source and verification status. Free, no signup, runs in your browser.';

    $nHex = count(cnpBuildData());

    $faqs = [
        ['Where do these names come from?', 'Three families: official W3C/CSS4 color names, the open meodai/color-names collection (MIT), and Chinese traditional-color names curated here from public-domain classics. Each row on the page shows its source code and whether it is verified.'],
        ['Can I reuse this list on my site?', 'Yes. The meodai rows stay under MIT attribution; our curated additions are CC BY 4.0 — keep the attribution block visible on the page you copy from, and cite the source.'],
        ['Why are some names marked semantic_pending or needsReview?', 'Because we are honest: a name can be real yet its exact color range disputed. Those rows stay flagged until re-verified against their cited source.'],
    ];
    $faqJson = ['@context' => 'https://schema.org', '@type' => 'FAQPage','dateModified' => SCHEMA_BUILD_DATE, 
        'mainEntity' => array_map(static fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faqs)];
    $appJson = ['@context' => 'https://schema.org', '@type' => 'WebApplication', 'name' => 'Color Names in 24 Languages', 'url' => $url,
        'applicationCategory' => 'DesignApplication', 'operatingSystem' => 'Any',
        'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'], 'description' => $desc];
    $crumb = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $origin . '/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Color Names', 'item' => $url]]];
    $ld = '<script type="application/ld+json">' . json_encode($appJson, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n"
        . '<script type="application/ld+json">' . json_encode($faqJson, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n"
        . '<script type="application/ld+json">' . json_encode($crumb, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";

    $o = htmlHead($lang, $title, $desc, $url, hubAltBlock($lang, 'color-names/'), $ld); // Q58-④B：en 面反宣 locale（簇单源）
    $o .= '<body data-slug="color-names-page" data-lang="' . h($lang) . '">' . "\n" . siteHeader($lang, '');
    $o .= '<style>' . CNP_CSS . '</style>' . "\n";
    $o .= '<main id="main" class="wrap">' . "\n" . share_noscript($lang)
        . '<h1>Color Names in 24 Languages</h1>' . "\n"
        . '<p class="lead">Paste any HEX. Get back what that color is called — in English, German, Spanish, French, Portuguese, Russian, Italian, Korean, Japanese, Chinese (simplified and traditional), Arabic, Hindi and more — each name tagged with its source and verification status. '
        . "<strong>{$nHex}</strong> reference colors, free, no account, nothing uploaded.</p>"
        . '<div class="cnp-tool">'
        . '<div class="cnp-input"><label for="cnp-pick">HEX</label>'
        . '<input type="color" id="cnp-pick" value="#7a5cff" aria-label="Color picker">'
        . '<input type="text" id="cnp-hex" value="#7A5CFF" maxlength="7" spellcheck="false" aria-label="Hex value">'
        . '<button type="button" id="cnp-rand">Random</button></div>'
        . '<div id="cnp-out" class="cnp-out" aria-live="polite"></div>'
        . '<noscript><p>With JavaScript off, here is <code>#FF0000</code>: red (EN, W3C) · rojo (ES) · rot (DE) · rouge (FR) · vermelho (PT) · красный (RU) · rosso (IT) · 빨간색 (KO) · 赤 (JA) · 红色 (ZH-Hans) · 紅色 (ZH-Hant) · أحمر (AR) · लाल (HI). Full interactive list needs JS.</p></noscript>'
        . '<p class="cnp-src"><strong>Sources &amp; license:</strong> W3C CSS4 color keywords; <a href="https://github.com/meodai/color-names" rel="noopener">meodai/color-names</a> (MIT, © David Aerne et al.); Chinese traditional-color names curated from public-domain classics. Our curated layer is released under <a href="https://creativecommons.org/licenses/by/4.0/" rel="noopener">CC BY 4.0</a> — copy freely with attribution; the dataset endpoint at <a href="/data/">/data/</a> is the machine-readable source of truth.</p>'
        . '</div>' . "\n";
    foreach ($faqs as $f) {
        $o .= '<h2>' . h($f[0]) . '</h2><p>' . h($f[1]) . '</p>' . "\n";
    }
    $o .= '<p><a class="btn" href="/color-name-finder/">Find a Color →</a> <a class="btn" href="/">← Home</a></p>' . "\n"
        . "</main>\n"
        . CNP_JS
        . siteFooter($lang) . "\n</html>\n";
    return $o;
}

const CNP_CSS = <<<'CSS'
<style>
.cnp-tool{margin:18px 0}
.cnp-input{display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-bottom:12px}
.cnp-input input[type=text]{font-family:ui-monospace,monospace;padding:8px 10px;border:1px solid #cbd5e1;border-radius:8px;width:110px;text-transform:uppercase}
.cnp-input button{padding:8px 14px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;cursor:pointer;font:inherit}
.cnp-out{border:1px solid #e2e8f0;border-radius:12px;overflow:hidden}
.cnp-head{display:flex;align-items:center;gap:12px;padding:12px 16px;background:#f8fafc}
.cnp-dot{width:42px;height:42px;border-radius:10px;border:1px solid #0002;flex:none}
.cnp-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:1px;background:#e2e8f0}
.cnp-card{background:#fff;padding:10px 14px}
.cnp-card .lg{font-size:.76rem;color:#64748b;text-transform:uppercase;letter-spacing:.04em}
.cnp-card .nm{font-weight:600;font-size:1.02rem;margin:2px 0}
.cnp-card .meta{font-size:.78rem;color:#64748b}
.cnp-flag{color:#a04b00}
.cnp-none{padding:14px 16px;color:#475569}
.cnp-src{font-size:.9rem;color:#475569;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:10px 14px}
@media(max-width:680px){.cnp-grid{grid-template-columns:1fr 1fr}.cnp-card{padding:8px 10px}}
</style>
CSS;

const CNP_JS = <<<'JS'
<script>
(function(){
var LGS=['en','de','es','fr','pt','ru','it','id','jp','kr','cn','tw','ar','hi','vi','th','tr','pl','nl','uk','cs','fa','bn','ms'];
var LN={en:'English',de:'German',es:'Spanish',fr:'French',pt:'Portuguese',ru:'Russian',it:'Italian',id:'Indonesian',jp:'Japanese',kr:'Korean',cn:'Chinese (Hans)',tw:'Chinese (Hant)',ar:'Arabic',hi:'Hindi',vi:'Vietnamese',th:'Thai',tr:'Turkish',pl:'Polish',nl:'Dutch',uk:'Ukrainian',cs:'Czech',fa:'Persian',bn:'Bengali',ms:'Malay'};
var SRC={W:'W3C CSS4',M:'meodai',L:'legacy',C:'classic',
'?':'other'};
function hex2rgb(h){h=(h||'').replace('#','').trim();if(h.length===3)h=h.split('').map(function(c){return c+c;}).join('');if(!/^[0-9a-fA-F]{6}$/.test(h))return null;var n=parseInt(h,16);return[(n>>16)&255,(n>>8)&255,n&255];}
function s2l(c){c/=255;return c<=0.04045?c/12.92:Math.pow((c+0.055)/1.055,2.4);}
function rgb2oklab(r,g,b){var R=s2l(r),G=s2l(g),B=s2l(b);
 var l=0.4122214708*R+0.5363325363*G+0.0514459929*B,m=0.2119034982*R+0.6806995451*G+0.1073969566*B,s=0.0883024619*R+0.2817188376*G+0.6299787005*B;
 var l_=Math.cbrt(l),m_=Math.cbrt(m),s_=Math.cbrt(s);
 return[0.2104542553*l_+0.7936177850*m_-0.0040720468*s_,1.9779984951*l_-2.4285922050*m_+0.4505937099*s_,0.0259040371*l_+0.7827717662*m_-0.8086757660*s_];}
var LABS=null;
function labs(){if(LABS)return LABS;LABS=Object.keys(CNP_DATA).map(function(hx){var rgb=hex2rgb(hx);var q=rgb2oklab(rgb[0],rgb[1],rgb[2]);return[hx,q];});return LABS;}
function cnpLch(hexv){var c=hex2rgb(hexv);if(!c)return '';var o=rgb2oklab(c[0],c[1],c[2]);
 return 'oklch('+o[0].toFixed(3)+' '+Math.sqrt(o[1]*o[1]+o[2]*o[2]).toFixed(3)+' '+(((Math.atan2(o[2],o[1])*180/Math.PI)%360+360)%360).toFixed(1)+'deg)';}
function nearest(hexv){var rgb=hex2rgb(hexv);if(!rgb)return null;var q=rgb2oklab(rgb[0],rgb[1],rgb[2]);var best=null,bd=1e9;labs().forEach(function(x){var d=Math.pow(x[1][0]-q[0],2)+Math.pow(x[1][1]-q[1],2)+Math.pow(x[1][2]-q[2],2);if(d<bd){bd=d;best=x[0];}});return{hex:best,de:Math.sqrt(bd)};}
function esc(s){return(s+'').replace(/[&<>"]/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c];});}
function render(hexv){var rgb=hex2rgb(hexv);var box=document.getElementById('cnp-out');if(!rgb)return;
 var nr=nearest(hexv);if(!nr)return;var langs=CNP_DATA[nr.hex];
 var head='<div class="cnp-head"><span class="cnp-dot" style="background:#'+hexv.replace('#','').toLowerCase()+'"></span><div><b>#'+esc(hexv.replace('#','').toUpperCase())+'</b><code class="cnp-lch"> '+cnpLch(hexv)+'</code>'
  +(nr.hex===hexv.replace('#','').toLowerCase()?'':' <span class="cnp-flag">nearest reference: #'+nr.hex.toUpperCase()+' (ΔE '+nr.de.toFixed(3)+')</span>')+'</div></div>';
 var cards='';
 LGS.forEach(function(l){var arr=langs[l];if(!arr)return;
  arr.forEach(function(row){cards+='<div class="cnp-card"><div class="lg">'+esc(LN[l]||l)+'</div><div class="nm">'+esc(row[0])+'</div><div class="meta">'+esc(SRC[row[1]]||row[1])+(row[2]?' · <span class="cnp-flag">'+esc(row[2])+'</span>':'')+'</div></div>';});});
 box.innerHTML=head+'<div class="cnp-grid">'+(cards||'<div class="cnp-none">No names recorded yet for this color.</div>')+'</div>';}
function setFrom(v){var h=(v||'').replace('#','').trim();if(/^[0-9a-fA-F]{3}$/.test(h))h=h.split('').map(function(c){return c+c;}).join('');if(/^[0-9a-fA-F]{6}$/.test(h)){document.getElementById('cnp-hex').value='#'+h.toUpperCase();document.getElementById('cnp-pick').value='#'+h.toLowerCase();render(h);}}
document.getElementById('cnp-pick').addEventListener('input',function(e){setFrom(e.target.value);});
document.getElementById('cnp-hex').addEventListener('input',function(e){var v=e.target.value.trim();if(/^#?[0-9a-fA-F]{6}$/.test(v))setFrom(v);});
document.getElementById('cnp-rand').addEventListener('click',function(){setFrom('#'+Math.floor(Math.random()*0xffffff).toString(16).padStart(6,'0'));});
var hp=(location.hash||'').match(/p=([0-9a-fA-F]{6})/);
function boot(){setFrom(hp?'#'+hp[1]:'#7A5CFF');}
if(typeof CNP_DATA==='undefined'){fetch('/data/color-names.json').then(function(r){return r.ok?r.json():Promise.reject();}).then(function(j){CNP_DATA=j;boot();}).catch(function(){document.getElementById('cnp-out').innerHTML='<div class="cnp-none">Data file failed to load — reload once; the list lives at /data/color-names.json.</div>';});}else{boot();}
})();
</script>
JS;

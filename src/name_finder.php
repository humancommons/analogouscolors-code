<?php
declare(strict_types=1);
/**
 * /color-name-finder/ —— 输入任意 HEX，返回最接近的权威色名 + ΔE-OKLab 相似度 + 多语名。
 * 纯客户端、无注册无墙（直接对打 Coolors 订阅民怨）。数据来自 store()（已清洗，
 * needsReview 标注机翻/未核，不当权威）。真实算出的近邻 = 事实，AI 编不错。
 * 仅英文 MVP（先英文做完），其它语言待数据清洗后接入。
 */
require_once __DIR__ . '/render.php';
require_once __DIR__ . '/dataset.php'; // nameIndex()

function nq(string $name, string $answer): array
{
    return ['@type' => 'Question', 'name' => $name, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer]];
}
function nld(array $data): string
{
    return '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}

// R3 详情页重做（总管驳回单①·四件套① T5＋④英语厚度实证）：美国用户搜索心智＝先打"名字"；
// en 历史存量近零→本页补"名→色"反向搜索＋常用英文色名浏览面（静态渲染在页＝无 JS 也可见可扫）。12 语整件。
const NF_NAMEH = [
    'en' => ['h' => 'Search by name', 'ph' => 'Type a color name — sage, navy, coral…', 'pop' => 'Popular color names', 'none' => 'no match — try fewer letters'],
    'de' => ['h' => 'Nach Namen suchen', 'ph' => 'Farbnamen eingeben – z. B. sage, navy, coral', 'pop' => 'Beliebte Farbnamen', 'none' => 'kein Treffer – weniger Buchstaben versuchen'],
    'es' => ['h' => 'Buscar por nombre', 'ph' => 'Escribe un nombre: sage, navy, coral…', 'pop' => 'Nombres populares', 'none' => 'sin coincidencia: prueba con menos letras'],
    'fr' => ['h' => 'Rechercher par nom', 'ph' => 'Tapez un nom : sage, navy, coral…', 'pop' => 'Noms populaires', 'none' => 'aucun résultat — essayez plus court'],
    'pt' => ['h' => 'Buscar por nome', 'ph' => 'Digite um nome: sage, navy, coral…', 'pop' => 'Nomes populares', 'none' => 'sem resultado — tente menos letras'],
    'ru' => ['h' => 'Поиск по названию', 'ph' => 'Введите название: sage, navy, coral…', 'pop' => 'Популярные названия', 'none' => 'нет совпадений — попробуйте короче'],
    'it' => ['h' => 'Cerca per nome', 'ph' => 'Digita un nome: sage, navy, coral…', 'pop' => 'Nomi popolari', 'none' => 'nessun risultato — prova con meno lettere'],
    'jp' => ['h' => '名前で検索', 'ph' => '色名を入力（sage、navy など）', 'pop' => 'よく使う色名', 'none' => '該当なし — もっと短くお試しください'],
    'cn' => ['h' => '按名称搜索', 'ph' => '输入颜色名——比如 sage、navy', 'pop' => '常用色名', 'none' => '无匹配——试试更短的词'],
    'tw' => ['h' => '依名稱搜尋', 'ph' => '輸入顏色名——例如 sage、navy', 'pop' => '常用色名', 'none' => '無匹配——試試更短的詞'],
    'kr' => ['h' => '이름으로 검색', 'ph' => '색 이름 입력 — sage, navy 등', 'pop' => '인기 색 이름', 'none' => '일치 없음 — 더 짧게 시도'],
    'id' => ['h' => 'Cari berdasarkan nama', 'ph' => 'Ketik nama warna — sage, navy…', 'pop' => 'Nama warna populer', 'none' => 'tidak cocok — coba kata lebih pendek'],
];
// 热门名候选＝en 在册名优先（渲染时对 store 校验，缺名自动跳过——数据层零脑补）
const NF_POP_CANDS = ['crimson','coral','salmon','peach','gold','olive','teal','navy','indigo','violet','lavender','magenta','rose','mint','ivory','sky blue','burnt umber','terracotta'];

function renderNameFinder(string $lang = 'en', string $origin = ''): string
{
    $origin = $origin !== '' ? rtrim($origin, '/') : SITE_ORIGIN;
    $s = store();
    $rows = [];
    // 12-22 段一重交（总管活体扫打回案①）：NF_DATA 数据岛按 locale 出数——
    // 非 cn/tw 面剥 c/j/k 字段（en 面只带 n；jp/kr 同理不带他语 CJK），零 CJK 由数据层保证而非仅显示层
    $keepCJK = in_array($lang, ['cn', 'tw'], true);
    $keepJp = in_array($lang, ['cn', 'tw', 'jp'], true);
    $keepKr = in_array($lang, ['cn', 'tw'], true); // k＝谚文非 CJK，但 kr 名只准中文面展示（口径统一）
    foreach ($s['colors'] as $c) {
        $hex = (string) $c['hex'];
        $en = $s['local'][$hex]['en'] ?? '';
        if ($en === '') { continue; }
        $meta = nameIndex()[$hex]['en'][$en] ?? ['needsReview' => true];
        $rev = !empty($meta['needsReview']) ? 1 : 0;
        $cn = $keepCJK ? ($s['local'][$hex]['cn'] ?? '') : '';
        $jp = $keepJp ? ($s['local'][$hex]['jp'] ?? '') : '';
        $kr = $keepKr ? ($s['local'][$hex]['kr'] ?? '') : '';
        $esc = static fn($x) => str_replace(['\\', '"'], ['\\\\', '\"'], $x);
        $rows[] = '{h:"' . $hex . '",n:"' . $esc($en) . '"'
            . ($cn !== '' ? ',c:"' . $esc($cn) . '"' : '')
            . ($jp !== '' ? ',j:"' . $esc($jp) . '"' : '')
            . ($kr !== '' ? ',k:"' . $esc($kr) . '"' : '')
            . ',r:' . $rev . '}';
    }
    $data = '[' . implode(',', $rows) . ']';

    // 词表骨架（料包未到前仅 en；新语言=加一行）
    $L = isset(NF_I18N[$lang]) ? NF_I18N[$lang] : NF_I18N['en'];
    $lang = isset(NF_I18N[$lang]) ? $lang : 'en';
    $NH = NF_NAMEH[$lang] ?? NF_NAMEH['en'];
    // 热门色名 chips：候选×store 现扫校验（有 en 名才有锚可跳），无名候选静默跳过＝零脑补
    $chipSeen = []; $chips = '';
    foreach ($s['colors'] as $cc) {
        $chx = strtolower((string) $cc['hex']);
        $cen = (string) ($s['local'][$chx]['en'] ?? '');
        if ($cen === '' || in_array($cen, $chipSeen, true) || !in_array($cen, NF_POP_CANDS, true)) { continue; }
        $chipSeen[] = $cen;
        $chips .= '<button type="button" class="nf-chip" data-h="' . h($chx) . '"><span class="dot" style="background:#' . h($chx) . '"></span>' . h($cen) . '</button> ';
    }
    $title = $L['title'];
    $desc  = $L['desc'];
    $hreflang = '';
    foreach (array_intersect(BAKE_KEEP, array_keys(NF_I18N)) as $hlg) {
        $hreflang .= '<link rel="alternate" hreflang="' . h(HTML_LANG[$hlg]) . '" href="' . h($origin . ($hlg === 'en' ? '/' : '/' . $hlg . '/') . 'color-name-finder/') . '">' . "\n";
    }
    $hreflang .= '<link rel="alternate" hreflang="x-default" href="' . h($origin . '/color-name-finder/') . '">';
    $selfUrl = $origin . ($lang === 'en' ? '/color-name-finder/' : '/' . $lang . '/color-name-finder/');
    $webapp = nld([
        '@context' => 'https://schema.org', '@type' => 'WebApplication',
        'name' => $L['h1'], 'url' => $selfUrl,
        'applicationCategory' => 'DesignApplication', 'operatingSystem' => 'Any',
        'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
        'description' => $desc,
        'featureList' => ['HEX to color name', 'OKLab similarity score', 'multilingual color names', 'no signup'],
    ]);
    $faq = nld([
        '@context' => 'https://schema.org', '@type' => 'FAQPage','dateModified' => SCHEMA_BUILD_DATE,  'mainEntity' => [
            nq($L['faq'][0][0], $L['faq'][0][1]),
            nq($L['faq'][1][0], $L['faq'][1][1]),
        ],
    ]);

    $body = NF_CSS . "\n<main id=\"main\" class=\"wrap\">\n"
        . '<h1>' . h($L['h1']) . '</h1>' . "\n"
        . '<p class="lead">' . $L['lead'] . '</p>' . "\n"
        . '<div class="nf-tool">'
        .   '<div class="nf-input"><input type="color" id="nf-pick" value="#ff5733" aria-label="' . h($L['picker']) . '">'
        .   '<input type="text" id="nf-hex" value="#FF5733" maxlength="7" spellcheck="false" aria-label="' . h($L['hexlabel']) . '">'
        .   '<button class="btn" id="nf-rand" type="button">' . h($L['random']) . '</button></div>'
        .   '<div id="nf-result" class="nf-result"></div>'
        . '</div>' . "\n"
        . '<div class="nf-namesec"><h2>' . h($NH['h']) . '</h2>'
        .   '<div class="nf-namebox"><input type="search" id="nf-name" autocomplete="off" placeholder="' . h($NH['ph']) . '" aria-label="' . h($NH['h']) . '"><span id="nf-nres" class="nf-nres"></span></div>'
        .   '<p class="nf-popwrap" id="nf-popwrap"><span class="nf-poph">' . h($NH['pop']) . ':</span>' . $chips . '</p>'
        . '</div>' . "\n"
        . '<h2>' . h($L['howH']) . '</h2>'
        . '<p>' . $L['howP'] . '</p>'
        . '<h2>' . h($L['faqH']) . '</h2>'
        . '<div class="nf-faq"><h3>' . h($L['faq'][0][0]) . '</h3><p>' . h($L['faq'][0][1]) . '</p>'
        . '<h3>' . h($L['faq'][1][0]) . '</h3><p>' . h($L['faq'][1][1]) . '</p></div>'
        . '<p class="nf-alt">' . $L['alt'] . '</p>'
        . "\n<script>var NF_DATA=" . $data . ";var NF_L=" . json_encode($L['js'], JSON_UNESCAPED_UNICODE) . ";var NF_NAME=" . json_encode($NH, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ";</script>\n"
        . NF_CORE
        . "\n</main>\n";

    $o  = htmlHead($lang, $title, $desc, $selfUrl, $hreflang, $webapp . $faq);
    $o .= '<body data-slug="color-name-finder">' . "\n" . siteHeader($lang, 'color-name-finder/') . $body
        . '</body>' . "\n" . siteFooter($lang) . "\n</html>\n";
    return $o;
}

const NF_CSS = <<<'CSS'
<style>
.nf-input{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.nf-input input[type=text]{font-family:ui-monospace,Menlo,Consolas,monospace;text-transform:uppercase;width:110px;padding:8px}
.nf-input input[type=color]{width:56px;height:40px;border:0;background:none;padding:0;cursor:pointer}
.nf-result{margin-top:16px}
.nf-top{display:flex;gap:14px;align-items:center;flex-wrap:wrap}
.nf-swatch{min-width:130px;height:96px;border-radius:12px;display:flex;align-items:flex-end;padding:8px;color:#fff;font-weight:700;text-shadow:0 1px 2px rgba(0,0,0,.5)}
.nf-cand{border:1px solid var(--line,#ddd);border-radius:10px;padding:10px 12px;margin:10px 0}
.nf-cand .de{color:var(--muted,#666);font-family:ui-monospace,Menlo,Consolas,monospace}
.nf-cand .rev{font-size:.72rem;background:#fff3cd;color:#7a5b00;border-radius:4px;padding:1px 5px;margin-left:6px}
.nf-alt{font-size:.85rem;color:var(--muted,#555)}
.nf-alt a,.nf-alt code{margin-right:8px}
.nf-btn{margin-top:6px}
.nf-namesec h2{margin:26px 0 8px;font-size:1.15rem}
.nf-namebox{display:flex;gap:10px;align-items:flex-start;flex-wrap:wrap}
.nf-namebox input[type=search]{flex:1;min-width:230px;padding:9px 12px}
.nf-nres{display:flex;gap:8px;flex-wrap:wrap;flex:1;min-height:34px;align-items:center}
.nf-nhit,.nf-chip{display:inline-flex;gap:6px;align-items:center;border:1px solid var(--line,#ddd);border-radius:999px;padding:5px 12px;background:#fff;cursor:pointer;font-size:.86rem;color:inherit}
.nf-nhit:hover,.nf-chip:hover{background:var(--bg2,#f4f5f7)}
.nf-nhit .dot,.nf-chip .dot{width:14px;height:14px;border-radius:4px;border:1px solid rgba(0,0,0,.18);display:inline-block}
.nf-popwrap{display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin:12px 0 0}
.nf-poph{font-weight:650;font-size:.9rem}
.nf-nnone{color:var(--muted,#666);font-size:.88rem}
</style>
CSS;

const NF_CORE = <<<'JS'
<script>
(function(){
/*NF-CORE-START*/
function nfHex2rgb(h){h=(h||'').replace('#','').trim();if(h.length===3)h=h.split('').map(function(c){return c+c;}).join('');if(!/^[0-9a-fA-F]{6}$/.test(h))return null;var n=parseInt(h,16);return[(n>>16)&255,(n>>8)&255,n&255];}
function nfSrgb2lin(c){c/=255;return c<=0.04045?c/12.92:Math.pow((c+0.055)/1.055,2.4);}
function nfRgb2oklab(r,g,b){var R=nfSrgb2lin(r),G=nfSrgb2lin(g),B=nfSrgb2lin(b);
 var l=0.4122214708*R+0.5363325363*G+0.0514459929*B,m=0.2119034982*R+0.6806995451*G+0.1073969566*B,s=0.0883024619*R+0.2817188376*G+0.6299787005*B;
 var l_=Math.cbrt(l),m_=Math.cbrt(m),s_=Math.cbrt(s);
 return[0.2104542553*l_+0.7936177850*m_-0.0040720468*s_,1.9779984951*l_-2.4285922050*m_+0.4505937099*s_,0.0259040371*l_+0.7827717662*m_-0.8086757660*s_];}
var NF_LAB=null;
function nfPrepare(){if(NF_LAB)return NF_LAB;NF_LAB=NF_DATA.map(function(d){var rgb=nfHex2rgb(d.h);var L=nfRgb2oklab(rgb[0],rgb[1],rgb[2]);return {d:d,L:L[0],a:L[1],b:L[2]};});return NF_LAB;}
function nfNearest(hex,n){var rgb=nfHex2rgb(hex);if(!rgb)return[];var L=nfRgb2oklab(rgb[0],rgb[1],rgb[2]);var arr=nfPrepare().map(function(x){var dl=x.L-L[0],da=x.a-L[1],db=x.b-L[2];return{d:x.d,de:Math.sqrt(dl*dl+da*da+db*db)};});arr.sort(function(a,b){return a.de-b.de;});return arr.slice(0,n||4);}
function nfMerge(entriesObj){var base=(typeof NF_DATA!=='undefined'&&NF_DATA)?NF_DATA.slice():[];var add=[];for(var h in entriesObj){if(/^[0-9a-f]{6}$/i.test(h)){add.push({h:h.toLowerCase(),n:String(entriesObj[h]),c:'',j:'',k:'',r:0});}}NF_DATA=base.concat(add);NF_LAB=null;return NF_DATA.length;}
/*NF-CORE-END*/
function nfLch(hexv){var c=nfHex2rgb(hexv);if(!c)return '';var o=nfRgb2oklab(c[0],c[1],c[2]);
 return 'oklch('+o[0].toFixed(3)+' '+Math.sqrt(o[1]*o[1]+o[2]*o[2]).toFixed(3)+' '+(((Math.atan2(o[2],o[1])*180/Math.PI)%360+360)%360).toFixed(1)+'deg)';}
function esc(s){return(s+'').replace(/[&<>"]/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c];});}
function pct(de){return Math.max(0,Math.round((1-de/0.5)*100));}
function nfFg(hx){var c=nfHex2rgb(String(hx).replace('#',''));if(!c)return '#fff';function lin(v){v/=255;return v<=.04045?v/12.92:Math.pow((v+.055)/1.055,2.4);}var L=.2126*lin(c[0])+.7152*lin(c[1])+.0722*lin(c[2]);return L<=0.1791?'#fff':'#101316';}
 function render(hex){var res=nfNearest(hex,4);var box=document.getElementById('nf-result');
 if(!res.length){box.innerHTML='<p>'+NF_L.enter+'</p>';return;}
 var top=res[0];
 var cands=res.map(function(x){return '<div class="nf-cand"><b>'+esc(x.d.n)+'</b> <code>#'+esc(x.d.h.toUpperCase())+'</code> <span class="de">ΔE '+x.de.toFixed(3)+' · '+pct(x.de)+'% '+NF_L.match+'</span>'+(x.d.r?'<span class="rev">'+NF_L.rev+'</span>':'')+'<div class="nf-alt">'+alts(x.d)+'</div></div>';}).join('');
 box.innerHTML='<div class="nf-top"><div class="nf-swatch" style="background:#'+esc(hex.replace('#',''))+';color:'+nfFg(hex)+'">#'+esc(hex.replace('#','').toUpperCase())+' <code class="nf-lch">'+nfLch(hex)+'</code></div><div>'+NF_L.closest+': <b>'+esc(top.d.n)+'</b> — ΔE '+top.de.toFixed(3)+' ('+pct(top.de)+'% '+NF_L.match+')'+(top.de>0.05?' <span class="nf-alt">'+NF_L.approx+'</span>':' <span class="nf-alt">'+NF_L.very+'</span>')+'</div></div><h3>'+NF_L.h3+'</h3>'+cands;
}
function alts(d){var out=[];var l={cn:d.c,jp:d.j,kr:d.k};for(var k in l){if(l[k])out.push('<span>'+k.toUpperCase()+': '+esc(l[k])+'</span> ');}return out.join('');}
function setFrom(v){var h=(v||'').replace('#','').trim();if(/^[0-9a-fA-F]{3}$/.test(h))h=h.split('').map(function(c){return c+c;}).join('');if(/^[0-9a-fA-F]{6}$/.test(h)){document.getElementById('nf-hex').value='#'+h.toUpperCase();try{document.getElementById('nf-pick').value='#'+h.toLowerCase();}catch(e){}render(h);}}
document.getElementById('nf-pick').addEventListener('input',function(e){setFrom(e.target.value);});
document.getElementById('nf-hex').addEventListener('input',function(e){var v=e.target.value.trim();if(/^#?[0-9a-fA-F]{6}$/.test(v))setFrom(v);});
document.getElementById('nf-rand').addEventListener('click',function(){setFrom('#'+Math.floor(Math.random()*0xffffff).toString(16).padStart(6,'0'));});
nfPrepare();setFrom('#FF5733');
if(typeof fetch==='function'){fetch('/assets/colornames.json').then(function(r){return r.ok?r.json():Promise.reject();}).then(function(j){var e=(j&&(j.entries||j))||{};if(Object.keys(e).length){nfMerge(e);var cur=document.getElementById('nf-hex');if(cur&&cur.value)setFrom(cur.value);}}).catch(function(){});}
/* R3 重做（T5）：名→色 反搜＋chips 直达 */
(function(){
 var pw=document.getElementById('nf-popwrap');
 if(pw){pw.addEventListener('click',function(e){var b=e.target.closest&&e.target.closest('button.nf-chip');if(b)setFrom('#'+b.getAttribute('data-h'));});}
 var nb=document.getElementById('nf-name'),nr=document.getElementById('nf-nres');
 if(!nb||!nr)return;
 function nq(){var v=(nb.value||'').trim().toLowerCase();
  if(v.length<2){nr.innerHTML='';return;}
  nfPrepare();var pre=[],sub=[];
  for(var i=0;i<NF_DATA.length;i++){var d=NF_DATA[i];if(!d.n)continue;var n=String(d.n).toLowerCase();
   if(n.indexOf(v)===0){pre.push(d);}else if(n.indexOf(v)>=0&&sub.length<3){sub.push(d);}
   if(pre.length>=6)break;}
  var hits=pre.slice(0,6).concat(sub);
  if(!hits.length){nr.innerHTML='<span class="nf-nnone">'+esc((typeof NF_NAME!=='undefined'&&NF_NAME.none)||'no match')+'</span>';return;}
  nr.innerHTML=hits.map(function(d){return '<button type="button" class="nf-nhit" data-h="'+esc(d.h)+'"><span class="dot" style="background:#'+esc(d.h)+'"></span>'+esc(d.n)+' #'+esc(String(d.h).toUpperCase())+'</button>';}).join('');}
 nb.addEventListener('input',nq);
 nr.addEventListener('click',function(e){var b=e.target.closest&&e.target.closest('.nf-nhit');if(b)setFrom('#'+b.getAttribute('data-h'));});
})();
})();
</script>
JS;

const NF_I18N = [
    // Q31 P3 旧名统一（总管令·nav 与页名同口径）：en 面 Color Name Finder → Find a Color（他语行本族标题非旧英文，不动）
    'en' => ['title' => 'Find a Color — Name Any HEX Color',
             'desc'  => 'Paste any HEX to find its closest named color, with an honest OKLab similarity score, multilingual names, and the nearest color page. Free, no signup, runs in your browser.',
             'h1' => 'Find a Color',
             'lead' => 'Paste any HEX (or pick a color) to get its <strong>nearest named color</strong> with an honest OKLab distance, multilingual names, and a link to that color’s full page. No signup, nothing uploaded.',
             'howH' => 'How it works',
             'howP' => 'Colors have no universal names, so a “name finder” must be honest about closeness. We convert your color and every curated name into <strong>OKLab</strong> (a perceptually uniform space) and report the nearest name plus its ΔE distance. Small ΔE = genuinely close; large ΔE means the match is only approximate. Names marked <em>needsReview</em> are machine-derived and should not be treated as authoritative.',
             'faqH' => 'FAQ',
             'faq' => [['What is the name of a random hex color?', 'No single official name exists for every hex. This tool gives the nearest named color and shows the ΔE so you can judge how close it is.'],
                       ['How accurate is it?', 'Under ΔE ≈ 2 the color is very close; above ≈ 5 the name is only approximate. Authoritative names are CSS/standard or curated; others are labelled needsReview.']],
             'alt' => 'English name library extends to 32k+ curated names from <a href="https://github.com/meodai/color-names" rel="noopener">meodai/color-names</a> (MIT), self-hosted locally — no external API calls.',
             'random' => 'Random', 'picker' => 'Color picker', 'hexlabel' => 'Hex code',
             'js' => ['enter' => 'Enter a 6-digit hex.', 'closest' => 'Closest', 'h3' => 'Nearest named colors', 'approx' => '(approximate)', 'very' => '(very close)', 'match' => 'match', 'rev' => 'needsReview']],
    'cn' => ['title' => '颜色名称查询 — 给任意 HEX 一个真名',
             'desc'  => '粘贴任意 HEX，查最接近的权威色名：OKLab 感知距离、ΔE 数值、多语名、直达该色完整页面。免费、无需注册、全部在浏览器内计算。',
             'h1' => '颜色名称查询',
             'lead' => '粘贴任意 HEX（或选一个颜色），得到它的<strong>最接近色名</strong>——附诚实的 OKLab 距离、多语言名称和该色的完整页面入口。无需注册，不上传任何数据。',
             'howH' => '工作原理',
             'howP' => '颜色没有通用命名，所以「查名工具」必须对接近程度诚实。我们把你的颜色和每条精选色名都变换到 <strong>OKLab</strong>（感知均匀空间），报告最近色名及其 ΔE 距离。ΔE 小＝真的接近；ΔE 大说明只是近似。标注 <em>needsReview</em> 的名称来自机器推导，不能当作权威。',
             'faqH' => '常见问题',
             'faq' => [['随机 HEX 也有名字吗？', '并非每个 HEX 都有唯一官方名。本工具给出最接近的已命名颜色，并显示 ΔE 供你判断接近程度。'],
                       ['有多准？', 'ΔE ≈ 2 以内是非常接近；超过约 5 则名称只是近似。权威名来自 CSS/标准或人工精选，其余标注 needsReview。']],
             'alt' => '英文名库延伸至 32k+ 精选名，源自 <a href="https://github.com/meodai/color-names" rel="noopener">meodai/color-names</a>（MIT），本站本地自托管——无外部 API 调用。',
             'random' => '随机', 'picker' => '颜色选择器', 'hexlabel' => 'HEX 代码',
             'js' => ['enter' => '请输入 6 位 HEX。', 'closest' => '最接近', 'h3' => '最近的已命名颜色', 'approx' => '（近似）', 'very' => '（非常接近）', 'match' => '匹配', 'rev' => '待核验']],
    'de' => ['title' => 'Farbnamen-Finder — benenne jedes HEX',
             'desc'  => 'Füge ein HEX ein und finde den nächstliegenden authoritativen Farbnamen mit ehrlicher OKLab-Ähnlichkeit, mehrsprachigen Namen und der nächsten Farbseite. Kostenlos, ohne Konto, im Browser gerechnet.',
             'h1' => 'Farbnamen-Finder',
             'lead' => 'Füge ein HEX ein (oder wähle eine Farbe) und erhalte ihren <strong>nächstliegenden Farbnamen</strong> — mit ehrlichem OKLab-Abstand, mehrsprachigen Namen und direktem Link zur vollen Farbseite. Kein Konto, nichts wird hochgeladen.',
             'howH' => 'So funktioniert es',
             'howP' => 'Farben haben keine universellen Namen, also muss ein Namensfinder Ehrlichkeit über Nähe zeigen. Wir rechnen deine Farbe und jeden kuratierten Namen in <strong>OKLab</strong> (wahrnehmungsgleichmäßiger Raum) und melden den nächsten Namen samt ΔE-Distanz. Kleines ΔE = echt nah; großes ΔE heißt nur annähernd. Mit <em>needsReview</em> markierte Namen sind maschinell abgeleitet und nicht autoritativ.',
             'faqH' => 'Häufige Fragen',
             'faq' => [['Hat jedes Zufalls-HEX einen Namen?', 'Nicht jedes HEX hat einen einzigen offiziellen Namen. Das Werkzeug nennt den nächstliegenden benannten Farbton und zeigt ΔE, damit du die Nähe selbst beurteilst.'],
                       ['Wie genau?', 'ΔE ≈ 2 ist sehr nah; über ~5 ist der Name nur eine Annäherung. Autoritative Namen stammen aus CSS/Normen oder handverlesenen Quellen, der Rest trägt needsReview.']],
             'alt' => 'Das englische Namensgut reicht bis 32k+ kuratierte Namen aus <a href="https://github.com/meodai/color-names" rel="noopener">meodai/color-names</a> (MIT) — lokal selbst gehostet, kein externer API-Aufruf.',
             'random' => 'Zufall', 'picker' => 'Farbwähler', 'hexlabel' => 'HEX-Code',
             'js' => ['enter' => 'Bitte 6-stelliges HEX eingeben.', 'closest' => 'Nächster', 'h3' => 'Nächstliegende benannte Farbe', 'approx' => '(annähernd)', 'very' => '(sehr nah)', 'match' => 'Treffer', 'rev' => 'Prüfen']],
    'es' => ['title' => 'Buscador de nombres — ponle nombre a cualquier HEX',
             'desc'  => 'Pega un HEX y obtén su nombre de color autoritativo más cercano, con honesta similitud OKLab, nombres multilingües y la página del color. Gratis, sin cuenta, en tu navegador.',
             'h1' => 'Buscador de nombres',
             'lead' => 'Pega un HEX (o elige un color) y recibe su <strong>nombre más cercano</strong> con distancia OKLab honesta, nombres en varios idiomas y enlace a la página completa del color. Sin cuenta, sin subidas.',
             'howH' => 'Cómo funciona',
             'howP' => 'Los colores no tienen nombres universales, así que un buscador debe ser honesto sobre la cercanía. Convertimos tu color y cada nombre curado a <strong>OKLab</strong> (espacio perceptualmente uniforme) y reportamos el nombre más cercano con su ΔE. ΔE pequeño = realmente cerca; ΔE grande solo aproximación. Los nombres marcados <em>needsReview</em> provienen de derivación automática y no son autoritativos.',
             'faqH' => 'Preguntas frecuentes',
             'faq' => [['¿Cada HEX aleatorio tiene nombre?', 'No todo HEX tiene un único nombre oficial. La herramienta da el color nombrado más cercano y muestra ΔE para que juzgues la cercanía.'],
                       ['¿Cuán preciso?', 'ΔE ≈ 2 es muy cercano; por encima de ~5 el nombre solo aproxima. Los nombres autoritativos vienen de CSS/estándar o selección manual; el resto lleva needsReview.']],
             'alt' => 'El acervo inglés se extiende a 32k+ nombres curados desde <a href="https://github.com/meodai/color-names" rel="noopener">meodai/color-names</a> (MIT), autohospedado localmente — sin llamadas a APIs externas.',
             'random' => 'Aleatorio', 'picker' => 'Selector de color', 'hexlabel' => 'Código HEX',
             'js' => ['enter' => 'Introduce un HEX de 6 dígitos.', 'closest' => 'Más cerca', 'h3' => 'Color nombrado más cercano', 'approx' => '(aprox.)', 'very' => '(muy cerca)', 'match' => 'coincidencia', 'rev' => 'por revisar']],
    'fr' => ['title' => 'Trouveur de noms — nommez n’importe quel HEX',
             'desc'  => 'Collez un HEX et trouvez son nom de couleur de référence le plus proche, avec score de similarité OKLab honnête, noms multilingues et la page couleur correspondante. Gratuit, sans compte, calculé dans le navigateur.',
             'h1' => 'Trouveur de noms de couleurs',
             'lead' => 'Collez un HEX (ou choisissez une couleur) et obtenez son <strong>nom le plus proche</strong> avec une distance OKLab honnête, des noms en plusieurs langues et le lien vers la page complète de la couleur. Sans compte, rien n’est envoyé.',
             'howH' => 'Comment ça marche',
             'howP' => 'Les couleurs n’ont pas de noms universels ; un trouveur doit donc être honnête sur la proximité. Nous convertissons votre couleur et chaque nom sélectionné en <strong>OKLab</strong> (espace perceptuellement uniforme) et rapportons le nom le plus proche avec son ΔE. ΔE petit = vraiment proche ; ΔE grand = seulement approché. Les noms marqués <em>needsReview</em> sont dérivés automatiquement et ne font pas autorité.',
             'faqH' => 'Questions fréquentes',
             'faq' => [['Chaque HEX a-t-il un nom ?', 'Tout HEX n’a pas un nom officiel unique. L’outil donne le nommé le plus proche et affiche ΔE pour que vous jugiez la proximité.'],
                       ['Quelle précision ?', 'ΔE ≈ 2 est très proche ; au-delà de ~5 le nom n’approxime. Les noms de référence viennent de CSS/standards ou d’une sélection humaine ; les autres portent needsReview.']],
             'alt' => 'Le corpus anglais s’étend à 32k+ noms sélectionnés issus de <a href="https://github.com/meodai/color-names" rel="noopener">meodai/color-names</a> (MIT), auto-hébergé localement — aucun appel d’API externe.',
             'random' => 'Aléatoire', 'picker' => 'Sélecteur de couleur', 'hexlabel' => 'Code HEX',
             'js' => ['enter' => 'Saisissez un HEX à 6 chiffres.', 'closest' => 'Plus proche', 'h3' => 'Couleur nommée la plus proche', 'approx' => '(approché)', 'very' => '(très proche)', 'match' => 'similarité', 'rev' => 'à vérifier']],
    'pt' => ['title' => 'Buscador de nomes — nomeie qualquer HEX',
             'desc'  => 'Cole um HEX e ache o nome de cor autoritativo mais próximo, com honesta similaridade OKLab, nomes multilíngues e a página da cor. Grátis, sem cadastro, calculado no navegador.',
             'h1' => 'Buscador de nomes',
             'lead' => 'Cole um HEX (ou escolha uma cor) e receba seu <strong>nome mais próximo</strong> com distância OKLab honesta, nomes em vários idiomas e link para a página completa da cor. Sem cadastro, nada é enviado.',
             'howH' => 'Como funciona',
             'howP' => 'Cores não têm nomes universais, então um buscador precisa ser honesto sobre proximidade. Convertemos sua cor e cada nome curado para <strong>OKLab</strong> (espaço uniforme em percepção) e reportamos o nome mais próximo com seu ΔE. ΔE pequeno = realmente perto; ΔE grande é só aproximação. Nomes marcados <em>needsReview</em> são derivados por máquina e não são autoritativos.',
             'faqH' => 'Perguntas frequentes',
             'faq' => [['Todo HEX aleatório tem nome?', 'Nem todo HEX tem um nome oficial único. A ferramenta dá a cor nomeada mais próxima e mostra ΔE para você julgar a proximidade.'],
                       ['Quão preciso?', 'ΔE ≈ 2 é muito perto; acima de ~5 o nome apenas aproxima. Nomes autoritativos vêm de CSS/padrões ou curadoria humana; o resto traz needsReview.']],
             'alt' => 'O acervo inglês se estende a 32k+ nomes curados de <a href="https://github.com/meodai/color-names" rel="noopener">meodai/color-names</a> (MIT), auto-hospedado localmente — sem chamadas de API externas.',
             'random' => 'Aleatório', 'picker' => 'Seletor de cor', 'hexlabel' => 'Código HEX',
             'js' => ['enter' => 'Digite um HEX de 6 dígitos.', 'closest' => 'Mais próximo', 'h3' => 'Cor nomeada mais próxima', 'approx' => '(aproximado)', 'very' => '(bem perto)', 'match' => 'correspondência', 'rev' => 'a revisar']],
    'ru' => ['title' => 'Поиск названия цвета — имя для любого HEX',
             'desc'  => 'Вставьте HEX — получите ближайшее авторитетное название цвета с честной близостью OKLab, мультиязычными именами и страницей цвета. Бесплатно, без регистрации, в браузере.',
             'h1' => 'Поиск названия цвета',
             'lead' => 'Вставьте HEX (или выберите цвет) — получите <strong>ближайшее названный цвет</strong> с честным расстоянием OKLab, именами на разных языках и ссылкой на полную страницу цвета. Без регистрации, ничего не отправляется.',
             'howH' => 'Как это работает',
             'howP' => 'У цветов нет универсальных имён, поэтому поиск обязан честно показывать близость. Мы переводим ваш цвет и каждое отобранное имя в <strong>OKLab</strong> (равномерное восприятие) и сообщаем ближайшее имя с его ΔE. Малый ΔE = действительно близко; большой — лишь приближение. Имена с пометкой <em>needsReview</em> получены машиной и не являются авторитетными.',
             'faqH' => 'Частые вопросы',
             'faq' => [['Есть ли имя у случайного HEX?', 'Не у каждого HEX есть единственное официальное имя. Инструмент даёт ближайший названный цвет и показывает ΔE — близость судите сами.'],
                       ['Насколько точно?', 'ΔE ≈ 2 — очень близко; выше ~5 имя лишь приближённое. Авторитетные имена — из CSS/стандартов или ручной выборки; остальные помечены needsReview.']],
             'alt' => 'Английский фонд простирается до 32k+ отобранных имён из <a href="https://github.com/meodai/color-names" rel="noopener">meodai/color-names</a> (MIT), самохостинг локально — без внешних API-вызовов.',
             'random' => 'Случайно', 'picker' => 'Выбор цвета', 'hexlabel' => 'Код HEX',
             'js' => ['enter' => 'Введите 6-значный HEX.', 'closest' => 'Ближайший', 'h3' => 'Ближайший названный цвет', 'approx' => '(приблизительно)', 'very' => '(очень близко)', 'match' => 'совпадение', 'rev' => 'на проверке']],
    'it' => ['title' => 'Trovanomi — dai un nome a qualsiasi HEX',
             'desc'  => 'Incolla un HEX e trova il nome colore autoritativo più vicino, con onesta somiglianza OKLab, nomi multilingue e la pagina del colore. Gratis, senza registrazione, nel browser.',
             'h1' => 'Trovanomi colore',
             'lead' => 'Incolla un HEX (o scegli un colore) e ottieni il <strong>nome più vicino</strong> con distanza OKLab onesta, nomi in più lingue e link alla pagina completa del colore. Senza registrazione, nulla viene caricato.',
             'howH' => 'Come funziona',
             'howP' => 'I colori non hanno nomi universali, quindi un trovanomi deve essere onesto sulla vicinanza. Convertiamo il tuo colore e ogni nome curato in <strong>OKLab</strong> (spazio uniforme in percezione) e riportiamo il nome più vicino col suo ΔE. ΔE piccolo = davvero vicino; ΔE grande è solo approssimazione. I nomi marcati <em>needsReview</em> sono derivati dalla macchina e non autoritativi.',
             'faqH' => 'Domande frequenti',
             'faq' => [['Ogni HEX casuale ha un nome?', 'Non ogni HEX ha un solo nome ufficiale. Lo strumento dà il colore nominato più vicino e mostra ΔE, così giudichi tu la vicinanza.'],
                       ['Quanto preciso?', 'ΔE ≈ 2 è molto vicino; oltre ~5 il nome approssima soltanto. I nomi autoritativi vengono da CSS/standard o cura manuale; gli altri recano needsReview.']],
             'alt' => 'Il corpus inglese si estende a 32k+ nomi curati da <a href="https://github.com/meodai/color-names" rel="noopener">meodai/color-names</a> (MIT), self-hosted in locale — nessuna chiamata API esterna.',
             'random' => 'Casuale', 'picker' => 'Selettore colore', 'hexlabel' => 'Codice HEX',
             'js' => ['enter' => 'Inserisci un HEX a 6 cifre.', 'closest' => 'Più vicino', 'h3' => 'Colore nominato più vicino', 'approx' => '(approssimato)', 'very' => '(molto vicino)', 'match' => 'riscontro', 'rev' => 'da rivedere']],
    'jp' => ['title' => 'カラーネームファインダー — どんな HEX にも名前を',
             'desc'  => 'HEX を貼り付けると、信頼できる最寄りの色名を素直な OKLab 近さつきで提示。多言語名・その色のページへ直行。無料・登録不要・ブラウザ内で計算。',
             'h1' => 'カラーネームファインダー',
             'lead' => 'HEX を貼る（または色を選ぶ）と<strong>最も近い色名</strong>が得られます — 正直な OKLab 距離、多言語の名称、その色の完全ページ付き。登録なし、送信ゼロ。',
             'howH' => '仕組み',
             'howP' => '色に普遍名はないため、検索ツールは近さに対して誠実でなければなりません。入力色と選定色名をすべて <strong>OKLab</strong>（知覚均一空間）へ変換し、最寄りの色名と ΔE を報告します。ΔE 小＝本当に近い、大＝近似にすぎません。<em>needsReview</em> 表記は機械導出で権威ではありません。',
             'faqH' => 'よくある質問',
             'faq' => [['ランダム HEX にも名前は？', 'すべての HEX に唯一の正式名があるわけではありません。最も近い命名色を示し、ΔE を表示するので近さの判断はあなた次第です。'],
                       ['どのくらい正確？', 'ΔE≈2 なら非常に近く、約 5 を超えると名前近似のみ。権威色名は CSS/規格または手選定由来で、他は needsReview 付き。']],
             'alt' => '英語名庫は <a href="https://github.com/meodai/color-names" rel="noopener">meodai/color-names</a>（MIT）由来の選定 32k+ 名まで拡張、ローカル自ホスト — 外部 API 呼び出しなし。',
             'random' => 'ランダム', 'picker' => 'カラーピッカー', 'hexlabel' => 'HEX コード',
             'js' => ['enter' => '6 桁の HEX を入力してください。', 'closest' => '最寄り', 'h3' => '最も近い命名色', 'approx' => '（近似）', 'very' => '（非常に近い）', 'match' => '一致', 'rev' => '要レビュー']],
    'kr' => ['title' => '색 이름 찾기 — 모든 HEX에 이름을',
             'desc'  => 'HEX를 붙이면 정직한 OKLab 근사도와 함께 가장 가까운 권위 색 이름을 찾고, 다국어 이름과 색 페이지로 바로 갑니다. 무료, 가입 없음, 브라우저 계산.',
             'h1' => '색 이름 찾기',
             'lead' => 'HEX를 붙이거나 색을 고르면 <strong>가장 가까운 색 이름</strong>을 얻습니다 — 정직한 OKLab 거리, 여러 언어 이름, 색 전체 페이지 링크까지. 가입 없음, 전송 없음.',
             'howH' => '작동 방식',
             'howP' => '색에는 보편 이름이 없으므로 이름 찾기 도구는 가까움에 정직해야 합니다. 입력색과 큐레이션된 모든 이름을 <strong>OKLab</strong>(지각 균등 공간)으로 변환해 가장 가까운 이름과 ΔE를 알려드려요. ΔE가 작으면 정말 가깝고, 크면 근사일 뿐입니다. <em>needsReview</em> 표기는 기계 파생이라 권위가 아닙니다.',
             'faqH' => '자주 묻는 질문',
             'faq' => [['무작위 HEX에도 이름이 있나요?', '모든 HEX에 유일한 공식 이름이 있는 건 아니에요. 도구는 가장 가까운 이름 붙은 색을 주고 ΔE를 보이니 가까움은 직접 판단하세요.'],
                       ['얼마나 정확한가요?', 'ΔE ≈ 2면 매우 가깝고, 대략 5를 넘으면 이름은 근사일 뿐입니다. 권위 이름은 CSS/표준 또는 사람 큐레이션이고, 나머진 needsReview 표시가 붙어요.']],
             'alt' => '영어 이름 목록은 <a href="https://github.com/meodai/color-names" rel="noopener">meodai/color-names</a>(MIT) 기반 큐레이션 3만 2천+까지 확장, 로컬 자가 호스팅 — 외부 API 호출 없습니다.',
             'random' => '무작위', 'picker' => '색 선택기', 'hexlabel' => 'HEX 코드',
             'js' => ['enter' => '6자리 HEX를 입력하세요.', 'closest' => '가장 가까움', 'h3' => '가장 가까운 이름 붙은 색', 'approx' => '(근사)', 'very' => '(매우 가까움)', 'match' => '일치', 'rev' => '검토 필요']],
    'tw' => ['title' => '顏色名稱查詢 — 給任意 HEX 一個真名',
             'desc'  => '貼上任意 HEX，查最接近的權威色名：OKLab 感知距離、ΔE 數值、多語名、直達該色完整頁面。免費、免註冊、全部在瀏覽器內計算。',
             'h1' => '顏色名稱查詢',
             'lead' => '貼上任意 HEX（或選一個顏色），得到它的<strong>最接近色名</strong>——附誠實的 OKLab 距離、多語言名稱和該色的完整頁面入口。免註冊，不上傳任何資料。',
             'howH' => '運作原理',
             'howP' => '顏色沒有通用命名，所以「查名工具」必須對接近程度誠實。我們把你的顏色和每條精選色名都變換到 <strong>OKLab</strong>（感知均勻空間），回報最近色名及其 ΔE 距離。ΔE 小＝真的接近；ΔE 大只是近似。標註 <em>needsReview</em> 的名稱來自機器推導，不能當作權威。',
             'faqH' => '常見問題',
             'faq' => [['隨機 HEX 也有名字嗎？', '並非每個 HEX 都有唯一官方名。本工具給出最接近的已命名顏色，並顯示 ΔE 供你判斷接近程度。'],
                       ['有多準確？', 'ΔE ≈ 2 以內是非常接近；超過約 5 則名稱只是近似。權威名來自 CSS/標準或人工精選，其餘標註 needsReview。']],
             'alt' => '英文名庫延伸至 32k+ 精選名，源自 <a href="https://github.com/meodai/color-names" rel="noopener">meodai/color-names</a>（MIT），本站本地自託管——無外部 API 呼叫。',
             'random' => '隨機', 'picker' => '顏色選擇器', 'hexlabel' => 'HEX 代碼',
             'js' => ['enter' => '請輸入 6 位 HEX。', 'closest' => '最接近', 'h3' => '最近的已命名顏色', 'approx' => '（近似）', 'very' => '（非常接近）', 'match' => '匹配', 'rev' => '待複核']],
    'id' => ['title' => 'Pencari Nama Warna — namai HEX apa pun',
             'desc'  => 'Tempel HEX dan dapatkan nama warna autoritatif terdekat dengan skor kemiripan OKLCH yang jujur, nama multibahasa, dan halaman warna terkait. Gratis, tanpa daftar, dihitung di peramban.',
             'h1' => 'Pencari Nama Warna',
             'lead' => 'Tempel HEX (atau pilih warna) untuk mendapat <strong>nama terdekat</strong>-nya dengan jarak OKLab jujur, nama dalam banyak bahasa, dan tautan ke halaman lengkap warna itu. Tanpa daftar, tak ada yang diunggah.',
             'howH' => 'Cara kerjanya',
             'howP' => 'Warna tak punya nama universal, jadi pencari nama wajib jujur soal kedekatan. Kami mengubah warna Anda dan tiap nama kurasi ke <strong>OKLab</strong> (ruang merata persepsi) lalu melaporkan nama terdekat beserta ΔE-nya. ΔE kecil = benar-benar dekat; ΔE besar hanya perkiraan. Nama bertanda <em>needsReview</em> berasal dari turunan mesin dan tidak autoritatif.',
             'faqH' => 'Tanya jawab',
             'faq' => [['Apakah HEX acak punya nama?', 'Tidak setiap HEX punya satu nama resmi. Alat ini memberi warna bernama terdekat dan menampilkan ΔE supaya Anda menilai kedekatannya sendiri.'],
                       ['Seberapa akurat?', 'ΔE ≈ 2 sangat dekat; di atas ~5 namanya cuma perkiraan. Nama autoritatif berasal dari CSS/standar atau kurasi tangan; sisanya membawa needsReview.']],
             'alt' => 'Perbendaharaan nama Inggris meluas sampai 32k+ nama kurasi dari <a href="https://github.com/meodai/color-names" rel="noopener">meodai/color-names</a> (MIT), disemayamkan mandiri secara lokal — tanpa panggilan API eksternal.',
             'random' => 'Acak', 'picker' => 'Pemilih warna', 'hexlabel' => 'Kode HEX',
             'js' => ['enter' => 'Masukkan HEX 6 digit.', 'closest' => 'Terdekat', 'h3' => 'Warna bernama terdekat', 'approx' => '(perkiraan)', 'very' => '(sangat dekat)', 'match' => 'cocok', 'rev' => 'perlu ditinjau']],
];

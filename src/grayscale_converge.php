<?php
/**
 * src/grayscale_converge.php — 功能池 #20（V/C 3.0，#13 撞车改道件）：降饱和收敛工具。
 * 五槽色板 → 灰度/单色输出时哪些对会“只剩明度”互撞：逐对 ΔL*（CIE）判定 +
 * 自动收敛（贪心推开最糊对，保色相保彩度，出界即停）+ 收敛前后层级保真分 + CSS 变量。
 * 与 /grayscale-print/（单页打印预览）不重面：本件是色板级。en 首发，纯前端。
 */
declare(strict_types=1);

const GC_I18N = [
    'en' => [
        'title' => "Desaturation convergence — will your palette survive grayscale? | Analogous Colors",
        'desc' => "Check a 5-color palette under grayscale or single-hue output: every pair measured on lightness distance, collapsing pairs flagged, and an auto-converged ramp that keeps hue and chroma while restoring separation.",
        'h1' => "Desaturation convergence",
        'lead' => "Two colors side by side usually look distinct because of hue and chroma — strip those (fax, receipt printing, disabled/mono brand slots, some colorblind experiences) and only luminance remains. Palettes that never planned for luminance collapse into soup. Put your five real UI colors in, read the pair-by-pair separation verdict, and take the auto-converged ramp: hues and chroma stay put, lightnesses get pushed apart until every pair survives in gray.",
        'slots' => ["Slot 1", "Slot 2", "Slot 3", "Slot 4", "Slot 5"],
        'mockH' => "Original vs converged (shown desaturated — this is the stress test)",
        'origLabel' => "original", 'convLabel' => "converged",
        'pairH' => "Pair separation",
        'thPair' => "pair", 'thDL' => "ΔL* gray", 'thRes' => "verdict",
        'vOk' => "distinct", 'vMerge' => "collapses",
        'scoreH' => "Hierarchy fidelity",
        'methodH' => "How convergence works",
        'methodP' => "Gray output keeps luminance and discards hue/chroma, so the only honest ruler between two swatches is CIE ΔL* (threshold 10 here — audit practice: under ~8 even calibrated eyes struggle on paper, 10 keeps receipts/faxes legible). The auto-converger is deliberately conservative: it finds the worst pair, pushes the darker member down (or the lighter up) along OKLab L with hue and chroma pinned, one L* unit at a time, capped at 16 units of travel, rejecting any step that leaves sRGB; a pair that can’t clear the bar gets reported stuck, never silently “fixed”. One honest limit: hex codes are 8-bit quantized, so an unchanged color can still read back up to ~0.05 OKLab chroma away from its float value — movements smaller than that are noise, not fixes.",
        'stuck' => "pairs reported stuck cannot separate past ΔL* 10 inside sRGB while keeping hue+chroma — drop one color’s chroma or accept a tinted ramp.",
        'allOk' => "All pairs survive grayscale at ≥10 ΔL* — no convergence needed.",
        'xref' => [["/grayscale-print/", "Page-level gray print preview"], ["/light-dark/", "Light/dark pair generator"], ["/contrast/", "Contrast checker"]],
        'back' => "All colors",
    ],
];

function renderGrayscaleConverge(string $lang, string $origin): string
{
    if (!isset(GC_I18N[$lang])) { return ''; }
    $L = GC_I18N[$lang];
    $url = $origin . '/grayscale-converge/';
    $xrefs = implode(' · ', array_map(static fn($x) => '<a href="' . h($x[0]) . '">' . h($x[1]) . '</a>', $L["xref"]));
    $msgs = json_encode([
        "slots" => $L["slots"], "vOk" => $L["vOk"], "vMerge" => $L["vMerge"],
        "allOk" => $L["allOk"], "stuck" => $L["stuck"],
    ], JSON_UNESCAPED_UNICODE);
    $js = <<<'GCJS'
<script>
(function(){
  function s2l(c){c/=255;return c<=0.04045?c/12.92:Math.pow((c+0.055)/1.055,2.4);}
  function l2s(v){v=v<=0.0031308?v*12.92:1.055*Math.pow(v,1/2.4)-0.055;return Math.max(0,Math.min(255,Math.round(v*255)));}
  function parse(h){h=h.replace('#','');return [parseInt(h.substr(0,2),16),parseInt(h.substr(2,2),16),parseInt(h.substr(4,2),16)];}
  function hex(a){return '#'+a.map(function(v){v=Math.round(v).toString(16);return v.length<2?'0'+v:v;}).join('');}
  function labL(a){var Y=0.2126*s2l(a[0])+0.7152*s2l(a[1])+0.0722*s2l(a[2]);return Y>0.008856?116*Math.pow(Y,1/3)-16:903.3*Y;}
  function rgb2okl(a){var r=s2l(a[0]),g=s2l(a[1]),b=s2l(a[2]);
    var l=Math.cbrt(0.4122214708*r+0.5363325363*g+0.0514459929*b),m=Math.cbrt(0.2119034982*r+0.6806995451*g+0.1073969566*b),s=Math.cbrt(0.0883024619*r+0.2817188376*g+0.6299787005*b);
    return [0.2104542553*l+0.7936177850*m-0.0040720468*s,1.9779984951*l-2.4285922050*m+0.4505937099*s,0.0259040371*l+0.7827717662*m-0.8086757660*s];}
  function ok2rgb(L,A,B){var l=(L+0.3963377774*A+0.2158037573*B),m=(L-0.1055613458*A-0.0638541728*B),s=(L-0.0894841775*A-1.2914855480*B);l=l*l*l;m=m*m*m;s=s*s*s;
    return [4.0767416621*l-3.3077115913*m+0.2309699292*s,-1.2684380046*l+2.6097574011*m-0.3413193965*s,-0.0041960863*l-0.7034186147*m+1.7076147010*s];}
  function inGamut(a){var v=ok2rgb(a[0],a[1],a[2]);
    for(var i=0;i<3;i++){if(v[i]<-0.004||v[i]>1.004)return null;}
    return [l2s(v[0]),l2s(v[1]),l2s(v[2])];}
  function dLab(a,b){return Math.abs(labL(a)-labL(b));}
  function labToY(L){if(L<=8)return L/903.3;var t=(L+16)/116;return t*t*t;}
  function converge(list){
    var ok=list.map(function(a){return rgb2okl(a);});
    var L0=list.map(function(a){return labL(a);});
    var moved=list.map(function(){return false;});
    var blocked={};
    function rgbAt(i){return inGamut(ok[i])||list[i];}
    for(var it=0;it<600;it++){
      var worst=null;
      for(var i=0;i<ok.length;i++)for(var j=i+1;j<ok.length;j++){
        var key=i+'-'+j;
        if(blocked[key])continue;
        var d=Math.abs(labL(rgbAt(i))-labL(rgbAt(j)));
        if(d<10&&(!worst||d<worst.d))worst={i:i,j:j,d:d,key:key};
      }
      if(!worst)break;
      var Li=labL(rgbAt(worst.i)),Lj=labL(rgbAt(worst.j));
      var move=(Li<=Lj)?worst.i:worst.j;
      var other=(move===worst.i)?worst.j:worst.i;
      var base=ok[move].slice(),y0=Math.cbrt(Math.max(0,labToY(Li))),found=null;
      for(var m=1;m<=16;m++){
        var tl=(move===worst.i)?Li-m:Li+m;
        if(tl<0||tl>100||Math.abs(tl-L0[move])>16)break;
        var nl=base[0]+(Math.cbrt(Math.max(0,labToY(tl)))-y0);
        if(nl<0||nl>1)break;
        var g=inGamut([nl,base[1],base[2]]);
        if(!g)continue;
        if(Math.abs(labL(g)-labL(rgbAt(other)))>=10){found=[nl,base[1],base[2]];break;}
      }
      if(!found){blocked[worst.key]=1;continue;}
      ok[move]=found;moved[move]=true;
    }
    var cols=[];for(var z=0;z<ok.length;z++){cols.push(moved[z]?(inGamut(ok[z])||list[z]):list[z]);}
    var stuck=worstDone(cols);
    if(stuck.length>worstDone(list).length){
      return {cols:list.map(function(a){return a.slice();}),stuck:worstDone(list)};
    }
    return {cols:cols,stuck:stuck};
  }
  function worstDone(cols){
    var out=[];
    for(var i=0;i<cols.length;i++)for(var j=i+1;j<cols.length;j++){
      if(dLab(cols[i],cols[j])<10)out.push([i,j]);
    }
    return out;
  }
  function run(){
    var list=[];
    for(var i=1;i<=5;i++){list.push(parse(document.getElementById('gc-'+i).value));}
    var conv=converge(list);
    var rows='';
    for(var a=0;a<5;a++)for(var b=a+1;b<5;b++){
      var d=dLab(list[a],list[b]),dc=dLab(conv.cols[a],conv.cols[b]);
      rows+='<tr><td>'+GC_TXT.slots[a]+' × '+GC_TXT.slots[b]+'</td><td>'+d.toFixed(1)+' → '+dc.toFixed(1)+'</td><td>'+(dc>=10?GC_TXT.vOk:GC_TXT.vMerge)+'</td></tr>';
    }
    document.getElementById('gc-tb').innerHTML=rows;
    function swatch(elId,src){var el=document.getElementById(elId);el.innerHTML='';src.forEach(function(c,idx){var d=document.createElement('div');d.className='gcsw';d.style.background=hex(c);d.title=hex(c)+' L*='+labL(c).toFixed(1);el.appendChild(d);});}
    swatch('gc-orig',list);swatch('gc-conv',conv.cols);
    var okN=0,tot=10;
    for(var a2=0;a2<5;a2++)for(var b2=a2+1;b2<5;b2++){if(dLab(conv.cols[a2],conv.cols[b2])>=10)okN++;}
    var beforeN=0;
    for(var a3=0;a3<5;a3++)for(var b3=a3+1;b3<5;b3++){if(dLab(list[a3],list[b3])>=10)beforeN++;}
    document.getElementById('gc-score').textContent=okN+'/'+tot+' pairs gray-distinct after convergence ('+beforeN+'/'+tot+' before)'+(conv.stuck.length?' — stuck pairs listed in table':'');
    var css=list.map(function(c,i){return '--gc-'+(i+1)+'-gray:'+hex(conv.cols[i])+'; /* was '+hex(c)+' */';}).join('\n');
    document.getElementById('gc-css').textContent=':root{\n'+css+'\n}';
  }
  window.gcInit=function(t){GC_TXT=t;for(var i=1;i<=5;i++)document.getElementById('gc-'+i).addEventListener('input',run);run();};
  var GC_TXT={};
})();
</script>
GCJS;
    $ld = '<script type="application/ld+json">' . json_encode([
        "@context" => "https://schema.org", "@type" => "WebApplication", "name" => $L["h1"],
        "url" => $url, "applicationCategory" => "DesignApplication", "operatingSystem" => "Any",
        "offers" => ["@type" => "Offer", "price" => "0", "priceCurrency" => "USD"],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    $href = '<link rel="alternate" hreflang="en" href="' . h($url) . '">' . "\n" . '<link rel="alternate" hreflang="x-default" href="' . h($url) . '">';
    $inputs = '';
    $defaults = ["#1e3a8a", "#6366f1", "#14b8a6", "#fbbf24", "#f8fafc"];
    for ($i = 1; $i <= 5; $i++) {
        $inputs .= '<label>' . h($L["slots"][$i - 1]) . '<input type="color" id="gc-' . $i . '" value="' . $defaults[$i - 1] . '"></label>';
    }
    $body = "\n<style>
.gcr{display:flex;gap:14px;flex-wrap:wrap;margin:12px 0}
.gcr label{font-size:.84rem;display:flex;flex-direction:column;gap:3px}
.gcr input[type=color]{width:60px;height:34px;border:1px solid #0002;border-radius:8px;background:none;cursor:pointer}
.gcrow{display:flex;gap:4px;margin:6px 0}
.gcsw{width:64px;height:44px;border-radius:6px;border:1px solid #0002;filter:grayscale(1) brightness(1.02)}
.gclab{font-size:.8rem;color:#666;margin:2px 0}
.gct{width:100%;border-collapse:collapse;font-size:.88rem;margin:10px 0}
.gct td,.gct th{border:1px solid #e3e6ee;padding:6px 9px;text-align:left}
.gcs{font-weight:600;margin:8px 0}
.gccss{background:#0f172a;color:#e2e8f0;border-radius:10px;padding:14px;font-family:ui-monospace,monospace;font-size:.82rem;white-space:pre;overflow:auto}
</style>\n<main id=\"main\" class=\"wrap\">\n"
        . '<h1>' . h($L["h1"]) . '</h1><p class="lead">' . $L["lead"] . "</p>\n"
        . '<div class="gcr">' . $inputs . '</div>'
        . '<h2>' . h($L["mockH"]) . '</h2>'
        . '<p class="gclab">' . h($L["origLabel"]) . '</p><div class="gcrow" id="gc-orig"></div>'
        . '<p class="gclab">' . h($L["convLabel"]) . '</p><div class="gcrow" id="gc-conv"></div>'
        . '<p class="gcs" id="gc-score"></p>'
        . '<h2>' . h($L["pairH"]) . '</h2><table class="gct"><thead><tr><th>' . h($L["thPair"]) . '</th><th>' . h($L["thDL"]) . '</th><th>' . h($L["thRes"]) . '</th></tr></thead><tbody id="gc-tb"></tbody></table>'
        . '<h2>' . h($L["methodH"]) . '</h2><p>' . $L["methodP"] . '</p><p>' . h($L["stuck"]) . '</p>'
        . '<h2>Converged CSS</h2><pre class="gccss" id="gc-css"></pre>'
        . '<p>' . $xrefs . ' · <a href="' . h('/') . '">← ' . h($L["back"]) . '</a></p>'
        . "\n</main>\n" . $js . "\n<script>gcInit(" . $msgs . ");</script>\n";
    $o = htmlHead('en', $L["title"], $L["desc"], $url, $href, $ld);
    $o .= '<body data-slug="grayscale-converge" data-lang="en">' . "\n" . siteHeader('en', '') . $body
        . '</body>' . "\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

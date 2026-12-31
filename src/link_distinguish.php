<?php
/**
 * src/link_distinguish.php — 功能池 #14（V/C 3.0，八站真空）：超链接可辨性专项。
 * 判「去掉下划线后，链接色还能不能从正文里站出来」：正文↔链接的 ΔL* 与 ΔE、
 * 色觉模拟（protan/deuter，Machado 1.0 矩阵）下 ΔE 是否塌掉、链接对底 WCAG。
 * 给修法：保色相推明度的建议链接色，或保留下划线方案。en 首发，纯前端。
 */
declare(strict_types=1);

const LX_I18N = [
    'en' => [
        'title' => "Are your links visible without underlines? Link distinguishability check | Analogous Colors",
        'desc' => "Body text and link color compared on lightness, perceptual distance, and color-vision simulation (protan/deuter): if the link collapses under those, underline it or take the suggested lightness-shifted hue-kept color.",
        'h1' => "Link distinguishability check",
        'lead' => "The most common accessibility finding we see in audits is not contrast against the background — it is links that differ from body text only in hue. Those pass every contrast checker and fail every deuteranopia simulation, silently turning navigation invisible for ~5% of readers. This page asks the one honest question: with the underline off, does the link still stand out?",
        'roles' => ["Page background", "Body text", "Link color"],
        'mockLabel' => "Preview (links shown with the underline REMOVED, as you ship them)",
        "mockPre" => "Read the paragraph — the emphasized word should be the link: ",
        "mockMid" => " our changelog",
        "mockPost" => " lists every shipped change, and the ",
        "mockPost2" => "getting started guide",
        "mockTail" => " explains the rest.",
        'verdictH' => "Verdicts",
        'thTest' => "test", 'thVal' => "value", 'thNeed' => "need", 'thRes' => "result",
        'fixH' => "Fix options",
        'fixUnder' => "Keep an underline (or dotted border-bottom): zero risk, no color math needed.",
        'fixShift' => "Shift the link’s lightness (hue kept): ",
        'noneNeeded' => "No fix needed — this link survives all three lenses.",
        'methodH' => "Thresholds and method",
        'methodP' => "Rules of thumb from audit practice, not standard clauses: ΔL*≥12 or perceptual ΔE≥20 between body and link for plain sight; under protanopia/deuteranopia simulation (Machado 2009 severity 1.0, linear-RGB matrices) the link must keep ΔE≥15 vs body; and the link against its background must pass WCAG 2.2 ≥4.5 like any text. Failing any one → the link is hue-only and needs underline or lightness shift. The suggested color walks OKLCH lightness, hue/chroma pinned, until all lenses clear.",
        'xref' => [["/contrast/", "Pair contrast checker"], ["/cvd-viewer/", "Color-vision simulator"], ["/eaa-guide/", "EAA in plain words"]],
        'back' => "All colors",
    ],
];

function renderLinkDistinguish(string $lang, string $origin): string
{
    if (!isset(LX_I18N[$lang])) { return ''; }
    $L = LX_I18N[$lang];
    $url = $origin . '/link-distinguish/';
    $xrefs = implode(' · ', array_map(static fn($x) => '<a href="' . h($x[0]) . '">' . h($x[1]) . '</a>', $L["xref"]));
    $js = <<<'LXJS'
<script>
(function(){
  function s2l(c){c/=255;return c<=0.04045?c/12.92:Math.pow((c+0.055)/1.055,2.4);}
  function l2s(v){v=v<=0.0031308?v*12.92:1.055*Math.pow(v,1/2.4)-0.055;return Math.max(0,Math.min(255,Math.round(v*255)));}
  function parse(h){h=h.replace('#','');return [parseInt(h.substr(0,2),16),parseInt(h.substr(2,2),16),parseInt(h.substr(4,2),16)];}
  function hex(a){return '#'+a.map(function(v){v=v.toString(16);return v.length<2?'0'+v:v;}).join('');}
  function lum(a){return 0.2126*s2l(a[0])+0.7152*s2l(a[1])+0.0722*s2l(a[2]);}
  function cr(a,b){var x=lum(a),y=lum(b),hi=Math.max(x,y),lo=Math.min(x,y);return (hi+0.05)/(lo+0.05);}
  function labL(a){var Y=lum(a);return Y>0.008856?116*Math.pow(Y,1/3)-16:903.3*Y;}
  function oklab(a){var r=s2l(a[0]),g=s2l(a[1]),b=s2l(a[2]);
    var l=Math.cbrt(0.4122214708*r+0.5363325363*g+0.0514459929*b),m=Math.cbrt(0.2119034982*r+0.6806995451*g+0.1073969566*b),s=Math.cbrt(0.0883024619*r+0.2817188376*g+0.6299787005*b);
    return [0.2104542553*l+0.7936177850*m-0.0040720468*s,1.9779984951*l-2.4285922050*m+0.4505937099*s,0.0259040371*l+0.7827717662*m-0.8086757660*s];}
  function dE(a,b){var x=oklab(a),y=oklab(b);return 100*Math.sqrt(Math.pow(x[0]-y[0],2)+Math.pow(x[1]-y[1],2)+Math.pow(x[2]-y[2],2));}
  var PROT=[[0.152286,1.052585,-0.204868],[0.114503,0.786526,0.098971],[-0.003882,-0.048139,1.052021]];
  var DEUT=[[0.367322,0.860646,-0.227968],[0.280085,0.672501,0.047413],[-0.011820,0.052978,0.958841]];
  function sim(a,M){var r=s2l(a[0]),g=s2l(a[1]),b=s2l(a[2]);
    return [l2s(M[0][0]*r+M[0][1]*g+M[0][2]*b),l2s(M[1][0]*r+M[1][1]*g+M[1][2]*b),l2s(M[2][0]*r+M[2][1]*g+M[2][2]*b)];}
  function ok2rgb(Lv,A,B){var l=(Lv+0.3963377774*A+0.2158037573*B),m=(Lv-0.1055613458*A-0.0638541728*B),s=(Lv-0.0894841775*A-1.2914855480*B);l=l*l*l;m=m*m*m;s=s*s*s;
    return [l2s(4.0767416621*l-3.3077115913*m+0.2309699292*s),l2s(-1.2684380046*l+2.6097574011*m-0.3413193965*s),l2s(-0.0041960863*l-0.7034186147*m+1.7076147010*s)];}
  function rgb2okl(a){var r=s2l(a[0]),g=s2l(a[1]),b=s2l(a[2]);
    var l=Math.cbrt(0.4122214708*r+0.5363325363*g+0.0514459929*b),m=Math.cbrt(0.2119034982*r+0.6806995451*g+0.1073969566*b),s=Math.cbrt(0.0883024619*r+0.2817188376*g+0.6299787005*s);
    return [0.2104542553*l+0.7936177850*m-0.0040720468*s,1.9779984951*l-2.4285922050*m+0.4505937099*s,0.0259040371*l+0.7827717662*m-0.8086757660*s];}
  function lenses(body,link){
    var dl=Math.abs(labL(body)-labL(link)),de=dE(body,link);
    var dp=dE(sim(body,PROT),sim(link,PROT)),dd=dE(sim(body,DEUT),sim(link,DEUT));
    return {dl:dl,de:de,dp:dp,dd:dd,
      okPlain:(dl>=12||de>=20),okCvd:Math.min(dp,dd)>=15};
  }
  function suggest(body,link,bg){
    var ok=rgb2okl(link);
    for(var k=-1;k<=1;k+=0.01){for(var s=0;s<2;s++){
      var d=(s?1:-1)*Math.abs(k);var L=ok[0]+d;if(L<0.05||L>0.99)continue;
      var c=ok2rgb(L,ok[1],ok[2]);
      var ls=lenses(body,c);
      if(ls.okPlain&&ls.okCvd&&cr(c,bg)>=4.5) return hex(c);
    }}
    return null;
  }
  function run(){
    var bg=parse(document.getElementById('lx-bg').value),bo=parse(document.getElementById('lx-body').value),lk=parse(document.getElementById('lx-link').value);
    document.getElementById('lx-mock').style.background=document.getElementById('lx-bg').value;
    document.getElementById('lx-mock').style.color=document.getElementById('lx-body').value;
    document.getElementById('lx-mock-link1').style.color=document.getElementById('lx-link').value;
    document.getElementById('lx-mock-link2').style.color=document.getElementById('lx-link').value;
    var ls=lenses(bo,lk);
    var rows='';
    function row(name,val,need,ok){rows+='<tr><td>'+name+'</td><td>'+val+'</td><td>'+need+'</td><td>'+(ok?'✓ pass':'✗ hue-only')+'</td></tr>';}
    row('ΔL* body↔link',ls.dl.toFixed(1),'≥12 (or ΔE≥20)',ls.okPlain);
    row('ΔE body↔link',ls.de.toFixed(1),'≥20 plain / shown',true);
    row('protanopia ΔE',ls.dp.toFixed(1),'≥15',ls.okCvd);
    row('deuteranopia ΔE',ls.dd.toFixed(1),'≥15',ls.okCvd);
    row('link vs background',cr(lk,bg).toFixed(2),'≥4.5 (WCAG text)',cr(lk,bg)>=4.5);
    document.getElementById('lx-tb').innerHTML=rows;
    var allOk=ls.okPlain&&ls.okCvd&&cr(lk,bg)>=4.5;
    var fix=document.getElementById('lx-fix');
    if(allOk){fix.textContent=LX_MSG.none;}
    else{var sg=suggest(bo,lk,bg);
      fix.innerHTML=LX_MSG.under+(sg?('<br>'+LX_MSG.shift+'<b>'+sg+'</b>'):'<br>(lightness walk exhausted — keep the underline)');}
  }
  var LX_MSG={none:'',under:'',shift:''};
  window.lxInit=function(msgs){LX_MSG=msgs;document.getElementById('lx-go').addEventListener('click',run);run();};
})();
</script>
LXJS;
    $msg = json_encode(["none" => $L["noneNeeded"], "under" => $L["fixUnder"], "shift" => $L["fixShift"]], JSON_UNESCAPED_UNICODE);
    $ld = '<script type="application/ld+json">' . json_encode([
        "@context" => "https://schema.org", "@type" => "WebApplication", "name" => $L["h1"],
        "url" => $url, "applicationCategory" => "DesignApplication", "operatingSystem" => "Any",
        "offers" => ["@type" => "Offer", "price" => "0", "priceCurrency" => "USD"],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    $href = '<link rel="alternate" hreflang="en" href="' . h($url) . '">' . "\n" . '<link rel="alternate" hreflang="x-default" href="' . h($url) . '">';
    $body = "\n<style>
.lxr{display:flex;gap:16px;flex-wrap:wrap;margin:12px 0}
.lxr label{font-size:.84rem;display:flex;flex-direction:column;gap:3px}
.lxr input[type=color]{width:64px;height:36px;border:1px solid #0002;border-radius:8px;background:none;cursor:pointer}
.lxmock{border:1px solid #e3e6ee;border-radius:10px;padding:16px;margin:10px 0;font-size:1.02rem}
.lxmock a{text-decoration:none;font-weight:600}
.lxt{width:100%;border-collapse:collapse;font-size:.9rem;margin:10px 0}
.lxt td,.lxt th{border:1px solid #e3e6ee;padding:6px 9px;text-align:left}
.lxfix{padding:10px 14px;border-radius:8px;background:#f6f7fb;border:1px solid #e2e5ee}
.lxb{background:#2F6BD0;color:#fff;border:0;border-radius:8px;padding:9px 18px;cursor:pointer}
</style>\n<main id=\"main\" class=\"wrap\">\n"
        . '<h1>' . h($L["h1"]) . '</h1><p class="lead">' . $L["lead"] . "</p>\n"
        . '<div class="lxr"><label>' . h($L["roles"][0]) . '<input type="color" id="lx-bg" value="#ffffff"></label>'
        . '<label>' . h($L["roles"][1]) . '<input type="color" id="lx-body" value="#3a3f47"></label>'
        . '<label>' . h($L["roles"][2]) . '<input type="color" id="lx-link" value="#6a8f2f"></label></div>'
        . '<p><button class="lxb" id="lx-go">' . h($L["mockLabel"]) . '</button></p>'
        . '<div class="lxmock" id="lx-mock">' . h($L["mockPre"]) . '<a href="#" id="lx-mock-link1" onclick="return false">' . h($L["mockMid"]) . '</a>' . h($L["mockPost"]) . '<a href="#" id="lx-mock-link2" onclick="return false">' . h($L["mockPost2"]) . '</a>' . h($L["mockTail"]) . '</div>'
        . '<h2>' . h($L["verdictH"]) . '</h2><table class="lxt"><thead><tr><th>' . h($L["thTest"]) . '</th><th>' . h($L["thVal"]) . '</th><th>' . h($L["thNeed"]) . '</th><th>' . h($L["thRes"]) . '</th></tr></thead><tbody id="lx-tb"></tbody></table>'
        . '<h2>' . h($L["fixH"]) . '</h2><div class="lxfix" id="lx-fix"></div>'
        . '<h2>' . h($L["methodH"]) . '</h2><p>' . $L["methodP"] . '</p>'
        . '<p>' . $xrefs . ' · <a href="' . h('/') . '">← ' . h($L["back"]) . '</a></p>'
        . "\n</main>\n" . $js . "\n<script>lxInit(" . $msg . ");</script>\n";
    $o = htmlHead('en', $L["title"], $L["desc"], $url, $href, $ld);
    $o .= '<body data-slug="link-distinguish" data-lang="en">' . "\n" . siteHeader('en', '') . $body
        . '</body>' . "\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

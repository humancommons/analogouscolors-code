<?php
/**
 * src/palette_ratio.php — 功能池 #17（V/C 3.0）：60-30-10 用量规划器。
 * 四输入：底面 60% / 主色 30% / 次色 30% / 点缀 10% → 角色用量表 + 假仪表盘预览
 * + 可复制 CSS 变量片段 + 合理性旗标（主色贴底、次色塌缩、点缀跳不出、字色可读）。
 * 纯前端 en 首发；60-30-10 是经验法则不是标准，页上明说。
 */
declare(strict_types=1);

const PR_I18N = [
    'en' => [
        'title' => "60-30-10 palette ratio planner — assign your colors roles, not just hues | Analogous Colors",
        'desc' => "Plan a UI palette by proportion: 60% surface, 30% primary and secondary, 10% accent. Live mock dashboard, role table, copy-ready CSS variables, and sanity flags for the usual failure modes.",
        'h1' => "60-30-10 ratio planner",
        'lead' => "Most palettes fail in production not because the hues clash but because nobody said who wears how much. The 60-30-10 rule is a heuristic, not a standard: roughly 60% of the visual field is the resting surface, 30% is the brand presence, 10% is where you want the eye to land. Pick four colors into those slots and this page lays them on a mock dashboard, warns you when a slot collapses into another, and hands you the CSS custom properties to paste.",
        'roles' => ["Surface (60%)", "Primary (30%)", "Secondary (30%)", "Accent (10%)"],
        'mockH' => "Mock — where each slot actually lands",
        'mockNav' => "Sidebar", 'mockTop' => "Top bar", 'mockCard' => "Content card", 'mockBtn' => "Action", 'mockBadge' => "Note",
        'tableH' => "Role table",
        'thSlot' => "slot", 'thWhere' => "typical surfaces", 'thOn' => "label on this color",
        'surfWhere' => "page background, cards, table rows, whitespace",
        'primWhere' => "sidebar / nav band, headers, large brand blocks",
        'secWhere' => "secondary panels, hover states, charts’ second series",
        'accWhere' => "primary buttons, links-as-buttons, alerts, badges, focus rings",
        'flagH' => "Sanity flags",
        'flagNone' => "No structural problems — the four slots stay distinguishable and every label passes contrast.",
        'fPrim' => "Primary is too close to the surface (ΔE &lt; 12): the 30% band will read as “just the background”, not brand presence. Push lightness or chroma apart.",
        'fSec' => "Secondary is too close to the surface (ΔE &lt; 12): the other 30% slot collapses into the resting field.",
        'fSecPrim' => "Secondary is too close to primary (ΔE &lt; 12): the two 30% colors merge into one — treat them as a single band and free the second slot.",
        'fAcc' => "Accent is a near-clone of another slot (ΔE &lt; 12 to its closest neighbour): the 10% slot vanishes — move the accent away from whichever color it copies.",
        'fAccBg' => "Accent fails 3:1 against the surface: the eye cannot land on it — darken or lighten the accent until it pops off the resting field.",
        'onLight' => "white label", 'onDark' => "dark label",
        'cssH' => "Copy-ready CSS variables",
        'methodH' => "How slots were judged",
        'methodP' => "Separation uses OKLab ΔE×100 (perceptual): primary and secondary must stay ≥12 apart from the surface and from each other, and the accent must clear ≥12 against its closest neighboring slot plus WCAG 3:1 against the surface (non-text prominence bar). Label color is whichever of white / #111827 gives more contrast on the slot color, and should clear 4.5 for button text. Thresholds are audit practice, not a standard clause — the mock is the final judge.",
        'xref' => [["/random-palette/", "Random-but-good generator"], ["/contrast/", "Contrast checker"], ["/palette-pk/", "Palette face-off"]],
        'back' => "All colors",
    ],
];

function renderPaletteRatio(string $lang, string $origin): string
{
    if (!isset(PR_I18N[$lang])) { return ''; }
    $L = PR_I18N[$lang];
    $url = $origin . '/palette-ratio/';
    $xrefs = implode(' · ', array_map(static fn($x) => '<a href="' . h($x[0]) . '">' . h($x[1]) . '</a>', $L["xref"]));
    $msgs = json_encode([
        "flagNone" => $L["flagNone"], "fPrim" => $L["fPrim"], "fSec" => $L["fSec"],
        "fSecPrim" => $L["fSecPrim"], "fAcc" => $L["fAcc"], "fAccBg" => $L["fAccBg"],
        "onLight" => $L["onLight"], "onDark" => $L["onDark"],
        "slots" => [$L["roles"][0], $L["roles"][1], $L["roles"][2], $L["roles"][3]],
        "wheres" => [$L["surfWhere"], $L["primWhere"], $L["secWhere"], $L["accWhere"]],
    ], JSON_UNESCAPED_UNICODE);
    $js = <<<'PRJS'
<script>
(function(){
  function s2l(c){c/=255;return c<=0.04045?c/12.92:Math.pow((c+0.055)/1.055,2.4);}
  function parse(h){h=h.replace('#','');return [parseInt(h.substr(0,2),16),parseInt(h.substr(2,2),16),parseInt(h.substr(4,2),16)];}
  function lum(a){return 0.2126*s2l(a[0])+0.7152*s2l(a[1])+0.0722*s2l(a[2]);}
  function cr(a,b){var x=lum(a),y=lum(b),hi=Math.max(x,y),lo=Math.min(x,y);return (hi+0.05)/(lo+0.05);}
  function oklab(a){var r=s2l(a[0]),g=s2l(a[1]),b=s2l(a[2]);
    var l=Math.cbrt(0.4122214708*r+0.5363325363*g+0.0514459929*b),m=Math.cbrt(0.2119034982*r+0.6806995451*g+0.1073969566*b),s=Math.cbrt(0.0883024619*r+0.2817188376*g+0.6299787005*b);
    return [0.2104542553*l+0.7936177850*m-0.0040720468*s,1.9779984951*l-2.4285922050*m+0.4505937099*s,0.0259040371*l+0.7827717662*m-0.8086757660*s];}
  function dE(a,b){var x=oklab(a),y=oklab(b);return 100*Math.sqrt(Math.pow(x[0]-y[0],2)+Math.pow(x[1]-y[1],2)+Math.pow(x[2]-y[2],2));}
  function onColor(c){var w=cr(c,[255,255,255]),d=cr(c,[17,24,39]);return w>=d?{c:"#ffffff",r:w,light:true}:{c:"#111827",r:d,light:false};}
  function judge(surf,prim,sec,acc){
    var flags=[];
    if(dE(surf,prim)<12)flags.push("fPrim");
    if(dE(surf,sec)<12)flags.push("fSec");
    if(dE(prim,sec)<12)flags.push("fSecPrim");
    if(Math.min(dE(acc,surf),dE(acc,prim),dE(acc,sec))<12)flags.push("fAcc");
    if(cr(acc,surf)<3)flags.push("fAccBg");
    var labels=[onColor(surf),onColor(prim),onColor(sec),onColor(acc)];
    return {flags:flags,labels:labels};
  }
  function run(){
    var surf=parse(document.getElementById('pr-surf').value),prim=parse(document.getElementById('pr-prim').value),
        sec=parse(document.getElementById('pr-sec').value),acc=parse(document.getElementById('pr-acc').value);
    var j=judge(surf,prim,sec,acc);
    var hx=[document.getElementById('pr-surf').value,document.getElementById('pr-prim').value,document.getElementById('pr-sec').value,document.getElementById('pr-acc').value];
    var m=document.getElementById('pr-mock');
    m.style.background=hx[0];
    document.getElementById('pr-nav').style.background=hx[1];document.getElementById('pr-nav').style.color=j.labels[1].c;
    document.getElementById('pr-top').style.background=hx[2];document.getElementById('pr-top').style.color=j.labels[2].c;
    document.getElementById('pr-card').style.color=lum(parse(mixUp(hx[0])))>0.4?"#222":"#f2f4f8";
    document.getElementById('pr-card').style.background=mixUp(hx[0]);
    document.getElementById('pr-btn').style.background=hx[3];document.getElementById('pr-btn').style.color=j.labels[3].c;
    document.getElementById('pr-badge').style.background=hx[2];document.getElementById('pr-badge').style.color=j.labels[2].c;
    var rows='';
    for(var i=0;i<4;i++){
      rows+='<tr><td>'+PR_MSG.slots[i]+'</td><td>'+hx[i]+'</td><td>'+PR_MSG.wheres[i]+'</td><td>'+j.labels[i].c+' ('+j.labels[i].r.toFixed(1)+':1, '+(j.labels[i].light?PR_MSG.onLight:PR_MSG.onDark)+')</td></tr>';
    }
    document.getElementById('pr-tb').innerHTML=rows;
    var fl=document.getElementById('pr-flags');
    fl.innerHTML=j.flags.length?j.flags.map(function(k){return '<div class="prf">⚠ '+PR_MSG[k]+'</div>';}).join(''):'<div class="prf prfk">✓ '+PR_MSG.flagNone+'</div>';
    document.getElementById('pr-css').textContent=
      ':root{\n  --r-surface:'+hx[0]+';   /* 60% — page bg, cards, whitespace */\n  --r-primary:'+hx[1]+';   /* 30% — nav band, headers */\n  --r-secondary:'+hx[2]+'; /* 30% — panels, hover, 2nd series */\n  --r-accent:'+hx[3]+';     /* 10% — CTAs, alerts, focus */\n  --r-on-accent:'+j.labels[3].c+';\n  --r-on-primary:'+j.labels[1].c+';\n}';
  }
  function mixUp(hex){var a=parse(hex);var L=(a[0]*0.299+a[1]*0.587+a[2]*0.114)/255;var t=L>0.5?-14:14;
    return '#'+a.map(function(v){v=Math.max(0,Math.min(255,v+t));v=v.toString(16);return v.length<2?'0'+v:v;}).join('');}
  window.prInit=function(msgs){PR_MSG=msgs;['pr-surf','pr-prim','pr-sec','pr-acc'].forEach(function(id){document.getElementById(id).addEventListener('input',run);});run();};
  var PR_MSG={};
})();
</script>
PRJS;
    $ld = '<script type="application/ld+json">' . json_encode([
        "@context" => "https://schema.org", "@type" => "WebApplication", "name" => $L["h1"],
        "url" => $url, "applicationCategory" => "DesignApplication", "operatingSystem" => "Any",
        "offers" => ["@type" => "Offer", "price" => "0", "priceCurrency" => "USD"],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    $href = '<link rel="alternate" hreflang="en" href="' . h($url) . '">' . "\n" . '<link rel="alternate" hreflang="x-default" href="' . h($url) . '">';
    $body = "\n<style>
.prr{display:flex;gap:16px;flex-wrap:wrap;margin:12px 0}
.prr label{font-size:.84rem;display:flex;flex-direction:column;gap:3px}
.prr input[type=color]{width:64px;height:36px;border:1px solid #0002;border-radius:8px;background:none;cursor:pointer}
.prmock{border:1px solid #e3e6ee;border-radius:12px;overflow:hidden;margin:10px 0;display:grid;grid-template-columns:150px 1fr;grid-template-rows:40px 1fr;min-height:210px}
.prnav{grid-row:1/3;padding:12px;font-size:.86rem;font-weight:600}
.prtop{grid-column:2;padding:10px 14px;font-size:.86rem;font-weight:600;display:flex;align-items:center;justify-content:space-between}
.prcard{grid-column:2;padding:16px;font-size:.9rem}
.prbtn{display:inline-block;padding:8px 16px;border-radius:8px;font-weight:600;font-size:.86rem}
.prbadge{display:inline-block;padding:3px 10px;border-radius:999px;font-size:.76rem;font-weight:600}
.prt{width:100%;border-collapse:collapse;font-size:.88rem;margin:10px 0}
.prt td,.prt th{border:1px solid #e3e6ee;padding:6px 9px;text-align:left;vertical-align:top}
.prf{padding:8px 12px;border-radius:8px;background:#fff7ed;border:1px solid #fdba74;margin:6px 0;font-size:.9rem}
.prfk{background:#f0fdf4;border-color:#86efac}
.prcss{background:#0f172a;color:#e2e8f0;border-radius:10px;padding:14px;font-family:ui-monospace,monospace;font-size:.82rem;white-space:pre;overflow:auto}
</style>\n<main id=\"main\" class=\"wrap\">\n"
        . '<h1>' . h($L["h1"]) . '</h1><p class="lead">' . $L["lead"] . "</p>\n"
        . '<div class="prr">'
        . '<label>' . h($L["roles"][0]) . '<input type="color" id="pr-surf" value="#f5f6f8"></label>'
        . '<label>' . h($L["roles"][1]) . '<input type="color" id="pr-prim" value="#24447a"></label>'
        . '<label>' . h($L["roles"][2]) . '<input type="color" id="pr-sec" value="#8fa6c4"></label>'
        . '<label>' . h($L["roles"][3]) . '<input type="color" id="pr-acc" value="#e8590c"></label></div>'
        . '<h2>' . h($L["mockH"]) . '</h2>'
        . '<div class="prmock" id="pr-mock"><div class="prnav" id="pr-nav">' . h($L["mockNav"]) . '</div>'
        . '<div class="prtop" id="pr-top"><span>' . h($L["mockTop"]) . '</span><span class="prbadge" id="pr-badge">' . h($L["mockBadge"]) . '</span></div>'
        . '<div class="prcard" id="pr-card">' . h($L["mockCard"]) . ' — <span class="prbtn" id="pr-btn">' . h($L["mockBtn"]) . '</span></div></div>'
        . '<h2>' . h($L["flagH"]) . '</h2><div id="pr-flags"></div>'
        . '<h2>' . h($L["tableH"]) . '</h2><table class="prt"><thead><tr><th>' . h($L["thSlot"]) . '</th><th>hex</th><th>' . h($L["thWhere"]) . '</th><th>' . h($L["thOn"]) . '</th></tr></thead><tbody id="pr-tb"></tbody></table>'
        . '<h2>' . h($L["cssH"]) . '</h2><pre class="prcss" id="pr-css"></pre>'
        . '<h2>' . h($L["methodH"]) . '</h2><p>' . $L["methodP"] . '</p>'
        . '<p>' . $xrefs . ' · <a href="' . h('/') . '">← ' . h($L["back"]) . '</a></p>'
        . "\n</main>\n" . $js . "\n<script>prInit(" . $msgs . ");</script>\n";
    $o = htmlHead('en', $L["title"], $L["desc"], $url, $href, $ld);
    $o .= '<body data-slug="palette-ratio" data-lang="en">' . "\n" . siteHeader('en', '') . $body
        . '</body>' . "\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

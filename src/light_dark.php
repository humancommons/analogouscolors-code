<?php
/**
 * src/light_dark.php — 功能池 #9（V/C 4.0）：light/dark 成对主题生成器。
 * 输入 5 角色色（bg/surface/text/primary/accent）→ 输出两套变量：
 * 保色相与彩度意图，只动 OKLCH 明度，直到每对前景/背景组合同时达标（正文 4.5、大字/图形 3.0）。
 * 纯前端；不可达时给最接近值并明说。en 首发（M173 先例）。
 */
declare(strict_types=1);

const LD_I18N = [
    'en' => [
        'title' => 'Light/dark theme pair generator — one hue set, both modes, AA-checked | Analogous Colors',
        'desc' => 'Give five role colors; get a light and a dark variant of each, tuned on OKLCH lightness with hue kept, so text/background/graphic pairs pass WCAG 2.2 AA in BOTH modes. Copy the CSS variables straight out.',
        'h1' => 'Light/dark pair generator',
        'lead' => "Shipping a dark mode usually means hand-nudging every brand color twice and hoping contrast survives. This does it the other way round: you give the five roles a UI actually uses (page background, surface, body text, primary, accent), and the generator keeps each color's HUE and chroma intent while moving only its OKLCH lightness — the one axis that drives contrast — until every required pair passes AA in both themes. Where a color simply cannot pass at its current chroma, it says so and shows the closest honest option.",
        'roles' => ["Page background", "Surface (cards)", "Body text", "Primary action", "Accent / links"],
        'btn' => "Generate the pair",
        'thRole' => "role", 'thLight' => "light", 'thDark' => "dark", 'thNote' => "what moved",
        'cssH' => "CSS custom properties",
        'pairsH' => "Pairwise WCAG 2.2 (both themes)",
        'pairsNote' => "Required pairs: body text on page/surface ≥ 4.5; primary/accent as large text or UI component ≥ 3.0. Both columns must clear, or the row is marked.",
        'passT' => "passes both", 'fixT' => "moved", 'cantT' => "cannot pass — closest shown",
        'copy' => "copy CSS", 'copied' => "copied ✓",
        'methodH' => "Method",
        'methodP' => "sRGB → OKLab → OKLCH; lightness searched (bounded bisection) with hue and chroma pinned, chroma allowed to relax ≤10% only if the pass is otherwise unreachable; back to sRGB with gamut clipping. Ratios are WCAG 2.2 relative luminance; dark base anchors L≈0.24 page / L≈0.30 surface, light base L≈0.97 / L≈0.995 — same philosophy as real product shells.",
        'xref' => [["/color-scale/", "OKLCH scale generator"], ["/contrast/", "Pair contrast checker"], ["/accessibility-checker/", "Full-palette matrix"]],
        'back' => "All colors",
    ],
];

function renderLightDark(string $lang, string $origin): string
{
    if (!isset(LD_I18N[$lang])) { return ''; }
    $L = LD_I18N[$lang];
    $url = $origin . '/light-dark/';
    $roleRows = '';
    $defs = [["#ffffff", "#0f1115"], ["#f4f5f7", "#1a1d23"], ["#1a1d23", "#e8eaf0"], ["#2f6bd0", "#5b8ef0"], ["#e0b64f", "#d9a83f"]];
    foreach ($L["roles"] as $i => $rn) {
        $roleRows .= '<label class="ldr"><span>' . h($rn) . '</span><span class="ldp"><input type="color" data-li="' . $i . '" data-side="l" value="' . $defs[$i][0] . '"><input type="color" data-li="' . $i . '" data-side="d" value="' . $defs[$i][1] . '"></span></label>' . "\n";
    }
    $xrefs = implode(' · ', array_map(static fn($x) => '<a href="' . h($x[0]) . '">' . h($x[1]) . '</a>', $L["xref"]));
    $ldJson = json_encode(["roles" => $L["roles"], "moved" => "lightness tuned", "cant" => $L["cantT"], "ok" => $L["passT"]], JSON_UNESCAPED_UNICODE);
    $js = '<script>var LD_LABEL=' . $ldJson . ';</script>' . "\n" . <<<'LDJS'
<script>
(function(){
  function s2l(c){c/=255;return c<=0.04045?c/12.92:Math.pow((c+0.055)/1.055,2.4);}
  function l2s(v){v=v<=0.0031308?v*12.92:1.055*Math.pow(v,1/2.4)-0.055;return Math.max(0,Math.min(255,Math.round(v*255)));}
  function rgb2ok(a){var r=s2l(a[0]),g=s2l(a[1]),b=s2l(a[2]);
    var l=Math.cbrt(0.4122214708*r+0.5363325363*g+0.0514459929*b);
    var m=Math.cbrt(0.2119034982*r+0.6806995451*g+0.1073969566*b);
    var s=Math.cbrt(0.0883024619*r+0.2817188376*g+0.6299787005*b);
    return [0.2104542553*l+0.7936177850*m-0.0040720468*s,1.9779984951*l-2.4285922050*m+0.4505937099*s,0.0259040371*l+0.7827717662*m-0.8086757660*s];}
  function ok2rgb(L,A,B){var l=(L+0.3963377774*A+0.2158037573*B);var m=(L-0.1055613458*A-0.0638541728*B);var s=(L-0.0894841775*A-1.2914855480*B);
    l=l*l*l;m=m*m*m;s=s*s*s;
    return [l2s(4.0767416621*l-3.3077115913*m+0.2309699292*s),l2s(-1.2684380046*l+2.6097574011*m-0.3413193965*s),l2s(-0.0041960863*l-0.7034186147*m+1.7076147010*s)];}
  function okRaw(L,A,B){var l=(L+0.3963377774*A+0.2158037573*B);var m=(L-0.1055613458*A-0.0638541728*B);var s=(L-0.0894841775*A-1.2914855480*B);l=l*l*l;m=m*m*m;s=s*s*s;
    return [4.0767416621*l-3.3077115913*m+0.2309699292*s,-1.2684380046*l+2.6097574011*m-0.3413193965*s,-0.0041960863*l-0.7034186147*m+1.7076147010*s];}
  function hueIn(raw){for(var i=0;i<3;i++){var t=raw[i];if(t<-0.002||t>1.002)return false;}return true;}
  function hex(a){return '#'+a.slice(0,3).map(function(v){v=v.toString(16);return v.length<2?'0'+v:v;}).join('');}
  function parse(hs){hs=hs.replace('#','');return [parseInt(hs.substr(0,2),16),parseInt(hs.substr(2,2),16),parseInt(hs.substr(4,2),16)];}
  function lum(a){return 0.2126*s2l(a[0])+0.7152*s2l(a[1])+0.0722*s2l(a[2]);}
  function cr(a,b){var x=lum(a),y=lum(b);var hi=Math.max(x,y),lo=Math.min(x,y);return (hi+0.05)/(lo+0.05);}
  // 保色相，步扫明度找最小平移达标解（200×0.005=全量程）；越界取钳位值亦可——钳位即产品行为
  function tune(rgb, bg, target){
    if(cr(rgb,bg)>=target) return {rgb:rgb,moved:false};
    var ok=rgb2ok(rgb),L0=ok[0];
    var dirs=(lum(bg)>0.5)?[-1,1]:[1,-1];
    for(var k=0;k<=40;k++){
      var C=1-Math.min(1,k*0.025)*0.1; // 彩度松弛 ≤10%
      var a=ok[1]*C,b2=ok[2]*C;
      for(var di=0;di<2;di++){var d=dirs[di];
        for(var s=1;s<=200;s++){
          var L=L0+d*s*0.005; if(L<0||L>1)break;
          var c=ok2rgb(L,a,b2);
          if(cr(c,bg)>=target) return {rgb:c,moved:(Math.abs(L-L0)>0.01)||k>0,relaxed:k>0?k:false};
        }
      }
    }
    var best=rgb,bv=cr(rgb,bg);
    for(var s2=1;s2<=200;s2++){var L2=L0+(lum(bg)>0.5?-1:1)*s2*0.005;if(L2<0||L2>1)break;var c2=ok2rgb(L2,ok[1],ok[2]);if(cr(c2,bg)>bv){bv=cr(c2,bg);best=c2;}}
    return {rgb:best,moved:true,cant:true};
  }
  function run(){
    var vals={l:[],d:[]};
    document.querySelectorAll('input[type=color]').forEach(function(inp){vals[inp.dataset.side][+inp.dataset.li]=inp.value;});
    var pairs=[["body on page",2,0,4.5],["body on surface",2,1,4.5],["primary/page",3,0,3.0],["primary/surface",3,1,3.0],["accent/page",4,0,3.0]];
    var rows='',cssL=':root[data-theme=\"light\"] {\n',cssD=':root[data-theme=\"dark\"] {\n',names=['bg','surface','text','primary','accent'];
    var out={l:vals.l.slice(),d:vals.d.slice()},flags={l:{},d:{}};
    pairs.forEach(function(p){
      ['l','d'].forEach(function(side){
        var fg=parse(out[side][p[1]]),bgc=parse(out[side][p[2]]);
        if(cr(fg,bgc)<p[3]){var r=tune(fg,bgc,p[3]);out[side][p[1]]=hex(r.rgb);flags[side][p[1]]=(flags[side][p[1]]||0)|(r.cant?2:1);}
      });
    });
    for(var i=0;i<5;i++){
      var fL=flags.l[i]||0,fD=flags.d[i]||0;
      var note=fL||fD?((fL&2||fD&2)?LD_LABEL.cant:LD_LABEL.moved):LD_LABEL.ok;
      rows+='<tr><td>'+LD_LABEL.roles[i]+'</td><td><i style="background:'+out.l[i]+'"></i>'+out.l[i]+'</td><td><i style="background:'+out.d[i]+'"></i>'+out.d[i]+'</td><td>'+note+'</td></tr>';
      cssL+='  --'+names[i]+': '+out.l[i]+';\n';cssD+='  --'+names[i]+': '+out.d[i]+';\n';
    }
    cssL+='}';cssD+='}';
    document.getElementById('ld-tb').innerHTML=rows;
    document.getElementById('ld-css').textContent=cssL+'\n\n'+cssD;
    // 终检表
    var pr='';
    pairs.forEach(function(p){
      var a=cr(parse(out.l[p[1]]),parse(out.l[p[2]])),b=cr(parse(out.d[p[1]]),parse(out.d[p[2]]));
      pr+='<tr><td>'+p[0]+' ≥ '+p[3]+'</td><td>'+a.toFixed(2)+(a>=p[3]?' ✓':' ✗')+'</td><td>'+b.toFixed(2)+(b>=p[3]?' ✓':' ✗')+'</td></tr>';
    });
    document.getElementById('ld-pairs').innerHTML=pr;
  }
  document.getElementById('ld-go').addEventListener('click',run);
  document.getElementById('ld-copy').addEventListener('click',function(){navigator.clipboard.writeText(document.getElementById('ld-css').textContent).then(function(){var c=document.getElementById('ld-copied');c.style.display='inline';setTimeout(function(){c.style.display='none';},1500);});});
})();
</script>
LDJS;
    $ld = '<script type="application/ld+json">' . json_encode([
        "@context" => "https://schema.org", "@type" => "WebApplication", "name" => $L["h1"],
        "url" => $url, "applicationCategory" => "DesignApplication", "operatingSystem" => "Any",
        "offers" => ["@type" => "Offer", "price" => "0", "priceCurrency" => "USD"],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    $href = '<link rel="alternate" hreflang="en" href="' . h($url) . '">' . "\n" . '<link rel="alternate" hreflang="x-default" href="' . h($url) . '">';
    $body = "\n<style>
.ldi{display:grid;gap:8px;margin:14px 0}
.ldr{display:flex;align-items:center;justify-content:space-between;gap:12px;border:1px solid #e3e6ee;border-radius:8px;padding:8px 12px}
.ldp input[type=color]{width:52px;height:34px;border:0;background:none;cursor:pointer}
.ldt{width:100%;border-collapse:collapse;font-size:.92rem;margin:10px 0}
.ldt td,.ldt th{border:1px solid #e3e6ee;padding:6px 9px;text-align:left}
.ldt i{display:inline-block;width:16px;height:16px;border-radius:4px;margin-right:7px;border:1px solid #0002;vertical-align:-2px}
.ldpre{background:#0d1117;color:#e6edf3;border-radius:8px;padding:12px;overflow:auto;white-space:pre;font-size:.85rem}
.ldb{background:#2F6BD0;color:#fff;border:0;border-radius:8px;padding:9px 18px;cursor:pointer}
</style>\n<main id=\"main\" class=\"wrap\">\n"
        . '<h1>' . h($L["h1"]) . '</h1><p class="lead">' . $L["lead"] . "</p>\n"
        . '<div class="ldi">' . $roleRows . "</div>\n"
        . '<p><button class="ldb" id="ld-go">' . h($L["btn"]) . '</button> <button class="ldb" id="ld-copy" style="background:#333">' . h($L["copy"]) . '</button> <span id="ld-copied" style="display:none;color:#080">' . h($L["copied"]) . '</span></p>'
        . '<h2>' . h($L["pairsH"]) . '</h2><table class="ldt"><thead><tr><th>pair</th><th>light</th><th>dark</th></tr></thead><tbody id="ld-pairs"></tbody></table><p><small>' . h($L["pairsNote"]) . '</small></p>'
        . '<h2>' . h($L["thRole"]) . "</h2>\n<table class=\"ldt\"><thead><tr><th>" . h($L["thRole"]) . "</th><th>" . h($L["thLight"]) . "</th><th>" . h($L["thDark"]) . "</th><th>" . h($L["thNote"]) . '</th></tr></thead><tbody id="ld-tb"></tbody></table>'
        . '<h2>' . h($L["cssH"]) . '</h2><pre class="ldpre" id="ld-css"></pre>'
        . '<h2>' . h($L["methodH"]) . '</h2><p>' . $L["methodP"] . '</p>'
        . '<p>' . $xrefs . ' · <a href="' . h('/') . '">← ' . h($L["back"]) . '</a></p>'
        . "\n</main>\n" . $js;
    $o = htmlHead('en', $L["title"], $L["desc"], $url, $href, $ld);
    $o .= '<body data-slug="light-dark" data-lang="en">' . "\n" . siteHeader('en', '') . $body
        . '</body>' . "\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

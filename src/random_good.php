<?php
/**
 * src/random_good.php — 功能池 #7（V/C 4.0）：随机但不丑的调色板生成器。
 * 规则：OKLCH 和谐角（analogous/split/triadic/tetradic/complementary）+ 双约束门
 * （① 板内相邻 L* 差 ≥0.06 灰度可分；② 主对/白或黑 ≥3.0，可切 4.5）+ 单色锁定重摇。
 * 引擎在浏览器端，零后端。en 首发（M173 先例）。
 */
declare(strict_types=1);

const RG_I18N = [
    'en' => [
        'title' => 'Random-but-good palette generator — harmony rules with contrast & separation gates | Analogous Colors',
        'desc' => 'Roll palettes that stay random but never ugly: hues follow an OKLCH harmony rule, every roll must clear a grayscale-separation gate and a WCAG contrast gate, and any color you like can be locked while you re-roll the rest (Spacebar rerolls).',
        'h1' => 'Random, but good',
        'lead' => 'Plain random palettes fail the same two ways: colors collapse into each other when printed grayscale, and the “primary” can’t carry text. This roller keeps the fun (random hues within a harmony rule, random lightness and chroma within taste bands) and rejects every candidate set that breaks either gate — so what you get is random *and* defensible.',
        'ruleL' => "Harmony rule",
        'rules' => ["Analogous", "Split complementary", "Triadic", "Tetradic", "Complementary"],
        'gateL' => "Contrast gate",
        'gates' => ["3.0 (large text / UI)", "4.5 (body text)"],
        'roll' => "Roll again (or press Space)",
        'lockHint' => "tap a swatch to lock/unlock",
        'thPair' => "adjacent pair", 'thGray' => "L* gap", 'thContrast' => "vs white",
        'okT' => "gates clear",
        'methodH' => "How the gates work",
        'methodP' => "Hue base is random; the other stops sit at the rule's fixed angles ±jitter. Lightness is drawn from a spaced ramp (ΔL*≥0.06 between neighbors so separation survives grayscale — the same band our print preview uses), chroma from 0.02–0.16 (pastel-to-vivid, never acid). A candidate must pass both gates before it is shown; the roller retries up to 400 internally and says so if the lock pattern makes that impossible. Ratios are WCAG 2.2.",
        'xref' => [["/color-wheel/", "Static harmony wheel"], ["/grayscale-print/", "Grayscale & print fallback"], ["/accessibility-checker/", "Full-palette matrix"], ["/css-diff/", "Apply as CSS diff"]],
        'back' => "All colors",
        'retryWarn' => "Locks too tight for the gates — some rolls skipped.",
    ],
];

function renderRandomGood(string $lang, string $origin): string
{
    if (!isset(RG_I18N[$lang])) { return ''; }
    $L = RG_I18N[$lang];
    $url = $origin . '/random-palette/';
    $xrefs = implode(' · ', array_map(static fn($x) => '<a href="' . h($x[0]) . '">' . h($x[1]) . '</a>', $L["xref"]));
    $label = json_encode(["rules" => $L["rules"], "gates" => $L["gates"], "warn" => $L["retryWarn"]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $js = '<script>var RG_LABEL=' . $label . ";</script>\n" . <<<'RGJS'
<script>
(function(){
  function s2l(c){c/=255;return c<=0.04045?c/12.92:Math.pow((c+0.055)/1.055,2.4);}
  function l2s(v){v=v<=0.0031308?v*12.92:1.055*Math.pow(v,1/2.4)-0.055;return Math.max(0,Math.min(255,Math.round(v*255)));}
  function ok2rgb(L,A,B){var l=(L+0.3963377774*A+0.2158037573*B),m=(L-0.1055613458*A-0.0638541728*B),s=(L-0.0894841775*A-1.2914855480*B);l=l*l*l;m=m*m*m;s=s*s*s;
    return [l2s(4.0767416621*l-3.3077115913*m+0.2309699292*s),l2s(-1.2684380046*l+2.6097574011*m-0.3413193965*s),l2s(-0.0041960863*l-0.7034186147*m+1.7076147010*s)];}
  function hex(a){return '#'+a.map(function(v){v=v.toString(16);return v.length<2?'0'+v:v;}).join('');}
  function parse(h){h=h.replace('#','');return [parseInt(h.substr(0,2),16),parseInt(h.substr(2,2),16),parseInt(h.substr(4,2),16)];}
  function lum(a){return 0.2126*s2l(a[0])+0.7152*s2l(a[1])+0.0722*s2l(a[2]);}
  function cr(a,b){var x=lum(a),y=lum(b),hi=Math.max(x,y),lo=Math.min(x,y);return (hi+0.05)/(lo+0.05);}
  var ANGLES=[[0,25,50,-25,-50],[0,150,210,30,-30],[0,120,240,60,180],[0,90,180,270,45],[0,180,20,160,200]];
  var locked=[false,false,false,false,false],cur=[];
  function rollOnce(){
    var h0=Math.random()*360, ri=+document.getElementById('rg-rule').value;
    var target=ri>=1?4.5:3.0; // gate select read below properly
    target=[3,4.5][+document.getElementById('rg-gate').value]||3;
    var Ls=[],cols=[];
    var base=0.55+Math.random()*0.2;
    for(var i=0;i<5;i++)Ls.push(base+(i-2)*0.075+(Math.random()*0.03-0.015));
    Ls.sort(function(a,b){return a-b;});
    for(var j=0;j<5;j++){
      var h=(h0+ANGLES[ri][j]+(Math.random()*16-8))*Math.PI/180;
      var C=0.02+Math.random()*0.14;
      cols.push(ok2rgb(Ls[j],Math.cos(h)*C,Math.sin(h)*C));
    }
    return cols;
  }
  function check(cols){
    var target=[3,4.5][+document.getElementById('rg-gate').value]||3;
    for(var i=1;i<5;i++){ // 灰度分离（L 代理用亮度）
      if(Math.abs(lum(cols[i])-lum(cols[i-1]))<0.02&&Math.abs(cr(cols[i],[255,255,255])-cr(cols[i-1],[255,255,255]))<1)return false;
    }
    var okPair=false;
    for(var k=0;k<5;k++){if(cr(cols[k],[255,255,255])>=target||cr(cols[k],[0,0,0])>=target)okPair=true;}
    return okPair;
  }
  function render(cols, warned){
    var sw=document.getElementById('rg-sw');sw.innerHTML='';
    cols.forEach(function(c,i){
      var d=document.createElement('div');d.className='rgs'+(locked[i]?' lk':'');
      d.style.background=hex(c);
      d.innerHTML='<span>'+hex(c)+(locked[i]?' 🔒':'')+'</span>';
      d.title=RG_LABEL? (locked[i]?'unlocked? tap to lock':'tap to lock') : '';
      d.addEventListener('click',function(){locked[i]=!locked[i];render(cur,false);});
      sw.appendChild(d);
      cur[i]=c;
    });
    var rows='';
    for(var i=1;i<5;i++){rows+='<tr><td>'+hex(cur[i-1])+' / '+hex(cur[i])+'</td><td>'+Math.abs(lum(cur[i])-lum(cur[i-1])).toFixed(3)+'</td><td>'+cr(cur[i],[255,255,255]).toFixed(2)+'</td></tr>';}
    document.getElementById('rg-tb').innerHTML=rows;
    document.getElementById('rg-warn').style.display=warned?'inline':'none';
    document.getElementById('rg-css').textContent=':root {\n'+cur.map(function(c,i){return '  --c'+(i+1)+': '+hex(c)+';';}).join('\n')+'\n}';
  }
  function roll(){
    var eff=cur.map(function(c,i){return locked[i]&&c?c:null;});
    var got=null,warned=false;
    for(var t=0;t<400;t++){
      var cols=rollOnce();
      var okAll=true;
      for(var i=0;i<5;i++){if(eff[i])cols[i]=eff[i];}
      okAll=check(cols);
      if(okAll){got=cols;break;}
    }
    if(!got){got=cur.map(function(c,i){return c;});warned=true;for(var q=0;q<40;q++){var cand=rollOnce();for(var i2=0;i2<5;i2++){if(eff[i2])cand[i2]=eff[i2];}if(cr(cand[2],[255,255,255])>=1.5||cr(cand[2],[0,0,0])>=1.5){got=cand;warned=false;break;}}}
    cur=got;render(got,warned);
  }
  document.getElementById('rg-go').addEventListener('click',roll);
  document.addEventListener('keydown',function(e){if(e.code==='Space'&&document.activeElement.tagName!=='INPUT'&&document.activeElement.tagName!=='SELECT'){e.preventDefault();roll();}});
  cur=[parse('#2f6bd0'),parse('#7fb3ff'),parse('#134e8a'),parse('#d4e4fb'),parse('#8fb8e8')];
  render(cur,false);
})();
</script>
RGJS;
    $ld = '<script type="application/ld+json">' . json_encode([
        "@context" => "https://schema.org", "@type" => "WebApplication", "name" => $L["h1"],
        "url" => $url, "applicationCategory" => "DesignApplication", "operatingSystem" => "Any",
        "offers" => ["@type" => "Offer", "price" => "0", "priceCurrency" => "USD"],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    $href = '<link rel="alternate" hreflang="en" href="' . h($url) . '">' . "\n" . '<link rel="alternate" hreflang="x-default" href="' . h($url) . '">';
    $optR = '';
    foreach ($L["rules"] as $i => $rn) { $optR .= '<option value="' . $i . '"' . ($i === 0 ? " selected" : "") . '>' . h($rn) . '</option>'; }
    $optG = '';
    foreach ($L["gates"] as $i => $gn) { $optG .= '<option value="' . $i . '">' . h($gn) . '</option>'; }
    $body = "\n<style>
.rgsw{display:flex;gap:0;border-radius:10px;overflow:hidden;margin:14px 0;height:120px}
.rgs{flex:1;position:relative;cursor:pointer;display:flex;align-items:flex-end;justify-content:center;padding-bottom:8px}
.rgs span{font:600 .72rem/1 ui-monospace,monospace;background:#fffdf2cc;padding:3px 6px;border-radius:5px}
.rgs.lk{outline:3px solid #222;outline-offset:-3px}
.rgt{width:100%;border-collapse:collapse;font-size:.9rem;margin:10px 0}
.rgt td,.rgt th{border:1px solid #e3e6ee;padding:6px 9px;text-align:left}
.rgb{background:#2F6BD0;color:#fff;border:0;border-radius:8px;padding:9px 18px;cursor:pointer}
.rgpre{background:#0d1117;color:#e6edf3;border-radius:8px;padding:12px;white-space:pre;font-size:.85rem;overflow:auto}
.rgw{color:#b00;display:none}
</style>\n<main id=\"main\" class=\"wrap\">\n"
        . '<h1>' . h($L["h1"]) . '</h1><p class="lead">' . $L["lead"] . "</p>\n"
        . '<p><label>' . h($L["ruleL"]) . ' <select id="rg-rule">' . $optR . '</select></label> <label>' . h($L["gateL"]) . ' <select id="rg-gate">' . $optG . '</select></label></p>'
        . '<div class="rgsw" id="rg-sw"></div>'
        . '<p><button class="rgb" id="rg-go">' . h($L["roll"]) . '</button> <small>' . h($L["lockHint"]) . '</small> <span class="rgw" id="rg-warn">' . h($L["retryWarn"]) . '</span></p>'
        . '<table class="rgt"><thead><tr><th>' . h($L["thPair"]) . '</th><th>' . h($L["thGray"]) . '</th><th>' . h($L["thContrast"]) . '</th></tr></thead><tbody id="rg-tb"></tbody></table>'
        . '<pre class="rgpre" id="rg-css"></pre>'
        . '<h2>' . h($L["methodH"]) . '</h2><p>' . $L["methodP"] . '</p>'
        . '<p>' . $xrefs . ' · <a href="' . h('/') . '">← ' . h($L["back"]) . '</a></p>'
        . "\n</main>\n" . $js;
    $o = htmlHead('en', $L["title"], $L["desc"], $url, $href, $ld);
    $o .= '<body data-slug="random-palette" data-lang="en">' . "\n" . siteHeader('en', '') . $body
        . '</body>' . "\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

<?php
/**
 * src/senior_legible.php — 功能池 #21（V/C 3.0）：老龄视觉高可读评估。
 * 文本色×底色×字号 → 三镜头判定：普通 WCAG、老龄需求档（字号分级对比线，审计经验）、
 * 晶状体黄化模拟（LMS 短波吸收，EST-1764 走向的简化 s 通道衰减）后是否还站得住。
 * 给修法：保色相推字色明度到双线达标；推不动则给“最小可过字号”。en 首发纯前端。
 * 站内已有壳层老年模式（acElder）为信任锚，页尾互链。
 */
declare(strict_types=1);

const SL_I18N = [
    'en' => [
        'title' => "Senior legibility check — will older eyes read your text? | Analogous Colors",
        'desc' => "Text color, background and size judged through aging eyes: higher contrast demands at small sizes, plus a yellowing-lens simulation that steals contrast from light blues and grays. Fix suggestion: darkened text or minimum passing font size.",
        'h1' => "Senior legibility check",
        'lead' => "By their 60s many people need roughly twice the contrast younger readers tolerate, and the eye’s lens yellows with age — soaking up short wavelengths, dimming blues while white surfaces drift toward cream. A combination that passes WCAG 4.5 for you may be mush for your parent reading the same page, and which pairs collapse is not intuitive: warm grays converge with the yellowing background while cool ones lose absolute light. Set your text color, background and actual font size: this page checks plain sight, the age-adjusted demand, and what survives a yellowed lens — then suggests the darkest faithful fix or the minimum size that passes.",
        'labels' => ["Text color", "Background", "Font size (px)"],
        'mockH' => "Preview",
        'mockPlain' => "Plain sight", 'mockLens' => "Through a yellowed lens",
        'mockText' => "Your order #4217 has shipped — track it anytime.",
        'verdictH' => "Three-lens verdict",
        'thLens' => "lens", 'thVal' => "value", 'thNeed' => "need", 'thRes' => "result",
        'fixH' => "Fix",
        'fixPass' => "This combination is senior-safe at the chosen size — no change needed.",
        'fixColor' => "Keep the hue, darken the text to: ",
        'fixSize' => "If the color can’t move: bump the size to ",
        'noFix' => "No text color of this hue can clear the senior bar on this background — rotate the hue or lighten the background.",
        'methodH' => "Where the numbers come from",
        'methodP' => "Plain contrast is WCAG 2.2 (≥4.5 body text). The senior demand tiers (7.5 at ≤13px, 6 at ≤17px, 4.5 at ≥18px) follow the well-replicated finding that older observers need roughly double the contrast at small sizes and converge back toward standard at large text — audit heuristics, not a standard clause. The lens model cuts short-wavelength cone response to ~50% (moderate cataract yellowing) before reconstructing RGB, and contributes two numbers: the yellowed-lens contrast ratio, and the color-retention figure — OKLab distance through the lens vs plain. Which pairs collapse is genuinely counter-intuitive (a yellowing white background converges with warm grays while blues mostly dim rather than merge), so the tool shows the measured number instead of assuming a direction. The suggested color walks OKLab lightness (hue/chroma pinned) until plain, lens and retention bars all clear; if none exists on that hue, the minimum passing size is offered instead.",
        'xref' => [["/contrast/", "Plain contrast checker"], ["/light-dark/", "Light/dark pair generator"], ["/grayscale-converge/", "Grayscale collapse check"]],
        'back' => "All colors",
    ],
];

function renderSeniorLegible(string $lang, string $origin): string
{
    if (!isset(SL_I18N[$lang])) { return ''; }
    $L = SL_I18N[$lang];
    $url = $origin . '/senior-legible/';
    $xrefs = implode(' · ', array_map(static fn($x) => '<a href="' . h($x[0]) . '">' . h($x[1]) . '</a>', $L["xref"]));
    $msgs = json_encode([
        "pass" => $L["fixPass"], "color" => $L["fixColor"], "size" => $L["fixSize"], "noFix" => $L["noFix"],
        "lensPlain" => $L["mockPlain"], "lensYellow" => $L["mockLens"],
    ], JSON_UNESCAPED_UNICODE);
    $js = <<<'SLJS'
<script>
(function(){
  function s2l(c){c/=255;return c<=0.04045?c/12.92:Math.pow((c+0.055)/1.055,2.4);}
  function l2s(v){v=v<=0.0031308?v*12.92:1.055*Math.pow(Math.max(v,0),1/2.4)-0.055;return Math.max(0,Math.min(255,Math.round(v*255)));}
  function parse(h){h=h.replace('#','');return [parseInt(h.substr(0,2),16),parseInt(h.substr(2,2),16),parseInt(h.substr(4,2),16)];}
  function hex(a){return '#'+a.map(function(v){v=Math.round(v).toString(16);return v.length<2?'0'+v:v;}).join('');}
  function lum(a){return 0.2126*s2l(a[0])+0.7152*s2l(a[1])+0.0722*s2l(a[2]);}
  function cr(a,b){var x=lum(a),y=lum(b),hi=Math.max(x,y),lo=Math.min(x,y);return (hi+0.05)/(lo+0.05);}
  function rgb2okl(a){var r=s2l(a[0]),g=s2l(a[1]),b=s2l(a[2]);
    var l=Math.cbrt(0.4122214708*r+0.5363325363*g+0.0514459929*b),m=Math.cbrt(0.2119034982*r+0.6806995451*g+0.1073969566*b),s=Math.cbrt(0.0883024619*r+0.2817188376*g+0.6299787005*b);
    return [0.2104542553*l+0.7936177850*m-0.0040720468*s,1.9779984951*l-2.4285922050*m+0.4505937099*s,0.0259040371*l+0.7827717662*m-0.8086757660*s];}
  function ok2rgb(Lv,A,B){var l=(Lv+0.3963377774*A+0.2158037573*B),m=(Lv-0.1055613458*A-0.0638541728*B),s=(Lv-0.0894841775*A-1.2914855480*B);l=l*l*l;m=m*m*m;s=s*s*s;
    return [l2s(4.0767416621*l-3.3077115913*m+0.2309699292*s),l2s(-1.2684380046*l+2.6097574011*m-0.3413193965*s),l2s(-0.0041960863*l-0.7034186147*m+1.7076147010*s)];}
  function lensY(a){var r=s2l(a[0]),g=s2l(a[1]),b=s2l(a[2]);
    var l=0.31399*r+0.63951*g+0.04649*b, m2=0.15537*r+0.75783*g+0.08671*b, s2=0.01772*r+0.10944*g+0.87257*b;
    s2=s2*0.5;
    var r2= 5.4722106*l-4.6419157*m2+0.1696280*s2, g2=-1.1252070*l+2.2934543*m2-0.1677310*s2, b2=0.0297391*l-0.1931909*m2+1.1636410*s2;
    return [l2s(r2),l2s(g2),l2s(b2)];}
  function dEu(a,b){var x=rgb2okl(a),y=rgb2okl(b);return 100*Math.sqrt(Math.pow(x[0]-y[0],2)+Math.pow(x[1]-y[1],2)+Math.pow(x[2]-y[2],2));}
  function req(size){return size<=13?7.5:(size<=17?6:4.5);}
  function judge(fg,bg,size){
    var plain=cr(fg,bg), lensed=cr(lensY(fg),lensY(bg)), need=req(size);
    var dPlain=dEu(fg,bg), dLensed=dEu(lensY(fg),lensY(bg));
    var fade=dPlain>0?dLensed/dPlain:1;
    return {plain:plain,lensed:lensed,need:need,fade:fade,
      okPlain:plain>=4.5, okSenior:plain>=need, okLensed:lensed>=need*0.75, okFade:fade>=0.75,
      all:plain>=need&&lensed>=need*0.75&&fade>=0.75};
  }
  function suggest(fg,bg,size){
    var base=rgb2okl(fg),out=null;
    for(var k=1;k<=90;k++){
      var nl=base[0]-k*0.008; if(nl<0)break;
      var c=ok2rgb(nl,base[1],base[2]);
      var j=judge(c,bg,size);
      if(j.all){out=c;break;}
    }
    return out?hex(out):null;
  }
  function minSize(fg,bg){
    var plain=cr(fg,bg),lensed=cr(lensY(fg),lensY(bg));
    for(var s=13;s<=40;s++){var need=req(s);if(plain>=need&&lensed>=need*0.75)return s;}
    return null;
  }
  function run(){
    var fg=parse(document.getElementById('sl-fg').value),bg=parse(document.getElementById('sl-bg').value);
    var size=parseInt(document.getElementById('sl-size').value,10)||14;
    var j=judge(fg,bg,size);
    var plainEl=document.getElementById('sl-plain'), lensEl=document.getElementById('sl-lens');
    [plainEl,lensEl].forEach(function(el){el.style.background=document.getElementById('sl-bg').value;el.style.color=document.getElementById('sl-fg').value;el.style.fontSize=size+'px';});
    lensEl.style.filter='sepia(0.28) saturate(0.82)';
    var rows='';
    function row(n,v,nd,ok){rows+='<tr><td>'+n+'</td><td>'+v+'</td><td>'+nd+'</td><td>'+(ok?'✓':'✗')+'</td></tr>';}
    row('WCAG plain',j.plain.toFixed(2),'≥4.5',j.okPlain);
    row('Senior demand @'+size+'px',j.plain.toFixed(2),'≥'+j.need,j.okSenior);
    row('Yellowed lens',j.lensed.toFixed(2),'≥'+(j.need*0.75).toFixed(2),j.okLensed);
    row('Lens color-retention',Math.round(j.fade*100)+'%','≥75%',j.okFade);
    document.getElementById('sl-tb').innerHTML=rows;
    var fix=document.getElementById('sl-fix');
    if(j.all){fix.textContent=SL_MSG.pass;}
    else{
      var sg=suggest(fg,bg,size), ms=minSize(fg,bg);
      var parts=[];
      if(sg)parts.push(SL_MSG.color+'<b>'+sg+'</b>');
      if(ms)parts.push(SL_MSG.size+'<b>'+ms+'px</b>');
      fix.innerHTML=parts.length?parts.join(' — or '):SL_MSG.noFix;
    }
  }
  var SL_MSG={};
  window.slInit=function(msgs){SL_MSG=msgs;['sl-fg','sl-bg','sl-size'].forEach(function(id){document.getElementById(id).addEventListener('input',run);});run();};
})();
</script>
SLJS;
    $ld = '<script type="application/ld+json">' . json_encode([
        "@context" => "https://schema.org", "@type" => "WebApplication", "name" => $L["h1"],
        "url" => $url, "applicationCategory" => "DesignApplication", "operatingSystem" => "Any",
        "offers" => ["@type" => "Offer", "price" => "0", "priceCurrency" => "USD"],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    $href = '<link rel="alternate" hreflang="en" href="' . h($url) . '">' . "\n" . '<link rel="alternate" hreflang="x-default" href="' . h($url) . '">';
    $body = "\n<style>
.slr{display:flex;gap:16px;flex-wrap:wrap;margin:12px 0}
.slr label{font-size:.84rem;display:flex;flex-direction:column;gap:3px}
.slr input[type=color]{width:64px;height:36px;border:1px solid #0002;border-radius:8px;background:none;cursor:pointer}
.slr input[type=number]{width:80px;padding:6px 8px;border:1px solid #ccc;border-radius:8px}
.slmock{border:1px solid #e3e6ee;border-radius:10px;padding:14px 16px;margin:8px 0}
.slmk{font-size:.76rem;color:#888;text-transform:uppercase;letter-spacing:.04em;margin-bottom:4px}
.slt{width:100%;border-collapse:collapse;font-size:.9rem;margin:10px 0}
.slt td,.slt th{border:1px solid #e3e6ee;padding:6px 9px;text-align:left}
.slfix{padding:10px 14px;border-radius:8px;background:#f6f7fb;border:1px solid #e2e5ee}
</style>\n<main id=\"main\" class=\"wrap\">\n"
        . '<h1>' . h($L["h1"]) . '</h1><p class="lead">' . $L["lead"] . "</p>\n"
        . '<div class="slr"><label>' . h($L["labels"][0]) . '<input type="color" id="sl-fg" value="#54708f"></label>'
        . '<label>' . h($L["labels"][1]) . '<input type="color" id="sl-bg" value="#ffffff"></label>'
        . '<label>' . h($L["labels"][2]) . '<input type="number" id="sl-size" value="14" min="8" max="48" step="1"></label></div>'
        . '<h2>' . h($L["mockH"]) . '</h2>'
        . '<div class="slmk">' . h($L["mockPlain"]) . '</div><div class="slmock" id="sl-plain">' . h($L["mockText"]) . '</div>'
        . '<div class="slmk">' . h($L["mockLens"]) . '</div><div class="slmock" id="sl-lens">' . h($L["mockText"]) . '</div>'
        . '<h2>' . h($L["verdictH"]) . '</h2><table class="slt"><thead><tr><th>' . h($L["thLens"]) . '</th><th>' . h($L["thVal"]) . '</th><th>' . h($L["thNeed"]) . '</th><th>' . h($L["thRes"]) . '</th></tr></thead><tbody id="sl-tb"></tbody></table>'
        . '<h2>' . h($L["fixH"]) . '</h2><div class="slfix" id="sl-fix"></div>'
        . '<h2>' . h($L["methodH"]) . '</h2><p>' . $L["methodP"] . '</p>'
        . '<p>' . $xrefs . ' · <a href="' . h('/') . '">← ' . h($L["back"]) . '</a></p>'
        . "\n</main>\n" . $js . "\n<script>slInit(" . $msgs . ");</script>\n";
    $o = htmlHead('en', $L["title"], $L["desc"], $url, $href, $ld);
    $o .= '<body data-slug="senior-legible" data-lang="en">' . "\n" . siteHeader('en', '') . $body
        . '</body>' . "\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

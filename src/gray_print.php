<?php
/**
 * src/gray_print.php — 功能池 #11（V/C 4.0，八站真空）：灰度/印刷回退预览。
 * 贴一组颜色 → 看它们变成灰度/高对比打印后还有哪些彼此分得开；
 * 判据=L* 明度差对（灰度下人眼分辨阈 ≈ ΔL* 0.10–0.12 经验带，页内写明口径）。
 * en 首发（M173 先例）。纯前端。
 */
declare(strict_types=1);

const GP_I18N = [
    'en' => [
        'title' => 'Grayscale & print fallback preview — does your palette survive black-and-white? | Analogous Colors',
        'desc' => 'Paste your colors, see them converted to grayscale and a high-contrast print approximation, with every pair that collides once hue is gone. Chart and form colors often depend on hue alone — this shows which separations vanish without it.',
        'h1' => 'Grayscale & print fallback preview',
        'lead' => 'A lot of “accessible” palettes pass contrast only because a red bar sits next to a green one: different hue, nearly identical lightness. Photocopy, fax, economical printing, some color-blind viewers, monochrome e-ink — the same failure shows up everywhere hue is stripped. Paste the colors that appear side by side; this page grayscales them and flags every pair whose lightness gap is too small to survive.',
        'ph' => "#e6194b\n#3cb44b\n#4363d8\n#f58231",
        'btn' => 'Check the grays',
        'swH' => 'Row by row: original → grayscale',
        'collH' => 'Colliding pairs (after grayscale)',
        'okH' => 'Surviving separations',
        'thPair' => 'pair',
        'thL' => 'L* gap (gray)',
        'thVerd' => 'verdict',
        'collide' => 'collide',
        'tight' => 'tight',
        'safe' => 'distinct',
        'fixH' => 'What to do about a collision',
        'fixP' => 'Don’t chase hue distance — chase lightness distance. Push one of the two colors toward white or black (keep its hue, change its L* by at least ~12–15 points) until the gray row separates; the contrast-target scale generator can pin an exact L*. Beyond color: add a second channel — pattern, icon, ordering, or label text. Any chart that reads correctly grayscale reads correctly for everyone.',
        'thHold' => 'Separation rule used here',
        'thHoldP' => 'Judged on CIELAB L* (D65, 0–100): gap < 8 flagged as collide, 8–12 as tight, > 12 as distinct — a practical band from print/copier experience, not a standard. sRGB luminance-based gray (0.2126R+0.7152G+0.0722B) is shown; perceptual lightness L* decides.',
        'count' => 'colors · pairs checked',
        'xref' => [['/families/red/', 'Lightness spread inside a hue family'], ['/color-scale/', 'Contrast-target scale generator'], ['/audit-report/', 'Export an audit for the whole palette'], ['/cvd-viewer/', 'Color-vision simulation']],
        'back' => 'All colors',
    ],
];

function renderGrayPrint(string $lang, string $origin): string
{
    if (!isset(GP_I18N[$lang])) { return ''; }
    $L = GP_I18N[$lang];
    $url = $origin . '/grayscale-print/';
    $xrefs = implode(' · ', array_map(static fn($x) => '<a href="' . h($x[0]) . '">' . h($x[1]) . '</a>', $L["xref"]));
    $js = <<<'GPJS'
<script>
(function(){
  function parse(s){s=(s||"").trim();if(!s)return null;if(!window.CSS||!CSS.supports||!CSS.supports('color',s))return null;
    var cv=document.createElement('canvas');cv.width=cv.height=1;var cx=cv.getContext('2d',{willReadFrequently:true});
    cx.fillStyle='#000000';cx.fillStyle=s;cx.fillRect(0,0,1,1);var d=cx.getImageData(0,0,1,1).data;
    if(d[3]===0)return null;return [d[0],d[1],d[2]];}
  function lin(c){c/=255;return c<=0.04045?c/12.92:Math.pow((c+0.055)/1.055,2.4);}
  function labL(a){var Y=lin(a[0])*0.2126+lin(a[1])*0.7152+lin(a[2])*0.0722;return Y>0.008856?1.16*Math.pow(Y,1/3)-0.16:4.5134*Y;}
  function grayHex(a){var Y=0.2126*a[0]+0.7152*a[1]+0.0722*a[2];var v=Math.round(Y);return '#'+[v,v,v].map(function(x){return (x<16?'0':'')+x.toString(16);}).join('');}
  function esc(s){return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');}
  document.getElementById('gp-go').addEventListener('click',function(){
    var src=(document.getElementById('gp-in').value||"").split(/\r?\n/),cols=[];
    src.forEach(function(line){var a=parse(line);if(a)cols.push({raw:line.trim(),a:a});});
    var sw=document.getElementById('gp-sw'),list=document.getElementById('gp-list'),verdict=document.getElementById('gp-verdict'),cnt=document.getElementById('gp-count');
    if(cols.length<2){sw.innerHTML='';list.innerHTML='';verdict.textContent='Add at least two recognizable colors.';cnt.textContent='';return;}
    sw.innerHTML=cols.map(function(c){return '<div style="display:flex;gap:0;margin:3px 0;align-items:center"><span title="'+esc(c.raw)+'" style="width:70px;height:34px;background:'+esc(c.raw)+';border:1px solid #0002;border-radius:6px 0 0 6px"></span><span style="width:70px;height:34px;background:'+grayHex(c.a)+';border:1px solid #0002;border-left:0;border-radius:0 6px 6px 0"></span><code style="margin-left:8px;font-size:.82rem">'+esc(c.raw)+' → L* '+(labL(c.a)*100).toFixed(1)+'</code></div>';}).join('');
    var rows=[],n=0;
    for(var i=0;i<cols.length;i++)for(var j=i+1;j<cols.length;j++){
      n++;var d=Math.abs(labL(cols[i].a)-labL(cols[j].a));
      var v=d<0.08?0:(d<0.12?1:2);
      rows.push({d:d,v:v,a:cols[i].raw,b:cols[j].raw});
    }
    rows.sort(function(x,y){return x.d-y.d;});
    var vTxt=['<span style="color:#c00">'+'collide'+'</span>','<span style="color:#b60">'+'tight'+'</span>','<span style="color:#070">'+'distinct'+'</span>'];
    list.innerHTML=rows.map(function(r){return '<tr><td>'+esc(r.a)+' / '+esc(r.b)+'</td><td>'+ (r.d*100).toFixed(1) +'</td><td>'+vTxt[r.v]+'</td></tr>';}).join('');
    var bad=rows.filter(function(r){return r.v<2;}).length;
    verdict.textContent=bad?(' '+bad+'/'+n+' pairs do not survive grayscale — see the flagged rows above.')
                          :(' All '+n+' pairs keep a lightness gap — this palette survives black-and-white.');
    cnt.textContent=cols.length+' colors · '+n+' pairs checked';
  });
})();
</script>
GPJS;
    $ld = '<script type="application/ld+json">' . json_encode([
        "@context" => "https://schema.org", "@type" => "WebApplication", "name" => $L["h1"],
        "url" => $url, "applicationCategory" => "DesignApplication", "operatingSystem" => "Any",
        "offers" => ["@type" => "Offer", "price" => "0", "priceCurrency" => "USD"],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    $href = '<link rel="alternate" hreflang="en" href="' . h($url) . '">' . "\n" . '<link rel="alternate" hreflang="x-default" href="' . h($url) . '">';
    $body = "\n<style>
.gpi textarea{width:100%;min-height:130px;font-family:ui-monospace,monospace;padding:10px;border:1px solid #ccc;border-radius:8px;box-sizing:border-box}
.gpt{width:100%;border-collapse:collapse;font-size:.9rem;margin:10px 0}
.gpt td,.gpt th{border:1px solid #e3e6ee;padding:6px 9px;text-align:left}
.gpbtn{background:#2F6BD0;color:#fff;border:0;border-radius:8px;padding:9px 18px;font-size:1rem;cursor:pointer}
.gpbtn:hover{background:#2559b0}
.gpv{font-size:1.02rem;padding:10px 14px;border-radius:8px;background:#f6f7fb;border:1px solid #e2e5ee;margin:10px 0}
</style>\n<main id=\"main\" class=\"wrap\">\n"
        . '<h1>' . h($L["h1"]) . '</h1>' . "\n<p class=\"lead\">" . $L["lead"] . "</p>\n"
        . '<div class="gpi"><textarea id="gp-in" placeholder="' . h($L["ph"]) . '"></textarea></div>'
        . '<p><button class="gpbtn" id="gp-go">' . h($L["btn"]) . '</button> <span id="gp-count" style="color:#666;font-size:.9rem"></span></p>'
        . '<p class="gpv" id="gp-verdict">—</p>'
        . '<h2>' . h($L["swH"]) . '</h2><div id="gp-sw"></div>'
        . '<h2>' . h($L["collH"]) . ' / ' . h($L["okH"]) . '</h2>'
        . '<table class="gpt"><thead><tr><th>' . h($L["thPair"]) . '</th><th>' . h($L["thL"]) . '</th><th>' . h($L["thVerd"]) . '</th></tr></thead><tbody id="gp-list"></tbody></table>'
        . '<h2>' . h($L["fixH"]) . '</h2><p>' . $L["fixP"] . '</p>'
        . '<h2>' . h($L["thHold"]) . '</h2><p>' . $L["thHoldP"] . '</p>'
        . '<p>' . $xrefs . ' · <a href="' . h('/') . '">← ' . h($L["back"]) . '</a></p>'
        . "\n</main>\n" . $js;
    $o = htmlHead('en', $L["title"], $L["desc"], $url, $href, $ld);
    $o .= '<body data-slug="grayscale-print" data-lang="en">' . "\n" . siteHeader('en', '') . $body
        . '</body>' . "\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

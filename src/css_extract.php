<?php
/**
 * src/css_extract.php — 功能池 #5（V/C 3.0，八站无此入口）：粘贴 CSS 文本，抽出全部颜色
 * 按使用频次归类成板。接手祖传样式表的人：哪几支色在统治这套 UI，一眼看清。
 * 归一口径：#abc→#aabbcc、8位取前6、rgb()/hsl() 转 hex、CSS 颜色名经浏览器解析归 hex；
 * 同名异写合并计数（#FFF 与 white 与 rgb(255,255,255) 同桶）。en 首发（M173 先例）。纯前端。
 */
declare(strict_types=1);

const CX_I18N = [
    'en' => [
        'title' => "CSS color extractor — paste a stylesheet, get its real palette ranked by use | Analogous Colors",
        'desc' => "Paste any CSS (or a theme file, or a dump from devtools): every hex, rgb(), hsl() and named color is parsed, normalized and counted. See which colors actually run your UI, how many distinct ones hide behind aliases, and what a top-five palette out of it looks like.",
        'h1' => "CSS color extractor",
        'lead' => "Inherited stylesheets lie in two directions: comments say “brand blue” while forty shades of it shipped, and near-duplicates (#fff, white, rgb(255,255,255)) hide how small a palette really is. This flattens all of it — format-normalized, case-folded, alpha ignored for counting — into a ranked table: color, uses, first lines where it appears. From the ranking you get the real palette, not the intended one.",
        'ph' => ".btn { background: #2f6bd0; border: 1px solid rgb(47,107,208); }\na:hover { color: rebeccapurple }\n:root { --bg: #fff; }",
        'btn' => "Extract colors",
        'thColor' => "color", 'thUses' => "uses", 'thForms' => "written as", 'thLines' => "first lines",
        'empty' => "No parseable colors found — paste CSS, SCSS values, or a :root block.",
        'topH' => "The palette it actually uses",
        'topNote' => "Top 5 by use count — these five usually cover 80% of a real UI.",
        "cssH" => "As CSS custom properties",
        "copy" => "copy", "copied" => "copied ✓",
        "statsH" => "Findings",
        "methodH" => "Normalization rules",
        "methodP" => "Case folded; 3-digit hex expanded; 8-digit takes its RGB part; rgb()/rgba() from numbers or percentages; hsl()/hsla()/hwb()/lab()/oklch() resolved through the browser's own color engine; named colors resolved the same way — all landing on one 6-digit hex bucket. Alpha channels are listed but not split into separate colors. Counts are occurrences in the pasted text, not DOM usage.",
        'xref' => [["/bulk-converter/", "Bulk format converter"], ["/css-diff/", "Ship changes as CSS diff"], ["/accessibility-checker/", "Check the extracted palette"]],
        'back' => "All colors",
    ],
];

function renderCssExtract(string $lang, string $origin): string
{
    if (!isset(CX_I18N[$lang])) { return ''; }
    $L = CX_I18N[$lang];
    $url = $origin . '/css-color-extract/';
    $xrefs = implode(' · ', array_map(static fn($x) => '<a href="' . h($x[0]) . '">' . h($x[1]) . '</a>', $L["xref"]));
    $js = <<<'CXJS'
<script>
(function(){
  function normColor(tok){
    if(!window.CSS||!CSS.supports||!CSS.supports('color',tok))return null;
    var cv=document.createElement('canvas');cv.width=cv.height=1;var cx=cv.getContext('2d',{willReadFrequently:true});
    cx.fillStyle='#000000';cx.fillStyle=tok;cx.fillRect(0,0,1,1);var d=cx.getImageData(0,0,1,1).data;
    if(d[3]===0)return null;
    return '#'+[d[0],d[1],d[2]].map(function(v){v=v.toString(16);return v.length<2?'0'+v:v;}).join('');
  }
  function extract(text){
    var counts={},forms={},lines={};
    var linesArr=text.split(/\r?\n/);
    var re=/#(?:[0-9a-fA-F]{3,8})\b|rgba?\([^)]*\)|hsla?\([^)]*\)|hwb\([^)]*\)|lab\([^)]*\)|lch\([^)]*\)|oklab\([^)]*\)|oklch\([^)]*\)|\b[a-zA-Z]{3,}\b/g;
    linesArr.forEach(function(line,li){
      var m,local=0;
      while((m=re.exec(line))!==null){
        var tok=m[0];
        var isHex=/^#/.test(tok), isFn=/^[a-z]+\(/i.test(tok);
        if(!isHex&&!isFn&&!/^(red|blue|green|white|black|gray|grey|orange|purple|teal|navy|gold|silver|pink|brown|lime|aqua|fuchsia|olive|maroon|cyan|magenta|indigo|violet|coral|salmon|crimson|beige|ivory|khaki|plum|orchid|turquoise|tan|wheat|linen|snow|chrome|transparent|rebeccapurple)$/i.test(tok)){continue;}
        var n=normColor(tok);
        if(!n)continue;
        counts[n]=(counts[n]||0)+1;
        if(!forms[n])forms[n]={};
        forms[n][tok.toLowerCase().replace(/\s+/g,'')]=1;
        if(!lines[n])lines[n]=li+1;
      }
      re.lastIndex=0;
    });
    return {counts:counts,forms:forms,lines:lines};
  }
  function run(){
    var text=document.getElementById('cx-in').value||"";
    var r=extract(text);
    var keys=Object.keys(r.counts).sort(function(a,b){return r.counts[b]-r.counts[a];});
    var tb=document.getElementById('cx-tb'),tot=0;
    keys.forEach(function(k){tot+=r.counts[k];});
    if(!keys.length){tb.innerHTML='';document.getElementById('cx-empty').style.display='block';document.getElementById('cx-top').innerHTML='';document.getElementById('cx-css').textContent='';document.getElementById('cx-stats').textContent='';return;}
    document.getElementById('cx-empty').style.display='none';
    tb.innerHTML=keys.map(function(k,i){
      var fs=Object.keys(r.forms[k]).slice(0,3).join(', ');
      return '<tr><td><i style="background:'+k+'"></i>'+k+'</td><td>'+r.counts[k]+'</td><td>'+fs+'</td><td>L'+r.lines[k]+'</td></tr>';
    }).join('');
    var top=keys.slice(0,5);
    document.getElementById('cx-top').innerHTML=top.map(function(k){return '<span class="cxt" style="background:'+k+'">'+k+' ×'+r.counts[k]+'</span>';}).join(' ');
    document.getElementById('cx-css').textContent=':root {\n'+top.map(function(k,i){return '  --c'+(i+1)+': '+k+';';}).join('\n')+'\n}';
    var share=tot?((keys.slice(0,5).reduce(function(s,k){return s+r.counts[k];},0)/tot)*100).toFixed(0):0;
    document.getElementById('cx-stats').textContent=keys.length+' distinct colors, '+tot+' uses; top 5 cover '+share+'% of them.';
  }
  document.getElementById('cx-go').addEventListener('click',run);
  document.getElementById('cx-copy').addEventListener('click',function(){navigator.clipboard.writeText(document.getElementById('cx-css').textContent).then(function(){var c=document.getElementById('cx-copied');c.style.display='inline';setTimeout(function(){c.style.display='none';},1500);});});
})();
</script>
CXJS;
    $ld = '<script type="application/ld+json">' . json_encode([
        "@context" => "https://schema.org", "@type" => "WebApplication", "name" => $L["h1"],
        "url" => $url, "applicationCategory" => "DeveloperApplication", "operatingSystem" => "Any",
        "offers" => ["@type" => "Offer", "price" => "0", "priceCurrency" => "USD"],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    $href = '<link rel="alternate" hreflang="en" href="' . h($url) . '">' . "\n" . '<link rel="alternate" hreflang="x-default" href="' . h($url) . '">';
    $body = "\n<style>
.cxi textarea{width:100%;min-height:180px;font-family:ui-monospace,monospace;font-size:.86rem;padding:10px;border:1px solid #ccc;border-radius:8px;box-sizing:border-box}
.cxt{display:inline-block;padding:8px 14px;border-radius:8px;margin:3px;font:600 .8rem ui-monospace,monospace;color:#0006;background:#fff;mix-blend-mode:normal;border:1px solid #0002}
.cxtt{width:100%;border-collapse:collapse;font-size:.9rem;margin:10px 0}
.cxtt td,.cxtt th{border:1px solid #e3e6ee;padding:6px 9px;text-align:left}
.cxtt i{display:inline-block;width:16px;height:16px;border-radius:4px;margin-right:7px;border:1px solid #0002;vertical-align:-2px}
.cxb{background:#2F6BD0;color:#fff;border:0;border-radius:8px;padding:9px 18px;cursor:pointer}
.cxpre{background:#0d1117;color:#e6edf3;border-radius:8px;padding:12px;white-space:pre;font-size:.85rem;overflow:auto}
</style>\n<main id=\"main\" class=\"wrap\">\n"
        . '<h1>' . h($L["h1"]) . '</h1><p class="lead">' . $L["lead"] . "</p>\n"
        . '<div class="cxi"><textarea id="cx-in" placeholder="' . h($L["ph"]) . '"></textarea></div>'
        . '<p><button class="cxb" id="cx-go">' . h($L["btn"]) . '</button> <span id="cx-empty" style="display:none;color:#b00">' . h($L["empty"]) . '</span></p>'
        . '<h2>' . h($L["topH"]) . '</h2><div id="cx-top"></div><p><small>' . h($L["topNote"]) . '</small></p>'
        . '<p id="cx-stats"></p>'
        . '<table class="cxtt"><thead><tr><th>' . h($L["thColor"]) . '</th><th>' . h($L["thUses"]) . '</th><th>' . h($L["thForms"]) . '</th><th>' . h($L["thLines"]) . '</th></tr></thead><tbody id="cx-tb"></tbody></table>'
        . '<h2>' . h($L["cssH"]) . '</h2><pre class="cxpre" id="cx-css"></pre>'
        . '<p><button class="cxb" id="cx-copy" style="background:#333">' . h($L["copy"]) . '</button> <span id="cx-copied" style="display:none;color:#080">' . h($L["copied"]) . '</span></p>'
        . '<h2>' . h($L["methodH"]) . '</h2><p>' . $L["methodP"] . '</p>'
        . '<p>' . $xrefs . ' · <a href="' . h('/') . '">← ' . h($L["back"]) . '</a></p>'
        . "\n</main>\n" . $js;
    $o = htmlHead('en', $L["title"], $L["desc"], $url, $href, $ld);
    $o .= '<body data-slug="css-color-extract" data-lang="en">' . "\n" . siteHeader('en', '') . $body
        . '</body>' . "\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

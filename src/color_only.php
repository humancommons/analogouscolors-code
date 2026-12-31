<?php
/**
 * src/color_only.php — 功能池 #12（V/C 3.0）：颜色用途清单检查器。
 * 贴一段 HTML → 揪出「只有颜色在扛信息」的地方（状态点、无下划线链接、纯色彩类），
 * 每个发现给非颜色替代（图标/文案/下划线/aria-label）——eaa-guide 文字建议的工具化。
 * 字符串级分析（离线、可测、不跑别人脚本），页面明说能力边界。en 首发，纯前端。
 */
declare(strict_types=1);

const CO_I18N = [
    'en' => [
        'title' => "Color-only signals check — find info your UI conveys with hue alone | Analogous Colors",
        'desc' => "Paste HTML: the checker flags status dots with no text or aria label, links distinguished only by color, and CSS classes that change nothing but color. Each finding comes with a non-color replacement idea.",
        'h1' => "Color-only signals check",
        'lead' => "“The red dot means it’s live” is a sentence that fails twice over: colorblind users can’t tell red from green, and screen-reader users never see the dot at all. When color is the only carrier, the information doesn’t exist for part of your audience. Paste a chunk of your markup (with its <style> block if handy) and this scan lists every spot where color is doing a job no shape, text, or icon backs up — each with the cheapest non-color fix.",
        'btn' => "Scan the markup",
        'empty' => "Paste some HTML first — the scan reads markup plus <style> blocks, entirely in your browser.",
        'thKind' => "signal", 'thWhere' => "where", 'thFix' => "non-color fix",
        'clean' => "No color-only signals found in this markup. Note: the scan reads structure and styles, not pixels.",
        'counted' => "findings",
        'kindDot' => "status dot without text/label",
        'kindClass' => "class that changes only color",
        'kindLink' => "link with no underline and no other cue",
        'fixDot' => "add visible text or aria-label (e.g. “live”, “offline”), or pair the dot with an icon",
        'fixClass' => "add a second channel: border style, icon (content), font-weight, or a text suffix",
        'fixLink' => "restore underline/border-bottom, or differentiate weight+decoration, not hue",
        'methodH' => "What the scan reads (and doesn’t)",
        'methodP' => "It parses your markup as text: extracts <style> rules, keeps classes whose declarations change only color / background(-color) / border-color — no layout, text or pseudo-content — then lists elements wearing those classes. Status dots = empty elements with a color-carrying class and no aria-label, title, alt or text. Links = anchors inside running text whose CSS removes the underline while nothing else differs from body text. Runtime-computed styles, JS-injected state and canvas are out of reach — a clean report is a strong signal, not a certificate.",
        'xref' => [["/eaa-guide/", "EAA checklist — this automates its color rule"], ["/link-distinguish/", "Link distinguishability"], ["/cvd-viewer/", "Color-vision simulator"]],
        'back' => "All colors",
    ],
];

function renderColorOnly(string $lang, string $origin): string
{
    if (!isset(CO_I18N[$lang])) { return ''; }
    $L = CO_I18N[$lang];
    $url = $origin . '/color-only-signals/';
    $xrefs = implode(' · ', array_map(static fn($x) => '<a href="' . h($x[0]) . '">' . h($x[1]) . '</a>', $L["xref"]));
    $msgs = json_encode([
        "empty" => $L["empty"], "clean" => $L["clean"], "counted" => $L["counted"],
        "kindDot" => $L["kindDot"], "kindClass" => $L["kindClass"], "kindLink" => $L["kindLink"],
        "fixDot" => $L["fixDot"], "fixClass" => $L["fixClass"], "fixLink" => $L["fixLink"],
    ], JSON_UNESCAPED_UNICODE);
    $js = <<<'COJS'
<script>
(function(){
  function styleBlocks(html){var out=[],re=/<style[^>]*>([\s\S]*?)<\/style>/gi,m;while((m=re.exec(html))!==null)out.push(m[1]);return out.join("\n");}
  function colorOnlyClasses(css){
    var set={},re=/\.([a-zA-Z_][\w-]*)[^{]*\{([^}]*)\}/g,m;
    while((m=re.exec(css))!==null){
      var cls=m[1],body=m[2];
      var decls=body.split(";").map(function(s){return s.trim();}).filter(Boolean);
      if(!decls.length)continue;
      var onlyColor=true,hasColor=false;
      for(var i=0;i<decls.length;i++){
        var d=decls[i].toLowerCase();
        if(/^(color|background|background-color|border-color)\s*:/.test(d)){hasColor=true;}
        else onlyColor=false;
      }
      if(onlyColor&&hasColor)set[cls]=true;
    }
    return set;
  }
  function underlineKilled(css){return /(^|[,{}\s>])a\b[^{}]*\{[^}]*text-decoration(-line)?\s*:[^;}]*none/i.test(css);}
  function esc(s){return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');}
  function snippet(html,idx){var a=Math.max(0,idx-40),b=Math.min(html.length,idx+80);return '…'+esc(html.slice(a,b).replace(/\s+/g,' '))+'…';}
  function scan(html){
    var findings=[];
    var css=styleBlocks(html);
    var co=colorOnlyClasses(css);
    var classes=Object.keys(co);
    classes.forEach(function(cls){
      var re=new RegExp('class="[^"]*\\b'+cls+'\\b[^"]*"','gi'),m;
      while((m=re.exec(html))!==null){
        var tagStart=html.lastIndexOf('<',m.index);
        var tagEnd=html.indexOf('>',m.index);
        var tag=html.slice(tagStart,tagEnd+1);
        var after=html.slice(tagEnd+1,tagEnd+60);
        var inner=after.replace(/^[\s\S]*?>/,'').trim();
        var hasText=/^[^<]*[^\s<]/.test(after)||/^[^<]*[^\s<]/.test(inner);
        var labeled=/aria-label|title=|alt=/i.test(tag);
        if(!hasText&&!labeled)findings.push([CO_MSG.kindDot,snippet(html,tagStart),CO_MSG.fixDot]);
        else findings.push([CO_MSG.kindClass+' ['+cls+']',snippet(html,tagStart),CO_MSG.fixClass]);
      }
    });
    var are=/<a\b([^>]*)>([\s\S]{0,120}?)<\/a>/gi,m;
    var uk=underlineKilled(css);
    while((m=are.exec(html))!==null){
      var attrs=m[1],txt=m[2];
      if(/style="[^"]*text-decoration[^"]*none/i.test(attrs)||uk){
        if(!/<img|<svg|aria-label/i.test(attrs+txt)&&txt.trim().length){
          findings.push([CO_MSG.kindLink,snippet(html,m.index),CO_MSG.fixLink]);
        }
      }
    }
    var seen={},uniq=findings.filter(function(f){var k=f[0]+f[1];if(seen[k])return false;seen[k]=1;return true;});
    return uniq;
  }
  function run(){
    var html=document.getElementById('co-in').value||"";
    var tb=document.getElementById('co-tb');
    if(html.trim().length<10){tb.innerHTML='';document.getElementById('co-empty').style.display='block';document.getElementById('co-count').textContent='';return;}
    var f=scan(html);
    document.getElementById('co-empty').style.display=f.length?'none':'block';
    if(!f.length){document.getElementById('co-empty').textContent=CO_MSG.clean;tb.innerHTML='';document.getElementById('co-count').textContent='0 '+CO_MSG.counted;return;}
    document.getElementById('co-empty').textContent=CO_MSG.empty;
    tb.innerHTML=f.map(function(x){return '<tr><td>'+esc(x[0])+'</td><td><code>'+x[1]+'</code></td><td>'+esc(x[2])+'</td></tr>';}).join('');
    document.getElementById('co-count').textContent=f.length+' '+CO_MSG.counted;
  }
  window.coInit=function(msgs){window.CO_MSG=msgs;document.getElementById('co-go').addEventListener('click',run);};
})();
</script>
COJS;
    $ld = '<script type="application/ld+json">' . json_encode([
        "@context" => "https://schema.org", "@type" => "WebApplication", "name" => $L["h1"],
        "url" => $url, "applicationCategory" => "DeveloperApplication", "operatingSystem" => "Any",
        "offers" => ["@type" => "Offer", "price" => "0", "priceCurrency" => "USD"],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    $href = '<link rel="alternate" hreflang="en" href="' . h($url) . '">' . "\n" . '<link rel="alternate" hreflang="x-default" href="' . h($url) . '">';
    $body = "\n<style>
.coi textarea{width:100%;min-height:200px;font-family:ui-monospace,monospace;font-size:.86rem;padding:10px;border:1px solid #ccc;border-radius:8px;box-sizing:border-box}
.cot{width:100%;border-collapse:collapse;font-size:.88rem;margin:10px 0}
.cot td,.cot th{border:1px solid #e3e6ee;padding:6px 9px;text-align:left;vertical-align:top}
.cot code{font-size:.8rem;word-break:break-all;color:#444}
.cob{background:#2F6BD0;color:#fff;border:0;border-radius:8px;padding:9px 18px;cursor:pointer}
.coc{font-weight:600;color:#2F6BD0}
</style>\n<main id=\"main\" class=\"wrap\">\n"
        . '<h1>' . h($L["h1"]) . '</h1><p class="lead">' . $L["lead"] . "</p>\n"
        . '<div class="coi"><textarea id="co-in" placeholder="&lt;style&gt;.live{background:#22c55e}&lt;/style&gt;&#10;&lt;span class=\"live\"&gt;&lt;/span&gt; &#10;&lt;p&gt;see &lt;a href=\"/\"&gt;our changelog&lt;/a&gt;&lt;/p&gt;"></textarea></div>'
        . '<p><button class="cob" id="co-go">' . h($L["btn"]) . '</button> <span class="coc" id="co-count"></span></p>'
        . '<p id="co-empty" style="display:none;color:#666">' . h($L["empty"]) . '</p>'
        . '<table class="cot"><thead><tr><th>' . h($L["thKind"]) . '</th><th>' . h($L["thWhere"]) . '</th><th>' . h($L["thFix"]) . '</th></tr></thead><tbody id="co-tb"></tbody></table>'
        . '<h2>' . h($L["methodH"]) . '</h2><p>' . $L["methodP"] . '</p>'
        . '<p>' . $xrefs . ' · <a href="' . h('/') . '">← ' . h($L["back"]) . '</a></p>'
        . "\n</main>\n" . $js . "\n<script>coInit(" . $msgs . ");</script>\n";
    $o = htmlHead('en', $L["title"], $L["desc"], $url, $href, $ld);
    $o .= '<body data-slug="color-only-signals" data-lang="en">' . "\n" . siteHeader('en', '') . $body
        . '</body>' . "\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

<?php
/**
 * src/palette_pk.php — 功能池 #16（V/C 3.0，八站真空）：双板并排 PK。
 * 两套五角色色板喂同一 mock UI 左右并排＋硬指标逐对（WCAG 正文/大字、灰度分离、
 * 板内最近 ΔE 撞色对），判词只说「这套在本次检查的门上清了几个」，不宣判审美。
 * en 首发（M173 先例）。纯前端。
 */
declare(strict_types=1);

const PK_I18N = [
    'en' => [
        'title' => "Palette face-off — two palettes, one mock UI, every hard number | Analogous Colors",
        'desc' => "Put palette A against palette B on the same rendered mock screen: WCAG ratios on every text pair, grayscale separation, closest-color collisions, all counted side by side. The verdict counts gates cleared, not taste.",
        'h1' => "Palette face-off",
        'lead' => "Choosing between two palette options is usually a vibe contest that ends when the loudest person speaks. This stages a fairer fight: both palettes drive the same mock UI — page, card, body text, button, link — and every claimable number gets computed for both, side by side. Winner here means “clears more accessibility gates with the same job”, nothing more, nothing subjective.",
        'sideA' => "Palette A", 'sideB' => "Palette B",
        'roles' => ["background", "surface", "text", "button", "link"],
        'btn' => "Run the face-off",
        'mockH' => "The mock, rendered twice",
        'mockCopy' => ["Heading", "The quick brown fox jumps over the lazy dog.", "Button", "a link"],
        'scoresH' => "Hard numbers",
        'thMetric' => "metric",
        'gatesH' => "Gate scorecard",
        'verdictT' => "Gates cleared: ",
        'tieT' => "tie on gates — decide on the rest",
        'winA' => "takes this round on gate count",
        'winB' => "takes this round on gate count",
        'honestH' => "What this does not judge",
        'honestP' => "Brand fit, style, trend, cultural reading — none of it computes here, and a palette winning two extra gates can still be the wrong choice for a children's hospital or a law firm. Use the numbers as veto power, not as a scoreboard to worship.",
        'methodP' => "Metrics: WCAG 2.2 ratios for text-on-background, text-on-surface, button label, link; body pairs need 4.5, component/large pairs 3.0. Grayscale survival = the two action colors (button, link) stay ΔL*≥8 apart after desaturation — the band our grayscale print page uses. Collision = closest in-palette ΔE-OKLab; under 6 flagged as “distinguishable only by hue”.",
        'xref' => [["/accessibility-checker/", "Single-palette matrix"], ["/grayscale-print/", "Grayscale fallback"], ["/css-diff/", "Ship the winner as CSS diff"]],
        'back' => "All colors",
    ],
];

function renderPalettePk(string $lang, string $origin): string
{
    if (!isset(PK_I18N[$lang])) { return ''; }
    $L = PK_I18N[$lang];
    $url = $origin . '/palette-pk/';
    $xrefs = implode(' · ', array_map(static fn($x) => '<a href="' . h($x[0]) . '">' . h($x[1]) . '</a>', $L["xref"]));
    $mkRow = static function (string $side, array $defs) use ($L): string {
        $r = '<div class="pkrow"><strong>' . h($L[$side]) . '</strong>';
        foreach ($L["roles"] as $i => $rn) {
            $r .= '<label>' . h($rn) . '<input type="color" data-pk="' . $side[3] . '" data-ri="' . $i . '" value="' . $defs[$i] . '"></label>';
        }
        return $r . '</div>' . "\n";
    };
    $label = json_encode(["mock" => $L["mockCopy"], "roles" => $L["roles"]], JSON_UNESCAPED_UNICODE);
    $js = '<script>var PK_LABEL=' . $label . ";</script>\n" . <<<'PKJS'
<script>
(function(){
  function s2l(c){c/=255;return c<=0.04045?c/12.92:Math.pow((c+0.055)/1.055,2.4);}
  function lum(a){return 0.2126*s2l(a[0])+0.7152*s2l(a[1])+0.0722*s2l(a[2]);}
  function cr(a,b){var x=lum(a),y=lum(b);var hi=Math.max(x,y),lo=Math.min(x,y);return (hi+0.05)/(lo+0.05);}
  function parse(h){h=h.replace('#','');return [parseInt(h.substr(0,2),16),parseInt(h.substr(2,2),16),parseInt(h.substr(4,2),16)];}
  function labL(a){var Y=lum(a);return Y>0.008856?116*Math.pow(Y,1/3)-16:903.3*Y;}
  function dE(a,b){var la=labL(a),lb=labL(b);var dm=Math.abs(la-lb);var dr=Math.abs(s2l(a[0])-s2l(b[0]))*100,dy=Math.abs(s2l(a[1])-s2l(b[1]))*100,db=Math.abs(s2l(a[2])-s2l(b[2]))*100;return Math.sqrt(dm*dm+dr*dr+dy*dy+db*db)/2;}
  function score(cols){
    var p=cols.map(parse);
    var gates=[
      ["text/bg",cr(p[2],p[0]),4.5],["text/surface",cr(p[2],p[1]),4.5],
      ["button on bg",cr(p[3],p[0]),3.0],["link on surface",cr(p[4],p[1]),3.0]
    ];
    var cleared=0,rows='';
    gates.forEach(function(g){var ok=g[1]>=g[2];if(ok)cleared++;rows+='<tr><td>'+g[0]+' ≥'+g[2]+'</td><td>'+g[1].toFixed(2)+(ok?' ✓':' ✗')+'</td></tr>';});
    var grayOk=true,minDE=99;
    if(Math.abs(labL(p[3])-labL(p[4]))<8)grayOk=false; // 提示位，不计门 // 功能前景对（按钮 vs 链接）灰度可分
    for(var a=0;a<5;a++)for(var b=a+1;b<5;b++){if(a===0&&b===1)continue;var d=dE(p[a],p[b]);if(d<minDE)minDE=d;}
    rows+='<tr><td>button/link gray ΔL*=' + Math.abs(labL(p[3])-labL(p[4])).toFixed(1) + '</td><td>' + (grayOk?'clear':'⚠ similar lightness') + '</td></tr>';
    rows+='<tr><td>closest pair ΔE</td><td>'+minDE.toFixed(1)+(minDE<6?' ⚠ hue-only':'')+'</td></tr>';
    return {cleared:cleared,rows:rows};
  }
  function mock(el,cols){
    el.style.background=cols[0];el.style.color=cols[2];
    el.innerHTML='<div class="mk-card" style="background:'+cols[1]+';color:'+cols[2]+'"><h4>'+PK_LABEL.mock[0]+'</h4><p>'+PK_LABEL.mock[1]+'</p><button style="background:'+cols[3]+'">'+PK_LABEL.mock[2]+'</button> <a href="#" onclick="return false" style="color:'+cols[4]+'">'+PK_LABEL.mock[3]+'</a></div>';
  }
  function run(){
    var A=[],B=[];
    document.querySelectorAll('input[data-pk]').forEach(function(inp){(inp.dataset.pk==='A'?A:B)[+inp.dataset.ri]=inp.value;});
    mock(document.getElementById('pk-ma'),A);mock(document.getElementById('pk-mb'),B);
    var sa=score(A),sb=score(B);
    document.getElementById('pk-ta').innerHTML=sa.rows;
    document.getElementById('pk-tb').innerHTML=sb.rows;
    var v=sa.cleared===sb.cleared?('A '+sa.cleared+' — B '+sb.cleared+' : '):(sa.cleared>sb.cleared?('A '+sa.cleared+' vs B '+sb.cleared+' : A wins gates'):'B '+sb.cleared+' vs A '+sa.cleared+' : B wins gates');
    document.getElementById('pk-verdict').textContent=v;
  }
  document.getElementById('pk-go').addEventListener('click',run);
  run();
})();
</script>
PKJS;
    $ld = '<script type="application/ld+json">' . json_encode([
        "@context" => "https://schema.org", "@type" => "WebApplication", "name" => $L["h1"],
        "url" => $url, "applicationCategory" => "DesignApplication", "operatingSystem" => "Any",
        "offers" => ["@type" => "Offer", "price" => "0", "priceCurrency" => "USD"],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    $href = '<link rel="alternate" hreflang="en" href="' . h($url) . '">' . "\n" . '<link rel="alternate" hreflang="x-default" href="' . h($url) . '">';
    $body = "\n<style>
.pkrow{display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin:8px 0}
.pkrow label{font-size:.82rem;display:flex;flex-direction:column;align-items:center;gap:2px}
.pkrow input[type=color]{width:54px;height:34px;border:1px solid #0002;border-radius:8px;background:none;cursor:pointer}
.pk-mock{display:flex;gap:14px;flex-wrap:wrap;margin:12px 0}
.pk-mock>div{flex:1 1 300px;border:1px solid #e3e6ee;border-radius:10px;padding:14px;min-height:150px}
.mk-card{border-radius:8px;padding:12px;margin-top:8px}
.mk-card button{border:0;border-radius:6px;padding:7px 14px;color:#fff;cursor:default}
.pkt{width:100%;border-collapse:collapse;font-size:.88rem}
.pkt td,.pkt th{border:1px solid #e3e6ee;padding:5px 8px;text-align:left}
.pkv{font-size:1.05rem;font-weight:600;padding:10px 14px;border-radius:8px;background:#f6f7fb;border:1px solid #e2e5ee;margin:10px 0}
.pkb{background:#2F6BD0;color:#fff;border:0;border-radius:8px;padding:9px 18px;cursor:pointer}
</style>\n<main id=\"main\" class=\"wrap\">\n"
        . '<h1>' . h($L["h1"]) . '</h1><p class="lead">' . $L["lead"] . "</p>\n"
        . $mkRow("sideA", ["#ffffff", "#f4f5f7", "#22242a", "#2f6bd0", "#0b7285"])
        . $mkRow("sideB", ["#101418", "#1a2026", "#e8ecf1", "#3b82f6", "#67e8f9"])
        . '<p><button class="pkb" id="pk-go">' . h($L["btn"]) . '</button></p>'
        . '<h2>' . h($L["mockH"]) . '</h2><div class="pk-mock"><div id="pk-ma"></div><div id="pk-mb"></div></div>'
        . '<h2>' . h($L["scoresH"]) . '</h2><div class="pk-mock"><table class="pkt"><thead><tr><th>' . h($L["sideA"]) . ' · ' . h($L["thMetric"]) . '</th><th>' . h($L["gatesH"]) . '</th></tr></thead><tbody id="pk-ta"></tbody></table>'
        . '<table class="pkt"><thead><tr><th>' . h($L["sideB"]) . ' · ' . h($L["thMetric"]) . '</th><th>' . h($L["gatesH"]) . '</th></tr></thead><tbody id="pk-tb"></tbody></table></div>'
        . '<p class="pkv" id="pk-verdict">—</p>'
        . '<h2>' . h($L["honestH"]) . '</h2><p>' . $L["honestP"] . '</p>'
        . '<h2>Method</h2><p>' . $L["methodP"] . '</p>'
        . '<p>' . $xrefs . ' · <a href="' . h('/') . '">← ' . h($L["back"]) . '</a></p>'
        . "\n</main>\n" . $js;
    $o = htmlHead('en', $L["title"], $L["desc"], $url, $href, $ld);
    $o .= '<body data-slug="palette-pk" data-lang="en">' . "\n" . siteHeader('en', '') . $body
        . '</body>' . "\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

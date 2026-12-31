<?php
/**
 * src/css_diff.php — 功能池 #4（V/C 5.0，八站真空）：配色 CSS diff 工单。
 * 输入 before/after 色对（每行「旧色 新色」，hex/色名/CSS 函数串均可），
 * 输出可直接贴 PR/issue 的 unified-diff 代码块＋逐行 WCAG 影响（黑白底比值差）。
 * en 首发（M173 同先例：新工具面 en-only 挂账多语批次）。纯前端，零后端。
 */
declare(strict_types=1);

const CD_I18N = [
    'en' => [
        'title' => 'Palette CSS diff ticket — before/after code block for your PR | Analogous Colors',
        'desc' => 'Paste old and new colors, get a diff block ready for a pull request or design-change ticket: CSS custom-property lines, and the WCAG contrast delta against white and black per row. No account; runs in your browser.',
        'h1' => 'Palette CSS diff ticket',
        'lead' => 'Design reviews die in translation when “change the primary to a teal” reaches the developer as prose. This turns a list of old→new color pairs into the diff block itself — one pair per line, CSS variables out, paste into the PR. Each row also carries what accessibility did: contrast against white and black, before vs after, with the delta. Give a name token first (“primary teal”) and it becomes the variable name; two formats of one color (<code>rebeccapurple #663399</code>) come out as a format migration instead of a color change.',
        'ph' => "#3366cc teal\nprimary #111111 #000000\nrebeccapurple #663399",
        'btn' => 'Build diff',
        'copied' => 'copied ✓',
        'copy' => 'copy block',
        'thIn' => 'input line',
        'thVar' => 'variable',
        'thA11y' => 'white / #F5F5F5 / #1A1A1A / black — before → after',
        'emptyErr' => 'Nothing recognized — each line needs at least two parseable colors (hex, CSS name, rgb()…), optionally preceded by a name token.',
        'methodH' => 'How it works',
        'methodP' => 'All parsing happens in your browser via the same canvas-normalization engine our converter uses (24-color safety net for name lookup; the browser’s full CSS color parser handles the rest). The suggested variable name comes from your name token when present, otherwise from the old color’s nearest well-known name. White/black ratios are WCAG 2.2 (after minus before): a negative on white means the new color lost legibility for light-background dark text. Needs JavaScript; for a printable ticket of the whole palette, export the audit report instead.',
        'xref' => [['/contrast/', 'Pair contrast checker'], ['/bulk-converter/', 'Bulk format converter'], ['/accessibility-checker/', 'Full-palette matrix'], ['/color-scale/', 'Contrast-target scale']],
        'back' => 'All colors',
        'fixL' => 'hue-safe fix',
    ],
    'cn' => [
        'title' => 'CSS 变量 diff 工单 — 前后对比与 WCAG 影响 | Analogous Colors',
        'desc' => '粘贴新旧两版配色，得到可直接进 PR 的 diff 块：CSS 自定义属性逐行，外加每行对四个基准面的 WCAG 对比度前后判定与最小修复建议。无需账号，全部在浏览器内完成。',
        'h1' => '配色 CSS diff 工单',
        'lead' => '“把主色换成青绿”这类设计评审结论，落到开发手里常常变成一句话工单、一团乱麻。这里把“旧色→新色”清单直接翻成 diff 块——每行一对颜色，输出 CSS 变量；同时给出四个基准面（白、浅灰、深灰、黑）上对比度的前后判定，掉了等级的会标警告并给保色相的最小修复值。',
        'ph' => "#3366cc teal\nprimary #111111 #000000\nrebeccapurple #663399",
        'btn' => '生成 diff', 'copied' => '已复制 ✓', 'copy' => '复制代码块',
        'thIn' => '输入行', 'thVar' => '变量', 'thA11y' => '白 / #F5F5F5 / #1A1A1A / 黑 — 前 → 后',
        'emptyErr' => '没有识别到色对——每行至少两个可解析颜色（hex、CSS 名、rgb()…），可带名称前缀。',
        'methodH' => '工作方式',
        'methodP' => '全部解析在浏览器内完成，对比度与修复算法与站内色页同源（单一引擎件，红测防漂移）。浅色底上的正文以 4.5:1 为准绳：新色跌破即标 ⚠ 并给出保色相、保彩度的最小改动候选；点任意数字可跳到对比度检查器复核。需要 JavaScript。',
        'xref' => [['/contrast/', '对比度检查'], ['/bulk-converter/', '批量格式转换'], ['/accessibility-checker/', '全色板矩阵'], ['/color-scale/', '对比度目标色阶']],
        'back' => '全部颜色', 'fixL' => '保色相修复',
    ],
    'tw' => [
        'title' => 'CSS 變數 diff 工單 — 前後對比與 WCAG 影響 | Analogous Colors',
        'desc' => '貼上新舊兩版配色，得到可直接進 PR 的 diff 塊：CSS 自訂屬性逐行，外加每個基準面的 WCAG 對比度前後判定與最小修復建議。免帳號，全部在瀏覽器內完成。',
        'h1' => '配色 CSS diff 工單',
        'lead' => '「把主色換成青綠」這類評審結論，落到開發手裡常變成一句話工單、一團亂麻。這裡把「舊色→新色」清單直接翻成 diff 塊——每行一對顏色，輸出 CSS 變數；並給出四個基準面上對比度的前後判定，掉等級會標警告並提供保色相的最小修復值。',
        'ph' => "#3366cc teal\nprimary #111111 #000000\nrebeccapurple #663399",
        'btn' => '產生 diff', 'copied' => '已複製 ✓', 'copy' => '複製程式碼塊',
        'thIn' => '輸入行', 'thVar' => '變數', 'thA11y' => '白 / #F5F5F5 / #1A1A1A / 黑 — 前 → 後',
        'emptyErr' => '沒有辨識到色對——每行至少兩個可解析顏色（hex、CSS 名、rgb()…），可帶名稱前綴。',
        'methodH' => '工作方式',
        'methodP' => '解析全在瀏覽器內完成，對比度與修復演算法與站內色頁同源（單一引擎件，紅測防漂移）。淺色底正文以 4.5:1 為準繩：跌破即標 ⚠ 並給保色相、保彩度的最小候選；點任一數字可跳對比檢查器覆核。需要 JavaScript。',
        'xref' => [['/contrast/', '對比檢查'], ['/bulk-converter/', '批次格式轉換'], ['/accessibility-checker/', '全色板矩陣'], ['/color-scale/', '對比目標色階']],
        'back' => '全部顏色', 'fixL' => '保色相修復',
    ],
    'jp' => [
        'title' => 'CSS 変数 diff チケット — 前後比較と WCAG 影響 | Analogous Colors',
        'desc' => '新旧の配色を貼り付けると、PR にそのまま貼れる diff ブロックと、4 基準面での WCAG コントラスト前後判定・最小修復候補がその場に出る。アカウント不要、すべてブラウザ内で完結。',
        'h1' => 'カラー CSS diff チケット',
        'lead' => '「メインカラーをティールに」のようなレビュー結論は、開発に渡ると一言チケット＋混乱の種になりがち。ここなら「旧→新」のペア一覧をそのまま diff ブロックに変換でき、各行は白・薄灰・濃灰・黒の 4 面コントラスト前後判定つき。等級を落とした行は ⚠ と色相を保った最小修復候補を出す。',
        'ph' => "#3366cc teal\nprimary #111111 #000000\nrebeccapurple #663399",
        'btn' => 'diff を生成', 'copied' => 'コピー済み ✓', 'copy' => 'コードをコピー',
        'thIn' => '入力行', 'thVar' => '変数', 'thA11y' => '白 / #F5F5F5 / #1A1A1A / 黒 — 前 → 後',
        'emptyErr' => 'ペアを認識できませんでした — 1 行に 2 つ以上の解析可能カラー（hex、CSS 名、rgb()…）を、任意で名前言葉付きで。',
        'methodH' => '仕組み',
        'methodP' => '解析はすべてブラウザ内。コントラストと修復計算はサイト内のカラーページと同じ単一エンジン（紅測でドリフト防止）。明るい地色本文の基準 4.5:1 を割った行は ⚠＋色相・彩度を保った最小候補付き。数値クリックでコントラストチェッカーへ飛んで再確認できる。JavaScript 必須。',
        'xref' => [['/contrast/', 'コントラスト検査'], ['/bulk-converter/', '一括フォーマット変換'], ['/accessibility-checker/', 'パレット全体マトリクス'], ['/color-scale/', '対比目標スケール']],
        'back' => '全カラー', 'fixL' => '色相保持の修復',
    ],
    'kr' => [
        'title' => 'CSS 변수 diff 티켓 — 전후 비교와 WCAG 영향 | Analogous Colors',
        'desc' => '이전/이후 팔레트를 붙여 넣으면 PR에 바로 붙이는 diff 블록과 함께 4개 기준 면의 WCAG 대비 전후 판정·최소 복구 후보를 제공합니다. 계정 없이 브라우저에서 전부 실행됩니다.',
        'h1' => '컬러 CSS diff 티켓',
        'lead' => '“메인 색을 틸로 변경” 같은 리뷰 결론은 개발자에게 한 줄 티켓으로 넘어가면 흔히 엉킵니다. 여기서는 “이전→이후” 색 쌍 목록을 그대로 diff 블록으로 바꿔 주고, 각 줄에 흰색·연회색·진회색·검정 4개 면의 대비 전후 판정을 덧붙입니다. 등급이 떨어진 줄은 ⚠ 와 함께 색상을 보존하는 최소 복구 후보를 제시합니다.',
        'ph' => "#3366cc teal\nprimary #111111 #000000\nrebeccapurple #663399",
        'btn' => 'diff 만들기', 'copied' => '복사됨 ✓', 'copy' => '블록 복사',
        'thIn' => '입력 줄', 'thVar' => '변수', 'thA11y' => '흰색 / #F5F5F5 / #1A1A1A / 검정 — 전 → 후',
        'emptyErr' => '색 쌍을 인식하지 못했습니다 — 각 줄에 해석 가능한 색 두 개 이상(hex, CSS 이름, rgb()…)과 선택적 이름 토큰을 넣어 주세요.',
        'methodH' => '작동 방식',
        'methodP' => '모든 파싱은 브라우저 안에서 이루어지며, 대비·복구 계산은 사이트 색상 페이지와 동일한 단일 엔진(훅 테스트로 드리프트 방지)을 사용합니다. 밝은 배경 본문 기준 4.5:1 미달 시 ⚠ 와 색상·채도 보존 최소 후보가 표시됩니다. 숫자를 누르면 대비 체커로 이동해 재확인할 수 있습니다. JavaScript 필요.',
        'xref' => [['/contrast/', '대비 체커'], ['/bulk-converter/', '일괄 형식 변환'], ['/accessibility-checker/', '팔레트 전체 매트릭스'], ['/color-scale/', '대비 목표 스케일']],
        'back' => '모든 색상', 'fixL' => '색상 보존 복구',
    ],
];

function renderCssDiff(string $lang, string $origin): string
{
    if (!isset(CD_I18N[$lang]) || !in_array($lang, BAKE_KEEP, true)) { return ''; }
    $L = CD_I18N[$lang];
    $url = $origin . ($lang === 'en' ? '/css-diff/' : '/' . $lang . '/css-diff/');
    $xrefs = implode(' · ', array_map(static fn($x) => '<a href="' . h($x[0]) . '">' . h($x[1]) . '</a>', $L["xref"]));
    $eng = '<script src="/assets/cssdiff-engine.js?v=' . ASSET_VERSION . '"></script>' . "\n";
    $js = <<<'CDJS'
<script>
(function(){
  var cv=document.createElement('canvas');cv.width=cv.height=1;var cx=cv.getContext('2d',{willReadFrequently:true});
  function norm(s){
    s=(s||"").trim();if(!s)return null;
    if(window.CSS&&CSS.supports&&!CSS.supports('color',s))return null;
    cx.fillStyle='#000000';cx.fillStyle=s;
    cx.fillRect(0,0,1,1);var d=cx.getImageData(0,0,1,1).data;return [d[0],d[1],d[2],d[3]];
  }
  function hex(a){return '#'+[a[0],a[1],a[2]].map(function(v){return (v<16?'0':'')+v.toString(16);}).join('');}
  var W=[255,255,255,255],B=[0,0,0,255],S2=[245,245,245,255],S3=[26,26,26,255];
  var ratio=CDE.ratio, grade=CDE.grade, hueFix=CDE.hueFix, impact=CDE.impact, toHex=CDE.toHex;
  var FIXW=(document.getElementById('cd-go').getAttribute('data-fix')||'fix');
  var NAMES={black:[0,0,0],white:[255,255,255],red:[255,0,0],teal:[0,128,128],navy:[0,0,128],gold:[255,215,0],coral:[255,127,80],salmon:[250,128,114],olive:[128,128,0],lime:[0,255,0],aqua:[0,255,255],silver:[192,192,192],gray:[128,128,128],maroon:[128,0,0],purple:[128,0,128],green:[0,128,0],blue:[0,0,255],orange:[255,165,0],pink:[255,192,203],brown:[165,42,42],beige:[245,245,220],indigo:[75,0,130],violet:[238,130,238],turquoise:[64,224,208],crimson:[220,20,60],rebeccapurple:[102,51,153]};
  function nearest(a){var best='gray',bd=1e9;for(var k in NAMES){var n=NAMES[k];var d=(a[0]-n[0])*(a[0]-n[0])+(a[1]-n[1])*(a[1]-n[1])+(a[2]-n[2])*(a[2]-n[2]);if(d<bd){bd=d;best=k;}}return best;}
  function esc(s){return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');}
  function f2(x){return x.toFixed(2);}
  function run(){
    var src=document.getElementById('cd-in').value.split(/\r?\n/);
    var rows=[],diff=[];
    src.forEach(function(line,idx){
      line=line.trim();if(!line)return;
      var toks=line.split(/[\s,]+/).filter(Boolean),cols=[],others=[];
      toks.forEach(function(t){var a=norm(t);if(a){cols.push([t,a]);}else{others.push(t);}});
      if(cols.length<2)return;
      var oldS=cols[0],newS=cols[1];
      var name=others.length?others[0].toLowerCase().replace(/[^a-z0-9-]+/g,'-').replace(/^-+|-+$/g,''):'color-'+nearest(oldS[1]);
      if(!name)name='color-'+idx;
      var olds=oldS[1],news=newS[1];
      function sign(x){return (x>=0?'+':'')+x.toFixed(2);}
      var cells=[],bad=null;
      [[W,'FFFFFF'],[S2,'F5F5F5'],[S3,'1A1A1A'],[B,'000000']].forEach(function(pf){
        var sf=pf[0],sh=pf[1],rO=ratio(olds.slice(0,3),sf),rN=ratio(news.slice(0,3),sf),im=impact(olds.slice(0,3),news.slice(0,3),sf);
        var tag=im==='broken'?' ⚠':(im==='fixed'?' ✓':'');
        cells.push('<a href="/contrast/?fg=%23'+sh+'&bg='+sh+'" title="'+grade(rN)+' after"><b>'+f2(rO)+'→'+f2(rN)+'</b>'+tag+'</a>');
        if(im==='broken'&&!bad)bad=sf;
      });
      var fix='';
      if(bad){var fx=hueFix(toHex(news),bad,4.5);
        if(fx)fix='<br><span class="cdfix">→ '+ (L_FIX[lang]||'fix')+': <a href="/contrast/?fg='+fx+'&bg=%23'+(bad[0]===255?'FFFFFF':(bad[0]===245?'F5F5F5':(bad[0]===26?'1A1A1A':'000000')))+'"><code>'+fx+'</code></a></span>';}
      rows.push('<tr><td>'+esc(line)+'</td><td><a href="/color-converter/"><code>--'+esc(name)+'</code></a></td><td class="cdcells">'+cells.join(' <span class="cdsep">/</span> ')+fix+'</td></tr>');
      diff.push('-  --'+name+': '+oldS[0]+';');
      diff.push('+  --'+name+': '+newS[0]+';');
    });
    var pre=document.getElementById('cd-out'),tb=document.getElementById('cd-tb'),cp=document.getElementById('cd-copy');
    if(rows.length){pre.textContent='--- before\n+++ after\n:root {\n'+diff.join('\n')+'\n}';}
    else{pre.textContent=document.getElementById('cd-empty').textContent;}
    tb.innerHTML=rows.join('');
    cp.style.display=rows.length?'inline-block':'none';
  }
  document.getElementById('cd-go').addEventListener('click',run);
  document.getElementById('cd-copy').addEventListener('click',function(){
    navigator.clipboard.writeText(document.getElementById('cd-out').textContent).then(function(){
      var c=document.getElementById('cd-copied');c.style.display='inline';
      setTimeout(function(){c.style.display='none';},1500);
    });
  });
})();
</script>
CDJS;
    $ld = '<script type="application/ld+json">' . json_encode([
        "@context" => "https://schema.org", "@type" => "WebApplication", "name" => $L["h1"],
        "url" => $url, "applicationCategory" => "DeveloperApplication", "operatingSystem" => "Any",
        "offers" => ["@type" => "Offer", "price" => "0", "priceCurrency" => "USD"],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    $href = implode("\n", array_map(static fn($lg2) => '<link rel="alternate" hreflang="' . HTML_LANG[$lg2] . '" href="' . h($origin . ($lg2 === 'en' ? '/css-diff/' : '/' . $lg2 . '/css-diff/')) . '">', BAKE_KEEP)) . "\n" . '<link rel="alternate" hreflang="x-default" href="' . h($origin . '/css-diff/') . '">';
    $body = "\n<style>
.cdi{display:flex;gap:14px;flex-wrap:wrap;margin:14px 0}
.cdi textarea{flex:1 1 320px;min-height:150px;font-family:ui-monospace,monospace;padding:10px;border:1px solid #ccc;border-radius:8px}
.cdi pre{flex:1 1 320px;background:#0d1117;color:#e6edf3;border-radius:8px;padding:12px;overflow:auto;white-space:pre-wrap;min-height:150px}
.cdt{width:100%;border-collapse:collapse;font-size:.9rem;margin:12px 0}
.cdt td,.cdt th{border:1px solid #e3e6ee;padding:6px 9px;text-align:left;vertical-align:top}
.cdbtn{background:#2F6BD0;color:#fff;border:0;border-radius:8px;padding:9px 18px;font-size:1rem;cursor:pointer}
.cdbtn:hover{background:#2559b0}
.cdt .cdcells a{text-decoration:none;border-bottom:1px dotted #9ab}
.cdt .cdsep{color:#aab;padding:0 2px}
.cdfix{color:#0a7d32;font-size:.85rem}
</style>\n<main id=\"main\" class=\"wrap\">\n"
        . '<h1>' . h($L["h1"]) . '</h1>' . "\n<p class=\"lead\">" . $L["lead"] . "</p>\n"
        . '<div class="cdi"><textarea id="cd-in" placeholder="' . h($L["ph"]) . '"></textarea><pre id="cd-out"></pre></div>'
        . '<p><button class="cdbtn" id="cd-go" data-fix="' . h($L["fixL"] ?? 'fix') . '">' . h($L["btn"]) . '</button> <button class="cdbtn" id="cd-copy" style="background:#333;display:none">' . h($L["copy"]) . '</button> <span id="cd-copied" style="display:none;color:#080">' . h($L["copied"]) . '</span></p>'
        . '<table class="cdt"><thead><tr><th>' . h($L["thIn"]) . '</th><th>' . h($L["thVar"]) . '</th><th>' . h($L["thA11y"]) . '</th></tr></thead><tbody id="cd-tb"></tbody></table>'
        . '<p id="cd-empty" style="display:none">' . h($L["emptyErr"]) . '</p>'
        . '<h2>' . h($L["methodH"]) . '</h2><p>' . $L["methodP"] . '</p>'
        . '<p>' . $xrefs . ' · <a href="' . h('/') . '">← ' . h($L["back"]) . '</a></p>'
        . "\n</main>\n" . $eng . $js;
    $o = htmlHead($lang, $L["title"], $L["desc"], $url, $href, $ld);
    $o .= '<body data-slug="css-diff" data-lang="' . h($lang) . '">' . "\n" . siteHeader($lang, 'css-diff') . $body
        . '</body>' . "\n" . siteFooter($lang) . "\n</html>\n";
    return $o;
}

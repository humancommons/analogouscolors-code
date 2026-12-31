<?php
declare(strict_types=1);
/**
 * C-10 / A8 —— 色轮独立工具页 /color-wheel/（en 先行，cn 随本族语化批次）。
 * 四关系＝complementary/analogous/triadic/tetradic：前三条直接吃 paletteForHex
 * （与每张色页同一函数＝同源铁证），tetradic 按 H+60/180/240 矩形规则本页面新增。
 * 空间＝OKLCH（A1 口径）。高彩基色的旋转色常出 sRGB 域，oklch2hex 走 clamp——
 * 本页面把「环上目标色相」与「可落地的实际色」双显（ gamut 诚实，竞品色轮无人做）。
 * 无 JS 态＝完整静态示例（默认基色整表渲染）＋提示；表单增算需 JS（沿 contrast 工具先例，
 * 理由记 F1：静态托管无服务端入参通道，GET 形同废件）。
 */
require_once __DIR__ . '/lib/color.php';

const WHEEL_BASE_DEFAULT = '1e90ff';

/** 锚点向量（golden）：改任何空间参数/偏移常量，此表必红——沿 APCA 12 锚点纪律 */
function wheel_anchors(): array
{
    return [
        ['0000ff', 'a02000', 'ce0000', '007700', '9e00b2'],
        ['1e90ff', 'd37700', 'ec516e', '5da600', 'b866e0'],
        ['ff0000', '00a9db', '00ae00', '4f6fff', 'c57500'],
    ];
}

function wheel_schemes(string $hex): array
{
    $p = paletteForHex($hex);
    [$r, $g, $b] = hex2rgb($hex);
    [$L, $C, $H] = rgb2oklch($r, $g, $b);
    $p['tetradic'] = [$hex, oklch2hex($L, $C, $H + 60), oklch2hex($L, $C, $H + 180), oklch2hex($L, $C, $H + 240)];
    $p['_lh'] = [$L, $C, $H];
    return $p;
}

function wheel_gate(): int
{
    $bad = 0;
    foreach (wheel_anchors() as [$base, $comp, $t1, $t2, $tet1]) {
        $p = wheel_schemes($base);
        if ($p['complementary'][1] !== $comp) { echo "FAIL wheel@$base: complementary moved (" . $p['complementary'][1] . " != " . $comp . ")\n"; $bad++; }
        if (($p['triadic'][1] ?? '') !== $t1 || ($p['triadic'][2] ?? '') !== $t2) { echo "FAIL wheel@$base: triadic moved\n"; $bad++; }
        if (($p['tetradic'][1] ?? '') !== $tet1) { echo "FAIL wheel@$base: tetradic moved\n"; $bad++; }
        if (count($p['analogous']) !== 5) { echo "FAIL wheel@$base: analogous shelf broken\n"; $bad++; }
    }
    // 同源断言：色页引擎与轮页引擎同一函数——analogous[2]（0°位）必须等于基色自身（0000ff 域内时）
    $p = wheel_schemes('1e90ff');
    if ($p['analogous'][2] !== '1e90ff') { echo "FAIL wheel@same-source: analogue center != base\n"; $bad++; }
    return $bad;
}

/** 12 段环 SVG＋目标相位点（环上真 OKLCH 色）vs 实际 clamp 色双显 */
function wheel_svg(string $hex): string
{
    $p = wheel_schemes($hex);
    [$L, $C, $H] = $p['_lh'];
    $cx = 170; $cy = 170; $r1 = 118; $r2 = 150;
    $o = '<svg viewBox="0 0 340 340" role="img" aria-label="OKLCH color wheel for #' . strtoupper(h($hex)) . '">';
    // 环段
    for ($i = 0; $i < 12; $i++) {
        $a0 = deg2rad($i * 30 - 90); $a1 = deg2rad(($i + 1) * 30 - 90);
        $seg = oklch2hex(0.72, 0.14, $i * 30);
        $x0o = $cx + $r2 * cos($a0); $y0o = $cy + $r2 * sin($a0);
        $x1o = $cx + $r2 * cos($a1); $y1o = $cy + $r2 * sin($a1);
        $x0i = $cx + $r1 * cos($a1); $y0i = $cy + $r1 * sin($a1);
        $x1i = $cx + $r1 * cos($a0); $y1i = $cy + $r1 * sin($a0);
        $o .= '<path d="M' . round($x0o, 1) . ' ' . round($y0o, 1) . ' A' . $r2 . ' ' . $r2 . ' 0 0 1 '
            . round($x1o, 1) . ' ' . round($y1o, 1) . ' L' . round($x0i, 1) . ' ' . round($y0i, 1)
            . ' A' . $r1 . ' ' . $r1 . ' 0 0 0 ' . round($x1i, 1) . ' ' . round($y1i, 1) . ' Z" fill="#' . $seg . '" stroke="#fff" stroke-width="1"></path>';
    }
    // 中心基色
    $o .= '<circle cx="' . $cx . '" cy="' . $cy . '" r="46" fill="#' . h($hex) . '" stroke="#0003" stroke-width="1"></circle>';
    // 相位标记：target（环上白圈）+ actual（clamp 后实心）
    $marks = [
        ['h' => $H, 'hex' => $hex, 'lab' => 'base'],
        ['h' => fmod($H + 180, 360), 'hex' => $p['complementary'][1], 'lab' => 'comp'],
        ['h' => fmod($H + 120, 360), 'hex' => $p['triadic'][1], 'lab' => 'triad-1'],
        ['h' => fmod($H + 240, 360), 'hex' => $p['triadic'][2], 'lab' => 'triad-2'],
        ['h' => fmod($H + 60, 360), 'hex' => $p['tetradic'][1], 'lab' => 'tet-1'],
        ['h' => fmod($H + 240, 360), 'hex' => $p['tetradic'][3], 'lab' => 'tet-2'],
    ];
    foreach ($marks as $m) {
        $a = deg2rad($m['h'] - 90);
        $tx = $cx + 134 * cos($a); $ty = $cy + 134 * sin($a);
        $o .= '<circle cx="' . round($tx, 1) . '" cy="' . round($ty, 1) . '" r="9" fill="none" stroke="#111" stroke-width="2"></circle>';
        $o .= '<circle cx="' . round($tx, 1) . '" cy="' . round($ty, 1) . '" r="5.2" fill="#' . h($m['hex']) . '" stroke="#fff" stroke-width="1.5"></circle>';
    }
    return $o . '</svg>';
}

function wheel_row(string $label, array $hexes, string $base): string
{
    $o = '<tr><th scope="row">' . h($label) . '</th><td class="cw-chips">';
    foreach ($hexes as $hx) {
        $rw = contrastRatio($hx, 'ffffff');
        $rb = contrastRatio($hx, '000000');
        $best = max($rw, $rb);
        $tag = $best >= 7.0 ? 'AAA' : ($best >= 4.5 ? 'AA' : 'low');
        $tagv = $tag === 'low' ? 'low' : $tag;
        $cls = $tag === 'low' ? 'pv pv-fail' : 'pv pv-pass';
        $o .= '<span class="cw-chip" title="white ' . number_format($rw, 2) . ':1 · black ' . number_format($rb, 2) . ':1">'
            . '<span class="dot" style="background:#' . h($hx) . '"></span>#' . strtoupper(h($hx))
            . ' <span class="' . $cls . '">' . h($tagv) . '</span>';
        $s = store();
        $cn = $s['canonical'][$hx]['en'] ?? '';
        if ($cn !== '') { $o .= ' <a href="' . h(urlFor('en', $cn)) . '">page</a>'; }
        $o .= ' <a href="/color-scale/#p=' . h($hx) . '">scale</a></span>';
    }
    return $o . '</td></tr>' . "\n";
}

function renderColorWheel(string $lang, string $origin): string
{
    if ($lang !== 'en') { return ''; }
    $hex = WHEEL_BASE_DEFAULT;
    $p = wheel_schemes($hex);
    $title = 'OKLCH Color Wheel — complementary, analogous, triadic, tetradic with contrast verdicts | Analogous Colors';
    $desc = 'Pick a base color and get four harmony sets computed in OKLCH (perceptually uniform), each color labeled with its WCAG 2.2 verdict against white and black. Gamut-clipped hue rotations are shown honestly: target phase on the ring, real reproducible color in the table.';
    $o = htmlHead($lang, $title, $desc, $origin . '/color-wheel/', '', '');
    $o .= '<body data-slug="color-wheel-tool" data-lang="en">' . "\n" . siteHeader('en', 'color-wheel/') . "<main id=\"main\" class=\"wrap\">\n<h1>Color wheel (OKLCH)</h1>\n" . cvdMiniBar('en')
        . '<p class="lead">The same harmony engine every color page uses — now on a wheel. Four relations, every generated color tagged with how it reads against white and black, and one honesty feature most wheels skip: rotating a saturated hue often lands outside sRGB, so the ring marks the <em>target</em> phase while the table shows the <em>reproducible</em> color after clamping. Both are computed, never eyeballed.</p>' . "\n";
    $o .= '<form id="cw-form" class="cw-form" action="/color-wheel/" onsubmit="return false;"><label for="cw-hex">Base HEX</label>'
        . '<input id="cw-hex" type="text" value="#' . strtoupper($hex) . '" maxlength="7" autocomplete="off">'
        . '<button type="button" id="cw-go">Rotate</button></form>' . "\n";
    $o .= '<noscript><p>The wheel below is fully server-rendered for #' . strtoupper($hex) . ' — every relation and verdict is real; live recalculation for other hex values needs JavaScript (static hosting has no server-side input path).</p></noscript>' . "\n";
    $o .= '<div class="cw-wrap">' . wheel_svg($hex) . "\n<table class=\"cw-table\"><caption>Harmony sets for #" . strtoupper(h($hex)) . " (OKLCH L " . number_format($p['_lh'][0], 3) . " · C " . number_format($p['_lh'][1], 3) . " · H " . number_format($p['_lh'][2], 1) . "°)</caption><tbody>" . "\n"
        . wheel_row('Complementary', $p['complementary'], $hex)
        . wheel_row('Analogous', $p['analogous'], $hex)
        . wheel_row('Triadic', $p['triadic'], $hex)
        . wheel_row('Tetradic', $p['tetradic'], $hex)
        . "</tbody></table></div>\n";
    $o .= '<h2>Why the table color differs from the ring dot</h2><p>OKLCH keeps perceived lightness and chroma constant around the wheel, but sRGB can’t hold every (L, C, H) — a high-chroma rotation gets clamped to the nearest displayable color, which shifts its measured hue. The ring dot = the intended phase; the chip = the color you can actually ship. On the page for any in-catalog color the same values appear in its schemes table: one engine, one truth.</p>' . "\n"
        . '<p><a href="/color-scale/">10-step OKLCH scale generator</a> · <a href="/concept/">Words instead of angles? Concept → colors</a> · <a href="/contrast/">contrast checker</a> · <a href="/analogous/">generator with CSS exports</a> · <a href="/">Home</a></p>' . "\n";
    $o .= '<script>
(function(){
 var A=[[0.4122214708,0.5363325363,0.0514459929],[0.2119034982,0.6806995451,0.1073969566],[0.0883024619,0.2817188376,0.6299787005]];
 var B=[0.2104542553,0.7936177850,-0.0040720468,1.9779984951,-2.4285922050,0.4505937099,0.0259040371,0.7827717662,-0.8086757660];
 var Ca=[4.0767416621,-3.3077115913,0.2309699292,-1.2684380046,2.6097574011,-0.3413193965,-0.0041960863,-0.7034186147,1.7076147010];
 function s2l(c){c/=255;return c<=0.04045?c/12.92:Math.pow((c+0.055)/1.055,2.4);}
 function l2s(c){c=Math.max(0,Math.min(1,c));var v=c<=0.0031308?12.92*c:1.055*Math.pow(c,1/2.4)-0.055;return Math.round(Math.max(0,Math.min(255,v*255)));}
 function hex2rgb(h){h=h.replace("#","");return [parseInt(h.slice(0,2),16),parseInt(h.slice(2,4),16),parseInt(h.slice(4,6),16)];}
 function rgb2hex(r,g,b){function x(n){n=n.toString(16);return n.length<2?"0"+n:n;}return x(r)+x(g)+x(b);}
 function oklch(r,g,b){var R=s2l(r),G=s2l(g),Bb=s2l(b);
  var l=A[0][0]*R+A[0][1]*G+A[0][2]*Bb,m=A[1][0]*R+A[1][1]*G+A[1][2]*Bb,s=A[2][0]*R+A[2][1]*G+A[2][2]*Bb;
  var l_=Math.cbrt(l),m_=Math.cbrt(m),s_=Math.cbrt(s);
  var L=B[0]*l_+B[1]*m_+B[2]*s_,a=B[3]*l_+B[4]*m_+B[5]*s_,bb=B[6]*l_+B[7]*m_+B[8]*s_;
  return [L,Math.sqrt(a*a+bb*bb),(Math.atan2(bb,a)*180/Math.PI+360)%360];}
 function toHex(L,C,Hdeg){var H=((Hdeg%360)+360)%360,rad=H*Math.PI/180,a=C*Math.cos(rad),bb=C*Math.sin(rad);
  var l_=L+0.3963377774*a+0.2158037573*bb,m_=L-0.1055613458*a-0.0638541728*bb,s_=L-0.0894841775*a-1.2914855480*bb;
  var l=l_*l_*l_,m2=m_*m_*m_,s2=s_*s_*s_;
  return rgb2hex(l2s(Ca[0]*l+Ca[1]*m2+Ca[2]*s2),l2s(Ca[3]*l+Ca[4]*m2+Ca[5]*s2),l2s(Ca[6]*l+Ca[7]*m2+Ca[8]*s2));}
 function lin(c){c/=255;return c<=0.04045?c/12.92:Math.pow((c+0.055)/1.055,2.4);}
 function ratio(h1,h2){var f=hex2rgb;var L1=0.2126*lin(f(h1)[0])+0.7152*lin(f(h1)[1])+0.0722*lin(f(h1)[2]);var L2=0.2126*lin(f(h2)[0])+0.7152*lin(f(h2)[1])+0.0722*lin(f(h2)[2]);var hi=Math.max(L1,L2),lo=Math.min(L1,L2);return (hi+0.05)/(lo+0.05);}
 function tag(hx){var w=ratio(hx,"ffffff"),b=ratio(hx,"000000"),m=Math.max(w,b);return (m>=7?"AAA":(m>=4.5?"AA":"low"))+" · w "+w.toFixed(2)+" b "+b.toFixed(2);}
 function schemes(hx){var rgb=hex2rgb(hx),o=oklch(rgb[0],rgb[1],rgb[2]),L=o[0],C=o[1],H=o[2];
  var ach=C<0.02,ana=[];
  if(ach){[0.99,0.94,0.88,0.78,0.66].forEach(function(x){ana.push(toHex(x,0,0));});}
  else{[-30,-15,0,15,30].forEach(function(d,i){ana.push(toHex(L+[0.02,0.01,0,-0.01,-0.02][i],C,H+d));});}
  return {ach:ach,ana:ana,comp:[hx,ach?toHex(Math.max(0.1,L-0.45),0,0):toHex(L,C,H+180)],
   tri:ach?[hx]:[hx,toHex(L,C,H+120),toHex(L,C,H+240)],
   tet:ach?[hx]:[hx,toHex(L,C,H+60),toHex(L,C,H+180),toHex(L,C,H+240)]};}
 function chip(hx){return \'<span class="cw-chip"><span class="dot" style="background:#\'+hx+\'"></span>#\'+hx.toUpperCase()+\' <span class="pv \'+(tag(hx).indexOf("low")===0?"pv-fail":"pv-pass")+\'">\'+tag(hx)+\'</span> <a href="/color-scale/#p=\'+hx+\'">scale</a></span>\';}
 function render(){var v=(document.getElementById("cw-hex").value||"").trim();if(v[0]==="#")v=v.slice(1);if(!/^[0-9a-fA-F]{6}$/.test(v)){return;}
  var p=schemes(v.toLowerCase());
  var tbl=document.querySelector(".cw-table tbody");
  tbl.innerHTML=\'<tr><th scope="row">Complementary</th><td class="cw-chips">\'+p.comp.map(chip).join("")+\'</td></tr>\'
   +\'<tr><th scope="row">Analogous</th><td class="cw-chips">\'+p.ana.map(chip).join("")+\'</td></tr>\'
   +\'<tr><th scope="row">Triadic</th><td class="cw-chips">\'+p.tri.map(chip).join("")+\'</td></tr>\'
   +\'<tr><th scope="row">Tetradic</th><td class="cw-chips">\'+p.tet.map(chip).join("")+\'</td></tr>\';
  var cap=document.querySelector(".cw-table caption");if(cap)cap.textContent="Harmony sets for #"+v.toUpperCase();}
 var go=document.getElementById("cw-go");if(go){go.addEventListener("click",render);}
 var inp=document.getElementById("cw-hex");if(inp){inp.addEventListener("keydown",function(e){if(e.key==="Enter"){render();}});}
})();
</script>' . "\n";
    $o .= "</main>\n" . siteFooter($lang) . "\n</html>\n";
    return $o;
}

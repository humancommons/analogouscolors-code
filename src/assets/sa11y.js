/*
 * Sa11y —— 英雄功能内核：安全类似色 = 和谐(类似/互补) + WCAG对比达标 + 色盲可辨，三合一。
 * 依赖共享 ColorVision(色盲模拟/ΔE/对比)。OKLCH 一等公民：类似色与明度重排在感知均匀空间做。
 * 纯客观计算，可 node 验证。暴露 window.Sa11y / module.exports。
 */
(function (root, factory) {
  var CV = (typeof ColorVision !== 'undefined') ? ColorVision : (typeof require === 'function' ? require('./colorvision.js') : null);
  var api = factory(CV);
  if (typeof module === 'object' && module.exports) module.exports = api;
  root.Sa11y = api;
})(typeof self !== 'undefined' ? self : this, function (CV) {
  'use strict';
  function clamp255(v){ return Math.max(0, Math.min(255, Math.round(v))); }
  function hex2rgb(h){ h=(h||'').replace('#','').trim(); if(h.length===3)h=h.split('').map(function(c){return c+c;}).join(''); if(!/^[0-9a-f]{6}$/i.test(h))return null; var n=parseInt(h,16);return[(n>>16)&255,(n>>8)&255,n&255]; }
  function rgb2hex(r,g,b){ return '#'+[r,g,b].map(function(v){return clamp255(v).toString(16).padStart(2,'0');}).join('').toUpperCase(); }
  function s2l(c){ c/=255; return c<=0.04045?c/12.92:Math.pow((c+0.055)/1.055,2.4); }
  function l2s(c){ var v=c<=0.0031308?c*12.92:1.055*Math.pow(c,1/2.4)-0.055; return clamp255(v*255); }
  function rgb2oklch(r,g,b){ var R=s2l(r),G=s2l(g),B=s2l(b);
    var l=0.4122214708*R+0.5363325363*G+0.0514459929*B,m=0.2119034982*R+0.6806995451*G+0.1073969566*B,s=0.0883024619*R+0.2817188376*G+0.6299787005*B;
    var l_=Math.cbrt(l),m_=Math.cbrt(m),s_=Math.cbrt(s);
    var L=0.2104542553*l_+0.7936177850*m_-0.0040720468*s_,A=1.9779984951*l_-2.4285922050*m_+0.4505937099*s_,Bb=0.0259040371*l_+0.7827717662*m_-0.8086757660*s_;
    return [L, Math.sqrt(A*A+Bb*Bb), (Math.atan2(Bb,A)*180/Math.PI+360)%360]; }
  function oklch2hex(L,C,H){ H=((H%360)+360)%360; var rad=H*Math.PI/180,a=C*Math.cos(rad),bb=C*Math.sin(rad);
    var l_=L+0.3963377774*a+0.2158037573*bb,m_=L-0.1055613458*a-0.0638541728*bb,s_=L-0.0894841775*a-1.2914855480*bb;
    var l=l_*l_*l_,m=m_*m_*m_,s=s_*s_*s_;
    return rgb2hex(l2s(4.0767416621*l-3.3077115913*m+0.2309699292*s), l2s(-1.2684380046*l+2.6097574011*m-0.3413193965*s), l2s(-0.0041960863*l-0.7034186147*m+1.7076147010*s)); }
  // 保明度 L、降彩度 C 直到落入 sRGB 色域（避免 clamp 导致明度阶梯塌缩）
  function _lin(L,C,H){ H=((H%360)+360)%360; var rad=H*Math.PI/180,a=C*Math.cos(rad),bb=C*Math.sin(rad);
    var l_=L+0.3963377774*a+0.2158037573*bb,m_=L-0.1055613458*a-0.0638541728*bb,s_=L-0.0894841775*a-1.2914855480*bb;
    var l=l_*l_*l_,m=m_*m_*m_,s=s_*s_*s_;
    return [4.0767416621*l-3.3077115913*m+0.2309699292*s, -1.2684380046*l+2.6097574011*m-0.3413193965*s, -0.0041960863*l-0.7034186147*m+1.7076147010*s]; }
  function oklchFit(L,C,H){ var rgb=_lin(L,C,H); for(var i=0;i<32 && !(rgb[0]>=-0.002&&rgb[0]<=1.002&&rgb[1]>=-0.002&&rgb[1]<=1.002&&rgb[2]>=-0.002&&rgb[2]<=1.002); i++){ C*=0.85; rgb=_lin(L,C,H);} return rgb2hex(l2s(rgb[0]),l2s(rgb[1]),l2s(rgb[2])); }

  // 朴素类似色（与站点 paletteForHex 同常量）——好看但常低对比/色盲难辨
  function analogous(hex){ var rgb=hex2rgb(hex); if(!rgb)return[]; var o=rgb2oklch(rgb[0],rgb[1],rgb[2]); var L=o[0],C=o[1],H=o[2];
    if(C<0.02){ return [0.99,0.94,0.88,0.78,0.66].map(function(Li){return oklch2hex(Li,0,0);}); }
    var dh=[-30,-15,0,15,30], dl=[0.02,0.01,0,-0.01,-0.02];
    return dh.map(function(d,i){ return oklch2hex(L+dl[i],C,H+d); }); }

  // 可访问类似色：保持类似色相，明度在 OKLCH 里均匀重排 -> 色盲可辨 + 覆盖对比区间
  // opts.lock=true -> 种子/品牌色 1:1 原样保留在中位（针对 Adobe Leonardo #204「忽略品牌色」）
  function safeAnalogous(hex, opts){
    var rgb=hex2rgb(hex); if(!rgb)return[]; var o=rgb2oklch(rgb[0],rgb[1],rgb[2]); var L=o[0],C=o[1],H=o[2];
    if(C<0.02){ return ['#FFFFFF','#D9D9D9','#A6A6A6','#666666','#2E2E2E']; }
    var dh=[-30,-15,0,15,30];
    var Ls=[0.92,0.74,0.56,0.40,0.26];               // 明度阶梯（保证彼此可辨）
    var lock=opts&&opts.lock;
    if(lock){
      var dl=[-0.30,-0.15,0,0.15,0.30];
      return dh.map(function(d,i){
        if(d===0){ return rgb2hex(rgb[0],rgb[1],rgb[2]); }        // 品牌色 1:1 原样
        var Li=Math.min(0.96, Math.max(0.14, L+dl[i]));           // 以种子明度为锚等距分布 -> 相邻可辨
        return oklchFit(Li, C, H+d);
      });
    }
    return dh.map(function(d,i){ return oklchFit(Ls[i], C, H+d); });
  }
  // 暗色模式成对：同色相/彩度，明度阶梯反转到适配深色表面（2026 标配，多数生成器缺）
  function darkPair(hexes){
    var out=[];
    for(var i=0;i<hexes.length;i++){
      var rgb=hex2rgb(hexes[i]); if(!rgb){ out.push(hexes[i]); continue; }
      var o=rgb2oklch(rgb[0],rgb[1],rgb[2]);
      if(o[1]<0.02){ out.push(rgb2hex(rgb[0],rgb[1],rgb[2])); continue; } // 无彩色原样
      var L=o[0]; var Ld=Math.min(0.95, Math.max(0.30, 1.02 - L));       // 明度反转
      out.push(oklchFit(Ld, o[1], o[2]));
    }
    return out;
  }
  // 语义 token -> DTCG(Design Tokens Format Module) 形状 + light/dark 成对 + on* 由对比选黑/白
  function lchOf(hex){ var c=hex2rgb(hex); if(!c) return 'oklch(0 0 0)'; var o=rgb2oklch(c[0],c[1],c[2]); return 'oklch('+o[0].toFixed(3)+' '+o[1].toFixed(3)+' '+Math.round(o[2])+'deg)'; }
  function toDtcg(light, dark, brandName){
    function on(bg){ return CV.contrast('#FFFFFF',bg) >= CV.contrast('#000000',bg) ? '#FFFFFF' : '#000000'; }
    var names = ['primary','secondary','tertiary','neutral','accent'];
    var t = { color: { light:{}, dark:{}, semantic:{} } };
    for(var i=0;i<light.length;i++){
      var nm = brandName && names[i] ? names[i] : ('step'+i);
      t.color.light[nm] = { $value: light[i], $type:'color', $extensions:{ 'com.analogouscolors.oklch': lchOf(light[i]) }, $description:'light-theme step '+(i+1)+' of ramp '+(brandName||'brand') };
    }
    for(var j=0;j<dark.length;j++){
      var nmj = brandName && names[j] ? names[j] : ('step'+j);
      t.color.dark[nmj] = { $value: dark[j], $type:'color', $extensions:{ 'com.analogouscolors.oklch': lchOf(dark[j]) }, $description:'dark-theme step '+(j+1)+' of ramp '+(brandName||'brand') };
    }
    var base = light[2] || light[0] || '#000000';
    t.color.semantic = {
      brand:   { $value: base, $type:'color', $extensions:{ 'com.analogouscolors.oklch': lchOf(base) }, $description:'core brand color (ramp anchor)' },
      onBrand: { $value: on(base), $type:'color', $extensions:{ 'com.analogouscolors.oklch': lchOf(on(base)) }, $description:'text/icons on brand, contrast-checked' },
      surface: { $value: '#FFFFFF', $type:'color', $extensions:{ 'com.analogouscolors.oklch': lchOf('#FFFFFF') }, $description:'light surface' },
      onSurface:{ $value: '#111111', $type:'color', $extensions:{ 'com.analogouscolors.oklch': lchOf('#111111') }, $description:'text on light surface' },
      surfaceDark:{ $value:'#111111', $type:'color', $extensions:{ 'com.analogouscolors.oklch': lchOf('#111111') }, $description:'dark surface' },
      onSurfaceDark:{ $value: on('#111111') , $type:'color', $extensions:{ 'com.analogouscolors.oklch': lchOf(on('#111111')) }, $description:'text on dark surface' }
    };
    return t;
  }

  // 一对色是否"色盲可辨"：所有色觉类型下最小 ΔE >= thr
  function cvdDistinguishable(a,b,thr){ thr=thr||12; var t=['protanopia','deuteranopia','tritanopia','achromatopsia']; var min=1e9;
    for(var i=0;i<t.length;i++){ var de=CV.deltaE(a,b,t[i]); if(de<min)min=de; }
    return { minDE:min, ok:min>=thr }; }

  // 一个色的推荐前景（黑/白）+ 对比
  function textOn(hex){ var w=CV.contrast('#FFFFFF',hex), b=CV.contrast('#000000',hex); var best=w>=b?'#FFFFFF':'#000000';
    return { best:best, ratio:(w>=b?w:b).toFixed(2), aa:(w>=b?w:b)>=4.5 }; }

  // 评估一整套调色板：逐对(相邻)可辨性 + 每色对比 —— 用于绿/红标
  function evaluate(pal){ var adj=[], issues=[];
    for(var i=0;i<pal.length;i++){ var tx=textOn(pal[i]); if(!tx.aa) issues.push({type:'contrast',hex:pal[i],ratio:tx.ratio});
      if(i>0){ var d=cvdDistinguishable(pal[i-1],pal[i]); adj.push({pair:[pal[i-1],pal[i]],minDE:+d.minDE.toFixed(1),distinguishable:d.ok}); if(!d.ok) issues.push({type:'cvd',pair:[pal[i-1],pal[i]],minDE:+d.minDE.toFixed(1)}); } }
    return { adjacent:adj, issues:issues, safe:issues.length===0 }; }

  // WCAG 等级（对比比值 -> AAA/AA/AA-large/Fail）
  function wcagGrade(r){ return r>=7?'AAA':r>=4.5?'AA':r>=3?'AA Large':'Fail'; }
  // 全两两对比矩阵（把 WebAIM「只查两色」升级成整板）
  function matrix(hexes){ var cells=[];
    for(var i=0;i<hexes.length;i++){ var row=[]; for(var j=0;j<hexes.length;j++){ if(i===j){row.push(null);continue;} var r=CV.contrast(hexes[i],hexes[j]); row.push({ratio:+r.toFixed(2),grade:wcagGrade(r)}); } cells.push(row); }
    return { colors:hexes, cells:cells }; }
  // 审计：矩阵 + 低对比色对 + 色盲混淆对 + 结论。可导出 JSON / 分享 URL（页面做）
  function audit(palette){ var m=matrix(palette); var low=[],cvd=[];
    for(var i=0;i<palette.length;i++) for(var j=i+1;j<palette.length;j++){
      var g=m.cells[i][j]; if(g && g.grade==='Fail') low.push({pair:[palette[i],palette[j]],ratio:g.ratio});
      var c=cvdDistinguishable(palette[i],palette[j]); if(!c.ok) cvd.push({pair:[palette[i],palette[j]],minDE:+c.minDE.toFixed(1)});
    }
    return { source:'https://www.analogouscolors.com/', generated:new Date().toISOString(), colors:palette, colorDetails:palette.map(function(h){var c=hex2rgb(h);if(!c)return {hex:h,oklch:null};var o=rgb2oklch(c[0],c[1],c[2]);return {hex:h,oklch:[+o[0].toFixed(3),+o[1].toFixed(3),+o[2].toFixed(1)]};}), matrix:m, lowContrastPairs:low, colorblindConfusions:cvd,
      wcagPairsPass: (palette.length<2)||low.length===0, cvdPass: (palette.length<2)||cvd.length===0,
      overall: (low.length===0&&cvd.length===0)?'PASS':(low.length+cvd.length) }; }

  return { hex2rgb:hex2rgb, rgb2hex:rgb2hex, rgb2oklch:rgb2oklch, oklch2hex:oklch2hex, oklchFit:oklchFit, analogous:analogous, safeAnalogous:safeAnalogous, darkPair:darkPair, toDtcg:toDtcg, cvdDistinguishable:cvdDistinguishable, textOn:textOn, evaluate:evaluate, wcagGrade:wcagGrade, matrix:matrix, audit:audit };
});

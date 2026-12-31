/*
 * ColorConv —— HEX/RGB/HSL/HSV/CMYK/OKLCH 全双向转换（客户端，供 /color-converter/）。
 * OKLCH 复用 Sa11y(=站点 paletteForHex 同算法)。纯客观计算，node 可验。
 */
(function (root, factory) {
  var S = (typeof Sa11y !== 'undefined') ? Sa11y : (typeof require === 'function' ? require('./sa11y.js') : null);
  var api = factory(S);
  if (typeof module === 'object' && module.exports) module.exports = api;
  root.ColorConv = api;
})(typeof self !== 'undefined' ? self : this, function (S) {
  'use strict';
  function clamp255(v){ return Math.max(0, Math.min(255, Math.round(v))); }
  function hex2rgb(h){ h=(h||'').replace('#','').trim(); if(h.length===3)h=h.split('').map(function(c){return c+c;}).join(''); if(!/^[0-9a-f]{6}$/i.test(h))return null; var n=parseInt(h,16);return[(n>>16)&255,(n>>8)&255,n&255]; }
  function rgb2hex(r,g,b){ return '#'+[r,g,b].map(function(v){return clamp255(v).toString(16).padStart(2,'0');}).join('').toUpperCase(); }
  function rgb2hsl(r,g,b){ r/=255;g/=255;b/=255; var mx=Math.max(r,g,b),mn=Math.min(r,g,b),d=mx-mn,h=0,s=0,l=(mx+mn)/2; if(d){ s=l>0.5?d/(2-mx-mn):d/(mx+mn); if(mx===r)h=(g-b)/d+(g<b?6:0); else if(mx===g)h=(b-r)/d+2; else h=(r-g)/d+4; h*=60;} return [Math.round(h),Math.round(s*100),Math.round(l*100)]; }
  function hsl2rgb(h,s,l){ h=((h%360)+360)%360; s/=100;l/=100; var c=(1-Math.abs(2*l-1))*s, x=c*(1-Math.abs((h/60)%2-1)), m=l-c/2, r,g,b; if(h<60){r=c;g=x;b=0;}else if(h<120){r=x;g=c;b=0;}else if(h<180){r=0;g=c;b=x;}else if(h<240){r=0;g=x;b=c;}else if(h<300){r=x;g=0;b=c;}else{r=c;g=0;b=x;} return [Math.round((r+m)*255),Math.round((g+m)*255),Math.round((b+m)*255)]; }
  function rgb2hsv(r,g,b){ r/=255;g/=255;b/=255; var mx=Math.max(r,g,b),mn=Math.min(r,g,b),d=mx-mn,h=0,s=mx?d/mx:0,v=mx; if(d){ if(mx===r)h=(g-b)/d+(g<b?6:0); else if(mx===g)h=(b-r)/d+2; else h=(r-g)/d+4; h*=60;} return [Math.round(h),Math.round(s*100),Math.round(v*100)]; }
  function hsv2rgb(h,s,v){ h=((h%360)+360)%360; s/=100;v/=100; var c=v*s,x=c*(1-Math.abs((h/60)%2-1)),m=v-c,r,g,b; if(h<60){r=c;g=x;b=0;}else if(h<120){r=x;g=c;b=0;}else if(h<180){r=0;g=c;b=x;}else if(h<240){r=0;g=x;b=c;}else if(h<300){r=x;g=0;b=c;}else{r=c;g=0;b=x;} return [Math.round((r+m)*255),Math.round((g+m)*255),Math.round((b+m)*255)]; }
  function rgb2cmyk(r,g,b){ r/=255;g/=255;b/=255; var k=1-Math.max(r,g,b); if(k>=1)return[0,0,0,100]; return [Math.round((1-r-k)/(1-k)*100),Math.round((1-g-k)/(1-k)*100),Math.round((1-b-k)/(1-k)*100),Math.round(k*100)]; }
  function all(hexOrRgb){ var rgb = Array.isArray(hexOrRgb)?hexOrRgb:hex2rgb(hexOrRgb); if(!rgb)return null;
    return { hex: rgb2hex(rgb[0],rgb[1],rgb[2]), rgb: rgb, hsl: rgb2hsl.apply(null,rgb), hsv: rgb2hsv.apply(null,rgb), cmyk: rgb2cmyk.apply(null,rgb), oklch: S && S.rgb2oklch ? S.rgb2oklch(rgb[0],rgb[1],rgb[2]).map(function(v,i){return i<2?+v.toFixed(4):Math.round(v);}) : null }; }
  return { hex2rgb:hex2rgb, rgb2hex:rgb2hex, rgb2hsl:rgb2hsl, hsl2rgb:hsl2rgb, rgb2hsv:rgb2hsv, hsv2rgb:hsv2rgb, rgb2cmyk:rgb2cmyk, all:all, rgb2oklch: S&&S.rgb2oklch, oklch2hex: S&&S.oklch2hex };
});

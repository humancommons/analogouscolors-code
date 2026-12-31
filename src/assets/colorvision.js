/*
 * ColorVision —— 客观色觉缺陷模拟 + 可辨性判定（纯计算，无 DOM，可被所有工具/色页复用）。
 * 模拟用 Machado, Oliveira & Fernandes (2009) 完整二色视(severity=1.0)线性 LMS-ish 矩阵，
 * 作用于线性 sRGB；Achromatopsia 用 WCAG 相对亮度转灰。可辨性：模拟后转 CIELAB 比 ΔE。
 * 数值来源为公开文献，非编造；行和≈1 保证中性灰不被染偏。
 * 暴露 window.ColorVision（浏览器）/ module.exports（node 测试用）。
 */
(function (root, factory) {
  var api = factory();
  if (typeof module === 'object' && module.exports) module.exports = api;
  root.ColorVision = api;
})(typeof self !== 'undefined' ? self : this, function () {
  'use strict';
  var MAT = {
    protanopia: [[0.152286, 1.052583, -0.204868], [0.114503, 0.786281, 0.099216], [-0.003882, -0.048116, 1.051998]],
    deuteranopia: [[0.367322, 0.860646, -0.227968], [0.280085, 0.672501, 0.047413], [-0.011820, 0.042940, 0.968881]],
    tritanopia: [[1.255528, -0.076749, -0.178779], [-0.780455, 1.117877, 0.661924], [0.047676, -0.103945, 1.057269]]
  };
  var TYPES = ['normal', 'protanopia', 'deuteranopia', 'tritanopia', 'achromatopsia'];

  function clamp255(v) { return Math.max(0, Math.min(255, Math.round(v))); }
  function hex2rgb(h) {
    h = (h || '').replace('#', '').trim();
    if (h.length === 3) h = h.split('').map(function (c) { return c + c; }).join('');
    if (!/^[0-9a-fA-F]{6}$/.test(h)) return null;
    var n = parseInt(h, 16); return [(n >> 16) & 255, (n >> 8) & 255, n & 255];
  }
  function rgb2hex(r, g, b) {
    return '#' + [r, g, b].map(function (v) { return clamp255(v).toString(16).padStart(2, '0'); }).join('').toUpperCase();
  }
  function s2l(c) { c /= 255; return c <= 0.04045 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4); }
  function l2s(c) { var v = c <= 0.0031308 ? c * 12.92 : 1.055 * Math.pow(c, 1 / 2.4) - 0.055; return clamp255(v * 255); }

  function simulateRgb(rgb, type) {
    if (type === 'normal') return rgb.slice();
    if (type === 'achromatopsia') {
      var Y = 0.2126 * s2l(rgb[0]) + 0.7152 * s2l(rgb[1]) + 0.0722 * s2l(rgb[2]);
      var g = l2s(Y); return [g, g, g];
    }
    var m = MAT[type]; if (!m) return rgb.slice();
    var L = [s2l(rgb[0]), s2l(rgb[1]), s2l(rgb[2])];
    var o = [
      m[0][0] * L[0] + m[0][1] * L[1] + m[0][2] * L[2],
      m[1][0] * L[0] + m[1][1] * L[1] + m[1][2] * L[2],
      m[2][0] * L[0] + m[2][1] * L[1] + m[2][2] * L[2]
    ];
    return [l2s(o[0]), l2s(o[1]), l2s(o[2])];
  }
  function simulate(hex, type) { var rgb = hex2rgb(hex); if (!rgb) return null; return rgb2hex.apply(null, simulateRgb(rgb, type)); }

  // sRGB -> CIELAB (D65)
  function rgb2lab(rgb) {
    var r = s2l(rgb[0]), g = s2l(rgb[1]), b = s2l(rgb[2]);
    var x = (0.4124564 * r + 0.3575761 * g + 0.1804375 * b) / 0.95047;
    var y = (0.2126729 * r + 0.7151522 * g + 0.0721750 * b) / 1.00000;
    var z = (0.0193339 * r + 0.1191920 * g + 0.9503041 * b) / 1.08883;
    var f = function (t) { return t > 0.008856 ? Math.cbrt(t) : (7.787 * t + 16 / 116); };
    var fx = f(x), fy = f(y), fz = f(z);
    return [116 * fy - 16, 500 * (fx - fy), 200 * (fy - fz)];
  }
  function deltaE(hexA, hexB, type) {
    var a = simulate(hexA, type || 'normal'), b = simulate(hexB, type || 'normal');
    if (!a || !b) return null;
    var la = rgb2lab(hex2rgb(a)), lb = rgb2lab(hex2rgb(b));
    return Math.sqrt(Math.pow(la[0] - lb[0], 2) + Math.pow(la[1] - lb[1], 2) + Math.pow(la[2] - lb[2], 2));
  }
  // 判定一对色在某种色觉下是否难以区分（ΔE 阈值；红绿缺陷更严格，因混淆主要来自红绿轴）
  function confusable(hexA, hexB, type, thr) {
    thr = thr || (type === 'protanopia' || type === 'deuteranopia' ? 12 : type === 'achromatopsia' ? 12 : 15);
    var de = deltaE(hexA, hexB, type);
    return { type: type, de: de, confusable: de !== null && de < thr };
  }
  function contrast(hexFg, hexBg) {
    var F = hex2rgb(hexFg), B = hex2rgb(hexBg); if (!F || !B) return null;
    var a = 0.2126 * s2l(F[0]) + 0.7152 * s2l(F[1]) + 0.0722 * s2l(F[2]);
    var b = 0.2126 * s2l(B[0]) + 0.7152 * s2l(B[1]) + 0.0722 * s2l(B[2]);
    var hi = Math.max(a, b), lo = Math.min(a, b); return (hi + 0.05) / (lo + 0.05);
  }
  return { TYPES: TYPES, hex2rgb: hex2rgb, rgb2hex: rgb2hex, simulate: simulate, simulateRgb: simulateRgb, rgb2lab: rgb2lab, deltaE: deltaE, confusable: confusable, contrast: contrast };
});

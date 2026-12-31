/*
 * apca.js —— APCA 0.0.98G-4g 的**自实现**（浏览器 window.APCA + node module.exports）。
 * 许可立场（重要）：**不 import apca-w3**（其为 "Limited W3 License" / patents pending / AGPL 兜底，
 * 第三方评审列为 license trap）。本文件为独立实现，常数取自 fenestra-core/src/apca.rs（MIT）。
 * 复验：12 条官方参考向量全过（见 tools/test_apca.js），tolerance <0.01。
 * 法律：APCA 仍属 WCAG3 草案、且"专利 pending" -> 对外主判据用 WCAG 2.2；APCA 标"草案参考指标、非 EAA 法定"。
 */
(function (root, factory) {
  var api = factory();
  if (typeof module === 'object' && module.exports) module.exports = api;
  root.APCA = api;
})(typeof self !== 'undefined' ? self : this, function () {
  'use strict';
  var MAIN_TRC = 2.4, S_R = 0.2126729, S_G = 0.7151522, S_B = 0.0721750;
  var NORM_BG = 0.56, NORM_TX = 0.57, REV_BG = 0.65, REV_TX = 0.62;
  var BLK_THRS = 0.022, BLK_CLMP = 1.414, LO_CLIP = 0.1, SCALE = 1.14, LO_OFFSET = 0.027;
  function _lin(c) { return Math.pow(c / 255, MAIN_TRC); }
  function _Y(rgb) { return S_R * _lin(rgb[0]) + S_G * _lin(rgb[1]) + S_B * _lin(rgb[2]); }
  function _clamp(v) { return v < BLK_THRS ? v + Math.pow(BLK_THRS - v, BLK_CLMP) : v; }
  function _rgb(x) {
    if (Object.prototype.toString.call(x) === '[object Array]') return x;
    var h = String(x).replace('#', '').trim();
    if (h.length === 3) h = h.split('').map(function (c) { return c + c; }).join('');
    var n = parseInt(h, 16);
    return [(n >> 16) & 255, (n >> 8) & 255, n & 255];
  }
  function contrastAPCA(fg, bg) {   // Lc, signed; fg=text, bg=background
    var Ytx = _clamp(_Y(_rgb(fg))), Ybg = _clamp(_Y(_rgb(bg))), outY;
    if (Ytx < Ybg) { outY = (Math.pow(Ybg, NORM_BG) - Math.pow(Ytx, NORM_TX)) * SCALE; outY = outY >= LO_CLIP ? outY - LO_OFFSET : 0; }
    else { outY = (Math.pow(Ybg, REV_BG) - Math.pow(Ytx, REV_TX)) * SCALE; outY = outY <= -LO_CLIP ? outY + LO_OFFSET : 0; }
    return outY * 100;
  }
  // Lc thresholds (草案指标，readtech.org Bronze/Silver/Gold 简化): body 推荐 75, 下限 60, 大字 45, 任何文字地板 30
  function grade(Lc) { var a = Math.abs(Lc); return a >= 90 ? 'best' : a >= 75 ? 'body-recommended' : a >= 60 ? 'body-min' : a >= 45 ? 'large-only' : a >= 30 ? 'minimum' : 'fail'; }
  return { contrastAPCA: contrastAPCA, grade: grade };
});

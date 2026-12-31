// ==UserScript==
// @name         Analogous Colors — Color-Blind & Contrast Viewer
// @namespace    https://analogouscolors.com/
// @version      1.0.0
// @description  Viewing aid: preview ANY website as a person with protanopia / deuteranopia / tritanopia / achromatopsia sees it, or boost contrast. It helps you SEE — it does not "fix" the site. By analogouscolors.com
// @author       Analogous Colors
// @match        *://*/*
// @grant        none
// @run-at       document-idle
// @noframes
// ==/UserScript==
(function () {
  'use strict';
  if (window.__cvdViewer) return; window.__cvdViewer = true;

  // Machado et al. (2009) full-severity dichromacy matrices, applied in linearRGB.
  var MAT = {
    protanopia:   [0.152286, 1.052583, -0.204868, 0.114503, 0.786281, 0.099216, -0.003882, -0.048116, 1.051998],
    deuteranopia: [0.367322, 0.860646, -0.227968, 0.280085, 0.672501, 0.047413, -0.011820, 0.042940, 0.968881],
    tritanopia:   [1.255528, -0.076749, -0.178779, -0.780455, 1.117877, 0.661924, 0.047676, -0.103945, 1.057269]
  };
  var LUM = [0.2126, 0.7152, 0.0722];
  function fevals(m) {
    // 3x3 (or luminance) -> feColorMatrix 4x5, alpha passthrough
    if (m === 'lum') m = [LUM[0], LUM[1], LUM[2], LUM[0], LUM[1], LUM[2], LUM[0], LUM[1], LUM[2]];
    return [m[0], m[1], m[2], 0, 0, m[3], m[4], m[5], 0, 0, m[6], m[7], m[8], 0, 0, 0, 0, 0, 1, 0].join(' ');
  }
  var MODES = ['off', 'protanopia', 'deuteranopia', 'tritanopia', 'achromatopsia', 'contrast'];
  var LABEL = { off: 'Normal', protanopia: 'Protanopia (no red)', deuteranopia: 'Deuteranopia (no green)', tritanopia: 'Tritanopia (no blue)', achromatopsia: 'Achromatopsia (no color)', contrast: 'High contrast' };

  // inject SVG filters once
  var NS = 'http://www.w3.org/2000/svg';
  var svg = document.createElementNS(NS, 'svg');
  svg.setAttribute('width', '0'); svg.setAttribute('height', '0');
  svg.setAttribute('style', 'position:absolute');
  var defs = document.createElementNS(NS, 'defs');
  ['protanopia', 'deuteranopia', 'tritanopia'].forEach(function (k) {
    var f = document.createElementNS(NS, 'filter');
    f.setAttribute('id', 'cvd-' + k); f.setAttribute('color-interpolation-filters', 'linearRGB');
    var m = document.createElementNS(NS, 'feColorMatrix');
    m.setAttribute('type', 'matrix'); m.setAttribute('values', fevals(MAT[k]));
    f.appendChild(m); defs.appendChild(f);
  });
  var fa = document.createElementNS(NS, 'filter'); fa.setAttribute('id', 'cvd-achromatopsia'); fa.setAttribute('color-interpolation-filters', 'linearRGB');
  var ma = document.createElementNS(NS, 'feColorMatrix'); ma.setAttribute('type', 'matrix'); ma.setAttribute('values', fevals('lum')); fa.appendChild(ma); defs.appendChild(fa);
  svg.appendChild(defs);
  (document.body || document.documentElement).appendChild(svg);

  var idx = 0;
  function apply() {
    var mode = MODES[idx], el = document.documentElement;
    if (mode === 'off') { el.style.filter = ''; }
    else if (mode === 'contrast') { el.style.filter = 'contrast(1.45) saturate(1.15) brightness(1.02)'; }
    else { el.style.filter = 'url(#cvd-' + mode + ')'; }
    var b = document.getElementById('cvd-btn'); if (b) { b.textContent = '👁 ' + LABEL[mode]; b.title = 'Color-blind / contrast viewer by analogouscolors.com — viewing aid only'; }
  }
  var btn = document.createElement('button');
  btn.id = 'cvd-btn';
  btn.style.cssText = 'position:fixed;right:12px;bottom:12px;z-index:2147483647;background:#0b3d2e;color:#fff;border:0;border-radius:22px;padding:9px 14px;font:600 13px system-ui;cursor:pointer;box-shadow:0 2px 8px rgba(0,0,0,.3)';
  btn.title = 'Color-blind / contrast viewer by analogouscolors.com — viewing aid only';
  btn.addEventListener('click', function () { idx = (idx + 1) % MODES.length; apply(); });
  var credit = document.createElement('a');
  credit.href = 'https://analogouscolors.com/cvd-viewer/'; credit.target = '_blank'; credit.rel = 'noopener';
  credit.textContent = 'analogouscolors';
  credit.style.cssText = 'position:fixed;right:14px;bottom:52px;z-index:2147483647;color:#0b3d2e;font:600 10px system-ui;background:#fff;padding:2px 6px;border-radius:8px;box-shadow:0 1px 4px rgba(0,0,0,.2);text-decoration:none';
  credit.title = 'Viewing aid — not a site fix';
  document.documentElement.appendChild(btn); document.documentElement.appendChild(credit);
  apply();
})();

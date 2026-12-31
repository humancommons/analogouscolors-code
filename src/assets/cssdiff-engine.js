/*
 * cssdiff-engine.js — CSS 变量 diff 的纯数学引擎（W6-1 翻案独件 #31/#4 同源）
 * 单源原则：本文件同时喂页面（window.CDE）与红测（module.exports）——页面内联件不再
 * 复制算法，杜绝 PHP/JS 镜像漂移一类雷（12-23 在册教训）。
 * 函数面：lin/lum/ratio/grade（WCAG 2.2）、rgb2oklch/oklch2hex（感知空间）、
 * hueFix（保色相救对比：固定 C/H 扫 L 到目标比值，出界即 null）、
 * SURFACES（站内四基准面，与色页矩阵同值）。
 */
(function (root, factory) {
    if (typeof module !== 'undefined' && module.exports) { module.exports = factory(); }
    else { root.CDE = factory(); }
}(typeof self !== 'undefined' ? self : this, function () {
    'use strict';
    var SURFACES = [['#FFFFFF', 'white'], ['#F5F5F5', 'light'], ['#1A1A1A', 'dark'], ['#000000', 'black']];
    function lin(c) { c /= 255; return c <= 0.04045 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4); }
    function lum(a) { return 0.2126 * lin(a[0]) + 0.7152 * lin(a[1]) + 0.0722 * lin(a[2]); }
    function ratio(a, b) { var l1 = lum(a), l2 = lum(b); var hi = Math.max(l1, l2), lo = Math.min(l1, l2); return (hi + 0.05) / (lo + 0.05); }
    function grade(r) { return r >= 7 ? 'AAA' : r >= 4.5 ? 'AA' : r >= 3 ? 'AA Large' : 'Fail'; }
    function s2l(c) { c /= 255; return c <= 0.04045 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4); }
    function rgb2oklch(r, g, b) {
        var R = s2l(r), G = s2l(g), B = s2l(b);
        var l = Math.cbrt(0.4122214708 * R + 0.5363325363 * G + 0.0514459929 * B);
        var m = Math.cbrt(0.2119034982 * R + 0.6806995451 * G + 0.1073969566 * B);
        var s = Math.cbrt(0.0883024845 * R + 0.2817188376 * G + 0.6299787005 * B);
        var L = 0.2104542553 * l + 0.793617785 * m - 0.0040720468 * s;
        var A = 1.9779984951 * l - 2.428592205 * m + 0.4505937099 * s;
        var Bb = 0.0259040371 * l + 0.7827717662 * m - 0.808675766 * s;
        var C = Math.sqrt(A * A + Bb * Bb);
        var H = Math.atan2(Bb, A) * 180 / Math.PI; if (H < 0) H += 360;
        return [L, C, H];
    }
    function _oklin(L, C, H) {
        var rad = ((H % 360) + 360) % 360 * Math.PI / 180;
        var a = C * Math.cos(rad), bb = C * Math.sin(rad);
        var l_ = L + 0.3963377774 * a + 0.2158037573 * bb;
        var m_ = L - 0.1055613458 * a - 0.0638541728 * bb;
        var s_ = L - 0.0894841775 * a - 1.2914855480 * bb;
        var ll = l_ * l_ * l_, mm = m_ * m_ * m_, ss = s_ * s_ * s_;
        return [4.0767416621 * ll - 3.3077115913 * mm + 0.2309699292 * ss,
                -1.2684380046 * ll + 2.6097574011 * mm - 0.3413193965 * ss,
                -0.0041960863 * ll - 0.7034186147 * mm + 1.7076147010 * ss];
    }
    function inGamut(v) { return v[0] >= -0.002 && v[0] <= 1.002 && v[1] >= -0.002 && v[1] <= 1.002 && v[2] >= -0.002 && v[2] <= 1.002; }
    function l2s(c) { if (c < 0) c = 0; if (c > 1) c = 1; return c <= 0.0031308 ? 12.92 * c : 1.055 * Math.pow(c, 1 / 2.4) - 0.055; }
    function oklch2rgb(L, C, H) {
        var v = _oklin(L, C, H);
        return [Math.round(l2s(v[0]) * 255), Math.round(l2s(v[1]) * 255), Math.round(l2s(v[2]) * 255)];
    }
    function toHex(rgb) { return '#' + [rgb[0], rgb[1], rgb[2]].map(function (v) { return (v < 16 ? '0' : '') + v.toString(16); }).join(''); }
    function fromHex(h) {
        h = (h || '').replace('#', '');
        if (h.length === 3) h = h[0] + h[0] + h[1] + h[1] + h[2] + h[2];
        if (!/^[0-9a-fA-F]{6}$/.test(h)) return null;
        return [parseInt(h.slice(0, 2), 16), parseInt(h.slice(2, 4), 16), parseInt(h.slice(4, 6), 16)];
    }
    /* 保色相救对比：固定 C/H，从当前 L 向亮/暗两翼步进找首个 ratio≥target 且色域内的值；
     * 目标面为浅色底优先压暗、深色底优先提亮，两翼都试取步幅小者（改动最小解）。 */
    function hueFix(hexCol, surfaceRgb, target) {
        var c = typeof hexCol === 'string' ? fromHex(hexCol) : hexCol;
        if (!c) return null;
        var o = rgb2oklch(c[0], c[1], c[2]);
        var L = o[0], C = o[1], H = o[2];
        if (C < 0.004) C = 0.02; /* 中性色给最小彩度保住可扫空间 */
        var step = 0.012;
        var dirs = lum(c) > lum(surfaceRgb) ? [-1, 1] : [1, -1];
        /* 两翼扫 L；整列扫尽不达则彩度缓降再扫（色相锁死，明度优先——高彩出界是常态） */
        for (var cs = 0; cs < 4; cs++) {
            var Cx = C * Math.pow(0.92, cs);
            for (var d = 0; d < 2; d++) {
                for (var i = 1; i <= 48; i++) {
                    var L2 = L + dirs[d] * step * i;
                    if (L2 < 0.02 || L2 > 0.99) break;
                    var Cy = Cx;
                    var linv = _oklin(L2, Cy, H);
                    for (var gy = 0; gy < 4 && !inGamut(linv); gy++) { Cy *= 0.85; linv = _oklin(L2, Cy, H); }
                    if (!inGamut(linv)) continue; /* 四级降彩仍出界＝此 L 弃（色相锁死，绝不夹取漂移） */
                    var rgb = [Math.round(l2s(linv[0]) * 255), Math.round(l2s(linv[1]) * 255), Math.round(l2s(linv[2]) * 255)];
                    if (ratio(rgb, surfaceRgb) >= target) return toHex(rgb);
                }
            }
        }
        return null;
    }
    /* 影响判定：body 4.5 门槛的 pass/broken/fixed/none 迁移 */
    function impact(beforeRgb, afterRgb, surfaceRgb) {
        var b = ratio(beforeRgb, surfaceRgb) >= 4.5, a = ratio(afterRgb, surfaceRgb) >= 4.5;
        if (b && !a) return 'broken';
        if (!b && a) return 'fixed';
        return a ? 'pass' : 'none';
    }
    return { SURFACES: SURFACES, lin: lin, lum: lum, ratio: ratio, grade: grade,
        rgb2oklch: rgb2oklch, oklch2rgb: oklch2rgb, toHex: toHex, fromHex: fromHex, hueFix: hueFix, impact: impact, inGamut: inGamut };
}));

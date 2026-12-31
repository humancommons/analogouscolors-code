/* acDominant — 段二①图片主色：降采样 + 量化桶 top-N + 类似色带。ES5 无依赖。 */
(function (g) {
  'use strict';
  function hex2rgb(h) { h = (h || '').replace('#', ''); if (h.length === 3) { h = h.split('').map(function (c) { return c + c; }).join(''); } return [parseInt(h.slice(0, 2), 16) || 0, parseInt(h.slice(2, 4), 16) || 0, parseInt(h.slice(4, 6), 16) || 0]; }
  function toHex(a) { return '#' + a.map(function (c) { c = Math.max(0, Math.min(255, Math.round(c))); return (c < 16 ? '0' : '') + c.toString(16).toUpperCase(); }).join(''); }
  // 从 Image/Canvas 抽主色：48px 降采样 → 每通道 3bit 桶计数 → top-N（跳过近黑背景噪声桶按占比>1.5%）
  g.acDominant = function (img, n) {
    n = n || 5;
    var c = document.createElement('canvas'); c.width = 48; c.height = 48;
    var ctx = c.getContext('2d');
    try { ctx.drawImage(img, 0, 0, 48, 48); } catch (e) { return null; }
    var d; try { d = ctx.getImageData(0, 0, 48, 48).data; } catch (e) { return null; }
    var buckets = {}, total = d.length / 4;
    for (var i = 0; i < d.length; i += 4) {
      if (d[i + 3] < 128) { continue; }
      var key = ((d[i] >> 5) << 6) | ((d[i + 1] >> 5) << 3) | (d[i + 2] >> 5);
      var b = buckets[key] || (buckets[key] = { c: 0, r: 0, g: 0, bl: 0 });
      b.c++; b.r += d[i]; b.g += d[i + 1]; b.bl += d[i + 2];
    }
    var arr = [];
    for (var k in buckets) { var bb = buckets[k]; arr.push({ n: bb.c, rgb: [bb.r / bb.c, bb.g / bb.c, bb.bl / bb.c] }); }
    arr.sort(function (a, b) { return b.n - a.n; });
    var out = [];
    for (var j = 0; j < arr.length && out.length < n; j++) {
      if (arr[j].n / total < 0.015 && out.length >= 2) { break; }
      var hx = toHex(arr[j].rgb);
      var dup = false;
      for (var q = 0; q < out.length; q++) {
        var A = hex2rgb(out[q]), B = hex2rgb(hx);
        if (Math.abs(A[0] - B[0]) + Math.abs(A[1] - B[1]) + Math.abs(A[2] - B[2]) < 36) { dup = true; break; }
      }
      if (!dup) { out.push(hx); }
    }
    return out.length ? out : null;
  };
})(window);

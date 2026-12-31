/* acExportKit — 段二②统一导出色板：CSS 变量 / Tailwind / JSON(DTCG) / ASE(Adobe) / 存色板盒
   单点复用：hero-lab、image picker、my-palettes、safe-analogous。无依赖，ES5。 */
(function (g) {
  'use strict';
  function hex2rgb(h) { h = (h || '').replace('#', ''); if (h.length === 3) { h = h.split('').map(function (c) { return c + c; }).join(''); } return [parseInt(h.slice(0, 2), 16) || 0, parseInt(h.slice(2, 4), 16) || 0, parseInt(h.slice(4, 6), 16) || 0]; }
  function up(h) { return '#' + (h || '').replace('#', '').toUpperCase(); }
  // 老板 12-24 常令：下载件自带官网（www 形与 canonical 同形；ASE 二进制无注记位，例外记册）
  var SRC = 'Analogous Colors - https://www.analogouscolors.com/';
  function cssVars(hexes, name) {
    return '/* ' + SRC + ' */\n:root{\n' + hexes.map(function (h, i) { return '  --' + (name || 'palette') + '-' + (i + 1) + ': ' + up(h) + ';'; }).join('\n') + '\n}';
  }
  function tailwind(hexes, name) {
    var n = name || 'brand';
    return "// tailwind.config.js — " + SRC + "\nmodule.exports = {\n  theme: { extend: { colors: {\n    '" + n + "': {\n" +
      hexes.map(function (h, i) { return "      '" + (i + 1) * 100 + "': '" + up(h) + "',"; }).join('\n') +
      "\n    }\n  } }\n}\n};";
  }
  function dtcg(hexes, name) {
    var t = { _source: 'https://www.analogouscolors.com/', $schema: 'https://design-tokens.github.io/community-group/format/', name: { $value: name || 'palette', $type: 'string' } };
    hexes.forEach(function (h, i) { var rgb = hex2rgb(h); t['swatch-' + (i + 1)] = { $value: { colorSpace: 'srgb', components: [+(rgb[0] / 255).toFixed(4), +(rgb[1] / 255).toFixed(4), +(rgb[2] / 255).toFixed(4)] }, $type: 'color' }; });
    return JSON.stringify(t, null, 2);
  }
  function aseBlob(hexes, name) {
    // ASE v1：'ASEF' + version 1 + numBlocks(2B) + 每色 [nameLen(2B)+Pascal名+UTF16零长+4×floatBE? 实为 LE: model 0=RGB, vals float, opacity float(1.0), bookColor 0/1, colorName/ColorID(2B+2B)]
    var enc = [];
    function u16(v, ascii) { var b = [v & 255, (v >> 8) & 255]; if (ascii) { b.reverse(); } enc.push.apply(enc, b); }
    function f32(v) { var buf = new ArrayBuffer(4); new DataView(buf).setFloat32(0, v, true); var u = new Uint8Array(buf); enc.push(u[0], u[1], u[2], u[3]); }
    enc = enc.concat([65, 83, 69, 70]); u16(1, true); u16(hexes.length, true);
    hexes.forEach(function (h, i) {
      var nm = (name || 'swatch') + ' ' + (i + 1);
      var nb = []; for (var k = 0; k < nm.length; k++) { nb.push(nm.charCodeAt(k)); }
      u16(nb.length); enc.push.apply(enc, nb); u16(0);
      var rgb = hex2rgb(h); f32(rgb[0] / 255); f32(rgb[1] / 255); f32(rgb[2] / 255); f32(1.0);
      u16(0, true); u16(0, true); u16(0, true);
    });
    return new Blob([new Uint8Array(enc)], { type: 'application/octet-stream' });
  }
  function dl(blob, fn) { var a = document.createElement('a'); a.href = URL.createObjectURL(blob); a.download = fn; document.body.appendChild(a); a.click(); setTimeout(function () { URL.revokeObjectURL(a.href); a.remove(); }, 2000); }
  function copy(t, btn) {
    var done = function () { var o = btn.textContent; btn.textContent = '✓'; setTimeout(function () { btn.textContent = o; }, 1200); };
    if (navigator.clipboard && navigator.clipboard.writeText) { navigator.clipboard.writeText(t).then(done, function () { legacy(t); done(); }); } else { legacy(t); done(); }
  }
  function legacy(t) { var ta = document.createElement('textarea'); ta.value = t; ta.style.position = 'fixed'; ta.style.opacity = '0'; document.body.appendChild(ta); ta.select(); try { document.execCommand('copy'); } catch (e) {} ta.remove(); }
  g.acExportKit = function (el, hexes, name) {
    if (!el || !hexes || !hexes.length) { return; }
    el.innerHTML = '';
    var mk = function (label, fn, cls) { var b = document.createElement('button'); b.className = 'btn ebtn' + (cls || ''); b.textContent = label; b.addEventListener('click', fn); el.appendChild(b); return b; };
    var css = cssVars(hexes, name);
    mk('Copy CSS', function (e) { if (window.qwTrack) window.qwTrack('export_done', { f: 'css' }); copy(css, e.target); });
    mk('Copy Tailwind', function (e) { if (window.qwTrack) window.qwTrack('export_done', { f: 'tailwind' }); copy(tailwind(hexes, name), e.target); });
    mk('Download ASE', function () { if (window.qwTrack) window.qwTrack('export_done', { f: 'ase' }); dl(aseBlob(hexes, name), (name || 'palette') + '.ase'); });
    mk('Download JSON', function () { if (window.qwTrack) window.qwTrack('export_done', { f: 'json' }); dl(new Blob([dtcg(hexes, name)], { type: 'application/json' }), (name || 'palette') + '.json'); });
    if (window.acKeepSet) { mk('Save', function () { try { window.acKeepSet(hexes, name || 'palette'); } catch (e) {} }); }
  };
  g.acExportCss = cssVars;
  g.acExportTailwind = tailwind;
  g.acExportDtcg = dtcg;
  g.acExportAseBlob = aseBlob;
  g.acExportDl = dl;
})(window);

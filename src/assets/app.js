/* 纯前端：复制、导出、以及「输入颜色出配色」。全程零网络请求。 */
(function () {
  'use strict';

  var copiedLabels = {
    en: 'Copied', es: 'Copiado', de: 'Kopiert', fr: 'Copié',
    cn: '已复制', tw: '已複製', jp: 'コピー済み', kr: '복사됨',
    pt: 'Copiado', ru: 'Скопировано', it: 'Copiato', id: 'Disalin',
    nl: 'Gekopieerd', pl: 'Skopiowano', tr: 'Kopyalandı', cs: 'Zkopírováno',
    ar: 'تم النسخ', hi: 'कॉपी हो गया', vi: 'Đã sao chép', fa: 'کپی شد',
    uk: 'Скопійовано', th: 'คัดลอกแล้ว', bn: 'কপি হয়েছে', ms: 'Disalin'
  };
  var copiedLabel = copiedLabels[document.documentElement.lang] || copiedLabels.en;

  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-copy]');
    if (!btn) return;
    var sel = btn.getAttribute('data-copy');
    var el = document.querySelector(sel);
    if (!el) return;
    var text = el.textContent.trim();
    navigator.clipboard.writeText(text).then(function () {
      if (window.qwTrack) window.qwTrack('copy_hex', { s: document.body.getAttribute('data-page') || (location.pathname.split('/')[1] || 'root') });
      var old = btn.textContent;
      btn.textContent = copiedLabel;
      setTimeout(function () { btn.textContent = old; }, 1400);
    });
  });

  var dl = document.querySelector('[data-download]');
  if (dl) dl.addEventListener('click', function () {
    var sel = dl.getAttribute('data-download');
    var el = document.querySelector(sel);
    if (!el) return;
    var blob = new Blob([el.textContent.trim()], { type: 'text/plain;charset=utf-8' });
    var a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = (document.body.getAttribute('data-slug') || 'palette') + '.css';
    a.click();
    URL.revokeObjectURL(a.href);
  });

  function s2l(c) { c /= 255; return c <= 0.04045 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4); }
  function l2s(c) { var v = c <= 0.0031308 ? c * 12.92 : 1.055 * Math.pow(c, 1 / 2.4) - 0.055; return Math.max(0, Math.min(255, Math.round(v * 255))); }
  function hex2rgb(h) { h = h.replace('#', ''); return [parseInt(h.slice(0, 2), 16), parseInt(h.slice(2, 4), 16), parseInt(h.slice(4, 6), 16)]; }
  function hex6(n) { return ('0' + Math.max(0, Math.min(255, n)).toString(16)).slice(-2); }
  function rgb2hex(r, g, b) { return '#' + hex6(r) + hex6(g) + hex6(b); }
  function rgb2oklch(r, g, b) {
    r = s2l(r); g = s2l(g); b = s2l(b);
    var l = 0.4122214708 * r + 0.5363325363 * g + 0.0514459929 * b;
    var m = 0.2119034982 * r + 0.6806995451 * g + 0.1073969566 * b;
    var s = 0.0883024619 * r + 0.2817188376 * g + 0.6299787005 * b;
    l = Math.cbrt(l); m = Math.cbrt(m); s = Math.cbrt(s);
    var L = 0.2104542553 * l + 0.7936177850 * m - 0.0040720468 * s;
    var a = 1.9779984951 * l - 2.4285922050 * m + 0.4505937099 * s;
    var bb = 0.0259040371 * l + 0.7827717662 * m - 0.8086757660 * s;
    var C = Math.sqrt(a * a + bb * bb);
    var H = Math.atan2(bb, a) * 180 / Math.PI; if (H < 0) H += 360;
    return [L, C, H];
  }
  function oklch2hex(L, C, H) {
    H = ((H % 360) + 360) % 360;
    var rad = H * Math.PI / 180, a = C * Math.cos(rad), bb = C * Math.sin(rad);
    var l_ = L + 0.3963377774 * a + 0.2158037573 * bb;
    var m_ = L - 0.1055613458 * a - 0.0638541728 * bb;
    var s_ = L - 0.0894841775 * a - 1.2914855480 * bb;
    var l = l_ * l_ * l_, m = m_ * m_ * m_, s = s_ * s_ * s_;
    return rgb2hex(l2s(4.0767416621 * l - 3.3077115913 * m + 0.2309699292 * s),
                   l2s(-1.2684380046 * l + 2.6097574011 * m - 0.3413193965 * s),
                   l2s(-0.0041960863 * l - 0.7034186147 * m + 1.7076147010 * s));
  }

  var picker = document.querySelector('#picker');
  var textInput = document.querySelector('#picker-hex');
  var out = document.querySelector('#picker-out');
  if (!picker || !out) return;

  function render(hex) {
    if (!/^#[0-9a-fA-F]{6}$/.test(hex)) return;
    var rgb = hex2rgb(hex), o = rgb2oklch(rgb[0], rgb[1], rgb[2]);
    var L = o[0], C = o[1], H = o[2];
    var list = C < 0.02
      ? [0.99, 0.94, 0.88, 0.78, 0.66].map(function (Li) { return oklch2hex(Li, 0, 0); })
      : [-30, -15, 0, 15, 30].map(function (d, i) {
          return oklch2hex(L + [0.02, 0.01, 0, -0.01, -0.02][i], C, H + d);
        });
    out.innerHTML = list.map(function (c) {
      return '<div class="sw"><div class="chip" style="background:' + c + '"></div><div class="hex">' + c + '</div></div>';
    }).join('');
    var box = document.querySelector('#picker-css');
    if (box) box.textContent = ':root{\n' + list.map(function (c, i) { return '  --analogous-' + (i + 1) + ': ' + c + ';'; }).join('\n') + '\n}';
  }

  picker.addEventListener('input', function () { textInput.value = picker.value.toUpperCase(); render(picker.value); });
  textInput.addEventListener('change', function () {
    var v = textInput.value.trim(); if (v[0] !== '#') v = '#' + v;
    if (/^#[0-9a-fA-F]{6}$/.test(v)) { picker.value = v.toLowerCase(); render(v); }
  });
  render(picker.value);
})();

/* 综合色值总表：搜索 / 按列排序 / 单空间视图切换，纯前端零请求 */
(function () {
  'use strict';
  var table = document.querySelector('#val-table');
  if (!table) return;
  var tbody = table.tBodies[0];
  var rows = Array.prototype.slice.call(tbody.rows);
  var q = document.querySelector('#val-q');
  var count = document.querySelector('#val-count');
  var viewButtons = document.querySelectorAll('.valviews [data-view]');
  var sortDir = {};

  function applyFilter() {
    var term = q ? q.value.trim().toLowerCase() : '';
    var shown = 0;
    rows.forEach(function (tr) {
      var hit = !term || tr.getAttribute('data-name').indexOf(term) !== -1;
      tr.style.display = hit ? '' : 'none';
      if (hit) shown++;
    });
    if (count) count.textContent = shown + ' / ' + rows.length;
  }

  if (q) {
    q.addEventListener('input', applyFilter);
    applyFilter();
  } else if (count) {
    count.textContent = String(rows.length);
  }

  viewButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      var v = btn.getAttribute('data-view');
      table.setAttribute('data-view', v);
      viewButtons.forEach(function (b) { b.classList.toggle('active', b === btn); });
    });
  });

  table.querySelectorAll('th[data-sort]').forEach(function (th) {
    th.style.cursor = 'pointer';
    th.addEventListener('click', function () {
      var key = th.getAttribute('data-sort');
      sortDir[key] = !sortDir[key];
      var attr = key === 'hex' ? 'data-hex' : 'data-name';
      rows.sort(function (a, b) {
        var x = a.getAttribute(attr), y = b.getAttribute(attr);
        var c = x < y ? -1 : (x > y ? 1 : 0);
        return sortDir[key] ? -c : c;
      });
      rows.forEach(function (tr) { tbody.appendChild(tr); });
      applyFilter();
    });
  });

  /* 配色色块：点击把该 hex 载入本页取色器（算法生成的任意色，不做假内链） */
  var picker = document.querySelector('#picker');
  document.addEventListener('click', function (e) {
    var chip = e.target.closest('.chip-pick');
    if (!chip || !picker) return;
    var hex = chip.getAttribute('data-hex');
    if (!/^#[0-9a-fA-F]{6}$/.test(hex)) return;
    picker.value = hex.toLowerCase();
    picker.dispatchEvent(new Event('input', { bubbles: true }));
    var tool = document.querySelector('.tool');
    if (tool) tool.scrollIntoView({ behavior: 'smooth', block: 'center' });
  });
})();

/* /cmyk/ 印刷换算器：任意 HEX -> CMYK，算法与 src/lib/color.php 的 rgb2cmyk() 一致 */
(function () {
  var pick = document.querySelector('#cmyk-pick');
  var text = document.querySelector('#cmyk-hex');
  var out  = document.querySelector('#cmyk-out');
  var prev = document.querySelector('#cmyk-preview');
  if (!pick || !text || !out) return;

  function toCmyk(hex) {
    var r = parseInt(hex.slice(1, 3), 16) / 255;
    var g = parseInt(hex.slice(3, 5), 16) / 255;
    var b = parseInt(hex.slice(5, 7), 16) / 255;
    var k = 1 - Math.max(r, g, b);
    if (k >= 1) return [0, 0, 0, 100];
    return [
      Math.round((1 - r - k) / (1 - k) * 100),
      Math.round((1 - g - k) / (1 - k) * 100),
      Math.round((1 - b - k) / (1 - k) * 100),
      Math.round(k * 100)
    ];
  }

  function render(hex) {
    var c = toCmyk(hex);
    var rgb = [parseInt(hex.slice(1, 3), 16), parseInt(hex.slice(3, 5), 16),
               parseInt(hex.slice(5, 7), 16)].join(', ');
    out.innerHTML = '<table><tr><th>HEX</th><td><code>' + hex.toUpperCase() + '</code></td></tr>'
      + '<tr><th>RGB</th><td><code>' + rgb + '</code></td></tr>'
      + '<tr><th>CMYK</th><td><code>C ' + c[0] + '% · M ' + c[1] + '% · Y '
      + c[2] + '% · K ' + c[3] + '%</code></td></tr></table>';
    if (prev) prev.style.background = hex;
  }

  function setHex(v) {
    if (!/^#[0-9a-fA-F]{6}$/.test(v)) return false;
    var hex = v.toLowerCase();
    pick.value = hex;
    text.value = hex.toUpperCase();
    render(hex);
    return true;
  }

  pick.addEventListener('input', function () { setHex(pick.value); });
  text.addEventListener('input', function () {
    var v = text.value.trim();
    if (v.charAt(0) !== '#') v = '#' + v;
    var ok = setHex(v);
    if (!ok && v.length >= 7) text.classList.add('bad');
    else text.classList.remove('bad');
  });
  setHex('#000000');
})();

/* ==================================================================
   详情页「实用工具」：多格式导出 / WCAG 试色器 / 色阶复制。
   全部本地计算，零网络请求。静态 HTML 已给出完整答案，
   这里只做用户交互后的渐进增强。
   ================================================================== */
(function () {
  'use strict';
  var box = document.querySelector('.toolbox');
  if (!box) return;

  function h2r(h) {
    h = h.replace('#', '');
    return [parseInt(h.slice(0, 2), 16), parseInt(h.slice(2, 4), 16), parseInt(h.slice(4, 6), 16)];
  }
  function lum(h) {
    var c = h2r(h).map(function (v) {
      v /= 255;
      return v <= 0.04045 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
    });
    return 0.2126 * c[0] + 0.7152 * c[1] + 0.0722 * c[2];
  }
  function ratio(a, b) {
    var x = lum(a), y = lum(b);
    return (Math.max(x, y) + 0.05) / (Math.min(x, y) + 0.05);
  }
  function copy(text, btn, label) {
    if (!navigator.clipboard) return;
    navigator.clipboard.writeText(text).then(function () {
      if (window.qwTrack) window.qwTrack('copy_hex', { s: document.body.getAttribute('data-page') || (location.pathname.split('/')[1] || 'root') });
      if (!btn) return;
      var old = btn.textContent;
      btn.textContent = label || '✓';
      setTimeout(function () { btn.textContent = old; }, 1200);
    });
  }

  var HEX = box.getAttribute('data-hex');
  var NAME = box.getAttribute('data-name');

  /* ① 多格式导出：点击直接写剪贴板，不往页面注入文字 */
  function fmtText(kind) {
    var rgb = h2r(HEX), H = HEX.toUpperCase(), c = rgb.join(', ');
    if (kind === 'css') return ':root{\n  --color: ' + HEX + ';\n  --color-rgb: ' + c + ';\n}';
    if (kind === 'scss') return '$color: ' + HEX + ';';
    if (kind === 'tailwind') return "// tailwind.config.js\ncolors: { brand: '" + HEX + "' }";
    if (kind === 'json') return JSON.stringify({ name: NAME, hex: H, rgb: rgb }, null, 2);
    if (kind === 'android') return '<color name="brand">' + H + '</color>';
    if (kind === 'swift') return '// UIColor\nlet brand = UIColor(red: ' + (rgb[0] / 255).toFixed(3)
      + ', green: ' + (rgb[1] / 255).toFixed(3) + ', blue: ' + (rgb[2] / 255).toFixed(3) + ', alpha: 1.0)';
    return HEX;
  }
  document.querySelectorAll('[data-fmt]').forEach(function (b) {
    b.addEventListener('click', function () { copy(fmtText(b.getAttribute('data-fmt')), b); });
  });

  /* 卡4 #84 一键格式串组：逐行拷（干净单行＝总管裁定①）·全拷·文件导出（头注嵌 www 官网＝署名令） */
  document.querySelectorAll('details.fmtset').forEach(function (box) {
    var rows = [];
    try { rows = JSON.parse(box.getAttribute('data-rows') || '[]'); } catch (e) {}
    var hex = box.getAttribute('data-hex') || '';
    var nm = box.getAttribute('data-name') || 'color';
    var SRC = 'https://www.analogouscolors.com/';
    var page = location.origin + location.pathname;
    box.querySelectorAll('[data-fcopy]').forEach(function (b) {
      b.addEventListener('click', function () { var i = +b.getAttribute('data-fcopy'); if (rows[i] != null) copy(String(rows[i]), b); });
    });
    var all = box.querySelector('[data-fmtall]');
    if (all) all.addEventListener('click', function () { copy(rows.join('\n'), all); });
    function save(name, text, mime) {
      var b = new Blob([text], { type: mime });
      var a = document.createElement('a');
      a.href = URL.createObjectURL(b); a.download = name;
      document.body.appendChild(a); a.click(); document.body.removeChild(a);
      setTimeout(function () { URL.revokeObjectURL(a.href); }, 4000);
    }
    var dt = box.querySelector('[data-fdltxt]');
    if (dt) dt.addEventListener('click', function () {
      save('analogouscolors-formats-' + hex.replace('#', '').toLowerCase() + '.txt',
        'Analogous Colors - ' + SRC + '\nColor: ' + nm + ' ' + hex + '\nSource page: ' + page + '\n\n' + rows.join('\n') + '\n', 'text/plain;charset=utf-8');
      if (window.qwTrack) window.qwTrack('export_done', { f: 'fmt-txt' });
    });
    var dc = box.querySelector('[data-fdlcss]');
    if (dc) dc.addEventListener('click', function () {
      var all = rows.slice(0, 7).join(' · ');
      save('analogouscolors-formats-' + hex.replace('#', '').toLowerCase() + '.css',
        '/* Analogous Colors - ' + SRC + '\n   Color: ' + nm + ' ' + hex + ' · Source page: ' + page + '\n   License: CC BY 4.0 (data) / MIT (code)\n   Formats: ' + all + '\n*/\n:root {\n  ' + rows[rows.length - 1] + '\n  /* also: ' + all + ' */\n}\n', 'text/css;charset=utf-8');
      if (window.qwTrack) window.qwTrack('export_done', { f: 'fmt-css' });
    });
  });

  /* ② WCAG 试色器：等级词从静态 HTML 的 data-* 取，交互后仍保持本地化 */
  var fg = document.querySelector('#cx-fg'), bg = document.querySelector('#cx-bg');
  var outEl = document.querySelector('#cx-ratio'), demo = document.querySelector('#cx-demo');
  if (fg && bg && outEl && demo) {
    function update() {
      var r = ratio(fg.value, bg.value);
      var lvl = r >= 7 ? 'AAA' : r >= 4.5 ? 'AA' : r >= 3 ? (outEl.getAttribute('data-large') || 'AA Large')
                                                          : (outEl.getAttribute('data-fail') || 'Fail');
      if (lvl !== update.lastLvl) { update.lastLvl = lvl; if (window.qwTrack) window.qwTrack('contrast_check_done', { r: lvl.toLowerCase().replace(/\s+/g, '-') }); }
      outEl.textContent = r.toFixed(2) + ':1 · ' + lvl;
      outEl.className = 'cx-ratio ' + (r >= 4.5 ? 'ok' : 'bad');
      demo.style.background = bg.value;
      demo.style.color = fg.value;
    }
    fg.addEventListener('input', update);
    bg.addEventListener('input', update);
  }

  /* ③ 色阶点击复制 */
  document.querySelectorAll('.step-copy').forEach(function (b) {
    b.addEventListener('click', function () {
      copy(b.getAttribute('data-hex').toUpperCase());
      b.classList.add('copied');
      setTimeout(function () { b.classList.remove('copied'); }, 900);
    });
  });

})();

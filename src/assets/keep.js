/* keep.js — 浏览器本地保存色板（localStorage，无服务器、无账号、无跟踪）。
 * 页面注入 <button data-keep> + window.KEEP_SOURCE() 返回 {name, hexes[]}。
 * 列表页 /my-palettes/ 读取同一键位。上限 50，按 hex 组合去重。 */
(function () {
  "use strict";
  var KEY = 'ac_p…s_v1';
  var I18N = {
    en: { save: 'Save palette', saved: 'Saved ✓', full: 'Storage full — remove some palettes', none: 'No saved palettes yet — use “Save palette” on any tool.' },
    de: { save: 'Palette speichern', saved: 'Gespeichert ✓', full: 'Speicher voll – bitte einige Paletten entfernen', none: 'Noch keine gespeicherten Paletten – nutzen Sie „Palette speichern“ in einem Werkzeug.' },
    es: { save: 'Guardar paleta', saved: 'Guardada ✓', full: 'Almacenamiento lleno: elimina alguna paleta', none: 'Aún no hay paletas guardadas: usa «Guardar paleta» en cualquier herramienta.' },
    fr: { save: 'Enregistrer la palette', saved: 'Enregistrée ✓', full: 'Stockage plein — supprimez des palettes', none: 'Aucune palette enregistrée — utilisez « Enregistrer la palette » dans un outil.' },
    pt: { save: 'Salvar paleta', saved: 'Salva ✓', full: 'Armazenamento cheio — remova algumas paletas', none: 'Nenhuma paleta salva ainda — use “Salvar paleta” em qualquer ferramenta.' },
    jp: { save: 'パレットを保存', saved: '保存しました ✓', full: '保存領域がいっぱいです – 不要なパレットを削除してください', none: '保存済みパレットはまだありません – 各ツールの「パレットを保存」から追加できます。' },
    cn: { save: '保存配色', saved: '已保存 ✓', full: '本地存储已满——请先删除部分配色', none: '还没有保存的配色——在任意工具页点“保存配色”即可。' },
    tw: { save: '儲存配色', saved: '已儲存 ✓', full: '本機儲存已滿——請先移除部分配色', none: '尚无儲存的配色——在任何工具頁點「儲存配色」即可。' },
  };
  function lang() {
    var l = (document.documentElement.getAttribute('lang') || 'en').toLowerCase();
    if (l.indexOf('de') === 0) return 'de'; if (l.indexOf('es') === 0) return 'es';
    if (l.indexOf('fr') === 0) return 'fr'; if (l.indexOf('pt') === 0) return 'pt';
    if (l.indexOf('ja') === 0) return 'jp';
    if (l === 'zh-tw' || l.indexOf('hant') !== -1) return 'tw';
    if (l.indexOf('zh') === 0) return 'cn';
    return 'en';
  }
  function t() { return I18N[lang()] || I18N.en; }
  function load() { try { return JSON.parse(localStorage.getItem(KEY) || '[]'); } catch (e) { return []; } }
  function store(list) { try { localStorage.setItem(KEY, JSON.stringify(list)); return true; } catch (e) { return false; } }
  window.Keep = {
    KEY: KEY, load: load, t: t,
    save: function (name, hexes, from) {
      hexes = (hexes || []).map(function (h) { return h.toUpperCase(); });
      if (hexes.length < 2) return { ok: false, reason: 'few' };
      var list = load(); var sig = hexes.join(',');
      for (var i = 0; i < list.length; i++) if (list[i].hexes.join(',') === sig) return { ok: true, dup: true, count: list.length };
      list.unshift({ name: name || sig.slice(0, 24), hexes: hexes, ts: Date.now(), from: from || location.pathname });
      if (list.length > 50) list = list.slice(0, 50);
      if (store(list)) { if (window.qwTrack) window.qwTrack('palette_create', { n: hexes.length }); return { ok: true, count: list.length }; }
      return { ok: false, reason: 'full' };
    },
    remove: function (idx) { var list = load(); list.splice(idx, 1); store(list); return list; },
    clear: function () { store([]); return []; },
  };
  /* 任意页面：带 data-keep 的按钮 + 全局 KEEP_SOURCE() -> 自动接线 */
  function autoWire() {
    document.querySelectorAll('[data-keep]').forEach(function (btn) {
      if (btn.__keepWired) return; btn.__keepWired = 1;
      var orig = t().save; btn.textContent = orig;
      btn.addEventListener('click', function () {
        var src = (typeof window.KEEP_SOURCE === 'function') ? window.KEEP_SOURCE() : null;
        if (!src) return;
        var r = Keep.save(src.name, src.hexes, location.pathname);
        if (r.ok) { btn.textContent = t().saved; btn.title = 'View saved → /my-palettes/'; setTimeout(function () { btn.textContent = orig; }, 1500); }
        else if (r.reason === 'full') { btn.textContent = t().full; setTimeout(function () { btn.textContent = orig; }, 2200); }
      });
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', autoWire); else autoWire();
})();

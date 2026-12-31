/* search-lite 壳（R2-S2·方案帧 §二 color 版，hsk 584bf7b5 制式）
 * 降级铁律：A 独立渲染；B 失败静默跳过；互不依赖。
 * 禁空壳：零结果必出 top3 兜底＋两出口（浏览 hub / 清空重试），终态不落沉默。
 * 首帧防竞态：索引未回＝骨架行；fetch 失败单次 700ms 延迟重试；seq 序号闸，旧答不覆新问。
 * 可观测：window.__slB（retry/loadState/zeroRate/seqDrop 计数）。
 * 纯函数区（harness 可 eval）与 DOM 区严格分离：document 在场才 init。
 */
(function (root) {
'use strict';

/* ---------- 纯函数区（无 DOM） ---------- */
function slNorm(s) {
    return String(s == null ? '' : s).toLowerCase().trim().replace(/\s+/g, ' ')
        .normalize('NFD').replace(/[\u0300-\u036f]/g, '');
}
function slParse(q) {
    var t = String(q || '').trim(), hx = null;
    var m = /^#?([0-9a-f]{3})$/.exec(t) || /^#?([0-9a-f]{6})$/i.exec(t);
    if (m) {
        hx = m[1].length === 3 ? m[1].split('').map(function (c) { return c + c; }).join('') : m[1].toLowerCase();
        return { hex: hx, text: '' };
    }
    return { hex: null, text: slNorm(t) };
}
function slLev(a, b, cap) {
    if (Math.abs(a.length - b.length) > cap) return cap + 1;
    var pv = [], cv = [], i, j, d;
    for (j = 0; j <= b.length; j++) pv[j] = j;
    for (i = 1; i <= a.length; i++) {
        cv = [i];
        for (j = 1; j <= b.length; j++) {
            d = Math.min(pv[j] + 1, cv[j - 1] + 1, pv[j - 1] + (a[i - 1] === b[j - 1] ? 0 : 1));
            cv[j] = d;
        }
        pv = cv;
    }
    return pv[b.length];
}
function slS2l(v) { v /= 255; return v <= 0.04045 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4); }
function slOklab(rgb) {
    var R = slS2l(rgb[0]), G = slS2l(rgb[1]), B = slS2l(rgb[2]);
    var l = Math.cbrt(0.4122214708 * R + 0.5363325363 * G + 0.0514459929 * B);
    var m = Math.cbrt(0.2119034982 * R + 0.6806995451 * G + 0.1073969566 * B);
    var s = Math.cbrt(0.0883024619 * R + 0.2817188376 * G + 0.6299787005 * B);
    return [0.2104542553 * l + 0.7936177850 * m - 0.0040720468 * s,
            1.9779984951 * l - 2.4285922050 * m + 0.4505937099 * s,
            0.0259040371 * l + 0.7827717662 * m - 0.8086757660 * s];
}
function slHexRgb(h) { return [parseInt(h.slice(0, 2), 16), parseInt(h.slice(2, 4), 16), parseInt(h.slice(4, 6), 16)]; }
/* 感知档：hex → 索引内最近名（B2，诚实=ΔE 带展示由渲染层负责） */
function slPerc(idx, hex, n) {
    if (!hex) return [];
    var q = slOklab(slHexRgb(hex)), out = [];
    for (var i = 0; i < idx.length; i++) {
        var e = idx[i]; if (!e.h) continue;
        var L = slOklab(slHexRgb(e.h));
        out.push({ e: e, de: Math.sqrt((L[0] - q[0]) * (L[0] - q[0]) + (L[1] - q[1]) * (L[1] - q[1]) + (L[2] - q[2]) * (L[2] - q[2])) });
    }
    out.sort(function (a, b) { return a.de - b.de; });
    return out.slice(0, n || 4);
}
/* A 档：前缀/全等直达（全等权前置） */
function slA(idx, text, cap) {
    var pre = [], exact = [];
    if (!text) return [];
    for (var i = 0; i < idx.length; i++) {
        var nm = slNorm(idx[i].n);
        if (!nm) continue;
        if (nm === text) exact.push(idx[i]);
        else if (nm.indexOf(text) === 0) pre.push(idx[i]);
        if (exact.length + pre.length >= (cap || 6)) break;
    }
    return exact.concat(pre).slice(0, cap || 6);
}
/* B1 档：模糊 did-you-mean（≤2），排除已中者 */
function slFuzzy(idx, text, cap) {
    if (!text || text.length < 3) return [];
    var out = [];
    for (var i = 0; i < idx.length && out.length < (cap || 3); i++) {
        var nm = slNorm(idx[i].n);
        if (!nm) continue;
        var d = slLev(text, nm, 2);
        if (d > 0 && d <= 2) out.push({ e: idx[i], d: d });
    }
    out.sort(function (a, b) { return a.d - b.d; });
    return out.slice(0, cap || 3);
}
/* 禁空壳兜底：按热度序取 topN（pop 缺=原序） */
function slFallback(idx, n) {
    var arr = idx.slice().sort(function (a, b) { return (b.pop || 0) - (a.pop || 0); });
    return arr.slice(0, n || 3);
}
/* 竞态闸 */
function slShouldApply(seq, cur) { return seq === cur; }
/* 索引池：entries ＋（仅 en 面）aliases 折入为可搜行（a=>n；无 p 者壳内落工具面承接）。
 * 心智别名＝数据面零件——不新增页、不写名库（#15③ 合流定夺）。 */
function slPool(entries, aliases, lang) {
    var pool = entries.slice();
    if (lang === 'en' && aliases && aliases.length) {
        for (var i = 0; i < aliases.length; i++) {
            var al = aliases[i];
            pool.push({ h: al.h, n: al.a, p: al.p || null, alias: 1 });
        }
    }
    return pool;
}
/* 索引池扁平化（QC-1 根治 12-23）：S1 出的是 n/p 语map形——按宿主语取值、en 兜底；
 * 合成/分片旧平形直透。缺此层则 e.n 为对象→精确匹配全灭→兜底卡 href=[object Object]。 */
function slFlatten(entries, lang) {
    var out = [];
    for (var i = 0; i < (entries || []).length; i++) {
        var e = entries[i] || {};
        var n = (typeof e.n === 'object' && e.n) ? (e.n[lang] || e.n.en || '') : (e.n || '');
        var p = (typeof e.p === 'object' && e.p) ? (e.p[lang] || e.p.en || null) : (e.p || null);
        if (!n) continue;
        out.push({ h: e.h, n: n, p: p, pop: e.pop });
    }
    return out;
}
/* 别名无页时落工具面（生成器带色开）；p 形已在 slFlatten 收敛为串/ null */
function slHref(e) {
    if (e.p && typeof e.p === 'string') return e.p;
    return '/analogous/?c=%23' + String(e.h || '').toUpperCase();
}
/* 骨架/出口＝纯字符串件（渲染层拼装） */
function slSkeleton(rows) {
    var h = '';
    for (var i = 0; i < (rows || 4); i++) h += '<div class="sl-skel" aria-hidden="true"></div>';
    return h;
}
function slExits(t) {
    return '<a class="sl-exit" href="' + (t.hubUrl || '/colors/') + '">' + (t.hub || 'Browse all colors') + '</a>'
         + '<button type="button" class="sl-exit sl-clear">' + (t.clear || 'Clear and retry') + '</button>';
}

root.SL = { norm: slNorm, parse: slParse, lev: slLev, oklab: slOklab, perc: slPerc, A: slA, fuzzy: slFuzzy, fallback: slFallback, shouldApply: slShouldApply, skeleton: slSkeleton, exits: slExits, pool: slPool, href: slHref, flatten: slFlatten };

/* ---------- DOM 区（浏览器才活） ---------- */
if (typeof document === 'undefined' || !document.getElementById) return;

function slInit(mountId, opts) {
    var host = document.getElementById(mountId);
    if (!host) return;
    var B = root.__slB = root.__slB || { retry: 0, loadState: 'idle', queries: 0, zero: 0, seqDrop: 0 };
    var idx = null, als = [], seq = 0, tried = false, lastHref = null, topDone = false;
    var input = opts.inputSel ? (host.querySelector(opts.inputSel) || document.querySelector(opts.inputSel)) : host.querySelector('.sl-q');
    var box = opts.resSel ? (host.querySelector(opts.resSel) || document.querySelector(opts.resSel)) : host.querySelector('.sl-res');
    if (!input || !box) return;

    /* M396 XSS 硬化：全 innerHTML 写点改 DOM API（textContent/createElement）；
       数据面入画前过 sanitize（剥 HTML 敏感字符），URL ?q= 读取即白名单——
       索引件/词条名即便被外部数据污染，也只能以纯文本出现，不可能成节点。 */
    function sanitize(s) { return String(s == null ? '' : s).replace(/[<>"'&\\\/;]/g, ''); }
    function el(tag, cls, text) { var n = document.createElement(tag); if (cls) n.className = cls; if (text != null) n.textContent = String(text); return n; }
    function clearBox() { while (box.firstChild) box.removeChild(box.firstChild); }
    function domSkeleton(n) { var f = document.createDocumentFragment(); for (var i = 0; i < n; i++) f.appendChild(el('div', 'sl-skel')); return f; }
    function domExits(t) {
        var f = document.createDocumentFragment();
        [['/colors/', (t && t.exitTable) || 'Browse all colors'], ['/', (t && t.exitHome) || 'Home']].forEach(function (x) {
            var a = el('a', 'sl-exit', x[1]); a.setAttribute('href', x[0]); f.appendChild(a);
        });
        return f;
    }
    function domDown(t) { var p = el('p', 'sl-down', (t && t.down) || 'Index unavailable offline — pick from the full table:'); return p; }
    // M417：空态不再预画骨架（骨架撑起又塌＝恒跳 −72 真身）；仅在真有查询时显示
    if (input.value) { box.appendChild(domSkeleton(4)); B.loadState = 'loading'; }
    function boot() {
        if (B.booted) return; B.booted = true;
        fetch(opts.index).then(function (r) {
            if (!r.ok) throw new Error('http ' + r.status);
            return r.json();
        }).then(function (j) {
            idx = SL.flatten((j && j.entries) || [], opts.lang || 'en').map(function (e) { e.n = sanitize(e.n); e.h = String(e.h || '').replace(/[^0-9a-fA-F]/g, ''); return e; });
            als = (j && j.aliases) || []; B.loadState = 'ready'; paint();
        }).catch(function () {
            if (!tried) { tried = true; B.retry++; B.loadState = 'retry'; setTimeout(boot, 700); return; }
            B.loadState = 'failed';
            clearBox(); box.appendChild(domDown(opts.t || {})); box.appendChild(domExits(opts.t || {}));
        });
    }
    function paint() {
        lastHref = null; topDone = false;
        clearBox();
        var q = SL.parse(input.value); var my = ++seq; B.queries++;
        if (idx === null) { box.appendChild(domSkeleton(4)); return; }
        var pool = SL.pool(idx, als, opts.lang || 'en');
        var frag = document.createDocumentFragment();
        if (q.hex) {
            var p = SL.perc(pool, q.hex, 4);
            if (my !== seq) { B.seqDrop++; return; }
            if (!p.length) { box.appendChild(domExits(opts.t || {})); B.zero++; return; }
            p.forEach(function (x) { frag.appendChild(cardDom(x.e, Math.round(Math.max(0, 1 - x.de / 0.5) * 100) + '%')); });
        } else {
            if (!q.text) { return; }
            q.text = String(q.text).replace(/[<>"'&\\\/;%]/g, '').slice(0, 64); // 白名单化剥除＋限长（CJK 搜索不受损）
            var a = SL.A(pool, q.text, 6);
            if (my !== seq) { B.seqDrop++; return; }
            if (a.length) {
                a.forEach(function (e) { frag.appendChild(cardDom(e, null)); });
            } else {
                var f = SL.fuzzy(pool, q.text, 3);
                if (f.length) {
                    frag.appendChild(el('p', 'sl-dym', (opts.t && opts.t.dym) || 'Did you mean:'));
                    f.forEach(function (x) { frag.appendChild(cardDom(x.e, null)); });
                } else {
                    B.zero++;
                    frag.appendChild(el('p', 'sl-none', (opts.t && opts.t.none) || 'No name match — nearest curated colors:'));
                    SL.fallback(pool, 3).forEach(function (e) { frag.appendChild(cardDom(e, null)); });
                    var row = el('p', 'sl-exitrow'); row.appendChild(domExits(opts.t || {})); frag.appendChild(row);
                }
            }
        }
        if (my !== seq) { B.seqDrop++; return; }
        box.appendChild(frag);
        var c = box.querySelector('.sl-clear'); if (c) c.addEventListener('click', function () { input.value = ''; input.focus(); clearBox(); });
    }
    function cardDom(e, pct) {
        var href = String(SL.href(e));
        if (!/^(\/|%2F)[a-z0-9#\/%._-]*$/i.test(href)) { href = '/colors/'; } // 路径形白名单（sanitize 连 / 都剥＝M396 首跑 tp 形违规，改形即此）
        if (!topDone) { lastHref = href; topDone = true; } // 首卡＝submit 直达位（多卡时旧制误留末卡，M366 navy 案现形）
        var a = document.createElement('a'); a.className = 'sl-card'; a.setAttribute('href', href);
        var d = el('span', 'sl-dot'); d.style.background = /^#[0-9a-fA-F]{6}$/.test('#' + (e.h || '')) ? '#' + e.h : 'transparent'; a.appendChild(d);
        a.appendChild(el('span', 'sl-n', e.n || e.h));
        if (pct) a.appendChild(el('span', 'sl-pct', pct));
        return a;
    }
    input.addEventListener('input', paint);
    // 首卡导出＝宿主 submit 直达位（hero 拦截升级：真路径优先，杜绝 slug 猜测 404）
    root.slTop = root.slTop || {};
    root.slTop[mountId] = function () { return lastHref; };
    // QC-1（12-23 总管 P1）：宿主 handler 按基名查键，mountId 带 '-m' 面板容器后缀＝错位一隔
    // → 双键同册（基名＝去尾 -m），单点修此件，宿主两侧零改动。
    var base = mountId.replace(/-m$/, '');
    if (base !== mountId) root.slTop[base] = root.slTop[mountId];
    // M396②：?q= 宿主参数读取即白名单（若宿主页面将来回填，此路已净；当前无回填＝双保险）
    try {
        var qp = new root.URLSearchParams(root.location.search).get('q');
        if (qp && !input.value) input.value = String(qp).replace(/[<>"'&\\\/;%]/g, '').slice(0, 64);
    } catch (e) {}
    // M416①：真空闲才拉——load 后纯 rIC（无 deadline，busy 期绝不强抢）；Safari 走 load+1.2s
    var scheduled = false;
    function arm() { if (scheduled) return; scheduled = true; if (root.requestIdleCallback) { root.requestIdleCallback(boot); } else { setTimeout(boot, 1200); } }
    function eager() { scheduled = true; boot(); }
    input.addEventListener('focus', function () { eager(); });
    input.addEventListener('keydown', function () { eager(); });
    input.addEventListener('pointerdown', function () { eager(); });
    if (input.value) { eager(); }
    else if (document.readyState === 'complete') { arm(); }
    else { root.addEventListener('load', arm, { once: true }); }
}
root.slInit = slInit;
})(typeof window !== 'undefined' ? window : this);

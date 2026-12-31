/* M411② 404 did-you-mean：色名形 URL 打错时给三选推荐（复用在册索引，零后端） */
(function () {
    var seg = decodeURIComponent(location.pathname).replace(/[^a-z0-9]/gi, '').toLowerCase();
    if (!/^[a-z]{3,24}$/.test(seg)) { return; }
    fetch('/data/search/index.json').then(function (r) { return r.ok ? r.json() : null; }).then(function (j) {
        if (!j || !j.entries) { return; }
        function d(a, b) {
            var m = a.length, n = b.length, dp = [], i, k;
            for (i = 0; i <= m; i++) { dp[i] = [i]; for (k = 1; k <= n; k++) { dp[i][k] = i === 0 ? k : 0; } }
            for (i = 1; i <= m; i++) { for (k = 1; k <= n; k++) { dp[i][k] = Math.min(dp[i - 1][k] + 1, dp[i][k - 1] + 1, dp[i - 1][k - 1] + (a[i - 1] === b[k - 1] ? 0 : 2)); } }
            return dp[m][n];
        }
        var scored = [];
        j.entries.forEach(function (e) {
            var nm = (e.n && e.n.en) || '';
            if (!nm) { return; }
            nm = nm.replace(/\s+/g, '');
            var dist = d(seg, nm);
            scored.push([dist + (nm.indexOf(seg) === 0 ? -1 : 0), e]);
        });
        scored.sort(function (a, b) { return a[0] - b[0]; });
        var picks = scored.filter(function (s) { return s[0] <= 4; }).slice(0, 3);
        if (!picks.length) { return; }
        var box = document.getElementById('dym-list');
        if (!box) { return; }
        picks.forEach(function (s) {
            var e = s[1];
            var a = document.createElement('a');
            a.href = (e.p && e.p.en) || ('/' + e.h + '/');
            a.textContent = e.n.en;
            box.appendChild(a);
            var sp = document.createElement('span');
            sp.style.color = '#888';
            sp.textContent = ' #' + e.h + ' ';
            box.appendChild(sp);
            if (s !== picks[picks.length - 1]) { box.appendChild(document.createTextNode('· ')); }
        });
        var w = document.getElementById('dym');
        if (w) { w.hidden = false; }
    }).catch(function () {});
})();

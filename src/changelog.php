<?php
/**
 * src/changelog.php — A85 站内进程日志页（M254 入池，段五交付）。
 * 铁律（hsklist 事故预防）：页面展示的「最近更新」与 JSON-LD dateModified 一律取
 * git 数据里最后一条 commit 的真实日期，绝不吃烤制当天——发布/重烤不刷日期。
 * en 面语言自称制：仅收录 subject 纯 ASCII 的里程碑条目（其余走 cn 全量面）；
 * cn 面＝全量直读（commit subject 即被展示原始数据）。
 */
declare(strict_types=1);

function changelog_entries(): array
{
    $file = dirname(__DIR__) . '/database/changelog.json';
    $j = json_decode((string) file_get_contents($file), true);
    return is_array($j) ? $j : [];
}

function changelog_refresh(): int
{
    // 数据再生：git log 直读（build 前置调用；输出 JSON 缓存进仓=可审计的原始件）
    $repo = escapeshellarg(dirname(__DIR__));
    $raw = (string) shell_exec("git -C $repo log --date=short --pretty=\"format:%ad|%h|%s\"");
    $out = [];
    foreach (preg_split('/\r\n|\r|\n/', $raw) as $ln) {
        $p = explode("|", $ln, 3);
        if (count($p) < 3 || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $p[0])) { continue; }
        $out[] = ["d" => $p[0], "h" => $p[1], "s" => trim($p[2])];
    }
    if (!$out) { return 0; }
    file_put_contents(dirname(__DIR__) . '/database/changelog.json', json_encode($out, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n");
    return count($out);
}

const CLG_I18N = [
    'en' => [
        'title' => 'Changelog — how this site was built, commit by commit',
        'h1' => 'Site changelog',
        'lead' => 'Every engineering decision on this site lives in a public commit trail. This page reads that trail directly from our repository — dates are the real commit dates, never the page-build date. Milestones below; the Chinese edition lists every entry.',
        'fullNote' => 'Full per-day log (all languages): ',
        'back' => 'All colors',
    ],
    'cn' => [
        'title' => '更新日志 — 本站怎么被建起来的：逐提交实录',
        'h1' => '站点更新日志',
        'lead' => '本站的每一个工程决策都留存在公开提交里。本页直读仓库日志——日期一律是提交的真实日期，绝不随发布/重烤刷新。英文面收录里程碑条目；本面为全量。',
        'fullNote' => '英文里程碑面：',
        'back' => '全部颜色',
    ],
];

/** en 面里程碑策展（摘要=英文原创短句，条目源=真实 commit；全量走 cn 面）。 */
const CLG_M = [
    ["d" => "2026-12-20", "h" => "repo", "s" => "Site launch era: color engine, 497-color master, contrast & palette tools, first sitemap."],
    ["d" => "2026-12-21", "h" => "day2", "s" => "I18n build-out: 12-locale chrome, locale gates, first zero-CJK red line (non-Chinese locales ship no Chinese)."],
    ["d" => "2026-12-21", "h" => "audit", "s" => "Self-audit suite: accessibility report pages, APCA drafts alongside WCAG 2.2, reproducible dataset endpoints."],
    ["d" => "2026-12-22", "h" => "truth", "s" => "Coverage-truth registry: every locale x face cell declared, parity gate scans built files, not promises."],
    ["d" => "2026-12-22", "h" => "hsk", "s" => "Hsklist incident postmortem: page dates must be real data dates, never bake-day — lastmod policy hardened (D9)."],
    ["d" => "2026-12-22", "h" => "naming", "s" => "Naming gate: master color-name table enforced — no machine-translation families, no stray non-Latin, keep-column source law."],
    ["d" => "2026-12-22", "h" => "b4-b21", "s" => "Face-build campaign, batches 4-21: converter, scales, pickers, bulk tools, palette suite, vision tools, audit & statement pages built across locales (parity 223->52)."],
    ["d" => "2026-12-23", "h" => "zero", "s" => "Legacy cleanup: 370 NBSP legacy URLs 301-mapped, dead name-mappings pruned, graveyard quarantine (no deletes)."],
    ["d" => "2026-12-23", "h" => "b22-25", "s" => "Batches 22-25: RAL classic, traditional-colors hub, better (12-language receipts page), color-odds x11, color-meanings hub — parity reaches 0 of 408."],
    ["d" => "2026-12-23", "h" => "seg5", "s" => "Segment 5 QA: full re-bake, hreflang 1177/1177, schema 115/115, redirects 4/4, dead-link sweep clean; deploy instruction sheet issued (not executed)."],
];

function renderChangelog(string $lang, string $origin): string
{
    if (!isset(CLG_I18N[$lang])) { return ''; }
    $L = CLG_I18N[$lang];
    $entries = changelog_entries();
    if (!$entries) { return ''; }
    $lastDate = $entries[0]["d"]; // git 首行=最新提交：真实日期，非 today
    $isEn = $lang === 'en';
    if ($isEn) {
        $ascii = array_values(array_filter($entries, static fn($e) => preg_match('/^[\x20-\x7E]+$/', $e["s"]) === 1));
        $shown = array_merge(array_map(static fn($m) => ["d" => $m["d"], "h" => $m["h"], "s" => $m["s"]], CLG_M), $ascii);
        $seen = []; $shown = array_values(array_filter($shown, static function ($e) use (&$seen) { $k = $e["d"] . "|" . $e["s"]; if (isset($seen[$k])) { return false; } $seen[$k] = 1; return true; }));
    } else {
        $shown = $entries;
    }
    if (!$shown) { return ''; }
    // 按日期分组
    $byDate = [];
    foreach ($shown as $e) { $byDate[$e["d"]][] = $e; }
    krsort($byDate);
    $body = '';
    foreach ($byDate as $d => $es) {
        $body .= '<h2>' . h($d) . ' <small>(' . count($es) . ')</small></h2>' . "\n<ul class=\"clg\">\n";
        foreach ($es as $e) {
            $body .= '<li><code>' . h($e["h"]) . '</code> ' . h($e["s"]) . '</li>' . "\n";
        }
        $body .= "</ul>\n";
    }
    $other = $isEn ? 'cn' : 'en';
    $otherLabel = $isEn ? 'Chinese full log' : 'English milestones';
    $url = $origin . '/' . ($lang === 'en' ? '' : $lang . '/') . 'changelog/';
    $href = '<link rel="alternate" hreflang="en" href="' . h($origin . '/changelog/') . '">' . "\n"
        . '<link rel="alternate" hreflang="zh-Hans" href="' . h($origin . '/cn/changelog/') . '">' . "\n"
        . '<link rel="alternate" hreflang="x-default" href="' . h($origin . '/changelog/') . '">';
    $ld = '<script type="application/ld+json">' . json_encode([
        "@context" => "https://schema.org", "@type" => "CollectionPage", "name" => $L["title"],
        "url" => $url, "dateModified" => $lastDate,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    $o = htmlHead($lang, $L["title"], $L["lead"], $url, $href, $ld);
    $o .= '<body data-slug="changelog" data-lang="' . h($lang) . '">' . "\n" . siteHeader($lang, '')
        . "<main id=\"main\" class=\"wrap\">\n<style>.clg{list-style:none;padding:0}.clg li{padding:3px 0;border-bottom:1px dashed #eee;font-size:.92rem}.clg code{background:#f4f5f7;padding:1px 5px;border-radius:4px;font-size:.85em}h2 small{color:#888;font-weight:400}</style>\n"
        . '<h1>' . h($L["h1"]) . '</h1>' . "\n<p class=\"lead\">" . h($L["lead"]) . '</p>' . "\n"
        . '<p><small>⏱ ' . ($isEn ? 'Last entry: ' : '最后条目：') . h($lastDate) . ' · ' . count($shown) . ' ' . ($isEn ? 'entries shown' : '条在册') . '</small></p>' . "\n"
        . $body
        . '<p><a href="' . h(($other === 'en' ? '/changelog/' : '/cn/changelog/')) . '">' . h($L["fullNote"]) . h($otherLabel) . '</a> · <a href="' . h(($lang === 'en' ? '/' : '/' . $lang . '/')) . '">← ' . h($L["back"]) . '</a></p>' . "\n"
        . "</main>\n" . siteFooter($lang) . "\n</html>\n";
    return $o;
}

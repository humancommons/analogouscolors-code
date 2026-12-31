<?php
/**
 * src/eaa_research.php — A86 研究文档公开化：EAA 条文级核验页（en，段五功能池）。
 * 纪律：
 *  1) 一切日期取核验事实日（VERIF_DATE），绝不吃烤制当天（hsklist 预防条款同源）；
 *  2) 条文号级引用＋一行原句＋取文端点/时刻/字节＝可复核，不抄全文；
 *  3) 页面自我定位=「决策输入件，非法律意见」，横幅级免责写在页首与页尾（对外合规
 *     声明须另行法务口径——源件 §五-1 条款落地）；
 *  4) 未核缺口公开挂账（域外连接点 §三-①），不装完整。
 */
declare(strict_types=1);

const EAA_VERIF_DATE = '2026-12-22'; // 实际取文核验日（CELLAR 200 命中时刻所在日）

const EAA_R = [
    'title' => 'The European Accessibility Act, checked against the official text — dates, scope, exemption | Analogous Colors',
    'desc' => 'Directive (EU) 2019/882 verified article-by-article against the Official Journal file retrieved from the EU publications repository: entry into force 2019-06-27, member-state application from 2025-06-28, a closed scope list, and the microenterprise exemption. Not legal advice — a citation-grade input for decisions.',
    'h1' => 'EAA, checked against the official text',
    'lead' => 'Public write-ups about the European Accessibility Act repeat the same date — “it took effect June 28, 2025” — and rarely show the article that says it. We pulled the authoritative English text of <strong>Directive (EU) 2019/882</strong> from the EU’s publications repository and checked the load-bearing claims at article level: when it entered force, when member states must apply it, what is actually in scope, and who is exempt. Below: the quotes, the retrieval path, and what we did <em>not</em> verify.',
    'banner' => 'This page is a research note — a citation of what the directive text says. It is not legal advice, and it is not a compliance claim about this site or any product. Enforcement details are set by each member state (Art. 30); treat this as decision input only.',
    'pubH' => 'The publication record',
    'pubP' => 'Text verified: <em>Directive (EU) 2019/882 of the European Parliament and of the Council of 17 April 2019 on the accessibility of products and services</em>, published in the <strong>Official Journal L 151/70, 7 June 2019</strong>, signed in Strasbourg by the President of the European Parliament and the President of the Council.',
    'fetchH' => 'How the text was retrieved (and where the front doors failed)',
    'fetchIntro' => 'The well-known EUR-Lex web pages returned empty challenge responses (HTTP 202 with zero body, repeatedly) and one vendor site failed at DNS. The authoritative text itself, however, sits unblocked in the EU Publications Office’s machine repository:',
    'fetchNote' => 'Reproducible recipe: request <code>http://publications.europa.eu/resource/oj/JOL_2019_151_R_0003.ENG</code> with header <code>Accept: application/xhtml+xml</code>; bibliographic metadata (OJ/CELEX/ELI chain) via <code>…/resource/celex/32019L0882</code>. The blocking we hit is a front-end concern, not a barrier to the Official Journal record.',
    'q1H' => '1 — The dates: two different things called “effective”',
    'q1Rows' => [
        ['Art. 34', '“This Directive shall enter into force on the twentieth day following that of its publication in the Official Journal of the European Union.”', 'Publication 2019-06-07 → the directive itself entered force <strong>2019-06-27</strong>.'],
        ['Art. 31(1)', '“Member States shall adopt and publish, by 28 June 2022, the laws … necessary to comply with this Directive.”', 'National transposition deadline.'],
        ['Art. 31(2)', '“They shall apply those measures from 28 June 2025.”', '<strong>This</strong> is the date the headlines mean — the application date, not the effective date. As of this writing (verified 2026-12-22) it has been ~18 months past.'],
        ['Art. 2(1)/(2)', 'products “placed on the market after 28 June 2025”; services “provided to consumers after 28 June 2025”', 'Scope clock per object type.'],
        ['Art. 32(1)', 'transition “ending on 28 June 2030”; contracts agreed before 28 June 2025 “may continue … but no longer than five years”', 'Legacy-service grandfathering.'],
    ],
    'q1Key' => 'Common shorthand “the EAA became effective on 28 June 2025” conflates two articles. The directive has been in force since 2019; 2025-06-28 is when member states had to start applying it. For anyone reading the act as an investment countdown, that frame is already expired — either obligations already exist or they do not apply; there is no “window before it takes effect.”',
    'q2H' => '2 — Scope: a closed list, and a definition that matters',
    'q2Rows' => [
        ['Art. 2(2)', 'Scope is enumerated (a)–(f): e-communications; audio-visual media access tools; certain passenger transport elements (incl. websites); consumer banking; e-books and dedicated software; e-commerce services.', 'If a service is not on the list, the directive does not reach it.'],
        ['Art. 3(30)', '“‘e-commerce services’ means services provided at a distance … <strong>with a view to concluding a consumer contract</strong>.”', 'The qualifying clause is contract formation, not selling attention.'],
        ['Recital (43)', 'E-commerce obligations apply “to the online sale of any product or service”.', 'Sale-shaped services carry the obligations.'],
        ['Art. 2(4)', 'Excludes pre-recorded time-based media published before 2025-06-28, office formats accessed by the public after that date, “content … qualifying as archives … not updated or edited after 28 June 2025”, and third-party content not under the actor’s control.', 'Frozen legacy content sits in a lighter bucket.'],
        ['Art. 14', '‘Fundamental alteration’ and ‘disproportionate burden’ derogations, with a documented self-assessment and notification mechanism (Art. 14(8)).', 'Even in scope, there are structured off-ramps — paper-trail required.'],
    ],
    'q2Read' => 'Our reading (not a legal opinion): a website offering free tools, with no paid tier and no consumer contract of any kind, is not naturally described “with a view to concluding a consumer contract” — so the (f) limb does not obviously attach, and limbs (a)–(e) plainly do not. <strong>The trigger is business-model shape.</strong> Add a paid download or subscription and the definitional door opens immediately.',
    'q3H' => '3 — The microenterprise exemption (and its anti-abuse clip)',
    'q3Rows' => [
        ['Art. 3(23)', '“‘microenterprise’ means an enterprise which employs fewer than 10 persons and which has an annual turnover not exceeding EUR 2 million <strong>or</strong> an annual balance sheet total not exceeding EUR 2 million.”', 'The threshold is genuinely low.'],
        ['Art. 4(5)', '“Microenterprises providing services shall be exempt from complying with the accessibility requirements … and any obligations relating to the compliance with those requirements.”', 'Full exemption — including the paperwork.'],
        ['Recital (70)/(72)', 'Exemption rationale (assessment burden); voluntary compliance still encouraged.', 'The act expects good actors anyway.'],
        ['Recital (53)', 'Microenterprise/SME status “must genuinely fulfil the requirements of Commission Recommendation 2003/361/EC … aimed at preventing the circumvention of its rules.”', 'No entity-splitting to farm the exemption.'],
    ],
    'gapH' => 'What we did NOT verify',
    'gapList' => [
        ['Extraterritorial hooks', 'We checked Art. 2’s limbs and the air-transport recitals; we did not read every remaining provision for a “non-EU provider serving member-state consumers” catch-all. If a third-country site targets EU consumers, treat this note as incomplete for that question.'],
        ['Per-country enforcement', 'Art. 30 leaves penalties to member states; Art. 31(3) allows staggered application for certain elements. Real exposure is country-by-country and needs local counsel.'],
    ],
    'siteH' => 'How this interacts with this site’s stance',
    'siteP' => 'This site is free, requires no accounts, sells nothing, and posts no paid tier — so, on the article-level reading above, the EAA’s e-commerce limb is hard to hook onto it; and as a sub-10-person operator it would sit inside the Art. 4(5) exemption even if it did. We state that as <strong>a decision input, not a compliance certificate</strong> — and we keep building the accessibility tooling anyway (contrast, palette, APCA drafts, the plain-words guide), because exemption and usefulness are unrelated questions. If we ever sell anything, both analyses change on the day the first checkout opens.',
    'xrefH' => 'Related',
    'xref' => [
        ['/eaa-guide/', 'EAA in plain words — 10-point checklist'],
        ['/better/', 'Free-to-use comparison: competitor walls with dated quotes'],
        ['/accessibility-checker/', 'Full-palette contrast matrix'],
    ],
    'footNote' => 'Verified against OJ L 151/70 (7.6.2019) full text retrieved ' . 'EAA_DATE' . ' from publications.europa.eu. Quotes are verbatim from the English special edition; emphasis ours. This page is a research note, not legal advice.',
];

function renderEaaResearch(string $lang, string $origin): string
{
    if ($lang !== 'en') { return ''; } // en 主面（功能池 A86 口径；多语壳挂账后续）
    $R = EAA_R;
    $url = $origin . '/research/eaa-verification/';
    $rowsH = static function (array $rows) : string {
        $h = '';
        foreach ($rows as [$art, $quote, $note]) {
            $h .= '<tr><td><strong>' . $art . '</strong></td><td>' . $quote . '</td><td>' . $note . '</td></tr>' . "\n";
        }
        return $h;
    };
    $fetchRows = '<tr><td>EUR-Lex web UI (4 paths)</td><td>HTTP 202, zero-length body</td><td>bot queue at the front door</td></tr>'
        . '<tr><td>Commission “accessibility requirements” page</td><td>HTTP 404</td><td>deep-link rot</td></tr>'
        . '<tr><td>CELLAR <code>…/oj/JOL_2019_151_R_0003.ENG</code> + <code>Accept: application/xhtml+xml</code></td><td><strong>200 · 483,169 B</strong></td><td>full English text ★</td></tr>'
        . '<tr><td>CELLAR <code>…/resource/celex/32019L0882</code></td><td>200 · 9,124,629 B</td><td>rdf+xml bibliographic record</td></tr>';
    $body = "\n<style>
.ea-r table{border-collapse:collapse;width:100%;font-size:.92rem}
.ea-r th,.ea-r td{border:1px solid #e3e6ee;padding:7px 10px;text-align:left;vertical-align:top}
.ea-r tr:nth-child(even){background:#fafbfe}
.ea-banner{background:#f6f7fb;border:1px solid #e2e5ee;border-left:4px solid #2F6BD0;border-radius:8px;padding:10px 14px;font-size:.9rem}
.ea-code{background:#f4f5f7;border-radius:6px;padding:2px 6px;font-size:.85em}
.ea-h{margin-top:34px}
</style>\n<main id=\"main\" class=\"wrap ea-r\">\n"
        . '<div class="ea-banner"><strong>Not legal advice.</strong> ' . h($R["banner"]) . '</div>'
        . '<h1>' . h($R["h1"]) . '</h1><p class="lead">' . $R["lead"] . '</p>'
        . '<p><small>Verification performed ' . h(EAA_VERIF_DATE) . ' against the Official Journal record — dates on this page are the retrieval dates, not the page-build date.</small></p>'
        . '<h2 class="ea-h">' . h($R["pubH"]) . '</h2><p>' . $R["pubP"] . '</p>'
        . '<h2 class="ea-h">' . h($R["fetchH"]) . '</h2><p>' . $R["fetchIntro"] . '</p>'
        . '<table><thead><tr><th>endpoint</th><th>result</th><th>meaning</th></tr></thead><tbody>' . $fetchRows . '</tbody></table>'
        . '<p>' . $R["fetchNote"] . '</p>'
        . '<h2 class="ea-h">' . h($R["q1H"]) . '</h2><table><thead><tr><th>article</th><th>text (verbatim, abridged)</th><th>what it fixes</th></tr></thead><tbody>' . $rowsH($R["q1Rows"]) . '</tbody></table><p>' . $R["q1Key"] . '</p>'
        . '<h2 class="ea-h">' . h($R["q2H"]) . '</h2><table><thead><tr><th>ref</th><th>text (verbatim, abridged)</th><th>reading</th></tr></thead><tbody>' . $rowsH($R["q2Rows"]) . '</tbody></table><p>' . $R["q2Read"] . '</p>'
        . '<h2 class="ea-h">' . h($R["q3H"]) . '</h2><table><thead><tr><th>ref</th><th>text (verbatim, abridged)</th><th>note</th></tr></thead><tbody>' . $rowsH($R["q3Rows"]) . '</tbody></table>'
        . '<h2 class="ea-h">' . h($R["gapH"]) . '</h2><ul>'
        . implode('', array_map(static fn($g) => '<li><strong>' . h($g[0]) . ':</strong> ' . h($g[1]) . '</li>', $R["gapList"]))
        . '</ul>'
        . '<h2 class="ea-h">' . h($R["siteH"]) . '</h2><p>' . $R["siteP"] . '</p>'
        . '<h2 class="ea-h">' . h($R["xrefH"]) . '</h2><p>'
        . implode(' · ', array_map(static fn($x) => '<a href="' . h($x[0]) . '">' . h($x[1]) . '</a>', $R["xref"]))
        . '</p>'
        . '<p><small>' . str_replace("EAA_DATE", h(EAA_VERIF_DATE), $R["footNote"]) . '</small></p>'
        . "\n</main>\n";
    $ld = '<script type="application/ld+json">' . json_encode([
        "@context" => "https://schema.org", "@type" => "Article",
        "headline" => $R["title"], "url" => $url, "datePublished" => EAA_VERIF_DATE, "dateModified" => EAA_VERIF_DATE,
        "author" => ["@type" => "Organization", "name" => "Analogous Colors"],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
    $href = '<link rel="alternate" hreflang="en" href="' . h($url) . '">' . "\n" . '<link rel="alternate" hreflang="x-default" href="' . h($url) . '">';
    $o = htmlHead('en', $R["title"], $R["desc"], $url, $href, $ld);
    $o .= '<body data-slug="eaa-research" data-lang="en">' . "\n" . siteHeader('en', '') . $body
        . '</body>' . "\n" . siteFooter('en') . "\n</html>\n";
    return $o;
}

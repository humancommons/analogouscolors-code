<?php
require_once __DIR__ . '/info_pages.php';
/** Shared static/dynamic pages: /colors/, /cmyk/, /about/ and /contact/. */
/**
 * 复用渲染器的 head/header/footer 拼一个简单页。
 * canonical 必须指向本页自己，不能指向首页 —— 否则 /colors/、/cmyk/ 会被
 * Google 当成首页副本，是重复内容判定里最致命的一条。
 * $bare 是不带语言前缀的路径（如 'colors/'），canonical 与 hreflang 各自拼装。
 */
function devShell(string $lang, string $title, string $desc, string $body, string $bare, string $ld = ''): string
{
    $bare = ltrim($bare, '/');
    $canon = SITE_ORIGIN . '/' . langPrefix($lang) . $bare;
    $hreflang = implode("\n", array_map(
        fn($lg) => '<link rel="alternate" hreflang="' . HTML_LANG[$lg] . '" href="'
                 . SITE_ORIGIN . '/' . ($lg === 'en' ? '' : $lg . '/') . $bare . '">',
        hubFaces($bare), // 丙案v2 钉档五语 ∩ G3 R3 写盘口径（剥 jp 的 color-names/flags/data 合法缺面）
    )) . "\n" . '<link rel="alternate" hreflang="x-default" href="' . SITE_ORIGIN . '/' . $bare . '">';
    $o  = htmlHead($lang, $title, $desc, $canon, $hreflang, $ld);
    $o .= '<body>' . "\n" . siteHeader($lang, $bare) . '<main id="main" class="wrap">' . "\n" . $body . "\n"
        . '</main>' . "\n" . siteFooter($lang) . "</body>\n</html>\n";
    return $o;
}

/**
 * 综合色值总表：一张表覆盖 HEX / RGB / HSL / HSV / CMYK / OKLCH / WCAG。
 *  - 与首页「全部颜色列表（色板墙 + 名字）」形态完全不同，不再重复
 *  - 默认输出全部数据（Google 可完整抓取），JS 只做搜索 / 排序 / 单空间视图切换
 *  - 每个色彩空间有独立锚点分节 + 科普说明，一页承载多个长尾词，不拆成近似重复页
 */
function pageValues(string $lang): string
{
    $s = store();
    $spaces = [
        'hex'   => 'HEX',   'rgb'   => 'RGB',  'hsl'  => 'HSL', 'hsv' => 'HSV',
        'cmyk'  => 'CMYK',  'oklch' => 'OKLCH', 'wcag' => 'WCAG',
    ];

    $o  = '<h1>' . h(T($lang, 'val_title')) . '</h1>' . "\n";
    $o .= '<p class="lead">' . h(T($lang, 'val_lead')) . '</p>' . "\n";
    // 长尾：what color is a HEX code / hex to rgb / WCAG contrast ratio
    $o .= qaP($lang, 'val_qa', ['{n}' => (count($s['colors']))]);

    // 补料指令a（2026-12-23·4,759 redirect 重析）：/colors 是英语收拢 hub（72 击）＝最大落点，
    // 但审计现物＝main 内零工具入口（redirect 用户落进数据墙无路可走）。首屏补「拿着这些色能做啥」动线条，
    // 复用 tasksFor 同套任务（单源、truth 门控、零新链）。
    $vt = tasksFor($lang);
    $vtLbl = ['en' => 'What to do with a color', 'de' => 'Was mit einer Farbe tun', 'es' => 'Qué hacer con un color', 'fr' => 'Que faire d’une couleur', 'pt' => 'O que fazer com uma cor', 'ru' => 'Что делать с цветом', 'it' => 'Cosa fare con un colore', 'jp' => '色からできること', 'cn' => '拿着颜色能做什么', 'tw' => '拿著顏色能做什麼', 'kr' => '색으로 할 수 있는 것', 'id' => 'Apa yang bisa dilakukan dengan warna'];
    $o .= '<div class="val-go"><span class="val-go-h">' . h($vtLbl[$lang] ?? $vtLbl['en']) . ':</span>';
    foreach ($vt['cards'] as $vc) {
        $o .= '<a class="val-go-a" href="' . h($vc[2]) . '">' . h($vc[0]) . '</a>';
    }
    $o .= '</div>' . "\n";

    // 前端工具条：搜索 + 单空间视图切换（渐进增强，无 JS 也能看到完整表）
    $o .= '<div class="valtools">'
        . '<input type="search" id="val-q" placeholder="' . h(T($lang, 'val_search')) . '" autocomplete="off">'
        . '<span id="val-count" class="val-count"></span>'
        . '<div class="valviews"><button class="btn active" data-view="all">' . h(T($lang, 'val_all')) . '</button>';
    foreach ($spaces as $k => $label) {
        $o .= '<button class="btn" data-view="' . $k . '">' . $label . '</button>';
    }
    $o .= '</div></div>' . "\n";
    // R3-S3 并面：search-lite 壳挂表页（建议面板＝别名/did-you-mean/感知最近；
    // 钉①无 JS 实证：521 行全量静态保底不删一行——core 163 有名富行＋tail 358 纯值紧行，
    // 长尾路径＝收编批升页（M330 工具锚 11 已埋），页下 val-q 原生过滤并存不夺职）
    $o .= shellMount($lang, 'sl-colors', '#val-q');

    // V1 眼审②：分节文字链与上排视图胶囊语义重叠（同 8 词两排）——删文字链排，分节 h2/锚点保留（外链不碎）

    $o .= '<div class="table-scroll"><table id="val-table"><thead><tr>'
        . '<th data-c="n" data-sort="name">' . h(T($lang, 'nav_colors')) . '</th>'
        . '<th data-c="h" data-sort="hex">HEX</th>'
        . '<th data-c="r">RGB</th>'
        . '<th data-c="s">HSL</th>'
        . '<th data-c="v">HSV</th>'
        . '<th data-c="c">CMYK</th>'
        . '<th data-c="o">OKLCH</th>'
        . '<th data-c="w" colspan="2">WCAG</th>'
        . '</tr></thead><tbody>' . "\n";

    foreach ($s['colors'] as $c) {
        $hex = (string) $c['hex'];
        $nm  = $s['local'][$hex][$lang] ?? '';
        // G3 R1b（12-24 桶二②）：名含 '/' 等非法字符时 build 只发 redirect 不产页（实物不在 dist），
        // 表里再 urlFor 就会编成 %2F＝encPath 同族双编码死链。此处不产链，回落可点形。
        if ($nm !== '' && preg_match('~[<>:"/\\\\|?*\\x00-\\x1f]~', (string) $nm)) {
            $alt = '';
            foreach ((array) ($s['allNames'][$hex][$lang] ?? []) as $cand) {
                if ($cand !== '' && !preg_match('~[<>:"/\\\\|?*\\x00-\\x1f]~', (string) $cand) && ($hitc = lookupColor($lang, (string) $cand)) !== null
                    && strtolower((string) $hitc['hex']) === strtolower($hex)) { $alt = (string) $cand; break; }
            }
            if ($alt !== '') { $nm = $alt; }
            else { $nm = ''; }
        }
        $nmCell = $nm !== ''
            ? '<a href="' . h(urlFor($lang, $nm)) . '">' . h($nm) . '</a>'
            : '<code class="val-noname">#' . strtoupper(h($hex)) . '</code>'; // Q31缺口c：无名行不再裸"—"，落 hex 自证（语言中性、零造名）
        $o .= '<tr data-name="' . h(mb_strtolower($nm . ' ' . $hex, 'UTF-8')) . '" data-hex="' . $hex . '">' // C-21 S2：data-c 短形＋值列去 <code> 包壳＋数值并界（钉①零删行，DOM 条目数不变）
            . '<td data-c="n"><span class="dot" style="background:#' . h($hex) . '"></span> ' . $nmCell . '</td>'
            . '<td data-c="h">#' . strtoupper(h($hex)) . '</td>'
            . '<td data-c="r">' . h($c['rgb_r']) . ',' . h($c['rgb_g']) . ',' . h($c['rgb_b']) . '</td>'
            . '<td data-c="s">' . h($c['hsl_h']) . '°,' . h($c['hsl_s']) . '%,' . h($c['hsl_l']) . '%</td>'
            . '<td data-c="v">' . h($c['hsv_h']) . '°,' . h($c['hsv_s']) . '%,' . h($c['hsv_v']) . '%</td>'
            . '<td data-c="c">' . h($c['cmyk_c']) . ',' . h($c['cmyk_m']) . ',' . h($c['cmyk_y']) . ',' . h($c['cmyk_k']) . '%</td>'
            . '<td data-c="o">' . h($c['oklch_l']) . '/' . h($c['oklch_c']) . '/' . h($c['oklch_h']) . '°</td>'
            . '<td data-c="w">' . h($c['contrast_white']) . ':1 <span class="' . (($c['wcag_white'] ?? '') !== 'Fail' ? 'pass' : 'fail') . '">' . h(wcagLabel($lang, (string) ($c['wcag_white'] ?? 'Fail'))) . '</span></td>'
            . '<td data-c="w">' . h($c['contrast_black']) . ':1 <span class="' . (($c['wcag_black'] ?? '') !== 'Fail' ? 'pass' : 'fail') . '">' . h(wcagLabel($lang, (string) ($c['wcag_black'] ?? 'Fail'))) . '</span></td>'
            . '</tr>' . "\n";
    }
    $o .= '</tbody></table></div>' . "\n";

    // M402②：七段空间科普收进一个折叠（查表页收成人页；锚点 id 全保留＋hash 命中自动展开）
    $o .= '<details class="cld" id="models-fold"><summary>' . h(T($lang, 'val_models_head') ?: 'Color models explained') . '</summary>' . "\n";
    $o .= '<h2 id="hex">HEX</h2>' . "\n" . '<p>' . h(T($lang, 'info_hex')) . '</p>' . "\n";
    $o .= '<h2 id="rgb">RGB</h2>' . "\n" . '<p>' . h(T($lang, 'info_rgb')) . '</p>' . "\n";
    $o .= '<h2 id="hsl">HSL</h2>' . "\n" . '<p>' . h(T($lang, 'info_hsl')) . '</p>' . "\n";
    $o .= '<h2 id="hsv">HSV</h2>' . "\n" . '<p>' . h(T($lang, 'info_hsv')) . '</p>' . "\n";
    $o .= '<h2 id="cmyk">CMYK</h2>' . "\n" . '<p>' . h(T($lang, 'info_cmyk')) . '</p>' . "\n";
    $o .= '<h2 id="oklch">OKLCH</h2>' . "\n" . '<p>' . h(T($lang, 'info_oklch')) . '</p>' . "\n";
    $o .= '<h2 id="wcag">WCAG</h2>' . "\n" . '<p>' . h(T($lang, 'info_wcag')) . '</p>' . "\n";
    $o .= '</details>' . "\n"
        . '<script>(function(){if(location.hash){var t=document.querySelector(location.hash);if(t&&t.closest&&t.closest("#models-fold")){document.getElementById("models-fold").open=true;setTimeout(function(){t.scrollIntoView({block:"start"})},30);}}})();</script>' . "\n";

    // 常见 HEX 速查：静态可索引文本，承接「#000000 色号」这类具体色值查询。
    // 只取标准色且本国文字名存在的条目；各国版本内容不同，不制造逐行相同的多语言副本。
    $quick = [];
    foreach ($s['colors'] as $c) {
        if (($c['is_w3c'] ?? '0') !== '1') { continue; }
        $hx = (string) $c['hex'];
        $nm = $s['local'][$hx][$lang] ?? '';
        if ($nm === '') { continue; }
        $quick[] = ['name' => $nm, 'hex' => $hx, 'rgb' => $c['rgb_r'] . ', ' . $c['rgb_g'] . ', ' . $c['rgb_b']];
        if (count($quick) >= 24) { break; }
    }
    if ($quick) {
        $o .= '<h2 id="quick">' . h(T($lang, 'val_quick')) . '</h2>' . "\n"
            . '<p>' . h(T($lang, 'val_quick_lead')) . '</p>' . "\n"
            . '<div class="table-scroll"><table class="quick-table"><tr><th>HEX</th><th>'
            . h(T($lang, 'nav_colors')) . '</th><th>RGB</th><th>' . h(T($lang, 'h_swatch')) . '</th></tr>';
        foreach ($quick as $q) {
            $o .= '<tr><td><code>#' . strtoupper(h($q['hex'])) . '</code></td>'
                . '<td><a href="' . h(urlFor($lang, $q['name'])) . '">' . h($q['name']) . '</a></td>'
                . '<td><code>' . h($q['rgb']) . '</code></td>'
                . '<td><span class="dot" style="background:#' . h($q['hex']) . '"></span></td></tr>';
        }
        $o .= '</table></div>' . "\n";
    }

    // Q31 缺口b（总管转章 12-23）：列表型 hub 的结构化面——CollectionPage＋ItemList。
    // ItemList＝页内速查表 24 条真名对齐（不拿 521 行造数）；全量以 Dataset 指针落 /data/（诚实引导）。
    $ldItems = [];
    foreach (array_slice($quick, 0, 24) as $qi => $q) {
        $ldItems[] = ['@type' => 'ListItem', 'position' => $qi + 1, 'item' => ['@type' => 'WebPage', 'name' => $q['name'], 'url' => SITE_ORIGIN . urlFor($lang, $q['name'])]];
    }
    $ldV = ldjson(['@context' => 'https://schema.org', '@type' => 'CollectionPage',
        'name' => T($lang, 'val_seo_title'), 'url' => SITE_ORIGIN . '/' . langPrefix($lang) . 'colors/',
        'description' => strtr(T($lang, 'val_seo_desc'), ['{n}' => (string) count($s['colors'])]),
        'about' => ['@type' => 'Dataset', 'name' => 'Recorded colors dataset', 'url' => SITE_ORIGIN . '/data/'],
        'mainEntity' => ['@type' => 'ItemList', 'numberOfItems' => count($s['colors']), 'itemListElement' => $ldItems]]);
    return devShell($lang, T($lang, 'val_seo_title'),
                    strtr(T($lang, 'val_seo_desc'), ['{n}' => (string) count($s['colors'])]), $o, 'colors/', $ldV);
}

/**
 * /cmyk/：保留历史收录 URL，但做成独立的「印刷换算工具页」——
 * 有前端换算器和印刷说明，与 /colors/#cmyk 的静态表格不再重复。
 */
function pageCmyk(string $lang): string
{
    $s = store();
    $o = '<h1>' . h(T($lang, 'btn_cmyk')) . '</h1>' . "\n"
       . '<p class="lead">' . h(T($lang, 'cmyk_intro')) . ' '
       . '<a href="' . pageUrl($lang, 'colors/') . '#cmyk">' . h(T($lang, 'val_title')) . '</a></p>' . "\n";
    // M402①：主任务归位——转换器（输入→大字结果）提到首屏 C 位
    $o .= '<div class="tool cmyktool">'
        . '<p>' . h(T($lang, 'cmyk_tool_lead')) . '</p>'
        . '<input type="color" id="cmyk-pick" value="#000000"> '
        . '<input type="text" id="cmyk-hex" value="#000000" maxlength="7" spellcheck="false">'
        . '<div id="cmyk-out" class="cmyk-out big"></div>'
        . '<div class="swatch-preview" id="cmyk-preview"></div>'
        . '</div>' . "\n";
    // 长尾问答案：M402⑤表类页尾部问答裁制——并入折叠
    $o .= '<details class="cld"><summary>' . h(T($lang, 'h_faq_head') ?: 'Print notes') . '</summary>'
        . qaP($lang, 'cmyk_qa', ['{n}' => (string) count($s['colors'])]) . '</details>' . "\n";
    // 全量表降为参考段：标题改"参考表"＋按 HEX/RGB/CMYK 即时过滤（零后端）
    $o .= '<h2>' . h(T($lang, 'cmyk_ref_head') ?: (count($s['colors']) . ' colors as reference')) . '</h2>' . "\n"
        . '<p><input type="search" id="cmyk-filter" placeholder="#3A86FF · 60, 132, 255 · C60 M48 Y0 K0" aria-label="Filter table" style="max-width:340px"></p>'
        . '<div class="table-scroll"><table id="cmyk-table"><tr><th>HEX</th><th>RGB</th><th>CMYK</th><th>' . h(T($lang, 'h_swatch')) . '</th></tr>';
    foreach ($s['colors'] as $c) {
        $o .= '<tr><th>#' . strtoupper(h($c['hex'])) . '</th>'
            . '<td><code>' . h($c['rgb_r']) . ', ' . h($c['rgb_g']) . ', ' . h($c['rgb_b']) . '</code></td>'
            . '<td><code>' . h($c['cmyk_c']) . '%, ' . h($c['cmyk_m']) . '%, '
            . h($c['cmyk_y']) . '%, ' . h($c['cmyk_k']) . '%</code></td>'
            . '<td><span class="dot" style="background:#' . h($c['hex']) . '"></span></td></tr>';
    }
    $o .= '</table></div>' . "\n"
        . '<script>(function(){var f=document.getElementById("cmyk-filter"),t=document.getElementById("cmyk-table");if(!f||!t)return;
            f.addEventListener("input",function(){var v=(f.value||"").trim().toUpperCase().replace(/\s+/g,"");
            Array.prototype.forEach.call(t.rows,function(r,i){if(!i)return;var k=(r.textContent||"").toUpperCase().replace(/\s+/g,"");r.style.display=k.indexOf(v)>-1?"":"none";});});})();</script>' . "\n";
    return devShell($lang, T($lang, 'cmyk_seo_title'),
                    strtr(T($lang, 'cmyk_seo_desc'), ['{n}' => (string) count($s['colors'])]), $o, 'cmyk/');
}

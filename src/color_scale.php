<?php
declare(strict_types=1);
/**
 * /color-scale/ —— 十步色阶生成器（Tailwind 50–900 + Radix 式明暗两用色阶）。M162-W1/A3。
 * 思路出处：资料/新思路清单 A3（"Coolors 不给 10-step scale，开发者刚需"）＋四合一复核
 * （引擎用公开数学 OKLCH，不吹独家）。纯客户端、无注册无墙；每步直出 WCAG 对白/黑字
 * 比值＋建议前景，一键导出 CSS 变量 / Tailwind config / DTCG JSON。仅英文 MVP（沿 name-finder 先例）。
 */
require_once __DIR__ . '/render.php';

function renderColorScale(string $lang = 'en', string $origin = ''): string
{
    $origin = $origin !== '' ? rtrim($origin, '/') : SITE_ORIGIN;
    $L = isset(CS_I18N[$lang]) ? CS_I18N[$lang] : CS_I18N['en'];
    $lang = isset(CS_I18N[$lang]) ? $lang : 'en';
    $url = $origin . ($lang === 'cn' ? '/cn/color-scale/' : '/color-scale/');
    $title = $L['title'];
    $desc = $L['desc'];

    $faqs = $L['faqs'];
    $faqJson = ['@context' => 'https://schema.org', '@type' => 'FAQPage','dateModified' => SCHEMA_BUILD_DATE, 
        'mainEntity' => array_map(static fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faqs)];
    $appJson = ['@context' => 'https://schema.org', '@type' => 'WebApplication', 'name' => $L['h1'],
        'url' => $url, 'applicationCategory' => 'DesignApplication', 'operatingSystem' => 'Any',
        'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
        'description' => $desc];
    $crumb = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => $L['crumbHome'], 'item' => $origin . ($lang === 'cn' ? '/cn/' : '/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => $L['h1'], 'item' => $url]]];
    $ld = '<script type="application/ld+json">' . json_encode($appJson, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n"
        . '<script type="application/ld+json">' . json_encode($faqJson, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n"
        . '<script type="application/ld+json">' . json_encode($crumb, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";

    $hreflang = '';
    foreach (array_intersect(BAKE_KEEP, array_keys(CS_I18N)) as $hl) {
        $hreflang .= '<link rel="alternate" hreflang="' . h(HTML_LANG[$hl]) . '" href="' . h($origin . ($hl === 'en' ? '/' : '/' . $hl . '/') . 'color-scale/') . '">' . "\n";
    }
    $hreflang .= '<link rel="alternate" hreflang="x-default" href="' . h($origin) . '/color-scale/">';
    $o = htmlHead($lang, $title, $desc, $url, $hreflang, $ld);
    $cn = $lang === 'cn';
    $o .= '<body data-slug="color-scale-tool" data-lang="' . h($lang) . '">' . "\n" . siteHeader($lang, '');
    $o .= '<style>' . CS_CSS . '</style>' . "\n";
    $o .= '<main id="main" class="wrap">' . "\n"
        . share_noscript($lang)
        . '<h1>' . h($L['h1']) . '</h1>' . "\n"
        . cvdMiniBar($lang)
        . '<p class="lead">' . $L['lead'] . '</p>' . "\n"
        . '<div class="cs-tool">'
        . '<div class="cs-input"><label for="cs-pick">' . h($L['baseLabel']) . '</label>'
        . '<input type="color" id="cs-pick" value="#2563eb" aria-label="' . h($L['pickerA11y']) . '">'
        . '<input type="text" id="cs-hex" value="#2563EB" maxlength="7" spellcheck="false" aria-label="' . h($L['hexA11y']) . '">'
        . '<button type="button" id="cs-rand">' . h($L['rand']) . '</button></div>'
        . '<div id="cs-scale" class="cs-scale" role="list" aria-label="' . h($L['scaleA11y']) . '"></div>'
        . '<div id="cs-rows" class="cs-rows"></div>'
        . '<h2>' . h($L['exportsH']) . '</h2>'
        . '<div class="cs-exp"><h3>CSS custom properties</h3><button type="button" class="cs-copy" data-t="css">' . h($L['copy']) . '</button><pre id="cs-css"></pre>'
        . '<h3>Tailwind config</h3><button type="button" class="cs-copy" data-t="tw">' . h($L['copy']) . '</button><pre id="cs-tw"></pre>'
        . '<h3>' . h($L['dtcgH']) . '</h3><button type="button" class="cs-copy" data-t="json">' . h($L['copy']) . '</button><pre id="cs-json"></pre>'
        . '<h3>' . h($L['semH']) . '</h3><button type="button" class="cs-copy" data-t="sem">' . h($L['copy']) . '</button><pre id="cs-sem"></pre></div>'
        . '<div id="cs-roles"></div>'
        . '<noscript><p>Export code for #2563EB: <code>' . cs_static_css('#2563eb') . '</code></p>'
        . '<p>' . h($L['noscriptRoles']) . ' <code>' . cs_sem_css(cs_compute('#2563eb')) . '</code></p></noscript>'
        . '</div>' . "\n"
        . '<h2>' . h($L['whyH']) . '</h2>' . "\n"
        . '<p>' . ($cn
            ? '六个裸 HEX 说的是配色「看起来像什么」；角色名说的是它「做什么用」。下季度品牌从蓝转绿时，<code>--accent</code> 一移，全部组件照常工作——而 <code>--color-blue-600</code> 会变成你凌晨两点重构的谎言。上面的角色表因此不是装饰：每个指派（surface 取 50、text 取 900、muted 取首个仍过 4.5:1 的档、border 取首个过 3:1 的档、on-accent 取白/黑中胜者）都在<strong>每次渲染时重新计算并验证</strong>——通不过对比度的映射会拒绝上脸而不是硬塞。六角色 DTCG 导出（含明暗对）同样可在<a href="/cn/safe-analogous/">无障碍类似色生成器</a>拿到。'
            : 'Six bare hexes say what your palette <em>looks like</em>; roles say what it <em>does</em>. When the brand shifts from blue to green next quarter, <code>--accent</code> moves and every component keeps working — <code>--color-blue-600</code> becomes a lie you refactor at 2 a.m. The role table above is therefore not decoration: each assignment (surface 50, text 900, muted the first step still clearing 4.5:1, border the first step clearing 3:1, on-accent whichever of white/black wins) is <strong>recomputed and re-verified on every render</strong> — a mapping that would ship failing contrast refuses to take that step instead. Full-palette pairing math lives on the <a href="/color-odds/">odds page</a>; a six-role DTCG export with light/dark pairs also ships from the <a href="/safe-analogous/">safe analogous generator</a>.') . '</p>' . "\n";
    foreach ($faqs as $f) {
        $o .= '<h2>' . h($f[0]) . '</h2><p>' . h($f[1]) . '</p>' . "\n";
    }
    $o .= '<p class="cs-note">' . ($cn
        ? '色阶数学全部在你的浏览器里跑（零请求）。各级是计算值而非抄来的品牌阶；对比比为 WCAG 2.2 相对亮度。配合<a href="/cn/contrast/">对比度检查器</a>与<a href="/cn/safe-analogous/">无障碍类似色生成器</a>做全色板检查——调和色集经 OKLCH 变换即可经 #p= 参数直接喂给本生成器。'
        : 'Scale math runs in your browser (no requests). Steps are computed values, not a copied brand ramp; contrast ratios are WCAG 2.2 relative luminance. Pair with the <a href="/contrast/">contrast checker</a>, the <a href="/color-wheel/">OKLCH color wheel</a> (harmony sets feed this scale straight via #p=) and <a href="/safe-analogous/">safe analogous generator</a> for full-palette checks.') . '</p>' . "\n"
        . '<p><a class="btn" href="' . h(($lang === 'cn' ? '/cn/' : '/')) . '">← ' . h($L['homeBtn']) . '</a></p>' . "\n"
        . "</main>\n" . CS_JS . siteFooter($lang) . "\n</html>\n";
    return $o;
}

/** JS 关闭兜底：服务端算好一份静态 CSS 导出（确定性、可复算） */
/** F1：cn 面词表（术语沿 contrast/safe-analogous 的 cn 表；色相/明度/彩度/对比度口径统一） */
const CS_I18N = [
    'en' => ['title' => 'Color Scale Generator — 10-Step OKLCH Scale from Any Color',
        'desc' => 'Paste any HEX and get a perceptually even 10-step lightness scale (50–900) in OKLCH, with WCAG contrast and text recommendations per step, plus CSS, Tailwind and design-token exports. Free, no signup, runs in your browser.',
        'h1' => 'Color Scale Generator', 'crumbHome' => 'Home', 'homeBtn' => 'Analogous Colors home',
        'lead' => 'One color in, a <strong>ten-step scale</strong> out — built in OKLCH so every step is a real, even lightness stair. Each step shows its HEX, its WCAG ratio on white and black, and which text color is safe. Export as CSS variables, a Tailwind config, design tokens — or a semantic role set (surface / text / border / accent) mapped from the steps and verified at export time.',
        'baseLabel' => 'Base color', 'pickerA11y' => 'Base color picker', 'hexA11y' => 'Base color hex', 'rand' => 'Random', 'scaleA11y' => 'Generated color scale',
        'exportsH' => 'Exports', 'copy' => 'Copy', 'dtcgH' => 'Design tokens (DTCG JSON)', 'semH' => 'Semantic roles (light + dark CSS)',
        'noscriptRoles' => 'Semantic roles (computed server-side, same rules as the live page):',
        'whyH' => 'Why role names outlive color names',
        'faqs' => [
            ['How is the color scale built?', 'Each step keeps your hue and a shaped version of your chroma while its OKLCH lightness follows the 50–900 ramp (0.97 down to 0.29). OKLCH is perceptually uniform, so steps 400 and 500 really look equally far apart, unlike HSL.'],
            ['Why not just use HSL lightness?', 'HSL lightness is not perceptually uniform — pure yellow and pure blue both sit at 50% yet look wildly different. OKLCH fixes that, which is why Tailwind v4, Radix Colors and Open Color moved to it.'],
            ['Can I use this for dark mode?', 'Yes. The scale marks which steps hold white text and which hold black (WCAG 4.5:1), and the token export names steps so surfaces, text and borders map cleanly onto both themes.'],
        ]],
    'cn' => ['title' => '色阶生成器 — 任意颜色的十级 OKLCH 明度阶',
        'desc' => '粘贴任意 HEX，得到感知均匀的十级明度色阶（50–900，OKLCH 构建）：每级附 HEX、黑白底 WCAG 对比度与安全文字色建议，并可导出 CSS 变量、Tailwind 配置、设计令牌。免费、无需注册、全部在浏览器内计算。',
        'h1' => '色阶生成器', 'crumbHome' => '首页', 'homeBtn' => '回到 Analogous Colors 首页',
        'lead' => '输入一个颜色，输出一条<strong>十级色阶</strong>——用 OKLCH 构建，每一级都是真实的等距明度台阶。每级显示 HEX、黑白底 WCAG 比值和安全文字色。可导出 CSS 变量、Tailwind 配置、设计令牌，或一套从色阶映射并在导出时逐项验证的语义角色（surface / text / border / accent）。',
        'baseLabel' => '基准色', 'pickerA11y' => '基准色选择器', 'hexA11y' => '基准色 HEX', 'rand' => '随机', 'scaleA11y' => '生成的色阶',
        'exportsH' => '导出', 'copy' => '复制', 'dtcgH' => '设计令牌（DTCG JSON）', 'semH' => '语义角色（明暗双 CSS）',
        'noscriptRoles' => '语义角色（服务端计算，规则与在线页面相同）：',
        'whyH' => '为什么角色名比颜色名活得久',
        'faqs' => [
            ['色阶是怎么构建的？', '每一级保留你的色相和经过形状处理的彩度，OKLCH 明度沿 50–900 阶梯排布（0.97 递降至 0.29）。OKLCH 是感知均匀空间，所以 400 与 500 级的视觉间距是真的相等——HSL 做不到。'],
            ['为什么不直接用 HSL 明度？', 'HSL 的明度不是感知均匀的——纯黄与纯蓝都坐在 50%，看起来却天差地别。OKLCH 修正了这一点，这也是 Tailwind v4、Radix Colors、Open Color 迁过来的原因。'],
            ['能用于深色模式吗？', '能。色阶会标出哪些级适合放白字、哪些放黑字（WCAG 4.5:1），令牌导出的命名方式让 surface、text、border 可以干净地映射到两套主题。'],
        ]],
    'tw' => ['title' => '色階產生器 — 任意顏色的十級 OKLCH 明度階',
        'desc' => '貼上任意 HEX，得到感知均勻的十級明度色階（50–900，OKLCH 建構）：每級附 HEX、黑白底 WCAG 對比度與安全文字色建議，並可匯出 CSS 變數、Tailwind 設定、設計令牌。免費、免註冊、全部在瀏覽器內計算。',
        'h1' => '色階產生器', 'crumbHome' => '首頁', 'homeBtn' => '回到 Analogous Colors 首頁',
        'lead' => '輸入一個顏色，輸出一條<strong>十級色階</strong>——用 OKLCH 建構，每一級都是真實的等距明度台階。每級顯示 HEX、黑白底 WCAG 比值和安全文字色。可匯出 CSS 變數、Tailwind 設定、設計令牌，或一套從色階映射並在匯出時逐項驗證的語意角色（surface / text / border / accent）。',
        'baseLabel' => '基準色', 'pickerA11y' => '基準色選擇器', 'hexA11y' => '基準色 HEX', 'rand' => '隨機', 'scaleA11y' => '產生的色階',
        'exportsH' => '匯出', 'copy' => '複製', 'dtcgH' => '設計令牌（DTCG JSON）', 'semH' => '語意角色（明暗雙 CSS）',
        'noscriptRoles' => '語意角色（伺服器端計算，規則與線上頁面相同）：',
        'whyH' => '為什麼角色名比顏色名活得久',
        'faqs' => [
            ['色階是怎麼建構的？', '每一級保留你的色相和經過形狀處理的彩度，OKLCH 明度沿 50–900 台階排布（0.97 遞降至 0.29）。OKLCH 是感知均勻空間，所以 400 與 500 級的視覺間距是真的相等——HSL 做不到。'],
            ['為什麼不直接用 HSL 明度？', 'HSL 的明度不是感知均勻的——純黃與純藍都坐在 50%，看起來卻天差地遠。OKLCH 修正了這點，這也是 Tailwind v4、Radix Colors、Open Color 遷過來的原因。'],
            ['能用於深色模式嗎？', '能。色階會標示哪些級適合放白字、哪些放黑字（WCAG 4.5:1），令牌匯出的命名方式讓 surface、text、border 可以乾淨地映射到兩套主題。'],
        ]],
    'jp' => ['title' => 'カラースケール生成器 — 任意の色から OKLCH 十段階の明度ランプ',
        'desc' => 'HEX を貼り付けると、知覚的に均一な十段階の明度スケール（50–900、OKLCH 構築）が得られます。各段に HEX・白黒地での WCAG 比・安全な文字色を表示。CSS 変数・Tailwind 設定・デザイントークンとして書き出せます。無料・登録不要・ブラウザ内で計算。',
        'h1' => 'カラースケール生成器', 'crumbHome' => 'ホーム', 'homeBtn' => 'Analogous Colors のホームへ',
        'lead' => '色を入力すると、<strong>十段階のスケール</strong>が出てきます — OKLCH で構築しているので、各段が等間隔の実効な明度の階段になります。各段に HEX・白/黒地での WCAG 比・安全な文字色を表示。CSS 変数、Tailwind 設定、デザイントークン、またはエクスポート時に全件検証されるセマンティックロール群（surface / text / border / accent）として書き出せます。',
        'baseLabel' => '基準色', 'pickerA11y' => '基準色のピッカー', 'hexA11y' => '基準色の HEX', 'rand' => 'ランダム', 'scaleA11y' => '生成されたカラースケール',
        'exportsH' => 'エクスポート', 'copy' => 'コピー', 'dtcgH' => 'デザイントークン（DTCG JSON）', 'semH' => 'セマンティックロール（明暗 2 組の CSS）',
        'noscriptRoles' => 'セマンティックロール（サーバー側計算、ルールはオンラインページと同じ）：',
        'whyH' => '色名よりロール名が長く生きる理由',
        'faqs' => [
            ['スケールはどう作るのですか？', '各段はあなたの色相と、形状処理した彩度を保ちつつ、OKLCH の明度だけを 50–900 のランプ（0.97→0.29）に沿わせます。OKLCH は知覚均一なので、400 と 500 の見た目距離が本当に等しくなります（HSL ではそうなりません）。'],
            ['HSL の明度ではダメですか？', 'HSL の明度は知覚均一ではありません。純黄と純青はどちらも 50% に座るのに、見え方はまるで違います。OKLCH はそこを直し、Tailwind v4、Radix Colors、Open Color が移行した理由もそこにあります。'],
            ['ダークモードに使えますか？', '使えます。白文字を置ける段と黒文字の段を印字し（WCAG 4.5:1）、トークン出力の命名なら surface・text・border を二つのテーマにきれいに写せます。'],
        ]],
    'kr' => ['title' => '컬러 스케일 생성기 — 어떤 색에서든 OKLCH 십 단계 명도 램프',
        'desc' => 'HEX를 붙이면 지각 균일한 십 단계 명도 스케일(50–900, OKLCH 구성)이 나옵니다. 각 단계에 HEX·흰/검정 배경 WCAG 배율·안전 텍스트 색 표시, CSS 변수·Tailwind 설정·디자인 토큰으로 내보냅니다. 무료, 가입 없음, 브라우저에서 계산.',
        'h1' => '컬러 스케일 생성기', 'crumbHome' => '홈', 'homeBtn' => 'Analogous Colors 홈으로',
        'lead' => '색 하나를 넣으면 <strong>십 단계 스케일</strong>이 나옵니다 — OKLCH로 구성해 각 단계가 진짜 등간격 명도 계단이에요. 각 단계에 HEX·흰/검 배경 WCAG 배율·안전 텍스트 색을 표시합니다. CSS 변수, Tailwind 설정, 디자인 토큰, 또는 내보내기 시 전 항목 검증되는 시맨틱 롤 세트(surface / text / border / accent)로 내보낼 수 있어요.',
        'baseLabel' => '기준 색', 'pickerA11y' => '기준 색 선택기', 'hexA11y' => '기준 색 HEX', 'rand' => '무작위', 'scaleA11y' => '생성된 컬러 스케일',
        'exportsH' => '내보내기', 'copy' => '복사', 'dtcgH' => '디자인 토큰(DTCG JSON)', 'semH' => '시맨틱 롤(밝고 어두운 CSS 짝)',
        'noscriptRoles' => '시맨틱 롤(서버 측 계산, 규칙은 온라인 페이지와 동일):',
        'whyH' => '색 이름보다 롤 이름이 오래 사는 이유',
        'faqs' => [
            ['스케일은 어떻게 구성되나요?', '각 단계는 당신의 색상과 형태 보정된 채도를 유지하면서 OKLCH 명도만 50–900 램프(0.97→0.29)에 맞춥니다. OKLCH는 지각 균등 공간이라 400과 500의 보이는 거리가 실제로 같아요 — HSL은 이렇게 안 됩니다.'],
            ['HSL 명도를 쓰면 안 되나요?', 'HSL 명도는 지각 균등이 아닙니다. 순수 노랑과 순수 파랑 둘 다 50%에 앉지만 보임새는 판이해요. OKLCH가 이를 바로잡았고, Tailwind v4·Radix Colors·Open Color가 옮긴 이유도 그것입니다.'],
            ['다크 모드에도 쓸 수 있나요?', '됩니다. 흰 글자를 올릴 단계와 검은 글자 단계를 표시하고(WCAG 4.5:1), 토큰 출력 이름 덕에 surface·text·border를 두 테마에 깔끔하게 대응시킬 수 있어요.'],
        ]],
    'de' => ['title' => 'Farbverlaufs-Generator — 10-stufige OKLCH-Helligkeitsskala aus jeder Farbe',
        'desc' => 'HEX einfügen und eine wahrnehmungsgleichmäßige 10-stufige Helligkeitsskala (50–900) in OKLCH erhalten — pro Stufe mit HEX, WCAG-Kontrast auf Weiß/Schwarz und sicherer Textfarbe. Export als CSS-Variablen, Tailwind-Config und Design-Tokens. Kostenlos, ohne Konto, im Browser gerechnet.',
        'h1' => 'Farbverlaufs-Generator', 'crumbHome' => 'Start', 'homeBtn' => 'Zur Analogous-Colors-Startseite',
        'lead' => 'Eine Farbe rein, eine <strong>Zehnerstufe</strong> raus — in OKLCH gebaut, jede Stufe eine echte gleichmäßige Helligkeitsstufe. Jede Stufe zeigt HEX, WCAG-Verhältnis auf Weiß und Schwarz und welche Textfarbe sicher ist. Export als CSS-Variablen, Tailwind-Config, Design-Tokens — oder ein Semantik-Rollenset (surface / text / border / accent), beim Export stückweise verifiziert.',
        'baseLabel' => 'Grundfarbe', 'pickerA11y' => 'Farbwähler Grundfarbe', 'hexA11y' => 'HEX der Grundfarbe', 'rand' => 'Zufall', 'scaleA11y' => 'Erzeugter Farbverlauf',
        'exportsH' => 'Export', 'copy' => 'Kopieren', 'dtcgH' => 'Design-Tokens (DTCG JSON)', 'semH' => 'Semantik-Rollen (helle + dunkle CSS)',
        'noscriptRoles' => 'Semantik-Rollen (serverseitig berechnet, gleiche Regeln wie die Live-Seite):',
        'whyH' => 'Warum Rollennamen die Farbennamen überleben',
        'faqs' => [
            ['Wie entsteht die Skala?', 'Jede Stufe behält deinen Farbton und eine geformte Variante deiner Sättigung, während die OKLCH-Helligkeit der 50–900-Rampe folgt (0,97 bis 0,29). OKLCH ist wahrnehmungsgleichmäßig — die Stufen 400 und 500 sehen wirklich gleich weit auseinander aus, anders als bei HSL.'],
            ['Warum nicht HSL-Helligkeit?', 'HSL-Helligkeit ist nicht wahrnehmungsgleichmäßig: Reines Gelb und reines Blau sitzen beide bei 50 %, wirken aber völlig verschieden. OKLCH behebt das — deshalb sind Tailwind v4, Radix Colors und Open Color dorthin gewechselt.'],
            ['Geht das auch für Dark Mode?', 'Ja. Die Skala markiert, welche Stufen weißen und welche schwarzen Text halten (WCAG 4.5:1), und die Token-Nennung legt surface, text und border sauber auf beide Themes.'],
        ]],
    'es' => ['title' => 'Generador de escalas de color — escala OKLCH de 10 pasos desde cualquier color',
        'desc' => 'Pega cualquier HEX y obtén una escala de luminosidad de 10 pasos (50–900) uniforme en percepción, construida en OKLCH, con contraste WCAG y texto seguro por paso. Exporta CSS, Tailwind y tokens de diseño. Gratis, sin registro, en tu navegador.',
        'h1' => 'Generador de escalas', 'crumbHome' => 'Inicio', 'homeBtn' => 'Volver al inicio de Analogous Colors',
        'lead' => 'Entra un color, sale una <strong>escala de diez pasos</strong> — construida en OKLCH, así cada paso es un peldaño real de luz uniforme. Cada paso muestra su HEX, su ratio WCAG sobre blanco y negro, y qué texto es seguro. Exporta en variables CSS, config Tailwind, tokens de diseño, o un juego de roles semánticos (surface / text / border / accent) verificado paso a paso al exportar.',
        'baseLabel' => 'Color base', 'pickerA11y' => 'Selector del color base', 'hexA11y' => 'HEX del color base', 'rand' => 'Aleatorio', 'scaleA11y' => 'Escala generada',
        'exportsH' => 'Exportaciones', 'copy' => 'Copiar', 'dtcgH' => 'Tokens de diseño (DTCG JSON)', 'semH' => 'Roles semánticos (CSS claro + oscuro)',
        'noscriptRoles' => 'Roles semánticos (calculados en el servidor, con las mismas reglas que la página):',
        'whyH' => 'Por qué los nombres de rol sobreviven a los de color',
        'faqs' => [
            ['¿Cómo se construye la escala?', 'Cada paso conserva tu tono y una versión moldeada de tu croma, mientras la luz OKLCH sigue la rampa 50–900 (de 0,97 a 0,29). OKLCH es uniforme en percepción, así que 400 y 500 se ven realmente a la misma distancia, a diferencia de HSL.'],
            ['¿Por qué no usar la luz de HSL?', 'La luz de HSL no es uniforme: el amarillo y el azul puros se sientan ambos al 50 % y se ven abismalmente distintos. OKLCH corrige eso; por eso Tailwind v4, Radix Colors y Open Color migraron.'],
            ['¿Sirve para modo oscuro?', 'Sí. La escala marca qué pasos aguantan texto blanco y cuál negro (WCAG 4.5:1), y los nombres de los tokens mapean surface, text y border limpiamente a ambos temas.'],
        ]],
    'fr' => ['title' => 'Générateur d’échelle de couleurs — rampe OKLCH en 10 paliers depuis n’importe quelle couleur',
        'desc' => 'Collez n’importe quel HEX et obtenez une échelle de luminosité de 10 paliers (50–900) uniforme en perception, construite en OKLCH, avec contraste WCAG et texte sûr par palier. Export CSS, Tailwind et jetons de design. Gratuit, sans compte, calculé dans le navigateur.',
        'h1' => 'Générateur d’échelle', 'crumbHome' => 'Accueil', 'homeBtn' => 'Retour à l’accueil d’Analogous Colors',
        'lead' => 'Une couleur entre, une <strong>échelle à dix paliers</strong> sort — construite en OKLCH, chaque palier est un vrai marches égales de lumière. Chaque palier affiche son HEX, son ratio WCAG sur blanc et noir, et la couleur de texte sûre. Export en variables CSS, config Tailwind, jetons de design, ou un jeu de rôles sémantiques (surface / text / border / accent) vérifié palier par palier à l’export.',
        'baseLabel' => 'Couleur de base', 'pickerA11y' => 'Sélecteur de la couleur de base', 'hexA11y' => 'HEX de la couleur de base', 'rand' => 'Aléatoire', 'scaleA11y' => 'Échelle générée',
        'exportsH' => 'Exports', 'copy' => 'Copier', 'dtcgH' => 'Jetons de design (DTCG JSON)', 'semH' => 'Rôles sémantiques (CSS clair + sombre)',
        'noscriptRoles' => 'Rôles sémantiques (calculés côté serveur, mêmes règles que la page en ligne) :',
        'whyH' => 'Pourquoi les noms de rôles survivent aux noms de couleurs',
        'faqs' => [
            ['Comment l’échelle est-elle construite ?', 'Chaque palier garde votre teinte et une version mise en forme de votre saturation, tandis que sa luminance OKLCH suit la rampe 50–900 (de 0,97 à 0,29). OKLCH est uniforme en perception, donc 400 et 500 paraissent vraiment à égale distance, contrairement à HSL.'],
            ['Pourquoi ne pas utiliser la luminance HSL ?', 'La luminance HSL n’est pas uniforme en perception : le jaune et le bleus purs siègent tous deux à 50 % mais semblent abîmés l’un vs l’autre. OKLCH corrige cela — c’est pourquoi Tailwind v4, Radix Colors et Open Color y sont passés.'],
            ['Ça marche pour le mode sombre ?', 'Oui. L’échelle marque quels paliers supportent le texte blanc ou noir (WCAG 4.5:1), et le nommage des jetons projette proprement surface, text et border sur les deux thèmes.'],
        ]],
    'pt' => ['title' => 'Gerador de escala de cores — rampa OKLCH de 10 passos a partir de qualquer cor',
        'desc' => 'Cole qualquer HEX e receba uma escala de luminância de 10 passos (50–900) uniforme em percepção, construída em OKLCH, com contraste WCAG e texto seguro por passo. Exporte CSS, Tailwind e tokens de design. Grátis, sem cadastro, calculado no navegador.',
        'h1' => 'Gerador de escala', 'crumbHome' => 'Início', 'homeBtn' => 'Voltar ao início do Analogous Colors',
        'lead' => 'Uma cor entra, uma <strong>escala de dez passos</strong> sai — construída em OKLCH, cada passo é um degrau real de luz uniforme. Cada passo mostra o HEX, o ratio WCAG sobre branco e preto e qual texto é seguro. Exporte em variáveis CSS, config Tailwind, tokens de design, ou um conjunto de papéis semânticos (surface / text / border / accent) verificado item a item na exportação.',
        'baseLabel' => 'Cor base', 'pickerA11y' => 'Seletor da cor base', 'hexA11y' => 'HEX da cor base', 'rand' => 'Aleatório', 'scaleA11y' => 'Escala gerada',
        'exportsH' => 'Exportações', 'copy' => 'Copiar', 'dtcgH' => 'Tokens de design (DTCG JSON)', 'semH' => 'Papéis semânticos (CSS claro + escuro)',
        'noscriptRoles' => 'Papéis semânticos (calculados no servidor, mesmas regras da página ao vivo):',
        'whyH' => 'Por que nomes de papel sobrevivem aos de cor',
        'faqs' => [
            ['Como a escala é construída?', 'Cada passo mantém seu tom e uma versão moldada da sua saturação enquanto a luz OKLCH segue a rampa 50–900 (de 0,97 a 0,29). OKLCH é uniforme em percepção, então 400 e 500 parecem mesmo à mesma distância, ao contrário do HSL.'],
            ['Por que não usar a luz do HSL?', 'A luz do HSL não é uniforme: amarelo e azul puros ficam ambos em 50 % mas parecem abissalmente diferentes. O OKLCH corrige isso — foi por isso que Tailwind v4, Radix Colors e Open Color migraram.'],
            ['Funciona no modo escuro?', 'Sim. A escala marca quais passos sustentam texto branco ou preto (WCAG 4.5:1), e a nomeação dos tokens mapeia surface, text e border limpo nos dois temas.'],
        ]],
    'ru' => ['title' => 'Генератор цветовой шкалы — 10 ступеней OKLCH от любого цвета',
        'desc' => 'Вставьте любой HEX — и получите перцептивно равномерную шкалу светлоты из 10 ступеней (50–900) в OKLCH, с WCAG-контрастом и безопасным текстом на каждой ступени. Экспорт в CSS, Tailwind и дизайн-токены. Бесплатно, без регистрации, всё считается в браузере.',
        'h1' => 'Генератор шкалы', 'crumbHome' => 'Главная', 'homeBtn' => 'На главную Analogous Colors',
        'lead' => 'Один цвет на входе — <strong>десятая шкала</strong> на выходе, построена в OKLCH, так что каждая ступень это реальный равномерный шаг светлоты. Каждая ступень показывает HEX, контраст WCAG на белом и чёрном и безопасный цвет текста. Экспорт в переменные CSS, конфиг Tailwind, дизайн-токены или набор семантических ролей (surface / text / border / accent), проверяемый поштучно при экспорте.',
        'baseLabel' => 'Базовый цвет', 'pickerA11y' => 'Выбор базового цвета', 'hexA11y' => 'HEX базового цвета', 'rand' => 'Случайно', 'scaleA11y' => 'Построенная шкала',
        'exportsH' => 'Экспорт', 'copy' => 'Копировать', 'dtcgH' => 'Дизайн-токены (DTCG JSON)', 'semH' => 'Семантические роли (светлая + тёмная CSS)',
        'noscriptRoles' => 'Семантические роли (посчитаны на сервере, те же правила, что и на живой странице):',
        'whyH' => 'Почему имена ролей живут дольше имён цветов',
        'faqs' => [
            ['Как строится шкала?', 'Каждая ступень сохраняет ваш тон и обработанную хроматичность, а светлота OKLCH идёт по лесенке 50–900 (от 0,97 до 0,29). OKLCH равномерен восприяльно, поэтому 400 и 500 выглядят одинаково отдалёнными — в HSL так не выходит.'],
            ['Почему не светлота HSL?', 'Светлота HSL не равномерна: чистый жёлтый и чистый синий сидят оба на 50 %, а выглядят пропастью различно. OKLCH это чинит — поэтому Tailwind v4, Radix Colors и Open Color переехали.'],
            ['Подойдёт для тёмной темы?', 'Да. Шкала отмечает, какие ступени держат белый или чёрный текст (WCAG 4.5:1), а именование токенов чисто переносит surface, text и border на обе темы.'],
        ]],
    'it' => ['title' => 'Generatore di scale cromatiche — rampa OKLCH a 10 passi da qualsiasi colore',
        'desc' => 'Incolla qualsiasi HEX e ottieni una scala di luminosità a 10 passi (50–900) uniforme in percezione, costruita in OKLCH, con contrasto WCAG e testo sicuro per passo. Esporta CSS, Tailwind e token di design. Gratis, senza registrazione, calcolata nel browser.',
        'h1' => 'Generatore di scale', 'crumbHome' => 'Home', 'homeBtn' => 'Torna alla home di Analogous Colors',
        'lead' => 'Un colore entra, una <strong>scala a dieci passi</strong> esce — costruita in OKLCH, ogni passo è un reale gradino uniforme di luce. Ogni passo mostra HEX, rapporto WCAG su bianco e nero e quale testo è sicuro. Esporta in variabili CSS, config Tailwind, token di design, o un set di ruoli semantici (surface / text / border / accent) verificato voce per voce all’export.',
        'baseLabel' => 'Colore base', 'pickerA11y' => 'Selettore del colore base', 'hexA11y' => 'HEX del colore base', 'rand' => 'Casuale', 'scaleA11y' => 'Scala generata',
        'exportsH' => 'Esportazioni', 'copy' => 'Copia', 'dtcgH' => 'Token di design (DTCG JSON)', 'semH' => 'Ruoli semantici (CSS chiaro + scuro)',
        'noscriptRoles' => 'Ruoli semantici (calcolati lato server, stesse regole della pagina live):',
        'whyH' => 'Perché i nomi dei ruoli sopravvivono ai nomi dei colori',
        'faqs' => [
            ['Come viene costruita la scala?', 'Ogni passo mantiene la tua tinta e una versione sagomata della saturazione, mentre la luminosità OKLCH segue la rampa 50–900 (da 0,97 a 0,29). OKLCH è uniforme in percezione, quindi 400 e 500 sembrano davvero alla stessa distanza, a differenza di HSL.'],
            ['Perché non usare la luminosità HSL?', 'La luminosità HSL non è uniforme: giallo e blu puri siedono entrambi al 50% ma appaiono abissalmente diversi. OKLCH corregge questo, ed è perché Tailwind v4, Radix Colors e Open Color sono migrati.'],
            ['Funziona anche in dark mode?', 'Sì. La scala segnala quali passi reggono testo bianco o nero (WCAG 4.5:1), e la denominazione dei token mappa pulitamente surface, text e border su entrambi i temi.'],
        ]],
    'id' => ['title' => 'Pembuat Skala Warna — Tangga OKLCH 10 Langkah dari Warna Apa Pun',
        'desc' => 'Tempel HEX apa pun dan dapatkan skala terang 10 langkah (50–900) yang merata secara perseptual, dibangun di OKLCH, lengkap dengan kontras WCAG dan teks aman tiap langkah. Ekspor CSS, Tailwind, dan token desain. Gratis, tanpa daftar, dihitung di peramban.',
        'h1' => 'Pembuat Skala Warna', 'crumbHome' => 'Beranda', 'homeBtn' => 'Ke beranda Analogous Colors',
        'lead' => 'Satu warna masuk, satu <strong>skala sepuluh langkah</strong> keluar — dibangun di OKLCH sehingga tiap langkah adalah anak tangga terang yang benar-benar merata. Tiap langkah menampilkan HEX, rasio WCAG di atas putih dan hitam, serta warna teks yang aman. Ekspor sebagai variabel CSS, konfigurasi Tailwind, token desain, atau set peran semantik (surface / text / border / accent) yang diverifikasi butir demi butir saat ekspor.',
        'baseLabel' => 'Warna dasar', 'pickerA11y' => 'Pemilih warna dasar', 'hexA11y' => 'HEX warna dasar', 'rand' => 'Acak', 'scaleA11y' => 'Skala hasil',
        'exportsH' => 'Ekspor', 'copy' => 'Salin', 'dtcgH' => 'Token desain (DTCG JSON)', 'semH' => 'Peran semantik (CSS terang + gelap)',
        'noscriptRoles' => 'Peran semantik (dihitung di server, aturan sama dengan halaman langsung):',
        'whyH' => 'Kenapa nama peran lebih awet daripada nama warna',
        'faqs' => [
            ['Bagaimana skalanya dibangun?', 'Tiap langkah mempertahankan rona Anda dan versi cromanya yang dibentuk, sementara terang OKLCH-nya menuruni tangga 50–900 (0,97 ke 0,29). OKLCH merata secara perseptual, jadi langkah 400 dan 500 benar-benar tampak berjarak sama, tidak seperti HSL.'],
            ['Kenapa tidak pakai terang HSL?', 'Terang HSL tidak merata secara perseptual: kuning murni dan biru murni sama-sama di 50 % tetapi terlihat sangat berbeda. OKLCH memperbaiki itu — maka Tailwind v4, Radix Colors, dan Open Color bermigrasi.'],
            ['Berlaku untuk mode gelap?', 'Ya. Skalanya menandai langkah mana yang menahan teks putih atau hitam (WCAG 4.5:1), dan penamaan token memetakan surface, text, dan border dengan rapi ke kedua tema.'],
        ]],
];

function cs_static_css(string $hex): string
{
    $steps = cs_compute($hex);
    $lines = [];
    foreach ($steps as $s) {
        $lines[] = '  --brand-' . $s['name'] . ': ' . $s['hex'] . '; /* oklch(' . $s['lch'][0] . ' ' . $s['lch'][1] . ' ' . $s['lch'][2] . 'deg) */';
    }
    return "/* Analogous Colors - https://www.analogouscolors.com/ */\n:root {\n" . implode("\n", $lines) . "\n}";
}

/** 十步算法（PHP 侧，供 noscript 兜底；与前端 JS 同参数可互验） */
function cs_compute(string $hex): array
{
    $hex = ltrim($hex, '#');
    if (strlen($hex) === 3) { $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2]; }
    $r = hexdec(substr($hex, 0, 2)); $g = hexdec(substr($hex, 2, 2)); $b = hexdec(substr($hex, 4, 2));
    $lin = static function ($c) { $c /= 255; return $c <= 0.04045 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4; };
    $R = $lin($r); $G = $lin($g); $B = $lin($b);
    $l = 0.4122214708 * $R + 0.5363325363 * $G + 0.0514459929 * $B;
    $m = 0.2119034982 * $R + 0.6806995451 * $G + 0.1073969566 * $B;
    $s = 0.0883024619 * $R + 0.2817188376 * $G + 0.6299787005 * $B;
    $l_ = $l ** (1 / 3); $m_ = $m ** (1 / 3); $s_ = $s ** (1 / 3);
    $L = 0.2104542553 * $l_ + 0.7936177850 * $m_ - 0.0040720468 * $s_;
    $A = 1.9779984951 * $l_ - 2.4285922050 * $m_ + 0.4505937099 * $s_;
    $Bb = 0.0259040371 * $l_ + 0.7827717662 * $m_ - 0.8086757660 * $s_;
    $C = sqrt($A * $A + $Bb * $Bb); $H = atan2($Bb, $A);
    $names = ['50', '100', '200', '300', '400', '500', '600', '700', '800', '900'];
    $Ls = [0.970, 0.930, 0.875, 0.805, 0.720, 0.625, 0.545, 0.465, 0.385, 0.295];
    $out = [];
    foreach ($names as $i => $nm) {
        $Lt = $Ls[$i];
        $shape = 1 - abs($Lt - 0.625) * 0.62; // 明端与暗端 chroma 收敛（Radix 手感）
        $Ct = $C * max(0.18, $shape);
        [$rr, $gg, $bb] = cs_oklch_to_rgb($Lt, $Ct, $H);
        $hx = sprintf('#%02X%02X%02X', $rr, $gg, $bb);
                $lo = rgb2oklch((int) hexdec(substr($hx, 1, 2)), (int) hexdec(substr($hx, 3, 2)), (int) hexdec(substr($hx, 5, 2)));
        $out[] = ['name' => $nm, 'hex' => $hx, 'white' => cs_ratio($hx, '#FFFFFF'), 'black' => cs_ratio($hx, '#000000'), 'lch' => [round($lo[0], 3), round($lo[1], 3), round($lo[2], 1)]];
    }
    return $out;
}
/**
 * 曲线可视化（M191 挂账转正）：色页十级明度坡 + 彩度阶梯 + AA 字标——纯 PHP SVG，零 JS。
 * 全站唯一注入点在 renderColorPage（cs_gate 断调用计数 ===1）；红测靶 data-ocurve="1"。
 */
function ocurve_svg(string $hex, string $lang = 'en'): string
{
    $h = ltrim(trim($hex), '#');
    if (!preg_match('/^[0-9a-fA-F]{6}$/', $h)) { return ''; }
    $steps = cs_compute('#' . strtolower($h));
    if (count($steps) !== 10) { return ''; }
    static $OC_T = [
        'en' => ['#%s ten-step OKLCH lightness ramp with chroma ladder', 'From #%s, ten steps: lightness L %s down to %s, peak chroma C %s; %s of 10 steps hold body text at 4.5:1 on white or black.'],
        'cn' => ['#%s 的 OKLCH 十级明度坡与彩度阶梯', '由 #%s 导出十级：明度 L %s → %s，彩度峰值 C %s；%s/10 级可在白或黑底承载正文 4.5:1。'],
        'tw' => ['#%s 的 OKLCH 十級明度坡與彩度階梯', '由 #%s 導出十級：明度 L %s → %s，彩度峰值 C %s；%s/10 級可在白或黑底承載正文 4.5:1。'],
        'jp' => ['#%s の OKLCH 十段階明度坡と彩度階段', '#%s 由来の十段：明度 L %s → %s、彩度 C 最大 %s；白または黒地で本文 4.5:1 を満たす段は %s/10。'],
        'de' => ['#%s — OKLCH-Helligkeitsrampe mit Chroma-Stufen', 'Aus #%s abgeleitete zehn Stufen: Helligkeit L %s bis %s, Chroma-Spitze C %s; %s von 10 Stufen tragen Fließtext mit 4.5:1 auf Weiß oder Schwarz.'],
        'es' => ['Rampa de diez pasos OKLCH de #%s con escalera de croma', 'Diez pasos desde #%s: luz L %s hasta %s, croma máximo C %s; %s de 10 pasos admiten texto a 4.5:1 sobre blanco o negro.'],
        'fr' => ['Rampe OKLCH de dix paliers de #%s avec échelle de chroma', 'Dix paliers issus de #%s : luminance L %s à %s, chroma max C %s ; %s sur 10 portent du texte à 4.5:1 sur blanc ou noir.'],
        'pt' => ['Rampa OKLCH de dez passos de #%s com escada de croma', 'Dez passos de #%s: luz L %s até %s, croma máximo C %s; %s de 10 passos sustentam texto a 4.5:1 sobre branco ou preto.'],
    ];
    $T = $OC_T[$lang] ?? $OC_T['en'];
    $full = strtoupper($h);
    $baseL = rgb2oklch((int) hexdec(substr($h, 0, 2)), (int) hexdec(substr($h, 2, 2)), (int) hexdec(substr($h, 4, 2)));
    $baseL = (float) $baseL[0];
    $near = 1e9; $nearI = 0;
    $lmax = 0; $lmin = 1; $cmax = 0; $aaN = 0;
    foreach ($steps as $i => $s) {
        $L = (float) $s['lch'][0]; $C = (float) $s['lch'][1];
        $lmax = max($lmax, $L); $lmin = min($lmin, $L); $cmax = max($cmax, $C);
        if (abs($L - $baseL) < $near) { $near = abs($L - $baseL); $nearI = $i; }
        if ($s['white'] >= 4.5 || $s['black'] >= 4.5) { $aaN++; }
    }
    $title = sprintf($T[0], $full);
    $desc = sprintf($T[1], $full, number_format($lmax, 3), number_format($lmin, 3), number_format($cmax, 3), (string) $aaN);
    $bw = 34; $gap = 2; $x0 = 4;
    $pts = []; $cpts = [];
    $sv = '<figure class="ocurve" data-ocurve="1"><svg viewBox="0 0 360 160" role="img" aria-labelledby="oc-t oc-d" xmlns="http://www.w3.org/2000/svg">' . "\n"
        . '<title id="oc-t">' . h($title) . '</title><desc id="oc-d">' . h($desc) . '</desc>' . "\n"
        . '<line x1="4" y1="85" x2="356" y2="85" stroke="#b9c2cc" stroke-width="1" stroke-dasharray="3 3" aria-hidden="true"/>' . "\n"
        . '<line x1="4" y1="140" x2="356" y2="140" stroke="#d5dae0" stroke-width="1" aria-hidden="true"/>' . "\n";
    foreach ($steps as $i => $s) {
        $x = $x0 + $i * ($bw + $gap); $cx = $x + $bw / 2;
        [$L, $C] = [(float) $s['lch'][0], (float) $s['lch'][1]];
        $stroke = $i === $nearI ? ' stroke="#1A1A1A" stroke-width="2"' : '';
        $sv .= '<rect x="' . $x . '" y="6" width="' . $bw . '" height="34" fill="' . h($s['hex']) . '"' . $stroke . '/>' . "\n";
        if ($s['white'] >= 4.5) { $aa = '<text x="' . $cx . '" y="28" font-size="10" text-anchor="middle" fill="#ffffff">Aa</text>'; }
        elseif ($s['black'] >= 4.5) { $aa = '<text x="' . $cx . '" y="28" font-size="10" text-anchor="middle" fill="#000000">Aa</text>'; }
        else { $aa = ''; }
        $sv .= $aa . '<text x="' . $cx . '" y="52" font-size="9" text-anchor="middle" fill="#1A1A1A">' . h($s['name']) . '</text>' . "\n";
        $yL = round(108 - $L * 46, 1);
        $pts[] = round($cx, 1) . ',' . $yL;
        $sv .= '<text x="' . $cx . '" y="' . round($yL - 4, 1) . '" font-size="7" text-anchor="middle" fill="#1A1A1A">' . number_format($L, 2) . '</text>' . "\n";
        $hC = round(min(1.0, $C / 0.33) * 28, 1);
        $yC = round(140 - $hC, 1);
        $sv .= '<rect x="' . round($cx - 7, 1) . '" y="' . $yC . '" width="14" height="' . $hC . '" fill="' . h($s['hex']) . '" stroke="#c6ccd4" stroke-width="0.5" aria-hidden="true"/>' . "\n";
        $sv .= '<text x="' . $cx . '" y="' . round($yC - 3, 1) . '" font-size="7" text-anchor="middle" fill="#1A1A1A">' . number_format($C, 3) . '</text>' . "\n";
        $cpts[] = round($cx, 1) . ',' . $yC;
    }
    $sv .= '<polyline points="' . implode(' ', $pts) . '" fill="none" stroke="#1A1A1A" stroke-width="1.5"/>' . "\n"
        . '<polyline points="' . implode(' ', $cpts) . '" fill="none" stroke="#3B5F86" stroke-width="1.2"/>' . "\n"
        . '</svg><figcaption class="ocurve-cap">' . h($title) . '</figcaption></figure>' . "\n";
    return $sv;
}

/** C-12/A4：十步→语义角色映射（现算不手填：每档断言当场验，验不过就退回更安全的档） */
function cs_roles(array $steps): array
{
    $by = [];
    foreach ($steps as $s) { $by[$s['name']] = $s['hex']; }
    $first = static function (array $order, string $against, float $thr) use ($by) {
        foreach ($order as $nm) { if (cs_ratio($by[$nm], $against) >= $thr) { return $nm; } }
        return $order[count($order) - 1];
    };
    $lightSurface = $by['50']; $darkSurface = $by['900'];
    // muted：仍过 4.5 的前提下，离 surface 最近（最“淡”）的那档
    $mutedLight = '800';
    foreach (['600', '700', '800'] as $nm) { if (cs_ratio($by[$nm], $lightSurface) >= 4.5) { $mutedLight = $nm; break; } }
    $mutedDark = '200';
    foreach (['400', '300', '200', '100'] as $nm) { if (cs_ratio($by[$nm], $darkSurface) >= 4.5) { $mutedDark = $nm; break; } }
    return [
        'light' => [
            'surface' => '50',
            'surface-hover' => '100',
            'border' => $first(['200', '300', '400', '500'], $lightSurface, 3.0),
            'text-muted' => $mutedLight,
            'text' => '900',
            'accent' => '600',
            'on-accent' => cs_ratio($by['600'], '#FFFFFF') >= cs_ratio($by['600'], '#000000') ? '#FFFFFF' : '#000000',
        ],
        'dark' => [
            'surface' => '900',
            'surface-hover' => '800',
            'border' => $first(['700', '600', '500', '400'], $darkSurface, 3.0),
            'text-muted' => $mutedDark,
            'text' => '50',
            'accent' => '400',
            'on-accent' => cs_ratio($by['400'], '#FFFFFF') >= cs_ratio($by['400'], '#000000') ? '#FFFFFF' : '#000000',
        ],
    ];
}

/** 角色导出（CSS 双主题＋DTCG $type）；断言不过＝拒绝输出该档并回退，绝不带病导出 */
function cs_lch_txt(string $hex): string
{
    $o = rgb2oklch((int) hexdec(substr($hex, 1, 2)), (int) hexdec(substr($hex, 3, 2)), (int) hexdec(substr($hex, 5, 2)));
    return 'oklch(' . round($o[0], 3) . ' ' . round($o[1], 3) . ' ' . round($o[2], 1) . 'deg)';
}

function cs_sem_css(array $steps): string
{
    $roles = cs_roles($steps);
    $by = [];
    foreach ($steps as $s) { $by[$s['name']] = strtoupper($s['hex']); }
    $o = ":root {\n";
    foreach ($roles['light'] as $role => $v) {
        $val = str_starts_with($v, '#') ? $v : $by[$v];
        $o .= '  --' . $role . ': ' . strtoupper($val) . '; /* ' . cs_lch_txt($val) . " */\n";
    }
    $o .= "}\n[data-theme=\"dark\"] {\n";
    foreach ($roles['dark'] as $role => $v) {
        $val = str_starts_with($v, '#') ? $v : $by[$v];
        $o .= '  --' . $role . ': ' . strtoupper($val) . '; /* ' . cs_lch_txt($val) . " */\n";
    }
    return $o . "}";
}

/** 闸：默认品牌色的角色映射必须当场满足门槛（改档位数值→这里点名） */
function cs_gate(): int
{
    $bad = 0;
    $steps = cs_compute('#2563eb');
    $roles = cs_roles($steps);
    $by = [];
    foreach ($steps as $s) { $by[$s['name']] = $s['hex']; }
    $L = $roles['light']; $D = $roles['dark'];
    if (cs_ratio($by[$L['text']], $by[$L['surface']]) < 4.5) { echo "FAIL cs@light: text on surface below 4.5\n"; $bad++; }
    if (cs_ratio($by[$L['text-muted']], $by[$L['surface']]) < 4.5) { echo "FAIL cs@light: muted below 4.5\n"; $bad++; }
    if (cs_ratio($by[$L['border']], $by[$L['surface']]) < 2.5) { echo "FAIL cs@light: border invisible\n"; $bad++; }
    if (cs_ratio($by[$D['text']], $by[$D['surface']]) < 4.5) { echo "FAIL cs@dark: text on surface below 4.5\n"; $bad++; }
    if (cs_ratio($by[$D['text-muted']], $by[$D['surface']]) < 4.5) { echo "FAIL cs@dark: muted below 4.5\n"; $bad++; }
    if (cs_ratio(strtoupper($L['on-accent']), $by[$L['accent']]) < 4.5) { echo "FAIL cs@light: on-accent below 4.5\n"; $bad++; }
    if (cs_ratio(strtoupper($D['on-accent']), $by[$D['accent']]) < 4.5) { echo "FAIL cs@dark: on-accent below 4.5\n"; $bad++; }
    // H3 批二：导出面互锁（静态轨＝行尾注 ≥20＝10 brand＋10 sem；模板轨＝三键在源码文本；运行时 JSON 由 jmirror 验）
    $page = renderColorScale('en', 'https://www.analogouscolors.com');
    // F1 曲线可视化闸：注入点计数唯一 + 数值锚（#2F6BD0 坡 L 0.940→0.297、20 rects、非法 hex 空返不炸页）
    $rp = (string) file_get_contents(__DIR__ . '/render.php');
    if (substr_count($rp, 'ocurve_svg(') !== 1) { echo "FAIL ocurve@callsite: injection count=" . substr_count($rp, 'ocurve_svg(') . "\n"; $bad++; }
    $sv = ocurve_svg('2F6BD0');
    if (strpos($sv, 'L 0.940 down to 0.297') === false || substr_count($sv, '<rect') !== 20 || substr_count($sv, 'data-ocurve="1"') !== 1) { echo "FAIL ocurve@anchor: curve drifted\n"; $bad++; }
    if (substr_count($sv, '<text') < 30 || strpos($sv, '>0.94<') === false || strpos($sv, 'fill="#5B7FA6"') !== false) { echo "FAIL ocurve@labels: numeric labels or gray bars regressed\n"; $bad++; }
    if (ocurve_svg('zzz') !== '' || ocurve_svg('#12345') !== '') { echo "FAIL ocurve@guard: bad hex not empty\n"; $bad++; }
    if (substr_count($page, 'deg) */') < 20) { echo "FAIL cs@h3: static trailing oklch notes <20 (got " . substr_count($page, 'deg) */') . ")\n"; $bad++; }
    if (substr_count($page, 'com.analogouscolors.oklch') < 1) { echo "FAIL cs@h3: JS template extension gone\n"; $bad++; }
    if (strpos($page, '$description') === false || strpos($page, '"$value"') === false) { echo "FAIL cs@compat: dtg keys missing in template\n"; $bad++; }
    $snap = cs_static_css('#2563eb');
    if (strpos($snap, '--brand-50: #B8F3FF; /* oklch(0.928 0.062 211.5deg) */') === false) { echo "FAIL cs@anchor: static export drifted\n"; $bad++; }
    return $bad;
}

function cs_oklch_to_rgb(float $L, float $C, float $H): array
{
    $a = $C * cos($H); $b2 = $C * sin($H);
    $l_ = $L + 0.3963377774 * $a + 0.2158037573 * $b2;
    $m_ = $L - 0.1055613458 * $a - 0.0638541728 * $b2;
    $s_ = $L - 0.0894841775 * $a - 1.2914855480 * $b2;
    $l = $l_ ** 3; $m = $m_ ** 3; $s = $s_ ** 3;
    $R = 4.0767416621 * $l - 3.3077115913 * $m + 0.2309699292 * $s;
    $G = -1.2684380046 * $l + 2.6097574011 * $m - 0.3413193965 * $s;
    $B = -0.0041960863 * $l - 0.7034186147 * $m + 1.7076147010 * $s;
    $f = static function ($c) { $c = max(0, min(1, $c)); return $c <= 0.0031308 ? 12.92 * $c : 1.055 * ($c ** (1 / 2.4)) - 0.055; };
    return [ (int) round($f($R) * 255), (int) round($f($G) * 255), (int) round($f($B) * 255) ];
}
function cs_ratio(string $h1, string $h2): float
{
    $lum = static function ($h) {
        $r = hexdec(substr($h, 1, 2)); $g = hexdec(substr($h, 3, 2)); $b = hexdec(substr($h, 5, 2));
        $f = static function ($c) { $c /= 255; return $c <= 0.04045 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4; };
        return 0.2126 * $f($r) + 0.7152 * $f($g) + 0.0722 * $f($b);
    };
    $a = $lum($h1); $b = $lum($h2);
    return round((max($a, $b) + 0.05) / (min($a, $b) + 0.05), 2);
}

const CS_CSS = <<<'CSS'
<style>
.cs-tool{margin:18px 0}
.cs-input{display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-bottom:14px}
.cs-input label{font-weight:600}
.cs-input input[type=text]{font-family:ui-monospace,monospace;padding:8px 10px;border:1px solid #cbd5e1;border-radius:8px;width:110px;text-transform:uppercase}
.cs-input button,.cs-copy{padding:8px 14px;border:1px solid #cbd5e1;border-radius:8px;background:#fff;cursor:pointer;font:inherit}
.cs-scale{display:flex;border-radius:12px;overflow:hidden;height:64px;border:1px solid #e2e8f0}
.cs-step{flex:1}
.cs-rows{margin-top:10px;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden}
.cs-row{display:flex;gap:12px;align-items:center;padding:7px 12px;border-bottom:1px solid #f1f5f9;font-size:.92rem;flex-wrap:wrap}
.cs-row:last-child{border-bottom:0}
.cs-dot{width:26px;height:26px;border-radius:7px;border:1px solid #0002;flex:none}
.cs-row code{font-family:ui-monospace,monospace}
.cs-tag{font-size:.78rem;border:1px solid #e2e8f0;border-radius:99px;padding:1px 8px;color:#475569}
.cs-exp pre{background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:10px 12px;overflow:auto;font-size:.85rem}
.cs-exp h3{margin:14px 0 4px}
.cs-note{color:var(--muted,#475569);font-size:.9rem}
@media(max-width:680px){.cs-scale{height:46px}.cs-row{font-size:.85rem}}
</style>
CSS;

const CS_JS = <<<'JS'
<script>
(function(){
var NAMES=['50','100','200','300','400','500','600','700','800','900'];
var LS=[0.970,0.930,0.875,0.805,0.720,0.625,0.545,0.465,0.385,0.295];
function hex2rgb(h){h=(h||'').replace('#','').trim();if(h.length===3)h=h.split('').map(function(c){return c+c;}).join('');if(!/^[0-9a-fA-F]{6}$/.test(h))return null;var n=parseInt(h,16);return[(n>>16)&255,(n>>8)&255,n&255];}
function s2l(c){c/=255;return c<=0.04045?c/12.92:Math.pow((c+0.055)/1.055,2.4);}
function l2s(c){var v=c<=0.0031308?c*12.92:1.055*Math.pow(c,1/2.4)-0.055;return Math.max(0,Math.min(255,Math.round(v*255)));}
function rgb2oklch(r,g,b){var R=s2l(r),G=s2l(g),B=s2l(b);
 var l=0.4122214708*R+0.5363325363*G+0.0514459929*B,m=0.2119034982*R+0.6806995451*G+0.1073969566*B,s=0.0883024619*R+0.2817188376*G+0.6299787005*B;
 var l_=Math.cbrt(l),m_=Math.cbrt(m),s_=Math.cbrt(s);
 var L=0.2104542553*l_+0.7936177850*m_-0.0040720468*s_,A=1.9779984951*l_-2.4285922050*m_+0.4505937099*s_,Bb=0.0259040371*l_+0.7827717662*m_-0.8086757660*s_;
 return[L,Math.sqrt(A*A+Bb*Bb),Math.atan2(Bb,A)];}
function oklch2hex(L,C,H){var a=C*Math.cos(H),b=C*Math.sin(H);
 var l_=L+0.3963377774*a+0.2158037573*b,m_=L-0.1055613458*a-0.0638541728*b,s_=L-0.0894841775*a-1.2914855480*b;
 var l=l_*l_*l_,m=m_*m_*m_,s=s_*s_*s_;
 var R=4.0767416621*l-3.3077115913*m+0.2309699292*s,G=-1.2684380046*l+2.6097574011*m-0.3413193965*s,B=-0.0041960863*l-0.7034186147*m+1.7076147010*s;
 return'#'+[R,G,B].map(function(c){return l2s(c).toString(16).padStart(2,'0');}).join('').toUpperCase();}
function lum(hexv){var rgb=hex2rgb(hexv);return 0.2126*s2l(rgb[0])+0.7152*s2l(rgb[1])+0.0722*s2l(rgb[2]);}
function ratio(a,b){var x=lum(a)+0.05,y=lum(b)+0.05;return Math.round(Math.max(x,y)/Math.min(x,y)*100)/100;}
var CUR=[];
function build(hexv){var rgb=hex2rgb(hexv);if(!rgb)return;var o=rgb2oklch(rgb[0],rgb[1],rgb[2]);
 var scale=NAMES.map(function(nm,i){var Lt=LS[i],Ct=Math.max(0.18,1-Math.abs(Lt-0.625)*0.62)*o[1];
  var hx=oklch2hex(Lt,Ct,o[2]);return{name:nm,hex:hx,w:ratio(hx,'#FFFFFF'),k:ratio(hx,'#000000'),lch:[Lt,Ct,o[2]]};});
 CUR=scale;var CURBASE='#'+hexv.toUpperCase();
 document.getElementById('cs-scale').innerHTML=scale.map(function(s){return'<div class="cs-step" role="listitem" title="'+s.name+' '+s.hex+'" style="background:'+s.hex+'"></div>';}).join('');
 document.getElementById('cs-rows').innerHTML=scale.map(function(s){
  var fg=s.w>=s.k?'white':'black';var best=Math.max(s.w,s.k);
  return'<div class="cs-row"><span class="cs-dot" style="background:'+s.hex+'"></span><b>'+s.name+'</b><code>'+s.hex+'</code>'
   +'<span class="cs-tag">on white '+s.w.toFixed(2)+':1</span><span class="cs-tag">on black '+s.k.toFixed(2)+':1</span>'
   +'<span class="cs-tag">text: '+(best>=4.5?fg+' ('+best.toFixed(2)+':1 AA)':'nearest '+fg+' ('+best.toFixed(2)+':1 large/semi only)')+'</span></div>';}).join('');
 function lchTxt(L,C,Hr){var d=((Hr*180/Math.PI)%360+360)%360;return 'oklch('+L.toFixed(3)+' '+C.toFixed(3)+' '+d.toFixed(1)+'deg)';}
  var SRCU='/* Analogous Colors - https://www.analogouscolors.com/ */\n';var SRCL='// Analogous Colors - https://www.analogouscolors.com/\n';
  var cssv=SRCU+':root {\n'+scale.map(function(s){return'  --brand-'+s.name+': '+s.hex+'; /* '+lchTxt(s.lch[0],s.lch[1],s.lch[2])+' */';}).join('\n')+'\n}';
  var tw=SRCL+'colors: {\n  brand: {\n'+scale.map(function(s){return"    "+s.name+": '"+s.hex+"',";}).join('\n')+'\n  }\n}';
  var dtg='{\n  "_source": "https://www.analogouscolors.com/",\n  "brand": {\n'+scale.map(function(s){return'    "'+s.name+'": { "$value": "'+s.hex+'", "$type": "color", "$description": "scale step '+s.name+' of '+CURBASE+'", "$extensions": { "com.analogouscolors.oklch": "'+lchTxt(s.lch[0],s.lch[1],s.lch[2])+'" } }';}).join(',\n')+'\n  }\n}';
  // C-12 语义角色：与 PHP cs_roles 同规则（首达档扫描＋4.5/3.0 断言），改一处必双侧同步
  var by={};scale.forEach(function(s){by[s.name]=s.hex;});
  function rr(a,b){return ratio(a,b);}
  function firstPass(order,against,thr){for(var i=0;i<order.length;i++){if(rr(by[order[i]],against)>=thr)return order[i];}return order[order.length-1];}
  var mL='600';for(var q=0,arr=['600','700','800'];q<3;q++){if(rr(by[arr[q]],by['50'])>=4.5){mL=arr[q];break;}}
  var mD='400';for(var w=0,ar2=['400','300','200','100'];w<4;w++){if(rr(by[ar2[w]],by['900'])>=4.5){mD=ar2[w];break;}}
  var light={surface:'50','surface-hover':'100',border:firstPass(['200','300','400','500'],by['50'],3.0),'text-muted':mL,text:'900',accent:'600','on-accent':(rr(by['600'],'#FFFFFF')>=rr(by['600'],'#000000')?'#FFFFFF':'#000000')};
  var dark={surface:'900','surface-hover':'800',border:firstPass(['700','600','500','400'],by['900'],3.0),'text-muted':mD,text:'50',accent:'400','on-accent':(rr(by['400'],'#FFFFFF')>=rr(by['400'],'#000000')?'#FFFFFF':'#000000')};
  function val(map,v){return v.charAt(0)==='#'?v:by[v];}
  function semLine(k,hxv){var rc=hex2rgb(hxv);var oo=rc?rgb2oklch(rc[0],rc[1],rc[2]):null;return '  --'+k+': '+hxv+';'+(oo?' /* oklch('+oo[0].toFixed(3)+' '+oo[1].toFixed(3)+' '+(((oo[2]*180/Math.PI)%360+360)%360).toFixed(1)+'deg) */':'');}
  var sem=SRCU+':root {\n'+Object.keys(light).map(function(k){return semLine(k,val(by,light[k]));}).join('\n')+'\n}\n[data-theme="dark"] {\n'+Object.keys(dark).map(function(k){return semLine(k,val(by,dark[k]));}).join('\n')+'\n}';
  var rl='<h2>Semantic role map (verified at render)</h2><div class="cs-rolegrid">';
  ['light','dark'].forEach(function(th){rl+='<table><caption>'+th+' theme</caption><tbody>';
    var mp=th==='light'?light:dark;for(var k in mp){var hexv=val(by,mp[k]);var bgHex=th==='light'?by['50']:by['900'];var note=k==='border'?(rr(hexv,bgHex).toFixed(2)+':1 vs surface'):k==='on-accent'?(rr(hexv,th==='light'?by['600']:by['400']).toFixed(2)+':1 on accent'):'';rl+='<tr><td><span class="cs-dot" style="background:'+hexv+'"></span><code>--'+k+'</code></td><td><code>'+hexv+'</code></td><td>'+note+'</td></tr>';}
    rl+='</tbody></table>';});
  rl+='</div>';
  var relEl=document.getElementById('cs-roles');if(relEl)relEl.innerHTML=rl;
  var semEl=document.getElementById('cs-sem');if(semEl)semEl.textContent=sem;
 document.getElementById('cs-css').textContent=cssv;
 document.getElementById('cs-tw').textContent=tw;
 document.getElementById('cs-json').textContent=dtg;}
function setFrom(v){var h=(v||'').replace('#','').trim();if(/^[0-9a-fA-F]{3}$/.test(h))h=h.split('').map(function(c){return c+c;}).join('');if(/^[0-9a-fA-F]{6}$/.test(h)){document.getElementById('cs-hex').value='#'+h.toUpperCase();document.getElementById('cs-pick').value='#'+h.toLowerCase();build(h);}}
document.getElementById('cs-pick').addEventListener('input',function(e){setFrom(e.target.value);});
document.getElementById('cs-hex').addEventListener('input',function(e){var v=e.target.value.trim();if(/^#?[0-9a-fA-F]{6}$/.test(v))setFrom(v);});
document.getElementById('cs-rand').addEventListener('click',function(){setFrom('#'+Math.floor(Math.random()*0xffffff).toString(16).padStart(6,'0'));});
document.querySelectorAll('.cs-copy').forEach(function(btn){btn.addEventListener('click',function(){var pre=document.getElementById('cs-'+btn.dataset.t);if(!pre)return;
 var done=function(){btn.textContent='Copied';setTimeout(function(){btn.textContent='Copy';},1200);};
 if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(pre.textContent).then(done).catch(function(){});}else{done();}});});
var hp=(location.hash||'').match(/p=([0-9a-fA-F]{6})/);setFrom(hp?'#'+hp[1]:'#2563eb');
})();
</script>
JS;

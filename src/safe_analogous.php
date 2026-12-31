<?php
declare(strict_types=1);
/**
 * /safe-analogous/ —— 英雄功能：安全类似色生成器（多语 en/de/es）。
 * 输入任意色 -> 同时给出「朴素类似色」和「可访问类似色」，每套标注 WCAG 对比 + 色盲可辨，
 * 绿/红标 + 问题说明 + 一键导出。把 analogous 域名与无障碍两根支柱焊成独占位。
 * 逻辑在 /assets/sa11y.js（+ colorvision.js），node 已验；此页仅薄 UI。
 * 多语：SAFE_I18N 人工地道词表（质检②：en/de/es 均在 DEEP_LANGS），hreflang 只列已建=闭环。
 */
require_once __DIR__ . '/render.php';

const SAFE_I18N = [
    'en' => [
        'title' => 'Contrast-safe & Colorblind-safe Analogous Colors',
        'desc'  => 'Generate analogous palettes that are not only harmonious but also WCAG-accessible and distinguishable under color blindness. See risky color pairs and get an accessible version — free, no signup, computed in your browser.',
        'h1' => 'Safe Analogous Colors',
        'lead' => 'Enter a color. Get the <strong>naive</strong> analogous scheme and an <strong>accessible</strong> one — each swatch checked for WCAG text contrast and color-blind distinguishability, so “pretty” and “usable” no longer fight.',
        'picker' => 'Color picker', 'hex' => 'Hex', 'random' => 'Random',
        'export' => 'Export accessible palette', 'format' => 'Format',
        'fmt' => ['css' => 'CSS variables', 'tailwind' => 'Tailwind', 'figma' => 'Figma / W3C tokens (JSON)', 'dtcg' => 'DTCG (light+dark + semantic)', 'ase' => 'Adobe swatches (ASE)', 'ase' => 'Adobe swatches (ASE)', 'dark' => 'Dark-mode pair (hex list)', 'list' => 'Plain hex list'],
        'copy' => 'Copy',
        'whyH' => 'Why this is useful',
        'whyP' => 'Harmony, WCAG contrast and color-blind simulation are all standard, published math (several good tools and the open-source colord/Culori libraries compute them). What is uncommon is getting all three <em>for the same palette</em> in one <strong>free, no-signup, multilingual web tool</strong> that works entirely in your browser. Analogous colors are pretty precisely because they are close, which is also what makes them low-contrast and confusable; this resolves that tension in OKLCH, at no cost. (APCA Lc figures are shown as draft-metric references only — never a legal standard.)',
        'app' => 'Safe Analogous Color Generator',
        'faqH' => 'FAQ',
        'feat' => ['Analogous + complementary harmony', 'WCAG contrast checks', 'Color-blind-distinguishability checks', 'Accessible auto-fix', 'CSS/Tailwind/Figma export'],
        'faq' => [
            ['Why are analogous colors often inaccessible?', 'Analogous colors share a hue and usually similar lightness, so adjacent colors can be hard to tell apart (especially for red-green color blindness) and mid-tone swatches often fail WCAG text contrast. Harmony alone is not enough.'],
            ['How does the accessible version fix it?', 'It keeps the same analogous hues but spreads lightness evenly in OKLCH (a perceptually uniform space) and gamut-fits each color, so every adjacent pair stays distinguishable under deuteranopia, protanopia, and tritanopia while covering both high- and low-contrast tones.'],
            ['Does it also work for dark mode?', 'Yes. Every palette automatically gets a matching dark variant that keeps the same readability.'],
        ],
        'js' => ['naive' => 'Naive analogous (brand-agnostic)', 'safe' => 'Accessible analogous — brand color 1:1 locked', 'dark' => 'Dark-mode pair (auto)', 'ok' => 'ACCESSIBLE', 'no' => 'NEEDS FIX', 'good' => 'distinguishable', 'bad' => 'CVD-confus', 'issues' => 'Issues:', 'share' => 'Copy share link', 'cvd' => 'colorblind-confus', 'low' => 'low text-contrast'],
        'localH' => 'European accessibility law',
        'localP' => 'Since 28 June 2025 the European Accessibility Act is in force in every member state (Germany: BFSG; Spain: Ley 11/2023 with RD 1074/2022). The harmonised reference is EN 301 549, mapping to WCAG 2.1 AA. A palette that passes contrast and color-blind separation here gives you a documented, reproducible self-check — not legal certification. And design without relying on color alone (WCAG SC 1.4.1): pair every state with text, icon or pattern.',
    ],
    'de' => [
        'title' => 'Sichere analoge Farbpalette – unterscheidbar bei Farbfehlsichtigkeit',
        'desc'  => 'Erzeugen Sie eine analoge Farbpalette, deren Töne sich auch mit Rot-Grün-Schwäche eindeutig unterscheiden lassen. Kostenlos, mit WCAG- und APCA-Prüfung – berechnet in Ihrem Browser.',
        'h1' => 'Analoge Farben, die man unterscheiden kann',
        'lead' => 'Geben Sie eine Farbe ein und vergleichen Sie die analoge Rohfassung mit einer barrierefreien Fassung: Generieren Sie einen analogen Farbverlauf, bei dem sich jede Nachbartönung auch für Menschen mit Rot-Grün-Schwäche klar voneinander abhebt – jeder Ton zusätzlich geprüft auf WCAG-Textkontrast.',
        'picker' => 'Farbwähler', 'hex' => 'HEX-Code', 'random' => 'Zufällige Farbe',
        'export' => 'Barrierefreie Palette exportieren', 'format' => 'Format',
        'fmt' => ['css' => 'CSS-Variablen', 'tailwind' => 'Tailwind', 'figma' => 'Figma / W3C-Tokens (JSON)', 'dtcg' => 'DTCG (hell + dunkel + semantisch)', 'ase' => 'Adobe swatches (ASE)', 'dark' => 'Dunkles Gegenstück (HEX-Liste)', 'list' => 'Einfache HEX-Liste'],
        'copy' => 'Kopieren',
        'whyH' => 'Worin der Nutzen liegt',
        'whyP' => 'Harmonie, WCAG-Kontrast und Farbfehlsichtigkeits-Simulation sind standardisierte, veröffentlichte Mathematik – mehrere gute Werkzeuge und die Open-Source-Bibliotheken colord/Culori rechnen damit. Ungewöhnlich ist, alle drei Prüfungen <em>für dieselbe Palette</em> in einem <strong>kostenlosen, mehrsprachigen Webtool ohne Anmeldung</strong> zu bekommen, das komplett im Browser läuft. Analogfarben wirken gerade deshalb, weil sie eng beieinander liegen – dieselbe Nähe macht sie kontrastarm und verwechselbar. Dieses Tool löst den Zielkonflikt in OKLCH. (APCA-Lc-Werte sind hier nur Orientierung als Entwurfsmetrik – kein Rechtsmaßstab.)',
        'app' => 'Generator für sichere Analogfarben',
        'faqH' => 'Häufige Fragen',
        'feat' => ['Analog- und Komplementär-Harmonien', 'WCAG-Kontrastprüfung', 'Prüfung auf Unterscheidbarkeit bei Farbfehlsichtigkeit', 'automatische barrierefreie Korrektur', 'Export als CSS/Tailwind/Figma'],
        'faq' => [
            ['Warum sind Analogfarben oft ein Barrierefreiheits-Problem?', 'Analogfarben teilen sich den Farbton und liegen oft auch ähnlich hell: benachbarte Töne sind schwer zu unterscheiden (besonders bei rot-grüner Farbfehlsichtigkeit), und mittelhohe Flächen erfüllen häufig keinen WCAG-Textkontrast. Harmonie allein reicht nicht.'],
            ['Wie verbessert die barrierefreie Fassung das?', 'Sie behält die analogen Farbtöne bei, verteilt die Helligkeit aber gleichmäßig in OKLCH (einem wahrnehmungsgetreuen Farbraum) und passt jeden Ton an den sRGB-Gamut an. So bleiben alle Nachbarpaare bei Deuteranopie, Protanopie und Tritanopie unterscheidbar – mit Tonstufen für hohen und niedrigen Kontrast.'],
            ['Funktioniert das auch im Dunkelmodus?', 'Ja. Für jede Palette erzeugt das Werkzeug automatisch eine passende Dunkelfassung mit gleichbleibender Lesbarkeit.'],
        ],
        'localH' => 'Barrierefreiheitsrecht in der EU',
        'localP' => 'Seit dem 28. Juni 2025 gilt der European Accessibility Act in allen EU-Staaten – in Deutschland umgesetzt durch das Barrierefreiheitsstärkungsgesetz (BFSG). Harmonisierte Norm ist die EN 301 549 (abbildend auf WCAG 2.1 AA). Eine Palette, die hier Kontrast- und Farbfehlsichtigkeitsprüfung besteht, liefert einen dokumentierten, reproduzierbaren Selbstcheck – keine Rechtsauskunft. Gestalten Sie barrierefrei nach WCAG-Erfolgskriterium 1.4.1: vermitteln Sie Informationen nie allein über Farbe – ergänzen Sie Muster, Beschriftungen oder Symbole.',
        'js' => ['naive' => 'Naive Analogfarben (Markenfarbe beliebig)', 'safe' => 'Barrierefreie Analogfarben – Markenfarbe 1:1 erhalten', 'dark' => 'Dunkles Gegenstück (automatisch)', 'ok' => 'BARRIEREFREI', 'no' => 'MIT MÄNGELN', 'good' => 'unterscheidbar', 'bad' => 'CVD-verwechselt', 'issues' => 'Probleme:', 'share' => 'Link kopieren', 'cvd' => 'bei Farbfehlsichtigkeit verwechselt', 'low' => 'Textkontrast zu niedrig'],
    ],
    'es' => [
        'title' => 'Paleta de colores análogos segura para el daltonismo',
        'desc'  => 'Crea una paleta de colores análogos cuyos tonos se distinguen incluso con daltonismo, con comprobación WCAG y APCA. Gratis, sin registro, calculado en tu navegador.',
        'h1' => 'Colores análogos que sí se distinguen',
        'lead' => 'Genera un abanico de colores análogos en el que cada tono vecino se diferencia con claridad, también para personas con daltonismo — y compara al instante con la versión ingenua, con el contraste WCAG de cada muestra.',
        'picker' => 'Selector de color', 'hex' => 'HEX', 'random' => 'Color aleatorio',
        'export' => 'Exportar paleta accesible', 'format' => 'Formato',
        'fmt' => ['css' => 'Variables CSS', 'tailwind' => 'Tailwind', 'figma' => 'Tokens Figma / W3C (JSON)', 'dtcg' => 'DTCG (claro + oscuro + semántico)', 'ase' => 'Adobe swatches (ASE)', 'dark' => 'Par en modo oscuro (lista HEX)', 'list' => 'Lista HEX simple'],
        'copy' => 'Copiar',
        'whyH' => 'Por qué es útil',
        'whyP' => 'La armonía, el contraste WCAG y la simulación de daltonismo son matemática estándar y publicada (varias herramientas y las librerías libres colord/Culori las calculan). Lo poco habitual es obtener las tres comprobaciones <em>sobre la misma paleta</em> en una <strong>web gratuita, multilingüe y sin registro</strong> que calcula todo en tu navegador. Los análogos gustan precisamente por estar cerca, y esa misma cercanía los vuelve poco contrastados y confusos; esta herramienta resuelve la tensión en OKLCH, sin coste. (Los valores APCA Lc se muestran solo como referencia en borrador, nunca como norma legal.)',
        'app' => 'Generador de análogos seguros',
        'faqH' => 'Preguntas frecuentes',
        'feat' => ['armonías análogas y complementarias', 'comprobación de contraste WCAG', 'comprobación de distinguibilidad con daltonismo', 'corrección accesible automática', 'exportación a CSS/Tailwind/Figma'],
        'faq' => [
            ['¿Por qué los colores análogos suelen fallar en accesibilidad?', 'Comparten matiz y suelen tener luminosidades parecidas: los tonos vecinos pueden resultar indistinguibles (sobre todo con daltonismo rojo-verde) y las muestras intermedias fallan el contraste de texto WCAG. La armonía por sí sola no basta.'],
            ['¿Cómo lo corrige la versión accesible?', 'Mantiene los matices análogos y reparte la luminosidad uniformemente en OKLCH (un espacio perceptualmente uniforme), ajustando cada color a la gama: los pares vecinos siguen siendo distinguibles con deuteranopía, protanopía y tritanopía, cubriendo tonos de contraste alto y bajo.'],
            ['¿Funciona también en modo oscuro?', 'Sí. Creamos automáticamente una variante oscura coherente con la misma legibilidad.'],
        ],
        'localH' => 'Accesibilidad en la UE y España',
        'localP' => 'Desde el 28 de junio de 2025 está en vigor el Acta Europea de Accesibilidad; España la transpone con la Ley 11/2023 y el RD 1074/2022, con la UNE-EN 301 549 como norma de referencia (mapea WCAG 2.1 AA). Referencia oficial: OADIS. Una paleta que supera aquí el contraste y la separación para daltonismo aporta un autochequeo documentado y reproducible, no una certificación legal. Y diseña sin depender solo del color (WCAG 1.4.1): acompaña cada estado con texto, icono o patrón para que se entienda aunque no se perciba el color.',
        'js' => ['naive' => 'Análogos ingenuos (color de marca libre)', 'safe' => 'Análogos accesibles — color de marca 1:1 intacto', 'dark' => 'Par en modo oscuro (auto)', 'ok' => 'ACCESIBLE', 'no' => 'A REVISAR', 'good' => 'distinguible', 'bad' => 'confusión CVD', 'issues' => 'Problemas:', 'share' => 'Copiar enlace', 'cvd' => 'confusos con daltonismo', 'low' => 'contraste de texto bajo'],
    ],
    // 料8 FR/PT-BR 成品草稿（key 与 DE/ES 一致）—— PENDING_NATIVE_REVIEW：须母语终审
    'fr' => [
        'title' => 'Palette de couleurs analogues sûre en cas de daltonisme',
        'desc'  => 'Générez une palette de couleurs analogues dont les teintes restent distinguables même avec un daltonisme, avec vérification WCAG et APCA. Gratuit, sans inscription, calculé dans votre navigateur.',
        'h1' => 'Des couleurs analogues qu\'on distingue vraiment',
        'lead' => 'Générez un éventail de couleurs analogues où chaque teinte voisine reste nettement distinguable, y compris pour les personnes daltoniennes — chaque nuance est aussi contrôlée selon le contraste WCAG du texte.',
        'picker' => 'Sélecteur de couleur', 'hex' => 'HEX', 'random' => 'Couleur aléatoire',
        'export' => 'Exporter la palette accessible', 'format' => 'Format',
        'fmt' => ['css' => 'Variables CSS', 'tailwind' => 'Tailwind', 'figma' => 'Jetons Figma / W3C (JSON)', 'dtcg' => 'DTCG (clair + sombre + sémantique)', 'ase' => 'Adobe swatches (ASE)', 'dark' => 'Paire en mode sombre (liste HEX)', 'list' => 'Liste HEX simple'],
        'copy' => 'Copier',
        'whyH' => 'Pourquoi c\'est utile',
        'whyP' => 'L\'harmonie, le contraste WCAG et la simulation du daltonisme sont des mathématiques standard et publiées (plusieurs outils et les bibliothèques libres colord/Culori les calculent). Ce qui est rare, c\'est d\'obtenir les trois contrôles <em>sur la même palette</em> dans un <strong>outil web gratuit, multilingue, sans inscription</strong>, entièrement exécuté dans votre navigateur. Les couleurs analogues plaisent justement parce qu\'elles sont proches — et cette proximité les rend peu contrastées et confusables. Cet outil résout la tension dans l\'espace OKLCH. (Les valeurs APCA Lc ne s\'affichent qu\'en référence, à l\'état d\'ébauche — jamais comme norme légale.)',
        'app' => 'Générateur de palettes analogues sûres',
        'feat' => ['harmonies analogues et complémentaires', 'vérification du contraste WCAG', 'vérification de distinguabilité en cas de daltonisme', 'correction accessible automatique', 'export CSS/Tailwind/Figma'],
        'faqH' => 'Questions fréquentes',
        'faq' => [
            ['Qu\'est-ce qu\'une palette de couleurs analogues ?', 'Une palette analogue associe des couleurs voisines sur le cercle chromatique — par exemple bleu, bleu-vert et vert. Elle est harmonieuse, mais avec une faible saturation les teintes peuvent devenir difficiles à distinguer.'],
            ['Comment savoir si une palette est « sûre » ?', 'Sûre signifie que les couleurs voisines restent séparables après simulation du daltonisme et pour les personnes qui n\'en ont pas, et que le texte atteint le contraste minimal. Nous affichons la différence mesurée (Delta E) et les valeurs de contraste, et la version accessible répartit la luminance dans OKLCH pour les garantir.'],
            ['Cela fonctionne-t-il aussi en mode sombre ?', 'Oui. Nous créons automatiquement une variante sombre cohérente, avec la même lisibilité.'],
        ],
        'localH' => 'Accessibilité en France',
        'localP' => 'Depuis l\'article 47 de la loi n°&nbsp;2005-102 et la transposition de la directive européenne (applicable depuis le 28&nbsp;juin&nbsp;2025), de nombreux services doivent publier une déclaration d\'accessibilité conforme au <strong>RGAA</strong>, fondé sur l\'EN&nbsp;301&nbsp;549 / WCAG 2.1 AA. Une palette qui réussit ici le contraste et la séparation pour le daltonisme constitue une auto-évaluation traçable — pas une certification. Et ne transmettez jamais l\'information par la couleur seule (WCAG 1.4.1) : accompagnez chaque état d\'un texte, d\'une icône ou d\'un motif.',
        'js' => ['naive' => 'Analogues naïfs (couleur de marque libre)', 'safe' => 'Analogues accessibles — couleur de marque conservée 1:1', 'dark' => 'Paire en mode sombre (auto)', 'ok' => 'ACCESSIBLE', 'no' => 'À REVOIR', 'good' => 'distinguables', 'bad' => 'confusion CVD', 'issues' => 'Problèmes :', 'share' => 'Copier le lien', 'cvd' => 'confus en cas de daltonisme', 'low' => 'contraste de texte faible'],
    ],
    'pt' => [
        'title' => 'Paleta de cores análogas segura para daltonismo',
        'desc'  => 'Gere uma paleta de cores análogas cujos tons continuam distinguíveis mesmo para quem tem daltonismo, com verificação WCAG e APCA. Grátis, sem cadastro, calculada no seu navegador.',
        'h1' => 'Cores análogas que se distinguem de verdade',
        'lead' => 'Gere um leque de cores análogas em que cada tom vizinho continua claramente distinguível, inclusive para pessoas com daltonismo — e compare na hora com a versão ingênua, com o contraste WCAG de cada amostra.',
        'picker' => 'Seletor de cor', 'hex' => 'HEX', 'random' => 'Cor aleatória',
        'export' => 'Exportar paleta acessível', 'format' => 'Formato',
        'fmt' => ['css' => 'Variáveis CSS', 'tailwind' => 'Tailwind', 'figma' => 'Tokens Figma / W3C (JSON)', 'dtcg' => 'DTCG (claro + escuro + semântico)', 'ase' => 'Adobe swatches (ASE)', 'dark' => 'Par no modo escuro (lista HEX)', 'list' => 'Lista HEX simples'],
        'copy' => 'Copiar',
        'whyH' => 'Por que isso é útil',
        'whyP' => 'Harmonia, contraste WCAG e simulação de daltonismo são matemática padrão e publicada (várias ferramentas e as bibliotecas livres colord/Culori os calculam). O incomum é obter as três verificações <em>sobre a mesma paleta</em> em uma <strong>ferramenta web grátis, multilíngue e sem cadastro</strong> que roda inteiramente no seu navegador. As cores análogas agradecem justamente por serem próximas — e essa mesma proximidade as torna de baixo contraste e confundíveis. Esta ferramenta resolve a tensão em OKLCH. (Os valores APCA Lc aparecem apenas como referência em rascunho, nunca como norma legal.)',
        'app' => 'Gerador de paletas análogas seguras',
        'feat' => ['harmonias análogas e complementares', 'verificação de contraste WCAG', 'verificação de distinguibilidade para daltonismo', 'correção acessível automática', 'exportação para CSS/Tailwind/Figma'],
        'faqH' => 'Perguntas frequentes',
        'faq' => [
            ['O que é uma paleta de cores análogas?', 'Uma paleta análoga combina cores vizinhas no círculo cromático — por exemplo azul, azul-esverdeado e verde. Ela é harmoniosa, mas, com baixa saturação, os tons podem ficar difíceis de distinguir.'],
            ['Como sei que a paleta é "segura"?', 'Segura significa que as cores vizinhas continuam separáveis depois de simular o daltonismo e para quem não o tem. Mostramos a diferença medida (Delta E) e os valores de contraste; a versão acessível reorganiza a luminância em OKLCH para garantir os dois.'],
            ['Funciona também no modo escuro?', 'Sim. Criamos automaticamente uma variante escura coerente, com a mesma legibilidade.'],
        ],
        'localH' => 'Acessibilidade no Brasil',
        'localP' => 'No Brasil, a LBI (Lei nº&nbsp;13.146/2015) e o e-MAG (Modelo de Acessibilidade em Governo Eletrônico, CC&nbsp;BY-SA&nbsp;3.0 — citado com atribuição) orientam a acessibilidade digital; sites privados costumam publicar uma <em>Política de Acessibilidade</em>, não a declaração europeia. Uma paleta que passa aqui no contraste e na separação para daltonismo é uma autoavaliação documentada e reproduzível, não certificação. E nunca transmita informação apenas pela cor (WCAG 1.4.1): acompanhe cada estado com texto, ícone ou padrão.',
        'js' => ['naive' => 'Análogas ingênuas (cor de marca livre)', 'safe' => 'Análogas acessíveis — cor de marca 1:1 preservada', 'dark' => 'Par no modo escuro (auto)', 'ok' => 'ACESSÍVEL', 'no' => 'A REVISAR', 'good' => 'distinguível', 'bad' => 'confusão CVD', 'issues' => 'Problemas:', 'share' => 'Copiar link', 'cvd' => 'confusos com daltonismo', 'low' => 'contraste de texto baixo'],
    ],
    // 料9 JA/ZH 成品草稿——PENDING_NATIVE_REVIEW：母语终审
    'jp' => [
        'title' => '色覚多様性に配慮した類似配色メーカー',
        'desc'  => '隣り合う色相のグラデーションを、色覚特性のある人にも区別できるか確認しながら無料で作成。WCAG・APCA対応、登録不要、ブラウザ内で完結。',
        'h1' => 'たしかに区別できる、類似配色を。',
        'lead' => '色相環で隣り合う色のグラデーションを、色覚特性のある方にも見分けられるか確かめながら作れます。各カラーはコントラスト（WCAG）も同時にチェックします。',
        'picker' => 'カラーピッカー', 'hex' => 'HEX', 'random' => 'ランダムな色',
        'export' => 'アクセシブルなパレットを書き出す', 'format' => '形式',
        'fmt' => ['css' => 'CSS 変数', 'tailwind' => 'Tailwind', 'figma' => 'Figma / W3C トークン（JSON）', 'dtcg' => 'DTCG（ライト＋ダーク＋セマンティック）', 'ase' => 'Adobe swatches (ASE)', 'dark' => 'ダークモード用ペア（HEX）', 'list' => 'HEX のみリスト'],
        'copy' => 'コピー',
        'whyH' => 'なぜ役に立つか',
        'whyP' => '調和・WCAGコントラスト・色覚シミュレーションはいずれも公開された標準的な計算で、colord / Culori など OSS ライブラリでも扱えます。珍しさは、その3つを<em>同じパレットに対して</em>、無料・多言語・登録なし・ブラウザ内だけでまとめて提供することです。類似色は「近い」からこそ美しく、同時にコントラストが低く混同しやすい。このジレンマを OKLCH で解きます（APCA Lc は草案指標の参考表示であり、法定基準ではありません）。',
        'app' => '色覚多様性に配慮した類似配色ジェネレーター',
        'feat' => ['類似・補色のハーモニー', 'WCAG コントラスト確認', '色覚多様性での識別性チェック', 'アクセシブル版の自動生成', 'CSS / Tailwind / Figma 書き出し'],
        'faqH' => 'よくある質問',
        'faq' => [
            ['類似配色とは何ですか？', '色相環で隣り合う色（青・青緑・緑など）を並べた配色です。まとまりが出る反面、彩度が低いと区別しにくくなります。'],
            ['「安全な」配色の目安は？', '隣接する色が、色覚シミュレーション後も、一般的な色覚でも、はっきり分かれることです。色差（Delta E）とコントラスト比で示し、アクセシブル版では OKLCH で明度を再配置して両立します。'],
            ['ダークモードにも対応しますか？', 'します。同じ視認性を保ったダーク版を自動生成します。'],
        ],
        'localH' => '日本の文脈（CUD・JIS）',
        'localP' => '日本では「カラーユニバーサルデザイン（CUD）」の推奨配色セットの活用が進んでいます。色の違いだけで情報を伝えないこと（WCAG 1.4.1「色の用途」）が基本で、文字・アイコン・模様との併用を推奨します。JIS X 8341-3:2016 / WCAG 2.1 AA に基づく自主的な確認手段としてご活用ください（認証ではありません）。',
        'js' => ['naive' => '素朴な類似配色（ブランド色は自由）', 'safe' => 'アクセシブルな類似配色 — ブランド色は 1:1 固定', 'dark' => 'ダークモード用ペア（自動）', 'ok' => 'アクセシブル', 'no' => '要調整', 'good' => '識別可', 'bad' => '色覚で混同', 'issues' => '問題点:', 'share' => '共有リンクをコピー', 'cvd' => '色覚特性で混同', 'low' => '文字コントラスト不足'],
    ],
    'cn' => [
        'title' => '兼顾色觉障碍的类似色配色生成器',
        'desc'  => '生成相邻色相的类似色，并即时检查每种相邻色在色觉障碍下是否仍可区分；免费、免注册，支持 WCAG / APCA，浏览器内完成。',
        'h1' => '彼此分得清的类似色',
        'lead' => '生成相邻色相的配色，并即时检查每种相邻色在色觉障碍下是否仍可区分——每个色块同时附 WCAG 文字对比度判定。',
        'picker' => '颜色选择器', 'hex' => 'HEX', 'random' => '随机颜色',
        'export' => '导出无障碍配色', 'format' => '格式',
        'fmt' => ['css' => 'CSS 变量', 'tailwind' => 'Tailwind', 'figma' => 'Figma / W3C 令牌（JSON）', 'dtcg' => 'DTCG（浅色+深色+语义）', 'ase' => 'Adobe 色票（ASE）', 'dark' => '深色模式配对（HEX 列表）', 'list' => '纯 HEX 列表'],
        'copy' => '复制',
        'whyH' => '为什么有用',
        'whyP' => '和谐、WCAG 对比度与色觉模拟都是公开的标准算法（colord / Culori 等开源库即可计算）。少见的是把三者放在<em>同一组配色</em>上，在一个免费、免注册、多语言的浏览器工具里一次给出。类似色正因彼此接近而好看，也正是这种接近让它们低对比、易混淆——本站在 OKLCH 中化解这一矛盾（APCA Lc 仅为草案指标参考，非法定依据）。',
        'app' => '安全类似色生成器',
        'feat' => ['类似色与互补色和声', 'WCAG 对比度检测', '色觉可辨性检测', '无障碍版本自动生成', 'CSS / Tailwind / Figma 导出'],
        'faqH' => '常见问题',
        'faq' => [
            ['什么是类似色？', '在色相环上彼此相邻的颜色（如蓝、蓝绿、绿）。整体协调，但饱和度偏低时容易难以区分。'],
            ['怎样才算“安全”？', '相邻色在色觉模拟后、以及在普通色觉下仍能明确区分。我们给出实测色差（Delta E）与对比度数值；无障碍版本会在 OKLCH 中重排亮度以保证两者兼得。'],
            ['支持深色模式吗？', '支持。会自动生成保持同等可读性的深色版本。'],
        ],
        'localH' => '中国法规语境',
        'localP' => '《无障碍环境建设法》自 2023-09-01 施行，GB/T 37668-2019 与 WCAG 2.1 AA 对齐。建议采用“色彩通用设计（CUD）”思路：不要仅用颜色传达信息（WCAG 1.4.1），请配合文字、图标或纹理加以区分。本页结果可作为自行评估的可追溯记录，不构成认证或法律意见。',
        'js' => ['naive' => '朴素类似色（品牌色不限）', 'safe' => '无障碍类似色——品牌色 1:1 保留', 'dark' => '深色模式配对（自动）', 'ok' => '无障碍', 'no' => '需调整', 'good' => '可区分', 'bad' => '色觉混淆', 'issues' => '问题：', 'share' => '复制分享链接', 'cvd' => '色觉障碍下混淆', 'low' => '文字对比度不足'],
    ],
    // 料9 繁簡對照（人工規範詞形）——PENDING_NATIVE_REVIEW
    'tw' => [
        'title' => '兼顧色覺障礙的類似色配色生成器',
        'desc'  => '產生相鄰色相的類似色，並即時檢查每種相鄰色在色覺障礙下是否仍可區分；免費、免註冊，支援 WCAG / APCA，在瀏覽器內完成。',
        'h1' => '彼此分得清的類似色',
        'lead' => '輸入或選擇一個顏色，比較素樸類似色與無障礙版本：每個色塊同時檢測 WCAG 文字對比與色覺可辨性，讓「好看」與「好用」不再互相拉扯。',
        'picker' => '顏色選擇器', 'hex' => 'HEX', 'random' => '隨機顏色',
        'export' => '匯出無障礙配色', 'format' => '格式',
        'fmt' => ['css' => 'CSS 變數', 'tailwind' => 'Tailwind', 'figma' => 'Figma / W3C 令牌（JSON）', 'dtcg' => 'DTCG（淺色+深色+語意）', 'ase' => 'Adobe 色票（ASE）', 'dark' => '深色模式配對（HEX 清單）', 'list' => '純 HEX 清單'],
        'copy' => '複製',
        'whyH' => '為什麼有用',
        'whyP' => '和諧、WCAG 對比與色覺模擬都是公開的標準演算（colord / Culori 等開源函式庫即可計算）。少見的是把三項檢查放在<em>同一組配色</em>上，於一個免費、免註冊、多語言的瀏覽器工具中一次給出。類似色正因彼此接近而好看，也正是這種接近讓它低對比、易混淆——本站在 OKLCH 中化解這個矛盾（APCA Lc 僅為草案指標參考，非法定依據）。',
        'app' => '安全類似色生成器',
        'feat' => ['類似色與互補色和聲', 'WCAG 對比檢測', '色覺可辨檢測', '無障礙版本自動產生', 'CSS / Tailwind / Figma 匯出'],
        'faqH' => '常見問題',
        'faq' => [
            ['為什麼類似色常常不符合無障礙要求？', '類似色共享色相、亮度也接近：相鄰色可能難以區分（紅綠色覺障礙尤其明顯），中間色調常不符合 WCAG 文字對比。只有和諧是不夠的。'],
            ['無障礙版本如何改善？', '保留類似色相，但在 OKLCH（感知均勻空間）中均勻分布亮度並做色域調整，使每對相鄰色在色弱（綠／紅／藍）模擬下仍可辨識，同時涵蓋高、低對比色調。'],
            ['支援深色模式嗎？', '支援。會自動產生維持同等可讀性的深色配對版本。'],
        ],
        'localH' => '無障礙規範脈絡（繁體中文）',
        'localP' => 'WCAG 2.1 AA 經 EN 301 549 成為歐盟法規依據；台灣由 W3C 台灣社群推廣《無障礙網頁 Developing》指引採相同層級。建議採用『通用設計』思路：不要僅以顏色傳遞資訊（WCAG 1.4.1），請搭配文字、圖示或紋路。本頁結果可作為自行評估的可追溯紀錄，不構成認證或法律意見。',
        'js' => ['naive' => '素樸類似色（品牌色不拘）', 'safe' => '無障礙類似色——品牌色 1:1 保留', 'dark' => '深色模式配對（自動）', 'ok' => '無障礙', 'no' => '需調整', 'good' => '可區分', 'bad' => '色覺混淆', 'issues' => '問題：', 'share' => '複製分享連結', 'cvd' => '色覺障礙下混淆', 'low' => '文字對比度不足'],
    ],
    'ru' => [
        'title' => 'Контрастно-безопасные и различимые аналоговые цвета',
        'desc'  => 'Генерируйте аналоговые палитры, которые не только гармоничны, но и доступны по WCAG и различимы при цветовой слепоте. Смотрите рискованные пары и получайте доступную версию — бесплатно, без регистрации, всё считается в браузере.',
        'h1' => 'Безопасные аналоговые цвета',
        'lead' => 'Введите цвет. Получите <strong>наивную</strong> аналоговую гамму и <strong>доступную</strong> — каждый образец проверяется на контраст WCAG и различимость при цветовой слепоте, чтобы «красиво» и «пользоваться удобно» больше не спорили.',
        'picker' => 'Выбор цвета', 'hex' => 'Hex', 'random' => 'Случайно',
        'export' => 'Экспорт доступной палитры', 'format' => 'Формат',
        'fmt' => ['css' => 'Переменные CSS', 'tailwind' => 'Tailwind', 'figma' => 'Токены Figma / W3C (JSON)', 'dtcg' => 'DTCG (светлая+тёмная+семантика)', 'ase' => 'Каталог образцов Adobe (ASE)', 'dark' => 'Пара для тёмной темы (список hex)', 'list' => 'Простой список hex'],
        'copy' => 'Копировать',
        'whyH' => 'Чем это полезно',
        'whyP' => 'Гармония, контраст WCAG и симуляция цветового восприятия — стандартные опубликованные расчёты (их делают библиотеки colord/Culori). Редкость — все три проверки <em>для одной палитры</em> в одном <strong>бесплатном многоязычном веб-инструменте без регистрации</strong>, работающем целиком в браузере. Аналоговые цвета красивы именно потому, что близки, — и потому же низкоконтрастны и легко путаются; этот конфликт решается в OKLCH и бесплатно. (Значения APCA Lc показаны только как справочные для черновой метрики — не юридический стандарт.)',
        'app' => 'Генератор безопасных аналоговых цветов',
        'faqH' => 'Частые вопросы',
        'feat' => ['Гармонии: аналоговые и дополненные', 'Проверка контраста WCAG', 'Проверка различимости при цветовой слепоте', 'Автоисправление до доступности', 'Экспорт CSS/Tailwind/Figma'],
        'faq' => [
            ['Почему аналоговые цвета часто недоступны?', 'Аналоговые цвета делят один тон и близкую светлоту, поэтому соседние оттенки трудно различить (особенно при красно-зелёной слепоте), а средние тона часто не проходят контраст WCAG для текста. Одной гармонии мало.'],
            ['Как исправляет доступная версия?', 'Она сохраняет те же аналоговые тона, но равномерно распределяет светлоту в OKLCH (перцептивно равномерном пространстве) и подгоняет каждый цвет в гамму, так что любая пара соседних оттенков остаётся различимой при дейтеранопии, протанопии и тританопии и при этом покрывает и высокие, и низкие контрастные тона.'],
            ['Работает ли в тёмной теме?', 'Да. Каждая палитра автоматически получает тёмный вариант с той же читаемостью.'],
        ],
        'localH' => 'Европейское законодательство о доступности',
        'localP' => 'С 28 июня 2025 года Европейский акт о доступности действует во всех государствах-членах (Германия: BFSG; Испания: Ley 11/2023 с RD 1074/2022). Гармонизированный эталон — EN 301 549, соответствующий WCAG 2.1 AA. Палитра, проходящая здесь контраст и разделение по цветовосприятию, даёт задокументированную воспроизводимую самопроверку — но не юридическую сертификацию. И проектируйте, не полагаясь только на цвет (WCAG SC 1.4.1): сопровождайте каждое состояние текстом, иконкой или узором.',
        'js' => ['naive' => 'Наивная аналоговая гамма (без привязки к бренду)', 'safe' => 'Доступная аналоговая гамма — цвет бренда 1:1', 'dark' => 'Пара для тёмной темы (авто)', 'ok' => 'ДОСТУПНО', 'no' => 'НУЖНА ПРАВКА', 'good' => 'различимы', 'bad' => 'путаются при ЦС', 'issues' => 'Проблемы:', 'share' => 'Копировать ссылку', 'cvd' => 'путаются при цветовой слепоте', 'low' => 'низкий контраст текста'],
    ],
    'it' => [
        'title' => 'Colori analoghi sicuri: contrasto e daltonismo',
        'desc'  => 'Genera palette analoghe non solo armoniose ma anche accessibili secondo WCAG e distinguibili con daltonismo. Vedi le coppie a rischio e ottieni una versione accessibile — gratis, senza registrazione, calcolata nel browser.',
        'h1' => 'Colori analoghi sicuri',
        'lead' => 'Inserisci un colore. Ottieni la schematica analogia <strong>ingenua</strong> e una <strong>accessibile</strong> — ogni campione è verificato per contrasto WCAG e distinguibilità daltonica, così «bello» e «usabile» non litigano più.',
        'picker' => 'Selettore colore', 'hex' => 'Hex', 'random' => 'Casuale',
        'export' => 'Esporta palette accessibile', 'format' => 'Formato',
        'fmt' => ['css' => 'Variabili CSS', 'tailwind' => 'Tailwind', 'figma' => 'Token Figma / W3C (JSON)', 'dtcg' => 'DTCG (chiaro+scuro+semantico)', 'ase' => 'Campioni Adobe (ASE)', 'dark' => 'Coppia dark mode (lista hex)', 'list' => 'Lista hex semplice'],
        'copy' => 'Copia',
        'whyH' => 'Perché è utile',
        'whyP' => 'Armonia, contrasto WCAG e simulazione daltonica sono matematica standard e pubblicata (la calcolano librerie open source come colord/Culori). Ciò che è raro è ottenere tutti e tre i controlli <em>sulla stessa palette</em> in un <strong>tool web gratuito, multilingue, senza registrazione</strong> che funziona interamente nel browser. I colori analoghi sono belli proprio perché vicini, ed è la stessa vicinanza a renderli a basso contrasto e confondibili; qui la tensione si risolve in OKLCH, a costo zero. (I valori APCA Lc sono riferimenti di metrica in bozza — mai uno standard legale.)',
        'app' => 'Generatore di colori analoghi sicuri',
        'faqH' => 'Domande frequenti',
        'feat' => ['Armonie analoghe + complementari', 'Controlli di contrasto WCAG', 'Controlli di distinguibilità daltonica', 'Correzione automatica accessibile', 'Esportazione CSS/Tailwind/Figma'],
        'faq' => [
            ['Perché i colori analoghi spesso non sono accessibili?', 'I colori analoghi condividono la tonalità e di solito hanno luminosità simile, quindi le coppie adiacenti possono essere difficili da distinguere (soprattutto dal red-green) e i toni intermedi falliscono spesso il contrasto WCAG per il testo. L’armonia da sola non basta.'],
            ['Come corregge la versione accessibile?', 'Mantiene le stesse tonalità analoghe ma distribuisce uniformemente la luminosità in OKLCH (spazio percettivamente uniforme) e adatta ogni colore alla gamma, così ogni coppia adiacente resta distinguibile con deuteranopia, protanopia e tritanopia, coprendo toni ad alto e basso contrasto.'],
            ['Funziona anche in dark mode?', 'Sì. Ogni palette riceve automaticamente una variante scura con la stessa leggibilità.'],
        ],
        'localH' => 'Legge europea sull’accessibilità',
        'localP' => 'Dal 28 giugno 2025 il European Accessibility Act è in vigore in tutti gli Stati membri (Germania: BFSG; Spagna: Ley 11/2023 con RD 1074/2022). Il riferimento armonizzato è EN 301 549, che richiama WCAG 2.1 AA. Una palette che supera qui contrasto e separazione daltonica ti dà un autocontrollo documentato e riproducibile — non una certificazione legale. E progetta senza affidarti solo al colore (WCAG SC 1.4.1): abbina ogni stato a testo, icona o motivo.',
        'js' => ['naive' => 'Analoghi ingenui (brand-agnostic)', 'safe' => 'Analoghi accessibili — colore brand 1:1 bloccato', 'dark' => 'Coppia dark mode (auto)', 'ok' => 'ACCESSIBILE', 'no' => 'DA CORREGGERE', 'good' => 'distinguibili', 'bad' => 'confusione daltonica', 'issues' => 'Problemi:', 'share' => 'Copia link di condivisione', 'cvd' => 'confondibili con daltonismo', 'low' => 'contrasto testo basso'],
    ],
    'kr' => [
        'title' => '명암비·색각 안전 유사 색 팔레트',
        'desc'  => '조화롭기만 한 것이 아니라 WCAG 접근성까지 충족하고 색각 이상에서도 구분되는 유사 색 팔레트를 만드세요. 위험한 색 쌍을 확인하고 접근 가능한 버전을 받으세요 — 무료, 가입 없음, 브라우저에서 계산.',
        'h1' => '구분되는 유사 색',
        'lead' => '색을 입력하면 <strong>일반적인</strong> 유사 색 구성과 <strong>접근 가능한</strong> 구성을 나란히 보여 줍니다 — 모든 색이 WCAG 텍스트 대비와 색각 구별성을 함께 검사하므로 «예쁨»과 «쓰임새»가 더 이상 다투지 않습니다.',
        'picker' => '색 고르기', 'hex' => 'HEX', 'random' => '무작위',
        'export' => '접근 색 팔레트 내보내기', 'format' => '형식',
        'fmt' => ['css' => 'CSS 변수', 'tailwind' => 'Tailwind', 'figma' => 'Figma / W3C 토큰(JSON)', 'dtcg' => 'DTCG(밝음+어두움+의미)', 'ase' => 'Adobe 색 견본(ASE)', 'dark' => '다크 모드 짝(HEX 목록)', 'list' => '그냥 HEX 목록'],
        'copy' => '복사',
        'whyH' => '왜 도움이 되나요',
        'whyP' => '조화, WCAG 대비, 색각 모의는 모두 공개된 표준 수학입니다(colord/Culori 같은 오픈소스 라이브러리가 계산). 드문 것은 같은 팔레트 세 검사를 한꺼번에 무료·다국어·가입 없는 브라우저 도구로 한다는 점입니다. 유사 색은 가까우니까 예쁘고, 바로 그 가까움 때문에 대비가 낮고 헷갈리기도 쉽습니다 — 이 긴장을 OKLCH에서 풀어 냅니다 (APCA Lc 값은 초안 지표 참고용일 뿐 법적 기준이 아닙니다).',
        'app' => '안전 유사 색 생성기',
        'faqH' => '자주 묻는 질문',
        'feat' => ['유사·보색 조화', 'WCAG 대비 검사', '색각 구별성 검사', '접근 가능한 버전 자동 생성', 'CSS/Tailwind/Figma 내보내기'],
        'faq' => [
            ['유사 색은 왜 접근성이 낮은 경우가 많은가요?', '유사 색은 색상을 공유하고 명도도 가까워 인접 색이 구분하기 어려운 일이 많습니다(특히 적록 색각 이상). 중간 톤은 WCAG 텍스트 대비를 떨어뜨리기 일쑤입니다. 조화만으로는 부족합니다.'],
            ['접근 가능한 버전은 어떻게 고나요?', '같은 유사 색상계를 유지하되 지각적으로 균일한 OKLCH 공간에서 명도를 고르게 퍼뜨리고 각 색을 색역에 맞게 조정합니다. 그래서 녹색약시·적색약시·청색약시 모의에서 인접 짝이 모두 구분되고, 높은 대비와 낮은 대비 톤을 함께 덮습니다.'],
            ['다크 모드에서도 되나요?', '됩니다. 모든 팔레트는 같은 가독성을 유지하는 다크 변형이 자동으로 생깁니다.'],
        ],
        'localH' => '유럽 접근성 법규',
        'localP' => '2025년 6월 28일부터 유럽 접근성 법(EAA)이 모든 회원국에 시행 중입니다(독일 BFSG, 스페인 Ley 11/2023 및 RD 1074/2022). 조화 기준은 EN 301 549이며 WCAG 2.1 AA에 대응합니다. 이 페이지에서 대비와 색각 분리를 통과한 팔레트는 문서화된 재현 가능한 자가 점검이 됩니다 — 법적 인증은 아닙니다. 그리고 색에만 의존하지 마세요(WCAG SC 1.4.1): 모든 상태를 텍스트·아이콘·무늬와 짝지으세요.',
        'js' => ['naive' => '일반 유사 색(브랜드 무관)', 'safe' => '접근 가능한 유사 색 — 브랜드 색 1:1 유지', 'dark' => '다크 모드 짝(자동)', 'ok' => '접근 가능', 'no' => '수정 필요', 'good' => '구분됨', 'bad' => '색각 혼동', 'issues' => '문제:', 'share' => '공유 링크 복사', 'cvd' => '색각 이상에서 혼동', 'low' => '텍스트 대비 낮음'],
    ],
    'id' => [
        'title' => 'Warna Analog Aman: Kontras & Buta Warna',
        'desc'  => 'Hasilkan palet analog yang bukan hanya harmonis tetapi juga aksesibel menurut WCAG dan tetap terbedakan bagi buta warna. Lihat pasangan berisiko dan dapatkan versi aksesibelnya — gratis, tanpa daftar, dihitung di peramban Anda.',
        'h1' => 'Warna Analog yang Aman',
        'lead' => 'Masukkan sebuah warna. Dapatkan skema analog <strong>polos</strong> dan versi <strong>aksesibel</strong> — setiap contoh diuji kontras teks WCAG dan keterbedaan buta warna, sehingga «indah» dan «layak pakai» tidak lagi bertentangan.',
        'picker' => 'Pemilih warna', 'hex' => 'Hex', 'random' => 'Acak',
        'export' => 'Ekspor palet aksesibel', 'format' => 'Format',
        'fmt' => ['css' => 'Variabel CSS', 'tailwind' => 'Tailwind', 'figma' => 'Token Figma / W3C (JSON)', 'dtcg' => 'DTCG (terang+gelap+semantik)', 'ase' => 'Conto Adobe (ASE)', 'dark' => 'Pasangan mode gelap (daftar hex)', 'list' => 'Daftar hex biasa'],
        'copy' => 'Salin',
        'whyH' => 'Mengapa ini berguna',
        'whyP' => 'Harmoni, kontras WCAG, dan simulasi buta warna adalah matematika standar yang terdokumentasi publik (pustaka sumber terbuka seperti colord/Culori menghitungnya). Yang jarang didapat ialah ketiga uji itu <em>untuk palet yang sama</em> dalam satu <strong>alat web gratis, multibahasa, tanpa pendaftaran</strong> yang bekerja sepenuhnya di peramban. Warna analog indah justru karena berdekatan — dan kedekatan itulah yang membuatnya berkontras rendah dan mudah tertukar; ketegangan ini diselesaikan di OKLCH, tanpa biaya. (Angka APCA Lc ditampilkan semata sebagai referensi metrik draf — bukan standar hukum.)',
        'app' => 'Penghasil Warna Analog Aman',
        'faqH' => 'Tanya jawab',
        'feat' => ['Harmoni analog + komplementer', 'Pemeriksaan kontras WCAG', 'Pemeriksaan keterbedaan buta warna', 'Perbaikan otomatis ke versi aksesibel', 'Ekspor CSS/Tailwind/Figma'],
        'faq' => [
            ['Mengapa warna analog sering tidak aksesibel?', 'Warna analog berbagi rona dan biasanya mirip dalam keterangan, sehingga pasangan yang berdekatan sulit dibedakan (terutama pada buta warna merah-hijau) dan nada tengah sering gagal uji kontras teks WCAG. Harmoni saja tidak cukup.'],
            ['Bagaimana versi aksesibel memperbaikinya?', 'Ia mempertahankan rona analog yang sama tetapi meratakan sebaran keterangan di OKLCH (ruang yang seragam secara perseptual) dan menyesuaikan gamut tiap warna, sehingga setiap pasangan berdekatan tetap terbedakan pada deuteranopia, protanopia, dan tritanopia, sekaligus menjangkau nada berkontras tinggi dan rendah.'],
            ['Apakah berlaku untuk mode gelap?', 'Ya. Setiap palet otomatis memperoleh varian gelap dengan keterbacaan yang setara.'],
        ],
        'localH' => 'Undang-undang aksesibilitas Eropa',
        'localP' => 'Sejak 28 Juni 2025 European Accessibility Act berlaku di semua negara anggota (Jerman: BFSG; Spanyol: Ley 11/2023 dengan RD 1074/2022). Rujukan terharmonisasinya EN 301 549 yang memetakan WCAG 2.1 AA. Palet yang lulus uji kontras dan pemisahan buta warna di sini memberi Anda pemeriksaan mandiri yang terdokumentasi dan dapat direproduksi — bukan sertifikasi hukum. Dan rancanglah tanpa bergantung pada warna saja (WCAG SC 1.4.1): pasangkan setiap keadaan dengan teks, ikon, atau pola.',
        'js' => ['naive' => 'Analog polos (bebas merek)', 'safe' => 'Analog aksesibel — warna merek dikunci 1:1', 'dark' => 'Pasangan mode gelap (otomatis)', 'ok' => 'AKSESBEL', 'no' => 'PERLU DIPERBAIKI', 'good' => 'terbedakan', 'bad' => 'tertukar buta warna', 'issues' => 'Masalah:', 'share' => 'Salin tautan berbagi', 'cvd' => 'tertukar bagi buta warna', 'low' => 'kontras teks rendah'],
    ],
];

function sald(array $d): string
{
    return '<script type="application/ld+json">' . json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}

function renderSafeAnalogous(string $lang = 'en', string $origin = ''): string
{
    if (!isset(SAFE_I18N[$lang])) { $lang = 'en'; }
    $L = localizeTypography(SAFE_I18N[$lang], $lang);
    $origin = $origin !== '' ? rtrim($origin, '/') : SITE_ORIGIN;
    $path = $lang === 'en' ? '/safe-analogous/' : '/' . $lang . '/safe-analogous/';
    $url = $origin . $path;

    $hreflang = '';
    foreach (array_intersect(BAKE_KEEP, array_keys(SAFE_I18N)) as $al) {
        $ap = $al === 'en' ? '/safe-analogous/' : '/' . $al . '/safe-analogous/';
        $hreflang .= '<link rel="alternate" hreflang="' . h(hrefAttr($al)) . '" href="' . h($origin . $ap) . '">' . "\n";
    }
    $hreflang .= '<link rel="alternate" hreflang="x-default" href="' . h($origin . '/safe-analogous/') . '">';

    $webapp = sald(['@context' => 'https://schema.org', '@type' => 'WebApplication', 'name' => $L['app'], 'url' => $url,
        'inLanguage' => $lang, 'applicationCategory' => 'DesignApplication', 'operatingSystem' => 'Any',
        'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'], 'description' => $L['desc'],
        'featureList' => $L['feat']]);
    $faqArr = [];
    foreach ($L['faq'] as $f) { $faqArr[] = ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]]; }
    $faq = sald(['@context' => 'https://schema.org', '@type' => 'FAQPage','dateModified' => SCHEMA_BUILD_DATE,  'mainEntity' => $faqArr]);

    $fmtOpts = '';
    foreach (['css','tailwind','figma','dtcg','ase','dark','list'] as $fk) {
        $fmtOpts .= '<option value="' . $fk . '">' . h($L['fmt'][$fk]) . '</option>';
    }

    $body = "\n<style>
.sa-input{display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-bottom:12px}
.sa-input input[type=text]{font-family:ui-monospace,monospace;text-transform:uppercase;width:110px;padding:8px}
.sa-input input[type=color]{width:56px;height:40px;border:0;padding:0;background:none;cursor:pointer}
.sa-row{display:flex;gap:6px;flex-wrap:wrap;margin:6px 0}
.sa-sw{min-width:104px;height:78px;border-radius:10px;padding:8px;color:#fff;font:11px ui-monospace,monospace;text-shadow:0 1px 2px #0007;border:1px solid rgba(0,0,0,.15);display:flex;flex-direction:column;justify-content:space-between}
.sa-sw .r{font-size:10px;padding:1px 5px;border-radius:4px;align-self:flex-start}
.sa-sw .r.good{background:#d3f5dc;color:#14682f}.sa-sw .r.bad{background:#ffd7d7;color:#a00}
.sa-h{margin:22px 0 4px;display:flex;align-items:center;gap:10px}
.sa-verdict{font-size:.8rem;padding:2px 8px;border-radius:20px}
.sa-verdict.ok{background:#d3f5dc;color:#14682f}.sa-verdict.no{background:#ffd7d7;color:#a00}
.sa-issues{font-size:.85rem;color:#a04b00;margin:2px 0 10px}
</style>\n<main id=\"main\" class=\"wrap\">\n" . share_noscript($lang)
        . '<h1>' . h($L['h1']) . '</h1>' . "\n"
        . '<p class="lead">' . $L['lead'] . '</p>' . "\n"
        . '<div class="sa-input"><input type="color" id="sa-pick" value="#3a86ff" aria-label="' . h($L['picker']) . '">'
        . '<input type="text" id="sa-hex" value="#3A86FF" maxlength="7" spellcheck="false" aria-label="' . h($L['hex']) . '">'
        . '<button class="btn" id="sa-rand" type="button">' . h($L['random']) . '</button></div>' . "\n"
        . '<div id="sa-out"></div>' . "\n"
        . '<h2>' . h($L['export']) . '</h2>' . "\n"
        . '<div class="sa-input"><label>' . h($L['format']) . ' <select id="sa-fmt">' . $fmtOpts . '</select></label>'
        . '<button class="btn" id="sa-copy" type="button">' . h($L['copy']) . '</button>'
        . '<button class="btn" id="sa-save" type="button" data-keep>Save palette</button>'
        . '<button class="btn" id="sa-share" type="button">' . h($L['js']['share']) . '</button></div>' . "\n"
        . '<textarea id="sa-code" rows="6" style="width:100%;font-family:ui-monospace,monospace;font-size:.82rem" readonly></textarea>' . "\n"
        . '<h2>' . h($L['whyH']) . '</h2>' . "\n"
        . '<p>' . $L['whyP'] . '</p>'
        . '<h2>' . h($L['localH']) . '</h2>' . "\n"
        . '<p>' . h($L['localP']) . '</p>'
        . '<h2>' . h($L['faqH']) . '</h2><div class="sa-faq">'
        . implode('', array_map(static fn($f) => '<h3>' . h($f[0]) . '</h3><p>' . h($f[1]) . '</p>', $L['faq']))
        . '</div>'
        . "\n<script src=\"/assets/colorvision.js?v=" . ASSET_VERSION . "\"></script>"
        . "\n<script src=\"/assets/sa11y.js?v=" . ASSET_VERSION . "\"></script>"
        . "\n<script>\nvar SA_L=" . json_encode($L['js'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ";\n(function(){\n"
        . "var S=function(i){return document.getElementById(i);};var SAFE=[];var DARK=[];\n"
        . "function esc(s){return (s+'').replace(/[&<>\"]/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','\"':'&quot;'}[c];});}\n"
        . "function sw(hex,tx,cd){var tc=Sa11y.textOn(hex);return '<span class=\"sa-sw\" style=\"background:'+hex+'\"><span>'+esc(hex)+'</span><span class=\"r '+(cd?'good':'bad')+'\">'+(cd?SA_L.good:SA_L.bad)+'</span><span class=\"r '+(tc.aa?'good':'bad')+'\">'+tc.ratio+':1 '+tc.best+'</span></span>';}\n"
        . "function group(title,pal,ev,accent){var adjOk=ev.adjacent.every(function(a){return a.distinguishable;});\n"
        . " var iss=ev.issues.length? '<div class=\"sa-issues\">'+SA_L.issues+' '+ev.issues.map(function(x){return x.type==='cvd'?SA_L.cvd+' '+x.pair.join('/')+' (ΔE '+x.minDE+')':SA_L.low+' '+x.hex+' ('+x.ratio+':1)';}).join(' · ')+'</div>':'';\n"
        . " var body='';for(var i=0;i<pal.length;i++){var cd=(i===0)||(ev.adjacent[i-1]&&ev.adjacent[i-1].distinguishable);body+=sw(pal[i],null,cd);}\n"
        . " return '<div class=\"sa-h\"><strong>'+title+'</strong><span class=\"sa-verdict '+(ev.safe?'ok':'no')+'\">'+(ev.safe?SA_L.ok:SA_L.no)+'</span></div><div class=\"sa-row\">'+body+'</div>'+iss;}\n"
        . "function draw(hex){var naive=Sa11y.analogous(hex),safe=Sa11y.safeAnalogous(hex,{lock:true});SAFE=safe;DARK=Sa11y.darkPair(safe);\n"
        . " S('sa-out').innerHTML=group(SA_L.naive,naive,Sa11y.evaluate(naive))+group(SA_L.safe,safe,Sa11y.evaluate(safe))+'<div class=\"sa-h\"><strong>'+SA_L.dark+'</strong></div><div class=\"sa-row\">'+DARK.map(function(h){return sw(h,null,true);}).join('')+'</div>';updateExport();}\n"
        . "function updateExport(){var all=SAFE,f=S('sa-fmt').value,o='';\n"
        . " if(f==='css')o=':root{\\n'+all.map(function(h,i){return '  --analogous-'+(i+1)+': '+h+';';}).join('\\n')+'\\n}';\n"
         . " else if(f==='tailwind')o='module.exports = {\\n  theme: { extend: {\\n    colors: {\\n'+all.map(function(h,i){return \"      'analogous-\"+(i+1)+\"': '\"+h+\"',\";}).join('\\n')+'\\n    }\\n  } }\\n};';\n"
         . " else if(f==='figma'){var t={};all.forEach(function(h,i){t['analogous/'+(i+1)]={\$value:h,\$type:'color'};});o=JSON.stringify({color:t},null,2);}\n"
        . " else if(f==='dtcg'){o=JSON.stringify(Sa11y.toDtcg(SAFE,DARK,'brand'),null,2);}\n"
        . " else if(f==='ase'){S('sa-code').value='(binary .ase file)';try{var b=window.acExportAseBlob?acExportAseBlob(SAFE.map(function(h){return h.replace('#','')}),'analogous'):null;if(b){acExportDl(b,'analogous-safe.ase');say&&say('ASE downloaded.');}}catch(e){}return;}\n"
        . " else if(f==='dark'){o=DARK.join('\\n');}\n"
        . " else o=all.join('\\n');S('sa-code').value=o;}\n"
        . "if(window.acExportAseBlob===undefined){var s=document.createElement('script');s.src='/assets/exportkit.js';document.head.appendChild(s);}\n"
        . "function norm(v){v=(v||'').replace('#','').trim();if(/^[0-9a-fA-F]{3}$/.test(v))v=v.split('').map(function(c){return c+c;}).join('');return /^[0-9a-fA-F]{6}$/.test(v)?v.toUpperCase():null;}\n"
        . "S('sa-pick').addEventListener('input',function(e){var h=e.target.value.toUpperCase();S('sa-hex').value='#'+h;draw(h);});\n"
        . "S('sa-hex').addEventListener('input',function(e){var h=norm(e.target.value);if(h){S('sa-pick').value='#'+h.toLowerCase();draw(h);}});\n"
        . "S('sa-rand').addEventListener('click',function(){var h=Math.floor(Math.random()*0xffffff).toString(16).padStart(6,'0').toUpperCase();S('sa-hex').value='#'+h;S('sa-pick').value='#'+h.toLowerCase();draw(h);});\n"
        . "S('sa-fmt').addEventListener('change',updateExport);\n"
        . "S('sa-copy').addEventListener('click',function(){var t=S('sa-code');t.select();try{navigator.clipboard?navigator.clipboard.writeText(t.value):document.execCommand('copy');}catch(e){document.execCommand('copy');}});\n"
        . "window.KEEP_SOURCE=function(){return (typeof SAFE!=='undefined'&&SAFE&&SAFE.length)?{name:'safe analogous '+SAFE[0],hexes:SAFE.slice()}:null;};\n"
        . "var sh=document.getElementById('sa-share'); sh.textContent=SA_L.share; sh.addEventListener('click',function(){var p=(typeof SAFE!=='undefined'&&SAFE.length)?('#p='+SAFE.map(function(h){return h.replace('#','');}).join(',')):''; var u=location.origin+location.pathname+p; try{navigator.clipboard.writeText(u);}catch(e){} sh.dataset.on='1'; setTimeout(function(){sh.dataset.on='';},1200);});\n"
        . "(function(){var m=/[#&]p=([0-9a-fA-F,]{6,})/.exec(location.hash); if(m){var hs=m[1].split(',').filter(function(x){return /^[0-9a-f]{6}$/i.test(x);}); if(hs.length){var h0=hs[0].toUpperCase(); S('sa-hex').value='#'+h0; S('sa-pick').value='#'+h0.toLowerCase();}}})();\n"
        . "draw('3A86FF');})();\n</script>\n"
        . "<script src=\"/assets/keep.js?v=" . ASSET_VERSION . "\"></script>\n</main>\n";

    $o  = htmlHead($lang, $L['title'], $L['desc'], $url, $hreflang, $webapp . $faq . breadcrumbJsonLd($lang, $L['app'], $url));
    $o .= '<body data-slug="safe-analogous" data-lang="' . h($lang) . '">' . "\n" . siteHeader($lang, 'safe-analogous/', [], array_intersect(BAKE_KEEP, array_keys(SAFE_I18N))) . $body
        . '</body>' . "\n" . siteFooter($lang) . "\n</html>\n";
    return $o;
}


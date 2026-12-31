<?php
declare(strict_types=1);
/**
 * /analogous/  ——  客户端类似色/配色生成器（多语：en/de/es）。
 * 纯浏览器计算：任意 hex -> analogous / complementary / split / triadic /
 * tetradic / monochromatic + WCAG 对比 + 一键复制 CSS / Tailwind / Figma(W3C token)。
 * 配色算法与 src/lib/color.php 的 paletteForHex 逐行对齐（OKLCH 感知空间、
 * 无彩色走明度梯度），确保「工具输出」与「色页输出」一致，不互相打脸。
 *
 * 多语规则（老板令）：以人为本、地道术语、非机翻腔；hreflang 只列**已构建**语言=全互指闭环；
 * 每 locale self-canonical；正文服务端直出（收录页=原始 HTML）。先 de/es（EAA 刚需），
 * fr/pt/ja/zh/ko 按词典增量加入——加一行路由 + 一份词表即可。
 */
require_once __DIR__ . '/render.php';

/** 三语词表：全部人工地道文案（非直译）。de: Analogfarben/Kontrast/Farbfehlsichtigkeit；es: colores análogos/comprobar contraste/daltonismo。 */
const ANALOGOUS_I18N = [
    'en' => [
        'title' => 'Analogous Color Generator — Schemes, HEX & Export',
        'desc'  => 'Pick any color to instantly generate its analogous, complementary, triadic and monochromatic palette, with HEX/RGB/OKLCH, WCAG contrast, and one-click CSS, Tailwind or Figma export. Free, no signup.',
        'h1' => 'Analogous Color Generator',
        'lead' => 'Enter or pick any color — get its <strong>analogous</strong>, complementary, split, triadic, tetradic and monochromatic schemes with exact HEX/RGB/OKLCH, WCAG contrast, and one-click export to CSS, Tailwind or Figma. Everything runs in your browser; no signup, nothing is uploaded.',
        'picker' => 'Color picker', 'hexLabel' => 'Hex code', 'random' => 'Random',
        'export' => 'Export palette', 'format' => 'Format',
        'fmtCss' => 'CSS variables', 'fmtTw' => 'Tailwind', 'fmtFigma' => 'Figma / W3C tokens (JSON)', 'fmtList' => 'Plain hex list',
        'copy' => 'Copy',
        'keepBtn' => 'Save palette',
        'how' => 'How to find analogous colors',
        'howP' => 'Analogous colors are neighbors on the color wheel, roughly 30 degrees apart in hue. Take any color, move it into a perceptual space (OKLCH), and shift the hue by −30°, −15°, +15°, +30° while keeping lightness and chroma. The result reads as one harmonious family because every color shares the same root hue. Use one dominant, one support, one accent, and add a single complementary color only when you need a point of contrast. Greys have no hue to rotate, so their "analogous" set falls back to a lightness ramp.',
        'popular' => 'Popular starting colors', 'faqH' => 'FAQ',
        'faq1q' => 'What are analogous colors?',
        'faq1a' => 'Analogous colors sit next to each other on the color wheel (about 30 degrees apart in hue). They share a common hue, so they create harmonious, low-contrast schemes — like blue, blue-green and green.',
        'faq2q' => 'How do I find the analogous colors of a hex code?',
        'faq2a' => 'Convert the color to a perceptual space (OKLCH), then rotate the hue by ±30 and ±15 degrees while holding lightness and chroma. The generator above does this live for any color you enter.',
        'faq3q' => 'When should I use an analogous scheme?',
        'faq3a' => 'Brand systems, UI backgrounds, illustration and interiors where you want cohesion without high contrast. Pair with a neutral plus one accent, and keep text above a 4.5:1 contrast ratio.',
        'localH' => 'European accessibility law',
        'localP' => 'Since 28 June 2025 the European Accessibility Act applies in all member states (Germany: BFSG; Spain: Ley 11/2023 with RD 1074/2022). The harmonised standard is EN 301 549, which maps to WCAG 2.1 AA. Use the checks above as a documented self-assessment — they are not legal advice.',
        'js' => ['analog' => 'Analogous', 'greyNote' => 'lightness ramp — grey has no hue', 'complement' => 'Complementary', 'split' => 'Split-complementary', 'triad' => 'Triadic', 'tetrad' => 'Tetradic (square)', 'mono' => 'Monochromatic', 'copied' => 'Copied'],
    ],
    'de' => [
        'title' => 'Generator für analoge Farben – Farbpaletten, HEX & Export',
        'desc'  => 'Wählen Sie eine Farbe und erhalten Sie sofort analoge, komplementäre, Triaden- und Monochrom-Paletten – mit HEX/RGB/OKLCH, WCAG-Kontrastwerten und Ein-Klick-Export als CSS, Tailwind oder Figma. Kostenlos, ohne Anmeldung; alles läuft im Browser.',
        'h1' => 'Analoge Farben – Generator',
        'lead' => 'Geben Sie eine Farbe ein oder wählen Sie sie aus – Sie erhalten analoge, komplementäre, split-, triadische, tetradische und monochromatische Harmonien mit exakten HEX/RGB/OKLCH-Werten, geprüften WCAG-Kontrastwerten und Ein-Klick-Export als CSS, Tailwind oder Figma. Alles berechnet Ihr Browser selbst: keine Anmeldung, es wird nichts hochgeladen.',
        'picker' => 'Farbwähler', 'hexLabel' => 'HEX-Code', 'random' => 'Zufällige Farbe',
        'export' => 'Palette exportieren', 'format' => 'Format',
        'fmtCss' => 'CSS-Variablen', 'fmtTw' => 'Tailwind', 'fmtFigma' => 'Figma / W3C-Tokens (JSON)', 'fmtList' => 'Einfache HEX-Liste',
        'copy' => 'Kopieren',
        'keepBtn' => 'Palette speichern',
        'how' => 'So finden Sie analoge Farben',
        'howP' => 'Analoge Farben liegen auf dem Farbkreis direkt nebeneinander, etwa 30° auseinander. Rechnen Sie eine Farbe in einen wahrnehmungsgetreuen Farbraum wie OKLCH und verschieben Sie den Farbton um −30°, −15°, +15° und +30°, während Helligkeit und Sättigung gleich bleiben. Alles wirkt wie eine Familie, weil der gemeinsame Farbton erhalten bleibt – setzen Sie eine dominante Farbe, eine Unterstützung und einen Akzent; Komplementärfarben brauchen Sie nur, wenn Sie einen Kontrastpunkt wünschen. Grautöne haben keinen drehbaren Farbton, deshalb zeigt der Generator für sie eine Helligkeits-Skala an.',
        'popular' => 'Beliebte Ausgangsfarben', 'faqH' => 'Häufige Fragen',
        'faq1q' => 'Was sind analoge Farben?',
        'faq1a' => 'Analoge Farben liegen auf dem Farbkreis unmittelbar beieinander (etwa 30° Abstand im Farbton). Sie teilen einen gemeinsamen Farbton und wirken dadurch harmonisch und kontrastarm – zum Beispiel Blau, Blaugrün und Grün.',
        'faq2q' => 'Wie ermittle ich die analogen Farben eines HEX-Werts?',
        'faq2a' => 'Rechnen Sie die Farbe in einen wahrnehmungsgetreuen Farbraum wie OKLCH und drehen Sie den Farbton um ±30° (und optional ±15°), während Helligkeit und Sättigung erhalten bleiben. Der Generator oben macht das live für jede eingegebene Farbe.',
        'faq3q' => 'Wann nutze ich eine analoge Farbpalette?',
        'faq3a' => 'In Markensystemen, UI-Hintergründen, Illustration oder Innenräumen, wenn Zusammenhalt ohne harte Kontraste gewünscht ist – ideal in Kombination mit einem Neutralton und einem Akzent. Prüfen Sie dabei den Kontrast: Text sollte mindestens 4,5:1 erreichen, besonders im Sinne der Barrierefreiheit und für Nutzer mit Farbfehlsichtigkeit.',
        'localH' => 'Barrierefreiheitsrecht in der EU',
        'localP' => 'Seit dem 28. Juni 2025 gilt in allen EU-Mitgliedstaaten der European Accessibility Act – in Deutschland umgesetzt als Barrierefreiheitsstärkungsgesetz (BFSG). Verwiesene Norm ist die EN 301 549, die WCAG 2.1 AA abbildet. Die Prüfungen auf dieser Seite eignen sich als dokumentierte Selbstbewertung – ersetzt jedoch keine Rechtsberatung.',
        'js' => ['analog' => 'Analoge Farben', 'greyNote' => 'Helligkeits-Skala – Grau hat keinen Farbton', 'complement' => 'Komplementärfarben', 'split' => 'Split-Komplementär', 'triad' => 'Triadisch', 'tetrad' => 'Tetradisch (Quadrat)', 'mono' => 'Monochromatisch', 'copied' => 'Kopiert'],
    ],
    'es' => [
        'title' => 'Generador de colores análogos – paletas, HEX y exportación',
        'desc'  => 'Elige cualquier color y obtén al instante paletas análogas, complementarias, tríadas y monocromáticas, con HEX/RGB/OKLCH, contraste WCAG y exportación a CSS, Tailwind o Figma. Gratis y sin registro: todo se calcula en tu navegador.',
        'h1' => 'Generador de colores análogos',
        'lead' => 'Introduce o elige un color y obtén armonías análogas, complementarias, divididas, tríadas, tétradas y monocromáticas con HEX/RGB/OKLCH exactos, verificación de contraste WCAG y exportación con un clic a CSS, Tailwind o Figma. Todo funciona en tu navegador: sin registro y sin subir nada.',
        'picker' => 'Selector de color', 'hexLabel' => 'Código HEX', 'random' => 'Color aleatorio',
        'export' => 'Exportar paleta', 'format' => 'Formato',
        'fmtCss' => 'Variables CSS', 'fmtTw' => 'Tailwind', 'fmtFigma' => 'Tokens Figma / W3C (JSON)', 'fmtList' => 'Lista HEX simple',
        'copy' => 'Copiar',
        'keepBtn' => 'Guardar paleta',
        'how' => 'Cómo encontrar colores análogos',
        'howP' => 'Los colores análogos son vecinos en el círculo cromático, separados unos 30° de matiz. Toma un color, pásalo a un espacio perceptual (OKLCH) y gira el matiz −30°, −15°, +15° y +30° conservando luminosidad y croma. El conjunto se lee como una familia armoniosa porque todos comparten el matiz raíz: usa un color dominante, uno de apoyo y un acento, y añade un complementario solo si necesitas un punto de contraste. Los grises no tienen matiz que girar, así que su escala análoga se convierte en una rampa de luminosidad.',
        'popular' => 'Colores de partida populares', 'faqH' => 'Preguntas frecuentes',
        'faq1q' => '¿Qué son los colores análogos?',
        'faq1a' => 'Los colores análogos están uno al lado del otro en el círculo cromático (unos 30° de separación de matiz). Comparten un matiz común, así que crean combinaciones armoniosas y de bajo contraste, como azul, azul verdoso y verde.',
        'faq2q' => '¿Cómo obtengo los colores análogos de un código HEX?',
        'faq2a' => 'Convierte el color a un espacio perceptual como OKLCH y gira el matiz ±30° (y opcionalmente ±15°) manteniendo la luminosidad y el croma. El generador de arriba lo hace en vivo para cualquier color que introduzcas.',
        'faq3q' => '¿Cuándo conviene una paleta de colores análogos?',
        'faq3a' => 'En sistemas de marca, fondos de interfaz, ilustración o interiorismo, cuando buscas cohesión sin contraste alto. Combínala con un neutro y un acento, y comprueba el contraste: el texto debería superar 4,5:1, un punto clave para la accesibilidad web y para personas con daltonismo.',
        'localH' => 'Accesibilidad en la UE y España',
        'localP' => 'Desde el 28 de junio de 2025 es de aplicación el Acta Europea de Accesibilidad; en España la transponen la Ley 11/2023 y el Real Decreto 1074/2022, con la norma UNE-EN 301 549 como referencia (que mapea a WCAG 2.1 AA). Referencia oficial: OADIS (Real Patronato de Discapacidad). Las comprobaciones de esta página sirven como autoevaluación documentada, no como asesoramiento jurídico.',
        'js' => ['analog' => 'Colores análogos', 'greyNote' => 'rampa de luminosidad – los grises no tienen matiz', 'complement' => 'Complementarios', 'split' => 'Complementarios divididos', 'triad' => 'Tríada', 'tetrad' => 'Tétrada (cuadrada)', 'mono' => 'Monocromático', 'copied' => 'Copiado'],
    ],
    // 料6/8/9 术语锚（PENDING_NATIVE_REVIEW：母语终审）—— ANALOGOUS_I18N 补 fr/pt/jp/cn，工具页多语 7 语齐
    'fr' => [
        'title' => 'Générateur de couleurs analogues – palettes, HEX & export',
        'desc'  => 'Choisissez une couleur et obtenez aussitôt les harmonies analogues, complémentaires, triadiques et monochromes, avec HEX/RGB/OKLCH, contraste WCAG et export CSS, Tailwind ou Figma. Gratuit, sans inscription, calculé dans votre navigateur.',
        'h1' => 'Générateur de couleurs analogues',
        'lead' => 'Saisissez ou choisissez une couleur : vous obtenez les harmonies analogues, complémentaires, divisées, triadiques, tétradiques et monochromes, avec les valeurs HEX/RGB/OKLCH exactes, la vérification du contraste WCAG et un export en un clic vers CSS, Tailwind ou Figma. Tout fonctionne dans votre navigateur : aucune inscription, rien n\'est envoyé.',
        'picker' => 'Sélecteur de couleur', 'hexLabel' => 'Code HEX', 'random' => 'Couleur aléatoire',
        'export' => 'Exporter la palette', 'format' => 'Format',
        'fmtCss' => 'Variables CSS', 'fmtTw' => 'Tailwind', 'fmtFigma' => 'Jetons Figma / W3C (JSON)', 'fmtList' => 'Liste HEX simple',
        'copy' => 'Copier',
        'keepBtn' => 'Enregistrer la palette',
        'how' => 'Comment trouver des couleurs analogues',
        'howP' => 'Les couleurs analogues sont voisines sur le cercle chromatique, séparées d\'environ 30° de teinte. Convertissez une couleur dans un espace perceptuel comme OKLCH, puis décalez la teinte de −30°, −15°, +15° et +30° à luminosité et saturation constantes : la famille reste harmonieuse parce que la teinte racine est partagée. Gardez une couleur dominante, une couleur d\'appui et un accent ; n\'ajoutez un complémentaires que si vous avez besoin d\'un point de contraste. Les gris n\'ont pas de teinte à faire tourner : leur gamme devient une échelle de luminosité.',
        'popular' => 'Couleurs de départ populaires', 'faqH' => 'Questions fréquentes',
        'faq1q' => 'Que sont les couleurs analogues ?',
        'faq1a' => 'Ce sont les couleurs situées côte à côte sur le cercle chromatique (environ 30° d\'écart de teinte). Elles partagent une teinte commune et forment des accords harmonieux et sobres — par exemple bleu, bleu-vert et vert.',
        'faq2q' => 'Comment obtenir les analogues d\'un code HEX ?',
        'faq2a' => 'Convertissez la couleur dans un espace perceptuel (OKLCH), puis tournez la teinte de ±30° (et ±15° en option) à luminosité et chroma constants. Le générateur ci-dessus le fait en direct pour toute couleur saisie.',
        'faq3q' => 'Quand utiliser une harmonie analogue ?',
        'faq3a' => 'Pour les systèmes de marque, les fonds d\'interface, l\'illustration ou la décoration, quand vous cherchez de la cohésion sans contraste dur. Associez un neutre et un accent, et gardez le texte au-dessus de 4,5:1 — un point clé pour l\'accessibilité numérique et les personnes daltoniennes.',
        'localH' => 'Accessibilité en France',
        'localP' => 'Depuis l\'article 47 de la loi n° 2005-102 et la transposition de la directive européenne (applicable depuis le 28 juin 2025), de nombreux services doivent publier une déclaration conforme au RGAA, fondé sur l\'EN 301 549 / WCAG 2.1 AA. En cas de manquement, l\'usager peut saisir le Défenseur des droits. Les contrôles de cette page constituent une auto-évaluation documentée, pas un conseil juridique.',
        'js' => ['analog' => 'Analogues', 'greyNote' => 'échelle de luminance – le gris n\'a pas de teinte', 'complement' => 'Complémentaires', 'split' => 'Complémentaires divisées', 'triad' => 'Triadique', 'tetrad' => 'Tétradique (carrée)', 'mono' => 'Monochrome', 'copied' => 'Copié'],
    ],
    'pt' => [
        'title' => 'Gerador de cores análogas – paletas, HEX e exportação',
        'desc'  => 'Escolha qualquer cor e receba na hora as paletas análoga, complementar, tríade e monocromática, com HEX/RGB/OKLCH, verificação de contraste WCAG e exportação para CSS, Tailwind ou Figma. Grátis, sem cadastro, calculado no seu navegador.',
        'h1' => 'Gerador de cores análogas',
        'lead' => 'Informe ou escolha uma cor e obtenha harmonias análogas, complementares, divididas, tríades, tétrades e monocromáticas com HEX/RGB/OKLCH exatos, verificação de contraste WCAG e exportação com um clique para CSS, Tailwind ou Figma. Tudo roda no seu navegador: sem cadastro, nada é enviado.',
        'picker' => 'Seletor de cor', 'hexLabel' => 'Código HEX', 'random' => 'Cor aleatória',
        'export' => 'Exportar paleta', 'format' => 'Formato',
        'fmtCss' => 'Variáveis CSS', 'fmtTw' => 'Tailwind', 'fmtFigma' => 'Tokens Figma / W3C (JSON)', 'fmtList' => 'Lista HEX simples',
        'copy' => 'Copiar',
        'keepBtn' => 'Salvar paleta',
        'how' => 'Como encontrar cores análogas',
        'howP' => 'As cores análogas são vizinhas no círculo cromático, separadas por cerca de 30° de matiz. Converta a cor para um espaço perceptual como o OKLCH e gire o matiz −30°, −15°, +15° e +30° mantendo luminosidade e croma: o conjunto se lê como uma família harmoniosa porque todos compartilham o matiz raiz. Use uma cor dominante, uma de apoio e um acento, e adicione um complementar só se precisar de um ponto de contraste. Cinzas não têm matiz para girar — a escala análoga vira uma rampa de luminância.',
        'popular' => 'Cores de partida populares', 'faqH' => 'Perguntas frequentes',
        'faq1q' => 'O que são cores análogas?',
        'faq1a' => 'São as cores lado a lado no círculo cromático (uns 30° de separação de matiz). Compartilham um matiz comum e criam combinações harmoniosas de baixo contraste, como azul, azul-esverdeado e verde.',
        'faq2q' => 'Como obtenho as análogas de um código HEX?',
        'faq2a' => 'Converta a cor para um espaço perceptual como o OKLCH e gire o matiz ±30° (e opcionalmente ±15°) mantendo luminosidade e croma. O gerador acima faz isso ao vivo para qualquer cor informada.',
        'faq3q' => 'Quando usar uma paleta de cores análogas?',
        'faq3a' => 'Em sistemas de marca, fundos de interface, ilustração ou interiores, quando você busca coesão sem contraste alto. Combine com um neutro e um acento e mantenha o texto acima de 4,5:1 — ponto-chave de acessibilidade para pessoas daltônicas.',
        'localH' => 'Acessibilidade no Brasil',
        'localP' => 'No Brasil, a LBI (Lei nº 13.146/2015) e o e-MAG (Modelo de Acessibilidade em Governo Eletrônico, CC BY-SA 3.0 — citado com atribuição) orientam a acessibilidade digital; sites privados publicam uma Política de Acessibilidade. Os valores de contraste são os mesmos em qualquer idioma. O que esta página oferece é autoavaliação documentada, não assessoria jurídica.',
        'js' => ['analog' => 'Cores análogas', 'greyNote' => 'rampa de luminância – cinza não tem matiz', 'complement' => 'Complementares', 'split' => 'Complementares divididas', 'triad' => 'Tríade', 'tetrad' => 'Tétrade (quadrada)', 'mono' => 'Monocromática', 'copied' => 'Copiado'],
    ],
    'jp' => [
        'title' => '類似色の配色ジェネレーター｜HEX・WCAG・書き出し',
        'desc'  => '色を選ぶだけで、類似色・補色・トライアド・モノトーンのパレットを HEX/RGB/OKLCH・WCAG コントラスト判定・CSS/Tailwind/Figma 書き出し付きで即作成。無料・登録不要、すべてブラウザ内で完結。',
        'h1' => '類似色ジェネレーター',
        'lead' => '色を入力または選択すると、類似色・補色・スプリット・トライアド・テトラド・モノトーンのハーモニーを、正確な HEX/RGB/OKLCH と WCAG コントラスト判定、ワンクリックの CSS・Tailwind・Figma 書き出しとともに取得できます。すべてブラウザ内で処理され、登録もアップロードもありません。',
        'picker' => 'カラーピッカー', 'hexLabel' => 'HEX コード', 'random' => 'ランダムな色',
        'export' => 'パレットを書き出す', 'format' => '形式',
        'fmtCss' => 'CSS 変数', 'fmtTw' => 'Tailwind', 'fmtFigma' => 'Figma / W3C トークン（JSON）', 'fmtList' => 'HEX のみリスト',
        'copy' => 'コピー',
        'keepBtn' => 'パレットを保存',
        'how' => '類似色の見つけ方',
        'howP' => '類似色とは色相環で隣り合う色（色相のおおむね 30° 違い）です。色を OKLCH のような知覚均等な空間に変換し、明度と彩度を保ったまま色相を −30°・−15°・+15°・+30° に動かすと、同じ色相の家族としてまとまりつつ、隣り合う色もたしかに区別できます。主役・助演・アクセントの構成が目安で、対比の点が欲しいときだけ補色を 1 つ足します。灰色は回せる色相を持たないため、代わりに明度の段階を示します。',
        'popular' => 'よく使われるスタート色', 'faqH' => 'よくある質問',
        'faq1q' => '類似色とは何ですか？',
        'faq1a' => '色相環で並び合う色（色相にして約 30° 違い）のことです。共通の色相を持つため、青・青緑・緑のように、まとまりのある落ち着いた配色になります。',
        'faq2q' => 'HEX から類似色を求めるには？',
        'faq2a' => '色を OKLCH などの知覚空間に変換し、明度・彩度を保ったまま色相を ±30°（オプションで ±15°）回転します。上のジェネレーターは入力した色に対してその場で計算します。',
        'faq3q' => '類似配色はどんなときに最適ですか？',
        'faq3a' => 'ブランドシステム、UI の背景、イラスト、インテリアなど、強い対比なしに統一感を出したい場面に適しています。ニュートラル 1 色＋アクセント 1 色を組み合わせ、本文文字のコントラストは 4.5:1 以上を確保してください——色覚多様性に配慮したデザインでも同じく要点です。',
        'localH' => '日本の背景：JIS と CUD',
        'localP' => 'JIS X 8341-3:2016 は WCAG 2.1 AA に整合し、デジタル庁デザインシステムは文字サイズを問わず 4.5:1 以上を目安とします。アクセシビリティは自己点検と記録が基本であり、当ページの判定はその補助資料です（法的助言ではありません）。',
        'js' => ['analog' => '類似色', 'greyNote' => '明度の段階 – 灰色に色相はありません', 'complement' => '補色', 'split' => 'スプリット・コンプリメンタリー', 'triad' => 'トライアド', 'tetrad' => 'テトラド（スクエア）', 'mono' => 'モノトーン', 'copied' => 'コピーしました'],
    ],
    'cn' => [
        'title' => '类似色配色生成器 · 对比度与导出',
        'desc'  => '输入或选择一个颜色，即时得到类似色、互补、三角与单色系配色，附精确 HEX/RGB/OKLCH、WCAG 对比度判定，一键导出 CSS、Tailwind 或 Figma。免费、免注册，全部在浏览器内计算。',
        'h1' => '类似色生成器',
        'lead' => '输入或选择一个颜色，即时得到类似色、互补、分裂互补、三角、四角与单色系，附精确 HEX/RGB/OKLCH、WCAG 对比度判定，一键导出为 CSS、Tailwind 或 Figma。全部在你的浏览器内计算：免注册、不上传。',
        'picker' => '颜色选择器', 'hexLabel' => 'HEX 色号', 'random' => '随机颜色',
        'export' => '导出配色', 'format' => '格式',
        'fmtCss' => 'CSS 变量', 'fmtTw' => 'Tailwind', 'fmtFigma' => 'Figma / W3C 令牌（JSON）', 'fmtList' => '纯 HEX 列表',
        'copy' => '复制',
        'keepBtn' => '保存配色',
        'how' => '如何找到类似色',
        'howP' => '类似色是色相环上彼此相邻的颜色（约相差 30°）。把颜色转换到 OKLCH 这类感知均匀的空间，保持明度与彩度，将色相旋转 −30°、−15°、+15°、+30°，即可得到同族和谐、彼此又可辨的一组色。建议一个主色、一个辅色、一个点缀，只有在需要对比点时才加一个互补色。灰色没有色相可转，改用明度梯度呈现。',
        'popular' => '常用起始色', 'faqH' => '常见问题',
        'faq1q' => '什么是类似色？',
        'faq1a' => '在色相环上彼此相邻的颜色（色相约差 30°）。它们共享同一色相，因此组合协调、对比柔和——例如蓝、蓝绿与绿。',
        'faq2q' => '如何求一个 HEX 色号的类似色？',
        'faq2a' => '先把颜色转换到感知均匀空间（如 OKLCH），在保持明度与彩度的前提下将色相旋转 ±30°（可选 ±15°）。上方生成器对任意输入色即时计算。',
        'faq3q' => '什么时候该用类似色方案？',
        'faq3a' => '品牌系统、界面背景、插画与室内设计等需要“统一但不刺眼”的场景。搭配一个中性色加一个强调色，并让正文对比度不低于 4.5:1——这既是 WCAG 要求，也是对色觉障碍用户的基本照顾。',
        'localH' => '中国法规语境',
        'localP' => '《无障碍环境建设法》自 2023-09-01 施行，GB/T 37668-2019 与 WCAG 2.1 AA 对齐：正文 4.5:1、图形元素 3:1。本页数值可作为你自行评估的可追溯记录，不构成认证或法律意见。',
        'js' => ['analog' => '类似色', 'greyNote' => '明度梯度——灰色没有色相', 'complement' => '互补色', 'split' => '分裂互补色', 'triad' => '三角色', 'tetrad' => '四角色（方形）', 'mono' => '单色系', 'copied' => '已复制'],
    ],
    // 料9 繁簡對照（人工規範詞形）——PENDING_NATIVE_REVIEW
    'tw' => [
        'title' => '類似色配色生成器 · 對比與匯出',
        'desc'  => '輸入或選擇一個顏色，立即得到類似色、互補、三角與單色系配色，附精確 HEX/RGB/OKLCH、WCAG 對比判定，一鍵匯出 CSS、Tailwind 或 Figma。免費、免註冊，全部在瀏覽器內計算。',
        'h1' => '類似色生成器',
        'lead' => '輸入或選擇一個顏色，得到類似色、互補、分裂互補、三角、四角與單色系和聲，附精確 HEX/RGB/OKLCH、WCAG 對比判定與一鍵匯出。全部在你的瀏覽器內計算：免註冊、不上傳。',
        'picker' => '顏色選擇器', 'hexLabel' => 'HEX 色碼', 'random' => '隨機顏色',
        'export' => '匯出配色', 'format' => '格式',
        'fmtCss' => 'CSS 變數', 'fmtTw' => 'Tailwind', 'fmtFigma' => 'Figma / W3C 令牌（JSON）', 'fmtList' => '純 HEX 清單',
        'copy' => '複製',
        'keepBtn' => '儲存配色',
        'how' => '如何找到類似色',
        'howP' => '類似色是色相環上彼此相鄰的顏色（約相差 30°）。將顏色轉換到 OKLCH 這類感知均勻空間，保持亮度與彩度，把色相旋轉 −30°、−15°、+15°、+30°，即可得到同族和諧、彼此又可辨識的一組色。建議一個主色、一個輔色、一個點綴；灰色沒有可旋轉的色相，改用亮度梯度呈現。',
        'popular' => '常用起始色', 'faqH' => '常見問題',
        'faq1q' => '什麼是類似色？',
        'faq1a' => '在色相環上彼此相鄰的顏色（色相約差 30°）。它們共享同一色相，因此組合協調、對比柔和——例如藍、藍綠與綠。',
        'faq2q' => '如何求一個 HEX 色碼的類似色？',
        'faq2a' => '先將顏色轉換到感知均勻空間（如 OKLCH），在保持亮度與彩度的前提下將色相旋轉 ±30°（可選 ±15°）。上方生成器對任何輸入色即時計算。',
        'faq3q' => '什麼時候該用類似色方案？',
        'faq3a' => '品牌系統、介面背景、插畫與室內設計等需要「統一但不刺眼」的場合。搭配一個中性色加一個強調色，並讓正文對比不低於 4.5:1——這同時是無障礙網頁規範的基本要求。',
        'localH' => '無障礙規範脈絡（繁體中文）',
        'localP' => 'WCAG 2.1 AA 經 EN 301 549 成為歐盟法規依據；台灣由 W3C 台灣社群推廣《無障礙網頁 Developing》指引採相同層級。本站數值可作為自行評估的可追溯紀錄，不構成認證或法律意見。',
        'js' => ['analog' => '類似色', 'greyNote' => '亮度梯度——灰色沒有色相', 'complement' => '互補色', 'split' => '分裂互補色', 'triad' => '三角色', 'tetrad' => '四角色（方形）', 'mono' => '單色系', 'copied' => '已複製'],
    ],
    'ru' => [
        'title' => 'Генератор аналоговых цветов · контраст и экспорт',
        'desc'  => 'Введите или выберите цвет — получите аналоги, комплементарные, триады и монохром с точными HEX/RGB/OKLCH, оценкой контраста WCAG и экспортом в CSS, Tailwind или Figma. Бесплатно, без регистрации, всё в браузере.',
        'h1' => 'Генератор аналоговых цветов',
        'lead' => 'Введите или выберите цвет — получите аналоги, комплементарные, сплит-комплементарные, триады, тетрады и монохром с точными HEX/RGB/OKLCH, проверкой контраста WCAG и экспортом в один клик. Считается в вашем браузере: без регистрации и загрузки.',
        'picker' => 'Выбор цвета', 'hexLabel' => 'Код HEX', 'random' => 'Случайный цвет',
        'export' => 'Экспорт палитры', 'format' => 'Формат',
        'fmtCss' => 'Переменные CSS', 'fmtTw' => 'Tailwind', 'fmtFigma' => 'Токены Figma / W3C (JSON)', 'fmtList' => 'Просто список HEX',
        'copy' => 'Копировать',
        'keepBtn' => 'Сохранить палитру',
        'how' => 'Как находят аналоговые цвета',
        'howP' => 'Аналоговые цвета — соседние на цветовом круге (примерно по 30°). Переведя цвет в равномерное пространство вроде OKLCH, сохраняя светлоту и хроматичность и поворачивая тон на −30°, −15°, +15°, +30°, получают семью согласованных, но различимых цветов. Совет: один основной, один поддерживающий, один акцентный; серый с повораивать нечего — показывается светлотным градиентом.',
        'popular' => 'Частые стартовые цвета', 'faqH' => 'Частые вопросы',
        'faq1q' => 'Что такое аналоговые цвета?',
        'faq1a' => 'Соседние на цветовом круге (тон различается примерно на 30°). Они делят одну тональность, поэтому сочетание согласованное и мягкоконтрастное — например синий, сине-зелёный и зелёный.',
        'faq2q' => 'Как получить аналоги для HEX-кода?',
        'faq2a' => 'Сначала переведите цвет в перцептивно равномерное пространство (OKLCH и т.п.), затем поверните тон на ±30° (по желанию ±15°), сохраняя светлоту и хроматичность. Генератор выше делает это мгновенно для любого ввода.',
        'faq3q' => 'Когда брать аналоговую схему?',
        'faq3a' => 'Бренд-системы, фоны интерфейсов, иллюстрация и интерьер — везде, где нужно «единство без крика». Добавьте нейтральный и один акцентный цвет и держите контраст текста не ниже 4.5:1 — это и базовое требование доступности.',
        'localH' => 'Контекст норм доступности',
        'localP' => 'WCAG 2.1 AA гармонизирован в ЕС через EN 301 549; в России для госсайтов действует приказ Минцифры №77-129. Числа этого сайта — прослеживаемая самопроверка, а не сертификация и не юридическое мнение.',
        'js' => ['analog' => 'Аналоговые', 'greyNote' => 'Градиент светлоты — у серого нет тона', 'complement' => 'Комплементарный', 'split' => 'Сплит-комплементарный', 'triad' => 'Триада', 'tetrad' => 'Тетрада (квадрат)', 'mono' => 'Монохром', 'copied' => 'Скопировано'],
    ],
    'it' => [
        'title' => 'Generatore di colori analoghi · contrasto ed export',
        'desc'  => 'Inserisci o scegli un colore e ottieni subito analoghi, complementari, triadi e monocromie con HEX/RGB/OKLCH esatti, giudizio di contrasto WCAG ed export in CSS, Tailwind o Figma. Gratis, senza registrazione, tutto calcola nel browser.',
        'h1' => 'Generatore di colori analoghi',
        'lead' => 'Inserisci o scegli un colore: ottieni armonie analoghe, complementari, split-complementari, triadi, tetraidi e monocromie, con HEX/RGB/OKLCH esatti, verifica contrasto WCAG ed export in un clic. Tutto nel tuo browser: niente registrazione, nessun upload.',
        'picker' => 'Selettore colore', 'hexLabel' => 'Codice HEX', 'random' => 'Colore casuale',
        'export' => 'Esporta palette', 'format' => 'Formato',
        'fmtCss' => 'Variabili CSS', 'fmtTw' => 'Tailwind', 'fmtFigma' => 'Token Figma / W3C (JSON)', 'fmtList' => 'Lista HEX semplice',
        'copy' => 'Copia',
        'keepBtn' => 'Salva palette',
        'how' => 'Come trovare i colori analoghi',
        'howP' => 'Gli analoghi sono colori adiacenti sul cerchio cromatico (circa 30° a distanza). Convertendo in uno spazio uniforme come OKLCH, mantenendo luce e croma e ruotando la tinta di −30°, −15°, +15°, +30° si ottiene una famiglia armoniosa eppure distinguibile. Consigliato: un dominante, un supporto, un accento; i grigi, che non hanno tinta da ruotare, si mostrano come rampa di luce.',
        'popular' => 'Tinte di partenza comuni', 'faqH' => 'Domande frequenti',
        'faq1q' => 'Cosa sono i colori analoghi?',
        'faq1a' => 'Colori adiacenti sul cerchio cromatico (circa 30° di tinta): condividono la famiglia e danno combinazioni coordinate, a contrasto morbido — come blu, verde-blu e verde.',
        'faq2q' => 'Come calcolo gli analoghi di un HEX?',
        'faq2a' => 'Converti il colore in uno spazio percettivamente uniforme (OKLCH), mantieni luce e croma, ruota la tinta di ±30° (eventualmente ±15°). Il generatore qui sopra lo fa in tempo reale per qualunque input.',
        'faq3q' => 'Quando usare uno schema analogo?',
        'faq3a' => 'Sistemi di brand, sfondi di interfacce, illustrazione e interni — ovunque serva unità senza stridore. Abbina un neutro e un accento e tieni il testo sopra 4.5:1: è anche il requisito base delle linee guida di accessibilità.',
        'localH' => 'Contesto norme di accessibilità',
        'localP' => 'WCAG 2.1 AA è requisito legale in UE via EN 301 549; in Italia la Legge Stanislao e le linee guida AgID adottano lo stesso livello. I numeri di questo sito valgono come autovalutazione tracciabile, non come certificazione o parere legale.',
        'js' => ['analog' => 'Analoghi', 'greyNote' => 'Rampa di luce — il grigio non ha tinta', 'complement' => 'Complementare', 'split' => 'Split-complementare', 'triad' => 'Triade', 'tetrad' => 'Tetraide (quadrato)', 'mono' => 'Monocromo', 'copied' => 'Copiato'],
    ],
    'kr' => [
        'title' => '유사 색 팔레트 생성기 · 대비와 내보내기',
        'desc'  => '색을 넣거나 고르면 유사색·보색·삼각·단색 조합이 정확한 HEX/RGB/OKLCH, WCAG 대비 판정, CSS·Tailwind·Figma 원클릭 내보내기와 함께 바로 나옵니다. 무료, 가입 없음, 전부 브라우저 계산.',
        'h1' => '유사 색 생성기',
        'lead' => '색을 넣거나 고르면 유사색, 보색, 스플릿 보색, 삼각, 사각, 단색 하모니가 정확한 HEX/RGB/OKLCH·WCAG 대비 판정·원클릭 내보내기랑 함께 나옵니다. 전부 브라우저에서 계산 — 가입도 업로드도 없어요.',
        'picker' => '색 선택기', 'hexLabel' => 'HEX 코드', 'random' => '무작위 색',
        'export' => '팔레트 내보내기', 'format' => '형식',
        'fmtCss' => 'CSS 변수', 'fmtTw' => 'Tailwind', 'fmtFigma' => 'Figma/W3C 토큰(JSON)', 'fmtList' => '그냥 HEX 목록',
        'copy' => '복사',
        'keepBtn' => '팔레트 저장',
        'how' => '유사 색을 찾는 방법',
        'howP' => '유사 색은 색상환에서 서로 이웃한 색(약 30° 차이)입니다. OKLCH 같은 지각 균등 공간으로 변환해 명도와 채도를 고정하고 색상을 −30°, −15°, +15°, +30° 돌리면 같은 계열이면서 서로 구별되는 조합이 나와요. 메인·서브·포인트 3색 배치를 권하며, 돌릴 색상이 없는 회색은 명도 램프로 표시합니다.',
        'popular' => '자주 쓰는 시작 색', 'faqH' => '자주 묻는 질문',
        'faq1q' => '유사 색이 뭐예요?',
        'faq1a' => '색상환에서 이웃한 색(색상 약 30° 차)이에요. 같은 계열을 나눠 가져 블루·블루그린·그린처럼 부드러운 대비의 단정한 조합이 됩니다.',
        'faq2q' => 'HEX 색의 유사 색은 어떻게 구하나요?',
        'faq2a' => '우선 지각 균등 공간(OKLCH 등)으로 변환한 뒤 명도·채도를 유지하고 색상을 ±30°(선택 ±15°) 회전하면 됩니다. 위 생성기가 어떤 입력이든 실시간으로 계산해요.',
        'faq3q' => '유사 색 배합은 언제 쓰나요?',
        'faq3a' => '브랜드 시스템, UI 배경, 일러스트, 인테리어처럼 «통일되되 자극적이지 않은» 느낌이 필요할 때요. 중립색 하나와 강조색 하나를 곁들이고 본문 대비는 4.5:1 이상으로 — 접근성 규범의 기본 요사이기도 합니다.',
        'localH' => '접근성 규범 맥락',
        'localP' => 'WCAG 2.1 AA는 EN 301 549로 EU에서 법적 요건이며, 한국은 KWCAG가 같은 수준을 따릅니다. 이 사이트 수치는 자체 점검의 추적 가능한 기록이고 인증이나 법률 의견이 아니에요.',
        'js' => ['analog' => '유사 색', 'greyNote' => '명도 램프 — 회색엔 색상이 없어요', 'complement' => '보색', 'split' => '스플릿 보색', 'triad' => '삼각', 'tetrad' => '사각(정사각)', 'mono' => '단색 계열', 'copied' => '복사됨'],
    ],
    'id' => [
        'title' => 'Pembuat Warna Analog · kontras dan ekspor',
        'desc'  => 'Masukkan atau pilih warna — dapatkan analog, komplementer, triad, dan monokrom dengan HEX/RGB/OKLCH persis, penilaian kontras WCAG, serta ekspor ke CSS, Tailwind, atau Figma. Gratis, tanpa daftar, semua dihitung di peramban.',
        'h1' => 'Pembuat Warna Analog',
        'lead' => 'Masukkan atau pilih warna — dapatkan harmoni analog, komplementer, split-komplementer, triad, tetrad, dan monokrom dengan HEX/RGB/OKLCH persis, cek kontras WCAG, dan ekspor sekali klik. Semuanya di peramban Anda: tanpa daftar, tanpa unggah.',
        'picker' => 'Pemilih warna', 'hexLabel' => 'Kode HEX', 'random' => 'Warna acak',
        'export' => 'Ekspor palet', 'format' => 'Format',
        'fmtCss' => 'Variabel CSS', 'fmtTw' => 'Tailwind', 'fmtFigma' => 'Token Figma / W3C (JSON)', 'fmtList' => 'Daftar HEX biasa',
        'copy' => 'Salin',
        'keepBtn' => 'Simpan palet',
        'how' => 'Cara menemukan warna analog',
        'howP' => 'Warna analog adalah warna yang bertetangga di lingkaran warna (selisih rona sekitar 30°). Dengan memindahkan warna ke ruang merata seperti OKLCH, mempertahankan terang dan kroma, lalu memutar rona −30°, −15°, +15°, +30°, diperoleh sekeluarga warna yang selaras namun tetap terbedakan. Saran: satu warna utama, satu pendukung, satu aksen; warna abu tanpa rona untuk diputar ditampilkan sebagai tangga terang.',
        'popular' => 'Warna awal populer', 'faqH' => 'Tanya jawab',
        'faq1q' => 'Apa itu warna analog?',
        'faq1a' => 'Warna-warna bertetangga di lingkaran warna (beda rona kira-kira 30°). Mereka berbagi rona yang sama, sehingga susunannya padu dan berkontras lembut — misalnya biru, biru-hijau, dan hijau.',
        'faq2q' => 'Bagaimana menghitung analog dari sebuah HEX?',
        'faq2a' => 'Ubah dulu warnanya ke ruang merata persepsi (OKLCH dan semacamnya), pertahankan terang dan kroma, putar rona ±30° (opsional ±15°). Pembuat di atas menghitungnya seketika untuk warna apa pun.',
        'faq3q' => 'Kapan pakai skema analog?',
        'faq3a' => 'Sistem merek, latar antarmuka, ilustrasi, dan desain dalam ruang — di mana pun Anda butuh «selaras tanpa norak». Pasangkan satu warna netral dan satu aksen, dan jaga kontras teks minimal 4.5:1 — itu juga syarat dasar aksesibilitas.',
        'localH' => 'Konteks norma aksesibilitas',
        'localP' => 'WCAG 2.1 AA menjadi syarat hukum di Uni Eropa melalui EN 301 549; di Indonesia regulasi Kominfo mengarah ke level yang sama. Angka di situs ini adalah pemeriksaan mandiri yang terlacak — bukan sertifikasi atau nasihat hukum.',
        'js' => ['analog' => 'Analog', 'greyNote' => 'Tangga terang — abu tidak punya rona', 'complement' => 'Komplementer', 'split' => 'Split-komplementer', 'triad' => 'Triad', 'tetrad' => 'Tetrad (persegi)', 'mono' => 'Monokrom', 'copied' => 'Tersalin'],
    ],
];

// R3 详情页重做（总管驳回单①·四件套① T1 实证）：美国用户心智＝「我已有一个色，锁住它，其余围着补」——
// 首屏加任务宣告条＋基底色锁定标（对齐 colormind/dev.to 证据"Lock the color you want"）。12 语整件。
const AT_START_H = [
    'en' => 'Start with the color you already have — everything else gets built around it.',
    'de' => 'Beginnen Sie mit der Farbe, die Sie schon haben – alles andere entsteht darum herum.',
    'es' => 'Empieza con el color que ya tienes: todo lo demás se construye alrededor.',
    'fr' => 'Partez de la couleur que vous avez déjà — tout le reste se construit autour.',
    'pt' => 'Comece pela cor que você já tem — todo o resto é construído ao redor dela.',
    'ru' => 'Начните с цвета, который у вас уже есть — остальное строится вокруг него.',
    'it' => 'Parti dal colore che hai già: tutto il resto si costruisce intorno.',
    'jp' => '手元にある色からスタート——残りはそのまわりに組み立てます。',
    'cn' => '从你已有的那个颜色开始——其余围绕它补全。',
    'tw' => '從你既有的那個顏色開始——其餘圍繞它補全。',
    'kr' => '이미 가지고 있는 색에서 시작하세요 — 나머지는 그 주위에 채워집니다.',
    'id' => 'Mulai dari warna yang sudah Anda punya — sisanya dibangun mengelilinginya.',
];
const AT_LOCK_CHIP = [
    'en' => 'Your color · locked', 'de' => 'Ihre Farbe · fixiert', 'es' => 'Tu color · fijado', 'fr' => 'Votre couleur · verrouillée',
    'pt' => 'Sua cor · travada', 'ru' => 'Ваш цвет · закреплён', 'it' => 'Il tuo colore · bloccato', 'jp' => '選択色・固定',
    'cn' => '你的色 · 已锁定', 'tw' => '你的色 · 已鎖定', 'kr' => '내 색 · 잠금',     'id' => 'Warnamu · terkunci',
];
/* V1 眼审⑤：LOCKED 语义 tooltip 级说明＋块内复制动作提示（12 语，落 en 兜底） */
const AT_LOCK_TIP = [
    'en' => 'The scheme is built around exactly this color — picking another base is yours to decide, nothing changes on its own.',
    'de' => 'Das Schema wird genau um diese Farbe gebaut — eine neue Basisfarbe bestimmen nur Sie, nichts ändert sich von allein.',
    'es' => 'La paleta se construye alrededor de este color exacto; cambiar la base es decisión tuya, nada cambia solo.',
    'fr' => 'La gamme est construite autour de cette couleur précise — changer de base vous appartient, rien ne bouge tout seul.',
    'pt' => 'A paleta é construída em torno exatamente desta cor; trocar a base é sua decisão, nada muda sozinho.',
    'ru' => 'Палитра строится ровно вокруг этого цвета — менять базу только вам, само ничего не изменится.',
    'it' => 'La palette è costruita esattamente attorno a questo colore; cambiare la base è una tua decisione, nulla cambia da solo.',
    'jp' => 'この色を中心に配色を生成しています。基準色はあなたの操作でだけ変わります。',
    'cn' => '整套配色就围绕这个当前色生成——换基准色由你点击决定，页面不会自己改动。',
    'tw' => '整套配色就圍繞這個當前色生成——換基準色由你點擊決定，頁面不會自行變動。',
    'kr' => '스킴은 바로 이 색을 기준으로 생성됩니다. 기준 색은 사용자가 선택할 때만 바뀝니다.',
    'id' => 'Skema dibangun persis di sekitar warna ini — ganti warna dasar adalah keputusanmu, tidak ada yang berubah sendiri.',
];
const AT_CLICK_COPY = [
    'en' => 'click to copy HEX', 'de' => 'Klicken zum Kopieren (HEX)', 'es' => 'clic para copiar HEX', 'fr' => 'cliquer pour copier HEX',
    'pt' => 'clique para copiar HEX', 'ru' => 'нажмите, чтобы скопировать HEX', 'it' => 'clicca per copiare HEX', 'jp' => 'クリックでHEXをコピー',
    'cn' => '点击复制 HEX', 'tw' => '點擊複製 HEX', 'kr' => '클릭하면 HEX 복사', 'id' => 'klik untuk salin HEX',
];

function renderAnalogousTool(string $lang = 'en', string $seed = ''): string
{
    if (!isset(ANALOGOUS_I18N[$lang])) { $lang = 'en'; }
    $L    = localizeTypography(ANALOGOUS_I18N[$lang], $lang);
    $path = $lang === 'en' ? '/analogous/' : '/' . $lang . '/analogous/';
    $origin = SITE_ORIGIN . $path;

    // hreflang 全互指闭环：只输出已构建的 locale（加新语言时此列表随词表自动扩展）
    $hreflang = '';
    foreach (array_intersect(BAKE_KEEP, array_keys(ANALOGOUS_I18N)) as $al) {
        $ap = $al === 'en' ? '/analogous/' : '/' . $al . '/analogous/';
        $hreflang .= '<link rel="alternate" hreflang="' . h(hrefAttr($al)) . '" href="' . h(SITE_ORIGIN . $ap) . '">' . "\n";
    }
    $hreflang .= '<link rel="alternate" hreflang="x-default" href="' . h(SITE_ORIGIN . '/analogous/') . '">';

    $faq = ['@context' => 'https://schema.org', '@type' => 'FAQPage','dateModified' => SCHEMA_BUILD_DATE,  'mainEntity' => [
        q($L['faq1q'], $L['faq1a']),
        q($L['faq2q'], $L['faq2a']),
        q($L['faq3q'], $L['faq3a']),
    ]];

    $st = store();
    $anchors = [];
    foreach ($st['colors'] as $c) {
        if (($c['is_w3c'] ?? '0') !== '1') { continue; }
        $hx = (string) $c['hex'];
        $nm = (string) (($st['local'][$hx][$lang] ?? '') ?: ($st['local'][$hx]['en'] ?? ''));
        if ($nm === '') { continue; }
        $anchors[] = [$nm, $hx];
        if (count($anchors) >= 8) { break; }
    }
    $anchorHtml = '';
    foreach ($anchors as [$nm, $hx]) {
        $anchorHtml .= '<a href="' . h(urlFor($lang, $nm)) . '"><span class="dot" style="background:#' . h($hx) . '"></span>' . h($nm) . '</a> ';
    }

    // M390·P1 深链服务端直出：seed 合法时色值/输入/结果带全在 HTML 里（无 JS 访客也拿得到"输 A 得 A"）
    $seed = strtoupper(ltrim(trim($seed), '#'));
    $seedOk = (bool) preg_match('~^[0-9A-F]{6}$~', $seed);
    $ssrOut = '';
    $ssrBadge = '';
    $inHex = $seedOk ? '#' . $seed : '#3A86FF';
    $inPick = $seedOk ? '#' . strtolower($seed) : '#3a86ff';
    if ($seedOk && function_exists('paletteForHex')) {
        $pal = paletteForHex(strtolower($seed));
        $srvSw = static function (string $hx): string {
            $up = strtoupper($hx);
            $cw = contrastRatio($up, 'ffffff'); $cbk = contrastRatio($up, '000000');
            $useW = $cw >= $cbk; $ratio = ($useW ? $cw : $cbk); $ok = $ratio >= 4.5;
            return '<span class="sw" data-hex="' . $up . '" style="background:#' . $up . ';color:' . ($useW ? '#fff' : '#101316') . '"'
                . '><b>#' . $up . '</b><small></small><span class="c' . ($ok ? '' : ' bad') . '">' . number_format($ratio, 1) . ':1 ' . ($ok ? 'AA' : 'low') . '</span></span>';
        };
        $srvBlock = static function (string $title, array $arr) use ($srvSw): string {
            if (!$arr) { return ''; }
            return '<div class="at-scheme"><h3>' . h($title) . '</h3><div class="at-row">' . implode('', array_map($srvSw, $arr)) . '</div></div>';
        };
        $jsL = (array) ($L['js'] ?? []);
        $ssrBase = '<div class="chip" style="background:#' . $seed . ';color:' . (contrastRatio($seed, 'ffffff') >= contrastRatio($seed, '000000') ? '#fff' : '#101316') . '">#' . $seed . '</div>';
        $ssrOut = $srvBlock($jsL['analog'] ?? 'Analogous', (array) ($pal['analogous'] ?? []))
                . $srvBlock($jsL['complement'] ?? 'Complementary', (array) ($pal['complementary'] ?? []));
        // 卡5 #85 轨A：徽章服务端先直出一枚（无 JS 也可见可下载链接），JS 换色后刷新
        if (function_exists('badge_svg')) {
            $bd = array_slice(array_values(array_map(static fn($x) => '#' . strtoupper((string) $x), array_slice((array) ($pal['analogous'] ?? []), 0, 5))), 0, 5);
            array_unshift($bd, '#' . $seed);
            $bpass = contrastRatio($seed, 'ffffff') >= 4.5 || contrastRatio($seed, '000000') >= 4.5;
            $ssrBadge = '<p class="at-badgecap">' . h(['en' => 'README badge (SVG, links back here)', 'cn' => 'README 徽章（SVG，点击回跳本页）', 'tw' => 'README 徽章（SVG，點擊回跳本頁）', 'jp' => 'README バッジ（SVG、クリックで本页へ）', 'kr' => 'README 배지（SVG, 클릭 시 이 페이지로）'][$lang] ?? 'README badge (SVG, links back here)') . '</p>'
                . '<div class="at-badgesvg">' . badge_svg(['title' => 'Analogous Colors', 'verdict' => $bpass ? 'WCAG AA PASS' : 'WCAG AA LOW', 'pass' => $bpass, 'dots' => $bd, 'href' => SITE_ORIGIN . '/analogous/?c=' . strtolower($seed)], true) . '</div>';
        }
    } else {
        $ssrBase = '';
    }

    $body = TOOL_CSS . "\n<main id=\"main\" class=\"wrap\">\n" . share_noscript($lang)
        . '<h1>' . h($L['h1']) . '</h1>' . "\n"
        . '<p class="lead">' . $L['lead'] . '</p>' . "\n"
        . '<p class="at-anchorline"><a href="#at-out">' . h((['en'=>'Palettes','cn'=>'配色','tw'=>'配色','jp'=>'パレット','kr'=>'팔레트'][$lang] ?? 'Palettes')) . '</a> · <a href="#at-export-h">' . h((['en'=>'Code','cn'=>'代码','tw'=>'代碼','jp'=>'コード','kr'=>'코드'][$lang] ?? 'Code')) . '</a> · <a href="#learn">' . h((['en'=>'Learn','cn'=>'了解','tw'=>'認識','jp'=>'学ぶ','kr'=>'알기'][$lang] ?? 'Learn')) . '</a></p>'
        . '<div class="tool acolor-tool">'
        .   '<div class="at-input">'
        .     '<input type="color" id="at-pick" value="' . h($inPick) . '" aria-label="' . h($L['picker']) . '">'
        .     '<input type="text" id="at-hex" value="' . h($inHex) . '" maxlength="7" spellcheck="false" aria-label="' . h($L['hexLabel']) . '">'
        .     '<button class="btn" id="at-rand" type="button">' . h($L['random']) . '</button>'
        .     '<span class="at-lockchip" title="' . h(AT_LOCK_TIP[$lang] ?? AT_LOCK_TIP['en']) . '">' . h(AT_LOCK_CHIP[$lang] ?? AT_LOCK_CHIP['en']) . '</span>'
        .   '</div>'
        .   '<div class="at-base" id="at-base">' . $ssrBase . '</div>'
        .   '<div class="at-out" id="at-out">' . $ssrOut . '</div>'
        .   '<h2 id="at-export-h">' . h($L['export']) . '</h2>'
        .   '<div class="at-export">'
        .     '<label>' . h($L['format']) . ' <select id="at-fmt">'
        .       '<option value="css">' . h($L['fmtCss']) . '</option><option value="tailwind">' . h($L['fmtTw']) . '</option>'
        .       '<option value="figma">' . h($L['fmtFigma']) . '</option><option value="list">' . h($L['fmtList']) . '</option></select></label>'
        .     '<button class="btn" id="at-copy" type="button">' . h($L['copy']) . '</button>'
        .     '<button class="btn" id="at-save" type="button" data-keep>' . h($L['keepBtn']) . '</button>'
        .     '<button class="btn" id="at-share" type="button">' . h(SHARE_LABELS[$lang] ?? 'Copy link') . '</button>'
        .     '<button class="btn" id="at-badge" type="button">' . h(['en' => 'Get README badge', 'cn' => '获取 README 徽章', 'tw' => '取得 README 徽章', 'jp' => 'README バッジを取得', 'kr' => 'README 배지 받기'][$lang] ?? 'Get README badge') . '</button>'
    .     '<div class="at-badgebox" id="at-badgepv" aria-live="polite">' . $ssrBadge . '</div>'
        .     '<textarea id="at-code" rows="6" spellcheck="false" readonly></textarea>'
        .   '</div>'
        . '</div>'
        . '<div id="learn">'
        . '<details class="at-fold"><summary>' . h($L['how']) . '</summary><div id="how">' . h($L['howP']) . '</div></details>'
        . '<details class="at-fold"><summary>' . h($L['popular']) . '</summary><p class="at-anchors">' . $anchorHtml . '</p></details>'
        . '<details class="at-fold"><summary>' . h($L['localH']) . '</summary><p>' . h($L['localP']) . '</p></details>'
        . '<details class="at-fold"><summary>' . h($L['faqH']) . '</summary><div class="at-faq">'
        .   faqblock($L['faq1q'], $L['faq1a'])
        .   faqblock($L['faq2q'], $L['faq2a'])
        .   faqblock($L['faq3q'], $L['faq3a'])
        . '</div></details></div>'
        . str_replace('/*__AT_L__*/', 'var AT_L=' . json_encode(array_merge((array) $L['js'], ['clickCopy' => AT_CLICK_COPY[$lang] ?? AT_CLICK_COPY['en'], 'seed' => $seedOk ? $seed : '', 'canon' => SITE_ORIGIN . '/analogous/', 'badgeCap' => ['en' => 'README badge (SVG, links back here)', 'cn' => 'README 徽章（SVG，点击回跳本页）', 'tw' => 'README 徽章（SVG，點擊回跳本頁）', 'jp' => 'README バッジ（SVG、クリックで本ページへ）', 'kr' => 'README 배지（SVG, 클릭 시 이 페이지로）'][$lang] ?? 'README badge (SVG, links back here)']), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ';', TOOL_JS)
        . "\n<script src=\"/assets/keep.js?v=" . ASSET_VERSION . "\"></script>\n"
        . "\n</main>\n";

    // 打磨包⑥：generator 补 WebApplication＋HowTo（唯一无结构化数据的核心工具面）
    $waApp = ldjson(['@context' => 'https://schema.org', '@type' => 'WebApplication', 'name' => $L['h1'], 'url' => $origin, 'applicationCategory' => 'DesignApplication', 'operatingSystem' => 'Any', 'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'], 'description' => $L['desc']]);
    $waHow = ldjson(['@context' => 'https://schema.org', '@type' => 'HowTo', 'name' => $L['h1'], 'url' => $origin, 'step' => [
        ['@type' => 'HowToStep', 'name' => '1', 'text' => $L['desc']],
        ['@type' => 'HowToStep', 'name' => '2', 'text' => 'Adjust hue, lightness and saturation; the five neighbours update instantly.'],
        ['@type' => 'HowToStep', 'name' => '3', 'text' => 'Copy the CSS custom properties or save the palette locally.'],
    ]]);
    $o  = htmlHead($lang, $L['title'], $L['desc'], $origin, $hreflang, ldjson($faq) . $waApp . $waHow . breadcrumbJsonLd($lang, $L['h1'], $origin));
    $o .= '<body data-slug="analogous-tool" data-lang="' . h($lang) . '">' . "\n" . siteHeader($lang, 'analogous/', [], array_intersect(BAKE_KEEP, array_keys(ANALOGOUS_I18N))) . $body
        . '</body>' . "\n" . siteFooter($lang) . "\n</html>\n";
    return $o;
}

/* ---------- helpers (local to this file) ---------- */
function q(string $name, string $answer): array
{
    return ['@type' => 'Question', 'name' => $name, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer]];
}
function ldjson(array $data): string
{
    return '<script type="application/ld+json">' . json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}
function faqblock(string $qq, string $aa): string
{
    return '<h3>' . h($qq) . '</h3><p>' . h($aa) . '</p>';
}

const TOOL_CSS = <<<'CSS'
<style>
.acolor-tool{margin:16px 0;padding:24px} /* M390：灰卡内距放宽一档 */
.at-start{font-weight:650;margin:12px 0 2px;padding:10px 14px;border-left:3px solid var(--accent-link,#2563eb);background:var(--bg2,#f4f5f7);border-radius:0 10px 10px 0}
/* .at-lockrow 制式随 M390 删重复输入块退役 */
.at-lockchip{display:inline-block;font-size:.72rem;letter-spacing:.05em;text-transform:uppercase;font-weight:700;border:1.5px solid var(--ink,#1f2328);border-radius:999px;padding:2px 10px;cursor:help}
/* M390 美国人眼重排：结果带提级＋折叠件＋锚行 */
.at-scheme h3{font-weight:800;font-size:1.06rem;letter-spacing:.01em;margin:14px 0 6px}
.at-anchorline{font-size:.86rem;color:var(--muted,#57606a);margin:-4px 0 10px}
.at-anchorline a{text-decoration:none;border-bottom:1px solid var(--line,#d0d7de)}
.at-fold{margin:10px 0;border:1px solid var(--line,#e2e2e2);border-radius:10px;padding:2px 14px;background:var(--surface,#f7f8fa)}
.at-fold>summary{cursor:pointer;font-weight:700;font-size:1.02rem;padding:8px 0}
.at-fold[open]{padding-bottom:12px}
.at-input{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.at-input .at-lockchip{margin-left:auto;font-size:.68rem;color:var(--muted,#57606a);border-color:var(--line,#d0d7de)}
.at-input{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.at-input input[type=text]{font-family:ui-monospace,Menlo,Consolas,monospace;text-transform:uppercase;width:110px;padding:8px}
.at-input input[type=color]{width:56px;height:40px;border:0;background:none;padding:0;cursor:pointer}
.at-base{display:flex;align-items:center;gap:12px;margin:14px 0;flex-wrap:wrap}
.at-base .chip{min-width:120px;height:64px;border-radius:10px;display:flex;align-items:flex-end;padding:6px;color:#fff;font-weight:600;text-shadow:0 1px 2px rgba(0,0,0,.5)}
.at-scheme{margin:18px 0}
.at-scheme h3{margin:0 0 6px;font-size:1rem}
.at-row{display:flex;gap:8px;flex-wrap:wrap}
.sw{cursor:pointer;border-radius:8px;padding:8px 10px;min-width:92px;font-family:ui-monospace,Menlo,Consolas,monospace;font-size:.8rem;color:#fff;text-shadow:0 1px 2px rgba(0,0,0,.55);background:#888;position:relative}
.sw::after{content:'\\29C9';position:absolute;top:4px;right:6px;font-size:.72rem;opacity:0;transition:opacity .12s}
.sw:hover::after,.sw:focus-visible::after{opacity:.9}
.sw small{display:block;opacity:.9;font-family:inherit}
.sw .c{font-size:.66rem;color:#111;background:rgba(255,255,255,.72);border-radius:4px;padding:0 4px;margin-top:4px;display:inline-block}
.sw .c.bad{color:#7a0000;background:rgba(255,220,220,.9)}
.at-export label{display:inline-flex;gap:6px;align-items:center;margin-bottom:6px}
.at-export textarea{width:100%;font-family:ui-monospace,Menlo,Consolas,monospace;font-size:.82rem;box-sizing:border-box}
.at-anchors .dot{display:inline-block;width:12px;height:12px;border-radius:50%;margin-right:4px;border:1px solid rgba(0,0,0,.2);vertical-align:middle}
.toast{position:fixed;left:50%;bottom:24px;transform:translateX(-50%);background:#111;color:#fff;padding:8px 14px;border-radius:8px;opacity:0;transition:.2s}
.toast.on{opacity:1}
</style>
CSS;

const TOOL_JS = <<<'JS'
<script>
/*__AT_L__*/
(function(){
"use strict";
function hex2rgb(h){h=(h||'').replace('#','').trim();if(h.length===3)h=h.split('').map(function(c){return c+c;}).join('');if(!/^[0-9a-fA-F]{6}$/.test(h))return[0,0,0];var n=parseInt(h,16);return[(n>>16)&255,(n>>8)&255,n&255];}
function rgb2hex(r,g,b){return '#'+[r,g,b].map(function(v){return Math.max(0,Math.min(255,Math.round(v))).toString(16).padStart(2,'0');}).join('').toUpperCase();}
function srgb2lin(c){c/=255;return c<=0.04045?c/12.92:Math.pow((c+0.055)/1.055,2.4);}
function lin2srgb(c){var v=c<=0.0031308?c*12.92:1.055*Math.pow(c,1/2.4)-0.055;return Math.max(0,Math.min(255,Math.round(v*255)));}
function rgb2oklch(r,g,b){var R=srgb2lin(r),G=srgb2lin(g),B=srgb2lin(b);
 var l=0.4122214708*R+0.5363325363*G+0.0514459929*B,m=0.2119034982*R+0.6806995451*G+0.1073969566*B,s=0.0883024619*R+0.2817188376*G+0.6299787005*B;
 var l_=Math.cbrt(l),m_=Math.cbrt(m),s_=Math.cbrt(s);
 var L=0.2104542553*l_+0.7936177850*m_-0.0040720468*s_,A=1.9779984951*l_-2.4285922050*m_+0.4505937099*s_,Bb=0.0259040371*l_+0.7827717662*m_-0.8086757660*s_;
 var C=Math.sqrt(A*A+Bb*Bb),H=Math.atan2(Bb,A)*180/Math.PI;if(H<0)H+=360;return[L,C,H];}
function oklch2hex(L,C,H){H=((H%360)+360)%360;var rad=H*Math.PI/180,a=C*Math.cos(rad),bb=C*Math.sin(rad);
 var l_=L+0.3963377774*a+0.2158037573*bb,m_=L-0.1055613458*a-0.0638541728*bb,s_=L-0.0894841775*a-1.2914855480*bb;
 var l=l_*l_*l_,m=m_*m_*m_,s=s_*s_*s_;
 var r=4.0767416621*l-3.3077115913*m+0.2309699292*s,g=-1.2684380046*l+2.6097574011*m-0.3413193965*s,b=-0.0041960863*l-0.7034186147*m+1.7076147010*s;
 return rgb2hex(lin2srgb(r),lin2srgb(g),lin2srgb(b));}
function lum(r,g,b){return 0.2126*srgb2lin(r)+0.7152*srgb2lin(g)+0.0722*srgb2lin(b);}
function contrast(h1,h2){var a=hex2rgb(h1),b=hex2rgb(h2);var l1=lum(a[0],a[1],a[2]),l2=lum(b[0],b[1],b[2]);var hi=Math.max(l1,l2),lo=Math.min(l1,l2);return(hi+0.05)/(lo+0.05);}
// ---- palette in OKLCH, mirroring src/lib/color.php paletteForHex() exactly ----
function palette(hex){var rgb=hex2rgb(hex),oc=rgb2oklch(rgb[0],rgb[1],rgb[2]),L=oc[0],C=oc[1],H=oc[2],achro=(C<0.02);var U=oklch2hex;
 var out={base:hex.toUpperCase(),L:L,C:C,H:H};
 if(achro){
   out.analogous=[0.99,0.94,0.88,0.78,0.66].map(function(Li){return U(Li,0,0);});
   out.complementary=[hex.toUpperCase(),U(Math.max(0.1,L-0.45),0,0)];
   out.split=[];out.triadic=[];out.tetradic=[];out.achro=true;
 }else{
   var dh=[-30,-15,0,15,30],dl=[0.02,0.01,0,-0.01,-0.02];
   out.analogous=dh.map(function(d,i){return U(L+dl[i],C,H+d);});
   out.complementary=[hex.toUpperCase(),U(L,C,H+180)];
   out.split=[hex.toUpperCase(),U(L,C,H+150),U(L,C,H+210)];
   out.triadic=[hex.toUpperCase(),U(L,C,H+120),U(L,C,H+240)];
   out.tetradic=[hex.toUpperCase(),U(L,C,H+90),U(L,C,H+180),U(L,C,H+270)];
   out.achro=false;
 }
 out.mono=[U(Math.min(0.98,L+0.18),C,H),U(Math.min(0.95,L+0.09),C,H),hex.toUpperCase(),U(Math.max(0.15,L-0.12),C,H),U(Math.max(0.10,L-0.24),C,H)];
 return out;}
var current=null;
function $(id){return document.getElementById(id);}
 function swatch(hx){var rgb=hex2rgb(hx);var cw=contrast(hx,'#FFFFFF'),cb=contrast(hx,'#000000');var useW=cw>=cb;var ratio=(useW?cw:cb).toFixed(1);var ok=parseFloat(ratio)>=4.5;
  return '<span class="sw" data-hex="'+hx+'" style="background:'+hx+';color:'+(useW?'#fff':'#101316')+(useW?'':';text-shadow:none')+'" title="'+(AT_L&&AT_L.clickCopy?AT_L.clickCopy:'click to copy')+'"><b>'+hx+'</b><small>rgb('+rgb.join(', ')+')</small><span class="c'+(ok?'':' bad')+'">'+ratio+':1 '+(ok?'AA':'low')+'</span></span>';}
function block(name,arr){if(!arr||!arr.length)return '';return '<div class="at-scheme"><h3>'+name+'</h3><div class="at-row">'+arr.map(swatch).join('')+'</div></div>';}
function draw(hex){var sc=palette(hex);current=sc;var rgb=hex2rgb(hex);
 $('at-base').innerHTML='<div class="chip" style="background:'+sc.base+';color:'+(contrast(sc.base,'#FFFFFF')>=contrast(sc.base,'#000000')?'#fff':'#101316')+'">'+sc.base+'</div><span>rgb('+rgb.join(', ')+
   ' · oklch('+sc.L.toFixed(2)+', '+sc.C.toFixed(2)+', '+Math.round(sc.H)+'°) · vs #fff '+contrast(sc.base,'#FFFFFF').toFixed(1)+':1 · vs #000 '+contrast(sc.base,'#000000').toFixed(1)+':1</span>';
 var o=block(AT_L.analog+(sc.achro?' ('+AT_L.greyNote+')':''),sc.analogous)
     +block(AT_L.complement,sc.complementary);
 if(!sc.achro){o+=block(AT_L.split,sc.split)+block(AT_L.triad,sc.triad)+block(AT_L.tetrad,sc.tetrad);}
 o+=block(AT_L.mono,sc.mono);
  $('at-out').innerHTML=o;updateExport();renderBadge();}
function updateExport(){if(!current)return;var all=current.analogous;var fmt=$('at-fmt').value;var out='';var SRC='Analogous Colors - https://www.analogouscolors.com/';
 if(fmt==='css'){out='/* '+SRC+' */\n:root{\n'+all.map(function(hx,i){return '  --color-'+(i+1)+': '+hx+';';}).join('\n')+'\n}';}
  else if(fmt==='tailwind'){out="// "+SRC+"\nmodule.exports = {\n  theme: { extend: {\n    colors: {\n"+all.map(function(hx,i){return "      'palette-"+(i+1)+"': '"+hx+"',";}).join('\n')+"\n    }\n  } }\n};";}
  else if(fmt==='figma'){var t={};all.forEach(function(hx,i){t['palette/'+(i+1)]={$value:hx,$type:'color'};});out=JSON.stringify({source:'https://www.analogouscolors.com/',color:t},null,2);}
 else{out='# '+SRC+'\n'+all.join('\n');}
 $('at-code').value=out;}
function copyText(s){if(navigator.clipboard&&navigator.clipboard.writeText){return navigator.clipboard.writeText(s);}var t=document.createElement('textarea');t.value=s;document.body.appendChild(t);t.select();try{document.execCommand('copy');}catch(e){}document.body.removeChild(t);return Promise.resolve();}
function toast(m){var el=document.querySelector('.toast');if(!el){el=document.createElement('div');el.className='toast';document.body.appendChild(el);}el.textContent=m;el.classList.add('on');setTimeout(function(){el.classList.remove('on');},1200);}
function setFromHex(v){var h=(v||'').replace('#','').trim();if(/^[0-9a-fA-F]{3}$/.test(h))h=h.split('').map(function(c){return c+c;}).join('');if(/^[0-9a-fA-F]{6}$/.test(h)){$('at-hex').value='#'+h.toUpperCase();try{$('at-pick').value='#'+h.toLowerCase();}catch(e){}draw(h);}}
document.addEventListener('click',function(e){var sw=e.target.closest('.sw');if(sw){copyText(sw.getAttribute('data-hex'));toast(AT_L.copied+' '+sw.getAttribute('data-hex'));}});
$('at-pick').addEventListener('input',function(e){setFromHex(e.target.value);});
$('at-hex').addEventListener('input',function(e){var v=e.target.value.trim();if(/^#?[0-9a-fA-F]{6}$/.test(v))setFromHex(v);});
$('at-rand').addEventListener('click',function(){setFromHex('#'+Math.floor(Math.random()*0xffffff).toString(16).padStart(6,'0'));});
$('at-fmt').addEventListener('change',updateExport);
$('at-copy').addEventListener('click',function(){copyText($('at-code').value);toast(AT_L.copied);});
window.KEEP_SOURCE=function(){return current?{name:'analogous '+(current.base||''),hexes:(current.analogous||[]).map(function(h){return h.toUpperCase();})}:null;};
$('at-share').addEventListener('click',function(){var v=$('at-hex').value.trim().replace('#','').toUpperCase();if(!/^[0-9A-F]{6}$/.test(v))return;var u=location.origin+location.pathname+'?c='+v;copyText(u);toast(AT_L.copied);var old=this.textContent;this.textContent='\\u2713';var b=this;setTimeout(function(){b.textContent=old;},1200);});
  (function(){try{var q=new URLSearchParams(location.search);var c=((q.get('c')||q.get('color')||'')||(AT_L&&AT_L.seed?AT_L.seed:'')).replace('#','');if(/^[0-9a-fA-F]{6}$/.test(c)){setFromHex(c);return;}}catch(e){}draw('#3A86FF');})();
/* 卡5 #85 轨A：README 徽章客户端生成＋下载（纯静态无 Worker；SVG 内 <a> 回跳分享 URL，头注含官网） */
function badgeSvg(dots,pass,href){
  var W1=132,step=15,x0=W1+10,lab=pass?'WCAG AA PASS':'WCAG AA LOW',right=pass?'#0B5B3E':'#7A1212';
  var d='';for(var i=0;i<dots.length;i++){d+='<circle cx="'+(x0+8+i*step)+'" cy="16" r="5.2" fill="'+dots[i]+'" stroke="rgba(255,255,255,.55)" stroke-width="1"/>';}
  var w=W1+Math.round(14+lab.length*6.6+dots.length*step+(dots.length?10:0));
  var es=function(s){return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');};
  var NL=String.fromCharCode(10);
  return '<?xml version="1.0" encoding="UTF-8"?>'+NL
    +'<!-- Analogous Colors badge - https://www.analogouscolors.com/ · '+es(dots.join(' '))+' · '+(pass?'AA pass':'AA low')+' · data CC BY 4.0, code MIT -->'+NL
    +'<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="'+w+'" height="32" viewBox="0 0 '+w+' 32" role="img" aria-label="Analogous Colors: '+lab+'">'
    +'<a href="'+es(href)+'"><rect width="'+w+'" height="32" rx="6" fill="#17223F"/>'
    +'<rect x="'+W1+'" width="'+(w-W1)+'" height="32" fill="'+right+'"/>'
    +'<text x="12" y="20.5" font-family="Helvetica,Arial,sans-serif" font-size="11.5" font-weight="700" fill="#FFFFFF">Analogous Colors</text>'+d
    +'<text x="'+(x0+dots.length*step+4)+'" y="20.5" font-family="Helvetica,Arial,sans-serif" font-size="11.5" font-weight="700" fill="#FFFFFF">'+lab+'</text>'
    +'</a></svg>'+NL;
}
function curBadge(){
  if(!current)return null;
  var hx=String(current.base||$('at-hex').value||'').toUpperCase();
  var ds=[hx].concat((current.analogous||[]).slice(0,4)).map(function(x){return /^#/.test(x)?x.toUpperCase():'#'+String(x).toUpperCase();});
  var pass=contrast(hx,'#FFFFFF')>=4.5||contrast(hx,'#000000')>=4.5;
  /* 徽章是给 README 用的：回跳链恒指生产域（站点注入常量），不吃 location.origin（预览/暂存主机＝废章） */
  var canon=(AT_L&&AT_L.canon)?AT_L.canon:'https://www.analogouscolors.com/analogous/';
  return {svg:badgeSvg(ds,pass,canon+'?c='+hx.replace('#','').toLowerCase())};
}
function renderBadge(){var b=curBadge();var pv=$('at-badgepv');if(!pv||!b)return;
  /* 预览只取 <svg> 段：XML 声明/注释不进 HTML（防残留可见文本节点） */
  var i=b.svg.indexOf('<svg');if(i<0)return;
  pv.innerHTML='<p class="at-badgecap">'+((AT_L&&AT_L.badgeCap)||'README badge (SVG, links back here)')+'</p><div class="at-badgesvg">'+b.svg.slice(i).replace(/\s+$/,'')+'</div>';
}
$('at-badge').addEventListener('click',function(){var b=curBadge();if(!b)return;
  var blob=new Blob([b.svg],{type:'image/svg+xml'});var a=document.createElement('a');
  a.href=URL.createObjectURL(blob);a.download='analogouscolors-badge.svg';document.body.appendChild(a);a.click();document.body.removeChild(a);
  setTimeout(function(){URL.revokeObjectURL(a.href);},4000);if(window.qwTrack)window.qwTrack('export_done',{f:'badge-svg'});});
})();
</script>
JS;

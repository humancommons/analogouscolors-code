<?php
declare(strict_types=1);
/**
 * /contrast/ —— 无障碍对比度检查器（WCAG）。前景/背景 -> 比值 + AA/AAA 正常/大字号 pass/fail
 * + 推荐字色 + 复制 CSS。纯客户端、无墙。"contrast checker" 是高量刚需词。
 * 多语：en/de/es（老板点名术语：德 „Kontrast prüfen"、西 „comprobar contraste"），
 * hreflang 只列已建语言=全互指闭环；未建语言 301 回 en（防薄页）。
 */
require_once __DIR__ . '/render.php';

/** 人工地道词表（非直译）。de 用小数逗号 4,5:1（DIN 惯例）；es 同理 4,5:1。 */
const CONTRAST_I18N = [
    'en' => [
        'title' => 'Contrast Checker — WCAG Color Contrast Ratio',
        'desc'  => 'Check any foreground/background color pair for WCAG AA and AAA contrast. Get the exact ratio, pass/fail for normal and large text, and a recommended text color. Free, no signup, runs in your browser.',
        'h1' => 'Contrast Checker',
        'lead' => 'Check any text/background color pair against <strong>WCAG</strong> — get the exact ratio and AA / AAA pass/fail for normal and large text. Everything runs in your browser.',
        'fg' => 'Foreground', 'bg' => 'Background', 'swap' => 'Swap',
        'prevNormal' => 'Normal text sample', 'prevLarge' => 'Large text sample',
        'thH' => 'WCAG thresholds',
        'thP' => 'AA needs <strong>4.5:1</strong> for normal text and <strong>3:1</strong> for large text (18pt, or 14pt bold). AAA needs <strong>7:1</strong> and <strong>4.5:1</strong>. Ratios are computed from relative luminance: <code>(Llight + 0.05) / (Ldark + 0.05)</code>.',
        'apcaH' => 'APCA (WCAG 3 draft) — reference only',
        'apcaP' => 'We also show <strong>APCA Lc</strong> as an experimental, perceptual reading. APCA is a <em>WCAG&nbsp;3 draft</em> metric, <strong>not</strong> the current EAA/EN&nbsp;301&nbsp;549 legal basis — treat it as supplementary guidance; use <strong>WCAG 2.2</strong> for compliance. Our APCA is a self-contained implementation of the published 0.0.98G-4g model, verified against the official reference vectors (tolerance &lt;0.01).',
        'app' => 'Contrast Checker',
        'feat' => ['WCAG contrast ratio', 'AA/AAA pass-fail', 'large text checks', 'UI component contrast (3:1)', 'recommended text color'],
        'faqH' => 'FAQ',
        'faq' => [
            ['What does an APCA Lc value mean?', 'APCA expresses legibility as an Lc value. Rough guidance: Lc 60 is the minimum for small body text, Lc 75 is comfortable, Lc 90 is very good. Unlike WCAG, APCA accounts for lightness direction — light text on dark is scored differently.'],
            ['What ratio applies to UI elements?', 'Controls and graphical objects (icons, borders, focus indicators) need at least 3:1 under WCAG 2.2 (success criterion 1.4.11).'],
            ['Does it check the whole palette?', 'For a single pair, this page gives the verdict instantly. Open the accessibility-checker matrix to test every pair of your palette at once.'],
        ],
        'js' => ['pass' => 'PASS', 'cvdH' => 'Simulated vision (exact engine)', 'cvdNote' => 'Per-color LMS transform, same matrices as the engine; the header one-click sim is a browser-filter approximation.', 'fail' => 'Fail', 'best' => 'Best text color on this background:', 'aAok' => 'AA ok', 'low' => 'still low',
                 'apcaNote' => 'WCAG3 draft metric, not EAA legal basis'],
        'localH' => 'European accessibility law',
        'localP' => 'Since 28 June 2025 the European Accessibility Act applies across the EU — in Germany via the BFSG, in Spain via Ley 11/2023 and RD 1074/2022. The harmonised standard is EN 301 549, which maps to WCAG 2.1 AA; current best practice is WCAG 2.2. Contrast checks here support a documented self-assessment; they are not legal advice.',
    ],
    'de' => [
        'title' => 'Kontrast-Checker für WCAG 2.2 und APCA',
        'desc'  => 'Prüfen Sie das Kontrastverhältnis zwischen Text und Hintergrund nach WCAG 2.2 (AA/AAA) und APCA. Kostenlos, ohne Anmeldung, für Text, UI-Elemente und Grafik.',
        'h1' => 'Prüfen Sie den Kontrast Ihrer Farben',
        'lead' => 'Geben Sie Vorder- und Hintergrundfarbe ein und sehen Sie sofort die Werte nach WCAG 2.2 (AA/AAA) und APCA – für Text, UI-Elemente und grafische Objekte. Alles läuft direkt in Ihrem Browser.',
        'faqH' => 'Häufige Fragen',
        'fg' => 'Textfarbe', 'bg' => 'Hintergrundfarbe', 'swap' => 'Tauschen',
        'prevNormal' => 'Normaler Text (16&nbsp;px)', 'prevLarge' => 'Großer Text (24&nbsp;px)',
        'thH' => 'WCAG-Grenzwerte',
        'thP' => 'AA verlangt <strong>4,5:1</strong> für normalen und <strong>3:1</strong> für großen Text (ab 24&nbsp;px bzw. ab 18&nbsp;px fett; entspricht 18&nbsp;pt / 14&nbsp;pt fett). AAA ist strenger: <strong>7:1</strong> und <strong>4,5:1</strong>. Das Verhältnis wird aus den relativen Leuchtdichten berechnet: <code>(Lhell + 0,05) / (Ldunkel + 0,05)</code>.',
        'apcaH' => 'APCA (Entwurf WCAG&nbsp;3) – nur als Orientierung',
        'apcaP' => 'Zusätzlich zeigen wir <strong>APCA Lc</strong> als experimentelle, wahrnehmungsbasierte Orientierung. APCA ist eine Metrik im <em>WCAG&nbsp;3-Entwurf</em> und <strong>keine</strong> Rechtsgrundlage nach EN&nbsp;301&nbsp;549 bzw. BFSG – nutzen Sie es ergänzend; für die Konformität zählt <strong>WCAG 2.2</strong>. Unsere APCA-Umsetzung ist eine eigenständige Implementierung des veröffentlichten Modells 0.0.98G-4g, verifiziert an den offiziellen Referenzvektoren (Toleranz &lt;0,01).',
        'app' => 'Kontrast prüfen',
        'feat' => ['WCAG-Kontrastverhältnis', 'AA/AAA-Prüfung', 'Prüfung großen Texts', 'UI-Elemente (3:1)', 'empfohlene Textfarbe'],
        'faq' => [
            ['Was bedeutet ein APCA-Lc-Wert?', 'APCA gibt die Lesbarkeit als Lc-Wert an. Grobe Orientierung: Lc 60 ist das Minimum für kleinen Fließtext, Lc 75 ist angenehm, Lc 90 steht für sehr gute Lesbarkeit. Anders als WCAG berücksichtigt APCA die Helligkeitsrichtung – heller Text auf dunklem Grund wird anders bewertet.'],
            ['Welcher Wert gilt für UI-Elemente?', 'Für Bedienelemente und grafische Objekte (Icons, Rahmen, Fokusrahmen) gilt nach WCAG 2.2 ein Mindestkontrast von 3:1 (Erfolgskriterium 1.4.11).'],
            ['Prüft das Werkzeug die ganze Palette?', 'Für ein einzelnes Paar gibt diese Seite sofort das Urteil. Öffnen Sie die Kontrastmatrix im accessibility-checker, um alle Farbpaare gleichzeitig auf Bestehen oder Nicht-Bestehen zu prüfen.'],
        ],
        'localH' => 'Barrierefreiheitsrecht in der EU',
        'localP' => 'Seit dem 28. Juni 2025 gilt der European Accessibility Act – in Deutschland umgesetzt durch das Barrierefreiheitsstärkungsgesetz (BFSG). Für öffentliche und viele private Dienste gelten zusätzlich die Barrierefreie-Informationstechnik-Verordnung (BITV 2.0) sowie die EN 301 549, die WCAG 2.1 AA abbildet; aktueller Best Practice ist WCAG 2.2. Die Prüfungen auf dieser Seite unterstützen eine dokumentierte Selbstbewertung – den Stand Ihrer Prüfung dokumentieren Sie selbst; keine Rechtsberatung.',
        'js' => ['pass' => 'bestanden','cvdH' => 'Simuliertes Farbensehen (exakte Berechnung)', 'cvdNote' => 'Farbweise LMS-Transformation mit denselben Matrizen wie die Engine; die Ein-Klick-Simulation im Kopf ist eine Browserfilter-Naeherung.',  'fail' => 'nicht bestanden', 'best' => 'Empfohlene Textfarbe auf diesem Hintergrund:', 'aAok' => 'AA ok', 'low' => 'weiter zu niedrig',
                 'apcaNote' => 'APCA: Entwurfsmetrik (WCAG 3), keine EAA-Rechtsgrundlage'],
    ],
    'es' => [
        'title' => 'Comprobador de contraste WCAG 2.2 y APCA',
        'desc'  => 'Comprueba la relación de contraste entre texto y fondo según WCAG 2.2 (AA/AAA) y APCA. Gratis, sin registro, para texto, interfaz y gráficos.',
        'h1' => 'Comprueba el contraste de tus colores',
        'lead' => 'Introduce el color de primer plano y de fondo y obtén al instante los valores según WCAG 2.2 (AA/AAA) y APCA, para texto, elementos de interfaz y objetos gráficos. Todo se calcula en tu navegador.',
        'faqH' => 'Preguntas frecuentes',
        'fg' => 'Color del texto', 'bg' => 'Color de fondo', 'swap' => 'Intercambiar',
        'prevNormal' => 'Texto normal (16&nbsp;px)', 'prevLarge' => 'Texto grande (24&nbsp;px)',
        'thH' => 'Umbrales de WCAG',
        'thP' => 'AA exige <strong>4,5:1</strong> en texto normal y <strong>3:1</strong> en texto grande (desde 24&nbsp;px, o desde 18&nbsp;px en negrita; equivale a 18&nbsp;pt / 14&nbsp;pt en negrita). AAA es más estricto: <strong>7:1</strong> y <strong>4,5:1</strong>. El ratio se calcula a partir de la luminancia relativa: <code>(Lclaro + 0.05) / (Loscuro + 0.05)</code>.',
        'apcaH' => 'APCA (borrador de WCAG&nbsp;3): solo orientativo',
        'apcaP' => 'También mostramos <strong>APCA Lc</strong> como lectura perceptual experimental. APCA es una métrica en <em>borrador de WCAG&nbsp;3</em> y <strong>no</strong> es la base legal de la EN&nbsp;301&nbsp;549 ni de la Directiva Europea de Accesibilidad: tómala como orientación y usa <strong>WCAG 2.2</strong> para el cumplimiento. Nuestra implementación de APCA es propia, sobre el modelo publicado 0.0.98G-4g, verificada con los vectores oficiales (tolerancia &lt;0,01).',
        'app' => 'Comprobar contraste',
        'feat' => ['ratio de contraste WCAG', 'verificación AA/AAA', 'comprobación de texto grande', 'elementos de interfaz (3:1)', 'color de texto recomendado'],
        'faq' => [
            ['¿Qué significa un valor Lc de APCA?', 'La APCA expresa la legibilidad como valor Lc. A grosso modo: Lc 60 es el mínimo para texto pequeño, Lc 75 es cómodo y Lc 90 es excelente. A diferencia de WCAG, la APCA distingue la dirección del brillo: texto claro sobre fondo oscuro se valora distinto.'],
            ['¿Qué valor aplica a los elementos de interfaz?', 'Para controles y objetos gráficos (iconos, bordes, foco) se exige un contraste mínimo de 3:1 (WCAG 2.2, criterio 1.4.11).'],
            ['¿Se comprueba toda la paleta?', 'Sí. Abre la matriz de contraste (accessibility-checker) para revisar todas las combinaciones a la vez.'],
        ],
        'localH' => 'Accesibilidad en la UE y España',
        'localP' => 'Desde el 28 de junio de 2025 se aplica el Acta Europea de Accesibilidad; España la transpone con la Ley 11/2023 y el Real Decreto 1074/2022. La norma de referencia es la UNE-EN 301 549 (que mapea WCAG 2.1 AA); el referente actual es WCAG 2.2. Referencia oficial y guías: OADIS (Real Patronato de Discapacidad). Lo que muestra esta página es una autoevaluación documentada, no asesoramiento jurídico.',
        'js' => ['pass' => 'cumple','cvdH' => 'Visión simulada (motor exacto)', 'cvdNote' => 'Transformación LMS por color con las mismas matrices del motor; la simulación de un clic de la cabecera es una aproximación por filtro.',  'fail' => 'no cumple', 'best' => 'Mejor color de texto sobre este fondo:', 'aAok' => 'AA ok', 'low' => 'sigue siendo bajo',
                 'apcaNote' => 'APCA: métrica en borrador (WCAG 3), no es base legal EAA'],
    ],
    // 料8 FR/PT-BR 成品草稿（key 与 DE/ES 一致）—— PENDING_NATIVE_REVIEW：须母语终审
    'fr' => [
        'title' => 'Vérificateur de contraste WCAG 2.2 et APCA',
        'desc'  => 'Contrôlez le rapport de contraste entre texte et arrière-plan selon WCAG 2.2 (AA/AAA) et l\'APCA. Gratuit, sans inscription, pour texte, interface et graphiques.',
        'h1' => 'Vérifiez le contraste de vos couleurs',
        'lead' => 'Saisissez les couleurs de premier plan et d\'arrière-plan et obtenez aussitôt les valeurs selon WCAG 2.2 (AA/AAA) et l\'APCA — pour le texte, les éléments d\'interface et les objets graphiques. Tout se calcule dans votre navigateur.',
        'faqH' => 'Questions fréquentes',
        'fg' => 'Couleur du texte', 'bg' => 'Couleur de fond', 'swap' => 'Inverser',
        'prevNormal' => 'Texte normal (16&nbsp;px)', 'prevLarge' => 'Grand texte (24&nbsp;px)',
        'thH' => 'Seuils WCAG',
        'thP' => 'AA exige <strong>4,5:1</strong> pour le texte courant et <strong>3:1</strong> pour le grand texte (à partir de 24&nbsp;px, ou 18&nbsp;px en gras ; soit 18&nbsp;pt / 14&nbsp;pt en gras). AAA est plus strict : <strong>7:1</strong> et <strong>4,5:1</strong>. Le rapport se calcule à partir de la luminance relative : <code>(L claire + 0,05) / (L sombre + 0,05)</code>.',
        'apcaH' => 'APCA (ébauche WCAG&nbsp;3) : à titre indicatif',
        'apcaP' => 'Nous affichons aussi <strong>APCA Lc</strong> comme lecture perceptuelle expérimentale. L\'APCA est une métrique de l\'<em>ébauche WCAG&nbsp;3</em> et <strong>non</strong> la base légale de l\'EN&nbsp;301&nbsp;549 ni de la directive européenne : prenez-la comme orientation et retenez <strong>WCAG 2.2</strong> pour la conformité. Notre implémentation APCA est autonome, fidèle au modèle publié 0.0.98G-4g, vérifiée sur les vecteurs officiels (tolérance &lt;0,01).',
        'app' => 'Vérificateur de contraste',
        'feat' => ['rapport de contraste WCAG', 'vérification AA/AAA', 'grand texte', 'éléments d\'interface (3:1)', 'couleur de texte recommandée'],
        'faq' => [
            ['Que signifie une valeur Lc en APCA ?', 'L\'APCA exprime la lisibilité en valeur Lc. En ordre de grandeur : Lc 60 est le minimum pour le petit texte courant, Lc 75 est confortable, Lc 90 est excellent. Contrairement à WCAG, l\'APCA tient compte du sens de la luminance — un texte clair sur fond sombre n\'est pas évalué de la même façon.'],
            ['Quelle valeur pour les éléments d\'interface ?', 'Pour les composants et objets graphiques (icônes, bordures, indicateur de focus), WCAG 2.2 exige un contraste minimal de 3:1 (critère 1.4.11).'],
            ['Vérifiez-vous toute la palette ?', 'Oui. Ouvrez la matrice de contraste (accessibility-checker) pour contrôler toutes les combinaisons d\'un coup.'],
        ],
        'localH' => 'Accessibilité numérique en France',
        'localP' => 'L\'obligation vient de l\'article 47 de la loi n°&nbsp;2005-102, déclinée par le <strong>RGAA 4.1</strong> (fondé sur l\'EN&nbsp;301&nbsp;549 / WCAG 2.1 AA) : ses 106 critères ne sont couverts qu\'à 20–40&nbsp;% par les outils automatiques — une vérification humaine reste nécessaire. Les manquements sont passibles de 7&nbsp;500&nbsp;€ par manquement (15&nbsp;000&nbsp;€ en cas de récidive) et l\'absence de déclaration d\'accessibilité jusqu\'à 25&nbsp;000&nbsp;€ ; le Défenseur des droits peut être saisi. Ces vérifications constituent une auto-évaluation documentée, pas un conseil juridique.',
        'js' => ['pass' => 'conforme','cvdH' => 'Vision simulée (moteur exact)', 'cvdNote' => 'Transformation LMS par couleur, mêmes matrices que le moteur ; la simulation en un clic de l‘en-tête est une approximation par filtre.',  'fail' => 'non conforme', 'best' => 'Meilleure couleur de texte sur ce fond :', 'aAok' => 'AA ok', 'low' => 'encore insuffisant',
                 'apcaNote' => 'APCA : métrique en ébauche (WCAG 3), sans valeur légale EAA'],
    ],
    'pt' => [
        'title' => 'Verificador de contraste WCAG 2.2 e APCA',
        'desc'  => 'Verifique a relação de contraste entre texto e fundo segundo WCAG 2.2 (AA/AAA) e APCA. Grátis, sem cadastro, para texto, interface e gráficos.',
        'h1' => 'Verifique o contraste das suas cores',
        'lead' => 'Informe as cores de primeiro plano e de fundo e veja na hora os valores por WCAG 2.2 (AA/AAA) e APCA — para texto, elementos de interface e objetos gráficos. Tudo roda no seu navegador.',
        'faqH' => 'Perguntas frequentes',
        'fg' => 'Cor do texto', 'bg' => 'Cor de fundo', 'swap' => 'Inverter',
        'prevNormal' => 'Texto normal (16&nbsp;px)', 'prevLarge' => 'Texto grande (24&nbsp;px)',
        'thH' => 'Limiares de WCAG',
        'thP' => 'AA exige <strong>4,5:1</strong> para texto comum e <strong>3:1</strong> para texto grande (a partir de 24&nbsp;px, ou 18&nbsp;px em negrito — equivale a 18&nbsp;pt / 14&nbsp;pt em negrito). AAA é mais rigoroso: <strong>7:1</strong> e <strong>4,5:1</strong>. O cálculo usa a luminância relativa: <code>(L clara + 0,05) / (L escura + 0,05)</code>.',
        'apcaH' => 'APCA (rascunho da WCAG&nbsp;3): só como referência',
        'apcaP' => 'Mostramos também o <strong>APCA Lc</strong> como leitura perceptual experimental. A APCA é uma métrica do <em>rascunho da WCAG&nbsp;3</em> e <strong>não</strong> é a base legal da EN&nbsp;301&nbsp;549 nem da diretriz europeia: use como orientação e fique com a <strong>WCAG&nbsp;2.2</strong> para conformidade. Nossa implementação da APCA é própria, sobre o modelo publicado 0.0.98G-4g, verificada contra os vetores oficiais (tolerância &lt;0,01).',
        'app' => 'Verificador de contraste',
        'feat' => ['relação de contraste WCAG', 'verificação AA/AAA', 'texto grande', 'elementos de interface (3:1)', 'cor de texto recomendada'],
        'faq' => [
            ['O que significa um valor Lc na APCA?', 'A APCA expressa a legibilidade como valor Lc. Como ordem de grandeza: Lc 60 é o mínimo para texto pequeno, Lc 75 é confortável e Lc 90 é excelente. Diferente da WCAG, a APCA leva em conta a direção do brilho: texto claro sobre fundo escuro é avaliado de forma diferente.'],
            ['Qual valor vale para elementos de interface?', 'Para controles e objetos gráficos (ícones, bordas, indicador de foco), a WCAG 2.2 exige contraste mínimo de 3:1 (critério 1.4.11).'],
            ['A paleta inteira é verificada?', 'Sim. Abra a matriz de contraste (accessibility-checker) para conferir todas as combinações de uma vez.'],
        ],
        'localH' => 'Acessibilidade no Brasil',
        'localP' => 'No Brasil, a LBI (Lei nº&nbsp;13.146/2015) e o e-MAG (Modelo de Acessibilidade em Governo Eletrônico — citado com atribuição, licença CC&nbsp;BY-SA&nbsp;3.0) orientam a acessibilidade digital; sites privados costumam publicar uma <em>Política de Acessibilidade</em> em vez da declaração europeia. Os valores numéricos de contraste são os mesmos em qualquer idioma. O que esta página oferece é autoavaliação documentada, não assessoria jurídica.',
        'js' => ['pass' => 'atende','cvdH' => 'Visão simulada (motor exato)', 'cvdNote' => 'Transformação LMS por cor, mesmas matrizes do motor; a simulação de um clique no cabeçalho é uma aproximação por filtro.',  'fail' => 'não atende', 'best' => 'Melhor cor de texto sobre este fundo:', 'aAok' => 'AA ok', 'low' => 'ainda baixo',
                 'apcaNote' => 'APCA: métrica em rascunho (WCAG 3), sem valor legal'],
    ],
    // 料9 JA/ZH 成品草稿——PENDING_NATIVE_REVIEW；数字全站精确口径（草稿≈2.5% 已升级）
    'jp' => [
        'title' => 'コントラスト比チェッカー（WCAG 2.2／APCA）',
        'desc'  => '文字色と背景色のコントラストを WCAG 2.2（AA/AAA）と APCA で確認。無料・登録不要。文字・UI要素・図形に対応。',
        'h1' => '色のコントラストを確かめる。',
        'lead' => '文字色と背景色を入力すると、WCAG 2.2（AA/AAA）と APCA の値がすぐに分かります。文字・UI要素・図形すべてに対応します。すべてブラウザ内で完結します。',
        'faqH' => 'よくある質問',
        'fg' => '文字色', 'bg' => '背景色', 'swap' => '入れ替え',
        'prevNormal' => '本文サイズの文字（16px）', 'prevLarge' => '大きな文字（24px）',
        'thH' => 'WCAG の基準値',
        'thP' => 'AA は本文の文字に <strong>4.5:1</strong>、大きな文字（24px 以上、または 18px の太字）に <strong>3:1</strong> を求めます。AAA は <strong>7:1</strong> と <strong>4.5:1</strong>。値は相対輝度から算出します：<code>(L1 + 0.05) / (L2 + 0.05)</code>。',
        'apcaH' => 'APCA（WCAG 3 草案）：参考値として',
        'apcaP' => '実験的な知見として <strong>APCA Lc</strong> も表示します。APCA は <em>WCAG 3 草案</em>の指標であり、EN 301 549 などの<strong>法定基準ではありません</strong>。補助的な参考として扱い、適合判定には <strong>WCAG 2.2</strong> を用いてください。本ツールの APCA は公開モデル 0.0.98G-4g の自作実装で、公式ベンチマーク（誤差 &lt;0.01）で検証済みです。',
        'app' => 'コントラスト比チェッカー',
        'feat' => ['WCAG コントラスト比', 'AA/AAA 判定', '大きな文字の判定', 'UI要素（3:1）', '推奨文字色の提示'],
        'faq' => [
            ['APCA の「Lc」とは何ですか？', 'Lc は視認性の値です。目安として、小さな本文なら Lc60 以上、Lc75 で快適、Lc90 で非常に良好です。WCAG と違い、明暗の向き（淡い背景に濃い文字か、その逆か）を区別します。'],
            ['UI要素の基準は？', 'アイコン・枠線・フォーカス枠などの図形要素は 3:1 以上が目安です（WCAG 2.2 非テキストのコントラスト）。'],
            ['パレット全体を調べられますか？', 'できます。コントラストマトリクス（accessibility-checker）で全組み合わせを一度に確認できます。'],
        ],
        'localH' => '日本の状況',
        'localP' => 'JIS X 8341-3:2016 は WCAG 2.1 AA に整合します。デジタル庁デザインシステムは文字サイズを問わず本文色を 4.5:1 以上に揃えるなど、WCAG より厳格に運用しています。当ページの判定は自己点検の資料としてご利用ください（法的助言ではありません）。',
        'js' => ['pass' => '適合', 'cvdH' => '色覚シミュレーション（精密計算）', 'cvdNote' => '色ごとのLMS変換はエンジンと同じ行列を使用。ヘッダーのワンクリック表示はブラウザフィルターの近似です。', 'fail' => '不適', 'best' => 'この背景での推奨文字色：', 'aAok' => 'AA ok', 'low' => 'まだ不足',
                 'apcaNote' => 'APCA：WCAG 3 草案の指標・法定基準外'],
    ],
    'cn' => [
        'title' => '对比度检测器（WCAG 2.2 / APCA）',
        'desc'  => '按 WCAG 2.2（AA/AAA）与 APCA 检测文字与背景对比度，免费、免注册，覆盖文字、界面元素与图形。',
        'h1' => '检测你的配色对比度',
        'lead' => '输入前景色与背景色，即时得到 WCAG 2.2（AA/AAA）与 APCA 数值，适用于文字、界面控件与图形对象。全部在你的浏览器中计算。',
        'faqH' => '常见问题',
        'fg' => '文字颜色', 'bg' => '背景颜色', 'swap' => '互换',
        'prevNormal' => '正文文字（16px）', 'prevLarge' => '大号文字（24px）',
        'thH' => 'WCAG 阈值',
        'thP' => 'AA 要求正文至少 <strong>4.5:1</strong>、大号文字（≥24px，或 ≥18px 加粗）至少 <strong>3:1</strong>；AAA 为 <strong>7:1</strong> 与 <strong>4.5:1</strong>。比值由相对亮度计算：<code>(L1 + 0.05) / (L2 + 0.05)</code>。',
        'apcaH' => 'APCA（WCAG 3 草案）：仅作参考',
        'apcaP' => '我们同时给出 <strong>APCA Lc</strong> 作为实验性感知读数。APCA 是 <em>WCAG 3 草案</em>指标，<strong>不是</strong>现行法定依据：仅作参考，合规判断请使用 <strong>WCAG 2.2</strong>。本站 APCA 为对公开模型 0.0.98G-4g 的自实现，已用官方基准向量校验（误差 &lt;0.01）。',
        'app' => '对比度检测器',
        'feat' => ['WCAG 对比度比值', 'AA/AAA 判定', '大号文字判定', '界面元素（3:1）', '建议文字色'],
        'faq' => [
            ['APCA 的 Lc 是什么？', 'Lc 表示可读性。大致参考：小正文 Lc 60 为下限、Lc 75 舒适、Lc 90 良好。与 WCAG 不同，APCA 区分明暗方向（浅底深字与深底浅字结果不同）。'],
            ['界面元素的标准是多少？', '图标、边框、聚焦框等图形对象，对比度至少 3:1（WCAG 2.2 非文本对比度）。'],
            ['能检测整组配色吗？', '能。打开对比度矩阵（accessibility-checker），一次查看全部组合。'],
        ],
        'localH' => '中国法规语境',
        'localP' => '《无障碍环境建设法》已于 2023-09-01 施行；GB/T 37668-2019 与 WCAG 2.1 AA 对齐，正文建议 4.5:1、图形元素 3:1。本页结果可作为你自行评估的可追溯记录，不构成法律意见。',
        'js' => ['pass' => '通过','cvdH' => '色觉模拟（精确计算）', 'cvdNote' => '逐色 LMS 变换，与引擎同一组矩阵；页头一键模拟为浏览器滤镜近似。',  'fail' => '未达标', 'best' => '该背景下的建议文字色：', 'aAok' => 'AA 达标', 'low' => '仍偏低',
                 'apcaNote' => 'APCA：WCAG 3 草案指标，非法定依据'],
    ],
    // 料9 繁簡對照（人工規範詞形）——PENDING_NATIVE_REVIEW
    'tw' => [
        'title' => '對比度檢測器（WCAG 2.2 / APCA）',
        'desc'  => '依 WCAG 2.2（AA/AAA）與 APCA 檢測文字與背景對比度，免費、免註冊，涵蓋文字、介面元素與圖形。',
        'h1' => '檢測你的配色對比度',
        'lead' => '輸入前景色與背景色，立即得到 WCAG 2.2（AA/AAA）與 APCA 數值，適用於文字、介面控件與圖形物件。全部在你的瀏覽器內計算。',
        'faqH' => '常見問題',
        'fg' => '文字顏色', 'bg' => '背景顏色', 'swap' => '互換',
        'prevNormal' => '正文文字（16px）', 'prevLarge' => '大型文字（24px）',
        'thH' => 'WCAG 閾值',
        'thP' => 'AA 要求正文至少 <strong>4.5:1</strong>、大型文字（≥24px，或 ≥18px 粗體）至少 <strong>3:1</strong>；AAA 為 <strong>7:1</strong> 與 <strong>4.5:1</strong>。比值由相對亮度計算：<code>(L1 + 0.05) / (L2 + 0.05)</code>。',
        'apcaH' => 'APCA（WCAG 3 草案）：僅供參考',
        'apcaP' => '我們同時顯示 <strong>APCA Lc</strong> 作為實驗性感知讀值。APCA 是 <em>WCAG 3 草案</em>指標，<strong>不是</strong>現行法規依據：請僅作參考，合規判斷使用 <strong>WCAG 2.2</strong>。本站 APCA 為對公開模型 0.0.98G-4g 的自行實作，已以官方基準向量驗證（誤差 &lt;0.01）。',
        'app' => '對比度檢測器',
        'feat' => ['WCAG 對比度比值', 'AA/AAA 判定', '大型文字判定', '介面元素（3:1）', '建議文字色'],
        'faq' => [
            ['APCA 的 Lc 是什麼？', 'Lc 表示可讀性。大致參考：小正文 Lc 60 為下限、Lc 75 舒適、Lc 90 良好。與 WCAG 不同，APCA 區分明暗方向（淺底深字與深底淺字結果不同）。'],
            ['介面元素的標準是多少？', '圖示、邊框、焦點框等圖形物件，對比度至少 3:1（WCAG 2.2 非文字對比）。'],
            ['能檢測整組配色嗎？', '能。開啟對比矩陣（accessibility-checker），一次檢視全部組合。'],
        ],
        'localH' => '無障礙規範脈絡（繁體中文）',
        'localP' => 'WCAG 2.1 AA 經 EN 301 549 成為歐盟法規依據；台灣則由 W3C 台灣社群推廣的《無障礙網頁 Developing》指引採用相同層級。本頁數值可作為你自行評估的可追溯紀錄，不構成認證或法律意見。',
        'js' => ['pass' => '通過','cvdH' => '色覺模擬（精確計算）', 'cvdNote' => '逐色 LMS 變換，與引擎同一組矩陣；頁頭一鍵模擬為瀏覽器濾鏡近似。',  'fail' => '未達標', 'best' => '此背景下的建議文字色：', 'aAok' => 'AA 達標', 'low' => '仍偏低',
                 'apcaNote' => 'APCA：WCAG 3 草案指標，非法定依據'],
    ],
    'ru' => [
        'title' => 'Проверка контраста (WCAG 2.2 / APCA)',
        'desc'  => 'Проверьте контраст текста и фона по WCAG 2.2 (AA/AAA) и APCA — бесплатно, без регистрации, для текста, UI-элементов и графики.',
        'h1' => 'Проверьте контраст цвета.',
        'lead' => 'Введите цвет текста и фон — сразу видите значения WCAG 2.2 (AA/AAA) и APCA для текста, UI-элементов и графики. Всё считается в браузере.',
        'faqH' => 'Частые вопросы',
        'fg' => 'Цвет текста', 'bg' => 'Цвет фона', 'swap' => 'Поменять',
        'prevNormal' => 'Обычный текст (16px)', 'prevLarge' => 'Крупный текст (24px)',
        'thH' => 'Пороги WCAG',
        'thP' => 'AA требует <strong>4.5:1</strong> для обычного текста и <strong>3:1</strong> для крупного (≥24px или 18px жирного). AAA — <strong>7:1</strong> и <strong>4.5:1</strong>. Считается по относительной светимости: <code>(L1 + 0.05) / (L2 + 0.05)</code>.',
        'apcaH' => 'APCA (проект WCAG 3): справочно',
        'apcaP' => 'Как экспериментальный ориентир показываем <strong>APCA Lc</strong>. APCA — метрика <em>черновика WCAG 3</em>, а <strong>не юридический стандарт</strong> вроде EN 301 549. Используйте её как дополнение, соответствие проверяйте по <strong>WCAG 2.2</strong>. Наша APCA — самостоятельная реализация опубликованной модели 0.0.98G-4g, проверенная на официальном бенчмарке (погрешность &lt;0.01).',
        'app' => 'Проверка контраста',
        'feat' => ['Контраст WCAG', 'Уровни AA/AAA', 'Крупный текст', 'UI-элементы (3:1)', 'Рекомендация цвета текста'],
        'faq' => [
            ['Что такое «Lc» в APCA?', 'Lc — величина различимости: ориентировочно ≥Lc60 для мелкого текста, Lc75 комфортно, Lc90 отлично. В отличие от WCAG, учитывает направление (тёмный по светлому или наоборот).'],
            ['Порог для UI-элементов?', 'Для иконок, рамок и контуров фокуса ориентир — 3:1 (нетекстовый контраст WCAG 2.2).'],
            ['Можно проверить всю палитру?', 'Да — матрица контрастов (accessibility-checker) показывает все комбинации сразу.'],
        ],
        'localH' => 'Локальный контекст',
        'localP' => 'ГОСТ Р 52872 и рекомендации Роскомнадзора ориентируются на WCAG; для госсайтов действует приказ №77-129 (цифровая доступность, гармонизация с WCAG 2.1 AA). Результаты страницы — материал самопроверки, не юридическая консультация.',
        'js' => ['pass' => 'Соответствует', 'cvdH' => 'Симуляция цветового зрения (точная модель)', 'cvdNote' => 'LMS-преобразование по каждому цвету — те же матрицы, что у движка; кнопка в шапке — приближение фильтром браузера.', 'fail' => 'Не проходит', 'best' => 'Рекомендуемый цвет текста на этом фоне:', 'aAok' => 'AA ok', 'low' => 'Пока мало',
                 'apcaNote' => 'APCA: метрика черновика WCAG 3, вне юридических требований'],
    ],
    'it' => [
        'title' => 'Verificatore di contrasto (WCAG 2.2 / APCA)',
        'desc'  => 'Controlla il contrasto tra testo e sfondo secondo WCAG 2.2 (AA/AAA) e APCA — gratis, senza registrazione, per testo, elementi UI e grafica.',
        'h1' => 'Verifica il contrasto dei colori.',
        'lead' => 'Inserisci colore del testo e sfondo: ottieni subito i valori WCAG 2.2 (AA/AAA) e APCA per testo, elementi UI e grafica. Tutto calcola nel browser.',
        'faqH' => 'Domande frequenti',
        'fg' => 'Colore testo', 'bg' => 'Colore sfondo', 'swap' => 'Scambia',
        'prevNormal' => 'Testo normale (16px)', 'prevLarge' => 'Testo grande (24px)',
        'thH' => 'Soglie WCAG',
        'thP' => 'AA richiede <strong>4.5:1</strong> per il testo normale e <strong>3:1</strong> per quello grande (≥24px o 18px grassetto). AAA è <strong>7:1</strong> e <strong>4.5:1</strong>. Il valore deriva dalla luminanza relativa: <code>(L1 + 0.05) / (L2 + 0.05)</code>.',
        'apcaH' => 'APCA (bozza WCAG 3): solo referenziale',
        'apcaP' => 'Come orientazione sperimentale mostriamo anche <strong>APCA Lc</strong>. APCA è una metrica della <em>bozza WCAG 3</em>, <strong>non uno standard legale</strong> come EN 301 549. Trattala come riferimento extra; per la conformità usa <strong>WCAG 2.2</strong>. La nostra APCA è un’implementazione autonoma del modello pubblicato 0.0.98G-4g, validata sul benchmark ufficiale (errore &lt;0.01).',
        'app' => 'Verificatore di contrasto',
        'feat' => ['Contrasto WCAG', 'Livelli AA/AAA', 'Testo grande', 'Elementi UI (3:1)', 'Testo consigliato sul fondo'],
        'faq' => [
            ['Cos’è “Lc” in APCA?', 'Lc è la misura di leggibilità: indicativamente ≥Lc60 per corpo piccolo, Lc75 confortevole, Lc90 ottimo. A differenza di WCAG distingue la polarità (scuro su chiaro o viceversa).'],
            ['Soglia per gli elementi UI?', 'Per icone, bordi e indicatori di focus l’orientamento è 3:1 (contrasto non testuale WCAG 2.2).'],
            ['Posso controllare tutta la palette?', 'Sì: la matrice di contrasto (accessibility-checker) copre tutte le combinazioni in un colpo.'],
        ],
        'localH' => 'Contesto locale',
        'localP' => 'In Italia la Legge Stanislao (L. 4/2004) e le linee guida AgID/EN 301 549 adottano WCAG 2.1 AA per la PA. I risultati di questa pagina servono come autoverifica documentata, non come consulenza legale.',
        'js' => ['pass' => 'CONFORME', 'cvdH' => 'Simulazione daltonica (motore esatto)', 'cvdNote' => 'Trasformazione LMS per colore, stesse matrici del motore; il toggle in testata è un’approssimazione con filtri browser.', 'fail' => 'NON CONFORME', 'best' => 'Colore testo consigliato su questo sfondo:', 'aAok' => 'AA ok', 'low' => 'Ancora insufficiente',
                 'apcaNote' => 'APCA: metrica bozza WCAG 3, fuori standard legali'],
    ],
    'kr' => [
        'title' => '명암비 검사기 (WCAG 2.2 / APCA)',
        'desc'  => '글자색과 배경 색의 명암비를 WCAG 2.2(AA/AAA)와 APCA로 확인 — 무료, 가입 없음, 텍스트·UI 요소·그래픽 모두 지원.',
        'h1' => '색 명암비를 확인하세요.',
        'lead' => '글자색과 배경색을 넣으면 WCAG 2.2(AA/AAA)와 APCA 값이 바로 나옵니다 — 텍스트, UI 요소, 그래픽 전부 해당돼요. 계산은 전부 브라우저 안에서 끝납니다.',
        'faqH' => '자주 묻는 질문',
        'fg' => '글자 색', 'bg' => '배경 색', 'swap' => '교체',
        'prevNormal' => '본문 크기 텍스트(16px)', 'prevLarge' => '큰 텍스트(24px)',
        'thH' => 'WCAG 기준값',
        'thP' => 'AA는 본문 텍스트 <strong>4.5:1</strong>, 큰 텍스트(≥24px 또는 굵게 18px) <strong>3:1</strong>을 요구합니다. AAA는 <strong>7:1</strong>과 <strong>4.5:1</strong>이에요. 값은 상대 광도로 계산합니다: <code>(L1 + 0.05) / (L2 + 0.05)</code>.',
        'apcaH' => 'APCA(WCAG 3 초안): 참고용',
        'apcaP' => '실험적 지표로 <strong>APCA Lc</strong>도 표시합니다. APCA는 <em>WCAG 3 초안</em> 지표일 뿐 EN 301 549 같은 <strong>법정 기준이 아닙니다</strong>. 보조 참고로만 쓰고, 적합 판정은 <strong>WCAG 2.2</strong>로 하세요. 본 도구의 APCA는 공개 모델 0.0.98G-4g 자체 구현이며 공식 벤치마크(오차 &lt;0.01)로 검증했습니다.',
        'app' => '명암비 검사기',
        'feat' => ['WCAG 명암비', 'AA/AAA 판정', '큰 텍스트 판정', 'UI 요소(3:1)', '추천 글자색 제시'],
        'faq' => [
            ['APCA의 “Lc”가 뭔가요?', 'Lc는 가독성 값이에요. 작은 본문은 Lc60 이상, Lc75면 편안함, Lc90은 매우 좋음입니다. WCAG와 달리 명암 방향(밝은 배경에 어두운 글자, 그 반대)을 구분합니다.'],
            ['UI 요소 기준은?', '아이콘·테두리·포커스 링 같은 그래픽 요소는 3:1 이상이 기준입니다 (WCAG 2.2 비텍스트 명암).'],
            ['팔레트 전체도 검사되나요?', '네 — 명암 행렬(accessibility-checker)에서 모든 조합을 한 번에 볼 수 있어요.'],
        ],
        'localH' => '국내 맥락',
        'localP' => '한국장애인차별금지법과 KWCAG 2.2가 WCAG 기반입니다. 이 페이지 결과는 자체 점검 자료이며 법률 조언이 아니에요.',
        'js' => ['pass' => '적합', 'cvdH' => '색각 시뮬레이션(정밀 계산)', 'cvdNote' => '색별 LMS 변환은 엔진과 같은 행렬을 씁니다. 헤더 원클릭 표시는 브라우저 필터 근사치예요.', 'fail' => '부적합', 'best' => '이 배경에서 추천 글자색:', 'aAok' => 'AA 적합', 'low' => '아직 부족',
                 'apcaNote' => 'APCA: WCAG 3 초안 지표, 법적 기준 아님'],
    ],
    'id' => [
        'title' => 'Pemeriksa Kontras (WCAG 2.2 / APCA)',
        'desc'  => 'Periksa kontras teks terhadap latar menurut WCAG 2.2 (AA/AAA) dan APCA — gratis, tanpa daftar, untuk teks, elemen UI, dan grafik.',
        'h1' => 'Periksa kontras warna.',
        'lead' => 'Masukkan warna teks dan latar — langsung terlihat angka WCAG 2.2 (AA/AAA) dan APCA untuk teks, elemen UI, dan grafik. Semuanya dihitung di peramban.',
        'faqH' => 'Tanya jawab',
        'fg' => 'Warna teks', 'bg' => 'Warna latar', 'swap' => 'Tukar',
        'prevNormal' => 'Teks ukuran normal (16px)', 'prevLarge' => 'Teks besar (24px)',
        'thH' => 'Ambang WCAG',
        'thP' => 'AA mensyaratkan <strong>4.5:1</strong> untuk teks normal dan <strong>3:1</strong> untuk teks besar (≥24px atau 18px tebal). AAA adalah <strong>7:1</strong> dan <strong>4.5:1</strong>. Angkanya dari luminansi relatif: <code>(L1 + 0.05) / (L2 + 0.05)</code>.',
        'apcaH' => 'APCA (draf WCAG 3): sekadar referensi',
        'apcaP' => 'Sebagai penanda eksperimental kami tampilkan pula <strong>APCA Lc</strong>. APCA adalah metrik <em>draf WCAG 3</em>, <strong>bukan standar hukum</strong> seperti EN 301 549. Perlakukan sebagai rujukan tambahan; untuk kepatuhan pakai <strong>WCAG 2.2</strong>. APCA kami implementasi mandiri model publik 0.0.98G-4g, terverifikasi pada benchmark resmi (galat &lt;0.01).',
        'app' => 'Pemeriksa Kontras',
        'feat' => ['Kontras WCAG', 'Penilaian AA/AAA', 'Teks besar', 'Elemen UI (3:1)', 'Saran warna teks'],
        'faq' => [
            ['Apa “Lc” pada APCA?', 'Lc mengukur keterbacaan: kira-kira ≥Lc60 untuk teks kecil, Lc75 nyaman, Lc90 sangat baik. Berbeda dari WCAG, Lc membedakan arah terang-gelap (teks gelap di latar terang atau sebaliknya).'],
            ['Ambang elemen UI?', 'Ikon, garis tepi, dan bingkai fokus berpatokan 3:1 (kontras non-teks WCAG 2.2).'],
            ['Bisa memeriksa seluruh palet?', 'Bisa. Matriks kontras (accessibility-checker) menampilkan semua kombinasi sekaligus.'],
        ],
        'localH' => 'Konteks lokal',
        'localP' => 'UU No. 8/2016 dan Permenkominfo mengarahkan aksesibilitas digital Indonesia ke WCAG 2.1 AA via standar ISO/IEC. Hasil halaman ini bahan pemeriksaan mandiri yang terdokumentasi — bukan nasihat hukum.',
        'js' => ['pass' => 'LULUS', 'cvdH' => 'Simulasi buta warna (mesin tepat)', 'cvdNote' => 'Transformasi LMS per warna memakai matriks yang sama dengan mesin; tombol di kepala halaman aproksimasi filter peramban.', 'fail' => 'BELUM LULUS', 'best' => 'Warna teks saran untuk latar ini:', 'aAok' => 'AA ok', 'low' => 'Masih kurang',
                 'apcaNote' => 'APCA: metrik draf WCAG 3, di luar standar hukum'],
    ],
];

function cld(array $d): string
{
    return '<script type="application/ld+json">' . json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}

/** C-15/H2：SSR 轨的 LCH 参考行与比值（与 JS ccLch 同一公式常数，PHP 侧独立现算） */
function cc_php_ratio(string $a, string $b): float
{
    $la = relativeLuminance($a); $lb = relativeLuminance($b);
    return round((max($la, $lb) + 0.05) / (min($la, $lb) + 0.05), 2);
}
function ccLchRowPhp(string $fg, string $bg): string
{
    $f = static function (string $hex): array {
        [$l, $c, $h] = rgb2oklch((int) hexdec(substr($hex, 0, 2)), (int) hexdec(substr($hex, 2, 2)), (int) hexdec(substr($hex, 4, 2)));
        return [round($l, 3), round($c, 3), (int) round($h)];
    };
    $a = $f($fg); $b = $f($bg);
    return '<div class="cc-lch"><span>' . strtoupper($fg) . ' L ' . number_format($a[0], 3) . ' · C ' . number_format($a[1], 3) . ' · H ' . $a[2] . '°</span>'
        . '<span>' . strtoupper($bg) . ' L ' . number_format($b[0], 3) . ' · C ' . number_format($b[1], 3) . ' · H ' . $b[2] . '°</span>'
        . '<a href="/color-scale/#p=' . strtolower($bg) . '">ΔL → /color-scale/</a></div>' . "\n";
}

/** C-16/H2：SSR 轨色盲模拟行——矩阵与 assets/colorvision.js L14-17 逐值同源（node/PHP 双向 parity 验证），零第二套算 */
function cc_php_sim(string $hex, string $type): string
{
    $n = (int) hexdec($hex);
    $s = static function (int $v): float { $v /= 255; return $v <= 0.04045 ? $v / 12.92 : pow(($v + 0.055) / 1.055, 2.4); };
    $enc = static function (float $v): int { $x = $v <= 0.0031308 ? $v * 12.92 : 1.055 * pow($v, 1 / 2.4) - 0.055; return max(0, min(255, (int) round($x * 255))); };
    $L = [$s((int)(($n >> 16) & 255)), $s((int)(($n >> 8) & 255)), $s((int)($n & 255))];
    if ($type === 'achromatopsia') {
        $g = $enc(0.2126 * $L[0] + 0.7152 * $L[1] + 0.0722 * $L[2]);
        return sprintf('%02X%02X%02X', $g, $g, $g);
    }
    $M = [
        'protanopia'   => [0.152286, 1.052583, -0.204868, 0.114503, 0.786281, 0.099216, -0.003882, -0.048116, 1.051998],
        'deuteranopia' => [0.367322, 0.860646, -0.227968, 0.280085, 0.672501, 0.047413, -0.011820, 0.042940, 0.968881],
        'tritanopia'   => [1.255528, -0.076749, -0.178779, -0.780455, 1.117877, 0.661924, 0.047676, -0.103945, 1.057269],
    ][$type];
    if (!is_array($M)) { return strtoupper($hex); }
    $o = [];
    for ($i = 0; $i < 3; $i++) { $o[] = $enc($M[$i * 3] * $L[0] + $M[$i * 3 + 1] * $L[1] + $M[$i * 3 + 2] * $L[2]); }
    return sprintf('%02X%02X%02X', $o[0], $o[1], $o[2]);
}
function ccCvdRowsPhp(string $fg, string $bg, string $lang = 'en'): string
{
    $J = CONTRAST_I18N[$lang]['js'] ?? CONTRAST_I18N['en']['js'];
    $out = '<div class="cc-cvd-wrap"><h3>' . h($J['cvdH'] ?? 'Simulated vision (exact engine)') . '</h3>' . "\n";
    foreach (['protanopia', 'deuteranopia', 'tritanopia', 'achromatopsia'] as $t) {
        $f = cc_php_sim($fg, $t); $b = cc_php_sim($bg, $t);
        $r = cc_php_ratio($f, $b);
        $lvl = $r >= 4.5 ? 'AA' : ($r >= 3 ? 'AA large' : 'FAIL');
        $out .= '<div class="cc-cvd" data-cvd-row="' . $t . '"><span>' . $t . '</span><span>#' . $f . ' on #' . $b . '</span><span>' . number_format($r, 2) . ':1 ' . $lvl . '</span></div>' . "\n";
    }
    return $out . '<p class="cc-cvd-note">' . h($J['cvdNote'] ?? 'Per-color LMS transform, same matrices as the engine; the header one-click sim is a browser-filter approximation.') . '</p></div>' . "\n";
}

/** H2 闸：结果面 LCH 行三轨互锁（JS 函数/SSR 行/scale 接线，删任一→点名） */
function contrast_gate(): int
{
    $bad = 0;
    $page = renderContrastChecker('en', 'https://www.analogouscolors.com');
    foreach (['function ccLch', 'ccLchRow(', 'class="cc-lch"', '/color-scale/#p=', 'noscriptNote'] as $mark) {
        if (strpos($page, $mark) === false && !($mark === 'noscriptNote' && strpos($page, 'computed server-side') !== false)) {
            echo "FAIL contrast@h2: missing [" . $mark . "]\n"; $bad++;
        }
    }
    // 锚：SSR 行数值锁（PHP 独立算，改常数即红）
    $row = ccLchRowPhp('222222', 'ffffff');
    if (strpos($row, '222222 L 0.252 · C 0.000') === false || strpos($row, 'FFFFFF L 1.000') === false) { echo "FAIL contrast@anchor: SSR row drifted [" . $row . "]\n"; $bad++; }
    // C-16/H1 全站一键模拟 chrome 三件（选择器/持久化键/SVG 滤镜子）＋近似声明文案
    foreach (['data-cvd-widget="site"', 'ac-cvd-mode', 'filter id="cvd-deuteranopia"', 'One-click approximation'] as $mark) {
        if (strpos($page, $mark) === false) { echo "FAIL contrast@h1-chrome: missing [" . $mark . "]\n"; $bad++; }
    }
    // C-16/H2 模拟行双轨（JS 函数体在页＋SSR 行＋golden 锚 15.91 灰不变性）
    foreach (['function ccCvdRows(', 'data-cvd-row="deuteranopia"', 'Simulated vision (exact engine)'] as $mark) {
        if (strpos($page, $mark) === false) { echo "FAIL contrast@h2-cvd: missing [" . $mark . "]\n"; $bad++; }
    }
    $cvd = ccCvdRowsPhp('222222', 'ffffff');
    if (strpos($cvd, '#222222 on #FFFFFF</span><span>15.91:1 AA') === false) { echo "FAIL contrast@cvd-anchor: rows drifted [" . mb_substr($cvd, 0, 160) . "]\n"; $bad++; }
    // 本族语纯度：深 locale 的模拟行标题须本族语（de 抽验，防英文混入面）
    $dePage = renderContrastChecker('de', 'https://www.analogouscolors.com');
    if (strpos($dePage, 'Simuliertes Farbensehen') === false) { echo "FAIL contrast@h2-l10n: de heading not localized\n"; $bad++; }
    return $bad;
}

// R3 详情页重做（总管驳回单①·四件套① T4 实证）：出货前硬门槛——默认就落到"真 UI 用例"预览
// （按钮填充/链接文字/输入框描边同一对色），不是裸两框；判定区(verdict)提到输入行正下方。12 语整件。
const CC_UI = [
    'en' => ['h' => 'See it as a real UI', 'btn' => 'Primary button', 'link' => 'Link text', 'field' => 'Input text', 'cap' => 'Button fill, link color and the field outline all run on this same pair — that is the ship-gate check.'],
    'de' => ['h' => 'In echter UI sehen', 'btn' => 'Primär-Button', 'link' => 'Linktext', 'field' => 'Feldtext', 'cap' => 'Button-Füllung, Linkfarbe und Feldrand laufen über dasselbe Wertepaar – das ist die Prüfung vor dem Livegang.'],
    'es' => ['h' => 'Véalo como UI real', 'btn' => 'Botón principal', 'link' => 'Texto de enlace', 'field' => 'Texto del campo', 'cap' => 'El relleno del botón, el color del enlace y el borde del campo usan este mismo par: esa es la comprobación antes de publicar.'],
    'fr' => ['h' => 'Voyez-le en vraie interface', 'btn' => 'Bouton principal', 'link' => 'Texte de lien', 'field' => 'Texte du champ', 'cap' => 'Le fond du bouton, la couleur du lien et la bordure du champ utilisent la même paire — c’est le contrôle avant mise en ligne.'],
    'pt' => ['h' => 'Veja como UI real', 'btn' => 'Botão principal', 'link' => 'Texto do link', 'field' => 'Texto do campo', 'cap' => 'Preenchimento do botão, cor do link e borda do campo usam o mesmo par — essa é a checagem antes de publicar.'],
    'ru' => ['h' => 'Смотрите как реальный UI', 'btn' => 'Основная кнопка', 'link' => 'Текст ссылки', 'field' => 'Текст поля', 'cap' => 'Заливка кнопки, цвет ссылки и рамка поля работают на этой же паре — это проверка перед релизом.'],
    'it' => ['h' => 'Vedilo come UI reale', 'btn' => 'Pulsante primario', 'link' => 'Testo del link', 'field' => 'Testo del campo', 'cap' => 'Riempimento del pulsante, colore del link e bordo del campo usano la stessa coppia: è il controllo prima del rilascio.'],
    'jp' => ['h' => '実UIで見る', 'btn' => '主ボタン', 'link' => 'リンク文字', 'field' => '入力テキスト', 'cap' => 'ボタンの塗り・リンク色・入力欄の縁はすべて同一の2色——リリース前の関門チェックです。'],
    'cn' => ['h' => '按真实 UI 来看', 'btn' => '主按钮', 'link' => '链接文字', 'field' => '输入框文字', 'cap' => '按钮填充、链接颜色与输入框描边全部走这一对色——出货前的硬门槛检查。'],
    'tw' => ['h' => '依真實 UI 檢視', 'btn' => '主按鈕', 'link' => '連結文字', 'field' => '輸入框文字', 'cap' => '按鈕填色、連結色與輸入框描邊全走這一對色——出貨前的硬門檻檢查。'],
    'kr' => ['h' => '실제 UI로 보기', 'btn' => '주 버튼', 'link' => '링크 텍스트', 'field' => '입력창 텍스트', 'cap' => '버튼 채움·링크 색·입력창 테두리가 모두 같은 쌍 — 출시 전 관문 검사입니다.'],
    'id' => ['h' => 'Lihat sebagai UI nyata', 'btn' => 'Tombol utama', 'link' => 'Teks tautan', 'field' => 'Teks isian', 'cap' => 'Isian tombol, warna tautan, dan garis kolom memakai pasangan yang sama — ini gerbang cek sebelum rilis.'],
];

function renderContrastChecker(string $lang = 'en', string $origin = ''): string
{
    if (!isset(CONTRAST_I18N[$lang])) { $lang = 'en'; }
    $L = localizeTypography(CONTRAST_I18N[$lang], $lang);
    $origin = $origin !== '' ? rtrim($origin, '/') : SITE_ORIGIN;
    $path = $lang === 'en' ? '/contrast/' : '/' . $lang . '/contrast/';
    $url = $origin . $path;

    $hreflang = '';
    foreach (array_intersect(BAKE_KEEP, array_keys(CONTRAST_I18N)) as $al) {
        $ap = $al === 'en' ? '/contrast/' : '/' . $al . '/contrast/';
        $hreflang .= '<link rel="alternate" hreflang="' . h(hrefAttr($al)) . '" href="' . h($origin . $ap) . '">' . "\n";
    }
    $hreflang .= '<link rel="alternate" hreflang="x-default" href="' . h($origin . '/contrast/') . '">';

    $webapp = cld(['@context'=>'https://schema.org','@type'=>'WebApplication','name'=>$L['app'],'url'=>$url,
        'inLanguage'=>$lang,'applicationCategory'=>'AccessibilityApplication','operatingSystem'=>'Any',
        'offers'=>['@type'=>'Offer','price'=>'0','priceCurrency'=>'USD'],'description'=>$L['desc'],
        'featureList'=>$L['feat']]);
    $faqArr = [];
    foreach ($L['faq'] as $f) { $faqArr[] = ['@type'=>'Question','name'=>$f[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f[1]]]; }
    $faq = cld(['@context'=>'https://schema.org','@type'=>'FAQPage','dateModified' => SCHEMA_BUILD_DATE, 'mainEntity'=>$faqArr]);

    $body = CC_CSS . "\n<main id=\"main\" class=\"wrap\">\n" . share_noscript($lang)
        . '<h1>' . h($L['h1']) . '</h1>' . "\n"
        . '<p class="lead">' . $L['lead'] . '</p>' . "\n"
        . '<div class="cc-tool">'
        .   '<div class="cc-fields">'
        .     '<label>' . h($L['fg']) . ' <input type="color" id="cc-fg-pick" value="#222222" aria-label="' . h($L['fg']) . ' picker"> <input type="text" id="cc-fg" value="#222222" maxlength="7" spellcheck="false" aria-label="' . h($L['fg']) . ' HEX"></label>'
        .     '<label>' . h($L['bg']) . ' <input type="color" id="cc-bg-pick" value="#ffffff" aria-label="' . h($L['bg']) . ' picker"> <input type="text" id="cc-bg" value="#FFFFFF" maxlength="7" spellcheck="false" aria-label="' . h($L['bg']) . ' HEX"></label>'
        .     '<button class="btn" id="cc-swap" type="button">' . h($L['swap']) . '</button>'
        .     '<button class="btn" id="cc-save" type="button" data-keep>' . h(SAVE_LABELS[$lang] ?? 'Save palette') . '</button>'
        .     '<button class="btn" id="cc-share" type="button">' . h(SHARE_LABELS[$lang] ?? 'Copy link') . '</button>'
        .   '</div>'
        .   '<div class="cc-out" id="cc-out"></div>'
        .   '<div class="cc-preview" id="cc-preview"><div class="cc-normal">' . $L['prevNormal'] . '</div><div class="cc-large">' . $L['prevLarge'] . '</div></div>'
        .   '<h2 class="cc-ui-h">' . h(CC_UI[$lang]['h'] ?? CC_UI['en']['h']) . '</h2>'
        .   '<div class="cc-ui" id="cc-ui">'
        .     '<button class="cc-ui-btn" type="button">' . h(CC_UI[$lang]['btn'] ?? CC_UI['en']['btn']) . '</button>'
        .     '<a class="cc-ui-link" href="#cc-ui">' . h(CC_UI[$lang]['link'] ?? CC_UI['en']['link']) . '</a>'
        .     '<span class="cc-ui-field">' . h(CC_UI[$lang]['field'] ?? CC_UI['en']['field']) . '</span>'
        .   '</div>'
        .   '<p class="cc-uicap">' . h(CC_UI[$lang]['cap'] ?? CC_UI['en']['cap']) . '</p>'
        .   '<noscript><div class="cc-ratio">' . number_format(cc_php_ratio('222222', 'ffffff'), 2) . ':1</div>'
        .   ccLchRowPhp('222222', 'ffffff')
         .   ccCvdRowsPhp('222222', 'ffffff', $lang)
        .   '<p>' . h($L['noscriptNote'] ?? 'JavaScript is off — this sample pair is computed server-side; live checking needs JS.') . '</p></noscript>'
        . '</div>' . "\n"
        . '<h2>' . h($L['thH']) . '</h2>'
        . '<p>' . $L['thP'] . '</p>'
        . '<h2>' . h($L['apcaH']) . '</h2>'
        . '<p>' . $L['apcaP'] . '</p>'
        . '<h2>' . h($L['localH']) . '</h2>' . "\n"
        . '<p>' . h($L['localP']) . '</p>'
        . '<h2>' . h($L['faqH']) . '</h2><div class="at-faq">'
        . implode('', array_map(static fn($f) => '<h3>' . h($f[0]) . '</h3><p>' . h($f[1]) . '</p>', $L['faq']))
        . '</div>'
        . '<script src="/assets/colorvision.js?v=' . ASSET_VERSION . '"></script>'
    . '<script src="/assets/apca.js?v=' . ASSET_VERSION . '"></script>'
        . '<script>(function(){var f=document.getElementById("cc-fg"),b=document.getElementById("cc-bg"),u=document.getElementById("cc-ui");if(!f||!b||!u)return;var btn=u.querySelector(".cc-ui-btn"),lk=u.querySelector(".cc-ui-link"),fd=u.querySelector(".cc-ui-field");function ap(){var fg=f.value||"#222222",bg=b.value||"#ffffff";if(btn){btn.style.background=fg;btn.style.color=bg;}if(lk){lk.style.color=fg;}if(fd){fd.style.borderColor=fg;fd.style.color=fg;}}f.addEventListener("input",ap);b.addEventListener("input",ap);ap();})();</script>'
        . '<script>window.KEEP_SOURCE=function(){var f=document.getElementById("cc-fg").value,b=document.getElementById("cc-bg").value;var ok=/^#?[0-9a-fA-F]{6}$/;if(!ok.test(f)||!ok.test(b))return null;return {name:"contrast pair "+f.replace("#","").toUpperCase()+"/"+b.replace("#","").toUpperCase(),hexes:["#"+f.replace("#","").toUpperCase(),"#"+b.replace("#","").toUpperCase()]};};</script>'
        . '<script src="/assets/keep.js?v=' . ASSET_VERSION . '"></script>'
        . "\n</main>\n"
        . str_replace('/*__CC_L__*/', 'var CC_L=' . json_encode($L['js'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ';', CC_JS);

    $o  = htmlHead($lang, $L['title'], $L['desc'], $url, $hreflang, $webapp . $faq . breadcrumbJsonLd($lang, $L['app'], $url), '', true);
    $o .= '<body data-slug="contrast" data-lang="' . h($lang) . '">' . "\n" . siteHeader($lang, 'contrast/', [], array_intersect(BAKE_KEEP, array_keys(CONTRAST_I18N))) . $body
        . '</body>' . "\n" . siteFooter($lang) . "\n</html>\n";
    return $o;
}

const CC_CSS = <<<'CSS'
<style>
.cc-fields{display:flex;gap:18px;flex-wrap:wrap;align-items:center}
.cc-fields label{display:inline-flex;gap:6px;align-items:center}
.cc-fields input[type=text]{font-family:ui-monospace,Menlo,Consolas,monospace;text-transform:uppercase;width:96px;padding:6px}
.cc-fields input[type=color]{width:48px;height:34px;border:0;background:none;padding:0;cursor:pointer}
.cc-preview{margin:16px 0;padding:22px;border-radius:12px;border:1px solid var(--line,#ddd)}
.cc-ui-h{margin:20px 0 6px;font-size:1.05rem}
.cc-ui{display:flex;gap:16px;align-items:center;flex-wrap:wrap;padding:18px 20px;border:1px solid var(--line,#ddd);border-radius:12px;background:#fff}
.cc-ui-btn{border:0;border-radius:8px;padding:10px 16px;font-weight:650;font-size:.95rem;cursor:pointer}
.cc-ui-link{text-decoration:underline;font-size:.95rem}
.cc-ui-field{border:1.5px solid #222;border-radius:8px;padding:8px 12px;font-size:.9rem;background:#fff}
.cc-uicap{font-size:.85rem;color:var(--muted,#57606a);margin-top:6px}
.cc-normal{font-size:1rem;margin-bottom:8px}.cc-large{font-size:1.5rem;font-weight:700}
.cc-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:10px;margin-top:10px}
.cc-badge{border-radius:8px;padding:10px;border:1px solid var(--line,#ddd)}
.cc-badge b{font-family:ui-monospace,Menlo,Consolas,monospace;font-size:1.1rem}
.pass{color:#116c2b;font-weight:700}.fail{color:#b00020;font-weight:700}
.cc-ratio{font-size:1.4rem;font-weight:800;margin:6px 0}
.cc-cvd-wrap{margin:10px 0;border-top:1px dashed var(--line,#ddd);padding-top:6px}
.cc-cvd-wrap h3{margin:4px 0 6px;font-size:1rem}
.cc-cvd{display:flex;flex-wrap:wrap;gap:12px;padding:3px 0;font-size:.9rem}
.cc-cvd span:nth-child(2){font-family:ui-monospace,Menlo,Consolas,monospace}
.cc-cvd-note{font-size:.8rem;color:#666;margin:4px 0 0}
</style>
CSS;

const CC_JS = <<<'JS'
<script>
/*__CC_L__*/
(function(){
/*CC-CORE-START*/
function cc2rgb(h){h=(h||'').replace('#','').trim();if(h.length===3)h=h.split('').map(function(c){return c+c;}).join('');if(!/^[0-9a-fA-F]{6}$/.test(h))return null;var n=parseInt(h,16);return[(n>>16)&255,(n>>8)&255,n&255];}
function cclin(c){c/=255;return c<=0.04045?c/12.92:Math.pow((c+0.055)/1.055,2.4);}
function ccLum(hex){var r=cc2rgb(hex);if(!r)return null;return 0.2126*cclin(r[0])+0.7152*cclin(r[1])+0.0722*cclin(r[2]);}
function ccLch(hex){var c=cc2rgb(hex);if(!c)return null;var f=function(x){x/=255;return x<=0.04045?x/12.92:Math.pow((x+0.055)/1.055,2.4);};
 var R=f(c[0]),G=f(c[1]),B=f(c[2]);
 var l=Math.cbrt(0.4122214708*R+0.5363325363*G+0.0514459929*B);
 var m=Math.cbrt(0.2119034982*R+0.6806995451*G+0.1073969566*B);
 var s=Math.cbrt(0.0883024619*R+0.2817188376*G+0.6299787005*B);
 var L=0.2104542553*l+0.7936177850*m-0.0040720468*s;
 var A=1.9779984951*l-2.4285922050*m+0.4505937099*s;
 var Bb=0.0259040371*l+0.7827717662*m-0.8086757660*s;
 return [Math.round(L*1000)/1000,Math.round(Math.sqrt(A*A+Bb*Bb)*1000)/1000,Math.round((Math.atan2(Bb,A)*180/Math.PI+360)%360*10)/10];}
/*CC-LCH-REF-START*/
function ccLchRow(fg,bg){var a=ccLch(fg),b=ccLch(bg);if(!a||!b)return '';
 return '<div class="cc-lch"><span>'+fg.slice(1).toUpperCase()+' L '+a[0].toFixed(3)+' · C '+a[1].toFixed(3)+' · H '+a[2]+'&deg;</span><span>'+bg.slice(1).toUpperCase()+' L '+b[0].toFixed(3)+' · C '+b[1].toFixed(3)+' · H '+b[2]+'&deg;</span><a href="/color-scale/#p='+bg.slice(1).toLowerCase()+'"> &Delta;L &rarr; /color-scale/</a></div>';
}
function ccRatio(fg,bg){var a=ccLum(fg),b=ccLum(bg);if(a===null||b===null)return null;var hi=Math.max(a,b),lo=Math.min(a,b);return (hi+0.05)/(lo+0.05);}
function ccPass(r){return {aaNormal:r>=4.5,aaLarge:r>=3,aaaNormal:r>=7,aaaLarge:r>=4.5};}
/*C-16 H2 模拟态比值行——ColorVision 同源引擎（矩阵见 colorvision.js L14-17）*/
function ccCvdRows(fg,bg){if(!window.ColorVision)return '';var out='',T=['protanopia','deuteranopia','tritanopia','achromatopsia'];
 for(var i=0;i<T.length;i++){var t=T[i],f=ColorVision.simulate(fg,t),b=ColorVision.simulate(bg,t);if(!f||!b)continue;
  var rr=Math.round(ColorVision.contrast(f,b)*100)/100,lvl=rr>=4.5?'AA':(rr>=3?'AA large':'FAIL');
  out+='<div class="cc-cvd" data-cvd-row="'+t+'"><span>'+t+'</span><span>'+f+' on '+b+'</span><span>'+rr.toFixed(2)+':1 '+lvl+'</span></div>';}
 return out?'<div class="cc-cvd-wrap"><h3>'+(CC_L.cvdH||'Simulated vision (exact engine)')+'</h3>'+out+'<p class="cc-cvd-note">'+(CC_L.cvdNote||'Per-color LMS transform, same matrices as the engine; the header one-click sim is a browser-filter approximation.')+'</p></div>':'';}
/*CC-CORE-END*/
function get(id){return document.getElementById(id);}
function norm(v){var h=(v||'').replace('#','').trim();if(/^[0-9a-fA-F]{3}$/.test(h))h=h.split('').map(function(c){return c+c;}).join('');return /^[0-9a-fA-F]{6}$/.test(h)?('#'+h.toUpperCase()):null;}
function badge(label,ok){return '<div class="cc-badge">'+label+'<br>'+(ok?'<span class="pass">'+CC_L.pass+'</span>':'<span class="fail">'+CC_L.fail+'</span>')+'</div>';}
function render(){var fg=norm(get('cc-fg').value);var bg=norm(get('cc-bg').value);if(!fg||!bg){get('cc-out').innerHTML='';return;}
 var r=ccRatio(fg,bg);var p=ccPass(r);
 get('cc-preview').style.background=bg;get('cc-preview').style.color=fg;
 var rec=r>=0;var wR=ccRatio('#FFFFFF',bg),bR=ccRatio('#000000',bg);var recText=wR>=bR?'#FFFFFF':'#000000';var recR=Math.max(wR,bR);
   get('cc-out').innerHTML='<div class="cc-ratio">'+r.toFixed(2)+':1</div>'
    +ccLchRow(fg,bg)
   +(window.APCA?('<div style="margin:6px 0">APCA Lc <b>'+APCA.contrastAPCA(fg,bg).toFixed(1)+'</b> · '+APCA.grade(APCA.contrastAPCA(fg,bg))+' <span style="color:#666;font-size:.85rem">('+CC_L.apcaNote+')</span></div>'):'')
   +'<div class="cc-grid">'+badge('AA normal (4.5)',p.aaNormal)+badge('AA large (3)',p.aaLarge)+badge('AAA normal (7)',p.aaaNormal)+badge('AAA large (4.5)',p.aaaLarge)+'</div>'
   +ccCvdRows(fg,bg)
   +'<p>'+CC_L.best+' <b>'+recText+'</b> ('+recR.toFixed(2)+':1)'+(recR>=4.5?' — <span class="pass">'+CC_L.aAok+'</span>':' — <span class="fail">'+CC_L.low+'</span>')+'</p>'
  +'<p><code>color:'+fg+'; background:'+bg+';</code></p>';
}
['cc-fg','cc-bg'].forEach(function(id){get(id).addEventListener('input',function(){var v=norm(this.value);if(v){if(id==='cc-fg')get('cc-fg-pick').value=v.toLowerCase();else get('cc-bg-pick').value=v.toLowerCase();}render();});});
get('cc-fg-pick').addEventListener('input',function(){get('cc-fg').value=this.value.toUpperCase();render();});
get('cc-bg-pick').addEventListener('input',function(){get('cc-bg').value=this.value.toUpperCase();render();});
get('cc-swap').addEventListener('click',function(){var a=get('cc-fg').value;get('cc-fg').value=get('cc-bg').value;get('cc-bg').value=a;get('cc-fg-pick').value=norm(get('cc-fg').value)||'#000000';get('cc-bg-pick').value=norm(get('cc-bg').value)||'#000000';render();});
(function(){var sh=get('cc-share');if(!sh)return;sh.addEventListener('click',function(){var f=norm(get('cc-fg').value),b=norm(get('cc-bg').value);if(!f||!b)return;var u=location.origin+location.pathname+'?fg='+f.slice(1).toUpperCase()+'&bg='+b.slice(1).toUpperCase();function ok(){var old=sh.textContent;sh.textContent='\\u2713';setTimeout(function(){sh.textContent=old;},1200);}if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(u).then(ok,function(){});}else{var t=document.createElement('textarea');t.value=u;document.body.appendChild(t);t.select();try{document.execCommand('copy');ok();}catch(e){}document.body.removeChild(t);}});})();
(function(){try{var q=new URLSearchParams(location.search);var f=norm(q.get('fg')||'');var b=norm(q.get('bg')||'');if(f){get('cc-fg').value=f;get('cc-fg-pick').value=f.toLowerCase();}if(b){get('cc-bg').value=b;get('cc-bg-pick').value=b.toLowerCase();}}catch(e){}})();
render();
})();
</script>
JS;

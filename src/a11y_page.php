<?php
declare(strict_types=1);
/**
 * /color-blindness/ —— 色盲安全配色检查器（多语 en/de/es）。输入一组色，模拟红绿/蓝黄/全色盲下所见，
 * 标记不可分辨色对（Machado 2009 矩阵 + CIELAB ΔE，确定性数学）。
 * 文案源：料7 cdb.*（name 一手成品草稿）—— **PENDING_NATIVE_REVIEW：上线前须母语终审，非终稿**。
 * 数字口径全站统一（质检①）：全球 2.59%（男 4.38%/女 0.64%，AAO 2025）；1/12(≈8%) 仅限北欧裔男、署名 NEI。
 */
require_once __DIR__ . '/render.php';

const CDB_I18N = [
    'en' => [
        'title' => 'Color Blindness & Safe Palette Checker',
        'desc'  => 'See any palette through protanopia, deuteranopia, tritanopia and achromatopsia, and get flagged which color pairs are indistinguishable for color-blind users. Objective color simulation, free, no signup.',
        'h1' => 'How your palette looks with color blindness',
        'lead' => 'Show your colors as people with protanopia, deuteranopia or tritanopia perceive them — and flag the pairs you should not rely on color alone to separate.',
        'whyH' => 'Why this matters',
        'whyP' => 'Colour vision deficiency affects about 2.59% of people worldwide (roughly 4.38% of men, 0.64% of women; AAO Journal 2025 meta-analysis) — and up to about 1 in 12 men (~8%) of Northern European descent (U.S. NEI). Charts, status colors, and brand systems that rely only on red/green hue become ambiguous for them. (Prevalence, not incidence; mostly inherited; varies by ancestry; population stats, not medical advice.) A palette is colorblind-safe when its colors stay separated (large CIELAB ΔE) in every simulation above — not just in normal vision.',
        'faqH' => 'FAQ',
        'faq' => [
            ['How common is color blindness?', 'Common: about 2.59% of people worldwide (men ~4.38%, women ~0.64%; AAO Journal 2025 meta-analysis), and roughly 1 in 12 men (~8%) of Northern European descent (U.S. NEI). Deuteranomaly (weakened green perception) is the most common form; tritanopia (blue weakness) is far rarer.'],
            ['Which form is most common?', 'Deuteranomaly — an attenuated green perception — is by far the most frequent; blue–yellow deficiency (tritanopia) is much rarer.'],
            ['Is the simulation exact?', 'The simulation tracks perception closely (published dichromacy matrices, Machado et al. 2009) but it is not a diagnosis. For binding statements, test with a specialist and with real users.'],
        ],
        'marketH' => 'Accessible design in the EU',
        'marketP' => 'Accessible design does not convey information through color alone (WCAG SC 1.4.1). Reinforce critical states with text, icons or patterns — a requirement direction under EN 301 549 for services in scope of the European Accessibility Act.',
        'app' => 'Color Blindness Palette Checker',
        'feat' => ['Protanopia / deuteranopia / tritanopia / achromatopsia simulation', 'Indistinguishable-pair detection', 'Colorblind-safe palette check'],
        'js' => ['palLabel' => 'Palette (HEX per line)', 'normal' => 'Normal vision', 'types' => ['Protanopia (no red)', 'Deuteranopia (no green)', 'Tritanopia (no blue)', 'Achromatopsia (no color)'],
                 'need2' => 'Enter at least 2 HEX colors.', 'bad' => 'indistinguishable pairs —',
                 'msgWarn' => 'Some pairs are unsafe — see warnings above. Add lightness/saturation separation or use redundant cues (shape, label, pattern).',
                 'msgOk' => 'This palette stays distinguishable across all simulated types.'],
    ],
    'de' => [
        'title' => 'Farbfehlsichtigkeit simulieren – Protanopie, Deuteranopie, Tritanopie',
        'desc'  => 'Simulieren Sie Ihre Palette für die gängigen Formen der Rot-Grün- und Blau-Schwäche und erkennen Sie, welche Farben ununterscheidbar werden. Kostenlos, ohne Anmeldung.',
        'h1' => 'So sieht Ihre Palette mit Farbfehlsichtigkeit aus',
        'lead' => 'Zeigen Sie Ihre Farben so, wie sie Menschen mit Protanopie, Deuteranopie oder Tritanopie wahrnehmen – und markieren Sie die Paare, die Sie besser nicht allein über Farbe unterscheidbar machen.',
        'whyH' => 'Warum das zählt',
        'whyP' => 'Farbfehlsichtigkeit betrifft weltweit rund 2,59 % der Bevölkerung (Männer ~4,38 %, Frauen ~0,64 %; Metaanalyse im AAO Journal 2025) – und bei Männern nordeuropäischer Herkunft bis zu etwa jeden zwölften (~8 %; US-amerikanische Gesundheitsbehörde NEI). Diagramme, Statusfarben und Markensysteme, die nur auf Rot/Grün-Tonunterschiede setzen, werden für diese Menschen mehrdeutig. (Prävalenz, nicht Inzidenz; meist erblich; variiert nach Herkunft; Bevölkerungsstatistik, keine medizinische Beratung.) Eine Palette ist farbsicher, wenn ihre Töne in allen Simulationen oben klar getrennt bleiben (großes CIELAB-ΔE) – nicht nur im Normalsehen.',
        'faqH' => 'Häufige Fragen',
        'faq' => [
            ['Wie verbreitet ist Farbfehlsichtigkeit?', 'Weltweit betrifft sie etwa 2,59 % der Bevölkerung (Männer ~4,38 %, Frauen ~0,64 %; AAO Journal 2025). Bei Männern nordeuropäischer Herkunft ist etwa jeder zwölfte betroffen (~8 %; Schätzung des US-amerikanischen NEI). Die Deuteranomalie – eine abgeschwächte Grünwahrnehmung – ist die häufigste Form; die Blau-Schwäche (Tritanopie) ist deutlich seltener.'],
            ['Welche Form ist am häufigsten?', 'Die Deuteranomalie – eine abgeschwächte Grünwahrnehmung – ist die häufigste Form, deutlich seltener ist die Blau-Schwäche (Tritanopie).'],
            ['Ist die Simulation exakt?', 'Die Simulation bildet die Wahrnehmung gut nach (veröffentlichte Dichromasie-Matrizen, Machado et al. 2009), ist aber keine Diagnose. Für verbindliche Aussagen zählt ein Test bei einer Fachperson.'],
        ],
        'marketH' => 'Barrierefreie Gestaltung in der EU',
        'marketP' => 'Barrierefreie Gestaltung verzichtet darauf, Information allein über Farbe zu vermitteln (WCAG Erfolgskriterium 1.4.1). Prüfen Sie kritische Zustände zusätzlich mit Muster, Text oder Icon – die Richtung verlangt die EN 301 549 für Dienste des European Accessibility Act.',
        'app' => 'Checker für farbfehlsichtige Paletten',
        'feat' => ['Simulation von Protanopie, Deuteranopie, Tritanopie, Achromatopsie', 'Erkennung nicht unterscheidbarer Paare', 'Prüfung auf farbsichere Palette'],
        'js' => ['palLabel' => 'Palette (ein HEX pro Zeile)', 'normal' => 'Normals Farbsehen', 'types' => ['Protanopie (kein Rot)', 'Deuteranopie (kein Grün)', 'Tritanopie (kein Blau)', 'Achromatopsie (keine Farbe)'],
                 'need2' => 'Geben Sie mindestens zwei HEX-Farben ein.', 'bad' => 'nicht unterscheidbare Paare –',
                 'msgWarn' => 'Einige Paare sind problematisch – siehe Warnungen oben. Erzeugen Sie Trennung über Helligkeit/Sättigung oder nutzen Sie zusätzliche Kodierung (Form, Beschriftung, Muster).',
                 'msgOk' => 'Diese Palette bleibt über alle simulierten Typen unterscheidbar.'],
    ],
    'es' => [
        'title' => 'Simulador de daltonismo – protanopía, deuteranopía, tritanopía',
        'desc'  => 'Simula tu paleta para las formas más comunes de daltonismo y detecta qué colores dejan de distinguirse. Gratis, en el navegador y sin registro.',
        'h1' => 'Así se ve tu paleta con daltonismo',
        'lead' => 'Muestra tus colores tal como los perciben personas con protanopía, deuteranopía o tritanopía, y detecta las parejas que no conviene diferenciar solo con color.',
        'whyH' => 'Por qué importa',
        'whyP' => 'La deficiencia en la visión del color afecta a alrededor del 2,59 % de la población mundial (hombres ~4,38 %, mujeres ~0,64 %; metaanálisis AAO Journal 2025) y, entre hombres de ascendencia del norte de Europa, a cerca de 1 de cada 12 (~8 %; instituto estadounidense NEI). Gráficos, colores de estado y sistemas de marca que dependen solo del matiz rojo/verde se vuelven ambiguos para ellas. (Prevalencia, no incidencia; mayormente hereditaria; varía según ascendencia; estadística poblacional, no consejo médico.) Una paleta es segura para daltonismo cuando sus colores siguen separados (gran ΔE CIELAB) en todas las simulaciones de arriba, no solo en la visión normal.',
        'faqH' => 'Preguntas frecuentes',
        'faq' => [
            ['¿Es frecuente el daltonismo?', 'Muy frecuente: alrededor del 2,59 % de la población mundial (hombres ~4,38 %, mujeres ~0,64 %; metaanálisis AAO Journal 2025); entre hombres de ascendencia del norte de Europa, cerca de 1 de cada 12 (~8 %; según el instituto estadounidense NEI). La deuteranomalía –una percepción atenuada del verde– es la forma más común; la tritanopía es mucho más rara.'],
            ['¿Cuál es la forma más común?', 'La deuteranomalía –una percepción atenuada del verde– es la más frecuente; la tritanopía (dificultad con el azul) es mucho más rara.'],
            ['¿La simulación es exacta?', 'La simulación aproxima bien la percepción (matrices de dicromatía publicadas, Machado et al. 2009), pero no es un diagnóstico. Para una valoración fiable, acude a un profesional.'],
        ],
        'marketH' => 'Diseño accesible en la UE',
        'marketP' => 'Un diseño accesible no transmite información solo con color (criterio WCAG 1.4.1). Refuerza los estados críticos con texto, icono o patrón: es la dirección que marca la UNE-EN 301 549 para los servicios del Acta Europea de Accesibilidad.',
        'app' => 'Comprobador de paletas para daltonismo',
        'feat' => ['simulación de protanopía, deuteranopía, tritanopía y acromatopsia', 'detección de pares indistinguibles', 'verificación de paleta segura para daltonismo'],
        'js' => ['palLabel' => 'Paleta (un HEX por línea)', 'normal' => 'Visión normal', 'types' => ['Protanopía (sin rojo)', 'Deuteranopía (sin verde)', 'Tritanopía (sin azul)', 'Acromatopsia (sin color)'],
                 'need2' => 'Introduce al menos 2 colores HEX.', 'bad' => 'pares indistinguibles —',
                 'msgWarn' => 'Hay parejas poco seguras: mira los avisos de arriba. Añade separación de luminosidad/saturación o usa indicios redundantes (forma, etiqueta, patrón).',
                 'msgOk' => 'Esta paleta sigue siendo distinguible en todos los tipos simulados.'],
    ],
    // 料8 FR/PT-BR 成品草稿—— PENDING_NATIVE_REVIEW：须母语终审；流行率统一全站精确口径 2.59/4.38/0.64
    'fr' => [
        'title' => 'Simulateur de daltonisme — protanopie, deutéranopie, tritanopie',
        'desc'  => 'Simulez votre palette pour les formes courantes de daltonisme et repérez les couleurs qui cessent de se distinguer. Gratuit, sans inscription, dans votre navigateur.',
        'h1' => 'À quoi ressemble votre palette en cas de daltonisme',
        'lead' => 'Affichez vos couleurs telles que les perçoivent les personnes atteintes de protanopie, deutéranopie ou tritanopie, et repérez les paires qu\'il ne faut pas distinguer par la couleur seule.',
        'whyH' => 'Pourquoi c\'est important',
        'whyP' => 'La déficience de la vision des couleurs touche environ 2,59 % de la population mondiale (hommes ~4,38 %, femmes ~0,64 % ; méta-analyse AAO Journal 2025) — et jusqu\'à environ 1 homme sur 12 (~8 %) d\'ascendance nord-européenne (institut américain NEI). Graphiques, couleurs d\'état et systèmes de marque qui reposent uniquement sur la teinte rouge/verte deviennent ambigus pour ces personnes. (Prévalence, non incidence ; majoritairement héréditaire ; varie selon l\'ascendance ; statistique de population, pas un avis médical.) Une palette est sûre quand ses teintes restent séparées (grand ΔE CIELAB) dans toutes les simulations ci-dessus — pas seulement en vision normale.',
        'faqH' => 'Questions fréquentes',
        'faq' => [
            ['Le daltonisme est-il fréquent ?', 'Oui : environ 2,59 % de la population mondiale (hommes ~4,38 %, femmes ~0,64 % ; méta-analyse AAO Journal 2025) ; parmi les hommes d\'ascendance nord-européenne, environ 1 sur 12 (~8 %, institut américain NEI). La deutéranomalie — une perception atténuée du vert — est la forme la plus courante ; la tritanopie est bien plus rare.'],
            ['Quelle forme est la plus fréquente ?', 'La deutéranomalie — une perception atténuée du vert — est la plus courante ; la tritanopie (difficulté avec le bleu) est bien plus rare.'],
            ['La simulation est-elle exacte ?', 'Elle approche fidèlement la perception (matrices de dichromatisme publiées, Machado et al. 2009), mais ne constitue pas un diagnostic. Pour une évaluation fiable, consultez un professionnel.'],
        ],
        'marketH' => 'Accessibilité en France',
        'marketP' => 'Une conception accessible n\'utilise jamais la couleur comme seul indice (WCAG 1.4.1) : renforcez les états critiques par du texte, une icône ou un motif. Référentiel national : le RGAA, fondé sur l\'EN 301 549 / WCAG 2.1 AA ; le Défenseur des droits peut être saisi en cas de manquement.',
        'app' => 'Simulateur de daltonisme pour palettes',
        'feat' => ['simulation protanopie / deutéranopie / tritanopie / achromatopsie', 'détection des paires indistinguables', 'contrôle de palette sûre pour le daltonisme'],
        'js' => ['palLabel' => 'Palette (un HEX par ligne)', 'normal' => 'Vision normale', 'types' => ['Protanopie (sans rouge)', 'Déutéranopie (sans vert)', 'Tritanopie (sans bleu)', 'Achromatopsie (sans couleur)'],
                 'need2' => 'Saisissez au moins 2 couleurs HEX.', 'bad' => 'paires indistinguables —',
                 'msgWarn' => 'Certaines paires sont à risque — voir les avertissements ci-dessus. Ajoutez une séparation de luminosité/saturation ou des indices redondants (forme, étiquette, motif).',
                 'msgOk' => 'Cette palette reste distinguable pour tous les types simulés.'],
    ],
    'pt' => [
        'title' => 'Simulador de daltonismo — protanopia, deuteranopia, tritanopia',
        'desc'  => 'Simule sua paleta para as formas mais comuns de daltonismo e veja quais cores deixam de se distinguir. Grátis, sem cadastro, no seu navegador.',
        'h1' => 'Como sua paleta aparece para quem tem daltonismo',
        'lead' => 'Mostre suas cores como são percebidas por pessoas com protanopia, deuteranopia ou tritanopia, e identifique os pares que você não deve diferenciar só pela cor.',
        'whyH' => 'Por que isso importa',
        'whyP' => 'A deficiência na visão de cores afeta cerca de 2,59% da população mundial (homens ~4,38%, mulheres ~0,64%; meta-análise do AAO Journal 2025) — e até cerca de 1 em cada 12 homens de ascendência do norte da Europa (~8%; instituto americano NEI). Gráficos, cores de estado e sistemas de marca que dependem só do matiz vermelho/verde ficam ambíguos para essas pessoas. (Prevalência, não incidência; majoritariamente hereditária; varia por ascendência; estatística populacional, não conselho médico.) Uma paleta é segura para daltonismo quando suas cores continuam separadas (grande ΔE CIELAB) em todas as simulações acima — não só na visão normal.',
        'faqH' => 'Perguntas frequentes',
        'faq' => [
            ['O daltonismo é comum?', 'Sim: cerca de 2,59% da população mundial (homens ~4,38%, mulheres ~0,64%; meta-análise do AAO Journal 2025); entre homens de ascendência do norte da Europa, cerca de 1 em cada 12 (~8%; instituto americano NEI). A deuteranomalia — uma percepção atenuada do verde — é a forma mais comum; a tritanopia é bem mais rara.'],
            ['Qual é a forma mais comum?', 'A deuteranomalia — percepção atenuada do verde — é a mais frequente; a tritanopia (dificuldade com o azul) é bem mais rara.'],
            ['A simulação é exata?', 'A simulação aproxima bem a percepção (matrizes de dicromatismo publicadas, Machado et al. 2009), mas não é um diagnóstico. Para uma avaliação confiável, procure um profissional.'],
        ],
        'marketH' => 'Acessibilidade no Brasil',
        'marketP' => 'Um design acessível não transmite informação só pela cor (WCAG 1.4.1): reforce os estados críticos com texto, ícone ou padrão. Referências nacionais: a LBI (Lei nº 13.146/2015) e o e-MAG (Modelo de Acessibilidade em Governo Eletrônico, CC BY-SA 3.0 — citado com atribuição).',
        'app' => 'Verificador de paleta para daltonismo',
        'feat' => ['simulação de protanopia / deuteranopia / tritanopia / acromatopsia', 'detecção de pares indistinguíveis', 'verificação de paleta segura para daltonismo'],
        'js' => ['palLabel' => 'Paleta (um HEX por linha)', 'normal' => 'Visão normal', 'types' => ['Protanopia (sem vermelho)', 'Deuteranopia (sem verde)', 'Tritanopia (sem azul)', 'Acromatopsia (sem cor)'],
                 'need2' => 'Informe pelo menos 2 cores HEX.', 'bad' => 'pares indistinguíveis —',
                 'msgWarn' => 'Há pares inseguros — veja os avisos acima. Adicione separação de luminância/saturação ou indícios redundantes (forma, rótulo, padrão).',
                 'msgOk' => 'Esta paleta continua distinguível em todos os tipos simulados.'],
    ],
    // 料9 JA/ZH 成品草稿——PENDING_NATIVE_REVIEW；流行率升级为全站精确口径（草稿≈2.5%/欧美8% 已修正为门禁表述）
    'jp' => [
        'title' => '色覚シミュレーション（第一・第二・第三色覚）',
        'desc'  => '第一色覚・第二色覚・第三色覚の視点で配色を表示し、色だけで区別している組み合わせを検出。無料・登録不要、ブラウザ内で完結。',
        'h1' => '色覚のちがいで、あなたの配色はどう見える？',
        'lead' => 'Protan（第一色覚）・Deutan（第二色覚）・Tritan（第三色覚）の視点で色を表示し、色だけで区別している組み合わせを検出します。',
        'whyH' => 'なぜ重要か',
        'whyP' => '色覚特性は世界人口の約 2.59%（男性 約4.38%・女性 約0.64%、AAO Journal 2025 のメタ分析）に見られ、北欧系男性では約 12 人に 1 人（約8%、米国 NEI 推計）とされます。日本では色覚特性のある人を約 290 万人（推計）とする数字がよく引用されます。グラフ・状態色・ブランド設計が赤緑の色相だけに依存すると、これらの人々には曖昧になります。（有病率であり発生率ではなく、大半は先天、系統で変動、医療アドバイスではありません。）上の全シミュレーションで各色が大きな CIELAB ΔE を保って分離していれば、そのパレットは色覚多様性に配慮した配色です。',
        'faqH' => 'よくある質問',
        'faq' => [
            ['色覚特性はどのくらいいますか？', '世界では人口の約 2.59%（男性 約4.38%・女性 約0.64%、AAO Journal 2025）、北欧系男性では約 12 人に 1 人（約8%、NEI）。日本では約 290 万人（推計）とされます。第二色覚（緑）が最多で、第三色覚はまれです。'],
            ['最も多い型は？', '第二色覚（緑の感度が鈍いタイプ）が最も多く、第三色覚はまれです。'],
            ['シミュレーションは正確ですか？', '体感をよく再現します（公開の二分色変換行列 Machado et al. 2009）が、診断ではありません。正確な判定は専門機関で受けてください。'],
        ],
        'marketH' => '日本の文脈：CUD（カラーユニバーサルデザイン）',
        'marketP' => '日本では「カラーユニバーサルデザイン（CUD）」の推奨配色セットの活用が進んでいます。色に頼らず、形・記号・文字でも区別しましょう（WCAG 1.4.1）。',
        'app' => '色覚シミュレーター（パレット向け）',
        'feat' => ['第一/第二/第三色覚・全色の4種のシミュレーション', '区別しにくい色の組み合わせの検出', '色覚多様性への配慮チェック'],
        'js' => ['palLabel' => 'パレット（1行に1つのHEX）', 'normal' => '一般的な色覚', 'types' => ['Protan（第一色覚）', 'Deutan（第二色覚）', 'Tritan（第三色覚）', '全色（モノクロ）'],
                 'need2' => 'HEX を2色以上入力してください。', 'bad' => '区別しにくい組み合わせ：',
                 'msgWarn' => '危険な組み合わせがあります（上の警告参照）。明度・彩度の差を作るか、形・ラベル・模様など重複の手がかりを使ってください。',
                 'msgOk' => 'このパレットはすべてのシミュレーションで識別できます。'],
    ],
    'cn' => [
        'title' => '色觉模拟（红色盲 / 绿色盲 / 蓝色盲）',
        'desc'  => '以红色盲、绿色盲、蓝色盲视角显示你的配色，找出仅靠颜色区分的组合；免费、免注册，浏览器内完成。',
        'h1' => '色觉障碍者眼中的你的配色',
        'lead' => '以红色盲、绿色盲、蓝色盲的视角显示颜色，标出仅靠颜色区分的组合。',
        'whyH' => '为什么重要',
        'whyP' => '全球约 2.59% 的人存在某种色觉障碍（男性约 4.38%、女性约 0.64%；AAO Journal 2025 元分析）；北欧裔男性中约 1/12（约 8%；美国 NEI）。图表、状态色与品牌系统若只依赖红绿色相，对这些人群就是歧义的。（为患病率而非发生率；多为先天；随族裔不同；人口统计而非医疗建议。）当所有模拟下各色保持足够 CIELAB ΔE 间距时，这组配色才算兼顾色觉障碍。',
        'faqH' => '常见问题',
        'faq' => [
            ['色觉障碍常见吗？', '全球约 2.59% 人口（男性约 4.38%、女性约 0.64%；AAO Journal 2025 元分析）；北欧裔男性中约 1/12（约 8%；美国 NEI）。多数为先天红绿色觉缺陷，蓝色盲罕见。'],
            ['哪种最常见？', '绿色弱（第二色觉）最常见，蓝色盲（第三色觉）较罕见。'],
            ['模拟准确吗？', '贴近体感（公开的二次色矩阵，Machado et al. 2009），但并非诊断；准确判定请以专业检测为准。'],
        ],
        'marketH' => '中国法规与 CUD 语境',
        'marketP' => '建议采用“色彩通用设计（CUD）”思路：除颜色外，再用形状、符号或文字加以区分（WCAG 1.4.1）；相关法定背景见《无障碍环境建设法》与 GB/T 37668-2019。',
        'app' => '色觉模拟检查器',
        'feat' => ['红/绿/蓝/全色盲四种模拟', '检测难以区分的颜色组合', '色觉友好配色校验'],
        'js' => ['palLabel' => '配色（每行一个 HEX）', 'normal' => '普通色觉', 'types' => ['红色盲（Protan）', '绿色盲（Deutan）', '蓝色盲（Tritan）', '全色盲'],
                 'need2' => '请输入至少 2 个 HEX 颜色。', 'bad' => '难以区分的组合：',
                 'msgWarn' => '存在不安全组合（见上方警告）。请拉开明度/饱和度差距，或叠加形状、标签、纹理等冗余线索。',
                 'msgOk' => '在所有模拟下这组配色都可区分。'],
    ],
    // 料9 繁簡對照（人工規範詞形）——PENDING_NATIVE_REVIEW；數字仍全站精確口徑
    'tw' => [
        'title' => '色覺模擬（紅盲／綠盲／藍盲）',
        'desc'  => '以紅盲、綠盲、藍盲視角顯示你的配色，找出僅靠顏色區分的組合；免費、免註冊，在瀏覽器內完成。',
        'h1' => '色覺障礙者眼中的你的配色',
        'lead' => '以紅盲、綠盲、藍盲的視角顯示顏色，並標出僅靠顏色區分的組合。',
        'whyH' => '為什麼重要',
        'whyP' => '全球約 2.59% 的人帶有某種色覺障礙（男性約 4.38%、女性約 0.64%；AAO Journal 2025 統合分析）；北歐裔男性中約 1/12（約 8%；美國 NEI）。圖表、狀態色與品牌系統若只依賴紅綠色相，對這些人就是歧義的。（為盛行率而非發生率；多為先天；隨族裔而異；人口統計而非醫療建議。）當所有模擬下各色保持足夠的 CIELAB ΔE 間距時，這組配色才算兼顧色覺障礙。',
        'faqH' => '常見問題',
        'faq' => [
            ['色覺障礙常見嗎？', '全球約 2.59% 人口（男性約 4.38%、女性約 0.64%；AAO Journal 2025 統合分析）；北歐裔男性中約 1/12（約 8%；美國 NEI）。多數為先天紅綠色覺缺陷，藍盲罕見。'],
            ['哪一種最常見？', '綠色弱（第二色覺）最常見，藍盲（第三色覺）較為罕見。'],
            ['模擬準確嗎？', '貼近體感（公開的二色視矩陣，Machado et al. 2009），但並非診斷；準確判定請以專業檢測為準。'],
        ],
        'marketH' => '通用設計脈絡（繁體中文）',
        'marketP' => '建議採用「色彩通用設計（CUD）」思路：除顏色外，再以形狀、符號或文字加以區分（WCAG 1.4.1）；無障礙網頁規範可參照 W3C 台灣社群推廣的《無障礙網頁 Developing》指引。',
        'app' => '色覺模擬檢查器',
        'feat' => ['紅/綠/藍/全色盲四種模擬', '偵測難以區分的顏色組合', '色覺友善配色校驗'],
        'js' => ['palLabel' => '配色（每行一個 HEX）', 'normal' => '普通色覺', 'types' => ['紅盲（Protan）', '綠盲（Deutan）', '藍盲（Tritan）', '全色盲'],
                 'need2' => '請輸入至少 2 個 HEX 顏色。', 'bad' => '難以區分的組合：',
                 'msgWarn' => '存在不安全組合（見上方警告）。請拉開明度／飽和度差距，或疊加形狀、標籤、紋路等冗餘線索。',
                 'msgOk' => '在所有模擬下這組配色皆可區分。'],
    ],
    'ru' => [
        'title' => 'Симуляция цветовой слепоты (протан/дейтеран/тритан)',
        'desc'  => 'Посмотрите свою палитру глазами протанопика, дейтеранопика и тританопика и найдите пары, различимые только по цвету; бесплатно, без регистрации, в браузере.',
        'h1' => 'Ваша палитра глазами людей с цветовой слепотой',
        'lead' => 'Показывает цвета в трёх симуляциях ЦС и отмечает пары, различаемые исключительно цветом.',
        'whyH' => 'Почему это важно',
        'whyP' => 'По миру около 2,59% людей имеют ту или иную цветовую слепоту (мужчины ~4,38%, женщины ~0,64%; метаанализ AAO Journal 2025); среди мужчин европейского происхождения ~1/12 (~8%; NEI США). Графики, статусные цвета и бренд-системы, полагающиеся на красно-зелёный тон, для них неоднозначны. (Распространённость, а не заболеваемость; чаще врождённая; варьируется по этническим группам; это демография, а не медицинская рекомендация.) Палитра считается ЦС-безопасной, когда во всех симуляциях между цветами сохраняется достаточный интервал ΔE CIELAB.',
        'faqH' => 'Частые вопросы',
        'faq' => [
            ['Часта ли цветовая слепота?', 'Около 2,59% населения мира (мужчины ~4,38%, женщины ~0,64%; метаанализ AAO Journal 2025); среди мужчин европейского происхождения ~1/12 (~8%; NEI США). Чаще всего это врождённый красно-зелёный дефицит, тританопия редка.'],
            ['Какой тип самый частый?', 'Дейтераномалия (вторичный пигмент) — самый частый; тританопия (третьичный) заметно реже.'],
            ['Симуляция точна?', 'Близка к переживанию (публикованные дихроматические матрицы, Machado et al. 2009), но это не диагностика; окончательный ответ — за специализированным тестом.'],
        ],
        'marketH' => 'Контекст универсального дизайна',
        'marketP' => 'Опирайтесь на подход Universal Design: различайте состояния не только цветом, но формой, значком или текстом (WCAG 1.4.1); для веб-норм смотрите EN 301 549 и ГОСТ Р 52872.',
        'app' => 'Симулятор цветового зрения',
        'feat' => ['Симуляции протан/дейтеран/тритан/ахроматопсии', 'Поиск неразличимых пар', 'Проверка палитры на ЦС-безопасность'],
        'js' => ['palLabel' => 'Палитра (HEX построчно)', 'normal' => 'Обычное зрение', 'types' => ['Протанопия', 'Дейтеранопия', 'Тританопия', 'Ахроматопсия'],
                 'need2' => 'Введите минимум 2 HEX-цвета.', 'bad' => 'Пары, которые путаются:',
                 'msgWarn' => 'Есть небезопасные пары (см. предупреждение). Разведите по светлоте/насыщенности или добавьте избыточные признаки — форму, подпись, штриховку.',
                 'msgOk' => 'Во всех симуляциях палитра различима.'],
    ],
    'it' => [
        'title' => 'Simulazione daltonismo (protan/deutan/tritan)',
        'desc'  => 'Vedi la tua palette con occhi protanopici, deuteranopici e tritanopici e trova le coppie distinte solo dal colore; gratis, senza registrazione, nel browser.',
        'h1' => 'La tua palette vista da chi è daltonico',
        'lead' => 'Mostra i colori nelle tre simulazioni daltoniche e segnala le coppie distinguibili solo grazie al colore.',
        'whyH' => 'Perché conta',
        'whyP' => 'Circa il 2,59% della popolazione mondiale ha qualche forma di daltonismo (uomini ~4,38%, donne ~0,64%; meta-analisi AAO Journal 2025); tra gli uomini di ascendenza europea ~1/12 (~8%; NEI USA). Grafici, colori di stato e sistemi di brand che si basano sulla tinta rosso-verde restano ambigui per queste persone. (Prevalenza, non incidenza; per lo più congenita; varia per etnia; dato demografico, non consiglio medico.) La palette è dalton-safe quando in tutte le simulazioni i colori mantengono distanze CIELAB ΔE adeguate.',
        'faqH' => 'Domande frequenti',
        'faq' => [
            ['Il daltonismo è comune?', 'Circa il 2,59% della popolazione mondiale (uomini ~4,38%, donne ~0,64%; meta-analisi AAO Journal 2025); tra uomini di ascendenza europea ~1/12 (~8%; NEI USA). Perlopiù difetti rosso-verdi congeniti; la tritanopia è rara.'],
            ['Quale tipo è più comune?', 'La deuteranomalia (secondo pigmento) è la più diffusa; la tritanopia (terzo pigmento) è molto più rara.'],
            ['La simulazione è fedele?', 'Vicina all’esperienza reale (matrici dicromatiche pubblicate, Machado et al. 2009), ma non è diagnosi: per quella servono test specializzati.'],
        ],
        'marketH' => 'Contesto universal design',
        'marketP' => 'Adotta l’approccio Universal Design: distingue gli stati con forma, icona o testo oltre al colore (WCAG 1.4.1); per le norme web fai riferimento a EN 301 549 e alla LINE Guida AGID.',
        'app' => 'Simulatore daltonismo',
        'feat' => ['Simulazioni protan/deutan/tritan/acromatopsia', 'Rilevamento coppie indistinguibili', 'Verifica dalton-safe della palette'],
        'js' => ['palLabel' => 'Palette (un HEX per riga)', 'normal' => 'Vista normale', 'types' => ['Protanopia', 'Deuteranopia', 'Tritanopia', 'Acromatopsia'],
                 'need2' => 'Inserisci almeno 2 colori HEX.', 'bad' => 'Coppie difficili da distinguere:',
                 'msgWarn' => 'Ci sono combinazioni non sicure (vedi avviso sopra). Allarga la distanza di luminosità/saturazione o aggiungi indizi ridondanti: forma, etichetta, motivo.',
                 'msgOk' => 'La palette è distinguibile in tutte le simulazioni.'],
    ],
    'kr' => [
        'title' => '색각 시뮬레이터 (적색맹·녹색맹·청색맹)',
        'desc'  => '팔레트를 적색맹·녹색맹·청색맹 눈으로 보고, 색만으로 구분되는 짝을 찾으세요 — 무료, 가입 없음, 브라우저에서.',
        'h1' => '색각 이상인의 눈으로 본 당신 팔레트',
        'lead' => '세 가지 색각 모드로 색을 보여주고, 색에만 의존해 구분되는 짝을 표시합니다.',
        'whyH' => '왜 중요한가',
        'whyP' => '전 세계 인구의 약 2.59%가 어떤 형태의 색각 이상을 가집니다(남성 약 4.38%·여성 약 0.64%; AAO Journal 2025 메타분석); 유럽계 남성에선 약 1/12(약 8%; 미국 NEI). 빨강-녹색조에만 의존하는 차트·상태색·브랜드 시스템은 이들에게 모호합니다. (유병률이지 발생률이 아니며, 대부분 선천적, 민족별 편차 있음 — 인구 통계이지 의료 권고가 아닙니다.) 모든 시뮬레이션에서 색 간 CIELAB ΔE 거리가 충분히 유지될 때 색각 안전 팔레트입니다.',
        'faqH' => '자주 묻는 질문',
        'faq' => [
            ['색각 이상 흔한가요?', '세계 인구 약 2.59%(남성 약 4.38%·여성 약 0.64%; AAO Journal 2025 메타분석); 유럽계 남성 약 1/12(약 8%; 미국 NEI). 대부분 선천적 적·녹색 이상이고 청색맹은 드뭅니다.'],
            ['어떤 유형이 가장 흔해요?', '녹색약시(제2색소)가 가장 흔하고, 청색약시(제3색소)는 훨씬 드뭅니다.'],
            ['시뮬레이션 정확한가요?', '체감에 가깝습니다(공개 이색체 행렬, Machado et al. 2009) — 진단은 아니니 판정은 전문 검사가 기준이에요.'],
        ],
        'marketH' => '유니버설 디자인 맥락',
        'marketP' => '색외에 형태·기호·문자로 상태를 구분하는 유니버설 디자인(CUD) 접근을 권합니다(WCAG 1.4.1); 웹 표준은 KWCAG와 EN 301 549를 참고하세요.',
        'app' => '색각 시뮬레이터',
        'feat' => ['적·녹·청·전색맹 4종 시뮬레이션', '분별 곤란 짝 감지', '색각 안전 팔레트 검증'],
        'js' => ['palLabel' => '팔레트 (줄당 HEX 하나)', 'normal' => '정상 색각', 'types' => ['적색맹(Protan)', '녹색맹(Deutan)', '청색맹(Tritan)', '전색맹'],
                 'need2' => '최소 2개의 HEX 색을 입력하세요.', 'bad' => '구분 곤란한 짝:',
                 'msgWarn' => '안전하지 않은 짝이 있습니다(위 경고 참조). 명도·채도 차를 벌리거나 형태·라벨·무늬 등 잉여 단서를 더하세요.',
                 'msgOk' => '모든 시뮬레이션에서 이 팔레트는 구별됩니다.'],
    ],
    'id' => [
        'title' => 'Simulator buta warna (protan/deutan/tritan)',
        'desc'  => 'Lihat palet Anda lewat mata protanopia, deuteranopia, dan tritanopia serta temukan pasangan yang cuma beda warna; gratis, tanpa daftar, di peramban.',
        'h1' => 'Palet Anda lewat mata penyandang buta warna',
        'lead' => 'Menampilkan warna dalam tiga simulasi buta warna dan menandai pasangan yang hanya terbedakan lewat warna.',
        'whyH' => 'Mengapa penting',
        'whyP' => 'Sekitar 2,59% penduduk dunia punya semacam buta warna (pria ~4,38%, wanita ~0,64%; meta-analisis AAO Journal 2025); di pria keturunan Eropa ~1/12 (~8%; NEI AS). Grafik, warna status, dan sistem merek yang bertumpu pada rona merah-hijau menjadi ambigu bagi mereka. (Angka prevalensi, bukan insidens; sebagian besar bawaan; bervariasi lintas etnis; statistik populasi, bukan saran medis.) Palet dianggap aman-buta-warna bila di semua simulasi antarwarnanya menjaga jarak CIELAB ΔE yang memadai.',
        'faqH' => 'Tanya jawab',
        'faq' => [
            ['Umumkah buta warna?', 'Sekitar 2,59% populasi dunia (pria ~4,38%, wanita ~0,64%; meta-analisis AAO Journal 2025); pada pria keturunan Eropa ~1/12 (~8%; NEI AS). Kebanyakan defisit merah-hijau bawaan; tritanopia jarang.'],
            ['Jenis paling umum?', 'Deuteranomali (pigmen kedua) paling sering; tritanopia (pigmen ketiga) jauh lebih jarang.'],
            ['Akurat simulasinya?', 'Dekat dengan pengalaman nyata (matriks dikromatik publik, Machado et al. 2009), tetapi bukan diagnosis; untuk kepastian pakai tes khusus.'],
        ],
        'marketH' => 'Konteks disain universal',
        'marketP' => 'Pakai pendekatan Universal Design: bedakan keadaan dengan bentuk, ikon, atau teks, bukan warna saja (WCAG 1.4.1); untuk patokan web rujuk WCAG 2.1 AA yang dipetakan ISO 9241-171 dan regulasi Kominfo.',
        'app' => 'Simulator Buta Warna',
        'feat' => ['Empat simulasi protan/deutan/tritan/akromat', 'Deteksi pasangan sulit dibedakan', 'Validasi palet aman-buta-warna'],
        'js' => ['palLabel' => 'Palet (satu HEX per baris)', 'normal' => 'Penglihatan normal', 'types' => ['Protanopia', 'Deuteranopia', 'Tritanopia', 'Akromatopsia'],
                 'need2' => 'Masukkan minimal 2 warna HEX.', 'bad' => 'Pasangan sulit dibedakan:',
                 'msgWarn' => 'Ada kombinasi tidak aman (lihat peringatan di atas). Jarakkan terang/saturasi atau tambahkan petunjuk redundan: bentuk, label, arsir.',
                 'msgOk' => 'Palet ini terbedakan di semua simulasi.'],
    ],
];

function a11yld(array $d): string
{
    return '<script type="application/ld+json">' . json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}

function renderColorBlindChecker(string $lang = 'en', string $origin = ''): string
{
    if (!isset(CDB_I18N[$lang])) { $lang = 'en'; }
    $L = localizeTypography(CDB_I18N[$lang], $lang);
    $origin = $origin !== '' ? rtrim($origin, '/') : SITE_ORIGIN;
    $path = $lang === 'en' ? '/color-blindness/' : '/' . $lang . '/color-blindness/';
    $url = $origin . $path;

    $hreflang = '';
    foreach (array_intersect(BAKE_KEEP, array_keys(CDB_I18N)) as $al) {
        $ap = $al === 'en' ? '/color-blindness/' : '/' . $al . '/color-blindness/';
        $hreflang .= '<link rel="alternate" hreflang="' . h(hrefAttr($al)) . '" href="' . h($origin . $ap) . '">' . "\n";
    }
    $hreflang .= '<link rel="alternate" hreflang="x-default" href="' . h($origin . '/color-blindness/') . '">';

    $webapp = a11yld(['@context' => 'https://schema.org', '@type' => 'WebApplication', 'name' => $L['app'], 'url' => $url,
        'inLanguage' => $lang, 'applicationCategory' => 'AccessibilityApplication', 'operatingSystem' => 'Any',
        'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'], 'description' => $L['desc'],
        'featureList' => $L['feat']]);
    $faqArr = [];
    foreach ($L['faq'] as $f) { $faqArr[] = ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]]; }
    $faq = a11yld(['@context' => 'https://schema.org', '@type' => 'FAQPage','dateModified' => SCHEMA_BUILD_DATE,  'mainEntity' => $faqArr]);

    $body = "\n<style>
.cb-in{width:100%;font-family:ui-monospace,Menlo,Consolas,monospace;padding:10px}
.cb-grid{display:grid;grid-template-columns:170px 1fr;gap:8px;align-items:center;margin:8px 0}
.cb-strip{display:flex;gap:6px;flex-wrap:wrap}
.cb-sw{min-width:70px;height:48px;border-radius:8px;display:flex;align-items:flex-end;padding:4px;color:#fff;font:11px ui-monospace,monospace;text-shadow:0 1px 2px #0006;border:1px solid rgba(0,0,0,.15)}
.cb-warn{margin:6px 0;padding:8px 10px;border-radius:8px;background:#fff3cd;color:#7a5b00;border:1px solid #ffe08a}
.cb-ok{margin:6px 0;padding:8px 10px;border-radius:8px;background:#e7f6ec;color:#14682f;border:1px solid #b7e2c2}
</style>\n<main id=\"main\" class=\"wrap\">\n"
        . '<h1>' . h($L['h1']) . '</h1>' . "\n"
        . '<p class="lead">' . h($L['lead']) . '</p>' . "\n"
        . '<label for="cb-pal"><strong>' . h($L['js']['palLabel']) . '</strong></label>' . "\n"
        . '<textarea id="cb-pal" class="cb-in" rows="6" spellcheck="false">#ff6b6b
#feca57
#48dbfb
#1dd1a1
#5f27cd</textarea>' . "\n"
        . '<div id="cb-out"></div>' . "\n"
        . '<h2>' . h($L['whyH']) . '</h2>'
        . '<p>' . h($L['whyP']) . '</p>'
        . '<h2>' . h($L['marketH']) . '</h2>'
        . '<p>' . h($L['marketP']) . '</p>'
        . '<h2>' . h($L['faqH']) . '</h2>'
        . '<div class="at-faq">';
    foreach ($L['faq'] as $f) { $body .= '<h3>' . h($f[0]) . '</h3><p>' . h($f[1]) . '</p>'; }
    $body .= '</div>'
        . "\n<script src=\"/assets/colorvision.js?v=" . ASSET_VERSION . '"></script>' . "\n"
        . str_replace('/*__CDB_L__*/', 'var CDB_L=' . json_encode($L['js'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ';', CB_JS)
        . "\n</main>\n";

    $o  = htmlHead($lang, $L['title'], $L['desc'], $url, $hreflang, $webapp . $faq . breadcrumbJsonLd($lang, $L['app'], $url));
    $o .= '<body data-slug="color-blindness" data-lang="' . h($lang) . '">' . "\n" . siteHeader($lang, 'color-blindness/', [], array_intersect(BAKE_KEEP, array_keys(CDB_I18N))) . $body
        . '</body>' . "\n" . siteFooter($lang) . "\n</html>\n";
    return $o;
}

const CB_JS = <<<'JS'
<script>
/*__CDB_L__*/
(function(){
var TYPES=[['protanopia',CDB_L.types[0]],['deuteranopia',CDB_L.types[1]],['tritanopia',CDB_L.types[2]],['achromatopsia',CDB_L.types[3]]];
function esc(s){return (s+'').replace(/[&<>"]/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c];});}
function parse(){var out=[];document.getElementById('cb-pal').value.split(/[\s,]+/).forEach(function(t){t=t.trim();if(/^#?[0-9a-fA-F]{6}$/.test(t)){out.push(t[0]==='#'?t:'#'+t);}});return out;}
function cbFg(hx){hx=String(hx).replace('#','');if(hx.length===3)hx=hx.split('').map(function(c){return c+c;}).join('');var n=parseInt(hx,16);function lin(v){v/=255;return v<=.04045?v/12.92:Math.pow((v+.055)/1.055,2.4);}var L=.2126*lin((n>>16)&255)+.7152*lin((n>>8)&255)+.0722*lin(n&255);return L<=0.1791?'#fff':'#101316';}
 function row(label,sw){return '<div class="cb-grid"><div><strong>'+label+'</strong></div><div><div class="cb-strip">'+sw.map(function(hx){return '<span class="cb-sw" style="background:'+esc(hx)+';color:'+cbFg(hx)+'">'+esc(hx.toUpperCase())+'</span>';}).join('')+'</div></div></div>';}
function render(){
  var pal=parse();var out=document.getElementById('cb-out');
  if(pal.length<2){out.innerHTML='<p>'+CDB_L.need2+'</p>';return;}
  var html=row(CDB_L.normal,pal);
  var summary=[];
  TYPES.forEach(function(tp){
    var sim=pal.map(function(hx){return ColorVision.simulate(hx,tp[0]);});
    html+=row(tp[1],sim);
    var bad=[];
    for(var i=0;i<pal.length;i++)for(var j=i+1;j<pal.length;j++){var c=ColorVision.confusable(pal[i],pal[j],tp[0]);if(c.confusable)bad.push(pal[i]+'×'+pal[j]);}
    if(bad.length) html+='<div class="cb-warn"><strong>'+tp[1]+':</strong> '+CDB_L.bad+' '+bad.map(esc).join(', ')+'</div>';
    summary.push([tp[1],bad.length]);
  });
  var anyBad=summary.some(function(s){return s[1]>0;});
  var msg=anyBad?CDB_L.msgWarn:CDB_L.msgOk;
  html='<div class="'+(anyBad?'cb-warn':'cb-ok')+'">'+msg+'</div>'+html;
  out.innerHTML=html;
}
document.getElementById('cb-pal').addEventListener('input',render);
render();
})();
</script>
JS;

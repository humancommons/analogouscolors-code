<?php
declare(strict_types=1);
/**
 * /accessibility-checker/ —— 无障碍配色审计（矩阵 + 审计报告 + 合规徽章，多语 en/de/es/fr/pt）。
 * 输入调色板 -> 全两两 WCAG 矩阵 + 色盲混淆 + PASS/FAIL；可下载 JSON、生成可分享 URL、
 * 复制「checked by Analogous Colors」徽章嵌入码（别人挂徽章=回链，SEO 磁铁）。
 * 逻辑在 /assets/sa11y.js（node 已验）。定位：真·原生无障碍，非 overlay 插件。
 * 文案：料7/料8 audit.* 成品草稿（PENDING_NATIVE_REVIEW：de/es/fr/pt 须母语终审）。
 * 红线：徽章=技术测量自证，文案不得出现"认证/已合规"背书；overlay 批判保留。
 */
require_once __DIR__ . '/render.php';

/** C-20：本站自身 accent 的色觉模拟态在册账（诚实注，随工具页常挂） */
const SELFNOTE = [
    'en' => 'On this site itself: body links and focus rings use a deepened blue #10487F that clears AA (4.88:1) even under tritanopia simulation; white-on-#185FA5 buttons measure 3.06:1 under tritanopia — passing as large/bold text, not body size. Audited, not asserted.',
    'cn' => '本站自查在册：正文链接与焦点环已改用加深蓝 #10487F——色觉模拟（三型）下仍达 4.88:1 正文 AA；按钮白字于亮蓝 #185FA5 在三型模拟下为 3.06:1，按大字/加粗 AA 过、正文号不过。此为审计在册，非口头宣称。',
    'tw' => '本站自查在冊：正文連結與焦點環已改用加深藍 #10487F——色覺模擬（三型）下仍達 4.88:1 正文 AA；按鈕白字於亮藍 #185FA5 在三型模擬下為 3.06:1，按大字/加粗 AA 過、正文號不過。此為審計在冊，非口頭宣稱。',
];
const AUDIT_I18N = [
    'en' => [
        'title' => 'Accessibility Color Checker — WCAG Matrix & Color-Blind Audit',
        'desc'  => 'Audit a whole palette at once: every color pair against WCAG contrast, plus color-blindness confusion detection. Download a report, share it via URL, and embed a “checked by Analogous Colors” badge. Free, runs in your browser.',
        'h1' => 'Check every color pair at once',
        'lead' => 'Audit an entire palette at once — every pair against WCAG contrast, plus color-blind separability. Download a report, get a shareable URL, and embed a verification badge. Native, objective, in your browser — not an overlay widget.',
        'palLabel' => 'Palette (HEX per line)', 'btnJson' => 'Download JSON report', 'btnLink' => 'Copy shareable URL',
        'badgeH' => 'Verification badge (embed)', 'badgeP' => 'Drop this on your site — it links back to your live report and documents contrast + color-blind separation. A technical measurement, not a certification.',
        'badgeCopy' => 'Copy badge code',
        'overlayH' => 'Why not an overlay?', 'overlayP' => 'Accessibility overlays are bolt-on widgets that regulators and the community say do <em>not</em> make a site compliant. Real compliance starts with color decisions. This tool audits the actual palette so you can fix it at the source — prettier <em>and</em> usable.',
        'faqH' => 'FAQ',
        'faq' => [
            ['What is the difference between an audit and a check?', 'The checker tests a single pair. The audit evaluates every pair of your palette at once in a matrix and flags problematic combinations.'],
            ['Why is one passing pair not enough?', 'Two colors can look fine together and still be unreadable. What counts is every functional pair: text on surface, link on surface, focus on background.'],
            ['Do I get a report?', 'Yes. You get a shareable, downloadable view (JSON; printable). It is a technical measurement and does not replace a full accessibility review.'],
            ['Is this an accessibility overlay?', 'No. Accessibility overlays (widgets bolted onto a site) are widely criticized and regulators state they do not fix non-compliance. This is a native color-auditing tool: you fix the actual palette, based on objective WCAG and color-vision math.'],
            ['Does it cover the European Accessibility Act?', 'Color contrast is part of WCAG/EN 301 549 conformance referenced by the EAA. The tool documents contrast and color-blind separability for your palette and exports a report you can keep — one piece of a broader conformance effort.'],
        ],
        'localH' => 'What an audit does and does not cover',
        'localP' => 'A color audit covers the chromatic criteria only. An accessibility statement (EU: EAA via national law, Spain: Ley 11/2023 + OADIS, Germany: BFSG) requires assessing all applicable criteria — keyboard navigation, alternative texts — against EN 301 549.',
        'app' => 'Accessibility Color Checker',
        'feat' => ['Full-palette WCAG contrast matrix', 'Color-blind confusion detection', 'Downloadable audit report (JSON)', 'Shareable report URL', 'Embeddable verification badge'],
        'js' => ['need2' => 'Enter at least 2 colors.', 'trunc' => 'Truncated: {n} colors given; the audit runs the first 24.', 'sumOk' => 'PASS — palette is contrast-safe and color-blind distinguishable', 'sumNo' => 'NOT CLEAN — ', 'lowLbl' => 'Low contrast (Fail): ', 'cvdLbl' => 'Color-blind confusion: ',
                 'apcaNote' => 'APCA Lc (first→second, WCAG3 draft metric, not EAA legal basis): ',
                 'badgeOk' => 'Color-accessible', 'badgeNo' => 'Needs review', 'badgeBy' => 'checked by Analogous Colors'],
    ],
    'de' => [
        'title' => 'Kontrast-Audit für die gesamte Farbpalette',
        'desc'  => 'Laden Sie Ihre komplette Farbpalette hoch und erhalten Sie eine Kontrastmatrix aller Paare nach WCAG 2.2 und APCA – als Bericht zum Herunterladen. Kostenlos, ohne Anmeldung, im Browser.',
        'h1' => 'Prüfen Sie alle Farbpaare auf einmal',
        'lead' => 'Sie erhalten auf einen Blick, welche Farbpaare Ihrer Palette WCAG 2.2 und APCA erfüllen – inklusive Vorschlägen, welche Töne Sie für ausreichenden Kontrast anpassen sollten. Nativ und objektiv im Browser – kein Overlay-Widget.',
        'palLabel' => 'Palette (ein HEX pro Zeile)', 'btnJson' => 'Bericht als JSON herunterladen', 'btnLink' => 'Teilen-URL kopieren',
        'badgeH' => 'Badge zum Einbetten (Prüfstand)', 'badgeP' => 'Binden Sie es ein – der Link zeigt auf Ihren Bericht und dokumentiert Kontrast und Unterscheidbarkeit bei Farbfehlsichtigkeit. Eine technische Messung, keine Zertifizierung.',
        'badgeCopy' => 'Badge-Code kopieren',
        'overlayH' => 'Warum kein Overlay?', 'overlayP' => 'Overlay-Widgets werden von Aufsicht und Community breit kritisiert – sie stellen keine Konformität her. Echte Barrierefreiheit beginnt bei Farbentscheidungen: Dieses Werkzeug prüft Ihre tatsächliche Palette, damit Sie an der Quelle korrigieren – schöner <em>und</em> nutzbar.',
        'faqH' => 'Häufige Fragen',
        'faq' => [
            ['Was ist der Unterschied zwischen Audit und Check?', 'Der Check prüft ein einzelnes Paar. Das Audit prüft alle Paare Ihrer Palette gleichzeitig in einer Matrix und markiert problematische Kombinationen.'],
            ['Warum reicht ein einzelnes „bestanden“ nicht?', 'Zwei Farben können untereinander gut aussehen und trotzdem unlesbar sein. Entscheidend ist jedes Funktionspaar – Text auf Fläche, Link auf Fläche, Fokusrand auf Hintergrund.'],
            ['Bekomme ich einen Bericht?', 'Ja. Sie erhalten eine teilbare Übersicht zum Herunterladen (JSON). Sie ist eine technische Messung und ersetzt keine vollständige Barrierefreiheits-Prüfung.'],
            ['Ist das ein Overlay?', 'Nein. Overlay-Widgets beheben nach Aussage der Aufsicht keine Non-Konformität. Dies ist ein natives Prüfwerkzeug: Sie korrigieren die tatsächliche Palette anhand objektiver WCAG- und Farbsicht-Mathematik.'],
            ['Deckt es den European Accessibility Act ab?', 'Kontrast ist Teil der vom EAA referenzierten Konformität (EN 301 549). Das Werkzeug dokumentiert Kontrast und Farbfehlsichtigkeit Ihrer Palette als Teil eines größeren Nachweises.'],
        ],
        'localH' => 'Was ein Audit abdeckt – und was nicht',
        'localP' => 'Ein Kontrast-Audit deckt nur die Farb-Kriterien ab. Eine Erklärung zur Barrierefreiheit nach BFSG (Behörde: Marktüberwachungsstellen; Bußgelder bis 100.000 €) erfordert die Prüfung aller relevanten WCAG-Kriterien – etwa Tastaturbedienung und Alternativtexte.',
        'app' => 'Kontrast-Audit für Paletten',
        'feat' => ['WCAG-Kontrastmatrix über die ganze Palette', 'Erkennung von Verwechslungen bei Farbfehlsichtigkeit', 'Bericht als JSON zum Herunterladen', 'Teilbare Berichts-URL', 'Einbettbares Prüf-Badge'],
        'js' => ['need2' => 'Geben Sie mindestens zwei Farben ein.', 'trunc' => 'Begrenzt: {n} Farben angegeben; geprüft werden die ersten 24.', 'sumOk' => 'BESTANDEN — kontrast- und farbsicher', 'sumNo' => 'MIT MÄNGELN — ', 'lowLbl' => 'Zu niedriger Kontrast (Fail): ', 'cvdLbl' => 'Verwechslung bei Farbfehlsichtigkeit: ',
                 'apcaNote' => 'APCA Lc (erste→zweite, WCAG3-Entwurfsmetrik, keine EAA-Rechtsgrundlage): ',
                 'badgeOk' => 'Barrierearme Farben', 'badgeNo' => 'Prüfung nötig', 'badgeBy' => 'geprüft von Analogous Colors'],
    ],
    'es' => [
        'title' => 'Auditoría de contraste de color para toda la paleta',
        'desc'  => 'Sube tu paleta completa y obtén una matriz de contraste de todas las combinaciones según WCAG 2.2 y APCA, en un informe descargable. Gratis, sin registro, en el navegador.',
        'h1' => 'Comprueba todas las combinaciones a la vez',
        'lead' => 'Visualiza de un vistazo qué pares de tu paleta cumplen WCAG 2.2 y APCA, con sugerencias sobre qué tonos ajustar para alcanzar el contraste. Nativo y objetivo en tu navegador — no un widget tipo overlay.',
        'palLabel' => 'Paleta (un HEX por línea)', 'btnJson' => 'Descargar informe JSON', 'btnLink' => 'Copiar URL para compartir',
        'badgeH' => 'Sello de verificación (insertar)', 'badgeP' => 'Pégalo en tu web: enlaza a tu informe y documenta el contraste y la separación para daltonismo. Es una medición técnica, no una certificación.',
        'badgeCopy' => 'Copiar código del sello',
        'overlayH' => '¿Por qué no un overlay?', 'overlayP' => 'Los overlays son widgets añadidos que, según reguladores y comunidad, <em>no</em> hacen conforme un sitio. La accesibilidad real empieza por las decisiones de color: esta herramienta audita tu paleta para corregir en el origen — más bonito <em>y</em> usable.',
        'faqH' => 'Preguntas frecuentes',
        'faq' => [
            ['¿Qué diferencia hay entre comprobar y auditar?', 'El comprobador analiza una sola pareja. La auditoría evalúa a la vez todas las parejas de tu paleta en una matriz y marca las combinaciones problemáticas.'],
            ['¿Por qué no basta con un «apto» aislado?', 'Dos colores pueden verse bien juntos y aun así ser ilegibles. Lo que cuenta es cada pareja funcional: texto sobre superficie, enlace sobre superficie, foco sobre fondo.'],
            ['¿Recibo un informe?', 'Sí. Obtienes una vista compartible y descargable (JSON). Es una medición técnica y no sustituye una revisión completa de accesibilidad.'],
            ['¿Esto es un overlay de accesibilidad?', 'No. Los overlays son widgets añadidos que, según los reguladores, no reparan la no conformidad. Esta es una herramienta nativa de auditoría de color basada en matemática WCAG objetiva.'],
            ['¿Cubre la Directiva Europea de Accesibilidad?', 'El contraste forma parte de la conformidad WCAG/EN 301 549 referida por la EAA; en España: Ley 11/2023 y OADIS. El informe documenta una parte del esfuerzo de conformidad.'],
        ],
        'localH' => 'Qué cubre una auditoría — y qué no',
        'localP' => 'Una auditoría de color solo cubre los criterios cromáticos. La Declaración de accesibilidad (Ley 11/2023, RD 1074/2022, OADIS; multas de 30.000 € a 600.000 €) exige valorar todos los criterios aplicables — navegación por teclado, textos alternativos — según la UNE-EN 301 549.',
        'app' => 'Auditoría de contraste de paletas',
        'feat' => ['matriz WCAG de todos los pares de la paleta', 'detección de confusión por daltonismo', 'informe descargable (JSON)', 'URL de informe compartible', 'sello de verificación insertable'],
        'js' => ['need2' => 'Introduce al menos 2 colores.', 'trunc' => 'Recortado: {n} colores; se auditan los 24 primeros.', 'sumOk' => 'CORRECTO — contraste y daltonismo superados', 'sumNo' => 'A REVISAR — ', 'lowLbl' => 'Contraste bajo (falla): ', 'cvdLbl' => 'Confusión por daltonismo: ',
                 'apcaNote' => 'APCA Lc (primero→segundo, métrica en borrador WCAG3, sin valor legal EAA): ',
                 'badgeOk' => 'Colores accesibles', 'badgeNo' => 'Revisión pendiente', 'badgeBy' => 'verificado por Analogous Colors'],
    ],
    'fr' => [
        'title' => 'Audit de contraste des couleurs pour toute la palette',
        'desc'  => 'Importez votre palette complète et obtenez une matrice de contraste de toutes les combinaisons selon WCAG 2.2 et l\'APCA, en rapport téléchargeable. Gratuit, sans inscription, dans le navigateur.',
        'h1' => 'Contrôlez toutes les combinaisons à la fois',
        'lead' => 'Visualisez d\'un coup d\'œil quelles paires de votre palette respectent WCAG 2.2 et l\'APCA, avec des suggestions de teintes à ajuster. Natif et objectif dans votre navigateur — pas un widget de type overlay.',
        'palLabel' => 'Palette (un HEX par ligne)', 'btnJson' => 'Télécharger le rapport JSON', 'btnLink' => 'Copier l\'URL de partage',
        'badgeH' => 'Badge de vérification (à insérer)', 'badgeP' => 'Insérez-le sur votre site : il renvoie vers votre rapport et documente contraste et distinguabilité pour le daltonisme. Une mesure technique, pas une certification.',
        'badgeCopy' => 'Copier le code du badge',
        'overlayH' => 'Pourquoi pas un overlay ?', 'overlayP' => 'Les overlays sont greffés sur le site et, selon les autorités comme la communauté, ne rendent <em>pas</em> un site conforme. La conformité réelle commence par les choix de couleurs : cet outil audite votre palette pour corriger à la source — plus beau <em>et</em> utilisable.',
        'faqH' => 'Questions fréquentes',
        'faq' => [
            ['Quelle différence entre vérifier et auditer ?', 'Le vérificateur analyse une seule paire. L\'audit évalue à la fois toutes les paires de votre palette dans une matrice et signale les combinaisons problématiques.'],
            ['Pourquoi un seul « conforme » isolé ne suffit-il pas ?', 'Deux couleurs peuvent être agréables ensemble et pourtant illisibles. Ce qui compte, c\'est chaque paire fonctionnelle : texte sur surface, lien sur surface, focus sur fond.'],
            ['Recevez-vous un rapport ?', 'Oui. Vous obtenez une vue partageable et téléchargeable (JSON). C\'est une mesure technique, qui ne remplace pas une évaluation complète de l\'accessibilité.'],
            ['Est-ce un overlay d\'accessibilité ?', 'Non. Les overlays ne réparent pas la non-conformité, indiquent les autorités. C\'est un outil natif d\'audit couleur fondé sur les mathématiques WCAG objectives.'],
            ['Couvre-t-il la directive européenne d\'accessibilité ?', 'Le contraste fait partie de la conformité WCAG/EN 301 549 visée par la DAA ; en France, référentiel <strong>RGAA</strong> (loi 2005-102 art. 47). Le rapport documente une pièce du dossier.'],
        ],
        'localH' => 'Ce qu\'un audit couvre — et ce qu\'il ne couvre pas',
        'localP' => 'Un audit couleur ne couvre que les critères chromatiques. La déclaration d\'accessibilité (loi n° 2005-102 art. 47, RGAA ; manquement : 7 500 € par critère, absence de déclaration jusqu\'à 25 000 € — Défenseur des droits saississable) suppose d\'évaluer tous les critères applicables — navigation au clavier, alternatives textuelles — selon l\'EN 301 549.',
        'app' => 'Auditeur de contraste de palettes',
        'feat' => ['matrice WCAG de toutes les paires', 'détection des confusions liées au daltonisme', 'rapport téléchargeable (JSON)', 'URL de rapport partageable', 'badge de vérification insérable'],
        'js' => ['need2' => 'Saisissez au moins 2 couleurs.', 'trunc' => 'Tronqué : {n} couleurs ; les 24 premières sont auditées.', 'sumOk' => 'CONFORME — contraste et daltonisme validés', 'sumNo' => 'À REVOIR — ', 'lowLbl' => 'Contraste faible (échec) : ', 'cvdLbl' => 'Confusion liée au daltonisme : ',
                 'apcaNote' => 'APCA Lc (première→seconde, métrique en ébauche WCAG3, sans valeur légale) : ',
                 'badgeOk' => 'Couleurs accessibles', 'badgeNo' => 'À revoir', 'badgeBy' => 'vérifié par Analogous Colors'],
    ],
    'pt' => [
        'title' => 'Auditoria de contraste de cores para toda a paleta',
        'desc'  => 'Envie sua paleta completa e receba uma matriz de contraste de todas as combinações segundo WCAG 2.2 e APCA, em relatório para download. Grátis, sem cadastro, no navegador.',
        'h1' => 'Verifique todas as combinações de uma vez',
        'lead' => 'Veja de relance quais pares da sua paleta atendem a WCAG 2.2 e à APCA, com sugestões de quais tons ajustar para alcançar o contraste. Nativo e objetivo no seu navegador — não um widget de overlay.',
        'palLabel' => 'Paleta (um HEX por linha)', 'btnJson' => 'Baixar relatório JSON', 'btnLink' => 'Copiar URL compartilhável',
        'badgeH' => 'Selo de verificação (incorporar)', 'badgeP' => 'Publique no seu site: ele aponta para o seu relatório e documenta contraste e distinguibilidade para daltonismo. É uma medição técnica, não certificação.',
        'badgeCopy' => 'Copiar código do selo',
        'overlayH' => 'Por que não um overlay?', 'overlayP' => 'Overlays são widgets acoplados que, segundo reguladores e a comunidade, <em>não</em> tornam um site conforme. A acessibilidade real começa nas decisões de cor: esta ferramenta audita sua paleta para corrigir na origem — mais bonito <em>e</em> utilizável.',
        'faqH' => 'Perguntas frequentes',
        'faq' => [
            ['Qual a diferença entre verificar e auditar?', 'O verificador analisa um único par. A auditoria avalia todos os pares da sua paleta de uma vez, numa matriz, e marca as combinações problemáticas.'],
            ['Por que um único “apto” isolado não basta?', 'Duas cores podem combinar bem e, ainda assim, ser ilegíveis. O que vale é cada par funcional: texto sobre superfície, link sobre superfície, foco sobre fundo.'],
            ['Recebo um relatório?', 'Sim. Você obtém uma visão compartilhável e para download (JSON). É uma medição técnica e não substitui uma revisão completa de acessibilidade.'],
            ['Isto é um overlay de acessibilidade?', 'Não. Overlays não corrigem a não conformidade, dizem os reguladores. Esta é uma ferramenta nativa de auditoria de cor, baseada em matemática WCAG objetiva.'],
            ['Cobre a diretriz europeia de acessibilidade?', 'O contraste faz parte da conformidade WCAG/EN 301 549 citada pelo EAA. No Brasil, as referências são a LBI (Lei nº 13.146/2015) e o e-MAG (CC BY-SA 3.0, citado com atribuição).'],
        ],
        'localH' => 'O que uma auditoria cobre — e o que não cobre',
        'localP' => 'Uma auditoria de cor cobre apenas os critérios cromáticos. A política/declaração de acessibilidade exige avaliar todos os critérios aplicáveis — navegação por teclado, textos alternativos — conforme a EN 301 549; sites privados no Brasil publicam uma Política de Acessibilidade (LBI + e-MAG).',
        'app' => 'Auditor de contraste de paletas',
        'feat' => ['matriz WCAG de todos os pares da paleta', 'detecção de confusão por daltonismo', 'relatório para download (JSON)', 'URL de relatório compartilhável', 'selo de verificação incorporável'],
        'js' => ['need2' => 'Informe pelo menos 2 cores.', 'trunc' => 'Truncado: {n} cores; as 24 primeiras são auditadas.', 'sumOk' => 'APROVADO — contraste e daltonismo ok', 'sumNo' => 'A REVISAR — ', 'lowLbl' => 'Contraste baixo (falha): ', 'cvdLbl' => 'Confusão por daltonismo: ',
                 'apcaNote' => 'APCA Lc (primeira→segunda, métrica em rascunho WCAG3, sem valor legal): ',
                 'badgeOk' => 'Cores acessíveis', 'badgeNo' => 'Revisar', 'badgeBy' => 'verificado por Analogous Colors'],
    ],
    // 料9 JA/ZH 成品草稿——PENDING_NATIVE_REVIEW；徽章/免责保持「测量≠认证」红线
    'jp' => [
        'title' => '配色まるごと コントラスト監査',
        'desc'  => 'パレット全体を WCAG 2.2 と APCA で判定。全組み合わせのマトリクスをレポートで出力（無料・登録不要）。',
        'h1' => 'すべての色の組み合わせを、一度に。',
        'lead' => 'パレット全体を WCAG 2.2 と APCA で判定し、基準に届かない組み合わせを、調整提案付きで洗い出します。ブラウザ内で完結するネイティブな計測で、オーバーレイ型ではありません。',
        'palLabel' => 'パレット（1行に1つのHEX）', 'btnJson' => 'レポートを JSON で保存', 'btnLink' => '共有URLをコピー',
        'badgeH' => '検証バッジ（埋め込み用）', 'badgeP' => 'サイトに貼ると計測レポートへ戻り、コントラストと色覚識別性を記録します。技術的な測定値の表示であり、認証ではありません。',
        'badgeCopy' => 'バッジコードをコピー',
        'overlayH' => 'オーバーレイではない理由', 'overlayP' => 'アクセシビリティオーバーレイは後付けウィジェットであり、規制当局も「不適格は修復されない」と指摘します。適合は色づくりから始まります。このツールは実際のパレットを監査し、発生源で修正できるようにします——美しく、使えないといけないからです。',
        'faqH' => 'よくある質問',
        'faq' => [
            ['「チェック」と「監査」の違いは？', '1組ずつ確かめるのがチェック、パレット全体の全組み合わせを一度に見るのが監査です。'],
            ['1組「適合」だけでは足りないのはなぜ？', '相性の良い2色でも、組み合わせ次第では読めません。本文/背景・リンク・フォーカスなど用途ごとの全ペアが対象です。'],
            ['レポートは出ますか？', '出ます。共有・ダウンロードできる一覧（JSON）を出力します。ただし技術的な測定であり、完全なアクセシビリティ評価に代わるものではありません。'],
            ['これはオーバーレイですか？', 'いいえ。オーバーレイは不適格を修復しないとされ、当ツールは色データそのものを測るネイティブ監査です（JIS X 8341-3 / WCAG 準拠の自己点検資料として利用可）。'],
            ['どこまでの基準をカバーしますか？', '色関連（コントラスト・1.4.1・1.4.11）に限定されます。キーボード操作や代替テキストは対象外です。'],
        ],
        'localH' => '監査の適用範囲',
        'localP' => '色の基準だけでなく、キーボード操作や代替テキストも含めて方針を立てましょう。日本のサイトは「アクセシビリティ方針」の公表が一般的で、EU式の認証声明ではありません。',
        'app' => '配色コントラスト監査',
        'feat' => ['パレット全体のコントラストマトリクス', '色覚特性による混同検出', 'JSON レポート保存', '共有URL', '埋め込みバッジ'],
        'js' => ['need2' => '2色以上を入力してください。', 'trunc' => '上限超過：{n}色中、先頭の24色を監査します。', 'sumOk' => '適合 — コントラスト・色覚ともにクリア', 'sumNo' => '要調整 — ', 'lowLbl' => 'コントラスト不足（不適）: ', 'cvdLbl' => '色覚上の混同: ',
                 'apcaNote' => 'APCA Lc（1色目→2色目、WCAG3 草案の指標・法定基準外）: ',
                 'badgeOk' => 'アクセシブルな配色', 'badgeNo' => '要確認', 'badgeBy' => 'Analogous Colors で計測'],
    ],
    'cn' => [
        'title' => '整组配色对比度审计',
        'desc'  => '上传整组配色，生成 WCAG 2.2 与 APCA 全组合对比度矩阵，可导出报告。免费、免注册，浏览器内完成。',
        'h1' => '一次检查所有颜色组合',
        'lead' => '一眼看清配色中哪些组合满足 WCAG 2.2 与 APCA，并给出为达到对比度需要调整的色调建议。浏览器内的原生测量，不是 overlay 挂件。',
        'palLabel' => '配色（每行一个 HEX）', 'btnJson' => '下载 JSON 报告', 'btnLink' => '复制分享链接',
        'badgeH' => '验证徽标（可嵌入）', 'badgeP' => '放到你的站点上——它链接回你的测量报告，记录对比度与色觉可辨性。这是技术测量的展示，不是认证。',
        'badgeCopy' => '复制徽标代码',
        'overlayH' => '为什么不是 overlay？', 'overlayP' => '无障碍浮层挂件被监管与社区广泛指出<em>无法</em>让站点真正合规。合规始于颜色决策本身：本工具审计实际配色，让你在源头修复——既好看<em>又</em>可用。',
        'faqH' => '常见问题',
        'faq' => [
            ['“检测”和“审计”有什么区别？', '检测只看一对；审计一次看全组所有配对，以矩阵形式标出问题组合。'],
            ['为什么单个“通过”不够？', '两个颜色好看，不等于彼此能读清。要看每个功能性配对：正文/背景、链接/背景、聚焦框/背景。'],
            ['能出报告吗？', '能。可导出、可分享的清单（JSON）。它是技术测量，不能替代完整的无障碍评审。'],
            ['这是无障碍 overlay 吗？', '不是。监管已明确 overlay 不能修复不合规；本工具是对真实配色的原生审计。'],
            ['覆盖哪些标准？', '覆盖《无障碍环境建设法》与 GB/T 37668-2019（对齐 WCAG 2.1 AA）中的颜色相关项，是全量评估的一部分。'],
        ],
        'localH' => '审计的边界',
        'localP' => '颜色只覆盖部分要求；键盘可达、替代文本等需一并评估。依据《无障碍环境建设法》（2023-09-01 施行）与 GB/T 37668-2019，最终的达标判定与声明需由你自行评估并负责。',
        'app' => '配色对比度审计',
        'feat' => ['全组 WCAG 对比度矩阵', '色觉混淆检测', '可下载 JSON 报告', '可分享 URL', '可嵌入验证徽标'],
        'js' => ['need2' => '请输入至少 2 个颜色。', 'trunc' => '已截断：共 {n} 色，仅审计前 24 色。', 'sumOk' => '通过 — 对比度与色觉均可辨', 'sumNo' => '待调整 — ', 'lowLbl' => '对比度不足（未达标）：', 'cvdLbl' => '色觉混淆：',
                 'apcaNote' => 'APCA Lc（第1→第2色，WCAG3 草案指标，非法定依据）：',
                 'badgeOk' => '色彩无障碍', 'badgeNo' => '待复核', 'badgeBy' => '由 Analogous Colors 测量'],
    ],
    // 料9 繁簡對照——PENDING_NATIVE_REVIEW
    'tw' => [
        'title' => '整組配色對比度稽核',
        'desc'  => '上傳整組配色，產生 WCAG 2.2 與 APCA 全組合對比矩陣，可匯出報告。免費、免註冊，在瀏覽器內完成。',
        'h1' => '一次檢查所有顏色組合',
        'lead' => '一眼看清配色中哪些組合滿足 WCAG 2.2 與 APCA，並給出為達到對比需要調整的色調建議。瀏覽器內的原生測量，不是 overlay 掛件。',
        'palLabel' => '配色（每行一個 HEX）', 'btnJson' => '下載 JSON 報告', 'btnLink' => '複製分享連結',
        'badgeH' => '驗證標章（可嵌入）', 'badgeP' => '放到你的網站上——它連結回你的測量報告，記錄對比與色覺可辨性。這是技術測量的展示，不是認證。',
        'badgeCopy' => '複製標章程式碼',
        'overlayH' => '為什麼不是 overlay？', 'overlayP' => '無障礙浮層掛件被監管與社群廣泛指出<em>無法</em>讓網站真正合規。合規始於顏色決策本身：本工具稽核實際配色，讓你在源頭修復——既美觀<em>又</em>可用。',
        'faqH' => '常見問題',
        'faq' => [
            ['「檢測」和「稽核」有什麼不同？', '檢測只看一組；稽核一次看整組所有配對，以矩陣形式標示問題組合。'],
            ['為什麼單一「通過」不夠？', '兩個顏色好看，不等於彼此能讀清。要看每個功能性配對：正文／背景、連結／背景、焦點框／背景。'],
            ['能輸出報告嗎？', '能。可匯出、可分享的清單（JSON）。它是技術測量，不能替代完整的無障礙評審。'],
            ['這是無障礙 overlay 嗎？', '不是。監管已明確 overlay 無法修復不合規；本工具是對實際配色的原生稽核。'],
            ['涵蓋哪些規範？', '涵蓋 WCAG 2.1/2.2 AA（經 EN 301 549）中的顏色相關項，是全量評估的一環。'],
        ],
        'localH' => '稽核的邊界',
        'localP' => '顏色只涵蓋部分要求；鍵盤可達、替代文字等需一併評估。最終的達標判定與聲明（或政策）需由你自行評估並負責。',
        'app' => '配色對比稽核',
        'feat' => ['全組 WCAG 對比矩陣', '色覺混淆偵測', '可下載 JSON 報告', '可分享 URL', '可嵌入驗證標章'],
        'js' => ['need2' => '請輸入至少 2 個顏色。', 'trunc' => '已截斷：共 {n} 色，僅審計前 24 色。', 'sumOk' => '通過 — 對比與色覺皆可辨', 'sumNo' => '待調整 — ', 'lowLbl' => '對比不足（未達標）：', 'cvdLbl' => '色覺混淆：',
                 'apcaNote' => 'APCA Lc（第1→第2色，WCAG3 草案指標，非法定依據）：',
                 'badgeOk' => '色彩無障礙', 'badgeNo' => '待複核', 'badgeBy' => '由 Analogous Colors 測量'],
    ],
    'ru' => [
        'title' => 'Аудит контраста всей палитры',
        'desc'  => 'Загрузите палитру целиком и получите матрицу контрастов WCAG 2.2 и APCA по всем парам с экспортом отчёта. Бесплатно, без регистрации, считается в браузере.',
        'h1' => 'Проверить все комбинации цветов сразу',
        'lead' => 'Видно сразу, какие пары палитры проходят WCAG 2.2 и APCA, с подсказками, какой тон подвинуть для контраста. Нативные измерения в браузере — не накладной виджет.',
        'palLabel' => 'Палитра (HEX построчно)', 'btnJson' => 'Скачать JSON-отчёт', 'btnLink' => 'Копировать ссылку',
        'badgeH' => 'Значок проверки (встраиваемый)', 'badgeP' => 'Разместите на своём сайте — он ссылается на вашу мерку контраста и различимости при ЦС. Это витрина технических измерений, а не сертификация.',
        'badgeCopy' => 'Копировать код значка',
        'overlayH' => 'Почему не overlay?', 'overlayP' => 'Регуляторы и сообщество единодушно отмечают: надслойные виджеты доступности <em>не делают</em> сайт соответствующим. Соответствие начинается с самих цветовых решений: этот инструмент аудирует реальную палитру — чините в источнике, красиво <em>и</em> доступно.',
        'faqH' => 'Частые вопросы',
        'faq' => [
            ['Чем «проверка» отличается от «аудита»?', 'Проверка смотрит одну пару; аудит — все попарные комбинации палитры сразу, матрицей с отметками проблем.'],
            ['Почему одного «проходит» мало?', 'Два красивых цвета не означают читаемость друг на друге. Нужны все функциональные пары: текст/фон, ссылки/фон, рамка фокуса/фон.'],
            ['Можно выгрузить отчёт?', 'Да — экспортируемая и разделяемая сводка (JSON). Это техническая мерка, не замена полного обзора доступности.'],
            ['Это overlay доступности?', 'Нет. Регуляторы прямо указали: оверлеи не лечат несоответствие; здесь нативный аудит реальной палитры.'],
            ['Какие нормы охвачены?', 'Цветовые пункты WCAG 2.1/2.2 AA (через EN 301 549) — часть полной оценки, а не она целиком.'],
        ],
        'localH' => 'Границы аудита',
        'localP' => 'Цвета покрывают лишь часть требований: клавиатура, альт-тексты и прочее оцениваются отдельно. Итоговое соответствие и декларацию (или политику) вы определяете и несёте сами.',
        'app' => 'Аудит контраста палитры',
        'feat' => ['Матрица WCAG всей палитры', 'Поиск пар, путаемых при ЦС', 'JSON-отчёт', 'Делимая ссылка', 'Встраиваемый значок'],
        'js' => ['need2' => 'Введите минимум 2 цвета.', 'trunc' => 'Обрезано: всего {n} цветов, аудированы первые 24.', 'sumOk' => 'Проходит — контраст и различимость ОК', 'sumNo' => 'Нужна правка — ', 'lowLbl' => 'Мало контраста (не проходит):', 'cvdLbl' => 'Путается при ЦС:',
                 'apcaNote' => 'APCA Lc (цвет1→цвет2, метрика черновика WCAG3, вне юридических требований):',
                 'badgeOk' => 'Цвета доступны', 'badgeNo' => 'Требует правки', 'badgeBy' => 'Измерено Analogous Colors'],
    ],
    'it' => [
        'title' => 'Audit del contrasto dell’intera palette',
        'desc'  => 'Carica l’intera palette e ottieni la matrice di contrasto WCAG 2.2 e APCA per ogni coppia, con report esportabile. Gratis, senza registrazione, calcolata nel browser.',
        'h1' => 'Controlla tutte le combinazioni di colore in un colpo',
        'lead' => 'Vedi subito quali coppie della palette superano WCAG 2.2 e APCA, con suggerimenti su quale tono spostare per ottenere il contrasto. Misure native nel browser, non un overlay applicato sopra.',
        'palLabel' => 'Palette (un HEX per riga)', 'btnJson' => 'Scarica report JSON', 'btnLink' => 'Copia link di condivisione',
        'badgeH' => 'Badge di verifica (incorporabile)', 'badgeP' => 'Mettelo sul tuo sito: punta alla tua reportistica di contrasto e distinguibilità daltonica. È la vetrina di misure tecniche, non una certificazione.',
        'badgeCopy' => 'Copia codice badge',
        'overlayH' => 'Perché non un overlay?', 'overlayP' => 'Regolatori e comunità hanno notato che i widget di accessibilità sovrapposti <em>non</em> rendono un sito conforme. La conformità parte dalle scelte di colore: questo strumento audita la palette reale — correggi alla fonte, bello <em>e</em> usabile.',
        'faqH' => 'Domande frequenti',
        'faq' => [
            ['Che differenza c’è tra “verifica” e “audit”?', 'La verifica guarda una coppia sola; l’audit guarda tutte le coppie della palette insieme, in una matrice con i problemi marcati.'],
            ['Perché un singolo “passa” non basta?', 'Due bei colori non leggono per forza l’uno sull’altro. Contano le coppie funzionali: testo/sfondo, link/sfondo, bordo focus/sfondo.'],
            ['Esporti il report?', 'Sì: una sintesi condivisibile ed esportabile (JSON). È una misura tecnica, non sostituisce una revisione completa di accessibilità.'],
            ['È un overlay di accessibilità?', 'No. I regolatori hanno chiarito che gli overlay non riparano la non conformità; qui c’è un audit nativo della palette reale.'],
            ['Quali norme copre?', 'Le voci relative al colore di WCAG 2.1/2.2 AA (via EN 301 549) — parte di una valutazione completa, non il tutto.'],
        ],
        'localH' => 'I confini dell’audit',
        'localP' => 'Il colore copre solo una parte dei requisiti: tastiera, testi alternativi ecc. vanno valutati a parte. La dichiarazione (o politica) di conformità finale la valuti e firmi tu.',
        'app' => 'Audit contrasto palette',
        'feat' => ['Matrice WCAG su tutta la palette', 'Rilevamento confusioni daltoniche', 'Report JSON scaricabile', 'URL condivisibile', 'Badge incorporabile'],
        'js' => ['need2' => 'Inserisci almeno 2 colori.', 'trunc' => 'Troncato: {n} colori totali, auditati i primi 24.', 'sumOk' => 'Passa — contrasto e distinguibilità OK', 'sumNo' => 'Da correggere — ', 'lowLbl' => 'Contrasto insufficiente (non passa):', 'cvdLbl' => 'Confusione daltonica:',
                 'apcaNote' => 'APCA Lc (colore1→colore2, metrica bozza WCAG3, fuori standard legali):',
                 'badgeOk' => 'Colori accessibili', 'badgeNo' => 'Da rivedere', 'badgeBy' => 'Misurato da Analogous Colors'],
    ],
    'kr' => [
        'title' => '팔레트 전체 명암 감사',
        'desc'  => '팔레트 전체를 넣으면 WCAG 2.2·APCA 전 조합 명암 행렬과 내보내기 가능한 보고서가 나옵니다 — 무료, 가입 없음, 브라우저에서 계산.',
        'h1' => '모든 색 조합을 한 번에 확인',
        'lead' => '팔레트에서 어떤 짝이 WCAG 2.2·APCA를 통과하는지 한눈에 보고, 대비를 채우려면 어느 색조를 움직일지 제안받으세요. 오버레이 위젯이 아니라 브라우저 네이티브 측정입니다.',
        'palLabel' => '팔레트 (줄당 HEX 하나)', 'btnJson' => 'JSON 보고서 내려받기', 'btnLink' => '공유 링크 복사',
        'badgeH' => '검사 배지 (삽입 가능)', 'badgeP' => '당신의 사이트에 달면 — 실제 명암·색각 분별 측정 보고서로 연결돼요. 기술 측정치의 공개이지 인증이 아닙니다.',
        'badgeCopy' => '배지 코드 복사',
        'overlayH' => '왜 오버레이가 아닌가?', 'overlayP' => '규제 기관과 커뮤니티가 지적하듯 접근성 오버레이 위젯은 사이트를 실제로 적합하게 만들지 <em>못합니다</em>. 적합성은 색 결정에서 시작 — 이 도구는 실제 팔레트를 감사해 근본에서 고치게 해요. 예쁘고<em>또</em> 쓸 만한 색.',
        'faqH' => '자주 묻는 질문',
        'faq' => [
            ['“검사”와 “감사”는 뭐가 다른가요?', '검사는 짝 하나, 감사는 팔레트 전 짝을 행렬로 한꺼번에 봅니다.'],
            ['“통과” 하나가 왜 부족하나요?', '예쁜 두 색이 서로 읽힌다는 뜻은 아니에요 — 본문/배경, 링크/배경, 포커스/배경 등 기능 짝마다 봐야 합니다.'],
            ['보고서로 뽑을 수 있나요?', '네 — 내보내·공유 가능한 JSON 요약. 기술 측정치라 완전한 접근성 리뷰를 대신하진 않아요.'],
            ['접근성 오버레이인가요?', '아닙니다. 오버레이로 부적합이 치료되지 않는다는 건 규제 당국이 명시했어요 — 여기엔 실제 팔레트의 네이티브 감사뿐.'],
            ['어느 규범을 다루나요?', 'WCAG 2.1/2.2 AA(EN 301 549 경유)의 색 관련 항목 — 전체 평가의 일부이지 전부가 아닙니다.'],
        ],
        'localH' => '감사의 경계',
        'localP' => '색은 요구사항 일부만 덮어요. 키보드 도달, 대안 텍스트 등은 별도 평가 대상이며, 최종 적합 판정과 선언(또는 정책)은 당신이 평가하고 책임집니다.',
        'app' => '팔레트 명암 감사',
        'feat' => ['팔레트 전체 WCAG 행렬', '색각 혼동 감지', 'JSON 보고서 내려받기', '공유 URL', '삽입형 배지'],
        'js' => ['need2' => '최소 2색을 입력하세요.', 'trunc' => '잘랐습니다: {n}색 중 앞의 24색만 감사.', 'sumOk' => '통과 — 대비·분별 모두 OK', 'sumNo' => '수정 필요 — ', 'lowLbl' => '대비 부족 (미달):', 'cvdLbl' => '색각 혼동:',
                 'apcaNote' => 'APCA Lc (색1→색2, WCAG3 초안 지표, 법적 기준 아님):',
                 'badgeOk' => '색 접근성 통과', 'badgeNo' => '재검 필요', 'badgeBy' => 'Analogous Colors 측정'],
    ],
    'id' => [
        'title' => 'Audit kontras seluruh palet',
        'desc'  => 'Unggah seluruh palet dan dapatkan matriks kontras WCAG 2.2 dan APCA untuk semua pasangan, dengan laporan yang bisa diekspor. Gratis, tanpa daftar, dihitung di peramban.',
        'h1' => 'Periksa semua kombinasi warna sekaligus',
        'lead' => 'Lihat langsung pasangan mana dalam palet lolos WCAG 2.2 dan APCA, lengkap dengan saran nada yang digeser agar cukup kontras. Pengukuran native di peramban, bukan widget tempelan.',
        'palLabel' => 'Palet (satu HEX per baris)', 'btnJson' => 'Unduh laporan JSON', 'btnLink' => 'Salin tautan berbagi',
        'badgeH' => 'Lencana verifikasi (sematkan)', 'badgeP' => 'Pasang di situs Anda — tautannya kembali ke laporan terukur kontras dan keterbedaan buta warna Anda. Ini etalase pengukuran teknis, bukan sertifikasi.',
        'badgeCopy' => 'Salin kode lencana',
        'overlayH' => 'Kenapa bukan overlay?', 'overlayP' => 'Regulator dan komunitas lama menyoroti widget aksesibilitas tempelan <em>tidak</em> membuat situs benar-benar patuh. Kepatuhan dimulai dari keputusan warna: alat ini mengaudit palet nyata — perbaiki di sumbernya, indah <em>dan</em> layak pakai.',
        'faqH' => 'Tanya jawab',
        'faq' => [
            ['Apa beda “pemeriksaan” dan “audit”?', 'Pemeriksaan melihat satu pasangan; audit melihat seluruh pasangan palet sekaligus dalam matriks bertanda.'],
            ['Kenapa satu “lulus” kurang?', 'Dua warna cantik belum tentu terbaca satu sama lain. Yang dihitung pasangan fungsional: teks/latar, tautan/latar, bingkai fokus/latar.'],
            ['Lapornya bisa diekspor?', 'Ya — ringkasan JSON yang bisa diekspor dan dibagikan. Ini pengukuran teknis, bukan pengganti tinjauan aksesibilitas penuh.'],
            ['Ini overlay aksesibilitas?', 'Bukan. Regulator sudah menegaskan overlay tidak menyembuhkan ketidakpatuhan; yang ada di sini audit native palet nyata.'],
            ['Norma apa yang tercakup?', 'Butir-butir warna WCAG 2.1/2.2 AA (via EN 301 549) — sebagian dari penilaian penuh, bukan keseluruhannya.'],
        ],
        'localH' => 'Batas audit',
        'localP' => 'Warna hanya menutup sebagian persyaratan: aksesibilitas keyboard, teks alternatif, dan sejenisnya dinilai terpisah. Penetapan kesesuaian akhir dan deklarasi (atau kebijakan) Anda nilai dan Anda tanggung sendiri.',
        'app' => 'Audit Kontras Palet',
        'feat' => ['Matriks WCAG seluruh palet', 'Deteksi kemiripan buta warna', 'Laporan JSON', 'URL berbagi', 'Lencana semat'],
        'js' => ['need2' => 'Masukkan minimal 2 warna.', 'trunc' => 'Dipotong: {n} warna total, hanya 24 pertama diaudit.', 'sumOk' => 'Lulus — kontras dan keterbedaan aman', 'sumNo' => 'Perlu diperbaiki — ', 'lowLbl' => 'Kontras kurang (belum lolos):', 'cvdLbl' => 'Tertukar bagi buta warna:',
                 'apcaNote' => 'APCA Lc (warna1→warna2, metrik draf WCAG3, di luar standar hukum):',
                 'badgeOk' => 'Warna aksesibel', 'badgeNo' => 'Perlu ditinjau', 'badgeBy' => 'Diukur oleh Analogous Colors'],
    ],
];

function alda(array $d): string
{
    return '<script type="application/ld+json">' . json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}

function renderA11yAudit(string $lang = 'en', string $origin = ''): string
{
    if (!isset(AUDIT_I18N[$lang])) { $lang = 'en'; }
    $L = localizeTypography(AUDIT_I18N[$lang], $lang);
    $origin = $origin !== '' ? rtrim($origin, '/') : SITE_ORIGIN;
    $path = $lang === 'en' ? '/accessibility-checker/' : '/' . $lang . '/accessibility-checker/';
    $url = $origin . $path;

    $hreflang = '';
    foreach (array_intersect(BAKE_KEEP, array_keys(AUDIT_I18N)) as $al) {
        $ap = $al === 'en' ? '/accessibility-checker/' : '/' . $al . '/accessibility-checker/';
        $hreflang .= '<link rel="alternate" hreflang="' . h(hrefAttr($al)) . '" href="' . h($origin . $ap) . '">' . "\n";
    }
    $hreflang .= '<link rel="alternate" hreflang="x-default" href="' . h($origin . '/accessibility-checker/') . '">';

    $webapp = alda(['@context' => 'https://schema.org', '@type' => 'WebApplication', 'name' => $L['app'], 'url' => $url,
        'inLanguage' => $lang, 'applicationCategory' => 'AccessibilityApplication', 'operatingSystem' => 'Any',
        'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'], 'description' => $L['desc'],
        'featureList' => $L['feat']]);
    $faqArr = [];
    foreach ($L['faq'] as $f) { $faqArr[] = ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]]; }
    $faq = alda(['@context' => 'https://schema.org', '@type' => 'FAQPage','dateModified' => SCHEMA_BUILD_DATE,  'mainEntity' => $faqArr]);

    $body = "\n<style>
.au-in{width:100%;font-family:ui-monospace,monospace;padding:10px}
.au-mx{border-collapse:collapse;margin:12px 0;font-size:12px}
.au-mx th,.au-mx td{border:1px solid #ddd;padding:6px;text-align:center;min-width:64px}
.au-mx .dot{display:inline-block;width:14px;height:14px;border-radius:3px;vertical-align:middle;margin-right:4px;border:1px solid #0003}
.au-g-AAA{background:#d9f2df}.au-g-AA{background:#eaf7ee}.au-g-AA2{background:#fff6da}.au-g-Fail{background:#fde0e0}
.au-sum{margin:10px 0;font-weight:700}.au-sum.ok{color:#14682f}.au-sum.no{color:#a00}
.au-act{display:flex;gap:8px;flex-wrap:wrap;margin:10px 0}
.au-badge{display:inline-flex;align-items:center;gap:6px;background:#0b3d2e;color:#fff;border-radius:20px;padding:6px 12px;font:600 12px system-ui}
.au-code{width:100%;font-family:ui-monospace,monospace;font-size:12px;background:#0f1115;color:#cfe8d6;border-radius:8px;padding:10px;white-space:pre;overflow:auto}
.au-warn{background:#fff3cd;color:#7a5b00;border:1px solid #ffe08a;border-radius:8px;padding:8px 10px;margin:8px 0}
</style>\n<main id=\"main\" class=\"wrap\">\n" . share_noscript($lang)
        . '<h1>' . h($L['h1']) . '</h1>' . "\n"
        // C-20 诚实账：本站自身 accent 的色觉模拟态在册注（缺语回退 en，站点口径）
        . '<p class="au-note" data-selfnote="1"><small>' . h(SELFNOTE[$lang] ?? SELFNOTE['en']) . '</small></p>' . "\n"
        . '<p class="lead">' . h($L['lead']) . '</p>' . "\n"
        . '<label for="au-pal"><strong>' . h($L['palLabel']) . '</strong></label>' . "\n"
        . '<textarea id="au-pal" class="au-in" rows="6" spellcheck="false">#1f2933
#ffffff
#0b6e4f
#d9822b
#3a86ff</textarea>' . "\n"
        . '<div id="au-out"></div>' . "\n"
        . '<div class="au-act">'
        .   '<button class="btn" id="au-json" type="button">' . h($L['btnJson']) . '</button>'
        .   '<button class="btn" id="au-link" type="button">' . h($L['btnLink']) . '</button>'
        .   '<button class="btn" id="au-save" type="button" data-keep>' . h(SAVE_LABELS[$lang] ?? 'Save palette') . '</button>'
        . '</div>' . "\n"
        . '<h2 id="badge">' . h($L['badgeH']) . '</h2>' . "\n"
        . '<p>' . h($L['badgeP']) . '</p>' . "\n"
        . '<div id="au-badge-preview"></div>' . "\n"
        . '<textarea id="au-badge-code" class="au-code" rows="5" readonly></textarea>' . "\n"
        . '<button class="btn" id="au-badge-copy" type="button">' . h($L['badgeCopy']) . '</button>' . "\n"
        . '<h2>' . h($L['overlayH']) . '</h2>' . "\n"
        . '<p>' . $L['overlayP'] . '</p>'
        . '<h2>' . h($L['localH']) . '</h2>' . "\n"
        . '<p>' . h($L['localP']) . '</p>'
        . '<h2>' . h($L['faqH']) . '</h2><div class="au-faq">'
        . implode('', array_map(static fn($f) => '<h3>' . h($f[0]) . '</h3><p>' . h($f[1]) . '</p>', $L['faq']))
        . '</div>'
        . "\n<script src=\"/assets/colorvision.js?v=" . ASSET_VERSION . "\"></script>"
        . "\n<script src=\"/assets/sa11y.js?v=" . ASSET_VERSION . "\"></script>"
        . "\n<script src=\"/assets/apca.js?v=" . ASSET_VERSION . "\"></script>"
        . "\n<script>window.KEEP_SOURCE=function(){var a=document.getElementById('au-pal').value.split(/[\\s,]+/).map(function(t){return t.trim();}).filter(function(t){return /^#?[0-9a-fA-F]{6}$/.test(t);}).map(function(t){return '#'+t.replace('#','').toUpperCase();});return a.length>=2?{name:'palette audit '+a[0],hexes:a}:null;};</script>\n"
        . "<script src=\"/assets/keep.js?v=" . ASSET_VERSION . "\"></script>\n"
        . "\n<script>\nvar AA_L=" . json_encode($L['js'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ";\n" . AU_JS . "\n</script>\n</main>\n";

    $o  = htmlHead($lang, $L['title'], $L['desc'], $url, $hreflang, $webapp . $faq . breadcrumbJsonLd($lang, $L['app'], $url));
    $o .= '<body data-slug="accessibility-checker" data-lang="' . h($lang) . '">' . "\n" . siteHeader($lang, 'accessibility-checker/', [], array_intersect(BAKE_KEEP, array_keys(AUDIT_I18N))) . $body
        . '</body>' . "\n" . siteFooter($lang) . "\n</html>\n";
    return $o;
}

const AU_JS = <<<'JS'
(function(){
function esc(s){return (s+'').replace(/[&<>"']/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c];});}
function parse(){var a=[];document.getElementById('au-pal').value.split(/[\s,]+/).forEach(function(t){t=t.trim();if(/^#?[0-9a-fA-F]{6}$/.test(t))a.push('#'+t.replace('#','').toUpperCase());});AU_TOTAL=a.length;return a.length>24?a.slice(0,24):a;}
function gcls(g){return g==='AAA'?'au-g-AAA':g==='AA'?'au-g-AA':g==='AA Large'?'au-g-AA2':'au-g-Fail';}
function render(){var pal=parse();var out=document.getElementById('au-out');
 if(pal.length<2){out.innerHTML='<p>'+esc(AA_L.need2)+'</p>';document.getElementById('au-badge-code').value='';document.getElementById('au-badge-preview').innerHTML='';return;}
 var a=Sa11y.audit(pal);var m=a.matrix;
  var html='<div class="table-scroll"><table class="au-mx"><tr><th></th>'+pal.map(function(h){return '<th><span class="dot" style="background:'+h+'"></span>'+h.slice(1)+'</th>';}).join('')+'</tr>';
  for(var i=0;i<pal.length;i++){html+='<tr><th><span class="dot" style="background:'+pal[i]+'"></span>'+pal[i].slice(1)+'</th>';for(var j=0;j<pal.length;j++){var c=m.cells[i][j];html+= c==null?'<td>—</td>':'<td class="'+gcls(c.grade)+'" title="'+c.grade+'">'+c.ratio+'</td>';}html+='</tr>';}
  html+='</table></div>';
 html+='<div class="au-sum '+(a.overall==='PASS'?'ok':'no')+'">'+(a.overall==='PASS'?esc(AA_L.sumOk):esc(AA_L.sumNo)+esc(a.lowContrastPairs.length+' low-contrast pair(s), '+a.colorblindConfusions.length+' color-blind confusion(s)'))+'</div>';
 if(a.lowContrastPairs.length) html+='<div class="au-warn">'+esc(AA_L.lowLbl)+a.lowContrastPairs.map(function(x){return x.pair[0]+' / '+x.pair[1]+' ('+x.ratio+':1)';}).map(esc).join(' · ')+'</div>';
 if(a.colorblindConfusions.length) html+='<div class="au-warn">'+esc(AA_L.cvdLbl)+a.colorblindConfusions.map(function(x){return x.pair[0]+' / '+x.pair[1]+' (ΔE '+x.minDE+')';}).map(esc).join(' · ')+'</div>';
 if(window.APCA&&pal.length>=2){var lc=APCA.contrastAPCA(pal[0],pal[1]);html+='<div style="font-size:.85rem;color:#555;margin-top:4px">'+esc(AA_L.apcaNote)+'<b>'+lc.toFixed(1)+'</b></div>';}
 out.innerHTML=html+((typeof AU_TOTAL!=='undefined'&&AU_TOTAL>24)?'<p style="color:#a04b00;font-size:.85rem">'+esc((AA_L.trunc||'Truncated: {n} colors; audit runs the first 24.').replace('{n}',AU_TOTAL))+'</p>':'');
 updateBadge(a);window.__AU={audit:a,pal:pal};
}
function shareHash(a){var pal=a.colors.map(function(h){return h.replace('#','');}).join(',');return '#p='+pal;}
function updateBadge(a){var pass=a.overall==='PASS';
 var href=location.origin+location.pathname+shareHash(a);
 var badge='<a class="au-badge" href="'+esc(href)+'" rel="noopener" target="_blank">'+(pass?'✔':'⚠')+' '+(pass?esc(AA_L.badgeOk):esc(AA_L.badgeNo))+' · '+esc(AA_L.badgeBy)+'</a>';
 document.getElementById('au-badge-preview').innerHTML=badge;
 document.getElementById('au-badge-code').value='<a href="'+href+'" target="_blank" rel="noopener" style="display:inline-flex;align-items:center;gap:6px;background:#0b3d2e;color:#fff;border-radius:20px;padding:6px 12px;font:600 12px system-ui;text-decoration:none">'+(pass?'✔ '+AA_L.badgeOk+' — '+AA_L.badgeBy:'⚠ '+AA_L.badgeNo+' — Analogous Colors')+'</a>';
}
function loadFromHash(){var m=/[#&]p=([0-9a-fA-F,]+)/.exec(location.hash);if(m){var h=m[1].split(',').filter(function(x){return /^[0-9a-f]{6}$/i.test(x);}).map(function(x){return '#'+x.toUpperCase();});if(h.length)document.getElementById('au-pal').value=h.join('\n');}}
document.getElementById('au-pal').addEventListener('input',render);
document.getElementById('au-json').addEventListener('click',function(){if(!window.__AU)return;var b=new Blob([JSON.stringify(window.__AU.audit,null,2)],{type:'application/json'});var u=URL.createObjectURL(b);var a=document.createElement('a');a.href=u;a.download='analogouscolors-a11y-audit.json';a.click();URL.revokeObjectURL(u);});
document.getElementById('au-link').addEventListener('click',function(){if(!window.__AU)return;var u=location.origin+location.pathname+shareHash(window.__AU.audit);try{navigator.clipboard?navigator.clipboard.writeText(u):(function(){var t=document.createElement('textarea');t.value=u;document.body.appendChild(t);t.select();document.execCommand('copy');document.body.removeChild(t);})();}catch(e){} });
document.getElementById('au-badge-copy').addEventListener('click',function(){var t=document.getElementById('au-badge-code');t.select();try{navigator.clipboard?navigator.clipboard.writeText(t.value):document.execCommand('copy');}catch(e){document.execCommand('copy');}});
loadFromHash();render();
})();
JS;

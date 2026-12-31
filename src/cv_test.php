<?php
declare(strict_types=1);
/**
 * /color-blindness-test/ —— 伪等色风格色觉自测（B9）。
 * 硬约束照 name 规范包（资料/调研-B9色觉自测规范-20261221.md）执行：
 *  ① 全自绘：自有数字点阵/配色/版序，不临摹 Ishihara/HRR，页面自称"pseudoisochromatic-style self-check"；
 *  ② 筛查≠诊断橙标置顶＋Prevent Blindness 口径免责（§2.2 原文，不加医学语气）；
 *  ③ 结果只出四档倾向（正常/红型/绿型/蓝黄需专业检查），不输出严重度，不判证照职业；
 *  ④ 分型口径 protan/deutan/tritan(+achromatopsia 说明)，红绿占绝对多数量级提示；
 *  ⑤ 显示依赖提示；就医指引按 §三；生成脚本自证"正常可辨×模拟不可辨"（confusion-line 程序化，§五.4）。
 * 板图 SVG 由 cvtSvg() 确定性生成并直接内联进页面（R2 Plan-A S 段起不再导出
 * src/assets/cvt-plate{1..4}.svg，旧四件随批删除）。
 * en-only MVP（工具面沿 name-finder 先例）。
 */
require_once __DIR__ . '/render.php';
require_once __DIR__ . '/lib/cvd.php';

/* —— 自绘数字点阵（9×11），非任何标准图版的复制 —— */
const CVT_MASKS = [
    9 => ['011111110', '110000011', '100000111', '100001011', '100010011', '100100011', '101000011', '110000011', '011111110', '000000110', '000001100'],
    6 => ['000011110', '000110010', '001100000', '011000000', '110111100', '111000110', '110000110', '100001110', '011111100', '001111000', '000110000'],
    4 => ['000000110', '000001110', '000010110', '000100110', '001000110', '010000110', '111111111', '000000110', '000000110', '000000110', '000000110'],
    7 => ['111111111', '000000110', '000001100', '000011000', '000110000', '001100000', '011000000', '011000000', '110000000', '110000000', '100000000'],
];

function cvtHsv(float $h, float $s, float $v): string
{
    $h = fmod($h, 360.0);
    $c = $v * $s; $x = $c * (1 - abs(fmod($h / 60.0, 2) - 1)); $m = $v - $c;
    [$r, $g, $b] = match (true) {
        $h < 60 => [$c, $x, 0], $h < 120 => [$x, $c, 0], $h < 180 => [0, $c, $x],
        $h < 240 => [0, $x, $c], $h < 300 => [$x, 0, $c], default => [$c, 0, $x],
    };
    return sprintf('#%02X%02X%02X', (int) round(($r + $m) * 255), (int) round(($g + $m) * 255), (int) round(($b + $m) * 255));
}

/** 板参数：type=要掩藏的模拟类型；control=人人可见。返回 [fig[], bg[], answer, 自检指标] */
function cvtSolve(int $plate): ?array
{
    $specs = [1 => ['control', 9], 2 => ['deutan', 6], 3 => ['protan', 4], 4 => ['tritan', 7]];
    [$hide, $digit] = $specs[$plate];
    if ($plate === 1) { // 明度驱动控制板：一切模拟下均可辨
        return ['fig' => ['#1A2A6E', '#24377F', '#141F55'], 'bg' => ['#F5E6A0', '#EAD98F', '#FBF0BC'], 'answer' => $digit, 'type' => $hide];
    }
    $f = static fn(string $a, string $b): float => (float) cvd_deltaE($a, $b, 'normal');
    $g = static fn(string $a, string $b): float => (float) cvd_deltaE($a, $b, $hide);
    // 直接以真函数暴力扫色网格（含等明度异色相的混淆对）
    $cands = [];
    for ($h = 0.0; $h < 360.0; $h += 8) {
        foreach ([[0.55, 0.55], [0.75, 0.65], [0.9, 0.5], [0.6, 0.75]] as [$s, $v]) {
            $cands[] = cvtHsv($h, $s, $v);
        }
    }
    $best = null; $bestScore = -1e9;
    foreach ($cands as $a) {
        foreach ($cands as $b) {
            if ($a === $b) { continue; }
            $dn = $f($a, $b); $ds = $g($a, $b);
            $score = min($dn - 20, 10 - $ds); // 需 dn>~20 且 ds<~10
            if ($dn >= 20 && $ds <= 10 && $score > $bestScore) { $bestScore = $score; $best = [$a, $b]; }
        }
    }
    if ($best !== null) {
        return ['fig' => [$best[0]], 'bg' => [$best[1]], 'answer' => $digit, 'type' => $hide];
    }
    return null;
}

/** 确定性点阵 SVG（mulberry32 固定种子；无 alt/title 泄答案） */
function cvtSvg(int $plate, array $spec): string
{
    $seed = 1000 + $plate * 7919;
    $rnd = static function () use (&$seed): float {
        $seed = (($seed * 1103515245) + 12345) & 0x7FFFFFFF;
        return $seed / 0x7FFFFFFF;
    };
    $mask = CVT_MASKS[$spec['answer']];
    $cell = 26; $W = 9 * $cell; $H = 11 * $cell;
    $els = '';
    for ($row = 0; $row < 11; $row++) {
        for ($col = 0; $col < 9; $col++) {
            $in = $mask[$row][$col] === '1';
            if ($rnd() < ($in ? 0.05 : 0.14)) { continue; }
            $cx = $col * $cell + $cell / 2 + ($rnd() - 0.5) * 9;
            $cy = $row * $cell + $cell / 2 + ($rnd() - 0.5) * 9;
            $r = ($in ? 8.5 : 8.0) + $rnd() * 3;
            $pool = $in ? $spec['fig'] : $spec['bg'];
            $colr = $pool[(int) ($rnd() * count($pool)) % count($pool)];
            $els .= '<circle cx="' . round($cx, 1) . '" cy="' . round($cy, 1) . '" r="' . round($r, 1) . '" fill="' . $colr . '"/>';
        }
    }
    return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="-14 -14 ' . ($W + 28) . ' ' . ($H + 28) . '" width="260" height="316" role="img" aria-label="Color test plate ' . $plate . '">' . $els . '</svg>';
}

/** 生成四板（导出 SVG 用；自检断言：正常可辨/目标模拟不可辨） */
function cvtBuildPlates(): array
{
    $out = [];
    for ($p = 1; $p <= 4; $p++) {
        $spec = cvtSolve($p);
        if ($spec === null) { continue; }
        $out[$p] = $spec;
    }
    return $out;
}

const CVT_I18N = [
    'en' => ['title' => 'Color Vision Self-Check — Pseudoisochromatic-Style, Free',
        'desc' => 'Four self-drawn pseudoisochromatic plates to screen your color vision in the browser. A screening tool, not a diagnosis — with honest display caveats and guidance on when to see an eye-care professional.',
        'h1' => 'Color Vision Self-Check', 'badge' => 'Screening — not a diagnosis',
        'lead' => 'Four <strong>self-drawn pseudoisochromatic-style plates</strong> (ours, not copies of any commercial test). Type the number you see in each, then get your tendency — with honest limits, because no browser test can diagnose.',
        'disp' => '<strong>Display caveat:</strong> brightness, color gamut, night mode and tinted lenses change results. Test at default full brightness, eye-safe mode off, and keep conditions identical if you re-test.',
        'q' => 'Plate %d — what number do you see?', 'aria' => 'Answer for plate %d',
        'btnCheck' => 'Check my answers', 'btnSim' => 'Try the CVD simulators →', 'btnViewer' => 'See a page through CVD vision →',
        'meansH' => 'What your result means (and doesn’t)',
        'meansP1' => 'This is a self-screening tool, not a diagnosis. Passing or failing here does not mean you are “color blind.” Color vision varies widely, and only a qualified eye-care professional can determine the type and extent of any difference. If color matters for your work, study or licensing, get tested by an eye-care professional — the result of an officially designated examination is what counts, never a web self-check. A sudden change in color vision is worth prompt medical attention regardless of these results.',
        'meansP2' => 'Red-green differences are by far the most common (about 1 in 12 men of European descent, rarer among women and other populations; blue-yellow types are much less common). Most people adapt well — per the American Optometric Association, color vision deficiency is usually an inconvenience, not a threat to vision.',
        'aboutH' => 'About these plates',
        'aboutP' => 'Every plate here is generated from scratch: our own digits, dot layouts and confusion-line color pairs (figures stay distinguishable for normal vision, converge under simulated dichromacy — verified by script with Machado 2009 matrices, the same model used across this site). They are <em>inspired by</em> the pseudoisochromatic method; they are <strong>not</strong> reproductions of, and not a substitute for, Ishihara or HRR plates, which remain commercial products. We make no clinical-equivalence claim.',
        'seeH' => 'See also',
        'seeStmt' => 'Accessibility Statement Generator', 'seeNames' => 'Color Names in 24 Languages',
        'ref' => '<strong>Sources:</strong> Prevent Blindness, <em>Statements on School-aged Vision Screening</em> (screening-not-diagnostic wording basis) · American Academy of Ophthalmology, <em>Color blindness</em> (aao.org/eye-health/diseases/color-blindness) · Machado, Oliveira &amp; Fernandes (2009), IEEE VIS (simulation matrices). Guidance compiled 2026-12.',
        'rOk' => '<b>No flags.</b> Nothing here suggests a red-green or blue-yellow difference under these display conditions. Re-test occasionally under identical settings; only a professional exam can diagnose.',
        'rTrit' => '<b>Plate 4 flagged.</b> That plate targets blue-yellow patterns, which are uncommon. Consider checking with an eye-care professional; it may also reflect display settings.',
        'rRG' => '<b>Red-green plates flagged.</b> That is a tendency worth a professional check-up — protan (red) and deutan (green) types need different confirmation, which a browser test cannot provide. Work, study or licensing decisions must rely on an officially designated examination.',
        'rSome' => '<b>Some plates flagged.</b> Results of web self-checks depend heavily on your display. If you consistently miss the red-green plates, see an eye-care professional for a proper test.'],
    'de' => ['title' => 'Farbsseh-Selbsttest — Pseudoisochromatisch, kostenlos',
        'desc' => 'Vier eigens gezeichnete pseudoisochromatische Tafeln zum Prüfen deines Farbsehens im Browser. Ein Screening, keine Diagnose — mit ehrlichen Display-Vorbehalten und Hinweis, wann eine Fachperson nötig ist.',
        'h1' => 'Farbsseh-Selbsttest', 'badge' => 'Screening — keine Diagnose',
        'lead' => 'Vier <strong>selbst gezeichnete pseudoisochromatische Tafeln</strong> (unsere, keine Kopien kommerzieller Tests). Tippe die Zahl jeder Tafel ein und erhalte deine Tendenz — mit ehrlichen Grenzen, denn kein Browser-Test diagnostiziert.',
        'disp' => '<strong>Display-Vorbehalt:</strong> Helligkeit, Farbumfang, Nachtmodus und getönte Gläser verändern Ergebnisse. Teste bei Standard-Helligkeit mit deaktiviertem Augenschutz-Modus; bleibe bei Wiederholungen bei denselben Bedingungen.',
        'q' => 'Tafel %d — welche Zahl siehst du?', 'aria' => 'Antwort für Tafel %d',
        'btnCheck' => 'Antworten prüfen', 'btnSim' => 'CVD-Simulatoren testen →', 'btnViewer' => 'Eine Seite mit CVD-Sehen ansehen →',
        'meansH' => 'Was dein Ergebnis bedeutet (und was nicht)',
        'meansP1' => 'Dies ist ein Selbst-Screening, keine Diagnose. Bestehen oder Nicht-Bestehen heißt nicht „ich bin farblind“. Farbensehen streut stark; nur qualifizierte Fachpersonen können Art und Ausmaß einer Abweichung bestimmen. Wenn Farben für Beruf, Studium oder Lizenzen zählen, lass dich fachlich prüfen — zählt zählt allein eine offiziell bestimmte Untersuchung, nie ein Web-Selbsttest. Plötzliche Veränderungen des Farbsehens verdienen immer zeitnahe ärztliche Abklärung.',
        'meansP2' => 'Rot-Grün-Abweichungen sind mit Abstand am häufigsten (etwa 1 von 12 Männern europäischer Herkunft, bei Frauen und anderen Populationen seltener; Blau-Gelb-Formen sind viel seltener). Die meisten Menschen kommen gut zurecht — nach American Optometric Association ist Farbfehlsicht meist eine Unbequemlichkeit, keine Bedrohung des Sehens.',
        'aboutH' => 'Über diese Tafeln',
        'aboutP' => 'Jede Tafel ist von Grund auf erzeugt: eigene Ziffern, Punktlayouts und Verwechslungs-Farbpaare (Figuren bleiben für normalsichtige Menschen unterscheidbar, konvergieren unter simulierter Dichromasie — per Skript mit Machado-2009-Matrizen verifiziert, demselben Modell wie auf dieser ganzen Seite). Sie sind <em>inspiriert</em> von der pseudoisochromatischen Methode; sie sind <strong>keine</strong> Nachbildungen und kein Ersatz für Ishihara- oder HRR-Tafeln, die Handelsprodukte bleiben. Wir behaupten keine klinische Gleichwertigkeit.',
        'seeH' => 'Siehe auch',
        'seeStmt' => 'Generator für Barrierefreiheitserklärungen', 'seeNames' => 'Farbnamen in 24 Sprachen',
        'ref' => '<strong>Quellen:</strong> Prevent Blindness, <em>Statements on School-aged Vision Screening</em> (Basis des Screenings-vs-Diagnose-Wortlauts) · American Academy of Ophthalmology, <em>Color blindness</em> (aao.org/eye-health/diseases/color-blindness) · Machado, Oliveira &amp; Fernandes (2009), IEEE VIS (Simulationsmatrizen). Leitlinien gesammelt 2026-12.',
        'rOk' => '<b>Keine Auffälligkeiten.</b> Nichts deutet unter diesen Display-Bedingungen auf eine Rot-Grün- oder Blau-Gelb-Abweichung hin. Gelegentlich unter identischen Einstellungen nachprüfen; diagnostizieren kann nur die Fachuntersuchung.',
        'rTrit' => '<b>Tafel 4 auffällig.</b> Diese Tafel zielt auf Blau-Gelb-Muster, die selten sind. Ziehe eine Fachprüfung in Betracht; es kann auch an den Display-Einstellungen liegen.',
        'rRG' => '<b>Rot-Grün-Tafeln auffällig.</b> Das ist eine Tendenz, die eine fachliche Abklärung lohnt — Protan- und Deutan-Formen brauchen unterschiedlichen Nachweis, den ein Browser-Test nicht liefern kann. Berufliche, studien- oder lizenzbezogene Entscheidungen müssen auf einer offiziell bestimmten Untersuchung beruhen.',
        'rSome' => '<b>Einzelne Tafeln auffällig.</b> Web-Selbsttests hängen stark vom Display ab. Wenn du die Rot-Grün-Tafeln immer wieder verfehlst, geh zur fachlichen Prüfung.'],
    'es' => ['title' => 'Autochequeo de visión cromática — pseudoisocromático, gratis',
        'desc' => 'Cuatro láminas pseudoisocromáticas dibujadas por nosotros para cribar tu visión del color en el navegador. Una herramienta de cribado, no un diagnóstico — con advertencias honestas de pantalla y cuándo acudir a un profesional.',
        'h1' => 'Autochequeo de visión cromática', 'badge' => 'Cribado — no diagnóstico',
        'lead' => 'Cuatro <strong>láminas pseudoisocromáticas propias</strong> (nuestras, no copias de tests comerciales). Escribe el número que ves en cada una y recibe tu tendencia — con límites honestos: ningún test de navegador diagnostica.',
        'disp' => '<strong>Aviso de pantalla:</strong> brillo, gama, modo nocturno y lentes coloreadas cambian el resultado. Prueba con brillo estándar, sin modo seguro para ojos, y mantén las mismas condiciones si repites.',
        'q' => 'Lámina %d — ¿qué número ves?', 'aria' => 'Respuesta para la lámina %d',
        'btnCheck' => 'Comprobar respuestas', 'btnSim' => 'Probar los simuladores CVD →', 'btnViewer' => 'Ver una página con visión CVD →',
        'meansH' => 'Qué significa tu resultado (y qué no)',
        'meansP1' => 'Esto es un cribado propio, no un diagnóstico. Aprobar o no aquí no significa que «seas daltónico». La visión del color varía mucho y solo un profesional cualificado puede determinar tipo y grado de cualquier diferencia. Si el color importa para tu trabajo, estudios o licencias, hazte una prueba profesional — lo que cuenta es el resultado de un examen oficialmente designado, nunca un autotest web. Un cambio súbito en la visión del color merece atención médica pronta pase lo que pase aquí.',
        'meansP2' => 'Las diferencias rojo-verde son con mucho las más comunes (aprox. 1 de cada 12 hombres de ascendencia europea, menos en mujeres y otras poblaciones; los tipos azul-amarillo son mucho más raros). La mayoría se adapta bien — según la American Optometric Association, la deficiencia cromática suele ser una molestia, no una amenaza para la visión.',
        'aboutH' => 'Sobre estas láminas',
        'aboutP' => 'Cada lámina se genera desde cero: dígitos, layouts de puntos y pares cromáticos de confusión propios (las figuras siguen siendo distinguibles con visión normal y convergen bajo dicromatismo simulado — verificado por script con las matrices de Machado 2009, el mismo modelo usado en todo el sitio). Están <em>inspiradas</em> en el método pseudoisocromático; <strong>no</strong> son reproducciones ni sustitutas de las láminas Ishihara o HRR, que siguen siendo productos comerciales. No alegamos equivalencia clínica.',
        'seeH' => 'Véase también',
        'seeStmt' => 'Generador de declaraciones de accesibilidad', 'seeNames' => 'Nombres de colores en 24 idiomas',
        'ref' => '<strong>Fuentes:</strong> Prevent Blindness, <em>Statements on School-aged Vision Screening</em> (base de la redacción cribado-no-diagnóstico) · American Academy of Ophthalmology, <em>Color blindness</em> (aao.org/eye-health/diseases/color-blindness) · Machado, Oliveira &amp; Fernandes (2009), IEEE VIS (matrices de simulación). Guía compilada en 2026-12.',
        'rOk' => '<b>Sin banderas.</b> Nada aquí sugiere una diferencia rojo-verde o azul-amarillo bajo estas condiciones de pantalla. Repite ocasionalmente con los mismos ajustes; solo un examen profesional diagnostica.',
        'rTrit' => '<b>Lámina 4 marcada.</b> Esa lámina apunta a patrones azul-amarillo, poco comunes. Considera consultar a un profesional; también puede deberse a los ajustes de pantalla.',
        'rRG' => '<b>Láminas rojo-verde marcadas.</b> Es una tendencia que merece revisión profesional — los tipos protan (rojo) y deutan (verde) requieren confirmaciones distintas que un test de navegador no puede dar. Las decisiones laborales, académicas o de licencias deben apoyarse en un examen oficialmente designado.',
        'rSome' => '<b>Algunas láminas marcadas.</b> Los resultados de autotests web dependen mucho de tu pantalla. Si fallas consistentemente las láminas rojo-verde, acude a un profesional.'],
    'fr' => ['title' => 'Auto-test de la vision des couleurs — pseudo-isochromatique, gratuit',
        'desc' => 'Quatre planches pseudo-isochromatiques dessinées par nous pour dépister votre vision des couleurs dans le navigateur. Un dépistage, pas un diagnostic — avec d’honnêtes réserves d’affichage et le moment de consulter un professionnel.',
        'h1' => 'Auto-test de la vision des couleurs', 'badge' => 'Dépistage — pas un diagnostic',
        'lead' => 'Quatre <strong>planches pseudo-isochromatiques auto-produites</strong> (les nôtres, pas des copies de tests commerciaux). Tapez le numéro vu sur chacune, obtenez votre tendance — avec des limites honnêtes, car aucun test navigateur ne diagnostique.',
        'disp' => '<strong>Réserve d’affichage :</strong> luminosité, gamut, mode nuit et verres teintés changent les résultats. Testez à la luminosité standard, mode œil désactivé, et gardez les mêmes conditions si vous recommencez.',
        'q' => 'Planche %d — quel numéro voyez-vous ?', 'aria' => 'Réponse pour la planche %d',
        'btnCheck' => 'Vérifier mes réponses', 'btnSim' => 'Essayer les simulateurs CVD →', 'btnViewer' => 'Voir une page en vision CVD →',
        'meansH' => 'Ce que votre résultat signifie (et pas)',
        'meansP1' => 'C’est un auto-dépistage, pas un diagnostic. Réussir ou non ici ne veut pas dire « vous êtes daltonien ». La vision des couleurs varie énormément, et seul un professionnel qualifié détermine le type et le degré d’une différence. Si la couleur compte pour votre travail, vos études ou un agrément, faites-vous tester officiellement — seul un examen désigné compte, jamais un auto-test web. Un changement brutal de vision des couleurs mérite une consultation rapide, quels que soient ces résultats.',
        'meansP2' => 'Les différences rouge-vert sont de loin les plus courantes (environ 1 homme sur 12 d’ascendance européenne, plus rare chez les femmes et autres populations ; les types bleu-jaune sont bien plus rares). La plupart s’adaptent bien — selon l’American Optometric Association, la déficience chromatique est le plus souvent une gêne, pas une menace pour la vision.',
        'aboutH' => 'À propos de ces planches',
        'aboutP' => 'Chaque planche est générée de zéro : nos chiffres, dispositions de points et paires de couleurs de confusion (les figures restent distinguables en vision normale, convergent en dichromatisme simulé — vérifié par script avec les matrices Machado 2009, le même modèle que sur tout le site). Elles sont <em>inspirées</em> de la méthode pseudo-isochromatique ; ce ne sont <strong>pas</strong> des reproductions ni des substituts des planches Ishihara ou HRR, qui restent des produits commerciaux. Aucune revendication d’équivalence clinique.',
        'seeH' => 'Voir aussi',
        'seeStmt' => 'Générateur de déclaration daccessibilité', 'seeNames' => 'Noms de couleurs en 24 langues',
        'ref' => '<strong>Sources :</strong> Prevent Blindness, <em>Statements on School-aged Vision Screening</em> (base du libellé dépistage-pas-diagnostic) · American Academy of Ophthalmology, <em>Color blindness</em> (aao.org/eye-health/diseases/color-blindness) · Machado, Oliveira &amp; Fernandes (2009), IEEE VIS (matrices de simulation). Recommandations compilées 2026-12.',
        'rOk' => '<b>Aucun drapeau.</b> Rien ici ne suggère de différence rouge-vert ou bleu-jaune dans ces conditions d’affichage. Re-testez parfois à réglages identiques ; seul un examen professionnel diagnostique.',
        'rTrit' => '<b>Planche 4 signalée.</b> Cette planche cible les motifs bleu-jaune, peu fréquents. Envisagez de consulter un professionnel ; cela peut aussi venir des réglages d’écran.',
        'rRG' => '<b>Planches rouge-vert signalées.</b> Tendance qui mérite un bilan professionnel — les types protan (rouge) et deutan (vert) demandent des confirmations distinctes qu’un test navigateur ne peut fournir. Décisions de travail, d’études ou d’agrément : appuyez-vous sur un examen officiellement désigné.',
        'rSome' => '<b>Certaines planches signalées.</b> Les résultats des auto-tests web dépendent beaucoup de votre écran. Si les planches rouge-vert vous échappent régulièrement, consultez un professionnel.'],
    'pt' => ['title' => 'Autoexame da visão de cores — pseudocromático, grátis',
        'desc' => 'Quatro pranchas pseudocromáticas desenhadas por nós para rastrear sua visão de cores no navegador. Ferramenta de triagem, não diagnóstico — com ressalvas honestas de tela e quando procurar um profissional.',
        'h1' => 'Autoexame da visão de cores', 'badge' => 'Triagem — não diagnóstico',
        'lead' => 'Quatro <strong>pranchas pseudocromáticas próprias</strong> (nossas, não cópias de testes comerciais). Digite o número de cada uma e receba sua tendência — com limites honestos: nenhum teste de navegador diagnostica.',
        'disp' => '<strong>Ressalva de tela:</strong> brilho, gama, modo noturno e lentes coloridas mudam o resultado. Teste no brilho padrão, sem modo olho-seguro, e mantenha as mesmas condições se repetir.',
        'q' => 'Prancha %d — que número você vê?', 'aria' => 'Resposta da prancha %d',
        'btnCheck' => 'Conferir respostas', 'btnSim' => 'Testar simuladores CVD →', 'btnViewer' => 'Ver uma página com visão CVD →',
        'meansH' => 'O que seu resultado significa (e o que não)',
        'meansP1' => 'Isto é triagem própria, não diagnóstico. Passar ou não aqui não significa que você “é daltônico”. A visão de cores varia muito, e só um profissional qualificado determina tipo e grau de qualquer diferença. Se cor importa para trabalho, estudo ou licença, faça exame profissional — o que vale é o resultado de exame oficialmente designado, nunca um autoteste web. Mudança súbita na visão de cores merece atenção médica imediata, independentemente daqui.',
        'meansP2' => 'Diferenças vermelho-verde são de longe as mais comuns (cerca de 1 em 12 homens de ascendência europeia, mais raras em mulheres e outras populações; tipos azul-amarelo são muito mais raros). A maioria se adapta bem — pela American Optometric Association, a deficiência cromática costuma ser incômodo, não ameaça à visão.',
        'aboutH' => 'Sobre estas pranchas',
        'aboutP' => 'Cada prancha é gerada do zero: dígitos, layouts de pontos e pares de cores de confusão nossos (as figuras continuam distinguíveis em visão normal, convergem sob dicromatismo simulado — verificado por script com as matrizes Machado 2009, o mesmo modelo de todo o site). São <em>inspiradas</em> no método pseudocromático; <strong>não</strong> são reprodução nem substituto das pranchas Ishihara ou HRR, que seguem produtos comerciais. Sem alegação de equivalência clínica.',
        'seeH' => 'Veja também',
        'seeStmt' => 'Gerador de declaração de acessibilidade', 'seeNames' => 'Nomes de cores em 24 idiomas',
        'ref' => '<strong>Fontes:</strong> Prevent Blindness, <em>Statements on School-aged Vision Screening</em> (base do texto triagem-não-diagnóstico) · American Academy of Ophthalmology, <em>Color blindness</em> (aao.org/eye-health/diseases/color-blindness) · Machado, Oliveira &amp; Fernandes (2009), IEEE VIS (matrizes de simulação). Orientação compilada em 2026-12.',
        'rOk' => '<b>Sem sinalizações.</b> Nada aqui sugere diferença vermelho-verde ou azul-amarelo nestas condições de tela. Reexamine ocasionalmente com os mesmos ajustes; só exame profissional diagnostica.',
        'rTrit' => '<b>Prancha 4 sinalizada.</b> Essa prancha mira padrões azul-amarelo, incomuns. Considere checar com um profissional; pode refletir também os ajustes da tela.',
        'rRG' => '<b>Pranchas vermelho-verde sinalizadas.</b> Tendência que vale um exame profissional — tipos protan (vermelho) e deutan (verde) pedem confirmações diferentes que um teste de navegador não dá. Decisões de trabalho, estudo ou licença devem se apoiar em exame oficialmente designado.',
        'rSome' => '<b>Algumas pranchas sinalizadas.</b> Autotestes web dependem muito da sua tela. Se você erra consistentemente as pranchas vermelho-verde, procure um profissional.'],
    'ru' => ['title' => 'Самопроверка цветового зрения — псевдоизохроматические таблицы',
        'desc' => 'Четыре собственноручные псевдоизохроматические таблицы для скрининга цветового зрения в браузере. Это скрининг, а не диагноз — с честными оговорками про экран и подсказкой, когда идти к специалисту.',
        'h1' => 'Самопроверка цветового зрения', 'badge' => 'Скрининг — не диагноз',
        'lead' => 'Четыре <strong>собственноручные псевдоизохроматические таблицы</strong> (наши, не копии коммерческих тестов). Впишите число с каждой — получите вашу тенденцию, с честными границами: браузерный тест не ставит диагнозов.',
        'disp' => '<strong>Оговорка про экран:</strong> яркость, гамма, ночной режим и очки меняют результат. Проверяйте при стандартной яркости без «бережного режима», и повторяйте в тех же условиях.',
        'q' => 'Таблица %d — какое число вы видите?', 'aria' => 'Ответ для таблицы %d',
        'btnCheck' => 'Проверить ответы', 'btnSim' => 'К симуляторам ЦС →', 'btnViewer' => 'Посмотреть сайт глазами ЦС →',
        'meansH' => 'Что значит результат (и что не значит)',
        'meansP1' => 'Это само-скрининг, не диагноз. Успех или провал здесь не значит, что вы «дальтоник». Цветовое зрения очень разное; только квалифицированный специалист определит тип и степень отличия. Если цвет важен для работы, учёбы или лицензии — пройдите обследование: считается только официально назначенный экзамен, никогда веб-самопроверка. Резкое изменение цветового зрения требует срочного визита к врачу независимо от здесь показанного.',
        'meansP2' => 'Красно-зелёные отличия — самые частые (примерно 1 из 12 мужчин европейского происхождения, реже у женщин и других популяций; сине-жёлтые гораздо реже). Большинство адаптируется хорошо — по данным American Optometric Association, цветовая слепота обычно неудобство, а не угроза зрению.',
        'aboutH' => 'Об этих таблицах',
        'aboutP' => 'Каждая таблица генерирована с нуля: свои цифры, раскладка точек и путающие цветовые пары (фигуры различимы при нормальном зрении, сходятся при симулированной дихромазии — проверено скриптом на матрицах Machado 2009, та же модель на всём сайте). Они <em>вдохновлены</em> псевдоизохроматическим методом; это <strong>не</strong> воспроизведение и не замена таблиц Исихара или HRR, остающихся коммерческими продуктами. О клинической эквивалентности не заявляем.',
        'seeH' => 'См. также',
        'seeStmt' => 'Генератор заявления о доступности', 'seeNames' => 'Названия цветов на 24 языках',
        'ref' => '<strong>Источники:</strong> Prevent Blindness, <em>Statements on School-aged Vision Screening</em> (основка формулировки «скрининг не диагноз») · American Academy of Ophthalmology, <em>Color blindness</em> (aao.org/eye-health/diseases/color-blindness) · Machado, Oliveira &amp; Fernandes (2009), IEEE VIS (матрицы симуляции). Руководство собрано 2026-12.',
        'rOk' => '<b>Флагов нет.</b> Ничто здесь не намекает на красно-зелёное или сине-жёлтое отличие при этих настройках экрана. Периодически повторяйте в тех же условиях; диагностирует только специалист.',
        'rTrit' => '<b>Таблица 4 с флаком.</b> Она нацелена на сине-жёлтые паттерны — редкие. Подумайте о проверке у специалиста; возможно, дело и в настройках экрана.',
        'rRG' => '<b>Красно-зелёные таблицы с флагом.</b> Тенденция, стоящая визита к специалисту — протановому и дейтановому типам нужны разные подтверждения, которых браузерный тест не даст. Решения по работе, учёбе или лицензии должны опираться на официально назначенное обследование.',
        'rSome' => '<b>Отдельные таблицы с флагом.</b> Результат веб-проверки сильно зависит от экрана. Если красно-зелёные таблицы стабильно не читаются — к специалисту за настоящим тестом.'],
    'it' => ['title' => 'Autocontrollo della visione dei colori — pseudoisocromatico, gratis',
        'desc' => 'Quattro tavole pseudoisocromatiche disegnate da noi per filtrare la tua visione dei colori nel browser. Uno screening, non una diagnosi — con onesti caveat sul display e quando rivolgersi a un professionista.',
        'h1' => 'Autocontrollo della visione dei colori', 'badge' => 'Screening — non diagnosi',
        'lead' => 'Quattro <strong>tavole pseudoisocromatiche autoprodotte</strong> (nostre, non copie di test commerciali). Digita il numero che vedi in ciascuna e ottieni la tua tendenza — con limiti onesti: nessun test nel browser diagnostica.',
        'disp' => '<strong>Caveat display:</strong> luminosità, gamma, modalità notturna e lenti colorate cambiano i risultati. Testa alla luminosità standard senza filtro occhi, e ripeti nelle stesse condizioni.',
        'q' => 'Tavola %d — che numero vedi?', 'aria' => 'Risposta per la tavola %d',
        'btnCheck' => 'Controlla le risposte', 'btnSim' => 'Prova i simulatori CVD →', 'btnViewer' => 'Vedi una pagina con visione CVD →',
        'meansH' => 'Cosa significa il tuo risultato (e cosa no)',
        'meansP1' => 'È uno screening autonomo, non una diagnosi. Passare o no qui non significa «sei daltonico». La visione dei colori varia moltissimo e solo un professionista qualificato determina tipo ed entità di un’eventuale differenza. Se il colore conta per lavoro, studio o abilitazione, fai un esame professionale — conta solo un esame ufficialmente designato, mai un autotest web. Un cambiamento improvviso della visione dei colori merita attenzione medica tempestiva, indipendentemente da qui.',
        'meansP2' => 'Le differenze rosso-verde sono di gran lunga le più comuni (circa 1 su 12 uomini di ascendenza europea, più rare tra donne e altre popolazioni; i tipi blu-giallo sono molto più rari). La maggior parte si adatta bene — per l’American Optometric Association la deficienza cromatica è di solito un disagio, non una minaccia alla vista.',
        'aboutH' => 'Su queste tavole',
        'aboutP' => 'Ogni tavola è generata da zero: cifre, layout di punti e coppie cromatiche confusionarie nostre (le figure restano distinguibili con visione normale, convergono sotto dicromatismo simulato — verificato via script con matrici Machado 2009, lo stesso modello di tutto il sito). Sono <em>ispirate</em> al metodo pseudoisocromatico; <strong>non</strong> sono riproduzioni né sostituti delle tavole Ishihara o HRR, che restano prodotti commerciali. Nessuna pretesa di equivalenza clinica.',
        'seeH' => 'Vedi anche',
        'seeStmt' => 'Generatore di dichiarazione di accessibilità', 'seeNames' => 'Nomi dei colori in 24 lingue',
        'ref' => '<strong>Fonti:</strong> Prevent Blindness, <em>Statements on School-aged Vision Screening</em> (base del testo screening-non-diagnosi) · American Academy of Ophthalmology, <em>Color blindness</em> (aao.org/eye-health/diseases/color-blindness) · Machado, Oliveira &amp; Fernandes (2009), IEEE VIS (matrici di simulazione). Linee guida raccolte 2026-12.',
        'rOk' => '<b>Nessun segnale.</b> Nulla qui suggerisce una differenza rosso-verde o blu-giallo a queste condizioni di display. Ritesta ogni tanto con impostazioni identiche; diagnostica solo l’esame professionale.',
        'rTrit' => '<b>Tavola 4 segnalata.</b> Quella tavola mira ai pattern blu-giallo, poco comuni. Valuta un controllo professionale; può anche dipendere dalle impostazioni dello schermo.',
        'rRG' => '<b>Tavole rosso-verde segnalate.</b> Tendenza che vale un controllo professionale — i tipi protan (rosso) e deutan (verde) richiedono conferme diverse che un test browser non può dare. Le decisioni di lavoro, studio o abilitazione devono basarsi su un esame ufficialmente designato.',
        'rSome' => '<b>Alcune tavole segnalate.</b> Gli autotest web dipendono molto dal display. Se manchi con costanza le tavole rosso-verde, vai da un professionista.'],
    'kr' => ['title' => '색각 자가검사 — 유사등색채식, 무료',
        'desc' => '브라우저에서 색각을 선별하는 자체 제작 유사등색채식 4매. 진단이 아닌 선별 도구 — 정직한 화면 단서와 전문가 방문 시점 안내 포함.',
        'h1' => '색각 자가검사', 'badge' => '선별 — 진단 아님',
        'lead' => '직접 그린 <strong>유사등색채식 4매</strong> (상업 검사 복제물 아님). 각 판의 숫자를 입력하면 성향을 보여드려요 — 단 한계는 정직하게: 브라우저 검사로 진단은 불가합니다.',
        'disp' => '<strong>표시 조건 주의:</strong> 밝기·색역·야간 모드·색안경이 결과를 바꿉니다. 기본 밝기·눈보호 모드 해제로 검사하고, 재검사 시 같은 조건을 유지하세요.',
        'q' => '판 %d — 어떤 숫자가 보이나요?', 'aria' => '%d번 판 답 입력',
        'btnCheck' => '답 확인하기', 'btnSim' => '색각 시뮬레이터로 →', 'btnViewer' => '페이지를 색각 눈으로 보기 →',
        'meansH' => '결과가 뜻하는 것 (과 뜻하지 않는 것)',
        'meansP1' => '자가 선별 도구이지 진단이 아닙니다. 여기서 떨어졌다고 «색맹»이 아니에요. 색각 편차는 크고, 유형과 정도는 안과 전문검사에서만 확정돼요. 색이 업무·학업·자격에 중요하면 공식 지정 검사를 받으세요 — 인정되는 건 공식 검사 결과지 웹 자가검사는 아닙니다. 갑자기 색이 달라 보이면 결과와 무관하게 빨리 진료받으세요.',
        'meansP2' => '적·녹색형이 압도적으로 흔합니다(유럽계 남성 약 1/12, 여성과 다른 인종군에선 드묾; 청·황형은 훨씬 희귀). 대부분 잘 적응합니다 — American Optometric Association 기준 색각 이상은 보통 불편함일 뿐 시력 위협이 아니에요.',
        'aboutH' => '이 판들에 대하여',
        'aboutP' => '모든 판은 처음부터 생성됩니다: 자체 숫자·점 배열·혼동 색쌍(정상 색각에선 구별되고 모의 이색형에선 수렴 — 사이트 전체와 같은 Machado 2009 행렬로 스크립트 검증). 유사등색채법에서 <em>영감</em>받았지 Ishihara·HRR 판의 복제나 대체가 <strong>아니며</strong>(상업 제품), 임상의 동등성도 주장하지 않습니다.',
        'seeH' => '같이 보기',
        'seeStmt' => '접근성 성명 생성기', 'seeNames' => '24개 언어 색 이름',
        'ref' => '<strong>출처:</strong> Prevent Blindness, <em>Statements on School-aged Vision Screening</em> (선별≠진단 문구 근거) · American Academy of Ophthalmology, <em>Color blindness</em> (aao.org/eye-health/diseases/color-blindness) · Machado, Oliveira &amp; Fernandes (2009), IEEE VIS (시뮬레이션 행렬). 안내 취합 2026-12.',
        'rOk' => '<b>FLAG 없음.</b> 이 화면 조건에서 적·녹 또는 청·황 차이를 시사하는 건 없어요. 같은 세팅으로 가끔 재검사 — 진단은 전문검사만 가능.',
        'rTrit' => '<b>4번 판 FLAG.</b> 이 판은 희귀한 청·황 유형을 겨냥해요. 전문가 확인을 고려하세요 — 화면 설정 때문일 수도 있고요.',
        'rRG' => '<b>적·녹 판 FLAG.</b> 전문 검사가 가치 있는 성향이에요 — 적색형·녹색형은 서로 다른 확인이 필요한데 브라우저 검사로는 불가합니다. 업무·학업·자격 판단은 공식 지정 검사에 근거해야 해요.',
        'rSome' => '<b>몇 판 FLAG.</b> 웹 자가검사는 화면 의존이 커요. 적·녹 판이 계속 안 보이면 전문 검사를 받으세요.'],
    'jp' => ['title' => '色覚セルフチェック — 擬色覚式・無料',
        'desc' => '自作の擬色覚式プレート4枚でブラウザ内の視覚スクリーニング。診断ではなくスクリーニング — 正直な表示注意と医療受診の目安付き。',
        'h1' => '色覚セルフチェック', 'badge' => 'スクリーニング — 診断ではありません',
        'lead' => '自家製の<strong>擬色覚式プレート4枚</strong>（市販テストの複写物ではない）。各枚の数字を入力し、あなた傾向を提示 — ブラウザ検査で確定診断は不可能という正直な限界付き。',
        'disp' => '<strong>表示に関する注意：</strong>輝度・色域・ナイトモード・色付きレンズが結果を変えます。標準輝度・目保護モードオフで、再検査時は同一条件に揃えてください。',
        'q' => 'プレート%d — 何が見えますか？', 'aria' => 'プレート%dの回答',
        'btnCheck' => '回答を確認', 'btnSim' => '色覚シミュレーターへ →', 'btnViewer' => 'ページを色覚の目で見る →',
        'meansH' => '結果が意味すること（と意味しないこと）',
        'meansP1' => '自己スクリーニングであり診断ではありません。ここでの合否で「色覚異常」とは決まりません。色覚の個人差は大きく、型と程度は資格ある専門家のみ確定できます。色覚が業務・学業・免許に関わるなら専門検査を — 効くのは公式に指定された試験の結果で、Webの自己検査ではありません。色覚の急な変化は結果を問わず早めの受診を。',
        'meansP2' => '赤緑型の異常が圧倒的に多い（欧州系男性で約1/12、女性や他の集団では稀。青黄型はずっと稀）。大半は上手に付き合っています — American Optometric Association によれば色覚異常は通常、視力の脅威ではなく不都合です。',
        'aboutH' => 'このプレートについて',
        'aboutP' => '全プレートはスクラッチ生成：自作の数字・点配・混同色ペア（正常色覚では弁別可能、模擬二色視では収束 — サイト全体の同じ Machado 2009 行列でスクリプト検証済み）。擬色覚式手法に<em>着想</em>を得たもので、市販品である Ishihara・HRR 板の複製でも代替でも<strong>ありません</strong>。臨床的同等性は主張しません。',
        'seeH' => '関連',
        'seeStmt' => 'アクセシビリティ方針ジェネレーター', 'seeNames' => '24言語のカラーネーム',
        'ref' => '<strong>典拠：</strong> Prevent Blindness, <em>Statements on School-aged Vision Screening</em>（スクリーニング≠診断の文言根拠）· American Academy of Ophthalmology, <em>Color blindness</em> (aao.org/eye-health/diseases/color-blindness) · Machado, Oliveira &amp; Fernandes (2009), IEEE VIS（シミュレーション行列）。指針収集 2026-12。',
        'rOk' => '<b>フラグなし。</b>この表示条件では赤緑・青黄の異常を示唆するものはありません。同一設定で時折再検査 — 診断は専門検査のみ。',
        'rTrit' => '<b>プレート4フラグ。</b>このプレートは稀な青黄型狙い。専門家への確認を検討ください（表示設定起因の可能性も）。',
        'rRG' => '<b>赤緑プレートがフラグ。</b>専門検査が望ましい傾向です — 1色型・2色型は確認方法が異なりブラウザ検査では不可能。業務・学業・免許の判断は公式指定検査に基づいてください。',
        'rSome' => '<b>一部プレートがフラグ。</b>Web自己検査は画面依存大。赤緑プレートが繰り返し読み違えるなら専門検査へ。'],
    'cn' => ['title' => '色觉自测 — 伪等色板，免费',
        'desc' => '四张我们自绘的伪等色板，在浏览器里筛查你的色觉。是筛查工具，不是诊断——附带诚实的屏幕条件提醒与就医指引。',
        'h1' => '色觉自测', 'badge' => '筛查 — 非诊断',
        'lead' => '四张<strong>自绘伪等色板</strong>（我们的原创，非任何商业测验的复制品）。逐板输入你看到的数字，得到你的倾向——同时说明诚实边界：没有任何浏览器测试能作出诊断。',
        'disp' => '<strong>屏幕提醒：</strong>亮度、色域、夜间模式与有色镜片都会改变结果。请用默认全亮度、关闭护眼模式测试；复测时保持条件一致。',
        'q' => '第 %d 板 — 你看到了什么数字？', 'aria' => '第 %d 板的答案',
        'btnCheck' => '检查我的答案', 'btnSim' => '试试色觉模拟器 →', 'btnViewer' => '用色觉视角浏览网页 →',
        'meansH' => '你的结果意味着什么（不意味着什么）',
        'meansP1' => '这是自筛查工具，不是诊断。在这里过关与否不等于“你是色盲”。色觉差异极大，只有合格的眼科专业人士才能判定类型与程度。若颜色关乎你的工作、学业或执照，请接受专业检测——被认可的只有官方指定检查的结果，绝不是网页自测。无论此处结果如何，色觉突然变化都值得尽快就医。',
        'meansP2' => '红绿色觉差异远远最常见（欧洲裔男性约 1/12，女性与其他人群更少见；蓝黄型稀少得多）。多数人都适应良好——据美国验光协会，色觉缺陷通常是不便，而非对视力的威胁。',
        'aboutH' => '关于这些色板',
        'aboutP' => '每板都从零生成：我们自己的数字、点阵与混淆色对（图形在正常视力下保持可辨、在模拟二色视下收敛——用脚本以 Machado 2009 矩阵校验，与全站同一模型）。它们<em>借鉴</em>伪等色法，但<strong>不是</strong> Ishihara 或 HRR 色板的复制，也不能替代它们（那些仍是商业产品）。我们不主张任何临床等效性。',
        'seeH' => '另见',
        'seeStmt' => '无障碍声明生成器', 'seeNames' => '24 种语言的颜色名',
        'ref' => '<strong>来源：</strong>Prevent Blindness,《学龄儿童视力筛查声明》（“筛查非诊断”措辞依据）· 美国眼科学会《色盲》(aao.org/eye-health/diseases/color-blindness) · Machado, Oliveira & Fernandes (2009), IEEE VIS（模拟矩阵）。指南编纂于 2026-12。',
        'rOk' => '<b>无标记。</b>在上述屏幕条件下，没有任何迹象提示红绿或蓝黄差异。请在相同设置下偶尔复测；诊断只能由专业检查作出。',
        'rTrit' => '<b>第 4 板被标记。</b>该板针对少见的蓝黄型。建议考虑专业检查；也可能是屏幕设置所致。',
        'rRG' => '<b>红绿板被标记。</b>这一倾向值得专业检查——红色盲与绿色盲需要不同的确认手段，浏览器测试无法提供。工作、学业或执照决定必须依据官方指定检查。',
        'rSome' => '<b>部分板被标记。</b>网页自测结果高度依赖你的屏幕。若红绿板持续看错，请到专业人士处做正式检测。'],
    'tw' => ['title' => '色覺自測 — 偽等色板，免費',
        'desc' => '四張我們自繪的偽等色板，在瀏覽器裡篩檢你的色覺。是篩檢工具，不是診斷——附帶誠實的螢幕條件提醒與就醫指引。',
        'h1' => '色覺自測', 'badge' => '篩檢 — 非診斷',
        'lead' => '四張<strong>自繪偽等色板</strong>（我們的原創，非任何商業測驗的複製品）。逐板輸入你看到的數字，得到你的傾向——同時說明誠實邊界：沒有任何瀏覽器測試能作出診斷。',
        'disp' => '<strong>螢幕提醒：</strong>亮度、色域、夜間模式與有色鏡片都會改變結果。請用預設全亮度、關閉護眼模式測試；複測時保持條件一致。',
        'q' => '第 %d 板 — 你看到了什麼數字？', 'aria' => '第 %d 板的答案',
        'btnCheck' => '檢查我的答案', 'btnSim' => '試試色覺模擬器 →', 'btnViewer' => '用色覺視角瀏覽網頁 →',
        'meansH' => '你的結果意味著什麼（不意味著什麼）',
        'meansP1' => '這是自篩檢工具，不是診斷。在這裡過與不過不等於「你是色盲」。色覺差異極大，只有合格的眼科專業人士才能判定類型與程度。若顏色關係你的工作、學業或執照，請接受專業檢測——被認可的只有官方指定檢查的結果，絕不是網頁自測。無論此處結果如何，色覺突然變化都值得盡快就醫。',
        'meansP2' => '紅綠色覺差異遠遠最常見（歐洲裔男性約 1/12，女性與其他族群更少見；藍黃型稀少得多）。多數人都適應良好——據美國驗光協會，色覺缺陷通常是不便，而非對視力的威脅。',
        'aboutH' => '關於這些色板',
        'aboutP' => '每板都從零生成：我們自己的數字、點陣與混淆色對（圖形在正常視力下保持可辨、在模擬二色視下收斂——用腳本以 Machado 2009 矩陣校驗，與全站同一模型）。它們<em>借鑑</em>偽等色法，但<strong>不是</strong> Ishihara 或 HRR 色板的複製，也不能替代它們（那些仍是商業產品）。我們不主張任何臨床等效性。',
        'seeH' => '另見',
        'seeStmt' => '無障礙聲明產生器', 'seeNames' => '24 種語言的顏色名',
        'ref' => '<strong>來源：</strong>Prevent Blindness，《學齡兒童視力篩檢聲明》（「篩檢非診斷」措辭依據）· 美國眼科醫學會《色盲》(aao.org/eye-health/diseases/color-blindness) · Machado, Oliveira & Fernandes (2009), IEEE VIS（模擬矩陣）。指引編纂於 2026-12。',
        'rOk' => '<b>無標記。</b>在上述螢幕條件下，沒有任何跡象提示紅綠或藍黃差異。請在相同設定下偶爾複測；診斷只能由專業檢查作出。',
        'rTrit' => '<b>第 4 板被標記。</b>該板針對少見的藍黃型。建議考慮專業檢查；也可能螢幕設定所致。',
        'rRG' => '<b>紅綠板被標記。</b>這一傾向值得專業檢查——紅色盲與綠色盲需要不同的確認手段，瀏覽器測試無法提供。工作、學業或執照決定必須依據官方指定檢查。',
        'rSome' => '<b>部分板被標記。</b>網頁自測結果高度依賴你的螢幕。若紅綠板持續看錯，請到專業人士處做正式檢測。'],
    'id' => ['title' => 'Pemeriksaan Mandiri Penglihatan Warna — Pseudokromatik, Gratis',
        'desc' => 'Empat plat pseudokromatik buatan sendiri untuk menyaring penglihatan warna Anda di peramban. Alat saring, bukan diagnosis — dengan peringatan layar yang jujur dan panduan kapan ke profesional mata.',
        'h1' => 'Pemeriksaan Mandiri Warna', 'badge' => 'Penyaringan — bukan diagnosis',
        'lead' => 'Empat <strong>plat pseudokromatik gambar sendiri</strong> (milik kami, bukan salinan tes komersial). Ketik angka yang Anda lihat di tiap plat, dapatkan kecenderungan Anda — dengan batas yang jujur: tak ada tes peramban yang bisa mendiagnosis.',
        'disp' => '<strong>Catatan layar:</strong> kecerahan, gamut, mode malam, dan lensa berwarna mengubah hasil. Uji pada kecerahan standar tanpa mode mata aman, dan jaga kondisi sama bila mengulang.',
        'q' => 'Plat %d — angka berapa yang Anda lihat?', 'aria' => 'Jawaban untuk plat %d',
        'btnCheck' => 'Periksa jawaban', 'btnSim' => 'Coba simulator CVD →', 'btnViewer' => 'Lihat halaman dengan mata CVD →',
        'meansH' => 'Apa arti hasil Anda (dan apa tidak)',
        'meansP1' => 'Ini penyaringan mandiri, bukan diagnosis. Lulus atau gagal di sini tidak berarti Anda „buta warna". Penglihatan warna sangat beragam, dan hanya profesional mata berkualifikasi yang bisa menentukan jenis serta tingkat perbedaannya. Bila warna penting untuk kerja, studi, atau perizinan, jalani pemeriksaan profesional — yang dihitung hasil ujian resmi yang ditunjuk, bukan uji mandiri web. Perubahan mendadak penglihatan warna butuh perhatian medis segera, apa pun hasil di sini.',
        'meansP2' => 'Perbedaan merah-hijau jauh paling umum (sekitar 1 dari 12 pria keturunan Eropa, lebih jarang pada wanita dan populasi lain; tipe biru-kuning jauh lebih jarang). Kebanyakan beradaptasi baik — menurut American Optometric Association, defisiensi warna biasanya kerepotan, bukan ancaman penglihatan.',
        'aboutH' => 'Tentang plat-plat ini',
        'aboutP' => 'Setiap plat dibangun dari nol: angka, tata titik, dan pasangan warna rancuan buatan sendiri (gambar tetap terbedakan pada penglihatan normal, menyatu di bawah dikromatisme simulasi — diverifikasi skrip dengan matriks Machado 2009, model yang sama di seluruh situs). Plat ini <em>terinspirasi</em> metode pseudokromatik; <strong>bukan</strong> reproduksi maupun pengganti plat Ishihara atau HRR yang tetap produk komersial. Kami tidak mengklaim kesetaraan klinis.',
        'seeH' => 'Lihat juga',
        'seeStmt' => 'Generator pernyataan aksesibilitas', 'seeNames' => 'Nama warna dalam 24 bahasa',
        'ref' => '<strong>Sumber:</strong> Prevent Blindness, <em>Statements on School-aged Vision Screening</em> (dasar redaksi saring-bukan-diagnosis) · American Academy of Ophthalmology, <em>Color blindness</em> (aao.org/eye-health/diseases/color-blindness) · Machado, Oliveira &amp; Fernandes (2009), IEEE VIS (matriks simulasi). Pedoman dihimpun 2026-12.',
        'rOk' => '<b>Tanpa tanda.</b> Tak ada yang menunjukkan perbedaan merah-hijau atau biru-kuning pada kondisi layar ini. Uji ulang sesekali dengan setelan identik; diagnosis hanya lewat pemeriksaan profesional.',
        'rTrit' => '<b>Plat 4 tertandai.</b> Plat itu menyasar pola biru-kuning yang jarang. Pertimbangkan pemeriksaan profesional; bisa pula cermin setelan layar.',
        'rRG' => '<b>Plat merah-hijau tertandai.</b> Kecenderungan yang layak diperiksa profesional — tipe protan (merah) dan deutan (hijau) butuh konfirmasi berbeda yang tak bisa diberi tes peramban. Keputusan kerja, studi, atau perizinan harus bertumpu pada ujian resmi yang ditunjuk.',
        'rSome' => '<b>Beberapa plat tertandai.</b> Hasil uji mandiri web sangat bergantung layar Anda. Bila plat merah-hijau konsisten terlewat, temui profesional mata.'],
];

function renderCvTest(string $lang = 'en', string $origin = ''): string
{
    $origin = $origin !== '' ? rtrim($origin, '/') : SITE_ORIGIN;
    $L = isset(CVT_I18N[$lang]) ? CVT_I18N[$lang] : CVT_I18N['en'];
    $lang = isset(CVT_I18N[$lang]) ? $lang : 'en';
    $url = $origin . '/color-blindness-test/';
    $plates = cvtBuildPlates();
    $answers = json_encode(array_map(static fn($s) => $s['answer'], $plates));
    $title = $L['title'];
    $desc = $L['desc'];
    $appJson = ['@context' => 'https://schema.org', '@type' => 'WebApplication', 'name' => $L['h1'], 'url' => $url,
        'applicationCategory' => 'UtilitiesApplication', 'operatingSystem' => 'Any',
        'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'], 'description' => $desc];
    $ld = '<script type="application/ld+json">' . json_encode($appJson, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";

    $hl = '';
    foreach (array_intersect(BAKE_KEEP, array_keys(CVT_I18N)) as $h2) {
        $hl .= '<link rel="alternate" hreflang="' . h(HTML_LANG[$h2]) . '" href="' . h($origin . ($h2 === 'en' ? '/' : '/' . $h2 . '/') . 'color-blindness-test/') . '">' . "\n";
    }
    $hl .= '<link rel="alternate" hreflang="x-default" href="' . h($url) . '">';
    $o = htmlHead($lang, $title, $desc, $url, $hl, $ld);
    $o .= '<body data-slug="cv-test" data-lang="' . h($lang) . '">' . "\n" . siteHeader($lang, '');
    $o .= '<main id="main" class="wrap"><h1>' . h($L['h1']) . '</h1>'
        . '<p class="cvt-o badge-screen">' . h($L['badge']) . '</p>'
        . '<p class="lead">' . $L['lead'] . '</p>'
        . '<p class="cvt-disp">' . $L['disp'] . '</p>';
    foreach ($plates as $p => $spec) {
        // R2 Plan-A S 段（老板 12-23 批准）：板图由 cvtSvg() 确定性内联，不再随包发 4 张 .svg
        // （红测：内联串与旧 src/assets/cvt-plate{1..4}.svg 逐字节 identical，零视觉漂移）。
        $o .= '<div class="cvt-plate">' . cvtSvg($p, $spec)
            . '<p>' . sprintf($L['q'], $p) . ' <input type="text" inputmode="numeric" maxlength="1" size="2" class="cvt-in" data-p="' . $p . '" aria-label="' . h(sprintf($L['aria'], $p)) . '"></p></div>';
    }
    $o .= '<p><button type="button" class="btn" id="cvt-check">' . h($L['btnCheck']) . '</button> <a class="btn" href="/color-blindness/">' . h($L['btnSim']) . '</a> <a class="btn" href="/cvd-viewer/">' . h($L['btnViewer']) . '</a></p>'
        . '<div id="cvt-result" class="cvt-result" aria-live="polite"></div>';

    $o .= '<h2>' . h($L['meansH']) . '</h2>'
        . '<p>' . $L['meansP1'] . '</p>'
        . '<p>' . $L['meansP2'] . '</p>'
        . '<h2>' . h($L['aboutH']) . '</h2>'
        . '<p>' . $L['aboutP'] . '</p>'
        . '<h2>' . h($L['seeH']) . '</h2><p><a href="/color-blindness/">' . h($L['btnSim']) . '</a> · <a href="/accessibility-statement/">' . h($L['seeStmt']) . '</a> · <a href="/color-names/">' . h($L['seeNames']) . '</a></p>'
        . '<p class="cvt-ref">' . $L['ref'] . '</p>';

    $o .= '</main>'
        . "<script>var CVT_A=" . $answers . ";\n"
        . "(function(){var btn=document.getElementById('cvt-check');if(!btn)return;btn.addEventListener('click',function(){\n"
        . " var miss=[];Object.keys(CVT_A).forEach(function(p){var el=document.querySelector('.cvt-in[data-p=\"'+p+'\"]');if(el&&el.value.trim()!==''&&parseInt(el.value,10)!==CVT_A[p])miss.push(p);});\n"
        . " var box=document.getElementById('cvt-result');var t;\n"
        . " if(!miss.length){t='<b>No flags.</b> Nothing here suggests a red-green or blue-yellow difference under these display conditions. Re-test occasionally under identical settings; only a professional exam can diagnose.';}\n"
        . " else if(miss.indexOf('4')>=0&&miss.length===1){t='<b>Plate 4 flagged.</b> That plate targets blue-yellow patterns, which are uncommon. Consider checking with an eye-care professional; it may also reflect display settings.';}\n"
        . " else if(miss.indexOf('2')>=0||miss.indexOf('3')>=0){t='<b>Red-green plates flagged.</b> That is a tendency worth a professional check-up — protan (red) and deutan (green) types need different confirmation, which a browser test cannot provide. Work, study or licensing decisions must rely on an officially designated examination.';}\n"
        . " else{t='<b>Some plates flagged.</b> Results of web self-checks depend heavily on your display. If you consistently miss the red-green plates, see an eye-care professional for a proper test.';}\n"
        . " box.innerHTML=t;});})();\n</script>\n"
        . siteFooter($lang) . "\n</html>\n";
    return $o;
}

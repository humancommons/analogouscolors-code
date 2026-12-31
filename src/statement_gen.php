<?php
declare(strict_types=1);
/**
 * /accessibility-statement/ —— 无障碍合规声明生成器（料5 新支柱B，吃 EAA/BFSG/OADIS 法规长尾）。
 * 生成《Erklärung zur Barrierefreiheit》/Accessibility Statement/Declaración de accesibilidad 草稿，
 * 用地道术语。**红线**：本工具帮用户【起草、由其自证达标】，绝不替它"盖章合规"（accessiBe 被 FTC 罚 100 万教训，同 overlay 一脉）。
 * 法规说明+样例声明【服务端直出 HTML】（AI 爬虫不执行 JS），生成器为渐进增强。
 */
require_once __DIR__ . '/render.php';

function sgld(array $d): string
{
    return '<script type="application/ld+json">' . json_encode($d, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
}

const SG_I18N = [
    'en' => ['title' => 'Accessibility Statement Generator (EAA / BFSG / EN 301 549)',
        'desc' => 'Draft a website accessibility statement (Declaration on the Rights of Persons with Disabilities) for the EU / Germany (BFSG) / Spain. German, English & Spanish templates with proper terminology. You attest compliance — this drafts, it does not certify.',
        'h1' => 'Accessibility Statement Generator',
        'lead' => 'Draft a <em>Declaration on the Rights of Persons with Disabilities / Erklärung zur Barrierefreiheit / Declaración de accesibilidad</em> for the EU, with correct national terminology. <strong>You fill it in and attest it yourself</strong> — this only produces a draft.',
        'lawH' => 'Legal context (as of 2026)',
        'lawP' => 'The <strong>European Accessibility Act (EAA)</strong> applied on <strong>28 June 2025</strong>, referencing <strong>EN&nbsp;301&nbsp;549</strong> (which incorporates <strong>WCAG&nbsp;2.1&nbsp;AA</strong>). National laws add specifics:',
        'lawLi' => ['<strong>Germany</strong> — <em>Barrierefreiheitsstärkungsgesetz (BFSG)</em> §14 requires a <em>Erklärung zur Barrierefreiheit</em>; supervision by the zuständige Marktüberwachungs-/Benachteiligungsschutzstelle; fines up to €100,000 (up to €500,000 for certain services); Abmahnungen (warning letters) observed shortly after entry into force.',
            '<strong>Spain</strong> — <em>Ley 11/2023</em> and <em>Real Decreto 1074/2022</em>; <em>OADIS</em> is the reference body; sanctions scale by severity.',
            '<strong>France</strong> — <em>RGAA</em> / loi 2005-102.'],
        'lawRead' => 'New here? Read the <a href="/eaa-guide/">plain-language EAA checklist</a> first — ten points, every item linked to its official source.',
        'disc' => '<strong>Important:</strong> this tool helps you <em>draft</em> a statement that <em>you</em> then attest to. It is <strong>not a conformity certification and not legal advice</strong>. Publishing a statement claiming compliance you haven’t verified risks liability (cf. the FTC action against a US overlay vendor). Use official model declarations and legal review for your jurisdiction.',
        'formH' => 'Generator', 'orgPh' => 'Organisation', 'svcPh' => 'Website / service URL', 'contactPh' => 'feedback@… (contact)', 'nonconfPh' => 'Non-accessible content / Barrieren (one per line)',
        'btnGen' => 'Generate', 'btnCopy' => 'Copy', 'btnDl' => 'Download .txt',
        'exH' => 'Example drafts (8 languages, server-rendered)',
        'exP' => 'Each draft below was produced by this generator with placeholder data — shown here without JavaScript so crawlers, screen readers in no-script mode, and offline users can inspect every template before using the form. Replace the placeholders and attest what you have verified yourself.',
        'langLabel' => 'Language', 'statusLabel' => 'Status'],
    'de' => ['title' => 'Erklärung-zur-Barrierefreiheit-Generator (EAA / BFSG / EN 301 549)',
        'desc' => 'Entwurf einer Barrierefreiheitserklärung für EU / Deutschland (BFSG) / Spanien mit korrekter Fachterminologie in Deutsch, Englisch & Spanisch. Du attestierst die Konformität selbst — das Werkzeug entwirft, es bescheinigt nicht.',
        'h1' => 'Generator für Barrierefreiheitserklärungen',
        'lead' => 'Entwirf eine <em>Erklärung zur Barrierefreiheit</em> für die EU mit korrekter nationaler Terminologie. <strong>Du füllst sie aus und attestierst sie selbst</strong> — das Werkzeug erzeugt nur einen Entwurf.',
        'lawH' => 'Rechtsrahmen (Stand 2026)',
        'lawP' => 'Der <strong>European Accessibility Act (EAA)</strong> gilt seit <strong>28. Juni 2025</strong> mit Verweis auf <strong>EN&nbsp;301&nbsp;549</strong> (enthält <strong>WCAG&nbsp;2.1&nbsp;AA</strong>). Nationale Gesetze ergänzen:',
        'lawLi' => ['<strong>Deutschland</strong> — <em>BFSG</em> §14 verlangt eine <em>Erklärung zur Barrierefreiheit</em>; Aufsicht durch die zuständige Marktüberwachungs-/Benachteiligungsschutzstelle; Bußgelder bis 100.000 € (bis 500.000 € bei bestimmten Diensten); Abmahnungen kurz nach Inkrafttreten beobachtet.',
            '<strong>Spanien</strong> — <em>Ley 11/2023</em> und <em>Real Decreto 1074/2022</em>; <em>OADIS</em> ist die Referenzstelle; Sanktionen nach Schwere gestaffelt.',
            '<strong>Frankreich</strong> — <em>RGAA</em> / loi 2005-102.'],
        'lawRead' => 'Neu hier? Lies zuerst die <a href="/eaa-guide/">EAA-Checkliste in verständlicher Sprache</a> — zehn Punkte, jeder mit amtlicher Quelle.',
        'disc' => '<strong>Wichtig:</strong> dieses Werkzeug hilft beim <em>Entwurf</em> einer Erklärung, die <em>du</em> danach selbst attestierst. Es ist <strong>keine Konformitätsbescheinigung und keine Rechtsberatung</strong>. Eine ungeprüfte Konformitätsbehauptung zu veröffentlichen birgt Haftungsrisiken (vgl. die FTC-Aktion gegen einen US-Overlay-Anbieter). Nutze amtliche Muster und rechtliche Prüfung für deine Jurisdiktion.',
        'formH' => 'Generator', 'orgPh' => 'Organisation', 'svcPh' => 'Website-/Dienst-URL', 'contactPh' => 'feedback@… (Kontakt)', 'nonconfPh' => 'Nicht barrierefreie Inhalte (eine pro Zeile)',
        'btnGen' => 'Erstellen', 'btnCopy' => 'Kopieren', 'btnDl' => '.txt herunterladen',
        'exH' => 'Beispielentwürfe (8 Sprachen, serverseitig gerendert)',
        'exP' => 'Jeder Entwurf unten wurde von diesem Generator mit Platzhalterdaten erzeugt — hier ohne JavaScript gezeigt, damit Crawler, Screenreader im No-Script-Modus und Offline-Nutzer jede Vorlage prüfen können, bevor das Formular genutzt wird. Platzhalter ersetzen und nur Selbstgeprüftes attestieren.',
        'langLabel' => 'Sprache', 'statusLabel' => 'Status'],
    'es' => ['title' => 'Generador de declaraciones de accesibilidad (EAA / BFSG / EN 301 549)',
        'desc' => 'Redacta un borrador de declaración de accesibilidad web para la UE / Alemania (BFSG) / España con terminología correcta en alemán, inglés y español. Tú acreditas la conformidad — esto redacta, no certifica.',
        'h1' => 'Generador de declaraciones de accesibilidad',
        'lead' => 'Redacta una <em>Declaración de accesibilidad</em> para la UE con la terminología nacional correcta. <strong>Tú la rellenas y tú la acreditas</strong> — esto solo produce un borrador.',
        'lawH' => 'Marco legal (a 2026)',
        'lawP' => 'El <strong>Acta Europea de Accesibilidad (EAA)</strong> se aplica desde el <strong>28 de junio de 2025</strong> y remite a la <strong>EN&nbsp;301&nbsp;549</strong> (que incorpora <strong>WCAG&nbsp;2.1&nbsp;AA</strong>). Las leyes nacionales añaden particularidades:',
        'lawLi' => ['<strong>Alemania</strong> — el <em>BFSG</em> §14 exige una <em>Erklärung zur Barrierefreiheit</em>; supervisión la autoridad competente; multas de hasta 100.000 € (hasta 500.000 € en ciertos servicios); se observaron Abmahnungen poco después de entrar en vigor.',
            '<strong>España</strong> — <em>Ley 11/2023</em> y <em>Real Decreto 1074/2022</em>; <em>OADIS</em> es el organismo de referencia; sanciones graduadas por gravedad.',
            '<strong>Francia</strong> — <em>RGAA</em> / loi 2005-102.'],
        'lawRead' => '¿Nuevo aquí? Lee primero la <a href="/eaa-guide/">checklist EAA en lenguaje llano</a> — diez puntos, cada uno enlazado a su fuente oficial.',
        'disc' => '<strong>Importante:</strong> esta herramienta ayuda a <em>redactar</em> una declaración que <em>tú</em> acreditas después. <strong>No es un certificado de conformidad ni asesoría jurídica</strong>. Publicar una conformidad no verificada conlleva riesgo legal (cf. la acción de la FTC contra un proveedor de overlays). Usa los modelos oficiales y revisión legal de tu jurisdicción.',
        'formH' => 'Generador', 'orgPh' => 'Organización', 'svcPh' => 'URL del sitio/servicio', 'contactPh' => 'feedback@… (contacto)', 'nonconfPh' => 'Contenido no accesible (uno por línea)',
        'btnGen' => 'Generar', 'btnCopy' => 'Copiar', 'btnDl' => 'Descargar .txt',
        'exH' => 'Borradores de ejemplo (8 idiomas, renderizados en servidor)',
        'exP' => 'Cada borrador de abajo lo produjo este generador con datos de muestra — mostrado sin JavaScript para que rastreadores, lectores de pantalla en modo sin script y usuarios sin conexión puedan inspeccionar cada plantilla antes de usar el formulario. Sustituye los marcadores y acredita solo lo verificado.',
        'langLabel' => 'Idioma', 'statusLabel' => 'Estado'],
    'fr' => ['title' => 'Générateur de déclaration d’accessibilité (EAA / BFSG / EN 301 549)',
        'desc' => 'Rédigez un projet de déclaration d’accessibilité web pour l’UE / l’Allemagne (BFSG) / l’Espagne, terminologie nationale correcte. Vous attestez la conformité — l’outil rédige, il ne certifie pas.',
        'h1' => 'Générateur de déclaration d’accessibilité',
        'lead' => 'Rédigez une <em>Déclaration d’accessibilité</em> pour l’UE avec la terminologie nationale exacte. <strong>Vous la complétez et l’attestez vous-même</strong> — l’outil ne produit qu’un brouillon.',
        'lawH' => 'Cadre légal (2026)',
        'lawP' => 'L’<strong>European Accessibility Act (EAA)</strong> s’applique depuis le <strong>28 juin 2025</strong>, avec renvoi à l’<strong>EN&nbsp;301&nbsp;549</strong> (qui intègre <strong>WCAG&nbsp;2.1&nbsp;AA</strong>). Les lois nationales ajoutent :',
        'lawLi' => ['<strong>Allemagne</strong> — le <em>BFSG</em> §14 exige une <em>Erklärung zur Barrierefreiheit</em> ; supervision par l’autorité compétente ; amendes jusqu’à 100 000 € (500 000 € pour certains services) ; des Abmahnungen observées peu après l’entrée en vigueur.',
            '<strong>Espagne</strong> — <em>Ley 11/2023</em> et <em>Real Decreto 1074/2022</em> ; l’<em>OADIS</em> fait autorité ; sanctions graduées.',
            '<strong>France</strong> — <em>RGAA</em> / loi 2005-102 (art. 47).'],
        'lawRead' => 'Nouveau ici ? Lisez d’abord la <a href="/eaa-guide/">checklist EAA en langage simple</a> — dix points, chacun lié à sa source officielle.',
        'disc' => '<strong>Important :</strong> cet outil vous aide à <em>rédiger</em> une déclaration que <em>vous</em> attestez ensuite. Ce n’est <strong>ni une certification de conformité ni un conseil juridique</strong>. Publier une conformité non vérifiée expose (cf. la sanction FTC contre un vendeur d’overlays). Utilisez les modèles officiels et une revue juridique de votre juridiction.',
        'formH' => 'Générateur', 'orgPh' => 'Organisation', 'svcPh' => 'URL du site/service', 'contactPh' => 'feedback@… (contact)', 'nonconfPh' => 'Contenus non accessibles (un par ligne)',
        'btnGen' => 'Générer', 'btnCopy' => 'Copier', 'btnDl' => 'Télécharger .txt',
        'exH' => 'Exemples de brouillons (8 langues, rendus serveur)',
        'exP' => 'Chaque brouillon ci-dessous est produit par ce générateur avec des données fictives — affiché sans JavaScript pour que robots, lecteurs d’écran en mode sans script et utilisateurs hors ligne puissent inspecter chaque modèle avant d’utiliser le formulaire. Remplacez les marqueurs et n’attestez que ce que vous avez vérifié.',
        'langLabel' => 'Langue', 'statusLabel' => 'État'],
    'pt' => ['title' => 'Gerador de declaração de acessibilidade (EAA / BFSG / EN 301 549)',
        'desc' => 'Rascunhe uma declaração de acessibilidade web para UE / Alemanha (BFSG) / Espanha com terminologia nacional correta. Você atesta a conformidade — a ferramenta redige, não certifica.',
        'h1' => 'Gerador de declaração de acessibilidade',
        'lead' => 'Rascunhe uma <em>Declaração de acessibilidade</em> para a UE com a terminologia nacional exata. <strong>Você preenche e atesta por conta própria</strong> — isto só produz um rascunho.',
        'lawH' => 'Contexto legal (2026)',
        'lawP' => 'O <strong>Ato Europeu de Acessibilidade (EAA)</strong> se aplica desde <strong>28 de junho de 2025</strong>, remetendo à <strong>EN&nbsp;301&nbsp;549</strong> (que incorpora <strong>WCAG&nbsp;2.1&nbsp;AA</strong>). As leis nacionais acrescentam:',
        'lawLi' => ['<strong>Alemanha</strong> — o <em>BFSG</em> §14 exige uma <em>Erklärung zur Barrierefreiheit</em>; supervisão pela autoridade competente; multas até €100.000 (até €500.000 em certos serviços); Abmahnungen observadas logo após a entrada em vigor.',
            '<strong>Espanha</strong> — <em>Ley 11/2023</em> e <em>Real Decreto 1074/2022</em>; o <em>OADIS</em> é o organismo de referência; sanções por gravidade.',
            '<strong>França</strong> — <em>RGAA</em> / loi 2005-102.'],
        'lawRead' => 'Novo aqui? Leia primeiro o <a href="/eaa-guide/">checklist do EAA em linguagem simples</a> — dez pontos, cada um ligado à fonte oficial.',
        'disc' => '<strong>Importante:</strong> esta ferramenta ajuda a <em>rascunhar</em> uma declaração que <em>você</em> depois atesta. <strong>Não é certificação de conformidade nem parecer jurídico</strong>. Publicar conformidade não verificada gera risco legal (cf. a ação da FTC contra um fornecedor de overlays). Use os modelos oficiais e revisão jurídica da sua jurisdição.',
        'formH' => 'Gerador', 'orgPh' => 'Organização', 'svcPh' => 'URL do site/serviço', 'contactPh' => 'feedback@… (contato)', 'nonconfPh' => 'Conteúdos não acessíveis (um por linha)',
        'btnGen' => 'Gerar', 'btnCopy' => 'Copiar', 'btnDl' => 'Baixar .txt',
        'exH' => 'Rascunhos de exemplo (8 idiomas, renderizados no servidor)',
        'exP' => 'Cada rascunho abaixo foi produzido por este gerador com dados fictícios — exibido sem JavaScript para que robôs, leitores de tela em modo sem script e usuários offline inspecionem cada modelo antes de usar o formulário. Substitua os marcadores e ateste apenas o que verificou.',
        'langLabel' => 'Idioma', 'statusLabel' => 'Estado'],
    'ru' => ['title' => 'Генератор заявления о доступности (EAA / BFSG / EN 301 549)',
        'desc' => 'Черновик заявления о доступности сайта для ЕС / Германии (BFSG) / Испании с корректной национальной терминологией. Соответствие удостоверяете вы — инструмент составляет, а не сертифицирует.',
        'h1' => 'Генератор заявления о доступности',
        'lead' => 'Составьте <em>Заявление о доступности</em> для ЕС с точной национальной терминологией. <strong>Вы сами заполняете и удостоверяете</strong> — инструмент лишь готовит черновик.',
        'lawH' => 'Правовая рамка (2026)',
        'lawP' => '<strong>Европейский закон о доступности (EAA)</strong> применяется с <strong>28 июня 2025</strong> со ссылкой на <strong>EN&nbsp;301&nbsp;549</strong> (включающую <strong>WCAG&nbsp;2.1&nbsp;AA</strong>). Национальные законы дополняют:',
        'lawLi' => ['<strong>Германия</strong> — <em>BFSG</em> §14 требует <em>Erklärung zur Barrierefreiheit</em>; надзор компетентного органа; штрафы до 100 000 € (до 500 000 € для отдельных услуг); Abmahnungen фиксировались сразу после вступления в силу.',
            '<strong>Испания</strong> — <em>Ley 11/2023</em> и <em>Real Decreto 1074/2022</em>; опорная организация — <em>OADIS</em>; санкции по тяжести.',
            '<strong>Франция</strong> — <em>RGAA</em> / loi 2005-102.'],
        'lawRead' => 'Впервые здесь? Сначала прочитайте <a href="/eaa-guide/">чек-лист EAA простым языком</a> — десять пунктов, каждый со ссылкой на официальный источник.',
        'disc' => '<strong>Важно:</strong> инструмент помогает <em>составить</em> заявление, которое <em>вы</em> затем удостоверяете. Это <strong>не сертификат соответствия и не юридическая консультация</strong>. Публикация непроверенного заявления о соответствии создаёт риск ответственности (см. иск FTC к вендору оверлеев). Используйте официальные шаблоны и юридическую проверку в вашей юрисдикции.',
        'formH' => 'Генератор', 'orgPh' => 'Организация', 'svcPh' => 'URL сайта/сервиса', 'contactPh' => 'feedback@… (контакт)', 'nonconfPh' => 'Недоступное содержимое (по строке на пункт)',
        'btnGen' => 'Сгенерировать', 'btnCopy' => 'Копировать', 'btnDl' => 'Скачать .txt',
        'exH' => 'Примеры черновиков (8 языков, рендер на сервере)',
        'exP' => 'Каждый черновик ниже сгенерирован этим инструментом на вымышленных данных — показан без JavaScript, чтобы краулеры, скринридеры в режиме без скриптов и офлайн-пользователи могли изучить каждый шаблон. Замените заполнители и удостоверяйте только собственное.',
        'langLabel' => 'Язык', 'statusLabel' => 'Статус'],
    'it' => ['title' => 'Generatore di dichiarazione di accessibilità (EAA / BFSG / EN 301 549)',
        'desc' => 'Bozza una dichiarazione di accessibilità web per UE / Germania (BFSG) / Spagna con terminologia nazionale corretta. La conformità la attesti tu — questo strumento stende, non certifica.',
        'h1' => 'Generatore di dichiarazione di accessibilità',
        'lead' => 'Bozza una <em>Dichiarazione di accessibilità</em> per l’UE con la terminologia nazionale esatta. <strong>Tu la compili e la attesti</strong> — qui si produce solo una bozza.',
        'lawH' => 'Quadro legale (2026)',
        'lawP' => 'L’<strong>European Accessibility Act (EAA)</strong> si applica dal <strong>28 giugno 2025</strong> con rinvio alla <strong>EN&nbsp;301&nbsp;549</strong> (che incorpora <strong>WCAG&nbsp;2.1&nbsp;AA</strong>). Le leggi nazionali aggiungono:',
        'lawLi' => ['<strong>Germania</strong> — il <em>BFSG</em> §14 richiede una <em>Erklärung zur Barrierefreiheit</em>; vigilanza dell’autorità competente; sanzioni fino a 100.000 € (fino a 500.000 € per certi servizi); Abmahnungen osservate subito dopo l’entrata in vigore.',
            '<strong>Spagna</strong> — <em>Ley 11/2023</em> e <em>Real Decreto 1074/2022</em>; organismo di riferimento l’<em>OADIS</em>; sanzioni graduate per gravità.',
            '<strong>Francia</strong> — <em>RGAA</em> / loi 2005-102.'],
        'lawRead' => 'Sei nuovo qui? Leggi prima la <a href="/eaa-guide/">checklist EAA in linguaggio semplice</a> — dieci punti, ciascuno collegato alla fonte ufficiale.',
        'disc' => '<strong>Importante:</strong> questo strumento aiuta a <em>bozzare</em> una dichiarazione che <em>tu</em> poi attesti. <strong>Non è una certificazione di conformità né consulenza legale</strong>. Pubblicare una conformità non verificata espone a responsabilità (cfr. l’azione FTC contro un venditore di overlay). Usa i modelli ufficiali e la revisione legale della tua giurisdizione.',
        'formH' => 'Generatore', 'orgPh' => 'Organizzazione', 'svcPh' => 'URL del sito/servizio', 'contactPh' => 'feedback@… (contatto)', 'nonconfPh' => 'Contenuti non accessibili (uno per riga)',
        'btnGen' => 'Genera', 'btnCopy' => 'Copia', 'btnDl' => 'Scarica .txt',
        'exH' => 'Bozze d’esempio (8 lingue, renderizzate sul server)',
        'exP' => 'Ogni bozza qui sotto è prodotta da questo generatore con dati fittizi — mostrata senza JavaScript così che crawler, screen reader in modalità senza script e utenti offline possano ispezionare ogni modello prima di usare il modulo. Sostituisci i segnaposto e attesta solo ciò che hai verificato.',
        'langLabel' => 'Lingua', 'statusLabel' => 'Stato'],
    'kr' => ['title' => '접근성 성명 생성기 (EAA / BFSG / EN 301 549)',
        'desc' => 'EU / 독일(BFSG) / 스페인용 웹 접근성 성명 초안을 올바른 국가 용어로 작성. 적합성은 당신이 인증합니다 — 이 도구는 작성만 돕고 증명하지 않습니다.',
        'h1' => '접근성 성명 생성기',
        'lead' => 'EU용으로 정확한 국가 용어로 <em>접근성 성명</em>을 작성하세요. <strong>직접 채우고 직접 인증</strong>합니다 — 도구는 초안만 만듭니다.',
        'lawH' => '법적 배경 (2026)',
        'lawP' => '<strong>유럽 접근성 법(EAA)</strong>은 2025년 6월 28일부터 시행되며 <strong>EN&nbsp;301&nbsp;549</strong>(<strong>WCAG&nbsp;2.1&nbsp;AA</strong> 포함)를 인용합니다. 국가 법률이 덧붙이는 내용:',
        'lawLi' => ['<strong>독일</strong> — <em>BFSG</em> §14가 <em>Erklärung zur Barrierefreiheit</em>을 요구; 소관 감독기관; 과태료 최대 10만 유로(일부 서비스 50만 유로); 시행 직후 경고서(Abmahnungen) 관측.',
            '<strong>스페인</strong> — <em>Ley 11/2023</em>·<em>Real Decreto 1074/2022</em>; <em>OADIS</em>가 기준 기구; 중대도별 제재.',
            '<strong>프랑스</strong> — <em>RGAA</em> / loi 2005-102.'],
        'lawRead' => '처음 오셨나요? 먼저 <a href="/eaa-guide/">쉬운 말 EAA 체크리스트</a>를 보세요 — 열 가지 항목, 전부 공식 출처 연결.',
        'disc' => '<strong>중요:</strong> 이 도구는 <em>당신이</em> 인증할 성명의 <em>초안</em>만 돕습니다. <strong>적합 인증서가 아니며 법률 자문도 아닙니다</strong>. 확인하지 않은 적합성을 공표하면 책임 위험이 있습니다(미국 오버레이 업체 FTC 제재 참조). 관할의 공식 표준문과 법률 검토를 쓰세요.',
        'formH' => '생성기', 'orgPh' => '기관명', 'svcPh' => '사이트/서비스 URL', 'contactPh' => 'feedback@… (연락처)', 'nonconfPh' => '접근 불가 콘텐츠 (줄당 하나)',
        'btnGen' => '생성', 'btnCopy' => '복사', 'btnDl' => '.txt 내려받기',
        'exH' => '예시 초안 (8개 언어, 서버 렌더)',
        'exP' => '아래 초안은 모두 이 생성기가 가상 데이터로 만든 것이며, JavaScript 없이도 보이게 해 크롤러·스크립트 꺼진 스크린리더·오프라인 사용자가 양식 사용 전 각 템플릿을 검토하게 했습니다. 자리표시자를 바꾸고 직접 검증한 것만 인증하세요.',
        'langLabel' => '언어', 'statusLabel' => '상태'],
    'jp' => ['title' => 'アクセシビリティ方針ジェネレーター（EAA / BFSG / EN 301 549）',
        'desc' => 'EU／ドイツ(BFSG)／スペイン向けアクセシビリティ声明（方針）の草稿を適切な用語で作成。適合宣言はご自身が行うもので、本ツールは起案を支援し認証はしません。',
        'h1' => 'アクセシビリティ方針ジェネレーター',
        'lead' => 'EU向けに各国の正確な用語で<em>アクセシビリティ声明・方針</em>を起草します。<strong>記入と表明はご自身で</strong> — ツールは下書きのみ作成します。',
        'lawH' => '法的な枠組み（2026年）',
        'lawP' => '<strong>欧州アクセシビリティ法（EAA）</strong>は2025年6月28日から適用され、<strong>EN&nbsp;301&nbsp;549</strong>（<strong>WCAG&nbsp;2.1&nbsp;AA</strong> を含む）を参照します。各国法の主な上乗せ：',
        'lawLi' => ['<strong>ドイツ</strong> — <em>BFSG</em> §14 が <em>Erklärung zur Barrierefreiheit</em> を義務化；所管の市場監視・差別防止機関；制裁金は最大10万ユーロ（一部サービス50万ユーロ）；施行直後から警告書（Abmahnungen）が観測。',
            '<strong>スペイン</strong> — <em>Ley 11/2023</em>・<em>Real Decreto 1074/2022</em>；<em>OADIS</em> が基準機関；重大度に応じ制裁。',
            '<strong>フランス</strong> — <em>RGAA</em> / loi 2005-102。'],
        'lawRead' => '初めての方はまず<a href="/eaa-guide/">やさしい日本語の EAA チェックリスト</a>を — 10項目・すべて公式出典付き。',
        'disc' => '<strong>重要：</strong>本ツールは<strong>あなたが表明する声明の下書きを支援するだけ</strong>で、適合認証でも法的助言でもありません。未検証の適合を公表すると責任リスクが生じます（米国のオーバーレイ業者への FTC 措置参照）。管轄の公式モデル文書と法的レビューを併用してください。',
        'formH' => 'ジェネレーター', 'orgPh' => '組織名', 'svcPh' => 'サイト・サービスのURL', 'contactPh' => 'feedback@…（窓口）', 'nonconfPh' => '未対応の内容（1行1件）',
        'btnGen' => '生成', 'btnCopy' => 'コピー', 'btnDl' => '.txt 出力',
        'exH' => '起草例（8言語・サーバー描画）',
        'exP' => '以下の起草例はいずれも本ジェネレーターが架空データで生成したもので、JavaScript なしでも表示されます — クローラー・スクリプト無効時のスクリーンリーダー・オフライン利用者が各テンプレートを事前確認できるようにです。 placeholder を差し替え、自分で検証した事柄だけ表明してください。',
        'langLabel' => '言語', 'statusLabel' => '状況'],
    'cn' => ['title' => '无障碍声明生成器（EAA / BFSG / EN 301 549）',
        'desc' => '为欧盟/德国（BFSG）/西班牙起草网站无障碍声明，使用正确的各国术语。合规由你自己背书——本工具只起草，不认证。',
        'h1' => '无障碍声明生成器',
        'lead' => '为欧盟起草一份术语准确的<em>无障碍声明</em>。<strong>由你填写、由你自己背书</strong>——本工具只产出草稿。',
        'lawH' => '法规背景（截至 2026）',
        'lawP' => '<strong>欧洲无障碍法案（EAA）</strong>已于 <strong>2025 年 6 月 28 日</strong>施行，援引 <strong>EN&nbsp;301&nbsp;549</strong>（内含 <strong>WCAG&nbsp;2.1&nbsp;AA</strong>）。各国法规另有细化：',
        'lawLi' => ['<strong>德国</strong> — <em>BFSG</em> 第14条要求发布<em>无障碍声明（Erklärung zur Barrierefreiheit）</em>；由主管市场监督/反歧视机构监管；罚款最高 10 万欧元（部分服务最高 50 万）；生效初期即观察到警告函（Abmahnungen）。',
            '<strong>西班牙</strong> — <em>Ley 11/2023</em> 与 <em>Real Decreto 1074/2022</em>；<em>OADIS</em> 为主管参照机构；处罚按严重程度分级。',
            '<strong>法国</strong> — <em>RGAA</em> / loi 2005-102。'],
        'lawRead' => '初次接触？先读<a href="/eaa-guide/">通俗版 EAA 检查清单</a>——十条要点，每条都链到官方来源。',
        'disc' => '<strong>重要：</strong>本工具帮你<em>起草</em>声明，随后由<em>你本人</em>背书。它<strong>既不是合规认证，也不是法律意见</strong>。发布未经核实的合规声明存在担责风险（参见美国 FTC 对某 overlay 供应商的处罚）。请配合你辖区的官方范本与法律审查使用。',
        'formH' => '生成器', 'orgPh' => '机构名 / Organisation', 'svcPh' => '网站/服务 URL', 'contactPh' => 'feedback@…（联系方式）', 'nonconfPh' => '不可访问内容（每行一条）',
        'btnGen' => '生成', 'btnCopy' => '复制', 'btnDl' => '下载 .txt',
        'exH' => '示例草稿（8 种语言，服务端渲染）',
        'exP' => '以下每份草稿都由本生成器用占位数据产出——无 JavaScript 也可直接查看，方便爬虫、脚本关闭模式的读屏软件和离线用户在用表单前逐一检视模板。请替换占位内容，并只为你亲自核实过的部分背书。',
        'langLabel' => '语言', 'statusLabel' => '状态'],
    'tw' => ['title' => '無障礙聲明產生器（EAA / BFSG / EN 301 549）',
        'desc' => '為歐盟/德國（BFSG）/西班牙起草網站無障礙聲明，使用正確的本國術語。合規由你自己背書——本工具只起草，不認證。',
        'h1' => '無障礙聲明產生器',
        'lead' => '為歐盟起草一份術語準確的<em>無障礙聲明</em>。<strong>由你填寫、由你自己背書</strong>——本工具只產出草稿。',
        'lawH' => '法規背景（截至 2026）',
        'lawP' => '<strong>歐洲無障礙法案（EAA）</strong>已於 <strong>2025 年 6 月 28 日</strong>施行，援引 <strong>EN&nbsp;301&nbsp;549</strong>（內含 <strong>WCAG&nbsp;2.1&nbsp;AA</strong>）。各國法規另有細化：',
        'lawLi' => ['<strong>德國</strong> — <em>BFSG</em> 第14條要求發布<em>無障礙聲明（Erklärung zur Barrierefreiheit）</em>；由主管市場監督/反歧視機構監管；罰款最高 10 萬歐元（部分服務最高 50 萬）；生效初期即觀察到警告函（Abmahnungen）。',
            '<strong>西班牙</strong> — <em>Ley 11/2023</em> 與 <em>Real Decreto 1074/2022</em>；<em>OADIS</em> 為主管參照機構；處罰依嚴重程度分級。',
            '<strong>法國</strong> — <em>RGAA</em> / loi 2005-102。'],
        'lawRead' => '初次接觸？先讀<a href="/eaa-guide/">通俗版 EAA 檢查清單</a>——十項要點，每項都連結官方來源。',
        'disc' => '<strong>重要：</strong>本工具幫你<em>起草</em>聲明，隨後由<em>你本人</em>背書。它<strong>既不是合規認證，也不是法律意見</strong>。發布未經核實的合規聲明有擔責風險（參見美國 FTC 對某 overlay 供應商的重罰）。請配合你所屬地區的官方範本與法律審查使用。',
        'formH' => '產生器', 'orgPh' => '機構名 / Organisation', 'svcPh' => '網站/服務 URL', 'contactPh' => 'feedback@…（聯絡方式）', 'nonconfPh' => '無法存取內容（每行一條）',
        'btnGen' => '產生', 'btnCopy' => '複製', 'btnDl' => '下載 .txt',
        'exH' => '範例草稿（8 種語言，服務端渲染）',
        'exP' => '以下每份草稿都由本產生器用佔位資料產出——無 JavaScript 也可直接檢視，方便爬蟲、腳本關閉模式的螢幕報表軟體與離線使用者在用表單前逐一檢視範本。請取代佔位內容，並只為你親自核實過的部分背書。',
        'langLabel' => '語言', 'statusLabel' => '狀態'],
    'id' => ['title' => 'Pembuat Pernyataan Aksesibilitas (EAA / BFSG / EN 301 549)',
        'desc' => 'Rancang draf pernyataan aksesibilitas situs web untuk UE / Jerman (BFSG) / Spanyol dengan terminologi nasional yang benar. Kesesuaian Anda yang menguatkan — ini menyusun, bukan mengesahkan.',
        'h1' => 'Pembuat Pernyataan Aksesibilitas',
        'lead' => 'Rancang sebuah <em>Pernyataan Aksesibilitas</em> untuk UE dengan terminologi nasional yang tepat. <strong>Anda mengisi dan menguatkan sendiri</strong> — alat ini hanya mencetak draf.',
        'lawH' => 'Kerangka hukum (per 2026)',
        'lawP' => '<strong>European Accessibility Act (EAA)</strong> berlaku sejak <strong>28 Juni 2025</strong> dengan merujuk <strong>EN&nbsp;301&nbsp;549</strong> (yang memuat <strong>WCAG&nbsp;2.1&nbsp;AA</strong>). Regulasi nasional menambah:',
        'lawLi' => ['<strong>Jerman</strong> — <em>BFSG</em> §14 mewajibkan <em>Erklärung zur Barrierefreiheit</em>; pengawasan otoritas pasar/anti-diskriminasi terkait; denda hingga €100.000 (hingga €500.000 untuk layanan tertentu); Abmahnungen (surat peringatan) terpantau tak lama setelah berlaku.',
            '<strong>Spanyol</strong> — <em>Ley 11/2023</em> dan <em>Real Decreto 1074/2022</em>; <em>OADIS</em> badan acuannya; sanksi bertingkat sesuai beratnya.',
            '<strong>Prancis</strong> — <em>RGAA</em> / loi 2005-102.'],
        'lawRead' => 'Baru di sini? Baca dulu <a href="/eaa-guide/">checklist EAA bahasa awam</a> — sepuluh poin, tiap butir terhubung ke sumber resminya.',
        'disc' => '<strong>Penting:</strong> perkakas ini membantu Anda <em>menyusun</em> pernyataan yang kemudian <em>Anda sendiri</em> kuatkan. Ini <strong>bukan sertifikat kesesuaian dan bukan nasihat hukum</strong>. Menerbitkan klaim kesesuaian yang belum diverifikasi berisiko tanggung jawab (lih. tindakan FTC terhadap vendor overlay AS). Gunakan tembang resmi dan tinjauan hukum untuk yurisdiksi Anda.',
        'formH' => 'Pembuat', 'orgPh' => 'Organisasi', 'svcPh' => 'URL situs/layanan', 'contactPh' => 'feedback@… (kontak)', 'nonconfPh' => 'Konten tak aksesibel (satu per baris)',
        'btnGen' => 'Hasilkan', 'btnCopy' => 'Salin', 'btnDl' => 'Unduh .txt',
        'exH' => 'Contoh draf (8 bahasa, dirender server)',
        'exP' => 'Tiap draf di bawah dihasilkan perkakas ini dengan data tempelan — ditampilkan tanpa JavaScript supaya perayap, pembaca layar dalam mode tanpa skrip, dan pengguna luring bisa memeriksa tiap templat sebelum memakai formulir. Ganti placeholder dan kuatkan hanya apa yang Anda verifikasi sendiri.',
        'langLabel' => 'Bahasa', 'statusLabel' => 'Status'],
];

function renderStatementGen(string $lang = 'en', string $origin = ''): string
{
    $origin = $origin !== '' ? rtrim($origin, '/') : SITE_ORIGIN;
    $L = isset(SG_I18N[$lang]) ? SG_I18N[$lang] : SG_I18N['en'];
    $lang = isset(SG_I18N[$lang]) ? $lang : 'en';
    $url = $origin . '/accessibility-statement/';
    $title = $L['title'];
    $desc  = $L['desc'];
    $hreflang = '';
    foreach (array_intersect(BAKE_KEEP, array_keys(SG_I18N)) as $hlg) {
        $hreflang .= '<link rel="alternate" hreflang="' . h(HTML_LANG[$hlg]) . '" href="' . h($origin . ($hlg === 'en' ? '/' : '/' . $hlg . '/') . 'accessibility-statement/') . '">' . "\n";
    }
    $hreflang .= '<link rel="alternate" hreflang="x-default" href="' . h($url) . '">';
    $webapp = sgld(array_merge(['@context' => 'https://schema.org', '@type' => 'WebApplication', 'name' => 'Accessibility Statement Generator', 'url' => $url,
        'applicationCategory' => 'BusinessApplication', 'operatingSystem' => 'Any',
        'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'], 'description' => $desc,
        'featureList' => ['EN 301 549 / WCAG 2.1 AA framing', 'German (BFSG) / English / Spanish / French (RGAA) / Brazilian Portuguese (LBI+e-MAG) / Japanese (JIS X 8341-3) / Simplified & Traditional Chinese templates', 'Download draft as HTML/text'],
        'about' => ['@type' => 'Thing', 'name' => 'European Accessibility Act (EAA)'],
        'mentions' => ['EN 301 549', 'WCAG 2.1', 'Barrierefreiheitsstärkungsgesetz (BFSG)', 'Real Decreto 1074/2022 (Spain)']],
        function_exists('siteEntities') ? [] : []));
    // 法规说明（服务端直出，可被 AI/爬虫读）
    $law = '<h2>' . h($L['lawH']) . '</h2>'
        . '<p>' . $L['lawP'] . '</p>'
        . '<ul>'
        . '<li>' . $L['lawLi'][0] . '</li>'
        . '<li>' . $L['lawLi'][1] . '</li>'
        . '<li>' . $L['lawLi'][2] . '</li>'
        . '</ul>'
        . '<p>' . $L['lawRead'] . '</p>'
        . '<p class="sg-disc">' . $L['disc'] . '</p>';

    $form = '<h2>' . h($L['formH']) . '</h2>'
        . '<div class="sg-row">'
        . '<label>' . h($L['langLabel']) . ' <select id="sg-lang"><option value="de">Deutsch (BFSG)</option><option value="en">English (EAA/EN 301 549)</option><option value="es">Español (Ley 11/2023)</option><option value="fr">Français (loi 2005-102 art.47 / RGAA)</option><option value="pt">Português do Brasil (LBI / e-MAG — Política de Acessibilidade)</option><option value="jp">日本語（アクセシビリティ方針 / JIS X 8341-3）</option><option value="cn">简体中文（无障碍声明 / GB/T 37668）</option><option value="tw">繁體中文（無障礙聲明・通用自評框架）</option></select></label>'
        . '<label>' . h($L['statusLabel']) . ' <select id="sg-status"><option value="partial">partially conformant / teilweise vereinbar / parcialmente conforme</option><option value="full">fully / vollständig / completamente</option><option value="no">not / nicht / no</option></select></label>'
        . '</div>'
        . '<div class="sg-row"><input id="sg-org" placeholder="' . h($L['orgPh']) . '" style="flex:1"><input id="sg-svc" placeholder="' . h($L['svcPh']) . '" style="flex:1"></div>'
        . '<div class="sg-row"><input id="sg-contact" placeholder="' . h($L['contactPh']) . '" style="flex:1"><input id="sg-date" placeholder="YYYY-MM-DD" style="max-width:160px"></div>'
        . '<textarea id="sg-nonconf" rows="3" placeholder="' . h($L['nonconfPh']) . '" style="width:100%"></textarea>'
        . '<div class="sg-act"><button class="btn" id="sg-gen" type="button">' . h($L['btnGen']) . '</button><button class="btn" id="sg-copy" type="button">' . h($L['btnCopy']) . '</button><button class="btn" id="sg-dl" type="button">' . h($L['btnDl']) . '</button></div>'
        . '<textarea id="sg-out" rows="16" style="width:100%;font-family:ui-monospace,monospace;font-size:.85rem" readonly></textarea>';

    // 预填样例（服务端直出 7 语，保证 HTML 里全部模板可被爬虫/AI 与无 JS 用户读取）
    $SG_SAMPLES = [
        'de' => ['Deutsch (BFSG)', 'Muster GmbH', 'https://example.de', 'barrierefrei@example.de', "PDF-Formulare sind nicht vollständig bedienbar.\nEinige Kontraste liegen unter 4,5:1."],
        'en' => ['English (EAA / EN 301 549)', 'Example Ltd', 'https://example.com', 'access@example.com', "Some PDFs are not fully operable.\nA few text contrasts fall below 4.5:1."],
        'es' => ['Español (Ley 11/2023)', 'Ejemplo S.L.', 'https://ejemplo.es', 'accesibilidad@ejemplo.es', "Algunos PDF no son totalmente operativos.\nCiertos contrastes quedan por debajo de 4,5:1."],
        'fr' => ['Français (loi 2005-102 / RGAA)', 'Exemple SAS', 'https://exemple.fr', 'accessibilite@exemple.fr', "Certains PDF ne sont pas entièrement utilisables.\nQuelques contrastes sont inférieurs à 4,5:1."],
        'pt' => ['Português do Brasil (LBI / e-MAG)', 'Empresa Exemplo Ltda.', 'https://exemplo.com.br', 'acessibilidade@exemplo.com.br', "Alguns PDFs não são totalmente operáveis.\nAlguns contrastes ficam abaixo de 4,5:1."],
        'jp' => ['日本語（JIS X 8341-3 方針）', 'サンプル合同会社', 'https://example.jp', 'access@example.jp', "一部の PDF はキーボードで全操作できません。\n一部テキストのコントラストが 4.5:1 未満です。"],
        'cn' => ['简体中文（GB/T 37668）', '示例科技有限公司', 'https://example.cn', 'a11y@example.cn', "部分 PDF 表单无法完全键控操作。\n少量文字对比度低于 4.5:1。"],
        'tw' => ['繁體中文（通用自評框架）', '示例股份有限公司', 'https://example.tw', 'a11y@example.tw', "部分 PDF 表單無法完全鍵控操作。\n少量文字對比低於 4.5:1。"],
    ];
    $samplesHtml = ''; $first = true;
    // M421：样例摘要＝语言切换器型 chrome，用英文描述名（自称名 CJK 不进英文面 chrome）；
    //        样例正文 <pre>（各语声明原文）＝语言数据内容，保留可溯，已登记《语言数据本体清单》。
    $SG_SUMMARY_EN = ['de' => 'German sample', 'en' => 'English sample', 'es' => 'Spanish sample', 'fr' => 'French sample', 'pt' => 'Portuguese sample', 'jp' => 'Japanese sample', 'cn' => 'Simplified Chinese sample', 'tw' => 'Traditional Chinese sample'];
    foreach ($SG_SAMPLES as $slg => [$label, $org, $svc, $contact, $nc]) {
        $s = stmtTemplate($slg, ['org' => $org, 'svc' => $svc, 'status' => 'partial', 'contact' => $contact, 'date' => '2026-12-21', 'nonconf' => $nc]);
        $sumLabel = $SG_SUMMARY_EN[$slg] ?? $label;
        $samplesHtml .= '<details' . ($first ? ' open' : '') . '><summary>' . h($sumLabel) . '</summary>'
            . '<pre style="white-space:pre-wrap;background:#f6f7f8;padding:12px;border-radius:10px;font-size:.85rem">' . h($s) . '</pre></details>' . "\n";
        $first = false;
    }
    $body = "\n<style>
.sg-row{display:flex;gap:10px;flex-wrap:wrap;margin:8px 0;align-items:center}
.sg-row input,.sg-row select{padding:8px;border:1px solid var(--line,#ccc);border-radius:8px}
#sg-nonconf,#sg-out{margin:8px 0}
.sg-disc{background:#fff3cd;border:1px solid #ffe08a;color:#7a5b00;padding:10px 12px;border-radius:10px}
</style>\n<main id=\"main\" class=\"wrap\">\n"
        . '<h1>' . h($L['h1']) . '</h1>' . "\n"
        . '<p class="lead">' . $L['lead'] . '</p>' . "\n"
        . $law . "\n" . $form
        . '<h2>' . h($L['exH']) . '</h2>'
        . '<p>' . $L['exP'] . '</p>'
        . $samplesHtml
        . "\n" . SG_JS . "\n</main>\n";

    $graph = function_exists('siteEntities') ? sg_graph($origin) : '';
    $o  = htmlHead($lang, $title, $desc, $url, $hreflang, $graph . $webapp . breadcrumbJsonLd($lang, $L['h1'], $url));
    $o .= '<body data-slug="accessibility-statement">' . "\n" . siteHeader($lang, 'accessibility-statement/') . $body
        . '</body>' . "\n" . siteFooter($lang) . "\n</html>\n";
    return $o;
}

function sg_graph(string $origin): string
{
    $extra = ['@type' => 'SoftwareApplication', '@id' => rtrim($origin, '/') . '/accessibility-statement/#app', 'name' => 'Accessibility Statement Generator', 'applicationCategory' => 'BusinessApplication', 'operatingSystem' => 'Any', 'url' => $origin . '/accessibility-statement/'];
    return entityGraphJsonld($origin, [$extra]);
}

/** 服务端/客户端共用模板（PHP 版，供 SSG 预渲染样例）。 */
function stmtTemplate(string $lang, array $f): string
{
    $st = $f['status'] ?? 'partial';
    if ($lang === 'de') {
        $statMap = ['full' => 'vollständig', 'partial' => 'teilweise', 'no' => 'nicht'];
        $nonconf = $f['nonconf'] ?: "—";
        return "Erklärung zur Barrierefreiheit\n\n"
            . "{$f['org']} ist bemüht, {$f['svc']} im Einklang mit dem Barrierefreiheitsstärkungsgesetz (BFSG) und der EN 301 549 barrierefrei zugänglich zu machen.\n\n"
            . "Stand der Vereinbarkeit mit den Anforderungen\nDiese Website ist mit {$statMap[$st]} vereinbar.\n\n"
            . "Nicht barrierefreie Inhalte\n{$nonconf}\n\n"
            . "Erstellung dieser Erklärung\nDiese Erklärung wurde am {$f['date']} durch {$f['org']} auf Grundlage einer Selbstbewertung erstellt.\n\n"
            . "Feedback und Kontakt\n{$f['contact']}\n\n"
            . "Durchsetzungsverfahren\nBei ausbleibender oder unzureichender Reaktion können Sie ein Durchsetzungsverfahren bei der zuständigen Marktüberwachungsbehörde anstoßen.\n\n"
            . "Hinweis: Dies ist ein Entwurf auf Basis einer Selbstbewertung. Sie ist keine Rechtsberatung und keine behördliche Konformitätsbescheinigung. Das Werkzeug setzt die Konformität nicht voraus und bescheinigt sie nicht. Bitte nutzen Sie zusätzlich ein amtliches Muster und lassen Sie die Erklärung rechtlich prüfen.\n";
    }
    if ($lang === 'es') {
        $statMap = ['full' => 'totalmente', 'partial' => 'parcialmente', 'no' => 'no'];
        $nonconf = $f['nonconf'] ?: "—";
        return "Declaración de accesibilidad\n\n"
            . "{$f['org']} se esfuerza por hacer {$f['svc']} accesible, de conformidad con la Ley 11/2023 y el Real Decreto 1074/2022 y la norma EN 301 549.\n\n"
            . "Grado de conformidad: este sitio es {$statMap[$st]} conforme.\n\n"
            . "Contenido no accesible\n{$nonconf}\n\n"
            . "Elaboración de la declaración\nEsta declaración se elaboró el {$f['date']} mediante una autoevaluación por parte de {$f['org']}.\n\n"
            . "Feedback y contacto\n{$f['contact']}\n\n"
            . "Vía de reclamación\nSi no recibe una respuesta satisfactoria, puede iniciar una reclamación ante el organismo competente (OADIS).\n\n"
            . "Aviso: borrador basado en autoevaluación; no es asesoría jurídica ni certificado de conformidad. La herramienta no presupone ni acredita la conformidad.\n";
    }
    if ($lang === 'fr') {
        $statMap = ['full' => 'entièrement conforme', 'partial' => 'partiellement conforme', 'no' => 'non conforme'];
        $nonconf = $f['nonconf'] ?: "—";
        return "Déclaration d'accessibilité\n\n"
            . "Cette déclaration d'accessibilité s'applique aux contenus publiés sur {$f['svc']}, relevant de {$f['org']}, au titre de l'article 47 de la loi n° 2005-102.\n\n"
            . "État de conformité\nCe site est {$statMap[$st]}. La déclaration repose sur une auto-évaluation menée au regard du RGAA, fondé sur l'EN 301 549 / WCAG 2.1 AA.\n\n"
            . "Contenus non accessibles\n{$nonconf}\n\n"
            . "Élaboration de cette déclaration\nPubliée le {$f['date']} par {$f['org']}, sur la base d'une auto-évaluation.\n\n"
            . "Retour d'information et contact\n{$f['contact']}\n\n"
            . "Voies de recours\nÀ défaut de réponse satisfaisante, vous pouvez saisir le Défenseur des droits.\n\n"
            . "Avertissement : cette déclaration repose sur une auto-évaluation ; elle ne constitue ni un conseil juridique ni une certification. L'outil ne présume ni n'atteste la conformité. Évaluez votre service (éventuellement avec un expert) avant de le déclarer conforme.\n";
    }
    if ($lang === 'pt') {
        $statMap = ['full' => 'totalmente conforme', 'partial' => 'parcialmente conforme', 'no' => 'não conforme'];
        $nonconf = $f['nonconf'] ?: "—";
        return "Política de Acessibilidade\n\n"
            . "{$f['org']} se compromete a tornar {$f['svc']} acessível, em conformidade com a LBI (Lei nº 13.146/2015) e com as diretrizes do e-MAG (Modelo de Acessibilidade em Governo Eletrônico — citado com atribuição, licença CC BY-SA 3.0), com base na WCAG 2.1 AA via EN 301 549.\n\n"
            . "Grau de conformidade\nEste site é {$statMap[$st]}, de acordo com autoavaliação.\n\n"
            . "Conteúdos não acessíveis\n{$nonconf}\n\n"
            . "Elaboração desta política\nElaborada em {$f['date']} por {$f['org']} mediante autoavaliação.\n\n"
            . "Canal de contato e comentários\n{$f['contact']}\n\n"
            . "Canal de reclamação\nSe não receber resposta satisfatória, você pode recorrer ao órgão responsável.\n\n"
            . "Aviso: esta política baseia-se em uma autoavaliação; não é parecer jurídico nem certificação. A ferramenta não pressupõe nem atesta a conformidade. Avalie seu serviço (de preferência com pessoa especialista) antes de declará-lo conforme.\n";
    }
    if ($lang === 'jp') { // 料9：日本自愿「アクセシビリティ方針」框架，非 EU 式声明
        $statMap = ['full' => '準拠', 'partial' => '一部準拠', 'no' => '準拠外'];
        $nonconf = $f['nonconf'] ?: "—";
        return "アクセシビリティ方針\n\n"
            . "本アクセシビリティ方針は、{$f['org']} が {$f['svc']} で公開する内容に適用されます。\n\n"
            . "自己評価の状況\n{$statMap[$st]}（根拠：JIS X 8341-3:2016 / WCAG 2.1 AA に基づく自己点検）。\n\n"
            . "未対応の内容\n{$nonconf}\n\n"
            . "策定・更新\n{$f['date']} に {$f['org']} が自己評価をもとに策定。\n\n"
            . "お問い合わせ・フィードバック\n{$f['contact']}\n\n"
            . "留意事項\n本方針は自己評価に基づくもので、法的助言や認証ではありません。準拠を表明する前に、ご自身で（必要に応じて専門家の協力を得て）ご確認ください。本ツールは適合を推定・認証しません。\n";
    }
    if ($lang === 'cn') { // 料9：《无障碍环境建设法》+ GB/T 37668-2019 声明框架
        $statMap = ['full' => '符合', 'partial' => '部分符合', 'no' => '不符合'];
        $nonconf = $f['nonconf'] ?: "—";
        return "无障碍声明\n\n"
            . "本无障碍声明适用于 {$f['org']} 在 {$f['svc']} 发布的内容，参照《无障碍环境建设法》（2023-09-01 施行）与 GB/T 37668-2019（对齐 WCAG 2.1 AA）。\n\n"
            . "符合程度\n本站点为「{$statMap[$st]}」。依据为对照 GB/T 37668-2019 / WCAG 2.1 AA 的自行评估。\n\n"
            . "已知的访问障碍\n{$nonconf}\n\n"
            . "编制与更新\n本声明由 {$f['org']} 于 {$f['date']} 基于自评编制。\n\n"
            . "反馈与联系\n{$f['contact']}\n\n"
            . "监督与申诉\n如未获满意回应，可向相关监管部门申诉。\n\n"
            . "说明\n本声明基于自评，不构成法律意见或认证；请在声明符合之前自行（或请专业人员）核验。工具不预设、也不背书合规性。\n";
    }
    if ($lang === 'tw') { // 繁中通用框架：TW 专门法名待 name 队列回料，此处只引国际标准并明示核实义务（不编法名）
        $statMap = ['full' => '完全符合', 'partial' => '部分符合', 'no' => '不符合'];
        $nonconf = $f['nonconf'] ?: "—";
        return "無障礙聲明\n\n"
            . "{$f['org']} 承諾持續改善 {$f['svc']} 的無障礙水準，參照 WCAG 2.1 AA（ISO/IEC 40500）作為評估基準。\n\n"
            . "符合程度\n本站點為「{$statMap[$st]}」，依據為對照上述標準的自行評估。\n\n"
            . "已知的訪問障礙\n{$nonconf}\n\n"
            . "編制與更新\n本聲明由 {$f['org']} 於 {$f['date']} 基於自評編制。\n\n"
            . "回饋與聯絡\n{$f['contact']}\n\n"
            . "遵循注意事項\n請於發布前依你所屬地區與組織類型，核認應適用之無障礙法規與官方範本後再行聲明。\n\n"
            . "說明\n本聲明基於自評，不構成法律意見或認證；工具不預設、也不背書合規性。\n";
    }
    $statMap = ['full' => 'fully', 'partial' => 'partially', 'no' => 'not'];
    $nonconf = $f['nonconf'] ?: "—";
    return "Accessibility Statement\n\n"
        . "{$f['org']} is committed to making {$f['svc']} accessible, in accordance with the European Accessibility Act and EN 301 549 (WCAG 2.1 AA).\n\n"
        . "Conformance status: this website is {$statMap[$st]} conformant.\n\n"
        . "Non-accessible content\n{$nonconf}\n\n"
        . "Preparation of this statement\nPrepared on {$f['date']} by {$f['org']} based on a self-assessment.\n\n"
        . "Feedback and contact\n{$f['contact']}\n\n"
        . "Enforcement proceedings\nIf you are not satisfied with this response, you may initiate proceedings with the competent authority in your member state.\n\n"
        . "Note: this is a self-assessment draft, not a conformity certification or legal advice. The tool neither assumes nor attests conformity.\n";
}

const SG_JS = <<<'JS'
<script>
(function(){
function G(i){return document.getElementById(i);}
function esc(s){return (s||'').replace(/[&<>]/g,function(c){return{'&':'&amp;','<':'&lt;','>':'&gt;'}[c];});}
function tpl(lang,f){
 var statMap={de:{full:'vollständig',partial:'teilweise',no:'nicht'},es:{full:'totalmente',partial:'parcialmente',no:'no'},fr:{full:'entièrement conforme',partial:'partiellement conforme',no:'non conforme'},pt:{full:'totalmente conforme',partial:'parcialmente conforme',no:'não conforme'},jp:{full:'準拠',partial:'一部準拠',no:'準拠外'},cn:{full:'符合',partial:'部分符合',no:'不符合'},tw:{full:'完全符合',partial:'部分符合',no:'不符合'},en:{full:'fully',partial:'partially',no:'not'}}[lang];
 var s=statMap[f.status]||statMap.partial, nc=f.nonconf||'—', head='', body='', foot='';
  if(lang==='de'){head='Erklärung zur Barrierefreiheit';body=f.org+' ist bemüht, '+f.svc+' im Einklang mit dem Barrierefreiheitsstärkungsgesetz (BFSG) und der EN 301 549 barrierefrei zugänglich zu machen.\n\nStand der Vereinbarkeit\nDiese Website ist mit den Anforderungen '+s+' vereinbar.\n\nNicht barrierefreie Inhalte\n'+nc+'\n\nErstellung\nDiese Erklärung wurde am '+f.date+' durch '+f.org+' auf Grundlage einer Selbstbewertung erstellt.\n\nFeedback und Kontakt\n'+f.contact+'\n\nDurchsetzungsverfahren\nBei ausbleibender oder unzureichender Reaktion können Sie ein Durchsetzungsverfahren bei der zuständigen Marktüberwachungsbehörde anstoßen.';foot='\n\nHinweis: Entwurf auf Basis einer Selbstbewertung; keine Rechtsberatung und keine Konformitätsbescheinigung. Das Werkzeug setzt die Konformität nicht voraus und bescheinigt sie nicht. Bitte amtliches Muster nutzen und rechtlich prüfen.';}
  else if(lang==='es'){head='Declaración de accesibilidad';body=f.org+' se esfuerza por hacer '+f.svc+' accesible conforme a la Ley 11/2023, el Real Decreto 1074/2022 y la EN 301 549.\n\nGrado de conformidad\nEste sitio es '+s+' conforme.\n\nContenido no accesible\n'+nc+'\n\nElaboración\nDeclaración elaborada el '+f.date+' por '+f.org+' mediante autoevaluación.\n\nFeedback y contacto\n'+f.contact+'\n\nVía de reclamación\nSi no recibe una respuesta satisfactoria, puede iniciar una reclamación ante el organismo competente (OADIS).';foot='\n\nAviso: borrador de autoevaluación; no es asesoramiento jurídico ni certificado de conformidad. La herramienta no presupone ni acredita la conformidad.';}
  else if(lang==='fr'){head="Déclaration d'accessibilité";body="Cette déclaration d'accessibilité s'applique aux contenus publiés sur "+f.svc+", relevant de "+f.org+", au titre de l'article 47 de la loi n° 2005-102.\n\nÉtat de conformité\nCe site est "+s+". La déclaration repose sur une auto-évaluation menée au regard du RGAA, fondé sur l'EN 301 549 / WCAG 2.1 AA.\n\nContenus non accessibles\n"+nc+"\n\nÉlaboration\nPubliée le "+f.date+" par "+f.org+" sur la base d'une auto-évaluation.\n\nRetour d'information et contact\n"+f.contact+"\n\nVoies de recours\nÀ défaut de réponse satisfaisante, vous pouvez saisir le Défenseur des droits.";foot="\n\nAvertissement : auto-évaluation ; ni conseil juridique ni certification. L'outil ne présume ni n'atteste la conformité.";}
  else if(lang==='pt'){head='Política de Acessibilidade';body=f.org+' se compromete a tornar '+f.svc+' acessível, em conformidade com a LBI (Lei nº 13.146/2015) e com as diretrizes do e-MAG (Modelo de Acessibilidade em Governo Eletrônico — citado com atribuição, CC BY-SA 3.0), com base na WCAG 2.1 AA via EN 301 549.\n\nGrau de conformidade\nEste site é '+s+', de acordo com autoavaliação.\n\nConteúdos não acessíveis\n'+nc+'\n\nElaboração\nPolítica elaborada em '+f.date+' por '+f.org+' mediante autoavaliação.\n\nContato e comentários\n'+f.contact+'\n\nCanal de reclamação\nSe não receber resposta satisfatória, você pode recorrer ao órgão responsável.';foot='\n\nAviso: baseia-se em autoavaliação; não é parecer jurídico nem certificação. A ferramenta não pressupõe nem atesta a conformidade.';}
  else if(lang==='jp'){head='アクセシビリティ方針';body=f.org+' は '+f.svc+' について JIS X 8341-3:2016 / WCAG 2.1 AA を踏まえたアクセシビリティ対応を進めます。\n\n自己評価の状況\n本サイトは '+s+'（根拠：上記基準に基づく自己点検）。\n\n未対応の内容\n'+nc+'\n\n策定・更新\n'+f.date+' に '+f.org+' が自己評価をもとに策定。\n\nお問い合わせ\n'+f.contact;foot='\n\n本方針は自己評価に基づくもので、法的助言や認証ではありません。本ツールは適合を推定・認証しません。';}
  else if(lang==='cn'){head='无障碍声明';body=f.org+' 致力于使 '+f.svc+' 满足《无障碍环境建设法》（2023-09-01 施行）与 GB/T 37668-2019（对齐 WCAG 2.1 AA）要求。\n\n符合程度\n本站点为「'+s+'」，依据为对照 GB/T 37668-2019 / WCAG 2.1 AA 的自行评估。\n\n已知的访问障碍\n'+nc+'\n\n编制与更新\n本声明由 '+f.org+' 于 '+f.date+' 基于自评编制。\n\n反馈与联系\n'+f.contact+'\n\n监督与申诉\n如未获满意回应，可向相关监管部门申诉。';foot='\n\n本声明基于自评，不构成法律意见或认证。工具不预设、也不背书合规性。';}
  else if(lang==='tw'){head='無障礙聲明';body=f.org+' 承諾持續改善 '+f.svc+' 的無障礙水準，參照 WCAG 2.1 AA（ISO/IEC 40500）作為評估基準。\n\n符合程度\n本站點為「'+s+'」，依據為對照上述標準的自行評估。\n\n已知的訪問障礙\n'+nc+'\n\n編制與更新\n'+f.date+' 由 '+f.org+' 基於自評編制。\n\n回饋與聯絡\n'+f.contact+'\n\n遵循注意事項\n請於發布前依你所屬地區與組織類型，核認應適用之無障礙法規與官方範本後再行聲明。';foot='\n\n本聲明基於自評，不構成法律意見或認證。工具不預設、也不背書合規性。';}
  else{head='Accessibility Statement';body=f.org+' is committed to making '+f.svc+' accessible, in accordance with the European Accessibility Act and EN 301 549 (WCAG 2.1 AA).\n\nConformance status\nThis website is '+s+' conformant.\n\nNon-accessible content\n'+nc+'\n\nPreparation\nPrepared on '+f.date+' by '+f.org+' based on a self-assessment.\n\nFeedback and contact\n'+f.contact+'\n\nEnforcement proceedings\nIf you are not satisfied with this response, you may initiate proceedings with the competent authority in your member state.';foot='\n\nNote: self-assessment draft, not a conformity certification or legal advice. The tool neither assumes nor attests conformity.';}
 return head+'\n\n'+body+foot;
}
function fields(){return {lang:G('sg-lang').value,org:G('sg-org').value||'[Organisation]',svc:G('sg-svc').value||'[URL]',status:G('sg-status').value,contact:G('sg-contact').value||'[contact]',date:G('sg-date').value||new Date().toISOString().slice(0,10),nonconf:G('sg-nonconf').value.split('\n').filter(Boolean).map(function(x){return '- '+x;}).join('\n')};}
function gen(){var f=fields();G('sg-out').value=tpl(f.lang,f);}
G('sg-gen').addEventListener('click',gen);
G('sg-lang').addEventListener('change',gen);G('sg-status').addEventListener('change',gen);
G('sg-copy').addEventListener('click',function(){var t=G('sg-out');try{navigator.clipboard?navigator.clipboard.writeText(t.value):(t.select(),document.execCommand('copy'));}catch(e){}});
G('sg-dl').addEventListener('click',function(){var b=new Blob([G('sg-out').value+'\n\n-- Generated with the Analogous Colors statement tool - https://www.analogouscolors.com/accessibility-statement/'],{type:'text/plain;charset=utf-8'});var u=URL.createObjectURL(b);var a=document.createElement('a');a.href=u;a.download='accessibility-statement-'+fields().lang+'.txt';a.click();URL.revokeObjectURL(u);});
if(!G('sg-date').value)G('sg-date').value=new Date().toISOString().slice(0,10);
})();
</script>
JS;

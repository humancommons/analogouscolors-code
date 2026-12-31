<?php
declare(strict_types=1);
/**
 * data 面 11 语轻量版（面建设批三·数据族收官）：h1/lead/下载表/尾注——长散文仅 en。
 * jp 依 M257 通则不入 build（壳层汉字），表留壳层清理后启用。
 */
function dsLang(string $lang): ?array
{
    return [
        'cn' => ['开放颜色数据集', '一个开放、机器可读的数据集：' , '下载 / 端点', '全部 {n} 个参考色，字段完整。', 'OKLab 近邻感知图（{rel} 条关系）。', '字段、许可与版本清单。', '按色系分组的 W3C DTCG 设计令牌。', '按色系端点：/data/hex/<family>.json，文件内 colors 以小写 hex 为键取单色；国旗端点：/data/flags/<iso2>.json。', '多数色彩参考只给你名字和 HEX。这里把感知近邻图、OKLCH 配色方案、WCAG 对比度和多语言色名打包在一处，schema 有据、许可开放。', '许可：CC BY 4.0（请署名）· 数据每日随构建再生。'],
        'tw' => ['開放顏色資料集', '一個開放、機器可讀的資料集：', '下載 / 端點', '全部 {n} 個參考色，欄位完整。', 'OKLab 近鄰感知圖（{rel} 條關係）。', '欄位、授權與版本清單。', '依色系分組的 W3C DTCG 設計權杖。', '依色系端點：/data/hex/<family>.json，檔案內 colors 以小寫 hex 為鍵取單色；國旗端點：/data/flags/<iso2>.json。', '多數色彩參考只給你名字和 HEX。這裡把感知近鄰圖、OKLCH 配色方案、WCAG 對比與多語色名打包在一處，schema 有據、授權開放。', '授權：CC BY 4.0（請署名）· 資料每日隨建置再生。'],
        'kr' => ['오픈 색 데이터셋', '기계 리더블 오픈 데이터셋: ', '다운로드 / 엔드포인트', '{n}개 기준 색 전체, 모든 필드 포함.', 'OKLab 근접 지각 그래프({rel}개 관계).', '필드·라이선스·버전 매니페스트.', '색 계열별 W3C DTCG 디자인 토큰.', '색 계열 엔드포인트: /data/hex/<family>.json(파일 내 colors의 소문자 hex 키로 단색 조회); 국기 엔드포인트: /data/flags/<iso2>.json.', '대부분의 색 참고 자료는 이름과 HEX만 제공합니다. 여기서는 지각 근접 그래프, OKLCH 하모니, WCAG 대비, 다국어 색 이름을 한곳에 담았습니다 — 스키마 문서화, 오픈 라이선스.', '라이선스: CC BY 4.0(출처 표기) · 데이터는 빌드와 함께 갱신됩니다.'],
        'de' => ['Offener Farbsatz', 'Ein offener, maschinenlesbarer Datensatz: ', 'Download / Endpoints', 'Alle {n} Referenzfarben, vollständige Felder.', 'OKLab-Nachbarschaftsgraph ({rel} Beziehungen).', 'Felder, Lizenz und Version im Manifest.', 'W3C-DTCG-Design-Tokens, nach Farbfamilie gruppiert.', 'Endpoint je Farbfamilie: /data/hex/<family>.json (einzelne Farbe über colors["<kleines-hex>"] in der Datei); Flaggen-Endpoint: /data/flags/<iso2>.json.', 'Die meisten Farbreferenzen nennen nur Name und HEX. Dieser Satz bündelt Wahrnehmungs-Graph, OKLCH-Harmonien, WCAG-Kontraste und mehrsprachige Farbnamen – dokumentiertes Schema, offene Lizenz.', 'Lizenz: CC BY 4.0 (Namensnennung erbeten) · Daten werden mit jedem Build erneuert.'],
        'es' => ['Conjunto de datos abierto de colores', 'Un conjunto de datos abierto y legible por máquinas: ', 'Descargas / endpoints', 'Los {n} colores de referencia, campos completos.', 'Grafo perceptivo de vecinos OKLab ({rel} relaciones).', 'Manifiesto con campos, licencia y versión.', 'Tokens de diseño W3C DTCG agrupados por familia.', 'Endpoint por familia: /data/hex/<family>.json; obtén un color con colors["<hex en minúsculas>"] dentro del archivo; endpoint de banderas: /data/flags/<iso2>.json.', 'La mayoría de referencias solo dan nombre y HEX. Aquí se agrupan el grafo vecinal perceptivo, esquemas OKLCH, contraste WCAG y nombres multilingües, con esquema documentado y licencia abierta.', 'Licencia: CC BY 4.0 (atribución) · Los datos se regeneran en cada build.'],
        'fr' => ['Jeu de données ouvert des couleurs', 'Un jeu de données ouvert et lisible par machine : ', 'Téléchargements / points d’accès', 'Les {n} couleurs de référence, champs complets.', 'Graphe perceptif de voisinage OKLab ({rel} relations).', 'Manifeste : champs, licence, version.', 'Jetons de conception W3C DTCG groupés par famille.', 'Point d’accès par famille : /data/hex/<family>.json — une couleur via colors["<hex en minuscules>"] dans le fichier ; drapeaux : /data/flags/<iso2>.json.', 'La plupart des références ne donnent qu’un nom et un HEX. Celui-ci réunit graphe perceptif, harmonies OKLCH, contrastes WCAG et noms multilingues — schéma documenté, licence ouverte.', 'Licence : CC BY 4.0 (attribution demandée) · Données régénérées à chaque build.'],
        'pt' => ['Conjunto de dados aberto de cores', 'Um conjunto de dados aberto e legível por máquina: ', 'Download / endpoints', 'Todas as {n} cores de referência, campos completos.', 'Grafo perceptivo de vizinhos OKLab ({rel} relações).', 'Manifesto com campos, licença e versão.', 'Tokens de design W3C DTCG agrupados por família.', 'Endpoint por família: /data/hex/<family>.json; obtenha uma cor por colors["<hex minúsculo>"] no arquivo; endpoint de bandeiras: /data/flags/<iso2>.json.', 'A maioria das referências dá só nome e HEX. Este pacote reúne grafo perceptivo, esquemas OKLCH, contraste WCAG e nomes multilíngues, com esquema documentado e licença aberta.', 'Licença: CC BY 4.0 (atribuição) · Dados regenerados a cada build.'],
        'it' => ['Set di dati aperto sui colori', 'Un set di dati aperto e leggibile dalle macchine: ', 'Download / endpoint', 'Tutti i {n} colori di riferimento, campi completi.', 'Grafo percettivo di vicinato OKLab ({rel} relazioni).', 'Manifesto con campi, licenza e versione.', 'Token di design W3C DTCG raggruppati per famiglia.', 'Endpoint per famiglia: /data/hex/<family>.json; singolo colore tramite colors["<hex minuscolo>"] nel file; endpoint bandiere: /data/flags/<iso2>.json.', 'La maggior parte dei riferimenti dà solo nome e HEX. Qui sono raccolti grafo percettivo, armonie OKLCH, contrasto WCAG e nomi multilingue, con schema documentato e licenza aperta.', 'Licenza: CC BY 4.0 (attribuzione) · Dati rigenerati a ogni build.'],
        'ru' => ['Открытый набор данных о цветах', 'Открытый, машиночитаемый набор: ', 'Загрузки / конечные точки', 'Все {n} эталонных цветов, полный набор полей.', 'Граф перцептивных соседей OKLab ({rel} связей).', 'Манифест: поля, лицензия, версия.', 'Токены W3C DTCG, сгруппированные по семействам.', 'Точка на семейство: /data/hex/<family>.json; отдельный цвет — по ключу colors["<строчный hex>"] внутри файла; по флагам: /data/flags/<iso2>.json.', 'Обычные справочники дают лишь имя и HEX. Здесь собраны перцептивный граф, гармонии OKLCH, контраст WCAG и многоязычные названия — с документированной схемой и открытой лицензией.', 'Лицензия: CC BY 4.0 (с указанием авторства) · Данные обновляются каждой сборкой.'],
        'id' => ['Set data warna terbuka', 'Set data terbuka yang terbaca mesin: ', 'Unduh / endpoint', 'Semua {n} warna acuan, field lengkap.', 'Graf bertetangga perseptif OKLab ({rel} relasi).', 'Manifest field, lisensi, dan versi.', 'Token desain W3C DTCG per kelompok warna.', 'Endpoint per kelompok warna: /data/hex/<family>.json; warna tunggal via colors["<hex huruf kecil>"] di dalam file; endpoint bendera: /data/flags/<iso2>.json.', 'Sebagian besar referensi hanya memberi nama dan HEX. Set ini menyatukan graf perseptif, skema harmoni OKLCH, kontras WCAG, dan nama warna multibahasa — skema terdokumentasi, lisensi terbuka.', 'Lisensi: CC BY 4.0 (dengan atribusi) · Data dibuat ulang tiap build.'],
    ][$lang] ?? null;
}

/** data 面语言版渲染（轻量：下载清单+一句缘起+许可；无 agents 长文） */
function renderDataLocal(string $lang, string $origin, int $n, int $relRows): string
{
    $t = dsLang($lang);
    if ($t === null) { return ''; }
    $fmt = fn(string $s) => str_replace(['{n}', '{rel}'], [(string) $n, (string) $relRows], $s);
    $url = $origin . '/' . $lang . '/data/';
    $hreflang = implode("\n", array_map(
        fn($lg) => '<link rel="alternate" hreflang="' . HTML_LANG[$lg] . '" href="'
                 . $origin . '/' . ($lg === 'en' ? '' : $lg . '/') . 'data/">',
        hubFaces('data/') // 丙案v2 ∩ G3 R3：jp 无 /jp/data/ 实物＝合法缺面，不声明
    )) . "\n" . '<link rel="alternate" hreflang="x-default" href="' . $origin . '/data/">';
    $lead = h($t[1]) . '<strong>OKLab</strong> · <strong>OKLCH</strong> · <strong>WCAG</strong> · 24';
    $body = '<h1>' . h($t[0]) . '</h1>' . "\n"
        . '<p class="lead">' . $lead . '</p>' . "\n"
        . '<h2>' . h($t[2]) . '</h2>' . "\n"
        . '<ul>' . "\n"
        . '<li><a href="' . '/data/colors.json"><code>colors.json</code></a> — ' . h($fmt($t[3])) . '</li>'
        . '<li><a href="' . '/data/colors.csv"><code>colors.csv</code></a> — CSV. ' // Q57-⑴：制式注记＝首行 `#` 署名注释、第 2 行才是列头（朴素解析器须 comment/skiprows，Excel 导入向导跳首行）
        . 'Format: line 1 is a <code>#</code> attribution comment, the column header is line 2 — read with pandas <code>comment</code>/<code>skiprows=1</code>, or skip row 1 in the Excel import wizard.</li>'
        . '<li><a href="' . '/data/relations.json"><code>relations.json</code></a> — ' . h($fmt($t[4])) . '</li>'
        . '<li><a href="' . '/data/manifest.json"><code>manifest.json</code></a> — ' . h($t[5]) . '</li>'
        . '<li><a href="' . '/data/tokens.dtcg.json"><code>tokens.dtcg.json</code></a> — ' . h($t[6]) . '</li>'
        . '<li>' . h($t[7]) . '</li>' . "\n"
        . '</ul>'
        . '<h2>' . h(['cn' => '为什么', 'tw' => '為什麼', 'kr' => '왜', 'de' => 'Warum', 'es' => 'Por qué', 'fr' => 'Pourquoi', 'pt' => 'Por quê', 'it' => 'Perché', 'ru' => 'Зачем', 'id' => 'Mengapa'][$lang] ?? 'Why') . '</h2>' . "\n"
        . '<p>' . h($t[8]) . '</p>' . "\n"
        . '<p style="font-size:.85rem">' . h($t[9]) . '</p>';
    return devShell($lang, $t[0] . ' — Analogous Colors', $t[1] . 'OKLab/OKLCH/WCAG.', $body, 'data/');
}

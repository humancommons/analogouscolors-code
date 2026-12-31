<?php
declare(strict_types=1);
/**
 * flags 色名表（hub 面文案 12 语＋国家名 xlat；表体＝数据零文案）
 * 国家名族：本族语惯用短名（ISO 风格中文/西里尔/谚文/片假名转写）。
 */
$HUB = [
    'en' => ['Flag Colors of the World', 'Every national flag’s colors, with the color names and honest sources behind them.', 'Country', 'Colors'],
    'cn' => ['世界国旗用色', '各国国旗的全部用色，附色名与如实标注的出处。', '国家', '用色'],
    'tw' => ['世界國旗用色', '各國國旗的全部用色，附色名與如實標示的出處。', '國家', '用色'],
    'jp' => ['世界の国旗の色', '世界各国の国旗に使われた色を、色名と出典付きで一覧に。', '国', '使用色'],
    'kr' => ['세계 국기의 색', '각국 국기에 쓰인 모든 색을 색 이름과 출처와 함께 정리했습니다.', '국가', '사용 색'],
    'de' => ['Flaggenfarben der Welt', 'Alle Farben der Nationalflaggen – mit Farbnamen und redlich belegten Quellen.', 'Land', 'Farben'],
    'es' => ['Colores de las banderas del mundo', 'Todos los colores de las banderas nacionales, con nombres y fuentes honestas.', 'País', 'Colores'],
    'fr' => ['Couleurs des drapeaux du monde', 'Toutes les couleurs des drapeaux nationaux, avec noms et sources honnêtes.', 'Pays', 'Couleurs'],
    'pt' => ['Cores das bandeiras do mundo', 'Todas as cores das bandeiras nacionais, com nomes e fontes honestas.', 'País', 'Cores'],
    'it' => ['Colori delle bandiere del mondo', 'Tutti i colori delle bandiere nazionali, con nomi e fonti oneste.', 'Paese', 'Colori'],
    'ru' => ['Цвета флагов мира', 'Все цвета национальных флагов — с названиями и честными источниками.', 'Страна', 'Цвета'],
    'id' => ['Warna bendera dunia', 'Semua warna bendera nasional, dengan nama warna dan sumber yang jujur.', 'Negara', 'Warna'],
];
// 国家名（ISO 简称惯用形；hub 表现有国名以 en 为准逐国替换）
$C = [
    'cn' => ['中国' => '中国', '美国' => '美国'],
];
function flagsXlat(): array
{
    $G = [
        'Algeria' => ['cn' => '阿尔及利亚', 'tw' => '阿爾及利亞', 'jp' => 'アルジェリア', 'kr' => '알제리', 'de' => 'Algerien', 'es' => 'Argelia', 'fr' => 'Algérie', 'pt' => 'Argélia', 'it' => 'Algeria', 'ru' => 'Алжир', 'id' => 'Aljazair'],
        'Argentina' => ['cn' => '阿根廷', 'tw' => '阿根廷', 'jp' => 'アルゼンチン', 'kr' => '아르헨티나', 'de' => 'Argentinien', 'es' => 'Argentina', 'fr' => 'Argentine', 'pt' => 'Argentina', 'it' => 'Argentina', 'ru' => 'Аргентина', 'id' => 'Argentina'],
        'Australia' => ['cn' => '澳大利亚', 'tw' => '澳洲', 'jp' => 'オーストラリア', 'kr' => '호주', 'de' => 'Australien', 'es' => 'Australia', 'fr' => 'Australie', 'pt' => 'Austrália', 'it' => 'Australia', 'ru' => 'Австралия', 'id' => 'Australia'],
        'Austria' => ['cn' => '奥地利', 'tw' => '奧地利', 'jp' => 'オーストリア', 'kr' => '오스트리아', 'de' => 'Österreich', 'es' => 'Austria', 'fr' => 'Autriche', 'pt' => 'Áustria', 'it' => 'Austria', 'ru' => 'Австрия', 'id' => 'Austria'],
        'Belgium' => ['cn' => '比利时', 'tw' => '比利時', 'jp' => 'ベルギー', 'kr' => '벨기에', 'de' => 'Belgien', 'es' => 'Bélgica', 'fr' => 'Belgique', 'pt' => 'Bélgica', 'it' => 'Belgio', 'ru' => 'Бельгия', 'id' => 'Belgia'],
        'Brazil' => ['cn' => '巴西', 'tw' => '巴西', 'jp' => 'ブラジル', 'kr' => '브라질', 'de' => 'Brasilien', 'es' => 'Brasil', 'fr' => 'Brésil', 'pt' => 'Brasil', 'it' => 'Brasile', 'ru' => 'Бразилия', 'id' => 'Brasil'],
        'Canada' => ['cn' => '加拿大', 'tw' => '加拿大', 'jp' => 'カナダ', 'kr' => '캐나다', 'de' => 'Kanada', 'es' => 'Canadá', 'fr' => 'Canada', 'pt' => 'Canadá', 'it' => 'Canada', 'ru' => 'Канада', 'id' => 'Kanada'],
        'Chile' => ['cn' => '智利', 'tw' => '智利', 'jp' => 'チリ', 'kr' => '칠레', 'de' => 'Chile', 'es' => 'Chile', 'fr' => 'Chili', 'pt' => 'Chile', 'it' => 'Cile', 'ru' => 'Чили', 'id' => 'Cili'],
        'China' => ['cn' => '中国', 'tw' => '中國', 'jp' => '中国', 'kr' => '중국', 'de' => 'China', 'es' => 'China', 'fr' => 'Chine', 'pt' => 'China', 'it' => 'Cina', 'ru' => 'Китай', 'id' => 'Tiongkok'],
        'Colombia' => ['cn' => '哥伦比亚', 'tw' => '哥倫比亞', 'jp' => 'コロンビア', 'kr' => '콜롬비아', 'de' => 'Kolumbien', 'es' => 'Colombia', 'fr' => 'Colombie', 'pt' => 'Colômbia', 'it' => 'Colombia', 'ru' => 'Колумбия', 'id' => 'Kolombia'],
        'Cuba' => ['cn' => '古巴', 'tw' => '古巴', 'jp' => 'キューバ', 'kr' => '쿠바', 'de' => 'Kuba', 'es' => 'Cuba', 'fr' => 'Cuba', 'pt' => 'Cuba', 'it' => 'Cuba', 'ru' => 'Куба', 'id' => 'Kuba'],
        'Czechia' => ['cn' => '捷克', 'tw' => '捷克', 'jp' => 'チェコ', 'kr' => '체코', 'de' => 'Tschechien', 'es' => 'Chequia', 'fr' => 'Tchéquie', 'pt' => 'Chéquia', 'it' => 'Cechia', 'ru' => 'Чехия', 'id' => 'Ceko'],
        'Denmark' => ['cn' => '丹麦', 'tw' => '丹麥', 'jp' => 'デンマーク', 'kr' => '덴마크', 'de' => 'Dänemark', 'es' => 'Dinamarca', 'fr' => 'Danemark', 'pt' => 'Dinamarca', 'it' => 'Danimarca', 'ru' => 'Дания', 'id' => 'Denmark'],
        'Egypt' => ['cn' => '埃及', 'tw' => '埃及', 'jp' => 'エジプト', 'kr' => '이집트', 'de' => 'Ägypten', 'es' => 'Egipto', 'fr' => 'Égypte', 'pt' => 'Egito', 'it' => 'Egitto', 'ru' => 'Египет', 'id' => 'Mesir'],
        'Ethiopia' => ['cn' => '埃塞俄比亚', 'tw' => '衣索比亞', 'jp' => 'エチオピア', 'kr' => '에티오피아', 'de' => 'Äthiopien', 'es' => 'Etiopía', 'fr' => 'Éthiopie', 'pt' => 'Etiópia', 'it' => 'Etiopia', 'ru' => 'Эфиопия', 'id' => 'Etiopia'],
        'Finland' => ['cn' => '芬兰', 'tw' => '芬蘭', 'jp' => 'フィンランド', 'kr' => '핀란드', 'de' => 'Finnland', 'es' => 'Finlandia', 'fr' => 'Finlande', 'pt' => 'Finlândia', 'it' => 'Finlandia', 'ru' => 'Финляндия', 'id' => 'Finlandia'],
        'France' => ['cn' => '法国', 'tw' => '法國', 'jp' => 'フランス', 'kr' => '프랑스', 'de' => 'Frankreich', 'es' => 'Francia', 'fr' => 'France', 'pt' => 'França', 'it' => 'Francia', 'ru' => 'Франция', 'id' => 'Prancis'],
        'Germany' => ['cn' => '德国', 'tw' => '德國', 'jp' => 'ドイツ', 'kr' => '독일', 'de' => 'Deutschland', 'es' => 'Alemania', 'fr' => 'Allemagne', 'pt' => 'Alemanha', 'it' => 'Germania', 'ru' => 'Германия', 'id' => 'Jerman'],
        'Greece' => ['cn' => '希腊', 'tw' => '希臘', 'jp' => 'ギリシャ', 'kr' => '그리스', 'de' => 'Griechenland', 'es' => 'Grecia', 'fr' => 'Grèce', 'pt' => 'Grécia', 'it' => 'Grecia', 'ru' => 'Греция', 'id' => 'Yunani'],
        'Hungary' => ['cn' => '匈牙利', 'tw' => '匈牙利', 'jp' => 'ハンガリー', 'kr' => '헝가리', 'de' => 'Ungarn', 'es' => 'Hungría', 'fr' => 'Hongrie', 'pt' => 'Hungria', 'it' => 'Ungheria', 'ru' => 'Венгрия', 'id' => 'Hongaria'],
        'Iceland' => ['cn' => '冰岛', 'tw' => '冰島', 'jp' => 'アイスランド', 'kr' => '아이슬란드', 'de' => 'Island', 'es' => 'Islandia', 'fr' => 'Islande', 'pt' => 'Islândia', 'it' => 'Islanda', 'ru' => 'Исландия', 'id' => 'Islandia'],
        'India' => ['cn' => '印度', 'tw' => '印度', 'jp' => 'インド', 'kr' => '인도', 'de' => 'Indien', 'es' => 'India', 'fr' => 'Inde', 'pt' => 'Índia', 'it' => 'India', 'ru' => 'Индия', 'id' => 'India'],
        'Indonesia' => ['cn' => '印度尼西亚', 'tw' => '印尼', 'jp' => 'インドネシア', 'kr' => '인도네시아', 'de' => 'Indonesien', 'es' => 'Indonesia', 'fr' => 'Indonésie', 'pt' => 'Indonésia', 'it' => 'Indonesia', 'ru' => 'Индонезия', 'id' => 'Indonesia'],
        'Iran' => ['cn' => '伊朗', 'tw' => '伊朗', 'jp' => 'イラン', 'kr' => '이란', 'de' => 'Iran', 'es' => 'Irán', 'fr' => 'Iran', 'pt' => 'Irã', 'it' => 'Iran', 'ru' => 'Иран', 'id' => 'Iran'],
        'Ireland' => ['cn' => '爱尔兰', 'tw' => '愛爾蘭', 'jp' => 'アイルランド', 'kr' => '아일랜드', 'de' => 'Irland', 'es' => 'Irlanda', 'fr' => 'Irlande', 'pt' => 'Irlanda', 'it' => 'Irlanda', 'ru' => 'Ирландия', 'id' => 'Irlandia'],
        'Israel' => ['cn' => '以色列', 'tw' => '以色列', 'jp' => 'イスラエル', 'kr' => '이스라엘', 'de' => 'Israel', 'es' => 'Israel', 'fr' => 'Israël', 'pt' => 'Israel', 'it' => 'Israele', 'ru' => 'Израиль', 'id' => 'Israel'],
        'Italy' => ['cn' => '意大利', 'tw' => '義大利', 'jp' => 'イタリア', 'kr' => '이탈리아', 'de' => 'Italien', 'es' => 'Italia', 'fr' => 'Italie', 'pt' => 'Itália', 'it' => 'Italia', 'ru' => 'Италия', 'id' => 'Italia'],
        'Japan' => ['cn' => '日本', 'tw' => '日本', 'jp' => '日本', 'kr' => '일본', 'de' => 'Japan', 'es' => 'Japón', 'fr' => 'Japon', 'pt' => 'Japão', 'it' => 'Giappone', 'ru' => 'Япония', 'id' => 'Jepang'],
        'Kenya' => ['cn' => '肯尼亚', 'tw' => '肯亞', 'jp' => 'ケニア', 'kr' => '케냐', 'de' => 'Kenia', 'es' => 'Kenia', 'fr' => 'Kenya', 'pt' => 'Quénia', 'it' => 'Kenya', 'ru' => 'Кения', 'id' => 'Kenya'],
        'Mexico' => ['cn' => '墨西哥', 'tw' => '墨西哥', 'jp' => 'メキシコ', 'kr' => '멕시코', 'de' => 'Mexiko', 'es' => 'México', 'fr' => 'Mexique', 'pt' => 'México', 'it' => 'Messico', 'ru' => 'Мексика', 'id' => 'Meksiko'],
        'Netherlands' => ['cn' => '荷兰', 'tw' => '荷蘭', 'jp' => 'オランダ', 'kr' => '네덜란드', 'de' => 'Niederlande', 'es' => 'Países Bajos', 'fr' => 'Pays-Bas', 'pt' => 'Países Baixos', 'it' => 'Paesi Bassi', 'ru' => 'Нидерланды', 'id' => 'Belanda'],
        'New Zealand' => ['cn' => '新西兰', 'tw' => '紐西蘭', 'jp' => 'ニュージーランド', 'kr' => '뉴질랜드', 'de' => 'Neuseeland', 'es' => 'Nueva Zelanda', 'fr' => 'Nouvelle-Zélande', 'pt' => 'Nova Zelândia', 'it' => 'Nuova Zelanda', 'ru' => 'Новая Зеландия', 'id' => 'Selandia Baru'],
        'Nigeria' => ['cn' => '尼日利亚', 'tw' => '奈及利亞', 'jp' => 'ナイジェリア', 'kr' => '나이지리아', 'de' => 'Nigeria', 'es' => 'Nigeria', 'fr' => 'Nigeria', 'pt' => 'Nigéria', 'it' => 'Nigeria', 'ru' => 'Нигерия', 'id' => 'Nigeria'],
        'Norway' => ['cn' => '挪威', 'tw' => '挪威', 'jp' => 'ノルウェー', 'kr' => '노르웨이', 'de' => 'Norwegen', 'es' => 'Noruega', 'fr' => 'Norvège', 'pt' => 'Noruega', 'it' => 'Norvegia', 'ru' => 'Норвегия', 'id' => 'Norwegia'],
        'Pakistan' => ['cn' => '巴基斯坦', 'tw' => '巴基斯坦', 'jp' => 'パキスタン', 'kr' => '파키스탄', 'de' => 'Pakistan', 'es' => 'Pakistán', 'fr' => 'Pakistan', 'pt' => 'Paquistão', 'it' => 'Pakistan', 'ru' => 'Пакистан', 'id' => 'Pakistan'],
        'Peru' => ['cn' => '秘鲁', 'tw' => '秘魯', 'jp' => 'ペルー', 'kr' => '페루', 'de' => 'Peru', 'es' => 'Perú', 'fr' => 'Pérou', 'pt' => 'Peru', 'it' => 'Perù', 'ru' => 'Перу', 'id' => 'Peru'],
        'Philippines' => ['cn' => '菲律宾', 'tw' => '菲律賓', 'jp' => 'フィリピン', 'kr' => '필리핀', 'de' => 'Philippinen', 'es' => 'Filipinas', 'fr' => 'Philippines', 'pt' => 'Filipinas', 'it' => 'Filippine', 'ru' => 'Филиппины', 'id' => 'Filipina'],
        'Poland' => ['cn' => '波兰', 'tw' => '波兰', 'jp' => 'ポーランド', 'kr' => '폴란드', 'de' => 'Polen', 'es' => 'Polonia', 'fr' => 'Pologne', 'pt' => 'Polônia', 'it' => 'Polonia', 'ru' => 'Польша', 'id' => 'Polandia'],
        'Portugal' => ['cn' => '葡萄牙', 'tw' => '葡萄牙', 'jp' => 'ポルトガル', 'kr' => '포르투갈', 'de' => 'Portugal', 'es' => 'Portugal', 'fr' => 'Portugal', 'pt' => 'Portugal', 'it' => 'Portogallo', 'ru' => 'Португалия', 'id' => 'Portugal'],
        'Romania' => ['cn' => '罗马尼亚', 'tw' => '羅馬尼亞', 'jp' => 'ルーマニア', 'kr' => '루마니아', 'de' => 'Rumänien', 'es' => 'Rumania', 'fr' => 'Roumanie', 'pt' => 'Roménia', 'it' => 'Romania', 'ru' => 'Румыния', 'id' => 'Romania'],
        'Russia' => ['cn' => '俄罗斯', 'tw' => '俄羅斯', 'jp' => 'ロシア', 'kr' => '러시아', 'de' => 'Russland', 'es' => 'Rusia', 'fr' => 'Russie', 'pt' => 'Rússia', 'it' => 'Russia', 'ru' => 'Россия', 'id' => 'Rusia'],
        'Saudi Arabia' => ['cn' => '沙特阿拉伯', 'tw' => '沙烏地阿拉伯', 'jp' => 'サウジアラビア', 'kr' => '사우디아라비아', 'de' => 'Saudi-Arabien', 'es' => 'Arabia Saudita', 'fr' => 'Arabie saoudite', 'pt' => 'Arábia Saudita', 'it' => 'Arabia Saudita', 'ru' => 'Саудовская Аравия', 'id' => 'Arab Saudi'],
        'South Africa' => ['cn' => '南非', 'tw' => '南非', 'jp' => '南アフリカ', 'kr' => '남아프리카공화국', 'de' => 'Südafrika', 'es' => 'Sudáfrica', 'fr' => 'Afrique du Sud', 'pt' => 'África do Sul', 'it' => 'Sudafrica', 'ru' => 'ЮАР', 'id' => 'Afrika Selatan'],
        'South Korea' => ['cn' => '韩国', 'tw' => '韓國', 'jp' => '韓国', 'kr' => '대한민국', 'de' => 'Südkorea', 'es' => 'Corea del Sur', 'fr' => 'Corée du Sud', 'pt' => 'Coreia do Sul', 'it' => 'Corea del Sud', 'ru' => 'Южная Корея', 'id' => 'Korea Selatan'],
        'Spain' => ['cn' => '西班牙', 'tw' => '西班牙', 'jp' => 'スペイン', 'kr' => '스페인', 'de' => 'Spanien', 'es' => 'España', 'fr' => 'Espagne', 'pt' => 'Espanha', 'it' => 'Spagna', 'ru' => 'Испания', 'id' => 'Spanyol'],
        'Sweden' => ['cn' => '瑞典', 'tw' => '瑞典', 'jp' => 'スウェーデン', 'kr' => '스웨덴', 'de' => 'Schweden', 'es' => 'Suecia', 'fr' => 'Suède', 'pt' => 'Suécia', 'it' => 'Svezia', 'ru' => 'Швеция', 'id' => 'Swedia'],
        'Switzerland' => ['cn' => '瑞士', 'tw' => '瑞士', 'jp' => 'スイス', 'kr' => '스위스', 'de' => 'Schweiz', 'es' => 'Suiza', 'fr' => 'Suisse', 'pt' => 'Suíça', 'it' => 'Svizzera', 'ru' => 'Швейцария', 'id' => 'Swiss'],
        'Thailand' => ['cn' => '泰国', 'tw' => '泰國', 'jp' => 'タイ', 'kr' => '태국', 'de' => 'Thailand', 'es' => 'Tailandia', 'fr' => 'Thaïlande', 'pt' => 'Tailândia', 'it' => 'Thailandia', 'ru' => 'Таиланд', 'id' => 'Thailand'],
        'Turkey' => ['cn' => '土耳其', 'tw' => '土耳其', 'jp' => 'トルコ', 'kr' => '튀르키예', 'de' => 'Türkiye', 'es' => 'Turquía', 'fr' => 'Turquie', 'pt' => 'Turquia', 'it' => 'Turchia', 'ru' => 'Турция', 'id' => 'Turki'],
        'Ukraine' => ['cn' => '乌克兰', 'tw' => '烏克蘭', 'jp' => 'ウクライナ', 'kr' => '우크라이나', 'de' => 'Ukraine', 'es' => 'Ucrania', 'fr' => 'Ukraine', 'pt' => 'Ucrânia', 'it' => 'Ucraina', 'ru' => 'Украина', 'id' => 'Ukraina'],
        'United Kingdom' => ['cn' => '英国', 'tw' => '英國', 'jp' => 'イギリス', 'kr' => '영국', 'de' => 'Vereinigtes Königreich', 'es' => 'Reino Unido', 'fr' => 'Royaume-Uni', 'pt' => 'Reino Unido', 'it' => 'Regno Unito', 'ru' => 'Великобритания', 'id' => 'Inggris'],
        'United States' => ['cn' => '美国', 'tw' => '美國', 'jp' => 'アメリカ合衆国', 'kr' => '미국', 'de' => 'Vereinigte Staaten', 'es' => 'Estados Unidos', 'fr' => 'États-Unis', 'pt' => 'Estados Unidos', 'it' => 'Stati Uniti', 'ru' => 'США', 'id' => 'Amerika Serikat'],
        'Vietnam' => ['cn' => '越南', 'tw' => '越南', 'jp' => 'ベトナム', 'kr' => '베트남', 'de' => 'Vietnam', 'es' => 'Vietnam', 'fr' => 'Viêt Nam', 'pt' => 'Vietnã', 'it' => 'Vietnam', 'ru' => 'Вьетнам', 'id' => 'Vietnam'],
    ];
    $G['Brazil']['kr'] = '브라질';
    return $G;
}

/**
 * 非 en 语 flags hub（parity 面建设·数据族）：h1/lead/国家卡（本族国名＋色条）/一句尾注。
 * 详情面仍为 en（hreflang 由 shell 深链统一）；尾链回本语首页，不做假翻译长文。
 */
function renderFlagsHubLocal(string $lang): string
{
    require_once __DIR__ . '/flags.php';
    $HUB = flagsHubCopy();
    $t = $HUB[$lang] ?? null;
    if ($t === null || $lang === 'en') { return ''; }
    $d = flagsData(); $flags = $d['flags'];
    $X = flagsXlat();
    $cards = '';
    foreach ($flags as $code => $f) {
        $nm = $X[$f['en']][$lang] ?? $f['en'];
        $stripes = '<span class="fx-strip">' . implode('', array_map(fn($c) => '<span style="background:' . h($c['hex']) . '"></span>', $f['primary'])) . '</span>';
        $cards .= '<a class="fx-card" href="' . h('/flags/#' . $code) . '"><strong>' . h($nm) . '</strong><br>' . $stripes
            . '<small style="font-family:ui-monospace,monospace;font-size:.78rem">' . implode(' ', array_map(fn($c) => $c['hex'], $f['primary'])) . '</small></a>' . "\n";
    }
    $body = "\n<style>.fx-strip{display:flex;height:26px;margin:6px 0;border-radius:6px;overflow:hidden}.fx-strip span{flex:1}"
        . ".fx-card{display:block;border:1px solid #e2e2e2;border-radius:10px;padding:12px;margin:0 0 10px;text-decoration:none;color:inherit}</style>\n"
        . '<h1>' . h($t[0]) . '</h1>' . "\n"
        . '<p class="lead">' . h($t[1]) . '</p>' . "\n"
        . '<div style="columns:2;column-gap:12px">' . $cards . "</div>\n"
        . '<p style="font-size:.85rem">' . h($t[3]) . ': ' . h((string) ($d['meta']['retrieved'] ?? '')) . '</p>';
    return devShell($lang, $t[0] . ' — Analogous Colors', $t[1], $body, 'flags/');
}

function flagsHubCopy(): array
{
    return [
        'cn' => ['世界国旗用色', '各国国旗的全部用色，附色名与如实标注的出处。', '', '数据抓取'],
        'tw' => ['世界國旗用色', '各國國旗的全部用色，附色名與如實標示的出處。', '', '資料抓取'],
        'jp' => ['世界の国旗の色', '世界各国の国旗に使われた色を、色名と出典付きで一覧に。', '', 'データ取得'],
        'kr' => ['세계 국기의 색', '각국 국기에 쓰인 모든 색을 색 이름과 출처와 함께 정리했습니다.', '', '데이터 수집'],
        'de' => ['Flaggenfarben der Welt', 'Alle Farben der Nationalflaggen – mit Farbnamen und redlich belegten Quellen.', '', 'Daten erhoben'],
        'es' => ['Colores de las banderas del mundo', 'Todos los colores de las banderas nacionales, con nombres y fuentes honestas.', '', 'Datos obtenidos'],
        'fr' => ['Couleurs des drapeaux du monde', 'Toutes les couleurs des drapeaux nationaux, avec noms et sources honnêtes.', '', 'Données recueillies'],
        'pt' => ['Cores das bandeiras do mundo', 'Todas as cores das bandeiras nacionais, com nomes e fontes honestas.', '', 'Dados obtidos'],
        'it' => ['Colori delle bandiere del mondo', 'Tutti i colori delle bandiere nazionali, con nomi e fonti oneste.', '', 'Dati raccolti'],
        'ru' => ['Цвета флагов мира', 'Все цвета национальных флагов — с названиями и честными источниками.', '', 'Данные получены'],
        'id' => ['Warna bendera dunia', 'Semua warna bendera nasional, dengan nama warna dan sumber yang jujur.', '', 'Data diambil'],
    ];
}

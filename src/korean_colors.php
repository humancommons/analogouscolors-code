<?php
declare(strict_types=1);
/**
 * M408② — 한국 전통색 真面：/kr/traditional-colors/
 * 制式（调研 #24 裁定落地）：自建骨架＝오방색·단청 안료 기반 근사치（본 사이트 제안）
 * ＋ 공공 상징색은 개별 인용（원값 불변·출처·열람일 명기, 공공누리 4유형 준수:
 * 整表転載なし, 1-4 件ずつ 인용）。KS A 0061 관용색이름 133 表は OCR 後追補予定（页内明言）。
 * 每行出处必填＝真面/假面分界（与 cn 742 三源佐证同制）。
 */

const KCOLOR_DATE = '2026-12-24';
const KCOLOR_SRC_SEOUL = 'seoul.go.kr 「서울의 상징-색」 (열람 2026-12-24)';

require_once __DIR__ . '/korean_colors_mmca.php'; // Q80-kr 主批：90 行自换（判#33 eligibility=自换，B 级注记内嵌）

/** 自建骨架＋MMCA 收编（同名以本表先行行为准，重复即弃） */
function krMerge(array $base): array
{
    $seen = [];
    foreach ($base as $r) { $seen[$r[0]] = true; }
    foreach (koreanColorsMmca() as $r) {
        if (isset($seen[$r[0]])) { continue; }
        $seen[$r[0]] = true;
        $base[] = $r;
    }
    return $base;
}

/** 自建骨架：正色5＋간색8＋단청 안료 17＋서울 상징 4＋왕실 6 = 40 */
function koreanColors(): array
{
    $apx = '오행·전통 안료 기준 근사치 (이 사이트 제안)';
    $dc  = '단청 안료 대표값 근사치 (이 사이트 제안)';
    $sq  = KCOLOR_SRC_SEOUL . ' — 원값 인용';
    return [
        // 오방정색 五方正色
        ['청', '靑', 'cheong', '#00579B', '오방정색 · 동(東) · 목(木) · 봄', $apx, '동쪽과新生의 색. 단청의 푸른 꽃문양 바탕.'],
        ['적', '赤', 'jeok', '#D22630', '오방정색 · 남(南) · 화(火) · 여름', $apx, '남쪽과 양의 색. 단청 적색과 벽사(辟邪)의 붉음.'],
        ['황', '黃', 'hwang', '#F0B323', '오방정색 · 중앙(中央) · 토(土) ', $apx, '오방의 중심. 땅과 임금의 황색.'],
        ['백', '白', 'baek', '#F5F3EC', '오방정색 · 서(西) · 금(金) · 가을', $apx, '서쪽과 순결. 한지와 연백(鉛白)의 흰빛.'],
        ['흑', '黑', 'heuk', '#151515', '오방정색 · 북(北) · 수(水) · 겨울', $apx, '북쪽과 지혜. 먹과 흑단장의 검은빛.'],
        // 오방간색 五方間色
        ['벽', '碧', 'byeok', '#0E7D72', '간색 · 청+황', $apx, '청과 황이 섞인 물빛. 청자의 벽색.'],
        ['자', '紫', 'ja', '#6F2DA8', '간색 · 적+청', $apx, '고귀의 섞임색. 관복 띠의 자주.'],
        ['초록', '綠', 'chorok', '#3E8E41', '간색 · 청생록', $apx, '소나무와 대나무의 녹. 단청 녹지(綠地)의 초록.'],
        ['주황', '橙', 'juhwang', '#E8762D', '간색 · 적+황', $apx, '柿빛의 따뜻함. 나전과 자수의 상색.'],
        ['다', '褐', 'da', '#7A4A2B', '간색 · 황+흑', $apx, '가죽과 흙의 갈색. 무명옷의 빛.'],
        ['연두', 'Soft Green', 'yeondu', '#A6C94A', '간색 · 청+황(담게)', $apx, '새순의 연두. 단청 초화문의 연한 녹.'],
        ['분홍', '紅白', 'punhong', '#F3B0BC', '간색 · 적+백', $apx, '붉음에 흰을 더한 분홍. 왕실 혼례색.'],
        ['하늘', '天靑', 'haneul', '#7FB3D5', '간색 · 청+백', $apx, '희석한 청. 하늘빛 관복과 백자 그림자.'],
        // 단청 안료 丹青
        ['단청홍', '丹靑紅', 'dancheong-hong', '#B5342C', '단청 안료 · 진사(硃砂)계', $dc, '진사(수은황화물) 기반 단청의 기본 적.'],
        ['유홍', '乳紅', 'yu-hong', '#D96A5B', '단청 안료 · 홍백(紅白)혼합', $dc, '적에 연백을 탄 유홍. 꽃술과 그늘.'],
        ['대황', '大黃', 'daehwang', '#C8971B', '단청 안료 · 황토/대황염료', $dc, '식물성 황. 단청 금线与 누른 문양.'],
        ['군청', '群靑', 'gun-cheong', '#1F4788', '단청 안료 · 감청(藍)계', $dc, '남감(藍)의 짙은 청. 구름문 배경.'],
        ['관청', '官靑', 'gwan-cheong', '#2E7C9B', '단청 안료 · 공청(石青)', $dc, '석청(炭酸銅鉱)의 밝은 청. 잎맥과 물결.'],
        ['석록', '石綠', 'seok-rok', '#2E8B6A', '단청 안료 · 공록(石綠)', $dc, '염기성 탄산구리의 녹색. 단청 녹의 원료.'],
        ['연백', '鉛白', 'yeon-baek', '#F2EFE6', '단청 안료 · 연백(白堝)', $dc, '연 산화백색. 단청 윤곽선과 흰 꽃.'],
        ['분백', '粉白', 'bun-baek', '#FAF7F0', '단청 안료 · 백토/패분', $dc, '조개껍질·백토의 분백. 바탕칠.'],
        ['먹', '墨', 'meok', '#1A1A1A', '단청 안료 · 송연묵', $dc, '솔 그을음 먹. 선 긋기와 문자도.'],
        ['자색', '紫草', 'ja-saek', '#7D5296', '단청 안료 · 자초(紫草)염료', $dc, '자초 뿌리 염료. 섞임문양의 보라.'],
        ['토황', '土黃', 'to-hwang', '#A87E38', '단청 안료 · 황토', $dc, '황토 안료. 벽체 바탕과 전(塼)빛.'],
        ['적갈', '赭色', 'jeok-gal', '#8E4A3C', '단청 안료 ·赭石(적석)', $dc, '철 함유 광물 적갈. 바위·나무 그늘.'],
        ['청록', '靑綠', 'cheong-rok', '#3E8989', '단청 안료 · 청록혼합', $dc, '청+녹 중간의 단청 상용색.'],
        ['상아', '象牙', 'sang-a', '#EADFC8', '단청 안료 · 상아색바탕', $dc, '바탕색 옅은 상아. 천장 곱안반 바탕.'],
        ['금박', '金箔', 'geum-bak', '#C9A227', '단청 안료 · 금박/니금', $dc, '금박의 자색. 연꽃술과 연판문 금 line.'],
        ['진분', '眞粉', 'jin-bun', '#D24C62', '단청 안료 · 연분홍안료', $dc, '연한 홍의 진분. 꽃잎 그라데이션.'],
        // 서울 상징색（원값 인용, 공공누리 4유형 준수로 개별 인용·무변경）
        ['블룸레드', 'Seoul 2027', 'bloom-red', '#EF3340', '서울시 공식 상징 · 2027 서울색', $sq, '2027 서울색. sRGB 239·51·64 원값.'],
        ['서울화이트', 'Seoul White', 'seoul-white', '#F3F4F5', '서울시 공식 상징 · 2027 보조색', $sq, '2027 보조색. sRGB 243·244·245 원값.'],
        ['모닝옐로우', 'Morning Yellow', 'morning-yellow', '#FE9C00', '서울시 공식 상징 · 2026 서울색', $sq, '2026 서울색. sRGB 254·156·0 원값.'],
        ['그린오로라', 'Green Aurora', 'green-aurora', '#00B493', '서울시 공식 상징 · 2025 서울색', $sq, '2025 서울색. sRGB 0·180·147 원값.'],
        ['스카이코랄', 'Skycoral', 'skycoral', '#F8496C', '서울시 공식 상징 · 2024 서울색', $sq, '2024 서울색. sRGB 248·73·108 원값.'],
        // 왕실·복식 常用
        ['곤룡황', '袞龍黃', 'gonryong-hwang', '#E3B23C', '왕실 · 곤룡포', $apx, '임금 곤룡포의 옅은 금황.'],
        ['원삼홍', '圓衫紅', 'wonsam-hong', '#C33D52', '왕실 · 원삼', $apx, '왕비 원삼의 붉음.'],
        ['사직록', '朝服綠', 'sajik-rok', '#11655A', '왕실 · 관복 녹', $apx, '품계 녹색 관복.'],
        ['백자청', '白地靑', 'baekja-cheong', '#2A5CAA', '공예 · 청화백자', $apx, '코발트 안료 청화의 청.'],
        ['청자벽', '青磁碧', 'cheongja-byeok', '#6BA79A', '공예 · 고려청자', $apx, '비색(翡色)의 하늘빛 녹.'],
        ['한지', '韓紙', 'hanji', '#EFE9DC', '재료 · 닥한지', $apx, '닥 섬유 원색의 회백.'],
        ['칠흑', '黑漆', 'chil-heuk', '#211E1C', '공예 · 옻칠', $apx, '옻칠의 깊은 검정. 칠기(漆器)의 바탕.'],
    ];
}

function renderKoreanColors(): string
{
    $rows = krMerge(koreanColors());
    if ($rows === []) { return ''; }
    $n = count($rows);
    $title = '한국 전통색 ' . $n . ' — 오방색·단청·상징색 (한글·한자·로마자·HEX·출처) — Analogous Colors'; // C-15 A5：品牌尾同律
    $desc = '오방정색과 간색, 단청 안료, 서울시 공식 상징색, 왕실·공예 상용색을 근사치와 인용값으로 구분해 정리한 한국색 대장. 각 행에 체계 근거와 출처를 표기합니다.';
    $url = '/kr/traditional-colors/';

    $body = "\n<style>\n"
        . '.kc-note{background:#f6f8fb;border:1px solid #e2e8f0;border-radius:12px;padding:12px 14px;font-size:.88rem;margin:14px 0}'
        . '.kc-tbl{width:100%;border-collapse:collapse;font-size:.86rem}'
        . '.kc-tbl th{text-align:left;font-weight:600;color:#334155;border-bottom:1.5px solid #cbd5e1;padding:6px 8px}'
        . '.kc-tbl td{border-bottom:1px solid #eef1f5;padding:6px 8px;vertical-align:middle}'
        . '.kc-sw{display:inline-block;width:34px;height:22px;border-radius:5px;border:1px solid #0002}'
        . '.kc-hex{font-family:ui-monospace,Menlo,Consolas,monospace}'
        . '.kc-src{color:#64748b;font-size:.78rem}'
        . "</style>\n<main id=\"main\" class=\"wrap\">\n<h1>" . h($title) . "</h1>\n"
        . '<p class="lead">한국전통색의 뼈대는 <strong>오방색(五方色)</strong> — 청·적·황·백·흑의 다섯 방위색과 그 섞임색(간색) — 이며, 단청·불화·왕실 복식·백자에서 각 체계의 대표값이 살아 남았습니다. '
        . '이 대장은 <strong>' . $n . ' 행</strong>으로, 두 가지 성격을 명시적으로 구분합니다: 전통 체계색은 <em>근사치(본 사이트 제안)</em>, 공공 상징색은 <em>공식 발표 원값 인용</em>입니다.</p>'
        . '<p class="kc-note">출처와 라이선스: 오방색·단청 행은 오행 체계와 전통 안료(진사·청·공록·연백·자초 등) 문헌을 근거로 본 사이트가 제안한 근사값이며, 어느 표준 기관의 공식 표도 아닙니다. '
        . '서울시 행은 서울특별시 공식 페이지(' . h(KCOLOR_SRC_SEOUL) . ')의 공표값을 <strong>변경 없이 개별 인용</strong>한 것입니다(해당 공표물은 공공누리 4유형 — 본 페이지는 전체 표 전환재가 아닌 소수 행 출처표시 인용입니다). '
        . 'KS A 0061 관용색이름 133 표준대표표는 자료화 후 별도 행으로 보강할 예정입니다.</p>' . "\n";

    $gTitle = ['오방정색' => '오방정색 (五方正色)', '간색' => '오방간색 (五方間色)', '단청' => '단청 안료 (丹青顏料)', '서울시' => '서울시 공식 상징색 (원값 인용)', '왕실' => '왕실·복식 (근사치)', '공예' => '공예 (근사치)', '재료' => '재료 (근사치)'];
    $curG = ''; $open = false;
    foreach ($rows as $r) {
        [$nm, $han, $rr, $hex, $grp, $src, $note] = $r;
        $gkey = mb_substr($grp, 0, 3);
        if ($gkey !== $curG) {
            if ($open) { $body .= '</tbody></table>' . "\n"; }
            $curG = $gkey; $open = true;
            $body .= '<h2>' . h($gTitle[$gkey] ?? $gkey) . '</h2>'
                . '<table class="kc-tbl"><thead><tr><th>색</th><th>한글</th><th>한자·영역</th><th>로마자</th><th>HEX</th><th>체계</th><th>근거·비고</th></tr></thead><tbody>' . "\n";
        }
        $body .= '<tr><td><span class="kc-sw" style="background:' . h($hex) . '"></span></td>'
            . '<td><b>' . h($nm) . '</b></td><td>' . h($han) . '</td>'
            . '<td class="kc-hex">' . h($rr) . '</td>'
            . '<td class="kc-hex">' . h($hex) . ' <button type="button" class="btn btn-ghost" data-copy="' . h($hex) . '" title="HEX 복사">⧉</button></td>'
            . '<td class="kc-src">' . h($grp) . '</td>'
            . '<td><span class="kc-src">' . h($src) . '</span><br>' . h($note) . '</td></tr>' . "\n";
    }
    if ($open) { $body .= '</tbody></table>' . "\n"; }

    $body .= '<h2>값 만드는 법과 권리 표시</h2>'
        . '<p>전통 체계 행의 HEX는 안료·문헌 기술(예: 진사=황화수은, 석록=염기성 탄산구리)에서 현대 sRGB로 옮긴 <strong>제안 근사치</strong>로, ‘拟值’임을 밝힙니다 — 고대 표준값이 아닙니다. '
        . '서울시 행은 공표 원값 그대로이며(무변경), 비교·검증은 이 사이트의 <a href="/kr/contrast/">명암비 검사</a>와 <a href="/kr/color-converter/">색 변환</a>으로 할 수 있습니다.</p>'
        . '<p>관련：<a href="/kr/chinese-traditional-colors/">중국 전통색 대장(한국어판)</a> · <a href="/kr/colors/">색 전체표</a> · <a href="/kr/color-meanings/">색의 의미</a></p>';

    $ld = json_encode([
        '@context' => 'https://schema.org', '@type' => 'CollectionPage',
        'name' => $title, 'url' => SITE_ORIGIN . $url, 'description' => $desc, 'dateModified' => KCOLOR_DATE,
        'citation' => KCOLOR_SRC_SEOUL,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $href = '<link rel="alternate" hreflang="ko" href="' . h(SITE_ORIGIN . $url) . '">';
    $o = htmlHead('kr', $title, $desc, $url, $href, '<script type="application/ld+json">' . $ld . '</script>');
    $o .= '<body data-slug="kcolor-kr">' . "\n" . siteHeader('kr', '') . $body
        . '</body>' . "\n" . siteFooter('kr') . "\n</html>\n";
    return $o;
}

<?php
declare(strict_types=1);
/**
 * ── tracker.php ＝ 全站唯一第三方出口件（总管设计批 12-23·老板令"归拢单文件一键开关"）──
 * 管两类外部注入，其余文件零第三方出口（render 侧只留 trackerEmbed() 一个调用点）：
 *   [ads] Google AdSense auto embed —— R1b 语义搬入：off|manual|auto 默认 auto；
 *         client 单源＝仓根 ads.txt 活行（无活行不注＝防挂错号）。
 *   [ga]  GA4 gtag —— G-MEASUREMENT id 参数化（占位空＝不注，防残件）；id 真值候老板
 *         （在册参照：dict 现役 G-8W5B41JNFW 制式样板＋color 老站现网 G-7N2BR7QV6Z——
 *          采信与否候老板，本件不擅自带号）。
 * 开关组（env 覆写口常驻）：COLOR_TRACK_ADS / COLOR_TRACK_GA / COLOR_TRACK_GAID。
 * 豁免制沿用条款面：privacy / accessibility-statement 两页零注入（trackerEmbed 内守）。
 * GA 上线批随行账：privacy "Analytics=CF Web Analytics" 段需同步 GA 披露（现占位期表述照真）。
 */

// —— TRACKER 开关组 ——
$TRK_ADS = getenv('COLOR_TRACK_ADS'); // auto|manual|off；默认 auto
define('TRACKER_ADS', is_string($TRK_ADS) && $TRK_ADS !== '' ? $TRK_ADS : 'auto');
$TRK_GA = getenv('COLOR_TRACK_GA');   // on|off；默认 on（无真 id 时自然不注）
define('TRACKER_GA', is_string($TRK_GA) && $TRK_GA !== '' ? $TRK_GA : 'on');
$TRK_GAID = getenv('COLOR_TRACK_GAID');
define('TRACKER_GAID', is_string($TRK_GAID) ? trim($TRK_GAID) : 'G-7N2BR7QV6Z'); // 总管更正令 12-23：id 归案（380050b 摘除面＋M247 注记＋24 语原文三重实证）；env 覆写口常驻

/** 唯一调用点（render.php htmlHead）：条款页豁免＋两出口按开关拼装。 */
function trackerEmbed(string $canonical): string
{
    if (preg_match('~/(privacy|accessibility-statement)/?$~i', $canonical)) { return ''; }
    $out = '';
    if (TRACKER_ADS === 'auto') {
        $pub = trackerAdsClient();
        if ($pub !== null) {
            $out .= '<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-' . h($pub) . '" crossorigin="anonymous"></script>' . "\n";
        }
    }
    if (TRACKER_GA === 'on' && preg_match('~^G-[A-Z0-9]{6,}$~', TRACKER_GAID)) {
        $id = TRACKER_GAID;
        $out .= '<script async src="https://www.googletagmanager.com/gtag/js?id=' . h($id) . '"></script>' . "\n"
              . "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','" . h($id) . "');"
              // 358 埋点包（总管 12-23 加急令①）：动作事件单点助手——参数只带粗粒度枚举，零用户内容
              . "window.qwTrack=function(n,p){try{gtag('event',n,p||{});}catch(e){}};"
              // ②回访口径：GA4 内建 first_visit 之上加 ITP 韧性映射 visit_flag（localStorage 首见戳，跨会话按天去重）
              . "try{var K='qp_visit_v1',fs=+localStorage.getItem(K)||0,now=Date.now();"
              . "if(!fs){localStorage.setItem(K,String(now));window.qwTrack('visit_flag',{t:'new'});}"
              . "else{var d=Math.floor((now-fs)/864e5);if(d>0){var S='qp_seen_'+d;if(!sessionStorage.getItem(S)){sessionStorage.setItem(S,'1');window.qwTrack('visit_flag',{t:'return',d:d});}}}"
              . "}catch(e){}"
              . "</script>\n";
    }
    return $out;
}

/** ads.txt 活行 pub（单源；从 ads.php 旧位迁入本件＝第三方面知识集中）。 */
function trackerAdsClient(): ?string
{
    $f = dirname(__DIR__) . '/ads.txt';
    if (!is_file($f)) { return null; }
    foreach (file($f, FILE_IGNORE_NEW_LINES) as $ln) {
        $t = trim($ln);
        if ($t === '' || $t[0] === '#') { continue; }
        if (preg_match('~pub-(\d{6,})~', $t, $m)) { return $m[1]; }
    }
    return null;
}

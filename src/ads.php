<?php
declare(strict_types=1);
/**
 * AdSlot —— 统一广告组件（建期就接管 AdSense 布局，避免满屏自动广告伤体验/触发无效流量）。
 * 原则：手动 ad unit 优先、固定预留高度防 CLS、懒加载、真人门控(htmlHead 已做)、远离工具控件、
 * 关页面级自动广告(pauseAdRequests=1)。AD_SLOTS 未配 slot id -> adSlot() 不产出（无广告=最安全）。
 * 依赖：在入口(render.php 之后)require_once 本文件即可；调用时 ADS_CLIENT/h() 已在 render 层定义。
 */
// 总管设计批 12-23：第三方出口（auto-ads/GA4）已迁 tracker.php 单件；本文件只留 manual 手位管线。
// AD_MODE 保留为 TRACKER_ADS 的兼容别名（env 口统一走 COLOR_TRACK_ADS；旧 COLOR_AD_MODE 退役）。
require_once __DIR__ . '/tracker.php';
define('AD_MODE', TRACKER_ADS);
// placement => AdSense 手动 ad unit 的 slot id；留空则该位不投放（安全默认）
const AD_SLOTS   = [
    // 'in-content' => '0000000000',
    // 'after-tool' => '1111111111',
    // 'footer'     => '2222222222',
];
// 各位预留最小高度(px)，防 CLS（Google 体验/排名）
const AD_RESERVE = ['in-content' => 280, 'after-tool' => 120, 'footer' => 250, 'sidebar' => 600];

function adSlot(string $placement = 'in-content'): string
{
    if (AD_MODE !== 'manual') { return ''; }
    $id = AD_SLOTS[$placement] ?? '';
    if ($id === '') { return ''; }              // 未配置 -> 不产出（无空灰框、无遮罩）
    $h  = AD_RESERVE[$placement] ?? 90;
    // 语义/无障碍：标注为补充内容、广告，保持读屏顺序、不抢键盘焦点（广告 iframe 自带焦点隔离）
    return '<div class="ad-slot ad-slot--' . h($placement) . '" role="complementary" aria-label="Advertisement" style="min-height:' . (int) $h . 'px">'
        . '<ins class="adsbygoogle" data-ad-lazy style="display:block;min-height:' . (int) $h . 'px" data-ad-client="' . h(ADS_CLIENT) . '" data-ad-slot="' . h($id) . '" data-ad-format="auto" data-full-width-responsive="true"></ins>'
        . '</div>';
}

/** 页面底部输出一次：懒加载 + 关闭页面级自动广告 */
function adLazyScript(): string
{
    if (AD_MODE !== 'manual') { return ''; }
    return '<script>(function(){window.adsbygoogle=window.adsbygoogle||[];' // 注意：自动广告格式(vignette/anchor/mobile-native)请在 AdSense 后台统一关闭；此处只负责手动单元的懒加载，不用 pauseAdRequests(会连手动一起停)
        . 'function push(el){try{if(el.getAttribute("data-adpushed"))return;el.setAttribute("data-adpushed","1");(adsbygoogle=window.adsbygoogle||[]).push({});}catch(e){}}'
        . 'function run(){var a=document.querySelectorAll("ins.adsbygoogle[data-ad-lazy]");if(!a.length)return;'
        . 'if(!("IntersectionObserver" in window)){Array.prototype.forEach.call(a,push);return;}'
        . 'var io=new IntersectionObserver(function(es){es.forEach(function(en){if(en.isIntersecting){push(en.target);io.unobserve(en.target);}});},{});'
        . 'Array.prototype.forEach.call(a,function(el){io.observe(el);});}'
        . 'var d=document;(d.readyState==="loading")?d.addEventListener("DOMContentLoaded",run):run();})();</script>' . "\n";
}


<?php
// 段二挂载件：hero-lab 图片取色 slot + 脚本（render.php 经 include 注入）
// 返回 drop-zone HTML＋script 引用（exportkit/dominant 全站 assets）
function imgpickMount(string $lang): string
{
    $hint = T($lang, 'home_imgpick_hint');
    if ($hint === 'home_imgpick_hint') { $hint = 'Drop an image or pick a file — dominant colors, computed on your device. Nothing is uploaded.'; }
    $btn = T($lang, 'home_imgpick_btn');
    if ($btn === 'home_imgpick_btn') { $btn = 'Choose image'; }
    $o = '<div class="imgpick" id="imgpick">'
        . '<label class="imgpick-drop" for="imgpick-file"><span>' . h($hint) . '</span>'
        . '<input type="file" id="imgpick-file" accept="image/*" style="display:none"><span class="btn ip-btn">' . h($btn) . '</span></label>'
        . '<div class="imgpick-out" id="imgpick-out" aria-live="polite"></div>'
        . '</div>'
        . '<script src="/assets/dominant.js?v=' . ASSET_VERSION . '"></script>'
        . '<script src="/assets/exportkit.js?v=' . ASSET_VERSION . '"></script>'
        . "<script>(function(){var f=document.getElementById('imgpick-file'),out=document.getElementById('imgpick-out');if(!f||!out||!window.acDominant)return;"
        . "function go(file){var u=URL.createObjectURL(file),im=new Image();im.onload=function(){var cols=acDominant(im);URL.revokeObjectURL(u);if(!cols)return;window.IMG_COLS=cols;"
        . "out.innerHTML='<div class=\"ip-bar\">'+cols.map(function(c){return '<span class=\"ip-sw\" style=\"background:'+c+'\" title=\"'+c+'\"></span>'}).join('')+'</div><div class=\"ip-exp\" id=\"ip-exp\"></div>';"
        . "var hb=document.getElementById('lab-hex');var hbar=document.getElementById('lab-bar');if(hb&&hbar){hb.value=cols[2]||cols[0];try{hb.dispatchEvent(new Event('input'));}catch(e){}}"
        . "if(window.acExportKit)acExportKit(document.getElementById('ip-exp'),cols,'image');};im.src=u;}"
        . "f.addEventListener('change',function(){if(f.files&&f.files[0])go(f.files[0]);});"
        . "var dz=document.getElementById('imgpick');dz.addEventListener('dragover',function(e){e.preventDefault();dz.classList.add('ip-over');});"
        . "dz.addEventListener('dragleave',function(){dz.classList.remove('ip-over');});"
        . "dz.addEventListener('drop',function(e){e.preventDefault();dz.classList.remove('ip-over');var fl=e.dataTransfer&&e.dataTransfer.files;if(fl&&fl[0])go(fl[0]);});})();</script>";
    return $o;
}

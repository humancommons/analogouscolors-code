<?php
/**
 * 极简 Markdown 解析，只用于 content/ 下人工写的定制正文。
 * 支持：## 标题 / ### 小标题、段落、- 列表、> 提示、1. 有序列表、
 *       **粗体**、`行内代码`、``` 代码块、--- 分隔线、[文字](链接)
 * 不支持任意 HTML：人工正文先转义，再只放行本解析器生成的标签。
 */

function mdInline(string $s): string
{
    $s = htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    $s = preg_replace('/`([^`]+)`/', '<code>$1</code>', $s);
    $s = preg_replace('/\*\*([^*]+)\*\*/', '<strong>$1</strong>', $s);
    $s = preg_replace('/\[([^\]]+)\]\(([^)]+)\)/', '<a href="$2">$1</a>', $s);
    return $s;
}

function markdownToHtml(string $md): string
{
    $lines = preg_split('/\r\n|\r|\n/', $md);
    $out = [];
    $para = [];
    $list = null;       // 'ul' | 'ol' | null
    $code = false;
    $codeBuf = [];

    $flushPara = static function () use (&$para, &$out): void {
        if ($para) {
            $out[] = '<p>' . mdInline(implode(' ', $para)) . '</p>';
            $para = [];
        }
    };
    $flushList = static function () use (&$list, &$out): void {
        if ($list) {
            $out[] = "</$list>";
            $list = null;
        }
    };

    foreach ($lines as $line) {
        $t = rtrim($line);

        if (preg_match('/^```/', $t)) {
            $flushPara(); $flushList();
            if ($code) {
                $out[] = '<pre><code>' . htmlspecialchars(implode("\n", $codeBuf), ENT_QUOTES, 'UTF-8') . '</code></pre>';
                $codeBuf = []; $code = false;
            } else {
                $code = true;
            }
            continue;
        }
        if ($code) { $codeBuf[] = $line; continue; }

        if (trim($t) === '') { $flushPara(); $flushList(); continue; }
        if (preg_match('/^---+$/', trim($t))) { $flushPara(); $flushList(); $out[] = '<hr>'; continue; }

        if (preg_match('/^###\s+(.+)$/', $t, $m)) {
            $flushPara(); $flushList(); $out[] = '<h3>' . mdInline($m[1]) . '</h3>'; continue;
        }
        if (preg_match('/^##\s+(.+)$/', $t, $m)) {
            $flushPara(); $flushList(); $out[] = '<h2>' . mdInline($m[1]) . '</h2>'; continue;
        }
        if (preg_match('/^>\s*(.+)$/', $t, $m)) {
            $flushPara(); $flushList(); $out[] = '<aside class="tip">' . mdInline($m[1]) . '</aside>'; continue;
        }
        if (preg_match('/^[-*]\s+(.+)$/', $t, $m)) {
            $flushPara();
            if ($list !== 'ul') { $flushList(); $list = 'ul'; $out[] = '<ul>'; }
            $out[] = '<li>' . mdInline($m[1]) . '</li>';
            continue;
        }
        if (preg_match('/^\d+\.\s+(.+)$/', $t, $m)) {
            $flushPara();
            if ($list !== 'ol') { $flushList(); $list = 'ol'; $out[] = '<ol>'; }
            $out[] = '<li>' . mdInline($m[1]) . '</li>';
            continue;
        }

        $flushList();
        $para[] = trim($t);
    }
    $flushPara(); $flushList();
    if ($code && $codeBuf) {
        $out[] = '<pre><code>' . htmlspecialchars(implode("\n", $codeBuf), ENT_QUOTES, 'UTF-8') . '</code></pre>';
    }
    return implode("\n", $out);
}

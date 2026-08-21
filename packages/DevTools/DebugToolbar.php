<?php

namespace Synic\Packages\DevTools;

/** Small development toolbar that can be injected before </body>. */
final class DebugToolbar
{
    public static function render(array $data=[]):string{$defaults=['php'=>PHP_VERSION,'memory'=>round(memory_get_peak_usage(true)/1048576,2).' MB','time'=>round((microtime(true)-($_SERVER['REQUEST_TIME_FLOAT']??microtime(true)))*1000,2).' ms','route'=>request()->path()];$items='';foreach(array_merge($defaults,$data) as $k=>$v)$items.='<span><strong>'.htmlspecialchars((string)$k).':</strong> '.htmlspecialchars((string)$v).'</span>';return '<div style="position:fixed;bottom:0;left:0;right:0;z-index:99999;background:#111;color:#eee;padding:8px 12px;font:12px system-ui;display:flex;gap:18px;flex-wrap:wrap">'.$items.'</div>';}
}

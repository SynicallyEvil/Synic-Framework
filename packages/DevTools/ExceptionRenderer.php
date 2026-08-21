<?php

namespace Synic\Packages\DevTools;

use Throwable;

/** Development-only exception page; never includes environment secrets. */
final class ExceptionRenderer
{
    public static function render(Throwable $e):string{$trace=htmlspecialchars($e->getTraceAsString(),ENT_QUOTES,'UTF-8');$message=htmlspecialchars($e->getMessage(),ENT_QUOTES,'UTF-8');$file=htmlspecialchars($e->getFile(),ENT_QUOTES,'UTF-8');return '<main style="font:14px system-ui;max-width:1100px;margin:40px auto"><h1>'.get_class($e).'</h1><p>'.$message.'</p><p><code>'.$file.':'.$e->getLine().'</code></p><pre style="white-space:pre-wrap">'.$trace.'</pre></main>';}
}

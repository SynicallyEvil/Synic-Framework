<?php

namespace Synic\Packages\Observability;

/** JSON-lines logger suitable for local files and log forwarders. */
final class StructuredLogger
{
    public function __construct(private string $file) {}
    public function log(string $level,string $message,array $context=[]):void{$row=['timestamp'=>gmdate(DATE_ATOM),'level'=>strtoupper($level),'message'=>$message,'context'=>$context];$dir=dirname($this->file);if(!is_dir($dir))mkdir($dir,0775,true);file_put_contents($this->file,json_encode($row,JSON_UNESCAPED_SLASHES).PHP_EOL,FILE_APPEND|LOCK_EX);}
    public function info(string $message,array $context=[]):void{$this->log('info',$message,$context);} public function error(string $message,array $context=[]):void{$this->log('error',$message,$context);}
}

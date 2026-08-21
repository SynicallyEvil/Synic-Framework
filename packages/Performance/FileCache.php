<?php

namespace Synic\Packages\Performance;

/** Simple atomic file cache used for config/route metadata and small apps. */
final class FileCache
{
    public function __construct(private string $directory){if(!is_dir($directory))mkdir($directory,0775,true);}
    private function file(string $key):string{return rtrim($this->directory,'/\\').'/'.hash('sha256',$key).'.cache';}
    public function put(string $key,mixed $value,int $ttl=3600):void{$payload=['expires'=>$ttl>0?time()+$ttl:0,'value'=>$value];file_put_contents($this->file($key),serialize($payload),LOCK_EX);}
    public function get(string $key,mixed $default=null):mixed{$file=$this->file($key);if(!is_file($file))return $default;$payload=@unserialize((string)file_get_contents($file));if(!is_array($payload)||(($payload['expires']??0)>0&&$payload['expires']<time())){@unlink($file);return $default;}return $payload['value']??$default;}
    public function forget(string $key):void{@unlink($this->file($key));}
    public function clear():void{foreach(glob(rtrim($this->directory,'/\\').'/*.cache')?:[] as $file)@unlink($file);}
}

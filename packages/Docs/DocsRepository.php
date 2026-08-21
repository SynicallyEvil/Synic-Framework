<?php
namespace Synic\Packages\Docs;
/** Safe documentation browser over the project's docs directory. */
final class DocsRepository { public function __construct(private string $path){} public function pages():array{$out=[];foreach(glob(rtrim($this->path,'/\\').'/*.md')?:[] as $f)$out[basename($f,'.md')]=basename($f);ksort($out);return $out;} public function read(string $name):?string{$safe=preg_replace('/[^A-Za-z0-9_-]/','',$name);$file=rtrim($this->path,'/\\').'/'.$safe.'.md';return is_file($file)?(string)file_get_contents($file):null;} }

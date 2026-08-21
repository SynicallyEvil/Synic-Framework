<?php
namespace Synic\Packages\Testing;
/** In-memory storage fake useful for upload/application tests. */
final class FakeStorage { private array $files=[]; public function put(string $path,string $contents):void{$this->files[$path]=$contents;} public function get(string $path):?string{return $this->files[$path]??null;} public function exists(string $path):bool{return array_key_exists($path,$this->files);} public function all():array{return $this->files;} }

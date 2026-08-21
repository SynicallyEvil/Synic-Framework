<?php
namespace Synic\Packages\Packages;
/** Describes a Synic extension and its runtime requirements. */
final class PackageManifest {public function __construct(public string $name,public string $version='dev',public array $requires=[],public array $providers=[]){} public function check():array{$r=[];foreach($this->requires as $ext){$r[$ext]=str_starts_with($ext,'ext-')?extension_loaded(substr($ext,4)):true;}return $r;} }

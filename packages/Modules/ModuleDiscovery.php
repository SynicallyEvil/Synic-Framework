<?php
namespace Synic\Packages\Modules;
/** Discovers modules/<Name>/module.php files returning Module objects. */
final class ModuleDiscovery { public function discover(string $path):array{$modules=[];foreach(glob(rtrim($path,'/\\').'/*/module.php')?:[] as $file){$module=require $file;if($module instanceof Module)$modules[]=$module;}return $modules;} }

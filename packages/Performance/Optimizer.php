<?php

namespace Synic\Packages\Performance;

/** Generates production metadata without changing application source code. */
final class Optimizer
{
    public function optimize(string $basePath,array $routes,array $config):array{$cache=$basePath.'/storage/framework/cache';if(!is_dir($cache))mkdir($cache,0775,true);$routeMeta=array_map(fn($r)=>['method'=>$r->method,'path'=>$r->path,'name'=>$r->name],$routes);file_put_contents($cache.'/routes.php','<?php return '.var_export($routeMeta,true).';');file_put_contents($cache.'/config.php','<?php return '.var_export($config,true).';');return ['routes'=>count($routeMeta),'route_cache'=>$cache.'/routes.php','config_cache'=>$cache.'/config.php'];}
    public function clear(string $basePath):void{foreach(['routes.php','config.php'] as $f)@unlink($basePath.'/storage/framework/cache/'.$f);}
}

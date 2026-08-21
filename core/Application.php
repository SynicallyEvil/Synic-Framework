<?php

namespace Synic\Core;

use Throwable;
use Synic\Core\Database\DatabaseManager;
use Synic\Core\Http\Request;
use Synic\Core\Http\Response;
use Synic\Core\Routing\Router;
use Synic\Core\Support\Config;
use Synic\Core\Support\Env;
use Synic\Core\Support\EventDispatcher;
use Synic\Core\View\View;
use Synic\Packages\Admin\AdminRegistry;
use Synic\Packages\Admin\AdminRenderer;
use Synic\Packages\Auth\AuthManager;
use Synic\Packages\Auth\DatabaseUserProvider;
use Synic\Packages\Auth\PermissionManager;
use Synic\Packages\Auth\UserProvider;
use Synic\Packages\DevTools\ExceptionRenderer;
use Synic\Packages\Frontend\Live\LiveRegistry;
use Synic\Packages\Frontend\Live\LiveSigner;
use Synic\Packages\Installer\Installer;
use Synic\Packages\Observability\Profiler;
use Synic\Packages\Observability\StructuredLogger;
use Synic\Packages\Packages\PackageDiscovery;
use Synic\Packages\Packages\PackageRegistry;
use Synic\Packages\Performance\FileCache;
use Synic\Packages\Security\SecurityHeaders;
use Synic\Packages\Stability\DeprecationRegistry;

/**
 * Synic application kernel: environment, container, providers and HTTP lifecycle.
 * Package services registered here remain optional at the application level but
 * are available without Composer for the batteries-included distribution.
 */
final class Application
{
    private Container $container; private Router $router; private Config $config;
    public function __construct(private string $basePath)
    {
        Env::load($basePath.'/.env'); $this->container=new Container(); $this->config=new Config($basePath.'/config'); $this->router=new Router($this->container);
        $this->container->instance(self::class,$this); $this->container->instance(Container::class,$this->container); $this->container->instance(Router::class,$this->router); $this->container->instance(Config::class,$this->config);
        $this->container->singleton(View::class,fn()=>new View($this->basePath.'/resources/views'));
        $this->container->singleton(EventDispatcher::class); $this->container->singleton(DatabaseManager::class,fn()=>new DatabaseManager($this->config->get('database',[])));
        $this->container->singleton(Installer::class,fn()=>new Installer($this->basePath));
        $this->container->singleton(AdminRegistry::class); $this->container->singleton(AdminRenderer::class); $this->container->singleton(LiveRegistry::class);
        $this->container->singleton(UserProvider::class, function(){
            $model=(string)$this->config->get('auth.model', \App\Models\User::class);
            return new DatabaseUserProvider($model,(string)$this->config->get('auth.login_key','email'),(string)$this->config->get('auth.password_key','password'));
        });
        $this->container->singleton(AuthManager::class, fn()=>new AuthManager($this->container->make(UserProvider::class),(string)$this->config->get('auth.session_key','_synic_auth_user')));
        $this->container->singleton(PermissionManager::class);
        $this->container->singleton(LiveSigner::class,fn()=>new LiveSigner((string)$this->config->get('app.key','')));
        $this->container->singleton(PackageRegistry::class,function(){ $registry=new PackageRegistry(); return (new PackageDiscovery())->register($registry,$this->basePath.'/packages'); });
        $this->container->singleton(Profiler::class); $this->container->singleton(StructuredLogger::class,fn()=>new StructuredLogger($this->basePath.'/storage/logs/synic.log'));
        $this->container->singleton(FileCache::class,fn()=>new FileCache($this->basePath.'/storage/framework/cache/data'));
        $this->container->singleton(DeprecationRegistry::class);
    }
    public function basePath(string $path=''):string{return $this->basePath.($path?'/'.ltrim($path,'/'):'');} public function container():Container{return $this->container;} public function router():Router{return $this->router;} public function config():Config{return $this->config;}
    public function registerProviders():void{foreach((array)$this->config->get('app.providers',[]) as $providerClass){$provider=new $providerClass($this);$provider->register();$provider->boot();}}
    public function handle(?Request $request=null):Response
    {
        $profiler=$this->container->make(Profiler::class); $profiler->start('request');
        try{$request??=Request::capture((string)$this->config->get('app.base_path',''));$this->container->instance(Request::class,$request);$GLOBALS['synic_request']=$request;$response=$this->router->dispatch($request);$response=SecurityHeaders::apply($response,(array)$this->config->get('security.headers',[]));$profiler->stop('request');return $response;}
        catch(Throwable $e){$profiler->stop('request');try{$this->container->make(StructuredLogger::class)->error($e->getMessage(),['exception'=>get_class($e),'file'=>$e->getFile(),'line'=>$e->getLine()]);}catch(Throwable){}$debug=(bool)$this->config->get('app.debug',false);$message=$debug?ExceptionRenderer::render($e):'<h1>500</h1><p>Internal Server Error</p>';return new Response($message,500);}
    }
    public function run():void{$this->handle()->send();}
}

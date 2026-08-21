<?php
namespace Synic\Packages\Ops;
use Synic\Core\Application;
use Synic\Packages\Deployment\ProductionCheck;
use Synic\Packages\Packages\PackageRegistry;
/** Collects operational facts for a protected admin/health dashboard. */
final class OpsDashboard { public function __construct(private Application $app){} public function snapshot():array{$packages=app(PackageRegistry::class)->all();$log=base_path('storage/logs/synic.log');return ['framework'=>'Synic','php'=>PHP_VERSION,'environment'=>config('app.env'),'debug'=>(bool)config('app.debug'),'base_path'=>app_base_path()?:'/','routes'=>count($this->app->router()->routes()),'packages'=>count($packages),'pdo_drivers'=>class_exists(\PDO::class)?\PDO::getAvailableDrivers():[],'production_checks'=>ProductionCheck::run(base_path()),'storage_writable'=>is_writable(base_path('storage')),'log_file'=>$log,'log_exists'=>is_file($log)];} }

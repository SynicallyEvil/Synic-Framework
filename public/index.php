<?php

/** Synic front controller: all non-static web requests enter here. */
$basePath = dirname(__DIR__);
$GLOBALS['synic_base_path'] = $basePath;

$autoload = $basePath . '/vendor/autoload.php';
require is_file($autoload) ? $autoload : $basePath . '/bootstrap.php';

$app = new Synic\Core\Application($basePath);
$GLOBALS['synic_app'] = $app;
$app->registerProviders();
require $basePath . '/routes/web.php';
$app->run();

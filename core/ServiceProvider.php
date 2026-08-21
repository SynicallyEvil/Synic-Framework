<?php

namespace Synic\Core;

abstract class ServiceProvider
{
    public function __construct(protected Application $app) {}
    public function register(): void {}
    public function boot(): void {}
}

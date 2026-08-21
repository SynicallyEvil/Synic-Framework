<?php
namespace Synic\Packages\Modules;
/** Application modules group routes/services/features without becoming external packages. */
abstract class Module { public function register(): void {} public function boot(): void {} }

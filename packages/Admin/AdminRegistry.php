<?php

namespace Synic\Packages\Admin;

/** Stores named admin resources and supports navigation generation. */
final class AdminRegistry
{
    private array $resources=[];
    public function register(string $slug, AdminResource|string $resource):self{$instance=is_string($resource)?new $resource():$resource;$this->resources[trim($slug,'/')]=$instance;return $this;}
    public function get(string $slug):?AdminResource{return $this->resources[trim($slug,'/')]??null;}
    public function all():array{return $this->resources;}
}

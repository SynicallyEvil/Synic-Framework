<?php

namespace Synic\Packages\Legacy;

/** Bridges legacy constants/arrays into a predictable lookup object. */
final class LegacyConfig
{
    public function __construct(private array $values=[]){ }
    public static function fromConstants(array $names):self{$out=[];foreach($names as $name)if(defined($name))$out[$name]=constant($name);return new self($out);}
    public function get(string $key,mixed $default=null):mixed{return $this->values[$key]??$default;}
    public function all():array{return $this->values;}
}

<?php

namespace Synic\Packages\Frontend\Live;

/** HMAC protects serialized Live state from client-side tampering. */
final class LiveSigner
{
    public function __construct(private string $key) { if($key==='') $this->key='synic-development-key-change-me'; }
    public function sign(string $alias,array $state):string{return hash_hmac('sha256',$alias.'|'.json_encode($state,JSON_UNESCAPED_SLASHES),$this->key);}
    public function valid(string $alias,array $state,string $signature):bool{return hash_equals($this->sign($alias,$state),$signature);}
}

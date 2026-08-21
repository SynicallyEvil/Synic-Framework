<?php
namespace Synic\Packages\Auth;
/** Named authorization gates. Policies can be layered on top by registering callbacks. */
final class Authorization {private array $gates=[]; public function define(string $ability,callable $callback):self{$this->gates[$ability]=$callback;return $this;} public function allows(string $ability,mixed $user,...$args):bool{return isset($this->gates[$ability]) && (bool)($this->gates[$ability])($user,...$args);} public function authorize(string $ability,mixed $user,...$args):void{if(!$this->allows($ability,$user,...$args)) throw new \RuntimeException('Forbidden',403);} }

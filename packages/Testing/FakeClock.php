<?php
namespace Synic\Packages\Testing;
/** Deterministic clock for application tests; inject instead of calling time() directly. */
final class FakeClock {public function __construct(private ?\DateTimeImmutable $now=null){}public function now():\DateTimeImmutable{return $this->now??new \DateTimeImmutable();}public function travelTo(\DateTimeImmutable $time):void{$this->now=$time;}}

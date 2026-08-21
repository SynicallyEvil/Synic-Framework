<?php
namespace Synic\Packages\Testing;
/** Captures outgoing mail-like payloads in memory for assertions. */
final class FakeMailer { private array $sent=[]; public function send(string $to,string $subject,string $body):void{$this->sent[]=compact('to','subject','body');} public function sent():array{return $this->sent;} public function count():int{return count($this->sent);} public function hasTo(string $to):bool{return (bool)array_filter($this->sent,fn($m)=>$m['to']===$to);} }

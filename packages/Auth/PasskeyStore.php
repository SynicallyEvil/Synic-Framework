<?php
namespace Synic\Packages\Auth;
/** Storage contract used by a WebAuthn/passkey adapter. Synic Core never implements browser cryptography itself. */
interface PasskeyStore { public function credentialsFor(int|string $userId):array; public function credential(string $credentialId):?array; public function save(int|string $userId,array $credential):void; public function updateCounter(string $credentialId,int $counter):void; }

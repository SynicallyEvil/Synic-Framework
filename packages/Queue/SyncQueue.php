<?php
namespace Synic\Packages\Queue;
/** Zero-infrastructure queue driver useful for shared hosting and tests. */
final class SyncQueue { public function dispatch(Job $job): void {$job->handle();} }

<?php
namespace Synic\Packages\Queue;
/** Base contract for serializable background work. Drivers may execute now or enqueue later. */
interface Job { public function handle(): void; }

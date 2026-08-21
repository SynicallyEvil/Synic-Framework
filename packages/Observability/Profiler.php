<?php

namespace Synic\Packages\Observability;

/** Lightweight timers/counters that can feed DebugToolbar or telemetry adapters. */
final class Profiler
{
    private array $starts=[],$durations=[],$counters=[];
    public function start(string $name):self{$this->starts[$name]=microtime(true);return $this;}
    public function stop(string $name):float{$ms=(microtime(true)-($this->starts[$name]??microtime(true)))*1000;$this->durations[$name]=$ms;return $ms;}
    public function increment(string $name,int $by=1):self{$this->counters[$name]=($this->counters[$name]??0)+$by;return $this;}
    public function report():array{return ['timings_ms'=>$this->durations,'counters'=>$this->counters,'memory_peak'=>memory_get_peak_usage(true)];}
}

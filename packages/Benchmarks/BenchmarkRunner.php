<?php

namespace Synic\Packages\Benchmarks;

/**
 * Small repeatable micro-benchmark harness. Results are for regression tracking,
 * not marketing comparisons against unrelated frameworks or hardware.
 */
final class BenchmarkRunner
{
    public function measure(string $name, callable $callback, int $iterations = 1000): array
    {
        $iterations = max(1, $iterations);
        $startMemory = memory_get_usage(true);
        $start = hrtime(true);
        for ($i = 0; $i < $iterations; $i++) $callback();
        $elapsedNs = hrtime(true) - $start;
        $elapsedMs = $elapsedNs / 1_000_000;

        return [
            'name' => $name,
            'iterations' => $iterations,
            'total_ms' => round($elapsedMs, 3),
            'avg_ms' => round($elapsedMs / $iterations, 6),
            'ops_per_second' => $elapsedMs > 0 ? (int)round($iterations / ($elapsedMs / 1000)) : 0,
            'memory_delta_bytes' => memory_get_usage(true) - $startMemory,
        ];
    }
}

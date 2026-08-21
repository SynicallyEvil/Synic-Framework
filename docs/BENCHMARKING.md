# Benchmarking

Run a local regression benchmark with:

```bash
php synic benchmark 5000
```

The built-in benchmark measures representative operations such as container resolution, route URL generation, and in-process HTTP dispatch. Treat the values as a **regression baseline on the same machine**, not as a valid cross-framework benchmark.

A useful workflow is:

```text
checkout before-change -> benchmark -> save JSON
make framework change   -> run tests
benchmark again         -> compare medians over several runs
```

Production profiling should use real request telemetry and representative workloads. Micro-benchmarks cannot predict database latency, network calls, template complexity, cache behavior, or application-specific bottlenecks.

# Synic Operations, Deployment and Performance

## Installation checks

```bash
php synic install:check
```

This checks PHP, PDO, JSON, OpenSSL, writable storage, and the public entrypoint.

Generate an app key:

```bash
php synic install:key
```

Copy the result into `.env` as `APP_KEY=...`.

## Package discovery

```bash
php synic package:discover
```

Synic discovers `packages/*/synic.json` even when Composer is not installed on the production server.

## Deployment preflight

```bash
php synic deploy:check
```

Before production, verify that debug mode is disabled, storage is writable, the public entrypoint exists, and your server has the required database extension.

## Production metadata

```bash
php synic optimize
```

This writes route/config metadata under `storage/framework/cache`. It is a foundation for more aggressive compiled bootstrap modes while keeping the current runtime transparent.

Clear it with:

```bash
php synic optimize:clear
```

## File cache

```php
$cache = app(FileCache::class);
$cache->put('dashboard:stats', $stats, 60);
$stats = $cache->get('dashboard:stats');
```

For multi-server deployments, replace this with a Redis/Memcached adapter rather than sharing local files.

## Structured logs

```php
$logger = app(StructuredLogger::class);
$logger->info('Invoice generated', ['invoice_id' => 42]);
```

Logs are JSON-lines and can be shipped by common log collectors.

## Profiling

```php
$profiler = app(Profiler::class);
$profiler->start('report');
// work
$profiler->stop('report');
$report = $profiler->report();
```

## Persistent workers

Traditional PHP/Apache remains the default. `Runtime\Lifecycle` provides reset hooks for RoadRunner, Swoole, or FrankenPHP worker integrations so request-scoped state can be explicitly cleared between requests.

## Browser installation wizard

For shared hosting without SSH, temporarily set:

```dotenv
INSTALLER_ENABLED=true
```

Then visit the installation URL relative to wherever Synic is uploaded:

```text
/install
```

If Synic is in `/synic`, this is `/synic/install` because Synic's URL/routing layer is base-path aware.

The wizard performs server checks, collects application/database settings, generates a new application key, writes `.env`, sets production/debug-safe defaults, and creates `storage/framework/installed.lock`. It also writes `INSTALLER_ENABLED=false` into the generated environment.

Do not leave the installer deliberately enabled after setup. To intentionally rerun it, an administrator must remove the lock file and re-enable the installer.

# Synic Installation Guide

## Zero-dependency / shared hosting

1. Upload the Synic folder.
2. Copy `.env.example` to `.env` and edit values.
3. Prefer pointing the domain document root to `public/`.
4. If the host cannot change document root, keep the included root `.htaccess`.
5. Ensure Apache `mod_rewrite` and `.htaccess` overrides are enabled.
6. Enable the PDO extension for your selected database driver.
7. Visit `/tests/framework`, `/tests/database`, and `/tests/form`.

Synic includes `bootstrap.php`, so Composer does not have to exist on the production host for the bundled framework classes to load.

## Composer installation

When Composer is available:

```bash
composer install
cp .env.example .env
php synic doctor
php synic serve
```

Composer becomes more useful as third-party Synic packages are added.

## Required PHP

- PHP 8.2+
- PDO
- A PDO database driver when database functionality is used (`pdo_mysql`, `pdo_pgsql`, `pdo_sqlite`, `pdo_sqlsrv`, etc.)
- JSON (normally bundled with PHP)

`mbstring` is recommended but Synic's starter validator falls back to `strlen()` when unavailable.

## Advanced feature requirements

The optional application packages do not add mandatory server services. `PasswordHasher`, `Authorization`, `ApiResource`, `Paginator`, `SyncQueue`, `HealthRegistry`, modules, Legacy Bridge, package manifests, deployment checks and testing helpers run with standard PHP. Optional adapters may require their own PHP extensions or services (for example Redis, Swoole, a WebSocket server, or a cloud SDK). Check adapter requirements before installing them.

After installation, visit `/tests/advanced` or run `php tests/run.php` to verify the advanced primitives.

## Root and subdirectory installations

Synic auto-detects whether it is running at `/`, `/synic`, or a deeper path such as `/tools/synic`. Application routes remain application-relative while `url()`, `route()`, `asset()`, `redirect()`, generated frontend routes, generated API calls, and `Form::open()` automatically include the externally visible base path.

```php
url('/users');
route('hello', ['name' => 'Synic']);
asset('assets/app.css');
redirect('/dashboard');
```

No `.env` setting is required for normal uploads. `APP_BASE_PATH` is an optional override for unusual reverse-proxy/server configurations; leave it blank for automatic detection.

The browser diagnostics dashboard is `/tests`. If Synic is uploaded to `/synic`, the same code automatically exposes it at `/synic/tests`.

Diagnostics include framework/bootstrap, routing and URL portability, request/base-path inspection, PHP/server requirements, database connectivity, CSRF/validation, sessions, response/redirects, security primitives, frontend tooling, advanced packages, and the JSON API. Remove or protect diagnostic routes before production if you do not want environment details publicly visible.

## Admin and Live after installation

Admin CRUD routes are intentionally disabled on new installations. After authentication is configured, enable them with:

```dotenv
ADMIN_ENABLED=true
```

Synic Live does not require Node or Composer. The included browser bridge is served as a normal JavaScript asset and uses the application's automatically detected base path. Live POST requests require the session and CSRF middleware included in the distribution.

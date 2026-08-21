# Synic

Synic is a modular PHP framework for traditional websites, APIs, admin tools, and server-rendered applications. It runs on PHP 8.2 or newer and can be used on shared hosting without requiring Composer on the production server.

Synic is currently in the 0.9 stabilization series. The framework is usable, but public APIs may still change before 1.0.

## What Synic includes

- Routing with parameters, named routes, route groups, controllers, and middleware
- Dependency injection container and service providers
- Request and response objects
- Plain PHP views and reusable server components
- Automatic root and subdirectory URL handling
- PDO database manager with SQLite, MySQL/MariaDB, PostgreSQL, and SQL Server configuration
- Raw SQL, query builder, migrations, models, relations, pagination, casts, timestamps, and soft-delete foundations
- Session authentication, authorization, roles, permissions, TOTP, recovery codes, and API-token helpers
- CSRF protection, validation, secure session defaults, rate limiting, and security headers
- Synic Admin resources and CRUD foundations
- Synic Live server-driven components
- JSON/API helpers
- File cache, structured logging, health checks, profiling, and deployment checks
- Optional Vite integration and frontend helpers for plain JavaScript, HTMX, Alpine, React, Vue, and Svelte projects
- CLI tools for local development, migrations, scaffolding, diagnostics, testing, and deployment checks
- A built-in autoloader for deployments where Composer is not available

Synic does not require Node.js for normal PHP applications. Frontend build tooling is optional.

## Requirements

- PHP 8.2 or newer
- PDO
- JSON
- OpenSSL
- A PDO driver for the database you want to use

Common database extensions are `pdo_sqlite`, `pdo_mysql`, `pdo_pgsql`, and `pdo_sqlsrv`.

`mbstring` is recommended but is not required for the basic framework runtime.

## Installation without Composer

Clone or download the repository and create your local environment file.

Linux/macOS:

```bash
git clone https://github.com/SynicallyEvil/Synic-Framework.git synic
cd synic
cp .env.example .env
```

Windows PowerShell:

```powershell
git clone https://github.com/SynicallyEvil/Synic-Framework.git synic
cd synic
Copy-Item .env.example .env
```

Generate an application key:

```bash
php synic install:key
```

Copy the generated value into `.env` as `APP_KEY`, then check the installation:

```bash
php synic doctor
php synic install:check
```

Start the development server:

```bash
php synic serve
```

The default address is:

```text
http://127.0.0.1:8000
```

The built-in `bootstrap.php` autoloader is used automatically when `vendor/autoload.php` does not exist.

## Installation with Composer

Composer is optional for the bundled framework, but it is useful when an application adds third-party packages.

```bash
composer install
cp .env.example .env
php synic doctor
php synic serve
```

On Windows, replace the `cp` command with:

```powershell
Copy-Item .env.example .env
```

## Shared hosting

The preferred setup is to point the domain's document root at Synic's `public/` directory.

```text
synic/
├── app/
├── config/
├── core/
├── packages/
├── resources/
├── routes/
├── storage/
└── public/        <- document root
```

If the hosting provider does not allow the document root to be changed, Synic also includes a root `.htaccess` that forwards public requests into `public/` while blocking framework internals.

For Apache deployments:

- `mod_rewrite` must be enabled
- `.htaccess` overrides must be allowed
- `storage/` must be writable by PHP
- `.env` must be readable by PHP but must not be publicly downloadable

Synic detects subdirectory installations automatically. The same application can run at `/`, `/synic`, `/test`, or a deeper path without hardcoding the install directory into routes and templates.

Before using a site in production, run:

```bash
php synic test
php synic compatibility
php synic security:audit
php synic deploy:check
php synic upgrade:check
```

## Database configuration

Database settings are stored in `.env` and read through `config/database.php`.

SQLite example:

```dotenv
DB_CONNECTION=sqlite
DB_DATABASE=database/synic.sqlite
```

MySQL or MariaDB example:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=synic
DB_USERNAME=synic
DB_PASSWORD=change-this
```

PostgreSQL example:

```dotenv
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=synic
DB_USERNAME=synic
DB_PASSWORD=change-this
```

Run migrations with:

```bash
php synic migrate
```

More database examples are in [`docs/DATABASES.md`](docs/DATABASES.md).

## Basic routing

Routes are registered in `routes/web.php`.

```php
$router->get('/', [HomeController::class, 'index'])->name('home');

$router->get('/users/{id}', [UserController::class, 'show'])
    ->name('users.show');
```

Generate application-aware URLs instead of hardcoding paths:

```php
url('/users');
route('users.show', ['id' => 42]);
asset('assets/app.css');
redirect('/dashboard');
```

These helpers include the current installation base path automatically.

## CLI

Run `php synic` to see the complete command list.

Common commands:

```bash
php synic serve
php synic route:list
php synic doctor
php synic migrate
php synic migrate:rollback
php synic make:controller UserController
php synic make:admin User
php synic make:live Counter
php synic package:discover
php synic optimize
php synic security:audit
php synic deploy:check
php synic test
```

## Tests

Tests are kept in the repository because framework changes should be checked before they are merged.

Run the CLI suite:

```bash
php tests/run.php
```

or:

```bash
php synic test
```

Synic also includes browser diagnostics under `/tests` for local and staging installations. Do not leave detailed diagnostics publicly accessible on a production application unless they are protected.

## Documentation

The repository keeps a small set of technical documents alongside the code. They are useful when working offline and can also be used as the source material for the project wiki.

- [Installation](docs/INSTALLATION.md)
- [Architecture](docs/ARCHITECTURE.md)
- [Databases](docs/DATABASES.md)
- [ORM](docs/ORM.md)
- [Authentication](docs/AUTH.md)
- [Synic Admin](docs/ADMIN.md)
- [Synic Live](docs/LIVE.md)
- [Frontend](docs/FRONTEND.md)
- [Operations](docs/OPERATIONS.md)
- [Security](docs/SECURITY.md)
- [Testing and legacy migration](docs/TESTING_AND_LEGACY.md)
- [Upgrading](docs/UPGRADING.md)
- [Benchmarking](docs/BENCHMARKING.md)

A fuller user guide can be moved to the GitHub Wiki without removing the technical references that belong next to the source code.

## Project structure

```text
app/            Application controllers, models, middleware, admin resources, and Live components
config/         Framework and application configuration
database/       Migrations and local database files
core/           Synic framework kernel and core services
packages/       Optional first-party framework packages
public/         Public web root and static assets
resources/      Views, CSS, JavaScript, and frontend source
routes/         Route definitions
storage/        Logs, cache, and generated runtime data
tests/          Automated framework tests
docs/           Technical reference documents
synic           Command-line entry point
```

## Contributing

GitHub calls code submissions **pull requests**, not push requests. The usual workflow is:

1. Fork the repository.
2. Create a branch for the change.
3. Make and test the change.
4. Commit it with a clear message.
5. Push the branch to your fork.
6. Open a pull request against the main Synic repository.

Example:

```bash
git checkout -b fix/router-base-path
git add .
git commit -m "Fix nested base path detection"
git push origin fix/router-base-path
```

Then open a pull request on GitHub and explain what changed, why it changed, and how it was tested.

Before opening a pull request, run:

```bash
php synic test
php synic compatibility
php synic security:audit
```

See [`CONTRIBUTING.md`](CONTRIBUTING.md) for the full contribution process.

## Bug reports and feature requests

Use GitHub Issues for reproducible bugs and feature proposals. Include the PHP version, web server, database driver, Synic version, relevant logs, and a minimal reproduction when possible.

Do not post passwords, API keys, session cookies, `.env` contents, or database backups in an issue.

Security vulnerabilities should be reported privately according to [`SECURITY.md`](SECURITY.md).

## License

Synic is released under the MIT License. See [`LICENSE`](LICENSE).

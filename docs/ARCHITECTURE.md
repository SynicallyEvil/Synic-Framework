# Synic Architecture

## HTTP lifecycle

```text
Browser -> public/index.php -> Application -> Router -> Middleware -> Controller/Closure -> Response
```

`Application` owns the container, configuration repository, router, and default service bindings. Application code lives in `app/`, route definitions in `routes/`, views in `resources/views/`, and framework internals in `core/`.

## Extension model

Synic favors contracts/adapters over hard coupling. Database access is mediated by `DatabaseManager`; future cache, mail, queue, filesystem, auth, notification, and WebSocket implementations should follow the same pattern.

## Shared-hosting design

Synic does not require a long-running PHP process. Apache can route dynamic requests to `public/index.php` using `.htaccess`, while physical assets are served directly. The included `bootstrap.php` provides an autoloader when Composer is unavailable.

## Package philosophy

Heavy features should ship as optional packages. This keeps the base install small while allowing a complete application distribution to install official packages together.

## Package layer

The package layer follows the same dependency rule as Core: application code targets contracts/primitives; infrastructure is supplied by adapters. New package namespaces include `Api`, `Auth`, `Deployment`, `DevTools`, `Legacy`, `Modules`, `Observability`, `Packages`, `Queue`, `Runtime`, and `Testing`.

Synic intentionally does **not** bundle vendor-specific servers/SDKs into Core. OAuth providers, Redis/SQS workers, WebSocket servers, cloud storage and telemetry exporters belong in optional Composer packages. This preserves zero-SSH/shared-hosting compatibility.

### Stability rule

Provider-specific integrations remain behind contracts so the core does not claim support for services that are not installed.

## Package boundaries

The batteries-included distribution now ships optional packages under `packages/` for Admin, Auth, Installer, Live/Frontend, Observability, Operations, Performance, Testing, Modules, Runtime, Legacy and Docs. These packages are autoloadable by Synic's built-in loader, so shared-hosting deployments do not need Composer installed on the server.

Provider-specific behavior stays behind contracts. Examples include `UserProvider`, `OAuthProvider`, `PasskeyStore`, database drivers, cache drivers and future queue/storage/mail adapters. This lets Synic offer a simple default application distribution without coupling application code to one database, OAuth vendor, frontend stack, or deployment runtime.

Synic's default execution model remains traditional request-per-process PHP. Persistent runtimes can use `Runtime\\Lifecycle` reset hooks to prevent request-scoped state from leaking across worker requests.

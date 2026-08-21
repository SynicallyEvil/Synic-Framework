# Upgrading Synic

Before changing framework versions:

1. Back up the application and database.
2. Commit or archive local changes.
3. Run `php synic test`.
4. Run `php synic compatibility`.
5. Run `php synic security:audit`.
6. Run `php synic upgrade:check`.
7. Review release notes and deprecations.
8. Upgrade in a staging copy first.
9. Run migrations only after reviewing them.
10. Run `php synic deploy:check` before production deployment.

Synic's zero-Composer distribution means developers may modify framework files directly. That is convenient for shared hosting but makes upgrades harder. For long-lived applications, put project-specific behavior in `app/`, modules, providers, or packages instead of modifying `core/`.

## Deprecations

0.9 includes a `DeprecationRegistry` so framework/package code can report an old feature, its replacement, and a target removal version without dumping warnings into production HTML.

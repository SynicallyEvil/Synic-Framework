# Security Policy

## Supported version

Synic is currently pre-1.0. Things may change or be updated later.

## Reporting a vulnerability

Do not open a public GitHub issue for an unpatched vulnerability.

If GitHub private security advisories are enabled for the repository, use the repository's **Security** tab and choose **Report a vulnerability**. If private advisories are not available, contact me privately before publishing technical details.

Include enough information to reproduce the problem safely:

- affected Synic version;
- affected component;
- PHP and web-server versions;
- a minimal reproduction;
- expected and actual behavior;
- the likely impact;
- any suggested fix, if known.

Do not send production passwords, API keys, session cookies, private keys, `.env` files, or complete database backups.

## Deployment checks

Synic includes read-only checks that can help catch common deployment mistakes:

```bash
php synic security:audit
php synic deploy:check
```

These checks are not a substitute for application-specific security review.

# Security

Synic provides security primitives, but application security still depends on correct deployment and application logic.

## Production audit

Run:

```bash
php synic security:audit
php synic deploy:check
```

The audit checks common framework-level mistakes such as debug mode, an enabled installer, weak/default application keys, accidental sensitive directories under `public/`, CSRF middleware presence, and directory-listing protection.

## Response headers

Synic 0.9 applies conservative defaults to normal framework responses:

- `X-Content-Type-Options: nosniff`
- `X-Frame-Options: SAMEORIGIN`
- `Referrer-Policy: strict-origin-when-cross-origin`
- a restrictive default `Permissions-Policy`

A Content Security Policy is intentionally not guessed. Configure `SECURITY_CSP` only after testing the actual frontend dependencies used by the application.

## Sessions

Session middleware sets HTTP-only cookies and `SameSite=Lax` by default. `Secure` is enabled automatically when HTTPS is detected. Reverse proxies should forward the original protocol using `X-Forwarded-Proto` or configure `SESSION_SECURE=true`.

## Live components

Synic Live signs server-owned state and requires explicit `#[LiveAction]` exposure. Signed state is an integrity control, not authorization: Live actions that access protected data must still authorize the current user.

## Admin

Keep `ADMIN_ENABLED=false` until application authentication and authorization are configured. Production Admin routes should always use session, CSRF and auth middleware plus resource-level authorization where appropriate.

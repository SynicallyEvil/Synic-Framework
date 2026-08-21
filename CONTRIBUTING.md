# Contributing to Synic

Contributions are welcome through GitHub pull requests and issues.

## Before you start

For a bug fix, search the existing issues first. For a larger feature or a change to a public API, open an issue before writing a large patch so the design can be discussed first.

Never include credentials, `.env` files, production logs containing secrets, private keys, database backups, or other private deployment data in a pull request.

## Development setup

```bash
git clone <your-fork-url> synic
cd synic
cp .env.example .env
php synic doctor
php synic test
```

On Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

Composer is optional for the bundled framework. If your change uses Composer-managed development packages, run `composer install` as needed.

## Branches

Create a branch from the current default branch. Use a short name that explains the work.

Examples:

```text
fix/router-base-path
fix/session-cookie-options
feature/cache-driver-contract
docs/database-setup
```

## Making a change

Keep framework changes focused. Avoid mixing unrelated cleanup, formatting changes, and feature work in the same pull request.

Public APIs should remain backward compatible where practical during the 0.9 stabilization series. If a breaking change is necessary, describe it clearly in the pull request and update the relevant documentation.

New behavior should include tests when it can be tested automatically.

## Testing

At minimum, run:

```bash
php synic test
php synic compatibility
php synic security:audit
```

For database changes, test the driver or drivers affected by the change. For routing or URL-generation changes, test both a root installation and a subdirectory installation.

If frontend generation or Vite integration changes, run the relevant frontend checks as well:

```bash
php synic frontend:check
```

## Commits

Use short, descriptive commit messages. Examples:

```text
Fix nested base path detection
Add PostgreSQL transaction test
Document shared-hosting permissions
```

## Opening a pull request

A pull request is the GitHub review request for your branch. You push the branch to your fork first, then open the pull request from that branch.

```bash
git checkout -b fix/example
git add .
git commit -m "Fix example issue"
git push origin fix/example
```

In the pull request description, include:

- what changed;
- why the change is needed;
- how it was tested;
- any compatibility or upgrade concerns;
- screenshots when the change affects rendered UI.

Keep the branch available until the pull request is merged or closed so review changes can be pushed to the same branch.

## Reporting security problems

Do not open a public issue for an unpatched security vulnerability. Follow the private reporting process in `SECURITY.md`.

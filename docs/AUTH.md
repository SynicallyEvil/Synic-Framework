# Synic Authentication and Authorization

Authentication is provider-based. `AuthManager` does not require Synic ORM and can authenticate users from a database, arrays, LDAP, a remote service, or a legacy application.

## AuthManager

```php
$auth = auth();

if ($auth->attempt([
    'email' => $request->input('email'),
    'password' => $request->input('password'),
])) {
    return redirect('/dashboard');
}
```

Useful methods:

```php
auth()->check();
auth()->guest();
auth()->user();
auth()->id();
auth()->login($user);
auth()->loginUsingId(42);
auth()->logout();
```

`login()` and successful `attempt()` regenerate the PHP session identifier by default to reduce session fixation risk.

For a full sign-out that destroys the entire session:

```php
auth()->invalidate();
```

## Database provider

The included `DatabaseUserProvider` uses any Synic model:

```php
use Synic\Packages\Auth\DatabaseUserProvider;
use Synic\Packages\Auth\AuthManager;

$provider = new DatabaseUserProvider(
    App\Models\User::class,
    loginKey: 'email',
    passwordKey: 'password'
);

$auth = new AuthManager($provider);
```

The batteries-included distribution registers this provider from `config/auth.php`:

```php
return [
    'model' => App\Models\User::class,
    'login_key' => 'email',
    'password_key' => 'password',
    'session_key' => '_synic_auth_user',
];
```

Stored database passwords should always be created using `password_hash()` or `PasswordHasher`.

## Custom providers

Implement `UserProvider`:

```php
final class LdapUserProvider implements UserProvider
{
    public function retrieveById(int|string $id): mixed { /* ... */ }
    public function retrieveByCredentials(array $credentials): mixed { /* ... */ }
    public function validateCredentials(mixed $user, array $credentials): bool { /* ... */ }
    public function identifier(mixed $user): int|string { /* ... */ }
}
```

Then bind it in the container before resolving `AuthManager`.

## Route protection

Synic includes an authentication middleware:

```php
$router->aliasMiddleware(
    'auth',
    Synic\Packages\Auth\Middleware\Authenticate::class
);

$router->get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['session', 'auth']);
```

Guests are redirected using Synic's base-path-aware `redirect()` helper, so the middleware works from `/`, `/synic`, or any other deployment subdirectory.

## Roles and permissions

```php
$permissions = app(PermissionManager::class);

$permissions
    ->role('admin', ['admin.*'])
    ->role('editor', ['posts.read', 'posts.edit']);

$permissions->assign($userId, 'editor');

if ($permissions->can($userId, 'posts.edit')) {
    // Allowed.
}
```

Wildcard permissions are supported:

```text
admin.*
```

matches `admin.users.edit`, `admin.settings.update`, and other `admin.` permissions.

For reusable permission middleware, subclass `RequirePermission` and provide the required permission string.

## Two-factor authentication

TOTP:

```php
$secret = Totp::secret();
$code = Totp::code($secret);

if (Totp::verify($secret, $submittedCode)) {
    // Second factor is valid.
}
```

Recovery codes:

```php
$plainCodes = RecoveryCodes::generate();
$storedHashes = RecoveryCodes::hashes($plainCodes);
```

Only the hashes should be persisted.

## API tokens

```php
$issued = ApiToken::issue('deployment-bot');

// Show once:
$issued['token'];

// Persist:
$issued['hash'];
```

Store only the hash of bearer tokens.

## OAuth and passkeys

Synic intentionally provides contracts instead of implementing provider-specific security protocols itself:

- `OAuthProvider`
- `OAuthState`
- `PasskeyStore`

Use audited/provider-specific adapters for Google, GitHub, Discord, Microsoft, OIDC, or WebAuthn. This prevents the core from pretending that a minimal custom protocol implementation is production-grade.

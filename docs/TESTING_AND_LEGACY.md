# Testing, Modules and Legacy Migration

## In-process HTTP tests

```php
$client = new TestClient($app, '/synic');

$response = $client->get('/api/status');

assert($response->status(200));
assert($response->json()['framework'] === 'Synic');
```

This tests Synic routing/controllers without starting Apache or PHP's development server.

## Fakes

```php
$mail = new FakeMailer();
$mail->send('user@example.com', 'Welcome', 'Hello!');
assert($mail->hasTo('user@example.com'));
```

```php
$storage = new FakeStorage();
$storage->put('avatar.txt', 'demo');
assert($storage->exists('avatar.txt'));
```

`FakeClock` is also included for deterministic time-sensitive tests.

## Modules

Large applications can organize domain areas under `modules/` and return a `Module` from `modules/<Name>/module.php`. `ModuleDiscovery` finds those files; `ModuleManager` executes registration and boot phases.

## Legacy PHP

Synic's legacy bridge is intended for incremental migration:

```php
LegacyBridge::include(base_path('legacy/account.php'), [
    'currentUser' => $user,
]);
```

Import an existing session structure:

```php
LegacyBridge::importSession($_SESSION);
```

Bridge constants/configuration:

```php
$legacy = LegacyConfig::fromConstants([
    'OLD_DATABASE_HOST',
    'OLD_UPLOAD_PATH',
]);
```

This lets routes/controllers be moved into Synic gradually while older PHP files continue operating during the transition.

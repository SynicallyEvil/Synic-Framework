# Synic Frontend Guide

This guide covers Synic's optional frontend tools and server-rendered frontend features.

## Quick start without Node

```bash
php synic frontend:install vanilla
php synic frontend:check
php synic serve
```

Visit `/tests/frontend` to verify the frontend platform primitives.

## Optional Vite workflow

```bash
npm install
npm run dev
```

Set `APP_ENV=local` and `FRONTEND_DRIVER=vite`. Add `<?= vite() ?>` to your layout.

Before deployment:

```bash
npm run build
```

Then deploy `public/build` with the PHP application and use `APP_ENV=production`.

## Generate browser contracts

```bash
php synic frontend:routes
php synic frontend:types
php synic frontend:api
```

Generated files live under `resources/js/generated/` and can be committed to source control or regenerated in CI.

## Example: TypeScript + backend route

PHP:

```php
$router->get('/users/{id}', [UserController::class, 'show'])->name('users.show');
```

TypeScript:

```ts
import { routes } from './generated/routes';
import { synicFetch } from './generated/api';
import type { User } from './generated/models';

const user = await synicFetch<User>(routes['users.show']({ id: 42 }));
```

## Example: HTMX search

Route:

```php
$router->get('/users/search', function (Request $request) {
    $users = db()->table('users')->where('name', 'LIKE', '%' . $request->input('q', '') . '%')->get();
    return fragment('users.results', ['users' => $users]);
});
```

Markup:

```html
<input name="q" hx-get="/users/search" hx-trigger="keyup changed delay:300ms" hx-target="#results">
<section id="results"></section>
```

## Example: accessible form

```php
use Synic\Packages\Frontend\Forms\Form;

echo Form::open('/account', 'PATCH');
echo '<label for="email">Email</label>';
echo Form::input('email', $user->email, 'email', ['id'=>'email', 'required'=>true]);
echo '<button>Save</button>';
echo Form::close();
```

Synic adds `_method=PATCH` and CSRF automatically.

## Example: server component

```php
final class Alert extends Component
{
    public function __construct(public string $message, public string $level = 'info') {}
    public function view(): string { return 'components.alert'; }
}
```

```php
<?= new Alert('Saved successfully', 'success') ?>
```

## Example: React/Vue/Svelte integration

The backend does not need framework-specific PHP code. Return a page payload:

```php
return Page::render('Dashboard', [
    'user' => $user,
    'stats' => $stats,
]);
```

Your frontend adapter maps the `component` string to an actual React/Vue/Svelte component and passes `props`. This prevents Synic Core from depending on a particular JS ecosystem.

## Security notes

Never rely only on TypeScript types, HTML attributes, or Live state for security. Validate and authorize on the PHP server. Keep CSRF protection on state-changing browser requests, escape untrusted HTML, and avoid exposing secrets in page props or generated route/type files.

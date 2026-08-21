# Synic Admin

Synic Admin is a metadata-driven CRUD layer. An application describes its model fields and authorization rules; Synic provides searchable/sortable tables, validated forms, model persistence, and a generic controller.

Admin routes are disabled by default.

```dotenv
ADMIN_ENABLED=true
```

Do not enable Admin until application authentication is configured.

## Define a resource

```php
use App\Models\User;
use Synic\Packages\Admin\AdminField;
use Synic\Packages\Admin\AdminResource;

final class UserResource extends AdminResource
{
    protected string $model = User::class;

    public function fields(): array
    {
        return [
            AdminField::make('id')->readonly(),

            AdminField::make('name')
                ->rules('required', 'min:2', 'max:100'),

            AdminField::make('email', 'Email address', 'email')
                ->rules('required', 'email', 'max:255'),

            AdminField::make('role')
                ->options([
                    'user' => 'User',
                    'admin' => 'Administrator',
                ]),

            AdminField::make('password', 'Password', 'password')
                ->searchable(false)
                ->sortable(false)
                ->onlyOnForms(),
        ];
    }
}
```

## Register resources

```php
$registry = app(AdminRegistry::class);
$registry->register('users', UserResource::class);
```

The optional Admin routes in `routes/web.php` register the sample `users` resource when `ADMIN_ENABLED=true`.

## Search and sorting

The resource's index method accepts query parameters:

```text
/admin/users?q=evil&sort=email&direction=desc&page=2
```

Search is limited to fields marked searchable. Sort columns are limited to fields marked sortable, preventing arbitrary user-controlled SQL identifiers from being used.

Programmatically:

```php
$result = $resource->index([
    'q' => 'evil',
    'sort' => 'email',
    'direction' => 'asc',
    'page' => 1,
]);
```

The returned shape is:

```php
[
    'data' => [...],      // hydrated models
    'page' => 1,
    'per_page' => 25,
    'total' => 120,
    'last_page' => 5,
]
```

## CRUD programmatically

```php
$user = $resource->createRecord([
    'name' => 'New User',
    'email' => 'new@example.com',
]);

$user = $resource->find(42);

$resource->updateRecord($user, [
    'name' => 'Changed Name',
]);

$resource->deleteRecord($user);
```

`createRecord()` and `updateRecord()` validate field rules before persistence.

## Authorization

Override `can()`:

```php
public function can(string $action, mixed $user = null, ?Model $record = null): bool
{
    if (!$user) return false;

    return match ($action) {
        'viewAny' => $user->can('admin.users.read'),
        'create' => $user->can('admin.users.create'),
        'update' => $user->can('admin.users.edit'),
        'delete' => $user->can('admin.users.delete'),
        default => false,
    };
}
```

The generic `AdminController` checks resource authorization before exposing table, create, edit, update, or delete operations.

## Forms

`AdminRenderer::form()` supports text, email, password, and select fields. Forms contain Synic CSRF tokens and use `_method` spoofing for PATCH/DELETE-compatible browser forms.

Synic's request capture recognizes:

```html
<input type="hidden" name="_method" value="PATCH">
```

and routes the request as PATCH.

## Security guidance

Admin is powerful by design. In production:

1. Keep `ADMIN_ENABLED=false` until authentication is working.
2. Protect Admin with `session` and `auth` middleware.
3. Implement `can()` on sensitive resources.
4. Never make secret fields searchable or visible in index tables.
5. Hash passwords in application/resource logic before persistence.
6. Remove or restrict diagnostics routes on production sites.

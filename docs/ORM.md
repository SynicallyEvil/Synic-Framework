# Synic ORM

Synic supports three database styles at the same time: raw SQL, the query builder, and hydrated models. The ORM layer is optional; applications are never forced to use it.

## Basic models

```php
use Synic\Core\Database\Model;

final class User extends Model
{
    protected static string $table = 'users';
    protected static bool $timestamps = true;
    protected static ?string $deletedAt = 'deleted_at';

    protected array $hidden = ['password'];
    protected array $casts = [
        'id' => 'int',
        'active' => 'bool',
        'settings' => 'json',
        'created_at' => 'datetime',
    ];
}
```

## Querying hydrated models

`Model::query()` returns a `ModelQuery`. The underlying SQL builder is still available through `raw()`.

```php
$users = User::query()
    ->where('active', 1)
    ->orderBy('created_at', 'desc')
    ->limit(25)
    ->get();

foreach ($users as $user) {
    echo $user->email;
}
```

Convenience methods:

```php
$user = User::find(42);
$admins = User::where('role', 'admin')->get();
$all = User::all();
```

Pagination hydrates the `data` array into model instances:

```php
$page = User::query()->orderBy('id')->paginate(page: 2, perPage: 20);

$page['data'];      // list<User>
$page['total'];
$page['page'];
$page['per_page'];
$page['last_page'];
```

If you need direct query-builder behavior:

```php
$rows = User::rawQuery()
    ->where('active', 1)
    ->get();
```

## Creating and updating

```php
$user = User::create([
    'name' => 'Example User',
    'email' => 'user@example.com',
]);

$user->name = 'Updated Name';
$user->save();
```

Check modifications before saving:

```php
if ($user->isDirty('email')) {
    // Email has changed from the originally hydrated value.
}
```

Reload a model from the database:

```php
$user->refresh();
```

## Relationships

Relationships are normal methods on a model.

```php
use Synic\Packages\Orm\Relations\HasMany;
use Synic\Packages\Orm\Relations\BelongsTo;

final class User extends Model
{
    protected static string $table = 'users';

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'user_id');
    }
}

final class Post extends Model
{
    protected static string $table = 'posts';

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
```

### Lazy loading

```php
$user = User::find(42);

foreach ($user->posts as $post) {
    echo $post->title;
}
```

The first access executes the relation query. The result is cached on that model instance.

### Eager loading

```php
$users = User::with('posts')
    ->where('active', 1)
    ->get();
```

Synic batches a `HasMany` eager load with a single `WHERE IN (...)` query rather than querying once per parent. `BelongsTo` is batched the same way.

```php
$posts = Post::with('author')->get();

foreach ($posts as $post) {
    echo $post->author?->name;
}
```

Multiple relationships can be requested:

```php
$users = User::query()
    ->with(['posts', 'profile'])
    ->get();
```

## Relation serialization

Loaded relationships are included by `toArray()`:

```php
$user = User::with('posts')->first();

return json($user->toArray());
```

Hidden model fields remain omitted.

## Soft deletion

A model can opt into soft deletion:

```php
protected static ?string $deletedAt = 'deleted_at';
```

Normal model queries automatically add `WHERE deleted_at IS NULL`.

```php
$user->delete(); // sets deleted_at instead of deleting the row
```

Use the raw database builder if an administrative tool intentionally needs to inspect deleted rows.

## Search building

The underlying QueryBuilder contains a grouped multi-column LIKE helper used by Synic Admin:

```php
db()->table('users')
    ->whereLikeAny(['name', 'email'], 'evil')
    ->get();
```

This produces a grouped condition equivalent to `name LIKE ? OR email LIKE ?` while keeping values bound.

## Design boundary

Synic ORM currently provides a lightweight Active Record layer, hydrated queries, casts, timestamps, soft-delete foundations, and batched `HasMany` / `BelongsTo` eager loading. More advanced features such as polymorphic relations, many-to-many pivot synchronization, recursive nested eager loading, and database-specific locking are intentionally left for future depth work rather than being represented by placeholders.

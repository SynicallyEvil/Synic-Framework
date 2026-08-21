# DatabaseManager Guide

Synic's `DatabaseManager` lazily creates named PDO connections. The built-in manager supports SQLite, MySQL/MariaDB, PostgreSQL, and Microsoft SQL Server. Additional database families should be provided as adapters/packages rather than hard-coded into application logic.

## 1. SQLite — easiest local setup

Set `.env`:

```dotenv
DB_CONNECTION=sqlite
DB_DATABASE=database/synic.sqlite
```

Create the file if it does not exist:

```bash
touch database/synic.sqlite
```

Then:

```php
$users = db()->table('users')->get();
```

## 2. MySQL / MariaDB

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=synic
DB_USERNAME=root
DB_PASSWORD=secret
```

PHP must have `pdo_mysql` enabled.

## 3. PostgreSQL

```dotenv
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=synic
DB_USERNAME=postgres
DB_PASSWORD=secret
```

PHP must have `pdo_pgsql` enabled.

## 4. Microsoft SQL Server

```dotenv
DB_CONNECTION=sqlsrv
DB_HOST=127.0.0.1
DB_PORT=1433
DB_DATABASE=synic
DB_USERNAME=sa
DB_PASSWORD=secret
```

PHP must have the Microsoft PDO SQL Server driver installed.

## Multiple databases

Add another entry under `connections` in `config/database.php`:

```php
'analytics' => [
    'driver' => 'pgsql',
    'host' => 'analytics-db.internal',
    'port' => 5432,
    'database' => 'analytics',
    'username' => 'reporter',
    'password' => 'secret',
],
```

Use it with:

```php
$events = db('analytics')->table('events')->limit(100)->get();
```

## Query styles

Raw SQL:

```php
$rows = db()->query('SELECT * FROM users WHERE id = ?', [$id]);
```

Query builder:

```php
$users = db()->table('users')
    ->where('active', 1)
    ->orderBy('id', 'desc')
    ->limit(20)
    ->get();
```

Model:

```php
$user = App\Models\User::find(1);
```

## ORM 2.0 and external database adapters

`DatabaseManager` remains the connection boundary. ORM features must sit *above* it, so using models never removes access to QueryBuilder or raw SQL. Non-PDO/non-relational stores (MongoDB, Redis, DynamoDB, etc.) should be separate adapters with store-appropriate contracts rather than pretending every database understands SQL.

For a package that needs a named connection, configure it under `database.connections` and request that connection explicitly. This prevents packages from silently assuming the application's default database.

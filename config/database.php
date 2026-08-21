<?php

/*
|--------------------------------------------------------------------------
| Synic Database Configuration
|--------------------------------------------------------------------------
| The DatabaseManager supports multiple named connections. The `default`
| key selects the connection returned by db() when no name is supplied.
|
| MySQL / MariaDB example:
|   'driver' => 'mysql',
|   'host' => '127.0.0.1',
|   'port' => 3306,
|   'database' => 'synic',
|   'username' => 'root',
|   'password' => 'secret',
|   'charset' => 'utf8mb4',
|
| PostgreSQL example:
|   'driver' => 'pgsql',
|   'host' => '127.0.0.1',
|   'port' => 5432,
|   'database' => 'synic',
|   'username' => 'postgres',
|   'password' => 'secret',
|
| SQLite example:
|   'driver' => 'sqlite',
|   'database' => base_path('database/synic.sqlite'),
|
| SQL Server example:
|   'driver' => 'sqlsrv',
|   'host' => '127.0.0.1',
|   'port' => 1433,
|   'database' => 'synic',
|   'username' => 'sa',
|   'password' => 'secret',
|
| You can define additional connections such as `analytics`, `legacy`, or
| `reporting` and access them using db('analytics').
*/

return [
    'default' => env('DB_CONNECTION', 'sqlite'),

    'connections' => [
        'sqlite' => [
            'driver' => 'sqlite',
            'database' => base_path(env('DB_DATABASE', 'database/synic.sqlite')),
        ],

        'mysql' => [
            'driver' => 'mysql',
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => (int) env('DB_PORT', 3306),
            'database' => env('DB_DATABASE', 'synic'),
            'username' => env('DB_USERNAME', 'root'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8mb4',
        ],

        'pgsql' => [
            'driver' => 'pgsql',
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => (int) env('DB_PORT', 5432),
            'database' => env('DB_DATABASE', 'synic'),
            'username' => env('DB_USERNAME', 'postgres'),
            'password' => env('DB_PASSWORD', ''),
            'charset' => 'utf8',
        ],

        'sqlsrv' => [
            'driver' => 'sqlsrv',
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => (int) env('DB_PORT', 1433),
            'database' => env('DB_DATABASE', 'synic'),
            'username' => env('DB_USERNAME', 'sa'),
            'password' => env('DB_PASSWORD', ''),
        ],
    ],
];

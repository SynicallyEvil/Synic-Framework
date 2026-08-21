<?php

namespace Synic\Core\Database;

use PDO;

/**
 * Manages named database connections and creates PDO instances on demand.
 *
 * Setup examples are intentionally included here because this class is one
 * of Synic's public extension points.
 *
 * MySQL:
 *   $config = [
 *     'driver' => 'mysql', 'host' => '127.0.0.1', 'port' => 3306,
 *     'database' => 'app', 'username' => 'root', 'password' => 'secret',
 *     'charset' => 'utf8mb4'
 *   ];
 *
 * PostgreSQL:
 *   $config = [
 *     'driver' => 'pgsql', 'host' => '127.0.0.1', 'port' => 5432,
 *     'database' => 'app', 'username' => 'postgres', 'password' => 'secret'
 *   ];
 *
 * SQLite:
 *   $config = ['driver' => 'sqlite', 'database' => '/absolute/path/app.sqlite'];
 *
 * SQL Server:
 *   $config = [
 *     'driver' => 'sqlsrv', 'host' => '127.0.0.1', 'port' => 1433,
 *     'database' => 'app', 'username' => 'sa', 'password' => 'secret'
 *   ];
 *
 * Custom databases can be added by extending createPdo() or by binding a
 * custom DatabaseManager implementation into Synic's service container.
 */
final class DatabaseManager
{
    /** @var array<string,DatabaseConnection> */
    private array $connections = [];

    public function __construct(private array $config) {}

    public function connection(?string $name = null): DatabaseConnection
    {
        $name ??= $this->config['default'] ?? 'sqlite';
        if (isset($this->connections[$name])) return $this->connections[$name];
        $connectionConfig = $this->config['connections'][$name] ?? null;
        if (!$connectionConfig) throw new \InvalidArgumentException("Database connection '{$name}' is not configured.");
        return $this->connections[$name] = new DatabaseConnection($this->createPdo($connectionConfig));
    }

    private function createPdo(array $cfg): PDO
    {
        $driver = $cfg['driver'] ?? '';
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        return match ($driver) {
            'sqlite' => new PDO('sqlite:' . $cfg['database'], null, null, $options),
            'mysql' => new PDO(
                sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $cfg['host'], $cfg['port'] ?? 3306, $cfg['database'], $cfg['charset'] ?? 'utf8mb4'),
                $cfg['username'] ?? null,
                $cfg['password'] ?? null,
                $options
            ),
            'pgsql' => new PDO(
                sprintf('pgsql:host=%s;port=%d;dbname=%s', $cfg['host'], $cfg['port'] ?? 5432, $cfg['database']),
                $cfg['username'] ?? null,
                $cfg['password'] ?? null,
                $options
            ),
            'sqlsrv' => new PDO(
                sprintf('sqlsrv:Server=%s,%d;Database=%s', $cfg['host'], $cfg['port'] ?? 1433, $cfg['database']),
                $cfg['username'] ?? null,
                $cfg['password'] ?? null,
                $options
            ),
            default => throw new \InvalidArgumentException("Unsupported database driver '{$driver}'."),
        };
    }
}

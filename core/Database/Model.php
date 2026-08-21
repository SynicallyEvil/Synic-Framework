<?php

namespace Synic\Core\Database;

use RuntimeException;
use Synic\Packages\Orm\Relations\BelongsTo;
use Synic\Packages\Orm\Relations\HasMany;

/**
 * Lightweight Active Record model.
 *
 * Synic deliberately keeps the raw QueryBuilder public so applications can
 * choose between SQL, the query builder, and model hydration. ModelQuery adds
 * model hydration and eager loading while relation helpers remain lazy by
 * default.
 */
abstract class Model
{
    protected static string $table = '';
    protected static string $primaryKey = 'id';
    protected static bool $timestamps = false;
    protected static ?string $deletedAt = null;

    protected array $attributes = [];
    protected array $original = [];
    protected array $casts = [];
    protected array $hidden = [];
    protected array $relations = [];

    public function __construct(array $attributes = []) { $this->attributes = $attributes; $this->original = $attributes; }
    public static function tableName(): string { return static::$table; }
    public static function primaryKeyName(): string { return static::$primaryKey; }

    public static function query(): ModelQuery
    {
        $builder = db()->table(static::$table);
        if (static::$deletedAt) $builder->whereNull(static::$deletedAt);
        return new ModelQuery(static::class, $builder);
    }

    public static function rawQuery(): QueryBuilder
    {
        $builder = db()->table(static::$table);
        if (static::$deletedAt) $builder->whereNull(static::$deletedAt);
        return $builder;
    }

    public static function find(int|string $id): ?static
    {
        $model = static::query()->where(static::$primaryKey, $id)->first();
        return $model instanceof static ? $model : null;
    }

    /** @return list<static> */
    public static function all(): array { return static::query()->get(); }
    public static function where(string $column, mixed $value, string $operator = '='): ModelQuery { return static::query()->where($column, $value, $operator); }
    public static function with(string|array ...$relations): ModelQuery { return static::query()->with(...$relations); }

    public static function create(array $attributes): static
    {
        $now = gmdate('Y-m-d H:i:s');
        if (static::$timestamps) {
            $attributes['created_at'] ??= $now;
            $attributes['updated_at'] ??= $now;
        }
        $id = static::rawQuery()->insertGetId($attributes);
        $attributes[static::$primaryKey] ??= $id;
        return new static($attributes);
    }

    public function __get(string $name): mixed
    {
        if (array_key_exists($name, $this->relations)) return $this->relations[$name];
        if (method_exists($this, $name)) {
            $relation = $this->relation($name);
            if ($relation instanceof HasMany || $relation instanceof BelongsTo) {
                return $this->relations[$name] = $relation->get();
            }
        }
        $method = 'get' . str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $name))) . 'Attribute';
        $value = $this->attributes[$name] ?? null;
        if (method_exists($this, $method)) return $this->{$method}($value);
        return $this->cast($name, $value);
    }

    public function __set(string $name, mixed $value): void { $this->attributes[$name] = $value; }
    public function __isset(string $name): bool { return array_key_exists($name, $this->attributes) || array_key_exists($name, $this->relations); }
    public function getKey(): int|string|null { return $this->attributes[static::$primaryKey] ?? null; }
    public function getAttribute(string $key, mixed $default = null): mixed { return array_key_exists($key, $this->attributes) ? $this->__get($key) : $default; }
    public function setAttribute(string $key, mixed $value): static { $this->attributes[$key] = $value; return $this; }
    public function fill(array $attributes): static { foreach ($attributes as $k => $v) $this->attributes[$k] = $v; return $this; }

    public function save(): bool
    {
        $key = static::$primaryKey;
        $id = $this->attributes[$key] ?? null;
        $data = $this->attributes;
        unset($data[$key]);
        if (static::$timestamps) $data['updated_at'] = gmdate('Y-m-d H:i:s');
        if ($id === null) {
            $created = static::create($data);
            $this->attributes = $created->attributes;
            $this->original = $this->attributes;
            return true;
        }
        static::rawQuery()->where($key, $id)->update($data);
        $this->attributes = array_merge($this->attributes, $data);
        $this->original = $this->attributes;
        return true;
    }

    public function delete(): bool
    {
        $id = $this->attributes[static::$primaryKey] ?? null;
        if ($id === null) return false;
        if (static::$deletedAt) {
            $time = gmdate('Y-m-d H:i:s');
            static::rawQuery()->where(static::$primaryKey, $id)->update([static::$deletedAt => $time]);
            $this->attributes[static::$deletedAt] = $time;
            return true;
        }
        return static::rawQuery()->where(static::$primaryKey, $id)->delete() > 0;
    }

    public function refresh(): static
    {
        $id = $this->getKey();
        if ($id === null) return $this;
        $fresh = static::find($id);
        if ($fresh) { $this->attributes = $fresh->attributes; $this->original = $fresh->original; $this->relations = []; }
        return $this;
    }

    public function isDirty(?string $key = null): bool
    {
        if ($key !== null) return ($this->attributes[$key] ?? null) !== ($this->original[$key] ?? null);
        return $this->attributes !== $this->original;
    }

    public function relation(string $name): HasMany|BelongsTo
    {
        if (!method_exists($this, $name)) throw new RuntimeException('Unknown relation: ' . $name);
        $relation = $this->{$name}();
        if (!$relation instanceof HasMany && !$relation instanceof BelongsTo) throw new RuntimeException("{$name} is not a Synic relation.");
        return $relation;
    }

    public function setRelation(string $name, mixed $value): static { $this->relations[$name] = $value; return $this; }
    public function relationLoaded(string $name): bool { return array_key_exists($name, $this->relations); }
    public function attributes(): array { return $this->attributes; }

    public function toArray(): array
    {
        $out = [];
        foreach ($this->attributes as $k => $v) if (!in_array($k, $this->hidden, true)) $out[$k] = $this->__get($k);
        foreach ($this->relations as $name => $value) {
            if (is_array($value)) $out[$name] = array_map(fn($item) => $item instanceof self ? $item->toArray() : $item, $value);
            elseif ($value instanceof self) $out[$name] = $value->toArray();
            else $out[$name] = $value;
        }
        return $out;
    }

    protected function hasMany(string $related, string $foreignKey, ?string $localKey = null): HasMany
    {
        $localKey ??= static::$primaryKey;
        return new HasMany($related, $foreignKey, $localKey, $this->attributes[$localKey] ?? null);
    }

    protected function belongsTo(string $related, string $foreignKey, ?string $ownerKey = null): BelongsTo
    {
        $ownerKey ??= $related::primaryKeyName();
        return new BelongsTo($related, $foreignKey, $ownerKey, $this->attributes[$foreignKey] ?? null);
    }

    private function cast(string $key, mixed $value): mixed
    {
        return match ($this->casts[$key] ?? null) {
            'int', 'integer' => $value === null ? null : (int)$value,
            'float', 'double' => $value === null ? null : (float)$value,
            'bool', 'boolean' => (bool)$value,
            'array' => is_string($value) ? (json_decode($value, true) ?: []) : (array)$value,
            'json' => is_string($value) ? json_decode($value, true) : $value,
            'datetime' => $value === null ? null : new \DateTimeImmutable((string)$value),
            'string' => $value === null ? null : (string)$value,
            default => $value,
        };
    }
}

<?php

namespace Synic\Core\Database;

use Synic\Packages\Orm\Relations\BelongsTo;
use Synic\Packages\Orm\Relations\HasMany;

/**
 * Model-aware query wrapper.
 *
 * QueryBuilder remains available for raw database work. ModelQuery hydrates
 * query results into model instances and adds eager-loading support without
 * forcing application code to abandon the underlying builder.
 */
final class ModelQuery
{
    /** @var list<string> */
    private array $with = [];

    public function __construct(private string $modelClass, private QueryBuilder $builder) {}

    public function where(string $column, mixed $value, string $operator = '='): self { $this->builder->where($column, $value, $operator); return $this; }
    public function whereNull(string $column): self { $this->builder->whereNull($column); return $this; }
    public function whereNotNull(string $column): self { $this->builder->whereNotNull($column); return $this; }
    public function whereIn(string $column, array $values): self { $this->builder->whereIn($column, $values); return $this; }
    public function orderBy(string $column, string $direction = 'asc'): self { $this->builder->orderBy($column, $direction); return $this; }
    public function limit(int $limit): self { $this->builder->limit($limit); return $this; }
    public function offset(int $offset): self { $this->builder->offset($offset); return $this; }
    public function with(string|array ...$relations): self
    {
        foreach ($relations as $relation) {
            foreach ((array) $relation as $name) {
                $name = trim((string) $name);
                if ($name !== '' && !in_array($name, $this->with, true)) $this->with[] = $name;
            }
        }
        return $this;
    }

    /** @return list<Model> */
    public function get(array $columns = ['*']): array
    {
        $models = array_map(fn(array $row) => $this->hydrate($row), $this->builder->get($columns));
        $this->eagerLoad($models);
        return $models;
    }

    public function first(array $columns = ['*']): ?Model
    {
        $row = $this->builder->first($columns);
        if ($row === null) return null;
        $model = $this->hydrate($row);
        $this->eagerLoad([$model]);
        return $model;
    }

    public function count(): int { return $this->builder->count(); }
    public function exists(): bool { return $this->builder->exists(); }
    public function insert(array $data): int { return $this->builder->insert($data); }
    public function insertGetId(array $data): int|string { return $this->builder->insertGetId($data); }
    public function update(array $data): int { return $this->builder->update($data); }
    public function delete(): int { return $this->builder->delete(); }

    /** @return array{data:list<Model>,page:int,per_page:int,total:int,last_page:int} */
    public function paginate(int $page = 1, int $perPage = 15): array
    {
        $result = $this->builder->paginate($page, $perPage);
        $result['data'] = array_map(fn(array $row) => $this->hydrate($row), $result['data']);
        $this->eagerLoad($result['data']);
        return $result;
    }

    public function raw(): QueryBuilder { return $this->builder; }

    private function hydrate(array $row): Model
    {
        $class = $this->modelClass;
        return new $class($row);
    }

    /** @param list<Model> $models */
    private function eagerLoad(array $models): void
    {
        if (!$models || !$this->with) return;
        foreach ($this->with as $relationName) {
            $prototype = $models[0];
            $relation = $prototype->relation($relationName);
            if ($relation instanceof HasMany || $relation instanceof BelongsTo) {
                $relation->eagerLoad($models, $relationName);
                continue;
            }
            throw new \RuntimeException("Relation {$relationName} on {$this->modelClass} cannot be eager loaded.");
        }
    }
}

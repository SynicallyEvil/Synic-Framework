<?php

namespace Synic\Packages\Orm\Relations;

use Synic\Core\Database\Model;

/** One-to-many relation with lazy and batched eager-loading support. */
final class HasMany
{
    public function __construct(
        private string $related,
        private string $foreignKey,
        private string $localKey,
        private mixed $localValue
    ) {}

    /** @return list<Model> */
    public function get(): array
    {
        $class = $this->related;
        if ($this->localValue === null) return [];
        return $class::query()->where($this->foreignKey, $this->localValue)->get();
    }

    /** @param list<Model> $parents */
    public function eagerLoad(array $parents, string $relationName): void
    {
        $keys = array_values(array_unique(array_filter(array_map(fn(Model $m) => $m->getAttribute($this->localKey), $parents), fn($v) => $v !== null)));
        if (!$keys) { foreach ($parents as $parent) $parent->setRelation($relationName, []); return; }
        $class = $this->related;
        $children = $class::query()->whereIn($this->foreignKey, $keys)->get();
        $groups = [];
        foreach ($children as $child) $groups[(string)$child->getAttribute($this->foreignKey)][] = $child;
        foreach ($parents as $parent) $parent->setRelation($relationName, $groups[(string)$parent->getAttribute($this->localKey)] ?? []);
    }
}

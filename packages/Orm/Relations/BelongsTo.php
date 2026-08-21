<?php

namespace Synic\Packages\Orm\Relations;

use Synic\Core\Database\Model;

/** Inverse relation with lazy and batched eager-loading support. */
final class BelongsTo
{
    public function __construct(
        private string $related,
        private string $foreignKey,
        private string $ownerKey,
        private mixed $foreignValue
    ) {}

    public function get(): ?Model
    {
        $class = $this->related;
        if ($this->foreignValue === null) return null;
        if ($this->ownerKey === $class::primaryKeyName()) return $class::find($this->foreignValue);
        return $class::query()->where($this->ownerKey, $this->foreignValue)->first();
    }

    /** @param list<Model> $children */
    public function eagerLoad(array $children, string $relationName): void
    {
        $ids = array_values(array_unique(array_filter(array_map(fn(Model $m) => $m->getAttribute($this->foreignKey), $children), fn($v) => $v !== null)));
        if (!$ids) { foreach ($children as $child) $child->setRelation($relationName, null); return; }
        $class = $this->related;
        $owners = $class::query()->whereIn($this->ownerKey, $ids)->get();
        $map = [];
        foreach ($owners as $owner) $map[(string)$owner->getAttribute($this->ownerKey)] = $owner;
        foreach ($children as $child) $child->setRelation($relationName, $map[(string)$child->getAttribute($this->foreignKey)] ?? null);
    }
}

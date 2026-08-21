<?php

namespace Synic\Packages\Admin;

use InvalidArgumentException;
use Synic\Core\Database\Model;
use Synic\Core\Support\Validator;

/**
 * Metadata-driven CRUD resource.
 *
 * Applications own authorization and field definitions. Synic owns safe query
 * construction, validation, pagination, and model persistence.
 */
abstract class AdminResource
{
    /** @var class-string<Model> */
    protected string $model;
    protected int $perPage = 25;

    public function modelClass(): string { return $this->model; }
    public function title(): string { return preg_replace('/Resource$/', '', (new \ReflectionClass($this))->getShortName()); }
    /** @return list<AdminField> */
    public function fields(): array { return [AdminField::make('id')->readonly()]; }
    public function can(string $action, mixed $user = null, ?Model $record = null): bool { return true; }

    /** @return array{data:list<Model>,page:int,per_page:int,total:int,last_page:int} */
    public function index(array $query = []): array
    {
        $model = $this->model;
        $builder = $model::query();
        $search = trim((string)($query['q'] ?? ''));
        if ($search !== '') {
            $columns = array_map(fn(AdminField $f) => $f->name, array_filter($this->fields(), fn(AdminField $f) => $f->searchable));
            if ($columns) $builder->raw()->whereLikeAny($columns, $search);
        }
        $sort = (string)($query['sort'] ?? '');
        $direction = strtolower((string)($query['direction'] ?? 'asc')) === 'desc' ? 'desc' : 'asc';
        $sortable = array_map(fn(AdminField $f) => $f->name, array_filter($this->fields(), fn(AdminField $f) => $f->sortable));
        if ($sort !== '' && in_array($sort, $sortable, true)) $builder->orderBy($sort, $direction);
        $page = max(1, (int)($query['page'] ?? 1));
        return $builder->paginate($page, $this->perPage);
    }

    public function find(int|string $id): ?Model { $model = $this->model; return $model::find($id); }

    public function createRecord(array $input, mixed $user = null): Model
    {
        if (!$this->can('create', $user)) throw new \RuntimeException('Admin action forbidden.');
        $model = $this->model;
        return $model::create($this->validated($input, false));
    }

    public function updateRecord(Model $record, array $input, mixed $user = null): Model
    {
        if (!$this->can('update', $user, $record)) throw new \RuntimeException('Admin action forbidden.');
        $record->fill($this->validated($input, true))->save();
        return $record;
    }

    public function deleteRecord(Model $record, mixed $user = null): bool
    {
        if (!$this->can('delete', $user, $record)) throw new \RuntimeException('Admin action forbidden.');
        return $record->delete();
    }

    public function validated(array $input, bool $updating = false): array
    {
        $data = [];
        $rules = [];
        foreach ($this->fields() as $field) {
            if ($field->readonly || !$field->showOnForm) continue;
            if (array_key_exists($field->name, $input)) $data[$field->name] = $input[$field->name];
            if ($field->rules) $rules[$field->name] = implode('|', $field->rules);
        }
        if ($rules) Validator::validate($data, $rules);
        if (!$data && !$updating) throw new InvalidArgumentException('No writable admin fields were submitted.');
        return $data;
    }

    /** Backward-compatible limited row helper. */
    public function rows(int $limit = 100): array { $model = $this->model; return $model::query()->limit($limit)->get(); }
}

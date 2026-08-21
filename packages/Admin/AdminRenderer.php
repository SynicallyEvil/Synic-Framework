<?php

namespace Synic\Packages\Admin;

use Synic\Core\Database\Model;

/** Dependency-free HTML renderer for Synic Admin resources. */
final class AdminRenderer
{
    public function index(AdminRegistry $registry): string
    {
        $cards = '';
        foreach ($registry->all() as $slug => $resource) {
            $cards .= '<li><a href="'.htmlspecialchars(url('/admin/'.$slug)).'"><strong>'.htmlspecialchars($resource->title()).'</strong></a> <code>'.htmlspecialchars($slug).'</code></li>';
        }
        return '<h1>Synic Admin</h1><p>Registered resources:</p><ul>'.$cards.'</ul>';
    }

    public function table(AdminResource $resource, array $query = []): string
    {
        $result = $resource->index($query);
        $fields = array_values(array_filter($resource->fields(), fn(AdminField $f) => $f->showOnIndex));
        $head = '';
        foreach ($fields as $field) {
            $label = htmlspecialchars($field->label);
            if ($field->sortable) {
                $direction = (($query['sort'] ?? '') === $field->name && ($query['direction'] ?? 'asc') === 'asc') ? 'desc' : 'asc';
                $href = url(request()->path(), array_merge($query, ['sort'=>$field->name,'direction'=>$direction,'page'=>1]));
                $label = '<a href="'.htmlspecialchars($href).'">'.$label.'</a>';
            }
            $head .= '<th>'.$label.'</th>';
        }
        $head .= '<th>Actions</th>';
        $rows = '';
        foreach ($result['data'] as $record) {
            $rows .= '<tr>';
            foreach ($fields as $field) $rows .= '<td>'.htmlspecialchars($this->value($record, $field->name)).'</td>';
            $id = $record instanceof Model ? $record->getKey() : null;
            $rows .= '<td>'.($id === null ? '' : '<a href="'.htmlspecialchars(url('/admin/'.rawurlencode($this->slugFor($resource)).'/'.$id.'/edit')).'">Edit</a>').'</td></tr>';
        }
        $search = htmlspecialchars((string)($query['q'] ?? ''), ENT_QUOTES, 'UTF-8');
        $pager = '<p>Page '.(int)$result['page'].' of '.(int)$result['last_page'].' · '.(int)$result['total'].' records</p>';
        return '<h1>'.htmlspecialchars($resource->title()).'</h1><form method="GET"><input name="q" value="'.$search.'" placeholder="Search"><button>Search</button></form><p><a href="'.htmlspecialchars(url('/admin/'.$this->slugFor($resource).'/create')).'">Create</a></p><table><thead><tr>'.$head.'</tr></thead><tbody>'.$rows.'</tbody></table>'.$pager;
    }

    public function form(AdminResource $resource, string $action, ?Model $record = null, string $method = 'POST'): string
    {
        $html = '<h1>'.htmlspecialchars(($record ? 'Edit ' : 'Create ').$resource->title()).'</h1><form method="POST" action="'.htmlspecialchars(url($action)).'">'.csrf_field();
        if (!in_array(strtoupper($method), ['GET','POST'], true)) $html .= '<input type="hidden" name="_method" value="'.htmlspecialchars(strtoupper($method)).'">';
        foreach ($resource->fields() as $field) {
            if (!$field->showOnForm || $field->readonly) continue;
            $value = $record?->getAttribute($field->name, '') ?? '';
            $html .= '<p><label>'.htmlspecialchars($field->label).'<br>'.$this->input($field, $value).'</label></p>';
        }
        return $html.'<button type="submit">Save</button></form>';
    }

    private function input(AdminField $field, mixed $value): string
    {
        $name = htmlspecialchars($field->name, ENT_QUOTES, 'UTF-8');
        if ($field->type === 'select') {
            $html = '<select name="'.$name.'">';
            foreach ($field->options as $optionValue => $label) $html .= '<option value="'.htmlspecialchars((string)$optionValue).'"'.((string)$value === (string)$optionValue ? ' selected' : '').'>'.htmlspecialchars((string)$label).'</option>';
            return $html.'</select>';
        }
        return '<input type="'.htmlspecialchars($field->type).'" name="'.$name.'" value="'.htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8').'">';
    }

    private function value(mixed $row, string $field): string
    {
        $value = $row instanceof Model ? $row->getAttribute($field, '') : (is_array($row) ? ($row[$field] ?? '') : ($row->{$field} ?? ''));
        if (is_bool($value)) return $value ? 'Yes' : 'No';
        if (is_array($value)) return json_encode($value, JSON_UNESCAPED_SLASHES) ?: '';
        return (string)$value;
    }

    private function slugFor(AdminResource $resource): string
    {
        return strtolower(preg_replace('/(?<!^)[A-Z]/', '-$0', $resource->title()));
    }
}

<?php

namespace Synic\Packages\Admin;

/**
 * Metadata describing a field in Admin tables and forms.
 *
 * Fields stay framework-neutral: the renderer decides HTML while resources
 * decide validation, visibility, sorting, searching, and select options.
 */
final class AdminField
{
    public array $rules = [];
    public array $options = [];
    public bool $showOnIndex = true;
    public bool $showOnForm = true;

    public function __construct(
        public string $name,
        public string $label,
        public string $type = 'text',
        public bool $sortable = true,
        public bool $searchable = true,
        public bool $readonly = false
    ) {}

    public static function make(string $name, ?string $label = null, string $type = 'text'): self
    {
        return new self($name, $label ?? ucwords(str_replace('_', ' ', $name)), $type);
    }

    public function readonly(bool $value = true): self { $this->readonly = $value; return $this; }
    public function searchable(bool $value = true): self { $this->searchable = $value; return $this; }
    public function sortable(bool $value = true): self { $this->sortable = $value; return $this; }
    public function rules(string ...$rules): self { $this->rules = $rules; return $this; }
    public function options(array $options): self { $this->options = $options; $this->type = 'select'; return $this; }
    public function onlyOnForms(): self { $this->showOnIndex = false; return $this; }
    public function onlyOnIndex(): self { $this->showOnForm = false; return $this; }
}

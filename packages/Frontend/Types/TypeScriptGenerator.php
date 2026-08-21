<?php

namespace Synic\Packages\Frontend\Types;

/** Generates TypeScript interfaces from simple PHP field schemas. */
final class TypeScriptGenerator
{
    /** @param array<string,string> $fields */
    public function interface(string $name, array $fields): string
    {
        $lines = ["export interface {$name} {"];
        foreach ($fields as $field => $type) {
            $lines[] = '  ' . $field . ': ' . $this->map($type) . ';';
        }
        $lines[] = '}';
        return implode("\n", $lines) . "\n";
    }

    private function map(string $type): string
    {
        return match (strtolower($type)) {
            'int', 'integer', 'float', 'double', 'number' => 'number',
            'bool', 'boolean' => 'boolean',
            'array', 'list' => 'unknown[]',
            'object' => 'Record<string, unknown>',
            'mixed', 'unknown' => 'unknown',
            default => 'string',
        };
    }
}

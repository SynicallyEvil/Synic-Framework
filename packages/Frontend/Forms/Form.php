<?php

namespace Synic\Packages\Frontend\Forms;

/**
 * Accessible HTML form helpers for server-rendered applications.
 * All labels/values are escaped and CSRF is emitted automatically for POST.
 */
final class Form
{
    public static function open(string $action, string $method = 'POST', array $attributes = []): string
    {
        $method = strtoupper($method);
        $browserMethod = in_array($method, ['GET', 'POST'], true) ? $method : 'POST';
        $resolvedAction = preg_match('#^(?:https?:)?//#i', $action) ? $action : url($action);
        $html = '<form action="' . self::e($resolvedAction) . '" method="' . strtolower($browserMethod) . '"' . self::attributes($attributes) . '>';
        if ($method !== $browserMethod) $html .= '<input type="hidden" name="_method" value="' . self::e($method) . '">';
        if ($browserMethod === 'POST') $html .= csrf_field();
        return $html;
    }

    public static function input(string $name, mixed $value = '', string $type = 'text', array $attributes = []): string
    {
        return '<input name="' . self::e($name) . '" type="' . self::e($type) . '" value="' . self::e((string)$value) . '"' . self::attributes($attributes) . '>';
    }

    public static function close(): string { return '</form>'; }

    private static function attributes(array $attributes): string
    {
        $html = '';
        foreach ($attributes as $key => $value) {
            if ($value === false || $value === null) continue;
            $html .= ' ' . self::e((string)$key);
            if ($value !== true) $html .= '="' . self::e((string)$value) . '"';
        }
        return $html;
    }

    private static function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
}

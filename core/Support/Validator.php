<?php

namespace Synic\Core\Support;

/** Small validation engine with extensible rule handling. */
final class Validator
{
    public static function validate(array $data, array $rules): array
    {
        $errors = [];
        foreach ($rules as $field => $ruleString) {
            $value = $data[$field] ?? null;
            foreach (explode('|', $ruleString) as $rule) {
                [$name, $arg] = array_pad(explode(':', $rule, 2), 2, null);
                $failed = match ($name) {
                    'required' => $value === null || $value === '',
                    'email' => $value !== null && filter_var($value, FILTER_VALIDATE_EMAIL) === false,
                    'min' => $value !== null && (function_exists('mb_strlen') ? mb_strlen((string)$value) : strlen((string)$value)) < (int)$arg,
                    'max' => $value !== null && (function_exists('mb_strlen') ? mb_strlen((string)$value) : strlen((string)$value)) > (int)$arg,
                    default => false,
                };
                if ($failed) $errors[$field][] = "The {$field} field failed the {$name} rule.";
            }
        }
        if ($errors) throw new \InvalidArgumentException(json_encode($errors));
        return $data;
    }
}

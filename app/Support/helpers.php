<?php

use Illuminate\Support\Str;
use Illuminate\Support\ViewErrorBag;

if (! function_exists('form_error_id')) {
    function form_error_id(string $name): string
    {
        return Str::of($name)
            ->replace(['[', ']'], ['-', ''])
            ->slug('-')
            ->append('-error')
            ->toString();
    }
}

if (! function_exists('form_control_attrs')) {
    /**
     * Atributos de acessibilidade para inputs/selects/textareas.
     */
    function form_control_attrs(string $name, bool $required = false, ?ViewErrorBag $errors = null): string
    {
        $errors ??= session()->get('errors') ?? new ViewErrorBag([]);
        $parts = [];

        if ($required) {
            $parts[] = 'required';
            $parts[] = 'aria-required="true"';
        }

        if ($errors->has($name)) {
            $parts[] = 'aria-invalid="true"';
            $parts[] = 'aria-describedby="'.e(form_error_id($name)).'"';
        }

        return implode(' ', $parts);
    }
}

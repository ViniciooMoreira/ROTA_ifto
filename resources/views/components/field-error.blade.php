@props(['name'])

@error($name)
    <p
        id="{{ form_error_id($name) }}"
        class="field-error"
        role="alert"
        {{ $attributes }}
    >{{ $message }}</p>
@enderror

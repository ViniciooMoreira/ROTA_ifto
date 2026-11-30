@props([
    'action',
    'type',
    'name',
    'button' => 'Excluir',
])

<form
    method="POST"
    action="{{ $action }}"
    data-confirm-delete
    data-confirm-type="{{ $type }}"
    data-confirm-name="{{ $name }}"
    {{ $attributes }}
>
    @csrf
    @method('DELETE')
    <button type="submit" class="button button--danger">{{ $button }}</button>
</form>

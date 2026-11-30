@extends('layouts.app')

@section('title', 'Editar cidade — '.$city->name)

@section('content')
    @php
        $mapMode = (string) old('campus_map_mode', $city->campus_map_mode ?: \App\Models\Event::CAMPUS_MAP_NONE);
    @endphp

    <p><a href="{{ route('cities.show', $city) }}" class="text-link">Voltar para {{ $city->name }}</a></p>

    <h1 class="mb-6 text-3xl font-semibold with-space">Editar cidade</h1>
    <form method="POST" action="{{ route('cities.update', $city) }}" enctype="multipart/form-data" class="max-w-2xl rounded border border-stone-200 bg-white p-5" novalidate>
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label for="city-name" class="block font-medium mb-1">Nome da cidade <x-required-mark /></label>
            <input id="city-name" type="text" name="name" value="{{ old('name', $city->name) }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('name', true, $errors) !!}>
            <x-field-error name="name" />
        </div>
        <div class="mb-4">
            <label for="city-campus-address" class="block font-medium mb-1">Endereço do campus <x-required-mark /></label>
            <input id="city-campus-address" type="text" name="campus_address" value="{{ old('campus_address', $city->campus_address) }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('campus_address', true, $errors) !!}>
            <x-field-error name="campus_address" />
        </div>
        <div class="mb-4">
            <label for="city-campus-map-mode" class="block font-medium mb-1">Mapa padrão dos blocos do campus</label>
            <select id="city-campus-map-mode" name="campus_map_mode" class="w-full rounded border px-3 py-2" {!! form_control_attrs('campus_map_mode', false, $errors) !!}>
                @foreach (\App\Models\Event::campusMapOptions() as $value => $label)
                    <option value="{{ $value }}" @selected($mapMode === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <x-field-error name="campus_map_mode" />
        </div>
        <div class="mb-6">
            <label for="city-campus-map-upload" class="block font-medium mb-1">Enviar outra imagem do mapa do campus (opcional, JPG/PNG até 5 MB)</label>
            <input id="city-campus-map-upload" type="file" name="campus_map_upload" accept="image/*" class="w-full rounded border px-3 py-2" {!! form_control_attrs('campus_map_upload', false, $errors) !!}>
            @if ($city->showsCustomCampusMap())
                <p class="muted text-sm mt-1">Mapa atual: <a href="{{ $city->campusMapImageUrl() }}" class="text-link" target="_blank" rel="noopener noreferrer">ver imagem</a></p>
            @endif
            <x-field-error name="campus_map_upload" />
        </div>
        <button type="submit" class="button">Atualizar cidade</button>
    </form>
@endsection

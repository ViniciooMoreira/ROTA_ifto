@extends('layouts.app')

@section('title', 'Nova cidade — Rota IFTO')

@section('content')
    @php
        $mapMode = (string) old('campus_map_mode', \App\Models\Event::CAMPUS_MAP_NONE);
    @endphp

    <p><a href="{{ route('cities.index') }}" class="text-link">Voltar para Cidades</a></p>

    <h1 class="mb-6 text-3xl font-semibold with-space">Nova cidade / campus</h1>
    <form method="POST" action="{{ route('cities.store') }}" enctype="multipart/form-data" class="max-w-2xl rounded border border-stone-200 bg-white p-5" novalidate>
        @csrf
        <div class="mb-4">
            <label for="city-name" class="block font-medium mb-1">Nome da cidade <x-required-mark /></label>
            <input id="city-name" type="text" name="name" placeholder="Ex.: Paraíso do Tocantins - TO" value="{{ old('name') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('name', true, $errors) !!}>
            <x-field-error name="name" />
        </div>
        <div class="mb-4">
            <label for="city-campus-address" class="block font-medium mb-1">Endereço do campus <x-required-mark /></label>
            <input id="city-campus-address" type="text" name="campus_address" placeholder="Ex.: IFTO Campus Paraíso, BR-153, KM 480" value="{{ old('campus_address') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('campus_address', true, $errors) !!}>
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
            <label for="city-campus-map-upload" class="block font-medium mb-1">Enviar imagem do mapa do campus (opcional, JPG/PNG até 5 MB)</label>
            <input id="city-campus-map-upload" type="file" name="campus_map_upload" accept="image/*" class="w-full rounded border px-3 py-2" {!! form_control_attrs('campus_map_upload', false, $errors) !!}>
            <x-field-error name="campus_map_upload" />
        </div>
        <button type="submit" class="button">Salvar cidade</button>
    </form>
@endsection

@extends('layouts.app')

@section('title', 'Editar evento — Rota IFTO')

@section('content')
    @php
        $isActive = (string) old('is_active', $event->exists ? ($event->is_active ? '1' : '0') : '1');
        $mapMode = (string) old('campus_map_mode', $event->campus_map_mode ?: \App\Models\Event::CAMPUS_MAP_PARAISO);
        $selectedCityId = (string) old('city_id', $event->city_id ?? '');
    @endphp

    <h1 class="mb-6 text-3xl font-semibold">Editar evento</h1>
    <form method="POST" action="{{ route('events.update', $event) }}" enctype="multipart/form-data" class="max-w-2xl rounded border border-stone-200 bg-white p-5" novalidate>
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label for="event-name" class="block font-medium mb-1">Nome <x-required-mark /></label>
            <input id="event-name" type="text" name="name" value="{{ old('name', $event->name ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('name', true, $errors) !!}>
            <x-field-error name="name" />
        </div>
        <div class="mb-4">
            <div class="flex items-center justify-between gap-2 mb-1">
                <label class="block font-medium" for="event-city-select">Cidade cadastrada</label>
                <a href="{{ route('cities.create') }}" class="text-link text-sm">+ Nova cidade</a>
            </div>
            <select id="event-city-select" name="city_id" class="w-full rounded border px-3 py-2" {!! form_control_attrs('city_id', false, $errors) !!}>
                <option value="">Sem vínculo de cidade cadastrada</option>
                @foreach ($cities ?? [] as $cityOption)
                    <option value="{{ $cityOption->id }}" @selected($selectedCityId === (string) $cityOption->id)>
                        {{ $cityOption->name }} ({{ $cityOption->establishments_count }} locais)
                    </option>
                @endforeach
            </select>
            <x-field-error name="city_id" />
        </div>
        <div class="mb-4">
            <label for="event-city-input" class="block font-medium mb-1">Cidade</label>
            <input id="event-city-input" type="text" name="city" value="{{ old('city', $event->city ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('city', false, $errors) !!}>
            <x-field-error name="city" />
        </div>
        <div class="mb-4">
            <label for="event-start-date" class="block font-medium mb-1">Data de início <x-required-mark /></label>
            <input id="event-start-date" type="date" name="start_date" value="{{ old('start_date', $event->start_date?->toDateString() ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('start_date', true, $errors) !!}>
            <x-field-error name="start_date" />
        </div>
        <div class="mb-4">
            <label for="event-end-date" class="block font-medium mb-1">Data de término <x-required-mark /></label>
            <input id="event-end-date" type="date" name="end_date" value="{{ old('end_date', $event->end_date?->toDateString() ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('end_date', true, $errors) !!}>
            <x-field-error name="end_date" />
        </div>
        <div class="mb-4">
            <label for="event-location-input" class="block font-medium mb-1">Endereço do local <x-required-mark /></label>
            <input id="event-location-input" type="text" name="location_address" value="{{ old('location_address', $event->location_address ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('location_address', true, $errors) !!}>
            <x-field-error name="location_address" />
        </div>
        <div class="mb-4">
            <label for="event-is-active" class="block font-medium mb-1">Situação</label>
            <select id="event-is-active" name="is_active" class="w-full rounded border px-3 py-2" {!! form_control_attrs('is_active', false, $errors) !!}>
                <option value="1" @selected($isActive === '1')>Ativo</option>
                <option value="0" @selected($isActive === '0')>Inativo</option>
            </select>
            <x-field-error name="is_active" />
        </div>
        <div class="mb-4">
            <label for="event-banner-upload" class="block font-medium mb-1">Banner / Foto de capa do evento (opcional, JPG/PNG até 5 MB)</label>
            <input id="event-banner-upload" type="file" name="banner_upload" accept="image/*" class="w-full rounded border px-3 py-2" {!! form_control_attrs('banner_upload', false, $errors) !!}>
            @if ($event->bannerImageUrl())
                <p class="muted text-sm mt-1">Banner atual: <a href="{{ $event->bannerImageUrl() }}" class="text-link" target="_blank" rel="noopener noreferrer">ver imagem</a></p>
            @endif
            <x-field-error name="banner_upload" />
        </div>
        <div class="mb-4">
            <label for="event-campus-map-mode" class="block font-medium mb-1">Mapa dos blocos do campus</label>
            <select id="event-campus-map-mode" name="campus_map_mode" class="w-full rounded border px-3 py-2" {!! form_control_attrs('campus_map_mode', false, $errors) !!}>
                @foreach (\App\Models\Event::campusMapOptions() as $value => $label)
                    <option value="{{ $value }}" @selected($mapMode === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <x-field-error name="campus_map_mode" />
        </div>
        <div class="mb-4">
            <label for="event-campus-map-upload" class="block font-medium mb-1">Enviar outra imagem de mapa (opcional, JPG/PNG até 5 MB)</label>
            <input id="event-campus-map-upload" type="file" name="campus_map_upload" accept="image/*" class="w-full rounded border px-3 py-2" {!! form_control_attrs('campus_map_upload', false, $errors) !!}>
            @if ($event->showsCustomCampusMap())
                <p class="muted text-sm mt-1">Mapa personalizado atual: <a href="{{ $event->campusMapImageUrl() }}" class="text-link" target="_blank" rel="noopener noreferrer">ver imagem</a></p>
            @endif
            <x-field-error name="campus_map_upload" />
        </div>
        <button type="submit" class="button">Atualizar</button>
    </form>
@endsection
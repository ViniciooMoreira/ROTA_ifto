@extends('layouts.app')

@section('title', 'Editar evento — Rota IFTO')

@section('content')
    @php
        $isActive = (string) old('is_active', $event->exists ? ($event->is_active ? '1' : '0') : '1');
        $mapMode = (string) old('campus_map_mode', $event->campus_map_mode ?: \App\Models\Event::CAMPUS_MAP_PARAISO);
        $selectedCityId = (string) old('city_id', $event->city_id ?? '');
    @endphp

    <h1 class="mb-6 text-3xl font-semibold">Editar evento</h1>
    <form method="POST" action="{{ route('events.update', $event) }}" enctype="multipart/form-data" class="max-w-2xl rounded border border-stone-200 bg-white p-5">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block font-medium mb-1">Nome</label>
            <input type="text" name="name" value="{{ old('name', $event->name ?? '') }}" class="w-full rounded border px-3 py-2">
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <div class="flex items-center justify-between gap-2 mb-1">
                <label class="block font-medium" for="event-city-select">Cidade cadastrada</label>
                <a href="{{ route('cities.create') }}" class="text-link text-sm">+ Nova cidade</a>
            </div>
            <select id="event-city-select" name="city_id" class="w-full rounded border px-3 py-2">
                <option value="">Sem vínculo de cidade cadastrada</option>
                @foreach ($cities ?? [] as $cityOption)
                    <option value="{{ $cityOption->id }}" @selected($selectedCityId === (string) $cityOption->id)>
                        {{ $cityOption->name }} ({{ $cityOption->establishments_count }} locais)
                    </option>
                @endforeach
            </select>
            @error('city_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Cidade</label>
            <input type="text" name="city" value="{{ old('city', $event->city ?? '') }}" class="w-full rounded border px-3 py-2">
            @error('city') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Data de início</label>
            <input type="date" name="start_date" value="{{ old('start_date', $event->start_date?->toDateString() ?? '') }}" class="w-full rounded border px-3 py-2">
            @error('start_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Data de término</label>
            <input type="date" name="end_date" value="{{ old('end_date', $event->end_date?->toDateString() ?? '') }}" class="w-full rounded border px-3 py-2">
            @error('end_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Endereço do local</label>
            <input type="text" name="location_address" value="{{ old('location_address', $event->location_address ?? '') }}" class="w-full rounded border px-3 py-2">
            @error('location_address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Situação</label>
            <select name="is_active" class="w-full rounded border px-3 py-2">
                <option value="1" @selected($isActive === '1')>Ativo</option>
                <option value="0" @selected($isActive === '0')>Inativo</option>
            </select>
            @error('is_active') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Banner / Foto de capa do evento (opcional, JPG/PNG até 5 MB)</label>
            <input type="file" name="banner_upload" accept="image/*" class="w-full rounded border px-3 py-2">
            @if ($event->bannerImageUrl())
                <p class="muted text-sm mt-1">Banner atual: <a href="{{ $event->bannerImageUrl() }}" class="text-link" target="_blank" rel="noopener noreferrer">ver imagem</a></p>
            @endif
            @error('banner_upload') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Mapa dos blocos do campus</label>
            <select name="campus_map_mode" class="w-full rounded border px-3 py-2">
                @foreach (\App\Models\Event::campusMapOptions() as $value => $label)
                    <option value="{{ $value }}" @selected($mapMode === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('campus_map_mode') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Enviar outra imagem de mapa (opcional, JPG/PNG até 5 MB)</label>
            <input type="file" name="campus_map_upload" accept="image/*" class="w-full rounded border px-3 py-2">
            @if ($event->showsCustomCampusMap())
                <p class="muted text-sm mt-1">Mapa personalizado atual: <a href="{{ $event->campusMapImageUrl() }}" class="text-link" target="_blank" rel="noopener noreferrer">ver imagem</a></p>
            @endif
            @error('campus_map_upload') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <button type="submit" class="button">Atualizar</button>
    </form>
@endsection

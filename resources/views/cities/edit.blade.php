@extends('layouts.app')

@section('title', 'Editar cidade — '.$city->name)

@section('content')
    @php
        $mapMode = (string) old('campus_map_mode', $city->campus_map_mode ?: \App\Models\Event::CAMPUS_MAP_NONE);
    @endphp

    <p><a href="{{ route('cities.show', $city) }}" class="text-link">Voltar para {{ $city->name }}</a></p>

    <h1 class="mb-6 text-3xl font-semibold with-space">Editar cidade</h1>
    <form method="POST" action="{{ route('cities.update', $city) }}" enctype="multipart/form-data" class="max-w-2xl rounded border border-stone-200 bg-white p-5">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block font-medium mb-1">Nome da cidade</label>
            <input type="text" name="name" value="{{ old('name', $city->name) }}" class="w-full rounded border px-3 py-2" required>
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Endereço do campus</label>
            <input type="text" name="campus_address" value="{{ old('campus_address', $city->campus_address) }}" class="w-full rounded border px-3 py-2" required>
            @error('campus_address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Mapa padrão dos blocos do campus</label>
            <select name="campus_map_mode" class="w-full rounded border px-3 py-2">
                @foreach (\App\Models\Event::campusMapOptions() as $value => $label)
                    <option value="{{ $value }}" @selected($mapMode === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('campus_map_mode') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-6">
            <label class="block font-medium mb-1">Enviar outra imagem do mapa do campus (opcional, JPG/PNG até 5 MB)</label>
            <input type="file" name="campus_map_upload" accept="image/*" class="w-full rounded border px-3 py-2">
            @if ($city->showsCustomCampusMap())
                <p class="muted text-sm mt-1">Mapa atual: <a href="{{ $city->campusMapImageUrl() }}" class="text-link" target="_blank" rel="noopener noreferrer">ver imagem</a></p>
            @endif
            @error('campus_map_upload') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <button type="submit" class="button">Atualizar cidade</button>
    </form>
@endsection

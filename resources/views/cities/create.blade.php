@extends('layouts.app')

@section('title', 'Nova cidade — Rota IFTO')

@section('content')
    @php
        $mapMode = (string) old('campus_map_mode', \App\Models\Event::CAMPUS_MAP_NONE);
    @endphp

    <p><a href="{{ route('cities.index') }}" class="text-link">Voltar para Cidades</a></p>

    <h1 class="mb-6 text-3xl font-semibold with-space">Nova cidade / campus</h1>
    <form method="POST" action="{{ route('cities.store') }}" enctype="multipart/form-data" class="max-w-2xl rounded border border-stone-200 bg-white p-5">
        @csrf
        <div class="mb-4">
            <label class="block font-medium mb-1">Nome da cidade</label>
            <input type="text" name="name" placeholder="Ex.: Paraíso do Tocantins - TO" value="{{ old('name') }}" class="w-full rounded border px-3 py-2" required>
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Endereço do campus</label>
            <input type="text" name="campus_address" placeholder="Ex.: IFTO Campus Paraíso, BR-153, KM 480" value="{{ old('campus_address') }}" class="w-full rounded border px-3 py-2" required>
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
            <label class="block font-medium mb-1">Enviar imagem do mapa do campus (opcional, JPG/PNG até 5 MB)</label>
            <input type="file" name="campus_map_upload" accept="image/*" class="w-full rounded border px-3 py-2">
            @error('campus_map_upload') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <button type="submit" class="button">Salvar cidade</button>
    </form>
@endsection

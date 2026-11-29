@extends('layouts.app')

@section('title', 'Nova programação — '.$event->name)

@section('content')
    <p>
        <a href="{{ route('events.guide', $event) }}#programacao" class="text-link">Voltar ao guia de {{ $event->name }}</a>
    </p>

    <h1 class="mb-6 text-3xl font-semibold with-space">Nova programação</h1>
    <p class="muted mb-4">Evento: <strong>{{ $event->name }}</strong></p>

    <form method="POST" action="{{ route('events.schedules.store', $event) }}" class="max-w-2xl rounded border border-stone-200 bg-white p-5">
        @csrf
        <div class="mb-4">
            <label class="block font-medium mb-1">Título da atividade</label>
            <input type="text" name="title" placeholder="Ex.: Palestra de Abertura, Oficina de Robótica ou Futsal Masculino" value="{{ old('title', $schedule->title ?? '') }}" class="w-full rounded border px-3 py-2" required>
            @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Palestrante / Responsável (opcional)</label>
            <input type="text" name="speaker" placeholder="Ex.: Prof. Me. João Silva" value="{{ old('speaker', $schedule->speaker ?? '') }}" class="w-full rounded border px-3 py-2">
            @error('speaker') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Categoria / Tipo</label>
            <input type="text" name="sport" list="sport-options" placeholder="Ex.: Geral, Palestra, Oficina, Minicurso, Futsal, Vôlei..." value="{{ old('sport', $schedule->sport ?? 'Geral') }}" class="w-full rounded border px-3 py-2" required>
            <datalist id="sport-options">
                <option value="Geral"></option>
                <option value="Palestra"></option>
                <option value="Oficina"></option>
                <option value="Minicurso"></option>
                <option value="Mesa-Redonda"></option>
                <option value="Apresentação Oral"></option>
                <option value="Pôster"></option>
                <option value="Cultural"></option>
                <option value="Futsal"></option>
                <option value="Vôlei"></option>
                <option value="Vôlei de Areia"></option>
                <option value="Handebol"></option>
                <option value="Basquete"></option>
                <option value="Tênis de Mesa"></option>
                <option value="Xadrez"></option>
            </datalist>
            @error('sport') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Data</label>
            <input type="date" name="day_date" value="{{ old('day_date', $schedule->day_date?->toDateString() ?? '') }}" class="w-full rounded border px-3 py-2" required>
            @error('day_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4 grid grid-cols-2 gap-3">
            <div>
                <label class="block font-medium mb-1">Início</label>
                <input type="time" name="start_time" value="{{ old('start_time', $schedule->start_time ?? '08:00') }}" class="w-full rounded border px-3 py-2" required>
                @error('start_time') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block font-medium mb-1">Término</label>
                <input type="time" name="end_time" value="{{ old('end_time', $schedule->end_time ?? '12:00') }}" class="w-full rounded border px-3 py-2" required>
                @error('end_time') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Local</label>
            <input type="text" name="venue_name" placeholder="Ex.: IFTO Campus Paraíso" value="{{ old('venue_name', $schedule->venue_name ?? '') }}" class="w-full rounded border px-3 py-2" required>
            @error('venue_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Sala / Bloco (opcional)</label>
            <input type="text" name="room" placeholder="Ex.: Auditório, Bloco F · Sala 04, Ginásio Poliesportivo" value="{{ old('room', $schedule->room ?? '') }}" class="w-full rounded border px-3 py-2">
            @error('room') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Endereço do local</label>
            <input type="text" name="venue_address" value="{{ old('venue_address', $schedule->venue_address ?? '') }}" class="w-full rounded border px-3 py-2" required>
            @error('venue_address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Link do Google Maps (opcional)</label>
            <input type="url" name="venue_maps_url" placeholder="https://www.google.com/maps/..." value="{{ old('venue_maps_url', $schedule->venue_maps_url ?? '') }}" class="w-full rounded border px-3 py-2">
            @error('venue_maps_url') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <button type="submit" class="button">Salvar programação</button>
    </form>
@endsection

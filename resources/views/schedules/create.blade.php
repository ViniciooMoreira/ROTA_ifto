@extends('layouts.app')

@section('title', 'Nova programação — '.$event->name)

@section('content')
    <p>
        <a href="{{ route('events.guide', $event) }}#programacao" class="text-link">Voltar ao guia de {{ $event->name }}</a>
    </p>

    <h1 class="mb-6 text-3xl font-semibold with-space">Nova programação</h1>
    <p class="muted mb-4">Evento: <strong>{{ $event->name }}</strong></p>

    <form method="POST" action="{{ route('events.schedules.store', $event) }}" class="max-w-2xl rounded border border-stone-200 bg-white p-5" novalidate>
        @csrf
        <div class="mb-4">
            <label for="schedule-title" class="block font-medium mb-1">Título da atividade <x-required-mark /></label>
            <input id="schedule-title" type="text" name="title" placeholder="Ex.: Palestra de Abertura, Oficina de Robótica ou Futsal Masculino" value="{{ old('title', $schedule->title ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('title', true, $errors) !!}>
            <x-field-error name="title" />
        </div>
        <div class="mb-4">
            <label for="schedule-speaker" class="block font-medium mb-1">Palestrante / Responsável (opcional)</label>
            <input id="schedule-speaker" type="text" name="speaker" placeholder="Ex.: Prof. Me. João Silva" value="{{ old('speaker', $schedule->speaker ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('speaker', false, $errors) !!}>
            <x-field-error name="speaker" />
        </div>
        <div class="mb-4">
            <label for="schedule-sport" class="block font-medium mb-1">Categoria / Tipo <x-required-mark /></label>
            <input id="schedule-sport" type="text" name="sport" list="sport-options" placeholder="Ex.: Geral, Palestra, Oficina, Minicurso, Futsal, Vôlei..." value="{{ old('sport', $schedule->sport ?? 'Geral') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('sport', true, $errors) !!}>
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
            <x-field-error name="sport" />
        </div>
        <div class="mb-4">
            <label for="schedule-day-date" class="block font-medium mb-1">Data <x-required-mark /></label>
            <input id="schedule-day-date" type="date" name="day_date" value="{{ old('day_date', $schedule->day_date?->toDateString() ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('day_date', true, $errors) !!}>
            <x-field-error name="day_date" />
        </div>
        <div class="mb-4 grid grid-cols-2 gap-3">
            <div>
                <label for="schedule-start-time" class="block font-medium mb-1">Início <x-required-mark /></label>
                <input id="schedule-start-time" type="time" name="start_time" value="{{ old('start_time', $schedule->start_time ?? '08:00') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('start_time', true, $errors) !!}>
                <x-field-error name="start_time" />
            </div>
            <div>
                <label for="schedule-end-time" class="block font-medium mb-1">Término <x-required-mark /></label>
                <input id="schedule-end-time" type="time" name="end_time" value="{{ old('end_time', $schedule->end_time ?? '12:00') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('end_time', true, $errors) !!}>
                <x-field-error name="end_time" />
            </div>
        </div>
        <div class="mb-4">
            <label for="schedule-venue-name" class="block font-medium mb-1">Local <x-required-mark /></label>
            <input id="schedule-venue-name" type="text" name="venue_name" placeholder="Ex.: IFTO Campus Paraíso" value="{{ old('venue_name', $schedule->venue_name ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('venue_name', true, $errors) !!}>
            <x-field-error name="venue_name" />
        </div>
        <div class="mb-4">
            <label for="schedule-room" class="block font-medium mb-1">Sala / Bloco (opcional)</label>
            <input id="schedule-room" type="text" name="room" placeholder="Ex.: Auditório, Bloco F · Sala 04, Ginásio Poliesportivo" value="{{ old('room', $schedule->room ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('room', false, $errors) !!}>
            <x-field-error name="room" />
        </div>
        <div class="mb-4">
            <label for="schedule-venue-address" class="block font-medium mb-1">Endereço do local <x-required-mark /></label>
            <input id="schedule-venue-address" type="text" name="venue_address" value="{{ old('venue_address', $schedule->venue_address ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('venue_address', true, $errors) !!}>
            <x-field-error name="venue_address" />
        </div>
        <div class="mb-4">
            <label for="schedule-venue-maps-url" class="block font-medium mb-1">Link do Google Maps (opcional)</label>
            <input id="schedule-venue-maps-url" type="url" name="venue_maps_url" placeholder="https://www.google.com/maps/..." value="{{ old('venue_maps_url', $schedule->venue_maps_url ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('venue_maps_url', false, $errors) !!}>
            <x-field-error name="venue_maps_url" />
        </div>
        <button type="submit" class="button">Salvar programação</button>
    </form>
@endsection
@extends('layouts.app')

@section('title', 'Novo evento — Rota IFTO')

@section('content')
    @php
        $isActive = (string) old('is_active', $event->exists ? ($event->is_active ? '1' : '0') : '1');
        $mapMode = (string) old('campus_map_mode', 'city');
        $selectedCityId = (string) old('city_id', $event->city_id ?? '');
    @endphp

    <h1 class="mb-6 text-3xl font-semibold">Novo evento</h1>
    <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data" class="max-w-2xl rounded border border-stone-200 bg-white p-5" novalidate>
        @csrf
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
                <option value="">Selecione uma cidade cadastrada (ou informe manualmente abaixo)</option>
                @foreach ($cities ?? [] as $cityOption)
                    <option
                        value="{{ $cityOption->id }}"
                        data-city-name="{{ $cityOption->name }}"
                        data-campus-address="{{ $cityOption->campus_address }}"
                        @selected($selectedCityId === (string) $cityOption->id)
                    >
                        {{ $cityOption->name }} ({{ $cityOption->establishments_count }} locais)
                    </option>
                @endforeach
            </select>
            <x-field-error name="city_id" />
        </div>
        <div class="mb-4">
            <label for="event-city-input" class="block font-medium mb-1">Cidade (texto / manual se não selecionar acima)</label>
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
            <label for="event-location-input" class="block font-medium mb-1">Endereço do local (preenchido pela cidade, mas editável) <x-required-mark /></label>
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

        <div class="mb-6">
            <label for="event-banner-upload" class="block font-medium mb-1">Banner / Foto de capa do evento (opcional, JPG/PNG até 5 MB)</label>
            <input id="event-banner-upload" type="file" name="banner_upload" accept="image/*" class="w-full rounded border px-3 py-2" {!! form_control_attrs('banner_upload', false, $errors) !!}>
            <x-field-error name="banner_upload" />
        </div>

        <div class="mb-4">
            <label for="event-campus-map-mode" class="block font-medium mb-1">Mapa dos blocos do campus</label>
            <select id="event-campus-map-mode" name="campus_map_mode" class="w-full rounded border px-3 py-2" {!! form_control_attrs('campus_map_mode', false, $errors) !!}>
                <option value="city" @selected($mapMode === 'city')>Usar mapa padrão da cidade selecionada</option>
                @foreach (\App\Models\Event::campusMapOptions() as $value => $label)
                    <option value="{{ $value }}" @selected($mapMode === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <x-field-error name="campus_map_mode" />
        </div>
        <div class="mb-6">
            <label for="event-campus-map-upload" class="block font-medium mb-1">Enviar imagem de mapa própria (opcional, JPG/PNG até 5 MB)</label>
            <input id="event-campus-map-upload" type="file" name="campus_map_upload" accept="image/*" class="w-full rounded border px-3 py-2" {!! form_control_attrs('campus_map_upload', false, $errors) !!}>
            <x-field-error name="campus_map_upload" />
        </div>

        @if (isset($existingEvents) && $existingEvents->isNotEmpty())
            <div class="mb-6">
                <label for="event-copy-establishments-from" class="block font-medium mb-1">Importar estabelecimentos de um evento existente (opcional)</label>
                <select id="event-copy-establishments-from" name="copy_establishments_from" class="w-full rounded border px-3 py-2" {!! form_control_attrs('copy_establishments_from', false, $errors) !!}>
                    <option value="">Não importar — cadastrar estabelecimentos manualmente</option>
                    @foreach ($existingEvents as $sourceEvent)
                        <option value="{{ $sourceEvent->id }}" @selected((string) old('copy_establishments_from') === (string) $sourceEvent->id)>
                            {{ $sourceEvent->name }} — {{ $sourceEvent->city }} ({{ $sourceEvent->establishments_count }} locais)
                        </option>
                    @endforeach
                </select>
                <p class="muted text-sm mt-1">Copia hotéis, alimentação, transporte e emergência da cidade para o novo evento, permitindo editar a disponibilidade separadamente.</p>
                <x-field-error name="copy_establishments_from" />
            </div>
        @endif

        <fieldset class="mb-6 rounded border border-stone-200 p-4">
            <legend class="px-1 font-semibold">Programações iniciais (opcional)</legend>
            <p class="muted mb-3 text-sm">Você já pode cadastrar atividades agora e também adicionar, editar ou excluir depois no guia do evento.</p>

            <div id="initial-schedules-list" class="grid gap-4">
                <div class="rounded border border-stone-200 p-3" data-schedule-row>
                    <div class="mb-2">
                        <label for="schedule-0-title" class="block text-sm font-medium mb-1">Título da atividade / jogo</label>
                        <input id="schedule-0-title" type="text" name="schedules[0][title]" placeholder="Ex.: Abertura Oficial" class="w-full rounded border px-3 py-1.5" {!! form_control_attrs('schedules.0.title', false, $errors) !!}>
                    </div>
                    <div class="grid grid-cols-2 gap-2 mb-2">
                        <div>
                            <label for="schedule-0-sport" class="block text-sm font-medium mb-1">Categoria / Tipo</label>
                            <input id="schedule-0-sport" type="text" name="schedules[0][sport]" placeholder="Geral, Palestra, Oficina, Futsal..." class="w-full rounded border px-3 py-1.5" {!! form_control_attrs('schedules.0.sport', false, $errors) !!}>
                        </div>
                        <div>
                            <label for="schedule-0-day-date" class="block text-sm font-medium mb-1">Data</label>
                            <input id="schedule-0-day-date" type="date" name="schedules[0][day_date]" class="w-full rounded border px-3 py-1.5" {!! form_control_attrs('schedules.0.day_date', false, $errors) !!}>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 mb-2">
                        <div>
                            <label for="schedule-0-speaker" class="block text-sm font-medium mb-1">Palestrante / Responsável (opcional)</label>
                            <input id="schedule-0-speaker" type="text" name="schedules[0][speaker]" placeholder="Ex.: Prof. Dr. Fulano" class="w-full rounded border px-3 py-1.5" {!! form_control_attrs('schedules.0.speaker', false, $errors) !!}>
                        </div>
                        <div>
                            <label for="schedule-0-room" class="block text-sm font-medium mb-1">Sala / Bloco (opcional)</label>
                            <input id="schedule-0-room" type="text" name="schedules[0][room]" placeholder="Ex.: Bloco F · Sala 04" class="w-full rounded border px-3 py-1.5" {!! form_control_attrs('schedules.0.room', false, $errors) !!}>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 mb-2">
                        <div>
                            <label for="schedule-0-start-time" class="block text-sm font-medium mb-1">Início</label>
                            <input id="schedule-0-start-time" type="time" name="schedules[0][start_time]" value="08:00" class="w-full rounded border px-3 py-1.5" {!! form_control_attrs('schedules.0.start_time', false, $errors) !!}>
                        </div>
                        <div>
                            <label for="schedule-0-end-time" class="block text-sm font-medium mb-1">Término</label>
                            <input id="schedule-0-end-time" type="time" name="schedules[0][end_time]" value="12:00" class="w-full rounded border px-3 py-1.5" {!! form_control_attrs('schedules.0.end_time', false, $errors) !!}>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label for="schedule-0-venue-name" class="block text-sm font-medium mb-1">Local</label>
                            <input id="schedule-0-venue-name" type="text" name="schedules[0][venue_name]" placeholder="Ex.: Auditório do Campus" class="w-full rounded border px-3 py-1.5" {!! form_control_attrs('schedules.0.venue_name', false, $errors) !!}>
                        </div>
                        <div>
                            <label for="schedule-0-venue-maps-url" class="block text-sm font-medium mb-1">Link Google Maps (opcional)</label>
                            <input id="schedule-0-venue-maps-url" type="url" name="schedules[0][venue_maps_url]" placeholder="https://maps.google.com/..." class="w-full rounded border px-3 py-1.5" {!! form_control_attrs('schedules.0.venue_maps_url', false, $errors) !!}>
                        </div>
                    </div>
                </div>
            </div>

            <button type="button" id="add-schedule-row" class="button button--outline with-space">+ Adicionar outra atividade</button>
        </fieldset>

        <button type="submit" class="button">Salvar</button>
    </form>

    <script>
        document.getElementById('event-city-select')?.addEventListener('change', (e) => {
            const option = e.target.selectedOptions[0];
            if (!option || !option.value) return;
            const cityInput = document.getElementById('event-city-input');
            const locInput = document.getElementById('event-location-input');
            if (cityInput && option.dataset.cityName) cityInput.value = option.dataset.cityName;
            if (locInput && option.dataset.campusAddress) locInput.value = option.dataset.campusAddress;
        });

        document.getElementById('add-schedule-row')?.addEventListener('click', () => {
            const list = document.getElementById('initial-schedules-list');
            const index = list.querySelectorAll('[data-schedule-row]').length;
            const first = list.querySelector('[data-schedule-row]');
            const clone = first.cloneNode(true);
            clone.querySelectorAll('input').forEach((input) => {
                input.name = input.name.replace(/\[\d+\]/, `[${index}]`);
                if (input.id) {
                    input.id = input.id.replace(/schedule-\d+-/, `schedule-${index}-`);
                }
                if (input.type !== 'time') {
                    input.value = '';
                }
            });
            clone.querySelectorAll('label[for]').forEach((label) => {
                const htmlFor = label.getAttribute('for');
                if (htmlFor) {
                    label.setAttribute('for', htmlFor.replace(/schedule-\d+-/, `schedule-${index}-`));
                }
            });
            list.appendChild(clone);
        });
    </script>
@endsection
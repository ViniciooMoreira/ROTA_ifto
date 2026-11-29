@extends('layouts.app')

@section('title', 'Novo evento — Rota IFTO')

@section('content')
    @php
        $isActive = (string) old('is_active', $event->exists ? ($event->is_active ? '1' : '0') : '1');
        $mapMode = (string) old('campus_map_mode', 'city');
        $selectedCityId = (string) old('city_id', $event->city_id ?? '');
    @endphp

    <h1 class="mb-6 text-3xl font-semibold">Novo evento</h1>
    <form method="POST" action="{{ route('events.store') }}" enctype="multipart/form-data" class="max-w-2xl rounded border border-stone-200 bg-white p-5">
        @csrf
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
            @error('city_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Cidade (texto / manual se não selecionar acima)</label>
            <input id="event-city-input" type="text" name="city" value="{{ old('city', $event->city ?? '') }}" class="w-full rounded border px-3 py-2">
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
            <label class="block font-medium mb-1">Endereço do local (preenchido pela cidade, mas editável)</label>
            <input id="event-location-input" type="text" name="location_address" value="{{ old('location_address', $event->location_address ?? '') }}" class="w-full rounded border px-3 py-2">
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

        <div class="mb-6">
            <label class="block font-medium mb-1">Banner / Foto de capa do evento (opcional, JPG/PNG até 5 MB)</label>
            <input type="file" name="banner_upload" accept="image/*" class="w-full rounded border px-3 py-2">
            @error('banner_upload') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block font-medium mb-1">Mapa dos blocos do campus</label>
            <select name="campus_map_mode" class="w-full rounded border px-3 py-2">
                <option value="city" @selected($mapMode === 'city')>Usar mapa padrão da cidade selecionada</option>
                @foreach (\App\Models\Event::campusMapOptions() as $value => $label)
                    <option value="{{ $value }}" @selected($mapMode === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('campus_map_mode') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-6">
            <label class="block font-medium mb-1">Enviar imagem de mapa própria (opcional, JPG/PNG até 5 MB)</label>
            <input type="file" name="campus_map_upload" accept="image/*" class="w-full rounded border px-3 py-2">
            @error('campus_map_upload') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        @if (isset($existingEvents) && $existingEvents->isNotEmpty())
            <div class="mb-6">
                <label class="block font-medium mb-1">Importar estabelecimentos de um evento existente (opcional)</label>
                <select name="copy_establishments_from" class="w-full rounded border px-3 py-2">
                    <option value="">Não importar — cadastrar estabelecimentos manualmente</option>
                    @foreach ($existingEvents as $sourceEvent)
                        <option value="{{ $sourceEvent->id }}" @selected((string) old('copy_establishments_from') === (string) $sourceEvent->id)>
                            {{ $sourceEvent->name }} — {{ $sourceEvent->city }} ({{ $sourceEvent->establishments_count }} locais)
                        </option>
                    @endforeach
                </select>
                <p class="muted text-sm mt-1">Copia hotéis, alimentação, transporte e emergência da cidade para o novo evento, permitindo editar a disponibilidade separadamente.</p>
                @error('copy_establishments_from') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        @endif

        <fieldset class="mb-6 rounded border border-stone-200 p-4">
            <legend class="px-1 font-semibold">Programações iniciais (opcional)</legend>
            <p class="muted mb-3 text-sm">Você já pode cadastrar atividades agora e também adicionar, editar ou excluir depois no guia do evento.</p>

            <div id="initial-schedules-list" class="grid gap-4">
                <div class="rounded border border-stone-200 p-3" data-schedule-row>
                    <div class="mb-2">
                        <label class="block text-sm font-medium mb-1">Título da atividade / jogo</label>
                        <input type="text" name="schedules[0][title]" placeholder="Ex.: Abertura Oficial" class="w-full rounded border px-3 py-1.5">
                    </div>
                    <div class="grid grid-cols-2 gap-2 mb-2">
                        <div>
                            <label class="block text-sm font-medium mb-1">Categoria / Tipo</label>
                            <input type="text" name="schedules[0][sport]" placeholder="Geral, Palestra, Oficina, Futsal..." class="w-full rounded border px-3 py-1.5">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Data</label>
                            <input type="date" name="schedules[0][day_date]" class="w-full rounded border px-3 py-1.5">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 mb-2">
                        <div>
                            <label class="block text-sm font-medium mb-1">Palestrante / Responsável (opcional)</label>
                            <input type="text" name="schedules[0][speaker]" placeholder="Ex.: Prof. Dr. Fulano" class="w-full rounded border px-3 py-1.5">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Sala / Bloco (opcional)</label>
                            <input type="text" name="schedules[0][room]" placeholder="Ex.: Bloco F · Sala 04" class="w-full rounded border px-3 py-1.5">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 mb-2">
                        <div>
                            <label class="block text-sm font-medium mb-1">Início</label>
                            <input type="time" name="schedules[0][start_time]" value="08:00" class="w-full rounded border px-3 py-1.5">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Término</label>
                            <input type="time" name="schedules[0][end_time]" value="12:00" class="w-full rounded border px-3 py-1.5">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-sm font-medium mb-1">Local</label>
                            <input type="text" name="schedules[0][venue_name]" placeholder="Ex.: Auditório do Campus" class="w-full rounded border px-3 py-1.5">
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Link Google Maps (opcional)</label>
                            <input type="url" name="schedules[0][venue_maps_url]" placeholder="https://maps.google.com/..." class="w-full rounded border px-3 py-1.5">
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
                if (input.type !== 'time') {
                    input.value = '';
                }
            });
            list.appendChild(clone);
        });
    </script>
@endsection

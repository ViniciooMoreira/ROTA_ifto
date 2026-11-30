@extends('layouts.app')

@section('title', $event->name.' — Guia')

@section('content')
    @php
        $hasMap = $event->showsParaisoCampusMap() || $event->showsCustomCampusMap();
        $hasScheduleTab = $schedules->isNotEmpty() || $isAdmin;
        $defaultTab = ($selectedCategory !== null || $selectedSubcategory !== null || ! $hasScheduleTab)
            ? 'locais'
            : 'programacao';
    @endphp

    <header class="card card--evento with-space">
        @if ($event->bannerImageUrl())
            <div class="guide-hero-banner">
                <img
                    src="{{ $event->bannerImageUrl() }}"
                    alt="Banner do evento {{ $event->name }}"
                    class="guide-hero-banner-img"
                >
            </div>
        @endif
        <h1 class="page-title">{{ $event->name }}</h1>
        <dl class="meta">
            <div>
                <dt>Cidade</dt>
                <dd>{{ $event->city }}</dd>
            </div>
            <div>
                <dt>Período</dt>
                <dd>{{ $event->start_date->format('d/m/Y') }} a {{ $event->end_date->format('d/m/Y') }}</dd>
            </div>
            <div>
                <dt>Local</dt>
                <dd>{{ $event->location_address }}</dd>
            </div>
        </dl>
        <div class="card-actions">
            <a href="{{ $event->googleMapsUrl() }}" class="button button--outline" target="_blank" rel="noopener noreferrer">Abrir localização no Google Maps</a>
        </div>
    </header>

    @if ($notices->isNotEmpty() || $isAdmin)
        <section class="notice-board with-space" aria-labelledby="titulo-avisos">
            <div class="schedule-head">
                <h2 id="titulo-avisos" class="schedule-title">Mural de Avisos</h2>
            </div>

            @if ($notices->isNotEmpty())
                <ul class="notice-list">
                    @foreach ($notices as $notice)
                        <li class="notice-item notice-item--{{ $notice->level }}">
                            <div class="notice-item-head">
                                <strong>{{ $notice->title }}</strong>
                                <span class="badge">{{ $notice->level === 'alerta' ? 'Urgente' : 'Aviso' }}</span>
                            </div>
                            <p>{{ $notice->message }}</p>
                            @if ($isAdmin)
                                <x-confirm-delete-form
                                    :action="route('notices.destroy', $notice)"
                                    type="o aviso"
                                    :name="$notice->title"
                                    button="Excluir aviso"
                                />
                            @endif
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="muted">Nenhum aviso publicado para este evento.</p>
            @endif

            @if ($isAdmin)
                <details class="accordion">
                    <summary>
                        <span class="accordion-title">+ Publicar novo aviso</span>
                    </summary>
                    <form method="POST" action="{{ route('events.notices.store', $event) }}" class="notice-form" novalidate>
                        @csrf
                        <div>
                            <label class="block text-sm font-medium mb-1" for="notice-title">Título do aviso <x-required-mark /></label>
                            <input id="notice-title" type="text" name="title" placeholder="Ex.: Mudança de horário do vôlei de areia" value="{{ old('title') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('title', true, $errors) !!}>
                            <x-field-error name="title" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1" for="notice-message">Mensagem <x-required-mark /></label>
                            <textarea id="notice-message" name="message" rows="2" placeholder="Descreva o comunicado para os participantes..." class="w-full rounded border px-3 py-2" {!! form_control_attrs('message', true, $errors) !!}>{{ old('message') }}</textarea>
                            <x-field-error name="message" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1" for="notice-level">Tipo</label>
                            <select id="notice-level" name="level" class="w-full rounded border px-3 py-2" {!! form_control_attrs('level', false, $errors) !!}>
                                <option value="info" @selected(old('level', 'info') === 'info')>Aviso informativo</option>
                                <option value="alerta" @selected(old('level') === 'alerta')>Alerta urgente</option>
                            </select>
                            <x-field-error name="level" />
                        </div>
                        <button type="submit" class="button">Publicar aviso</button>
                    </form>
                </details>
            @endif
        </section>
    @endif

    <nav class="guide-tabs with-space" role="tablist" aria-label="Seções do guia" data-guide-tabs data-default-tab="{{ $defaultTab }}">
        @if ($hasScheduleTab)
            <button type="button" role="tab" class="guide-tab" data-guide-tab="programacao" aria-selected="{{ $defaultTab === 'programacao' ? 'true' : 'false' }}">
                Programação ({{ $schedules->count() }})
            </button>
        @endif
        @if ($hasMap)
            <button type="button" role="tab" class="guide-tab" data-guide-tab="mapa" aria-selected="{{ $defaultTab === 'mapa' ? 'true' : 'false' }}">
                Mapa do Campus
            </button>
        @endif
        <button type="button" role="tab" class="guide-tab" data-guide-tab="locais" aria-selected="{{ $defaultTab === 'locais' ? 'true' : 'false' }}">
            Locais ({{ $establishments->count() }})
        </button>
    </nav>

    @if ($hasScheduleTab)
        @php
            $scheduleDays = $schedules->groupBy(fn ($item) => $item->day_date->format('Y-m-d'));
            $scheduleSports = $schedules->pluck('sport')->unique()->values();
            $scheduleVenues = $schedules->pluck('venue_name')->unique()->sort()->values();
        @endphp
        <section
            id="programacao"
            class="schedule-section with-space"
            data-guide-panel="programacao"
            data-schedule-root
            data-event-id="{{ $event->id }}"
            aria-labelledby="titulo-programacao"
        >
            <div class="schedule-head">
                <h2 id="titulo-programacao" class="schedule-title">Programação do Evento</h2>
                <div class="card-actions">
                    @if ($schedules->isNotEmpty())
                        <button type="button" class="pill schedule-fav-pill" data-schedule-fav-only aria-pressed="false">★ Favoritos</button>
                    @endif
                    @if ($isAdmin)
                        <a href="{{ route('events.schedules.create', $event) }}" class="button">+ Nova programação</a>
                    @endif
                </div>
            </div>

            @if ($schedules->isEmpty())
                <x-empty-state message="Nenhuma programação cadastrada para este evento ainda." />
            @else
                <div class="schedule-days" role="group" aria-label="Filtrar por dia">
                    @foreach ($scheduleDays as $dayKey => $dayItems)
                        @php $first = $dayItems->first(); @endphp
                        <button
                            type="button"
                            class="schedule-day-card"
                            data-schedule-day="{{ $dayKey }}"
                            data-day-title="{{ $first->day_label }}, {{ $first->day_date->format('d/m') }}"
                            aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                        >
                            <strong>{{ $first->day_date->format('d/m') }}</strong>
                            <span>{{ $first->day_label }}</span>
                        </button>
                    @endforeach
                    <button
                        type="button"
                        class="schedule-day-card schedule-day-card--all"
                        data-schedule-day="all"
                        data-day-title="Todos os dias"
                        aria-pressed="false"
                    >
                        <strong>Todos</strong>
                        <span>Evento todo</span>
                    </button>
                </div>

                <div class="search">
                    <label class="visually-hidden" for="busca-programacao">Buscar atividade, sala, palestrante ou local</label>
                    <input
                        id="busca-programacao"
                        type="search"
                        placeholder="Buscar atividade, sala, palestrante ou local…"
                        autocomplete="off"
                        data-schedule-search
                    >
                </div>

                <div class="pill-row" role="group" aria-label="Filtrar por categoria">
                    <button type="button" class="pill" data-schedule-sport="all" aria-pressed="true">Todos</button>
                    @foreach ($scheduleSports as $sport)
                        <button type="button" class="pill" data-schedule-sport="{{ $sport }}" aria-pressed="false">{{ $sport }}</button>
                    @endforeach
                </div>

                <div class="schedule-venue-filter">
                    <label for="filtro-local-programacao">Local</label>
                    <select id="filtro-local-programacao" data-schedule-venue>
                        <option value="all">Todos os locais</option>
                        @foreach ($scheduleVenues as $venue)
                            <option value="{{ $venue }}">{{ $venue }}</option>
                        @endforeach
                    </select>
                </div>

                <p class="muted schedule-count" data-schedule-count></p>

                <div data-schedule-empty hidden>
                    <x-empty-state message="Nenhuma atividade encontrada para este filtro." />
                </div>

                <ul class="schedule-list">
                    @foreach ($schedules as $item)
                        @php
                            $itemSearch = \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii(
                                implode(' ', array_filter([
                                    $item->title,
                                    $item->speaker,
                                    $item->sport,
                                    $item->venue_name,
                                    $item->room,
                                    $item->venue_address,
                                    $item->day_label,
                                ]))
                            ));
                        @endphp
                        <li
                            class="schedule-card"
                            data-schedule-item
                            data-schedule-id="{{ $item->id }}"
                            data-day="{{ $item->day_date->format('Y-m-d') }}"
                            data-sport="{{ $item->sport }}"
                            data-venue="{{ $item->venue_name }}"
                            data-search="{{ $itemSearch }}"
                        >
                            <div class="schedule-card-top">
                                <p class="schedule-time">{{ $item->shortDay() }} · {{ $item->start_time }} às {{ $item->end_time }}</p>
                                <button
                                    type="button"
                                    class="schedule-star"
                                    data-schedule-fav-btn
                                    aria-pressed="false"
                                    aria-label="Favoritar {{ $item->title }}"
                                >☆</button>
                            </div>
                            <div class="schedule-card-body">
                                <span class="schedule-sport-badge">{{ $item->sport }}</span>
                                <h3 class="schedule-item-title">{{ $item->title }}</h3>
                            </div>
                            @if ($item->speaker)
                                <p class="schedule-where">Palestrante / Responsável: <strong>{{ $item->speaker }}</strong></p>
                            @endif
                            <p class="schedule-where">
                                Onde:
                                <a href="{{ $item->mapsUrl() }}" class="text-link" target="_blank" rel="noopener noreferrer">{{ $item->venue_name }}</a>@if ($item->room) · <strong>{{ $item->room }}</strong>@endif
                            </p>
                            @if ($isAdmin)
                                <div class="card-actions">
                                    <a href="{{ route('schedules.edit', $item) }}" class="button button--outline">Editar</a>
                                    <x-confirm-delete-form
                                        :action="route('schedules.destroy', $item)"
                                        type="a atividade"
                                        :name="$item->title"
                                    />
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endif

    @if ($hasMap)
        <section id="mapa" class="with-space" data-guide-panel="mapa">
            @if ($event->showsParaisoCampusMap())
                <div class="campus-map-card">
                    <a href="{{ asset('images/mapa-campus-paraiso.jpg') }}" target="_blank" rel="noopener noreferrer" class="campus-map-photo-link">
                        <img
                            src="{{ asset('images/mapa-campus-paraiso-foto.jpg') }}"
                            alt="Vista aérea numerada dos blocos do IFTO Campus Paraíso do Tocantins"
                            class="campus-map-img"
                            loading="lazy"
                        >
                    </a>
                    <div class="campus-map-sidebar">
                        <p class="card-kicker">Mapa dos blocos · IFTO Campus Paraíso do Tocantins</p>
                        <ol class="campus-legend">
                            <li><span class="campus-pin">1</span> Estacionamento</li>
                            <li><span class="campus-pin">2</span> Biblioteca do Campus</li>
                            <li><span class="campus-pin">3</span> Auditório</li>
                            <li><span class="campus-pin">4</span> Bloco A - Administrativo</li>
                            <li><span class="campus-pin">5</span> Bloco B - Laboratórios de Química</li>
                            <li><span class="campus-pin">6</span> Bloco C</li>
                            <li><span class="campus-pin">7</span> Bloco D - Salas de Professores</li>
                            <li><span class="campus-pin">8</span> Ginásio Poliesportivo</li>
                            <li><span class="campus-pin">9</span> Bloco F - Salas de Aula</li>
                            <li><span class="campus-pin">10</span> Bloco E - Salas de Aula</li>
                        </ol>
                        <div class="card-actions">
                            <a href="{{ $event->googleMapsUrl() }}" class="button" target="_blank" rel="noopener noreferrer">Abrir localização no Google Maps</a>
                            <a href="{{ asset('images/mapa-campus-paraiso.jpg') }}" class="button button--outline" target="_blank" rel="noopener noreferrer">Ampliar imagem</a>
                        </div>
                    </div>
                </div>
            @elseif ($event->showsCustomCampusMap())
                <div class="campus-map-card">
                    <a href="{{ $event->campusMapImageUrl() }}" target="_blank" rel="noopener noreferrer" class="campus-map-photo-link">
                        <img
                            src="{{ $event->campusMapImageUrl() }}"
                            alt="Mapa do local de {{ $event->name }}"
                            class="campus-map-img"
                            loading="lazy"
                        >
                    </a>
                    <div class="campus-map-sidebar">
                        <p class="card-kicker">{{ $event->name }}</p>
                        <p class="muted">{{ $event->location_address }}</p>
                        <div class="card-actions">
                            <a href="{{ $event->googleMapsUrl() }}" class="button" target="_blank" rel="noopener noreferrer">Abrir localização no Google Maps</a>
                            <a href="{{ $event->campusMapImageUrl() }}" class="button button--outline" target="_blank" rel="noopener noreferrer">Ampliar imagem</a>
                        </div>
                    </div>
                </div>
            @endif
        </section>
    @endif

    <section id="locais" class="with-space" data-guide-panel="locais">
        @if ($isAdmin)
            <div class="schedule-head mb-4">
                <h2 class="schedule-title">Estabelecimentos do Evento / Cidade</h2>
                <a href="{{ route('establishments.create', ['event_id' => $event->id, 'city_id' => $event->city_id]) }}" class="button">+ Novo estabelecimento</a>
            </div>
        @endif

        <div class="search">
            <label class="visually-hidden" for="busca-guia">Buscar no guia</label>
            <input
                id="busca-guia"
                type="search"
                placeholder="Buscar: hotel, farmácia, táxi…"
                autocomplete="off"
                @if ($establishments->isEmpty()) disabled @endif
            >
        </div>

        <nav class="pill-row with-space" aria-label="Filtrar por categoria">
            <a
                href="{{ route('events.guide', $event) }}#locais"
                class="pill"
                @if ($selectedCategory === null) aria-current="true" @endif
            >Todos</a>
            @foreach (\App\Models\Establishment::categoryOptions() as $value => $label)
                <a
                    href="{{ route('events.guide', ['event' => $event, 'category' => $value]) }}#locais"
                    class="pill {{ $value === \App\Models\Establishment::CATEGORY_EMERGENCIA ? 'pill--alert' : '' }}"
                    @if ($selectedCategory === $value) aria-current="true" @endif
                >{{ $label }}</a>
            @endforeach
        </nav>

        @if ($selectedCategory !== null && $availableSubcategories->isNotEmpty())
            <nav class="pill-row with-space" aria-label="Filtrar por tipo">
                <a
                    href="{{ route('events.guide', ['event' => $event, 'category' => $selectedCategory]) }}#locais"
                    class="pill"
                    @if ($selectedSubcategory === null) aria-current="true" @endif
                >Todos os tipos</a>
                @foreach ($availableSubcategories as $sub)
                    <a
                        href="{{ route('events.guide', ['event' => $event, 'category' => $selectedCategory, 'subcategory' => $sub]) }}#locais"
                        class="pill"
                        @if ($selectedSubcategory === $sub) aria-current="true" @endif
                    >{{ $sub }}</a>
                @endforeach
            </nav>
        @endif

        @if ($establishments->isEmpty())
            <div class="with-space">
                <x-empty-state message="Nenhum lugar nesta categoria ainda." />
            </div>
        @else
            <div id="guia-busca-vazia" class="with-space" hidden>
                <x-empty-state message="Nenhum lugar encontrado para essa busca." />
            </div>
            <ul id="guia-lista" class="card-list with-space">
                @foreach ($establishments as $establishment)
                    @php
                        $busca = \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii(
                            implode(' ', array_filter([
                                $establishment->name,
                                $establishment->address,
                                $establishment->categoryLabel(),
                                $establishment->subcategory,
                                $establishment->description,
                                $establishment->code,
                                $establishment->statusLabel(),
                            ]))
                        ));
                    @endphp
                    <li
                        class="card card--{{ $establishment->category }}"
                        data-guia-item
                        data-search="{{ $busca }}"
                    >
                        @include('establishments.partials.tourism-media', ['establishment' => $establishment])
                        <div class="{{ $establishment->isTourism() ? 'tourism-body' : '' }}">
                            <p class="card-kicker">
                                {{ $establishment->categoryLabel() }}@if ($establishment->subcategory) · {{ $establishment->subcategory }}@endif
                            </p>
                            <h2 class="card-title">
                                <a href="{{ route('establishments.show', $establishment) }}">{{ $establishment->name }}</a>
                            </h2>
                            @if ($establishment->isTourism() && filled($establishment->description))
                                <p class="tourism-description">{{ $establishment->description }}</p>
                            @endif
                            <p class="muted {{ $establishment->isTourism() ? 'tourism-address' : '' }}">
                                @if ($establishment->isTourism())
                                    <x-map-pin-icon />
                                @endif
                                {{ $establishment->address }}
                            </p>
                        </div>
                        <p class="badge">{{ $establishment->statusLabel() }}</p>

                        @if ($establishment->category === \App\Models\Establishment::CATEGORY_HOSPEDAGEM)
                            <p class="badge">{{ $establishment->group_capacity }} vagas</p>
                        @endif

                        @unless ($establishment->isMobilityApp())
                            <div class="map-embed map-embed--card">
                                <iframe
                                    src="{{ $establishment->googleMapsEmbedUrl() }}"
                                    title="Mapa de {{ $establishment->name }}"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                ></iframe>
                            </div>
                        @endunless

                        <div class="card-actions">
                            @if ($establishment->whatsappUrl())
                                <a href="{{ $establishment->whatsappUrl() }}" class="button" target="_blank" rel="noopener noreferrer">Chamar no WhatsApp</a>
                            @endif
                            @if ($establishment->isMobilityApp())
                                @if ($establishment->android_app_url)
                                    <a
                                        href="{{ $establishment->android_app_url }}"
                                        class="button"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="Baixar o {{ $establishment->name }} na Google Play"
                                    >Baixar na Google Play</a>
                                @endif
                                @if ($establishment->ios_app_url)
                                    <a
                                        href="{{ $establishment->ios_app_url }}"
                                        class="button button--outline"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="Baixar o {{ $establishment->name }} na App Store"
                                    >Baixar na App Store</a>
                                @endif
                            @else
                                <a href="{{ $establishment->googleMapsUrl() }}" class="button button--outline" target="_blank" rel="noopener noreferrer">Abrir Rota no Maps</a>
                            @endif
                            @if ($establishment->instagramUrl())
                                <a href="{{ $establishment->instagramUrl() }}" class="button button--outline" target="_blank" rel="noopener noreferrer">Instagram</a>
                            @endif
                            @if ($isAdmin)
                                <a href="{{ route('establishments.edit', $establishment) }}" class="button button--outline">Editar</a>
                                <x-confirm-delete-form
                                    :action="route('establishments.destroy', $establishment)"
                                    type="o local"
                                    :name="$establishment->name"
                                />
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection

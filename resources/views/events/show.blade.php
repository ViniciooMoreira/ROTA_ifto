@extends('layouts.app')

@section('title', $event->name.' — Rota IFTO')

@section('content')
    <article class="card card--evento">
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
            <div>
                <dt>Situação</dt>
                <dd>{{ $event->is_active ? 'Ativo' : 'Inativo' }}</dd>
            </div>
            <div>
                <dt>Estabelecimentos</dt>
                <dd>{{ $event->establishments_count }}</dd>
            </div>
        </dl>
        <div class="card-actions">
            <a href="{{ route('events.guide', $event) }}" class="button">Abrir guia</a>
            <a href="{{ $event->googleMapsUrl() }}" class="button button--outline" target="_blank" rel="noopener noreferrer">Abrir localização no Google Maps</a>
            @if ($isAdmin)
                <a href="{{ route('events.edit', $event) }}" class="button button--outline">Editar</a>
                <form method="POST" action="{{ route('events.destroy', $event) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="button button--danger">Excluir</button>
                </form>
            @endif
        </div>
    </article>

    @if ($event->showsParaisoCampusMap())
        <details class="accordion campus-map with-space" open>
            <summary>
                <span class="accordion-title">Mapa dos blocos do campus</span>
                <span class="accordion-count">Blocos e oficinas</span>
            </summary>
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
                    <p class="card-kicker">IFTO · Câmpus Paraíso do Tocantins</p>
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
        </details>
    @elseif ($event->showsCustomCampusMap())
        <details class="accordion campus-map with-space" open>
            <summary>
                <span class="accordion-title">Mapa do campus</span>
                <span class="accordion-count">Localização interna</span>
            </summary>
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
        </details>
    @endif
@endsection

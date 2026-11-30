@extends('layouts.app')

@section('title', 'Eventos ativos — Rota IFTO')

@section('content')
    <section class="home-hero">
        <div class="home-hero-copy">
            <p class="home-hero-kicker">Guia do participante · IFTO</p>
            <h1 class="home-hero-title">Eventos ativos</h1>
            <p class="home-hero-text">
                Escolha um evento abaixo para ver a programação, o mapa dos blocos do campus, hospedagem, alimentação, transporte, pontos turísticos e pontos de emergência da cidade.
            </p>
        </div>
    </section>

    @if ($events->isEmpty())
        <div class="with-space">
            <x-empty-state message="Nenhum evento ativo agora. Quando houver um, ele aparece aqui." />
        </div>
    @else
        <ul class="event-showcase with-space">
            @foreach ($events as $event)
                <li class="event-banner-card">
                    <a href="{{ route('events.guide', $event) }}" class="event-banner-media">
                        @if ($event->bannerImageUrl())
                            <img
                                src="{{ $event->bannerImageUrl() }}"
                                alt="Banner do evento {{ $event->name }}"
                                class="event-banner-img"
                                loading="lazy"
                            >
                        @else
                            <div class="event-banner-placeholder">
                                <span>{{ $event->name }}</span>
                            </div>
                        @endif
                    </a>
                    <div class="event-banner-body">
                        <p class="card-kicker">{{ $event->city }} · {{ $event->start_date->format('d/m/Y') }} a {{ $event->end_date->format('d/m/Y') }}</p>
                        <h2 class="event-banner-title">
                            <a href="{{ route('events.guide', $event) }}">{{ $event->name }}</a>
                        </h2>
                        <p class="muted">{{ $event->location_address }}</p>
                        <div class="card-actions">
                            <a href="{{ route('events.guide', $event) }}" class="button">Abrir guia</a>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
@endsection

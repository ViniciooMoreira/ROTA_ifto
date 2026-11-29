@extends('layouts.app')

@section('title', $city->name.' — Cidades')

@section('content')
    <p><a href="{{ route('cities.index') }}" class="text-link">Voltar para Cidades</a></p>

    <header class="card card--evento with-space">
        <p class="card-kicker">Cidade / Campus</p>
        <h1 class="page-title">{{ $city->name }}</h1>
        <p class="muted">{{ $city->campus_address }}</p>
        <div class="card-actions">
            <a href="{{ route('establishments.create', ['city_id' => $city->id]) }}" class="button">+ Novo estabelecimento nesta cidade</a>
            <a href="{{ route('cities.edit', $city) }}" class="button button--outline">Editar cidade</a>
            <a href="{{ route('events.create') }}" class="button button--outline">+ Criar evento</a>
        </div>
    </header>

    <h2 class="schedule-title with-space">Estabelecimentos de {{ $city->name }} ({{ $establishments->count() }})</h2>

    @if ($establishments->isEmpty())
        <div class="with-space">
            <x-empty-state message="Nenhum estabelecimento cadastrado para esta cidade ainda." />
        </div>
    @else
        @php
            $grouped = $establishments->groupBy('category');
            $opened = false;
        @endphp

        @foreach (\App\Models\Establishment::categoryOptions() as $value => $label)
            @php
                $items = $grouped->get($value, collect());
                $isOpen = ! $opened && $items->isNotEmpty();
                if ($isOpen) {
                    $opened = true;
                }
            @endphp
            @if ($items->isNotEmpty())
                <details class="accordion with-space" @if ($isOpen) open @endif>
                    <summary>
                        <span class="accordion-title">{{ $label }}</span>
                        <span class="accordion-count">({{ $items->count() }})</span>
                    </summary>
                    <div class="accordion-panel">
                        @foreach ($items as $establishment)
                            <article class="card card--{{ $establishment->category }}">
                                @if ($establishment->subcategory)
                                    <p class="card-kicker">{{ $establishment->subcategory }}</p>
                                @endif
                                <h3 class="card-title">
                                    <a href="{{ route('establishments.show', $establishment) }}">{{ $establishment->name }}</a>
                                </h3>
                                <p class="muted">{{ $establishment->address }}</p>
                                <p class="badge">{{ $establishment->statusLabel() }}</p>
                                <div class="card-actions">
                                    <a href="{{ route('establishments.edit', $establishment) }}" class="button button--outline">Editar</a>
                                    <form method="POST" action="{{ route('establishments.destroy', $establishment) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="button button--danger">Excluir</button>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </details>
            @endif
        @endforeach
    @endif
@endsection

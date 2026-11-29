@extends('layouts.app')

@section('title', 'Cidades — Rota IFTO')

@section('content')
    <header class="page-head">
        <div>
            <p class="card-kicker">Administração</p>
            <h1 class="page-title">Cidades e Campi</h1>
            <p class="muted">Cada cidade guarda o endereço do campus, o mapa de blocos e os estabelecimentos usados nos eventos.</p>
        </div>
        <a href="{{ route('cities.create') }}" class="button">+ Nova cidade</a>
    </header>

    @if ($cities->isEmpty())
        <div class="with-space">
            <x-empty-state message="Nenhuma cidade cadastrada ainda." />
        </div>
    @else
        <ul class="card-list with-space">
            @foreach ($cities as $city)
                <li class="card card--evento">
                    <h2 class="card-title">
                        <a href="{{ route('cities.show', $city) }}">{{ $city->name }}</a>
                    </h2>
                    <p class="muted">{{ $city->campus_address }}</p>
                    <p class="badge">{{ $city->establishments_count }} estabelecimentos · {{ $city->events_count }} evento(s)</p>
                    <div class="card-actions">
                        <a href="{{ route('cities.show', $city) }}" class="button">Gerenciar locais</a>
                        <a href="{{ route('cities.edit', $city) }}" class="button button--outline">Editar</a>
                        <form method="POST" action="{{ route('cities.destroy', $city) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="button button--danger">Excluir</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
@endsection

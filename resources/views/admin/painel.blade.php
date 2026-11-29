@extends('layouts.app')

@section('title', 'Painel admin — Rota IFTO')

@push('meta')
    <meta name="robots" content="noindex, nofollow">
@endpush

@section('content')
    <header class="page-head">
        <div>
            <p class="card-kicker">Administração</p>
            <h1 class="page-title">Área Administrativa</h1>
            <p class="muted">Sessão ativa. Você pode criar e editar eventos, programações, avisos, cidades e estabelecimentos.</p>
        </div>
        <form method="post" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="button button--outline">Sair</button>
        </form>
    </header>

    <div class="card-actions with-space">
        <a href="{{ route('events.index') }}" class="button">Ir para Eventos</a>
        <a href="{{ route('cities.index') }}" class="button button--outline">Gerenciar Cidades</a>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Admin — Rota IFTO')

@push('meta')
    <meta name="robots" content="noindex, nofollow">
@endpush

@section('content')
    <div class="login-panel">
        <header class="login-panel-head">
            <h1 class="page-title">Entrar</h1>
        </header>

        <form method="post" action="{{ route('admin.login.submit') }}" class="card form-stack" novalidate>
            @csrf

            <div class="form-field">
                <label for="username">Usuário <x-required-mark /></label>
                <input
                    id="username"
                    type="text"
                    name="username"
                    value="{{ old('username') }}"
                    autocomplete="username"
                    autofocus
                    {!! form_control_attrs('username', true, $errors) !!}
                >
                <x-field-error name="username" />
            </div>

            <div class="form-field">
                <label for="password">Senha <x-required-mark /></label>
                <div class="password-field">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        autocomplete="current-password"
                        {!! form_control_attrs('password', true, $errors) !!}
                    >
                    <button
                        type="button"
                        class="password-toggle"
                        data-password-toggle
                        aria-controls="password"
                        aria-pressed="false"
                        aria-label="Mostrar senha"
                    >
                        <svg class="icon-eye" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
                            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                            <circle cx="12" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="2"/>
                        </svg>
                        <svg class="icon-eye-off" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
                            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18"/>
                            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M10.6 6.1A10.9 10.9 0 0 1 12 6c6.5 0 10 6 10 6a18.4 18.4 0 0 1-3.2 3.8M6.1 6.7A18.5 18.5 0 0 0 2 12s3.5 7 10 7a10.7 10.7 0 0 0 4.1-.8"/>
                            <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/>
                        </svg>
                    </button>
                </div>
                <x-field-error name="password" />
            </div>

            <button type="submit" class="button">Entrar</button>
        </form>
    </div>
@endsection

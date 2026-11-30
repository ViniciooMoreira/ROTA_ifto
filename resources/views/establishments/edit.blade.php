@extends('layouts.app')

@section('title', 'Editar estabelecimento — Rota IFTO')

@section('content')
    @php
        $selectedEvent = (string) old('event_id', $establishment->event_id ?? '');
        $selectedCity = (string) old('city_id', $establishment->city_id ?? '');
        $selectedCategory = old('category', $establishment->category ?? '');
        $selectedStatus = old('status', $establishment->status ?? \App\Models\Establishment::STATUS_ATIVO);
    @endphp

    <h1 class="mb-6 text-3xl font-semibold">Editar estabelecimento</h1>
    <form method="POST" action="{{ route('establishments.update', $establishment) }}" enctype="multipart/form-data" class="max-w-2xl rounded border border-stone-200 bg-white p-5" novalidate>
        @csrf
        @method('PUT')
        @if (isset($cities) && $cities->isNotEmpty())
            <div class="mb-4">
                <label for="establishment-city-id" class="block font-medium mb-1">Cidade (opcional)</label>
                <select id="establishment-city-id" name="city_id" class="w-full rounded border px-3 py-2" {!! form_control_attrs('city_id', false, $errors) !!}>
                    <option value="">Sem vínculo direto de cidade</option>
                    @foreach ($cities as $cityOption)
                        <option value="{{ $cityOption->id }}" @selected($selectedCity === (string) $cityOption->id)>{{ $cityOption->name }}</option>
                    @endforeach
                </select>
                <x-field-error name="city_id" />
            </div>
        @endif
        <div class="mb-4">
            <label for="establishment-event-id" class="block font-medium mb-1">Evento <x-required-mark /></label>
            <select id="establishment-event-id" name="event_id" class="w-full rounded border px-3 py-2" {!! form_control_attrs('event_id', true, $errors) !!}>
                <option value="">Selecione</option>
                @foreach ($events as $eventOption)
                    <option value="{{ $eventOption->id }}" @selected($selectedEvent === (string) $eventOption->id)>{{ $eventOption->name }}</option>
                @endforeach
            </select>
            <x-field-error name="event_id" />
        </div>
        <div class="mb-4">
            <label for="establishment-name" class="block font-medium mb-1">Nome <x-required-mark /></label>
            <input id="establishment-name" type="text" name="name" value="{{ old('name', $establishment->name ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('name', true, $errors) !!}>
            <x-field-error name="name" />
        </div>
        <div class="mb-4">
            <label for="establishment-code" class="block font-medium mb-1">Código <x-required-mark /></label>
            <input id="establishment-code" type="text" name="code" value="{{ old('code', $establishment->code ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('code', true, $errors) !!}>
            <x-field-error name="code" />
        </div>
        <div class="mb-4">
            <label for="establishment-category" class="block font-medium mb-1">Categoria <x-required-mark /></label>
            <select id="establishment-category" name="category" data-category-select class="w-full rounded border px-3 py-2" {!! form_control_attrs('category', true, $errors) !!}>
                <option value="">Selecione</option>
                @foreach (\App\Models\Establishment::categoryOptions() as $value => $label)
                    <option value="{{ $value }}" @selected($selectedCategory === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <x-field-error name="category" />
        </div>
        <div class="mb-4">
            <label for="establishment-subcategory" class="block font-medium mb-1">Subcategoria / Tipo (opcional)</label>
            <input id="establishment-subcategory" type="text" name="subcategory" list="subcategory-options" placeholder="Ex.: Hamburgueria, Pizzaria, Restaurantes, Açaiteria, Sorveteria, Farmácia..." value="{{ old('subcategory', $establishment->subcategory ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('subcategory', false, $errors) !!}>
            <datalist id="subcategory-options">
                @foreach (\App\Models\Establishment::subcategorySuggestions() as $suggestion)
                    <option value="{{ $suggestion }}"></option>
                @endforeach
            </datalist>
            <x-field-error name="subcategory" />
        </div>
        <div class="mb-4">
            <label for="establishment-status" class="block font-medium mb-1">Situação <x-required-mark /></label>
            <select id="establishment-status" name="status" class="w-full rounded border px-3 py-2" {!! form_control_attrs('status', true, $errors) !!}>
                @foreach (\App\Models\Establishment::statusOptions() as $value => $label)
                    <option value="{{ $value }}" @selected($selectedStatus === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <x-field-error name="status" />
        </div>
        <div class="mb-4">
            <label for="establishment-group-capacity" class="block font-medium mb-1">Capacidade do grupo</label>
            <input id="establishment-group-capacity" type="number" name="group_capacity" min="1" step="1" value="{{ old('group_capacity', $establishment->group_capacity ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('group_capacity', false, $errors) !!}>
            <x-field-error name="group_capacity" />
        </div>
        <div class="mb-4">
            <label for="establishment-address" class="block font-medium mb-1">Endereço <x-required-mark /></label>
            <input id="establishment-address" type="text" name="address" value="{{ old('address', $establishment->address ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('address', true, $errors) !!}>
            <x-field-error name="address" />
        </div>
        <div class="mb-4">
            <label for="establishment-price-range" class="block font-medium mb-1">Faixa de preço</label>
            <input id="establishment-price-range" type="text" name="price_range" value="{{ old('price_range', $establishment->price_range ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('price_range', false, $errors) !!}>
            <x-field-error name="price_range" />
        </div>
        <div class="mb-4">
            <label for="establishment-phone-whatsapp" class="block font-medium mb-1">WhatsApp</label>
            <input id="establishment-phone-whatsapp" type="text" name="phone_whatsapp" value="{{ old('phone_whatsapp', $establishment->phone_whatsapp ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('phone_whatsapp', false, $errors) !!}>
            <x-field-error name="phone_whatsapp" />
        </div>
        <div class="mb-4">
            <label for="establishment-maps-url" class="block font-medium mb-1">Link do Google Maps</label>
            <input id="establishment-maps-url" type="url" name="maps_url" value="{{ old('maps_url', $establishment->maps_url ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('maps_url', false, $errors) !!}>
            <x-field-error name="maps_url" />
        </div>
        <div class="mb-4">
            <label for="establishment-instagram-url" class="block font-medium mb-1">Instagram (opcional)</label>
            <input id="establishment-instagram-url" type="text" name="instagram_url" placeholder="@perfil ou https://instagram.com/perfil" value="{{ old('instagram_url', $establishment->instagram_url ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('instagram_url', false, $errors) !!}>
            <x-field-error name="instagram_url" />
        </div>
        <div class="mb-4">
            <label for="establishment-android-app-url" class="block font-medium mb-1">Link Google Play — Android (opcional, para apps de mobilidade ou comida)</label>
            <input id="establishment-android-app-url" type="url" name="android_app_url" value="{{ old('android_app_url', $establishment->android_app_url ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('android_app_url', false, $errors) !!}>
            <x-field-error name="android_app_url" />
        </div>
        <div class="mb-4">
            <label for="establishment-ios-app-url" class="block font-medium mb-1">Link App Store — iOS (opcional, para apps de mobilidade ou comida)</label>
            <input id="establishment-ios-app-url" type="url" name="ios_app_url" value="{{ old('ios_app_url', $establishment->ios_app_url ?? '') }}" class="w-full rounded border px-3 py-2" {!! form_control_attrs('ios_app_url', false, $errors) !!}>
            <x-field-error name="ios_app_url" />
        </div>
        <div data-tourism-fields @if ($selectedCategory !== \App\Models\Establishment::CATEGORY_TURISMO) hidden @endif>
            <div class="mb-4">
                <label for="establishment-description" class="block font-medium mb-1">Descrição curta (opcional)</label>
                <textarea id="establishment-description" name="description" rows="3" class="w-full rounded border px-3 py-2" @disabled($selectedCategory !== \App\Models\Establishment::CATEGORY_TURISMO) {!! form_control_attrs('description', false, $errors) !!}>{{ old('description', $establishment->description ?? '') }}</textarea>
                <x-field-error name="description" />
            </div>
            <div class="mb-4">
                <label for="establishment-image" class="block font-medium mb-1">Fotografia (opcional)</label>
                @if (filled($establishment->image_path))
                    <p class="muted text-sm mb-2">Imagem atual: {{ $establishment->image_path }}</p>
                @endif
                <input id="establishment-image" type="file" name="image" accept="image/*" class="w-full rounded border px-3 py-2" @disabled($selectedCategory !== \App\Models\Establishment::CATEGORY_TURISMO) {!! form_control_attrs('image', false, $errors) !!}>
                <x-field-error name="image" />
            </div>
            <div class="mb-4">
                <label for="establishment-image-alt" class="block font-medium mb-1">Texto alternativo da fotografia</label>
                <input id="establishment-image-alt" type="text" name="image_alt" value="{{ old('image_alt', $establishment->image_alt ?? '') }}" class="w-full rounded border px-3 py-2" @disabled($selectedCategory !== \App\Models\Establishment::CATEGORY_TURISMO) {!! form_control_attrs('image_alt', false, $errors) !!}>
                <x-field-error name="image_alt" />
            </div>
            <div class="mb-4">
                <label for="establishment-image-credit" class="block font-medium mb-1">Crédito da fotografia</label>
                <input id="establishment-image-credit" type="text" name="image_credit" value="{{ old('image_credit', $establishment->image_credit ?? '') }}" class="w-full rounded border px-3 py-2" @disabled($selectedCategory !== \App\Models\Establishment::CATEGORY_TURISMO) {!! form_control_attrs('image_credit', false, $errors) !!}>
                <x-field-error name="image_credit" />
            </div>
        </div>
        <button type="submit" class="button">Atualizar</button>
    </form>
@endsection
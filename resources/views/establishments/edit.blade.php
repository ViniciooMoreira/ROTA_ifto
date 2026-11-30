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
    <form method="POST" action="{{ route('establishments.update', $establishment) }}" enctype="multipart/form-data" class="max-w-2xl rounded border border-stone-200 bg-white p-5">
        @csrf
        @method('PUT')
        @if (isset($cities) && $cities->isNotEmpty())
            <div class="mb-4">
                <label class="block font-medium mb-1">Cidade (opcional)</label>
                <select name="city_id" class="w-full rounded border px-3 py-2">
                    <option value="">Sem vínculo direto de cidade</option>
                    @foreach ($cities as $cityOption)
                        <option value="{{ $cityOption->id }}" @selected($selectedCity === (string) $cityOption->id)>{{ $cityOption->name }}</option>
                    @endforeach
                </select>
                @error('city_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        @endif
        <div class="mb-4">
            <label class="block font-medium mb-1">Evento</label>
            <select name="event_id" class="w-full rounded border px-3 py-2">
                <option value="">Selecione</option>
                @foreach ($events as $eventOption)
                    <option value="{{ $eventOption->id }}" @selected($selectedEvent === (string) $eventOption->id)>{{ $eventOption->name }}</option>
                @endforeach
            </select>
            @error('event_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Nome</label>
            <input type="text" name="name" value="{{ old('name', $establishment->name ?? '') }}" class="w-full rounded border px-3 py-2">
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Código</label>
            <input type="text" name="code" value="{{ old('code', $establishment->code ?? '') }}" class="w-full rounded border px-3 py-2">
            @error('code') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Categoria</label>
            <select name="category" data-category-select class="w-full rounded border px-3 py-2">
                <option value="">Selecione</option>
                @foreach (\App\Models\Establishment::categoryOptions() as $value => $label)
                    <option value="{{ $value }}" @selected($selectedCategory === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('category') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Subcategoria / Tipo (opcional)</label>
            <input type="text" name="subcategory" list="subcategory-options" placeholder="Ex.: Hamburgueria, Pizzaria, Restaurantes, Açaiteria, Sorveteria, Farmácia..." value="{{ old('subcategory', $establishment->subcategory ?? '') }}" class="w-full rounded border px-3 py-2">
            <datalist id="subcategory-options">
                @foreach (\App\Models\Establishment::subcategorySuggestions() as $suggestion)
                    <option value="{{ $suggestion }}"></option>
                @endforeach
            </datalist>
            @error('subcategory') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Situação</label>
            <select name="status" class="w-full rounded border px-3 py-2">
                @foreach (\App\Models\Establishment::statusOptions() as $value => $label)
                    <option value="{{ $value }}" @selected($selectedStatus === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Capacidade do grupo</label>
            <input type="number" name="group_capacity" min="1" step="1" value="{{ old('group_capacity', $establishment->group_capacity ?? '') }}" class="w-full rounded border px-3 py-2">
            @error('group_capacity') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Endereço</label>
            <input type="text" name="address" value="{{ old('address', $establishment->address ?? '') }}" class="w-full rounded border px-3 py-2">
            @error('address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Faixa de preço</label>
            <input type="text" name="price_range" value="{{ old('price_range', $establishment->price_range ?? '') }}" class="w-full rounded border px-3 py-2">
            @error('price_range') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">WhatsApp</label>
            <input type="text" name="phone_whatsapp" value="{{ old('phone_whatsapp', $establishment->phone_whatsapp ?? '') }}" class="w-full rounded border px-3 py-2">
            @error('phone_whatsapp') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Link do Google Maps</label>
            <input type="url" name="maps_url" value="{{ old('maps_url', $establishment->maps_url ?? '') }}" class="w-full rounded border px-3 py-2">
            @error('maps_url') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Instagram (opcional)</label>
            <input type="text" name="instagram_url" placeholder="@perfil ou https://instagram.com/perfil" value="{{ old('instagram_url', $establishment->instagram_url ?? '') }}" class="w-full rounded border px-3 py-2">
            @error('instagram_url') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Link Google Play — Android (opcional, para apps de transporte)</label>
            <input type="url" name="android_app_url" value="{{ old('android_app_url', $establishment->android_app_url ?? '') }}" class="w-full rounded border px-3 py-2">
            @error('android_app_url') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label class="block font-medium mb-1">Link App Store — iOS (opcional, para apps de transporte)</label>
            <input type="url" name="ios_app_url" value="{{ old('ios_app_url', $establishment->ios_app_url ?? '') }}" class="w-full rounded border px-3 py-2">
            @error('ios_app_url') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div data-tourism-fields @if ($selectedCategory !== \App\Models\Establishment::CATEGORY_TURISMO) hidden @endif>
            <div class="mb-4">
                <label class="block font-medium mb-1">Descrição curta (opcional)</label>
                <textarea name="description" rows="3" class="w-full rounded border px-3 py-2" @disabled($selectedCategory !== \App\Models\Establishment::CATEGORY_TURISMO)>{{ old('description', $establishment->description ?? '') }}</textarea>
                @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div class="mb-4">
                <label class="block font-medium mb-1">Fotografia (opcional)</label>
                @if (filled($establishment->image_path))
                    <p class="muted text-sm mb-2">Imagem atual: {{ $establishment->image_path }}</p>
                @endif
                <input type="file" name="image" accept="image/*" class="w-full rounded border px-3 py-2" @disabled($selectedCategory !== \App\Models\Establishment::CATEGORY_TURISMO)>
                @error('image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div class="mb-4">
                <label class="block font-medium mb-1">Texto alternativo da fotografia</label>
                <input type="text" name="image_alt" value="{{ old('image_alt', $establishment->image_alt ?? '') }}" class="w-full rounded border px-3 py-2" @disabled($selectedCategory !== \App\Models\Establishment::CATEGORY_TURISMO)>
                @error('image_alt') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div class="mb-4">
                <label class="block font-medium mb-1">Crédito da fotografia</label>
                <input type="text" name="image_credit" value="{{ old('image_credit', $establishment->image_credit ?? '') }}" class="w-full rounded border px-3 py-2" @disabled($selectedCategory !== \App\Models\Establishment::CATEGORY_TURISMO)>
                @error('image_credit') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>
        <button type="submit" class="button">Atualizar</button>
    </form>
@endsection
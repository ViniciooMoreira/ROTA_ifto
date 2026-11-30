@if ($establishment->category === \App\Models\Establishment::CATEGORY_TURISMO && $establishment->hasTourismPhoto())
    <figure class="tourism-media">
        <img
            class="tourism-photo"
            src="{{ asset($establishment->image_path) }}"
            alt="{{ $establishment->image_alt ?: $establishment->name }}"
            loading="lazy"
        >
        @if (filled($establishment->image_credit))
            <figcaption class="tourism-credit">Foto: {{ $establishment->image_credit }}</figcaption>
        @endif
    </figure>
@endif

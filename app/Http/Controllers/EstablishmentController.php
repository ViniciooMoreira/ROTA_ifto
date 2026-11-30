<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Establishment;
use App\Models\Event;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EstablishmentController extends Controller
{
    public function index(): View
    {
        $establishments = Establishment::query()
            ->with('event')
            ->orderBy('name')
            ->get();

        return view('establishments.index', [
            'establishments' => $establishments,
        ]);
    }

    public function create(Request $request): View
    {
        $establishment = new Establishment;
        if ($request->filled('event_id')) {
            $establishment->event_id = (int) $request->query('event_id');
            $ev = Event::query()->find($establishment->event_id);
            if ($ev?->city_id) {
                $establishment->city_id = $ev->city_id;
            }
        }
        if ($request->filled('city_id')) {
            $establishment->city_id = (int) $request->query('city_id');
            if (! $establishment->event_id) {
                $firstEvent = Event::query()->where('city_id', $establishment->city_id)->first()
                    ?? Event::query()->first();
                if ($firstEvent) {
                    $establishment->event_id = $firstEvent->id;
                }
            }
        }

        return view('establishments.create', [
            'establishment' => $establishment,
            'events' => $this->events(),
            'cities' => City::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        if (empty($data['city_id']) && ! empty($data['event_id'])) {
            $data['city_id'] = Event::query()->whereKey($data['event_id'])->value('city_id');
        }
        $data = $this->storeTourismImage($request, $data);

        $establishment = Establishment::query()->create($data);

        return redirect()
            ->route('establishments.show', $establishment)
            ->with('status', 'Estabelecimento cadastrado.');
    }

    public function show(Establishment $establishment): View
    {
        $establishment->load('event');

        return view('establishments.show', [
            'establishment' => $establishment,
        ]);
    }

    public function edit(Establishment $establishment): View
    {
        return view('establishments.edit', [
            'establishment' => $establishment,
            'events' => $this->events(),
            'cities' => City::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Establishment $establishment): RedirectResponse
    {
        $data = $this->validated($request, $establishment);
        if (empty($data['city_id']) && ! empty($data['event_id'])) {
            $data['city_id'] = Event::query()->whereKey($data['event_id'])->value('city_id');
        }
        $data = $this->storeTourismImage($request, $data, $establishment);

        $establishment->update($data);

        return redirect()
            ->route('establishments.show', $establishment)
            ->with('status', 'Estabelecimento atualizado.');
    }

    public function destroy(Establishment $establishment): RedirectResponse
    {
        $establishment->delete();

        return redirect()
            ->route('establishments.index')
            ->with('status', 'Estabelecimento excluído.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Establishment $establishment = null): array
    {
        $code = Rule::unique('establishments', 'code');

        if ($establishment !== null) {
            $code->ignore($establishment->id);
        }

        return $request->validate([
            'event_id' => ['required', 'integer', 'exists:events,id'],
            'city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', $code],
            'category' => ['required', 'in:'.implode(',', Establishment::CATEGORIES)],
            'subcategory' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:ativo,lotado,inativo'],
            'group_capacity' => [
                'nullable',
                'integer',
                'min:1',
                Rule::requiredIf(fn () => $request->input('category') !== Establishment::CATEGORY_TURISMO),
            ],
            'price_range' => ['nullable', 'string', 'max:255'],
            'phone_whatsapp' => ['nullable', 'string', 'max:30'],
            'maps_url' => ['nullable', 'url', 'max:2048'],
            'instagram_url' => ['nullable', 'string', 'max:255'],
            'android_app_url' => ['nullable', 'url', 'max:2048'],
            'ios_app_url' => ['nullable', 'url', 'max:2048'],
            'description' => ['nullable', 'string', 'max:600'],
            'image' => ['nullable', 'image', 'max:4096'],
            'image_alt' => ['nullable', 'string', 'max:255'],
            'image_credit' => ['nullable', 'string', 'max:255'],
        ], [
            'group_capacity.min' => 'A capacidade do grupo deve ser um inteiro positivo.',
            'code.unique' => 'Este código já está em uso.',
        ], [
            'event_id' => 'o evento',
            'name' => 'o nome',
            'address' => 'o endereço',
            'code' => 'o código',
            'category' => 'a categoria',
            'subcategory' => 'a subcategoria',
            'status' => 'a situação',
            'group_capacity' => 'a capacidade do grupo',
            'price_range' => 'a faixa de preço',
            'phone_whatsapp' => 'o WhatsApp',
            'maps_url' => 'o link do Google Maps',
            'instagram_url' => 'o Instagram',
            'android_app_url' => 'o link do Google Play',
            'ios_app_url' => 'o link da App Store',
            'description' => 'a descrição',
            'image' => 'a fotografia',
            'image_alt' => 'o texto alternativo da fotografia',
            'image_credit' => 'o crédito da fotografia',
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function storeTourismImage(Request $request, array $data, ?Establishment $establishment = null): array
    {
        unset($data['image']);

        if (($data['category'] ?? null) !== Establishment::CATEGORY_TURISMO || ! $request->hasFile('image')) {
            return $data;
        }

        $file = $request->file('image');
        $directory = public_path('images/turismo');
        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = 'turismo-'.Str::lower(Str::random(12)).'.'.strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $file->move($directory, $filename);
        $data['image_path'] = 'images/turismo/'.$filename;

        if (blank($data['image_alt'] ?? null)) {
            $data['image_alt'] = 'Fotografia de '.($data['name'] ?? $establishment?->name ?? 'ponto turístico');
        }

        return $data;
    }

    /**
     * @return Collection<int, Event>
     */
    private function events()
    {
        return Event::query()->orderBy('name')->get();
    }
}

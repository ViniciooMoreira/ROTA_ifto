<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CityController extends Controller
{
    public function index(): View
    {
        $cities = City::query()
            ->withCount(['establishments', 'events'])
            ->orderBy('name')
            ->get();

        return view('cities.index', [
            'cities' => $cities,
        ]);
    }

    public function create(): View
    {
        return view('cities.create', [
            'city' => new City,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules(), [], $this->attributes());
        $city = City::query()->create($this->extractData($request, $validated));

        return redirect()
            ->route('cities.show', $city)
            ->with('status', 'Cidade cadastrada. Agora você pode adicionar os estabelecimentos dela.');
    }

    public function show(City $city): View
    {
        $city->load(['establishments' => fn ($q) => $q->with('event')->orderBy('name')]);

        return view('cities.show', [
            'city' => $city,
            'establishments' => $city->establishments,
        ]);
    }

    public function edit(City $city): View
    {
        return view('cities.edit', [
            'city' => $city,
        ]);
    }

    public function update(Request $request, City $city): RedirectResponse
    {
        $validated = $request->validate($this->rules($city), [], $this->attributes());
        $city->update($this->extractData($request, $validated, $city));

        return redirect()
            ->route('cities.show', $city)
            ->with('status', 'Cidade atualizada.');
    }

    public function destroy(City $city): RedirectResponse
    {
        $city->delete();

        return redirect()
            ->route('cities.index')
            ->with('status', 'Cidade excluída.');
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function extractData(Request $request, array $validated, ?City $existing = null): array
    {
        $mode = $validated['campus_map_mode'] ?? ($existing?->campus_map_mode ?: Event::CAMPUS_MAP_NONE);
        $imagePath = $existing?->campus_map_image;

        if ($request->hasFile('campus_map_upload')) {
            $file = $request->file('campus_map_upload');
            $dir = public_path('images/campus-maps');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = 'cidade-'.Str::random(12).'.'.$file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $imagePath = 'images/campus-maps/'.$filename;
            $mode = Event::CAMPUS_MAP_CUSTOM;
        } elseif ($mode !== Event::CAMPUS_MAP_CUSTOM) {
            $imagePath = null;
        }

        return [
            'name' => $validated['name'],
            'campus_address' => $validated['campus_address'],
            'campus_map_mode' => $mode,
            'campus_map_image' => $imagePath,
        ];
    }

    /**
     * @return array<string, list<mixed>>
     */
    private function rules(?City $city = null): array
    {
        $uniqueName = Rule::unique('cities', 'name');
        if ($city !== null) {
            $uniqueName->ignore($city->id);
        }

        return [
            'name' => ['required', 'string', 'max:255', $uniqueName],
            'campus_address' => ['required', 'string', 'max:255'],
            'campus_map_mode' => ['nullable', 'in:paraiso,custom,none'],
            'campus_map_upload' => ['nullable', 'image', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function attributes(): array
    {
        return [
            'name' => 'o nome da cidade',
            'campus_address' => 'o endereço do campus',
            'campus_map_mode' => 'o mapa dos blocos do campus',
            'campus_map_upload' => 'a imagem do mapa do campus',
        ];
    }
}

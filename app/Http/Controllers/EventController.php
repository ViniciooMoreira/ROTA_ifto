<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Establishment;
use App\Models\Event;
use App\Models\EventSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::query()
            ->withCount('establishments')
            ->orderByDesc('start_date')
            ->orderBy('name')
            ->get();

        $events->each(function (Event $event): void {
            $event->setAttribute('establishments_count', $event->totalEstablishmentsCount());
        });

        return view('events.index', [
            'events' => $events,
        ]);
    }

    public function create(): View
    {
        $existingEvents = Event::query()
            ->has('establishments')
            ->withCount('establishments')
            ->orderByDesc('start_date')
            ->orderBy('name')
            ->get();

        $cities = City::query()
            ->withCount('establishments')
            ->orderBy('name')
            ->get();

        return view('events.create', [
            'event' => new Event,
            'existingEvents' => $existingEvents,
            'cities' => $cities,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            $this->rules(),
            $this->messages(),
            $this->attributes(),
        );

        $eventData = $this->extractEventData($request, $validated);
        $event = Event::query()->create($eventData);

        foreach ($validated['schedules'] ?? [] as $row) {
            $title = trim((string) ($row['title'] ?? ''));
            if ($title === '') {
                continue;
            }

            $dayDate = (string) ($row['day_date'] ?: $event->start_date->toDateString());
            $venueName = trim((string) ($row['venue_name'] ?? '')) ?: $event->location_address;
            $venueAddress = trim((string) ($row['venue_address'] ?? '')) ?: ($event->location_address.', '.$event->city);

            EventSchedule::query()->create([
                'event_id' => $event->id,
                'day_date' => $dayDate,
                'day_label' => EventScheduleController::dayLabelFor($dayDate, $row['day_label'] ?? null),
                'start_time' => trim((string) ($row['start_time'] ?? '')) ?: '08:00',
                'end_time' => trim((string) ($row['end_time'] ?? '')) ?: '12:00',
                'sport' => trim((string) ($row['sport'] ?? '')) ?: 'Geral',
                'title' => $title,
                'speaker' => filled($row['speaker'] ?? null) ? trim((string) $row['speaker']) : null,
                'venue_name' => $venueName,
                'room' => filled($row['room'] ?? null) ? trim((string) $row['room']) : null,
                'venue_address' => $venueAddress,
                'venue_maps_url' => filled($row['venue_maps_url'] ?? null) ? trim((string) $row['venue_maps_url']) : null,
            ]);
        }

        if (! empty($validated['copy_establishments_from'])) {
            $source = Event::query()->find($validated['copy_establishments_from']);
            if ($source !== null) {
                foreach ($source->establishments()->get() as $place) {
                    $baseCode = preg_replace('/-E\d+\z/', '', (string) $place->code) ?: $place->code;
                    $newCode = $baseCode.'-E'.$event->id;
                    $suffix = 1;
                    while (Establishment::query()->where('code', $newCode)->exists()) {
                        $newCode = $baseCode.'-E'.$event->id.'-'.$suffix;
                        $suffix++;
                    }

                    Establishment::query()->create([
                        'event_id' => $event->id,
                        'name' => $place->name,
                        'code' => $newCode,
                        'category' => $place->category,
                        'subcategory' => $place->subcategory,
                        'group_capacity' => $place->group_capacity,
                        'price_range' => $place->price_range,
                        'phone_whatsapp' => $place->phone_whatsapp,
                        'maps_url' => $place->maps_url,
                        'instagram_url' => $place->instagram_url,
                        'android_app_url' => $place->android_app_url,
                        'ios_app_url' => $place->ios_app_url,
                        'address' => $place->address,
                        'status' => $place->status,
                    ]);
                }
            }
        }

        return redirect()
            ->route('events.guide', $event)
            ->with('status', 'Evento cadastrado.');
    }

    public function show(Event $event): View
    {
        $event->setAttribute('establishments_count', $event->totalEstablishmentsCount());

        return view('events.show', [
            'event' => $event,
        ]);
    }

    public function guide(Request $request, Event $event): View
    {
        $category = $request->query('category');
        $selectedCategory = is_string($category) && in_array($category, Establishment::CATEGORIES, true)
            ? $category
            : null;

        $availableSubcategories = $selectedCategory !== null
            ? $event->guideEstablishmentsQuery()
                ->where('category', $selectedCategory)
                ->whereNotNull('subcategory')
                ->where('subcategory', '!=', '')
                ->distinct()
                ->orderBy('subcategory')
                ->pluck('subcategory')
            : collect();

        if ($selectedCategory === Establishment::CATEGORY_ALIMENTACAO) {
            $availableSubcategories = $availableSubcategories
                ->sortBy(fn (string $sub): string => $sub === 'App de Comida' ? '0' : '1'.$sub)
                ->values();
        }

        $subcategory = $request->query('subcategory');
        $selectedSubcategory = is_string($subcategory) && $availableSubcategories->contains($subcategory)
            ? $subcategory
            : null;

        $establishments = $event->guideEstablishmentsQuery()
            ->when(
                $selectedCategory,
                fn ($query) => $query->where('category', $selectedCategory),
            )
            ->when(
                $selectedSubcategory,
                fn ($query) => $query->where('subcategory', $selectedSubcategory),
            )
            ->orderBy('subcategory')
            ->orderBy('name')
            ->get();

        if ($selectedCategory === Establishment::CATEGORY_ALIMENTACAO) {
            $establishments = $establishments
                ->sortBy(fn ($place): string => sprintf(
                    '%d-%s-%s',
                    $place->subcategory === 'App de Comida' ? 0 : 1,
                    mb_strtolower((string) $place->subcategory),
                    mb_strtolower((string) $place->name),
                ))
                ->values();
        }

        $establishments->each->setRelation('event', $event);
        $schedules = $event->schedules()->get();
        $notices = $event->notices()->get();

        return view('events.guide', [
            'event' => $event,
            'establishments' => $establishments,
            'selectedCategory' => $selectedCategory,
            'availableSubcategories' => $availableSubcategories,
            'selectedSubcategory' => $selectedSubcategory,
            'schedules' => $schedules,
            'notices' => $notices,
        ]);
    }

    public function edit(Event $event): View
    {
        $cities = City::query()
            ->withCount('establishments')
            ->orderBy('name')
            ->get();

        return view('events.edit', [
            'event' => $event,
            'cities' => $cities,
        ]);
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate(
            $this->rules(),
            $this->messages(),
            $this->attributes(),
        );

        $event->update($this->extractEventData($request, $validated, $event));

        return redirect()
            ->route('events.guide', $event)
            ->with('status', 'Evento atualizado.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()
            ->route('events.index')
            ->with('status', 'Evento excluído.');
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function extractEventData(Request $request, array $validated, ?Event $existing = null): array
    {
        $cityRecord = ! empty($validated['city_id']) ? City::query()->find($validated['city_id']) : null;
        $cityName = trim((string) ($validated['city'] ?? ''));
        if ($cityRecord !== null) {
            $cityName = $cityRecord->name;
        }

        $locationAddress = trim((string) ($validated['location_address'] ?? ''));
        if ($locationAddress === '' && $cityRecord !== null) {
            $locationAddress = $cityRecord->campus_address;
        }

        $requestedMode = $validated['campus_map_mode'] ?? null;
        if ($requestedMode === 'city' && $cityRecord !== null) {
            $mode = $cityRecord->campus_map_mode ?: Event::CAMPUS_MAP_NONE;
            $imagePath = $cityRecord->campus_map_image;
        } else {
            $mode = $requestedMode ?: ($existing?->campus_map_mode ?: ($cityRecord?->campus_map_mode ?: Event::CAMPUS_MAP_PARAISO));
            $imagePath = $existing?->campus_map_image ?? ($cityRecord?->campus_map_image);
        }

        if ($request->hasFile('campus_map_upload')) {
            $file = $request->file('campus_map_upload');
            $dir = public_path('images/campus-maps');
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $filename = 'mapa-'.Str::random(12).'.'.$file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $imagePath = 'images/campus-maps/'.$filename;
            $mode = Event::CAMPUS_MAP_CUSTOM;
        } elseif ($mode !== Event::CAMPUS_MAP_CUSTOM) {
            $imagePath = null;
        }

        $bannerPath = $existing?->banner_image;
        if ($request->hasFile('banner_upload')) {
            $bannerFile = $request->file('banner_upload');
            $bannerDir = public_path('images/events');
            if (! is_dir($bannerDir)) {
                mkdir($bannerDir, 0755, true);
            }
            $bannerFilename = 'banner-'.Str::random(12).'.'.$bannerFile->getClientOriginalExtension();
            $bannerFile->move($bannerDir, $bannerFilename);
            $bannerPath = 'images/events/'.$bannerFilename;
        }

        return [
            'city_id' => $cityRecord?->id,
            'name' => $validated['name'],
            'city' => $cityName,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'location_address' => $locationAddress,
            'is_active' => $validated['is_active'],
            'campus_map_mode' => $mode,
            'campus_map_image' => $imagePath,
            'banner_image' => $bannerPath,
        ];
    }

    /**
     * @return array<string, list<string>>
     */
    private function rules(): array
    {
        return [
            'city_id' => ['nullable', 'integer', 'exists:cities,id'],
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required_without:city_id', 'nullable', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'location_address' => ['required_without:city_id', 'nullable', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
            'campus_map_mode' => ['nullable', 'in:city,paraiso,custom,none'],
            'campus_map_upload' => ['nullable', 'image', 'max:5120'],
            'banner_upload' => ['nullable', 'image', 'max:5120'],
            'copy_establishments_from' => ['nullable', 'integer', 'exists:events,id'],
            'schedules' => ['nullable', 'array'],
            'schedules.*.day_date' => ['nullable', 'date'],
            'schedules.*.day_label' => ['nullable', 'string', 'max:40'],
            'schedules.*.start_time' => ['nullable', 'string', 'max:5'],
            'schedules.*.end_time' => ['nullable', 'string', 'max:5'],
            'schedules.*.sport' => ['nullable', 'string', 'max:60'],
            'schedules.*.title' => ['nullable', 'string', 'max:255'],
            'schedules.*.speaker' => ['nullable', 'string', 'max:150'],
            'schedules.*.venue_name' => ['nullable', 'string', 'max:255'],
            'schedules.*.room' => ['nullable', 'string', 'max:120'],
            'schedules.*.venue_address' => ['nullable', 'string', 'max:255'],
            'schedules.*.venue_maps_url' => ['nullable', 'url', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'end_date.after_or_equal' => 'A data de término deve ser igual ou posterior à data de início.',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function attributes(): array
    {
        return [
            'name' => 'o nome',
            'city' => 'a cidade',
            'city_id' => 'a cidade cadastrada',
            'start_date' => 'a data de início do evento',
            'end_date' => 'a data de término do evento',
            'location_address' => 'o endereço do local',
            'is_active' => 'a situação',
            'banner_upload' => 'o banner do evento',
            'campus_map_mode' => 'o mapa dos blocos do campus',
            'campus_map_upload' => 'a imagem do mapa do campus',
            'copy_establishments_from' => 'o evento de origem',
        ];
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventSchedule;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventScheduleController extends Controller
{
    public function create(Event $event): View
    {
        return view('schedules.create', [
            'event' => $event,
            'schedule' => new EventSchedule([
                'day_date' => $event->start_date,
                'start_time' => '08:00',
                'end_time' => '12:00',
                'sport' => 'Geral',
                'venue_name' => $event->location_address,
                'venue_address' => $event->location_address.', '.$event->city,
            ]),
        ]);
    }

    public function store(Request $request, Event $event): RedirectResponse
    {
        $data = $this->validated($request);
        $data['event_id'] = $event->id;
        $data['day_label'] = self::dayLabelFor($data['day_date'], $data['day_label'] ?? null);

        EventSchedule::query()->create($data);

        return redirect()
            ->route('events.guide', $event)
            ->with('status', 'Programação adicionada.');
    }

    public function edit(EventSchedule $schedule): View
    {
        $schedule->load('event');

        return view('schedules.edit', [
            'event' => $schedule->event,
            'schedule' => $schedule,
        ]);
    }

    public function update(Request $request, EventSchedule $schedule): RedirectResponse
    {
        $data = $this->validated($request);
        $data['day_label'] = self::dayLabelFor($data['day_date'], $data['day_label'] ?? null);

        $schedule->update($data);

        return redirect()
            ->route('events.guide', $schedule->event_id)
            ->with('status', 'Programação atualizada.');
    }

    public function destroy(EventSchedule $schedule): RedirectResponse
    {
        $eventId = $schedule->event_id;
        $schedule->delete();

        return redirect()
            ->route('events.guide', $eventId)
            ->with('status', 'Programação excluída.');
    }

    public static function dayLabelFor(string $date, ?string $provided = null): string
    {
        $trimmed = trim((string) $provided);
        if ($trimmed !== '') {
            return $trimmed;
        }

        $days = [
            0 => 'Domingo',
            1 => 'Segunda-feira',
            2 => 'Terça-feira',
            3 => 'Quarta-feira',
            4 => 'Quinta-feira',
            5 => 'Sexta-feira',
            6 => 'Sábado',
        ];

        return $days[Carbon::parse($date)->dayOfWeek] ?? 'Dia';
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'day_date' => ['required', 'date'],
            'day_label' => ['nullable', 'string', 'max:40'],
            'start_time' => ['required', 'string', 'max:5'],
            'end_time' => ['required', 'string', 'max:5'],
            'sport' => ['required', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:255'],
            'speaker' => ['nullable', 'string', 'max:150'],
            'venue_name' => ['required', 'string', 'max:255'],
            'room' => ['nullable', 'string', 'max:120'],
            'venue_address' => ['required', 'string', 'max:255'],
            'venue_maps_url' => ['nullable', 'url', 'max:2048'],
        ], [], [
            'day_date' => 'a data',
            'day_label' => 'o dia da semana',
            'start_time' => 'o horário de início',
            'end_time' => 'o horário de término',
            'sport' => 'a categoria / tipo',
            'title' => 'o título da atividade',
            'speaker' => 'o palestrante / responsável',
            'venue_name' => 'o local',
            'room' => 'a sala / bloco',
            'venue_address' => 'o endereço do local',
            'venue_maps_url' => 'o link do Google Maps',
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Establishment;
use App\Models\Event;
use App\Models\EventNotice;
use App\Models\EventSchedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventScheduleCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_manage_event_schedules(): void
    {
        $event = $this->createEvent();
        $schedule = $this->createSchedule($event);

        $this->get(route('events.schedules.create', $event))->assertRedirect('/admin');
        $this->post(route('events.schedules.store', $event), [])->assertRedirect('/admin');
        $this->get(route('schedules.edit', $schedule))->assertRedirect('/admin');
        $this->put(route('schedules.update', $schedule), [])->assertRedirect('/admin');
        $this->delete(route('schedules.destroy', $schedule))->assertRedirect('/admin');
        $this->post(route('events.notices.store', $event), [])->assertRedirect('/admin');
    }

    public function test_admin_can_create_event_with_initial_schedules_and_hide_campus_map(): void
    {
        $response = $this->actingAsAdmin()->post(route('events.store'), [
            'name' => 'Semana Cultural',
            'city' => 'Paraíso do Tocantins - TO',
            'start_date' => '2026-12-10',
            'end_date' => '2026-12-12',
            'location_address' => 'IFTO Campus Paraíso',
            'is_active' => '1',
            'campus_map_mode' => Event::CAMPUS_MAP_NONE,
            'schedules' => [
                [
                    'title' => 'Abertura Cultural',
                    'sport' => 'Geral',
                    'day_date' => '2026-12-10',
                    'start_time' => '19:00',
                    'end_time' => '21:00',
                    'venue_name' => 'Auditório',
                ],
                [
                    'title' => '',
                    'sport' => '',
                ],
            ],
        ]);

        $event = Event::query()->where('name', 'Semana Cultural')->firstOrFail();
        $response->assertRedirect(route('events.guide', $event));

        $this->assertSame(Event::CAMPUS_MAP_NONE, $event->campus_map_mode);
        $this->assertDatabaseCount('event_schedules', 1);
        $this->assertDatabaseHas('event_schedules', [
            'event_id' => $event->id,
            'title' => 'Abertura Cultural',
            'day_label' => 'Quinta-feira',
        ]);

        $guide = $this->get(route('events.guide', $event));
        $guide->assertOk();
        $guide->assertSee('Abertura Cultural');
        $guide->assertDontSee('Mapa dos blocos do campus');
    }

    public function test_admin_can_add_update_and_delete_schedule_at_any_time(): void
    {
        $event = $this->createEvent();

        $this->actingAsAdmin()->post(route('events.schedules.store', $event), [
            'day_date' => '2026-12-01',
            'start_time' => '08:00',
            'end_time' => '12:00',
            'sport' => 'Futsal',
            'title' => 'Futsal Masculino',
            'venue_name' => 'Ginásio IFTO',
            'venue_address' => 'BR-153, KM 480',
        ])->assertRedirect(route('events.guide', $event));

        $schedule = EventSchedule::query()->firstOrFail();
        $this->assertSame('Terça-feira', $schedule->day_label);

        $this->actingAsAdmin()->put(route('schedules.update', $schedule), [
            'day_date' => '2026-12-02',
            'start_time' => '14:00',
            'end_time' => '18:00',
            'sport' => 'Handebol',
            'title' => 'Handebol Semifinal',
            'venue_name' => 'Ginásio Ercílio Bezerra',
            'venue_address' => 'Rua Tocantins, Centro',
        ])->assertRedirect(route('events.guide', $event));

        $this->assertDatabaseHas('event_schedules', [
            'id' => $schedule->id,
            'title' => 'Handebol Semifinal',
            'day_label' => 'Quarta-feira',
        ]);

        $this->actingAsAdmin()->delete(route('schedules.destroy', $schedule))
            ->assertRedirect(route('events.guide', $event));

        $this->assertDatabaseMissing('event_schedules', ['id' => $schedule->id]);
    }

    public function test_admin_can_copy_establishments_from_existing_event_and_manage_notices(): void
    {
        $source = $this->createEvent();
        Establishment::query()->create([
            'event_id' => $source->id,
            'name' => 'Hotel Entre Rios',
            'code' => 'HOSP-02',
            'category' => Establishment::CATEGORY_HOSPEDAGEM,
            'group_capacity' => 25,
            'address' => 'Rua Bernardino Maciel, 549',
            'status' => Establishment::STATUS_ATIVO,
        ]);

        $this->actingAsAdmin()->post(route('events.store'), [
            'name' => 'JICE 2026',
            'city' => 'Paraíso do Tocantins - TO',
            'start_date' => '2026-12-08',
            'end_date' => '2026-12-10',
            'location_address' => 'IFTO Campus Paraíso',
            'is_active' => '1',
            'copy_establishments_from' => $source->id,
            'schedules' => [
                [
                    'title' => 'Oficina de Robótica',
                    'sport' => 'Oficina',
                    'speaker' => 'Prof. Carlos',
                    'room' => 'Bloco F · Lab 02',
                    'day_date' => '2026-12-08',
                    'start_time' => '08:00',
                    'end_time' => '12:00',
                    'venue_name' => 'IFTO Campus Paraíso',
                ],
            ],
        ])->assertRedirect();

        $jice = Event::query()->where('name', 'JICE 2026')->firstOrFail();
        $this->assertSame(1, $jice->establishments()->count());

        $this->actingAsAdmin()->post(route('events.notices.store', $jice), [
            'title' => 'Mudança de sala',
            'message' => 'Oficina movida para o Auditório.',
            'level' => 'alerta',
        ])->assertRedirect(route('events.guide', $jice));

        $notice = EventNotice::query()->firstOrFail();

        $guide = $this->get(route('events.guide', $jice));
        $guide->assertOk();
        $guide->assertSee('Prof. Carlos');
        $guide->assertSee('Bloco F · Lab 02');
        $guide->assertSee('Mudança de sala');

        $this->actingAsAdmin()->delete(route('notices.destroy', $notice))
            ->assertRedirect(route('events.guide', $jice));
        $this->assertDatabaseMissing('event_notices', ['id' => $notice->id]);
    }

    private function createEvent(): Event
    {
        return Event::query()->create([
            'name' => 'JIFTO 2026',
            'city' => 'Paraíso do Tocantins - TO',
            'start_date' => '2026-11-30',
            'end_date' => '2026-12-04',
            'location_address' => 'IFTO Campus Paraíso',
            'is_active' => true,
        ]);
    }

    private function createSchedule(Event $event): EventSchedule
    {
        return EventSchedule::query()->create([
            'event_id' => $event->id,
            'day_date' => '2026-11-30',
            'day_label' => 'Segunda-feira',
            'start_time' => '19:00',
            'end_time' => '21:00',
            'sport' => 'Geral',
            'title' => 'Abertura',
            'venue_name' => 'Rita Andrade',
            'venue_address' => 'Rua 13, Jardim América',
        ]);
    }
}

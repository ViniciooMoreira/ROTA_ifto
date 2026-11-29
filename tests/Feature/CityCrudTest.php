<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\Establishment;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CityCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_city_admin_routes(): void
    {
        $city = City::query()->create([
            'name' => 'Palmas - TO',
            'campus_address' => 'AE 310 Sul',
            'campus_map_mode' => Event::CAMPUS_MAP_NONE,
        ]);

        $this->get(route('cities.index'))->assertRedirect('/admin');
        $this->get(route('cities.create'))->assertRedirect('/admin');
        $this->post(route('cities.store'), [])->assertRedirect('/admin');
        $this->get(route('cities.show', $city))->assertRedirect('/admin');
        $this->get(route('cities.edit', $city))->assertRedirect('/admin');
        $this->put(route('cities.update', $city), [])->assertRedirect('/admin');
        $this->delete(route('cities.destroy', $city))->assertRedirect('/admin');
    }

    public function test_admin_can_crud_city_and_events_share_city_establishments(): void
    {
        $this->actingAsAdmin()->post(route('cities.store'), [
            'name' => 'Araguaína - TO',
            'campus_address' => 'IFTO Campus Araguaína, Av. Paraguai',
            'campus_map_mode' => Event::CAMPUS_MAP_NONE,
        ])->assertRedirect();

        $city = City::query()->where('name', 'Araguaína - TO')->firstOrFail();

        $this->actingAsAdmin()->post(route('events.store'), [
            'name' => 'JICE Araguaína',
            'city_id' => $city->id,
            'start_date' => '2026-12-10',
            'end_date' => '2026-12-12',
            'is_active' => '1',
            'campus_map_mode' => 'city',
        ])->assertRedirect();

        $event = Event::query()->where('name', 'JICE Araguaína')->firstOrFail();
        $this->assertSame('Araguaína - TO', $event->city);
        $this->assertSame('IFTO Campus Araguaína, Av. Paraguai', $event->location_address);

        Establishment::query()->create([
            'event_id' => $event->id,
            'city_id' => $city->id,
            'name' => 'Hotel Araguaína Central',
            'code' => 'ARA-01',
            'category' => Establishment::CATEGORY_HOSPEDAGEM,
            'group_capacity' => 30,
            'address' => 'Centro, Araguaína - TO',
            'status' => Establishment::STATUS_ATIVO,
        ]);

        $this->actingAsAdmin()->post(route('events.store'), [
            'name' => 'Semana de Licenciatura Araguaína',
            'city_id' => $city->id,
            'start_date' => '2026-12-15',
            'end_date' => '2026-12-17',
            'is_active' => '1',
            'campus_map_mode' => 'city',
        ])->assertRedirect();

        $secondEvent = Event::query()->where('name', 'Semana de Licenciatura Araguaína')->firstOrFail();

        $guide = $this->get(route('events.guide', $secondEvent));
        $guide->assertOk();
        $guide->assertSee('Hotel Araguaína Central');

        $this->actingAsAdmin()->put(route('cities.update', $city), [
            'name' => 'Araguaína - TO',
            'campus_address' => 'Novo Endereço Campus Araguaína',
            'campus_map_mode' => Event::CAMPUS_MAP_NONE,
        ])->assertRedirect(route('cities.show', $city));

        $this->assertDatabaseHas('cities', [
            'id' => $city->id,
            'campus_address' => 'Novo Endereço Campus Araguaína',
        ]);

        $this->actingAsAdmin()->delete(route('cities.destroy', $city))
            ->assertRedirect(route('cities.index'));
        $this->assertDatabaseMissing('cities', ['id' => $city->id]);
    }
}

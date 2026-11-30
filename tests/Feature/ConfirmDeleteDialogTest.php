<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConfirmDeleteDialogTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_include_shared_confirm_delete_dialog(): void
    {
        $city = City::query()->create([
            'name' => 'Paraíso do Tocantins - TO',
            'campus_address' => 'Campus',
            'campus_map_mode' => Event::CAMPUS_MAP_NONE,
        ]);

        $event = Event::query()->create([
            'name' => 'JIFTO 2026',
            'city' => $city->name,
            'city_id' => $city->id,
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-04',
            'location_address' => 'Campus',
            'is_active' => true,
            'campus_map_mode' => Event::CAMPUS_MAP_NONE,
        ]);

        $eventsIndex = $this->actingAsAdmin()->get(route('events.index'));
        $eventsIndex->assertOk();
        $eventsIndex->assertSee('id="confirm-delete-dialog"', false);
        $eventsIndex->assertSee('data-confirm-cancel', false);
        $eventsIndex->assertSee('data-confirm-submit', false);
        $eventsIndex->assertSee('data-confirm-delete', false);
        $eventsIndex->assertSee('data-confirm-type="o evento"', false);
        $eventsIndex->assertSee('data-confirm-name="JIFTO 2026"', false);

        $citiesIndex = $this->actingAsAdmin()->get(route('cities.index'));
        $citiesIndex->assertOk();
        $citiesIndex->assertSee('data-confirm-type="a cidade"', false);
        $citiesIndex->assertSee('data-confirm-name="Paraíso do Tocantins - TO"', false);

        $guide = $this->actingAsAdmin()->get(route('events.guide', $event));
        $guide->assertOk();
        $guide->assertSee('id="confirm-delete-dialog"', false);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Establishment;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TurismoCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_guide_lists_tourism_place_without_changing_other_categories(): void
    {
        $event = Event::query()->create([
            'name' => 'JIFTO 2026',
            'city' => 'Paraíso do Tocantins - TO',
            'start_date' => '2026-11-30',
            'end_date' => '2026-12-04',
            'location_address' => 'Campus Paraíso',
            'is_active' => true,
        ]);

        Establishment::query()->create([
            'event_id' => $event->id,
            'name' => 'Hotel Palmas',
            'code' => 'HOT-01',
            'category' => Establishment::CATEGORY_HOSPEDAGEM,
            'group_capacity' => 20,
            'address' => 'Centro',
            'status' => Establishment::STATUS_ATIVO,
        ]);

        $mapsUrl = 'https://www.google.com/maps/search/?api=1&query='.rawurlencode('Serra do Estrondo, Paraíso do Tocantins - TO');

        Establishment::query()->create([
            'event_id' => $event->id,
            'name' => 'Serra do Estrondo',
            'code' => 'TUR-01',
            'category' => Establishment::CATEGORY_TURISMO,
            'subcategory' => 'Mirante',
            'description' => 'Principal cartão-postal de Paraíso do Tocantins.',
            'address' => 'Serra do Estrondo, S/N, Setor Serrano I, Paraíso do Tocantins - TO',
            'maps_url' => $mapsUrl,
            'image_path' => 'images/turismo/serra-do-estrondo.jpg',
            'image_alt' => 'Vista da Serra do Estrondo em Paraíso do Tocantins',
            'image_credit' => 'Semed Paraíso · CC0 1.0 · Wikimedia Commons',
            'status' => Establishment::STATUS_ATIVO,
        ]);

        $tourism = $this->get(route('events.guide', $event).'?category=turismo');
        $tourism->assertOk();
        $tourism->assertSee('Turismo');
        $tourism->assertSee('Serra do Estrondo');
        $tourism->assertSee('Principal cartão-postal de Paraíso do Tocantins.');
        $tourism->assertSee('Abrir Rota no Maps');
        $tourism->assertSee('Vista da Serra do Estrondo em Paraíso do Tocantins');
        $tourism->assertSee('Foto: Semed Paraíso · CC0 1.0 · Wikimedia Commons');
        $tourism->assertSee('images/turismo/serra-do-estrondo.jpg');
        $tourism->assertSee('query=Serra%20do%20Estrondo%2C%20Para%C3%ADso%20do%20Tocantins%20-%20TO', false);
        $tourism->assertDontSee('Hotel Palmas');

        $lodging = $this->get(route('events.guide', $event).'?category=hospedagem');
        $lodging->assertOk();
        $lodging->assertSee('Hotel Palmas');
        $lodging->assertSee('Abrir Rota no Maps');
        $lodging->assertDontSee('Serra do Estrondo');
        $lodging->assertDontSee('Como chegar');
    }

    public function test_tourism_without_photo_does_not_show_a_placeholder_message(): void
    {
        $event = Event::query()->create([
            'name' => 'JICE 2026',
            'city' => 'Paraíso do Tocantins - TO',
            'start_date' => '2026-12-08',
            'end_date' => '2026-12-10',
            'location_address' => 'Campus Paraíso',
            'is_active' => true,
        ]);

        Establishment::query()->create([
            'event_id' => $event->id,
            'name' => 'Solar Acqua Park',
            'code' => 'TUR-07',
            'category' => Establishment::CATEGORY_TURISMO,
            'description' => 'Opção de lazer e diversão para famílias e amigos.',
            'address' => 'Avenida Abraão José Mendes, 1150, Setor Serrano, Paraíso do Tocantins - TO',
            'status' => Establishment::STATUS_ATIVO,
        ]);

        $response = $this->get(route('events.guide', $event).'?category=turismo');

        $response->assertOk();
        $response->assertSee('Solar Acqua Park');
        $response->assertDontSee('Fotografia oficial ainda não disponível');
    }
}

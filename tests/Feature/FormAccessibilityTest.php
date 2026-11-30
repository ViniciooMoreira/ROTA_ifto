<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormAccessibilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_form_associates_labels_and_shows_portuguese_field_errors(): void
    {
        $page = $this->get(route('admin.login'));
        $page->assertOk();
        $page->assertSee('for="username"', false);
        $page->assertSee('id="username"', false);
        $page->assertSee('for="password"', false);
        $page->assertSee('id="password"', false);
        $page->assertSee('aria-label="obrigatório"', false);

        $response = $this->from(route('admin.login'))->post(route('admin.login.submit'), []);
        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors(['username', 'password']);

        $again = $this->followRedirects($response);
        $again->assertSee('Informe o usuário');
        $again->assertSee('Informe a senha');
        $again->assertSee('aria-invalid="true"', false);
        $again->assertSee('aria-describedby="username-error"', false);
        $again->assertSee('id="username-error"', false);
        $again->assertSee('role="alert"', false);
    }

    public function test_city_create_form_shows_accessible_required_errors(): void
    {
        $this->withSession([config('admin.session_key') => true]);

        $page = $this->get(route('cities.create'));
        $page->assertOk();
        $page->assertSee('for="city-name"', false);
        $page->assertSee('id="city-name"', false);

        $response = $this->from(route('cities.create'))->post(route('cities.store'), []);
        $response->assertRedirect(route('cities.create'));
        $response->assertSessionHasErrors(['name', 'campus_address']);

        $again = $this->followRedirects($response);
        $again->assertSee('Informe o nome');
        $again->assertSee('Informe o endereço do campus');
        $again->assertSee('aria-describedby="name-error"', false);
    }

    public function test_event_create_form_links_start_date_error(): void
    {
        $this->withSession([config('admin.session_key') => true]);

        City::query()->create([
            'name' => 'Paraíso do Tocantins - TO',
            'campus_address' => 'Campus',
            'campus_map_mode' => Event::CAMPUS_MAP_NONE,
        ]);

        $response = $this->from(route('events.create'))->post(route('events.store'), [
            'name' => 'JIFTO',
            'city' => 'Paraíso do Tocantins - TO',
            'end_date' => '2026-12-04',
            'location_address' => 'Campus',
            'is_active' => '1',
            'campus_map_mode' => 'city',
        ]);

        $response->assertRedirect(route('events.create'));
        $response->assertSessionHasErrors(['start_date']);

        $again = $this->followRedirects($response);
        $again->assertSee('Informe a data de início do evento');
        $again->assertSee('aria-describedby="start-date-error"', false);
    }
}

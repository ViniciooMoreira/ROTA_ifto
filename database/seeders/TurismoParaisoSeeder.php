<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Establishment;
use App\Models\Event;
use Illuminate\Database\Seeder;

class TurismoParaisoSeeder extends Seeder
{
    public function run(): void
    {
        $city = City::query()->where('name', 'Paraíso do Tocantins - TO')->first();
        $event = $city
            ? Event::query()->where('city_id', $city->id)->orderBy('id')->first()
            : null;

        if ($city === null || $event === null) {
            return;
        }

        foreach ($this->places() as $place) {
            Establishment::query()->updateOrCreate(
                ['code' => $place['code']],
                array_merge($place, [
                    'event_id' => $event->id,
                    'city_id' => $city->id,
                    'status' => Establishment::STATUS_ATIVO,
                    'group_capacity' => null,
                    'price_range' => null,
                    'phone_whatsapp' => null,
                    'instagram_url' => null,
                    'android_app_url' => null,
                    'ios_app_url' => null,
                ]),
            );
        }
    }

    /**
     * @return list<array<string, string|null>>
     */
    private function places(): array
    {
        return [
            $this->place(
                'TUR-01',
                'Serra do Estrondo',
                'Mirante',
                'Principal cartão-postal de Paraíso do Tocantins. Possui mirantes com vista panorâmica da cidade, trilhas, escadarias e a Capela de Santa Cruz.',
                'Serra do Estrondo, S/N, Setor Serrano I, Paraíso do Tocantins - TO',
                'images/tourism/serra-do-estrondo.jpg',
                'Vista panorâmica da Serra do Estrondo com a capela, o mirante e a cidade ao fundo',
            ),
            $this->place(
                'TUR-02',
                'Parque das Águas Dona Juceneuza Lôbo Alencar',
                'Parque',
                'Espaço de lazer e convivência, ideal para caminhadas, passeios ao ar livre, fotografias e momentos de descanso.',
                'Rua Rio Negro, 434-480, Setor Oeste, Paraíso do Tocantins - TO',
                'images/tourism/parque-das-aguas.jpg',
                'Vista aérea do Parque das Águas Dona Juceneuza Lôbo Alencar, em Paraíso do Tocantins',
            ),
            $this->place(
                'TUR-03',
                'Centro de Vivência Ambiental Antônio Alencar Leão',
                'Natureza',
                'Espaço de preservação ambiental e turismo ecológico, associado à região da Serra do Estrondo.',
                'Rua Marcos de Noronha, Setor Serrano, Serra do Estrondo, Paraíso do Tocantins - TO',
                'images/tourism/centro-vivencia-ambiental.jpg',
                'Fachada do Centro de Vivência Ambiental Antônio Alencar Leão',
            ),
            $this->place(
                'TUR-04',
                'Praça da Cultura José Ribeiro Torres',
                'Praça',
                'Praça tradicional da cidade e ponto de convivência e cultura. Abriga o Museu Histórico João Batista de Brito e o Palácio da Cultura.',
                'Rua 13 de Maio, Centro, Paraíso do Tocantins - TO',
                'images/tourism/praca-da-cultura.jpg',
                'Vista aérea da Praça da Cultura José Ribeiro Torres com o letreiro Eu amo Paraíso',
            ),
            $this->place(
                'TUR-05',
                'Palácio da Cultura e Teatro Municipal Cora Coralina',
                'Cultura',
                'Espaço cultural destinado a apresentações, eventos, atividades artísticas e manifestações culturais do município.',
                'Rua 13 de Maio, s/n, Centro, Paraíso do Tocantins - TO',
                'images/tourism/teatro-cora-coralina.jpg',
                'Interior do Teatro Municipal Cora Coralina durante apresentação',
            ),
            $this->place(
                'TUR-06',
                'Feira Coberta Joaquim Júlio Peixoto',
                'Feira',
                'Espaço tradicional para conhecer a cultura e a gastronomia regional, encontrar produtos locais e experimentar comidas típicas.',
                'Avenida Bernardo Sayão, 1301-1353, Centro, Paraíso do Tocantins - TO',
                'images/tourism/feira-coberta.jpg',
                'Fachada da Feira Coberta Joaquim Júlio Peixoto em reforma',
            ),
            $this->place(
                'TUR-07',
                'Solar Acqua Park',
                'Lazer',
                'Opção de lazer e diversão para famílias e amigos, com estrutura de parque aquático e piscinas.',
                'Avenida Abraão José Mendes, 1150, Setor Serrano, Paraíso do Tocantins - TO',
                'images/tourism/solar-acqua-park.jpg',
                'Área de piscinas do Solar Acqua Park em Paraíso do Tocantins',
            ),
        ];
    }

    /**
     * @return array<string, string|null>
     */
    private function place(
        string $code,
        string $name,
        string $subcategory,
        string $description,
        string $address,
        ?string $imagePath = null,
        ?string $imageAlt = null,
        ?string $imageCredit = null,
    ): array {
        return [
            'code' => $code,
            'name' => $name,
            'category' => Establishment::CATEGORY_TURISMO,
            'subcategory' => $subcategory,
            'description' => $description,
            'address' => $address,
            'maps_url' => 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($name.', Paraíso do Tocantins - TO'),
            'image_path' => $imagePath,
            'image_alt' => $imageAlt,
            'image_credit' => $imageCredit,
        ];
    }
}

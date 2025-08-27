<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = ['Madrid', 'Barcelona', 'Valencia', 'Murcia', 'Alicante', 'Málaga'];

        $neighborhoods = [
            'Madrid' => [
                'Chamberí',
                'Salamanca',
                'Retiro',
                'Centro',
                'Malasaña',
                'Chueca',
                'Lavapiés',
                'La Latina'
            ],
            'Barcelona' => [
                'Eixample',
                'Gràcia',
                'Born',
                'Barceloneta',
                'Sarrià',
                'Poble Sec',
                'Sants',
                'Les Corts'
            ],
            'Valencia' => [
                'Centro',
                'Ruzafa',
                'Benimaclet',
                'Campanar',
                'Extramurs',
                'Ciutat Vella',
                'Patraix',
                'El Carmen'
            ],
            'Murcia' => [
                'Centro',
                'La Flota',
                'El Carmen',
                'Vistabella',
                'San Antón',
                'Santa María de Gracia',
                'Infante Juan Manuel',
                'Espinardo'
            ],
            'Alicante' => [
                'Centro',
                'Ensanche Diputación',
                'Carolinas',
                'Benalúa',
                'Playa de San Juan',
                'Albufereta',
                'Gran Vía',
                'Campoamor'
            ],
            'Málaga' => [
                'Centro',
                'La Malagueta',
                'Pedregalejo',
                'El Limonar',
                'Teatinos',
                'Carretera de Cádiz',
                'Huelin',
                'El Palo'
            ],
        ];


        $types = ['flat', 'apartament', 'penthouse', 'studio', 'house'];

        $operations = ['rent', 'sale'];

        for ($i = 0; $i < 3000; $i++) {
            $city = fake()->randomElement($cities);
            $type = fake()->randomElement($types);
            $operation = fake()->randomElement($operations);


            if ($operation === 'rent') {
                $basePrice = match ($type) {
                    'flat' => fake()->numberBetween(700, 1500),
                    'apartament' => fake()->numberBetween(600, 1200),
                    'penthouse' => fake()->numberBetween(800, 14000),
                    'studio' => fake()->numberBetween(400, 800),
                    'house' => fake()->numberBetween(900, 2000),
                };
            } else {
                $basePrice = match ($type) {
                    'flat'       => fake()->numberBetween(120000, 300000),
                    'apartament' => fake()->numberBetween(100000, 250000),
                    'penthouse'  => fake()->numberBetween(250000, 900000),
                    'studio'     => fake()->numberBetween(80000, 150000),
                    'house'      => fake()->numberBetween(180000, 600000),
                };
            }



            $cityMultiplier = match ($city) {
                'Madrid', 'Barcelona' => 1.3,
                'Valencia', 'Málaga' => 1.2,
                'Alicante' => 1.1,
                'Murcia' => 0.9,
                default => 1.0
            };

            $price = $basePrice * $cityMultiplier;

            $bedrooms = match ($type) {
                'flat' =>  fake()->numberBetween(1, 4),
                'apartament' =>  fake()->numberBetween(1, 2),
                'penthouse' =>  fake()->numberBetween(1, 3),
                'studio' =>  0,
                'house' =>  fake()->numberBetween(2, 5),
            };


            $bathrooms = match ($bedrooms) {
                0 => 1,
                1 => fake()->numberBetween(1, 1),
                2 => fake()->numberBetween(1, 2),
                3 => fake()->numberBetween(2, 2),
                4 => fake()->numberBetween(2, 3),
                default => fake()->numberBetween(2, 4),
            };

            $surface = match ($type) {
                'flat' =>  fake()->numberBetween(60, 120),
                'apartament' =>  fake()->numberBetween(40, 80),
                'penthouse' =>  fake()->numberBetween(60, 120),
                'studio' =>  fake()->numberBetween(25, 45),
                'house' =>  fake()->numberBetween(120, 350),
            };

            Property::create([
                'title' => $this->generateTitle($type, $operation, $city, $bedrooms),
                'description' => $this->generateDescription($type, $bedrooms, $bathrooms, $surface),
                'type' => $type,
                'operation' => $operation,
                'price' => $price,
                'bedrooms' => $bedrooms,
                'bathrooms' => $bathrooms,
                'surface' => $surface,
                'city' => $city,
                'neighborhood' => fake()->randomElement($neighborhoods[$city]),
                'address' => fake()->streetAddress(),
                'garage' => fake()->boolean(60),
                'elevator' => fake()->boolean(70),
                'terrace' => fake()->boolean(40),
                'furnished' => $operation === 'rent' ? fake()->boolean(30) : fake()->boolean(10),
                'year_built' => fake()->numberBetween(1980, 2025),
            ]);
        }
    }


    private function generateTitle(string $type, string $operation, string $city, int $bedrooms): string
    {
        $typeLabel = ucfirst($type);
        $operationLabel = $operation === 'sale' ? 'for sale' : 'for rent';
        $bedroomText = $bedrooms === 0 ? '' : " with {$bedrooms} bedrooms";

        return "{$typeLabel} {$operationLabel} in {$city}{$bedroomText}";
    }

    private function generateDescription(string $type, int $bedrooms, int $bathrooms, int $surface): string
    {
        $descriptions = [
            "Magnificent {$type} of {$surface}m² with {$bedrooms} bedrooms and {$bathrooms} bathrooms.",
            "Beautiful {$type} completely renovated with {$surface}m².",
            "Spectacular {$type} in a prime location with {$bedrooms} bedrooms.",
            "Bright {$type} of {$surface}m² ready to move in.",
            "Exclusive {$type} with high-quality finishes and {$bathrooms} full bathrooms.",
        ];

        return fake()->randomElement($descriptions);
    }
}

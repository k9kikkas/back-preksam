<?php

namespace Database\Factories;

use App\Models\Program;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Program>
 */
class ProgramFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Rännak läbi Päikesesüsteemi',
                'Tähistaeva saladused',
                'Kosmonaut Veenuse seiklus',
                'Planeetide avastajad',
                'Galaktika serval',
                'Laste täheõhtu',
            ]),
            'description' => fake()->randomElement([
                'Avasta planeete, tähti ja kaugeid galaktikaid kaasahaaraval rännakul läbi universumi.',
                'Tule kogu perega planetaariumisse ning vaata, milliseid lugusid öine tähistaevas peidab.',
                'Kosmonaut Veenus viib sind lõbusale avastusretkele ja tutvustab meie Päikesesüsteemi.',
                'Õpi tundma tähtkujusid ja universumi põnevaid objekte planetaariumi suure kupli all.',
                'Koge kaasahaaravat tähistaeva programmi, mis sobib nii noortele kui ka täiskasvanutele.',
            ]),
            'images' => null,
            'date' => fake()->dateTimeBetween('now', '+90 days')->format('Y-m-d'),
            'duration' => fake()->randomElement(['45 minutit', '1 tund', '1,5 tundi']),
            'age_restriction' => fake()->randomElement(['Kogu pere', '6+', '12+', '18+']),
            'price' => fake()->randomElement([0, 6, 10, 13, 16, 25]),
        ];
    }
}

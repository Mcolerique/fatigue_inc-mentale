<?php

namespace Database\Factories;

use App\Models\Invention;
use App\Models\Myuser;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invention>
 */
class InventionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom_invention' => fake()->sentence(3),
            'date_invention' => fake()->dateTimeBetween('+1 year', '+20 years')->format('Y-m-d'),
            'ref_image' => fake()->uuid().'.png',
            'description' => fake()->paragraph(),
            'createur' => Myuser::factory(),
            'validee' => false,
        ];
    }

    /**
     * Invention acceptée par un administrateur.
     */
    public function validee(): static
    {
        return $this->state(fn (array $attributes): array => [
            'validee' => true,
        ]);
    }
}

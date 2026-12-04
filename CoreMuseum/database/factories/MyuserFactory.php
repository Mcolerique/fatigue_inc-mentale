<?php

namespace Database\Factories;

use App\Models\Myuser;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Myuser>
 */
class MyuserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'identifiant' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'mot_de_passe' => 'password',
            'conservation' => 'courte',
            'statut' => 'attente',
            'role' => 'user',
        ];
    }

    /**
     * Compte validé par un administrateur.
     */
    public function valide(): static
    {
        return $this->state(fn (array $attributes): array => [
            'statut' => 'valide',
        ]);
    }

    /**
     * Compte administrateur validé.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes): array => [
            'statut' => 'valide',
            'role' => 'admin',
        ]);
    }
}

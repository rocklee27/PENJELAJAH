<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'nik' => fake()->unique()->numerify('################'),
            'wa' => fake()->numerify('08##########'),
            'paket' => fake()->randomElement(['haji', 'umroh']),
            'status_dokumen' => fake()->randomElement(['kurang', 'pending', 'lengkap']),
            'status_bayar' => fake()->randomElement(['belum', 'dp', 'lunas']),
            'tanggal_keberangkatan' => fake()->dateTimeBetween('+1 month', '+3 months'),
            'tanggal_pulang' => fake()->dateTimeBetween('+1 month 15 days', '+3 months 15 days'),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}

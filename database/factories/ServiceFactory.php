<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'  =>fake()->randomElement(['Ganti oli', 'Service menyeluruh', 'Ganti ban', 'Ganti rem', 'Ganti oli garden']),
            'price' =>fake()->numberBetween(50000, 500000),
            'description'   =>fake()->optional()->sentence(),
            'is_active' =>true,
        ];
    }
}

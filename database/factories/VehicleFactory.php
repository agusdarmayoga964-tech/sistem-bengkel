<?php

namespace Database\Factories;

use App\Models\Vehicle;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $vehicle = fake()->randomElement([
            ['brand' =>'Honda', 'model' =>'Beat'],
            ['brand' =>'Honda', 'model' =>'Vario'],
            ['brand' =>'Yamaha', 'model' =>'NMAX'],
            ['brand' =>'Yamaha', 'model' =>'Aerox'],
            ['brand' =>'Toyota', 'model' =>'Avanza'],
            ['brand' =>'Suzuki', 'model' =>'Ertiga']

        ]);
        return [
            'customer_id'   =>Customer::factory(),
            'plate_number'  => strtoupper(fake()->unique()->bothify('???###')),
            'brand'         => $vehicle['brand'],
            'model'         =>$vehicle['model'],
            'year'          =>fake()->numberBetween(2000,2024),
            'color'         =>fake()->randomElement(['Hitam', 'Putih', 'Merah', 'Biru', 'Silver', 'Abu-Abu']),
        ];
    }
}

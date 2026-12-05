<?php

namespace Database\Factories;

use App\Models\SparePart;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SparePart>
 */
class SparePartFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $purchase = fake()->numberBetween(20000, 400000);
        return [
            'code'  =>'Sp-'. strtoupper(fake()->unique()->bothify('???###')),
            'name'  =>fake()->randomElement([
                'Oli Mesin', 'Oli Garden', 'Kampas Rem', 'Busi', 'Lampu Desan', 'Aki', 'Filter Udara'
            ]),
            'unit'=>fake()->randomElement(['pcs', 'liter', 'set', 'botol']),
            'purchase_price' =>$purchase,
            'selling_price' =>$purchase + fake()->numberBetween(5000, 50000),
            'stock' =>fake()->numberBetween(0, 50),
            'min_stock' =>fake()->numberBetween(3, 10),
            'is_active' =>true,
        ];
    }
}

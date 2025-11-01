<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Nette\Utils\Random;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $i = 0;
        // add 10 computer accessories name
        $accessories = [
            'Wireless Mouse',
            'Mechanical Keyboard',
            'USB-C Hub',
            'Gaming Headset',
            'Webcam',
            'External Hard Drive',
            'Laptop Stand',
            'Monitor Riser',
            'Bluetooth Speaker',
            'Mouse Pad',
        ];
        // pick a random accessory name
        $name = $this->faker->randomElement($accessories);

        // add a random suffix number (1–999) for uniqueness
        $uniqueSuffix = $this->faker->unique()->numberBetween(1, 999);

        return [
            'name' => $name . ' ' . $uniqueSuffix,
            'sku' => 'SKU-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
            'price' => fake()->randomFloat(2, 10, 500), // Price between 10.00 and 500.00
            'quantity' => fake()->numberBetween(0, 100), // Stock between 0 and 100
            'description' => fake()->paragraph(2),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}

<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class ProductPriceHistoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Product prices mapping (base prices)
        $productPrices = [
            1 => 1599,
            2 => 1279,
            3 => 1449,
            4 => 1649,
            5 => 1099,
            6 => 59990,
            7 => 35990,
            8 => 25959,
            9 => 45000,
            10 => 48000,
            11 => 95900,
            12 => 1880,
            13 => 10000,
            14 => 58120,
            15 => 60000,
            16 => 1500,
            17 => 34500,
            18 => 54000,
            19 => 1999,
            20 => 6000,
            21 => 4112,
            22 => 3000,
            23 => 5500,
            24 => 88000,
            25 => 98080,
            26 => 18900,
            27 => 90000,
            28 => 45500,
            29 => 92000,
            30 => 49600,
            31 => 32500
        ];

        // Get a random product ID
        $productId = $this->faker->numberBetween(1, 31);
        
        // Get base price for the product
        $basePrice = $productPrices[$productId];
        
        // Determine if this should be a spike price (10% chance)
        $isSpike = $this->faker->boolean(10);
        
        if ($isSpike) {
            // Generate a spike price (50-100% increase or 30-50% decrease)
            $direction = $this->faker->boolean(70) ? 1 : -1; // 70% chance of increase
            if ($direction > 0) {
                $multiplier = $this->faker->randomFloat(2, 1.5, 2.0); // 50-100% increase
            } else {
                $multiplier = $this->faker->randomFloat(2, 0.5, 0.7); // 30-50% decrease
            }
            $price = $basePrice * $multiplier;
        } else {
            // Normal price with small random variation (-2% to +2%)
            $variation = $this->faker->randomFloat(3, -0.02, 0.02);
            $price = $basePrice * (1 + $variation);
        }
        
        // Ensure minimum price
        $price = max($price, $basePrice * 0.4);
        
        // Generate a date within the last 90 days
        $date = $this->faker->dateTimeBetween('-90 days', 'now');
        
        return [
            'product_id' => $productId,
            'price' => round($price, 2),
            'created_at' => $date,
            'updated_at' => $date,
        ];
    }
} 
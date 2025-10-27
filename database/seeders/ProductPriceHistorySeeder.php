<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProductPriceHistory;
use Carbon\Carbon;

class ProductPriceHistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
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

        foreach ($productPrices as $productId => $basePrice) {
            $records = [];
            $startDate = Carbon::parse('2025-04-01');
            
            // Generate spike days (2-3 spikes in the month)
            $spikeDays = array_rand(range(1, 30), rand(2, 3));
            
            // Generate exactly 30 records for April 2025
            for ($day = 0; $day < 30; $day++) {
                $currentDate = $startDate->copy()->addDays($day);
                
                // Check if current day is a spike day
                if (in_array($day, $spikeDays)) {
                    // Generate a spike price (50-100% increase or 30-50% decrease)
                    $direction = rand(0, 1) ? 1 : -1;
                    if ($direction > 0) {
                        $multiplier = rand(150, 200) / 100; // 50-100% increase
                    } else {
                        $multiplier = rand(50, 70) / 100; // 30-50% decrease
                    }
                    $price = $basePrice * $multiplier;
                } else {
                    // Normal price with small random variation (-2% to +2%)
                    $variation = rand(-20, 20) / 1000; // Convert to percentage
                    $price = $basePrice * (1 + $variation);
                }
                
                // Ensure minimum price
                $price = max($price, $basePrice * 0.4);
                
                // Add some randomness to updated_at (0 to 12 hours after created_at)
                $updatedAt = $currentDate->copy()->addSeconds(rand(0, 43200));
                
                $records[] = [
                    'product_id' => $productId,
                    'price' => round($price, 2),
                    'created_at' => $currentDate,
                    'updated_at' => $updatedAt,
                ];
            }
            
            // Insert all 30 records for this product
            ProductPriceHistory::insert($records);
        }
    }
} 
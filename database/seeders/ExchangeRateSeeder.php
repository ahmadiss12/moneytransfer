<?php

namespace Database\Seeders;

use App\Models\ExchangeRate;
use Illuminate\Database\Seeder;

class ExchangeRateSeeder extends Seeder
{
    /**
     * Seed default exchange rates
     */
    public function run(): void
    {
        $rates = [
            // USD to other currencies
            ['from_currency' => 'USD', 'to_currency' => 'EUR', 'rate' => 0.92, 'fee_percentage' => 2.0],
            ['from_currency' => 'USD', 'to_currency' => 'GBP', 'rate' => 0.79, 'fee_percentage' => 2.0],
            ['from_currency' => 'USD', 'to_currency' => 'JPY', 'rate' => 150.0, 'fee_percentage' => 2.0],
            ['from_currency' => 'USD', 'to_currency' => 'CAD', 'rate' => 1.35, 'fee_percentage' => 2.0],
            ['from_currency' => 'USD', 'to_currency' => 'AUD', 'rate' => 1.52, 'fee_percentage' => 2.0],
            ['from_currency' => 'USD', 'to_currency' => 'LBP', 'rate' => 90000.0, 'fee_percentage' => 2.0],
            
            // EUR to other currencies
            ['from_currency' => 'EUR', 'to_currency' => 'USD', 'rate' => 1.09, 'fee_percentage' => 2.0],
            ['from_currency' => 'EUR', 'to_currency' => 'GBP', 'rate' => 0.86, 'fee_percentage' => 2.0],
            
            // GBP to other currencies
            ['from_currency' => 'GBP', 'to_currency' => 'USD', 'rate' => 1.27, 'fee_percentage' => 2.0],
            ['from_currency' => 'GBP', 'to_currency' => 'EUR', 'rate' => 1.16, 'fee_percentage' => 2.0],
            
            // LBP to USD
            ['from_currency' => 'LBP', 'to_currency' => 'USD', 'rate' => 0.00001111, 'fee_percentage' => 2.0],
        ];
        
        foreach ($rates as $rate) {
            ExchangeRate::firstOrCreate(
                [
                    'from_currency' => $rate['from_currency'],
                    'to_currency' => $rate['to_currency'],
                ],
                array_merge($rate, [
                    'is_active' => true,
                    'min_amount' => 10.00,
                    'max_amount' => 100000.00,
                ])
            );
        }
        
        $this->command->info('Exchange rates seeded successfully!');
    }
}


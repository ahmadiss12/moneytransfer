<?php

namespace App\Services;

use App\Models\ExchangeRate;

class ExchangeRateService
{
    /**
     * Get exchange rate for currency pair
     */
    public function getRate(string $fromCurrency, string $toCurrency)
    {
        return ExchangeRate::getRate($fromCurrency, $toCurrency);
    }
}


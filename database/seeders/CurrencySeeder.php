<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    /**
     * Popular world currencies (ISO 4217).
     */
    protected array $currencies = [
        ['code' => 'USD', 'name' => 'US Dollar', 'symbol' => '$', 'precision' => 2],
        ['code' => 'EUR', 'name' => 'Euro', 'symbol' => '€', 'precision' => 2],
        ['code' => 'GBP', 'name' => 'British Pound', 'symbol' => '£', 'precision' => 2],
        ['code' => 'JPY', 'name' => 'Japanese Yen', 'symbol' => '¥', 'precision' => 0],
        ['code' => 'CHF', 'name' => 'Swiss Franc', 'symbol' => 'CHF', 'precision' => 2],
        ['code' => 'CAD', 'name' => 'Canadian Dollar', 'symbol' => 'C$', 'precision' => 2],
        ['code' => 'AUD', 'name' => 'Australian Dollar', 'symbol' => 'A$', 'precision' => 2],
        ['code' => 'CNY', 'name' => 'Chinese Yuan', 'symbol' => '¥', 'precision' => 2],
        ['code' => 'INR', 'name' => 'Indian Rupee', 'symbol' => '₹', 'precision' => 2],
        ['code' => 'AED', 'name' => 'UAE Dirham', 'symbol' => 'د.إ', 'precision' => 2],
        ['code' => 'SGD', 'name' => 'Singapore Dollar', 'symbol' => 'S$', 'precision' => 2],
        ['code' => 'HKD', 'name' => 'Hong Kong Dollar', 'symbol' => 'HK$', 'precision' => 2],
        ['code' => 'MXN', 'name' => 'Mexican Peso', 'symbol' => '$', 'precision' => 2],
        ['code' => 'BRL', 'name' => 'Brazilian Real', 'symbol' => 'R$', 'precision' => 2],
        ['code' => 'ZAR', 'name' => 'South African Rand', 'symbol' => 'R', 'precision' => 2],
        ['code' => 'KRW', 'name' => 'South Korean Won', 'symbol' => '₩', 'precision' => 0],
        ['code' => 'SAR', 'name' => 'Saudi Riyal', 'symbol' => '﷼', 'precision' => 2],
        ['code' => 'PLN', 'name' => 'Polish Złoty', 'symbol' => 'zł', 'precision' => 2],
        ['code' => 'THB', 'name' => 'Thai Baht', 'symbol' => '฿', 'precision' => 2],
        ['code' => 'IDR', 'name' => 'Indonesian Rupiah', 'symbol' => 'Rp', 'precision' => 0],
        ['code' => 'MYR', 'name' => 'Malaysian Ringgit', 'symbol' => 'RM', 'precision' => 2],
        ['code' => 'PHP', 'name' => 'Philippine Peso', 'symbol' => '₱', 'precision' => 2],
        ['code' => 'CZK', 'name' => 'Czech Koruna', 'symbol' => 'Kč', 'precision' => 2],
        ['code' => 'SEK', 'name' => 'Swedish Krona', 'symbol' => 'kr', 'precision' => 2],
        ['code' => 'NOK', 'name' => 'Norwegian Krone', 'symbol' => 'kr', 'precision' => 2],
        ['code' => 'DKK', 'name' => 'Danish Krone', 'symbol' => 'kr', 'precision' => 2],
        ['code' => 'NZD', 'name' => 'New Zealand Dollar', 'symbol' => 'NZ$', 'precision' => 2],
        ['code' => 'EGP', 'name' => 'Egyptian Pound', 'symbol' => 'E£', 'precision' => 2],
        ['code' => 'TRY', 'name' => 'Turkish Lira', 'symbol' => '₺', 'precision' => 2],
        ['code' => 'RUB', 'name' => 'Russian Ruble', 'symbol' => '₽', 'precision' => 2],
    ];

    public function run(): void
    {
        foreach ($this->currencies as $currency) {
            Currency::query()->firstOrCreate(
                ['code' => $currency['code']],
                [
                    'name' => $currency['name'],
                    'symbol' => $currency['symbol'],
                    'precision' => $currency['precision'],
                ]
            );
        }
    }
}

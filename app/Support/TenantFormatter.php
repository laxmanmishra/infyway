<?php

namespace App\Support;

use App\Models\Tenant;
use Carbon\CarbonInterface;

class TenantFormatter
{
    public function tenant(): ?Tenant
    {
        $tenant = app()->bound('tenant') ? app('tenant') : null;

        if ($tenant instanceof Tenant) {
            return $tenant;
        }

        $tenantId = app()->bound('tenant_id') ? app('tenant_id') : null;

        if (!$tenantId) {
            return null;
        }

        return Tenant::query()->find($tenantId);
    }

    public function dateFormat(): string
    {
        $tenant = $this->tenant();

        if (!$tenant) {
            return 'Y-m-d';
        }

        $format = data_get($tenant->settings, 'date_format');

        if (!is_string($format) || $format === '') {
            return 'Y-m-d';
        }

        return $format;
    }

    public function formatDate($date): ?string
    {
        if (!$date) {
            return null;
        }

        if ($date instanceof CarbonInterface) {
            return $date->format($this->dateFormat());
        }

        return null;
    }

    public function currencySymbol(?string $currencyCode): string
    {
        $code = strtoupper((string) $currencyCode);

        return match ($code) {
            'USD' => '$',
            'INR' => '₹',
            'AED' => 'د.إ',
            'EUR' => '€',
            'GBP' => '£',
            'JPY' => '¥',
            default => $code,
        };
    }

    public function formatMoney($amount, ?string $currencyCode): string
    {
        $value = is_numeric($amount) ? (float) $amount : 0.0;
        $symbol = $this->currencySymbol($currencyCode);

        return $symbol . ' ' . number_format($value, 2, '.', ',');
    }
}

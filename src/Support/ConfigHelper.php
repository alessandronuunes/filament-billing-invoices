<?php

declare(strict_types=1);

namespace AlessandroNuunes\FilamentBillingInvoices\Support;

class ConfigHelper
{
    /**
     * Get a configuration value from the plugin config.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        return config('filament-billing-invoices.'.$key, $default);
    }
}

<?php

declare(strict_types=1);

namespace AlessandroNuunes\FilamentBillingInvoices;

use AlessandroNuunes\FilamentBillingInvoices\Pages\Billing\ManagePlanAndInvoices;
use Filament\Contracts\Plugin;
use Filament\Panel;

class FilamentBillingInvoicesPlugin implements Plugin
{
    public function getId(): string
    {
        return 'filament-billing-invoices';
    }

    public function register(Panel $panel): void
    {
        $panel->pages([
            ManagePlanAndInvoices::class,
        ]);
    }

    public function boot(Panel $panel): void
    {
        //
    }

    public static function make(): static
    {
        return new static;
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(resolve(static::class)->getId());

        return $plugin;
    }
}

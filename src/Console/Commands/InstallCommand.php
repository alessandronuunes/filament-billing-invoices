<?php

declare(strict_types=1);

namespace AlessandroNuunes\FilamentBillingInvoices\Console\Commands;

use Illuminate\Console\Command;

class InstallCommand extends Command
{
    protected $signature = 'filament-billing-invoices:install';

    protected $description = 'Install the filament-billing-invoices package';

    public function handle(): int
    {
        $tags = [
            'filament-billing-invoices-config',
            'filament-billing-invoices-migrations',
            'filament-billing-invoices-translations',
        ];

        foreach ($tags as $tag) {
            $this->call('vendor:publish', [
                '--tag' => $tag,
                '--force' => true,
            ]);
        }

        $this->components->info('FilamentBillingInvoices was installed successfully.');

        return self::SUCCESS;
    }
}

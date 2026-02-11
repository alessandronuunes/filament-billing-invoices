<?php

declare(strict_types=1);

namespace AlessandroNuunes\FilamentBillingInvoices;

use AlessandroNuunes\FilamentBillingInvoices\Console\Commands\InstallCommand;
use AlessandroNuunes\FilamentBillingInvoices\Controllers\DownloadInvoiceController;
use Illuminate\Support\Facades\Route;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentBillingInvoicesServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-billing-invoices';

    public function configurePackage(Package $package): void
    {
        $package
            ->name(static::$name)
            ->hasConfigFile()
            ->hasViews()
            ->hasTranslations()
            ->hasCommands([
                InstallCommand::class,
            ]);
    }

    public function packageBooted(): void
    {
        $this->registerRoutes();
    }

    protected function registerRoutes(): void
    {
        $path = config('filament-billing-invoices.invoice_download_path');
        $name = config('filament-billing-invoices.invoice_download_route');

        if ($path && $name) {
            Route::middleware(['web', 'auth'])->group(function () use ($path, $name): void {
                Route::get($path, DownloadInvoiceController::class)->name($name);
            });
        }
    }
}

# FilamentBillingInvoices

A Filament plugin for FilamentBillingInvoices.

## Requirements

- PHP 8.2 or higher
- Laravel 11.x or 12.x
- Filament 4.x or 5.x

## Installation

Install the package via Composer:

```bash
composer require alessandro-nuunes/filament-billing-invoices
```

Publish the configuration, migrations, and translations:

```bash
php artisan filament-billing-invoices:install
```

Or publish them individually:

```bash
php artisan vendor:publish --tag="filament-billing-invoices-config"
```

```bash
php artisan vendor:publish --tag="filament-billing-invoices-migrations"
php artisan migrate
```

```bash
php artisan vendor:publish --tag="filament-billing-invoices-translations"
```

## Configuration

### Register the Plugin

Add the plugin to your Filament panel configuration:

```php
use AlessandroNuunes\FilamentBillingInvoices\FilamentBillingInvoicesPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        ->plugins([
            FilamentBillingInvoicesPlugin::make(),
        ]);
}
```

### Customize Configuration

Edit `config/filament-billing-invoices.php` to customize the plugin behavior.


## Theme / Styling (required)

For the plugin styles to work correctly, add the `@source` directive to your theme file (e.g. `resources/css/filament/admin/theme.css`):

**If installed via Composer (vendor):**

```css
@source '../../../../vendor/alessandro-nuunes/filament-billing-invoices/resources/views/**/*';
```

**If the package is local (e.g. `packages/filament-billing-invoices`):**

```css
@source '../../../../packages/filament-billing-invoices/resources/views/**/*';
```

Then run:

```bash
npm run build
```

## Usage

<!-- Describe how to use the plugin here -->

## License

This package is open-sourced software licensed under the [MIT license](LICENSE.md).

## Author

**AlessandroNuunes**

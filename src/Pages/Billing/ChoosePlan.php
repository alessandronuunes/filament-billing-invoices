<?php

declare(strict_types=1);

namespace AlessandroNuunes\FilamentBillingInvoices\Pages\Billing;

use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class ChoosePlan extends Page
{
    protected static ?string $title = 'Escolher Plano';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $slug = 'billing/upgrade';

    protected string $view = 'filament-billing-invoices::pages.billing.choose-plan';

    public function getTitle(): string|Htmlable
    {
        return 'Escolher Plano';
    }

    public function getHeading(): string|Htmlable
    {
        return 'Escolher Plano';
    }

    public function getTenant(): ?Model
    {
        return Filament::getTenant();
    }

    /**
     * @return Collection<int, array{name: string, stripe_price_id: string, interval: string, interval_count: int}>
     */
    public function getAvailablePlans(): Collection
    {
        $plans = config('filament-billing-invoices.plans', []);
        $flattened = collect();

        foreach ($plans as $plansByInterval) {
            foreach ($plansByInterval as $plan) {
                $priceId = $plan['stripe_price_id'] ?? null;
                if ($priceId) {
                    $flattened->push([
                        'name' => $plan['name'] ?? 'Plano',
                        'stripe_price_id' => $priceId,
                        'interval' => $plan['interval'] ?? 'month',
                        'interval_count' => $plan['interval_count'] ?? 1,
                    ]);
                }
            }
        }

        return $flattened;
    }

    public function getBillingPageUrl(): string
    {
        $tenant = $this->getTenant();
        if (! $tenant) {
            return Filament::getPanel()->getUrl();
        }

        return route(config('filament-billing-invoices.billing_page_route'), ['tenant' => $tenant->getRouteKey()]);
    }

    public function checkout(string $stripePriceId): mixed
    {
        $tenant = $this->getTenant();

        if (! $tenant || ! method_exists($tenant, 'owner') || ! $tenant->owner) {
            Notification::make()
                ->title('Erro')
                ->body('Tenant ou owner não encontrado.')
                ->danger()
                ->send();

            return null;
        }

        $owner = $tenant->owner;

        if (! $owner->hasStripeId()) {
            $owner->createAsStripeCustomer();
        }

        $metadataKey = config('filament-billing-invoices.metadata_tenant_key', 'tenant_id');

        return $owner
            ->newSubscription('default', $stripePriceId)
            ->withMetadata([$metadataKey => (string) $tenant->getKey()])
            ->checkout([
                'success_url' => $this->getBillingPageUrl().'?checkout=success',
                'cancel_url' => $this->getBillingPageUrl().'?checkout=cancelled',
            ])
            ->redirect();
    }
}

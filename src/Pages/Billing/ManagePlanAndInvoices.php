<?php

declare(strict_types=1);

namespace AlessandroNuunes\FilamentBillingInvoices\Pages\Billing;

use AlessandroNuunes\FilamentBillingInvoices\Actions\SubscribeAction;
use AlessandroNuunes\FilamentBillingInvoices\Enums\InvoiceStatus;
use Filament\Facades\Filament;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Stripe\Exception\InvalidRequestException;

class ManagePlanAndInvoices extends Page
{
    protected static ?string $navigationLabel = 'Plano e Faturas';

    protected static ?string $title = 'Plano e Faturas';

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-credit-card';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Billing';
    }

    protected static ?string $slug = 'billing';

    protected string $view = 'filament-billing-invoices::pages.billing.manage-plan-and-invoices';

    public function getTitle(): string|Htmlable
    {
        return 'Plano e Faturas';
    }

    public function getHeading(): string|Htmlable
    {
        return 'Plano e Faturas';
    }

    public function mount(): void
    {
        if (request()->query('action') === 'subscribe') {
            $this->mountAction('subscribe');
        }
    }

    public function getTenant(): ?Model
    {
        return Filament::getTenant();
    }

    public function getCurrentPlanName(): string
    {
        $stripePriceId = $this->getActiveSubscriptionStripePrice();

        if (! $stripePriceId) {
            return 'Plano Gratuito';
        }

        return $this->resolvePlanNameFromStripePrice($stripePriceId);
    }

    public function getCurrentPlanDescription(): string
    {
        if (! $this->getActiveSubscriptionStripePrice()) {
            return 'Experimente o sistema com recursos limitados. Faça upgrade para desbloquear todos os recursos.';
        }

        return 'Seu plano atual está ativo. Gerencie sua assinatura nas configurações.';
    }

    public function hasActiveSubscription(): bool
    {
        return (bool) $this->getActiveSubscriptionStripePrice();
    }

    public function getInvoices(): Collection
    {
        $tenant = $this->getTenant();

        if (! $tenant || ! method_exists($tenant, 'owner') || ! $tenant->owner) {
            return collect();
        }

        $owner = $tenant->owner;

        if (! $owner->hasStripeId()) {
            return collect();
        }

        try {
            return $owner->invoices();
        } catch (InvalidRequestException $e) {
            if (str_contains($e->getMessage(), 'No such customer')) {
                $owner->forceFill(['stripe_id' => null])->save();
            }

            return collect();
        }
    }

    public function getInvoiceStatus(?string $status): ?InvoiceStatus
    {
        return InvoiceStatus::tryFromStripe($status);
    }

    public function getInvoiceDownloadUrl(string $invoiceId): string
    {
        return route(config('filament-billing-invoices.invoice_download_route'), [
            'tenant' => $this->getTenant()?->getRouteKey(),
            'invoice' => $invoiceId,
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [];
    }

    public function subscribeAction(): SubscribeAction
    {
        $tenant = $this->getTenant();

        return SubscribeAction::make()
            ->label(config('filament-billing-invoices.labels.upgrade_button'))
            ->brandLogo($tenant?->logo_url ?? null)
            ->closeableWithEsc(! $this->hasPastDueSubscription())
            ->currentTier($this->resolveTierFromStripePrice($this->getActiveSubscriptionStripePrice()));
    }

    public function hasPastDueSubscription(): bool
    {
        $tenant = $this->getTenant();

        if (! $tenant) {
            return false;
        }

        $subscriptionModel = config('filament-billing-invoices.subscription_model');
        $scope = config('filament-billing-invoices.subscription_scope');

        return $subscriptionModel::{$scope}($tenant)
            ->whereIn('stripe_status', ['past_due', 'unpaid'])
            ->exists();
    }

    protected function getActiveSubscriptionStripePrice(): ?string
    {
        $subscription = $this->getTenantSubscription();

        if ($subscription?->stripe_price) {
            return $subscription->stripe_price;
        }

        return $this->getStripePriceFromStripeApi();
    }

    protected function getStripePriceFromStripeApi(): ?string
    {
        $tenant = $this->getTenant();

        if (! $tenant?->owner?->hasStripeId()) {
            return null;
        }

        try {
            $stripeSubs = $tenant->owner->stripe()->subscriptions->all([
                'customer' => $tenant->owner->stripe_id,
                'status' => 'active',
                'limit' => 1,
            ]);
        } catch (InvalidRequestException) {
            return null;
        }

        $subscription = $stripeSubs->data[0] ?? null;

        if (! $subscription) {
            return null;
        }

        $firstItem = $subscription->items->data[0] ?? null;

        return $firstItem?->price?->id;
    }

    protected function getTenantSubscription(): ?object
    {
        $tenant = $this->getTenant();

        if (! $tenant || ! method_exists($tenant, 'owner') || ! $tenant->owner) {
            return null;
        }

        $subscriptionModel = config('filament-billing-invoices.subscription_model');
        $scope = config('filament-billing-invoices.subscription_scope');

        $subscription = $subscriptionModel::{$scope}($tenant)
            ->active()
            ->first();

        if ($subscription) {
            return $subscription;
        }

        $subscription = $subscriptionModel::query()
            ->where('user_id', $tenant->owner->id)
            ->active()
            ->first();

        if ($subscription) {
            $subscription->update([
                'billable_type' => $tenant::class,
                'billable_id' => $tenant->id,
            ]);
        }

        return $subscription;
    }

    protected function resolvePlanNameFromStripePrice(?string $stripePriceId): string
    {
        if (! $stripePriceId) {
            return 'Plano Ativo';
        }

        $plans = config('filament-billing-invoices.plans', []);

        foreach ($plans as $plansByInterval) {
            foreach ($plansByInterval as $plan) {
                if (($plan['stripe_price_id'] ?? '') === $stripePriceId) {
                    return $plan['name'] ?? 'Plano Ativo';
                }
            }
        }

        return 'Plano Ativo';
    }

    protected function resolveTierFromStripePrice(?string $stripePriceId): ?string
    {
        if (! $stripePriceId) {
            return null;
        }

        $plans = config('filament-billing-invoices.plans', []);
        $tiers = array_keys(config('filament-billing-invoices.tiers', []));

        foreach ($plans as $plansByInterval) {
            foreach ($plansByInterval as $colIndex => $plan) {
                if (($plan['stripe_price_id'] ?? '') === $stripePriceId) {
                    return $tiers[$colIndex] ?? null;
                }
            }
        }

        return null;
    }
}

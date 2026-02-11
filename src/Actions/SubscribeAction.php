<?php

declare(strict_types=1);

namespace AlessandroNuunes\FilamentBillingInvoices\Actions;

use Closure;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Illuminate\Contracts\Support\Htmlable;

class SubscribeAction extends Action
{
    protected string|Htmlable|Closure|null $brandLogo = null;

    protected bool $closeableWithEsc = true;

    protected string|Closure|null $currentTier = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->name('subscribe');

        $this->modalWidth(Width::Screen);

        $this->modalContent(function (): \Illuminate\Contracts\View\View {
            $brandLogo = $this->evaluate($this->brandLogo);
            $plans = $this->getPlansGroupedByInterval();
            $currentTier = $this->evaluate($this->currentTier);

            return view('filament-billing-invoices::actions.subscribe.content', [
                'brandLogo' => $brandLogo,
                'plansByInterval' => $plans,
                'billedPeriods' => $this->getBilledPeriodsLabels(),
                'labels' => $this->getLabels(),
                'currentTier' => $currentTier,
            ]);
        });

        $this->registerModalActions([
            Action::make('checkout')
                ->label(fn (): string => $this->getConfigLabel('proceed_to_checkout'))
                ->color('primary')
                ->size('lg')
                ->action(function (array $arguments): mixed {
                    $stripePriceId = $arguments['stripe_price_id'] ?? null;

                    if (empty($stripePriceId)) {
                        Notification::make()
                            ->title($this->getConfigLabel('error'))
                            ->body($this->getConfigLabel('no_plan_selected_error'))
                            ->danger()
                            ->send();

                        return null;
                    }

                    return $this->performCheckout($stripePriceId);
                }),
        ]);

        $this->closeModalByClickingAway(false);
        $this->closeModalByEscaping(fn (): bool => $this->closeableWithEsc);
        $this->modalCloseButton(fn (): bool => $this->closeableWithEsc);
        $this->modalCancelAction(false);
        $this->modalSubmitAction(false);
        $this->modalHeading(fn (): string => $this->closeableWithEsc ? "\u{200B}" : '');

        $this->extraModalWindowAttributes([
            'class' => 'subscription-modal-wrapper',
        ]);
    }

    public function brandLogo(string|Htmlable|Closure|null $logo): static
    {
        $this->brandLogo = $logo;

        return $this;
    }

    public function closeableWithEsc(bool $value = true): static
    {
        $this->closeableWithEsc = $value;

        return $this;
    }

    public function currentTier(string|Closure|null $tier): static
    {
        $this->currentTier = $tier;

        return $this;
    }

    protected function performCheckout(string $stripePriceId): mixed
    {
        $tenant = Filament::getTenant();

        if (! $tenant || ! method_exists($tenant, 'owner') || ! $tenant->owner) {
            Notification::make()
                ->title($this->getConfigLabel('error'))
                ->body(__('Tenant ou owner não encontrado.'))
                ->danger()
                ->send();

            return null;
        }

        $owner = $tenant->owner;

        if (! $owner->hasStripeId()) {
            $owner->createAsStripeCustomer();
        }

        $billingRoute = config('filament-billing-invoices.billing_page_route');
        $tenantKey = $tenant->getRouteKey();

        $metadataKey = config('filament-billing-invoices.metadata_tenant_key', 'tenant_id');

        $checkout = $owner
            ->newSubscription('default', $stripePriceId)
            ->withMetadata([$metadataKey => (string) $tenant->getKey()])
            ->checkout([
                'success_url' => route($billingRoute, ['tenant' => $tenantKey]).'?checkout=success',
                'cancel_url' => route($billingRoute, ['tenant' => $tenantKey]).'?checkout=cancelled',
            ]);

        $this->redirect($checkout->url, navigate: false);

        return null;
    }

    /**
     * @return array<string, array<int, array{name: string, stripe_price_id: string, interval: string, interval_count: int}>>
     */
    protected function getPlansGroupedByInterval(): array
    {
        return config('filament-billing-invoices.plans', []);
    }

    /**
     * @return array<string, string>
     */
    protected function getBilledPeriodsLabels(): array
    {
        return config('filament-billing-invoices.labels.billing_periods', []);
    }

    /**
     * @return array<string, string>
     */
    protected function getLabels(): array
    {
        return config('filament-billing-invoices.labels', []);
    }

    protected function getConfigLabel(string $key): string
    {
        return config("filament-billing-invoices.labels.{$key}") ?? '';
    }
}

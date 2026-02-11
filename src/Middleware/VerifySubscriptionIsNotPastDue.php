<?php

declare(strict_types=1);

namespace AlessandroNuunes\FilamentBillingInvoices\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifySubscriptionIsNotPastDue
{
    private const PAST_DUE_STATUSES = ['past_due', 'unpaid'];

    public function handle(Request $request, Closure $next): Response
    {
        if (empty(config('cashier.key')) || empty(config('cashier.secret'))) {
            return $next($request);
        }

        $user = auth()->user();

        if (! $user || $this->isExemptUser($user)) {
            return $next($request);
        }

        $tenantKey = $request->route('tenant');

        if ($tenantKey === null) {
            return $next($request);
        }

        $tenantModel = config('filament-billing-invoices.tenant_model');
        $scopeClass = config('filament-billing-invoices.tenant_scope_to_remove');

        $tenant = $scopeClass
            ? $tenantModel::withoutGlobalScope($scopeClass)
            : $tenantModel::query();

        $tenant = $tenant->where(fn ($q) => $q->where('slug', $tenantKey)->orWhere('id', $tenantKey))->first();

        if (! $tenant) {
            return $next($request);
        }

        if (! $this->userCaresAboutTenant($user, $tenant)) {
            return $next($request);
        }

        $subscriptionModel = config('filament-billing-invoices.subscription_model');
        $scope = config('filament-billing-invoices.subscription_scope');

        $hasPastDueSubscription = $subscriptionModel::{$scope}($tenant)
            ->whereIn('stripe_status', self::PAST_DUE_STATUSES)
            ->exists();

        if (! $hasPastDueSubscription) {
            return $next($request);
        }

        $billingUrl = route(config('filament-billing-invoices.billing_page_route'), ['tenant' => $tenant->getRouteKey()]);
        $isOnBillingPage = str_contains($request->path(), 'billing');
        $hasSubscribeAction = $request->query('action') === 'subscribe';

        if ($isOnBillingPage && $hasSubscribeAction) {
            return $next($request);
        }

        return redirect($billingUrl.'?action=subscribe');
    }

    protected function isExemptUser(object $user): bool
    {
        return method_exists($user, 'isMasterAdmin') && $user->isMasterAdmin();
    }

    protected function userCaresAboutTenant(object $user, object $tenant): bool
    {
        if (method_exists($user, 'isResellerOwner') && $user->isResellerOwner($tenant)) {
            return true;
        }

        if (method_exists($user, 'resellerMemberships')) {
            return $user->resellerMemberships()->where('reseller_id', $tenant->id)->exists();
        }

        return false;
    }
}

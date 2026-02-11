<?php

declare(strict_types=1);

namespace AlessandroNuunes\FilamentBillingInvoices\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class DownloadInvoiceController extends Controller
{
    public function __invoke(Request $request, string $tenant, string $invoice): Response
    {
        $tenantModel = config('filament-billing-invoices.tenant_model');
        $reseller = $this->resolveTenant($tenant, $tenantModel);

        if (! $reseller) {
            abort(404);
        }

        $user = Auth::user();
        if (! $user || ! $this->userCanDownloadInvoice($user, $reseller)) {
            abort(403);
        }

        $owner = $reseller->owner ?? null;

        if (! $owner || ! $owner->hasStripeId()) {
            abort(404);
        }

        return $owner->downloadInvoice($invoice, ['product' => 'fatura']);
    }

    protected function resolveTenant(string $tenant, string $modelClass): ?object
    {
        $scopeClass = config('filament-billing-invoices.tenant_scope_to_remove');

        $query = $scopeClass
            ? $modelClass::withoutGlobalScope($scopeClass)
            : $modelClass::query();

        return $query->where(function ($q) use ($tenant): void {
            $q->where('slug', $tenant)->orWhere('id', $tenant);
        })->first();
    }

    protected function userCanDownloadInvoice(object $user, object $tenant): bool
    {
        if (method_exists($user, 'isMasterAdmin') && $user->isMasterAdmin()) {
            return true;
        }

        if (method_exists($user, 'isResellerAdmin') && $user->isResellerAdmin($tenant)) {
            return true;
        }

        if (method_exists($user, 'resellerMemberships')) {
            return $user->resellerMemberships()->where('reseller_id', $tenant->id)->exists();
        }

        return false;
    }
}

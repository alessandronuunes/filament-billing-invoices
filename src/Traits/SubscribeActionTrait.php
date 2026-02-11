<?php

declare(strict_types=1);

namespace AlessandroNuunes\FilamentBillingInvoices\Traits;

use AlessandroNuunes\FilamentBillingInvoices\Actions\SubscribeAction;
use Filament\Actions\Action;

trait SubscribeActionTrait
{
    public function subscribeAction(): Action
    {
        return SubscribeAction::make()
            ->closeableWithEsc(false);
    }
}

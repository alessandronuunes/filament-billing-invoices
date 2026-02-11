<?php

declare(strict_types=1);

namespace AlessandroNuunes\FilamentBillingInvoices\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum InvoiceStatus: string implements HasColor, HasLabel
{
    case Draft = 'draft';
    case Open = 'open';
    case Paid = 'paid';
    case Uncollectible = 'uncollectible';
    case Void = 'void';

    public function getLabel(): string
    {
        return match ($this) {
            self::Draft => 'Rascunho',
            self::Open => 'Aberto',
            self::Paid => 'Pago',
            self::Uncollectible => 'Irrecuperável',
            self::Void => 'Cancelado',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Draft => 'gray',
            self::Open => 'warning',
            self::Paid => 'success',
            self::Uncollectible => 'danger',
            self::Void => 'gray',
        };
    }

    public static function tryFromStripe(?string $status): ?self
    {
        if (empty($status)) {
            return null;
        }

        return self::tryFrom(strtolower($status));
    }
}

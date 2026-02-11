<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Models
    |--------------------------------------------------------------------------
    |
    | Configure the models used by the plugin. The tenant model is the
    | Filament tenant (e.g. Reseller). The subscription model must have a scope
    | that accepts the tenant (e.g. scopeForReseller for Reseller).
    |
    */
    'tenant_model' => \App\Models\Controller\Reseller::class,
    'tenant_scope_to_remove' => \App\Models\Scopes\ResellerScope::class,
    'subscription_model' => \App\Models\Subscription::class,
    'subscription_scope' => 'forReseller',

    /*
    |--------------------------------------------------------------------------
    | Routes
    |--------------------------------------------------------------------------
    */
    'billing_page_route' => 'filament.admin.pages.billing',
    'invoice_download_route' => 'filament-billing-invoices.invoice-download',
    'invoice_download_path' => '/admin/reseller/{tenant}/billing/invoice/{invoice}',
    'metadata_tenant_key' => 'reseller_id',

    /*
    |--------------------------------------------------------------------------
    | Plan Configuration
    |--------------------------------------------------------------------------
    */
    'highlighted_tier' => 'ouro',

    'labels' => [
        'page_title' => 'Planos que crescem com você',
        'no_plans_message' => 'Nenhum plano configurado. Configure os planos em config/filament-billing-invoices.php.',
        'footer_disclaimer' => 'Os preços exibidos não incluem impostos aplicáveis.',
        'loading_title' => 'Redirecionando para o checkout',
        'loading_description' => 'Você será redirecionado para a página de pagamento em instantes.',
        'proceed_to_checkout' => 'Prosseguir para Pagamento',
        'no_plan_selected_error' => 'Nenhum plano selecionado. Por favor, selecione um plano.',
        'error' => 'Erro',
        'processing' => 'Processando...',
        'upgrade_button' => 'Fazer upgrade do plano',
        'manage_plan_button' => 'Alterar ou fazer upgrade do plano',
        'default_button_label' => 'Assinar plano',

        'billing_periods' => [
            'monthly' => 'Mensal',
            'quarterly' => 'Trimestral',
            'semi_annual' => 'Semestral',
            'annual' => 'Anual',
        ],
    ],

    'tiers' => [
        'bronze' => [
            'short_name' => 'Bronze',
            'description' => 'Comece com o essencial',
            'icon' => \Filament\Support\Icons\Heroicon::Sparkles,
            'features' => [
                'Recursos básicos para começar',
                'Suporte por e-mail',
                'Até 3 usuários',
                'Relatórios básicos',
                'Atualizações inclusas',
            ],
            'button_label' => 'Começar gratuitamente',
        ],
        'prata' => [
            'short_name' => 'Prata',
            'description' => 'Cresça e organize',
            'icon' => \Filament\Support\Icons\Heroicon::Bolt,
            'features' => [
                'Tudo do Bronze, mais:',
                'Mais usuários e projetos',
                'Suporte prioritário',
                'Integrações avançadas',
                'Relatórios personalizados',
                'Exportação de dados',
            ],
            'button_label' => 'Obter plano Prata',
        ],
        'ouro' => [
            'short_name' => 'Ouro',
            'description' => 'Recursos completos, suporte dedicado',
            'icon' => \Filament\Support\Icons\Heroicon::Star,
            'features' => [
                'Tudo do Prata, mais:',
                'Usuários ilimitados',
                'Suporte dedicado 24/7',
                'API avançada',
                'SLA garantido',
                'Onboarding personalizado',
            ],
            'button_label' => 'Obter plano Ouro',
        ],
    ],

    'plans' => [
        'monthly' => [
            [
                'name' => 'Plano Bronze mensal',
                'stripe_price_id' => env('STRIPE_PRICE_ONE_MONTHLY'),
                'interval' => 'month',
                'interval_count' => 1,
            ],
            [
                'name' => 'Plano Prata mensal',
                'stripe_price_id' => env('STRIPE_PRICE_TWO_MONTHLY'),
                'interval' => 'month',
                'interval_count' => 1,
            ],
            [
                'name' => 'Plano Ouro mensal',
                'stripe_price_id' => env('STRIPE_PRICE_THREE_MONTHLY'),
                'interval' => 'month',
                'interval_count' => 1,
            ],
        ],
        'quarterly' => [
            [
                'name' => 'Plano Bronze Trimestral',
                'stripe_price_id' => env('STRIPE_PRICE_ONE_QUARTERLY'),
                'interval' => 'month',
                'interval_count' => 3,
            ],
            [
                'name' => 'Plano Prata Trimestral',
                'stripe_price_id' => env('STRIPE_PRICE_TWO_QUARTERLY'),
                'interval' => 'month',
                'interval_count' => 3,
            ],
            [
                'name' => 'Plano Ouro Trimestral',
                'stripe_price_id' => env('STRIPE_PRICE_THREE_QUARTERLY'),
                'interval' => 'month',
                'interval_count' => 3,
            ],
        ],
        'semi_annual' => [
            [
                'name' => 'Plano Bronze Semestral',
                'stripe_price_id' => env('STRIPE_PRICE_ONE_SEMI_ANNUAL'),
                'interval' => 'month',
                'interval_count' => 6,
            ],
            [
                'name' => 'Plano Prata Semestral',
                'stripe_price_id' => env('STRIPE_PRICE_TWO_SEMI_ANNUAL'),
                'interval' => 'month',
                'interval_count' => 6,
            ],
            [
                'name' => 'Plano Ouro Semestral',
                'stripe_price_id' => env('STRIPE_PRICE_THREE_SEMI_ANNUAL'),
                'interval' => 'month',
                'interval_count' => 6,
            ],
        ],
        'annual' => [
            [
                'name' => 'Plano Bronze Anual',
                'stripe_price_id' => env('STRIPE_PRICE_ONE_ANNUAL'),
                'interval' => 'year',
                'interval_count' => 1,
            ],
            [
                'name' => 'Plano Prata Anual',
                'stripe_price_id' => env('STRIPE_PRICE_TWO_ANNUAL'),
                'interval' => 'year',
                'interval_count' => 1,
            ],
            [
                'name' => 'Plano Ouro Anual',
                'stripe_price_id' => env('STRIPE_PRICE_THREE_ANNUAL'),
                'interval' => 'year',
                'interval_count' => 1,
            ],
        ],
    ],
];

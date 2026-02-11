@php
    use Filament\Support\Enums\IconSize;
    use Filament\Support\Icons\Heroicon;
@endphp

@php
    $stripePriceId = $plan['stripe_price_id'] ?? '';
    $planName = $plan['name'] ?? ($tierConfig['short_name'] ?? 'Plano');
    $description = $tierConfig['description'] ?? '';
    $features = $tierConfig['features'] ?? [];
    $defaultButtonLabel = $labels['default_button_label'] ?? config('filament-billing-invoices.labels.default_button_label');
    $buttonLabel = $tierConfig['button_label'] ?? $defaultButtonLabel;
    $planIcon = $tierConfig['icon'] ?? Heroicon::Sparkles;
@endphp

<x-filament::section :collapsible="false" :compact="true" :class="'flex flex-col min-h-full fi-subscription-card ' .
    ($isHighlighted ? 'ring-2 ring-primary-500 dark:ring-primary-500 shadow-lg' : '')">
    <div class="flex flex-1 flex-col space-y-4">
        <div class="mb-6">
            <div class="flex items-center gap-3">
                <x-filament::icon :icon="$planIcon" :size="IconSize::Large"
                    class="text-primary-600 dark:text-primary-400 size-12 shrink-0" />
                <h3 class="text-2xl font-medium text-gray-900 dark:text-white">{{ $planName }}</h3>
            </div>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">{{ $description }}</p>
        </div>

        <div class="mb-6">
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $periodLabel }}</p>
        </div>

        @if ($stripePriceId)
            <x-filament::button :color="$isHighlighted ? 'primary' : 'gray'" :outlined="!$isHighlighted" size="lg" class="mb-10 w-full"
                x-on:click="startCheckout('{{ $stripePriceId }}')" x-bind:disabled="isLoading">
                {{ $buttonLabel }}
            </x-filament::button>
        @endif

        <ul class="mt-auto flex flex-col gap-3">
            @foreach ($features as $feature)
                <li class="flex items-start gap-3">
                    <x-filament::icon :icon="Heroicon::Check"
                        class="text-primary-500 dark:text-primary-400 mt-0.5 size-5 shrink-0" />
                    <span
                        class="mb-2 text-sm leading-relaxed text-gray-600 dark:text-gray-300">{{ $feature }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</x-filament::section>

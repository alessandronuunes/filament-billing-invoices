@php
    $intervalKeys = array_keys($plansByInterval);
    $defaultInterval = $intervalKeys[0] ?? 'monthly';
    $tiers = array_keys(config('filament-billing-invoices.tiers', []));
    $tiersConfig = config('filament-billing-invoices.tiers', []);
    $labels = $labels ?? [];
    $highlightedTier = $currentTier ?? config('filament-billing-invoices.highlighted_tier');
@endphp

<div class="mx-auto flex w-full max-w-[1200px] flex-col items-center gap-12 bg-transparent" x-data="{
    period: '{{ $defaultInterval }}',
    selectedPriceId: '',
    isLoading: false,

    setPeriod(value) {
        if (this.isLoading) return;
        this.period = value;
        this.updateSelectedPlan();
    },

    updateSelectedPlan() {
        const plans = @js($plansByInterval);
        const periodPlans = plans[this.period] || [];
        if (periodPlans.length > 0) {
            this.selectedPriceId = periodPlans[0].stripe_price_id || '';
        }
    },

    startCheckout(stripePriceId) {
        if (this.isLoading) return;
        this.isLoading = true;
        this.$nextTick(() => {
            setTimeout(() => { if (this.isLoading) this.isLoading = false; }, 10000);
            this.$wire.mountAction('checkout', { stripe_price_id: stripePriceId });
        });
    }
}"
    x-init="updateSelectedPlan();
    $watch('isLoading', value => { document.body.classList.toggle('cursor-wait', value); });">
    {{-- Header --}}
    <div class="w-full space-y-8 text-center">
        @if ($brandLogo ?? null)
            <div class="mb-4 flex justify-center">
                <img src="{{ $brandLogo }}" alt="Logo" class="h-12">
            </div>
        @endif

        <h1 class="text-3xl font-medium tracking-tight text-gray-900 md:text-4xl dark:text-white">
            {{ $labels['page_title'] ?? config('filament-billing-invoices.labels.page_title') }}
        </h1>

        {{-- Period Tabs (Filament) --}}
        <div class="flex justify-center">
            <x-filament::tabs :contained="true" class="w-full max-w-md justify-center">
                @foreach ($billedPeriods as $periodKey => $periodLabel)
                    @if (isset($plansByInterval[$periodKey]))
                        <x-filament::tabs.item :active="false" :alpine-active="'period === \'' . $periodKey . '\''" tag="button" type="button"
                            x-on:click="setPeriod('{{ $periodKey }}')" x-bind:disabled="isLoading">
                            {{ $periodLabel }}
                        </x-filament::tabs.item>
                    @endif
                @endforeach
            </x-filament::tabs>
        </div>
    </div>

    {{-- Cards: grid com conteúdo em fluxo para evitar sobreposição do footer --}}
    <div class="w-full pb-8">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3 lg:items-stretch">
            @foreach ($tiers as $colIndex => $tier)
                @php
                    $tierConfig = $tiersConfig[$tier] ?? [];
                    $isHighlighted = $tier === $highlightedTier;
                @endphp
                <div class="relative">
                    @foreach ($intervalKeys as $intervalKey)
                        @php
                            $plans = $plansByInterval[$intervalKey] ?? [];
                            $plan = $plans[$colIndex] ?? [];
                            $periodLabel = $billedPeriods[$intervalKey] ?? $intervalKey;
                        @endphp
                        <div x-show="period === '{{ $intervalKey }}'" x-cloak
                            style="display: {{ $intervalKey === $defaultInterval ? 'block' : 'none' }}">
                            @include('filament-billing-invoices::components.pricing-card', [
                                'plan' => $plan,
                                'tier' => $tier,
                                'tierConfig' => $tierConfig,
                                'periodLabel' => $periodLabel,
                                'isHighlighted' => $isHighlighted,
                                'labels' => $labels,
                            ])
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        @if (empty($plansByInterval))
            <p class="py-8 text-center text-gray-500 dark:text-gray-400">
                {{ $labels['no_plans_message'] ?? config('filament-billing-invoices.labels.no_plans_message') }}
            </p>
        @endif
    </div>

    {{-- Footer Disclaimer --}}
    <div class="pb-4 text-center">
        <p class="text-xs text-gray-500 md:text-sm dark:text-gray-500">
            {{ $labels['footer_disclaimer'] ?? config('filament-billing-invoices.labels.footer_disclaimer') }}
        </p>
    </div>

    {{-- Loading Overlay --}}
    <div x-show="isLoading" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center bg-gray-950/50 dark:bg-gray-950/80">
        <div class="w-full max-w-md rounded-xl bg-white p-6 text-center shadow-xl dark:bg-gray-900">
            <x-filament::loading-indicator class="text-primary-600 dark:text-primary-400 mx-auto size-12" />
            <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">
                {{ $labels['loading_title'] ?? config('filament-billing-invoices.labels.loading_title') }}</h3>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                {{ $labels['loading_description'] ?? config('filament-billing-invoices.labels.loading_description') }}</p>
        </div>
    </div>
</div>

<x-filament-panels::page>
    <div class="space-y-6">
        {{-- SEÇÃO: PLANO ATUAL --}}
        <x-filament::section>
            <x-slot name="heading">
                Plano Atual
            </x-slot>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex-1">
                    <p class="text-lg font-semibold fi-section-content-ctn">
                        {{ $this->getCurrentPlanName() }}
                    </p>
                    <p class="text-gray-500 dark:text-gray-400 mt-1">
                        {{ $this->getCurrentPlanDescription() }}
                    </p>
                </div>
                <div class="shrink-0">
                    <x-filament::button
                        color="primary"
                        wire:click="mountAction('subscribe')"
                    >
                        {{ $this->hasActiveSubscription() ? config('filament-billing-invoices.labels.manage_plan_button') : config('filament-billing-invoices.labels.upgrade_button') }}
                    </x-filament::button>
                </div>
            </div>
        </x-filament::section>

        {{-- SEÇÃO: FATURAS --}}
        <x-filament::section>
            <x-slot name="heading">
                Faturas
            </x-slot>

            <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm dark:border-white/5 dark:bg-gray-900/50">
                <table class="w-full divide-y divide-gray-200 text-start text-sm dark:divide-white/5">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-start font-medium text-gray-950 dark:text-white">
                                Data
                            </th>
                            <th class="px-4 py-3 text-start font-medium text-gray-950 dark:text-white">
                                Valor Total
                            </th>
                            <th class="px-4 py-3 text-start font-medium text-gray-950 dark:text-white">
                                Status
                            </th>
                            <th class="px-4 py-3 text-end font-medium text-gray-950 dark:text-white">
                                Ações
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-white/5">
                        @forelse ($this->getInvoices() as $invoice)
                            <tr>
                                <td class="px-4 py-3 text-gray-950 dark:text-white">
                                    {{ $invoice->date()->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-3 text-gray-950 dark:text-white">
                                    R$ {{ number_format($invoice->rawTotal() / 100, 2, ',', '.') }}
                                </td>
                                <td class="px-4 py-3">
                                    @php
                                        $status = $this->getInvoiceStatus($invoice->asStripeInvoice()->status ?? null);
                                    @endphp
                                    @if ($status)
                                        <x-filament::badge :color="$status->getColor()">
                                            {{ $status->getLabel() }}
                                        </x-filament::badge>
                                    @else
                                        <x-filament::badge color="gray">-</x-filament::badge>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <x-filament::link
                                        :href="$this->getInvoiceDownloadUrl($invoice->asStripeInvoice()->id)"
                                        target="_blank"
                                        size="sm"
                                    >
                                        Ver
                                    </x-filament::link>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                    Nenhuma fatura encontrada.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>

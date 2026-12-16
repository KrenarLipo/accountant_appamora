@php
    $money = fn (string $amount) => $localizedPages->number($amount, 2);
    $routeName = "{$variant}-calculator";
@endphp

<x-layouts.calculator :page="$variant">
    <div class="grid gap-6 lg:grid-cols-5">
        <form method="GET" action="{{ $localizedPages->url($routeName) }}" class="flex flex-col gap-4 rounded-2xl bg-white p-6 ring-1 ring-slate-200 lg:col-span-2">
            <x-input name="amount" :label="__('Loan amount')" type="number" :value="$form['amount']" min="1" step="any" inputmode="decimal" required />
            <x-input name="rate" :label="__('Yearly interest rate (%)')" type="number" :value="$form['rate']" min="0" max="50" step="0.01" inputmode="decimal" required />
            <x-input name="years" :label="__('Term (years)')" type="number" :value="$form['years']" min="1" max="40" step="1" inputmode="numeric" required />
            <x-button>{{ __('calculators.common.calculate') }}</x-button>
            <p class="text-xs text-slate-500">{{ __('calculators.common.example_note') }}</p>
        </form>

        <div class="flex flex-col gap-4 lg:col-span-3" aria-live="polite">
            <div class="rounded-2xl bg-ink p-6 text-white">
                <p class="text-sm text-brand-200">{{ __('Monthly payment') }}</p>
                <p class="mt-1 text-4xl font-extrabold">{{ $money($result['monthly_payment']) }}</p>
                <p class="mt-1 text-sm text-slate-300">{{ __(':months monthly payments', ['months' => $result['months']]) }}</p>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200"><p class="text-sm text-slate-500">{{ __('Total interest') }}</p><p class="mt-1 text-xl font-bold text-ink">{{ $money($result['total_interest']) }}</p></div>
                <div class="rounded-2xl bg-white p-4 ring-1 ring-slate-200"><p class="text-sm text-slate-500">{{ __('Total repaid') }}</p><p class="mt-1 text-xl font-bold text-ink">{{ $money($result['total_paid']) }}</p></div>
            </div>
        </div>
    </div>

    <div class="mt-8">
        <h2 class="text-xl font-bold text-ink">{{ __('Amortization table') }}</h2>
        <div class="mt-3 overflow-x-auto rounded-2xl ring-1 ring-slate-200">
            <table class="w-full min-w-[32rem] text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr><th scope="col" class="p-3">{{ __('Year') }}</th><th scope="col" class="p-3 text-right">{{ __('Paid') }}</th><th scope="col" class="p-3 text-right">{{ __('Repaid debt') }}</th><th scope="col" class="p-3 text-right">{{ __('Interest') }}</th><th scope="col" class="p-3 text-right">{{ __('Remaining debt') }}</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach ($result['yearly'] as $row)
                        <tr><td class="p-3">{{ $row['year'] }}</td><td class="p-3 text-right">{{ $money($row['paid']) }}</td><td class="p-3 text-right">{{ $money($row['principal']) }}</td><td class="p-3 text-right">{{ $money($row['interest']) }}</td><td class="p-3 text-right font-medium text-ink">{{ $money($row['balance']) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <details class="mt-4 rounded-2xl ring-1 ring-slate-200">
            <summary class="cursor-pointer p-4 font-semibold text-ink">{{ __('Show every month') }}</summary>
            <div class="max-h-[28rem] overflow-auto">
                <table class="w-full min-w-[32rem] text-sm">
                    <thead class="sticky top-0 bg-slate-50 text-left text-slate-600">
                        <tr><th scope="col" class="p-3">{{ __('Month') }}</th><th scope="col" class="p-3 text-right">{{ __('Payment') }}</th><th scope="col" class="p-3 text-right">{{ __('Repaid debt') }}</th><th scope="col" class="p-3 text-right">{{ __('Interest') }}</th><th scope="col" class="p-3 text-right">{{ __('Remaining debt') }}</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($result['schedule'] as $row)
                            <tr><td class="p-3">{{ $row['month'] }}</td><td class="p-3 text-right">{{ $money($row['payment']) }}</td><td class="p-3 text-right">{{ $money($row['principal']) }}</td><td class="p-3 text-right">{{ $money($row['interest']) }}</td><td class="p-3 text-right">{{ $money($row['balance']) }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </details>
    </div>
</x-layouts.calculator>

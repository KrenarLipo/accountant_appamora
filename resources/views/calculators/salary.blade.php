@php
    $lek = fn (int $amount) => $localizedPages->number($amount).' '.__('lek');
@endphp

<x-layouts.calculator page="salary" :checked-on="$rules['checked_on']" :sources="$rules['sources']">
    <div class="grid gap-6 lg:grid-cols-5">
        <form method="GET" action="{{ $localizedPages->url('salary-calculator') }}" class="flex flex-col gap-4 rounded-2xl bg-white p-6 ring-1 ring-slate-200 lg:col-span-2">
            <x-input name="gross" :label="__('Monthly gross salary (lek)')" type="number" :value="$form['gross']" min="0" step="1" inputmode="numeric" required />
            <x-button>{{ __('calculators.common.calculate') }}</x-button>
            <p class="text-xs text-slate-500">{{ __('Rates for :year, full-time employee.', ['year' => $rules['year']]) }}</p>
        </form>

        <div class="flex flex-col gap-4 lg:col-span-3" aria-live="polite">
            <div class="rounded-2xl bg-ink p-6 text-white">
                <p class="text-sm text-brand-200">{{ __('Net salary') }}</p>
                <p class="mt-1 text-4xl font-extrabold">{{ $lek($result['net']) }}</p>
                <p class="mt-1 text-sm text-slate-300">{{ __('from :gross gross a month', ['gross' => $lek($result['gross'])]) }}</p>
            </div>

            @if ($result['below_minimum_wage'])
                <p class="rounded-xl bg-amber-50 p-4 text-sm text-amber-900">{{ __('This is below the minimum wage of :minimum. For a full-time job, contributions are calculated on at least the minimum wage.', ['minimum' => $lek($rules['minimum_wage'])]) }}</p>
            @endif

            <table class="w-full overflow-hidden rounded-2xl text-sm ring-1 ring-slate-200">
                <caption class="sr-only">{{ __('Salary breakdown') }}</caption>
                <tbody class="divide-y divide-slate-100 bg-white">
                    <tr><th scope="row" class="p-3 text-left font-medium text-slate-600">{{ __('Gross salary') }}</th><td class="p-3 text-right font-semibold text-ink">{{ $lek($result['gross']) }}</td></tr>
                    <tr><th scope="row" class="p-3 text-left font-medium text-slate-600">{{ __('Social insurance (9.5%)') }}</th><td class="p-3 text-right">− {{ $lek($result['social_employee']) }}</td></tr>
                    <tr><th scope="row" class="p-3 text-left font-medium text-slate-600">{{ __('Health insurance (1.7%)') }}</th><td class="p-3 text-right">− {{ $lek($result['health_employee']) }}</td></tr>
                    <tr>
                        <th scope="row" class="p-3 text-left font-medium text-slate-600">
                            {{ __('Income tax (TAP)') }}
                            <span class="block text-xs font-normal text-slate-500">{{ __('Taxable :taxable after a :deduction deduction', ['taxable' => $lek($result['taxable']), 'deduction' => $lek($result['deduction'])]) }}</span>
                        </th>
                        <td class="p-3 text-right">− {{ $lek($result['income_tax']) }}</td>
                    </tr>
                    <tr class="bg-brand-50"><th scope="row" class="p-3 text-left font-semibold text-ink">{{ __('Net salary') }}</th><td class="p-3 text-right text-base font-bold text-ink">{{ $lek($result['net']) }}</td></tr>
                </tbody>
            </table>

            <table class="w-full overflow-hidden rounded-2xl text-sm ring-1 ring-slate-200">
                <caption class="bg-slate-50 p-3 text-left font-semibold text-ink">{{ __('What the employer pays') }}</caption>
                <tbody class="divide-y divide-slate-100 bg-white">
                    <tr><th scope="row" class="p-3 text-left font-medium text-slate-600">{{ __('Social insurance (15%)') }}</th><td class="p-3 text-right">{{ $lek($result['social_employer']) }}</td></tr>
                    <tr><th scope="row" class="p-3 text-left font-medium text-slate-600">{{ __('Health insurance (1.7%)') }}</th><td class="p-3 text-right">{{ $lek($result['health_employer']) }}</td></tr>
                    <tr><th scope="row" class="p-3 text-left font-semibold text-ink">{{ __('Total cost for the employer') }}</th><td class="p-3 text-right font-bold text-ink">{{ $lek($result['employer_cost']) }}</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.calculator>

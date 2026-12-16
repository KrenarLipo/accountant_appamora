@php
    $lek = fn (string $amount) => $localizedPages->number($amount, 2).' '.__('lek');
@endphp

<x-layouts.calculator page="inflation" :checked-on="$data['checked_on']" :sources="$data['sources']">
    <div class="grid gap-6 lg:grid-cols-5">
        <form method="GET" action="{{ $localizedPages->url('inflation-calculator') }}" class="flex flex-col gap-4 rounded-2xl bg-white p-6 ring-1 ring-slate-200 lg:col-span-2">
            <x-input name="amount" :label="__('Amount (lek)')" type="number" :value="$form['amount']" min="1" step="any" inputmode="decimal" required />
            @foreach (['from' => __('In the year'), 'to' => __('Worth in the prices of')] as $field => $label)
                <div class="flex flex-col gap-1.5">
                    <label for="{{ $field }}" class="text-sm font-medium text-slate-700">{{ $label }}</label>
                    <select id="{{ $field }}" name="{{ $field }}" class="rounded-lg border border-slate-300 px-3 py-2 text-slate-900 shadow-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/40">
                        @foreach ($years as $year)
                            <option value="{{ $year }}" @selected((int) $form[$field] === $year)>{{ $year }}</option>
                        @endforeach
                    </select>
                    @error($field)
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach
            <x-button>{{ __('calculators.common.calculate') }}</x-button>
            <p class="text-xs text-slate-500">{{ __('INSTAT data for :first–:last.', ['first' => $years[0], 'last' => end($years)]) }}</p>
        </form>

        <div class="flex flex-col gap-4 lg:col-span-3" aria-live="polite">
            <div class="rounded-2xl bg-ink p-6 text-white">
                <p class="text-sm text-brand-200">{{ __(':amount in :from is worth in :to prices', ['amount' => $lek($result['amount']), 'from' => $result['from_year'], 'to' => $result['to_year']]) }}</p>
                <p class="mt-1 text-4xl font-extrabold">{{ $lek($result['result']) }}</p>
                <p class="mt-1 text-sm text-slate-300">{{ __('Price change between the two years: :change%', ['change' => $localizedPages->number($result['change_percent'], 1)]) }}</p>
            </div>

            @if ($result['years'])
                <table class="w-full overflow-hidden rounded-2xl text-sm ring-1 ring-slate-200">
                    <caption class="bg-slate-50 p-3 text-left font-semibold text-ink">{{ __('Average yearly inflation (INSTAT)') }}</caption>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($result['years'] as $step)
                            <tr><th scope="row" class="p-3 text-left font-medium text-slate-600">{{ $step['year'] }}</th><td class="p-3 text-right">{{ $localizedPages->number($step['change'], 1) }}%</td></tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</x-layouts.calculator>

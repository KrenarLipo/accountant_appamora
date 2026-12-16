<x-layouts.public :full-title="__('calculators.index.title')" :description="__('calculators.index.description')">
    <section class="mx-auto max-w-5xl px-4 py-14 sm:px-6">
        <h1 class="text-4xl font-bold tracking-tight text-ink">{{ __('calculators.index.h1') }}</h1>
        <p class="mt-4 max-w-2xl text-lg text-slate-600">{{ __('calculators.index.intro') }}</p>

        <div class="mt-10 grid gap-5 sm:grid-cols-2">
            @foreach (['salary', 'loan', 'home-loan', 'inflation'] as $calculator)
                <a href="{{ $localizedPages->url("{$calculator}-calculator") }}" class="flex flex-col gap-2 rounded-2xl border border-slate-200 p-6 hover:border-brand-500 hover:shadow-sm">
                    <h2 class="text-xl font-bold text-ink">{{ __("calculators.{$calculator}.h1") }}</h2>
                    <p class="text-slate-600">{{ __("calculators.{$calculator}.card") }}</p>
                    <span class="mt-2 font-semibold text-brand-700">{{ __('calculators.common.calculate') }} →</span>
                </a>
            @endforeach
        </div>

        <div class="mt-12 rounded-2xl bg-brand-50 p-8">
            <h2 class="text-xl font-bold text-ink">{{ __('calculators.common.cta_title') }}</h2>
            <p class="mt-2 text-slate-600">{{ __('calculators.common.cta_text') }}</p>
            <a href="{{ route('register') }}" class="mt-4 inline-block rounded-xl bg-ink px-6 py-3 font-bold text-white hover:bg-ink/90">{{ __('calculators.common.cta_button') }}</a>
        </div>
    </section>
</x-layouts.public>

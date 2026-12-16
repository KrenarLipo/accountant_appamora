@php
    $guideService = app(\App\Services\Guides::class);
    $templateRoute = app()->getLocale() === \App\Services\LocalizedPages::DEFAULT_LOCALE ? 'budget-template' : app()->getLocale().'.budget-template';
@endphp

<x-layouts.public :full-title="__('guides.index.title')" :description="__('guides.index.description')">
    <x-slot:head>
        @php
            $structuredData = [
                '@context' => 'https://schema.org',
                '@type' => 'CollectionPage',
                'name' => __('guides.index.h1'),
                'url' => $localizedPages->url('guides'),
                'inLanguage' => app()->getLocale(),
                'publisher' => ['@type' => 'Organization', '@id' => 'https://appamora.com/#organization', 'name' => 'AppAmora', 'url' => 'https://appamora.com'],
                'hasPart' => collect($guides)->keys()->map(fn ($key) => ['@type' => 'Article', 'headline' => __("guides.{$key}.h1"), 'url' => $guideService->url($key)])->values()->all(),
            ];
        @endphp
        <script type="application/ld+json">
            {!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
        </script>
    </x-slot:head>

    <section class="mx-auto max-w-5xl px-4 py-14 sm:px-6">
        <h1 class="text-4xl font-bold tracking-tight text-ink">{{ __('guides.index.h1') }}</h1>
        <p class="mt-4 max-w-2xl text-lg text-slate-600">{{ __('guides.index.intro') }}</p>

        <div class="mt-10 grid gap-5 sm:grid-cols-2">
            @foreach ($guides as $key => $guide)
                <a href="{{ $guideService->url($key) }}" class="flex flex-col gap-2 rounded-2xl border border-slate-200 p-6 hover:border-brand-500 hover:shadow-sm">
                    <h2 class="text-xl font-bold text-ink">{{ __("guides.{$key}.h1") }}</h2>
                    <p class="text-slate-600">{{ __("guides.{$key}.description") }}</p>
                    <span class="mt-auto pt-2 font-semibold text-brand-700">{{ __('guides.common.read') }} →</span>
                </a>
            @endforeach
        </div>

        <div class="mt-10 flex flex-col gap-4 rounded-2xl bg-brand-50 p-8 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-bold text-ink">{{ __('guides.common.template_title') }}</h2>
                <p class="mt-1 text-slate-600">{{ __('guides.common.template_text') }}</p>
            </div>
            <a href="{{ route($templateRoute) }}" class="shrink-0 rounded-xl bg-ink px-6 py-3 text-center font-bold text-white hover:bg-ink/90" download>{{ __('guides.common.download') }}</a>
        </div>

        <p class="mt-8 text-sm text-slate-500">{{ __('guides.common.disclaimer') }}</p>
    </section>
</x-layouts.public>

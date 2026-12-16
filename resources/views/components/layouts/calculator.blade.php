@props([
    'page',
    'checkedOn' => null,
    'sources' => [],
])

@php
    $text = trans("calculators.{$page}");
    $common = trans('calculators.common');
    $routeName = "{$page}-calculator";
    $updated = \Illuminate\Support\Carbon::parse($checkedOn ?? config('calculators.content_updated_on'))->locale(app()->getLocale());
    $updatedText = __($checkedOn ? 'calculators.common.checked_on' : 'calculators.common.updated_on', ['date' => $updated->translatedFormat('j F Y')]);
    $organizationId = 'https://appamora.com/#organization';
    $otherCalculators = collect(['salary', 'loan', 'home-loan', 'inflation'])->reject(fn ($other) => $other === $page);
@endphp

<x-layouts.public :full-title="$text['title']" :description="$text['description']">
    <x-slot:head>
        @php
            $structuredData = [
                '@context' => 'https://schema.org',
                '@graph' => [
                    [
                        '@type' => 'WebPage',
                        'name' => $text['h1'],
                        'url' => $localizedPages->url($routeName),
                        'inLanguage' => app()->getLocale(),
                        'description' => $text['description'],
                        'dateModified' => $updated->toDateString(),
                        'author' => ['@type' => 'Organization', '@id' => $organizationId, 'name' => 'AppAmora', 'url' => 'https://appamora.com'],
                        'breadcrumb' => [
                            '@type' => 'BreadcrumbList',
                            'itemListElement' => [
                                ['@type' => 'ListItem', 'position' => 1, 'name' => $common['breadcrumb'], 'item' => $localizedPages->url('calculators')],
                                ['@type' => 'ListItem', 'position' => 2, 'name' => $text['h1'], 'item' => $localizedPages->url($routeName)],
                            ],
                        ],
                    ],
                    [
                        '@type' => 'FAQPage',
                        'inLanguage' => app()->getLocale(),
                        'mainEntity' => collect($text['faq'])->map(fn ($faq) => [
                            '@type' => 'Question',
                            'name' => $faq[0],
                            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq[1]],
                        ])->all(),
                    ],
                ],
            ];
        @endphp
        <script type="application/ld+json">
            {!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
        </script>
    </x-slot:head>

    <section class="mx-auto max-w-4xl px-4 pb-4 pt-10 sm:px-6 sm:pt-14">
        <nav class="text-sm text-slate-500" aria-label="Breadcrumb">
            <a href="{{ $localizedPages->url('calculators') }}" class="hover:text-ink hover:underline">{{ $common['breadcrumb'] }}</a>
            <span aria-hidden="true"> / </span>
            <span class="text-slate-700">{{ $text['h1'] }}</span>
        </nav>
        <h1 class="mt-3 text-3xl font-bold tracking-tight text-ink sm:text-4xl">{{ $text['h1'] }}</h1>
        <p class="mt-3 text-lg text-slate-600">{{ $text['intro'] }}</p>
        <p class="mt-3 text-sm text-slate-500">
            {{ $common['by_team'] }} ·
            <time datetime="{{ $updated->toDateString() }}">{{ $updatedText }}</time>
        </p>
    </section>

    <section class="mx-auto max-w-4xl px-4 py-6 sm:px-6">
        {{ $slot }}
    </section>

    <section class="mx-auto max-w-4xl px-4 py-8 sm:px-6">
        <h2 class="text-2xl font-bold text-ink">{{ $common['how_title'] }}</h2>
        <div class="mt-4 flex flex-col gap-3 text-slate-700">
            @foreach ($text['how'] as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </div>

        @if ($sources)
            <div class="mt-8 rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-200">
                <h3 class="font-semibold text-ink">{{ $common['sources_title'] }}</h3>
                <ul class="mt-2 flex flex-col gap-1.5 text-sm">
                    @foreach ($sources as $source)
                        <li><a href="{{ $source['url'] }}" class="text-brand-700 underline hover:text-ink" rel="noopener" target="_blank">{{ $source['label'] }}</a></li>
                    @endforeach
                </ul>
                @if ($checkedOn)
                    <p class="mt-3 text-xs text-slate-500">{{ $updatedText }}</p>
                @endif
            </div>
        @endif

        <div class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900" role="note">
            <p class="font-semibold">{{ $common['disclaimer_title'] }}</p>
            <p class="mt-1">{{ $text['disclaimer'] }}</p>
        </div>
    </section>

    <section class="bg-slate-50">
        <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6">
            <h2 class="text-2xl font-bold text-ink">{{ $common['faq_title'] }}</h2>
            <div class="mt-6 flex flex-col gap-3">
                @foreach ($text['faq'] as [$question, $answer])
                    <details class="rounded-xl bg-white p-5 ring-1 ring-slate-200">
                        <summary class="cursor-pointer list-none font-semibold text-ink">{{ $question }}</summary>
                        <p class="mt-3 text-slate-600">{{ $answer }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-ink">
        <div class="mx-auto flex max-w-4xl flex-col items-center gap-4 px-4 py-12 text-center sm:px-6">
            <h2 class="text-2xl font-bold text-white">{{ $common['cta_title'] }}</h2>
            <p class="max-w-xl text-slate-300">{{ $common['cta_text'] }}</p>
            <a href="{{ route('register') }}" class="rounded-xl bg-brand-500 px-6 py-3.5 font-bold text-ink hover:bg-brand-400">{{ $common['cta_button'] }}</a>
        </div>
    </section>

    <section class="mx-auto max-w-4xl px-4 py-12 sm:px-6">
        <h2 class="text-xl font-bold text-ink">{{ $common['other_calculators'] }}</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-3">
            @foreach ($otherCalculators as $other)
                <a href="{{ $localizedPages->url("{$other}-calculator") }}" class="rounded-2xl border border-slate-200 p-5 hover:border-brand-500">
                    <p class="font-semibold text-ink">{{ trans("calculators.{$other}.h1") }}</p>
                    <p class="mt-1 text-sm text-slate-600">{{ trans("calculators.{$other}.card") }}</p>
                </a>
            @endforeach
        </div>
    </section>
</x-layouts.public>

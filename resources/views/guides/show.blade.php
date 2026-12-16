@php
    $text = trans("guides.{$key}");
    $common = trans('guides.common');
    $guides = app(\App\Services\Guides::class);
    $url = $guides->url($key);
    $organization = ['@type' => 'Organization', '@id' => 'https://appamora.com/#organization', 'name' => 'AppAmora', 'url' => 'https://appamora.com'];
    $calculatorPage = str_replace('-calculator', '', $guide['calculator']);
    $templateRoute = app()->getLocale() === \App\Services\LocalizedPages::DEFAULT_LOCALE ? 'budget-template' : app()->getLocale().'.budget-template';
@endphp

<x-layouts.public :full-title="$text['title']" :description="$text['description']">
    <x-slot:head>
        <meta property="article:modified_time" content="{{ $updatedOn->toDateString() }}">
        @php
            $structuredData = [
                '@context' => 'https://schema.org',
                '@graph' => [
                    [
                        '@type' => 'Article',
                        'headline' => $text['h1'],
                        'description' => $text['description'],
                        'url' => $url,
                        'mainEntityOfPage' => $url,
                        'inLanguage' => app()->getLocale(),
                        'datePublished' => $guide['published_on'],
                        'dateModified' => $updatedOn->toDateString(),
                        'author' => [...$organization, 'name' => $common['team']],
                        'publisher' => $organization,
                        'image' => asset('images/appamora-icon-512.png'),
                    ],
                    [
                        '@type' => 'BreadcrumbList',
                        'itemListElement' => [
                            ['@type' => 'ListItem', 'position' => 1, 'name' => $common['breadcrumb'], 'item' => $localizedPages->url('guides')],
                            ['@type' => 'ListItem', 'position' => 2, 'name' => $text['h1'], 'item' => $url],
                        ],
                    ],
                ],
            ];
        @endphp
        <script type="application/ld+json">
            {!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
        </script>
    </x-slot:head>

    <article class="mx-auto max-w-3xl px-4 pb-6 pt-10 sm:px-6 sm:pt-14">
        <nav class="text-sm text-slate-500" aria-label="Breadcrumb">
            <a href="{{ $localizedPages->url('guides') }}" class="hover:text-ink hover:underline">{{ $common['breadcrumb'] }}</a>
            <span aria-hidden="true"> / </span>
            <span class="text-slate-700">{{ $text['short'] }}</span>
        </nav>
        <h1 class="mt-3 text-3xl font-bold tracking-tight text-ink sm:text-4xl">{{ $text['h1'] }}</h1>
        <p class="mt-3 text-lg text-slate-600">{{ $text['description'] }}</p>
        <p class="mt-3 text-sm text-slate-500">
            {{ $common['by_team'] }} ·
            <time datetime="{{ $updatedOn->toDateString() }}">{{ __('guides.common.updated_on', ['date' => $updatedOn->translatedFormat('j F Y')]) }}</time> ·
            {{ trans_choice('guides.common.minutes', $content['minutes'], ['count' => $content['minutes']]) }}
        </p>

        @if (count($content['sections']) > 2)
            <nav class="mt-8 rounded-2xl bg-slate-50 p-5 ring-1 ring-slate-200" aria-labelledby="contents-title">
                <p id="contents-title" class="font-semibold text-ink">{{ $common['contents'] }}</p>
                <ol class="mt-2 list-decimal space-y-1 pl-5 text-sm">
                    @foreach ($content['sections'] as $section)
                        <li><a href="#{{ $section['id'] }}" class="text-brand-700 hover:underline">{{ $section['title'] }}</a></li>
                    @endforeach
                </ol>
            </nav>
        @endif

        <div class="mt-8 text-[1.05rem] leading-relaxed text-slate-700
                    [&_a]:font-medium [&_a]:text-brand-700 [&_a]:underline
                    [&_h2]:mt-10 [&_h2]:scroll-mt-24 [&_h2]:text-2xl [&_h2]:font-bold [&_h2]:text-ink
                    [&_h3]:mt-6 [&_h3]:text-lg [&_h3]:font-semibold [&_h3]:text-ink
                    [&_p]:mt-4 [&_ul]:mt-4 [&_ul]:list-disc [&_ul]:space-y-2 [&_ul]:pl-6 [&_ol]:mt-4 [&_ol]:list-decimal [&_ol]:space-y-2 [&_ol]:pl-6
                    [&_strong]:font-semibold [&_strong]:text-ink
                    [&_blockquote]:mt-6 [&_blockquote]:rounded-xl [&_blockquote]:bg-brand-50 [&_blockquote]:p-4 [&_blockquote_p]:mt-0
                    [&_table]:mt-5 [&_table]:w-full [&_table]:text-sm [&_th]:bg-slate-50 [&_th]:p-2.5 [&_th]:text-left [&_th]:font-semibold [&_th]:text-ink
                    [&_td]:border-t [&_td]:border-slate-100 [&_td]:p-2.5 [&_td:not(:first-child)]:text-right [&_th:not(:first-child)]:text-right">
            {!! $content['html'] !!}
        </div>

        <div class="mt-10 grid gap-4 sm:grid-cols-2">
            <a href="{{ $localizedPages->url($guide['calculator']) }}" class="flex flex-col gap-1 rounded-2xl border border-slate-200 p-5 hover:border-brand-500">
                <span class="text-sm font-semibold text-brand-700">{{ $common['try_calculator'] }}</span>
                <span class="font-bold text-ink">{{ __("calculators.{$calculatorPage}.h1") }}</span>
                <span class="text-sm text-slate-600">{{ __("calculators.{$calculatorPage}.card") }}</span>
            </a>
            @if ($guide['budget_template'])
                <a href="{{ route($templateRoute) }}" class="flex flex-col gap-1 rounded-2xl border border-slate-200 p-5 hover:border-brand-500" download>
                    <span class="text-sm font-semibold text-brand-700">{{ $common['free_download'] }}</span>
                    <span class="font-bold text-ink">{{ $common['template_title'] }}</span>
                    <span class="text-sm text-slate-600">{{ $common['template_text'] }}</span>
                </a>
            @endif
        </div>

        <aside class="mt-8 rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900">
            <p class="font-semibold">{{ $common['disclaimer_title'] }}</p>
            <p class="mt-1">{{ $common['disclaimer'] }}</p>
        </aside>
    </article>

    <section class="mx-auto mt-6 max-w-3xl px-4 sm:px-6">
        <div class="rounded-2xl bg-ink p-8 text-center text-white">
            <h2 class="text-2xl font-bold">{{ __('calculators.common.cta_title') }}</h2>
            <p class="mx-auto mt-2 max-w-xl text-slate-300">{{ __('calculators.common.cta_text') }}</p>
            <a href="{{ route('register') }}" class="mt-5 inline-block rounded-xl bg-brand-500 px-6 py-3 font-bold text-ink hover:bg-brand-400">{{ __('calculators.common.cta_button') }}</a>
        </div>
    </section>

    @if ($related)
        <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6">
            <h2 class="text-xl font-bold text-ink">{{ $common['more_guides'] }}</h2>
            <ul class="mt-4 grid gap-3">
                @foreach ($related as $relatedKey)
                    <li><a href="{{ $guides->url($relatedKey) }}" class="font-medium text-brand-700 hover:underline">{{ __("guides.{$relatedKey}.h1") }}</a></li>
                @endforeach
            </ul>
        </section>
    @endif
</x-layouts.public>

@props([
    'title' => null,
    'fullTitle' => null,
    'description' => null,
    'noindex' => false,
])

@php
    $locale = app()->getLocale();
    $pageTitle = $fullTitle ?? ($title ? $title.' · Accountant by AppAmora' : __('Accountant by AppAmora — Know where your money goes'));
    $description ??= __('Accountant by AppAmora helps individuals and small businesses track income and expenses, set budgets and get alerts before money problems grow.');
    $alternates = $localizedPages->alternates();
    $locales = \App\Services\LocalizedPages::LOCALES;
@endphp

<!DOCTYPE html>
<html lang="{{ $locales[$locale]['hreflang'] ?? str_replace('_', '-', $locale) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $description }}">
    @if ($noindex)
        <meta name="robots" content="noindex, nofollow">
    @else
        <link rel="canonical" href="{{ url()->current() }}">
        @foreach ($alternates as $alternateLocale => $alternateUrl)
            <link rel="alternate" hreflang="{{ $locales[$alternateLocale]['hreflang'] }}" href="{{ $alternateUrl }}">
        @endforeach
        @if ($alternates)
            <link rel="alternate" hreflang="x-default" href="{{ $alternates[\App\Services\LocalizedPages::DEFAULT_LOCALE] ?? reset($alternates) }}">
        @endif
    @endif
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Accountant by AppAmora">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="{{ $locales[$locale]['og'] ?? 'en_US' }}">
    @foreach (array_keys($alternates) as $alternateLocale)
        @if ($alternateLocale !== $locale)
            <meta property="og:locale:alternate" content="{{ $locales[$alternateLocale]['og'] }}">
        @endif
    @endforeach
    <meta property="og:image" content="{{ asset('images/appamora-icon-512.png') }}">
    <meta name="twitter:card" content="summary">
    <meta name="theme-color" content="#13235b">
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    @fonts
    @vite('resources/css/app.css')
    {{ $head ?? '' }}
</head>
<body class="flex min-h-full flex-col bg-white font-sans text-slate-700 antialiased">
    <header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/90 backdrop-blur">
        <nav class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
            <a href="{{ $localizedPages->url('home') }}" class="flex items-center gap-2.5 text-ink" aria-label="{{ __('Accountant by AppAmora — home') }}">
                <x-logo-mark :size="38" />
                <span class="flex flex-col leading-tight">
                    <span class="text-xl font-extrabold tracking-tight">accountant</span>
                    <span class="text-xs font-medium text-slate-500">by <span class="font-bold text-brand-600">app</span>amora</span>
                </span>
            </a>
            <div class="hidden items-center gap-7 text-sm font-medium text-slate-600 md:flex">
                <a href="{{ $localizedPages->url('features') }}" class="hover:text-ink">{{ __('Features') }}</a>
                <a href="{{ $localizedPages->url('calculators') }}" class="hover:text-ink">{{ __('Calculators') }}</a>
                <a href="{{ $localizedPages->url('guides') }}" class="hover:text-ink">{{ __('Guides') }}</a>
                <a href="{{ $localizedPages->url('pricing') }}" class="hover:text-ink">{{ __('Pricing') }}</a>
                <a href="{{ $localizedPages->url('home') }}#platforms" class="hover:text-ink">{{ __('Platforms') }}</a>
            </div>
            <div class="flex items-center gap-2 text-sm font-medium">
                @if (count($alternates) > 1)
                    <div class="flex items-center rounded-lg ring-1 ring-slate-200" aria-label="{{ __('Language') }}">
                        @foreach ($alternates as $alternateLocale => $alternateUrl)
                            <a href="{{ $alternateUrl }}" hreflang="{{ $locales[$alternateLocale]['hreflang'] }}" lang="{{ $locales[$alternateLocale]['hreflang'] }}"
                               title="{{ $locales[$alternateLocale]['name'] }}"
                               @if ($alternateLocale === $locale) aria-current="true" @endif
                               class="px-2.5 py-1.5 text-xs font-bold uppercase {{ $alternateLocale === $locale ? 'rounded-lg bg-ink text-white' : 'text-slate-500 hover:text-ink' }}">{{ $alternateLocale }}</a>
                        @endforeach
                    </div>
                @endif
                @auth
                    <a href="{{ route('app') }}" class="rounded-lg bg-ink px-4 py-2.5 font-semibold text-white hover:bg-ink/90">{{ __('Open app') }}</a>
                @else
                    <a href="{{ route('login') }}" class="hidden rounded-lg px-3 py-2 hover:text-ink sm:inline">{{ __('Log in') }}</a>
                    <a href="{{ route('register') }}" class="whitespace-nowrap rounded-lg bg-brand-500 px-4 py-2.5 font-semibold text-ink hover:bg-brand-400">{{ __('Start free') }}</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="flex-1">
        {{ $slot }}
    </main>

    <footer class="border-t border-slate-200 bg-slate-50">
        <div class="mx-auto flex max-w-6xl flex-col gap-6 px-4 py-10 text-sm sm:px-6 md:flex-row md:items-start md:justify-between">
            <div class="max-w-sm">
                <p class="flex items-center gap-2 font-semibold text-ink"><x-logo-mark :size="24" /> Accountant by AppAmora</p>
                <p class="mt-2 text-slate-500">{{ __('Management reporting and money organisation for people and small businesses. Not a tax, audit or investment advice service.') }}</p>
            </div>
            <div class="grid grid-cols-2 gap-x-10 gap-y-6 sm:flex sm:gap-10">
                <div class="flex flex-col gap-2">
                    <a href="{{ $localizedPages->url('features') }}" class="hover:text-ink">{{ __('Features') }}</a>
                    <a href="{{ $localizedPages->url('pricing') }}" class="hover:text-ink">{{ __('Pricing') }}</a>
                    <a href="{{ $localizedPages->url('home', $locale === 'sq' ? 'en' : 'sq') }}" class="hover:text-ink" lang="{{ $locale === 'sq' ? 'en' : 'sq' }}">{{ $locale === 'sq' ? 'English' : 'Shqip' }}</a>
                </div>
                <div class="flex flex-col gap-2">
                    <a href="{{ $localizedPages->url('calculators') }}" class="hover:text-ink">{{ __('Calculators') }}</a>
                    <a href="{{ $localizedPages->url('salary-calculator') }}" class="hover:text-ink">{{ __('Net salary') }}</a>
                    <a href="{{ $localizedPages->url('loan-calculator') }}" class="hover:text-ink">{{ __('Loan') }}</a>
                    <a href="{{ $localizedPages->url('inflation-calculator') }}" class="hover:text-ink">{{ __('Inflation') }}</a>
                </div>
                <div class="flex flex-col gap-2">
                    <a href="{{ $localizedPages->url('guides') }}" class="hover:text-ink">{{ __('Guides') }}</a>
                    @foreach (array_slice(app(\App\Services\Guides::class)->all(), 0, 3, true) as $footerGuideKey => $footerGuide)
                        <a href="{{ app(\App\Services\Guides::class)->url($footerGuideKey) }}" class="hover:text-ink">{{ __("guides.{$footerGuideKey}.short") }}</a>
                    @endforeach
                </div>
                <div class="flex flex-col gap-2">
                    <a href="{{ route('login') }}" class="hover:text-ink">{{ __('Log in') }}</a>
                    <a href="{{ route('register') }}" class="hover:text-ink">{{ __('Create account') }}</a>
                    <a href="https://appamora.com" class="hover:text-ink">AppAmora</a>
                </div>
            </div>
        </div>
        <p class="pb-8 text-center text-xs text-slate-400">© {{ date('Y') }} AppAmora</p>
    </footer>
</body>
</html>

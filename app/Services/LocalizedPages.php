<?php

namespace App\Services;

use Illuminate\Support\Str;

/**
 * Public marketing pages that exist in several languages. English lives at the root (`/features`),
 * other languages under their prefix (`/sq/features`, route name `sq.features`).
 */
class LocalizedPages
{
    /**
     * @var array<string, array{name: string, hreflang: string, og: string}>
     */
    public const LOCALES = [
        'en' => ['name' => 'English', 'hreflang' => 'en', 'og' => 'en_US'],
        'sq' => ['name' => 'Shqip', 'hreflang' => 'sq', 'og' => 'sq_AL'],
    ];

    public const DEFAULT_LOCALE = 'en';

    /**
     * @var list<string>
     */
    public const PAGES = [
        'home', 'features', 'pricing',
        'calculators', 'salary-calculator', 'loan-calculator', 'home-loan-calculator', 'inflation-calculator',
        'guides',
    ];

    /**
     * URL of a public page in the given language (the current language when omitted).
     */
    public function url(string $page, ?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return route($locale === self::DEFAULT_LOCALE ? $page : "{$locale}.{$page}");
    }

    /**
     * A number written the way readers of the current language expect (sq: 1.234,5 · en: 1,234.5).
     */
    public function number(int|float|string $value, int $decimals = 0): string
    {
        $albanian = app()->getLocale() === 'sq';

        return number_format((float) $value, $decimals, $albanian ? ',' : '.', $albanian ? '.' : ',');
    }

    /**
     * The localized page being shown, e.g. "features" for both /features and /sq/features.
     */
    public function currentPage(): ?string
    {
        $routeName = request()->route()?->getName();

        if ($routeName === null) {
            return null;
        }

        $page = Str::contains($routeName, '.') ? Str::after($routeName, '.') : $routeName;

        return in_array($page, self::PAGES, true) ? $page : null;
    }

    /**
     * Every language version of the current page, for hreflang links and the language switcher.
     *
     * A guide lists only the languages it is written in.
     *
     * @return array<string, string> locale => URL; empty when the page is not localized
     */
    public function alternates(): array
    {
        $route = request()->route();

        if ($route !== null && Str::afterLast((string) $route->getName(), '.') === 'guide') {
            $key = app(Guides::class)->keyForSlug((string) $route->parameter('slug'));

            return $key === null ? [] : app(Guides::class)->alternates($key);
        }

        $page = $this->currentPage();

        if ($page === null) {
            return [];
        }

        return collect(array_keys(self::LOCALES))
            ->mapWithKeys(fn (string $locale) => [$locale => $this->url($page, $locale)])
            ->all();
    }
}

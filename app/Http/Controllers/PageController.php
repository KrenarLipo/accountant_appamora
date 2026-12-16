<?php

namespace App\Http\Controllers;

use App\Services\Guides;
use App\Services\LocalizedPages;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function features(): View
    {
        return view('pages.features');
    }

    public function pricing(): View
    {
        return view('pages.pricing');
    }

    /**
     * Public pages in every language, each listing its translations so Google pairs them up.
     * Sign-up and login pages are left out on purpose (they carry noindex).
     */
    public function sitemap(LocalizedPages $localizedPages, Guides $guides): Response
    {
        $pages = collect(LocalizedPages::PAGES)->flatMap(function (string $page) use ($localizedPages) {
            $alternates = collect(LocalizedPages::LOCALES)
                ->map(fn (array $locale, string $code) => ['hreflang' => $locale['hreflang'], 'url' => $localizedPages->url($page, $code)])
                ->values();

            return $alternates->map(fn (array $alternate) => ['url' => $alternate['url'], 'alternates' => $alternates->all()]);
        });

        $guidePages = collect(config('guides.guides'))->keys()->flatMap(function (string $key) use ($guides) {
            $alternates = collect($guides->alternates($key))
                ->map(fn (string $url, string $locale) => ['hreflang' => LocalizedPages::LOCALES[$locale]['hreflang'], 'url' => $url])
                ->values();

            return $alternates->map(fn (array $alternate) => ['url' => $alternate['url'], 'alternates' => $alternates->all()]);
        });

        return response()
            ->view('sitemap', ['pages' => $pages->concat($guidePages)])
            ->header('Content-Type', 'application/xml');
    }
}

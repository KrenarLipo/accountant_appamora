<?php

namespace App\Http\Controllers;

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
    public function sitemap(LocalizedPages $localizedPages): Response
    {
        $pages = collect(LocalizedPages::PAGES)->flatMap(function (string $page) use ($localizedPages) {
            $alternates = collect(LocalizedPages::LOCALES)
                ->map(fn (array $locale, string $code) => ['hreflang' => $locale['hreflang'], 'url' => $localizedPages->url($page, $code)])
                ->values();

            return $alternates->map(fn (array $alternate) => ['url' => $alternate['url'], 'alternates' => $alternates->all()]);
        });

        return response()
            ->view('sitemap', ['pages' => $pages])
            ->header('Content-Type', 'application/xml');
    }
}

<?php

namespace App\Http\Middleware;

use App\Services\LocalizedPages;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Switches the app language for the localized public pages, e.g. `->middleware('locale:sq')`.
 */
class SetLocale
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $locale): Response
    {
        abort_unless(array_key_exists($locale, LocalizedPages::LOCALES), 404);

        app()->setLocale($locale);

        return $next($request);
    }
}

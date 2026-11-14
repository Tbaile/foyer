<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Locales with translations in `lang/` and `resources/js/locales/`, the first being the default.
     *
     * @var list<string>
     */
    public const array LOCALES = ['en', 'it'];

    /**
     * Use the best locale from the browser's Accept-Language header.
     */
    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale($request->getPreferredLanguage(self::LOCALES) ?? self::LOCALES[0]);

        return $next($request);
    }
}

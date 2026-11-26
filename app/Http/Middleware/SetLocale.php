<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->route('locale')
            ?? session('locale')
            ?? config('localization.default', 'en');

        $supported = config('localization.supported', ['en', 'ar']);

        if (! in_array($locale, $supported, true)) {
            $locale = config('localization.default', 'en');
        }

        app()->setLocale($locale);
        session(['locale' => $locale]);

        $dir = in_array($locale, config('localization.rtl', ['ar']), true) ? 'rtl' : 'ltr';

        view()->share([
            'currentLocale' => $locale,
            'htmlDir' => $dir,
            'supportedLocales' => $supported,
        ]);

        return $next($request);
    }
}

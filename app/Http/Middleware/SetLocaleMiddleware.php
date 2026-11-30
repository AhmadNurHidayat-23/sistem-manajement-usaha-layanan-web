<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale')
            ?? $request->cookie('simaul_locale')
            ?? config('app.locale', 'id');

        if (! in_array($locale, ['id', 'en'], true)) {
            $locale = 'id';
        }

        App::setLocale($locale);

        $response = $next($request);

        // Ambil locale yang aktif setelah request diproses (bisa jadi diubah oleh controller)
        $activeLocale = App::getLocale();
        if (! in_array($activeLocale, ['id', 'en'], true)) {
            $activeLocale = $locale;
        }

        // Pastikan cookie simaul_locale selalu sinkron dengan locale aktif
        if ($request->cookie('simaul_locale') !== $activeLocale) {
            $response->headers->setCookie(cookie('simaul_locale', $activeLocale, 60 * 24 * 365, null, null, false, false));
        }

        return $response;
    }
}

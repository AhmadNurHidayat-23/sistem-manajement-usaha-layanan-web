<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class LocaleController extends Controller
{
    /**
     * Ganti bahasa antarmuka antara Bahasa Indonesia (ID) dan Bahasa Inggris (EN).
     */
    public function toggle(Request $request): JsonResponse|RedirectResponse
    {
        $currentLocale = $request->session()->get('locale')
            ?? $request->cookie('simaul_locale')
            ?? config('app.locale', 'id');

        $targetLocale = $request->input('locale') ?? $request->query('locale');
        if (in_array($targetLocale, ['id', 'en'], true)) {
            $newLocale = $targetLocale;
        } else {
            $newLocale = ($currentLocale === 'en') ? 'id' : 'en';
        }

        $request->session()->put('locale', $newLocale);
        App::setLocale($newLocale);

        $cookie = cookie('simaul_locale', $newLocale, 60 * 24 * 365, null, null, false, false);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'locale' => $newLocale,
                'label' => $newLocale === 'en' ? 'EN 🇬🇧' : 'ID 🇮🇩',
            ])->withCookie($cookie);
        }

        return redirect()->back(fallback: '/')->withCookie($cookie);
    }
}

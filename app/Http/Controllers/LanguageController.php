<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cookie;

class LanguageController extends Controller
{
    /**
     * @param  string  $locale
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update($locale)
    {
        if (! in_array($locale, config('app.locales'))) {
            return abort(404, 'Invalid locale.');
        }

        Cookie::queue(Cookie::make('locale', $locale, config('app.locale_minutes_cookie')));

        return back()->withInput();
    }
}

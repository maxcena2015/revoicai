<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class SetLocale
{
    /**
     * @param  \Illuminate\Http\Request  $request
     */
    public function handle($request, Closure $next)
    {
        $locale = $this->detect($request);
        app()->setLocale($locale);

        return $next($request);
    }

    /**
     * @param  string  $locale
     */
    public function validate($locale)
    {
        return $locale && in_array($locale, config('app.locales'));
    }

    /**
     * @param  \Illuminate\Http\Request  $request
     */
    public function detect($request)
    {
        // 1. get locale from request parameter: '?lang='
        $locale = $request->get('lang', '');
        if ($this->validate($locale)) {
            return $locale;
        }

        // 2. get locale from user profile
        $locale = Auth::check() ? Auth::user()->lang : null;
        if ($this->validate($locale)) {
            return $locale;
        }

        // 3. get locale from cookie
        $locale = Cookie::get('locale');
        if ($this->validate($locale)) {
            return $locale;
        }

        // 4. get default app locale
        return config('app.locale');
    }
}

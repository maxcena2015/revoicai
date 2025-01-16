<?php

namespace App\Http\Controllers\App\User;

use App\Domain\User\Facade\UserService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Features;
use Laravel\Jetstream\Http\Controllers\Inertia\UserProfileController;
use Laravel\Jetstream\Jetstream;

class UserController extends Controller
{
    use Concerns\ConfirmsTwoFactorAuthentication;

    /**
     * Show the general profile settings screen.
     *
     * @return \Inertia\Response
     */
    public function show(Request $request)
    {
        $this->validateTwoFactorAuthenticationState($request);

        return Jetstream::inertia()->render($request, 'App/Profile/Show', [
            'confirmsTwoFactorAuthentication' => Features::optionEnabled(Features::twoFactorAuthentication(), 'confirm'),
            'sessions' => (new UserProfileController)->sessions($request)->all(),
        ]);
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function updatePassword(Request $request)
    {
        UserService::updatePassword(Auth::user(), $request->all(), []);

        return back()->with('flash.success', __('app/controller/user.updatePassword'));
    }

    /**
     * Update the user's language
     *
     * @param  string  $lang
     * @return \Illuminate\Http\Response
     */
    public function updateLanguage(Request $request, $lang)
    {
        UserService::updateLanguage($request->user(), ['lang' => $lang]);

        return back()->with('flash.success', __('app/controller/user.updateLanguage'));
    }
}

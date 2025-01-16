<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class VerifyEmailController extends Controller
{
    /**
     * Show the verify email request view.
     *
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request)
    {
        if (Auth::user()->hasVerifiedEmail()) {
            return redirect()->route('jobs.index');
        }

        return Inertia::render('Auth/VerifyEmail');
    }

    /**
     * Send a verify link to the given user.
     *
     * @return \Illuminate\Http\Response
     */
    public function sendLink(Request $request)
    {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('flash.success', __('auth/controller/verifyEmail.verificationLinkSentEmail'));
    }

    /**
     * Verify
     *
     * @return \Illuminate\Http\Response
     */
    public function verify(EmailVerificationRequest $request)
    {
        $request->fulfill();

        return redirect()->route('jobs.index')->with('flash.success', __('auth/controller/verifyEmail.verifiedEmail'));
    }
}

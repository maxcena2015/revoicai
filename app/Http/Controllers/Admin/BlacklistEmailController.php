<?php

namespace App\Http\Controllers\Admin;

use App\Domain\BlacklistEmail\Facade\BlacklistEmailRepository;
use App\Domain\BlacklistEmail\Facade\BlacklistEmailService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BlacklistEmailController extends Controller
{
    /**
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return Inertia::render('Admin/BlacklistEmails/Index', [
            'blacklistEmails' => BlacklistEmailRepository::find(array_merge($request->all(),
                [
                    'with' => ['createdUser'],
                ]
            )),
        ]);
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function filter(Request $request)
    {
        return response()->json(
            [
                'blacklistEmails' => BlacklistEmailRepository::find(array_merge($request->all(),
                    [
                        'with' => ['createdUser'],
                    ]
                )),
                'message' => 'Success',
            ],
            200
        );
    }

    /**
     * @param  string  $email
     * @return \Illuminate\Http\JsonResponse
     */
    public function create($email)
    {
        BlacklistEmailService::create($email);

        return back()->with('flash.success', __('app/controller/blacklistEmails.emailToBlacklist'));
    }

    /**
     * @param  string  $email
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete($email)
    {
        if (BlacklistEmailService::destroy($email)) {
            return back()->with('flash.success', __('app/controller/blacklistEmails.removeEmailBlacklist'));
        }

        return back()->with('flash.error', __('app/controller/blacklistEmails.errorRemoveEmailBlacklist'));
    }
}

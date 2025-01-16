<?php

namespace App\Http\Controllers\Admin;

use App\Domain\BlacklistEmail\Facade\BlacklistEmailService;
use App\Domain\FreeListing\Facade\FreeListingRepository;
use App\Domain\FreeListing\Model\FreeListing;
use App\Domain\Job\Model\Job;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FreeListingController extends Controller
{
    /**
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return Inertia::render('Admin/FreeListings/Index', [
            'freeListings' => FreeListingRepository::findGroupBy(array_merge($request->all(),
                [
                    'groupBy' => 'email',
                ]
            )),
            'blacklistEmails' => BlacklistEmailService::getBlacklistEmails(),
        ]);
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function filter(Request $request)
    {
        return response()->json(
            [
                'freeListings' => FreeListingRepository::findGroupBy(array_merge($request->all(),
                    [
                        'groupBy' => 'email',
                    ]
                )),
                'message' => 'Success',
            ],
            200
        );
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function show(FreeListing $free_listing)
    {
        return Inertia::render('Admin/FreeListings/ShowAll', [
            'freeListings' => FreeListingRepository::find(
                [
                    'email' => $free_listing->email,
                ]
            ),
            'currentEmailAddress' => $free_listing->email,
            'jobOutputLangs' => Job::outputLangs(),
            'emailOnBlacklist' => BlacklistEmailService::checkEmailOnBlacklist($free_listing->email),
        ]);
    }

    /**
     * @param  string  $email
     * @return \Illuminate\Http\JsonResponse
     */
    public function showFilter(Request $request, $email)
    {
        return response()->json(
            [
                'freeListings' => FreeListingRepository::find(array_merge(
                    $request->all(),
                    [
                        'email' => $email,
                    ]
                )),
                'message' => 'Success',
            ],
            200
        );
    }
}

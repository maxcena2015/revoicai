<?php

namespace App\Http\Controllers;

use App\Domain\FreeListing\Facade\FreeListingService;
use Illuminate\Http\Request;

class FreeListingController extends Controller
{
    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $free_listing = FreeListingService::create(array_merge($request->all(), [
            'request_lang' => app()->getLocale(),
            'ip_address' => $request->ip(),
        ]));

        FreeListingService::runChatGPT($free_listing);

        return back()->with('flash.emailSend', true);
    }
}

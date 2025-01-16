<?php

namespace App\Http\Controllers\App\Team;

use App\Domain\Integration\Facade\Amazon;
use App\Domain\Integration\Facade\AmazonCredentialService;
use App\Domain\Integration\Model\AmazonCredential;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class TeamAmazonController extends Controller
{
    /**
     * Connect to Amazon.
     *
     * @return \Inertia\Response
     */
    public function connect(Request $request)
    {
        $credential = AmazonCredentialService::create(array_merge(
            $request->all(),
            [
                'team_id' => Auth::user()->current_team_id,
                'user_id' => Auth::user()->id,
            ]
        ));

        return Inertia::location(Amazon::getAuthStartUrl($credential));
    }

    /**
     * Reconnect to Amazon.
     *
     * @return \Inertia\Response
     */
    public function reconnect(Request $request, AmazonCredential $credential)
    {
        return Amazon::credential($credential)
            ? redirect()->route('team.show')->with('flash.success', __('app/controller/teamAmazon.reconnectSuccess'))
            : redirect()->route('team.show')->with('flash.error', __('app/controller/teamAmazon.reconnectError'));
    }
}

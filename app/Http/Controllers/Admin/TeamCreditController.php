<?php

namespace App\Http\Controllers\Admin;

use App\Domain\User\Facade\TeamCreditRepository;
use App\Domain\User\Facade\TeamCreditService;
use App\Domain\User\Facade\TeamService;
use App\Domain\User\Model\Team;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class TeamCreditController extends Controller
{
    /**
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Inertia::render('Admin/TeamsCredits/Index',
            [
                'teamsCredits' => TeamCreditRepository::findGroupBy(
                    [
                        'groupBy' => 'team_id',
                        'with' => ['team'],
                    ]
                ),
            ]
        );
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function filter(Request $request)
    {
        return response()->json(
            [
                'teamsCredits' => TeamCreditRepository::findGroupBy(array_merge($request->all(),
                    [
                        'groupBy' => 'team_id',
                        'with' => ['team'],
                    ]
                )),
                'message' => 'Success',
            ], 200);
    }

    /**
     * @param  App\Domain\User\Model\Team  $team
     * @return \Illuminate\Http\Response
     */
    public function show(Team $team)
    {
        return Inertia::render('Admin/TeamsCredits/Show',
            [
                'team' => $team,
                'credits' => TeamCreditRepository::find(
                    [
                        'filters' => ['team_id' => $team->id],
                        'with' => ['team', 'user', 'job'],
                    ]
                ),
                'totalCredits' => $team->credits,
            ]
        );
    }

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function showFilter(Request $request)
    {
        return response()->json(
            [
                'credits' => TeamCreditRepository::find(array_merge($request->all(),
                    [
                        'with' => ['team', 'user', 'job'],
                    ]
                )),
                'totalCredits' => Team::findOrFail($request->team_id)->credits,
                'message' => 'Success',
            ], 200);
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function add(Request $request)
    {
        TeamCreditService::addManually(array_merge($request->all(),
            [
                'user_id' => Auth::user()->id,
            ]
        ));

        return back()->with('flash.success', __('app/controller/team.addedCreditsManually'));
    }

    /**
     * @return \Illuminate\Http\Response
     */
    public function switchCreditPlan(Request $request)
    {
        TeamService::switchCreditPlan(Team::findOrFail($request->input('team_id')));

        return back()->with('flash.success', __('app/controller/team.creditPlanSwitched'));
    }
}

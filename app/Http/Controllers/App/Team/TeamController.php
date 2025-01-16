<?php

namespace App\Http\Controllers\App\Team;

use App\Domain\Integration\Model\AmazonCredential;
use App\Domain\Integration\Model\AmazonMarketplace;
use App\Domain\User\Facade\TeamService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Jetstream\Jetstream;

class TeamController extends Controller
{
    /**
     * Show the team management screen.
     *
     * @return \Inertia\Response
     */
    public function show(Request $request)
    {
        $team = Auth::user()->team;

        $this->authorize('view', $team);

        return Jetstream::inertia()->render($request, 'App/Team/Show', [
            'team' => $team->load('owner', 'users', 'teamInvitations'),
            'availableRoles' => array_values(Jetstream::$roles),
            'availablePermissions' => Jetstream::$permissions,
            'defaultPermissions' => Jetstream::$defaultPermissions,
            'permissions' => [
                'canAddTeamMembers' => Auth::user()->can('addTeamMember', $team),
                'canDeleteTeam' => Auth::user()->can('delete', $team),
                'canRemoveTeamMembers' => Auth::user()->can('removeTeamMember', $team),
                'canUpdateTeam' => Auth::user()->can('update', $team),
                'canUpdateTeamMembers' => Auth::user()->can('updateTeamMember', $team),
            ],
            'regionsNames' => AmazonMarketplace::getRegionsWithNames(),
            'connectsAccountsAmazon' => [
                'seller' => $team->credentials()->authType(AmazonCredential::AUTH_TYPE_SELLER)->with(['marketplaces'])->get()->keyBy('region'),
                'vendor' => $team->credentials()->authType(AmazonCredential::AUTH_TYPE_VENDOR)->with(['marketplaces'])->get()->keyBy('region'),
            ],
        ]);
    }

    /**
     * Show the team creation screen.
     *
     * @return \Inertia\Response
     */
    public function create(Request $request)
    {
        $this->authorize('create', Jetstream::newTeamModel());

        return Jetstream::inertia()->render($request, 'App/Team/Create');
    }

    /**
     * Update the given team's name.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        TeamService::update(Auth::user(), Auth::user()->team, $request->all());

        return back()->with('flash.success', __('app/controller/team.updateTeam'));
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        TeamService::create(Auth::user(), $request->all());

        return redirect()->route('team.show')->with('flash.success', __('app/controller/team.createTeam'));

        return back()->with('flash.success', __('app/controller/team.createTeam'));
    }

    /**
     * Delete the given team.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {
        TeamService::destroy(Auth::user(), Auth::user()->team);

        return redirect()->route('jobs.index')->with('flash.success', __('app/controller/team.deleteTeam'));
    }

    /**
     * Update the authenticated user's current team.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateCurrentTeam(Request $request)
    {
        $team = Jetstream::newTeamModel()->findOrFail($request->team_id);

        if (! Auth::user()->switchTeam($team)) {
            abort(403);
        }

        return redirect()->route('jobs.index');
    }

    /**
     * Show the team credits page.
     *
     * @return \Inertia\Response
     */
    public function credits(Request $request)
    {
        $team = Auth::user()->team;

        $this->authorize('view', $team);

        return Jetstream::inertia()->render($request, 'App/Team/Credits', [
            'team' => $team,
        ]);
    }
}

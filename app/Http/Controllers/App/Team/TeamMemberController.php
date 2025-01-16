<?php

namespace App\Http\Controllers\App\Team;

use App\Domain\User\Facade\MembershipService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Laravel\Jetstream\Jetstream;

class TeamMemberController extends Controller
{
    /**
     * Add a new team member to a team.
     *
     * @param  int  $teamId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request, $teamId)
    {
        $message = MembershipService::store($request->user(), Jetstream::newTeamModel()->findOrFail($teamId), $request->all());

        return back()->with('flash.success', $message);
    }

    /**
     * Update the given team member's role.
     *
     * @param  int  $teamId
     * @param  int  $userId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateRole(Request $request, $teamId, $userId)
    {
        MembershipService::updateRole($request->user(), Jetstream::newTeamModel()->findOrFail($teamId), $userId, $request->all());

        return back()->with('flash.success', __('app/controller/teamMember.updateMember'));
    }

    /**
     * Remove the given user from the given team.
     *
     * @param  int  $teamId
     * @param  int  $userId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request, $teamId, $userId)
    {
        $current_user = $request->user();
        $user = Jetstream::findUserByIdOrFail($userId);

        MembershipService::destroy($current_user, Jetstream::newTeamModel()->findOrFail($teamId), $user);

        $message = __('app/controller/teamMember.deleteMember');
        if ($current_user->id === $user->id) {
            return redirect(config('fortify.home'))->with('flash.success', $message);
        }

        return back()->with('flash.success', $message);
    }
}

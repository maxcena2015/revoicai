<?php

namespace App\Http\Controllers\App\Team;

use App\Domain\User\Facade\MembershipService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Gate;
use Laravel\Jetstream\Jetstream;

class TeamInvitationController extends Controller
{
    /**
     * Accept a team invitation.
     *
     * @param  int  $invitationId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function accept($invitationId)
    {
        $model = Jetstream::teamInvitationModel();

        $invitation = $model::whereKey($invitationId)->firstOrFail();

        Gate::forUser($invitation->team->owner)->authorize('addTeamMember', $invitation->team);

        MembershipService::add($invitation->team, ['email' => $invitation->email, 'role' => $invitation->role]);

        $invitation->delete();

        return redirect(config('fortify.home'))->banner(
            __('app/controller/teamInvitation.acceptInvitation', ['team' => $invitation->team->name]),
        );
    }

    /**
     * Cancel the given team invitation.
     *
     * @param  int  $invitationId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request, $invitationId)
    {
        $model = Jetstream::teamInvitationModel();

        $invitation = $model::whereKey($invitationId)->firstOrFail();

        if (! Gate::forUser($request->user())->check('removeTeamMember', $invitation->team)) {
            throw new AuthorizationException;
        }

        $invitation->delete();

        return back()->with('flash.success', __('app/controller/teamInvitation.cancelInvitation'));
    }
}

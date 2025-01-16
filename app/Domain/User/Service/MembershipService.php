<?php

namespace App\Domain\User\Service;

use App\Domain\User\Model\Team;
use App\Domain\User\Model\User;
use Closure;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Jetstream\Events\AddingTeamMember;
use Laravel\Jetstream\Events\InvitingTeamMember;
use Laravel\Jetstream\Events\TeamMemberAdded;
use Laravel\Jetstream\Events\TeamMemberRemoved;
use Laravel\Jetstream\Events\TeamMemberUpdated;
use Laravel\Jetstream\Features;
use Laravel\Jetstream\Jetstream;
use Laravel\Jetstream\Mail\TeamInvitation;
use Laravel\Jetstream\Rules\Role;

class MembershipService
{
    /**
     * Get a validator for an incoming request.
     *
     * @param  string  $role
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorAdd(string $email, ?string $role)
    {
        return Validator::make([
            'email' => $email,
            'role' => $role,
        ],
            array_filter([
                'email' => ['required', 'email', 'exists:users'],
                'role' => Jetstream::hasRoles() ? ['required', 'string', new Role] : null,
            ]), [
                'email.exists' => __('app/service/membership.notFindRegisteredUserEmail'),
            ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @param \App\Domain\User\Model\Team
     * @param  string  $role
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorInvite(Team $team, string $email, ?string $role)
    {
        return Validator::make([
            'email' => $email,
            'role' => $role,
        ],
            array_filter([
                'email' => ['required', 'email', Rule::unique('team_invitations')->where('team_id', $team->id),
                ],
                'role' => Jetstream::hasRoles() ? ['required', 'string', new Role] : null,
            ]), [
                'email.unique' => __('app/service/membership.userAlreadyInvitedTeam'),
            ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorUpdateRole(array $data)
    {
        return Validator::make($data, [
            'role' => ['required', 'string', new Role],
        ]);
    }

    /**
     * Validate and add team member to a team or send invitation mail.
     *
     * @param  \App\Domain\User\Model\User
     * @param  \App\Domain\User\Model\Team
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(User $user, Team $team, array $data): string
    {
        Gate::forUser($user)->authorize('addTeamMember', $team);

        if (Features::sendsTeamInvitations()) {
            $this->sendInvitation($team, $data);

            return __('app/service/membership.sendEmail');
        } else {
            $this->add($team, $data);

            return __('app/service/membership.createMember');
        }
    }

    /**
     * Send team invitation mail.
     *
     * @param  \App\Domain\User\Model\Team
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function sendInvitation(Team $team, array $data)
    {
        $validator = $this->validatorInvite($team, $data['email'] ?: '', $data['role']);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $validator->after($this->ensureUserIsNotAlreadyOnTeam($team, $data['email']))->validateWithBag('addTeamMember');

        InvitingTeamMember::dispatch($team, $data['email'], $data['role']);

        $invitation = $team->teamInvitations()->create([
            'email' => $data['email'],
            'role' => $data['role'],
        ]);

        Mail::to($data['email'])->send(new TeamInvitation($invitation));
    }

    /**
     * Send team invitation mail.
     *
     * @param  \App\Domain\User\Model\Team
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function add(Team $team, array $data)
    {
        $validator = $this->validatorAdd($data['email'] ?: '', $data['role']);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $validator->after($this->ensureUserIsNotAlreadyOnTeam($team, $data['email']))->validateWithBag('addTeamMember');

        $newTeamMember = Jetstream::findUserByEmailOrFail($data['email']);

        AddingTeamMember::dispatch($team, $newTeamMember);

        $team->users()->attach(
            $newTeamMember, ['role' => $data['role']]
        );

        TeamMemberAdded::dispatch($team, $newTeamMember);
    }

    /**
     * Ensure that the user is not already on the team.
     *
     * @return callable
     */
    public function ensureUserIsNotAlreadyOnTeam(Team $team, string $email): Closure
    {
        return function ($validator) use ($team, $email) {
            $validator->errors()->addIf(
                $team->hasUserWithEmail($email),
                'email',
                __('app/service/membership.userAlreadyBelongsTeam')
            );
        };
    }

    /**
     * Update the role for the given team member.
     *
     * @param  mixed  $user
     * @param  mixed  $team
     * @param  int  $teamMemberId
     */
    public function updateRole($user, $team, $teamMemberId, array $data): void
    {
        Gate::forUser($user)->authorize('updateTeamMember', $team);

        $validator = $this->validatorUpdateRole($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $team->users()->updateExistingPivot($teamMemberId, [
            'role' => $data['role'],
        ]);

        TeamMemberUpdated::dispatch($team->fresh(), Jetstream::findUserByIdOrFail($teamMemberId));
    }

    /**
     * Ensure that the user is not already on the team.
     *
     * @param  string  $email
     * @return Closure
     */
    public function destroy(User $user, Team $team, User $teamMember): void
    {
        if (! Gate::forUser($user)->check('removeTeamMember', $team) && $user->id !== $teamMember->id) {
            throw new AuthorizationException;
        }

        if ($teamMember->id === $team->owner->id) {
            throw ValidationException::withMessages([
                'team' => [__('app/service/membership.notLeaveTeam')],
            ])->errorBag('removeTeamMember');
        }

        $team->removeUser($teamMember);

        TeamMemberRemoved::dispatch($team, $teamMember);
    }
}

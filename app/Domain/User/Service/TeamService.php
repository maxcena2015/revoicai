<?php

namespace App\Domain\User\Service;

use App\Domain\User\Facade\TeamCreditService;
use App\Domain\User\Model\Team;
use App\Domain\User\Model\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Laravel\Jetstream\Contracts\CreatesTeams;
use Laravel\Jetstream\Events\AddingTeam;
use Laravel\Jetstream\Jetstream;

class TeamService implements CreatesTeams
{
    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorCreate(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
        ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorUpdate(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
        ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorSyncCredits(array $data)
    {
        return Validator::make($data, [
            'team_id' => ['required', 'integer', 'exists:teams,id'],
        ]);
    }

    /**
     * @param \App\Domain\User\Model\Team
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function checkAndWithdrawCredits(Team $team, array $creditsData)
    {
        if (! $team->is_unlimited_credit_plan) {
            TeamCreditService::create(array_merge($creditsData, [
                'credits' => -$creditsData['credits'] ?? 0,
            ]));
        }
    }

    /**
     * Create a personal team for the user.
     *
     * @param \App\Domain\User\Model\User
     */
    public function createPersonal(User $user, string $team_name = ''): Team
    {
        $team = $user->ownedTeams()->save(Team::forceCreate([
            'user_id' => $user->id,
            'name' => ! empty($team_name) ? $team_name : explode(' ', $user->name, 2)[0].__('app/service/team.userTeam'),
            'personal_team' => true,
        ]));

        // When create team receives 10 credits automatically to test the system
        TeamCreditService::create([
            'team_id' => $team->id,
            'user_id' => $user->id,
            'credits' => 10,
            'note' => 'Created a new Personal Team',
        ]);

        return $team;
    }

    /**
     * Validate and create a new team for the given user.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function create(User $user, array $data): Team
    {
        Gate::forUser($user)->authorize('create', Jetstream::newTeamModel());

        $validator = $this->validatorCreate($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        AddingTeam::dispatch($user);

        $user->switchTeam($team = $user->ownedTeams()->create([
            'name' => $data['name'],
            'personal_team' => false,
        ]));

        // When create team receives 10 credits automatically to test the system
        TeamCreditService::create([
            'team_id' => $team->id,
            'user_id' => $user->id,
            'credits' => 10,
            'note' => 'Created a new Team',
        ]);

        return $team;
    }

    public function switchCreditPlan(Team $team): Team
    {
        $team->forceFill([
            'is_unlimited_credit_plan' => ! $team->is_unlimited_credit_plan,
        ])->save();

        return $team;
    }

    /**
     * Validate and update the given team's name.
     */
    public function update(User $user, Team $team, array $data): Team
    {
        Gate::forUser($user)->authorize('update', $team);

        $validator = $this->validatorCreate($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $team->forceFill([
            'name' => $data['name'],
        ])->save();

        return $team;
    }

    /**
     * Validate the given team
     */
    public function destroy(User $user, Team $team): void
    {
        Gate::forUser($user)->authorize('delete', $team);

        if ($team->personal_team) {
            throw ValidationException::withMessages([
                'team' => __('app/service/team.notDeletePersonalTeam'),
            ])->errorBag('deleteTeam');
        }

        $this->delete($team);
    }

    /**
     * Delete the given team.
     *
     * @param \App\Domain\User\Model\Team
     */
    public function delete(Team $team): void
    {
        $team->purge();
    }

    /**
     * Delete the teams and team associations attached to the user.
     */
    public function deleteTeams(User $user): void
    {
        $user->teams()->detach();

        $user->ownedTeams->each(function (Team $team) {
            $this->delete($team);
        });
    }

    /**
     * Validate and sync credits given team
     *
     * @param  int  $team_id
     * @return void
     */
    public function syncCredits($team_id)
    {
        $validator = $this->validatorSyncCredits(['team_id' => $team_id]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        Team::find($team_id)->fill([
            'total_credits' => Team::findOrFail($team_id)->credits,
        ])->save();
    }
}

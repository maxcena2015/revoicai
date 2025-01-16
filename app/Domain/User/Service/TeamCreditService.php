<?php

namespace App\Domain\User\Service;

use App\Domain\User\Facade\TeamService;
use App\Domain\User\Model\TeamCredit;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class TeamCreditService
{
    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorCreate(array $data)
    {
        return Validator::make($data, [
            'team_id' => ['required', 'integer', 'exists:teams,id'],
            'note' => ['required', 'string', 'max:16777215'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'used_for_job_id' => ['nullable', 'integer', 'exists:jobs_revoic,id'],
            'credits' => ['nullable', 'integer'],
        ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorAddManually(array $data)
    {
        return Validator::make($data, [
            'credits' => ['required', 'integer', 'min:1'],
        ]);
    }

    /**
     * Validate and create a new credit for team.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function create(array $data)
    {
        $validator = $this->validatorCreate($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $teamCredit = TeamCredit::create($validator->validated());

        TeamService::syncCredits($data['team_id']);

        return $teamCredit;
    }

    /**
     * Validate and add credits manually.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function addManually(array $data)
    {
        $validator = $this->validatorAddManually($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $this->create($data);
    }
}

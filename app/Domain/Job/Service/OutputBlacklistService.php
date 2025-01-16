<?php

namespace App\Domain\Job\Service;

use App\Domain\Job\Model\OutputBlacklist;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class OutputBlacklistService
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
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'name' => ['required', 'string'],
            'active' => ['required', 'boolean'],
            'items' => ['nullable', 'array', 'min:1'],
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
            'name' => ['required', 'string'],
            'active' => ['required', 'boolean'],
            'items' => ['nullable', 'array', 'min:1'],
        ]);
    }

    /**
     * Validate and create a new Output Blacklist.
     *
     * @return \App\Domain\Job\Model\OutputBlacklist
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function create(array $data)
    {
        $validator = $this->validatorCreate($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return OutputBlacklist::create($validator->validated());
    }

    /**
     * Validate and Update a Output Blacklist.
     *
     * @return \App\Domain\Job\Model\OutputBlacklist
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(OutputBlacklist $outputBlacklist, array $data)
    {
        $validator = $this->validatorUpdate($data);

        if ($validator->fails()) {

            throw new ValidationException($validator);
        }

        $outputBlacklist->update($validator->validated());

        return $outputBlacklist;
    }

    /**
     * Delete the given Output Blacklist
     *
     * @return void
     */
    public function destroy(OutputBlacklist $outputBlacklist)
    {
        $outputBlacklist->delete();
    }
}

<?php

namespace App\Domain\Job\Service;

use App\Domain\Job\Model\Job;
use App\Domain\Job\Model\OutputFormat;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OutputFormatService
{
    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'team_id' => ['required', 'integer', 'exists:teams,id'],
            'job_type' => ['required', 'string', Rule::in(OutputFormat::$types)],
            'status' => ['nullable', 'boolean'],
            'description' => ['required', 'string'],
        ]);
    }

    /**
     * Validate and create a new Output Type.
     *
     * @return \App\Domain\Job\Model\OutputFormat
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function create(array $data)
    {
        $validator = $this->validator($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        // Use if only one active output format is needed
        /*
        if($data['status']){
            $this->resetStatusesForType($data['job_type']);
        }
        */

        return OutputFormat::create($validator->validated());
    }

    /**
     * Validate and Update a Output Type.
     *
     * @return \App\Domain\Job\Model\OutputFormat
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(OutputFormat $outputFormat, array $data)
    {
        $validator = $this->validator($data);

        if ($validator->fails()) {

            throw new ValidationException($validator);
        }

        // Use if only one active output format is needed
        /*
        if($data['status']){
            $this->resetStatusesForType($data['job_type'], $outputFormat->id);
        }
        */

        return $outputFormat->update($validator->validated());
    }

    /**
     * Delete the given Output Type
     *
     * @return void
     */
    public function destroy(OutputFormat $outputFormat)
    {
        $outputFormat->delete();
    }

    /**
     * Reset status to "InActive" for all Output Fields by job_type
     *
     * @param  string  $job_type
     * @param  int|null  $except_id
     */
    public function resetStatusesForType($type, $except_id = null)
    {
        OutputFormat::where('job_type', '=', $type)
            ->where('status', '=', OutputFormat::STATUS_ACTIVE)
            ->where('id', '!=', $except_id)
            ->update(['status' => OutputFormat::STATUS_INACTIVE]);
    }
}

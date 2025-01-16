<?php

namespace App\Domain\Job\Service;

use App\Domain\Job\Model\OutputField;
use App\Domain\Job\Model\OutputFieldExtend;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class OutputFieldExtendService
{
    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function createValidator(array $data)
    {
        return Validator::make($data, [
            'team_id' => ['required', 'integer', 'exists:teams,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'field_id' => ['required', 'integer', 'exists:output_fields,id'],
            'active' => ['required', 'boolean'],
            'add_start' => ['nullable', 'string'],
            'add_end' => ['nullable', 'string'],
            'max_bytes' => ['nullable', 'integer'],
        ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function updateValidator(array $data)
    {
        return Validator::make($data, [
            'field_id' => ['required', 'integer', 'exists:output_fields,id'],
            'team_id' => ['required', 'integer', 'exists:teams,id'],
            'active' => ['required', 'boolean'],
            'add_start' => ['nullable', 'string'],
            'add_end' => ['nullable', 'string'],
            'max_bytes' => ['nullable', 'integer'],
        ]);
    }

    /**
     * Create Output Field Extend.
     *
     * @return \App\Domain\Job\Model\OutputFieldExtend
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function create(array $data)
    {
        $validator = $this->createValidator($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return OutputFieldExtend::create($validator->validated());
    }

    /**
     * Update Output Field Extend.
     *
     * @return \App\Domain\Job\Model\OutputFieldExtend
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(OutputFieldExtend $output_field_extend, array $data)
    {
        $validator = $this->updateValidator($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
        $output_field_extend->update($validator->validated());

        return $output_field_extend;
    }

    /**
     * Update if exists or Create Output Field Extend.
     *
     * @return \App\Domain\Job\Model\OutputFieldExtend
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function updateOrCreate(array $data)
    {
        $output_field_extend = OutputField::find($data['field_id'] ?? null)?->getExtend($data['team_id'] ?? null);
        if ($output_field_extend) {
            $this->update($output_field_extend, $data);
        } else {
            $this->create($data);
        }
    }
}

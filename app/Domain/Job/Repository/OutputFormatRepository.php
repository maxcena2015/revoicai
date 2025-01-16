<?php

namespace App\Domain\Job\Repository;

use App\Core\QueryCollection;
use App\Domain\Job\Model\OutputFormat;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class OutputFormatRepository
{
    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorFind(array $data)
    {
        return Validator::make($data, [
            'name' => ['nullable', 'string'],
            's' => ['nullable', 'string'],
            'field' => ['nullable', 'string'],
            'orderBy' => ['nullable', 'string', 'in:asc,desc'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);
    }

    /**
     * @return \App\Core\QueryCollection
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function find(array $data)
    {
        $validator = $this->validatorFind($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $search = $validator->validated();
        $query = OutputFormat::query()->with(['team', 'fields']);

        if (! isset($data['field'])) {
            $query->orderBy('status', 'desc')->orderBy('job_type', 'asc')->orderBy('name', 'asc');
        }

        // SEARCH
        if (isset($search['s'])) {
            $query = $query->where(function ($q) use ($search) {
                return $q->where('name', 'like', '%'.$search['s'].'%');
            });
        }

        return new QueryCollection($query, $search);
    }
}

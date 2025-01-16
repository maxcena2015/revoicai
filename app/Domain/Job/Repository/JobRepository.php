<?php

namespace App\Domain\Job\Repository;

use App\Core\QueryCollection;
use App\Domain\Job\Model\Job;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class JobRepository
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
            'email' => ['nullable', 'string'],
            's' => ['nullable', 'string'],
            'field' => ['nullable', 'string'],
            'orderBy' => ['nullable', 'string', 'in:asc,desc'],
            'page' => ['nullable', 'integer', 'min:1'],
            'filters' => ['nullable', 'array'],
            'team_id' => ['nullable', 'integer'],
            'is_deleted' => ['nullable', 'boolean'],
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

        $query = Job::query();

        if (! empty($data['with'])) {
            $query->with($data['with']);
        }

        if (! isset($data['field'])) {
            $query->orderBy('updated_at', 'desc');
        }

        $query->where('is_deleted', '=', $search['is_deleted'] ?? false);

        // TEAM ID - filter by team
        if (isset($search['team_id'])) {
            $query->where('team_id', '=', $search['team_id']);
        }

        // FILTERS
        if (isset($search['filters'])) {
            $filters = $search['filters'];

            // filter by status
            if (isset($filters['status'])) {
                $query->where('status', '=', $filters['status']);
            }
        }

        // SEARCH
        if (isset($search['s'])) {
            $query->where(function ($q) use ($search) {
                return $q->where('name', 'like', '%'.$search['s'].'%');
            });
        }

        return new QueryCollection($query, $search);
    }
}

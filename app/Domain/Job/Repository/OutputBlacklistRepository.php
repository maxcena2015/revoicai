<?php

namespace App\Domain\Job\Repository;

use App\Core\QueryCollection;
use App\Domain\Job\Model\OutputBlacklist;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class OutputBlacklistRepository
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
            'team_id' => ['nullable', 'integer'],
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
        $query = OutputBlacklist::query();

        if (! isset($data['field'])) {
            $query->orderBy('name', 'asc');
        }

        // TEAM ID - filter by team
        if (isset($search['team_id'])) {
            $query->where('team_id', $search['team_id']);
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

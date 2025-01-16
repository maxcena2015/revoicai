<?php

namespace App\Domain\User\Repository;

use App\Core\QueryCollection;
use App\Domain\User\Model\TeamCredit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class TeamCreditRepository
{
    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorFind(array $data)
    {
        return Validator::make($data, [
            'note' => ['nullable', 'string'],
            's' => ['nullable', 'string'],
            'field' => ['nullable', 'string'],
            'orderBy' => ['nullable', 'string', 'in:asc,desc'],
            'page' => ['nullable', 'integer', 'min:1'],
            'with' => ['nullable', 'array', 'min:1'],
            'filters' => ['nullable', 'array'],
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

        $query = TeamCredit::query();

        if (isset($search['with'])) {
            $query->with($search['with']);
        }

        if (! isset($data['field'])) {
            $query->orderBy('created_at', 'desc');
        }

        // FILTERS
        if (isset($search['filters'])) {
            foreach ($search['filters'] as $key => $value) {
                if ($key == 'team_id') {
                    $query->where('team_credits.'.$key, '=', $value);
                }
            }
        }

        if (isset($search['s'])) {
            $query->where(function ($q) use ($search) {
                return $q->where('note', 'like', '%'.$search['s'].'%');
            });
        }

        return new QueryCollection($query, $search);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorFindGroupBy(array $data)
    {
        return Validator::make($data, [
            'groupBy' => ['required', 'string'],
            's' => ['nullable', 'string'],
            'field' => ['nullable', 'string'],
            'orderBy' => ['nullable', 'string', 'in:asc,desc'],
            'page' => ['nullable', 'integer', 'min:1'],
            'with' => ['nullable', 'array', 'min:1'],
        ]);
    }

    /**
     * @return \App\Core\QueryCollection
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function findGroupBy(array $data)
    {
        $validator = $this->validatorFindGroupBy($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $search = $validator->validated();

        $query = TeamCredit::query()
            ->select($search['groupBy'], DB::raw('max(created_at) as created_at'), DB::raw('SUM(credits) as total_credits'))->groupBy($search['groupBy']);

        if (isset($search['with'])) {
            $query->with($search['with']);
        }

        if (! isset($data['field'])) {
            $query->orderBy('created_at', 'desc');
        }

        if (isset($search['s'])) {
            $query->where(function ($query) use ($search) {
                $query->whereHas('team', function ($q) use ($search) {
                    return $q->whereRaw('LOWER(`name`) LIKE ? ', '%'.strtolower($search['s']).'%');
                });
            });
        }

        return new QueryCollection($query, $search);
    }
}

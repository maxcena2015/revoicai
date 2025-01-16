<?php

namespace App\Domain\FreeListing\Repository;

use App\Core\QueryCollection;
use App\Domain\FreeListing\Model\FreeListing;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class FreeListingRepository
{
    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorFind(array $data)
    {
        return Validator::make($data, [
            'email' => ['required', 'string', 'exists:free_listings,email'],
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

        $query = FreeListing::query()->where('email', '=', $search['email']);

        if (! isset($data['field'])) {
            $query->orderBy('updated_at', 'desc');
        }

        if (isset($search['s'])) {
            $query->where(function ($q) use ($search) {
                return $q->where('ip_address', 'like', '%'.$search['s'].'%');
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
            'email' => ['nullable', 'string'],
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
    public function findGroupBy(array $data)
    {
        $validator = $this->validatorFindGroupBy($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $search = $validator->validated();

        $query = FreeListing::query();

        $query->join(
            DB::raw('(SELECT MAX(id) as id, count(*) as total_listing FROM free_listings GROUP BY email) as free_listings_group'),
            function ($join) {
                $join->on('free_listings.id', '=', 'free_listings_group.id');
            }
        );

        if (! isset($data['field'])) {
            $query->orderBy('free_listings.updated_at', 'desc')->orderBy('free_listings.email', 'asc');
        }

        // SEARCH
        if (isset($search['s'])) {
            $query = $query->where(function ($q) use ($search) {
                return $q->where('email', 'like', '%'.$search['s'].'%');
            });
        }

        return new QueryCollection($query, $search);
    }
}

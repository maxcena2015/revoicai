<?php

namespace App\Domain\User\Repository;

use App\Core\QueryCollection;
use App\Domain\User\Model\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class UserRepository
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
        $query = User::query()->with(['team']);

        // STATUS
        if (isset($search['status'])) {
            $query = $query->where('status', $search['status']);
        }

        // MEMBER TYPE
        if (isset($search['member_type_id'])) {
            $query = $query->where('member_type_id', $search['member_type_id']);
        }

        // FEE BAND
        if (isset($search['fee_band'])) {
            $query = $query->where('fee_band', $search['fee_band']);
        }

        // HOME RVA
        if (isset($search['home_region_id'])) {
            $query = $query->where('home_region_id', $search['home_region_id']);
        }

        // SEARCH
        if (isset($search['s'])) {
            $query = $query->where(function ($q) use ($search) {
                return $q
                    ->where('name', 'like', '%'.$search['s'].'%')
                    ->orWhere('email', 'like', '%'.$search['s'].'%');
            });
        }

        return new QueryCollection($query, $search);
    }
}

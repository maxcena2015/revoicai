<?php

namespace App\Domain\BlacklistEmail\Repository;

use App\Core\QueryCollection;
use App\Domain\BlacklistEmail\Model\BlacklistEmail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class BlacklistEmailRepository
{
    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorFind(array $data)
    {
        return Validator::make($data, [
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

        $query = BlacklistEmail::query();

        if (! empty($data['with'])) {
            $query->with($data['with']);
        }

        if (! isset($data['field'])) {
            $query->orderBy('updated_at', 'desc');
        }

        if (isset($search['s'])) {
            $query->where(function ($q) use ($search) {
                return $q->where('email', 'like', '%'.$search['s'].'%');
            });
        }

        return new QueryCollection($query, $search);
    }
}

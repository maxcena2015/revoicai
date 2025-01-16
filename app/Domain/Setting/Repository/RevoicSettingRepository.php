<?php

namespace App\Domain\Setting\Repository;

use App\Core\QueryCollection;
use App\Domain\Setting\Model\RevoicSetting;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class RevoicSettingRepository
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

        $query = RevoicSetting::query();

        if (! isset($data['field'])) {
            $query->orderBy('id', 'desc');
        }

        // SEARCH
        if (isset($search['s'])) {
            $query->where(function ($q) use ($search) {
                return $q->where('key', 'like', '%'.$search['s'].'%');
            })->orWhere(function ($q) use ($search) {
                return $q->where('description', 'like', '%'.$search['s'].'%');
            });
        }

        return new QueryCollection($query, $search);
    }
}

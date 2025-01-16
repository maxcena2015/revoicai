<?php

namespace App\Domain\Integration\Repository;

use App\Core\QueryCollection;
use App\Domain\Integration\Model\AmazonMarketplace;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AmazonMarketplaceRepository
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
        $query = AmazonMarketplace::query();

        if (! isset($data['field'])) {
            $query->orderBy('region', 'asc')->orderBy('market', 'asc');
        }

        // SEARCH
        if (isset($search['s'])) {
            $query = $query->where(function ($q) use ($search) {
                return $q
                    ->where('market', 'like', '%'.$search['s'].'%')
                    ->orWhere('marketplace_id', 'like', '%'.$search['s'].'%');
            });
        }

        return new QueryCollection($query, $search);
    }
}

<?php

namespace App\Domain\Integration\Repository;

use App\Core\QueryCollection;
use App\Domain\Integration\Model\AmazonCredential;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AmazonCredentialRepository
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
            'team_id' => ['required', 'integer'],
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
        $query = AmazonCredential::query();

        if (! empty($data['with'])) {
            $query->with($data['with']);
        }

        if (! isset($data['field'])) {
            $query->orderBy('auth_type', 'asc');
        }

        // TEAM ID - filter by team
        if (isset($search['team_id'])) {
            $query->where('team_id', $search['team_id']);
        }

        // SEARCH
        if (isset($search['s'])) {
            /*
            $query->whereHas('marketplace', function ($q) use ($search) {
                return $q
                    ->whereRaw('LOWER(`market`) LIKE ? ', '%' . strtolower($search['s']) . '%')
                    ->orWhereRaw('LOWER(`market_code`) LIKE ? ', '%' . strtolower($search['s']) . '%');
            });


            $query->orWhere(function ($q) use ($search) {
                return $q->where('auth_type', 'like', '%' . $search['s'] . '%');
            });
            */
        }

        return new QueryCollection($query, $search);
    }
}

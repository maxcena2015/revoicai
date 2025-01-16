<?php

namespace App\Domain\Job\Repository;

use App\Core\QueryCollection;
use App\Domain\Job\Model\PromptDefaultText;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class PromptDefaultTextRepository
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
     * @return \App\Core\QueryCollection of \App\Domain\Membership\Model\ViewMember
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

        $query = PromptDefaultText::query();

        if (! isset($data['field'])) {
            $query->orderBy('type')->orderBy('lang');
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

<?php

namespace App\Domain\Job\Repository;

use App\Core\QueryCollection;
use App\Domain\Job\Model\Prompt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class PromptRepository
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
            'types' => ['nullable', 'array', 'min:1'],
            'is_system' => ['nullable', 'boolean'],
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

        $query_with = ['team'];
        if (! empty($data['with'])) {
            $query_with = array_merge($query_with, $data['with']);
        }

        $query = Prompt::query()->with($query_with);

        if (isset($search['types'])) {
            $query->whereIn('prompts.type', $search['types']);
        }

        $query->orderBy('prompts.is_system', 'desc');

        if (! isset($data['field'])) {
            $query->orderBy('prompts.updated_at', 'desc');
        }

        if (isset($search['is_system']) && $search['is_system']) {
            // Filter only system prompt
            $query->where('prompts.is_system', '=', true);
        } elseif (isset($search['team_id'])) {
            // TEAM ID - filter by team or is_system active
            $query->where(function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('prompts.team_id', $search['team_id'])->where('prompts.is_system', 0);
                })
                    ->orWhere(function ($q) {
                        $q->where('prompts.is_system', 1)->where('prompts.is_active', 1);
                    });
            });
        }

        // SEARCH
        if (isset($search['s'])) {
            $query->where(function ($q) use ($search) {
                return $q->where('prompts.name', 'like', '%'.$search['s'].'%');
            });
        }

        return new QueryCollection($query, $search);
    }
}

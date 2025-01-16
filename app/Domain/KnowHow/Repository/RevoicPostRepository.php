<?php

namespace App\Domain\KnowHow\Repository;

use App\Core\QueryCollection;
use App\Domain\KnowHow\Model\RevoicPost;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class RevoicPostRepository
{
    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validator(array $data)
    {
        return Validator::make($data, [
            's' => ['nullable', 'string'],
            'field' => ['nullable', 'string'],
            'orderBy' => ['nullable', 'string', 'in:asc,desc'],
            'page' => ['nullable', 'integer', 'min:1'],
            'type' => ['nullable', 'string', Rule::in(RevoicPost::$posts_types)],
        ]);
    }

    /**
     * @return \App\Core\QueryCollection
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function find(array $data)
    {
        $validator = $this->validator($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $search = $validator->validated();

        $query = RevoicPost::query();

        if (! empty($data['with'])) {
            $query->with($data['with']);
        }

        if (! isset($data['field'])) {
            $query->orderBy('revoic_posts.updated_at', 'desc')->orderBy('revoic_posts.title_'.app()->getLocale(), 'asc');
        }

        if (! empty($search['type'])) {
            $query->where('revoic_posts.type', $search['type']);
        }

        if (isset($search['s'])) {
            $query->where(function ($q) use ($search) {
                return $q
                    ->where('revoic_posts.title_'.app()->getLocale(), 'like', '%'.$search['s'].'%')
                    ->orWhere('revoic_posts.content_'.app()->getLocale(), 'regexp', '>[^<]*'.$search['s'].'');
            });
        }

        return new QueryCollection($query, $search);
    }
}

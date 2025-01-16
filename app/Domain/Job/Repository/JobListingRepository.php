<?php

namespace App\Domain\Job\Repository;

use App\Core\QueryCollection;
use App\Domain\Job\Model\JobListing;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class JobListingRepository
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
            's_fields' => ['nullable', 'array'],
            'field' => ['nullable', 'string'],
            'orderBy' => ['nullable', 'string', 'in:asc,desc'],
            'page' => ['nullable', 'integer', 'min:1'],
            'perPage' => ['nullable'],
            'filters' => ['nullable', 'array'],
            'team_id' => ['nullable', 'integer'],
            'output_format_id' => ['nullable', 'integer', 'exists:output_formats,id'],
            'needs_improvement' => ['nullable', 'boolean'],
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

        $query_with = ['job', 'assignedUser'];
        if (! empty($data['with'])) {
            $query_with = array_merge($query_with, $data['with']);
        }

        // OUTPUT FORMAT ID
        $query = JobListing::query()->with($query_with);
        if (isset($search['output_format_id'])) {
            $query->where('job_listings.output_format_id', $search['output_format_id']);
        }

        // TEAM ID
        if (isset($search['team_id'])) {
            $query->whereHas('job', function ($q) use ($search) {
                return $q
                    ->where('team_id', $search['team_id'])
                    ->statusesForListings();
            });
        }

        // Default sorting by Job->started_at (DATE) field
        if (! isset($data['field'])) {
            $search['field'] = 'job_listings.job_id.jobs_revoic.started_at';
            $search['orderBy'] = 'desc';
        }

        // FILTERS
        if (isset($search['filters'])) {
            foreach ($search['filters'] as $key => $value) {
                if ($key == 'job_id' || $key == 'status' || $key == 'assigned_user_id') {
                    $query->where('job_listings.'.$key, '=', $value);
                } elseif ($key == 'output_lang' || $key == 'type') {
                    $query->whereHas('job', function ($q) use ($key, $value) {
                        return $q->where($key, '=', $value);
                    });
                } elseif ($key == 'ids') {
                    $query->whereIn('job_listings.id', $value);
                } elseif ($key == 'needs_improvement' && $value == 1) {
                    $query->where('job_listings.'.$key, '=', $value);
                }
            }
        }

        // SEARCH
        if (isset($search['s'])) {
            $query->where(function ($query) use ($search) {
                $query->whereHas('job', function ($q) use ($search) {
                    return $q->whereRaw('LOWER(`name`) LIKE ? ', '%'.strtolower($search['s']).'%');
                });

                if (isset($search['s_fields'])) {
                    foreach (array_keys($search['s_fields']) as $field_key) {
                        $query->orWhere(function ($q) use ($search, $field_key) {
                            return $q->whereRaw('LOWER(JSON_EXTRACT(data, "$.'.$field_key.'")) like ?', '%'.strtolower($search['s']).'%');
                        });
                    }
                }
            });
        }

        return new QueryCollection($query, $search);
    }
}

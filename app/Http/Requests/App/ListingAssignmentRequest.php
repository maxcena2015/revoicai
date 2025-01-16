<?php

namespace App\Http\Requests\App;

use App\Domain\Job\Model\JobListing;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Bulk action on the listings table: change status and/or assignee of selected listings.
 * Access to each listing is checked per item in the controller.
 */
class ListingAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ids' => ['required', 'array'],
            'ids.*' => ['integer'],
            'status' => ['nullable', 'integer', Rule::in(array_keys(JobListing::$statuses))],
            'user_id' => [
                'nullable',
                'integer',
                // Listings can only be assigned to members of the current team.
                function ($attribute, $value, $fail) {
                    if (! $this->user()->team?->allUsers()->contains('id', (int) $value)) {
                        $fail(__('validation.exists', ['attribute' => 'user']));
                    }
                },
            ],
        ];
    }
}

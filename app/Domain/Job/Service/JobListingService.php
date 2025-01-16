<?php

namespace App\Domain\Job\Service;

use App\Domain\Integration\Client\AmazonClient as Amazon;
use App\Domain\Integration\Facade\AmazonClient;
use App\Domain\Integration\Facade\ChatGPT;
use App\Domain\Integration\Model\AmazonCredential;
use App\Domain\Job\Model\JobListing;
use App\Domain\Job\Model\OutputFormat;
use App\Domain\User\Facade\TeamService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class JobListingService
{
    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorAssignmentAction(array $data)
    {
        return Validator::make($data, [
            'status' => ['nullable', 'integer', Rule::in(array_keys(JobListing::$statuses))],
            'assigned_user_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorTransferAction(array $data)
    {
        return Validator::make($data, [
            'type' => ['required', 'string'],
            'credential_id' => ['required', 'integer'],
            'marketplace_id' => ['required', 'string'],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'integer'],
        ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorUpdateFieldData(array $data)
    {
        return Validator::make($data, [
            'field_key' => ['required', 'string'],
            'field_value' => ['required'],
        ],
            [
                '*.required' => __('app/service/listing.fieldIsRequired'),
            ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorRedoFieldData(array $data)
    {
        return Validator::make($data, [
            'field_key' => ['required', 'string'],
            'field_name' => ['required', 'string'],
            'field_array_index' => ['nullable', 'integer'],
        ],
            [
                '*.required' => __('app/service/listing.fieldIsRequired'),
            ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorUpdateStatus(array $data)
    {
        return Validator::make($data, [
            'status' => ['required', 'integer', Rule::in(array_keys(JobListing::$statuses))],
        ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorAssignedUser(array $data)
    {
        return Validator::make($data, [
            'assigned_user_id' => ['required', 'integer', 'exists:users,id'],
        ]);
    }

    /**
     * Validate and Update Status Listing
     *
     * @param  array  $data
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function updateStatus(JobListing $jobListing, $data)
    {
        $validator = $this->validatorUpdateStatus($data);

        if ($validator->fails()) {

            throw new ValidationException($validator);
        }

        $jobListing->update($validator->validated());
    }

    /**
     * Validate and Assigned to User
     *
     * @param  array  $data
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function updateAssignedUser(JobListing $jobListing, $data)
    {
        $validator = $this->validatorAssignedUser($data);

        if ($validator->fails()) {

            throw new ValidationException($validator);
        }

        $jobListing->update($validator->validated());
    }

    /**
     * Create a new JobListing.
     *
     * @return \App\Domain\Prompt\Model\JobListing
     */
    public function createNotValidate(array $data)
    {
        $job_listing = JobListing::create($data);

        return $job_listing;
    }

    /**
     * Update JobListing.
     *
     * @param \App\Domain\Prompt\Model\JobListing
     * @return void
     */
    public function updateAssignmentAction($jobListing, array $data)
    {
        $validator = $this->validatorAssignmentAction($data);

        if ($validator->fails()) {

            throw new ValidationException($validator);
        }

        $jobListing->update($validator->validated());
    }

    /**
     * @return void
     *
     * @throws ValidationException
     */
    public function transferListingsList(array $data)
    {
        $validator = $this->validatorTransferAction($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        foreach ($data['ids'] as $id) {

            $jobListing = JobListing::find($id);
            $credential = AmazonCredential::find($data['credential_id']);

            AmazonClient::listingsApiV2(
                $credential,
                Amazon::LISTING_PATCH_METHOD,
                [
                    'patches' => $jobListing->toAmazonPatchMethodArray($data['marketplace_id']),
                    'sku' => $jobListing->data['sku'],
                    'marketplace_ids' => [$data['marketplace_id']],
                    'issue_locale' => 'en_US',
                ]
            );
        }
    }

    /**
     * Delete the given JobListing
     *
     * @return void
     */
    public function destroy(JobListing $jobListing)
    {
        return $jobListing->delete();
    }

    /**
     * Validate and Update Field Data (JSON) Listing.
     *
     * @return \App\Domain\Job\Model\JobListing
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function updateFieldData(JobListing $jobListing, array $data)
    {
        $validator = $this->validatorUpdateFieldData($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $listing_data = $jobListing->data;
        $listing_data[$data['field_key']] = $data['field_value'];

        $attributes = [
            'data' => $listing_data,
            'needs_improvement' => false,
        ];

        if ($jobListing->status != JobListing::STATUS_FINALIZED && $this->checkOutOfRangeFieldsValues($jobListing, $listing_data)) {
            $attributes = array_merge(
                $attributes,
                [
                    'needs_improvement' => true,
                    'status' => JobListing::STATUS_DRAFT,
                ]
            );
        }

        return $jobListing->update($attributes);
    }

    /**
     * Validate and redo listing's field.
     *
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function redoFieldData(JobListing $jobListing, array $data)
    {
        $validator = $this->validatorRedoFieldData($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $field = $jobListing->outputFormat->fields->where('key', $data['field_key'])->first();

        $field_current_value = $jobListing->data[$data['field_key']];

        $content = $this->chatGPTRedoFunction(
            [
                'output_lang_name' => $jobListing->job->output_lang_name,
                'field_name' => $data['field_name'],
                'field_limit_min' => $field->listing_min_bytes,
                'field_limit_max' => $field->listing_max_bytes,
                'changeable_field_value' => is_array($field_current_value) ? $field_current_value[$data['field_array_index']] : $field_current_value,
            ],
            $jobListing->job->prompt->locale
        );

        $data['field_value'] = is_array($field_current_value)
            ? array_replace($field_current_value, [$data['field_array_index'] => $content])
            : $content;

        if ($this->updateFieldData($jobListing, $data)) {

            TeamService::checkAndWithdrawCredits(Auth::user()->team, [
                'team_id' => Auth::user()->team->id,
                'user_id' => Auth::id(),
                'credits' => 1,
                'note' => 'Redo function',
            ]);
        }
    }

    /**
     * Request to ChatGPT to redo provided field.
     *
     * @param  array  $params
     * @param  string  $locale
     * @return string
     */
    public function chatGPTRedoFunction($params, $locale)
    {

        $messages = [
            [
                'role' => 'user',
                'content' => __('app/service/redoFunction.prompt', [
                    'output_lang_name' => $params['output_lang_name'],
                    'field_name' => $params['field_name'],
                    'field_limit_min' => $params['field_limit_min'],
                    'field_limit_max' => $params['field_limit_max'],
                    'changeable_field_value' => $params['changeable_field_value'],
                ], $locale),
            ],
        ];

        $result = ChatGPT::body([
            'model' => config('revoic.openai.model'),
            'temperature' => config('revoic.openai.temperature'),
            'messages' => $messages,
        ])
            ->runFieldRegeneration();

        $decodedResult = json_decode(json_encode($result), true) ?? [];

        return $decodedResult['choices'][0]['message']['content'] ?? '';
    }

    /**
     * Check listings that need improvement
     *
     * @param  int  $output_format_id
     * @return void
     */
    public function checkNeedsImprovementListings($output_format_id)
    {
        OutputFormat::find($output_format_id)->jobListings->each(function ($listing) {
            if ($listing->status != JobListing::STATUS_FINALIZED) {
                $needs_improvement = $this->checkOutOfRangeFieldsValues($listing, $listing->data);
                $listing->update([
                    'needs_improvement' => $needs_improvement,
                    'status' => $needs_improvement ? JobListing::STATUS_DRAFT : $listing->status,
                ]);
            }
        });
    }

    /**
     * Checking listing field values that are out of range
     *
     * @param  array  $listing_data
     * @return bool
     */
    public function checkOutOfRangeFieldsValues(JobListing $jobListing, $listing_data)
    {
        $propertiesFields = $jobListing->outputFormat->activePropertiesFields;

        if ($propertiesFields) {
            foreach ($propertiesFields as $field) {
                if ($field->listing_min_bytes != 0 || $field->listing_max_bytes != 0) {
                    if (! empty($listing_data[$field->key])) {
                        $items = $field->is_array && $field->listing_each_item && is_array($listing_data[$field->key])
                            ? $listing_data[$field->key]
                            : [is_array($listing_data[$field->key]) ? implode('', $listing_data[$field->key]) : $listing_data[$field->key]];

                        foreach ($items as $item) {
                            $bytes = strlen($item);

                            if ($bytes < $field->listing_min_bytes || $bytes > $field->listing_max_bytes) {
                                return true;
                            }
                        }
                    }
                }
            }
        }

        return false;
    }
}

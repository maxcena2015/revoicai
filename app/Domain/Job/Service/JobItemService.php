<?php

namespace App\Domain\Job\Service;

use App\Domain\Integration\Facade\ChatGPT;
use App\Domain\Integration\Service\ChatGPT as ChatGPTService;
use App\Domain\Job\Facade\JobListingService;
use App\Domain\Job\Facade\JobPromptService;
use App\Domain\Job\Facade\JobService;
use App\Domain\Job\Model\JobItem;
use App\Domain\Job\Model\JobListing;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class JobItemService
{
    /**
     * Create a new Item to Job.
     *
     * @return void
     */
    public function createNotValidate(array $data)
    {
        return JobItem::create($data);
    }

    /**
     * Update Job Item.
     *
     * @param  App\Domain\Job\Model\JobItem  $job_item
     * @return void
     */
    public function updateNotValidate(JobItem $job_item, array $data)
    {
        return $job_item->update($data);
    }

    /**
     * Generate the listing for one job item.
     *
     * Safe to run again for the same item (queue retries): an item that already has a
     * listing is skipped, and the listing is created in the same transaction that marks
     * the item as successful. Credits are not touched here: they are withdrawn for the
     * whole job in JobService::run().
     *
     * @return void
     */
    public function processChatGPT(JobItem $job_item)
    {
        if ($job_item->listing()->exists()) {
            Log::info('Job item already has a listing, skipping', ['job_item_id' => $job_item->id]);

            return;
        }

        $job_item->fill([
            'started_at' => now(),
        ])->save();

        try {
            $job_prompt = $job_item->job->prompt;
            $outputFormat = $job_prompt->outputFormat;
            $predefinedFields = $outputFormat->activePredefinedFields;
            $propertiesFields = $outputFormat->activePropertiesFields;

            $messages = [
                [
                    'role' => 'system',
                    'content' => __('app/service/jobPrompt.systemContent', [], $job_prompt->locale),
                ],
                [
                    'role' => 'user',
                    'content' => JobPromptService::getContentMessageForChatGPT($job_prompt, $job_item->row, $job_item->job->output_lang_name),
                ],
            ];

            if ($job_prompt->output_fields_in_response && count($job_prompt->output_fields_in_response) > 0) {
                $propertiesFields = $propertiesFields->whereIn('id', $job_prompt->output_fields_in_response);
            }

            $result = ChatGPT::body($this->listingRequestBody($messages, $outputFormat->description, $propertiesFields))
                ->withContext(['job_item_id' => $job_item->id])
                ->runListing();

            // Tokens are spent even if the answer turns out to be unusable: store usage and the raw answer first.
            $job_item->fill(array_merge($result['usage'] ?? [], [
                'result_message' => json_decode(json_encode($result), true),
                'error_message' => null,
            ]))->save();

            $predefinedFieldsData = $predefinedFields
                ->pluck('key')
                ->mapWithKeys(function ($key) use ($job_item) {
                    return [$key => $job_item->row[$key] ?? ''];
                })
                ->toArray();

            $blacklist_items = $job_item->blacklist_data['items'] ?? [];

            $resultFieldsData = ChatGPT::parseResult($job_item, $propertiesFields, $blacklist_items);

            $fieldsData = array_merge($predefinedFieldsData, $resultFieldsData);

            $job_listing = DB::transaction(function () use ($job_item, $outputFormat, $fieldsData, $resultFieldsData) {
                $job_listing = JobListingService::createNotValidate([
                    'job_id' => $job_item->job->id,
                    'job_item_id' => $job_item->id,
                    'output_format_id' => $outputFormat->id,
                    'assigned_user_id' => $job_item->job->user_id,
                    'data' => $fieldsData,
                    'status' => empty($resultFieldsData) ? JobListing::STATUS_ERROR : JobListing::STATUS_DRAFT,
                ]);

                if (JobListingService::checkOutOfRangeFieldsValues($job_listing, $fieldsData)) {
                    Log::notice('One of the listing fields is outside the field limits', ['listingId' => $job_listing->id]);
                    $job_listing->update([
                        'needs_improvement' => true,
                        'status' => JobListing::STATUS_DRAFT,
                    ]);
                }

                $job_item->fill([
                    'finished_at' => now(),
                    'status' => JobItem::STATUS_SUCCESS,
                ])->save();

                return $job_listing;
            });

            $log_data = [
                'job_id' => $job_item->job->id,
                'job_item_id' => $job_item->id,
                'listing_id' => $job_listing->id,
                'fields' => array_keys(array_filter($resultFieldsData)),
            ];

            empty($resultFieldsData)
                ? Log::error('Saved incorrect data in listing', $log_data)
                : Log::notice('Saved data in listing', $log_data);

            JobService::syncCounts($job_item->job);

        } catch (Exception $e) {

            $job_item->fill([
                'finished_at' => now(),
                'status' => JobItem::STATUS_ERROR,
                'error_message' => $e->getMessage(),
            ])->save();

            Log::error('Job item processing failed', ['job_item_id' => $job_item->id, 'error' => $e->getMessage()]);

            JobService::syncCounts($job_item->job);

            throw $e;
        }
    }

    /**
     * Chat completion request that forces the model to answer through a function call whose
     * JSON schema is built from the output fields an admin configured for the output format.
     *
     * gpt-4 (0613) supports function calling but not response_format=json_object, so the
     * function call is what makes the answer structured.
     *
     * @param  string|null  $description
     * @param  \Illuminate\Support\Collection  $propertiesFields
     * @return array
     */
    private function listingRequestBody(array $messages, $description, $propertiesFields)
    {
        return [
            'model' => config('revoic.openai.model'),
            'temperature' => config('revoic.openai.temperature'),
            'messages' => $messages,
            'functions' => [
                [
                    'name' => ChatGPTService::LISTING_FUNCTION_NAME,
                    'description' => $description,
                    'parameters' => [
                        'type' => 'object',
                        'properties' => $propertiesFields->mapWithKeys(fn ($field) => [
                            $field->key => [
                                'type' => $field->type,
                                'description' => $field->description,
                            ],
                        ])->toArray(),
                        'required' => $propertiesFields->filter(fn ($field) => $field->required)->pluck('key')->values()->toArray(),
                    ],
                ],
            ],
            'function_call' => ['name' => ChatGPTService::LISTING_FUNCTION_NAME],
        ];
    }

    /**
     * Delete the given Job Item
     *
     * @param  \App\Domain\Job\Model\Job  $job
     * @return void
     */
    public function destroy(JobItem $job_item)
    {
        return $job_item->delete();
    }
}

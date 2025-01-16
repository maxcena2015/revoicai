<?php

namespace App\Domain\Job\Service;

use App\Domain\Job\Facade\ExcelImportService;
use App\Domain\Job\Facade\JobItemService;
use App\Domain\Job\Facade\JobPromptService;
use App\Domain\Job\Model\Job;
use App\Domain\Job\Model\JobItem;
use App\Domain\Job\Model\Prompt;
use App\Domain\Queue\Job\GetJobItemListing;
use App\Domain\Queue\Model\Batch;
use App\Domain\User\Facade\TeamService;
use App\Rules\EnoughTeamCredits;
use App\Rules\RequiredFields;
use App\Rules\RequiredPlaceholder;
use App\Rules\RequiredPredefined;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class JobService
{
    /**
     * Get a validator for an incoming request.
     *
     * @param  \App\Domain\Job\Model\Prompt  $prompt || null
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorCreateSingle(array $data, $prompt)
    {
        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'min:10', 'max:255', 'unique:jobs_revoic,name,NULL,id,team_id,'.($data['team_id'] ?? 0).',is_deleted,0'],
            'team_id' => ['required', 'integer', 'exists:teams,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'prompt_id' => ['required', 'integer', 'exists:prompts,id'],
            'is_start' => ['required', 'boolean'],
            'output_lang' => ['required', 'string', Rule::in(array_keys(Job::outputLangs()))],
            'items' => ['exclude_if:is_start,false', 'exclude_if:prompt_id,0', 'required', 'array', 'min:1', new EnoughTeamCredits($data['team_id'] ?? 0)],
            'items.*' => ['exclude_if:prompt_id,0', 'array'],
            'items.*.*' => ['exclude_if:prompt_id,0', new RequiredPlaceholder($prompt ?? null, true), new RequiredPredefined($prompt ?? null, true)],
            'blacklists_data' => ['nullable', 'array'],
            'blacklists_data.*' => ['exclude_if:blacklists_data,null', 'nullable', 'array'],
            'blacklists_data.*.key' => ['exclude_if:blacklists_data,null', 'required', 'integer', 'min:-1'],
            'blacklists_data.*.items' => ['exclude_if:blacklists_data,null', 'required', 'array'],
            'blacklists_data.*.title' => ['exclude_if:blacklists_data,null', 'nullable', 'string'],
        ],
            [
                'items.max' => __('app/service/job.notEnoughCredits'),
                'items.*.*.string' => __('app/service/job.itemsMustEntered'),
                'blacklists_data.*.items.required' => __('app/service/job.blacklistNotEmpty'),
            ]);

        return $validator->setAttributeNames(
            [
                'items.*.*' => __('app/service/job.allPlaceholders'),
            ]
        );
    }

    /**
     * Get a validator for an incoming request.
     *
     * @param  \App\Domain\Job\Model\Prompt  $prompt || null
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorCreateFromFile(array $data, $prompt)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'min:10', 'max:255', 'unique:jobs_revoic,name,NULL,id,team_id,'.($data['team_id'] ?? 0).',is_deleted,0'],
            'team_id' => ['required', 'integer', 'exists:teams,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'prompt_id' => ['required', 'integer', 'exists:prompts,id'],
            'is_start' => ['required', 'boolean'],
            'output_lang' => ['required', 'string', Rule::in(array_keys(Job::outputLangs()))],
            'file' => ['exclude_if:prompt_id,0', 'required', 'file', 'mimes:xlsx,xls'],
            'items' => ['exclude_if:prompt_id,0', 'exclude_if:file,null', 'required', 'array', 'min:1'],
            'items.0' => ['exclude_if:prompt_id,0', 'array', new RequiredFields($prompt ?? null)],
            'items.*.*' => ['exclude_if:prompt_id,0', new RequiredPlaceholder($prompt ?? null), new RequiredPredefined($prompt ?? null)],
        ],
            [
                'items.required' => __('app/service/job.tableOrplaceholdersEmpty'),
                'items.*.*.string' => __('app/service/job.itemsMustEntered'),
                'items.*.*.required' => __('app/service/job.allCellsNotEmpty'),
            ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @param  \App\Domain\Job\Model\Job  $job
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorUpdateSingle(array $data, $job)
    {
        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'min:10', 'max:255', 'unique:jobs_revoic,name,'.$job->id.',id,team_id,'.$job->team_id.',is_deleted,0'],
            'is_start' => ['required', 'boolean'],
            'output_lang' => ['required', 'string', Rule::in(array_keys(Job::outputLangs()))],
            'items' => ['exclude_if:is_start,false', 'required', 'array', 'min:1', new EnoughTeamCredits($job->team_id)],
            'items.*.*' => ['exclude_if:is_start,false', new RequiredPlaceholder($job->prompt ?? null, true), new RequiredPredefined($job->prompt ?? null, true)],
            'blacklists_data' => ['nullable', 'array'],
            'blacklists_data.*' => ['exclude_if:blacklists_data,null', 'nullable', 'array'],
            'blacklists_data.*.key' => ['exclude_if:blacklists_data,null', 'required', 'integer', 'min:-1'],
            'blacklists_data.*.items' => ['exclude_if:blacklists_data,null', 'required', 'array'],
            'blacklists_data.*.title' => ['exclude_if:blacklists_data,null', 'nullable', 'string'],
        ]);

        return $validator->setAttributeNames(
            [
                'items.*.*' => __('app/service/job.allPlaceholders'),
                'blacklists_data.*.items.required' => __('app/service/job.blacklistNotEmpty'),
            ]
        );
    }

    /**
     * Get a validator for an incoming request.
     *
     * @param  \App\Domain\Job\Model\Job  $job
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorUpdateFromFile(array $data, $job)
    {
        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'min:10', 'max:255', 'unique:jobs_revoic,name,'.$job->id.',id,team_id,'.$job->team_id.',is_deleted,0'],
            'is_start' => ['required', 'boolean'],
            'output_lang' => ['required', 'string', Rule::in(array_keys(Job::outputLangs()))],
            'items' => ['exclude_if:is_start,0', 'required', 'array', 'min:1'],
            'items.*.*' => ['exclude_if:is_start,false', new RequiredPlaceholder($job->prompt ?? null), new RequiredPredefined($job->prompt ?? null)],
        ],
            [
                'items.*.*.string' => __('app/service/job.itemsMustEntered'),
            ]);

        return $validator->setAttributeNames(
            [
                'items.*.*' => __('app/service/job.allPlaceholders'),
            ]
        );
    }

    /**
     * Validate and create a new Job
     *
     * @return \App\Domain\Job\Model\Job
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function create(array $data)
    {
        $prompt = Prompt::find($data['prompt_id'] ?? null);

        $validator = array_key_exists('file', $data)
            ? $this->validatorCreateFromFile($data, $prompt)
            : $this->validatorCreateSingle($data, $prompt);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $dataPromptFields = [
            'name' => $prompt->name,
            'placeholders' => $prompt->placeholders,
            'description' => $prompt->description,
        ];

        $validatorJobPrompt = JobPromptService::validatorPromptFields($dataPromptFields);

        if ($validatorJobPrompt->fails()) {
            throw new ValidationException($validatorJobPrompt);
        }

        $job = Job::create(array_merge($validator->validated(),
            [
                'status' => Job::STATUS_DRAFT,
                'type' => $prompt->type,
                'total_items' => count($data['items']),
                'file_name' => array_key_exists('file', $data) ? $data['file']->getClientOriginalName() : null,
            ]
        ));

        JobPromptService::createNotValidate(array_merge($dataPromptFields, [
            'job_id' => $job->id,
            'file_headings' => array_key_exists('file_headings', $data) ? $data['file_headings'] : null,
            'locale' => strtolower(app()->getLocale()),
            'output_format_id' => $prompt->output_format_id ?? null,
            'output_fields_in_response' => $prompt->outputFormat?->activePropertiesFields->whereIn('id', $prompt->output_fields_in_response)->pluck('id')->toArray() ?? null,
        ]));

        if (array_key_exists('file', $data)) {
            ExcelImportService::storeNotValidate($job->id, $data['file']);
        }

        foreach ($data['items'] as $index => $row) {
            JobItemService::createNotValidate(
                [
                    'job_id' => $job->id,
                    'row' => $row,
                    'blacklist_data' => $data['blacklists_data'][$index] ?? null,
                ]
            );
        }

        if ($data['is_start']) {
            $this->run($job);
        }

        return $job;
    }

    /**
     * @param  \App\Domain\Job\Model\Job  $job
     * @return void
     */
    public function run($job)
    {

        if (! $job->team->is_unlimited_credit_plan) {
            $job = $this->trimItems($job, $job->team->credits);
        }

        if ($job->items->count() > 0) {

            TeamService::checkAndWithdrawCredits($job->team, [
                'team_id' => $job->team_id,
                'user_id' => Auth::id(),
                'used_for_job_id' => $job->id,
                'credits' => $job->items->count(),
                'note' => 'JobItem ID\'s ('.$job->items->implode('id', ', ').')',
            ]);

            $job->forceFill([
                'status' => Job::STATUS_RUN,
                'started_at' => now(),
            ])->save();

            $jobs = $job->items->map(function ($jobItem) {
                return new GetJobItemListing($jobItem->id);
            })->toArray();

            $batch = Bus::batch($jobs)
                ->then(function (\Illuminate\Bus\Batch $batch) use ($job) {
                    $job->forceFill([
                        'status' => $batch->cancelled() ? Job::STATUS_CANCEL : Job::STATUS_FINISH,
                        'finished_at' => now(),
                    ])->save();
                })
                ->catch(function (\Illuminate\Bus\Batch $batch, \Throwable $e) use ($job) {
                    $job->forceFill([
                        'status' => Job::STATUS_CANCEL,
                        'finished_at' => now(),
                    ])->save();
                })->finally(function (\Illuminate\Bus\Batch $batch) use ($job) {

                    // Return credits for items that did not produce a listing.
                    // Runs in the queue worker: there is no authenticated user here.
                    if ($job->successful_items < $job->total_items) {

                        TeamService::checkAndWithdrawCredits($job->team, [
                            'team_id' => $job->team_id,
                            'user_id' => $job->user_id,
                            'used_for_job_id' => $job->id,
                            'credits' => -($job->total_items - $job->successful_items),
                            'note' => 'Return',
                        ]);
                    }
                })
                ->dispatch();

            // Assign additional fields to the Batch model
            Batch::find($batch->id)->forceFill([
                'job_revoic_id' => $job->id,
            ])->save();
        } else {
            Log::error('Job cancelled: Not enough credits.');

            $job->forceFill([
                'status' => Job::STATUS_CANCEL,
                'started_at' => now(),
                'finished_at' => now(),
            ])->save();
        }
    }

    /**
     * @param  \App\Domain\Job\Model\Job  $job
     * @return \App\Domain\Job\Model\Job
     */
    public function cancel($job)
    {
        if ($job->batch) {
            $job->batch->toBatch()->cancel();
        }

        $job->forceFill([
            'status' => Job::STATUS_CANCEL,
            'finished_at' => now(),
        ])->save();

        return $job;
    }

    /**
     * Validate and update a Job
     *
     * @return \App\Domain\Job\Model\Job
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(Job $job, array $data)
    {
        fail_validation_when($job->status != Job::STATUS_DRAFT, 'status', __('app/service/job.unexpectedStatus'));

        $validator = $job->file_name == null
            ? $this->validatorUpdateSingle($data, $job)
            : $this->validatorUpdateFromFile($data, $job);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $job->fill(array_merge($validator->validated()))->save();

        foreach ($job->items as $index => $item) {
            if (isset($data['items'][$index])) {
                $blacklist_data = [
                    'blacklist_data' => $data['blacklists_data'][$index] ?? null,
                ];

                //Only for Single Job
                if ($job->file_name == null) {
                    $blacklist_data['row'] = $data['items'][$index];
                }

                JobItemService::updateNotValidate($item, $blacklist_data);
            } else {
                $item->delete();
            }
        }

        $job->touch();

        if ($data['is_start']) {
            $this->run($job);
        }

        return $job;
    }

    /**
     * @param  \App\Domain\Job\Model\Job  $job
     * @return void
     */
    public function syncCounts($job)
    {
        $job->refresh();
        $job->fill([
            'successful_items' => $job->items->where('status', JobItem::STATUS_SUCCESS)->count(),
            'failed_items' => $job->items->where('status', JobItem::STATUS_ERROR)->count(),
        ])->save();
    }

    /**
     * Delete the given Job if status = DRAFT
     *
     * @return void
     */
    public function destroy(Job $job)
    {
        fail_validation_when($job->status != Job::STATUS_DRAFT, 'not_delete', __('app/service/job.notDelete'));

        return $job->delete();
    }

    /**
     * Soft delete the given Job if status = CANCEL or FINISH
     *
     * @return void
     */
    public function softDeleteNotValidate(Job $job)
    {
        fail_validation_when(! in_array($job->status, [Job::STATUS_CANCEL, Job::STATUS_FINISH]), 'not_delete', __('app/service/job.notDelete'));

        $job->fill([
            'is_deleted' => true,
        ])->save();
    }

    /**
     * @param  \App\Domain\Job\Model\Job  $job
     * @param  int  $limit
     * @return \App\Domain\Job\Model\Job
     */
    private function trimItems($job, $limit)
    {
        if ($limit < $job->items->count()) {
            $job->items->splice($limit)->map(function ($jobItem) {
                JobItemService::destroy($jobItem);
            });

            $job->refresh();

            $job->forceFill([
                'total_items' => $job->items->count(),
            ])->save();
        }

        return $job;
    }
}

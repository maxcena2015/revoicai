<?php

namespace App\Domain\Job\Service;

use App\Domain\Job\Model\OutputFormat;
use App\Domain\Job\Model\Prompt;
use App\Rules\RequiredPromptPlaceholders;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PromptService
{
    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validator(array $data)
    {
        $data['locale'] = app()->getLocale();

        return Validator::make($data, [
            'team_id' => ['required', 'integer', 'exists:teams,id'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'output_format_id' => ['required', 'integer', 'exists:output_formats,id'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', Rule::in(OutputFormat::$types)],
            'is_system' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'description_en' => ['required_if:locale,en', 'nullable', 'string'],
            'description_de' => ['required_if:locale,de', 'nullable', 'string'],
            'placeholders_en' => ['required_if:locale,en', 'array', Rule::when($data['locale'] == 'en', new RequiredPromptPlaceholders(1))],
            'placeholders_de' => ['required_if:locale,de', 'array', Rule::when($data['locale'] == 'de', new RequiredPromptPlaceholders(1))],
            'placeholders_en.*' => ['required_if:locale,en', 'nullable', 'string'],
            'placeholders_de.*' => ['required_if:locale,de', 'nullable', 'string'],
            'output_fields_in_response' => ['nullable', 'array'],
            'output_fields_in_response.*' => ['exclude_if:output_fields_in_response,null', 'required', 'integer', 'exists:output_fields,id'],
        ],
            [
                'placeholders_en.required' => __('app/service/prompt.noPlaceholdersInDescription'),
                'placeholders_de.required' => __('app/service/prompt.noPlaceholdersInDescription'),
                'placeholders_en.*.required' => __('app/service/prompt.notSaveEmptyPlaceholders'),
                'placeholders_de.*.required' => __('app/service/prompt.notSaveEmptyPlaceholders'),
            ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorUpdateIsActive(array $data)
    {
        return Validator::make($data, [
            'is_active' => ['required', 'boolean'],
        ]);
    }

    /**
     * Validate and create a new Prompt.
     *
     * @return \App\Domain\Job\Model\Prompt
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function create(array $data)
    {
        $validator = $this->validator($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return Prompt::create($validator->validated());
    }

    /**
     * Validate and Update a Prompt.
     *
     * @return \App\Domain\Job\Model\Prompt
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(Prompt $prompt, array $data)
    {
        fail_validation_when($prompt->is_system && ! Auth::user()->is_admin, 'not_update', __('app/service/prompt.noPermissionEditSystem'));

        $validator = $this->validator($data);

        if ($validator->fails()) {

            throw new ValidationException($validator);
        }

        $prompt->update($validator->validated());

        return $prompt;
    }

    /**
     * Delete the given Prompt
     *
     * @return void
     */
    public function destroy(Prompt $prompt)
    {
        fail_validation_when($prompt->is_system && ! Auth::user()->is_admin, 'not_delete', __('app/service/prompt.noPermissionDeleteSystem'));

        $prompt->delete();
    }

    /**
     * @param  array  $data
     * @return \App\Domain\Job\Model\Prompt
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function updateIsActive(Prompt $prompt, $data)
    {
        $validator = $this->validatorUpdateIsActive($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $prompt->forceFill($validator->validated())->save();

        return $prompt;
    }

    /**
     * Get value by current locale
     *
     * @param  string  $column
     * @return string||array||null
     */
    public static function getValueByCurrentLocale(Prompt $prompt, $column)
    {
        $column_name = $column.'_'.strtolower(app()->getLocale());

        return $prompt->$column_name ?? null;
    }
}

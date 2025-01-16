<?php

namespace App\Domain\Job\Service;

use App\Domain\Job\Model\Job;
use App\Domain\Job\Model\OutputFormat;
use App\Domain\Job\Model\PromptDefaultText;
use App\Rules\UniqueDefaultText;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PromptDefaultTextService
{
    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string'],
            'type' => ['required', 'string', Rule::in(OutputFormat::$types), new UniqueDefaultText($data)],
            'lang' => ['required', 'string', Rule::in(array_keys(Job::outputLangs())), new UniqueDefaultText($data)],
            'text' => ['required', 'string'],
        ]);
    }

    /**
     * Validate and create a new Prompt Default Text.
     *
     * @return \App\Domain\Job\Model\PromptDefaultText
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function create(array $data)
    {
        $validator = $this->validator($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return PromptDefaultText::create($validator->validated());
    }

    /**
     * Validate and Update a Prompt Default Text.
     *
     * @return \App\Domain\Job\Model\PromptDefaultText
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function update(PromptDefaultText $prompt_default_text, array $data)
    {
        $validator = $this->validator($data);

        if ($validator->fails()) {

            throw new ValidationException($validator);
        }

        $prompt_default_text->update($validator->validated());

        return $prompt_default_text;
    }

    /**
     * Delete the given Prompt Default Text
     *
     * @return void
     */
    public function destroy(PromptDefaultText $prompt_default_text)
    {
        $prompt_default_text->delete();
    }
}

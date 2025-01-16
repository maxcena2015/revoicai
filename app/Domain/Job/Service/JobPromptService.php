<?php

namespace App\Domain\Job\Service;

use App\Domain\Job\Model\JobPrompt;
use Illuminate\Support\Facades\Validator;

class JobPromptService
{
    /**
     * Get a validator for prompt fields.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorPromptFields(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string'],
            'placeholders' => ['required'],
            'description' => ['required', 'string'],
        ], [
            'placeholders.required' => __('app/service/jobPrompt.placeholdersAreRequired'),
            'description.required' => __('app/service/jobPrompt.descriptionIsRequired'),
        ]);
    }

    /**
     * Create a new JobPrompt.
     *
     * @return \App\Domain\Prompt\Model\JobPrompt
     */
    public function createNotValidate(array $data)
    {
        return JobPrompt::create($data);
    }

    /**
     * @param  array  $row
     * @param  string  $output_lang
     * @param  string|null  $locale
     * @return string
     */
    public function getContentMessageForChatGPT(JobPrompt $jobPrompt, $row, $output_lang)
    {
        $desc_replace = array_map(function ($item) use ($row) {
            return $row[$item] ?? '';
        }, array_flip($jobPrompt->placeholders));

        $content_message = preg_replace_callback('/{([^:}]*):?([^}]*)}/', function ($m) use ($desc_replace) {
            return $desc_replace[$m[1]];
        }, $jobPrompt->description);

        $content_message = preg_replace_callback('/~language~/', function ($matches) use ($output_lang) {
            return $output_lang;
        }, $content_message);

        return $content_message;
    }
}

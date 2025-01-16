<?php

namespace App\Rules;

use App\Domain\Job\Model\Prompt;
use Illuminate\Contracts\Validation\Rule;

class RequiredFields implements Rule
{
    protected $fields_keys;

    /**
     * Create a new rule instance.
     *
     * @param  \App\Domain\Job\Model\Prompt  $prompt || null
     */
    public function __construct($prompt)
    {
        $required_predefineds_keys = $prompt?->outputFormat?->activeRequiredPredefinedFields->pluck('key')->toArray() ?? [];
        $required_placeholders_keys = $prompt ? collect($prompt?->placeholders)->keys()->filter(fn ($placeholder) => str_contains($placeholder, Prompt::SYMBOL_REQUIRED))->toArray() : [];

        $this->fields_keys = array_merge($required_predefineds_keys, $required_placeholders_keys);
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        return count(
            array_diff(
                $this->fields_keys,
                array_keys($value))
        ) == 0;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return __('rules.notAllRequiredFields');
    }
}

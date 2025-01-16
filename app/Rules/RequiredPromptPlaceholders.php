<?php

namespace App\Rules;

use App\Domain\Job\Model\Prompt;
use Illuminate\Contracts\Validation\Rule;

class RequiredPromptPlaceholders implements Rule
{
    protected $required_placeholders_count;

    /**
     * Create a new rule instance.
     *
     * @param  int  $required_placeholders_count
     */
    public function __construct($required_placeholders_count)
    {
        $this->required_placeholders_count = $required_placeholders_count;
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
        return count(array_filter(array_keys($value), function ($var) {
            return str_contains($var, Prompt::SYMBOL_REQUIRED);
        })) >= $this->required_placeholders_count;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return __('rules.leastOnePlaceholderMustBeRequired');
    }
}

<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class RequiredPredefined implements Rule
{
    protected $fields_key;

    protected $is_single;

    /**
     * Create a new rule instance.
     *
     * @param  \App\Domain\Job\Model\Prompt  $prompt || null
     * @param  bool  $is_single
     */
    public function __construct($prompt, $is_single = false)
    {
        $this->fields_key = $prompt?->outputFormat?->activeRequiredPredefinedFields->pluck('key')->toArray() ?? [];
        $this->is_single = $is_single;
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
        $attr = array_reverse(explode('.', $attribute))[0];

        if (in_array($attr, $this->fields_key)) {
            return ! empty($value);
        }

        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return $this->is_single ? __('rules.fieldRequired') : __('rules.isEmptyCellRequiredField');
    }
}

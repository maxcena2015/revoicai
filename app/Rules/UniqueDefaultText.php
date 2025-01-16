<?php

namespace App\Rules;

use App\Domain\Job\Model\PromptDefaultText;
use Illuminate\Contracts\Validation\Rule;

class UniqueDefaultText implements Rule
{
    protected $data;

    /**
     * Create a new rule instance.
     *
     * @param  array  $data
     */
    public function __construct($data)
    {
        $this->data = $data;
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
        return PromptDefaultText::where('type', $this->data['type'] ?? null)
            ->where('lang', $this->data['lang'] ?? null)
            ->where('id', '!=', $this->data['id'] ?? null)
            ->get()
            ->isEmpty();
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return __('rules.uniqueDefaultText');
    }
}

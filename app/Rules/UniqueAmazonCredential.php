<?php

namespace App\Rules;

use App\Domain\Integration\Model\AmazonCredential;
use Illuminate\Contracts\Validation\Rule;

class UniqueAmazonCredential implements Rule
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
        return AmazonCredential::where('region', $this->data['region'] ?? null)
            ->where('auth_type', $this->data['auth_type'] ?? null)
            ->where('team_id', $this->data['team_id'] ?? null)->get()->isEmpty();
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return __('rules.uniqueAmazonCredential');
    }
}

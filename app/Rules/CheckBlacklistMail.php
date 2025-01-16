<?php

namespace App\Rules;

use App\Domain\BlacklistEmail\Facade\BlacklistEmailService;
use Illuminate\Contracts\Validation\Rule;

class CheckBlacklistMail implements Rule
{
    protected $blacklist;

    /**
     * Create a new rule instance.
     */
    public function __construct()
    {
        $this->blacklist = BlacklistEmailService::getBlacklistEmails();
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
        return ! in_array(strtolower($value), $this->blacklist);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return __('rules.checkBlacklistMail');
    }
}

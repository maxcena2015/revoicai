<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\File;

class CheckTrashMail implements Rule
{
    protected $disposable_domains;

    /**
     * Create a new rule instance.
     *
     * @param  array  $data
     */
    public function __construct()
    {
        $this->disposable_domains = $this->getDisposableDomainsList();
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
        $domain = substr($value, strpos($value, '@') + 1);

        return empty($domain) || ! in_array(strtolower($domain), $this->disposable_domains);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return __('rules.checkTrashMail');
    }

    /**
     * Get disposable domains list
     *
     * @return array
     */
    private function getDisposableDomainsList()
    {
        $path = resource_path().'/json/domains-blacklist.json';

        return File::exists($path)
            ? json_decode(file_get_contents($path), true) ?? []
            : [];
    }
}

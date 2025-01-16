<?php

namespace App\Rules;

use App\Domain\FreeListing\Model\FreeListing;
use Illuminate\Contracts\Validation\Rule;

class FreeListingPerDayLimit implements Rule
{
    protected $limit;

    protected $attribute;

    /**
     * Create a new rule instance.
     */
    public function __construct()
    {
        $this->limit = FreeListing::PER_DAY_CREATE_LIMIT;
        $this->attribute = '';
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
        $this->attribute = $attribute;

        return FreeListing::whereDate('date', now()->toDateString())->where($attribute, $value)->count() < $this->limit;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return __('rules.freeListingPerDayLimit', ['count' => $this->limit, 'attribute' => str_replace(['_', 'ip'], [' ', 'IP'], $this->attribute)]);
    }
}

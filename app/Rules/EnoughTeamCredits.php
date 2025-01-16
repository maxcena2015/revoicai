<?php

namespace App\Rules;

use App\Domain\User\Model\Team;
use Illuminate\Contracts\Validation\Rule;

class EnoughTeamCredits implements Rule
{
    protected $teamId;

    protected $maxCredits;

    /**
     * Create a new rule instance.
     */
    public function __construct($teamId)
    {
        $this->teamId = $teamId;
        $this->maxCredits = Team::findOrFail($teamId)->credits;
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
        $team = Team::find($this->teamId);
        if ($team && ! $team->is_unlimited_credit_plan) {
            // The rule is used on the job's "items" array: one credit per item.
            $required = is_array($value) ? count($value) : (int) $value;

            return $required <= $this->maxCredits;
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
        return 'You don`t have enough credits for this amount of :attribute.';
    }
}

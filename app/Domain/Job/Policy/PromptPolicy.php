<?php

namespace App\Domain\Job\Policy;

use App\Domain\Job\Model\Prompt;
use App\Domain\User\Model\User;

class PromptPolicy
{
    /**
     * @param \App\Domain\User\Model\User
     * @param \App\Domain\Job\Model\Prompt
     * @return bool
     */
    public function view(User $user, Prompt $prompt)
    {
        return $prompt->is_active && ($prompt->is_system || $user->current_team_id == $prompt->team_id);
    }

    /**
     * @param \App\Domain\User\Model\User
     * @param \App\Domain\Job\Model\Prompt
     * @return bool
     */
    public function write(User $user, Prompt $prompt)
    {
        return ! $prompt->is_system && $user->current_team_id == $prompt->team_id;
    }

    /**
     * @param \App\Domain\User\Model\User
     * @param \App\Domain\Job\Model\Prompt
     * @return bool
     */
    public function delete(User $user, Prompt $prompt)
    {
        return ! $prompt->is_system && $user->current_team_id == $prompt->team_id;
    }
}

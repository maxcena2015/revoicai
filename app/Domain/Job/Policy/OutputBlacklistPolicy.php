<?php

namespace App\Domain\Job\Policy;

use App\Domain\Job\Model\OutputBlacklist;
use App\Domain\User\Model\User;

class OutputBlacklistPolicy
{
    /**
     * @param \App\Domain\User\Model\User
     * @param \App\Domain\Job\Model\OutputBlacklist
     * @return bool
     */
    public function access(User $user, OutputBlacklist $blacklist)
    {
        return $user->current_team_id == $blacklist->team_id;
    }
}

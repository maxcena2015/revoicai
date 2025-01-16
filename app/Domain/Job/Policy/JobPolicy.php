<?php

namespace App\Domain\Job\Policy;

use App\Domain\Job\Model\Job;
use App\Domain\User\Model\User;

class JobPolicy
{
    /**
     * @param \App\Domain\User\Model\User
     * @param \App\Domain\Job\Model\Job
     * @return bool
     */
    public function access(User $user, Job $job)
    {
        return ! $job->is_deleted && $user->current_team_id == $job->team_id;
    }
}

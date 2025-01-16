<?php

namespace App\Domain\Job\Policy;

use App\Domain\Job\Model\JobListing;
use App\Domain\User\Model\User;

class JobListingPolicy
{
    /**
     * @param \App\Domain\User\Model\User
     * @param \App\Domain\Job\Model\JobListing
     * @return bool
     */
    public function access(User $user, JobListing $jobListing)
    {
        return $user->current_team_id == $jobListing->job->team_id;
    }
}

<?php

namespace App\Domain\Job\Policy;

use App\Domain\Job\Model\OutputFieldExtend;
use App\Domain\User\Model\User;

class OutputFieldExtendPolicy
{
    /**
     * @param \App\Domain\User\Model\User
     * @param \App\Domain\Job\Model\OutputFieldExtend
     * @return bool
     */
    public function write(User $user, OutputFieldExtend $output_field_extend)
    {
        return $user->current_team_id == $output_field_extend->team_id;
    }
}

<?php

namespace App\Domain\User\Facade;

use Illuminate\Support\Facades\Facade;

class MembershipService extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'membership-service';
    }
}

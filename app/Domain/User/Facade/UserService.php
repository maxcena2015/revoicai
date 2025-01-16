<?php

namespace App\Domain\User\Facade;

use Illuminate\Support\Facades\Facade;

class UserService extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'user-service';
    }
}

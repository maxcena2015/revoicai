<?php

namespace App\Domain\BlacklistEmail\Facade;

use Illuminate\Support\Facades\Facade;

class BlacklistEmailRepository extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'blacklist-email-repository';
    }
}

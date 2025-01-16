<?php

namespace App\Domain\Job\Facade;

use Illuminate\Support\Facades\Facade;

class OutputBlacklistRepository extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'output-blacklist-repository';
    }
}

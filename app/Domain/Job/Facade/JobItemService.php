<?php

namespace App\Domain\Job\Facade;

use Illuminate\Support\Facades\Facade;

class JobItemService extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'job-item-service';
    }
}

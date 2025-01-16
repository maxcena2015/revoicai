<?php

namespace App\Domain\Job\Facade;

use Illuminate\Support\Facades\Facade;

class OutputFieldService extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'output-field-service';
    }
}

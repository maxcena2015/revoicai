<?php

namespace App\Domain\Setting\Facade;

use Illuminate\Support\Facades\Facade;

class RevoicSettingService extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'revoic-setting-service';
    }
}

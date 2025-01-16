<?php

namespace App\Domain\Setting\Facade;

use Illuminate\Support\Facades\Facade;

class RevoicSettingRepository extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'revoic-setting-repository';
    }
}

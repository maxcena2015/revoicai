<?php

namespace App\Domain\FreeListing\Facade;

use Illuminate\Support\Facades\Facade;

class FreeListingService extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'free-listing-service';
    }
}

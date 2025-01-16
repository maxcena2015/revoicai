<?php

namespace App\Domain\KnowHow\Facade;

use Illuminate\Support\Facades\Facade;

class RevoicPostCategoryService extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'revoic-post-category-service';
    }
}

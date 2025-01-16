<?php

namespace App\Domain\Integration\Facade;

use Illuminate\Support\Facades\Facade;

class AmazonCredentialService extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'amazon-credential-service';
    }
}

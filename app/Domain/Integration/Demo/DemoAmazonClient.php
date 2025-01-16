<?php

namespace App\Domain\Integration\Demo;

use App\Domain\Integration\Exception\AmazonException;

/**
 * Stands in for AmazonClient in demo mode: every SP-API call fails with a readable
 * message (shown to the user as a form error) instead of reaching Amazon.
 */
class DemoAmazonClient
{
    public function __call(string $method, array $arguments)
    {
        throw new AmazonException('Amazon SP-API is disabled in demo mode (REVOIC_AI_FAKE=true).');
    }
}

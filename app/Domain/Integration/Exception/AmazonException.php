<?php

namespace App\Domain\Integration\Exception;

class AmazonException extends IntegrationException
{
    /**
     * @param  string  $message
     * @param  array  $context
     */
    public function __construct($message = '', $context = [])
    {
        parent::__construct(
            'Amazon',
            $context,
            $message
        );
    }
}

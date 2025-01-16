<?php

namespace Tests\Unit;

use App\Domain\Integration\Client\AmazonClient;
use PHPUnit\Framework\TestCase;

class AmazonClientRedactTest extends TestCase
{
    public function test_tokens_and_secrets_are_hidden(): void
    {
        $redacted = AmazonClient::redact([
            'grant_type' => 'refresh_token',
            'refresh_token' => 'Atzr|secret',
            'client_id' => 'amzn1.application-oa2-client.x',
            'client_secret' => 'secret',
            'nested' => ['access_token' => 'Atza|secret', 'expires_in' => 3600],
        ]);

        $this->assertSame([
            'grant_type' => 'refresh_token',
            'refresh_token' => '[redacted]',
            'client_id' => 'amzn1.application-oa2-client.x',
            'client_secret' => '[redacted]',
            'nested' => ['access_token' => '[redacted]', 'expires_in' => 3600],
        ], $redacted);
    }
}

<?php

namespace Tests\Feature;

use App\Domain\Integration\Service\ChatGPT;
use Illuminate\Foundation\Testing\RefreshDatabase;
use OpenAI\Laravel\Facades\OpenAI;
use Tests\Support\ListingFixtures;
use Tests\TestCase;

class AdminChatGPTPlaygroundTest extends TestCase
{
    use ListingFixtures;
    use RefreshDatabase;

    public function test_admin_sees_the_raw_and_the_parsed_answer(): void
    {
        $admin = $this->createUserWithCredits(1);
        $admin->forceFill(['is_admin' => true])->save();
        $format = $this->createOutputFormat($admin->team);

        OpenAI::fake([$this->listingResponse(['title' => 'Wool socks', 'keywords' => 'socks, nike, wool'])]);

        $response = $this->actingAs($admin)->getJson(route('admin.chat-gpt.run', [
            'request' => [
                'model' => 'gpt-4',
                'temperature' => 0.8,
                'messages' => [['role' => 'user', 'content' => 'Product: Wool socks']],
                'functions' => [['name' => ChatGPT::LISTING_FUNCTION_NAME, 'description' => 'Listing', 'parameters' => ['type' => 'object', 'properties' => ['title' => ['type' => 'string']]]]],
                'function_call' => ['name' => ChatGPT::LISTING_FUNCTION_NAME],
            ],
            'output_format_id' => $format->id,
            'blacklist_items' => ['nike'],
        ]));

        $response->assertOk()
            ->assertJsonPath('formattedResult.title', 'Wool socks')
            ->assertJsonPath('formattedResult.keywords', 'socks wool');
    }

    public function test_request_body_is_required(): void
    {
        $admin = $this->createUserWithCredits(1);
        $admin->forceFill(['is_admin' => true])->save();

        $this->actingAs($admin)->getJson(route('admin.chat-gpt.run'))->assertJsonValidationErrors('request');
    }
}

<?php

namespace Tests\Feature;

use App\Domain\Integration\Exception\AmazonException;
use App\Domain\Integration\Facade\AmazonClient;
use App\Domain\Job\Model\Job;
use App\Domain\Job\Model\JobListing;
use App\Domain\User\Model\User;
use App\Providers\DomainServiceProvider;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use OpenAI\Laravel\Facades\OpenAI;
use Tests\TestCase;

/**
 * REVOIC_AI_FAKE=true: the app works without OpenAI/Amazon credentials.
 */
class DemoModeTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_generates_listings_through_the_normal_pipeline(): void
    {
        $this->seed(DemoSeeder::class);

        $user = User::where('email', 'demo@example.com')->first();
        $job = Job::first();

        $this->assertSame(Job::STATUS_FINISH, $job->status);
        $this->assertSame(3, $job->successful_items);
        $this->assertEquals(97, $user->team->fresh()->total_credits);

        $listings = JobListing::all();
        $this->assertCount(3, $listings);

        foreach ($listings as $listing) {
            $this->assertSame(JobListing::STATUS_DRAFT, $listing->status);
            $this->assertNotEmpty($listing->data['title']);
            $this->assertCount(5, $listing->data['bullet_points']);
            $this->assertGreaterThan(0, $listing->jobItem->total_tokens);
        }
    }

    public function test_demo_mode_answers_without_an_api_key(): void
    {
        config(['openai.api_key' => null]);
        (new DomainServiceProvider($this->app))->useDemoIntegrations();

        $response = OpenAI::chat()->create([
            'model' => 'gpt-4',
            'messages' => [['role' => 'user', 'content' => "Product: Linen Shirt\nFeatures: light, breathable"]],
            'functions' => [['name' => 'save_listing_fields', 'parameters' => ['type' => 'object', 'properties' => ['title' => ['type' => 'string']]]]],
            'function_call' => ['name' => 'save_listing_fields'],
        ]);

        $this->assertSame(['title' => 'Linen Shirt – Light, Breathable'], json_decode($response->choices[0]->message->functionCall->arguments, true));
    }

    public function test_amazon_sp_api_is_disabled_in_demo_mode(): void
    {
        (new DomainServiceProvider($this->app))->useDemoIntegrations();

        $this->expectException(AmazonException::class);

        AmazonClient::getAccessToken('refresh-token');
    }
}

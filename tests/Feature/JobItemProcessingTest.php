<?php

namespace Tests\Feature;

use App\Domain\Integration\Service\ChatGPT;
use App\Domain\Job\Facade\JobService;
use App\Domain\Job\Model\Job;
use App\Domain\Job\Model\JobItem;
use App\Domain\Job\Model\JobListing;
use App\Domain\Queue\Job\GetJobItemListing;
use App\Domain\User\Model\TeamCredit;
use Illuminate\Contracts\Queue\Job as QueueJob;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use OpenAI\Exceptions\ErrorException;
use OpenAI\Laravel\Facades\OpenAI;
use OpenAI\Resources\Chat;
use Tests\Support\ListingFixtures;
use Tests\TestCase;

/**
 * One job item end to end: OpenAI request → stored usage → formatted listing,
 * plus what happens on errors and when the queue job runs again.
 */
class JobItemProcessingTest extends TestCase
{
    use ListingFixtures;
    use RefreshDatabase;

    private function answer(): array
    {
        return [
            'title' => 'Organic Cotton T-Shirt, Soft and Breathable',
            'bullet_points' => ['<b>Soft</b> organic cotton', 'Breathable fabric', 'Machine washable'],
            'keywords' => 'organic t-shirt, cotton shirt, summer shirt',
        ];
    }

    private function jobWithItems(int $items = 1, int $credits = 10): Job
    {
        $user = $this->createUserWithCredits($credits);
        $this->actingAs($user);

        $rows = array_map(fn ($i) => $this->sampleRow('SKU-'.$i), range(1, $items));

        return $this->createJob($user, $this->createOutputFormat($user->team), $rows);
    }

    public function test_item_is_processed_into_a_listing(): void
    {
        OpenAI::fake([$this->listingResponse($this->answer(), promptTokens: 512, completionTokens: 230)]);

        $job = $this->jobWithItems();
        $item = $job->items->first();

        (new GetJobItemListing($item->id))->handle();

        $item->refresh();
        $this->assertSame(JobItem::STATUS_SUCCESS, $item->status);
        $this->assertNotNull($item->finished_at);
        $this->assertSame(512, $item->prompt_tokens);
        $this->assertSame(230, $item->completion_tokens);
        $this->assertSame(742, $item->total_tokens);
        $this->assertNull($item->error_message);

        $listing = $item->listing;
        $this->assertSame(JobListing::STATUS_DRAFT, $listing->status);
        $this->assertSame([
            'sku' => 'SKU-1',
            'title' => 'Organic Cotton T-Shirt, Soft and Breathable',
            'bullet_points' => ['Soft organic cotton', 'Breathable fabric', 'Machine washable'],
            'keywords' => 'organic t-shirt cotton shirt summer shirt',
        ], $listing->data);

        $this->assertSame(1, $job->fresh()->successful_items);
    }

    public function test_request_forces_the_listing_function_built_from_output_fields(): void
    {
        config(['revoic.openai.model' => 'gpt-4-test', 'revoic.openai.temperature' => 0.5]);
        OpenAI::fake([$this->listingResponse($this->answer())]);

        $job = $this->jobWithItems();

        (new GetJobItemListing($job->items->first()->id))->handle();

        OpenAI::assertSent(Chat::class, function (string $method, array $parameters) {
            $function = $parameters['functions'][0];

            return $method === 'create'
                && $parameters['model'] === 'gpt-4-test'
                && $parameters['temperature'] === 0.5
                && $parameters['function_call'] === ['name' => ChatGPT::LISTING_FUNCTION_NAME]
                && $function['name'] === ChatGPT::LISTING_FUNCTION_NAME
                && array_keys($function['parameters']['properties']) === ['title', 'bullet_points', 'keywords']
                && $function['parameters']['required'] === ['title']
                && ! array_key_exists('response_format', $parameters)
                && $parameters['messages'][1]['content'] === 'Write an Amazon listing in English for Organic cotton T-shirt with these features: soft, breathable, machine washable.';
        });
    }

    public function test_running_the_same_item_again_changes_nothing(): void
    {
        // Only one fake answer: a second OpenAI call would fail the test.
        OpenAI::fake([$this->listingResponse($this->answer())]);

        $job = $this->jobWithItems();
        $item = $job->items->first();
        $creditsBefore = TeamCredit::sum('credits');

        (new GetJobItemListing($item->id))->handle();
        (new GetJobItemListing($item->id))->handle();

        $this->assertSame(1, JobListing::where('job_item_id', $item->id)->count());
        $this->assertSame(JobItem::STATUS_SUCCESS, $item->fresh()->status);
        $this->assertEquals($creditsBefore, TeamCredit::sum('credits'));
        OpenAI::assertSent(Chat::class, 1);
    }

    public function test_unusable_answer_creates_a_listing_with_error_status(): void
    {
        OpenAI::fake([$this->chatResponse(['role' => 'assistant', 'content' => 'Sorry, I cannot help with that.'])]);

        $job = $this->jobWithItems();

        (new GetJobItemListing($job->items->first()->id))->handle();

        $listing = JobListing::first();
        $this->assertSame(JobListing::STATUS_ERROR, $listing->status);
        $this->assertSame(['sku' => 'SKU-1'], $listing->data);
    }

    public function test_rate_limit_is_retried_with_backoff(): void
    {
        OpenAI::fake([new ErrorException(['message' => 'Rate limit reached', 'type' => 'requests', 'code' => 'rate_limit_exceeded'])]);

        $job = $this->jobWithItems();
        $item = $job->items->first();

        $queueJob = Mockery::mock(QueueJob::class);
        $queueJob->shouldReceive('attempts')->andReturn(1);
        $queueJob->shouldReceive('release')->once()->with(20);
        $queueJob->shouldNotReceive('fail');

        $handler = new GetJobItemListing($item->id);
        $handler->setJob($queueJob);
        $handler->handle();

        $this->assertSame(JobItem::STATUS_ERROR, $item->fresh()->status);
        $this->assertSame(0, JobListing::count());
    }

    public function test_other_errors_fail_without_retrying(): void
    {
        $error = new ErrorException(['message' => 'You exceeded your current quota', 'type' => 'insufficient_quota', 'code' => 'insufficient_quota']);
        OpenAI::fake([$error]);

        $job = $this->jobWithItems();
        $item = $job->items->first();

        $queueJob = Mockery::mock(QueueJob::class);
        $queueJob->shouldReceive('attempts')->andReturn(1);
        $queueJob->shouldNotReceive('release');
        $queueJob->shouldReceive('fail')->once()->with($error);

        $handler = new GetJobItemListing($item->id);
        $handler->setJob($queueJob);
        $handler->handle();

        $item->refresh();
        $this->assertSame(JobItem::STATUS_ERROR, $item->status);
        $this->assertSame('You exceeded your current quota', $item->error_message);
    }

    public function test_deleted_item_is_skipped(): void
    {
        OpenAI::fake([]);

        (new GetJobItemListing(999))->handle();

        OpenAI::assertNothingSent();
    }

    public function test_job_run_withdraws_credits_once_and_returns_them_for_failed_items(): void
    {
        OpenAI::fake([
            $this->listingResponse($this->answer()),
            new ErrorException(['message' => 'Invalid request', 'type' => 'invalid_request_error', 'code' => null]),
        ]);

        $job = $this->jobWithItems(items: 3, credits: 10);

        JobService::run($job);

        $job->refresh();
        $this->assertSame(1, $job->successful_items);
        $this->assertSame(Job::STATUS_CANCEL, $job->status);

        // 3 withdrawn up front, 2 returned (item 2 failed, item 3 was skipped after the batch was cancelled).
        $this->assertSame(-3, TeamCredit::where('used_for_job_id', $job->id)->where('note', '!=', 'Return')->value('credits'));
        $this->assertSame(2, TeamCredit::where('used_for_job_id', $job->id)->where('note', 'Return')->value('credits'));
        $this->assertSame($job->user_id, TeamCredit::where('note', 'Return')->value('user_id'));
        $this->assertEquals(9, $job->team->fresh()->total_credits);
    }

    public function test_job_with_more_items_than_credits_is_trimmed(): void
    {
        OpenAI::fake([$this->listingResponse($this->answer()), $this->listingResponse($this->answer())]);

        $job = $this->jobWithItems(items: 3, credits: 2);

        JobService::run($job);

        $job->refresh();
        $this->assertSame(2, $job->total_items);
        $this->assertSame(2, $job->successful_items);
        $this->assertSame(Job::STATUS_FINISH, $job->status);
        $this->assertEquals(0, $job->team->fresh()->total_credits);
    }
}

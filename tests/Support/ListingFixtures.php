<?php

namespace Tests\Support;

use App\Domain\Integration\Service\ChatGPT;
use App\Domain\Job\Model\Job;
use App\Domain\Job\Model\JobItem;
use App\Domain\Job\Model\JobPrompt;
use App\Domain\Job\Model\OutputField;
use App\Domain\Job\Model\OutputFormat;
use App\Domain\User\Facade\TeamService;
use App\Domain\User\Model\Team;
use App\Domain\User\Model\TeamCredit;
use App\Domain\User\Model\User;
use OpenAI\Responses\Chat\CreateResponse;

/**
 * Builds the minimum data a listing job needs: a team with credits, an output format
 * with fields, a job with its prompt copy and items, and fake OpenAI answers.
 */
trait ListingFixtures
{
    protected function createUserWithCredits(int $credits, bool $unlimited = false): User
    {
        $user = User::factory()->withPersonalTeam()->create();
        $team = $user->team;

        if ($unlimited) {
            $team->forceFill(['is_unlimited_credit_plan' => true])->save();
        }

        if ($credits) {
            TeamCredit::create(['team_id' => $team->id, 'user_id' => $user->id, 'credits' => $credits, 'note' => 'Test']);
            TeamService::syncCredits($team->id);
        }

        return $user->fresh();
    }

    protected function createOutputFormat(Team $team): OutputFormat
    {
        $format = OutputFormat::create([
            'name' => 'Amazon listing',
            'team_id' => $team->id,
            'job_type' => OutputFormat::TYPE_AMAZON,
            'description' => 'Fields of an Amazon product listing',
            'status' => true,
        ]);

        $fields = [
            ['key' => 'sku', 'name' => 'SKU', 'predefined_job' => true],
            ['key' => 'title', 'name' => 'Title', 'for_chat_gpt' => true, 'required' => true, 'type' => 'string', 'description' => 'Product title', 'max_bytes' => 200],
            ['key' => 'bullet_points', 'name' => 'Bullet points', 'for_chat_gpt' => true, 'type' => 'string', 'description' => 'Five bullet points', 'is_array' => true, 'no_html' => true],
            ['key' => 'keywords', 'name' => 'Keywords', 'for_chat_gpt' => true, 'type' => 'string', 'description' => 'Search terms', 'no_commas' => true, 'apply_blacklist' => true],
        ];

        foreach ($fields as $order => $field) {
            OutputField::create(array_merge(['output_format_id' => $format->id, 'is_active' => true, 'order' => $order], $field));
        }

        return $format;
    }

    /**
     * @param  array<int, array>  $rows  one row per job item (placeholder values from the Excel file / form)
     */
    protected function createJob(User $user, OutputFormat $format, array $rows, array $blacklist = []): Job
    {
        $job = Job::create([
            'name' => 'Test job',
            'team_id' => $user->team->id,
            'user_id' => $user->id,
            'type' => $format->job_type,
            'output_lang' => 'en',
            'total_items' => count($rows),
        ]);

        JobPrompt::create([
            'job_id' => $job->id,
            'name' => 'Listing prompt',
            // Same shape the prompt editor saves: row key => placeholder text used in the description.
            'placeholders' => ['product_name' => 'Product name', 'features' => 'Features'],
            'description' => 'Write an Amazon listing in ~language~ for {Product name} with these features: {Features}.',
            'output_format_id' => $format->id,
            'locale' => 'en',
        ]);

        foreach ($rows as $row) {
            JobItem::create([
                'job_id' => $job->id,
                'row' => $row,
                'blacklist_data' => $blacklist ? ['items' => $blacklist] : null,
            ]);
        }

        return $job->fresh();
    }

    protected function listingResponse(array $arguments, int $promptTokens = 420, int $completionTokens = 180): CreateResponse
    {
        return $this->chatResponse(
            ['role' => 'assistant', 'content' => null, 'function_call' => ['name' => ChatGPT::LISTING_FUNCTION_NAME, 'arguments' => json_encode($arguments)]],
            'stop',
            $promptTokens,
            $completionTokens
        );
    }

    protected function chatResponse(array $message, ?string $finishReason = 'stop', int $promptTokens = 420, int $completionTokens = 180): CreateResponse
    {
        return CreateResponse::from([
            'id' => 'chatcmpl-test',
            'object' => 'chat.completion',
            'created' => 1_700_000_000,
            'model' => 'gpt-4-0613',
            'choices' => [
                ['index' => 0, 'message' => $message + ['function_call' => null], 'finish_reason' => $finishReason],
            ],
            'usage' => [
                'prompt_tokens' => $promptTokens,
                'completion_tokens' => $completionTokens,
                'total_tokens' => $promptTokens + $completionTokens,
            ],
        ]);
    }

    protected function sampleRow(string $sku = 'SKU-1'): array
    {
        return ['sku' => $sku, 'product_name' => 'Organic cotton T-shirt', 'features' => 'soft, breathable, machine washable'];
    }
}

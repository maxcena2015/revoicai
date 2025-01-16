<?php

namespace Tests\Feature;

use App\Domain\Integration\Facade\ChatGPT;
use App\Domain\Job\Model\OutputFieldExtend;
use App\Domain\Job\Model\OutputFormat;
use App\Domain\User\Model\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\ListingFixtures;
use Tests\TestCase;

/**
 * How the model's answer is turned into listing fields: ChatGPT::getResultData() finds
 * the JSON in the response, ChatGPT::parseResult() maps it onto the output fields.
 */
class ChatGPTResultParsingTest extends TestCase
{
    use ListingFixtures;
    use RefreshDatabase;

    private User $user;

    private OutputFormat $format;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = $this->createUserWithCredits(10);
        $this->format = $this->createOutputFormat($this->user->team);
    }

    /**
     * The shape job_items.result_message is stored in: a JSON-encoded CreateResponse (camelCase).
     */
    private function storedResult(?string $content, ?string $finishReason = 'stop', ?array $functionCall = null): array
    {
        return [
            'choices' => [[
                'index' => 0,
                'message' => ['role' => 'assistant', 'content' => $content, 'functionCall' => $functionCall],
                'finishReason' => $finishReason,
            ]],
        ];
    }

    private function parse($result, ?array $blacklist = null): array
    {
        $item = (object) [
            'result_message' => $result,
            'job' => (object) ['team_id' => $this->user->team->id, 'output_lang' => 'en'],
        ];

        return ChatGPT::parseResult($item, $this->format->activePropertiesFields, $blacklist);
    }

    public function test_answer_in_message_content_is_decoded(): void
    {
        $result = $this->storedResult('{"title": "Organic cotton T-shirt"}');

        $this->assertSame(['title' => 'Organic cotton T-shirt'], ChatGPT::getResultData($result));
    }

    public function test_answer_in_function_call_arguments_is_decoded(): void
    {
        $result = $this->storedResult(null, 'function_call', ['name' => 'save_listing_fields', 'arguments' => '{"title": "Shirt"}']);

        $this->assertSame(['title' => 'Shirt'], ChatGPT::getResultData($result));
    }

    public function test_forced_function_call_finishes_with_stop_and_is_decoded(): void
    {
        // With function_call = {name: ...} OpenAI reports finish_reason "stop", not "function_call".
        $response = $this->listingResponse(['title' => 'Shirt']);

        $this->assertSame(['title' => 'Shirt'], ChatGPT::getResultData($response));
        $this->assertSame(['title' => 'Shirt'], ChatGPT::getResultData($response->toArray()));
        $this->assertSame(['title' => 'Shirt'], ChatGPT::getResultData(json_decode(json_encode($response), true)));
    }

    public function test_missing_finish_reason_is_handled(): void
    {
        $result = $this->storedResult('{"title": "Shirt"}');
        unset($result['choices'][0]['finishReason']);

        $this->assertSame(['title' => 'Shirt'], ChatGPT::getResultData($result));
    }

    public function test_responses_without_a_usable_answer_give_an_empty_result(): void
    {
        $this->assertSame([], ChatGPT::getResultData(null));
        $this->assertSame([], ChatGPT::getResultData([]));
        $this->assertSame([], ChatGPT::getResultData(['choices' => []]));
        $this->assertSame([], ChatGPT::getResultData($this->storedResult('')));
        $this->assertSame([], ChatGPT::getResultData($this->storedResult(null)));
    }

    public function test_truncated_answer_gives_an_empty_result(): void
    {
        $this->assertSame([], ChatGPT::getResultData($this->storedResult('{"title": "Shi', 'length')));
    }

    public function test_broken_json_gives_an_empty_result(): void
    {
        $this->assertSame([], ChatGPT::getResultData($this->storedResult('{"title": "Shirt",')));
        $this->assertSame([], ChatGPT::getResultData($this->storedResult('Sure! Here is your listing.')));
        $this->assertSame([], ChatGPT::getResultData($this->storedResult('"just a string"')));
    }

    public function test_line_breaks_after_br_tags_do_not_break_decoding(): void
    {
        $result = $this->storedResult("{\"title\": \"Soft<br> \nwarm\"}");

        $this->assertSame(['title' => 'Soft<br>warm'], ChatGPT::getResultData($result));
    }

    public function test_fields_are_mapped_and_formatted(): void
    {
        $result = $this->listingResponse([
            'title' => '  Organic   cotton T-shirt ',
            'bullet_points' => ['<b>Soft</b> fabric', 'Machine washable'],
            'keywords' => 'shirt, cotton, nike',
        ]);

        $this->assertSame([
            'title' => 'Organic cotton T-shirt',
            'bullet_points' => ['Soft fabric', 'Machine washable'],
            'keywords' => 'shirt cotton',
        ], $this->parse($result, ['nike']));
    }

    public function test_field_missing_from_the_answer_is_empty(): void
    {
        $this->assertSame(
            ['title' => 'Shirt', 'bullet_points' => '', 'keywords' => ''],
            $this->parse($this->listingResponse(['title' => 'Shirt']))
        );
    }

    public function test_keys_are_found_in_nested_objects(): void
    {
        $result = $this->listingResponse(['listing' => ['content' => ['title' => 'Nested shirt']]]);

        $this->assertSame('Nested shirt', $this->parse($result)['title']);
    }

    public function test_keys_are_matched_case_insensitively(): void
    {
        $this->assertSame('Shirt', $this->parse($this->listingResponse(['TITLE' => 'Shirt']))['title']);
    }

    public function test_keys_are_matched_by_part_of_the_name_as_a_fallback(): void
    {
        $result = $this->listingResponse(['product_title' => 'Shirt', 'Keywords (comma separated)' => 'a, b']);

        $parsed = $this->parse($result);

        $this->assertSame('Shirt', $parsed['title']);
        $this->assertSame('a b', $parsed['keywords']);
    }

    public function test_exact_key_wins_over_partial_match(): void
    {
        $result = $this->listingResponse(['product_title' => 'Partial', 'title' => 'Exact']);

        $this->assertSame('Exact', $this->parse($result)['title']);
    }

    public function test_team_settings_are_applied(): void
    {
        $title = $this->format->fields()->where('key', 'title')->first();

        OutputFieldExtend::create([
            'team_id' => $this->user->team->id,
            'field_id' => $title->id,
            'active' => true,
            'add_start' => 'ACME',
        ]);

        $this->assertSame('ACME Shirt', $this->parse($this->listingResponse(['title' => 'Shirt']))['title']);
    }

    public function test_empty_answer_gives_no_fields(): void
    {
        $this->assertSame([], $this->parse($this->storedResult('{}')));
        $this->assertSame([], $this->parse(null));
    }
}

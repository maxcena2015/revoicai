<?php

namespace App\Domain\Integration\Demo;

use OpenAI\Contracts\ResponseContract;
use OpenAI\Responses\Chat\CreateResponse;
use OpenAI\Responses\StreamResponse;
use OpenAI\Testing\ClientFake;
use OpenAI\Testing\Requests\TestRequest;
use RuntimeException;

/**
 * OpenAI client for demo mode (REVOIC_AI_FAKE=true): no network calls, no API key.
 *
 * Chat completions are answered by DemoAnswers from the request itself: for listing
 * requests the answer follows the function schema (i.e. the output fields an admin
 * configured), filled with the product data found in the prompt.
 */
class DemoOpenAIClient extends ClientFake
{
    public function __construct(private readonly DemoAnswers $answers = new DemoAnswers())
    {
        parent::__construct();
    }

    public function record(TestRequest $request): ResponseContract|StreamResponse|string
    {
        if ($request->resource() !== \OpenAI\Resources\Chat::class || $request->method() !== 'create') {
            throw new RuntimeException('Demo mode only supports chat completions.');
        }

        return $this->chatCompletion($request->parameters());
    }

    private function chatCompletion(array $parameters): CreateResponse
    {
        $function = $this->forcedFunction($parameters);

        $message = $function
            ? ['role' => 'assistant', 'content' => null, 'function_call' => [
                'name' => $function['name'],
                'arguments' => json_encode($this->answers->listing($parameters['messages'], $function['parameters']['properties'] ?? []), JSON_UNESCAPED_UNICODE),
            ]]
            : ['role' => 'assistant', 'content' => $this->answers->text($parameters['messages']), 'function_call' => null];

        $promptTokens = $this->tokens(json_encode($parameters['messages']).json_encode($parameters['functions'] ?? []));
        $completionTokens = $this->tokens($message['content'] ?? $message['function_call']['arguments']);

        return CreateResponse::from([
            'id' => 'chatcmpl-demo-'.bin2hex(random_bytes(6)),
            'object' => 'chat.completion',
            'created' => time(),
            'model' => ($parameters['model'] ?? 'gpt-4').'-demo',
            'choices' => [['index' => 0, 'message' => $message, 'finish_reason' => 'stop']],
            'usage' => [
                'prompt_tokens' => $promptTokens,
                'completion_tokens' => $completionTokens,
                'total_tokens' => $promptTokens + $completionTokens,
            ],
        ]);
    }

    /**
     * The function the request forces (or the only one offered with function_call "auto").
     */
    private function forcedFunction(array $parameters): ?array
    {
        $functions = $parameters['functions'] ?? [];
        $call = $parameters['function_call'] ?? null;

        if (! $functions || $call === 'none') {
            return null;
        }

        $name = is_array($call) ? ($call['name'] ?? null) : null;

        foreach ($functions as $function) {
            if ($name === null || $function['name'] === $name) {
                return $function;
            }
        }

        return null;
    }

    /**
     * Rough token count (~4 characters per token), good enough for usage figures in the demo.
     */
    private function tokens(?string $text): int
    {
        return max(1, (int) ceil(mb_strlen((string) $text) / 4));
    }
}

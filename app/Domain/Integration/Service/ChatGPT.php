<?php

namespace App\Domain\Integration\Service;

use App\Domain\Job\Facade\OutputFieldService;
use App\Domain\Job\Model\OutputFieldExtend;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use OpenAI\Exceptions\ErrorException;
use OpenAI\Exceptions\TransporterException;
use OpenAI\Exceptions\UnserializableResponse;
use OpenAI\Laravel\Facades\OpenAI;
use Throwable;

class ChatGPT
{
    public const FINISH_REASON_STOP = 'stop';

    public const FINISH_REASON_FUNCTION_CALL = 'function_call';

    /**
     * Name of the function the model is forced to call when generating a listing.
     * Its JSON schema is built from the output fields configured by an admin.
     */
    public const LISTING_FUNCTION_NAME = 'save_listing_fields';

    /**
     * OpenAI error types/codes that are worth retrying (rate limits, overloaded API).
     */
    private const RETRYABLE_ERRORS = ['rate_limit_exceeded', 'requests', 'tokens', 'server_error'];

    /**
     * @var array
     */
    public $body = [];

    /**
     * Metadata added to log entries (e.g. job item id). Never contains prompt text.
     *
     * @var array
     */
    protected $context = [];

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validator(array $data)
    {
        return Validator::make($data, [
            'model' => ['required', 'string'],
            'temperature' => ['required', 'numeric', 'between:0,2'],
            'messages' => ['required', 'array'],
            'functions' => ['required', 'array'],
            'functions.*' => ['required', 'array'],
            'functions.*.name' => ['required', 'string'],
            'functions.*.description' => ['required', 'string'],
            'functions.*.parameters' => ['required', 'array'],
            // 'auto' | 'none' | ['name' => '<function name>']
            'function_call' => ['nullable'],
        ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorFreeListing(array $data)
    {
        return Validator::make($data, [
            'model' => ['required', 'string'],
            'temperature' => ['required', 'numeric', 'between:0,2'],
            'messages' => ['required', 'array'],
        ]);
    }

    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorFieldRegeneration(array $data)
    {
        return Validator::make($data, [
            'model' => ['required', 'string'],
            'temperature' => ['required', 'numeric', 'between:0,2'],
            'messages' => ['required', 'array'],
        ]);
    }

    /**
     * @return self
     */
    public function body(array $body)
    {
        $this->body = $body;
        $this->context = [];

        // postprocesses
        $this->body['temperature'] = (float) ($this->body['temperature'] ?? 0);

        return $this;
    }

    /**
     * Metadata for log entries of the next request, e.g. ['job_item_id' => 1].
     *
     * @return self
     */
    public function withContext(array $context)
    {
        $this->context = $context;

        return $this;
    }

    /**
     * @return \OpenAI\Responses\Chat\CreateResponse
     */
    public function runListing()
    {
        return $this->run($this->validator($this->body));
    }

    /**
     * @return \OpenAI\Responses\Chat\CreateResponse
     */
    public function runFreeListing()
    {
        return $this->run($this->validatorFreeListing($this->body));
    }

    /**
     * @return \OpenAI\Responses\Chat\CreateResponse
     */
    public function runFieldRegeneration()
    {
        return $this->run($this->validatorFieldRegeneration($this->body));
    }

    /**
     * Whether a failed OpenAI request should be retried later.
     */
    public function isRetryable(Throwable $e): bool
    {
        if ($e instanceof TransporterException || $e instanceof UnserializableResponse) {
            // Network errors, timeouts, HTML error pages from a gateway (502/503).
            return true;
        }

        if ($e instanceof ErrorException) {
            return in_array($e->getErrorCode(), self::RETRYABLE_ERRORS, true)
                || in_array($e->getErrorType(), self::RETRYABLE_ERRORS, true);
        }

        return false;
    }

    /**
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return \OpenAI\Responses\Chat\CreateResponse
     */
    private function run($validator)
    {
        if ($validator->fails()) {
            Log::error('Invalid OpenAI request', array_merge($this->context, ['errors' => $validator->errors()->toArray()]));
            throw new ValidationException($validator);
        }

        $payload = $validator->validated();

        $result = OpenAI::chat()->create($payload);

        // Metadata only: prompts and completions may contain customer data.
        Log::debug('OpenAI chat completion', array_merge($this->context, [
            'model' => $result->model,
            'finish_reason' => $result->choices[0]->finishReason ?? null,
            'prompt_tokens' => $result->usage->promptTokens,
            'completion_tokens' => $result->usage->completionTokens,
            'total_tokens' => $result->usage->totalTokens,
        ]));

        return $result;
    }

    /**
     * Map the model's answer onto the output fields and format every value.
     *
     * @param  \App\Domain\Job\Model\JobItem|object  $job_item  needs ->result_message and ->job (team_id, output_lang)
     * @param  \Illuminate\Support\Collection|array  $fields  of \App\Domain\Job\Model\OutputField
     * @param  array|null  $blacklist_items
     * @return array
     */
    public function parseResult($job_item, $fields, $blacklist_items)
    {
        $fields_data = [];

        $data = $this->getResultData($job_item?->result_message ?? null);

        // Formatting data
        if (! empty($data)) {
            foreach ($fields as $field) {
                $field_extend = OutputFieldExtend::active()->where('field_id', $field->id)->where('team_id', $job_item->job->team_id)->first();
                $value = $this->valueSearchLoop([$data], $field->key);

                if (empty($value)) {
                    $value = $this->valueSearchLoop([$data], $field->key, true);
                }

                $fields_data[$field->key] = ! empty($value)
                    ? OutputFieldService::formatJobListingData($field, $field_extend, ! empty($blacklist_items) && $field->apply_blacklist ? $blacklist_items : null, $value, $job_item->job->output_lang ?? config('app.locale'))
                    : $value;
            }
        }

        return $fields_data;
    }

    /**
     * Decoded JSON object the model returned, or [] if there is no usable answer.
     *
     * @param  array|\OpenAI\Responses\Chat\CreateResponse|null  $result
     */
    public function getResultData($result): array
    {
        $arguments = $this->extractArguments($result);

        if ($arguments === null) {
            return [];
        }

        $data = json_decode($arguments, true);

        if (! is_array($data)) {
            Log::warning('OpenAI answer is not a JSON object', array_merge($this->context, ['json_error' => json_last_error_msg()]));

            return [];
        }

        return $data;
    }

    /**
     * Raw JSON string of the answer: arguments of the function call if the model made one,
     * otherwise the message content.
     *
     * Works with a CreateResponse, its toArray() (snake_case) and the stored
     * job_items.result_message (camelCase, a JSON-encoded CreateResponse).
     *
     * @param  array|\OpenAI\Responses\Chat\CreateResponse|null  $result
     */
    public function extractArguments($result): ?string
    {
        if (is_object($result) && method_exists($result, 'toArray')) {
            $result = $result->toArray();
        }

        $choice = is_array($result) ? ($result['choices'][0] ?? null) : null;
        $message = $choice['message'] ?? null;

        if (! is_array($message)) {
            return null;
        }

        $finish_reason = $choice['finishReason'] ?? $choice['finish_reason'] ?? null;

        // 'length', 'content_filter': the answer is truncated or missing.
        if ($finish_reason !== null && ! in_array($finish_reason, [self::FINISH_REASON_STOP, self::FINISH_REASON_FUNCTION_CALL], true)) {
            Log::warning('OpenAI answer is incomplete', array_merge($this->context, ['finish_reason' => $finish_reason]));

            return null;
        }

        $function_call = $message['functionCall'] ?? $message['function_call'] ?? null;
        $arguments = is_array($function_call) ? ($function_call['arguments'] ?? null) : null;

        if (empty($arguments)) {
            $arguments = $this->adjustResultDataContent($message['content'] ?? '');
        }

        return $arguments === '' || $arguments === null ? null : $arguments;
    }

    private function adjustResultDataContent($content)
    {
        //lines "<br> \n" cause error when json_encode()
        $arguments = str_replace("<br> \n", '<br>', $content);

        return $arguments;
    }

    /**
     * @param  array|string  $data
     * @param  string  $field_key
     * @param  bool  $check_subkey
     * @return mixed
     */
    private function valueSearch($data, $field_key, $check_subkey)
    {
        if (is_array($data)) {
            if (isset($data[$field_key])) {
                return $data[$field_key];
            } else {
                foreach ($data as $key => $value) {
                    if ($key == $field_key
                        || strtolower($key) == strtolower($field_key)
                        || ($check_subkey && str_contains(strtolower($key), strtolower($field_key)))) {
                        return $value;
                    }
                }
            }
        }

        return '';
    }

    /**
     * Depth-first search of a field value in a nested answer.
     *
     * @param  array|string  $data
     * @param  string  $field_key
     * @param  bool  $check_subkey  also match keys that contain $field_key
     * @return mixed
     */
    private function valueSearchLoop($data, $field_key, $check_subkey = false)
    {
        if (is_array($data)) {
            foreach ($data as $item) {
                if (! empty($value = $this->valueSearch($item, $field_key, $check_subkey)) || $value = $this->valueSearchLoop($item, $field_key, $check_subkey)) {
                    return $value;
                }
            }
        }

        return '';
    }
}

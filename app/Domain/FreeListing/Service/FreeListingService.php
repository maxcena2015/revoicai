<?php

namespace App\Domain\FreeListing\Service;

use App\Domain\FreeListing\Mail\GuestFreeListingMail;
use App\Domain\FreeListing\Model\FreeListing;
use App\Domain\Integration\Facade\ChatGPT;
use App\Domain\Job\Model\Job;
use App\Domain\Queue\Job\GetFreeListing;
use App\Domain\Queue\Model\Batch;
use App\Rules\CheckBlacklistMail;
use App\Rules\CheckTrashMail;
use App\Rules\FreeListingTotalLimit;
use Exception;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class FreeListingService
{
    /**
     * Get a validator for an incoming request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    public function validatorCreate(array $data)
    {
        return Validator::make($data, [
            'email' => ['required', 'string', 'email:rfc,filter', 'max:255', new CheckBlacklistMail(), new CheckTrashMail(), new FreeListingTotalLimit()],
            'ip_address' => ['required', 'string', new FreeListingTotalLimit()],
            'request_lang' => ['required', 'string'],
            'output_lang' => ['required', 'string', Rule::in(array_keys(Job::outputLangs()))],
            'placeholder' => ['required', 'string', 'min:'.FreeListing::PLACEHOLDER_MIN_LENGTH],
        ]);
    }

    /**
     * Validate and create a new free listing
     *
     * @return \App\Domain\FreeListing\Model\FreeListing
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function create(array $data)
    {
        $validator = $this->validatorCreate($data);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $free_listing = FreeListing::create(array_merge($validator->validated(),
            [
                'date' => now(),
            ]
        ));

        return $free_listing;
    }

    /**
     * @param  \App\Domain\FreeListing\Model\FreeListing  $free_listing
     * @return void
     */
    public function runChatGPT($free_listing)
    {
        $free_listing->forceFill([
            'status' => FreeListing::STATUS_RUN,
        ])->save();

        $job = new GetFreeListing($free_listing->id);

        $batch = Bus::batch([$job])
            ->then(function (\Illuminate\Bus\Batch $batch) use ($free_listing) {
                $free_listing->forceFill([
                    'status' => FreeListing::STATUS_FINISH,
                ])->save();
            })
            ->catch(function (\Illuminate\Bus\Batch $batch, \Throwable $e) use ($free_listing) {
                $free_listing->forceFill([
                    'status' => Job::STATUS_CANCEL,
                ])->save();
            })
            ->dispatch();

        // Assign additional fields to the Batch model
        Batch::find($batch->id)->forceFill([
            'free_listing_id' => $free_listing->id,
        ])->save();
    }

    /**
     * @param  \App\Domain\FreeListing\Model\FreeListing  $free_listing
     * @return void
     */
    public function processChatGPT($free_listing)
    {
        try {
            $this->sendMattermostWebhook($free_listing->placeholder, $free_listing->email, $free_listing->output_lang_name);

            // Step 1 - Get Positive Keywords
            $placeholder_positive_keywords = __('app/service/freeListing.template_positive_keywords', [
                'target_output_lang' => $free_listing->output_lang_name,
                'placeholder' => $free_listing->placeholder,
            ], $free_listing->request_lang);

            $result_positive_keywords = $this->getChatGPTResult($placeholder_positive_keywords);

            // Step 2 - Get Negative Keywords
            $placeholder_negative_keywords = __('app/service/freeListing.template_positive_keywords', [
                'target_output_lang' => $free_listing->output_lang_name,
                'placeholder' => $free_listing->placeholder,
            ], $free_listing->request_lang);

            $result_negative_keywords = $this->getChatGPTResult($placeholder_negative_keywords);

            // Step 3 - Get Listing
            $placeholder = __('app/service/freeListing.template_listing', [
                'target_output_lang' => $free_listing->output_lang_name,
                'placeholder' => $free_listing->placeholder,
                'positive_keywords' => $this->getContentResult($result_positive_keywords),
                'negative_keywords' => $this->getContentResult($result_negative_keywords),
            ], $free_listing->request_lang);

            $result = $this->getChatGPTResult($placeholder);

            //Counting tokens used in three requests to ChatGPT
            $usage_tokens_all = $this->getAllUsageTokens([
                $result_positive_keywords,
                $result_negative_keywords,
                $result,
            ]);

            $free_listing->fill(array_merge($usage_tokens_all, [
                'prompt_text' => $placeholder,
                'result_message' => json_decode(json_encode($result), true),
                'error_message' => null,
                'status' => FreeListing::STATUS_FINISH,
            ]))->save();

            Log::notice('Received data from ChatGPT: FreeListing->'.$free_listing->id, [
                'free_listing_id' => $free_listing->id,
                'result_positive_keywords' => $result_positive_keywords,
                'result_negative_keywords' => $result_negative_keywords,
                'result_listing' => $result,

            ]);

            if ($this->sendEmailGuestFreeListing($free_listing->email, $this->getContentResult($result))) {
                $free_listing->fill([
                    'sent_email' => true,
                ])->save();
            }
        } catch (Exception $e) {
            $free_listing->fill([
                'error_message' => $e->getMessage(),
                'status' => FreeListing::STATUS_CANCEL,
            ])->save();

            Log::error('Get FreeListing Error', [$e->getMessage()]);

            throw $e;
        }
    }

    /**
     * @param  string  $prompt
     * @return array
     */
    private function getChatGPTResult($prompt)
    {
        $messages = [
            [
                'role' => 'user',
                'content' => $prompt,
            ],
        ];

        $result = ChatGPT::body([
            'model' => config('revoic.openai.model'),
            'temperature' => config('revoic.openai.temperature'),
            'messages' => $messages,
        ])->runFreeListing();

        return json_decode(json_encode($result), true) ?? [];
    }

    /**
     * @param  array  $result
     * @return string
     */
    private function getContentResult($result)
    {
        return $result['choices'][0]['message']['content'] ?? '';
    }

    /**
     * @param  array  $results
     * @return array
     */
    private function getAllUsageTokens($results)
    {
        $collection = collect(array_map(fn ($result) => collect($result['usage']), $results));

        return [
            'prompt_tokens' => $collection->sum('promptTokens'),
            'completion_tokens' => $collection->sum('completionTokens'),
            'total_tokens' => $collection->sum('totalTokens'),
        ];
    }

    /**
     * @param  string  $placeholder
     * @param  string  $email
     * @param  string  $output_lang
     * @return void
     */
    private function sendMattermostWebhook($placeholder, $email, $output_lang)
    {
        $webhook_url = config('revoic.free_listing.mattermost_webhook_url');

        if (empty($webhook_url)) {
            return;
        }

        $text = __('app/service/freeListing.template_mattermost_webhook', [
            'placeholder' => $placeholder,
            'email_adress' => $email,
            'output_lang' => $output_lang,
        ]);

        $headers = ['Content-Type' => 'application/json'];

        $data = [
            'channel' => 'streamlit',
            'text' => $text,
        ];

        $response = Http::withHeaders($headers)
            ->post($webhook_url, $data);

        Log::notice('Free listing notification sent to Mattermost', [
            'response' => $response->ok(),
            'headers' => $headers,
            'data' => $data,
        ]);
    }

    /**
     * @param  string  $email
     * @param  string  $content
     * @return bool
     */
    private function sendEmailGuestFreeListing($email, $content)
    {
        try {
            $from_email = config('revoic.email.from.address');

            Log::notice('Sent email to: '.$email, ['q' => $content]);

            Mail::to($email)->bcc($from_email)->send(new GuestFreeListingMail($from_email, $content));

            Log::notice('Sent email to: '.$email);

            return true;
        } catch (Exception $e) {
            Log::error('ERROR - Sent email to: '.$email, [$e->getMessage()]);
        }

        return false;
    }
}

<?php

namespace App\Domain\Queue\Job;

use App\Domain\Integration\Facade\ChatGPT;
use App\Domain\Job\Facade\JobItemService;
use App\Domain\Job\Model\JobItem as RevoicJobItem;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Throwable;

class GetJobItemListing implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable;

    /**
     * The number of times the job may be attempted.
     * Only rate limits, timeouts and OpenAI server errors are retried, see handle().
     */
    public $tries = 4;

    /**
     * The number of seconds the job can run before timing out
     */
    public $timeout = 270;

    /**
     * @var int
     */
    public $revoicJobItemId;

    /**
     * Create a new job instance.
     *
     * @param  int  $revoicJobItemId
     */
    public function __construct($revoicJobItemId)
    {
        $this->revoicJobItemId = $revoicJobItemId;
    }

    /**
     * Seconds to wait before each retry.
     *
     * @return array<int, int>
     */
    public function backoff()
    {
        return [20, 60, 180];
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        if ($this->batch()?->cancelled()) {
            Log::info('GetJobItemListing Job cancelled', ['job_item_id' => $this->revoicJobItemId, 'batch_id' => $this->batch()->id]);

            return;
        }

        $jobItem = RevoicJobItem::find($this->revoicJobItemId);

        if (! $jobItem) {
            // The job (and its items) was deleted after dispatch.
            Log::warning('GetJobItemListing Job item not found', ['job_item_id' => $this->revoicJobItemId]);

            return;
        }

        Log::info('GetJobItemListing Job started', ['job_item_id' => $jobItem->id, 'attempt' => $this->attempts()]);

        try {
            JobItemService::processChatGPT($jobItem);
        } catch (Throwable $e) {
            if (ChatGPT::isRetryable($e) && $this->attempts() < $this->tries) {
                $delay = $this->backoff()[$this->attempts() - 1] ?? 180;

                Log::warning('GetJobItemListing Job will be retried', [
                    'job_item_id' => $jobItem->id,
                    'attempt' => $this->attempts(),
                    'delay' => $delay,
                    'error' => $e->getMessage(),
                ]);

                $this->release($delay);

                return;
            }

            // Not retryable (or out of attempts): fail now instead of burning the remaining attempts.
            $this->fail($e);

            return;
        }

        Log::info('GetJobItemListing Job finished', ['job_item_id' => $jobItem->id]);
    }
}

<?php

namespace App\Domain\Queue\Job;

use App\Domain\FreeListing\Facade\FreeListingService;
use App\Domain\FreeListing\Model\FreeListing;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GetFreeListing implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     */
    public $tries = 1;

    /**
     * The number of seconds the job can run before timing out
     */
    public $timeout = 0; // 150

    /**
     * The number of seconds to wait before retrying the job.
     *
     * @var int
     */
    public $backoff = 5;

    /**
     * @var \App\Domain\FreeListing\Model\FreeListing
     */
    protected $freeListing;

    /**
     * @param  int  $freeListingId
     * Create a new job instance.
     */
    public function __construct($freeListingId)
    {
        $this->freeListing = FreeListing::findOrFail($freeListingId);
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        Log::info('GetFreeListing Job started, freeListingId: '.$this->freeListing->id);

        FreeListingService::processChatGPT($this->freeListing);

        Log::info('GetFreeListing Job finished, freeListingId: '.$this->freeListing->id);
    }
}

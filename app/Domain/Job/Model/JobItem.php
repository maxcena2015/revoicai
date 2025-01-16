<?php

namespace App\Domain\Job\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobItem extends Model
{
    use HasFactory;

    public const STATUS_ERROR = 0;

    public const STATUS_SUCCESS = 1;

    public static $job_item_statuses = [
        self::STATUS_ERROR => 'error',
        self::STATUS_SUCCESS => 'success',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'job_id',
        'started_at',
        'finished_at',
        'status',
        'row',
        'blacklist_data',
        'prompt_tokens',
        'completion_tokens',
        'total_tokens',
        'error_message',
        'result_message',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
        'row' => 'json',
        'blacklist_data' => 'json',
        'prompt_tokens' => 'integer',
        'completion_tokens' => 'integer',
        'total_tokens' => 'integer',
        'result_message' => 'json',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    /**
     * The listing generated from this item (at most one).
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function listing()
    {
        return $this->hasOne(JobListing::class);
    }
}

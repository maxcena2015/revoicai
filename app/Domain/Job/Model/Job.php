<?php

namespace App\Domain\Job\Model;

use App\Domain\Queue\Model\Batch;
use App\Domain\User\Model\Team;
use App\Domain\User\Model\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    use HasFactory;

    public const STATUS_CANCEL = -1;

    public const STATUS_DRAFT = 0;

    public const STATUS_RUN = 1;

    public const STATUS_FINISH = 2;

    public static $job_statuses = [
        self::STATUS_CANCEL => 'cancel',
        self::STATUS_DRAFT => 'draft',
        self::STATUS_RUN => 'run',
        self::STATUS_FINISH => 'finish',
    ];

    public const STORAGE_DIR = 'files/jobs/';

    public const STORAGE_DISK = 'local';

    /**
     * @var string[]
     */
    public static $output_langs_en = [
        'de' => 'German',
        'en' => 'English',
        'fr' => 'French',
        'es' => 'Spanish',
        'it' => 'Italian',
        'tr' => 'Turkish',
        'pl' => 'Polish',
        'nl' => 'Dutch',
        'sv' => 'Swedish',
    ];

    /**
     * @var string[]
     */
    public static $output_langs_de = [
        'de' => 'Deutsch',
        'en' => 'Englisch',
        'fr' => 'Französisch',
        'es' => 'Spanisch',
        'it' => 'Italienisch',
        'tr' => 'Türkisch',
        'pl' => 'Polnisch',
        'nl' => 'Niederländisch',
        'sv' => 'Schwedisch',
    ];

    protected $table = 'jobs_revoic';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'team_id',
        'user_id',
        'type',
        'started_at',
        'finished_at',
        'total_items',
        'output_lang',
        'file_name',
        'successful_items',
        'failed_items',
        'credits_used',
        'is_deleted',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_deleted' => 'boolean',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    protected $appends = [
        'type_name',
        'status_name',
        'output_lang_name',
    ];

    /**
     * @param  string|null  $_locale
     * @return string[]
     */
    public static function outputLangs($_locale = null)
    {
        $locale = $_locale ? $_locale : app()->getLocale();

        if ($locale == 'de') {
            return self::$output_langs_de;
        }

        return self::$output_langs_en;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return \lluminate\Database\Eloquent\Relations\HasMany
     */
    public function items()
    {
        return $this->hasMany(JobItem::class);
    }

    /**
     * @return \lluminate\Database\Eloquent\Relations\HasOne
     */
    public function prompt()
    {
        return $this->HasOne(JobPrompt::class);
    }

    /**
     * @return \lluminate\Database\Eloquent\Relations\HasOne
     */
    public function batch()
    {
        return $this->hasOne(Batch::class, 'job_revoic_id', 'id');
    }

    /**
     * @return string
     */
    public function getTypeNameAttribute()
    {
        return in_array($this->type, OutputFormat::$types) ? __('app/model/outputFormat.types.'.$this->type) : __('app/model/outputFormat.types.statusType');
    }

    /**
     * @return string
     */
    public function getStatusNameAttribute()
    {
        return self::$job_statuses[$this->status] ?? 'Unknown status !!!';
    }

    /**
     * @return string
     */
    public function getOutputLangNameAttribute()
    {
        return self::outputLangs($this->prompt?->locale)[$this->output_lang] ?? 'Unknown language !!!';
    }

    /**
     * @param  int  $output_format_id
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithOutputFormat($query, $output_format_id)
    {
        return $query->whereHas('prompt', function ($q) use ($output_format_id) {
            return $q->where('output_format_id', $output_format_id);
        });
    }

    /**
     * @param  int  $output_format_id
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeStatusesForListings($query)
    {
        return $query
            ->whereIn('status', [Job::STATUS_FINISH, Job::STATUS_CANCEL]);
    }
}

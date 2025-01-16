<?php

namespace App\Domain\Job\Model;

use App\Domain\User\Model\Team;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutputFormat extends Model
{
    use HasFactory;

    public const TYPE_AMAZON = 'amazon';

    public const TYPE_EBAY = 'ebay';

    public const TYPE_WALMART = 'walmart';

    public static $types = [
        self::TYPE_AMAZON,
        self::TYPE_EBAY,
        self::TYPE_WALMART,
    ];

    public const STATUS_INACTIVE = 0;

    public const STATUS_ACTIVE = 1;

    protected $table = 'output_formats';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'team_id',
        'job_type',
        'description',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * @return \lluminate\Database\Eloquent\Relations\HasMany
     */
    public function fields()
    {
        return $this->hasMany(OutputField::class)->orderBy('order');
    }

    /**
     * @return \lluminate\Database\Eloquent\Relations\HasMany
     */
    public function jobListings()
    {
        return $this->hasMany(JobListing::class, 'output_format_id', 'id');
    }

    /**
     * @return array App\Domain\Job\Model\OutputField
     */
    public function activeFields()
    {
        return $this->fields()->where('is_active', true)->orderBy('order');
    }

    /**
     * @return object App\Domain\Job\Model\OutputField
     */
    public function activePredefinedFields()
    {
        return $this->fields()->where('is_active', true)->where('predefined_job', true)->orderBy('order');
    }

    /**
     * @return array App\Domain\Job\Model\OutputField
     */
    public function activeRequiredPredefinedFields()
    {
        return $this->activePredefinedFields()->where('required', true);
    }

    /**
     * @return array App\Domain\Job\Model\OutputField
     */
    public function activePropertiesFields()
    {
        return $this->fields()->where('is_active', true)->where('for_chat_gpt', true)->orderBy('order');
    }

    /**
     * @param  string|null  $type
     * @return self|null
     */
    public static function findActive($type)
    {
        return self::active()->where('job_type', '=', $type)->first();
    }

    /**
     * @return array
     */
    public static function getActiveTypes()
    {
        return self::active()->get()->pluck('job_type')->toArray();
    }

    /**
     * @return array
     */
    public static function getTypesWithNames()
    {
        $names = [];

        foreach (self::$types as $type) {
            $names[$type] = __('app/model/outputFormat.types.'.$type);
        }

        return $names;
    }

    /**
     * @return array
     */
    public static function getActiveTypesWithNames()
    {
        $names = [];

        foreach (self::getActiveTypes() as $type) {
            $names[$type] = __('app/model/outputFormat.types.'.$type);
        }

        return $names;
    }

    /**
     * @return string
     */
    public function getJobTypeNameAttribute()
    {
        return in_array($this->job_type, self::$types) ? __('app/model/outputFormat.types.'.$this->job_type) : __('app/model/outputFormat.types.statusType');
    }

    /**
     * @return array with key => name extra columns
     */
    public function getExtraFieldsAttribute()
    {
        return $this->fields()
            ->where('is_active', true)
            ->where('show_in_table', true)
            ->get();
    }

    /**
     * @return array with key => name listing columns
     */
    public function getDownloadListingFieldsAttribute()
    {
        return $this->fields()
            ->where('is_active', true)
            ->where(function ($q) {
                $q->where(function ($q) {
                    $q->where('for_chat_gpt', true)->where('required', true);
                })
                    ->orWhere('predefined_job', true);
            })
            ->get();
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', '=', self::STATUS_ACTIVE)->orderBy('job_type');
    }
}

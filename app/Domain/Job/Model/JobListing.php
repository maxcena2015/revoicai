<?php

namespace App\Domain\Job\Model;

use App\Domain\Integration\Facade\ChatGPT;
use App\Domain\User\Model\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobListing extends Model
{
    use HasFactory;

    public const STATUS_ERROR = -1;

    public const STATUS_DRAFT = 0;

    public const STATUS_FINALIZED = 1;

    public const EXTRA_COLUMN_POSITION = 0;

    public const LISTING_COLUMN_POSITION = 0;

    public static $statuses = [
        self::STATUS_ERROR => 'error',
        self::STATUS_DRAFT => 'draft',
        self::STATUS_FINALIZED => 'finalized',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'job_id',
        'job_item_id',
        'output_format_id',
        'needs_improvement',
        'status',
        'data',
        'assigned_user_id',
        'last_update_user_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'needs_improvement' => 'boolean',
        'status' => 'integer',
        'data' => 'json',
    ];

    protected $appends = [
        'status_name',
    ];

    protected $amazonAttributesPaths = [
        'productTitle' => 'item_name',
        'productDescription' => 'product_description',
        'keywords' => 'generic_keyword',
        'bulletPoints' => 'bullet_point',
    ];

    /**
     * @param  int  $team_id
     * @return \Illuminate\Support\Collection
     */
    public static function groupByOutputFormat($team_id)
    {
        return self::query()
            ->whereNotNull('output_format_id')
            ->whereHas('job', function ($q) use ($team_id) {
                return $q
                    ->where('team_id', $team_id)
                    ->statusesForListings();
            })
            ->with(['outputFormat'])
            ->get()
            ->groupBy('output_format_id')
            ->values();
    }

    /**
     * @return array
     */
    public function toAmazonPatchMethodArray($marketplaceId)
    {
        $amazonPatchArray = [];
        foreach ($this->non_predefined_fields as $field) {

            $fieldKey = $field['key'];
            $listingValue = $this->data[$fieldKey];

            if (is_array($listingValue)) {
                $replaceElement = [];

                foreach ($listingValue as $key => $listingValueItem) {
                    $replaceElement[] = getAmazonAttributeValueArray($listingValueItem, 'de_DE', $marketplaceId);
                }

            } else {
                $replaceElement = [getAmazonAttributeValueArray($listingValue, 'de_DE', $marketplaceId)];
            }
            $amazonPatchArray[] = getAmazonAttributePatchOperation($this->amazonAttributesPaths[$fieldKey], $replaceElement);
            unset($replaceElement);
        }

        return $amazonPatchArray;
    }

    /**
     * @return \lluminate\Database\Eloquent\Relations\BelongsTo
     */
    public function job()
    {
        return $this->HasOne(Job::class, 'id', 'job_id');
    }

    /**
     * @return \lluminate\Database\Eloquent\Relations\BelongsTo
     */
    public function jobItem()
    {
        return $this->HasOne(JobItem::class, 'id', 'job_item_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\belongsTo
     */
    public function outputFormat()
    {
        return $this->belongsTo(OutputFormat::class);
    }

    /**
     * @return \lluminate\Database\Eloquent\Relations\BelongsTo
     */
    public function assignedUser()
    {
        return $this->HasOne(User::class, 'id', 'assigned_user_id');
    }

    /**
     * @return string
     */
    public function getStatusNameAttribute()
    {
        if (is_null($this->status)) {
            return '';
        }

        return isset(self::$statuses[$this->status]) ?
                    __('app/model/listing.statuses.'.self::$statuses[$this->status]) :
                    __('app/model/listing.statuses.statusUnknown');
    }

    /**
     * @return int
     */
    public function getErrorContentDataAttribute()
    {
        $result_content = $this->jobItem->result_message
            ? (is_string($this->jobItem->result_message) ? json_decode($this->jobItem->result_message, true) : $this->jobItem->result_message)
            : null;

        return ChatGPT::extractArguments($result_content);
    }

    /**
     * @return array
     */
    public static function getStatusesWithNames()
    {
        $names = [];

        foreach (self::$statuses as $value => $status) {
            $names[$value] = __('app/model/listing.statuses.'.$status);
        }

        return $names;
    }

    public function getNonPredefinedFieldsAttribute()
    {
        return $this->outputFormat->fields->where('predefined_job', false);
    }
}

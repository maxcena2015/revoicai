<?php

namespace App\Domain\Job\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OutputField extends Model
{
    use HasFactory;

    public const TYPE_STRING = 'string';

    public const TYPE_NUMBER = 'number';

    public static $field_types = [
        self::TYPE_STRING,
        self::TYPE_NUMBER,
    ];

    protected $table = 'output_fields';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'key',
        'output_format_id',
        'type',
        'description',
        'required',
        'is_active',
        'for_chat_gpt',
        'show_in_table',
        'predefined_job',
        'no_html',
        'is_array',
        'no_commas',
        'no_stop_words',
        'no_duplicates',
        'no_unicode',
        'apply_blacklist',
        'separate_column',
        'max_bytes',
        'trim_end',
        'listing_min_bytes',
        'listing_max_bytes',
        'listing_each_item',
        'order',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'required' => 'boolean',
        'is_active' => 'boolean',
        'for_chat_gpt' => 'boolean',
        'show_in_table' => 'boolean',
        'predefined_job' => 'boolean',
        'no_html' => 'boolean',
        'is_array' => 'boolean',
        'no_commas' => 'boolean',
        'no_stop_words' => 'boolean',
        'no_duplicates' => 'boolean',
        'no_unicode' => 'boolean',
        'apply_blacklist' => 'boolean',
        'separate_column' => 'boolean',
        'listing_each_item' => 'boolean',
    ];

    /**
     * @param  int  $team_id
     * @return \App\Domain\Job\Model\OutputFieldExtend|null
     */
    public function getExtend($team_id)
    {
        return OutputFieldExtend::where('field_id', $this->id)->where('team_id', $team_id)->first();
    }

    /**
     * @return array
     */
    public static function getFieldTypesWithNames()
    {
        $types = [];

        foreach (self::$field_types as $field_type) {
            $types[$field_type] = __('app/model/outputField.types.'.$field_type);
        }

        return $types;
    }
}

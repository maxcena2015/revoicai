<?php

namespace App\Domain\FreeListing\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FreeListing extends Model
{
    use HasFactory;

    public const STATUS_CANCEL = -1;

    public const STATUS_RUN = 1;

    public const STATUS_FINISH = 2;

    public static $free_listing_statuses = [
        self::STATUS_CANCEL => 'cancel',
        self::STATUS_RUN => 'run',
        self::STATUS_FINISH => 'finish',
    ];

    public const PLACEHOLDER_MIN_LENGTH = 200;

    public const TOTAL_CREATE_LIMIT = 5;

    public const PER_DAY_CREATE_LIMIT = 5;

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

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'email',
        'ip_address',
        'request_lang',
        'output_lang',
        'date',
        'placeholder',
        'prompt_text',
        'result_message',
        'error_message',
        'prompt_tokens',
        'completion_tokens',
        'total_tokens',
        'status',
        'sent_email',
    ];

    protected $appends = [
        'status_name',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date' => 'date',
        'prompt_tokens' => 'integer',
        'completion_tokens' => 'integer',
        'total_tokens' => 'integer',
        'result_message' => 'json',
        'sent_email' => 'boolean',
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
     * @return string
     */
    public function getOutputLangNameAttribute()
    {
        return self::outputLangs($this->request_lang)[$this->output_lang] ?? 'Unknown language !!!';
    }

    /**
     * @return string
     */
    public function getStatusNameAttribute()
    {
        return self::$free_listing_statuses[$this->status] ?? 'Unknown status !!!';
    }
}

<?php

namespace App\Domain\Job\Model;

use App\Domain\User\Model\Team;
use App\Domain\User\Model\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prompt extends Model
{
    use HasFactory;

    public const SYMBOL_REQUIRED = '*';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'team_id',
        'user_id',
        'output_format_id',
        'output_fields_in_response',
        'type',
        'is_system',
        'is_active',
        'description_en',
        'description_de',
        'placeholders_en',
        'placeholders_de',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'output_fields_in_response' => 'json',
        'is_system' => 'boolean',
        'is_active' => 'boolean',
        'placeholders_en' => 'json',
        'placeholders_de' => 'json',
    ];

    protected $appends = [
        'type_name',
        'created_by',
        'placeholders',
        'description',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\belongsTo
     */
    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\belongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\belongsTo
     */
    public function outputFormat()
    {
        return $this->belongsTo(OutputFormat::class);
    }

    /**
     * @return string|null
     */
    public function getTypeNameAttribute()
    {
        return $this->type
            ? (in_array($this->type, OutputFormat::$types) ? __('app/model/outputFormat.types.'.$this->type) : __('app/model/outputFormat.types.statusType'))
            : null;
    }

    /**
     * @return string
     */
    public function getCreatedByAttribute()
    {
        return $this->is_system ? __('app/model/prompt.system') : ($this?->team->name ?? '');
    }

    /**
     * @return int
     */
    public function getPlaceholdersCountAttribute()
    {
        return collect($this->placeholders)->count();
    }

    /**
     * @return string||null
     */
    public function getDescriptionAttribute()
    {
        $name = 'description_'.app()->getLocale();

        return $this->$name ?? null;
    }

    /**
     * @return string||null
     */
    public function getPlaceholdersAttribute()
    {
        $name = 'placeholders_'.app()->getLocale();

        return $this->$name ?? null;
    }
}

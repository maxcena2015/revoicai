<?php

namespace App\Domain\Job\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobPrompt extends Model
{
    use HasFactory;

    protected $table = 'job_prompt';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'job_id',
        'output_format_id',
        'output_fields_in_response',
        'name',
        'locale',
        'placeholders',
        'file_headings',
        'description',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'output_fields_in_response' => 'json',
        'placeholders' => 'json',
        'file_headings' => 'json',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\belongsTo
     */
    public function outputFormat()
    {
        return $this->belongsTo(OutputFormat::class);
    }
}

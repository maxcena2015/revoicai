<?php

namespace App\Domain\Job\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromptDefaultText extends Model
{
    use HasFactory;

    protected $table = 'prompts_default_text';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'type',
        'lang',
        'text',
    ];
}

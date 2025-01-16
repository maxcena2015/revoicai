<?php

namespace App\Domain\User\Model;

use App\Domain\Job\Model\Job;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamCredit extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'team_id',
        'user_id',
        'used_for_job_id',
        'credits',
        'note',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
    ];

    protected $appends = [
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
    public function job()
    {
        return $this->belongsTo(Job::class, 'used_for_job_id', 'id');
    }

    /**
     * Get credits given team
     *
     * @param  int|null  $team_id
     * @return int
     */
    public static function totalCredits($team_id)
    {
        return self::where('team_id', $team_id)->sum('credits');
    }
}

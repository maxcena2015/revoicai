<?php

namespace App\Domain\User\Model;

use App\Domain\Integration\Model\AmazonCredential;
use App\Domain\Job\Model\Job;
use App\Domain\Job\Model\OutputBlacklist;
use App\Domain\Job\Model\OutputFieldExtend;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Jetstream\Events\TeamCreated;
use Laravel\Jetstream\Events\TeamDeleted;
use Laravel\Jetstream\Events\TeamUpdated;
use Laravel\Jetstream\Team as JetstreamTeam;

class Team extends JetstreamTeam
{
    use HasFactory;

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_unlimited_credit_plan' => 'boolean',
        'personal_team' => 'boolean',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'personal_team',
        'is_unlimited_credit_plan',
        'total_credits',
    ];

    /**
     * The event map for the model.
     *
     * @var array<string, class-string>
     */
    protected $dispatchesEvents = [
        'created' => TeamCreated::class,
        'updated' => TeamUpdated::class,
        'deleted' => TeamDeleted::class,
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function jobs()
    {
        return $this->hasMany(Job::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function credentials()
    {
        return $this->hasMany(AmazonCredential::class)->success();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function outputFieldExtends()
    {
        return $this->hasMany(OutputFieldExtend::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function outputBlacklists()
    {
        return $this->hasMany(OutputBlacklist::class)->active();
    }

    /**
     * @return int
     */
    public function getCreditsAttribute()
    {
        return TeamCredit::where('team_id', $this->id)->sum('credits');
    }
}

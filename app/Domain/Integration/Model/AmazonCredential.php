<?php

namespace App\Domain\Integration\Model;

use App\Domain\User\Model\Team;
use App\Domain\User\Model\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AmazonCredential extends Model
{
    use HasFactory;

    public const AUTH_TYPE_SELLER = 'seller';

    public const AUTH_TYPE_VENDOR = 'vendor';

    public static $auth_types = [
        self::AUTH_TYPE_SELLER,
        self::AUTH_TYPE_VENDOR,
    ];

    public const AUTH_STATUS_ERROR = 0;

    public const AUTH_STATUS_PENDING = 1;

    public const AUTH_STATUS_SUCCESS = 2;

    public static $statuses = [
        self::AUTH_STATUS_ERROR,
        self::AUTH_STATUS_PENDING,
        self::AUTH_STATUS_SUCCESS,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'team_id',
        'user_id',
        'auth_type',
        'region',
        'state',
        'status',
        'errors',
        'default',
    ];

    protected $appends = [
        'active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'access_token_expires_at' => 'datetime',
        'errors' => 'json',
        'default' => 'boolean',
    ];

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
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function marketplaces()
    {
        return $this->belongsToMany(AmazonMarketplace::class, AmazonMarketplaceCredential::class, 'credential_id', 'marketplace_id')->withTimestamps()->orderBy('market', 'asc');
    }

    /**
     * @return array
     */
    public static function getTypesWithNames()
    {
        $names = [];

        foreach (self::$auth_types as $auth_type) {
            $names[$auth_type] = __('app/model/amazonCredential.auth_types.'.$auth_type);
        }

        return $names;
    }

    /**
     * @return array
     */
    public static function getStatusesWithNames()
    {
        $names = [];

        foreach (self::$statuses as $status) {
            $names[$status] = __('app/model/amazonCredential.statuses.'.$status);
        }

        return $names;
    }

    /**
     * @return string
     */
    public function getStatusNameAttribute()
    {
        return __('app/model/amazonMarketplaces.statuses.'.$this->status);
    }

    /**
     * @return Boolean||null
     */
    public function getActiveAttribute()
    {
        return ! empty($this->access_token_expires_at)
            ? now()->lt($this->access_token_expires_at)
            : null;
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  int  $team_id
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAuthType($query, $type)
    {
        return $query->where('auth_type', $type);
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  int  $team_id
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSuccess($query)
    {
        return $query->where('status', self::AUTH_STATUS_SUCCESS);
    }
}

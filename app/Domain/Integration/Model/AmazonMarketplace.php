<?php

namespace App\Domain\Integration\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AmazonMarketplace extends Model
{
    use HasFactory;

    public const REGION_EU = 'eu'; // Europe (EU)

    public const REGION_NA = 'na'; // North-America (NA)

    public const REGION_FE = 'fe'; // Far East (FE)

    public static $regions = [
        self::REGION_EU,
        self::REGION_NA,
        self::REGION_FE,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'market',
        'market_code',
        'marketplace_id',
        'region',
        'description',
        'seller_url',
        'vendor_url',
        'active',
        'name',
        'domain_name',
        'default_language_code',
        'default_currency_code',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'active' => 'boolean',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function credentials()
    {
        return $this->belongsToMany(AmazonCredential::class, AmazonMarketplaceCredential::class, 'marketplace_id', 'credential_id')->withTimestamps();
    }

    /**
     * @return array
     */
    public static function getRegionsWithNames()
    {
        $names = [];

        foreach (self::$regions as $region) {
            $names[$region] = __('app/model/amazonMarketplaces.regions.'.$region);
        }

        return $names;
    }

    /**
     * @return self
     */
    public static function getByDomainName($domain_name)
    {
        return self::where('domain_name', $domain_name)->first();
    }

    /**
     * @return self
     */
    public static function getByMarketplaceId($marketplace_id)
    {
        return self::where('marketplace_id', $marketplace_id)->first();
    }

    /**
     * @return string
     */
    public function getRegionNameAttribute()
    {
        return __('app/model/amazonMarketplaces.regions.'.$this->region);
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('active', '=', true);
    }
}

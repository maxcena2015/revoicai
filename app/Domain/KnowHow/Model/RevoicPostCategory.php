<?php

namespace App\Domain\KnowHow\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RevoicPostCategory extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name_en',
        'name_de',
        'type',
        'parent_id',
        'order',
        'icon',
    ];

    protected $appends = [
        'name',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'parent_id' => 'integer',
        'order' => 'integer',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function posts()
    {
        return $this->hasMany(RevoicPost::class, 'category_id', 'id');
    }

    /**
     * @return array
     */
    public static function getTabsData()
    {
        $categories = self::all();

        return RevoicPost::getDefaultTypes()->keys()->map(function ($type) use ($categories) {
            return [
                'type' => $type,
                'items' => $categories->where('type', $type)->count(),
            ];
        });
    }

    /**
     * @return string||null
     */
    public function getNameAttribute()
    {
        $name = 'name_'.app()->getLocale();

        return $this->$name ?? null;
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $type
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $type
     * @param  int  $id
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSubCategories($query, $type, $id)
    {
        return $query->type($type)->where('parent_id', $id);
    }
}

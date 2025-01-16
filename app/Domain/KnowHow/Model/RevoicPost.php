<?php

namespace App\Domain\KnowHow\Model;

use App\Domain\User\Model\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class RevoicPost extends Model
{
    use HasFactory;

    public const TYPE_BLOG = 'blog';

    public const TYPE_KNOWLEDGE = 'knowledge';

    /**
     * @var array<int, string>
     */
    public static $posts_types = [
        self::TYPE_BLOG,
        self::TYPE_KNOWLEDGE,
    ];

    public const STORAGE_DIR = 'images/posts/';

    public const STORAGE_DISK = 'public';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title_en',
        'title_de',
        'type',
        'category_id',
        'content_en',
        'content_de',
        'cover_path_en',
        'cover_path_de',
        'create_user_id',
        'is_published',
    ];

    protected $appends = [
        'title',
        'content',
        'cover_en_url',
        'cover_de_url',
        'cover_url',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_published' => 'boolean',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category()
    {
        return $this->belongsTo(RevoicPostCategory::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function createdUser()
    {
        return $this->belongsTo(User::class, 'create_user_id', 'id');
    }

    /**
     * @return string||null
     */
    public function getTitleAttribute()
    {
        $title = 'title_'.app()->getLocale();

        return $this->$title ?? null;
    }

    /**
     * @return string||null
     */
    public function getContentAttribute()
    {
        $content = 'content_'.app()->getLocale();

        return $this->$content ?? null;
    }

    /**
     * @return string||null
     */
    public function getCoverEnUrlAttribute()
    {
        return ! empty($this->cover_path_en) ? Storage::url($this->cover_path_en) : null;
    }

    /**
     * @return string||null
     */
    public function getCoverDeUrlAttribute()
    {
        return ! empty($this->cover_path_de) ? Storage::url($this->cover_path_de) : null;
    }

    /**
     * @return string||null
     */
    public function getCoverUrlAttribute()
    {
        $cover_url = 'cover_'.app()->getLocale().'_url';

        return $this->$cover_url;
    }

    /**
     * @return array
     */
    public static function getTabsData()
    {
        $posts = self::all();

        return RevoicPost::getDefaultTypes()->keys()->map(function ($type) use ($posts) {
            return [
                'type' => $type,
                'items' => $posts->where('type', $type)->count(),
            ];
        });
    }

    /**
     * @return object \Illumintae\support\Collection
     */
    public static function getDefaultTypes()
    {
        return collect(array_fill_keys(self::$posts_types, []))->sortKeys();
    }

    /**
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $type
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePublished($query, $type)
    {
        $query->where('is_published', true);

        return $type == self::TYPE_BLOG
            ? $query->orderBy('created_at', 'desc')->with(['createdUser'])
            : $query;
    }
}

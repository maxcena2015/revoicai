<?php

namespace App\Domain\BlacklistEmail\Model;

use App\Domain\User\Model\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlacklistEmail extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'email',
        'create_user_id',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function createdUser()
    {
        return $this->belongsTo(User::class, 'create_user_id', 'id');
    }

    /**
     * @return array
     */
    public static function getListEmails()
    {
        return self::all()->pluck('email')->toArray();
    }

    /**
     * @return \App\Domain\BlacklistEmail\Mode\BlacklistEmail
     */
    public static function getBlacklistEmailByEmail($email)
    {
        return self::where('email', $email)->first();
    }
}

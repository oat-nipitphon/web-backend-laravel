<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserProfile extends Model
{
    //
    use HasFactory, Notifiable;

    protected $table = 'user_profiles';
    protected $fillable = [
        'id',
        'full_name',
        'birth_day',
        'status', // 'enable' or 'disable'
        'user_key'
    ];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class, 'user_key', 'user_key');
    }

    public function userWallet(): HasOne {
        return $this->hasOne(UserWallet::class, 'user_key', 'user_key');
    }

    public function profileImage(): HasOne {
        return $this->hasOne(ProfileImage::class, 'profile_id', 'id');
    }

    public function profileContacts () : HasMany {
        return $this->hasMany(ProfileContact::class, 'profile_id', 'id');
    }

}

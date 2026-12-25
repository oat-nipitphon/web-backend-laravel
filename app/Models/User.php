<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['username', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected $table = 'users';
    protected $fillable = [
        'id',
        'email',
        'username',
        'password',
        'status_id',
        'user_key', // สร้างจาก data time ใช้เวลาตอนสมัครสมาชิก

    ];

    public function profile(): HasMany {
        return $this->hasMany(UserProfile::class, 'user_key', 'user_key');
    }

    public function userProfile(): HasOne {
        return $this->hasOne(UserProfile::class, 'user_key', 'user_key');
    }

    public function userWallet(): HasOne {
        return $this->hasOne(UserWallet::class, 'user_key', 'user_key');
    }

    public function posts(): HasMany {
        return $this->hasMany(Post::class, 'user_id', 'id');
    }

}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ManagerAccount extends Model
{
    //
    use HasApiTokens, HasFactory, Notifiable;
    protected $table = 'users';
    protected $fillable = [
        'id',
        'email',
        'username',
        'password',
        'status_id',
        'user_key', // สร้างจาก data time ใช้เวลาตอนสมัครสมาชิก

    ];

    public function profile(): HasOne
    {
        return $this->hasOne(ManagerAccountProfile::class, 'user_key', 'user_key');
    }

    public function wallet(): HasOne
    {
        return $this->hasOne(ManagerAccountWallet::class, 'user_key', 'user_key');
    }
}

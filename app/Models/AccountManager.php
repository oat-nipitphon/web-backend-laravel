<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AccountManager extends Model
{
    use HasApiTokens, Notifiable, HasFactory;
    protected $table = 'users';
    protected $fillable = [
        'id',
        'email',
        'username',
        'password',
        'status_id',
        'user_key', // สร้างจาก data time ใช้เวลาตอนสมัครสมาชิก

    ];
}

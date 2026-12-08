<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserStatus extends Model
{
    //
    use HasFactory;
    protected $table = 'user_status';
    protected $fillable = [
        'id',
        'name', // 'enable' or 'disable'
    ];
}

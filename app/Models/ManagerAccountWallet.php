<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ManagerAccountWallet extends Model
{
    //
    use HasApiTokens, HasFactory, Notifiable;
    protected $table = 'user_wallets';
    protected $fillable = [
        'id',
        'point',
        'status', // 'enable' or 'disable'
        'wallet_key', // use user_key random
        'user_key',
    ];
}

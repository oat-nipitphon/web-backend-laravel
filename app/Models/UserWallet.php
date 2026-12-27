<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserWallet extends Model
{
    //
    use HasFactory, Notifiable;

    protected $table = 'user_wallets';
    protected $fillable = [
        'id',
        'point',
        'status', // 'enable' or 'disable'
        'wallet_key', // use user_key random
        'user_key',
    ];

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'user_key', 'user_key');
    }

    public function userProfile(): HasOne
    {
        return $this->hasOne(UserProfile::class, 'user_key', 'user_key');
    }

    public function logTransaction() : HasMany {
        return $this->hasMany(WalletLogTransfer::class, 'wallet_key', 'wallet_key');
    }

}

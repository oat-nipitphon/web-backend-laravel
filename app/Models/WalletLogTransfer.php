<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class WalletLogTransfer extends Model
{
    //
    protected $table = 'wallet_log_transactions';
    protected $fillable = [
        'id',
        'transaction_key',
        'wallet_key',
        'point',
        'type',
        'description'
    ];

    public function userWallet () :HasOne {
        return $this->hasOne(UserWallet::class, 'wallet_key', 'wallet_key');
    }

}

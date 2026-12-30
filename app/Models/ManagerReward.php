<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ManagerReward extends Model
{
    //

    use HasApiTokens, Notifiable, HasFactory;
    protected $table = 'rewards';
    protected $fillable = [
        'name',
        'point',
        'amount',
        'status', // 'active', 'not_active', 'pending'
        'created_at',
        'updated_at'
    ];

    public function rewardImage(): HasOne
    {
        return $this->hasOne(ManagerRewardImage::class, 'reward_id', 'id');
    }
}

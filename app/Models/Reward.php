<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reward extends Model
{
    protected $table = 'rewards';
    protected $fillable = [
        'id',
        'name',
        'point',
        'amount',
        'status',
        'created_at',
        'updated_at'
    ];

    public function rewardImage(): HasOne
    {
        return $this->hasOne(RewardImage::class, 'reward_id', 'id');
    }
}

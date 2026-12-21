<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RewardImage extends Model
{
    protected $table = 'reward_images';
    protected $fillable = [
        'id',
        'reward_id',
        'image_data',
        'image_url',
        'created_at',
        'updated_at'
    ];

    public function reward(): HasOne {
        return $this->hasOne(Reward::class, 'reward_id', 'id');
    }

}

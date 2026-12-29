<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Laravel\Sanctum\HasApiTokens;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;


class ManagerRewardImage extends Model
{
    //
    use HasApiTokens, Notifiable, HasFactory;
    protected $table = 'reward_images';

    protected $fillable = [
        'reward_id',
        'image_data',
        'image_url',
        'created_at',
        'updated_at'
    ];
}

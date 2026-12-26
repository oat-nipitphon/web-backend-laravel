<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PostPop extends Model
{
    use HasApiTokens, Notifiable, HasFactory;
    protected $table = 'post_pops';
    protected $fillable = [
        'id',
        'post_id',
        'user_id',
        'status_pop', // true false
        'created_at',
        'updated_at'
    ];
}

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

class PostManager extends Model
{
    use HasApiTokens, Notifiable, HasFactory;
    protected $table = 'posts';
    protected $fillable = [
        'id',
        'title',
        'content',
        'status',
        'type_id',
        'user_id',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class PostImage extends Model
{
    //
    use HasApiTokens, HasFactory, Notifiable;
    protected $table = ['post_images'];
    protected $fillable = [
        'id',
        'post_id',
        'image_path',
        'image_name',
        'image_url',
        'image_binary',
    ];

    public function posts(): BelongsTo {
        return $this->belongsTo(Post::class, 'post_id', 'id');
    }

    public function post(): HasOne {
        return $this->hasOne(Post::class, 'post_id', 'id');
    }


}

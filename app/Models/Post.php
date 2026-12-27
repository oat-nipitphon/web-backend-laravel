<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Post extends Model
{
    //
    use HasApiTokens, Notifiable, HasFactory;
    protected $table = 'posts';
    protected $fillable = [
        'id',
        'title',
        'content',
        'status', //'public','store','banned'
        'type_id',
        'user_id',
        'created_at',
        'updated_at'
    ];

    public function postTypes(): BelongsTo {
        return $this->belongsTo(PostType::class, 'type_id', 'id')->withDefault();
    }

    public function user(): HasOne {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function users(): BelongsTo {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function postImage(): HasOne {
        return $this->hasOne(PostImage::class, 'post_id', 'id');
    }

    public function postImages(): HasMany {
        return $this->hasMany(PostImage::class, 'post_id', 'id');
    }

    public function postPopLike(): HasMany {
        return $this->hasMany(PostPop::class, 'post_id', 'id');
    }

    public function postPopLikes(): BelongsTo {
        return $this->belongsTo(PostPop::class, 'post_id', 'id');
    }

}

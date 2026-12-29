<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ManagerAccountImage extends Model
{
    //
    use HasFactory, HasApiTokens, Notifiable;

    protected $table = 'profile_images';
    protected $filable = [
        'id',
        'image_path',
        'image_name',
        'image_type',
        'image_url',
        'image_data',
        'profile_id',
    ];
}

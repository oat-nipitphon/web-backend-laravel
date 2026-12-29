<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ManagerAccountProfile extends Model
{
    //
    protected $table = 'user_profiles';
    protected $fillable = [
        'id',
        'full_name',
        'birth_day',
        'status', // 'enable' or 'disable'
        'user_key'
    ];

    public function profileImage(): HasOne
    {
        return $this->hasOne(ManagerAccountImage::class, 'profile_id', 'id');
    }
}

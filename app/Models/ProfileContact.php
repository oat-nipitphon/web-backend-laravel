<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProfileContact extends Model
{
    //
    use HasApiTokens, Notifiable, HasFactory;
    protected $table = 'profile_contacts';
    protected $fillable = [
        'id',
        'profile_id',
        'detail',
        'link',
        'icon_data',
        'created_at',
        'updated_at'
    ];

    public function userProfile(): HasOne {
        return $this->hasOne(UserProfile::class, 'profile_id', 'id');
    }

}

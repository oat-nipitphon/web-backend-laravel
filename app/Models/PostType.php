<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class PostType extends Model
{
    //
    use Notifiable, HasFactory;
    protected $table = 'post_types';
    protected $fillable = [
        'id',
        'name',
        'created_at',
        'updated_at'
    ];



}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class temperature extends Model
{
    protected $fillable = [
        'room_code',
        'user_id',
        'temperature',
        'image',
    ];

}

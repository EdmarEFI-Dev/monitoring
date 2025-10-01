<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class backup extends Model
{
    protected $fillable = [
        'disk_code',
        'user_id',
        'current_size',
        'size_after_backup',
        'image',
    ];
}

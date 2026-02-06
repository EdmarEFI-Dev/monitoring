<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Backup extends Model
{
     use HasFactory;

    protected $fillable = [
    'user_id',
    'drive_name',
    'backup_by',
    'disk_size_before',
    'disk_size_after',
];
}

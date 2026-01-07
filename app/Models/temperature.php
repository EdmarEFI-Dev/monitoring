<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;   

class Temperature extends Model
{
     use HasFactory;

    protected $fillable = ['room_code', 'temperature', 'user_id', 'image_path'];   
}
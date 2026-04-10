<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReceivedItem extends Model
{
    public function procurement()
    {
        return $this->belongsTo(Procurement::class);
    }
}

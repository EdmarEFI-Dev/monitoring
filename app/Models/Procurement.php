<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Procurement extends Model
{
    //

    public function product(){
        return $this->hasOne(Product::class, 'id', 'product_id');
    }
}

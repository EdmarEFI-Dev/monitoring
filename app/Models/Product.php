<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    public function store_house(){
        return $this->hasOne(StoreHouse::class, 'id', 'store_house_id');
    }
    public function brand(){
        return $this->hasOne(Brand::class, 'id','brand_id');
    }
    public function product_category(){
        return $this->hasOne(ProductCategory::class,'id', 'product_cat_id');
    }
    public function user(){
        return $this->hasOne(User::class, 'id','user_id');
    }

}

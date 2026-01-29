<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductCategoryRequest;

class ProductCategoryController extends Controller
{
    //
    public function store(ProductCategoryRequest $request){
        $store = $request->hide_id ? ProductCategory::where('id', $request->hide_id)->first() : new ProductCategory();
        $store->name = strtoupper($request->prod_cat_name);
        $store->save();
        return redirect()->route('actions');
    }
    public function edit($id){
        $fetch = ProductCategory::where('id',$id)->first();
        return redirect()->back()->with('data',$fetch);
    }
}

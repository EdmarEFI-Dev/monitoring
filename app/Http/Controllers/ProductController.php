<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\ProductRequest;

class ProductController extends Controller
{
    //
    public function store(ProductRequest $request){
        $store = $request->hide_id ? Product::where('id',$request->hide_id)->first() : new Product();
        $store->name = strtoupper($request->prod_name);
        $store->description = strtoupper($request->description);
        $store->store_house_id = $request->store_house_id;
        $store->brand_id = $request->brand_id;
        $store->user_id = Auth::id();
        $store->product_cat_id = $request->prod_cat_id;
        $store->save();

    return response()->json(['data' => 'success'],200);
    }
    public function edit($id){
        $product = Product::find($id);
        
        return redirect()->back()->with('fetch_product', $product);
    }
    public function fiter_storage($id){
        session()->put('storage',$id);
        return redirect()->route('module.consumables.index');
    }
    public function fiter_brand($id){
        session()->put('brand',$id);
        return redirect()->route('module.consumables.index');
    }
    public function filter_prod_cat($id){
        session()->put('product_cat',$id);
        return redirect()->route('module.consumables.index');
    }
}

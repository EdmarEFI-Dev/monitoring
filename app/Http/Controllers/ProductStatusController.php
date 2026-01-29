<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductStatusRequest;
use App\Models\ProductStatus;
use Illuminate\Http\Request;

class ProductStatusController extends Controller
{
    //
    public function store(ProductStatusRequest $request){
        $store = $request->hide_id ? ProductStatus::where('id', $request->hide_id)->first() : new ProductStatus();
        $store->name = strtoupper($request->product_status_name);
        $store->save();

        return redirect()->route('actions');
    }
    public function edit($id){
        $fetch = ProductStatus::where('id', $id)->first();

        return redirect()->back()->with('data', $fetch);
    }
}

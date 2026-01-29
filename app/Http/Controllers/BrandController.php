<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use App\Http\Requests\BrandRequest;
use App\Http\Controllers\Controller;

class BrandController extends Controller
{
    //
    public function store(BrandRequest $request){
         $store = $request->hide_id ? Brand::where('id', $request->hide_id)->first() : new Brand();
         $store->name = strtoupper($request->brand_name);
         $store->save();

         return redirect()->route('actions');
    }
    public function edit($id){
        $fetch = Brand::where('id',$id)->first();
        return redirect()->back()->with('data',$fetch);
    }
}

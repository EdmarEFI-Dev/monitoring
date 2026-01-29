<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorageRequest;
use App\Http\Requests\StoreHouseRequest;
use App\Models\StoreHouse;
use Illuminate\Http\Request;

class StoreHouseController extends Controller
{
    //
    public function store(StoreHouseRequest $request){
        $store = $request->hide_id ? StoreHouse::where('id', $request->hide_id)->first() : new StoreHouse();
        $store->name = strtoupper($request->storage_name);
        $store->storage_type_id = $request->storage_type_id;
        $store->rows = $request->storage_row;
        $store->columns = $request->storage_col;
        $store->save();

        return redirect()->route('actions');
    }
    public function edit($id){
        $fetch = StoreHouse::where('id', $id)->first();
        
        return redirect()->back()->with('data',$fetch);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Procurement;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProcurementRequest;

class ProcurementController extends Controller
{
    //
    public function store(ProcurementRequest $request){
        $store = $request->hide_id ? Procurement::where('id', $request->hide_id)->first() : new Procurement();
        $store->prod_cat_id = $request->prod_cat_id;
        $store->brand_id = $request->brand_id;
        $store->product_id = $request->product_id;
        $store->request_qty = $request->rq_qty;
        $store->date_request = date('Y-m-d');
        $store->unit = strtoupper($request->unit);
        $store->save();

        session()->put('procure_cat', '0');
        session()->put('procure_brand', '0');

        return response()->json(['data' => 'success'], 200);
    }
    public function filter_dt_cat($cat, $brand){
        session()->put('procure_cat', $cat);
        session()->put('procure_brand', $brand);
        return redirect()->route('module.consumables.index');
    }
    // public function filter_dt_brand($id){
    //     session()->put('procure_brand', $id);
    //     return redirect()->route('module.consumables.index');
    // }

    public function destroy($id){
        return response()->json(['data' => Procurement::find($id)->delete()], 200);
    }

    public function restore($id){
        return response()->json(['data' => Procurement::withTrashed()->find($id)->restore()], 200);
    }
}

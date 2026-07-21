<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Brand;
use App\Models\backup;
use App\Models\Product;
use App\Models\Storage;
use App\Models\Employee;
use App\Models\StoreHouse;
use App\Models\Consumables;
use App\Models\Procurement;
use App\Models\StorageType;
use App\Models\Temperature;
use Illuminate\Support\Str;
use App\Models\ReceivedItem;
use Illuminate\Http\Request;
use App\Models\ProductStatus;
use App\Facades\EmployeeFacade;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ConsumablesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $main_tab = session("selected_key_tab", "2");
        $user = auth()->user();

        // Employee
        $employee_list = [];
        // Products
        $get_storages = [];
        $get_brands = [];
        $get_prod_cat = [];
        $get_product_stat = [];
        $filter_storage = session('storage', '0');
        $filter_brand = session('brand', '0');
        $filter_product_cat = session('product_cat', '0');
        $get_prod_cat = ProductCategory::get();
        $get_brands = Brand::get();
        // Procurement
        $get_products = [];
        $products = [];
        $check_cat = session('procure_cat', '0');
        $check_brand = session('procure_brand', '0');
        $request_list = [];




        if ($main_tab == 1) {
            $employee_list = EmployeeFacade::getFacadeAccessor($request->type);
        }
        if ($main_tab == 2) {
            $get_storages = StoreHouse::get();
            $get_product_stat = ProductStatus::get();

            $products = Product::when($filter_storage > 0, fn($query) => $query->where('products.store_house_id', $filter_storage))
                ->when($filter_brand > 0, fn($query) => $query->where('products.brand_id', $filter_brand))
                ->when($filter_product_cat > 0, fn($query) => $query->where('products.product_cat_id', $filter_product_cat))
                ->with(['store_house', 'brand', 'product_category', 'user'])->get();

        //    $products->map(function($query){
        //         $query->qty = ReceivedItem::where('product_id',$query->id)->where('product_status_id','!=',4)->sum('qty');
        //         $query->in_used = ReceivedItem::where('product_id',$query->id)->where('product_status_id',3)->sum('qty');
        //         return $query;
        //    });
        // }
            $products->map(function($query){

    $query->qty = ReceivedItem::where('product_id',$query->id)
        ->where('product_status_id','!=',4)
        ->whereHas('procurement', function($q){
            $q->whereNull('deleted_at');
        })
        ->sum('qty');

    $query->in_used = ReceivedItem::where('product_id',$query->id)
        ->where('product_status_id',3)
        ->whereHas('procurement', function($q){
            $q->whereNull('deleted_at');
        })
        ->sum('qty');

    return $query;
});
        }
        if ($main_tab == 3) {
            if ($check_cat > 0 && $check_brand > 0) {
                $get_products = Product::where('product_cat_id', $check_cat)->where('brand_id', $check_brand)->get();
            }

            if ($request->type =='archived') {
                $request_list = Procurement::onlyTrashed()->with('product')->orderBy('id', 'desc')->get();
                
            }else{
                $request_list = Procurement::with('product')->orderBy('id', 'desc')->get();
            }

            $request_list->map(function ($query) {
                $check_items = ReceivedItem::where('procurement_id', $query->id)->first();
                $query->is_received = !$check_items ? true : false;
                return $query;
            });
        }
       
        return view('it_consumables.index', [
            'main_tab' => $main_tab,
            // Employee
            'employee_list' => $employee_list,
            'type' => $request->type,
            // Product
            'get_storages' => $get_storages,
            'get_brands' => $get_brands,
            'get_prod_cat' => $get_prod_cat,
            'get_product_stat' => $get_product_stat,
            'products' => $products,
            'filter_storage' => $filter_storage,
            'filter_brand' => $filter_brand,
            'filter_product_cat' => $filter_product_cat,
            // Procurement
            'check_cat' => $check_cat,
            'check_brand' => $check_brand,
            'get_products' => $get_products,
            'request_list' => $request_list,
            'user' => $user
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id = null)
    {
        $backup = backup::find($id);
        if ($backup) {
            return view('backup.edit', compact('backup'));
        } else {
            return view('backup.edit');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_code' => 'required',
            'temperature' => 'required',
            'image' => 'required|file|mimes:jpg,jpeg,png',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            DB::transaction(function () use ($request) {
                backup::updateOrCreate([
                    'id' => $request->id
                ], [
                    'user_id' => auth()->user()->id,
                    'disk_code' => $request->disk_code,
                    'current_size' => $request->current_size,
                    'size_after_backup' => $request->size_after_backup,
                    'image' => $request->image,
                ]);
            });
        } catch (\Throwable $th) {
            Log::error('Temperature Error', [
                'message' => $th->getMessage(),
                'file' => $th->getFile(),
                'line' => $th->getLine()
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(backup $backup)
    {
        $backup = backup::find($id);
        if ($backup) {
            $backup->delete();
        }
    }
    public function actions()
    {
        $tab_selected = session('selected', '');
        $data_gather = [];
        $storage_type = [];
        if ($tab_selected == '1') {
            $data_gather = StorageType::all();
        } else if ($tab_selected == '2') {
            $storage_type = StorageType::get();
            $data_gather = StoreHouse::select(
                'store_houses.*',
                'storage_types.name as storage_type_name',
            )
                ->leftJoin('storage_types', 'storage_types.id', 'store_houses.storage_type_id')
                ->get();
        } else if ($tab_selected == '3') {
            $data_gather = Brand::get();
        } else if ($tab_selected == '4') {
            $data_gather = ProductStatus::get();
        } else if ($tab_selected == '5') {
            $data_gather = ProductCategory::get();
        } else if ($tab_selected == '6') {
            $data_gather = User::get();
        }
        return view('it_consumables.actions.master_data', compact(
            'tab_selected',
            'data_gather',
            'storage_type'
        ));
    }
    public function store_storage_type(Request $request)
    {
        $request->validate([
            'storage_type' => 'required'
        ], [
            'storage_type.required' => 'Storage Type Name is required'
        ]);

        $id = $request->hide_id;
        $store = $id != null ? StorageType::where('id', $id)->first() : new StorageType();
        $store->name = strtoupper($request->storage_type);
        $store->save();

        return redirect()->route('actions');
    }
    public function select_main_tab($id)
    {
        session()->put('selected_key_tab', $id);
        session()->put('procure_brand', '0');
        session()->put('procure_cat', '0');

        return redirect()->route('module.consumables.index');
    }

    public function sanitize()
    {
        session()->put('procure_cat');
        session()->put('procure_brand');

        return response()->json(['data' => 'success'], 200);
    }






    public function selected_tab($id)
    {
        $seleted_tab = $id;
        session()->put('selected', $seleted_tab);
        return redirect()->route('actions');
    }
    public function edit_stor_type($id)
    {
        $fetch = StorageType::where('id', $id)->first();

        return redirect()->back()->with('data', $fetch);
    }
}

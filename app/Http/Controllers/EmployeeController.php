<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Support\Str;
use App\Models\ReceivedItem;
use Illuminate\Http\Request;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\EmployeeRequest;
use PhpOffice\PhpSpreadsheet\IOFactory;

class EmployeeController extends Controller
{
    //
    public function store(EmployeeRequest $request)
    {
        $store = $request->hide_id ? Employee::where('id', $request->hide_id)->first() : new Employee();
        $store->emp_no = strtoupper($request->emp_no);
        $store->name = strtoupper($request->emp_name);
        $store->save();

        return response()->json(['data' => 'success'], 200);
    }

    public function edit($id)
    {
        return response()->json(['data' => Employee::find($id)], 200);
    }
    public function view_items($id)
    {
        $items = ReceivedItem::select(
            'received_items.*',
            'products.name as product_name',
            'product_statuses.name as status_name',
            'products.product_cat_id as prod_cat'
        )
            ->leftJoin('products', 'products.id', 'received_items.product_id')
            ->leftJoin('product_statuses', 'product_statuses.id', 'received_items.product_status_id')
            ->where('assign_to', $id)->get();

        $items->map(function ($query) {
            $cat = ProductCategory::where('id', $query->prod_cat)->first();
            $query->product_cat = '';
            if (!empty($cat)) {
                $query->product_cat = $cat->name;
            }
            return $query;
        });
        $table = '<table id="itemTable" class="table">';
        $table .= '<tr>';
        $table .= '<th>Product Name</th>';
        $table .= '<th>Category</th>';
        $table .= '<th>Status</th>';
        $table .= '<th>Asset Code</th>';
        $table .= '<th>Serial No</th>';
        $table .= '</tr>';
        foreach ($items as $item) {
            $table .= '<tr>';
            $table .= '<td>' . $item->product_name . '</td>';
            $table .= '<td>' . $item->product_cat . '</td>';
            $table .= '<td>' . $item->status_name . '</td>';
            $table .= '<td>' . $item->asset_code . '</td>';
            $table .= '<td>' . $item->serial_no . '</td>';
            $table .= '</tr>';
        }
        $table .= '</table>';

        return response()->json(['data' => $table], 200);
    }
    public function store_file(Request $request)
    {
        $file = $request->file('file');
        $filename = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        if ($extension != "csv") {
            return response()->json(["err" => "Invalid File Extension"], 400);
        }

        $path = public_path('uploads');

        if (!file_exists($path)) {
            mkdir($path, 0755, true);
        }

        $file->move(public_path('uploads'), $filename);

        $filePath = public_path('uploads/' . $filename);
        $count = 0;
        if (($handle = fopen($filePath, "r")) !== FALSE) {
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                if ($count == 0) {
                    $count++;
                    continue;
                }
                $check = Employee::where('emp_no', $data[0])->exists();
                if ($check) {
                    continue;
                }
                Employee::create([
                    'emp_no' => $data[0],
                    'name' => strtoupper(convert_encoded($data[1]) . ' ' . convert_encoded($data[2])),
                ]);
            }
            fclose($handle);
        }

        if (file_exists($filePath)) {
            unlink($filePath);
        }

        return response()->json(['data' => 'success'], 200);
    }

    public function destroy($id)
    {
        return response()->json(['data' => Employee::find($id)->delete()], 200);
    }

    public function restore($id)
    {
        return response()->json(['data' => Employee::withTrashed()->find($id)->restore()], 200);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Procurement;
use App\Models\ReceivedItem;
use Illuminate\Http\Request;
use App\Models\AssignHistory;
use App\Models\ProductStatus;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ReceivedItemController extends Controller
{
    //
    public function index($id){
        
        $role = auth()->user()->role;

        $data_list = item_receivable($id);

        $employee = Employee::get();

        $statuses = product_status();
       
        return view('it_consumables.assigning.item_list', compact('data_list', 'statuses', 'role','employee'));
    }
    public function get_data($id){
        $item = ReceivedItem::where('id', $id)->first();
        return response()->json(['data' => $item], 200);
    }
    public function store(Request $request){
        $update_procurement = Procurement::where('id', $request->received_id)->first();
        $update_procurement->total_price = floatval($request->total_price);
        $update_procurement->save();
        if($update_procurement){
            for($i=0; $i<$update_procurement->request_qty; $i++){
                $store_item = new ReceivedItem();
                $store_item->product_id = $update_procurement->product_id;
                $store_item->procurement_id = $update_procurement->id;
                $store_item->product_status_id = 1; // Always New
                $store_item->qty = 1;
                $store_item->date_received = now()->format('Y-m-d');;
                $store_item->received_by = Auth::user()->id;
                $store_item->save();
            }  
            return response()->json(['data' => 'success'], 200);     
            
        }
    }
    public function update(Request $request){
        if($request->type_act == 'c'){
            // Change Status Manually
            $update_items =ReceivedItem::where('id', $request->hide_id)->first();
            $update_items->product_status_id = $request->select_status;
            $update_items->save();

            return response()->json(['data' => 'success'], 200);
        }
        
        $check_items = ReceivedItem::where('id', $request->hide_id)->first();

        if(!empty($check_items)){
            $update_items =ReceivedItem::where('id', $request->hide_id)->first();

            $update_items->product_status_id = $check_items->product_status_id == 1 && $request->assign_to =='' ? 1 : 3;
            $update_items->asset_code = $request->asset_code;
            $update_items->serial_no = $request->serial_no;
            $update_items->assign_to = $request->assign_to;
            $update_items->assigned_by = Auth::user()->id;
            $update_items->save();
        }

        $check_assign = AssignHistory::where('rec_item_id', $update_items->id)->first();
        $pass =true;
        if(!empty($check_assign)){
            if($check_assign->emp_id == $request->assign_to){
                $pass = false;
            }
        }
        
        if($request->assign_to != '' && $pass){
            $store_assign = new AssignHistory();
            $store_assign->rec_item_id = $check_items->id;
            $store_assign->emp_id = strtoupper($request->assign_to);
            $store_assign->assign_date = now()->format('Y-m-d');;
            $store_assign->save();
        }

        return response()->json(['data' => 'success'], 200);
    }
    public function history($id){
        $logs = AssignHistory::select(
            'assign_histories.*',
            'employees.name as assign_name'
        )
        ->leftJoin('employees', 'employees.id', 'assign_histories.emp_id')
        ->where('rec_item_id',$id)->orderBy('id', 'desc')->get();
        
        $table = '<table id="logTable" class="table">';
            $table .='<tr>';
                $table .='<th>Assign Name</th>';
                $table .='<th>Assign Date</th>';
            $table .='</tr>';
            foreach($logs as $log){
                $table .='<tr>';
                    $table .= '<td>'.$log->assign_name.'</td>';
                    $table .= '<td>'.$log->assign_date.'</td>';
                $table .='</tr>';
            }
        $table .='</table>';

        return response()->json(['data' => $table],200);
    }
}

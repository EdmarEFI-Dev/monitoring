<?php

use App\Models\ReceivedItem;
use App\Models\AssignHistory;
use App\Models\ProductStatus;

if (! function_exists('format_price')) {
    function format_price($amount)
    {
        return '$' . number_format($amount, 2);
    }
}
function date_formated($date){
    return date('Y-m-d', strtotime($date));
}

function product_status(){
    $statuses = ProductStatus::get();
    return $statuses;
}
function item_receivable($id){
    return ReceivedItem::select(
            'received_items.*',
            'product_statuses.name as product_status',
            'products.name as product_name',
            'employees.name as assign_to',
            'users.name as user_name' 
        )
        ->leftJoin('employees', 'employees.id', 'received_items.assign_to')
        ->leftJoin('products', 'products.id','received_items.product_id')
        ->leftJoin('product_statuses', 'product_statuses.id', 'received_items.product_status_id')
        ->leftJoin('users','users.id','received_items.assigned_by')
        ->where('product_id', $id)->orderBy('received_items.id', 'desc')->get()
        ->map(function($query) use ($id){
            $assign_date = AssignHistory::where('rec_item_id', $query->id)->orderBy('id', 'Desc')->first();
            $query->date_assigned = '';
            if(!empty($assign_date)){
                $query->date_assigned = $assign_date->assign_date;
            }
            return $query;
        });
}
function convert_encoded($str){
    $original = $str;
    $encoding = mb_detect_encoding($original, 'UTF-8, ISO-8859-1, Windows-1252', true);
    return mb_convert_encoding($original, 'UTF-8', $encoding);
}
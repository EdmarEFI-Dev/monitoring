<?php

namespace App\Facades;

use App\Models\Employee;
use Illuminate\Support\Facades\Facade;

class EmployeeFacade extends Facade
{

    public static function getFacadeAccessor($type = null)
    {
        $employee_list = [];
        if ($type == 'archived') {
            $employee_list = Employee::onlyTrashed()->get();
        } else {
            $employee_list = Employee::get();
        }
        return $employee_list;
    }
}

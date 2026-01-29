<?php

namespace App\Facades;

use App\Models\Employee;
use Illuminate\Support\Facades\Facade;

class EmployeeFacade extends Facade
{
    
    public static function getFacadeAccessor()
    {
       $employee_list = Employee::get();
        
        return $employee_list;
    }
}
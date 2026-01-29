<?php

namespace App\Services;

use App\Models\Employee;

class EmployeeService
{
    public function getEmployeeData()
    {
        // Employee
        $employee_list = Employee::get();
        
        return $employee_list;
    }
}
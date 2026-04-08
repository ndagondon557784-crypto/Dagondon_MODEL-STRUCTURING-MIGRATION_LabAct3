<?php

namespace App\Http\Controllers;

use App\Models\Employee;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with(['job','department','dependents'])->get();
        return view('employees', compact('employees'));
    }
}

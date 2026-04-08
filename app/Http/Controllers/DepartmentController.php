<?php

namespace App\Http\Controllers;

use App\Models\Department;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with(['location','employees'])->get();
        return view('departments', compact('departments'));
    }
}

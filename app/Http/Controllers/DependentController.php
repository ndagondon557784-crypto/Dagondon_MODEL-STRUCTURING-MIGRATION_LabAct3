<?php

namespace App\Http\Controllers;

use App\Models\Dependent;

class DependentController extends Controller
{
    public function index()
    {
        $dependents = Dependent::with('employee')->get();
        return view('dependents', compact('dependents'));
    }
}

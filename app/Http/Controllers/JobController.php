<?php

namespace App\Http\Controllers;

use App\Models\Job;

class JobController extends Controller
{
    public function index()
    {
        $jobs = Job::with('employees')->get();
        return view('jobs', compact('jobs'));
    }
}

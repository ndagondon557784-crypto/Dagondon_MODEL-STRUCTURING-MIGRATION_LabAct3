<?php

namespace App\Http\Controllers;

use App\Models\Region;

class RegionController extends Controller
{
    public function index()
    {
        $regions = Region::with('countries')->get();
        return view('regions', compact('regions'));
    }
}

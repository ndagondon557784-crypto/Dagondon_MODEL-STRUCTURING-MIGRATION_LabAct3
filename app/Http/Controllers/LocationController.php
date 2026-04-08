<?php

namespace App\Http\Controllers;

use App\Models\Location;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::with(['country','departments'])->get();
        return view('locations', compact('locations'));
    }
}

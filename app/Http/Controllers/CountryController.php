<?php

namespace App\Http\Controllers;

use App\Models\Country;

class CountryController extends Controller
{
    public function index()
    {
        $countries = Country::with(['region','locations'])->get();
        return view('countries', compact('countries'));
    }
}

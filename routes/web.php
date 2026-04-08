<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DependentController;

// Regions
Route::get('/regions', [RegionController::class, 'index'])->name('regions.index');

// Countries
Route::get('/countries', [CountryController::class, 'index'])->name('countries.index');

// Locations
Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');

// Departments
Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');

// Jobs
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');

// Employees
Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');

// Dependents
Route::get('/dependents', [DependentController::class, 'index'])->name('dependents.index');

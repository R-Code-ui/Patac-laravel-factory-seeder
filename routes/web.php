<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\VehicleController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');

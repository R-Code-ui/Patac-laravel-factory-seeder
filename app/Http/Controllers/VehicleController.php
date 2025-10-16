<?php
namespace App\Http\Controllers;

use App\Models\Vehicle;

class VehicleController extends Controller
{
    public function index()
    {
        // Get vehicles and their employees (if you want)
        $vehicles = Vehicle::with('employees.department')->get();

        return view('vehicles.index', compact('vehicles'));
    }
}

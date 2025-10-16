<?php
namespace App\Http\Controllers;

use App\Models\Department;

class DepartmentController extends Controller
{
    public function index()
    {
        // Load departments with their employees
        $departments = Department::with('employees.vehicle')->get();

        return view('departments.index', compact('departments'));
    }
}

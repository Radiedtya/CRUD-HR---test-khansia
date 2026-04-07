<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Pekerjaan;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::latest()->get();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $jobs = Pekerjaan::latest()->get();
        $departments = Department::latest()->get();
        return view('employees.create', compact('jobs','departments'));
    }

    public function store(Request $request)
    {
        Employee::create($request->all());
        return redirect('/employees')->with('success', 'Employee created successfully.');
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        $jobs = Pekerjaan::latest()->get();
        $departments = Department::latest()->get();
        return view('employees.edit', compact('employee','jobs','departments'));
    }

    public function update(Request $request, $id)
    {
        Employee::findOrFail($id)->update($request->all());
        return redirect('/employees')->with('success', 'Employee updated successfully.');
    }

    public function destroy($id)
    {
        Employee::destroy($id);
        return redirect('/employees')->with('success', 'Employee deleted successfully.');
    }
}
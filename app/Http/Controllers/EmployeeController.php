<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    // Display all employees
    public function index()
    {
        $employees = Employee::orderBy('id', 'desc')->paginate(10);
        return view('employees.index', compact('employees'));
    }

    // Show form to create new employee
    public function create()
    {
        $departments = ['Accounting','HR','IT','Marketing','Sales'];
        return view('employees.create', compact('departments'));
    }

    // Store new employee in DB
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|unique:employees,employee_id|max:50',
            'full_name' => 'required|max:255',
            'department' => 'required',
            'email' => 'required|email|unique:employees,email',
            'contact_number' => 'nullable|max:20',
            'job_title' => 'nullable|max:100',
        ]);

        Employee::create($validated);

        return redirect()->route('employees.index')
                         ->with('success','Employee added successfully.');
    }

    // Show single employee (optional)
    public function show(Employee $employee)
    {
        return view('employees.show', compact('employee'));
    }

    // Show form to edit employee
    public function edit(Employee $employee)
    {
        $departments = ['Accounting','HR','IT','Marketing','Sales'];
        return view('employees.edit', compact('employee','departments'));
    }

    // Update employee data
    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'employee_id' => 'required|max:50|unique:employees,employee_id,'.$employee->id,
            'full_name' => 'required|max:255',
            'department' => 'required',
            'email' => 'required|email|unique:employees,email,'.$employee->id,
            'contact_number' => 'nullable|max:20',
            'job_title' => 'nullable|max:100',
        ]);

        $employee->update($validated);

        return redirect()->route('employees.index')
                         ->with('success','Employee updated successfully.');
    }

    // Delete employee
    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')
                         ->with('success','Employee deleted successfully.');
    }
}

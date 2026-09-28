<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
class Employeecontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::all();
        return view("ListEmployee", compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("createEmployee");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'eno' => 'required|integer|unique:employees,eno',
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'department' => 'required|string|max:255',
            'Email' => 'required|email|unique:employees,Email',
            'Dob' => 'required|date',
            'gender' => 'required|in:M,F',
            'salary' => 'required|numeric',
            'joining_date' => 'required|date',
            'status' => 'required|in:active,Inactive',
        ]);
        $employees = Employee::create([
            'eno' => $request->eno,
            'name' => $request->name,
            'designation' => $request->designation,
            'department' => $request->department,
            'Email' => $request->Email,
            'Dob' => $request->Dob,
            'gender' => $request->gender,
            'salary' => $request->salary,
            'joining_date' => $request->joining_date,
            'status' => $request->status
        ]);
        return redirect()->route('employees.index')->with("Success", "Employee Created SuccessFully");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $employees = Employee::find('id');
        return view("ListEmployee", compact('employees'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $employee = Employee::find($id);
        return view("EditEmployee", compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'eno' => 'required|integer|unique:employees,eno,' . $id,
            'name' => 'required|string',
            'designation' => 'required',
            'department' => 'required',
            'Email' => 'required|email',
            'Dob' => 'required|date',
            'gender' => 'required|in:M,F',
            'salary' => 'required|numeric',
            'joining_date' => 'required|date',
            'status' => 'required|in:active,Inactive',
        ]);

        $employee = Employee::find($id);

        $employee->update([
            'eno' => $request->eno,
            'name' => $request->name,
            'designation' => $request->designation,
            'department' => $request->department,
            'Email' => $request->Email,
            'Dob' => $request->Dob,
            'gender' => $request->gender,
            'salary' => $request->salary,
            'joining_date' => $request->joining_date,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('employees.index')
            ->with('Success', 'Employee Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employees = Employee::find($id);
        $employees->delete();
        return redirect()->route('employees.index', compact('employees'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::latest()->paginate(10);
        return view("employee.index", compact("employees"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("employee.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "kode"    => "required|string|max:50|unique:employees,kode",
            "nama"    => "required|string|max:255",
            "alamat"  => "nullable|string",
            "telp"    => "required|string|max:20",
            "jabatan" => "required|string|max:100",
        ]);
        Employee::create($validated);

        return redirect()->route("employees.index")->with("success", "Employee berhasil ditambahkan!");
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        return view("employee.show", compact("employee"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        return view("employee.edit", compact("employee"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            "kode"    => "required|string|max:50|unique:employees,kode," . $employee->id,
            "nama"    => "required|string|max:255",
            "alamat"  => "nullable|string",
            "telp"    => "required|string|max:20",
            "jabatan" => "required|string|max:100",
        ]);
        $employee->update($validated);

        return redirect()->route("employees.index")->with("success", "Employee berhasil diperbarui!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route("employees.index")->with("success", "Employee berhasil dihapus!");
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $department = Department::all();
        return  view('departments.index', compact('department'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return  view('departments.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Department::create([
            'name' => $request->name,
        ]);
        return redirect()->route('departments.index')->with('success', 'Department Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Department $department)
    {
        // dd($department->teachers);
        return view('departments.show', compact('department'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Department $department)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = Department::findorFail($id);
        $data->update([
            'name' => $request->name,
        ]);
        return redirect()->back()->with('success', 'Department Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Department::destroy($id);
        return redirect()->back()->with('success', 'Department Deleted🔴 Sucessfully.');
    }
}

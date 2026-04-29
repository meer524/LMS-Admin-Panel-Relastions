<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers_data = Teacher::with('subjects')->get();     # one-to-many
        $departmentData = Department::all();
        // return $teachers_data;

        // $teacher = Teacher::find(2);     # many-to-many
        // return $teacher->subjects;

        // Get all subjects for checkboxes (many-to-many) in update modal
        $subjects_data = Subject::all(); 
        return view('teachers.index', compact('teachers_data', 'subjects_data', 'departmentData'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // For showing teachers list (if needed elsewhere in the view)
        $teachers_data = Teacher::with('subjects')->get();     # one-to-many

        // For department dropdown
        $department_data = Department::all(); 

        // Get all subjects for checkboxes (many-to-many)
        $subjects_data = Subject::all();
        return view("teachers.addUser", compact('teachers_data', 'subjects_data', 'department_data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    # First, create the teacher
    $teacher = Teacher::create([
        'name' => $request->name,
        'email' => $request->email,
        'department_id' => $request->department_id,
    ]);
    
    # Then attach selected subjects (many-to-many)
    if ($request->has('subjects')) {
        $teacher->subjects()->attach($request->subjects);
    }
    return redirect()->route('teachers.index')->with('status', 'New Teacher Added Successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Teacher $teacher)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = Teacher::findOrFail($id);
        $data->update([
            'name' => $request->name,
            'email' => $request->email,
            'department_id' => $request->department_id,
        ]);

        # Then sync selected subjects (many-to-many)
        if ($request->has('subjects')) {
        $data->subjects()->sync($request->subjects);
        }

        return redirect()->route('teachers.index')->with('status', 'Teacher Updated Sucessfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Teacher::destroy($id);
        return redirect()->route('teachers.index')->with('status', 'Teacher Deleted🔴 Sucessfully.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {        
         $student =Student::with('course.subjects')->get();
        //  return $student->course->subjects[0]->name;
        $courses_data = Course::all();

        return  view('students.index',compact('student', 'courses_data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses_data = Course::all();

        return  view('students.create', compact('courses_data'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    Student::create([
        'name' => $request->name,
        'email' => $request->email,
        'course_id' => $request->course_id
    ]);
    return redirect()->route('students.index')->with('success','Student Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    { 
        $data = Student::findorFail($id);
        $data->update([
            'name' => $request->name,
            'email' => $request->email,
            'course_id' => $request->course_id
        ]);
        return redirect()->back()->with('success','Data Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = Student::findorFail($id);
        $data->delete();
        return redirect()->back()->with('success','Data Deleted Successfully');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Subject;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $course = Course::with('subjects')->get();
        // Get all subjects for checkboxes
        $subjects_data = Subject::all();
        return  view('courses.index', compact('course', 'subjects_data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get all subjects for checkboxes
        $subjects_data = Subject::all();
        return  view('courses.create', compact('subjects_data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $course = Course::create([
            'name' => $request->name,
        ]);

        # Then attach selected subjects (many-to-many)
        if ($request->has('subjects')) {
            $course->subjects()->attach($request->subjects);
        }

        return redirect()->route('courses.index')->with('success', 'Course Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(course $course)
    {
        // dd($course->students);
        return view('courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = Course::findorFail($id);
        $data->update([
            'name' => $request->name,
        ]);

        # Then sync selected subjects (many-to-many)
        if ($request->has('subjects')) {
            $data->subjects()->sync($request->subjects);
        }
        return redirect()->back()->with('success', 'Course Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Course::destroy($id);
        return redirect()->back()->with('success', 'Course Deleted🔴 Sucessfully.');
    }
}

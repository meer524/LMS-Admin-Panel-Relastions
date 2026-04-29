<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subject = Subject::all();
        return  view('subjects.index', compact('subject'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return  view('subjects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Subject::create([
            'name' => $request->name,
        ]);
        return redirect()->route('subjects.index')->with('success', 'Subject Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Subject $subject)
    {
        // dd($subject->teachers);
        return view('subjects.show', compact('subject'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subject $subject)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = Subject::findorFail($id);
        $data->update([
            'name' => $request->name,
        ]);
        return redirect()->back()->with('success', 'Subject Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Subject::destroy($id);
        return redirect()->back()->with('success', 'Subject Deleted🔴 Sucessfully.');
    }
}

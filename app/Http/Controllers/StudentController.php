<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;    // <--- THIS LINE IS CRITICAL

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // 1. Get all students from the database
        // (Note: ensure you have a Student model, otherwise use a placeholder for now)
        $students = \App\Models\Student::all(); 
        
        // 2. Pass the data to the view
        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Creates the view for the "Add Student" page
        return view('students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validate the incoming data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email', // Added email validation
            'course' => 'required|string|max:255',
            'year_level' => 'required|string|max:50',
        ]);

        // 2. Create the new student using the valid data
        Student::create($validatedData);

        // 3. Redirect back to the student list
        return redirect()->route('students.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Logic to show a single student
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Creates the view for the "Edit Student" page
        return view('students.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Logic to update data will go here later
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Logic to delete data will go here later
    }
}
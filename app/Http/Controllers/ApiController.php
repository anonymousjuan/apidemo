<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //return 'index working';

        $students = Student::all();

        return response()->json($students);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $student = Student::create([
            'name'  => $request->name,
            'section' => $request->section,
            'year'   => $request->year,
        ]);

        return response()->json($student, 201);
    }
    

    /**
     * Display the specified resource.
     */
   public function show(string $id)
{
    // Find the student by ID
    $student = Student::find($id);

    if (!$student) {
        // Return 404 if not found
        return response()->json([
            'message' => 'Student not found'
        ], 404);
    }

    // Return the found student as JSON
    return response()->json($student);
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $student = Student::find($id);

    if (!$student) {
        return response()->json([
            'message' => 'Student not found'
        ], 404);
    }

    $student->delete();

    return response()->json([
        'message' => 'Student deleted successfully'
    ], 200);
    }

    public function deleteById(Request $request)
{
    $request->validate([
        'student_id' => 'required|integer'
    ]);

    $student = Student::find($request->student_id);

    if (!$student) {
        return back()->with('message', 'Student not found');
    }

    $student->delete();

    return back()->with('message', "Student ID {$request->student_id} deleted successfully!");
}
}

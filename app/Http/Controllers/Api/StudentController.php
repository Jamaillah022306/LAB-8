<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // GET all students
    public function index()
    {
        return response()->json(Student::all(), 200);
    }

    // POST create student
    public function store(Request $request)
    {
        $student = Student::create($request->all());
        return response()->json([
            'message' => 'Student created successfully.',
            'data' => $student
        ], 201);
    }

    // GET one student
    public function show($id)
    {
        $student = Student::find($id);
        if (!$student) {
            return response()->json(['message' => 'Student not found.'], 404);
        }
        return response()->json($student, 200);
    }

    // PUT update student
    public function update(Request $request, $id)
    {
        $student = Student::find($id);
        if (!$student) {
            return response()->json(['message' => 'Student not found.'], 404);
        }
        $student->update($request->all());
        return response()->json([
            'message' => 'Student updated successfully.',
            'data' => $student
        ], 200);
    }

    // DELETE student
    public function destroy($id)
    {
        $student = Student::find($id);
        if (!$student) {
            return response()->json(['message' => 'Student not found.'], 404);
        }
        $student->delete();
        return response()->json(['message' => 'Student deleted successfully.'], 200);
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    // 🔹 FIXED: INDEX METHOD
    public function index()
    {
        $grades = Grade::with([
            'enrollment.student',
            'enrollment.course'
        ])->get();

        return view('grades.index', compact('grades'));
    }

    // 🔹 CREATE FORM
    public function create()
{
    $enrollments = Enrollment::with(['student', 'course'])->get();
    return view('grades.create', compact('enrollments'));
}


    // 🔹 STORE GRADE + REMARKS
    public function store(Request $request)
    {
        $request->validate([
            'enrollment_id' => 'required|exists:enrollments,enrollment_id',
            'grade' => 'required|numeric|min:0|max:100',
        ]);

        $remarks = $request->grade >= 75 ? 'Passed' : 'Failed';

        Grade::create([
            'enrollment_id' => $request->enrollment_id,
            'grade' => $request->grade,
            'remarks' => $remarks,
        ]);

        return redirect()->route('grades.index')
            ->with('success', 'Grade added successfully.');
    }
}

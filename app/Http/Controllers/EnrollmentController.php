<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Program;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['student', 'program'])->get();
        return view('enrollments.index', compact('enrollments'));
    }

    public function create()
{
    $students = Student::select('student_id', 'first_name', 'last_name')->get();
    $programs = Program::select('program_id', 'program_name')->get();

    return view('enrollments.create', compact('students', 'programs'));
}

    public function store(Request $request)
{
    $request->validate([
    'student_id' => 'required|exists:students,student_id',
    'program_id' => 'required|exists:programs,program_id',
    'semester'   => 'required|string|max:100',
    'academic_year' => 'required|string|max:20',
]);


    Enrollment::create($request->all());

    return redirect()->route('enrollments.index')
        ->with('success', 'Enrollment created successfully');
}

    public function show(Enrollment $enrollment)
    {
        $enrollment->load(['student.contact', 'program', 'grades.course']);
        return view('enrollments.show', compact('enrollment'));
    }

    public function edit(Enrollment $enrollment)
    {
        $students = Student::all();
        $programs = Program::all();
        return view('enrollments.edit', compact('enrollment', 'students', 'programs'));
    }

    public function update(Request $request, Enrollment $enrollment)
{
    $request->validate([
    'student_id' => 'required|exists:students,student_id',
    'program_id' => 'required|exists:programs,program_id',
    'semester'   => 'required|string|max:100',
    'academic_year' => 'required|string|max:20',
]);


    $enrollment->update($request->all());

    return redirect()->route('enrollments.index')
        ->with('success', 'Enrollment updated successfully');
}

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()->route('enrollments.index')
                         ->with('success', 'Enrollment deleted successfully');
    }
}
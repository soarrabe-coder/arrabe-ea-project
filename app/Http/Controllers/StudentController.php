<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Contact;
use App\Models\Program;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
{
    $students = Student::with(['program', 'contact'])->get();
    return view('students.index', compact('students'));
}

    public function create()
{
    $programs = Program::all();
    return view('students.create', compact('programs'));
}

    public function store(Request $request)
{
    $request->validate([
        'first_name'      => 'required',
        'last_name'       => 'required',
        'date_of_birth'   => 'required|date',
        'gender'          => 'required',
        'program_id'      => 'required|exists:programs,program_id',
        'date_enrolled'   => 'required|date',
        'status'          => 'required',
    ]);

    // Create student
    $student = Student::create($request->all());

    // Get first course under the selected program
    $course = Course::where('program_id', $student->program_id)->first();

    // Auto-create enrollment
    if ($course) {
        Enrollment::create([
            'student_id'     => $student->student_id,
            'course_id'      => $course->course_id,
            'semester'       => '1st Semester',
            'academic_year'  => '2024-2025',
            'date_enrolled'  => now(),
        ]);
    }

    return redirect()->route('students.index')
                     ->with('success', 'Student successfully added and enrolled!');
}

    public function show(Student $student)
    {
        $student->load('contact');
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $student->load('contact');
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:contacts,email,' . optional($student->contact)->id,
            'phone_number' => 'required',
        ]);

        $student->update($request->only([
            'first_name', 'last_name', 'middle_name', 'birth_date', 'gender', 'status'
        ]));

        $student->contact()->updateOrCreate(
            ['student_id' => $student->id],
            $request->only(['email', 'phone_number', 'address'])
        );

        return redirect()->route('students.index')->with('success', 'Student updated!');
    }

    public function destroy(Student $student)
    {
        $student->contact()->delete();
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted!');
    }
}
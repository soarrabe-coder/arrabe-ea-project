<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Program;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('program')->get();
        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        $programs = Program::all();
        return view('courses.create', compact('programs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_code' => 'required|string|unique:courses,course_code',
            'course_name' => 'required|string|max:255',
            'units'       => 'required|integer|min:1',
            'program_id'  => 'required|exists:programs,id',
        ]);

        Course::create($request->all());

        return redirect()->route('courses.index')
                         ->with('success', 'Course added successfully');
    }

    public function show(Course $course)
    {
        $course->load('program');
        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        $programs = Program::all();
        return view('courses.edit', compact('course', 'programs'));
    }

    public function update(Request $request, Course $course)
    {
        $request->validate([
            'course_code' => 'required|string|unique:courses,course_code,' . $course->id,
            'course_name' => 'required|string|max:255',
            'units'       => 'required|integer|min:1',
            'program_id'  => 'required|exists:programs,id',
        ]);

        $course->update($request->all());

        return redirect()->route('courses.index')
                         ->with('success', 'Course updated successfully');
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()->route('courses.index')
                         ->with('success', 'Course deleted successfully');
    }
}
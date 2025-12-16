@extends('layouts.app')

@section('content')
<h2>New Enrollment</h2>

<form method="POST" action="{{ route('enrollments.store') }}">
@csrf

<select name="student_id" class="form-control mb-2" required>
    <option value="">Select Student</option>
    @foreach($students as $student)
        <option value="{{ $student->student_id }}">
            {{ $student->first_name }} {{ $student->last_name }}
        </option>
    @endforeach
</select>


<select name="program_id" class="form-control mb-2" required>
    <option value="">Select Program</option>
    @foreach($programs as $program)
        <option value="{{ $program->program_id }}">
            {{ $program->program_name }}
        </option>
    @endforeach
</select>

<input name="semester" class="form-control mb-2" placeholder="Semester" required>

<input name="year" type="number" class="form-control mb-2" placeholder="Academic Year" required>

<button class="btn btn-success">Save</button>
</form>
@endsection

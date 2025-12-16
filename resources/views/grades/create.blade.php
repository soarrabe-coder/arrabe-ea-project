@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Add Grade</h4>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('grades.store') }}">
@csrf

<select name="enrollment_id" class="form-control mb-2" required>
    <option value="">-- Select Student Enrollment --</option>
    @foreach($enrollments as $enrollment)
        <option value="{{ $enrollment->enrollment_id }}">
            {{ $enrollment->student->first_name }}
            {{ $enrollment->student->last_name }} —
            {{ $enrollment->course->course_name }}
        </option>
    @endforeach
</select>

<input name="grade" class="form-control mb-2" placeholder="Enter Grade" required>

<button class="btn btn-success">Save Grade</button>
</form>

                </div>

            </div>

        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-body">
        <h3 class="text-center mb-4">Official Transcript</h3>

        <p><strong>Student:</strong> {{ $student->first_name }} {{ $student->last_name }}</p>
        <p><strong>Program:</strong> {{ $student->program->program_name }}</p>
        <p><strong>Date Generated:</strong> {{ $transcript->generated_date }}</p>

        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Units</th>
                    <th>Grade</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                @foreach($enrollments as $enrollment)
                    @if($enrollment->grade)
                    <tr>
                        <td>{{ $enrollment->course->course_name }}</td>
                        <td>{{ $enrollment->course->units }}</td>
                        <td>{{ $enrollment->grade->grade }}</td>
                        <td>{{ $enrollment->grade->remarks }}</td>
                    </tr>
                    @endif
                @endforeach
            </tbody>
        </table>

        <h4 class="text-end mt-3">
            Cumulative GPA: <strong>{{ $gpa }}</strong>
        </h4>
    </div>
</div>
@endsection

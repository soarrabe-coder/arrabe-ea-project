@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h2>Grades</h2>
        <a href="{{ route('grades.create') }}" class="btn btn-success">
            + Add Grade
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Student</th>
                <th>Course</th>
                <th>Semester</th>
                <th>Grade</th>
                <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            @forelse($grades as $grade)
                <tr>
                    <td>
                        {{ $grade->enrollment->student->first_name }}
                        {{ $grade->enrollment->student->last_name }}
                    </td>
                    <td>{{ $grade->enrollment->course->course_name }}</td>
                    <td>{{ $grade->enrollment->semester }}</td>
                    <td>{{ $grade->grade }}</td>
                    <td>
                        <span class="badge
                            {{ $grade->remarks === 'Passed' ? 'bg-success' : 'bg-danger' }}">
                            {{ $grade->remarks }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        No grades found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

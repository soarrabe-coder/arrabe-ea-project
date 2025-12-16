@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h2 class="text-white">Students</h2>
        <a href="{{ route('students.create') }}" class="btn btn-success">
            + Add Student
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body p-0">
            <table class="table table-striped table-bordered mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Gender</th>
                        <th>Program</th>
                        <th>Date Enrolled</th>
                        <th>Status</th>
                        <th width="200">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($students as $student)
                    <tr>
                        <td>{{ $student->student_id }}</td>
                        <td>
                            {{ $student->first_name }}
                            {{ $student->last_name }}
                        </td>
                        <td>{{ $student->gender }}</td>
                        <td>
                            {{ $student->program->program_name ?? 'N/A' }}
                        </td>
                        <td>{{ $student->date_enrolled }}</td>
                        <td>
                            <span class="badge bg-success">
                                {{ $student->status }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('students.show', $student->student_id) }}"
                               class="btn btn-sm btn-primary">
                               View
                            </a>

                            <a href="{{ route('students.edit', $student->student_id) }}"
                               class="btn btn-sm btn-warning">
                               Edit
                            </a>

                            <form action="{{ route('students.destroy', $student->student_id) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('Delete this student?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                        No students found.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection


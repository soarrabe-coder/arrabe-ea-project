@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Add Student</h3>

    <form method="POST" action="{{ route('students.store') }}">
        @csrf

        {{-- First Name --}}
        <input type="text"
               name="first_name"
               class="form-control mb-2"
               placeholder="First Name"
               required>

        {{-- Last Name --}}
        <input type="text"
               name="last_name"
               class="form-control mb-2"
               placeholder="Last Name"
               required>

        {{-- Date of Birth --}}
        <input type="date"
               name="date_of_birth"
               class="form-control mb-2"
               required>

        {{-- Gender --}}
        <select name="gender"
                class="form-control mb-2"
                required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>

        {{-- Program --}}
        <select name="program_id"
                class="form-control mb-2"
                required>
            <option value="">Select Program</option>
            @foreach($programs as $program)
                <option value="{{ $program->program_id }}">
                    {{ $program->program_name }}
                </option>
            @endforeach
        </select>

        {{-- Date Enrolled --}}
        <input type="date"
               name="date_enrolled"
               class="form-control mb-2"
               required>

        {{-- Submit --}}
        <button class="btn btn-success">
            Save Student
        </button>
    </form>
</div>
@endsection

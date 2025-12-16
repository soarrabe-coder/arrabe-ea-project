@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="text-center my-5">
            <h1 class="display-5 text-primary">Welcome, {{ Auth::user()->name }}!</h1>
            <p class="lead">You are now logged into the Student Information System</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <h4>Students</h4>
                        <p>Manage student records and contact information</p>
                        <a href="{{ route('students.index') }}" class="btn btn-primary">Go to Students</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <h4>Enrollment & Grades</h4>
                        <p>Enroll students and record grades</p>
                        <a href="{{ route('enrollments.index') }}" class="btn btn-success">View Enrollments</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body text-center">
                        <h4>Programs & Courses</h4>
                        <p>Manage academic offerings</p>
                        <a href="{{ route('programs.index') }}" class="btn btn-info text-white">View Programs</a>
                    </div>
                </div>
            </div>
        </div>

 </div>
</div>
@endsection
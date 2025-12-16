@extends('layouts.app')

@section('content')
<h2>Edit Course</h2>
<form method="POST" action="{{ route('courses.update', $course) }}">
@csrf
@method('PUT')
<input name="course_name" value="{{ $course->course_name }}" class="form-control mb-2">
<button class="btn btn-success">Update</button>
</form>
@endsection

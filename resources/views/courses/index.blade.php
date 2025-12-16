@extends('layouts.app')

@section('content')
<h2>Courses</h2>
<a href="{{ route('courses.create') }}" class="btn btn-primary mb-3">Add Course</a>

<table class="table table-bordered">
@foreach($courses as $course)
<tr>
    <td>{{ $course->course_code }}</td>
    <td>{{ $course->course_name }}</td>
</tr>
@endforeach
</table>
@endsection

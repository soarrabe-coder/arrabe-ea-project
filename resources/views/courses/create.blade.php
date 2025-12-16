@extends('layouts.app')

@section('content')
<h2>Add Course</h2>

<form method="POST" action="{{ route('courses.store') }}">
@csrf
<input name="course_code" class="form-control mb-2" placeholder="Code">
<input name="course_name" class="form-control mb-2" placeholder="Name">
<input name="units" type="number" class="form-control mb-2">
<select name="program_id" class="form-control mb-2">
@foreach($programs as $program)
<option value="{{ $program->id }}">{{ $program->program_name }}</option>
@endforeach
</select>
<button class="btn btn-success">Save</button>
</form>
@endsection

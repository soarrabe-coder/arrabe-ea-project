@extends('layouts.app')

@section('content')
<h2>Edit Program</h2>
<form method="POST" action="{{ route('programs.update', $program) }}">
@csrf
@method('PUT')
<input name="program_name" value="{{ $program->program_name }}" class="form-control mb-2">
<input name="department" value="{{ $program->department }}" class="form-control mb-2">
<button class="btn btn-success">Update</button>
</form>
@endsection

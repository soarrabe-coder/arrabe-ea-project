@extends('layouts.app')

@section('content')
<h2>Edit Student</h2>

<form method="POST" action="{{ route('students.update', $student) }}">
    @csrf
    @method('PUT')

    <input name="first_name" value="{{ $student->first_name }}" class="form-control mb-2">
    <input name="last_name" value="{{ $student->last_name }}" class="form-control mb-2">

    <button class="btn btn-success">Update</button>
</form>
@endsection

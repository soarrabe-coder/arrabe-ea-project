@extends('layouts.app')

@section('content')
<h2>Add Program</h2>

<form method="POST" action="{{ route('programs.store') }}">
@csrf
<input name="program_name" class="form-control mb-2" placeholder="Program Name">
<input name="department" class="form-control mb-2" placeholder="Department">
<textarea name="description" class="form-control mb-2"></textarea>
<button class="btn btn-success">Save</button>
</form>
@endsection

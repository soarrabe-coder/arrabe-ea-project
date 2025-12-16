@extends('layouts.app')

@section('content')
<h2>Programs</h2>
<a href="{{ route('programs.create') }}" class="btn btn-primary mb-3">Add Program</a>

<table class="table table-bordered">
@foreach($programs as $program)
<tr>
    <td>{{ $program->program_name }}</td>
    <td>{{ $program->department }}</td>
</tr>
@endforeach
</table>
@endsection

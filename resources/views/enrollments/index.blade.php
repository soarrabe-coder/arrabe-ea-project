@extends('layouts.app')

@section('content')
<h2>Enrollments</h2>
<a href="{{ route('enrollments.create') }}" class="btn btn-primary mb-3">Enroll Student</a>

<table class="table table-bordered">
@foreach($enrollments as $enrollment)
<tr>
    <td>{{ $enrollment->student->first_name }}</td>
    <td>{{ $enrollment->program->program_name }}</td>
</tr>
@endforeach
</table>
@endsection

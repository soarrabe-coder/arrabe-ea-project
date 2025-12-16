@extends('layouts.app')

@section('content')
<h2>Student Details</h2>
<p>Name: {{ $student->first_name }} {{ $student->last_name }}</p>
<p>Email: {{ $student->contact->email ?? '' }}</p>
@endsection

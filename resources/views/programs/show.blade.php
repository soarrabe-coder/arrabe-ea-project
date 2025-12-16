@extends('layouts.app')

@section('content')
<h2>{{ $program->program_name }}</h2>
<p>{{ $program->description }}</p>
@endsection

@extends('layouts.app')

@section('content')

<h1>Student Details</h1>

<p>Name: {{ $student->name }}</p>
<p>Email: {{ $student->email }}</p>
<p>Course: {{ $student->course }}</p>
<p>Age: {{ $student->age }}</p>
<p>Mentor: {{ $student->mentor?->name ?? 'None' }}</p>

<h3>Mentees</h3>

@forelse($student->mentees as $mentee)
<p>{{ $mentee->name }}</p>
@empty
<p>No mentees assigned.</p>
@endforelse

<a href="{{ route('students.index') }}">Back</a>
<a href="{{ route('students.edit', $student) }}">Edit</a>

@endsection
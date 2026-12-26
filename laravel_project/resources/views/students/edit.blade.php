@extends('layouts.app')

@section('content')

<h1>Edit Student</h1>

<form action="{{ route('students.update', $student) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ old('name', $student->name) }}">
    @error('name') <p>{{ $message }}</p> @enderror

    <input type="email" name="email" value="{{ old('email', $student->email) }}">
    @error('email') <p>{{ $message }}</p> @enderror

    <input type="text" name="course" value="{{ old('course', $student->course) }}">
    @error('course') <p>{{ $message }}</p> @enderror

    <input type="number" name="age" value="{{ old('age', $student->age) }}">
    @error('age') <p>{{ $message }}</p> @enderror

    <select name="mentor_id">
        <option value="">No Mentor</option>
        @foreach($mentors as $mentor)
        <option value="{{ $mentor->id }}"
            @selected(old('mentor_id', $student->mentor_id) == $mentor->id)>
            {{ $mentor->name }}
        </option>
        @endforeach
    </select>

    <button type="submit">Update Student</button>
</form>

<a href="{{ route('students.index') }}">Back</a>

@endsection
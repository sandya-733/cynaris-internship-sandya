@extends('layouts.app')

@section('content')

<h1>Add Student</h1>

@if($errors->any())
@foreach($errors->all() as $error)
<p style="color:red">{{ $error }}</p>
@endforeach
@endif

<form action="{{ route('students.store') }}" method="POST">
    @csrf

    <p>
        <input type="text" name="name" placeholder="Student Name" value="{{ old('name') }}" required>
    </p>

    <p>
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
    </p>

    <p>
        <input type="text" name="course" placeholder="Course" value="{{ old('course') }}" required>
    </p>

    <p>
        <input type="number" name="age" placeholder="Age" value="{{ old('age') }}" required>
    </p>

    <p>
        <select name="mentor_id">
            <option value="">No Mentor</option>
            @foreach($mentors as $mentor)
            <option value="{{ $mentor->id }}">{{ $mentor->name }}</option>
            @endforeach
        </select>
    </p>

    <button type="submit">Save Student</button>
</form>

<a href="{{ route('students.index') }}">Back</a>

@endsection
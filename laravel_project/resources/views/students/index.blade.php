@extends('layouts.app')

@section('content')

<h1>Student Management</h1>

<a href="{{ route('students.create') }}">Add Student</a>

@if(session('success'))
<p style="color: green">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="10">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Age</th>
        <th>Actions</th>
    </tr>

    @foreach($students as $student)
    <tr>
        <td>{{ $student->name }}</td>
        <td>{{ $student->email }}</td>
        <td>{{ $student->course }}</td>
        <td>{{ $student->age }}</td>
        <td>
            <a href="{{ route('students.show', $student) }}">View</a>
            <a href="{{ route('students.edit', $student) }}">Edit</a>

            <form action="{{ route('students.destroy', $student) }}"
                method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection
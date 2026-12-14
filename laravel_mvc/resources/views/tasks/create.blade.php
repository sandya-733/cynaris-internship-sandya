@extends('layouts.app')

@section('content')

    <h2>Create New Task</h2>

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        <label>Title:</label>
        <input type="text" name="title" value="{{ old('title') }}">
        @error('title')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <label>Description:</label>
        <textarea name="description">{{ old('description') }}</textarea>

        <br><br>

        <label>Status:</label>
        <select name="status">
            <option value="pending">Pending</option>
            <option value="completed">Completed</option>
        </select>

        <br><br>

        <button type="submit">Save Task</button>
    </form>

    <a href="{{ route('tasks.index') }}">Back</a>

@endsection
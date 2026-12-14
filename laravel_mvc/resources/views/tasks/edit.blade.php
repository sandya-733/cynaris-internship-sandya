@extends('layouts.app')

@section('content')

    <h2>Edit Task</h2>

    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Title:</label>
        <input type="text" name="title" value="{{ old('title', $task->title) }}">
        @error('title')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <label>Description:</label>
        <textarea name="description">{{ old('description', $task->description) }}</textarea>

        <br><br>

        <label>Status:</label>
        <select name="status">
            <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
        </select>

        <br><br>

        <button type="submit">Update Task</button>
    </form>

    <a href="{{ route('tasks.index') }}">Back</a>

@endsection
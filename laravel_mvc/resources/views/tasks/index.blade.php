@extends('layouts.app')

@section('content')

    <h2>All Tasks</h2>

    <a href="{{ route('tasks.create') }}">Add New Task</a>

    @foreach ($tasks as $task)
        <div>
            <h3>{{ $task->title }}</h3>
            <p>{{ $task->description }}</p>
            <p>Status: {{ $task->status }}</p>

            <a href="{{ route('tasks.show', $task->id) }}">View</a>
            <a href="{{ route('tasks.edit', $task->id) }}">Edit</a>

            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </div>
        <hr>
    @endforeach

@endsection
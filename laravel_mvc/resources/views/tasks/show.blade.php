@extends('layouts.app')

@section('content')

    <h2>Task Details</h2>

    <h3>{{ $task->title }}</h3>
    <p>{{ $task->description }}</p>
    <p>Status: {{ $task->status }}</p>

    <a href="{{ route('tasks.index') }}">Back to Tasks</a>

@endsection
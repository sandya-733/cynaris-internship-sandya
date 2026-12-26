@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Create Post</h1>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <label>Title</label>
        <input type="text" name="title" value="{{ old('title') }}">
        @error('title')
        <p>{{ $message }}</p>
        @enderror

        <br><br>

        <label>Content</label>
        <textarea name="body">{{ old('body') }}</textarea>
        @error('body')
        <p>{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Save Post</button>
    </form>

    <a href="{{ route('posts.index') }}">Back to Posts</a>
</div>
@endsection
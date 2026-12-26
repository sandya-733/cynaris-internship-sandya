@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Post</h1>

    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Title</label>
        <input type="text" name="title" value="{{ old('title', $post->title) }}">
        @error('title')
        <p>{{ $message }}</p>
        @enderror

        <br><br>

        <label>Content</label>
        <textarea name="body">{{ old('body', $post->body) }}</textarea>
        @error('body')
        <p>{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Update Post</button>
    </form>

    <a href="{{ route('posts.index') }}">Back to Posts</a>
</div>
@endsection
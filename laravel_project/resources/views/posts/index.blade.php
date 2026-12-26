@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Blog Posts</h1>

    <a href="{{ route('posts.create') }}">Create New Post</a>

    @if(session('success'))
    <p>{{ session('success') }}</p>
    @endif

    @forelse($posts as $post)
    <div style="padding: 15px; margin: 15px 0; border: 1px solid #ddd;">
        <h2>{{ $post->title }}</h2>
        <p>{{ $post->body }}</p>

        <a href="{{ route('posts.edit', $post) }}">Edit</a>

        <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Delete this post?')">Delete</button>
        </form>
    </div>
    @empty
    <p>No posts available.</p>
    @endforelse

    {{ $posts->links() }}
</div>
@endsection
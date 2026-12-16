<!DOCTYPE html>
<html>
<head>
    <title>Blog Posts</title>
    <style>
    svg {
        width: 20px;
        height: 20px;
    }
</style>
</head>
<body>
    <h1>Blog Posts</h1>

    <a href="{{ route('posts.create') }}">Create New Post</a>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @foreach($posts as $post)
        <h2>{{ $post->title }}</h2>
        <p>{{ $post->content }}</p>

        <a href="{{ route('posts.edit', $post) }}">Edit</a>

        <form action="{{ route('posts.destroy', $post) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    @endforeach

    {{ $posts->links() }}
</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
</head>
<body>
    <h1>Edit Post</h1>

    <form action="{{ route('posts.update', $post) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Title:</label>
        <input type="text" name="title" value="{{ old('title', $post->title) }}">

        @error('title')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Content:</label>
        <textarea name="content">{{ old('content', $post->content) }}</textarea>

        @error('content')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Update Post</button>
    </form>

    <a href="{{ route('posts.index') }}">Back to Posts</a>
</body>
</html>
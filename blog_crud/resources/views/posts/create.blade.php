<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
</head>
<body>
    <h1>Create New Post</h1>

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf

        <label>Title:</label>
        <input type="text" name="title" value="{{ old('title') }}">

        @error('title')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Content:</label>
        <textarea name="content">{{ old('content') }}</textarea>

        @error('content')
            <p style="color:red">{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Save Post</button>
    </form>

    <a href="{{ route('posts.index') }}">Back to Posts</a>
</body>
</html>
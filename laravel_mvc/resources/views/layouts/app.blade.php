<!DOCTYPE html>
<html>
<head>
    <title>Task Manager</title>
</head>
<body>
    <h1>Task Manager</h1>

    <nav>
        <a href="{{ route('tasks.index') }}">Home</a>
        <a href="{{ route('tasks.create') }}">Add Task</a>
    </nav>

    <hr>

    @yield('content')
</body>
</html>
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Http\Resources\TaskResource;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // GET: Display all tasks
    public function index()
    {
        return TaskResource::collection(Task::all());
    }

    // POST: Create a new task
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:pending,completed',
        ]);

        $task = Task::create($validated);

        return (new TaskResource($task))
            ->response()
            ->setStatusCode(201);
    }

    // GET: Display a single task
    public function show(Task $task)
    {
        return new TaskResource($task);
    }

    // PUT: Update a task
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:pending,completed',
        ]);

        $task->update($validated);

        return new TaskResource($task);
    }

    // DELETE: Delete a task
    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json([
            'message' => 'Task deleted successfully'
        ], 200);
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Http\Requests\TaskRequest;

class TaskController extends Controller
{
    // Get all tasks
    public function index()
    {
        $tasks = Task::all();
        return response()->json([
            'status' => true,
            'message' => 'success',
            'data' => $tasks
        ]);
    }

    // Single task
    public function show($id)
    {
        $task = Task::find($id);
        if (!$task) {
            return response()->json(['status' => false, 'message' => 'Task not found'], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'success',
            'data' => $task
        ]);
    }

    // Add task
    public function store(TaskRequest $request)
    {
        $task = Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'is_completed' => $request->is_completed ?? false,
            'due_date' => $request->due_date,
            'user_id' => auth()->id()
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Task created successfully',
            'data' => $task
        ], 201);
    }

    // Edit task
    public function update(TaskRequest $request, $id)
    {
        $task = Task::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if (!$task) {
            return response()->json([
                'status' => false,
                'message' => 'Task not found',
            ], 404);
        }

        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'is_completed' => $request->is_completed ?? $task->is_completed,
            'due_date' => $request->due_date,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Task updated successfully',
            'data' => $task,
        ]);
    }

    // Delete task
    public function destroy($id)
    {
        $task = Task::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if (!$task) {
            return response()->json([
                'status' => false,
                'message' => 'Task not found',
            ], 404);
        }

        $task->delete();
        return response()->json([
            'status' => true,
            'message' => 'Task deleted successfully',
        ]);
    }

    // Toggle task completion
    public function toggleComplete(Task $task)
    {
        if ($task->user_id !== auth()->id()) {
            return response()->json(['status' => false, 'message' => 'Unauthorized'], 403);
        }

        $task->is_completed = !$task->is_completed;
        $task->save();

        return response()->json([
            'status' => true,
            'message' => 'Task status updated',
            'task' => $task
        ]);
    }

    // Get completed tasks
    public function completedTasks()
    {
        $tasks = Task::where('user_id', auth()->id())
            ->where('is_completed', true)
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Completed tasks',
            'data' => $tasks
        ]);
    }
}

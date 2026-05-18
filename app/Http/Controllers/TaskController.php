<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function dashboard()
    {
        $tasksCount = Task::where('user_id', auth()->id())->count();

        return view('dashboard', compact('tasksCount'));
    }

    public function index()
    {
        $tasks = Task::where('user_id', auth()->id())->get();

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'due_date' => 'nullable|date',
        ]);

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'user_id' => auth()->id(),
        ]);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully');
    }
    public function edit(Task $task)
{
    return view('tasks.edit', compact('task'));
}

public function update(Request $request, Task $task)
{
    $request->validate([
        'title' => 'required|max:255',
        'due_date' => 'nullable|date',
    ]);

    $task->update([
        'title' => $request->title,
        'description' => $request->description,
        'due_date' => $request->due_date,
    ]);

    return redirect()
        ->route('tasks.index')
        ->with('success', 'Task updated successfully');
}

public function destroy(Task $task)
{
    $task->delete();

    return redirect()
        ->route('tasks.index')
        ->with('success', 'Task deleted successfully');
}

public function complete(Task $task)
{
    $task->update([
        'is_completed' => true
    ]);

    return redirect()
        ->route('tasks.index')
        ->with('success', 'Task marked as completed');
}
}
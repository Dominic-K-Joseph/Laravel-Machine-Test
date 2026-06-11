<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Models\User;
use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct(private TaskService $taskService)
    {
        $this->authorizeResource(Task::class, 'task');
    }

    public function index(Request $request)
    {
        $tasks = $this->taskService->getAll($request->only('status', 'priority', 'search'));
        $users = User::select('id', 'name')->get();
        return view('tasks.index', compact('tasks', 'users'));
    }

    public function create()
    {
        $users = User::select('id', 'name')->get();
        return view('tasks.create', compact('users'));
    }

    public function store(StoreTaskRequest $request)
    {
        $this->taskService->store($request->validated());
        return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
    }

    public function show(Task $task)
    {
        $task->load(['assignee', 'creator']);
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $users = User::select('id', 'name')->get();
        return view('tasks.edit', compact('task', 'users'));
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->taskService->update($task->id, $request->validated());
        return redirect()->route('tasks.show', $task)->with('success', 'Task updated successfully!');
    }

    public function destroy(Task $task)
    {
        $this->taskService->delete($task->id);
        return redirect()->route('tasks.index')->with('success', 'Task moved to trash!');
    }

    public function generateAI(Task $task)
    {
        $this->authorize('generateAI', $task);
        $this->taskService->generateAI($task->id);
        return back()->with('success', 'AI summary generated!');
    }

    // Trash page — show all soft deleted tasks
    public function trashed()
    {
        $tasks = $this->taskService->getTrashed();
        return view('tasks.trashed', compact('tasks'));
    }

    // Restore soft deleted task
    public function restore(int $id)
    {
        $this->taskService->restore($id);
        return redirect()->route('tasks.trashed')->with('success', 'Task restored successfully!');
    }

    // Permanently delete
    public function forceDelete(int $id)
    {
        $this->taskService->forceDelete($id);
        return redirect()->route('tasks.trashed')->with('success', 'Task permanently deleted!');
    }
}
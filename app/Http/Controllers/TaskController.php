<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\Tag;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    
    public function index(Project $project)
    {
        /** @var User $user */
        $user = Auth::user();

        $isProjectOwner = $project->user_id === $user->id;

        $query = $project->tasks()
            ->with(['assignee', 'tags']);

        // Project owners can see all tasks.
        // Assignees can only see tasks assigned to them.
        if (!$isProjectOwner) {
            $query->where('assigned_to', $user->id);
        }

        $tasks = $query
            ->latest()
            ->paginate(10);

        return view('tasks.index', compact('project', 'tasks'));
    }

    public function create(Project $project)
    {
        Gate::authorize('update', $project);

        $users = User::all();
        $tags = Tag::all();

        return view('tasks.create', compact('project', 'users', 'tags'));
    }

    public function store(\App\Http\Requests\StoreTaskRequest $request, Project $project)
    {
        Gate::authorize('update', $project);

        $validated = $request->validated();

        $tagIds = $validated['tags'] ?? [];
        unset($validated['tags']);

        $task = $project->tasks()->create($validated);

        $task->tags()->sync($tagIds);

        return redirect()
            ->route('projects.tasks.index', $project)
            ->with('success', 'Task created successfully.');
    }

    public function show(Project $project, Task $task)
    {
        Gate::authorize('view', $task);

        $task->load(['assignee', 'tags']);

        return view('tasks.show', compact('project', 'task'));
    }

    public function edit(Project $project, Task $task)
    {
        Gate::authorize('update', $task);

        $users = User::all();
        $tags = Tag::all();

        $task->load('tags');

        return view('tasks.edit', compact('project', 'task', 'users', 'tags'));
    }

    public function update(
        \App\Http\Requests\UpdateTaskRequest $request,
        Project $project,
        Task $task
    ) {
        Gate::authorize('update', $task);

        $validated = $request->validated();

        $tagIds = $validated['tags'] ?? [];
        unset($validated['tags']);

        $task->update($validated);
        $task->tags()->sync($tagIds);

        return redirect()
            ->route('projects.tasks.index', $project)
            ->with('success', 'Task updated successfully.');
    }

    public function destroy(Project $project, Task $task)
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return redirect()
            ->route('projects.tasks.index', $project)
            ->with('success', 'Task deleted successfully.');
    }

    public function updateStatus(
        Request $request,
        Project $project,
        Task $task
    ) {
        abort_unless($task->project_id === $project->id, 404);

        Gate::authorize('updateStatus', $task);

        $validated = $request->validate([
            'status' => ['required', 'in:todo,in_progress,done'],
        ]);

        $task->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('projects.tasks.show', [$project, $task])
            ->with('success', 'Task status updated successfully.');
    }

    public function myTasks(Request $request)
    {
        $user = Auth::user();

        if (!$user instanceof User) {
            abort(401);
        }

        $query = $user->assignedTasks()
            ->with(['project', 'tags'])
            ->latest();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Search by task title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $tasks = $query->paginate(10)->withQueryString();

        return view('tasks.my', compact('tasks'));
    }
}
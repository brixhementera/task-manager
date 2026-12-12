
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">
                    Projects / {{ $project->name }}
                </p>

                <h2 class="text-2xl font-semibold tracking-tight text-slate-900">
                    Project Tasks
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Manage and track tasks for {{ $project->name }}.
                </p>
            </div>

            <a href="{{ route('projects.tasks.create', $project) }}"
               class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-700 transition">
                + Create Task
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">

        <!-- Success Message -->
        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <!-- Task Summary -->
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="text-base font-semibold text-slate-900">
                    All Tasks
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    {{ $tasks->total() }} {{ Str::plural('task', $tasks->total()) }} in this project
                </p>
            </div>

            <a href="{{ route('projects.show', $project) }}"
               class="text-sm font-medium text-slate-600 hover:text-slate-900">
                Back to Project Overview
            </a>
        </div>

        <!-- Tasks Table -->
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            @if ($tasks->isEmpty())

                <div class="px-6 py-16 text-center">
                    <h3 class="text-base font-semibold text-slate-900">
                        No tasks found
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Start organizing this project by creating your first task.
                    </p>

                    <a href="{{ route('projects.tasks.create', $project) }}"
                       class="mt-5 inline-flex items-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700 transition">
                        Create First Task
                    </a>
                </div>

            @else

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">

                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Task
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Assignee
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Status
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Priority
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Due Date
                                </th>

                                <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @foreach ($tasks as $task)
                                <tr class="hover:bg-slate-50 transition">

                                    <td class="px-6 py-4">
                                        <span class="text-sm font-semibold text-slate-900">
                                            {{ $task->title }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-sm text-slate-600">
                                        {{ $task->assignee?->name ?? 'Unassigned' }}
                                    </td>

                                    <td class="px-6 py-4">
                                        @php
                                            $statusClasses = match ($task->status) {
                                                'done' => 'bg-green-50 text-green-700',
                                                'in_progress' => 'bg-blue-50 text-blue-700',
                                                default => 'bg-slate-100 text-slate-700',
                                            };
                                        @endphp

                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClasses }}">
                                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        @php
                                            $priorityClasses = match ($task->priority) {
                                                'high' => 'bg-red-50 text-red-700',
                                                'medium' => 'bg-amber-50 text-amber-700',
                                                default => 'bg-slate-100 text-slate-700',
                                            };
                                        @endphp

                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $priorityClasses }}">
                                            {{ ucfirst($task->priority) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-sm text-slate-600">
                                        @if ($task->due_date)
                                            {{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}
                                        @else
                                            <span class="text-slate-400">No due date</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-end gap-3 text-sm font-medium">

                                            <a href="{{ route('projects.tasks.show', [$project, $task]) }}"
                                               class="text-slate-600 hover:text-slate-900">
                                                View
                                            </a>

                                            <a href="{{ route('projects.tasks.edit', [$project, $task]) }}"
                                               class="text-indigo-600 hover:text-indigo-800">
                                                Edit
                                            </a>

                                            <form action="{{ route('projects.tasks.destroy', [$project, $task]) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this task?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="text-red-600 hover:text-red-800">
                                                    Delete
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $tasks->links() }}
                </div>

            @endif

        </div>

    </div>
</x-app-layout>

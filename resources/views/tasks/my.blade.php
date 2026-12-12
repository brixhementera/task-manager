
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-slate-500">Workspace</p>

            <h2 class="text-2xl font-semibold tracking-tight text-slate-900">
                My Tasks
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                View and track all tasks assigned to you.
            </p>
        </div>
    </x-slot>

    <div class="space-y-6">

        <!-- Filters and Search -->
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-6 py-5">
                <h3 class="text-base font-semibold text-slate-900">
                    Find Tasks
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Search and filter your assigned tasks.
                </p>
            </div>

            <form method="GET" action="{{ route('tasks.my') }}"
                  class="grid grid-cols-1 gap-4 p-6 md:grid-cols-2 lg:grid-cols-4">

                <div>
                    <label for="search" class="block text-sm font-semibold text-slate-800">
                        Search
                    </label>

                    <input
                        id="search"
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search task title..."
                        class="mt-2 block w-full rounded-lg border border-slate-300 bg-white text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-slate-500 focus:ring-slate-500"
                    >
                </div>

                <div>
                    <label for="status" class="block text-sm font-semibold text-slate-800">
                        Status
                    </label>

                    <select
                        id="status"
                        name="status"
                        class="mt-2 block w-full rounded-lg border border-slate-300 bg-white text-sm text-slate-900 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                    >
                        <option value="">All Statuses</option>
                        <option value="todo" {{ request('status') == 'todo' ? 'selected' : '' }}>To Do</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>Done</option>
                    </select>
                </div>

                <div>
                    <label for="priority" class="block text-sm font-semibold text-slate-800">
                        Priority
                    </label>

                    <select
                        id="priority"
                        name="priority"
                        class="mt-2 block w-full rounded-lg border border-slate-300 bg-white text-sm text-slate-900 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                    >
                        <option value="">All Priorities</option>
                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit"
                            class="inline-flex flex-1 items-center justify-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700 transition">
                        Filter
                    </button>

                    <a href="{{ route('tasks.my') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Reset
                    </a>
                </div>

            </form>
        </div>

        <!-- Tasks Table -->
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-6 py-5">
                <h3 class="text-base font-semibold text-slate-900">
                    Tasks Assigned to Me
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Your current task assignments.
                </p>
            </div>

            @if ($tasks->count())

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">

                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Task</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Project</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Priority</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Due Date</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 bg-white">

                            @foreach ($tasks as $task)
                                <tr class="hover:bg-slate-50 transition">

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="text-sm font-semibold text-slate-900">
                                            {{ $task->title }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                        {{ $task->project->name }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if ($task->status === 'done')
                                            <span class="inline-flex rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700">
                                                Completed
                                            </span>
                                        @elseif ($task->status === 'in_progress')
                                            <span class="inline-flex rounded-full bg-blue-100 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                                In Progress
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                                To Do
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if ($task->priority === 'high')
                                            <span class="inline-flex rounded-full bg-red-100 px-2.5 py-1 text-xs font-semibold text-red-700">
                                                High
                                            </span>
                                        @elseif ($task->priority === 'medium')
                                            <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                                Medium
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">
                                                Low
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                        {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M d, Y') : 'No due date' }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <a href="{{ route('projects.tasks.show', [$task->project, $task]) }}"
                                           class="text-sm font-semibold text-slate-700 hover:text-slate-950 hover:underline">
                                            View Details
                                        </a>
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $tasks->links() }}
                </div>

            @else

                <div class="px-6 py-16 text-center">
                    <h3 class="text-base font-semibold text-slate-900">
                        No tasks found
                    </h3>

                    <p class="mt-2 text-sm text-slate-500">
                        You don't have any assigned tasks matching your filters.
                    </p>

                    <a href="{{ route('tasks.my') }}"
                       class="mt-4 inline-flex items-center text-sm font-semibold text-slate-700 hover:text-slate-950 hover:underline">
                        Clear filters
                    </a>
                </div>

            @endif

        </div>

    </div>
</x-app-layout>

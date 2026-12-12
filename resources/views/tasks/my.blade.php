
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            My Tasks
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-semibold mb-6 text-gray-800 dark:text-gray-200">
                    Tasks Assigned to Me
                </h3>

                <!-- Filters and Search -->
                <form method="GET" action="{{ route('tasks.my') }}"
                      class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search task title..."
                        class="rounded-md border-gray-300 shadow-sm"
                    >

                    <select name="status" class="rounded-md border-gray-300 shadow-sm">
                        <option value="">All Statuses</option>
                        <option value="todo" {{ request('status') == 'todo' ? 'selected' : '' }}>To Do</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>Done</option>
                    </select>

                    <select name="priority" class="rounded-md border-gray-300 shadow-sm">
                        <option value="">All Priorities</option>
                        <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                    </select>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Filter
                        </button>

                        <a href="{{ route('tasks.my') }}"
                           class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                            Reset
                        </a>
                    </div>
                </form>

                <!-- Tasks Table -->
                @if ($tasks->count())
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">

                            <thead>
                                <tr>
                                    <th class="px-4 py-3 text-left">Task</th>
                                    <th class="px-4 py-3 text-left">Project</th>
                                    <th class="px-4 py-3 text-left">Status</th>
                                    <th class="px-4 py-3 text-left">Priority</th>
                                    <th class="px-4 py-3 text-left">Due Date</th>
                                    <th class="px-4 py-3 text-left">Actions</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                                @foreach ($tasks as $task)
                                    <tr>
                                        <td class="px-4 py-3">
                                            {{ $task->title }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $task->project->name }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ ucfirst($task->priority) }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $task->due_date ?? 'No due date' }}
                                        </td>

                                        <td class="px-4 py-3">
                                            <a href="{{ route('projects.tasks.show', [$task->project, $task]) }}"
                                               class="text-blue-600 hover:underline">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $tasks->links() }}
                    </div>

                @else
                    <p class="text-gray-600 dark:text-gray-300">
                        You don't have any assigned tasks matching your filters.
                    </p>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Tasks - {{ $project->name }}
            </h2>

            <a href="{{ route('projects.tasks.create', $project) }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                Create Task
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if ($tasks->isEmpty())
                    <p class="text-gray-600">
                        No tasks found in this project.
                    </p>
                @else
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left">Title</th>
                                <th class="px-4 py-2 text-left">Assignee</th>
                                <th class="px-4 py-2 text-left">Status</th>
                                <th class="px-4 py-2 text-left">Priority</th>
                                <th class="px-4 py-2 text-left">Due Date</th>
                                <th class="px-4 py-2 text-left">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @foreach ($tasks as $task)
                                <tr>
                                    <td class="px-4 py-3">
                                        {{ $task->title }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $task->assignee?->name ?? 'Unassigned' }}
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
                                        <a href="{{ route('projects.tasks.show', [$project, $task]) }}"
                                           class="text-blue-600 hover:underline">
                                            View
                                        </a>

                                        <a href="{{ route('projects.tasks.edit', [$project, $task]) }}"
                                           class="ml-2 text-green-600 hover:underline">
                                            Edit
                                        </a>

                                        <form action="{{ route('projects.tasks.destroy', [$project, $task]) }}"
                                            method="POST"
                                            class="inline"
                                            onsubmit="return confirm('Are you sure you want to delete this task?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="ml-2 text-red-600 hover:underline">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $tasks->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
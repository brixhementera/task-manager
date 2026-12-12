<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ $project->name }}
            </h2>

            <a href="{{ route('projects.index') }}"
               class="text-indigo-600 hover:text-indigo-800">
                Back to Projects
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                    Project Details
                </h3>

                <div class="mt-4 space-y-3 text-gray-700 dark:text-gray-300">

                    <p>
                        <strong>Project Name:</strong>
                        {{ $project->name }}
                    </p>

                    <p>
                        <strong>Description:</strong>
                        {{ $project->description ?? 'No description provided.' }}
                    </p>

                    <p>
                        <strong>Deadline:</strong>
                        {{ $project->deadline ?? 'No deadline' }}
                    </p>

                    <div class="mt-6">
                        <a href="{{ route('projects.tasks.index', $project) }}"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            View Project Tasks
                        </a>
                    </div>

                    <p>
                        <strong>Total Tasks:</strong>
                        {{ $project->tasks->count() }}
                    </p>

                    <p>
                        <strong>Completed Tasks:</strong>
                        {{ $project->tasks->where('status', 'done')->count() }}
                    </p>

                </div>

                <div class="mt-8">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                        Project Tasks
                    </h3>

                    @if ($project->tasks->isEmpty())
                        <p class="mt-3 text-gray-600 dark:text-gray-300">
                            No tasks have been added to this project yet.
                        </p>
                    @else
                        <div class="mt-4 overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">

                                <thead>
                                    <tr>
                                        <th class="px-4 py-3 text-left">Task</th>
                                        <th class="px-4 py-3 text-left">Assignee</th>
                                        <th class="px-4 py-3 text-left">Status</th>
                                        <th class="px-4 py-3 text-left">Priority</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                                    @foreach ($project->tasks as $task)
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
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('My Projects') }}
            </h2>

            <a href="{{ route('projects.create') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md">
                Create Project
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg overflow-hidden">

                <div class="p-6 text-gray-900 dark:text-gray-100">

                    @if (session('success'))
                        <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($projects->isEmpty())
                        <p class="text-gray-600 dark:text-gray-300">
                            You don't have any projects yet.
                        </p>
                    @else

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">

                                <thead>
                                    <tr>
                                        <th class="px-4 py-3 text-left">Project Name</th>
                                        <th class="px-4 py-3 text-left">Deadline</th>
                                        <th class="px-4 py-3 text-left">Total Tasks</th>
                                        <th class="px-4 py-3 text-left">Completed Tasks</th>
                                        <th class="px-4 py-3 text-left">Actions</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                                    @foreach ($projects as $project)
                                        <tr>
                                            <td class="px-4 py-3">
                                                {{ $project->name }}
                                            </td>

                                            <td class="px-4 py-3">
                                                {{ $project->deadline ?? 'No deadline' }}
                                            </td>

                                            <td class="px-4 py-3">
                                                {{ $project->tasks_count }}
                                            </td>

                                            <td class="px-4 py-3">
                                                {{ $project->completed_tasks_count }}
                                            </td>

                                            <td class="px-4 py-3">
                                            <div class="flex gap-3">
                                                <a href="{{ route('projects.show', $project) }}"
                                                class="text-indigo-600 hover:text-indigo-900">
                                                    View
                                                </a>

                                                <a href="{{ route('projects.edit', $project) }}"
                                                class="text-green-600 hover:text-green-900">
                                                    Edit
                                                </a>

                                                <form action="{{ route('projects.destroy', $project) }}"
                                                    method="POST"
                                                    class="inline"
                                                    onsubmit="return confirm('Are you sure you want to delete this project?');">

                                                    @csrf
                                                    @method('DELETE')

                                                    <x-danger-button>
                                                        Delete
                                                    </x-danger-button>
                                                </form>
                                            </div>
                                        </td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6">
                            {{ $projects->links() }}
                        </div>

                    @endif

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
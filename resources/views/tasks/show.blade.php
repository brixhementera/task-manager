<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ $task->title }}
            </h2>

            <a href="{{ route('projects.tasks.index', $project) }}"
               class="text-indigo-600 hover:text-indigo-800">
                Back to Tasks
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                
                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">
                    Task Details
                </h3>

                <div class="space-y-4 text-gray-700 dark:text-gray-300">

                    <p><strong>Title:</strong> {{ $task->title }}</p>

                    <p>
                        <strong>Description:</strong>
                        {{ $task->description ?? 'No description provided.' }}
                    </p>

                    <p>
                        <strong>Assigned To:</strong>
                        {{ $task->assignee?->name ?? 'Unassigned' }}
                    </p>

                    <p>
                        <strong>Status:</strong>
                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                    </p>

                    <p>
                        <strong>Priority:</strong>
                        {{ ucfirst($task->priority) }}
                    </p>

                    <p>
                        <strong>Due Date:</strong>
                        {{ $task->due_date ?? 'No due date' }}
                    </p>

                    <div>
                        <strong>Tags:</strong>

                        @forelse ($task->tags as $tag)
                            <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 rounded text-sm mr-1">
                                {{ $tag->name }}
                            </span>
                        @empty
                            <span>No tags assigned.</span>
                        @endforelse
                    </div>

                </div>

                <div class="mt-6">

                    @can('updateStatus', $task)
                        <form method="POST"
                            action="{{ route('projects.tasks.updateStatus', [$project, $task]) }}"
                            class="mb-6">

                            @csrf
                            @method('PATCH')

                            <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">
                                Update Task Status
                            </label>

                            <select name="status"
                                    class="mt-2 rounded-md border-gray-300 shadow-sm">

                                <option value="todo" {{ $task->status == 'todo' ? 'selected' : '' }}>
                                    To Do
                                </option>

                                <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>
                                    In Progress
                                </option>

                                <option value="done" {{ $task->status == 'done' ? 'selected' : '' }}>
                                    Done
                                </option>
                            </select>

                            <button type="submit"
                                    class="ml-2 px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                                Update Status
                            </button>
                        </form>
                    @endcan

                    @can('update', $task)
                        <a href="{{ route('projects.tasks.edit', [$project, $task]) }}"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Edit Task
                        </a>
                    @endcan

                </div>

            </div>
        </div>
    </div>
</x-app-layout>
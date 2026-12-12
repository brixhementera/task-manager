
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">
                    {{ $project->name }} / Tasks
                </p>

                <h2 class="text-2xl font-semibold tracking-tight text-slate-900">
                    Task Details
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    View task information and manage its progress.
                </p>
            </div>

            <a href="{{ route('projects.tasks.index', $project) }}"
               class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                Back to Tasks
            </a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-4xl">

        <!-- Notifications -->
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="mb-2 font-semibold">Please correct the following errors:</p>

                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Task Information -->
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-6 py-5">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Task Information</p>

                        <h3 class="mt-1 text-xl font-semibold text-slate-900">
                            {{ $task->title }}
                        </h3>
                    </div>

                    @can('update', $task)
                        <a href="{{ route('projects.tasks.edit', [$project, $task]) }}"
                           class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700 transition">
                            Edit Task
                        </a>
                    @endcan
                </div>
            </div>

            <div class="divide-y divide-slate-100">

                <!-- Description -->
                <div class="px-6 py-5">
                    <p class="text-sm font-semibold text-slate-800">Description</p>

                    <p class="mt-2 whitespace-pre-line text-sm leading-6 text-slate-600">
                        {{ $task->description ?: 'No description provided.' }}
                    </p>
                </div>

                <!-- Assignee and Due Date -->
                <div class="grid grid-cols-1 gap-6 px-6 py-5 sm:grid-cols-2">

                    <div>
                        <p class="text-sm font-semibold text-slate-800">Assigned To</p>

                        <p class="mt-2 text-sm text-slate-600">
                            {{ $task->assignee?->name ?? 'Unassigned' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-slate-800">Due Date</p>

                        <p class="mt-2 text-sm text-slate-600">
                            {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('M d, Y') : 'No due date' }}
                        </p>
                    </div>

                </div>

                <!-- Status and Priority -->
                <div class="grid grid-cols-1 gap-6 px-6 py-5 sm:grid-cols-2">

                    <div>
                        <p class="text-sm font-semibold text-slate-800">Status</p>

                        <div class="mt-2">
                            @if ($task->status === 'done')
                                <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    Completed
                                </span>
                            @elseif ($task->status === 'in_progress')
                                <span class="inline-flex rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                    In Progress
                                </span>
                            @else
                                <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                    To Do
                                </span>
                            @endif
                        </div>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-slate-800">Priority</p>

                        <div class="mt-2">
                            @if ($task->priority === 'high')
                                <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                    High
                                </span>
                            @elseif ($task->priority === 'medium')
                                <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                    Medium
                                </span>
                            @else
                                <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                    Low
                                </span>
                            @endif
                        </div>
                    </div>

                </div>

                <!-- Tags -->
                <div class="px-6 py-5">
                    <p class="text-sm font-semibold text-slate-800">Tags</p>

                    <div class="mt-3 flex flex-wrap gap-2">
                        @forelse ($task->tags as $tag)
                            <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                                {{ $tag->name }}
                            </span>
                        @empty
                            <span class="text-sm text-slate-500">
                                No tags assigned.
                            </span>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>

        <!-- Status Update -->
        @can('updateStatus', $task)
            <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-200 px-6 py-5">
                    <h3 class="text-base font-semibold text-slate-900">
                        Update Task Status
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Change the progress of this task.
                    </p>
                </div>

                <form method="POST"
                      action="{{ route('projects.tasks.updateStatus', [$project, $task]) }}"
                      class="flex flex-col gap-4 p-6 sm:flex-row sm:items-end">
                    @csrf
                    @method('PATCH')

                    <div class="flex-1">
                        <label for="status" class="block text-sm font-semibold text-slate-800">
                            New Status
                        </label>

                        <select
                            id="status"
                            name="status"
                            class="mt-2 block w-full rounded-lg border border-slate-300 bg-white text-sm text-slate-900 shadow-sm focus:border-slate-500 focus:ring-slate-500"
                        >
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
                    </div>

                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-700 transition">
                        Update Status
                    </button>
                </form>

            </div>
        @endcan

    </div>
</x-app-layout>


<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Projects / Overview</p>
                <h2 class="text-2xl font-semibold tracking-tight text-slate-900">
                    {{ $project->name }}
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Review project information and track task progress.
                </p>
            </div>

            <a href="{{ route('projects.index') }}"
               class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                Back to Projects
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">

        <!-- Project Information -->
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                <div class="flex-1">
                    <p class="text-sm font-medium text-slate-500">
                        Project Information
                    </p>

                    <h3 class="mt-2 text-xl font-semibold text-slate-900">
                        {{ $project->name }}
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-slate-600">
                        {{ $project->description ?? 'No description provided.' }}
                    </p>

                    <div class="mt-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Deadline
                        </p>

                        <p class="mt-1 text-sm font-medium text-slate-800">
                            @if ($project->deadline)
                                {{ \Carbon\Carbon::parse($project->deadline)->format('M d, Y') }}
                            @else
                                No deadline set
                            @endif
                        </p>
                    </div>
                </div>

                <a href="{{ route('projects.tasks.index', $project) }}"
                   class="inline-flex shrink-0 items-center justify-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-700 transition">
                    View Project Tasks
                </a>
            </div>
        </div>

        <!-- Project Statistics -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">
                    Total Tasks
                </p>

                <p class="mt-3 text-3xl font-semibold tracking-tight text-slate-900">
                    {{ $project->tasks()->count() }}
                </p>

                <p class="mt-1 text-sm text-slate-500">
                    Tasks in this project
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">
                    Completed Tasks
                </p>

                <p class="mt-3 text-3xl font-semibold tracking-tight text-green-700">
                    {{ $project->tasks()->where('status', 'done')->count() }}
                </p>

                <p class="mt-1 text-sm text-slate-500">
                    Tasks successfully completed
                </p>
            </div>

        </div>

        <!-- Project Tasks -->
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-6 py-5">
                <h3 class="text-base font-semibold text-slate-900">
                    Project Tasks
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Overview of tasks associated with this project.
                </p>

                <!-- Status Filter -->
                <form method="GET" action="{{ route('projects.show', $project) }}"
                      class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-end">

                    <div class="w-full sm:max-w-xs">
                        <label for="status"
                               class="block text-sm font-semibold text-slate-700">
                            Filter by Status
                        </label>

                        <select id="status" name="status"
                                class="mt-2 block w-full rounded-lg border border-slate-300 bg-white text-sm text-slate-900 shadow-sm focus:border-slate-500 focus:ring-slate-500">
                            <option value="">All Statuses</option>
                            <option value="todo" @selected(request('status') === 'todo')>
                                To Do
                            </option>
                            <option value="in_progress" @selected(request('status') === 'in_progress')>
                                In Progress
                            </option>
                            <option value="done" @selected(request('status') === 'done')>
                                Done
                            </option>
                        </select>
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700 transition">
                            Apply Filter
                        </button>

                        @if (request()->filled('status'))
                            <a href="{{ route('projects.show', $project) }}"
                               class="text-sm font-semibold text-slate-600 hover:text-slate-900">
                                Clear Filter
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if ($tasks->isEmpty())

                <div class="px-6 py-14 text-center">
                    <h4 class="text-base font-semibold text-slate-900">
                        @if (request()->filled('status'))
                            No matching tasks
                        @else
                            No tasks yet
                        @endif
                    </h4>

                    <p class="mt-1 text-sm text-slate-500">
                        @if (request()->filled('status'))
                            There are no tasks with the selected status.
                        @else
                            Start organizing your project by adding your first task.
                        @endif
                    </p>

                    @if (!request()->filled('status'))
                        <a href="{{ route('projects.tasks.index', $project) }}"
                           class="mt-5 inline-flex items-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700 transition">
                            Go to Project Tasks
                        </a>
                    @else
                        <a href="{{ route('projects.show', $project) }}"
                           class="mt-5 inline-flex items-center text-sm font-semibold text-slate-700 hover:text-slate-900">
                            Clear Filter
                        </a>
                    @endif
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

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @endif

            <div class="border-t border-slate-200 bg-slate-50 px-6 py-4">
                <a href="{{ route('projects.tasks.index', $project) }}"
                   class="text-sm font-semibold text-slate-700 hover:text-slate-900">
                    View all project tasks →
                </a>
            </div>

        </div>

    </div>
</x-app-layout>

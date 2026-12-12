
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Workspace</p>
                <h2 class="text-2xl font-semibold tracking-tight text-slate-900">
                    My Projects
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Manage your projects and track their progress.
                </p>
            </div>

            <a href="{{ route('projects.create') }}"
               class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-700 transition">
                + Create Project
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

        <!-- Project Summary -->
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-base font-semibold text-slate-900">
                    All Projects
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $projects->total() }} {{ Str::plural('project', $projects->total()) }} in your workspace
                </p>
            </div>
        </div>

        @if ($projects->isEmpty())

            <!-- Empty State -->
            <div class="rounded-xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100">
                    <svg class="h-6 w-6 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M3 7a2 2 0 012-2h5l2 2h7a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                    </svg>
                </div>

                <h3 class="mt-4 text-base font-semibold text-slate-900">
                    No projects yet
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Get started by creating your first project.
                </p>

                <a href="{{ route('projects.create') }}"
                   class="mt-5 inline-flex items-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700 transition">
                    Create your first project
                </a>
            </div>

        @else

            <!-- Projects Table -->
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">

                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Project
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Deadline
                                </th>
                                <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Total Tasks
                                </th>
                                <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Completed
                                </th>
                                <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @foreach ($projects as $project)
                                <tr class="hover:bg-slate-50 transition">

                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-slate-900">
                                            {{ $project->name }}
                                        </div>
                                        <div class="mt-1 text-xs text-slate-500">
                                            Project #{{ $project->id }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4 text-sm text-slate-600">
                                        @if ($project->deadline)
                                            {{ \Carbon\Carbon::parse($project->deadline)->format('M d, Y') }}
                                        @else
                                            <span class="text-slate-400">No deadline</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex min-w-8 justify-center rounded-full bg-slate-100 px-2.5 py-1 text-sm font-medium text-slate-700">
                                            {{ $project->tasks_count }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex min-w-8 justify-center rounded-full bg-green-50 px-2.5 py-1 text-sm font-medium text-green-700">
                                            {{ $project->completed_tasks_count }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-end gap-3 text-sm font-medium">

                                            <a href="{{ route('projects.show', $project) }}"
                                               class="text-slate-600 hover:text-slate-900">
                                                View
                                            </a>

                                            <a href="{{ route('projects.edit', $project) }}"
                                               class="text-indigo-600 hover:text-indigo-800">
                                                Edit
                                            </a>

                                            <form action="{{ route('projects.destroy', $project) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this project?');">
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
                    {{ $projects->links() }}
                </div>
            </div>

        @endif

    </div>
</x-app-layout>

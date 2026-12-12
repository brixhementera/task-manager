
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-slate-500">Workspace</p>
            <h2 class="text-2xl font-semibold tracking-tight text-slate-900">
                Dashboard
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Here's an overview of your projects and tasks.
            </p>
        </div>
    </x-slot>

    <div class="space-y-8">

        <!-- Welcome Section -->
        <div>
            <h3 class="text-lg font-semibold text-slate-900">
                Welcome back, {{ Auth::user()->name }}
            </h3>
            <p class="mt-1 text-sm text-slate-500">
                Here's what's happening with your workspace.
            </p>
        </div>

        <!-- Statistics -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

            <!-- My Projects -->
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">My Projects</p>
                    <div class="rounded-lg bg-slate-100 p-2">
                        <svg class="h-5 w-5 text-slate-600" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M3 7a2 2 0 012-2h5l2 2h7a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                        </svg>
                    </div>
                </div>

                <p class="mt-4 text-3xl font-semibold tracking-tight text-slate-900">
                    {{ $projectsCount }}
                </p>
                <p class="mt-1 text-sm text-slate-500">Total projects you own</p>
            </div>

            <!-- Assigned Tasks -->
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Assigned Tasks</p>
                    <div class="rounded-lg bg-slate-100 p-2">
                        <svg class="h-5 w-5 text-slate-600" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-7 8h6m-6 4h6"/>
                        </svg>
                    </div>
                </div>

                <p class="mt-4 text-3xl font-semibold tracking-tight text-slate-900">
                    {{ $assignedTasksCount }}
                </p>
                <p class="mt-1 text-sm text-slate-500">Tasks assigned to you</p>
            </div>

            <!-- Open Tasks -->
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm font-medium text-slate-500">Open Tasks</p>
                    <div class="rounded-lg bg-slate-100 p-2">
                        <svg class="h-5 w-5 text-slate-600" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>

                <p class="mt-4 text-3xl font-semibold tracking-tight text-slate-900">
                    {{ $openTasksCount }}
                </p>
                <p class="mt-1 text-sm text-slate-500">Tasks still in progress</p>
            </div>

        </div>

    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- My Projects -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                        My Projects
                    </h3>

                    <p class="text-3xl font-bold text-indigo-600 mt-2">
                        {{ $projectsCount }}
                    </p>
                </div>

                <!-- Assigned Tasks -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                        Tasks Assigned to Me
                    </h3>

                    <p class="text-3xl font-bold text-indigo-600 mt-2">
                        {{ $assignedTasksCount }}
                    </p>
                </div>

                <!-- Open Tasks -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">
                        My Open Tasks
                    </h3>

                    <p class="text-3xl font-bold text-indigo-600 mt-2">
                        {{ $openTasksCount }}
                    </p>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
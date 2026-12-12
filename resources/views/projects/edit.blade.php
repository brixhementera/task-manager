<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Project') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <form method="POST" action="{{ route('projects.update', $project) }}">
                    @csrf
                    @method('PUT')

                    <!-- Project Name -->
                    <div>
                        <x-input-label for="name" :value="__('Project Name')" />

                        <x-text-input
                            id="name"
                            name="name"
                            type="text"
                            class="mt-1 block w-full"
                            :value="old('name', $project->name)"
                            required
                        />

                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Description -->
                    <div class="mt-4">
                        <x-input-label for="description" :value="__('Description (Optional)')" />

                        <textarea
                            id="description"
                            name="description"
                            rows="4"
                            class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm"
                        >{{ old('description', $project->description) }}</textarea>

                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <!-- Deadline -->
                    <div class="mt-4">
                        <x-input-label for="deadline" :value="__('Deadline (Optional)')" />

                        <x-text-input
                            id="deadline"
                            name="deadline"
                            type="date"
                            class="mt-1 block w-full"
                            :value="old('deadline', $project->deadline)"
                        />

                        <x-input-error :messages="$errors->get('deadline')" class="mt-2" />
                    </div>

                    <!-- Buttons -->
                    <div class="flex items-center justify-end mt-6 gap-4">
                        <a href="{{ route('projects.index') }}"
                           class="text-gray-600 dark:text-gray-300 hover:underline">
                            Cancel
                        </a>

                        <x-primary-button>
                            Update Project
                        </x-primary-button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
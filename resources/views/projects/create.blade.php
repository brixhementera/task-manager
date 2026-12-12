
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-slate-500">Projects</p>
            <h2 class="text-2xl font-semibold tracking-tight text-slate-900">
                Create Project
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Set up a new project and organize your work.
            </p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl">

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-6 py-5">
                <h3 class="text-base font-semibold text-slate-900">
                    Project Information
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Enter the basic details for your project.
                </p>
            </div>

            <form method="POST" action="{{ route('projects.store') }}">
                @csrf

                <div class="space-y-6 p-6">

                    <!-- Project Name -->
                    <div>
                        <x-input-label for="name" :value="__('Project Name')" class="text-sm font-medium text-slate-700" />

                        <x-text-input
                            id="name"
                            name="name"
                            type="text"
                            class="mt-2 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-slate-500 focus:ring-slate-500"
                            :value="old('name')"
                            placeholder="e.g. Website Redesign"
                            required
                            autofocus
                        />

                        <p class="mt-1.5 text-xs text-slate-500">
                            Choose a clear and descriptive name.
                        </p>

                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Description -->
                    <div>
                        <x-input-label for="description" :value="__('Description')" class="text-sm font-medium text-slate-700" />

                        <textarea
                            id="description"
                            name="description"
                            rows="5"
                            placeholder="Describe the goals and scope of this project..."
                            class="mt-2 block w-full rounded-lg border-slate-300 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-slate-500 focus:ring-slate-500"
                        >{{ old('description') }}</textarea>

                        <p class="mt-1.5 text-xs text-slate-500">
                            Optional. Add some context about what this project involves.
                        </p>

                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <!-- Deadline -->
                    <div>
                        <x-input-label for="deadline" :value="__('Project Deadline')" class="text-sm font-medium text-slate-700" />

                        <x-text-input
                            id="deadline"
                            name="deadline"
                            type="date"
                            class="mt-2 block w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-slate-500 focus:ring-slate-500"
                            :value="old('deadline')"
                        />

                        <p class="mt-1.5 text-xs text-slate-500">
                            Optional. Set a target completion date.
                        </p>

                        <x-input-error :messages="$errors->get('deadline')" class="mt-2" />
                    </div>

                </div>

                <!-- Form Actions -->
                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-end">

                    <a href="{{ route('projects.index') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Cancel
                    </a>

                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-700 transition">
                        Create Project
                    </button>

                </div>

            </form>

        </div>
    </div>
</x-app-layout>

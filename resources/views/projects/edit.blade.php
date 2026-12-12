
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-slate-500">Projects</p>
            <h2 class="text-2xl font-semibold tracking-tight text-slate-900">
                Edit Project
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Update your project details and settings.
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
                    Make changes to your project below.
                </p>
            </div>

            <form method="POST" action="{{ route('projects.update', $project) }}">
                @csrf
                @method('PUT')

                <div class="space-y-6 p-6">

                    <!-- Project Name -->
                    <div>
                        <x-input-label for="name" :value="__('Project Name')" />

                        <x-text-input
                            id="name"
                            name="name"
                            type="text"
                            class="mt-2 block w-full"
                            :value="old('name', $project->name)"
                            required
                        />

                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Description -->
                    <div>
                        <x-input-label for="description" :value="__('Description')" />

                        <textarea
                            id="description"
                            name="description"
                            rows="5"
                            placeholder="Describe the goals and scope of this project..."
                            class="mt-2 block w-full rounded-lg border border-slate-300 bg-white text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-slate-500 focus:ring-slate-500"
                        >{{ old('description', $project->description) }}</textarea>

                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <!-- Deadline -->
                    <div>
                        <x-input-label for="deadline" :value="__('Project Deadline')" />

                        <x-text-input
                            id="deadline"
                            name="deadline"
                            type="date"
                            class="mt-2 block w-full"
                            :value="old('deadline', $project->deadline)"
                        />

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
                        Update Project
                    </button>

                </div>

            </form>

        </div>
    </div>
</x-app-layout>

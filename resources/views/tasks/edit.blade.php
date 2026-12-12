<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Task - {{ $task->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">

                <form method="POST"
                      action="{{ route('projects.tasks.update', [$project, $task]) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">
                            Task Title
                        </label>

                        <input type="text" name="title"
                               value="{{ old('title', $task->title) }}"
                               class="block mt-1 w-full rounded-md border-gray-300 shadow-sm"
                               required>

                        @error('title')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">
                            Description
                        </label>

                        <textarea name="description"
                                  class="block mt-1 w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $task->description) }}</textarea>

                        @error('description')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">
                            Assign To
                        </label>

                        <select name="assigned_to"
                                class="block mt-1 w-full rounded-md border-gray-300 shadow-sm">

                            <option value="">Unassigned</option>

                            @foreach ($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ old('assigned_to', $task->assigned_to) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('assigned_to')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">
                            Status
                        </label>

                        <select name="status"
                                class="block mt-1 w-full rounded-md border-gray-300 shadow-sm">

                            <option value="todo" {{ old('status', $task->status) == 'todo' ? 'selected' : '' }}>
                                To Do
                            </option>

                            <option value="in_progress" {{ old('status', $task->status) == 'in_progress' ? 'selected' : '' }}>
                                In Progress
                            </option>

                            <option value="done" {{ old('status', $task->status) == 'done' ? 'selected' : '' }}>
                                Done
                            </option>
                        </select>

                        @error('status')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">
                            Priority
                        </label>

                        <select name="priority"
                                class="block mt-1 w-full rounded-md border-gray-300 shadow-sm">

                            <option value="low" {{ old('priority', $task->priority) == 'low' ? 'selected' : '' }}>
                                Low
                            </option>

                            <option value="medium" {{ old('priority', $task->priority) == 'medium' ? 'selected' : '' }}>
                                Medium
                            </option>

                            <option value="high" {{ old('priority', $task->priority) == 'high' ? 'selected' : '' }}>
                                High
                            </option>
                        </select>

                        @error('priority')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">
                            Due Date
                        </label>

                        <input type="date" name="due_date"
                               value="{{ old('due_date', $task->due_date) }}"
                               class="block mt-1 w-full rounded-md border-gray-300 shadow-sm">

                        @error('due_date')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 dark:text-gray-300">
                            Tags
                        </label>

                        <select name="tags[]" multiple
                                class="block mt-1 w-full rounded-md border-gray-300 shadow-sm">

                            @foreach ($tags as $tag)
                                <option value="{{ $tag->id }}"
                                    {{ in_array($tag->id, old('tags', $task->tags->pluck('id')->all())) ? 'selected' : '' }}>
                                    {{ $tag->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('tags')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Update Task
                        </button>

                        <a href="{{ route('projects.tasks.index', $project) }}"
                           class="text-gray-600 hover:underline">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
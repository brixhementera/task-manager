
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-slate-500">Workspace</p>

            <h2 class="text-2xl font-semibold tracking-tight text-slate-900">
                Tags
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Organize and categorize tasks using tags.
            </p>
        </div>
    </x-slot>

    <div class="space-y-6">

        <!-- Success Message -->
        @if (session('success'))
            <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tags Table -->
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="flex flex-col gap-4 border-b border-slate-200 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-base font-semibold text-slate-900">
                        All Tags
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Manage your task categories and labels.
                    </p>
                </div>

                <a href="{{ route('tags.create') }}"
                   class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-700 transition">
                    Create Tag
                </a>
            </div>

            @if ($tags->count())

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">

                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Tag Name
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Tasks Count
                                </th>

                                <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 bg-white">

                            @foreach ($tags as $tag)
                                <tr class="hover:bg-slate-50 transition">

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                            {{ $tag->name }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                        {{ $tag->tasks_count }}
                                        {{ Str::plural('task', $tag->tasks_count) }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <a href="{{ route('tags.edit', $tag) }}"
                                           class="text-sm font-semibold text-slate-700 hover:text-slate-950 hover:underline">
                                            Edit
                                        </a>

                                        <form action="{{ route('tags.destroy', $tag) }}"
                                              method="POST"
                                              class="ml-3 inline"
                                              onsubmit="return confirm('Are you sure you want to delete this tag?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-sm font-semibold text-red-600 hover:text-red-800 hover:underline">
                                                Delete
                                            </button>
                                        </form>
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-200 px-6 py-4">
                    {{ $tags->links() }}
                </div>

            @else

                <div class="px-6 py-16 text-center">
                    <h3 class="text-base font-semibold text-slate-900">
                        No tags found
                    </h3>

                    <p class="mt-2 text-sm text-slate-500">
                        Create your first tag to start organizing tasks.
                    </p>

                    <a href="{{ route('tags.create') }}"
                       class="mt-4 inline-flex items-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700 transition">
                        Create Tag
                    </a>
                </div>

            @endif

        </div>

    </div>
</x-app-layout>

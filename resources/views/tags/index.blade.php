
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tags
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                @if (session('success'))
                    <div class="mb-4 text-green-600">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold">All Tags</h3>

                    <a href="{{ route('tags.create') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded">
                        Create Tag
                    </a>
                </div>

                <table class="min-w-full border">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-3 border text-left">Name</th>
                            <th class="p-3 border text-left">Tasks Count</th>
                            <th class="p-3 border text-left">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($tags as $tag)
                            <tr>
                                <td class="p-3 border">
                                    {{ $tag->name }}
                                </td>

                                <td class="p-3 border">
                                    {{ $tag->tasks_count }}
                                </td>

                                <td class="p-3 border">
                                    <a href="{{ route('tags.edit', $tag) }}"
                                       class="text-blue-600">
                                        Edit
                                    </a>

                                    <form action="{{ route('tags.destroy', $tag) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Are you sure you want to delete this tag?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-600 ml-3">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="p-4 text-center">
                                    No tags found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $tags->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>

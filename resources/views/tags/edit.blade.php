
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-slate-500">Tags</p>

            <h2 class="text-2xl font-semibold tracking-tight text-slate-900">
                Edit Tag
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Update the name of your existing tag.
            </p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl">

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-200 px-6 py-5">
                <h3 class="text-base font-semibold text-slate-900">
                    Tag Information
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Modify your tag details below.
                </p>
            </div>

            <form method="POST" action="{{ route('tags.update', $tag) }}">
                @csrf
                @method('PUT')

                <div class="p-6">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-slate-800">
                            Tag Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name', $tag->name) }}"
                            placeholder="e.g. Development, Design, Testing"
                            class="mt-2 block w-full rounded-lg border border-slate-300 bg-white text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:border-slate-500 focus:ring-slate-500"
                            required
                        >

                        <p class="mt-1.5 text-xs text-slate-500">
                            Choose a short, descriptive name for your tag.
                        </p>

                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:justify-end">

                    <a href="{{ route('tags.index') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                        Cancel
                    </a>

                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-slate-700 transition">
                        Update Tag
                    </button>

                </div>
            </form>

        </div>

    </div>
</x-app-layout>

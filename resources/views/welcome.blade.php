
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Task Manager | Organize Work. Get Things Done.</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white font-sans text-slate-800 antialiased">

    <!-- Navigation -->
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5 lg:px-8">

            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-900 text-white">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                    </svg>
                </div>

                <span class="text-lg font-bold tracking-tight text-slate-900">
                    Task Manager
                </span>
            </a>

            <nav class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-lg px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                        Log In
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-700">
                            Get Started
                        </a>
                    @endif
                @endauth
            </nav>

        </div>
    </header>

    <!-- Hero Section -->
    <main>
        <section class="relative overflow-hidden bg-slate-50">
            <div class="mx-auto grid max-w-7xl items-center gap-16 px-6 py-20 lg:grid-cols-2 lg:px-8 lg:py-28">

                <div>
                    <span class="inline-flex items-center rounded-full border border-slate-200 bg-white px-3 py-1 text-xs font-semibold text-slate-600">
                        A simpler way to stay organized
                    </span>

                    <h1 class="mt-6 max-w-xl text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">
                        Organize your work.
                        <span class="text-slate-500">Achieve more.</span>
                    </h1>

                    <p class="mt-6 max-w-lg text-lg leading-8 text-slate-600">
                        Manage projects, organize tasks, track progress, and collaborate with your team — all in one place.
                    </p>

                    <div class="mt-9 flex flex-wrap items-center gap-4">
                        @auth
                            <a href="{{ route('dashboard') }}"
                               class="rounded-lg bg-slate-900 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-700">
                                Open Dashboard
                            </a>
                        @else
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                   class="rounded-lg bg-slate-900 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-700">
                                    Create Your Account
                                </a>
                            @endif

                            <a href="{{ route('login') }}"
                               class="rounded-lg border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                                Sign In
                            </a>
                        @endauth
                    </div>

                    <p class="mt-5 text-sm text-slate-500">
                        Stay focused. Stay organized. Get things done.
                    </p>
                </div>

                <!-- Dashboard Preview -->
                <div class="relative">
                    <div class="absolute -inset-4 rounded-3xl bg-slate-200/50 blur-2xl"></div>

                    <div class="relative overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl">

                        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
                            <div>
                                <p class="text-xs font-medium text-slate-500">WORKSPACE</p>
                                <h3 class="mt-1 text-lg font-semibold text-slate-900">Project Overview</h3>
                            </div>

                            <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                On Track
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-4 p-6">
                            <div class="rounded-xl border border-slate-200 p-4">
                                <p class="text-sm text-slate-500">Total Projects</p>
                                <p class="mt-2 text-3xl font-bold text-slate-900">12</p>
                                <p class="mt-1 text-xs text-slate-500">Across your workspace</p>
                            </div>

                            <div class="rounded-xl border border-slate-200 p-4">
                                <p class="text-sm text-slate-500">Open Tasks</p>
                                <p class="mt-2 text-3xl font-bold text-slate-900">28</p>
                                <p class="mt-1 text-xs text-slate-500">Ready to work on</p>
                            </div>
                        </div>

                        <div class="px-6 pb-6">
                            <div class="flex items-center justify-between">
                                <h4 class="text-sm font-semibold text-slate-900">Recent Tasks</h4>
                                <span class="text-xs text-slate-500">Preview</span>
                            </div>

                            <div class="mt-4 space-y-3">

                                <div class="flex items-center justify-between rounded-lg border border-slate-200 p-4">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">Design Dashboard</p>
                                        <p class="mt-1 text-xs text-slate-500">Website Redesign</p>
                                    </div>
                                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700">
                                        In Progress
                                    </span>
                                </div>

                                <div class="flex items-center justify-between rounded-lg border border-slate-200 p-4">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">Update Documentation</p>
                                        <p class="mt-1 text-xs text-slate-500">Product Development</p>
                                    </div>
                                    <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700">
                                        To Do
                                    </span>
                                </div>

                                <div class="flex items-center justify-between rounded-lg border border-slate-200 p-4">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">Review Test Results</p>
                                        <p class="mt-1 text-xs text-slate-500">Quality Assurance</p>
                                    </div>
                                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-700">
                                        Completed
                                    </span>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="bg-white py-20 lg:py-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">

                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-sm font-semibold uppercase tracking-wider text-slate-500">
                        Everything you need
                    </p>

                    <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                        Work smarter with the right tools
                    </h2>

                    <p class="mt-4 text-base leading-7 text-slate-600">
                        Keep your projects and tasks organized with tools designed to make your workflow simpler.
                    </p>
                </div>

                <div class="mt-16 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">

                    <!-- Feature 1 -->
                    <div class="rounded-xl border border-slate-200 p-7 transition hover:border-slate-300 hover:shadow-sm">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-800">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </div>

                        <h3 class="mt-5 text-lg font-semibold text-slate-900">Task Management</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Create tasks, assign responsibilities, set priorities, and keep track of deadlines.
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="rounded-xl border border-slate-200 p-7 transition hover:border-slate-300 hover:shadow-sm">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-800">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 7h7l2 2h9v10H3V7z" />
                            </svg>
                        </div>

                        <h3 class="mt-5 text-lg font-semibold text-slate-900">Project Organization</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Keep related tasks together and manage multiple projects from one workspace.
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="rounded-xl border border-slate-200 p-7 transition hover:border-slate-300 hover:shadow-sm">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-800">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>

                        <h3 class="mt-5 text-lg font-semibold text-slate-900">Progress Tracking</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Monitor task statuses and understand how much work has been completed.
                        </p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="rounded-xl border border-slate-200 p-7 transition hover:border-slate-300 hover:shadow-sm">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-800">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.196-2.05M17 20H7m10 0v-2c0-.656-.126-1.283-.354-1.854M7 20H2v-2a3 3 0 015.196-2.05M7 20v-2c0-.656.126-1.283.354-1.854m0 0a5.002 5.002 0 019.292 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>

                        <h3 class="mt-5 text-lg font-semibold text-slate-900">Team Assignments</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Assign tasks to team members and make responsibilities clear.
                        </p>
                    </div>

                    <!-- Feature 5 -->
                    <div class="rounded-xl border border-slate-200 p-7 transition hover:border-slate-300 hover:shadow-sm">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-800">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h10M7 12h10M7 17h6M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z" />
                            </svg>
                        </div>

                        <h3 class="mt-5 text-lg font-semibold text-slate-900">Tags & Categories</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Categorize tasks with tags to make information easier to organize and find.
                        </p>
                    </div>

                    <!-- Feature 6 -->
                    <div class="rounded-xl border border-slate-200 p-7 transition hover:border-slate-300 hover:shadow-sm">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-800">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>

                        <h3 class="mt-5 text-lg font-semibold text-slate-900">Deadline Management</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Set due dates and keep important deadlines visible across your projects.
                        </p>
                    </div>

                </div>
            </div>
        </section>

        <!-- Call to Action -->
        <section class="bg-slate-900 py-20">
            <div class="mx-auto max-w-4xl px-6 text-center lg:px-8">

                <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
                    Ready to get organized?
                </h2>

                <p class="mx-auto mt-5 max-w-2xl text-base leading-7 text-slate-300">
                    Bring your projects, tasks, and team responsibilities together in one place.
                    Start managing your work more effectively today.
                </p>

                <div class="mt-9">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex rounded-lg bg-white px-6 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-100">
                            Go to Dashboard
                        </a>
                    @else
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="inline-flex rounded-lg bg-white px-6 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-100">
                                Create Your Account
                            </a>
                        @endif
                    @endauth
                </div>

            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-6 py-7 sm:flex-row lg:px-8">
            <p class="text-sm font-semibold text-slate-900">
                Task Manager
            </p>

            <p class="text-sm text-slate-500">
                © {{ date('Y') }} Task Manager. All rights reserved.
            </p>
        </div>
    </footer>

</body>
</html>

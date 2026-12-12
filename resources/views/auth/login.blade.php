
<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold tracking-tight text-slate-900">
            Welcome back
        </h2>
        <p class="mt-2 text-sm text-slate-500">
            Sign in to continue managing your projects and tasks.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" />

            <x-text-input
                id="email"
                class="mt-2 block w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="you@example.com"
            />

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input
                id="password"
                class="mt-2 block w-full"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Enter your password"
            />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="rounded border-slate-300 text-slate-900 shadow-sm focus:ring-slate-500"
                >
                <span class="text-sm text-slate-600">
                    {{ __('Remember me') }}
                </span>
            </label>

            @if (Route::has('password.request'))
                <a
                    href="{{ route('password.request') }}"
                    class="text-sm font-medium text-slate-600 underline-offset-4 hover:text-slate-900 hover:underline"
                >
                    {{ __('Forgot password?') }}
                </a>
            @endif
        </div>

        <!-- Submit -->
        <div class="pt-2">
            <x-primary-button class="w-full justify-center rounded-lg bg-slate-900 py-3 text-sm font-semibold hover:bg-slate-700 focus:bg-slate-700 active:bg-slate-800">
                {{ __('Sign In') }}
            </x-primary-button>
        </div>
    </form>

    <div class="mt-6 border-t border-slate-200 pt-5 text-center">
        <p class="text-sm text-slate-600">
            Don't have an account?
            <a href="{{ route('register') }}" class="font-semibold text-slate-900 hover:underline">
                Create an account
            </a>
        </p>
    </div>
</x-guest-layout>

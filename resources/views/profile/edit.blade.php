
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-slate-500">Account</p>

            <h2 class="text-2xl font-semibold tracking-tight text-slate-900">
                Profile Settings
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Manage your personal information and account security.
            </p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-4xl space-y-6">

        <!-- Profile Information -->
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-5">
                <h3 class="text-base font-semibold text-slate-900">
                    Personal Information
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Update your name and email address.
                </p>
            </div>

            <div class="p-6">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <!-- Password -->
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-5">
                <h3 class="text-base font-semibold text-slate-900">
                    Password & Security
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Keep your account secure by using a strong password.
                </p>
            </div>

            <div class="p-6">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <!-- Delete Account -->
        <div class="overflow-hidden rounded-xl border border-red-200 bg-white shadow-sm">
            <div class="border-b border-red-100 px-6 py-5">
                <h3 class="text-base font-semibold text-red-700">
                    Delete Account
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Permanently remove your account and associated information.
                </p>
            </div>

            <div class="p-6">
                @include('profile.partials.delete-user-form')
            </div>
        </div>

    </div>
</x-app-layout>
